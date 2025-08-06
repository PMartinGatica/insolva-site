@extends('layouts.app')

@section('title', 'INSOLVA - Optimización de Procesos Industriales | Ushuaia, Tierra del Fuego')
@section('description', 'Transformamos operaciones industriales para maximizar eficiencia y rentabilidad. Especialistas en automatización, certificaciones ISO y digitalización en Ushuaia.')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-insolva-dark-blue to-insolva-medium-blue text-white">
    <div class="container mx-auto px-4 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Content -->
            <div>
                <h1 class="text-4xl md:text-6xl font-bold font-heading mb-6">
                    Optimizamos tus 
                    <span class="text-insolva-turquoise">procesos industriales</span>
                </h1>
                <p class="text-xl mb-8 text-insolva-dark-blue">
                    Transformamos operaciones para maximizar eficiencia, reducir costos y garantizar calidad. 
                    Desde Ushuaia para toda Argentina.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('servicios') }}" class="btn-secondary">
                        🔧 Ver Servicios
                    </a>
                    <a href="{{ route('contacto') }}" class="border-2 border-white text-white hover:bg-white hover:text-insolva-dark-blue font-semibold py-3 px-6 rounded-lg transition-all duration-200">
                        💬 Consulta Gratuita
                    </a>
                </div>
            </div>
            
            <!-- Hero Image -->
            <div class="text-center">
                <img src="{{ asset('image/insolvalogo.png') }}" alt="INSOLVA - Optimización de Procesos Industriales" class="w-full max-w-lg mx-auto">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-insolva-light-gray">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <!-- Stat 1 -->
            <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-xl transition-shadow duration-300 border-t-4 border-insolva-green">
                <div class="text-4xl font-bold text-insolva-green mb-2">15+</div>
                <p class="text-insolva-gray font-medium">Años de Experiencia</p>
            </div>
            <!-- Stat 2 -->
            <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-xl transition-shadow duration-300 border-t-4 border-insolva-turquoise">
                <div class="text-4xl font-bold text-insolva-turquoise mb-2">100+</div>
                <p class="text-insolva-gray font-medium">Proyectos Exitosos</p>
            </div>
            <!-- Stat 3 -->
            <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-xl transition-shadow duration-300 border-t-4 border-insolva-medium-blue">
                <div class="text-4xl font-bold text-insolva-medium-blue mb-2">30%</div>
                <p class="text-insolva-gray font-medium">Reducción Promedio de Costos</p>
            </div>
            <!-- Stat 4 -->
            <div class="bg-white rounded-xl p-6 text-center shadow-lg hover:shadow-xl transition-shadow duration-300 border-t-4 border-insolva-dark-blue">
                <div class="text-4xl font-bold text-insolva-dark-blue mb-2">4</div>
                <p class="text-insolva-gray font-medium">Especialistas Senior</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="section-title">Nuestros Servicios</h2>
            <p class="text-xl text-insolva-gray max-w-3xl mx-auto">
                Ofrecemos soluciones integrales para optimizar tus operaciones industriales, 
                desde el diagnóstico hasta la implementación y seguimiento.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Servicio 1 -->
            <div class="card group">
                <div class="text-4xl mb-4 group-hover:scale-110 transition-transform duration-300">🔍</div>
                <h3 class="text-xl font-semibold mb-3 text-insolva-dark">Diagnóstico de Procesos</h3>
                <p class="text-insolva-gray mb-4">
                    Análisis profundo para detectar ineficiencias y oportunidades de mejora.
                </p>
                <a href="{{ route('servicios') }}#diagnostico" class="text-insolva-dark-blue hover:text-insolva-turquoise font-medium">
                    Ver más →
                </a>
            </div>

            <!-- Servicio 2 -->
            <div class="card group">
                <div class="text-4xl mb-4 group-hover:scale-110 transition-transform duration-300">⚙️</div>
                <h3 class="text-xl font-semibold mb-3 text-insolva-dark">Automatización</h3>
                <p class="text-insolva-gray mb-4">
                    Sistemas de gestión a medida y automatización de tareas repetitivas.
                </p>
                <a href="{{ route('servicios') }}#automatizacion" class="text-insolva-dark-blue hover:text-insolva-turquoise font-medium">
                    Ver más →
                </a>
            </div>

            <!-- Servicio 3 -->
            <div class="card group">
                <div class="text-4xl mb-4 group-hover:scale-110 transition-transform duration-300">🏆</div>
                <h3 class="text-xl font-semibold mb-3 text-insolva-dark">Certificaciones ISO</h3>
                <p class="text-insolva-gray mb-4">
                    Acompañamiento para certificaciones ISO, OHSAS y auditorías.
                </p>
                <a href="{{ route('servicios') }}#certificaciones" class="text-insolva-dark-blue hover:text-insolva-turquoise font-medium">
                    Ver más →
                </a>
            </div>

            <!-- Servicio 4 -->
            <div class="card group">
                <div class="text-4xl mb-4 group-hover:scale-110 transition-transform duration-300">📚</div>
                <h3 class="text-xl font-semibold mb-3 text-insolva-dark">Capacitaciones</h3>
                <p class="text-insolva-gray mb-4">
                    Formación en metodologías Lean, Kaizen y Six Sigma.
                </p>
                <a href="{{ route('servicios') }}#capacitaciones" class="text-insolva-dark-blue hover:text-insolva-turquoise font-medium">
                    Ver más →
                </a>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('servicios') }}" class="btn-primary">
                Ver Todos los Servicios
            </a>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Content -->
            <div>
                <h2 class="section-title">¿Por qué elegir INSOLVA?</h2>
                <p class="text-lg text-insolva-gray mb-6">
                    Somos un equipo de especialistas en ingeniería industrial y metodologías de optimización, 
                    con sede en Ushuaia pero alcance nacional.
                </p>
                
                <div class="space-y-4 mb-8">
                    <div class="flex items-start space-x-3">
                        <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full p-2 mt-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-insolva-dark">Experiencia Comprobada</h4>
                            <p class="text-insolva-gray">Más de 15 años optimizando procesos industriales</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full p-2 mt-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-insolva-dark">Equipo Multidisciplinario</h4>
                            <p class="text-insolva-gray">Ingenieros, metodistas y desarrolladores trabajando en conjunto</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full p-2 mt-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-insolva-dark">Resultados Medibles</h4>
                            <p class="text-insolva-gray">Promedio de 30% de reducción en costos operativos</p>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('nosotros') }}" class="btn-primary">
                    Conoce Nuestro Equipo
                </a>
            </div>
            
            <!-- Team Image -->
            <div class="text-center">
                <img src="{{ asset('image/hero.png') }}" alt="Equipo INSOLVA" class="w-full rounded-lg shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Metodología -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="section-title">Nuestra Metodología</h2>
            <p class="text-xl text-insolva-gray max-w-3xl mx-auto">
                Seguimos un proceso estructurado y probado para garantizar resultados exitosos en cada proyecto.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mx-auto mb-4">1</div>
                <h3 class="text-lg font-semibold mb-2 text-insolva-dark">Diagnóstico</h3>
                <p class="text-insolva-gray">Análisis integral de la situación actual</p>
            </div>
            
            <div class="text-center">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mx-auto mb-4">2</div>
                <h3 class="text-lg font-semibold mb-2 text-insolva-dark">Diseño</h3>
                <p class="text-insolva-gray">Solución personalizada y planificación</p>
            </div>
            
            <div class="text-center">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mx-auto mb-4">3</div>
                <h3 class="text-lg font-semibold mb-2 text-insolva-dark">Implementación</h3>
                <p class="text-insolva-gray">Ejecución y puesta en marcha</p>
            </div>
            
            <div class="text-center">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mx-auto mb-4">4</div>
                <h3 class="text-lg font-semibold mb-2 text-insolva-dark">Seguimiento</h3>
                <p class="text-insolva-gray">Monitoreo y mejora continua</p>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('metodologia') }}" class="btn-secondary">
                Conoce Nuestra Metodología
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-insolva-dark-blue text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            ¿Listo para optimizar tus procesos?
        </h2>
        <p class="text-xl text-insolva-dark-blue mb-8 max-w-2xl mx-auto">
            Agenda una consulta gratuita y descubre cómo podemos transformar tu operación para maximizar eficiencia y rentabilidad.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contacto') }}" class="btn-secondary">
                📞 Agendar Consulta Gratuita
            </a>
            <a href="https://wa.me/549xxxxxxxxx" target="_blank" class="border-2 border-white text-white hover:bg-white hover:text-insolva-dark-blue font-semibold py-3 px-6 rounded-lg transition-all duration-200">
                💬 Contactar por WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection
