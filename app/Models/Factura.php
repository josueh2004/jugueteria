<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'facturas';
    
    protected $fillable = [
        'folio',
        'fecha',
        'idcliente',
        'idpedido',
        'idformapago',
        'idestado',
        'total',
        'observaciones',
        'archivo'  
    ];
    
    protected $casts = [
        'fecha' => 'date'
    ];
    
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'idcliente');
    }
    
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'idpedido');
    }
    
    public function formaPago()
    {
        return $this->belongsTo(FormaPago::class, 'idformapago');
    }
    
    public function estado()
    {
        return $this->belongsTo(EstadoFactura::class, 'idestado');
    }
    
}