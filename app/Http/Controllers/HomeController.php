<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {

        $stats = Cache::remember('dashboard', 30, function () {
            return [
                'totalPacientes' => Paciente::activos()->count(),
                'totalCitasHoy' => Cita::hoy()->count(),
                'totalCitasCompletadasHoy' => Cita::hoy()
                    ->where('estado', 'completa')
                    ->count()
            ];
        });

        return view('dashboard', [
            'totalPacientes' => $stats['totalPacientes'],
            'totalCitasHoy' => $stats['totalCitasHoy'],
            'totalCitasCompletadasHoy' => $stats['totalCitasCompletadasHoy'],
        ]);
    }
}
