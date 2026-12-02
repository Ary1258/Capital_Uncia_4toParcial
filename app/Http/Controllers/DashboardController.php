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
        $stats = [
            'Pasajeros' => Pasajero::count(),
            'Empresas' => Empresa::count(),
            'Buses' => Bus::count(),
            'Viajes' => Viaje::count(),
            'Boletos' => Boleto::count(),
            'Recaudado (Bs)' => number_format((float) Boleto::sum('monto_total'), 2),
        ];

        $proximosViajes = Viaje::with('bus.empresa')
            ->orderBy('fecha_partida')
            ->orderBy('hora_salida')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'proximosViajes'));
    }
}
