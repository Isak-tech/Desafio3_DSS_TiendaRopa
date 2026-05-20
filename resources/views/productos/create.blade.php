@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6">Añadir Prenda al Catálogo</h1>

    <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nombre de la Prenda:</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border p-2 rounded">
            @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Descripción:</label>
            <textarea name="descripcion" class="w-full border p-2 rounded">{{ old('descripcion') }}</textarea>
            @error('descripcion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Precio ($):</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio') }}" class="w-full border p-2 rounded">
                @error('precio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Stock (Unidades):</label>
                <input type="number" name="stock" value="{{ old('stock') }}" class="w-full border p-2 rounded">
                @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Categoría:</label>
            <select name="categoria_id" class="w-full border p-2 rounded">
                <option value="">Selecciona una categoría...</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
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
                <input type="checkbox" name="tallas[]" value="{{ $talla->id }}" class="form-checkbox h-5 w-5 text-black">
                <span class="ml-2 text-gray-700">{{ $talla->nombre }}</span>
            </label>
        @endforeach
    </div>
    @error('tallas') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
</div>

        <div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Imagen de la prenda:</label>
    <input type="file" name="imagen" class="w-full border p-2 rounded bg-white">
    @error('imagen') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
</div>

        <button type="submit" class="w-full bg-black text-white font-bold py-3 rounded hover:bg-gray-800">
            Guardar Prenda
        </button>
    </form>
</div>
@endsection