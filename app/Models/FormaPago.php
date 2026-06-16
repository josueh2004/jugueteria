<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPago extends Model
{
    protected $table = 'formaspago';
    
    protected $fillable = ['nombre'];
    
    public function facturas()
    {
        return $this->hasMany(Factura::class, 'idformapago');
    }
}