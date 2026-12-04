<?php

namespace App\Livewire;

use App\Models\Alquiler;
use App\Models\Auto;
use App\Models\Caja;
use App\Models\CajaSesion;
use App\Models\Cliente;
use App\Models\Poliza;
use App\Models\Proveedor;
use App\Models\Rto;
use App\Models\Seguro;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();

        $data = [
            'autosDisponibles' => Auto::where('estado', 'Disponible')->count(),
            'autosAlquilados' => Auto::where('estado', 'Alquilado')->count(),
            'alquileresActivos' => Alquiler::where('estado', 'Activo')->count(),
            'clientesTotal' => Cliente::count(),
        ];

        if ($user->can('caja')) {
            $data += $this->resumenCaja();
        }

        if ($user->can('alquileres')) {
            $data += $this->resumenAlquileres();
        }

        if ($user->can('gastos')) {
            $data['vencimientosProximos'] = $this->vencimientosProximos();
            $data['autosProximoService'] = $this->autosProximoService();
        }

        if ($user->can('clientes')) {
            $data['clientesConSaldo'] = $this->saldoPendiente(Cliente::class);
        }

        if ($user->can('proveedores')) {
            $data['proveedoresConSaldo'] = $this->saldoPendiente(Proveedor::class);
        }

        return view('livewire.dashboard', $data);
    }

    /** @return array<string, mixed> */
    private function resumenCaja(): array
    {
        $inicioMes = now()->startOfMonth();
        $finMes = now()->endOfMonth();

        $ingresosMes = (float) Caja::where('tipo', 'Ingreso')->whereBetween('created_at', [$inicioMes, $finMes])->sum('monto');
        $egresosMes = (float) Caja::where('tipo', 'Egreso')->whereBetween('created_at', [$inicioMes, $finMes])->sum('monto');

        return [
            'ingresosMes' => $ingresosMes,
            'egresosMes' => $egresosMes,
            'resultadoMes' => $ingresosMes - $egresosMes,
            'cajaSesionAbierta' => CajaSesion::abierta(),
        ];
    }

    /** @return array<string, mixed> */
    private function resumenAlquileres(): array
    {
        $hoy = now()->toDateString();
        $en7Dias = now()->addDays(7)->toDateString();

        return [
            'proximasDevoluciones' => Alquiler::with(['auto', 'cliente'])
                ->where('estado', 'Activo')
                ->whereBetween('fecha_fin', [$hoy, $en7Dias])
                ->orderBy('fecha_fin')
                ->limit(5)
                ->get(),
            'ultimosAlquileres' => Alquiler::with(['auto', 'cliente'])
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    /** Seguros, pólizas y RTO que vencen en los próximos 30 días, mezclados y ordenados por fecha. */
    private function vencimientosProximos(): Collection
    {
        $hoy = now()->toDateString();
        $en30Dias = now()->addDays(30)->toDateString();

        $seguros = Seguro::with('auto')->whereBetween('vigencia_hasta', [$hoy, $en30Dias])->get()
            ->map(fn (Seguro $s) => ['tipo' => 'Seguro', 'auto' => $s->auto, 'vence' => $s->vigencia_hasta, 'detalle' => $s->nombre]);

        $polizas = Poliza::with('auto')->whereBetween('vigencia_hasta', [$hoy, $en30Dias])->get()
            ->map(fn (Poliza $p) => ['tipo' => 'Póliza', 'auto' => $p->auto, 'vence' => $p->vigencia_hasta, 'detalle' => $p->empresa]);

        $rtos = Rto::with('auto')->whereBetween('fecha_fin', [$hoy, $en30Dias])->get()
            ->map(fn (Rto $r) => ['tipo' => 'RTO', 'auto' => $r->auto, 'vence' => $r->fecha_fin, 'detalle' => $r->empresa]);

        return $seguros->concat($polizas)->concat($rtos)->sortBy('vence')->take(5)->values();
    }

    /** A 1000km o menos del cambio de aceite programado (o ya pasado) — mismo criterio que Reportes. */
    private function autosProximoService(): EloquentCollection
    {
        return Auto::whereNotNull('cambio_aceite')
            ->get()
            ->map(function (Auto $auto) {
                $auto->km_restantes = $auto->cambio_aceite - $auto->kilometros;

                return $auto;
            })
            ->filter(fn (Auto $auto) => $auto->km_restantes <= 1000)
            ->sortBy('km_restantes')
            ->values();
    }

    /**
     * Cantidad de clientes/proveedores con saldo (Cargo − Pago) positivo, y el total adeudado.
     *
     * @return array{cantidad: int, total: float}
     */
    private function saldoPendiente(string $modelo): array
    {
        $conSaldo = $modelo::query()
            ->withSum(['ctaCte as cargos' => fn ($q) => $q->where('tipo', 'Cargo')], 'importe')
            ->withSum(['ctaCte as pagos' => fn ($q) => $q->where('tipo', 'Pago')], 'importe')
            ->get()
            ->map(fn ($m) => (float) ($m->cargos ?? 0) - (float) ($m->pagos ?? 0))
            ->filter(fn (float $saldo) => $saldo > 0);

        return [
            'cantidad' => $conSaldo->count(),
            'total' => $conSaldo->sum(),
        ];
    }
}
