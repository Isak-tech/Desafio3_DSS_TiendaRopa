<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pulk & Pull - Tienda Y2K</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-900 text-gray-100 font-sans">

    <nav class="bg-black border-b border-zinc-800 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            
            <a href="{{ route('productos.index') }}" class="flex items-center space-x-3 group">
                <img src="{{ asset('logo.png') }}" alt="Pulk & Pull Logo" class="h-10 w-10 object-cover rounded-full border-2 border-transparent group-hover:border-gray-500 transition">
                <span class="text-2xl font-bold tracking-widest uppercase text-white">Pulk & Pull</span>
            </a>
            
            <div class="flex items-center space-x-6">
                <a href="{{ route('productos.index') }}" class="text-sm font-bold tracking-wider uppercase text-gray-300 hover:text-white transition">
                    Catálogo
                </a>
                
                @if(!request()->routeIs('productos.index'))
                    <a href="{{ route('productos.create') }}" class="bg-white text-black px-4 py-2 rounded text-sm font-bold tracking-wider uppercase hover:bg-gray-200 transition">
                        + Añadir Prenda
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-8 p-4">
        @if(session('Bien hecho'))
            <div class="bg-green-500 text-white p-4 rounded-md mb-6 font-bold shadow-lg border border-green-400">
                {{ session('Bien hecho') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>