<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $isbn
 * @property string $judul
 * @property string $penulis
 * @property string $penerbit
 * @property int $tahun
 * @property int $kategori_id
 * @property int $harga
 * @property int $stok
 * @property string|null $deskripsi
 * @property string|null $gambar
 */
class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'isbn',
        'judul',
        'penulis',
        'penerbit',
        'tahun',
        'kategori_id',
        'harga',
        'stok',
        'deskripsi',
        'gambar',
    ];

    protected $casts = [
        'harga' => 'integer',
        'tahun' => 'integer',
        'stok' => 'integer',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'buku_id', 'id');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'buku_id', 'id');
    }
}
