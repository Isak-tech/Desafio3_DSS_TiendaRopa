@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-4xl font-extrabold tracking-tight text-white uppercase">
    Catálogo <span class="text-blue-500">Pulk & Pull</span>
</h1>
    <a href="{{ route('productos.create') }}" class="bg-black text-white px-5 py-2.5 rounded-md font-bold tracking-wide hover:bg-gray-800 transition shadow-sm">
        + Añadir Prenda
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
    @foreach($productos as $producto)
        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col">
            
            <div class="relative h-72 bg-gray-100 flex items-center justify-center overflow-hidden group">
                @if($producto->imagen)
                    <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                @else
                    <div class="text-gray-400 font-medium flex flex-col items-center">
                        <svg class="w-10 h-10 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Sin foto</span>
                    </div>
                @endif
                
                <div class="absolute top-3 right-3 bg-white/95 backdrop-blur text-black px-3 py-1.5 rounded-full text-sm font-black shadow-sm">
                    ${{ number_format($producto->precio, 2) }}
                </div>
            </div>

            <div class="p-5 flex flex-col flex-grow">
                <h2 class="text-lg font-bold text-gray-900 mb-1 truncate" title="{{ $producto->nombre }}">
                    {{ $producto->nombre }}
                </h2>
                <p class="text-sm text-gray-500 mb-4 line-clamp-2 flex-grow">
                    {{ $producto->descripcion }}
                </p>

                <div class="flex justify-between items-center mt-auto pt-4 border-t border-gray-100">
                    <a href="{{ route('productos.show', $producto) }}" class="text-sm font-bold text-black border-b-2 border-transparent hover:border-black transition">
                        Ver detalle
                    </a>
                    
                    <div class="flex space-x-4 items-center">
                        <a href="{{ route('productos.edit', $producto) }}" class="text-sm text-yellow-600 hover:text-yellow-700 font-semibold transition">
                            Editar
                        </a>
                        
                        <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="inline m-0 p-0" onsubmit="return confirm('¿Seguro que deseas eliminar esta prenda permanentemente?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-semibold transition">
                                Borrar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection