@extends('layouts.app')

@section('title', 'Metodología - INSOLVA | Proceso de Optimización Industrial')
@section('description', 'Conoce la metodología de trabajo de INSOLVA: Diagnóstico, Diseño, Implementación y Seguimiento. Proceso estructurado para garantizar resultados.')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-insolva-dark-blue to-insolva-medium-blue text-white py-20">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-6">
                Nuestra Metodología
            </h1>
            <p class="text-xl text-insolva-dark-blue max-w-3xl mx-auto">
                Un proceso estructurado y probado que garantiza resultados exitosos en cada proyecto de optimización.
            </p>
        </div>
    </div>
</section>

<!-- Methodology Steps -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            
            <!-- Step 1 -->
            <div class="flex flex-col md:flex-row items-center mb-16">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-20 h-20 flex items-center justify-center text-3xl font-bold mb-6 md:mb-0 md:mr-8">
                    1
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-2xl font-bold text-insolva-dark mb-4">Diagnóstico Integral</h3>
                    <p class="text-insolva-gray">
                        Realizamos un análisis profundo de la situación actual, identificando ineficiencias, 
                        cuellos de botella y oportunidades de mejora mediante observación directa, 
                        análisis de datos y entrevistas con el equipo.
                    </p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="flex flex-col md:flex-row-reverse items-center mb-16">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-20 h-20 flex items-center justify-center text-3xl font-bold mb-6 md:mb-0 md:ml-8">
                    2
                </div>
                <div class="flex-1 text-center md:text-right">
                    <h3 class="text-2xl font-bold text-insolva-dark mb-4">Diseño de Solución</h3>
                    <p class="text-insolva-gray">
                        Desarrollamos una solución personalizada basada en los hallazgos del diagnóstico. 
                        Creamos un plan detallado con objetivos específicos, métricas de éxito y 
                        cronograma de implementación.
                    </p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="flex flex-col md:flex-row items-center mb-16">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-20 h-20 flex items-center justify-center text-3xl font-bold mb-6 md:mb-0 md:mr-8">
                    3
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-2xl font-bold text-insolva-dark mb-4">Implementación</h3>
                    <p class="text-insolva-gray">
                        Ejecutamos la solución de manera gradual y controlada, capacitando al equipo, 
                        ajustando procesos y monitoreando el progreso. Garantizamos una transición 
                        suave y efectiva.
                    </p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="flex flex-col md:flex-row-reverse items-center">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-20 h-20 flex items-center justify-center text-3xl font-bold mb-6 md:mb-0 md:ml-8">
                    4
                </div>
                <div class="flex-1 text-center md:text-right">
                    <h3 class="text-2xl font-bold text-insolva-dark mb-4">Seguimiento y Mejora</h3>
                    <p class="text-insolva-gray">
                        Realizamos un seguimiento continuo de los resultados, ajustamos según sea necesario 
                        y establecemos procesos de mejora continua para garantizar la sostenibilidad 
                        de los cambios implementados.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
