<?php

namespace App\Http\Controllers;

use App\Models\Perangkat;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $awal = Perangkat::utama()->dataDashboard() + [
            'sensor' => config('kualitas_air.sensor'),
            'url' => [
                'sinkron' => route('api.sinkron'),
                'daya' => route('api.daya'),
                'status' => route('api.status'),
                'tanpa_nama' => route('api.percobaan.tanpa-nama'),
                'trial_define' => route('api.trial.define'),
                'trial_start' => route('api.trial.start'),
                'trial_end' => route('api.trial.end'),
                'trial_history' => route('api.trial.history'),
                // ":id" diganti dengan id trial di dashboard.js.
                'trial_destroy' => str_replace('999999999', ':id', route('api.trial.destroy', ['trial' => 999999999])),
                'trial_show' => str_replace('999999999', ':id', route('api.trial.show', ['trial' => 999999999])),
            ],
        ];

        return view('dashboard', ['awal' => $awal]);
    }
}
