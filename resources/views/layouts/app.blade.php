<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'INSOLVA - Optimización de Procesos Industriales | Ushuaia, Tierra del Fuego')</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('description', 'INSOLVA: Consultora especializada en optimización de procesos industriales, automatización, certificaciones ISO y digitalización en Ushuaia, Tierra del Fuego.')">
    <meta name="keywords" content="optimización procesos, consultoría industrial, automatización, ISO, metodologías, Ushuaia, Tierra del Fuego, ingeniería industrial">
    <meta name="author" content="INSOLVA">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'INSOLVA - Optimización de Procesos Industriales')">
    <meta property="og:description" content="@yield('description', 'Consultora especializada en optimización de procesos industriales en Ushuaia, Tierra del Fuego.')">
    <meta property="og:image" content="{{ asset('images/insolva-og.jpg') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'INSOLVA - Optimización de Procesos Industriales')">
    <meta property="twitter:description" content="@yield('description', 'Consultora especializada en optimización de procesos industriales en Ushuaia, Tierra del Fuego.')">
    <meta property="twitter:image" content="{{ asset('images/insolva-og.jpg') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-white text-gray-800 font-body">
    
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('image/insolvalogo.png') }}" alt="INSOLVA Logo" class="h-12 w-auto">
                </div>

                <!-- Navigation Desktop -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('inicio') }}" class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}">Inicio</a>
                    <a href="{{ route('servicios') }}" class="nav-link {{ request()->routeIs('servicios') ? 'active' : '' }}">Servicios</a>
                    <a href="{{ route('nosotros') }}" class="nav-link {{ request()->routeIs('nosotros') ? 'active' : '' }}">Nosotros</a>
                    <a href="{{ route('casos') }}" class="nav-link {{ request()->routeIs('casos') ? 'active' : '' }}">Casos de Éxito</a>
                    <a href="{{ route('metodologia') }}" class="nav-link {{ request()->routeIs('metodologia') ? 'active' : '' }}">Metodología</a>
                    <a href="{{ route('blog') }}" class="nav-link {{ request()->routeIs('blog') ? 'active' : '' }}">Blog</a>
                    <a href="{{ route('contacto') }}" class="btn-primary">Contacto</a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden" id="mobile-menu-button">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Navigation -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="pt-4 pb-2 space-y-2">
                    <a href="{{ route('inicio') }}" class="block nav-link-mobile">Inicio</a>
                    <a href="{{ route('servicios') }}" class="block nav-link-mobile">Servicios</a>
                    <a href="{{ route('nosotros') }}" class="block nav-link-mobile">Nosotros</a>
                    <a href="{{ route('casos') }}" class="block nav-link-mobile">Casos de Éxito</a>
                    <a href="{{ route('metodologia') }}" class="block nav-link-mobile">Metodología</a>
                    <a href="{{ route('blog') }}" class="block nav-link-mobile">Blog</a>
                    <a href="{{ route('contacto') }}" class="block btn-primary mt-4">Contacto</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-insolva-dark-blue text-white">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="{{ asset('image/insolvalogo.png') }}" alt="INSOLVA Logo" class="h-10 w-auto">
                        <div>
                            <h3 class="text-xl font-bold">INSOLVA</h3>
                            <p class="text-sm text-gray-300">Optimización de Procesos Industriales</p>
                        </div>
                    </div>
                    <p class="text-gray-300 mb-4">
                        Consultora especializada en optimización de procesos industriales, automatización y digitalización. 
                        Transformamos operaciones para maximizar eficiencia y rentabilidad.
                    </p>
                    
                    <!-- Google Maps ubicación -->
                    <div class="mb-4">
                        <h5 class="text-lg font-semibold mb-3 text-white">📍 Nuestra Ubicación</h5>
                        <div class="bg-gray-800 rounded-lg p-4">
                            <p class="text-gray-300 mb-3">Ushuaia, Tierra del Fuego, Argentina</p>
                            <a href="https://maps.google.com/?q=Ushuaia,+Tierra+del+Fuego,+Argentina" 
                               target="_blank" 
                               class="inline-flex items-center text-insolva-turquoise hover:text-insolva-light-green transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                </svg>
                                Ver en Google Maps
                            </a>
                        </div>
                    </div>

                    <!-- Redes Sociales -->
                    <div>
                        <h5 class="text-lg font-semibold mb-3 text-white">🌐 Síguenos</h5>
                        <div class="flex space-x-4">
                            <!-- Facebook -->
                            <a href="https://facebook.com/insolva" target="_blank" 
                               class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-insolva-turquoise transition-colors duration-300">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                            
                            <!-- Instagram -->
                            <a href="https://instagram.com/insolva" target="_blank" 
                               class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-insolva-green transition-all duration-300">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.62 5.367 11.987 11.988 11.987 6.62 0 11.987-5.367 11.987-11.987C24.004 5.367 18.637.001 12.017.001zM12 16.624c-2.563 0-4.624-2.061-4.624-4.624S9.437 7.376 12 7.376s4.624 2.061 4.624 4.624S14.563 16.624 12 16.624zm4.848-8.414c-.594 0-1.075-.481-1.075-1.075s.481-1.075 1.075-1.075 1.075.481 1.075 1.075-.481 1.075-1.075 1.075z"/>
                                </svg>
                            </a>
                            
                            <!-- LinkedIn -->
                            <a href="https://linkedin.com/company/insolva" target="_blank" 
                               class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-insolva-medium-blue transition-colors duration-300">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Services -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Servicios</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="{{ route('servicios') }}#diagnostico" class="hover:text-insolva-turquoise transition-colors">Diagnóstico de Procesos</a></li>
                        <li><a href="{{ route('servicios') }}#automatizacion" class="hover:text-insolva-turquoise transition-colors">Automatización</a></li>
                        <li><a href="{{ route('servicios') }}#certificaciones" class="hover:text-insolva-turquoise transition-colors">Certificaciones ISO</a></li>
                        <li><a href="{{ route('servicios') }}#capacitaciones" class="hover:text-insolva-turquoise transition-colors">Capacitaciones</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contacto</h4>
                    <div class="space-y-2 text-gray-300">
                        <p>📧 info@insolva.com</p>
                        <p>📱 WhatsApp: +54 9 xxx-xxx</p>
                        <p>🌐 LinkedIn: /company/insolva</p>
                    </div>
                    <a href="https://wa.me/549xxxxxxxxx" target="_blank" 
                       class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                        💬 Contactar por WhatsApp
                    </a>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} INSOLVA. Todos los derechos reservados.</p>
                <p class="text-sm mt-2">Diseñado y desarrollado con 💙 en Ushuaia, Tierra del Fuego</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/549xxxxxxxxx" target="_blank" 
       class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg transition-all duration-300 hover:scale-110 z-50">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
        </svg>
    </a>

    @stack('scripts')

    <!-- Custom JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>

    <style>
        .nav-link {
            @apply text-insolva-gray hover:text-insolva-turquoise font-medium transition-colors duration-200 relative;
        }
        .nav-link.active {
            @apply text-insolva-turquoise;
        }
        .nav-link.active::after {
            content: '';
            @apply absolute bottom-0 left-0 w-full h-0.5 bg-insolva-turquoise;
        }
        .nav-link-mobile {
            @apply text-insolva-gray hover:text-insolva-turquoise font-medium py-2 px-4 transition-colors duration-200;
        }
    </style>
</body>
</html>
