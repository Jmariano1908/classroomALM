
@extends('layouts.app')

@section('content')
<div class="p-8">
<div class="max-w-7xl mx-auto">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 animate-pulse">
            {{ session('success') }}
        </div>
        @endif
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-red-500 bg-clip-text text-transparent">
                    Gestión de Alumnos
                </h1>
                <p class="text-xl text-gray-600 mt-2">Registra nuevos alumnos y consulta los existentes</p>
            </div>
            <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold">
                ← Dashboard
            </a>
        </div>

        <!-- Register Form -->
        <div class="grid lg:grid-cols-2 gap-8 mb-12">
            <div class="bg-white p-8 rounded-3xl shadow-2xl border border-purple-100">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">➕ Registrar Nuevo Alumno</h3>
                <form method="POST" action="{{ route('admin.students.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre completo</label>
                        <input type="text" name="name" required class="w-full p-4 border border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" required class="w-full p-4 border border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Contraseña temporal</label>
                        <input type="password" name="password" required class="w-full p-4 border border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-500">
                        <p class="text-xs text-gray-500 mt-1">El alumno cambiará su contraseña al primer login</p>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-blue-500 hover:from-green-600 hover:to-blue-600 text-white py-4 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all">
                        ➕ Crear Alumno
                    </button>
                </form>
            </div>

            <!-- Search Alumnos -->
            <div class="bg-white p-8 rounded-3xl shadow-2xl border border-purple-100">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">🔍 Consultar Alumnos</h3>
                <form method="GET" action="{{ route('admin.students.index') }}" class="mb-6">
                    <div class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre o email..." class="flex-1 p-4 border border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-500">
                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-4 rounded-xl font-semibold shadow-lg hover:shadow-xl">
                            Buscar
                        </button>
                    </div>
                </form>

                <!-- Alumnos list -->
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    @forelse($students as $student)
                        <div class="flex items-center justify-between p-4 bg-gray-50 hover:bg-white rounded-xl border border-gray-200 hover:border-purple-300 transition-all">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-semibold">
                                    {{ Str::upper(substr($student->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $student->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $student->email }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                {{ $student->role }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900">No hay alumnos</h3>
                            <p class="text-gray-500">Registra el primero usando el formulario</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

