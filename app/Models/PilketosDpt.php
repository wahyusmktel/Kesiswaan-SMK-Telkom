<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Picqer\Barcode\BarcodeGeneratorSVG;

class PilketosDpt extends Model
{
    use HasFactory;

    protected $table = 'pilketos_dpts';
    protected $guarded = ['id'];

    protected $casts = [
        'waktu_memilih' => 'datetime',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PilketosPeriode::class, 'pilketos_periode_id');
    }

    public function masterSiswa(): BelongsTo
    {
        return $this->belongsTo(MasterSiswa::class, 'master_siswa_id');
    }

    public function masterGuru(): BelongsTo
    {
        return $this->belongsTo(MasterGuru::class, 'master_guru_id');
    }

    public static function generateUniqueBarcodeToken(): string
    {
        do {
            $token = '26' . str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
        } while (static::where('barcode_token', $token)->exists());

        return $token;
    }

    /**
     * Generate 1D Code 128 Barcode as inline SVG
     */
    public function getBarcodeSvgAttribute(): string
    {
        try {
            $generator = new BarcodeGeneratorSVG();
            return $generator->getBarcode($this->barcode_token, $generator::TYPE_CODE_128, 2, 60);
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * Generate 1D Code 128 Barcode as crisp monochrome PNG (base64) for 58mm thermal printers
     */
    public function getThermalBarcodePngAttribute(): string
    {
        try {
            $generator = new BarcodeGeneratorPNG();
            $png = $generator->getBarcode($this->barcode_token, $generator::TYPE_CODE_128, 2, 52, [0, 0, 0]);
            return base64_encode($png);
        } catch (\Throwable $e) {
            return '';
        }
    }
}
