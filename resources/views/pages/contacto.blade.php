@extends('layouts.app')

@section('title', 'Contacto - INSOLVA | Agenda tu Consulta Gratuita')
@section('description', 'Contacta a INSOLVA para optimizar tus procesos industriales. Consulta gratuita desde Ushuaia, Tierra del Fuego. Expertos en ingeniería industrial.')

@section('content')

<!-- Hero Section -->
<section class="bg-gradient-to-br from-insolva-dark-blue to-insolva-medium-blue text-white py-20">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-6">
                Contáctanos
            </h1>
            <p class="text-xl text-insolva-dark-blue max-w-3xl mx-auto">
                ¿Listo para optimizar tus procesos? Agenda una consulta gratuita 
                y descubre cómo podemos transformar tu operación industrial.
            </p>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- Form -->
            <div class="card">
                <h2 class="text-2xl font-bold text-insolva-dark mb-6">Agenda tu Consulta Gratuita</h2>
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contacto.enviar') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-insolva-dark mb-2">Nombre *</label>
                            <input type="text" id="nombre" name="nombre" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-insolva-blue focus:border-transparent">
                        </div>
                        <div>
                            <label for="apellido" class="block text-sm font-medium text-insolva-dark mb-2">Apellido *</label>
                            <input type="text" id="apellido" name="apellido" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-insolva-blue focus:border-transparent">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-insolva-dark mb-2">Email *</label>
                        <input type="email" id="email" name="email" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-insolva-blue focus:border-transparent">
                    </div>

                    <div>
                        <label for="telefono" class="block text-sm font-medium text-insolva-dark mb-2">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-insolva-blue focus:border-transparent">
                    </div>

                    <div>
                        <label for="empresa" class="block text-sm font-medium text-insolva-dark mb-2">Empresa</label>
                        <input type="text" id="empresa" name="empresa" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-insolva-blue focus:border-transparent">
                    </div>

                    <div>
                        <label for="servicio" class="block text-sm font-medium text-insolva-dark mb-2">Servicio de Interés</label>
                        <select id="servicio" name="servicio" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-insolva-blue focus:border-transparent">
                            <option value="">Selecciona un servicio</option>
                            <option value="diagnostico">Diagnóstico y Optimización de Procesos</option>
                            <option value="automatizacion">Automatización de Tareas</option>
                            <option value="certificaciones">Certificaciones ISO</option>
                            <option value="capacitaciones">Capacitaciones</option>
                            <option value="digitalizacion">Digitalización</option>
                            <option value="soporte">Soporte Tecnológico</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div>
                        <label for="mensaje" class="block text-sm font-medium text-insolva-dark mb-2">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" rows="4" required 
                                  placeholder="Cuéntanos sobre tu proyecto o necesidades específicas..."
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-insolva-blue focus:border-transparent"></textarea>
                    </div>

                    <button type="submit" class="btn-primary w-full">
                        📧 Enviar Consulta
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="space-y-8">
                
                <!-- Location -->
                <div class="card">
                    <div class="flex items-center mb-4">
                        <div class="text-2xl mr-3">📍</div>
                        <h3 class="text-xl font-semibold text-insolva-dark">Ubicación</h3>
                    </div>
                    <p class="text-insolva-gray mb-2">
                        <strong>Ushuaia, Tierra del Fuego</strong><br>
                        Argentina
                    </p>
                    <p class="text-sm text-insolva-gray">
                        Atendemos proyectos en todo el país
                    </p>
                </div>

                <!-- Contact Methods -->
                <div class="card">
                    <h3 class="text-xl font-semibold text-insolva-dark mb-4">Métodos de Contacto</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <div class="text-xl mr-3">📧</div>
                            <div>
                                <p class="font-medium text-insolva-dark">Email</p>
                                <p class="text-insolva-gray">info@insolva.com</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="text-xl mr-3">📱</div>
                            <div>
                                <p class="font-medium text-insolva-dark">WhatsApp</p>
                                <p class="text-insolva-gray">+54 9 xxx-xxx-xxxx</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="text-xl mr-3">💼</div>
                            <div>
                                <p class="font-medium text-insolva-dark">LinkedIn</p>
                                <p class="text-insolva-gray">/company/insolva</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- WhatsApp Quick Contact -->
                <div class="card bg-green-50 border-green-200">
                    <div class="flex items-center mb-4">
                        <div class="text-2xl mr-3">💬</div>
                        <h3 class="text-xl font-semibold text-green-800">Contacto Inmediato</h3>
                    </div>
                    <p class="text-green-700 mb-4">
                        ¿Necesitas una respuesta rápida? Contáctanos directamente por WhatsApp.
                    </p>
                    <a href="https://wa.me/549xxxxxxxxx?text=Hola%20INSOLVA,%20me%20interesa%20conocer%20más%20sobre%20sus%20servicios%20de%20optimización%20industrial" 
                       target="_blank" 
                       class="inline-block bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg transition-colors">
                        💬 Abrir WhatsApp
                    </a>
                </div>

                <!-- Schedule -->
                <div class="card">
                    <div class="flex items-center mb-4">
                        <div class="text-2xl mr-3">🕐</div>
                        <h3 class="text-xl font-semibold text-insolva-dark">Horarios de Atención</h3>
                    </div>
                    <div class="space-y-2 text-insolva-gray">
                        <p><strong>Lunes a Viernes:</strong> 9:00 - 18:00 hs</p>
                        <p><strong>Sábados:</strong> 9:00 - 13:00 hs</p>
                        <p><strong>Domingos:</strong> Cerrado</p>
                        <p class="text-sm mt-3 text-insolva-turquoise">
                            *Horario de Tierra del Fuego (UTC-3)
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Map Section (Placeholder) -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="section-title">Nuestra Ubicación</h2>
            <p class="text-xl text-insolva-gray">
                Desde el corazón de Tierra del Fuego, servimos a toda Argentina
            </p>
        </div>
        
        <div class="bg-gray-200 h-96 rounded-lg flex items-center justify-center">
            <div class="text-center">
                <div class="text-4xl mb-4">🗺️</div>
                <p class="text-gray-600">
                    Mapa de Ushuaia, Tierra del Fuego<br>
                    <small>Integración con Google Maps próximamente</small>
                </p>
            </div>
        </div>
    </div>
</section>

@endsection
