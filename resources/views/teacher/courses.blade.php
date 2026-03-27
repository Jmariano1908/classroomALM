@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-red-500 bg-clip-text text-transparent">
                    Mis Materias
                </h1>
                <p class="text-xl text-gray-600 mt-2">Gestiona tus cursos de Moodle</p>
            </div>
            <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold transition-all">
                ← Dashboard
            </a>
        </div>

        @if($subjects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($subjects as $subject)
                    <div class="group bg-white hover:bg-purple-50 border-2 border-purple-100 hover:border-purple-300 rounded-2xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden">
                        <div class="flex items-start justify-between mb-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-red-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                    {{ Str::upper(substr($subject->shortname, 0, 2)) }}
                                </div>
                                <div class="cursor-pointer" onclick="window.location.href = '/subjects/{{ $subject->id }}'">
                                    <h3 class="text-xl font-bold text-gray-900 group-hover:text-purple-800 transition-colors">
                                        {{ $subject->name }}
                                    </h3>
                                    <p class="text-sm text-gray-500">{{ $subject->shortname }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                                {{ $subject->moodle_course_id }}
                            </span>
                        </div>

                        <div class="bg-gradient-to-r from-gray-50 to-purple-50 p-4 rounded-xl mb-6">
                            <p class="text-gray-700 text-sm leading-relaxed">
                                {!! Str::limit(strip_tags($subject->summary ?? 'Sin descripción'), 120) !!}
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">
                                Moodle Sync
                            </span>
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                Activo
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <div class="mx-auto h-24 w-24 bg-gray-100 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 0v6m0-6H5m14 0v6m0-6h-4m-2 5H9a1 1 0 01-1-1v-4a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">No hay materias</h3>
                <p class="text-lg text-gray-600 mb-8">Tus materias se sincronizarán automáticamente desde Moodle.</p>
                <button onclick="location.reload()" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-xl font-semibold transition-all">
                    Actualizar
                </button>
            </div>
        @endif
    </div>
</div>
@endsection
