<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    /** @use HasFactory<\Database\Factories\BarangFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'barangs';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'harga_beli',
        'harga_jual',
        'kategori_id',
        'satuan',
        'deskripsi',
        'stok',
    ];

    protected $casts = [
        'harga_beli' => 'float',
        'harga_jual' => 'float',
        'stok' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($barang) {
            if (empty($barang->kode_barang)) {
                $latest = static::withTrashed()->orderBy('id', 'desc')->first();
                if (!$latest) {
                    $number = 1;
                } else {
                    // Ekstrak angka dari kode barang terakhir (misal BRG-005 -> 5)
                    $lastNumber = (int) substr($latest->kode_barang, 4);
                    $number = $lastNumber + 1;
                }
                
                // Format BRG-XXX dengan minimal 3 digit padding
                $barang->kode_barang = 'BRG-' . str_pad($number, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
