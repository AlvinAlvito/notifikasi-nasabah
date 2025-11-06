<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Nasabah extends Model
{
    use HasFactory;

    protected $table = 'nasabahs';

    protected $fillable = [
        'no_sbg',
        'nama',
        'email',
        'no_wa',
        'tanggal_kredit',
        'tanggal_jatuh_tempo',
        'reminder_at',
        'reminder_sent_at',
    ];

    protected $casts = [
        'tanggal_kredit' => 'datetime',
        'tanggal_jatuh_tempo' => 'datetime',
        'reminder_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Otomatis set reminder_at = tanggal_jatuh_tempo - 72 jam
     * saat create/update jika reminder_at belum diset atau
     * tanggal_jatuh_tempo berubah.
     */
    protected static function booted(): void
    {
        static::saving(function (Nasabah $model) {
            // Pastikan timezone konsisten
            $tz = config('app.timezone', 'Asia/Jakarta');

            // Jika belum ada reminder_at, hitung dari tanggal_jatuh_tempo
            // atau jika tanggal_jatuh_tempo berubah, refresh reminder_at
            if ($model->isDirty('tanggal_jatuh_tempo') || empty($model->reminder_at)) {
                if (!empty($model->tanggal_jatuh_tempo)) {
                    $jatuhTempo = $model->tanggal_jatuh_tempo instanceof \DateTimeInterface
                        ? Carbon::instance($model->tanggal_jatuh_tempo)->timezone($tz)
                        : Carbon::parse($model->tanggal_jatuh_tempo, $tz);

                    // Kurangi 72 jam
                    $model->reminder_at = (clone $jatuhTempo)->subHours(72);
                }
            }
        });
    }

    /** Helper akses tanggal jatuh tempo berformat lokal */
    public function getTanggalJatuhTempoFormattedAttribute(): string
    {
        $tz = config('app.timezone', 'Asia/Jakarta');
        return optional($this->tanggal_jatuh_tempo)
            ? $this->tanggal_jatuh_tempo->timezone($tz)->translatedFormat('d F Y H:i')
            : '-';
    }
}
