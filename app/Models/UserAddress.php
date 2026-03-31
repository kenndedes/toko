<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $fillable = [
        'user_id',
        'label',
        'nama_penerima',
        'nomor_telepon',
        'alamat_lengkap',
        'provinsi',
        'kota',
        'kecamatan',
        'kode_pos',
        'catatan',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAddressAttribute()
    {
        $address = $this->alamat_lengkap . ', ' . 
                   $this->kecamatan . ', ' . 
                   $this->kota . ', ' . 
                   $this->provinsi . ' ' . 
                   $this->kode_pos;
        
        if ($this->catatan) {
            $address .= ' (Catatan: ' . $this->catatan . ')';
        }
        
        return $address;
    }
}
