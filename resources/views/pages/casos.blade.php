@extends('layouts.app')

@section('title', 'Casos de Éxito - INSOLVA | Proyectos de Optimización Industrial')
@section('description', 'Descubre los casos de éxito de INSOLVA en optimización de procesos industriales. Resultados reales y mejoras medibles en empresas de Argentina.')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-insolva-dark-blue to-insolva-medium-blue text-white py-20">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-6">
                Casos de Éxito
            </h1>
            <p class="text-xl text-insolva-dark-blue max-w-3xl mx-auto">
                Descubre cómo hemos transformado operaciones industriales con resultados concretos y medibles.
            </p>
        </div>
    </div>
</section>

<!-- Cases Section -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="section-title">Proyectos Destacados</h2>
            <p class="text-xl text-insolva-gray max-w-3xl mx-auto">
                Cada proyecto es único, pero todos comparten algo en común: resultados excepcionales.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Caso 1 -->
            <div class="card">
                <div class="bg-gray-200 h-48 rounded-lg mb-6 flex items-center justify-center">
                    <span class="text-gray-500">📊 Imagen del proyecto</span>
                </div>
                <h3 class="text-xl font-bold text-insolva-dark mb-3">Optimización de Línea de Producción</h3>
                <p class="text-insolva-gray mb-4">
                    Rediseño completo del layout productivo resultando en 35% de reducción de tiempos y 20% menos de desperdicios.
                </p>
                <div class="flex justify-between text-sm text-insolva-dark-blue font-medium">
                    <span>📈 +35% Eficiencia</span>
                    <span>💰 -20% Costos</span>
                </div>
            </div>

            <!-- Caso 2 -->
            <div class="card">
                <div class="bg-gray-200 h-48 rounded-lg mb-6 flex items-center justify-center">
                    <span class="text-gray-500">⚙️ Imagen del proyecto</span>
                </div>
                <h3 class="text-xl font-bold text-insolva-dark mb-3">Automatización de Inventarios</h3>
                <p class="text-insolva-gray mb-4">
                    Sistema de gestión automatizado que redujo errores en un 90% y optimizó el capital de trabajo.
                </p>
                <div class="flex justify-between text-sm text-insolva-dark-blue font-medium">
                    <span>📉 -90% Errores</span>
                    <span>🎯 Control Total</span>
                </div>
            </div>

            <!-- Caso 3 -->
            <div class="card">
                <div class="bg-gray-200 h-48 rounded-lg mb-6 flex items-center justify-center">
                    <span class="text-gray-500">🏆 Imagen del proyecto</span>
                </div>
                <h3 class="text-xl font-bold text-insolva-dark mb-3">Certificación ISO 9001</h3>
                <p class="text-insolva-gray mb-4">
                    Acompañamiento integral para obtener certificación ISO 9001 en tiempo récord de 8 meses.
                </p>
                <div class="flex justify-between text-sm text-insolva-dark-blue font-medium">
                    <span>✅ Certificado</span>
                    <span>⏱️ 8 meses</span>
                </div>
            </div>

        </div>

        <div class="text-center mt-12">
            <p class="text-insolva-gray mb-6">
                ¿Quieres conocer más detalles sobre nuestros proyectos?
            </p>
            <a href="{{ route('contacto') }}" class="btn-primary">
                📞 Solicitar Casos Detallados
            </a>
        </div>
    </div>
</section>

@endsection
