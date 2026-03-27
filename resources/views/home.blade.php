
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-400 via-pink-500 to-red-500 flex items-center justify-center px-4">
    <div class="max-w-4xl mx-auto text-center text-white">
        <div class="animate-bounce mb-8">
            <svg class="w-32 h-32 mx-auto mb-8" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
        </div>
        <h1 class="text-7xl md:text-8xl font-black mb-8 bg-white bg-opacity-20 px-8 py-6 rounded-3xl backdrop-blur-md inline-block">
            UPEMOR
            <br>
            <span class="text-yellow-300 text-5xl md:text-6xl">Classroom</span>
        </h1>
        <p class="text-2xl md:text-3xl mb-12 opacity-90 max-w-2xl mx-auto leading-relaxed">
            Plataforma educativa moderna para UPEMOR
        </p>
        <div class="space-x-4">
            <a href="/login" class="inline-flex items-center px-12 py-6 bg-white text-purple-600 font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-2 transition-all duration-300 transform">
                Iniciar Sesión
                <svg class="w-6 h-6 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
            <a href="/register" class="inline-flex items-center px-12 py-6 bg-black bg-opacity-30 backdrop-blur-md text-white font-bold text-xl rounded-3xl hover:bg-opacity-50 transition-all duration-300">
                Registrarse
            </a>
        </div>
        <div class="mt-20 opacity-75">
            <p class="text-lg">Plataforma 100% local UPEMOR • Sin dependencias externas</p>
        </div>
    </div>
</div>
@endsection

