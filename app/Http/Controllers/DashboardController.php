<?php

namespace App\Http\Controllers;

use App\Models\Boleto;
use App\Models\Bus;
use App\Models\Empresa;
use App\Models\Pasajero;
use App\Models\Viaje;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $boletosPagados = Boleto::where('estado', 'PAGADO')->count();
        $viajesProgramados = Viaje::where('estado', 'PROGRAMADO')->count();
        $totalRecaudado = (float) Boleto::where('estado', 'PAGADO')->sum('monto_total');
        $recaudadoReservado = (float) Boleto::where('estado', 'RESERVADO')->sum('monto_total');
        $montoEmitido = (float) Boleto::sum('monto_total');
        $porcentajeCobrado = $montoEmitido > 0 ? (int) round($totalRecaudado / $montoEmitido * 100) : 0;

        $stats = [
            ['key' => 'pasajeros', 'label' => 'Pasajeros', 'value' => Pasajero::count(), 'hint' => 'Registrados', 'tone' => 'indigo'],
            ['key' => 'empresas', 'label' => 'Empresas', 'value' => Empresa::count(), 'hint' => 'Operando', 'tone' => 'sky'],
            ['key' => 'buses', 'label' => 'Buses', 'value' => Bus::count(), 'hint' => 'En flota', 'tone' => 'violet'],
            ['key' => 'viajes', 'label' => 'Viajes', 'value' => Viaje::count(), 'hint' => $viajesProgramados.' programados', 'tone' => 'amber'],
            ['key' => 'boletos', 'label' => 'Boletos', 'value' => Boleto::count(), 'hint' => $boletosPagados.' pagados', 'tone' => 'rose'],
            ['key' => 'recaudado', 'label' => 'Recaudado', 'value' => 'Bs '.number_format($totalRecaudado, 2), 'hint' => 'Solo boletos pagados', 'tone' => 'emerald'],
        ];

        $proximosViajes = Viaje::with('bus.empresa')
            ->whereIn('estado', ['PROGRAMADO', 'EN_CURSO'])
            ->orderBy('fecha_partida')
            ->orderBy('hora_salida')
            ->limit(5)
            ->get();

        $ultimasVentas = Boleto::with('viaje')
            ->withCount('detalles')
            ->orderByDesc('fecha_compra')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'proximosViajes',
            'ultimasVentas',
            'totalRecaudado',
            'recaudadoReservado',
            'porcentajeCobrado',
            'viajesProgramados',
            'boletosPagados'
        ));
    }
}
