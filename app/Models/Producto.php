<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    
    protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'precio',
        'stock',
        'imagen',
        'en_promocion',
        'descuento',
        'precio_original'
    ];
    
    public function getPrecioConDescuentoAttribute()
    {
        if ($this->en_promocion && $this->descuento) {
            return $this->precio - ($this->precio * $this->descuento / 100);
        }
        return $this->precio;
    }
    
    
    public function getAhorroAttribute()
    {
        if ($this->en_promocion && $this->descuento) {
            return $this->precio * $this->descuento / 100;
        }
        return 0;
    }
    
    
    public static function getPromociones()
    {
        return self::where('en_promocion', true)->get();
    }
    
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'idproducto');
    }
}