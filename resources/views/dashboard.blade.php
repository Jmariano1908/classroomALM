@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">Bienvenido, {{ Auth::user()->name }}!</h1>
                    <p class="text-xl text-gray-600 mt-2">Rol: <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-medium">{{ Auth::user()->role }}</span></p>
                    @if(Auth::user()->role == 'admin')
                        <a href="/admin/students" class="inline-flex items-center mt-2 px-6 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all">
                            Gestión Alumnos
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </a>
                    @endif
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-4 md:mt-0">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-semibold transition-colors">
                        Cerrar Sesión
                    </button>
                </form>
            </div>


<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all cursor-pointer group hover:from-purple-600 hover:to-purple-700" onclick="window.location.href='{{ route('teacher.courses') }}'">
                <h3 class="text-2xl font-bold text-white mb-4 group-hover:scale-105 transition-transform">@if(Auth::user()->role == 'admin') Gestión Cursos @else Mis Cursos @endif</h3>
                <p class="text-purple-100 text-lg">Cursos del semestre</p>

                <div class="mt-4 opacity-75">
                    <svg class="w-8 h-8 text-white mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all">
                <h3 class="text-2xl font-bold text-yellow-800 mb-4">Actividad Reciente</h3>
                <p class="text-gray-700">Próximamente: Tareas y foros de Moodle.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all">
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Perfil</h3>

                <p>ID: {{ Auth::user()->id }}</p>

            </div>
        </div>
    </div>
</div>
@endsection
