# Instrucciones de Copilot para INSOLVA

<!-- Use this file to provide workspace-specific custom instructions to Copilot. For more details, visit https://code.visualstudio.com/docs/copilot/copilot-customization#_use-a-githubcopilotinstructionsmd-file -->

## Contexto del Proyecto

**INSOLVA** es una consultora de optimización de procesos industriales ubicada en Ushuaia, Tierra del Fuego, Argentina.

### Equipo
- **Gabriel Luna**: Ingeniero Industrial (Layouts + Organización)
- **Luis Haseanuer**: Metodista (Layouts + Organización) 
- **Pablo Gatica**: Programador + Analista de Calidad
- **Marcos Ferreyra**: Metodista (Soporte Tecnológico + Automatización + Capacitaciones)

### Servicios Principales
1. Diagnóstico y Optimización de Procesos
2. Gestión y Control Operativo
3. Infraestructura y Organización
4. Digitalización y Estandarización
5. Capacitaciones
6. Certificaciones ISO
7. Automatización de tareas
8. Soporte Tecnológico

## Stack Tecnológico
- **Backend**: Laravel 9+ (PHP 8.1+)
- **Frontend**: Blade + Tailwind CSS
- **Base de datos**: MySQL/MariaDB
- **Hosting**: Hostinger Premium Web Hosting

## Limitaciones de Hosting (Hostinger)
- NO ejecutar Node.js ni Vite en servidor
- NO hay Composer en servidor (subir carpeta vendor/)
- Laravel Artisan solo por cronjobs
- Todo debe precompilarse con `npm run build`

## Convenciones de Código
- **Idioma**: Español para comentarios y variables descriptivas
- **Estilo**: Clean Code, SOLID, patrones de diseño
- **Naming**: camelCase para variables, PascalCase para clases
- **Rutas**: español (`/servicios`, `/nosotros`, `/contacto`)

## Estructura de Páginas
1. **Inicio** (`/`) - Hero + beneficios + CTA
2. **Servicios** (`/servicios`) - 8 servicios principales
3. **Nosotros** (`/nosotros`) - Equipo + experiencia
4. **Casos de Éxito** (`/casos`) - Portfolio proyectos
5. **Metodología** (`/metodologia`) - Proceso INSOLVA
6. **Contacto** (`/contacto`) - Formulario + ubicación
7. **Blog** (`/blog`) - Artículos técnicos

## Paleta de Colores
- **Primario**: Azul corporativo (#1E3A8A)
- **Secundario**: Gris carbón (#374151)
- **Acento**: Naranja (#F97316)
- **Fondo**: Blanco (#FFFFFF)
- **Texto**: Gris oscuro (#111827)

## Tipografía
- **Títulos**: Inter/Poppins (moderna, profesional)
- **Cuerpo**: Open Sans/Source Sans Pro (legibilidad)

## Tono y Estilo
- Profesional pero amigable
- Moderno y tecnológico
- Confiable y sólido
- Enfoque B2B industrial

## Funcionalidades Específicas
- Formulario de contacto con validación
- Gestión de contenido para casos de éxito
- Blog/recursos descargables
- Integración WhatsApp
- SEO optimizado para consultoría industrial
- Responsive design obligatorio

## Consideraciones de Deploy
- Generar build optimizado para producción
- Configurar .env para Hostinger
- Documentar proceso de deploy
- Cronjobs para tareas programadas
