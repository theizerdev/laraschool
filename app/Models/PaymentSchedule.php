<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Multitenantable;

class PaymentSchedule extends Model
{
    use HasFactory, Multitenantable;

    protected $fillable = [
        'matricula_id',
        'numero_cuota',
        'monto',
        'monto_pagado',
        'fecha_vencimiento',
        'estado',
        'empresa_id',
        'sucursal_id'
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'fecha_vencimiento' => 'date'
    ];

    protected $attributes = [
        'estado' => 'pendiente',
        'monto_pagado' => 0
    ];

    public function matricula()
    {
        return $this->belongsTo(Matricula::class);
    }

    public function pagoDetalles()
    {
        return $this->hasMany(PagoDetalle::class);
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopePagados($query)
    {
        return $query->where('estado', 'pagado');
    }

    public function scopeVencidos($query)
    {
        return $query->where('estado', 'pendiente')
            ->where('fecha_vencimiento', '<', now());
    }

    public function getSaldoPendienteAttribute()
    {
        return $this->monto - $this->monto_pagado;
    }

    public function getRecargoMorosidadAttribute()
    {
        return max(0, $this->recargo_aplicado - $this->recargo_pagado);
    }

    public function getRecargoAplicadoAttribute()
    {
        if ($this->recargo_pagado > 0) {
            return LatePaymentRule::FIXED_LATE_FEE;
        }

        if (!$this->fecha_vencimiento || $this->saldo_pendiente <= 0.01 || $this->fecha_vencimiento >= now()) {
            return 0;
        }

        $rule = LatePaymentRule::query()
            ->where('activo', true)
            ->where('empresa_id', $this->empresa_id)
            ->where('sucursal_id', $this->sucursal_id)
            ->first();

        $diasVencido = $this->fecha_vencimiento->diffInDays(now());
        if ($rule && $diasVencido <= $rule->dias_gracia) {
            return 0;
        }

        return LatePaymentRule::FIXED_LATE_FEE;
    }

    public function getRecargoPagadoAttribute()
    {
        if ($this->relationLoaded('pagoDetalles')) {
            return (float) $this->pagoDetalles
                ->filter(fn ($detalle) => $detalle->pago?->estado === 'aprobado'
                    && $detalle->conceptoPago?->nombre === 'Recargo por Mora')
                ->sum('subtotal');
        }

        return (float) $this->pagoDetalles()
            ->whereHas('pago', fn ($query) => $query->where('estado', 'aprobado'))
            ->whereHas('conceptoPago', fn ($query) => $query->where('nombre', 'Recargo por Mora'))
            ->sum('subtotal');
    }

    public function getMontoConRecargoAttribute()
    {
        return $this->saldo_pendiente + $this->recargo_morosidad;
    }

    public function getEstaPagadoAttribute()
    {
        return $this->monto_pagado >= $this->monto;
    }

    /**
     * Sincroniza el monto pagado desde los pagos reales aprobados
     * y actualiza el estado de la cuota según corresponda
     */
    public function syncPaidAmountFromPayments()
    {
        // Sumar todos los pagos aprobados asociados a esta cuota
        $totalPagado = $this->pagoDetalles()
            ->whereHas('pago', function ($query) {
                $query->where('estado', 'aprobado');
            })
            ->whereDoesntHave('conceptoPago', function ($query) {
                $query->where('nombre', 'Recargo por Mora');
            })
            ->sum('subtotal');

        $this->monto_pagado = $totalPagado;
        
        // Actualizar estado según corresponda
        if ($this->esta_pagado) {
            $this->estado = 'pagado';
        } elseif ($this->fecha_vencimiento < now() && $this->estado !== 'pagado') {
            $this->estado = 'vencido';
        } else {
            $this->estado = 'pendiente';
        }

        $this->save();
        
        return $totalPagado;
    }

    /**
     * Boot method para manejar eventos del modelo
     * Se asegura de actualizar automáticamente el estado de la cuota
     * cuando se registran nuevos pagos
     */
    protected static function boot()
    {
        parent::boot();

        // Cuando se crea un pago detalle, actualizar la cuota correspondiente
        static::created(function ($schedule) {
            $schedule->syncPaidAmountFromPayments();
        });

        // También podríamos escuchar eventos updating/updated si necesitamos
        // manejar cambios en los pagos existentes
    }
}
