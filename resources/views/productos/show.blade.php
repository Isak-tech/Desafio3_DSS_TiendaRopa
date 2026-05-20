@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 md:p-8 rounded-xl shadow-md border border-gray-100 mt-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <div class="bg-gray-50 rounded-xl overflow-hidden flex items-center justify-center h-96 border border-gray-100 shadow-inner">
            @if($producto->imagen)
                <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-full h-full object-cover">
            @else
                <div class="text-gray-400 font-medium flex flex-col items-center">
                    <svg class="w-14 h-14 mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>Sin imagen disponible</span>
                </div>
            @endif
        </div>

        <div class="flex flex-col justify-between">
            <div>
                <h1 class="text-3xl font-black text-gray-900 leading-tight mb-2 uppercase tracking-tight">
                    {{ $producto->nombre }}
                </h1>
                
                <div class="mb-6">
                    <span class="inline-block bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase border border-blue-100">
                        {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                    </span>
                </div>

                <div class="mb-6 border-t border-gray-100 pt-4">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Descripción de la prenda</h3>
                    <p class="text-gray-600 text-base leading-relaxed whitespace-pre-line">
                        {{ $producto->descripcion }}
                    </p>
                </div>
            </div>

            <div>
                <div class="bg-gray-50 p-4 rounded-xl flex justify-between items-center mb-6 border border-gray-100">
                    <div>
                        <span class="text-xs text-gray-400 block uppercase tracking-wider font-bold mb-0.5">Precio de lista</span>
                        <span class="text-3xl font-black text-green-600">${{ number_format($producto->precio, 2) }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-gray-400 block uppercase tracking-wider font-bold mb-0.5">Disponibilidad</span>
                        <span class="text-base font-bold text-gray-800 bg-white px-2.5 py-1 rounded-md border border-gray-200 inline-block">
                            {{ $producto->stock }} u.
                        </span>
                    </div>
                </div>

                <div class="flex space-x-4">
                    <a href="{{ route('productos.index') }}" class="flex-1 text-center bg-gray-100 text-gray-800 px-4 py-3 rounded-md font-bold hover:bg-gray-200 transition border border-gray-200">
                        Volver al catálogo
                    </a>
                    <a href="{{ route('productos.edit', $producto) }}" class="flex-1 text-center bg-black text-white px-4 py-3 rounded-md font-bold hover:bg-gray-800 transition shadow-sm">
                        Editar Detalles
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection