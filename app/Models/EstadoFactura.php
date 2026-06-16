<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoFactura extends Model
{
    protected $table = 'estadofacturas';
    
    protected $fillable = ['nombre'];
    
    public function facturas()
    {
        return $this->hasMany(Factura::class, 'idestado');
    }
}