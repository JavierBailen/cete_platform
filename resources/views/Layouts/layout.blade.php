<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CETEDEX Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans flex flex-col">

    {{-- Barra de navegación superior --}}
    <nav class="bg-gray-800 text-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xl font-bold">CETEDEX</a>
            <div class="space-x-4">
                <a href="{{ route('users.index') }}" class="hover:text-gray-300">Usuarios</a>
                <a href="#" class="hover:text-gray-300">Ensayos</a>
                <a href="#" class="hover:text-gray-300">Dispositivos</a>
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-gray-300">Cerrar sesión</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Contenido principal --}}
    <main class="flex-1 py-8 container mx-auto px-4">
        @yield('content')
    </main>

    {{-- Footer fijo al final --}}
    <footer class="bg-gray-800 text-white py-4 mt-auto">
        <div class="container mx-auto text-center text-sm">
            &copy; {{ date('Y') }} CETEDEX. Todos los derechos reservados.
        </div>
    </footer>

</body>
</html>
