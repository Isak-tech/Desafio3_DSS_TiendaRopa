@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Editar Prenda: {{ $producto->nombre }}</h1>
        <a href="{{ route('productos.index') }}" class="text-gray-500 hover:underline">Volver</a>
    </div>

    <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
    
        @csrf
        @method('PUT') <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nombre de la Prenda:</label>
            <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" class="w-full border p-2 rounded">
            @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Descripción:</label>
            <textarea name="descripcion" class="w-full border p-2 rounded">{{ old('descripcion', $producto->descripcion) }}</textarea>
            @error('descripcion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Imagen de la prenda:</label>
    <input type="file" name="imagen" class="w-full border p-2 rounded bg-white">
    @error('imagen') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
</div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Precio ($):</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}" class="w-full border p-2 rounded">
                @error('precio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Stock (Unidades):</label>
                <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}" class="w-full border p-2 rounded">
                @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Categoría:</label>
            <select name="categoria_id" class="w-full border p-2 rounded">
                <option value="">Selecciona una categoría...</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ (old('categoria_id', $producto->categoria_id) == $categoria->id) ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
    <label class="block text-gray-700 font-bold mb-2">Tallas Disponibles:</label>
    <div class="flex flex-wrap gap-4">
        @foreach($tallas as $talla)
            <label class="inline-flex items-center">
                <input type="checkbox" name="tallas[]" value="{{ $talla->id }}" 
                    {{ in_array($talla->id, old('tallas', $producto->tallas->pluck('id')->toArray())) ? 'checked' : '' }}
                    class="form-checkbox h-5 w-5 text-black">
                <span class="ml-2 text-gray-700">{{ $talla->nombre }}</span>
            </label>
        @endforeach
    </div>
    @error('tallas') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
</div>

        <button type="submit" class="w-full bg-yellow-500 text-white font-bold py-3 rounded hover:bg-yellow-600">
            Actualizar Prenda
        </button>
    </form>
</div>
@endsection