<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    
    protected $fillable = [
        'numero',
        'idproducto',
        'cantidad',
        'precio_unitario',
        'subtotal'
    ];
    
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'idproducto');
    }
    
    public function factura()
    {
        return $this->hasOne(Factura::class, 'idpedido');
    }
    
    public function calcularSubtotal()
    {
        return $this->cantidad * $this->precio_unitario;
    }
}