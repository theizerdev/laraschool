<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de estudiantes</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 9px; color: #222; }
        h1, h2, p { margin: 0 0 8px; }
        h1 { font-size: 16px; text-align: center; }
        .subtitle { text-align: center; margin-bottom: 16px; color: #555; }
        .summary { width: 100%; margin-bottom: 14px; }
        .summary td { padding: 5px; background: #f2f4f7; }
        table.data { width: 100%; border-collapse: collapse; }
        .data th, .data td { border: 1px solid #cbd0d6; padding: 5px; }
        .data th { background: #e9edf3; text-align: left; }
        .number { text-align: right; white-space: nowrap; }
        .empty { text-align: center; padding: 14px; }
    </style>
</head>
<body>
    <h1>{{ config('app.name') }}</h1>
    <p class="subtitle">
        Reporte de estudiantes agrupados
        @if($periodName)
            · Período: {{ $periodName }}
        @endif
        · Generado: {{ now()->format('d/m/Y H:i') }}
    </p>

    <table class="summary">
        <tr>
            <td><strong>Estudiantes:</strong> {{ $totals['students'] }}</td>
            <td><strong>Matrículas:</strong> {{ $totals['enrollments'] }}</td>
            <td><strong>Total matriculado:</strong> ${{ number_format($totals['total_amount'], 2, ',', '.') }}</td>
            <td><strong>Mora aplicada:</strong> ${{ number_format($totals['late_fee_applied'], 2, ',', '.') }}</td>
            <td><strong>Total pagado:</strong> ${{ number_format($totals['paid_amount'], 2, ',', '.') }}</td>
            <td><strong>Mora pendiente:</strong> ${{ number_format($totals['late_fee_pending'], 2, ',', '.') }}</td>
            <td><strong>Saldo pendiente:</strong> ${{ number_format($totals['pending_amount'], 2, ',', '.') }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Documento</th>
                <th>Códigos</th>
                <th>Período</th>
                <th>Registros</th>
                <th class="number">Total matrícula</th>
                <th class="number">Mora aplicada</th>
                <th class="number">Pagado</th>
                <th class="number">Mora pendiente</th>
                <th class="number">Saldo pendiente</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $row['student_name'] }}</td>
                    <td>{{ $row['document'] }}</td>
                    <td>{{ $row['codes'] ?: 'N/A' }}</td>
                    <td>{{ $row['period'] }}</td>
                    <td>{{ $row['duplicate_count'] }} estudiante(s) / {{ $row['enrollment_count'] }} matrícula(s)</td>
                    <td class="number">${{ number_format($row['total_amount'], 2, ',', '.') }}</td>
                    <td class="number">${{ number_format($row['late_fee_applied'], 2, ',', '.') }}</td>
                    <td class="number">${{ number_format($row['paid_amount'], 2, ',', '.') }}</td>
                    <td class="number">${{ number_format($row['late_fee_pending'], 2, ',', '.') }}</td>
                    <td class="number">${{ number_format($row['pending_amount'], 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td class="empty" colspan="10">No hay estudiantes para los filtros seleccionados.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
