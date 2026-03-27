@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-white to-yellow-50 py-8">
    <div class="max-w-6xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white rounded-3xl shadow-2xl p-8 mb-8 border border-purple-100">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-red-500 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg">
                        {{ Str::upper(substr($subject->shortname, 0, 2)) }}
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-red-500 bg-clip-text text-transparent">
                            {{ $subject->name }}
                        </h1>
                        <p class="text-xl text-gray-600">{{ $subject->shortname }}</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <span class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-xl font-semibold text-sm">
                        ID Moodle: {{ $subject->moodle_course_id }}
                    </span>
                    <a href="#" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-xl font-semibold transition-all text-sm">
                        ↗️ Moodle
                    </a>
                </div>
            </div>
            
            @if($subject->summary)
                <div class="mt-8 p-6 bg-gradient-to-r from-gray-50 to-purple-50 rounded-2xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Descripción</h3>
                    <p class="text-gray-700 leading-relaxed">
                        {!! Str::limit(nl2br($subject->summary), 200) !!}
                    </p>
                </div>
            @endif
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-purple-100 mb-8">
            <div class="border-b border-purple-200">
                <nav class="-mb-px flex space-x-8">
                    <button class="tab-btn group py-4 px-1 border-b-2 font-semibold text-sm {{ request('tab') != 'materials' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Novedades
                    </button>
                    <button class="tab-btn group py-4 px-1 border-b-2 font-semibold text-sm {{ request('tab') == 'materials' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Trabajo en Clase
                    </button>
                </nav>
            </div>

            <div class="p-8">
                @if(request('tab') != 'materials')
                    <!-- Posts / Novedades -->
                    <div class="space-y-4">
                        @forelse($subject->posts()->latest()->take(10)->get() as $post)
                            <div class="bg-gray-50 hover:bg-white border border-gray-200 rounded-2xl p-6 transition-all hover:shadow-md">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="text-xl font-bold text-gray-900">{{ $post->title }}</h4>
                                    <span class="text-xs text-gray-500">
                                        {{ $post->created_at->format('d/m/Y') }}
                                    </span>
                                </div>
                                <p class="text-gray-700 leading-relaxed mb-4">{{ $post->content }}</p>
                                <div class="flex items-center text-xs text-gray-500">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    {{ $post->user->name ?? 'Usuario' }}
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-16">
                                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 0v6m0-6H5m14 0v6m0-6h-4m-2 5H9a1 1 0 01-1-1v-4a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1z"></path>
                                </svg>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Sin novedades</h3>
                                <p class="text-gray-500">Sé el primero en publicar un anuncio.</p>
                            </div>
                        @endforelse
                    </div>
                @else
                    <!-- Materials -->
                    <div class="space-y-4">
                        @forelse($subject->materials()->latest()->take(10)->get() as $material)
                            <div class="bg-gray-50 hover:bg-white border border-gray-200 rounded-2xl p-6 transition-all hover:shadow-md flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="text-xl font-bold text-gray-900 mb-2">{{ $material->title }}</h4>
                                    @if($material->type === 'link')
                                        <a href="{{ $material->url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium inline-flex items-center">
                                            🔗 Abrir link
                                            <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                        </a>
                                    @elseif($material->type === 'file')
                                        <span class="text-green-600 text-sm font-medium">📎 {{ basename($material->file_path) }}</span>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-500 ml-4">
                                    {{ $material->created_at->format('d/m') }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-16">
                                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Sin materiales</h3>
                                <p class="text-gray-500">Agrega archivos, links o videos para tu clase.</p>
                            </div>
                        @endforelse
                    </div>
                @endif
            </div>
        </div>
    </div>


        <!-- Add Student section for teachers -->
        @if(Auth::user()->role === 'teacher')
            <div class="bg-white rounded-3xl shadow-2xl p-8 border border-purple-100 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">➕ Agregar Alumno</h3>
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6">
                        {{ session('success') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('subjects.addStudent', $subject) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email del alumno</label>
                        <input type="email" name="email" required 
                               class="w-full p-4 border border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-500 focus:border-transparent"
                               placeholder="alumno@upemor.com">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-blue-500 hover:from-green-600 hover:to-blue-600 text-white py-4 px-8 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition-all">
                        ➕ Agregar Alumno al Curso
                    </button>
                </form>
            </div>
        @endif

        <!-- FAB only for teachers -->
        @if(Auth::user()->role === 'teacher')
            <button id="fab-create" class="fixed bottom-8 right-8 w-16 h-16 bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-purple-900 rounded-2xl shadow-2xl hover:shadow-3xl transition-all duration-200 flex items-center justify-center text-2xl font-bold z-50 hover:scale-110 active:scale-95" onclick="openCreateModal()">
                +
            </button>
        @endif


    <!-- Create Modal (basic) -->
    <div id="create-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-8 max-w-md w-full max-h-[90vh] overflow-y-auto shadow-2xl">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Crear Contenido</h3>
            <div class="space-y-4">
                <select id="content-type" class="w-full p-4 border border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-500 focus:border-transparent">
                    <option value="post">📢 Anuncio</option>
                    <option value="material-link">🔗 Link</option>
                    <option value="material-file">📎 Archivo</option>
                </select>
                <input id="content-title" placeholder="Título" class="w-full p-4 border border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-500">
                <textarea id="content-body" placeholder="Contenido / URL / Archivo..." class="w-full p-4 border border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-500 h-32"></textarea>
                <div class="flex gap-3 pt-4">
                    <button onclick="closeCreateModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-900 py-3 px-4 rounded-xl font-semibold transition-colors">
                        Cancelar
                    </button>
                    <button onclick="createContent()" class="flex-1 bg-gradient-to-r from-purple-500 to-red-500 hover:from-purple-600 hover:to-red-600 text-white py-3 px-4 rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl">
                        Publicar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('create-modal').classList.remove('hidden');
        }

        function closeCreateModal() {
            document.getElementById('create-modal').classList.add('hidden');
        }

        function createContent() {
            // TODO: AJAX post to controller
            alert('Contenido creado! (Implementar POST)');
            closeCreateModal();
            location.reload();
        }

        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const url = new URL(window.location);
                url.searchParams.set('tab', btn.textContent.trim() === 'Novedades' ? '' : 'materials');
                window.location = url;
            });
        });
    </script>
@endsection
