@extends('layouts.layout')

@section('title', 'Crear Usuario')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Título --}}
    <h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">Crear Nuevo Usuario</h1>

    {{-- Mensajes de error --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 max-w-md mx-auto">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario --}}
    <form action="{{ route('users.store') }}" method="POST" class="bg-white shadow rounded-lg p-6 max-w-md mx-auto">
        @csrf

        {{-- Nombre --}}
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-semibold mb-2">Nombre</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}"
                class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Introduce el nombre del usuario">
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="usuario@ejemplo.com">
        </div>

        {{-- Contraseña --}}
        <div class="mb-4">
            <label for="password" class="block text-gray-700 font-semibold mb-2">Contraseña</label>
            <input type="password" name="password" id="password"
                class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Introduce la contraseña">
        </div>

        

        {{-- Botones --}}
        <div class="flex justify-center space-x-4">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-semibold">
                Crear Usuario
            </button>
            <a href="{{ route('users.index') }}"
                class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded font-semibold">
                Cancelar
            </a>
        </div>
    </form>

</div>
@endsection
