<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReordenarNumeracionPagosCommand extends Command
{
    protected $signature = 'pagos:reordenar-numeracion
        {--serie= : Serie específica a procesar (ej. R001, CE001, EA001)}
        {--desde-numero= : Número correlativo inicial desde el cual reordenar (inclusive)}
        {--hasta-numero= : Número correlativo final del rango a reordenar (opcional)}
        {--iniciar-en= : Número correlativo con el que debe iniciar la nueva secuencia (por defecto igual a --desde-numero)}
        {--desde-fecha= : Fecha mínima (YYYY-MM-DD) para detectar el rango a partir de created_at}
        {--empresa= : Filtrar por empresa_id}
        {--sucursal= : Filtrar por sucursal_id}
        {--auditar : Solo audita desórdenes cronológicos, duplicados y correlativos sin modificar nada}
        {--apply : Aplica los cambios en la base de datos (sin este flag ejecuta en modo simulación)}
        {--sin-respaldo : Omite el respaldo automático mysqldump previo (no recomendado)}
        {--force : No pedir confirmación interactiva al aplicar}';

    protected $description = 'Audita y reordena cronológicamente la numeración de recibos/pagos con respaldo automático y transacción segura';

    public function handle(): int
    {
        if ($this->option('auditar')) {
            return $this->runAudit();
        }

        $serieCode = $this->option('serie');
        if (!$serieCode) {
            $this->error('Debes indicar --serie=CODIGO (ej. --serie=R001) o usar --auditar para revisar todas las series.');
            return self::FAILURE;
        }

        $serieQuery = DB::table('series')->where('serie', $serieCode);
        if ($this->option('empresa')) {
            $serieQuery->where('empresa_id', (int) $this->option('empresa'));
        }
        if ($this->option('sucursal')) {
            $serieQuery->where('sucursal_id', (int) $this->option('sucursal'));
        }

        $serie = $serieQuery->first();
        if (!$serie) {
            $this->error("No se encontró la serie '{$serieCode}'.");
            return self::FAILURE;
        }

        $desdeNumero = $this->option('desde-numero') !== null ? (int) $this->option('desde-numero') : null;
        $hastaNumero = $this->option('hasta-numero') !== null ? (int) $this->option('hasta-numero') : null;
        $desdeFecha = $this->option('desde-fecha');

        if ($desdeNumero === null && !$desdeFecha) {
            $this->error('Debes indicar --desde-numero=N o --desde-fecha=YYYY-MM-DD.');
            return self::FAILURE;
        }

        // Si solo se dio --desde-fecha, determinar el número mínimo afectado desde esa fecha
        if ($desdeNumero === null && $desdeFecha) {
            $minNum = DB::table('pagos')
                ->where('serie', $serie->serie)
                ->where('empresa_id', $serie->empresa_id)
                ->where('sucursal_id', $serie->sucursal_id)
                ->where('created_at', '>=', $desdeFecha . ' 00:00:00')
                ->selectRaw('MIN(CAST(numero AS UNSIGNED)) as min_num')
                ->value('min_num');

            if (!$minNum) {
                $this->info("No se encontraron pagos en la serie {$serie->serie} desde {$desdeFecha}.");
                return self::SUCCESS;
            }
            $desdeNumero = (int) $minNum;
        }

        $iniciarEn = $this->option('iniciar-en') !== null ? (int) $this->option('iniciar-en') : $desdeNumero;
        $longitud = (int) ($serie->longitud_correlativo ?: 8);

        // Obtener pagos dentro del rango ordenados cronológicamente (incluye soft-deleted para mantener unicidad)
        $query = DB::table('pagos')
            ->where('serie', $serie->serie)
            ->where('empresa_id', $serie->empresa_id)
            ->where('sucursal_id', $serie->sucursal_id)
            ->whereRaw('CAST(numero AS UNSIGNED) >= ?', [$desdeNumero]);

        if ($hastaNumero !== null) {
            $query->whereRaw('CAST(numero AS UNSIGNED) <= ?', [$hastaNumero]);
        }

        $pagos = $query->orderBy('created_at')->orderBy('id')->get();

        if ($pagos->isEmpty()) {
            $this->warn("No se encontraron pagos para reordenar en {$serie->serie} con el rango indicado.");
            return self::SUCCESS;
        }

        $finalNumber = $iniciarEn + $pagos->count() - 1;
        $targetIds = $pagos->pluck('id')->all();

        // Validar que el rango destino no colisione con pagos fuera de la selección
        $collisions = DB::table('pagos')
            ->where('serie', $serie->serie)
            ->where('empresa_id', $serie->empresa_id)
            ->where('sucursal_id', $serie->sucursal_id)
            ->whereNotIn('id', $targetIds)
            ->whereRaw('CAST(numero AS UNSIGNED) BETWEEN ? AND ?', [$iniciarEn, $finalNumber])
            ->count();

        if ($collisions > 0) {
            $this->error("Colisión detectada: existen {$collisions} pagos fuera del rango seleccionado que ya ocupan números entre {$iniciarEn} y {$finalNumber}.");
            $this->line('Ajusta --hasta-numero o --iniciar-en (o omite --hasta-numero para desplazar hasta el final).');
            return self::FAILURE;
        }

        // Preparar plan de cambios
        $changes = [];
        $current = $iniciarEn;
        $changedCount = 0;

        foreach ($pagos as $p) {
            $newNum = str_pad((string) $current, $longitud, '0', STR_PAD_LEFT);
            if ($p->numero !== $newNum) {
                $changedCount++;
            }
            $changes[] = [
                'id' => $p->id,
                'caja_id' => $p->caja_id,
                'created_at' => $p->created_at,
                'old_numero' => $p->numero,
                'new_numero' => $newNum,
                'deleted_at' => $p->deleted_at,
            ];
            $current++;
        }

        $this->info("=== Plan de renumeración para {$serie->serie} ===");
        $this->line("Pagos en rango: {$pagos->count()} (cambian de número: {$changedCount})");
        $this->line(sprintf(
            'Secuencia nueva: %s-%s hasta %s-%s',
            $serie->serie,
            str_pad((string) $iniciarEn, $longitud, '0', STR_PAD_LEFT),
            $serie->serie,
            str_pad((string) $finalNumber, $longitud, '0', STR_PAD_LEFT)
        ));

        // Mostrar vista previa (primeros 15 y últimos 5)
        $preview = count($changes) <= 20
            ? $changes
            : array_merge(array_slice($changes, 0, 15), [['id' => '...', 'caja_id' => '...', 'created_at' => '...', 'old_numero' => '...', 'new_numero' => '...', 'deleted_at' => null]], array_slice($changes, -5));

        $this->table(
            ['Pago ID', 'Caja', 'Fecha creación', 'Actual', 'Nuevo', 'Eliminado'],
            array_map(fn ($row) => [
                $row['id'],
                $row['caja_id'],
                $row['created_at'],
                $row['old_numero'],
                $row['new_numero'],
                $row['deleted_at'] ? 'Sí' : 'No',
            ], $preview)
        );

        if (!$this->option('apply')) {
            $this->warn('Modo simulación (dry-run): no se realizaron cambios. Agrega --apply para ejecutar.');
            return self::SUCCESS;
        }

        if ($changedCount === 0) {
            $this->info('Todos los pagos en el rango ya tienen el número esperado. Nada que actualizar.');
            return self::SUCCESS;
        }

        if (!$this->option('force') && !$this->confirm("¿Confirmas aplicar la renumeración de {$changedCount} pagos en {$serie->serie}?")) {
            $this->warn('Operación cancelada por el usuario.');
            return self::SUCCESS;
        }

        // Respaldo automático antes de modificar
        if (!$this->option('sin-respaldo')) {
            $backupPath = $this->createBackup();
            if ($backupPath === null) {
                $this->error('No se pudo crear el respaldo de seguridad. Operación abortada.');
                return self::FAILURE;
            }
            $this->info("Respaldo creado: {$backupPath}");
        }

        // Ejecutar renumeración dentro de una transacción atómica
        DB::transaction(function () use ($changes, $serie) {
            // Paso 1: prefijo temporal para evitar colisión con UNIQUE(serie, numero, empresa_id, sucursal_id)
            foreach ($changes as $row) {
                DB::table('pagos')
                    ->where('id', $row['id'])
                    ->update(['numero' => 'TMP_' . $row['id']]);
            }

            // Paso 2: asignar números definitivos
            foreach ($changes as $row) {
                DB::table('pagos')
                    ->where('id', $row['id'])
                    ->update(['numero' => $row['new_numero']]);
            }

            // Paso 3: sincronizar correlativo_actual con el máximo real de la serie
            $maxNumero = (int) DB::table('pagos')
                ->where('serie', $serie->serie)
                ->where('empresa_id', $serie->empresa_id)
                ->where('sucursal_id', $serie->sucursal_id)
                ->selectRaw('MAX(CAST(numero AS UNSIGNED)) as max_num')
                ->value('max_num');

            DB::table('series')
                ->where('id', $serie->id)
                ->update(['correlativo_actual' => $maxNumero]);
        });

        // Verificación posterior
        $tmpLeft = DB::table('pagos')->where('numero', 'like', 'TMP_%')->count();
        $newCorrelativo = DB::table('series')->where('id', $serie->id)->value('correlativo_actual');

        $this->info("Renumeración completada correctamente.");
        $this->line("Correlativo actual de {$serie->serie}: {$newCorrelativo} | Temporales pendientes: {$tmpLeft}");

        return self::SUCCESS;
    }

    private function runAudit(): int
    {
        $seriesQuery = DB::table('series')->orderBy('id');
        if ($this->option('serie')) {
            $seriesQuery->where('serie', $this->option('serie'));
        }
        if ($this->option('empresa')) {
            $seriesQuery->where('empresa_id', (int) $this->option('empresa'));
        }
        if ($this->option('sucursal')) {
            $seriesQuery->where('sucursal_id', (int) $this->option('sucursal'));
        }

        $seriesList = $seriesQuery->get();
        if ($seriesList->isEmpty()) {
            $this->warn('No se encontraron series para auditar.');
            return self::SUCCESS;
        }

        $rows = [];
        $details = [];

        foreach ($seriesList as $s) {
            $pagos = DB::table('pagos')
                ->where('serie', $s->serie)
                ->where('empresa_id', $s->empresa_id)
                ->where('sucursal_id', $s->sucursal_id)
                ->orderByRaw('CAST(numero AS UNSIGNED)')
                ->get(['id', 'caja_id', 'numero', 'created_at', 'observaciones']);

            $maxNum = $pagos->isEmpty() ? 0 : (int) $pagos->last()->numero;

            $dups = DB::table('pagos')
                ->select('numero', DB::raw('COUNT(*) as total'))
                ->where('serie', $s->serie)
                ->where('empresa_id', $s->empresa_id)
                ->where('sucursal_id', $s->sucursal_id)
                ->groupBy('numero')
                ->having('total', '>', 1)
                ->count();

            $inversions = 0;
            $firstInversion = null;
            $prev = null;
            foreach ($pagos as $p) {
                if ($prev && $p->created_at < $prev->created_at) {
                    $inversions++;
                    if ($firstInversion === null) {
                        $firstInversion = "{$s->serie}-{$p->numero} ({$p->created_at}) después de {$s->serie}-{$prev->numero} ({$prev->created_at})";
                    }
                }
                $prev = $p;
            }

            $estado = ($dups === 0 && $inversions === 0 && (int) $s->correlativo_actual === $maxNum)
                ? 'OK'
                : 'REVISAR';

            $rows[] = [
                $s->serie,
                $s->tipo_documento,
                $pagos->count(),
                $s->correlativo_actual,
                $maxNum,
                $dups,
                $inversions,
                $estado,
            ];

            if ($firstInversion !== null) {
                $details[] = "[{$s->serie}] Primer desfase cronológico: {$firstInversion}";
            }
        }

        $this->table(
            ['Serie', 'Tipo', 'Pagos', 'Correlativo', 'Máx. Pago', 'Duplicados', 'Desórdenes', 'Estado'],
            $rows
        );

        foreach ($details as $line) {
            $this->warn($line);
        }

        return self::SUCCESS;
    }

    private function createBackup(): ?string
    {
        $dir = database_path('respaldos');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'backup_pre_renumeracion_' . date('Ymd_His') . '.sql';
        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;

        $db = config('database.connections.mysql.database');
        $user = config('database.connections.mysql.username');
        $pass = (string) config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port', 3306);

        $cmd = sprintf(
            'mysqldump --single-transaction --host=%s --port=%s --user=%s %s %s > %s 2>&1',
            escapeshellarg((string) $host),
            escapeshellarg((string) $port),
            escapeshellarg((string) $user),
            $pass !== '' ? '--password=' . escapeshellarg($pass) : '',
            escapeshellarg((string) $db),
            escapeshellarg($fullPath)
        );

        exec($cmd, $output, $exitCode);

        if ($exitCode !== 0 || !file_exists($fullPath) || filesize($fullPath) === 0) {
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
            return null;
        }

        return $fullPath;
    }
}
