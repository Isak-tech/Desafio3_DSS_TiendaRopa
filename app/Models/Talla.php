<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Talla extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    // Relación: Una talla puede pertenecer a muchos productos 
    
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'talla_producto');
    }
}
