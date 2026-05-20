<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;

    // Protegemos la asignación masiva de datos 
    protected $fillable = ['nombre', 'descripcion', 'imagen','precio', 'categoria_id', 'stock'];

    // Relación: Un producto pertenece a una categoría 
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Relación: Un producto puede tener muchas tallas 
    public function tallas()
    {
        return $this->belongsToMany(Talla::class, 'talla_producto');
    }
}
