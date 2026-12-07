<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Percobaan extends Model
{
    protected $table = 'percobaan';

    protected $fillable = ['perangkat_id', 'trial_id', 'nomor', 'diukur_pada', 'ph', 'tds', 'kekeruhan', 'suhu', 'suhu_ruang', 'kelembapan'];

    protected function casts(): array
    {
        return [
            'diukur_pada' => 'datetime',
            'ph' => 'float',
            'tds' => 'float',
            'kekeruhan' => 'float',
            'suhu' => 'float',
            'suhu_ruang' => 'float',
            'kelembapan' => 'float',
        ];
    }

    public function perangkat(): BelongsTo
    {
        return $this->belongsTo(Perangkat::class);
    }

    public function trial(): BelongsTo
    {
        return $this->belongsTo(Trial::class);
    }

    public function untukDashboard(): array
    {
        // format() sudah memakai nama bulan bahasa Inggris (sama dengan locale 'en'),
        // dan jauh lebih ringan daripada translatedFormat() untuk ribuan baris.
        $waktu = $this->diukur_pada->copy()->setTimezone(config('kualitas_air.zona_waktu'));

        return [
            'no' => $this->nomor,
            'tanggal' => $waktu->format('j M Y'),
            'jam' => $waktu->format('H:i'),
            'ph' => $this->ph,
            'tds' => $this->tds,
            'kekeruhan' => $this->kekeruhan,
            'suhu' => $this->suhu,
            'suhu_ruang' => $this->suhu_ruang,
            'kelembapan' => $this->kelembapan,
            'trial_id' => $this->trial_id,
        ];
    }
}
