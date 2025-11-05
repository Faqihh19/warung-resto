<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detailPesanan extends Model
{
    protected $table = 'detail_pesanans';
    protected $primaryKey = 'iddetail';
    protected $fillable = [
        'idpesanan',
        'idmenu',
        'jumlah',
        'iduser',
    ];
    public function pesanan()
    {
        // format: belongsTo(RelasiClass::class, 'foreign_key', 'owner_key')
        return $this->belongsTo(Pesanan::class, 'idpesanan', 'idpesanan');
    }


    public function menu()
    {
        return $this->belongsTo(Menu::class, 'idmenu', 'idmenu');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'id');
    }

}
