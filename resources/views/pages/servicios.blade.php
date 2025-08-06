@extends('layouts.app')

@section('title', 'Servicios - INSOLVA | Optimización de Procesos Industriales')
@section('description', 'Servicios especializados de INSOLVA: Diagnóstico de procesos, automatización, certificaciones ISO, capacitaciones y más. Soluciones integrales para la industria.')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-insolva-dark-blue to-insolva-medium-blue text-white py-20">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-6">
                Nuestros Servicios
            </h1>
            <p class="text-xl text-insolva-dark-blue max-w-3xl mx-auto">
                Ofrecemos soluciones integrales para optimizar tus procesos industriales, 
                desde el diagnóstico inicial hasta la implementación y seguimiento continuo.
            </p>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-20">
    <div class="container mx-auto px-4">
        
        <!-- Servicio 1: Diagnóstico y Optimización -->
        <div id="diagnostico" class="mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="text-4xl mr-4">🔍</div>
                        <h2 class="text-3xl font-bold text-insolva-dark">Diagnóstico y Optimización de Procesos</h2>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Análisis integral de procesos existentes</h3>
                            <p class="text-insolva-gray mb-2">Realizamos un diagnóstico profundo de las operaciones para detectar ineficiencias, cuellos de botella y áreas críticas de mejora.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Visión objetiva y estratégica con impacto directo en eficiencia y rentabilidad.</p>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Rediseño y automatización de procesos</h3>
                            <p class="text-insolva-gray mb-2">Reestructuramos flujos de trabajo para maximizar productividad, minimizar tiempos muertos y garantizar resultados consistentes.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Operaciones ágiles, previsibles y escalables con resultados sostenibles.</p>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Reducción de costos operativos</h3>
                            <p class="text-insolva-gray mb-2">Identificamos y eliminamos pérdidas en tiempo, materiales y energía mediante herramientas de mejora continua.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Ahorros reales y sostenibles que fortalecen la rentabilidad.</p>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Análisis de estructura de costos y rentabilidad</h3>
                            <p class="text-insolva-gray mb-2">Diseñamos estructuras de costos completas por producto, servicio o proyecto, incluyendo insumos, tiempos operativos y gastos generales.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Claridad financiera para decisiones certeras y precios rentables.</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <img src="{{ asset('images/diagnostico-procesos.svg') }}" alt="Diagnóstico de Procesos" class="w-full max-w-md mx-auto">
                </div>
            </div>
        </div>

        <!-- Servicio 2: Gestión y Control -->
        <div id="gestion" class="mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-center order-2 lg:order-1">
                    <img src="{{ asset('images/gestion-control.svg') }}" alt="Gestión y Control" class="w-full max-w-md mx-auto">
                </div>
                
                <div class="order-1 lg:order-2">
                    <div class="flex items-center mb-6">
                        <div class="text-4xl mr-4">📊</div>
                        <h2 class="text-3xl font-bold text-insolva-dark">Gestión y Control Operativo</h2>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Sistemas de trazabilidad operativa</h3>
                            <p class="text-insolva-gray mb-2">Diseñamos e implementamos soluciones que permiten rastrear productos o servicios en cada etapa del proceso.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Mejora la transparencia y control sobre procesos clave.</p>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Análisis de datos operativos</h3>
                            <p class="text-insolva-gray mb-2">Recolectamos y analizamos datos clave para evaluar rendimiento y facilitar decisiones basadas en evidencia.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Transformamos datos en información estratégica.</p>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Implementación de indicadores clave (KPIs)</h3>
                            <p class="text-insolva-gray mb-2">Definimos y automatizamos métricas personalizadas para monitorear objetivos y eficiencia.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Seguimiento proactivo de la performance operativa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servicio 3: Infraestructura -->
        <div id="infraestructura" class="mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="text-4xl mr-4">🏭</div>
                        <h2 class="text-3xl font-bold text-insolva-dark">Infraestructura y Organización</h2>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Rediseño de layout industrial</h3>
                            <p class="text-insolva-gray mb-2">Reorganizamos espacios productivos para mejorar eficiencia, reducir desperdicios y garantizar seguridad.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Flujo operativo más fluido y mayor seguridad.</p>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Gestión inteligente de inventarios</h3>
                            <p class="text-insolva-gray mb-2">Optimizamos el control de stock, evitando sobrecostos por faltantes o excesos.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Mayor disponibilidad con menor capital inmovilizado.</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <img src="{{ asset('images/infraestructura.svg') }}" alt="Infraestructura" class="w-full max-w-md mx-auto">
                </div>
            </div>
        </div>

        <!-- Servicio 4: Digitalización -->
        <div id="digitalizacion" class="mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-center order-2 lg:order-1">
                    <img src="{{ asset('images/digitalizacion.svg') }}" alt="Digitalización" class="w-full max-w-md mx-auto">
                </div>
                
                <div class="order-1 lg:order-2">
                    <div class="flex items-center mb-6">
                        <div class="text-4xl mr-4">💾</div>
                        <h2 class="text-3xl font-bold text-insolva-dark">Digitalización y Estandarización</h2>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Desarrollo de bases de datos y manuales operativos</h3>
                            <p class="text-insolva-gray mb-2">Diseñamos bases de datos con procedimientos estandarizados para todas las tareas clave.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Información centralizada que asegura continuidad operativa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servicio 5: Capacitaciones -->
        <div id="capacitaciones" class="mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="text-4xl mr-4">📚</div>
                        <h2 class="text-3xl font-bold text-insolva-dark">Capacitaciones</h2>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Formación en metodologías de mejora continua</h3>
                            <p class="text-insolva-gray mb-2">Capacitamos equipos en herramientas como Lean, Kaizen y Six Sigma, fomentando una cultura de mejora constante.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Potenciamos el talento interno para mejoras autónomas.</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <img src="{{ asset('images/capacitaciones.svg') }}" alt="Capacitaciones" class="w-full max-w-md mx-auto">
                </div>
            </div>
        </div>

        <!-- Servicio 6: Certificaciones -->
        <div id="certificaciones" class="mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-center order-2 lg:order-1">
                    <img src="{{ asset('images/certificaciones.svg') }}" alt="Certificaciones" class="w-full max-w-md mx-auto">
                </div>
                
                <div class="order-1 lg:order-2">
                    <div class="flex items-center mb-6">
                        <div class="text-4xl mr-4">🏆</div>
                        <h2 class="text-3xl font-bold text-insolva-dark">Certificaciones y Cumplimiento</h2>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Acompañamiento en certificaciones ISO</h3>
                            <p class="text-insolva-gray mb-2">Guiamos en el cumplimiento de normas ISO, OHSAS y otras, asegurando documentación adecuada.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Mejora imagen institucional y abre nuevas oportunidades.</p>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Preparación para auditorías</h3>
                            <p class="text-insolva-gray mb-2">Desarrollamos estrategias y capacitaciones para cumplir auditorías, minimizando riesgos.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Mayor tranquilidad y cumplimiento sin sobresaltos.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servicio 7: Automatización -->
        <div id="automatizacion" class="mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="text-4xl mr-4">⚙️</div>
                        <h2 class="text-3xl font-bold text-insolva-dark">Automatización de Tareas</h2>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Aplicaciones de gestión a medida</h3>
                            <p class="text-insolva-gray mb-2">Creamos herramientas internas como tableros de control, sistemas de gestión de stock y páginas personalizadas.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Centralización de información y mejora en decisiones en tiempo real.</p>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Posicionamiento de marca digital</h3>
                            <p class="text-insolva-gray mb-2">Desarrollamos sitios web, automatizamos publicaciones y diseñamos contenido visual profesional.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Potenciamos la presencia online y convertimos procesos en activos visibles.</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <img src="{{ asset('images/automatizacion.svg') }}" alt="Automatización" class="w-full max-w-md mx-auto">
                </div>
            </div>
        </div>

        <!-- Servicio 8: Soporte Tecnológico -->
        <div id="soporte" class="mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-center order-2 lg:order-1">
                    <img src="{{ asset('images/soporte-tecnologico.svg') }}" alt="Soporte Tecnológico" class="w-full max-w-md mx-auto">
                </div>
                
                <div class="order-1 lg:order-2">
                    <div class="flex items-center mb-6">
                        <div class="text-4xl mr-4">🔧</div>
                        <h2 class="text-3xl font-bold text-insolva-dark">Soporte Tecnológico y Continuidad</h2>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Optimización de redes y conectividad</h3>
                            <p class="text-insolva-gray mb-2">Auditamos y mejoramos la red cableada/inalámbrica para asegurar estabilidad, velocidad y cobertura total.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Evita interrupciones operativas y mejora productividad.</p>
                        </div>
                        
                        <div>
                            <h3 class="text-xl font-semibold text-insolva-dark-blue mb-3">Conectividad satelital de respaldo</h3>
                            <p class="text-insolva-gray mb-2">Instalamos Internet satelital que se activa automáticamente ante cortes, asegurando continuidad.</p>
                            <p class="text-sm text-insolva-green font-medium">✨ Valor agregado: Evita pérdidas por interrupciones y mantiene sistemas clave funcionando.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-insolva-dark-blue text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            ¿Necesitas alguno de estos servicios?
        </h2>
        <p class="text-xl text-insolva-dark-blue mb-8 max-w-2xl mx-auto">
            Cada proyecto es único. Contactanos para una evaluación personalizada y descubre cómo podemos optimizar tus procesos específicos.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contacto') }}" class="btn-secondary">
                📞 Solicitar Consulta Gratuita
            </a>
            <a href="{{ route('casos') }}" class="border-2 border-white text-white hover:bg-white hover:text-insolva-dark-blue font-semibold py-3 px-6 rounded-lg transition-all duration-200">
                📖 Ver Casos de Éxito
            </a>
        </div>
    </div>
</section>

@endsection
