<div class="mx-auto max-w-6xl">
    <x-page-header title="Dashboard" subtitle="Resumen general del negocio" icon="home" />

    {{-- KPIs principales --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">Autos disponibles</div>
            <div class="mt-1 text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $autosDisponibles }}</div>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">Autos alquilados</div>
            <div class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $autosAlquilados }}</div>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">Alquileres vigentes</div>
            <div class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $alquileresActivos }}</div>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">Clientes</div>
            <div class="mt-1 text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $clientesTotal }}</div>
        </div>
    </div>

    @isset($ingresosMes)
        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">Ingresos del mes</div>
                <div class="mt-1 text-2xl font-bold text-emerald-600 dark:text-emerald-400">${{ number_format($ingresosMes, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">Egresos del mes</div>
                <div class="mt-1 text-2xl font-bold text-rose-600 dark:text-rose-400">${{ number_format($egresosMes, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">Resultado del mes</div>
                <div @class([
                    'mt-1 text-2xl font-bold',
                    'text-emerald-600 dark:text-emerald-400' => $resultadoMes >= 0,
                    'text-rose-600 dark:text-rose-400' => $resultadoMes < 0,
                ])>${{ number_format($resultadoMes, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="text-xs font-semibold uppercase tracking-wide text-gray-400">Caja</div>
                @if ($cajaSesionAbierta)
                    <div class="mt-1 flex items-center gap-1.5 text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Abierta
                    </div>
                @else
                    <div class="mt-1 flex items-center gap-1.5 text-2xl font-bold text-gray-400">
                        <span class="h-2.5 w-2.5 rounded-full bg-gray-400"></span> Cerrada
                    </div>
                @endif
            </div>
        </div>
    @endisset

    {{-- Alertas / próximas acciones --}}
    @if (isset($proximasDevoluciones) || isset($vencimientosProximos) || isset($autosProximoService) || isset($clientesConSaldo) || isset($proveedoresConSaldo))
        <h2 class="mt-8 mb-3 text-sm font-bold text-gray-500 dark:text-gray-400">Necesita tu atención</h2>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            @isset($proximasDevoluciones)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-gray-100">
                            <x-heroicon-o-key class="h-4 w-4 text-amber-500" /> Devoluciones próximas (7 días)
                        </h3>
                        <a href="{{ route('alquileres.index') }}" class="text-xs font-medium text-amber-600 hover:underline dark:text-amber-400">Ver todas</a>
                    </div>
                    @forelse ($proximasDevoluciones as $alquiler)
                        <div class="flex items-center justify-between py-1.5 text-sm">
                            <span class="text-gray-700 dark:text-gray-300">{{ $alquiler->auto->patente }} — {{ $alquiler->cliente->nombre }}</span>
                            <span class="text-xs text-gray-400">{{ $alquiler->fecha_fin->format('d/m') }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Nada para los próximos 7 días.</p>
                    @endforelse
                </div>
            @endisset

            @isset($vencimientosProximos)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-gray-100">
                            <x-heroicon-o-wrench class="h-4 w-4 text-amber-500" /> Vencimientos próximos (30 días)
                        </h3>
                        <a href="{{ route('gastos.seguros') }}" class="text-xs font-medium text-amber-600 hover:underline dark:text-amber-400">Ver más</a>
                    </div>
                    @forelse ($vencimientosProximos as $vencimiento)
                        <div class="flex items-center justify-between py-1.5 text-sm">
                            <span class="text-gray-700 dark:text-gray-300">{{ $vencimiento['tipo'] }} — {{ $vencimiento['auto']?->patente ?? '—' }}</span>
                            <span class="text-xs text-gray-400">{{ \Illuminate\Support\Carbon::parse($vencimiento['vence'])->format('d/m') }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Nada para los próximos 30 días.</p>
                    @endforelse
                </div>
            @endisset

            @isset($autosProximoService)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-gray-100">
                            <x-heroicon-o-truck class="h-4 w-4 text-amber-500" /> Service próximo
                        </h3>
                        <a href="{{ route('autos.index') }}" class="text-xs font-medium text-amber-600 hover:underline dark:text-amber-400">Ver autos</a>
                    </div>
                    @forelse ($autosProximoService as $auto)
                        <div class="flex items-center justify-between py-1.5 text-sm">
                            <span class="text-gray-700 dark:text-gray-300">{{ $auto->patente }}</span>
                            <span @class([
                                'text-xs font-medium',
                                'text-rose-500' => $auto->km_restantes <= 0,
                                'text-gray-400' => $auto->km_restantes > 0,
                            ])>{{ $auto->km_restantes <= 0 ? 'Vencido' : $auto->km_restantes.' km' }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Ningún auto cerca del service.</p>
                    @endforelse
                </div>
            @endisset

            @if (isset($clientesConSaldo) || isset($proveedoresConSaldo))
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <h3 class="mb-3 flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-gray-100">
                        <x-heroicon-o-banknotes class="h-4 w-4 text-amber-500" /> Cuentas corrientes
                    </h3>
                    @isset($clientesConSaldo)
                        <div class="flex items-center justify-between py-1.5 text-sm">
                            <span class="text-gray-700 dark:text-gray-300">
                                <a href="{{ route('clientes.index') }}" class="hover:underline">Por cobrar</a>
                                ({{ $clientesConSaldo['cantidad'] }} cliente{{ $clientesConSaldo['cantidad'] === 1 ? '' : 's' }})
                            </span>
                            <span class="font-semibold text-emerald-600 dark:text-emerald-400">${{ number_format($clientesConSaldo['total'], 0, ',', '.') }}</span>
                        </div>
                    @endisset
                    @isset($proveedoresConSaldo)
                        <div class="flex items-center justify-between py-1.5 text-sm">
                            <span class="text-gray-700 dark:text-gray-300">
                                <a href="{{ route('proveedores.index') }}" class="hover:underline">Por pagar</a>
                                ({{ $proveedoresConSaldo['cantidad'] }} proveedor{{ $proveedoresConSaldo['cantidad'] === 1 ? '' : 'es' }})
                            </span>
                            <span class="font-semibold text-rose-600 dark:text-rose-400">${{ number_format($proveedoresConSaldo['total'], 0, ',', '.') }}</span>
                        </div>
                    @endisset
                </div>
            @endif
        </div>
    @endif

    {{-- Actividad reciente --}}
    @isset($ultimosAlquileres)
        <h2 class="mt-8 mb-3 text-sm font-bold text-gray-500 dark:text-gray-400">Últimos alquileres</h2>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
            @forelse ($ultimosAlquileres as $alquiler)
                <div class="flex items-center justify-between gap-4 border-b border-gray-100 px-5 py-3 text-sm last:border-0 dark:border-gray-800">
                    <div class="flex items-center gap-3">
                        <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $alquiler->auto->patente }}</span>
                        <span class="text-gray-500 dark:text-gray-400">{{ $alquiler->cliente->nombre }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span @class([
                            'inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold',
                            'bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400' => $alquiler->estado === 'Activo',
                            'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' => $alquiler->estado === 'Finalizado',
                        ])>{{ $alquiler->estado }}</span>
                        <span class="text-xs text-gray-400">{{ $alquiler->fecha_inicio->format('d/m/Y') }}</span>
                    </div>
                </div>
            @empty
                <p class="px-5 py-4 text-sm text-gray-400">Todavía no hay alquileres cargados.</p>
            @endforelse
        </div>
    @endisset
</div>
