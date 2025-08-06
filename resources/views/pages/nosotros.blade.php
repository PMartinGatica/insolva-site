@extends('layouts.app')

@section('title', 'Nosotros - INSOLVA | Equipo de Especialistas en Optimización Industrial')
@section('description', 'Conoce al equipo de INSOLVA: Gabriel Luna, Luis Haseanuer, Pablo Gatica y Marcos Ferreyra. Especialistas en ingeniería industrial y optimización de procesos en Ushuaia.')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-insolva-dark-blue to-insolva-medium-blue text-white py-20">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-6">
                Nuestro Equipo
            </h1>
            <p class="text-xl text-insolva-dark-blue max-w-3xl mx-auto">
                Somos cuatro socios especialistas en optimización de procesos industriales, 
                con más de 15 años de experiencia transformando operaciones en Tierra del Fuego y toda Argentina.
            </p>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            
            <!-- Gabriel Luna -->
            <div class="card text-center">
                <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto mb-6">
                    <img src="{{ asset('images/team/gabriel-luna.jpg') }}" alt="Gabriel Luna" class="w-full h-full object-cover rounded-full">
                </div>
                <h3 class="text-2xl font-bold text-insolva-dark mb-2">Gabriel Luna</h3>
                <p class="text-insolva-green font-semibold mb-4">Ingeniero Industrial</p>
                <p class="text-insolva-gray mb-4">
                    Especialista en layouts industriales y organización de espacios productivos. 
                    Líder en rediseño de plantas y optimización de flujos operativos para maximizar eficiencia.
                </p>
                <div class="flex justify-center space-x-4">
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Layouts Industriales</span>
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Organización</span>
                </div>
            </div>

            <!-- Luis Haseanuer -->
            <div class="card text-center">
                <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto mb-6">
                    <img src="{{ asset('images/team/luis-haseanuer.jpg') }}" alt="Luis Haseanuer" class="w-full h-full object-cover rounded-full">
                </div>
                <h3 class="text-2xl font-bold text-insolva-dark mb-2">Luis Haseanuer</h3>
                <p class="text-insolva-green font-semibold mb-4">Metodista Senior</p>
                <p class="text-insolva-gray mb-4">
                    Experto en metodologías de mejora continua y estandarización de procesos. 
                    Especializado en Lean Manufacturing, implementación de 5S y optimización de tiempos.
                </p>
                <div class="flex justify-center space-x-4">
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Lean Manufacturing</span>
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Metodologías</span>
                </div>
            </div>

            <!-- Pablo Gatica -->
            <div class="card text-center">
                <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto mb-6">
                    <img src="{{ asset('images/team/pablo-gatica.jpg') }}" alt="Pablo Gatica" class="w-full h-full object-cover rounded-full">
                </div>
                <h3 class="text-2xl font-bold text-insolva-dark mb-2">Pablo Gatica</h3>
                <p class="text-insolva-green font-semibold mb-4">Programador & Analista de Calidad</p>
                <p class="text-insolva-gray mb-4">
                    Desarrollador de sistemas de gestión y automatización de procesos. 
                    Especialista en digitalización, análisis de datos y desarrollo de aplicaciones a medida.
                </p>
                <div class="flex justify-center space-x-4">
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Programación</span>
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Análisis de Calidad</span>
                </div>
            </div>

            <!-- Marcos Ferreyra -->
            <div class="card text-center">
                <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto mb-6">
                    <img src="{{ asset('images/team/marcos-ferreyra.jpg') }}" alt="Marcos Ferreyra" class="w-full h-full object-cover rounded-full">
                </div>
                <h3 class="text-2xl font-bold text-insolva-dark mb-2">Marcos Ferreyra</h3>
                <p class="text-insolva-green font-semibold mb-4">Metodista & Soporte Tecnológico</p>
                <p class="text-insolva-gray mb-4">
                    Especialista en automatización de tareas, soporte tecnológico y capacitaciones. 
                    Experto en continuidad operativa y sistemas de respaldo para procesos críticos.
                </p>
                <div class="flex justify-center space-x-4">
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Automatización</span>
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Capacitaciones</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Company Story -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="section-title">Nuestra Historia</h2>
            <p class="text-lg text-insolva-gray mb-8">
                INSOLVA nació en Ushuaia, Tierra del Fuego, con la visión de transformar la industria argentina 
                desde el punto más austral del país. Nuestra ubicación estratégica nos ha permitido entender 
                los desafíos únicos de la producción en condiciones extremas y desarrollar soluciones innovadoras 
                que funcionan en cualquier ambiente industrial.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="text-center">
                    <div class="text-3xl font-bold text-insolva-dark-blue mb-2">2008</div>
                    <p class="text-insolva-gray">Fundación de INSOLVA</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-insolva-dark-blue mb-2">100+</div>
                    <p class="text-insolva-gray">Proyectos Completados</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-insolva-dark-blue mb-2">30%</div>
                    <p class="text-insolva-gray">Promedio de Reducción de Costos</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- Mission -->
            <div class="card">
                <div class="flex items-center mb-6">
                    <div class="text-4xl mr-4">🎯</div>
                    <h3 class="text-2xl font-bold text-insolva-dark">Nuestra Misión</h3>
                </div>
                <p class="text-insolva-gray text-lg">
                    Transformar operaciones industriales para maximizar eficiencia, reducir costos y garantizar 
                    calidad sostenible. Acompañamos a nuestros clientes en cada etapa del proceso de optimización, 
                    desde el diagnóstico hasta la implementación y seguimiento continuo.
                </p>
            </div>

            <!-- Vision -->
            <div class="card">
                <div class="flex items-center mb-6">
                    <div class="text-4xl mr-4">🚀</div>
                    <h3 class="text-2xl font-bold text-insolva-dark">Nuestra Visión</h3>
                </div>
                <p class="text-insolva-gray text-lg">
                    Ser la consultora de referencia en optimización de procesos industriales en Argentina, 
                    reconocidos por nuestra innovación, resultados medibles y compromiso con la excelencia operativa. 
                    Expandir nuestro impacto desde Tierra del Fuego hacia toda América Latina.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Values -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="section-title">Nuestros Valores</h2>
            <p class="text-xl text-insolva-gray max-w-3xl mx-auto">
                Los principios que guían nuestro trabajo y definen nuestra cultura empresarial.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <div class="text-center">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-16 h-16 flex items-center justify-center text-2xl mx-auto mb-4">
                    🔧
                </div>
                <h4 class="text-xl font-semibold text-insolva-dark mb-3">Excelencia Técnica</h4>
                <p class="text-insolva-gray">
                    Aplicamos las mejores prácticas y metodologías probadas para garantizar resultados excepcionales.
                </p>
            </div>

            <div class="text-center">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-16 h-16 flex items-center justify-center text-2xl mx-auto mb-4">
                    🤝
                </div>
                <h4 class="text-xl font-semibold text-insolva-dark mb-3">Compromiso</h4>
                <p class="text-insolva-gray">
                    Nos involucramos profundamente con cada proyecto, tratando los objetivos de nuestros clientes como propios.
                </p>
            </div>

            <div class="text-center">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-16 h-16 flex items-center justify-center text-2xl mx-auto mb-4">
                    💡
                </div>
                <h4 class="text-xl font-semibold text-insolva-dark mb-3">Innovación</h4>
                <p class="text-insolva-gray">
                    Buscamos constantemente nuevas formas de optimizar procesos y agregar valor a nuestros clientes.
                </p>
            </div>

            <div class="text-center">
                <div class="bg-insolva-light-gray text-insolva-dark-blue rounded-full w-16 h-16 flex items-center justify-center text-2xl mx-auto mb-4">
                    📊
                </div>
                <h4 class="text-xl font-semibold text-insolva-dark mb-3">Resultados Medibles</h4>
                <p class="text-insolva-gray">
                    Cada intervención debe generar resultados concretos y medibles que impacten positivamente en la operación.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-insolva-dark-blue text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            ¿Quieres conocer más sobre nuestro equipo?
        </h2>
        <p class="text-xl text-insolva-dark-blue mb-8 max-w-2xl mx-auto">
            Agenda una reunión con nosotros y descubre cómo nuestro equipo multidisciplinario 
            puede transformar tus procesos industriales.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contacto') }}" class="btn-secondary">
                📞 Agendar Reunión
            </a>
            <a href="{{ route('casos') }}" class="border-2 border-white text-white hover:bg-white hover:text-insolva-dark-blue font-semibold py-3 px-6 rounded-lg transition-all duration-200">
                📖 Ver Nuestros Proyectos
            </a>
        </div>
    </div>
</section>

@endsection
