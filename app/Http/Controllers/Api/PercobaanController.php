<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Perangkat;
use App\Models\Trial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PercobaanController extends Controller
{
    /** Pembacaan yang masuk saat tidak ada trial aktif, terbaru dulu. */
    public function tanpaNama(): JsonResponse
    {
        return response()->json(['percobaan' => Perangkat::utama()->pembacaanTanpaNama()]);
    }

    /** Alat IoT mengirim satu hasil pembacaan sensor (pH dan suhu wajib; TDS dan kekeruhan opsional). */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ph' => ['required', 'numeric', 'between:0,14'],
            // Boleh kosong: alat yang belum punya sensornya tidak boleh mengirim angka palsu.
            'tds' => ['nullable', 'numeric', 'min:0'],
            'kekeruhan' => ['nullable', 'numeric', 'min:0'],
            'suhu' => ['required', 'numeric', 'between:-10,100'],
            // DHT11 (udara sekitar alat), opsional. Rentang DHT11: 0–50 °C, 20–90 %RH.
            'suhu_ruang' => ['nullable', 'numeric', 'between:-40,80'],
            'kelembapan' => ['nullable', 'numeric', 'between:0,100'],
            'diukur_pada' => ['nullable', 'date'],
        ]);

        $perangkat = Perangkat::utama();
        $perangkat->tandaiOnline();

        if (! $perangkat->menyala) {
            return response()->json(['message' => 'The device was turned off from the dashboard; the reading was not saved.'], 409);
        }

        // Cari trial aktif, jika ada.
        $activeTrial = Trial::where('perangkat_id', $perangkat->id)
            ->where('is_active', true)
            ->first();

        // Nomor percobaan dimulai dari 1 dalam setiap trial.
        $nomorBerikutnya = $activeTrial
            ? (int) $activeTrial->percobaan()->max('nomor') + 1
            : (int) $perangkat->percobaan()->whereNull('trial_id')->max('nomor') + 1;

        $percobaan = $perangkat->percobaan()->create([
            'trial_id' => $activeTrial?->id,
            'nomor' => $nomorBerikutnya,
            'diukur_pada' => isset($data['diukur_pada'])
                ? Carbon::parse($data['diukur_pada'], config('kualitas_air.zona_waktu'))->utc()
                : now(),
            'ph' => $data['ph'],
            'tds' => $data['tds'] ?? null,
            'kekeruhan' => $data['kekeruhan'] ?? null,
            'suhu' => $data['suhu'],
            'suhu_ruang' => $data['suhu_ruang'] ?? null,
            'kelembapan' => $data['kelembapan'] ?? null,
        ]);

        return response()->json(['percobaan' => $percobaan->untukDashboard()], 201);
    }
}
