@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-purple-100 to-yellow-50">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-2xl border border-purple-200">
        <div>
            <div class="mx-auto h-20 w-20 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center">
                <h2 class="text-3xl font-bold text-white">UC</h2>
            </div>
            <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900">
                Iniciar Sesión
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Accede con tus credenciales de UPEMOR Moodle
            </p>
        </div>
        <form class="mt-8 space-y-6" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Usuario Moodle
                    </label>

                    <input id="email" name="email" type="email" required 

                           class="appearance-none rounded-xl relative block w-full px-5 py-4 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-4 focus:ring-purple-500 focus:border-purple-500 @error('username') border-red-500 @enderror"
                           placeholder="Tu usuario de Moodle" value="{{ old('username') }}">
                    @error('username')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Contraseña
                    </label>
                    <input id="password" name="password" type="password" required 
                           class="appearance-none rounded-xl relative block w-full px-5 py-4 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-4 focus:ring-purple-500 focus:border-purple-500 @error('password') border-red-500 @enderror"
                           placeholder="Tu contraseña de Moodle">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox" 
                       class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                <label for="remember" class="ml-2 block text-sm text-gray-900">
                    Recordarme
                </label>
            </div>

            <button type="submit" 
                    class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-lg font-bold rounded-xl text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 focus:outline-none focus:ring-4 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-1 hover:shadow-2xl">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                </span>
                Entrar con Moodle
            </button>
        </form>

        <div class="text-center">
            <p class="text-xs text-gray-500">
                © {{ date('Y') }} UPEMOR. Plataforma integrada con Moodle.
            </p>
        </div>
    </div>
</div>
@endsection
