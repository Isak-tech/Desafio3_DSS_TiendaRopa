<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Support\Facades\Storage;
use App\Models\Categoria;
use App\Http\Requests\SaveProductRequest; // Importamos tu Form Request
use Illuminate\Http\Request;
use App\Models\Talla;

class ProductController extends Controller
{
    // Mostrar todos los registros
    public function index()
    {
        // Traemos los productos junto con su categoría para optimizar consultas
        $productos = Producto::with('categoria')->get(); 
        return view('productos.index', compact('productos'));
    }

    // Mostrar el formulario de creación
    public function create()
    {
        $categorias  = Categoria::all(); // Necesitamos las categorías para el select del formulario
        $tallas = Talla::all(); // Necesitamos las tallas para el select del formulario
        return view('productos.create', compact('categorias', 'tallas'));
    }

    // Guardar el registro validado en la base de datos
    public function store(SaveProductRequest $request)
    {
        $datos = $request->validated(); // Tomamos los datos validados

        // Si el usuario subió una imagen...
        if ($request->hasFile('imagen')) {
            // Guardamos el archivo en la carpeta 'storage/app/public/ropa' y guardamos la ruta en el arreglo
            $datos['imagen'] = $request->file('imagen')->store('ropa', 'public');
        }

        $producto = Producto::create($datos);
        $producto->tallas()->attach($request->tallas); // Asociamos las tallas seleccionadas al producto    

        return redirect()->route('productos.index')->with('Bien hecho', '¡Prenda agregada a Pulk & Pull con éxito!');
    }

    // Mostrar un registro específico (Vista de detalle)
    public function show(Producto $producto)
    {
        // El $producto ya contiene toda la información de la base de datos gracias a Laravel
        return view('productos.show', compact('producto'));
    }

    // Mostrar el formulario de edición
    public function edit(Producto $producto)
    {
        $categorias = Categoria::all(); // Traemos las categorías para el select
        $tallas = Talla::all(); // Traemos las tallas para el select
        return view('productos.edit', compact('producto', 'categorias', 'tallas'));
    }

    // Actualizar el registro en la base de datos
    public function update(SaveProductRequest $request, Producto $producto)
    {
        $datos = $request->validated(); // Tomamos los datos validados

        // Verificamos si el usuario seleccionó una NUEVA imagen en el formulario de edición
        if ($request->hasFile('imagen')) {
            
            // Si el producto ya tenía una imagen vieja, la borramos del servidor
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }

            // Guardamos la imagen nueva y guardamos la nueva ruta en la base de datos
            $datos['imagen'] = $request->file('imagen')->store('ropa', 'public');
        }

        // Actualizamos la base de datos con los datos y la nueva imagen (si la hubo)
        $producto->update($datos);
        $producto->tallas()->sync($request->tallas); // Actualizamos las tallas asociadas al producto

        return redirect()->route('productos.index')->with('Bien hecho', '¡Prenda actualizada correctamente!');
    }

    // Eliminar registros
    public function destroy(Producto $producto)
    {
        $producto->delete(); // Borra el registro de la base de datos

        return redirect()->route('productos.index')->with('Bien hecho', 'Prenda eliminada del inventario.');
    }
}