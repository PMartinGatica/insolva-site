@extends('layouts.app')

@section('title', 'Blog - INSOLVA | Recursos y Artículos sobre Optimización Industrial')
@section('description', 'Blog de INSOLVA con artículos, recursos y guías sobre optimización de procesos industriales, metodologías Lean y mejores prácticas.')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-insolva-dark-blue to-insolva-medium-blue text-white py-20">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-6">
                Blog & Recursos
            </h1>
            <p class="text-xl text-insolva-dark-blue max-w-3xl mx-auto">
                Artículos, guías y recursos sobre optimización de procesos industriales, 
                metodologías Lean y mejores prácticas del sector.
            </p>
        </div>
    </div>
</section>

<!-- Coming Soon -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto">
            <div class="text-6xl mb-8">📚</div>
            <h2 class="text-3xl font-bold text-insolva-dark mb-6">Próximamente</h2>
            <p class="text-xl text-insolva-gray mb-8">
                Estamos preparando contenido valioso sobre optimización industrial, 
                estudios de caso y mejores prácticas para compartir contigo.
            </p>
            
            <div class="bg-gray-50 rounded-lg p-8 mb-8">
                <h3 class="text-xl font-semibold text-insolva-dark mb-4">¿Qué encontrarás próximamente?</h3>
                <ul class="text-left space-y-2 text-insolva-gray">
                    <li>✅ Guías de implementación Lean</li>
                    <li>✅ Casos de estudio detallados</li>
                    <li>✅ Herramientas descargables</li>
                    <li>✅ Webinars y recursos multimedia</li>
                    <li>✅ Tendencias en automatización industrial</li>
                </ul>
            </div>

            <a href="{{ route('contacto') }}" class="btn-primary">
                📧 Notifícame cuando esté listo
            </a>
        </div>
    </div>
</section>

@endsection
