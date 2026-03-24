<?php

/**
 * landing.php
 * Página de Inicio - Milagro de Vida Community Services
 * VERSIÓN COMPLETA CON TODAS LAS MEJORAS + FIXES
 */

session_start();

if (isset($_SESSION['user_id']) || isset($_SESSION['usuario_id'])) {
    header('Location: index.php?controller=home&action=index');
    exit;
}

$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_COOKIE['lang']) ? $_COOKIE['lang'] : 'es');
if (isset($_GET['lang'])) {
    setcookie('lang', $_GET['lang'], time() + (86400 * 30), "/");
}

$translations = [
    'es' => [
        'nav_inicio' => 'Inicio',
        'nav_servicios' => 'Servicios',
        'nav_nosotros' => 'Nosotros',
        'nav_calidad' => 'Calidad',
        'nav_blog' => 'Blog',
        'nav_contacto' => 'Contacto',
        'btn_info' => 'Información',
        'btn_acceso' => 'Acceso Personal',
        'hero_badge' => '+20 Años de Experiencia • Las Cruces, NM',
        'hero_title_1' => 'Empoderando',
        'hero_title_2' => 'Vidas',
        'hero_title_3' => 'Construyendo',
        'hero_title_4' => 'Futuros',
        'hero_desc' => 'En <strong>Milagro de Vida</strong> brindamos servicios integrales y personalizados para adultos con discapacidades del desarrollo. Creemos en el poder de cada persona para tomar sus propias decisiones y vivir una vida plena.',
        'hero_feature_1' => 'Atención Personalizada',
        'hero_feature_2' => 'Ambiente Familiar',
        'hero_feature_3' => 'Inclusión Comunitaria',
        'btn_servicios' => 'Conocer Servicios',
        'stat_vidas' => 'Vidas Impactadas',
        'stat_anos' => 'Años de Servicio',
        'stat_servicios' => 'Servicios',
        'mision_titulo' => 'Nuestra Misión',
        'mision_texto' => 'Proporcionar un <strong>entorno familiar</strong> donde los individuos puedan desarrollar sus talentos y habilidades, fomentando la <strong>elección individual</strong> y manteniendo sus <strong>derechos humanos e integridad</strong>.',
        'vision_titulo' => 'Nuestra Visión',
        'vision_texto' => 'Construir <strong>relaciones valiosas</strong> y promover la <strong>autodeterminación</strong> de cada persona, empoderándola para que tome sus propias decisiones con las herramientas necesarias.',
        'servicios_badge' => 'Servicios',
        'servicios_titulo' => 'Servicios <span class="text-gradient">Integrales</span> y Personalizados',
        'servicios_desc' => 'Ofrecemos una amplia gama de apoyos diseñados para responder a las necesidades únicas de cada persona.',
        'calidad_badge' => 'Calidad y Seguridad',
        'calidad_titulo' => 'Compromiso con la <span class="text-gradient">Excelencia</span>',
        'calidad_desc' => 'Cumplimos con los más altos estándares de calidad, seguridad y accesibilidad.',
        'blog_badge' => 'Blog y Noticias',
        'blog_titulo' => 'Últimas <span class="text-gradient">Publicaciones</span>',
        'blog_desc' => 'Mantente informado sobre nuestras actividades, consejos y novedades.',
        'blog_leer' => 'Leer más',
        'blog_ver_todos' => 'Ver Todos los Artículos',
        'nosotros_badge' => 'Sobre Nosotros',
        'nosotros_titulo' => 'Conoce <span class="text-gradient">Milagro de Vida</span>',
        'cta_titulo' => '¿Buscas apoyo para un ser querido?',
        'cta_desc' => 'Estamos aquí para ayudarte. Contáctanos para conocer cómo podemos brindar el mejor cuidado.',
        'cta_mensaje' => 'Enviar Mensaje',
        'contacto_badge' => 'Contacto',
        'contacto_titulo' => '<span class="text-gradient">Contáctanos</span> Hoy',
        'contacto_desc' => 'Nuestro equipo está listo para responder tus preguntas.',
        'form_nombre' => 'Nombre completo',
        'form_email' => 'Correo electrónico',
        'form_telefono' => 'Teléfono',
        'form_servicio' => 'Servicio de interés',
        'form_mensaje' => 'Mensaje',
        'form_privacidad' => 'Acepto la política de privacidad',
        'form_enviar' => 'Enviar Solicitud',
        'footer_desc' => 'Brindando servicios integrales para adultos con discapacidades del desarrollo. Más de 20 años empoderando vidas en Las Cruces, New Mexico.',
        'footer_nav' => 'Navegación',
        'footer_acceso' => 'Acceso',
        'footer_contacto' => 'Contacto',
        'footer_portal' => 'Portal del Personal',
        'footer_solicitar' => 'Solicitar Servicios',
        'footer_trabajar' => 'Trabaja con Nosotros',
        'footer_derechos' => 'Todos los derechos reservados.',
        'chatbot_greeting' => '¡Hola! 👋 ¿En qué puedo ayudarte hoy?',
        'chatbot_placeholder' => 'Escribe tu pregunta aquí...',
        'chatbot_send' => 'Enviar',
        'chatbot_title' => 'Asistente Virtual',
    ],
    'en' => [
        'nav_inicio' => 'Home',
        'nav_servicios' => 'Services',
        'nav_nosotros' => 'About Us',
        'nav_calidad' => 'Quality',
        'nav_blog' => 'Blog',
        'nav_contacto' => 'Contact',
        'btn_info' => 'Information',
        'btn_acceso' => 'Staff Access',
        'hero_badge' => '+20 Years of Experience • Las Cruces, NM',
        'hero_title_1' => 'Empowering',
        'hero_title_2' => 'Lives',
        'hero_title_3' => 'Building',
        'hero_title_4' => 'Futures',
        'hero_desc' => 'At <strong>Milagro de Vida</strong> we provide comprehensive and personalized services for adults with developmental disabilities. We believe in the power of each person to make their own decisions and live a fulfilling life.',
        'hero_feature_1' => 'Personalized Care',
        'hero_feature_2' => 'Family Environment',
        'hero_feature_3' => 'Community Inclusion',
        'btn_servicios' => 'Our Services',
        'stat_vidas' => 'Lives Impacted',
        'stat_anos' => 'Years of Service',
        'stat_servicios' => 'Services',
        'mision_titulo' => 'Our Mission',
        'mision_texto' => 'To provide a <strong>family environment</strong> where individuals can develop their talents and abilities, fostering <strong>individual choice</strong> and maintaining their <strong>human rights and integrity</strong>.',
        'vision_titulo' => 'Our Vision',
        'vision_texto' => 'To build <strong>valuable relationships</strong> and promote <strong>self-determination</strong> of each person, empowering them to make their own decisions with the necessary tools.',
        'servicios_badge' => 'Services',
        'servicios_titulo' => 'Comprehensive and <span class="text-gradient">Personalized</span> Services',
        'servicios_desc' => 'We offer a wide range of supports designed to meet the unique needs of each person.',
        'calidad_badge' => 'Quality & Security',
        'calidad_titulo' => 'Commitment to <span class="text-gradient">Excellence</span>',
        'calidad_desc' => 'We comply with the highest standards of quality, security and accessibility.',
        'blog_badge' => 'Blog & News',
        'blog_titulo' => 'Latest <span class="text-gradient">Posts</span>',
        'blog_desc' => 'Stay informed about our activities, tips and news.',
        'blog_leer' => 'Read more',
        'blog_ver_todos' => 'View All Articles',
        'nosotros_badge' => 'About Us',
        'nosotros_titulo' => 'Meet <span class="text-gradient">Milagro de Vida</span>',
        'cta_titulo' => 'Looking for support for a loved one?',
        'cta_desc' => 'We are here to help you. Contact us to learn how we can provide the best care.',
        'cta_mensaje' => 'Send Message',
        'contacto_badge' => 'Contact',
        'contacto_titulo' => '<span class="text-gradient">Contact Us</span> Today',
        'contacto_desc' => 'Our team is ready to answer your questions.',
        'form_nombre' => 'Full name',
        'form_email' => 'Email address',
        'form_telefono' => 'Phone',
        'form_servicio' => 'Service of interest',
        'form_mensaje' => 'Message',
        'form_privacidad' => 'I accept the privacy policy',
        'form_enviar' => 'Submit Request',
        'footer_desc' => 'Providing comprehensive services for adults with developmental disabilities. Over 20 years empowering lives in Las Cruces, New Mexico.',
        'footer_nav' => 'Navigation',
        'footer_acceso' => 'Access',
        'footer_contacto' => 'Contact',
        'footer_portal' => 'Staff Portal',
        'footer_solicitar' => 'Request Services',
        'footer_trabajar' => 'Work With Us',
        'footer_derechos' => 'All rights reserved.',
        'chatbot_greeting' => 'Hello! 👋 How can I help you today?',
        'chatbot_placeholder' => 'Type your question here...',
        'chatbot_send' => 'Send',
        'chatbot_title' => 'Virtual Assistant',
    ]
];

$t = $translations[$lang];

$servicios = [
    'es' => [
        ['icon' => 'fa-sun', 'color' => '', 'titulo' => 'Habilitación de Día', 'desc' => 'Apoyo para superar desafíos y vivir una vida autodeterminada.', 'items' => ['Actividades en el sitio', 'Opciones comunitarias', 'Desarrollo de habilidades']],
        ['icon' => 'fa-users', 'color' => 'icon-green', 'titulo' => 'Acceso Comunitario', 'desc' => 'Participación activa en la vida de la comunidad.', 'items' => ['Clases educativas', 'Clubes sociales', 'Actividades recreativas']],
        ['icon' => 'fa-home', 'color' => 'icon-orange', 'titulo' => 'Vida con Apoyo', 'desc' => 'Supervisión de hasta 24 horas en un entorno seguro.', 'items' => ['Apoyo residencial', 'Ambiente seguro', 'Atención continua']],
        ['icon' => 'fa-door-open', 'color' => 'icon-purple', 'titulo' => 'Vida Independiente', 'desc' => 'Servicios para quienes necesitan menos apoyo.', 'items' => ['Autonomía personal', 'Apoyo flexible', 'En su propio hogar']],
        ['icon' => 'fa-heart', 'color' => 'icon-cyan', 'titulo' => 'Vida en Familia', 'desc' => 'Apoyo según las necesidades de las familias.', 'items' => ['Respiro familiar', 'Capacitación', 'Recursos y guía']],
        ['icon' => 'fa-briefcase', 'color' => 'icon-pink', 'titulo' => 'Empleo Integrado', 'desc' => 'Oportunidades laborales en la comunidad.', 'items' => ['Capacitación laboral', 'Colocación de empleo', 'Seguimiento continuo']],
        ['icon' => 'fa-hands', 'color' => 'icon-teal', 'titulo' => 'Terapia Física', 'desc' => 'Rehabilitación y mejora de la movilidad.', 'items' => ['Evaluación personalizada', 'Ejercicios terapéuticos', 'Seguimiento de progreso']],
        ['icon' => 'fa-puzzle-piece', 'color' => 'icon-indigo', 'titulo' => 'Terapia Ocupacional', 'desc' => 'Desarrollo de habilidades para la vida diaria.', 'items' => ['Actividades cotidianas', 'Motricidad fina', 'Integración sensorial']],
        ['icon' => 'fa-user-nurse', 'color' => 'icon-rose', 'titulo' => 'Enfermería', 'desc' => 'Cuidados de salud especializados.', 'items' => ['Administración de medicamentos', 'Monitoreo de salud', 'Atención preventiva']],
    ],
    'en' => [
        ['icon' => 'fa-sun', 'color' => '', 'titulo' => 'Day Habilitation', 'desc' => 'Support to overcome challenges and live a self-determined life.', 'items' => ['On-site activities', 'Community options', 'Skills development']],
        ['icon' => 'fa-users', 'color' => 'icon-green', 'titulo' => 'Community Access', 'desc' => 'Active participation in community life.', 'items' => ['Educational classes', 'Social clubs', 'Recreational activities']],
        ['icon' => 'fa-home', 'color' => 'icon-orange', 'titulo' => 'Supported Living', 'desc' => 'Up to 24-hour supervision in a safe environment.', 'items' => ['Residential support', 'Safe environment', 'Continuous care']],
        ['icon' => 'fa-door-open', 'color' => 'icon-purple', 'titulo' => 'Independent Living', 'desc' => 'Services for those who need less support.', 'items' => ['Personal autonomy', 'Flexible support', 'In their own home']],
        ['icon' => 'fa-heart', 'color' => 'icon-cyan', 'titulo' => 'Family Living', 'desc' => 'Support according to family needs.', 'items' => ['Family respite', 'Training', 'Resources and guidance']],
        ['icon' => 'fa-briefcase', 'color' => 'icon-pink', 'titulo' => 'Integrated Employment', 'desc' => 'Job opportunities in the community.', 'items' => ['Job training', 'Job placement', 'Ongoing support']],
        ['icon' => 'fa-hands', 'color' => 'icon-teal', 'titulo' => 'Physical Therapy', 'desc' => 'Rehabilitation and mobility improvement.', 'items' => ['Personalized evaluation', 'Therapeutic exercises', 'Progress tracking']],
        ['icon' => 'fa-puzzle-piece', 'color' => 'icon-indigo', 'titulo' => 'Occupational Therapy', 'desc' => 'Development of daily living skills.', 'items' => ['Daily activities', 'Fine motor skills', 'Sensory integration']],
        ['icon' => 'fa-user-nurse', 'color' => 'icon-rose', 'titulo' => 'Nursing', 'desc' => 'Specialized health care.', 'items' => ['Medication administration', 'Health monitoring', 'Preventive care']],
    ]
];

$blog_posts = [
    'es' => [
        ['img' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400', 'categoria' => 'Comunidad', 'fecha' => '15 Ene 2025', 'titulo' => 'Celebrando la Inclusión en Las Cruces', 'excerpt' => 'Nuestros participantes disfrutaron de un día especial en el centro comunitario...', 'link' => '#blog'],
        ['img' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=400', 'categoria' => 'Salud', 'fecha' => '10 Ene 2025', 'titulo' => 'Importancia de la Terapia Física', 'excerpt' => 'Descubre cómo la terapia física mejora la calidad de vida de nuestros participantes...'],
        ['img' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=400', 'categoria' => 'Familia', 'fecha' => '05 Ene 2025', 'titulo' => 'Apoyo Familiar: Juntos Somos Más Fuertes', 'excerpt' => 'El rol fundamental de las familias en el proceso de desarrollo...'],
    ],
    'en' => [
        ['img' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400', 'categoria' => 'Community', 'fecha' => 'Jan 15, 2025', 'titulo' => 'Celebrating Inclusion in Las Cruces', 'excerpt' => 'Our participants enjoyed a special day at the community center...'],
        ['img' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=400', 'categoria' => 'Health', 'fecha' => 'Jan 10, 2025', 'titulo' => 'Importance of Physical Therapy', 'excerpt' => 'Discover how physical therapy improves the quality of life of our participants...'],
        ['img' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=400', 'categoria' => 'Family', 'fecha' => 'Jan 05, 2025', 'titulo' => 'Family Support: Together We Are Stronger', 'excerpt' => 'The fundamental role of families in the development process...'],
    ]
];

$calidad_items = [
    'es' => [
        ['icon' => 'fa-shield-alt', 'color' => '', 'titulo' => 'Protección CORS & XSS', 'desc' => 'Configuración avanzada de seguridad contra vulnerabilidades web.'],
        ['icon' => 'fa-lock', 'color' => 'icon-green', 'titulo' => 'Prevención CSRF', 'desc' => 'Tokens de seguridad en todos los formularios del sistema.'],
        ['icon' => 'fa-database', 'color' => 'icon-orange', 'titulo' => 'Protección SQL Injection', 'desc' => 'Consultas parametrizadas y validación de datos.'],
        ['icon' => 'fa-user-shield', 'color' => 'icon-purple', 'titulo' => 'Cumplimiento RGPD', 'desc' => 'Políticas de privacidad y consentimiento de datos.'],
        ['icon' => 'fa-search', 'color' => 'icon-cyan', 'titulo' => 'Optimización SEO', 'desc' => 'Meta tags, structured data y mejores prácticas.'],
        ['icon' => 'fa-tachometer-alt', 'color' => 'icon-pink', 'titulo' => 'Performance Lighthouse', 'desc' => 'Optimización continua con métricas de rendimiento.'],
        ['icon' => 'fa-mobile-alt', 'color' => 'icon-teal', 'titulo' => 'Diseño Responsivo', 'desc' => 'Adaptable a móviles, tablets y escritorio.'],
        ['icon' => 'fa-universal-access', 'color' => 'icon-indigo', 'titulo' => 'Accesibilidad WCAG', 'desc' => 'Cumplimiento de estándares de accesibilidad web.'],
    ],
    'en' => [
        ['icon' => 'fa-shield-alt', 'color' => '', 'titulo' => 'CORS & XSS Protection', 'desc' => 'Advanced security configuration against web vulnerabilities.'],
        ['icon' => 'fa-lock', 'color' => 'icon-green', 'titulo' => 'CSRF Prevention', 'desc' => 'Security tokens in all system forms.'],
        ['icon' => 'fa-database', 'color' => 'icon-orange', 'titulo' => 'SQL Injection Protection', 'desc' => 'Parameterized queries and data validation.'],
        ['icon' => 'fa-user-shield', 'color' => 'icon-purple', 'titulo' => 'GDPR Compliance', 'desc' => 'Privacy policies and data consent.'],
        ['icon' => 'fa-search', 'color' => 'icon-cyan', 'titulo' => 'SEO Optimization', 'desc' => 'Meta tags, structured data and best practices.'],
        ['icon' => 'fa-tachometer-alt', 'color' => 'icon-pink', 'titulo' => 'Lighthouse Performance', 'desc' => 'Continuous optimization with performance metrics.'],
        ['icon' => 'fa-mobile-alt', 'color' => 'icon-teal', 'titulo' => 'Responsive Design', 'desc' => 'Adaptable to mobile, tablet and desktop.'],
        ['icon' => 'fa-universal-access', 'color' => 'icon-indigo', 'titulo' => 'WCAG Accessibility', 'desc' => 'Web accessibility standards compliance.'],
    ]
];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Milagro de Vida Community Services - Servicios integrales para adultos con discapacidades del desarrollo en Las Cruces, New Mexico.">
    <meta name="keywords" content="Milagro de Vida, developmental disabilities, Las Cruces, New Mexico, community services">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Milagro de Vida Community Services, LLC">
    <meta property="og:title" content="Milagro de Vida Community Services">
    <meta property="og:description" content="Empowering Lives, Building Futures - Services for adults with developmental disabilities">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?php echo $lang == 'es' ? 'es_ES' : 'en_US'; ?>">
    <meta name="csrf-token" content="<?php echo bin2hex(random_bytes(32)); ?>">
    <title>Milagro de Vida | Community Services - Las Cruces, NM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* ===== VARIABLES ===== */
        :root {
            --primary: #de363e;
            --primary-light: #4bc0e0;
            --primary-dark: #1b2443;
            --secondary: #52a3b7;
            --accent: #72b0f7;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-500: #adb5bd;
            --gray-600: #6c757d;
            --gray-700: #495057;
            --gray-800: #343a40;
            --gray-900: #212529;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.15);
            --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.2);
            --transition: all 0.3s ease;
        }

        /* ===== BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--gray-700);
            line-height: 1.6;
            overflow-x: hidden;
            background: var(--white);
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .text-accent {
            color: var(--accent);
        }

        /* ===== NAVBAR ===== */
        .navbar {
            padding: 1rem 0;
            transition: var(--transition);
            background: transparent;
        }

        .navbar.scrolled {
            background: rgba(40, 35, 117, 0.98);
            backdrop-filter: blur(10px);
            padding: 0.5rem 0;
            box-shadow: var(--shadow-lg);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--white) !important;
        }

        /* Logo imagen en navbar */
        .brand-logo-img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 8px;
            background: var(--white);
            padding: 2px;
        }

        .brand-highlight {
            color: var(--accent);
        }

        .navbar-toggler {
            border: none;
            padding: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.5rem 0.85rem !important;
            margin: 0 0.15rem;
            border-radius: 8px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.95rem;
        }

        .navbar-nav .nav-link i {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--white) !important;
            background: rgba(255, 255, 255, 0.15);
        }

        .navbar-nav .nav-link:hover i,
        .navbar-nav .nav-link.active i {
            opacity: 1;
        }

        .lang-toggle {
            display: flex;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            overflow: hidden;
            margin-right: 0.75rem;
        }

        .lang-btn {
            padding: 0.4rem 0.75rem;
            border: none;
            background: transparent;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .lang-btn:hover {
            color: var(--white);
        }

        .lang-btn.active {
            background: var(--accent);
            color: var(--primary-dark);
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            border: none;
            color: var(--primary-dark) !important;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(82, 183, 136, 0.4);
            color: var(--primary-dark) !important;
        }

        /* ===== HERO ===== */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            position: relative;
            display: flex;
            align-items: center;
            padding-top: 80px;
            overflow: hidden;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-shapes .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: var(--secondary);
            top: -100px;
            right: -100px;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: var(--accent);
            bottom: -50px;
            left: -50px;
            animation-delay: 5s;
        }

        .shape-3 {
            width: 200px;
            height: 200px;
            background: #f4a261;
            top: 50%;
            left: 20%;
            animation-delay: 10s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            25% {
                transform: translate(30px, 30px) rotate(90deg);
            }

            50% {
                transform: translate(0, 50px) rotate(180deg);
            }

            75% {
                transform: translate(-30px, 30px) rotate(270deg);
            }
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            color: var(--accent);
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-badge i {
            color: #f4a261;
        }

        .hero-title {
            font-size: 2.75rem;
            font-weight: 800;
            color: var(--white);
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .hero-description {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2rem;
            max-width: 550px;
        }

        .hero-features {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .hero-feature {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
        }

        .hero-feature i {
            color: var(--accent);
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 3rem;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            color: var(--primary-dark);
            border: none;
            font-weight: 600;
            padding: 0.875rem 1.75rem;
            border-radius: 12px;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(82, 183, 136, 0.4);
            color: var(--primary-dark);
        }

        .hero-stats {
            display: flex;
            gap: 2rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--white);
        }

        .stat-label {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .stat-divider {
            width: 1px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
        }

        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 400px;
        }

        .visual-main {
            width: 260px;
            height: 260px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255, 255, 255, 0.2);
            animation: pulse 3s ease-in-out infinite;
            overflow: hidden;
        }

        /* Logo grande en hero visual */
        .visual-main img {
            width: 180px;
            height: 180px;
            object-fit: contain;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .visual-card {
            position: absolute;
            background: var(--white);
            padding: 0.875rem 1rem;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 0.6rem;
            animation: floatCard 4s ease-in-out infinite;
        }

        .visual-card i {
            color: var(--primary);
            font-size: 1.1rem;
        }

        .visual-card span {
            font-weight: 600;
            color: var(--gray-800);
            font-size: 0.85rem;
        }

        .card-1 {
            top: 5%;
            right: 0%;
            animation-delay: 0s;
        }

        .card-2 {
            bottom: 25%;
            left: -10%;
            animation-delay: 1s;
        }

        .card-3 {
            bottom: 0%;
            right: 10%;
            animation-delay: 2s;
        }

        @keyframes floatCard {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* ===== SECTIONS ===== */
        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(45, 106, 79, 0.1);
            color: var(--primary);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--primary-dark);
            margin-bottom: 1rem;
        }

        .section-description {
            font-size: 1.05rem;
            color: var(--gray-600);
            max-width: 700px;
            margin: 0 auto;
        }

        /* ===== MISSION ===== */
        .mission-section {
            padding: 5rem 0;
            background: var(--gray-100);
        }

        .mission-card {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            border-radius: 25px;
            padding: 2.5rem;
            color: var(--white);
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }

        .mission-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .mission-card.vision {
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            color: var(--primary-dark);
        }

        .mission-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
        }

        .mission-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .mission-card p {
            font-size: 1rem;
            line-height: 1.8;
            opacity: 0.95;
        }

        /* ===== SERVICES ===== */
        .services-section {
            padding: 6rem 0;
            background: var(--white);
        }

        .service-card {
            background: var(--white);
            border-radius: 20px;
            padding: 1.75rem;
            height: 100%;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .service-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            color: var(--white);
            margin-bottom: 1rem;
        }

        .icon-green {
            background: linear-gradient(135deg, #059669, #10b981);
        }

        .icon-orange {
            background: linear-gradient(135deg, #d97706, #f59e0b);
        }

        .icon-purple {
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
        }

        .icon-cyan {
            background: linear-gradient(135deg, #0891b2, #06b6d4);
        }

        .icon-pink {
            background: linear-gradient(135deg, #db2777, #f472b6);
        }

        .icon-teal {
            background: linear-gradient(135deg, #0d9488, #14b8a6);
        }

        .icon-indigo {
            background: linear-gradient(135deg, #4f46e5, #818cf8);
        }

        .icon-rose {
            background: linear-gradient(135deg, #e11d48, #fb7185);
        }

        /* === FIX: Descripción y lista siempre visibles === */
        .service-card h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        .service-card>p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 0.85rem;
            line-height: 1.6;
        }

        .service-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .service-list li {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .service-list li i {
            color: var(--primary);
            font-size: 0.7rem;
            flex-shrink: 0;
        }

        /* ===== QUALITY ===== */
        .quality-section {
            padding: 6rem 0;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            position: relative;
            overflow: hidden;
        }

        .quality-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .quality-section .section-badge {
            background: rgba(255, 255, 255, 0.1);
            color: var(--accent);
        }

        .quality-section .section-title {
            color: var(--white);
        }

        .quality-section .section-description {
            color: rgba(255, 255, 255, 0.7);
        }

        /* === FIX: calidad cards con desc visible === */
        .quality-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 1.75rem;
            text-align: center;
            height: 100%;
            transition: var(--transition);
        }

        .quality-card:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-5px);
        }

        .quality-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--primary-dark);
            margin-bottom: 1rem;
        }

        .quality-card h4 {
            font-weight: 700;
            color: var(--white);
            margin-bottom: 0.6rem;
            font-size: 1rem;
        }

        .quality-card p {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.88rem;
            margin: 0;
            line-height: 1.6;
        }

        /* ===== BLOG ===== */
        .blog-section {
            padding: 6rem 0;
            background: var(--gray-50);
        }

        .blog-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
        }

        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .blog-img {
            height: 200px;
            overflow: hidden;
        }

        .blog-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .blog-card:hover .blog-img img {
            transform: scale(1.1);
        }

        .blog-content {
            padding: 1.5rem;
        }

        .blog-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.75rem;
            font-size: 0.85rem;
        }

        .blog-category {
            background: rgba(45, 106, 79, 0.1);
            color: var(--primary);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 500;
        }

        .blog-date {
            color: var(--gray-500);
        }

        .blog-card h4 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        .blog-card p {
            color: var(--gray-600);
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }

        .blog-link {
            color: var(--primary);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: var(--transition);
        }

        .blog-link:hover {
            gap: 0.75rem;
            color: var(--primary-dark);
        }

        /* ===== ABOUT ===== */
        .about-section {
            padding: 6rem 0;
            background: var(--white);
        }

        .about-visual {
            position: relative;
            display: flex;
            justify-content: center;
            padding: 2rem;
        }

        .about-main-card {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            border-radius: 30px;
            padding: 3rem;
            text-align: center;
            color: var(--white);
            width: 100%;
        }

        .about-main-card i {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            opacity: 0.9;
        }

        .about-main-card h3 {
            font-size: 2.5rem;
            font-weight: 800;
        }

        .about-main-card p {
            font-size: 1rem;
            opacity: 0.8;
        }

        .about-badge {
            position: absolute;
            bottom: 0;
            right: 10%;
            background: var(--white);
            padding: 1rem 1.25rem;
            border-radius: 14px;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .about-badge i {
            font-size: 1.3rem;
            color: var(--primary);
        }

        .about-badge span {
            font-weight: 600;
            color: var(--gray-800);
            font-size: 0.9rem;
        }

        .about-content {
            padding-left: 2rem;
        }

        .about-text {
            color: var(--gray-600);
            font-size: 1rem;
            margin-bottom: 1.25rem;
            line-height: 1.8;
        }

        .about-features {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .about-feature {
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
        }

        .feature-icon {
            width: 42px;
            height: 42px;
            background: rgba(45, 106, 79, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }

        .feature-icon.icon-green {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
        }

        .feature-icon.icon-orange {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .feature-text h5 {
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 0.15rem;
            font-size: 0.95rem;
        }

        .feature-text p {
            color: var(--gray-500);
            font-size: 0.85rem;
            margin: 0;
        }

        /* ===== CTA ===== */
        .cta-section {
            padding: 5rem 0;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
        }

        .cta-content {
            color: var(--primary-dark);
        }

        .cta-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            animation: pulse 2s infinite;
        }

        .cta-content h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .cta-content p {
            font-size: 1.05rem;
            max-width: 600px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* ===== CONTACT ===== */
        .contact-section {
            padding: 6rem 0;
            background: var(--white);
        }

        .contact-card {
            background: var(--gray-100);
            border-radius: 20px;
            padding: 1.75rem;
            text-align: center;
            height: 100%;
            transition: var(--transition);
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .contact-icon {
            width: 65px;
            height: 65px;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--white);
            margin-bottom: 1.25rem;
        }

        .contact-card h4 {
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 0.6rem;
            font-size: 1.1rem;
        }

        .contact-card p {
            color: var(--gray-600);
            margin: 0;
            line-height: 1.7;
            font-size: 0.95rem;
        }

        .contact-card a {
            color: var(--primary);
        }

        .contact-card a:hover {
            text-decoration: underline;
        }

        .contact-form-card {
            background: var(--white);
            border-radius: 25px;
            padding: 2.5rem;
            box-shadow: var(--shadow-lg);
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 0.4rem;
            font-size: 0.9rem;
        }

        .form-control,
        .form-select {
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            padding: 0.7rem 1rem;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(45, 106, 79, 0.1);
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .map-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        /* ===== FOOTER ===== */
        .main-footer {
            background: var(--primary-dark);
            color: var(--white);
        }

        .footer-top {
            padding: 4rem 0 3rem;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 1rem;
        }

        .footer-logo-img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: var(--white);
            border-radius: 8px;
            padding: 3px;
        }

        .footer-brand p {
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 1.25rem;
            line-height: 1.7;
            font-size: 0.95rem;
        }

        .footer-social {
            display: flex;
            gap: 0.6rem;
        }

        .footer-social a {
            width: 38px;
            height: 38px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            transition: var(--transition);
        }

        .footer-social a:hover {
            background: var(--accent);
            color: var(--primary-dark);
            transform: translateY(-3px);
        }

        .footer-top h5 {
            font-weight: 700;
            margin-bottom: 1.25rem;
            color: var(--white);
            font-size: 1.05rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.6rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.6);
            transition: var(--transition);
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .footer-links a:hover {
            color: var(--accent);
            padding-left: 5px;
        }

        .footer-contact p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0.6rem;
            font-size: 0.9rem;
        }

        .footer-contact a {
            color: rgba(255, 255, 255, 0.7);
        }

        .footer-contact a:hover {
            color: var(--accent);
        }

        .footer-contact i {
            color: var(--accent);
            width: 18px;
            margin-right: 0.4rem;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.25rem 0;
        }

        .footer-bottom p {
            color: rgba(255, 255, 255, 0.6);
            margin: 0;
            font-size: 0.85rem;
        }

        .footer-bottom a {
            color: rgba(255, 255, 255, 0.6);
            margin: 0 0.4rem;
            font-size: 0.85rem;
        }

        .footer-bottom a:hover {
            color: var(--accent);
        }

        /* ===== SCROLL TO TOP ===== */
        .scroll-to-top {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            border: none;
            border-radius: 14px;
            color: var(--primary-dark);
            font-size: 1.15rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: var(--transition);
            z-index: 9999;
            box-shadow: 0 8px 25px rgba(82, 183, 136, 0.3);
        }

        .scroll-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .scroll-to-top:hover {
            transform: translateY(-5px);
        }

        /* ===== CHATBOT ===== */
        .chatbot-launcher {
            position: fixed;
            bottom: 5.5rem;
            right: 1.5rem;
            z-index: 9998;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.6rem;
        }

        .chatbot-bubble-hint {
            background: var(--primary-dark);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 20px 20px 4px 20px;
            font-size: 0.82rem;
            font-weight: 500;
            white-space: nowrap;
            box-shadow: var(--shadow-lg);
            animation: hintPop 0.5s ease;
            position: relative;
        }

        .chatbot-bubble-hint::after {
            content: '';
            position: absolute;
            bottom: -6px;
            right: 18px;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 6px solid var(--primary-dark);
        }

        @keyframes hintPop {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chatbot-btn {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            border: none;
            border-radius: 18px;
            color: var(--white);
            font-size: 1.6rem;
            cursor: pointer;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35), 0 0 0 0 rgba(99, 102, 241, 0.4);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            animation: aiPulseRing 2.5s infinite;
        }

        @keyframes aiPulseRing {
            0% {
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35), 0 0 0 0 rgba(99, 102, 241, 0.5);
            }

            70% {
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35), 0 0 0 14px rgba(99, 102, 241, 0);
            }

            100% {
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35), 0 0 0 0 rgba(99, 102, 241, 0);
            }
        }

        .chatbot-btn:hover {
            transform: scale(1.1) rotate(-4deg);
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.4);
        }

        /* SVG IA animado dentro del botón */
        .chatbot-btn .ai-icon {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chatbot-btn .ai-icon svg {
            width: 32px;
            height: 32px;
            filter: drop-shadow(0 0 6px rgba(139, 92, 246, 0.8));
        }

        .chatbot-btn .online-dot {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 14px;
            height: 14px;
            background: #22c55e;
            border-radius: 50%;
            border: 2.5px solid #0f2027;
            animation: blinkDot 2s infinite;
        }

        @keyframes blinkDot {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                transform: scale(0.85);
            }
        }

        /* Modal Chatbot */
        .chatbot-modal {
            position: fixed;
            bottom: 9.5rem;
            right: 1.5rem;
            width: 340px;
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            z-index: 10000;
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: chatSlideUp 0.3s ease;
        }

        .chatbot-modal.open {
            display: flex;
        }

        @keyframes chatSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .chatbot-header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .chatbot-header-avatar {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--accent);
            overflow: hidden;
        }

        .chatbot-header-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .chatbot-header-info {
            flex: 1;
        }

        .chatbot-header-info strong {
            display: block;
            color: var(--white);
            font-size: 0.95rem;
        }

        .chatbot-header-info span {
            color: rgba(255, 255, 255, 0.65);
            font-size: 0.78rem;
        }

        .chatbot-header-online {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.1rem;
        }

        .chatbot-header-online .dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
        }

        .chatbot-close {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: var(--white);
            width: 30px;
            height: 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .chatbot-close:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .chatbot-body {
            padding: 1.25rem;
            max-height: 280px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            background: #f0f7f4;
        }

        .chatbot-body::-webkit-scrollbar {
            width: 4px;
        }

        .chatbot-body::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 4px;
        }

        .chat-msg {
            display: flex;
            gap: 0.5rem;
            align-items: flex-end;
        }

        .chat-msg.user {
            flex-direction: row-reverse;
        }

        .chat-msg-bubble {
            background: var(--white);
            padding: 0.6rem 0.9rem;
            border-radius: 16px 16px 16px 4px;
            font-size: 0.87rem;
            color: var(--gray-800);
            max-width: 80%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
            line-height: 1.5;
        }

        .chat-msg.user .chat-msg-bubble {
            background: var(--primary);
            color: var(--white);
            border-radius: 16px 16px 4px 16px;
        }

        .chat-msg-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            overflow: hidden;
            background: var(--primary);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            color: var(--white);
        }

        .chat-msg-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .chatbot-typing {
            display: flex;
            gap: 4px;
            align-items: center;
            padding: 0.5rem 0.75rem;
        }

        .chatbot-typing span {
            width: 7px;
            height: 7px;
            background: var(--primary);
            border-radius: 50%;
            animation: typingBounce 1.2s infinite;
            opacity: 0.5;
        }

        .chatbot-typing span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .chatbot-typing span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typingBounce {

            0%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-6px);
            }
        }

        .chatbot-quick-options {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            padding: 0 1.25rem 0.75rem;
            background: #f0f7f4;
        }

        .chatbot-quick-btn {
            background: rgba(45, 106, 79, 0.1);
            border: 1px solid rgba(45, 106, 79, 0.2);
            color: var(--primary);
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .chatbot-quick-btn:hover {
            background: var(--primary);
            color: var(--white);
        }

        .chatbot-footer {
            padding: 0.875rem 1rem;
            border-top: 1px solid var(--gray-200);
            display: flex;
            gap: 0.5rem;
            background: var(--white);
        }

        .chatbot-input {
            flex: 1;
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            padding: 0.5rem 0.875rem;
            font-size: 0.875rem;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: var(--transition);
        }

        .chatbot-input:focus {
            border-color: var(--primary);
        }

        .chatbot-send-btn {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 10px;
            color: var(--white);
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .chatbot-send-btn:hover {
            transform: scale(1.1);
        }

        /* ===== MODAL LOGIN ===== */
        .modal-login .modal-content {
            border-radius: 20px;
            overflow: hidden;
            border: none;
        }

        .modal-login .modal-header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            border: none;
            padding: 1.5rem 1.75rem;
        }

        .modal-login .modal-header .modal-title {
            color: var(--white);
            font-weight: 700;
        }

        .modal-login .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-login .modal-body {
            padding: 2rem;
        }

        .modal-login .modal-footer {
            border-top: 1px solid var(--gray-200);
            padding: 1rem 1.75rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1199.98px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .section-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: rgba(27, 67, 50, 0.98);
                backdrop-filter: blur(10px);
                padding: 1.5rem;
                border-radius: 15px;
                margin-top: 1rem;
            }

            .navbar-buttons {
                flex-direction: column;
                width: 100%;
                margin-top: 1rem;
                gap: 0.5rem;
            }

            .navbar-buttons .btn,
            .navbar-buttons .lang-toggle {
                width: 100%;
                justify-content: center;
            }

            .lang-toggle {
                margin-right: 0;
                margin-bottom: 0.5rem;
            }

            .hero-title {
                font-size: 2.25rem;
            }

            .hero-stats {
                gap: 1.5rem;
            }

            .stat-divider {
                display: none;
            }

            .about-content {
                padding-left: 0;
                margin-top: 3rem;
            }
        }

        @media (max-width: 767.98px) {
            .hero-title {
                font-size: 1.875rem;
            }

            .hero-description {
                font-size: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .hero-buttons .btn {
                width: 100%;
                justify-content: center;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .cta-content h2 {
                font-size: 1.5rem;
            }

            .contact-form-card {
                padding: 1.75rem;
            }

            .footer-bottom {
                text-align: center;
            }

            .footer-bottom .text-md-end {
                text-align: center !important;
                margin-top: 0.75rem;
            }

            .visual-card {
                display: none;
            }

            .blog-img {
                height: 180px;
            }

            .chatbot-modal {
                width: 300px;
                right: 1rem;
            }
        }

        @media (max-width: 575.98px) {
            html {
                font-size: 14px;
            }

            .hero-title {
                font-size: 1.75rem;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }

            .brand-logo-img {
                width: 40px;
                height: 40px;
            }

            .section-badge {
                font-size: 0.8rem;
                padding: 0.4rem 1rem;
            }
        }

        @media print {

            .navbar,
            .scroll-to-top,
            .cta-section,
            .chatbot-launcher,
            .chatbot-modal {
                display: none !important;
            }

            .hero-section {
                min-height: auto;
                padding: 2rem 0;
            }

            body {
                color: #000;
            }
        }

        /* ===== BOTÓN FLOTANTE COMENTARIOS ===== */
        .comments-fab {
            position: fixed;
            bottom: 5.5rem;
            left: 1.5rem;
            z-index: 9998;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .comments-fab-hint {
            background: var(--primary-dark);
            color: var(--white);
            padding: 0.45rem 0.9rem;
            border-radius: 20px 20px 20px 4px;
            font-size: 0.8rem;
            font-weight: 500;
            white-space: nowrap;
            box-shadow: var(--shadow-lg);
            animation: hintPop 0.5s ease;
            position: relative;
        }

        .comments-fab-hint::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 18px;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-top: 6px solid var(--primary-dark);
        }

        .comments-fab-btn {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            border: none;
            border-radius: 18px;
            color: var(--white);
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 8px 28px rgba(245, 158, 11, 0.45);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            animation: fabPulse 2.8s infinite;
        }

        @keyframes fabPulse {
            0% {
                box-shadow: 0 8px 28px rgba(245, 158, 11, 0.45), 0 0 0 0 rgba(245, 158, 11, 0.4);
            }

            70% {
                box-shadow: 0 8px 28px rgba(245, 158, 11, 0.45), 0 0 0 14px rgba(245, 158, 11, 0);
            }

            100% {
                box-shadow: 0 8px 28px rgba(245, 158, 11, 0.45), 0 0 0 0 rgba(245, 158, 11, 0);
            }
        }

        .comments-fab-btn:hover {
            transform: scale(1.1) rotate(4deg);
        }

        .comments-fab-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            min-width: 20px;
            height: 20px;
            background: var(--primary);
            color: var(--white);
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--white);
            padding: 0 4px;
        }

        /* ===== MODAL COMENTARIOS ===== */
        .modal-comments .modal-dialog {
            max-width: 720px;
        }

        .modal-comments .modal-content {
            border-radius: 24px;
            overflow: hidden;
            border: none;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.25);
        }

        .modal-comments .modal-header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            border: none;
            padding: 1.5rem 1.75rem;
            position: relative;
            overflow: hidden;
        }

        .modal-comments .modal-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* Estadísticas top */
        .cm-stats-bar {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }

        .cm-stat {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.12);
            padding: 0.45rem 1rem;
            border-radius: 50px;
            color: var(--white);
            font-size: 0.88rem;
            font-weight: 600;
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            transition: var(--transition);
            cursor: default;
        }

        .cm-stat i {
            font-size: 1rem;
        }

        .cm-stat.stat-visits i {
            color: #60a5fa;
        }

        .cm-stat.stat-likes i {
            color: #f87171;
        }

        .cm-stat.stat-comments i {
            color: #fbbf24;
        }

        .cm-stat-num {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--white);
        }

        /* Cuerpo del modal */
        .modal-comments .modal-body {
            padding: 0;
            background: var(--gray-50);
            max-height: 75vh;
            overflow-y: auto;
        }

        .modal-comments .modal-body::-webkit-scrollbar {
            width: 5px;
        }

        .modal-comments .modal-body::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 5px;
        }

        /* Formulario de nuevo comentario */
        .cm-form-wrap {
            background: var(--white);
            padding: 1.5rem 1.75rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .cm-form-title {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .cm-form-title i {
            color: var(--primary);
        }

        .cm-rating-wrap {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 1rem;
        }

        .cm-rating-label {
            font-size: 0.85rem;
            color: var(--gray-600);
            font-weight: 500;
            margin-right: 0.5rem;
        }

        .cm-star {
            font-size: 1.6rem;
            cursor: pointer;
            color: var(--gray-300);
            transition: color 0.15s ease, transform 0.15s ease;
            line-height: 1;
        }

        .cm-star:hover,
        .cm-star.active {
            color: #f59e0b;
            transform: scale(1.2);
        }

        .cm-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .cm-form-row input,
        .cm-textarea {
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            padding: 0.65rem 1rem;
            font-family: 'Poppins', sans-serif;
            font-size: 0.88rem;
            outline: none;
            transition: var(--transition);
            width: 100%;
            color: var(--gray-800);
            background: var(--gray-50);
        }

        .cm-form-row input:focus,
        .cm-textarea:focus {
            border-color: var(--primary);
            background: var(--white);
        }

        .cm-textarea {
            resize: vertical;
            min-height: 80px;
        }

        .cm-submit-btn {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: var(--white);
            border: none;
            border-radius: 10px;
            padding: 0.7rem 1.75rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .cm-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(45, 106, 79, 0.35);
        }

        /* Lista de comentarios */
        .cm-list-wrap {
            padding: 1.25rem 1.75rem;
        }

        .cm-list-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .cm-list-title {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .cm-sort-btn {
            background: rgba(45, 106, 79, 0.08);
            border: 1px solid rgba(45, 106, 79, 0.15);
            color: var(--primary);
            border-radius: 8px;
            padding: 0.3rem 0.75rem;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .cm-sort-btn:hover {
            background: var(--primary);
            color: var(--white);
        }

        /* Tarjeta de comentario */
        .cm-card {
            background: var(--white);
            border-radius: 16px;
            padding: 1.1rem 1.25rem;
            margin-bottom: 0.875rem;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            animation: cmSlideIn 0.4s ease;
        }

        @keyframes cmSlideIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cm-card:hover {
            box-shadow: var(--shadow);
            border-color: var(--accent);
        }

        .cm-card-top {
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
            margin-bottom: 0.6rem;
        }

        .cm-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--white);
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .cm-meta {
            flex: 1;
        }

        .cm-author {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 0.92rem;
        }

        .cm-date {
            font-size: 0.75rem;
            color: var(--gray-500);
            margin-top: 1px;
        }

        .cm-stars-display {
            display: flex;
            gap: 2px;
            margin-top: 2px;
        }

        .cm-stars-display i {
            color: #f59e0b;
            font-size: 0.72rem;
        }

        .cm-stars-display i.empty {
            color: var(--gray-300);
        }

        .cm-text {
            color: var(--gray-700);
            font-size: 0.88rem;
            line-height: 1.65;
            margin-bottom: 0.75rem;
        }

        .cm-card-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .cm-like-btn {
            background: none;
            border: 1px solid var(--gray-200);
            border-radius: 20px;
            padding: 0.3rem 0.75rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--gray-600);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            transition: var(--transition);
        }

        .cm-like-btn:hover,
        .cm-like-btn.liked {
            background: rgba(239, 68, 68, 0.08);
            border-color: #ef4444;
            color: #ef4444;
        }

        .cm-like-btn i {
            font-size: 0.8rem;
        }

        .cm-verified {
            font-size: 0.75rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-weight: 500;
        }

        /* Estado vacío */
        .cm-empty {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--gray-500);
        }

        .cm-empty i {
            font-size: 2.5rem;
            opacity: 0.3;
            display: block;
            margin-bottom: 0.75rem;
        }

        .cm-empty p {
            font-size: 0.9rem;
        }

        /* Promedio de estrellas */
        .cm-avg-wrap {
            background: rgba(45, 106, 79, 0.06);
            border: 1px solid rgba(45, 106, 79, 0.12);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .cm-avg-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-dark);
            line-height: 1;
        }

        .cm-avg-stars {
            display: flex;
            gap: 3px;
        }

        .cm-avg-stars i {
            color: #f59e0b;
            font-size: 0.85rem;
        }

        .cm-avg-stars i.half {
            opacity: 0.5;
        }

        .cm-avg-label {
            font-size: 0.78rem;
            color: var(--gray-500);
            margin-top: 2px;
        }

        @media (max-width: 575.98px) {
            .cm-form-row {
                grid-template-columns: 1fr;
            }

            .comments-fab {
                bottom: 5rem;
                left: 1rem;
            }

            .modal-comments .modal-dialog {
                margin: 0.5rem;
            }

            .cm-stats-bar {
                gap: 0.75rem;
            }

            /* --- LOGO NAVBAR: FUERZA BRUTA --- */
            .brand-icon {
                all: unset !important;
                /* Borra todas las propiedades anteriores (fondo, tamaño, etc.) */
                display: inline-flex !important;
                width: auto !important;
                height: auto !important;
                margin-right: 12px !important;
            }

            .navbar-logo-img {
                width: 30px !important;
                /* Tamaño pequeño forzado */
                height: 30px !important;
                max-width: 30px !important;
                object-fit: contain !important;
                display: block !important;
            }

            /* --- LOGO HERO: ANIMACIÓN FORZADA --- */
            .visual-main {
                perspective: 1000px !important;
                display: block !important;
            }

            .visual-main img {
                width: 120px !important;
                height: auto !important;
                display: block !important;
                margin: 0 auto !important;
                /* Aplicación directa de la animación */
                animation: giroY 6s linear infinite !important;
            }

            /* --- KEYFRAMES (Asegúrate que no estén duplicados) --- */
            @keyframes giroY {
                0% {
                    transform: rotateY(0deg);
                }

                100% {
                    transform: rotateY(360deg);
                }
            }
        }

        /* 3. IMPORTANTE: Elimina el bloque "@keyframes pulse" anterior para que no choque */
    </style>
</head>

<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="#inicio">
                <div class="brand-icon">
                    <img src="assets/img/logo-mdvcsllc.png" class="navbar-logo-img" alt="Logo">
                </div>
                <span><span class="brand-highlight">Milagro</span> de Vida</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-white"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#inicio"><i class="fas fa-home"></i><?php echo $t['nav_inicio']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#servicios"><i class="fas fa-hands-holding-heart"></i><?php echo $t['nav_servicios']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#calidad"><i class="fas fa-shield-alt"></i><?php echo $t['nav_calidad']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#blog"><i class="fas fa-newspaper"></i><?php echo $t['nav_blog']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#nosotros"><i class="fas fa-users"></i><?php echo $t['nav_nosotros']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto"><i class="fas fa-envelope"></i><?php echo $t['nav_contacto']; ?></a></li>
                </ul>
                <div class="navbar-buttons d-flex align-items-center">
                    <div class="lang-toggle" style="border:1.5px solid rgba(255,255,255,0.3);border-radius:10px;">
                        <a href="?lang=es" class="lang-btn <?php echo $lang == 'es' ? 'active' : ''; ?>"
                            style="<?php echo $lang == 'es' ? 'background:var(--accent);color:var(--primary-dark);font-weight:700;' : ''; ?>">
                            🇪🇸 <span class="d-none d-md-inline">Español</span><span class="d-md-none">ES</span>
                        </a>
                        <a href="?lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>"
                            style="<?php echo $lang == 'en' ? 'background:var(--accent);color:var(--primary-dark);font-weight:700;' : ''; ?>">
                            🇺🇸 <span class="d-none d-md-inline">English</span><span class="d-md-none">EN</span>
                        </a>
                    </div>
                    <a href="#contacto" class="btn btn-outline-light me-2 d-none d-lg-flex">
                        <i class="fas fa-phone-alt"></i>
                        <span class="ms-2"><?php echo $t['btn_info']; ?></span>
                    </a>
                    <!-- Botón que abre modal de login -->
                    <a href="index.php?controller=auth&action=login" class="btn btn-accent">
                        <i class="fas fa-sign-in-alt"></i>
                        <span><?php echo $t['btn_acceso']; ?></span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== MODAL DE LOGIN ===== -->
    <div class="modal fade modal-login" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-3">
                        <img src="public/assets/img/logo1a.php" alt="Logo" style="width:36px;height:36px;object-fit:contain;background:rgba(255,255,255,0.15);border-radius:8px;padding:2px;" onerror="this.style.display='none'">
                        <h5 class="modal-title mb-0" id="loginModalLabel">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            <?php echo $lang == 'es' ? 'Acceso al Sistema' : 'System Access'; ?>
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-4" style="font-size:0.9rem;">
                        <?php echo $lang == 'es'
                            ? 'Ingresa tus credenciales para acceder al portal del personal.'
                            : 'Enter your credentials to access the staff portal.'; ?>
                    </p>
                    <form action="index.php?controller=auth&action=login" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo bin2hex(random_bytes(32)); ?>">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-user me-1 text-success"></i>
                                <?php echo $lang == 'es' ? 'Usuario o Correo' : 'Username or Email'; ?>
                            </label>
                            <input type="text" name="username" class="form-control"
                                placeholder="<?php echo $lang == 'es' ? 'Ingresa tu usuario' : 'Enter your username'; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-lock me-1 text-success"></i>
                                <?php echo $lang == 'es' ? 'Contraseña' : 'Password'; ?>
                            </label>
                            <div class="input-group">
                                <input type="password" name="password" class="form-control" id="modalPassword"
                                    placeholder="<?php echo $lang == 'es' ? 'Ingresa tu contraseña' : 'Enter your password'; ?>" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleModalPass()">
                                    <i class="fas fa-eye" id="modalPassIcon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberModal">
                            <label class="form-check-label" for="rememberModal" style="font-size:0.9rem;">
                                <?php echo $lang == 'es' ? 'Recordar sesión' : 'Remember session'; ?>
                            </label>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary-custom btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                <?php echo $lang == 'es' ? 'Ingresar al Sistema' : 'Login to System'; ?>
                            </button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <a href="#" class="text-muted" style="font-size:0.85rem;">
                            <i class="fas fa-key me-1"></i>
                            <?php echo $lang == 'es' ? '¿Olvidaste tu contraseña?' : 'Forgot your password?'; ?>
                        </a>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1 text-success"></i>
                        <?php echo $lang == 'es'
                            ? 'Conexión segura y encriptada'
                            : 'Secure and encrypted connection'; ?>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== HERO SECTION ===== -->
    <section id="inicio" class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="container position-relative">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
                    <div class="hero-badge">
                        <i class="fas fa-star"></i>
                        <span><?php echo $t['hero_badge']; ?></span>
                    </div>
                    <h1 class="hero-title">
                        <?php echo $t['hero_title_1']; ?>
                        <span class="text-gradient"><?php echo $t['hero_title_2']; ?></span>,
                        <br><?php echo $t['hero_title_3']; ?>
                        <span class="text-gradient"><?php echo $t['hero_title_4']; ?></span>
                    </h1>
                    <p class="hero-description"><?php echo $t['hero_desc']; ?></p>
                    <div class="hero-features">
                        <div class="hero-feature"><i class="fas fa-check-circle"></i><span><?php echo $t['hero_feature_1']; ?></span></div>
                        <div class="hero-feature"><i class="fas fa-check-circle"></i><span><?php echo $t['hero_feature_2']; ?></span></div>
                        <div class="hero-feature"><i class="fas fa-check-circle"></i><span><?php echo $t['hero_feature_3']; ?></span></div>
                    </div>
                    <div class="hero-buttons">
                        <a href="#servicios" class="btn btn-primary-custom btn-lg">
                            <i class="fas fa-hands-holding-heart"></i>
                            <span><?php echo $t['btn_servicios']; ?></span>
                        </a>
                        <a href="tel:+15756446306" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-phone-alt"></i>
                            <span>(575) 644-6306</span>
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="stat-item graphics-impact">
                            <div class="stat-icon-wrapper">
                                <i class="fas fa-hand-holding-heart" style="font-size: 40px; color: #fff;"></i>
                            </div>
                            <div class="stat-label">Vidas Transformadas</div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item">
                            <div class="stat-number"> + <data-count="20">20</span></div>
                            <div class="stat-label"><?php echo $t['stat_anos']; ?></div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item">
                            <div class="stat-number" data-count="9">0</div>
                            <div class="stat-label"><?php echo $t['stat_servicios']; ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block" data-aos="fade-left" data-aos-duration="1000">
                    <div class="hero-visual">

                        <!-- Logo en círculo hero -->
                        <div class="visual-container" style="position: relative; width: 300px; height: 300px; display: flex; align-items: center; justify-content: center; perspective: 1000px; margin: 0 auto;">

                            <div class="background-circle" style="
                                position: absolute;
                                width: 250px;
                                height: 250px;
                                background: rgba(255, 255, 255, 0.1); /* Blanco transparente */
                                border: 2px solid rgba(58, 88, 206, 0.2);
                                border-radius: 50%;
                                animation: desplazamiento 8s ease-in-out infinite;
                                z-index: 1;
                            "></div>

                            <div class="logo-rotate" style="position: relative; z-index: 2;">
                                <img src="assets/img/Logo5d.png"
                                    alt="Milagro de Vida"
                                    style="width: 150px; height: auto; animation: giroY 10s linear infinite;">
                            </div>
                        </div>

                        <style>
                            /* Animación del giro del logo (Este a Oeste) */
                            @keyframes giroY {
                                from {
                                    transform: rotateY(0deg);
                                }

                                to {
                                    transform: rotateY(360deg);
                                }
                            }

                            /* Animación de desplazamiento suave del círculo de fondo */
                            @keyframes desplazamiento {

                                0%,
                                100% {
                                    transform: translate(0, 0);
                                }

                                25% {
                                    transform: translate(10px, -15px);
                                }

                                50% {
                                    transform: translate(-10px, 10px);
                                }

                                75% {
                                    transform: translate(15px, 5px);
                                }
                            }
                        </style>
                        </style>
                        <div class="visual-card card-1">
                            <i class="fas fa-home"></i>
                            <span><?php echo $lang == 'es' ? 'Vida Independiente' : 'Independent Living'; ?></span>
                        </div>
                        <div class="visual-card card-2">
                            <i class="fas fa-users"></i>
                            <span><?php echo $lang == 'es' ? 'Inclusión Social' : 'Social Inclusion'; ?></span>
                        </div>
                        <div class="visual-card card-3">
                            <i class="fas fa-heart"></i>
                            <span><?php echo $lang == 'es' ? 'Apoyo Familiar' : 'Family Support'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== MISIÓN Y VISIÓN ===== -->
    <section class="mission-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="mission-card">
                        <div class="mission-icon"><i class="fas fa-bullseye"></i></div>
                        <h3><?php echo $t['mision_titulo']; ?></h3>
                        <p><?php echo $t['mision_texto']; ?></p>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="mission-card vision">
                        <div class="mission-icon"><i class="fas fa-eye"></i></div>
                        <h3><?php echo $t['vision_titulo']; ?></h3>
                        <p><?php echo $t['vision_texto']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SERVICIOS ===== -->
    <section id="servicios" class="services-section">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">
                    <i class="fas fa-hands-holding-heart"></i> <?php echo $t['servicios_badge']; ?>
                </span>
                <h2 class="section-title"><?php echo $t['servicios_titulo']; ?></h2>
                <p class="section-description"><?php echo $t['servicios_desc']; ?></p>
            </div>
            <div class="row g-4 mt-4">
                <?php foreach ($servicios[$lang] as $i => $s): ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $i * 50; ?>">
                        <div class="service-card">
                            <div class="service-icon <?php echo $s['color']; ?>">
                                <i class="fas <?php echo $s['icon']; ?>"></i>
                            </div>
                            <h4><?php echo $s['titulo']; ?></h4>
                            <p><?php echo $s['desc']; ?></p>
                            <ul class="service-list">
                                <?php foreach ($s['items'] as $item): ?>
                                    <li><i class="fas fa-check-circle"></i> <?php echo $item; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== CALIDAD Y SEGURIDAD ===== -->
    <section id="calidad" class="quality-section">
        <div class="container position-relative">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">
                    <i class="fas fa-shield-alt"></i> <?php echo $t['calidad_badge']; ?>
                </span>
                <h2 class="section-title"><?php echo $t['calidad_titulo']; ?></h2>
                <p class="section-description"><?php echo $t['calidad_desc']; ?></p>
            </div>
            <div class="row g-4 mt-4">
                <?php foreach ($calidad_items[$lang] as $i => $item): ?>
                    <div class="col-lg-3 col-md-4 col-6" data-aos="fade-up" data-aos-delay="<?php echo $i * 50; ?>">
                        <div class="quality-card">
                            <div class="quality-icon <?php echo $item['color']; ?>">
                                <i class="fas <?php echo $item['icon']; ?>"></i>
                            </div>
                            <h4><?php echo $item['titulo']; ?></h4>
                            <p><?php echo $item['desc']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== BLOG ===== -->
    <section id="blog" class="blog-section">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">
                    <i class="fas fa-newspaper"></i> <?php echo $t['blog_badge']; ?>
                </span>
                <h2 class="section-title"><?php echo $t['blog_titulo']; ?></h2>
                <p class="section-description"><?php echo $t['blog_desc']; ?></p>
            </div>
            <div class="row g-4 mt-4">
                <?php foreach ($blog_posts[$lang] as $i => $post): ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $i * 100; ?>">
                        <div class="blog-card">
                            <div class="blog-img">
                                <img src="<?php echo $post['img']; ?>" alt="<?php echo $post['titulo']; ?>" loading="lazy">
                            </div>
                            <div class="blog-content">
                                <div class="blog-meta">
                                    <span class="blog-category"><?php echo $post['categoria']; ?></span>
                                    <span class="blog-date"><i class="fas fa-calendar-alt me-1"></i><?php echo $post['fecha']; ?></span>
                                </div>
                                <h4><?php echo $post['titulo']; ?></h4>
                                <p><?php echo $post['excerpt']; ?></p>
                                <a href="<?php echo htmlspecialchars($post['link'] ?? '#blog'); ?>" class="blog-link"><?php echo $t['blog_leer']; ?> <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="index.php?controller=blog&action=index" class="btn btn-primary-custom btn-lg">
                    <i class="fas fa-book-open"></i>
                    <span><?php echo $t['blog_ver_todos']; ?></span>
                </a>
            </div>
        </div>
    </section>

    <!-- ===== NOSOTROS ===== -->
    <section id="nosotros" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="about-visual">
                        <div class="about-main-card">
                            <i class="fas fa-heart-pulse"></i>
                            <h3>+15 <?php echo $lang == 'es' ? 'Años' : 'Years'; ?></h3>
                            <p><?php echo $lang == 'es' ? 'Sirviendo a la Comunidad' : 'Serving the Community'; ?></p>
                        </div>
                        <div class="about-badge">
                            <i class="fas fa-flag-usa"></i>
                            <span>New Mexico, USA</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="about-content">
                        <span class="section-badge">
                            <i class="fas fa-info-circle"></i> <?php echo $t['nosotros_badge']; ?>
                        </span>
                        <h2 class="section-title"><?php echo $t['nosotros_titulo']; ?></h2>

                        <?php if ($lang == 'es'): ?>
                            <p class="about-text">
                                <strong>Milagro de Vida Community Services, LLC</strong> es una agencia local dirigida por:
                            </p>

                            <p class="about-text">
                                <strong>Director:</strong> Hector Johnson
                            </p>

                            <p class="about-text">
                                <strong>CEO:</strong> Sylvia Torres (Fisioterapeuta)
                            </p>



                            <p class="about-text">
                                Junto con miembros de su familia, con <strong>más de 20 años de experiencia</strong>
                                en la atención a personas con discapacidades del desarrollo en
                                Las Cruces, New Mexico.
                            </p>

                            <p class="about-text">
                                Somos una organización comprometida con la <strong>dignidad</strong> y el
                                <strong>bienestar</strong> de cada persona a la que servimos. Nuestro equipo
                                multidisciplinario trabaja de manera coordinada para ofrecer el más alto nivel
                                de atención, adaptado a las necesidades únicas de cada individuo y familia.
                            </p>

                            <p class="about-text">
                                Creemos en el <strong>empoderamiento</strong> de cada persona para que tome sus
                                propias decisiones, proporcionándole las herramientas, recursos y apoyo necesarios
                                para alcanzar una vida plena, independiente y significativa dentro de su comunidad.
                            </p>

                        <?php else: ?>

                            <p class="about-text">
                                <strong>Milagro de Vida Community Services, LLC</strong> is a local agency led by:
                            </p>

                            <p class="about-text">
                                <strong>Director:</strong> Hector Johnson
                            </p>

                            <p class="about-text">
                                <strong>CEO:</strong> Sylvia Torres (Physical Therapist)
                            </p>

                            <p class="about-text">
                                Together with family members, with <strong>over 20 years of experience</strong>
                                caring for people with developmental disabilities in
                                Las Cruces, New Mexico.
                            </p>

                            <p class="about-text">
                                We are an organization committed to the <strong>dignity</strong> and
                                <strong>wellbeing</strong> of each person we serve. Our multidisciplinary team
                                works in a coordinated manner to provide the highest level of care tailored
                                to the unique needs of each individual and family.
                            </p>

                            <p class="about-text">
                                We believe in <strong>empowering</strong> each person to make their own
                                decisions, providing them with the tools, resources, and support needed to
                                achieve a full, independent, and meaningful life within their community.
                            </p>

                        <?php endif; ?>

                        <div class="about-features">
                            <div class="about-feature">
                                <div class="feature-icon"><i class="fas fa-hand-holding-heart"></i></div>
                                <div class="feature-text">
                                    <h5><?php echo $lang == 'es' ? 'Entorno Familiar' : 'Family Environment'; ?></h5>
                                    <p><?php echo $lang == 'es' ? 'Ambiente cálido y acogedor para cada participante' : 'Warm and welcoming atmosphere for every participant'; ?></p>
                                </div>
                            </div>
                            <div class="about-feature">
                                <div class="feature-icon icon-green"><i class="fas fa-universal-access"></i></div>
                                <div class="feature-text">
                                    <h5><?php echo $lang == 'es' ? 'Inclusión Total' : 'Total Inclusion'; ?></h5>
                                    <p><?php echo $lang == 'es' ? 'Integración plena y activa en la comunidad' : 'Full and active integration in the community'; ?></p>
                                </div>
                            </div>
                            <div class="about-feature">
                                <div class="feature-icon icon-orange"><i class="fas fa-shield-alt"></i></div>
                                <div class="feature-text">
                                    <h5><?php echo $lang == 'es' ? 'Derechos Protegidos' : 'Protected Rights'; ?></h5>
                                    <p><?php echo $lang == 'es' ? 'Respeto absoluto a la dignidad, autonomía y derechos humanos' : 'Absolute respect for dignity, autonomy and human rights'; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content text-center" data-aos="zoom-in">
                <div class="cta-icon"><i class="fas fa-heart-pulse"></i></div>
                <h2><?php echo $t['cta_titulo']; ?></h2>
                <p><?php echo $t['cta_desc']; ?></p>
                <div class="cta-buttons">
                    <a href="tel:+15756446306" class="btn btn-light btn-lg">
                        <i class="fas fa-phone-alt me-2"></i>(575) 644-6306
                    </a>
                    <!-- Botón CTA abre modal contacto -->
                    <a href="#contacto" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-envelope me-2"></i><?php echo $t['cta_mensaje']; ?>
                    </a>
                </div>
                <!-- Botón Contáctanos Hoy con modal -->
                <div class="mt-3">
                    <button type="button" class="btn btn-dark btn-lg" data-bs-toggle="modal" data-bs-target="#contactQuickModal">
                        <i class="fas fa-comments me-2"></i>
                        <?php echo $lang == 'es' ? '¡Contáctanos Hoy!' : 'Contact Us Today!'; ?>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== MODAL CONTACTO RÁPIDO ===== -->
    <div class="modal fade" id="contactQuickModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius:20px;overflow:hidden;border:none;">
                <div class="modal-header" style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));border:none;padding:1.5rem 1.75rem;">
                    <h5 class="modal-title text-white fw-bold">
                        <i class="fas fa-comments me-2"></i>
                        <?php echo $lang == 'es' ? 'Contáctanos Hoy' : 'Contact Us Today'; ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label"><?php echo $t['form_nombre']; ?> *</label>
                            <input type="text" class="form-control" id="qnombre" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?php echo $t['form_email']; ?> *</label>
                            <input type="email" class="form-control" id="qemail" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?php echo $t['form_telefono']; ?> *</label>
                            <input type="tel" class="form-control" id="qtelefono" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?php echo $t['form_servicio']; ?></label>
                            <select class="form-select" id="qservicio">
                                <option value=""><?php echo $lang == 'es' ? 'Selecciona un servicio' : 'Select a service'; ?></option>
                                <?php foreach ($servicios[$lang] as $s): ?>
                                    <option value="<?php echo $s['titulo']; ?>"><?php echo $s['titulo']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label"><?php echo $t['form_mensaje']; ?></label>
                            <textarea class="form-control" id="qmensaje" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--gray-200);padding:1rem 1.75rem;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <?php echo $lang == 'es' ? 'Cancelar' : 'Cancel'; ?>
                    </button>
                    <button type="button" class="btn btn-primary-custom" onclick="submitQuickContact()">
                        <i class="fas fa-paper-plane me-2"></i>
                        <?php echo $t['form_enviar']; ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== CONTACTO ===== -->
    <section id="contacto" class="contact-section">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">
                    <i class="fas fa-envelope"></i> <?php echo $t['contacto_badge']; ?>
                </span>
                <h2 class="section-title"><?php echo $t['contacto_titulo']; ?></h2>
                <p class="section-description"><?php echo $t['contacto_desc']; ?></p>
            </div>
            <div class="row g-4 mt-4">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-building"></i></div>
                        <h4><?php echo $lang == 'es' ? 'Oficina Principal' : 'Main Office'; ?></h4>
                        <p>
                            <strong>1591 E. Lohman Ave. Suite A</strong><br>
                            Las Cruces, NM 88001<br>
                            <a href="tel:+15756446306"><i class="fas fa-phone me-1"></i>(575) 644-6306</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-card">
                        <div class="contact-icon icon-green"><i class="fas fa-map-marker-alt"></i></div>
                        <h4><?php echo $lang == 'es' ? 'Sucursal Anthony' : 'Anthony Branch'; ?></h4>
                        <p>
                            <strong>950 First Street</strong><br>
                            Anthony Rod, NM 88021<br>
                            <a href="tel:+1915643191261"><i class="fas fa-phone me-1"></i>(575) 640-1761</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-card">
                        <div class="contact-icon icon-orange"><i class="fas fa-home"></i></div>
                        <h4><?php echo $lang == 'es' ? 'Centro de Servicios & RRHH' : 'Service Center'; ?></h4>
                        <p>
                            <strong>2249 Santa Ana</strong><br>
                            Las Cruces, NM 88001<br>
                            <a href="tel:+15756521270"><i class="fas fa-phone me-1"></i>(575) 652-1270</a>
                            <a href="mailto:milagrodevida1@gmail.com"><i class="fas fa-envelope me-1"></i>Email</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto" data-aos="fade-up">
                    <div class="contact-form-card">
                        <h4 class="text-center mb-4">
                            <i class="fas fa-paper-plane me-2"></i>
                            <?php echo $lang == 'es' ? 'Solicitar Información' : 'Request Information'; ?>
                        </h4>
                        <form id="contactForm">
                            <input type="hidden" name="csrf_token" value="<?php echo bin2hex(random_bytes(32)); ?>">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label"><?php echo $t['form_nombre']; ?> *</label>
                                    <input type="text" class="form-control" name="nombre" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><?php echo $t['form_email']; ?> *</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><?php echo $t['form_telefono']; ?> *</label>
                                    <input type="tel" class="form-control" name="telefono" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><?php echo $t['form_servicio']; ?></label>
                                    <select class="form-select" name="servicio">
                                        <option value=""><?php echo $lang == 'es' ? 'Selecciona una opción' : 'Select an option'; ?></option>
                                        <?php foreach ($servicios[$lang] as $s): ?>
                                            <option value="<?php echo $s['titulo']; ?>"><?php echo $s['titulo']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label"><?php echo $t['form_mensaje']; ?> *</label>
                                    <textarea class="form-control" name="mensaje" rows="4" required></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="privacidad" required>
                                        <label class="form-check-label"><?php echo $t['form_privacidad']; ?></label>
                                    </div>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary-custom btn-lg">
                                        <i class="fas fa-paper-plane"></i>
                                        <span><?php echo $t['form_enviar']; ?></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-12" data-aos="fade-up">
                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3398.899!2d-106.7615!3d32.3292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2s1591+E+Lohman+Ave%2C+Las+Cruces%2C+NM+88001!5e0!3m2!1sen!2sus!4v1"
                            width="100%" height="350"
                            style="border:0;" allowfullscreen="" loading="lazy"
                            title="<?php echo $lang == 'es' ? 'Ubicación de Milagro de Vida' : 'Milagro de Vida Location'; ?>">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="main-footer">
        <div class="footer-top">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-brand">
                            <a href="#inicio" class="footer-logo">
                                <img src="public/assets/img/logo1a.php" alt="Milagro de Vida" class="footer-logo-img"
                                    onerror="this.outerHTML='<i class=\'fas fa-heart-pulse\' style=\'font-size:1.75rem;color:var(--accent);\'></i>'">
                                <span><span class="text-accent">Milagro</span> de Vida</span>
                            </a>
                            <p><?php echo $t['footer_desc']; ?></p>
                            <div class="footer-social">
                                <a href="https://www.facebook.com/milagrodevida" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="mailto:milagrodevida1@gmail.com" aria-label="Email"><i class="fas fa-envelope"></i></a>
                                <a href="tel:+15756446306" aria-label="Phone"><i class="fas fa-phone-alt"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <h5><?php echo $t['footer_nav']; ?></h5>
                        <ul class="footer-links">
                            <li><a href="#inicio"><i class="fas fa-chevron-right"></i> <?php echo $t['nav_inicio']; ?></a></li>
                            <li><a href="#servicios"><i class="fas fa-chevron-right"></i> <?php echo $t['nav_servicios']; ?></a></li>
                            <li><a href="#calidad"><i class="fas fa-chevron-right"></i> <?php echo $t['nav_calidad']; ?></a></li>
                            <li><a href="#blog"><i class="fas fa-chevron-right"></i> <?php echo $t['nav_blog']; ?></a></li>
                            <li><a href="#contacto"><i class="fas fa-chevron-right"></i> <?php echo $t['nav_contacto']; ?></a></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <h5><?php echo $t['footer_acceso']; ?></h5>
                        <ul class="footer-links">
                            <li><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="fas fa-sign-in-alt"></i> <?php echo $t['footer_portal']; ?></a></li>
                            <li><a href="#contacto"><i class="fas fa-file-alt"></i> <?php echo $t['footer_solicitar']; ?></a></li>
                            <li>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#empleoModal">
                                    <i class="fas fa-briefcase"></i> <?php echo $t['footer_trabajar']; ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <h5><?php echo $t['footer_contacto']; ?></h5>
                        <div class="footer-contact">
                            <p><i class="fas fa-map-marker-alt"></i> 1591 E. Lohman Ave. Suite A, Las Cruces, NM 88001</p>
                            <p><i class="fas fa-phone-alt"></i> <a href="tel:+15756446306">(575) 644-6306</a></p>
                            <p><i class="fas fa-mobile-alt"></i> <a href="tel:+15756504444">(575) 650-4444</a></p>
                            <p><i class="fas fa-envelope"></i> <a href="mailto:milagrodevida1@gmail.com">milagrodevida1@gmail.com</a></p>
                            <p><i class="fas fa-clock"></i> <?php echo $lang == 'es' ? 'Lun - Vie: 8:00 AM - 5:00 PM' : 'Mon - Fri: 8:00 AM - 5:00 PM'; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p>© <?php echo date('Y'); ?> <strong>Milagro de Vida Community Services, LLC</strong>. <?php echo $t['footer_derechos']; ?></p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="/milagro_vida_sistema/public/legal/privacy"><?php echo $lang == 'es' ? 'Privacidad' : 'Privacy'; ?></a> •

                        <a href="/milagro_vida_sistema/public/legal/terms"><?php echo $lang == 'es' ? 'Términos' : 'Terms'; ?></a> •

                        <a href="/milagro_vida_sistema/public/legal/accessibility"><?php echo $lang == 'es' ? 'Accesibilidad' : 'Accessibility'; ?></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===== CHATBOT LAUNCHER ===== -->
    <div class="chatbot-launcher">
        <div class="chatbot-bubble-hint" id="chatHint">
            <?php echo $lang == 'es' ? '¡Hola! ¿En qué puedo ayudarte?' : 'Hello! How can I help you?'; ?>
        </div>
        <button class="chatbot-btn" id="chatbotToggle" aria-label="Abrir asistente virtual">
            <div class="ai-icon">
                <!-- SVG IA / cerebro digital -->
                <svg id="chatIconSvg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C8.5 2 6 4.5 6 7.5c0 1.2.4 2.3 1 3.2C5.4 11.5 4 13.1 4 15c0 2.8 2.2 5 5 5h6c2.8 0 5-2.2 5-5 0-1.9-1.4-3.5-3-4.3.6-.9 1-2 1-3.2C18 4.5 15.5 2 12 2z" fill="url(#aiGrad1)" opacity="0.9" />
                    <circle cx="9" cy="8" r="1.2" fill="white" />
                    <circle cx="15" cy="8" r="1.2" fill="white" />
                    <path d="M9 13h6M10 16h4" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                    <path d="M6 7.5H4M20 7.5h-2M6 10H3M21 10h-3" stroke="url(#aiGrad2)" stroke-width="1.2" stroke-linecap="round" />
                    <defs>
                        <linearGradient id="aiGrad1" x1="4" y1="2" x2="20" y2="20" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#818cf8" />
                            <stop offset="100%" stop-color="#06b6d4" />
                        </linearGradient>
                        <linearGradient id="aiGrad2" x1="0" y1="0" x2="24" y2="0" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#a78bfa" />
                            <stop offset="100%" stop-color="#38bdf8" />
                        </linearGradient>
                    </defs>
                </svg>
                <div class="online-dot"></div>
            </div>
        </button>
    </div>

    <!-- ===== CHATBOT MODAL FLOTANTE ===== -->
    <div class="chatbot-modal" id="chatbotModal">
        <div class="chatbot-header">
            <div class="chatbot-header-avatar">
                <img src="public/assets/img/logo1a.php" alt="Milagro de Vida"
                    onerror="this.outerHTML='<i class=\'fas fa-robot\'></i>'">
            </div>
            <div class="chatbot-header-info">
                <strong><?php echo $lang == 'es' ? 'Asistente Milagro de Vida' : 'Milagro de Vida Assistant'; ?></strong>
                <div class="chatbot-header-online">
                    <div class="dot"></div>
                    <span><?php echo $lang == 'es' ? 'En línea ahora' : 'Online now'; ?></span>
                </div>
            </div>
            <button class="chatbot-close" id="chatbotClose" aria-label="Cerrar">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="chatbot-body" id="chatbotBody">
            <!-- Mensaje inicial del bot -->
            <div class="chat-msg">
                <div class="chat-msg-avatar">
                    <img src="public/assets/img/logo1a.php" alt="bot"
                        onerror="this.outerHTML='<i class=\'fas fa-robot\'></i>'">
                </div>
                <div class="chat-msg-bubble">
                    <?php echo $lang == 'es'
                        ? '¡Hola! 👋 Soy el asistente virtual de <strong>Milagro de Vida</strong>. ¿En qué puedo ayudarte hoy?'
                        : 'Hello! 👋 I\'m the virtual assistant for <strong>Milagro de Vida</strong>. How can I help you today?'; ?>
                </div>
            </div>
        </div>

        <!-- Opciones rápidas -->
        <div class="chatbot-quick-options">
            <?php if ($lang == 'es'): ?>
                <button class="chatbot-quick-btn" onclick="sendQuickMsg('¿Qué servicios ofrecen?')">📋 Servicios</button>
                <button class="chatbot-quick-btn" onclick="sendQuickMsg('¿Cómo contactarlos?')">📞 Contacto</button>
                <button class="chatbot-quick-btn" onclick="sendQuickMsg('¿Dónde están ubicados?')">📍 Ubicación</button>
                <button class="chatbot-quick-btn" onclick="sendQuickMsg('¿Cómo puedo aplicar?')">✅ Aplicar</button>
            <?php else: ?>
                <button class="chatbot-quick-btn" onclick="sendQuickMsg('What services do you offer?')">📋 Services</button>
                <button class="chatbot-quick-btn" onclick="sendQuickMsg('How to contact you?')">📞 Contact</button>
                <button class="chatbot-quick-btn" onclick="sendQuickMsg('Where are you located?')">📍 Location</button>
                <button class="chatbot-quick-btn" onclick="sendQuickMsg('How can I apply?')">✅ Apply</button>
            <?php endif; ?>
        </div>

        <div class="chatbot-footer">
            <!-- Botón micrófono -->
            <button id="chatbotMic" onclick="toggleVoiceInput()"
                aria-label="<?php echo $lang == 'es' ? 'Hablar pregunta' : 'Speak question'; ?>"
                title="<?php echo $lang == 'es' ? 'Hablar' : 'Speak'; ?>"
                style="width:38px;height:38px;border:2px solid #dee2e6;border-radius:10px;
                   background:#fff;cursor:pointer;display:flex;align-items:center;
                   justify-content:center;flex-shrink:0;transition:all .2s;">
                <i id="micIcon" class="fas fa-microphone" style="font-size:.9rem;color:#6c757d;"></i>
            </button>

            <input type="text" class="chatbot-input" id="chatbotInput"
                placeholder="<?php echo $t['chatbot_placeholder']; ?>"
                onkeypress="if(event.key==='Enter') sendChatMsg()">

            <!-- Botón altavoz TTS -->
            <button id="chatbotSpeak" onclick="toggleAutoSpeak()"
                aria-label="<?php echo $lang == 'es' ? 'Activar/desactivar voz' : 'Toggle voice'; ?>"
                title="<?php echo $lang == 'es' ? 'Voz' : 'Voice'; ?>"
                style="width:38px;height:38px;border:2px solid #dee2e6;border-radius:10px;
                   background:#fff;cursor:pointer;display:flex;align-items:center;
                   justify-content:center;flex-shrink:0;transition:all .2s;">
                <i id="speakIcon" class="fas fa-volume-mute" style="font-size:.9rem;color:#6c757d;"></i>
            </button>

            <button class="chatbot-send-btn" onclick="sendChatMsg()"
                aria-label="<?php echo $t['chatbot_send']; ?>">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <!-- ===== BOTÓN FLOTANTE COMENTARIOS ===== -->
    <div class="comments-fab">
        <div class="comments-fab-hint" id="commentsFabHint">
            <?php echo $lang == 'es' ? '💬 ¡Déjanos tu opinión!' : '💬 Leave us your feedback!'; ?>
        </div>
        <button class="comments-fab-btn" id="commentsToggle"
            data-bs-toggle="modal" data-bs-target="#commentsModal"
            aria-label="<?php echo $lang == 'es' ? 'Abrir comentarios' : 'Open comments'; ?>">
            <i class="fas fa-comments"></i>
            <span class="comments-fab-badge" id="commentsBadge">0</span>
        </button>
    </div>

    <!-- ===== MODAL COMENTARIOS ===== -->
    <div class="modal fade modal-comments" id="commentsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <!-- Header con estadísticas -->
                <div class="modal-header">
                    <div class="w-100 position-relative">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <h5 class="modal-title text-white fw-bold mb-0">
                                <i class="fas fa-comments me-2"></i>
                                <?php echo $lang == 'es' ? 'Comentarios y Opiniones' : 'Comments & Reviews'; ?>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <p class="text-white mb-2" style="font-size:0.82rem;opacity:0.75;">
                            <?php echo $lang == 'es'
                                ? 'Tu opinión nos ayuda a mejorar nuestros servicios'
                                : 'Your feedback helps us improve our services'; ?>
                        </p>
                        <!-- Barra de estadísticas -->
                        <div class="cm-stats-bar">
                            <div class="cm-stat stat-visits">
                                <i class="fas fa-eye"></i>
                                <div>
                                    <div class="cm-stat-num" id="statVisits">0</div>
                                    <div style="font-size:0.7rem;opacity:0.75;">
                                        <?php echo $lang == 'es' ? 'Visitas' : 'Visits'; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="cm-stat stat-likes">
                                <i class="fas fa-heart"></i>
                                <div>
                                    <div class="cm-stat-num" id="statLikes">0</div>
                                    <div style="font-size:0.7rem;opacity:0.75;">
                                        <?php echo $lang == 'es' ? 'Me gusta' : 'Likes'; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="cm-stat stat-comments">
                                <i class="fas fa-comment-alt"></i>
                                <div>
                                    <div class="cm-stat-num" id="statComments">0</div>
                                    <div style="font-size:0.7rem;opacity:0.75;">
                                        <?php echo $lang == 'es' ? 'Comentarios' : 'Comments'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="modal-body">

                    <!-- Formulario nuevo comentario -->
                    <div class="cm-form-wrap">
                        <div class="cm-form-title">
                            <i class="fas fa-pen"></i>
                            <?php echo $lang == 'es' ? 'Escribe tu comentario' : 'Write your comment'; ?>
                        </div>

                        <!-- Calificación con estrellas -->
                        <div class="cm-rating-wrap">
                            <span class="cm-rating-label">
                                <?php echo $lang == 'es' ? 'Tu calificación:' : 'Your rating:'; ?>
                            </span>
                            <span class="cm-star" data-val="1">★</span>
                            <span class="cm-star" data-val="2">★</span>
                            <span class="cm-star" data-val="3">★</span>
                            <span class="cm-star" data-val="4">★</span>
                            <span class="cm-star" data-val="5">★</span>
                            <input type="hidden" id="cmRating" value="0">
                        </div>

                        <div class="cm-form-row">
                            <input type="text" id="cmName" maxlength="50"
                                placeholder="<?php echo $lang == 'es' ? 'Tu nombre *' : 'Your name *'; ?>">
                            <input type="email" id="cmEmail" maxlength="80"
                                placeholder="<?php echo $lang == 'es' ? 'Tu correo (opcional)' : 'Your email (optional)'; ?>">
                        </div>
                        <textarea class="cm-textarea" id="cmText" maxlength="500"
                            placeholder="<?php echo $lang == 'es'
                                                ? 'Comparte tu experiencia con Milagro de Vida... (máx. 500 caracteres)'
                                                : 'Share your experience with Milagro de Vida... (max. 500 characters)'; ?>"></textarea>
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <span id="cmCharCount" style="font-size:0.75rem;color:var(--gray-500);">0 / 500</span>
                            <button class="cm-submit-btn" onclick="submitComment()">
                                <i class="fas fa-paper-plane"></i>
                                <?php echo $lang == 'es' ? 'Publicar Comentario' : 'Post Comment'; ?>
                            </button>
                        </div>
                    </div>

                    <!-- Lista de comentarios -->
                    <div class="cm-list-wrap">
                        <!-- Promedio estrellas -->
                        <div class="cm-avg-wrap" id="cmAvgWrap" style="display:none;">
                            <div class="cm-avg-number" id="cmAvgNum">0.0</div>
                            <div>
                                <div class="cm-avg-stars" id="cmAvgStars"></div>
                                <div class="cm-avg-label" id="cmAvgLabel"></div>
                            </div>
                        </div>

                        <div class="cm-list-header">
                            <div class="cm-list-title">
                                <i class="fas fa-list-ul"></i>
                                <span id="cmListTitle">
                                    <?php echo $lang == 'es' ? 'Comentarios recientes' : 'Recent comments'; ?>
                                </span>
                            </div>
                            <button class="cm-sort-btn" onclick="toggleSort()">
                                <i class="fas fa-sort-amount-down"></i>
                                <span id="sortLabel">
                                    <?php echo $lang == 'es' ? 'Recientes' : 'Recent'; ?>
                                </span>
                            </button>
                        </div>

                        <div id="cmList">
                            <!-- Los comentarios se renderizan con JS -->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Scroll to Top -->
    <button id="scrollToTop" class="scroll-to-top" aria-label="<?php echo $lang == 'es' ? 'Volver arriba' : 'Back to top'; ?>">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // AOS
        AOS.init({
            duration: 800,
            easing: 'ease-out',
            once: true,
            offset: 100
        });

        // Navbar scroll
        const navbar = document.getElementById('mainNavbar');
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

        window.addEventListener('scroll', function() {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
            const sections = document.querySelectorAll('section[id]');
            sections.forEach(section => {
                const top = section.offsetTop - 100;
                const id = section.getAttribute('id');
                if (window.scrollY >= top && window.scrollY < top + section.offsetHeight) {
                    navLinks.forEach(l => {
                        l.classList.remove('active');
                        if (l.getAttribute('href') === '#' + id) l.classList.add('active');
                    });
                }
            });
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    window.scrollTo({
                        top: target.offsetTop - navbar.offsetHeight,
                        behavior: 'smooth'
                    });
                    const nc = document.querySelector('.navbar-collapse');
                    if (nc.classList.contains('show')) bootstrap.Collapse.getInstance(nc).hide();
                }
            });
        });

        // Scroll to top
        const scrollBtn = document.getElementById('scrollToTop');
        window.addEventListener('scroll', () => scrollBtn.classList.toggle('visible', window.scrollY > 500));
        scrollBtn.addEventListener('click', () => window.scrollTo({
            top: 0,
            behavior: 'smooth'
        }));

        // Counters
        const counters = document.querySelectorAll('[data-count]');
        const cObs = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.count);
                let current = 0;
                const step = target / 60;
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        el.textContent = target;
                        clearInterval(timer);
                    } else el.textContent = Math.floor(current);
                }, 30);
                cObs.unobserve(el);
            });
        }, {
            threshold: 0.5
        });
        counters.forEach(c => cObs.observe(c));

        // Contact form
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('[name="email"]').value.trim();
            const telefono = this.querySelector('[name="telefono"]').value.trim();
            const privacidad = this.querySelector('[name="privacidad"]').checked;
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                alert('<?php echo $lang == "es" ? "Por favor ingresa un email válido" : "Please enter a valid email"; ?>');
                return;
            }
            if (!/^[\d\s\-\+\(\)]{7,}$/.test(telefono)) {
                alert('<?php echo $lang == "es" ? "Por favor ingresa un teléfono válido" : "Please enter a valid phone number"; ?>');
                return;
            }
            if (!privacidad) {
                alert('<?php echo $lang == "es" ? "Debes aceptar la política de privacidad" : "You must accept the privacy policy"; ?>');
                return;
            }
            alert('<?php echo $lang == "es" ? "¡Gracias por tu mensaje! Nos pondremos en contacto pronto." : "Thank you for your message! We will contact you soon."; ?>');
            this.reset();
        });

        // Quick contact modal submit
        function submitQuickContact() {
            const nombre = document.getElementById('qnombre').value.trim();
            const email = document.getElementById('qemail').value.trim();
            const tel = document.getElementById('qtelefono').value.trim();
            if (!nombre || !email || !tel) {
                alert('<?php echo $lang == "es" ? "Por favor completa los campos requeridos" : "Please fill in the required fields"; ?>');
                return;
            }
            bootstrap.Modal.getInstance(document.getElementById('contactQuickModal')).hide();
            alert('<?php echo $lang == "es" ? "¡Gracias! Te contactaremos pronto." : "Thank you! We will contact you soon."; ?>');
        }

        // Modal pass toggle
        function toggleModalPass() {
            const inp = document.getElementById('modalPassword');
            const ico = document.getElementById('modalPassIcon');
            inp.type = inp.type === 'password' ? 'text' : 'password';
            ico.className = inp.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        }

        // XSS Protection
        document.querySelectorAll('input, textarea').forEach(input => {
            input.addEventListener('input', function() {
                this.value = this.value.replace(/<[^>]*>/g, '');
            });
        });

        // ===== CHATBOT =====
        const chatToggle = document.getElementById('chatbotToggle');
        const chatModal = document.getElementById('chatbotModal');
        const chatClose = document.getElementById('chatbotClose');
        const chatHint = document.getElementById('chatHint');
        const chatIcon = document.getElementById('chatIcon');
        const chatBody = document.getElementById('chatbotBody');
        const chatInput = document.getElementById('chatbotInput');

        let chatOpen = false;

        // Ocultar hint después de 5 segundos
        setTimeout(() => {
            chatHint.style.display = 'none';
        }, 5000);

        chatToggle.addEventListener('click', () => {
            chatOpen = !chatOpen;
            chatModal.classList.toggle('open', chatOpen);
            chatHint.style.display = 'none';
            // Cambiar ícono SVG a X cuando está abierto
            const svgEl = document.getElementById('chatIconSvg');
            if (svgEl) svgEl.style.display = chatOpen ? 'none' : 'block';
            const existingX = document.getElementById('chatXIcon');
            if (chatOpen && !existingX) {
                const xi = document.createElement('i');
                xi.id = 'chatXIcon';
                xi.className = 'fas fa-times';
                xi.style.cssText = 'font-size:1.4rem;color:#fff;';
                document.querySelector('.ai-icon').appendChild(xi);
            } else if (!chatOpen && existingX) {
                existingX.remove();
            }
            if (chatOpen) chatInput.focus();
        });
        chatClose.addEventListener('click', () => {
            chatOpen = false;
            chatModal.classList.remove('open');
            const svgEl = document.getElementById('chatIconSvg');
            if (svgEl) svgEl.style.display = 'block';
            const existingX = document.getElementById('chatXIcon');
            if (existingX) existingX.remove();
        });

        // ================================================================
        // ASISTENTE VIRTUAL — Sistema de palabras clave + Voz
        // CÓMO AGREGAR RESPUESTAS: añade un nuevo objeto { keywords:[...], response:'...' }
        // dentro del array es[] o en[] según el idioma.
        // ================================================================
        const botKnowledge = {
            es: [{
                    keywords: ['servicio', 'servicios', 'ofrecen', 'programas', 'actividad', 'que hacen'],
                    response: 'Ofrecemos 9 servicios para personas con discapacidad del desarrollo: 🏥<br><br>• <strong>Habilitación de Día</strong><br>• <strong>Acceso Comunitario</strong><br>• <strong>Vida con Apoyo</strong><br>• <strong>Vida Independiente</strong><br>• <strong>Vida en Familia</strong><br>• <strong>Empleo Integrado</strong><br>• <strong>Terapia Física</strong><br>• <strong>Terapia Ocupacional</strong><br>• <strong>Enfermería</strong>'
                },
                {
                    keywords: ['contacto', 'contactar', 'telefono', 'teléfono', 'llamar', 'email', 'correo', 'número', 'numero', 'whatsapp'],
                    response: 'Puedes contactarnos así: 📞<br><br>📱 <strong>Teléfono:</strong> (575) 644-6306<br>📧 <strong>Email:</strong> milagrodevida1@gmail.com<br>🕐 <strong>Horario:</strong> Lunes a Viernes, 8:00 AM – 5:00 PM<br><br>También puedes usar el <strong>formulario de contacto</strong> en esta página.'
                },
                {
                    keywords: ['ubicacion', 'ubicación', 'donde', 'dónde', 'dirección', 'oficina', 'sucursal', 'cruces', 'anthony', 'lugar'],
                    response: 'Tenemos dos ubicaciones: 📍<br><br>🏢 <strong>Principal:</strong> 1591 E. Lohman Ave. Suite A, Las Cruces, NM 88001<br>🏢 <strong>Sucursal:</strong> Anthony, NM<br><br>Ambas oficinas: Lunes–Viernes, 8:00 AM – 5:00 PM.'
                },
                {
                    keywords: ['aplicar', 'solicitar', 'inscribir', 'registro', 'como entrar', 'requisito', 'proceso', 'elegibilidad'],
                    response: 'Para solicitar servicios: ✅<br><br>1️⃣ Llámanos al <strong>(575) 644-6306</strong><br>2️⃣ O llena el <strong>formulario de contacto</strong> en esta página<br>3️⃣ Un coordinador evaluará tus necesidades<br>4️⃣ Crearemos tu plan de servicios personalizado'
                },
                {
                    keywords: ['horario', 'hora', 'horas', 'atienden', 'abren', 'cierran', 'dias', 'días', 'lunes', 'viernes'],
                    response: 'Nuestro horario es: 🕐<br><br>📅 <strong>Lunes a Viernes:</strong> 8:00 AM – 5:00 PM<br>❌ <strong>Fines de semana:</strong> Cerrado<br><br>Para urgencias fuera de horario, deja un mensaje al (575) 644-6306.'
                },
                {
                    keywords: ['seguro', 'seguros', 'medicaid', 'medicare', 'costo', 'pagar', 'precio', 'gratis', 'cobran', 'cobertura'],
                    response: 'Sobre seguros y costos: 💳<br><br>✅ Aceptamos <strong>Medicaid/Medicare</strong><br>✅ Seguros privados<br>✅ Programas de asistencia disponibles<br><br>Llama al <strong>(575) 644-6306</strong> para una evaluación sin costo.'
                },
                {
                    keywords: ['discapacidad', 'autismo', 'autista', 'down', 'sindrome', 'síndrome', 'intelectual', 'cognitivo', 'desarrollo', 'cerebral'],
                    response: 'Servimos a personas con discapacidades del desarrollo: ♿<br><br>• Discapacidad intelectual<br>• Síndrome de Down<br>• Trastorno del Espectro Autista (TEA)<br>• Parálisis cerebral<br>• Otras discapacidades del desarrollo<br><br>Atención personalizada y respetuosa para cada individuo.'
                },
                {
                    keywords: ['terapeuta', 'equipo', 'personal', 'profesional', 'staff', 'enfermera', 'fisio'],
                    response: 'Nuestro equipo cuenta con: 👥<br><br>• Terapeutas físicos certificados<br>• Terapeutas ocupacionales<br>• Enfermeras registradas<br>• Coordinadores de servicios<br>• Especialistas en habilitación<br><br>Todo el personal tiene experiencia específica en discapacidades del desarrollo.'
                },
                {
                    keywords: ['mision', 'misión', 'historia', 'quienes son', 'quiénes son', 'sobre', 'empresa', 'organización'],
                    response: 'Sobre Milagro de Vida: ❤️<br><br><strong>Misión:</strong> Honrar los derechos e integridad de cada persona con discapacidad del desarrollo.<br><br><strong>Visión:</strong> Ser referente de atención integral en Nuevo México.<br><br>Más de 20 años sirviendo a Las Cruces, NM.'
                },
                {
                    keywords: ['transporte', 'traslado', 'bus', 'como llegar', 'carro'],
                    response: 'Para información sobre transporte, llama al <strong>(575) 644-6306</strong>. 🚗<br><br>Algunos programas pueden incluir apoyo de transporte dependiendo del plan de servicios.'
                },
                {
                    keywords: ['idioma', 'español', 'ingles', 'inglés', 'bilingue', 'language'],
                    response: 'Atendemos en <strong>Español e Inglés</strong>. 🌎<br><br>Todo nuestro personal es bilingüe para servir mejor a nuestra comunidad hispanohablante.'
                },
                {
                    keywords: ['emergencia', 'urgente', 'urgencia', 'crisis', 'accidente'],
                    response: '🚨 Para emergencias médicas llama al <strong>911</strong>.<br><br>Para urgencias de nuestros servicios: <strong>(575) 644-6306</strong><br>Email: <strong>milagrodevida1@gmail.com</strong>'
                },
                {
                    keywords: ['hola', 'buenos', 'buenas', 'saludos', 'buen dia', 'buen día'],
                    response: '¡Hola! 👋 Bienvenido al asistente de <strong>Milagro de Vida</strong>.<br><br>Puedo ayudarte con información sobre <strong>servicios, ubicación, horarios, seguros</strong> y más.<br><br>También puedes usar el 🎙️ <strong>micrófono</strong> para hablar tu pregunta, o el 🔊 <strong>altavoz</strong> para escuchar las respuestas. ¿En qué te ayudo?'
                },
                {
                    keywords: ['gracias', 'muchas gracias'],
                    response: '¡De nada! 😊 Si tienes más preguntas, aquí estoy. También puedes llamarnos al <strong>(575) 644-6306</strong>. ¡Que tengas un excelente día! ☀️'
                },
            ],
            en: [{
                    keywords: ['service', 'services', 'offer', 'program', 'programs', 'activity', 'what do you do'],
                    response: 'We offer 9 comprehensive services for individuals with developmental disabilities: 🏥<br><br>• <strong>Day Habilitation</strong><br>• <strong>Community Access</strong><br>• <strong>Supported Living</strong><br>• <strong>Independent Living</strong><br>• <strong>Family Living</strong><br>• <strong>Integrated Employment</strong><br>• <strong>Physical Therapy</strong><br>• <strong>Occupational Therapy</strong><br>• <strong>Nursing</strong>'
                },
                {
                    keywords: ['contact', 'call', 'phone', 'email', 'reach', 'number', 'telephone'],
                    response: 'You can contact us: 📞<br><br>📱 <strong>Phone:</strong> (575) 644-6306<br>📧 <strong>Email:</strong> milagrodevida1@gmail.com<br>🕐 <strong>Hours:</strong> Mon–Fri, 8:00 AM – 5:00 PM<br><br>Or use the <strong>contact form</strong> on this page.'
                },
                {
                    keywords: ['location', 'located', 'where', 'address', 'office', 'branch', 'directions'],
                    response: 'We have two locations: 📍<br><br>🏢 <strong>Main Office:</strong> 1591 E. Lohman Ave. Suite A, Las Cruces, NM 88001<br>🏢 <strong>Branch:</strong> Anthony, NM<br><br>Both open Mon–Fri, 8:00 AM – 5:00 PM.'
                },
                {
                    keywords: ['apply', 'enroll', 'register', 'sign up', 'how to start', 'eligibility', 'admission', 'requirements'],
                    response: 'To apply for our services: ✅<br><br>1️⃣ Call us at <strong>(575) 644-6306</strong><br>2️⃣ Or fill out the <strong>contact form</strong> on this page<br>3️⃣ A coordinator will assess your needs<br>4️⃣ We\'ll create your personalized service plan'
                },
                {
                    keywords: ['schedule', 'hours', 'open', 'close', 'monday', 'friday', 'weekend', 'time'],
                    response: 'Our hours are: 🕐<br><br>📅 <strong>Mon–Fri:</strong> 8:00 AM – 5:00 PM<br>❌ <strong>Weekends:</strong> Closed<br><br>For after-hours emergencies, leave a message at (575) 644-6306.'
                },
                {
                    keywords: ['insurance', 'medicaid', 'medicare', 'cost', 'payment', 'price', 'fee', 'free', 'covered'],
                    response: 'About insurance and costs: 💳<br><br>✅ We accept <strong>Medicaid/Medicare</strong><br>✅ Private insurance<br>✅ Assistance programs available<br><br>Call <strong>(575) 644-6306</strong> for a free evaluation.'
                },
                {
                    keywords: ['disability', 'developmental', 'autism', 'autistic', 'down syndrome', 'intellectual', 'cerebral palsy'],
                    response: 'We serve individuals with developmental disabilities: ♿<br><br>• Intellectual disability<br>• Down Syndrome<br>• Autism Spectrum Disorder (ASD)<br>• Cerebral palsy<br>• Other developmental disabilities'
                },
                {
                    keywords: ['hello', 'hi', 'hey', 'good morning', 'good afternoon', 'greetings'],
                    response: 'Hello! 👋 Welcome to <strong>Milagro de Vida</strong> virtual assistant.<br><br>I can help with <strong>services, location, hours, insurance</strong> and more.<br><br>You can also use the 🎙️ <strong>microphone</strong> to speak your question or the 🔊 <strong>speaker</strong> to hear responses. How can I help?'
                },
                {
                    keywords: ['thank', 'thanks', 'thank you'],
                    response: 'You\'re welcome! 😊 Call us at <strong>(575) 644-6306</strong> for more help. Have a great day! ☀️'
                },
            ]
        };

        // Función de búsqueda por palabras clave (normaliza acentos)
        function getBotResponse(msg) {
            const curLang = '<?php echo $lang; ?>';
            const msgLower = msg.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            const knowledge = botKnowledge[curLang] || botKnowledge['es'];
            for (const item of knowledge) {
                for (const kw of item.keywords) {
                    const kwNorm = kw.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                    if (msgLower.includes(kwNorm)) return item.response;
                }
            }
            return curLang === 'en' ?
                'Thank you for your question! Please contact us at <strong>(575) 644-6306</strong> or email <strong>milagrodevida1@gmail.com</strong>. We\'re happy to help! 😊' :
                'Gracias por tu pregunta. Para más información, llámanos al <strong>(575) 644-6306</strong> o escríbenos a <strong>milagrodevida1@gmail.com</strong>. ¡Estamos aquí para ayudarte! 😊';
        }

        // ================================================================
        // VOZ — Text-to-Speech: el asistente HABLA las respuestas
        // ================================================================
        let autoSpeakEnabled = false;
        const synth = window.speechSynthesis;

        function speakText(text) {
            if (!synth || !autoSpeakEnabled) return;
            synth.cancel();
            const clean = text.replace(/<[^>]+>/g, '').replace(/&amp;/g, '&').replace(/&nbsp;/g, ' ').replace(/\n/g, ' ');
            const utter = new SpeechSynthesisUtterance(clean);
            utter.lang = '<?php echo $lang; ?>' === 'en' ? 'en-US' : 'es-MX';
            utter.rate = 0.88;
            utter.pitch = 1;
            utter.volume = 1;
            synth.speak(utter);
        }

        function speakTextDirect(text) {
            if (!synth) return;
            synth.cancel();
            const utter = new SpeechSynthesisUtterance(text);
            utter.lang = '<?php echo $lang; ?>' === 'en' ? 'en-US' : 'es-MX';
            utter.rate = 0.88;
            synth.speak(utter);
        }

        function toggleAutoSpeak() {
            autoSpeakEnabled = !autoSpeakEnabled;
            const icon = document.getElementById('speakIcon');
            const btn = document.getElementById('chatbotSpeak');
            if (autoSpeakEnabled) {
                icon.className = 'fas fa-volume-up';
                btn.style.background = 'var(--primary)';
                btn.style.color = '#fff';
                const msg = '<?php echo $lang == "es" ? "Voz activada. El asistente leerá las respuestas en voz alta." : "Voice activated. The assistant will now read responses aloud."; ?>';
                speakTextDirect(msg);
            } else {
                synth.cancel();
                icon.className = 'fas fa-volume-mute';
                btn.style.background = '';
                btn.style.color = '';
            }
        }

        // ================================================================
        // VOZ — Speech-to-Text: el usuario HABLA su pregunta
        // ================================================================
        let recognition = null;
        let isListening = false;

        function toggleVoiceInput() {
            const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SR) {
                addMsg('⚠️ <?php echo $lang == "es" ? "Tu navegador no soporta voz. Usa Chrome o Edge." : "Voice not supported. Use Chrome or Edge."; ?>');
                return;
            }
            if (isListening) {
                recognition.stop();
                return;
            }

            recognition = new SR();
            recognition.lang = '<?php echo $lang; ?>' === 'en' ? 'en-US' : 'es-MX';
            recognition.interimResults = false;
            recognition.maxAlternatives = 1;

            const micBtn = document.getElementById('chatbotMic');
            const micIcon = document.getElementById('micIcon');

            recognition.onstart = () => {
                isListening = true;
                micIcon.className = 'fas fa-microphone-slash';
                micBtn.style.background = '#e74c3c';
                micBtn.style.color = '#fff';
                document.getElementById('chatbotInput').placeholder = '🎙️ <?php echo $lang == "es" ? "Escuchando..." : "Listening..."; ?>';
            };
            recognition.onresult = (e) => {
                const transcript = e.results[0][0].transcript;
                document.getElementById('chatbotInput').value = transcript;
                sendChatMsg();
            };
            recognition.onerror = () => {
                addMsg('⚠️ <?php echo $lang == "es" ? "No pude escucharte. Intenta de nuevo." : "Could not hear you. Please try again."; ?>');
            };
            recognition.onend = () => {
                isListening = false;
                micIcon.className = 'fas fa-microphone';
                micBtn.style.background = '';
                micBtn.style.color = '';
                document.getElementById('chatbotInput').placeholder = '<?php echo $t["chatbot_placeholder"]; ?>';
            };
            recognition.start();
        }

        function addMsg(text, isUser = false) {
            const msg = document.createElement('div');
            msg.className = 'chat-msg' + (isUser ? ' user' : '');
            if (!isUser) {
                msg.innerHTML = `
                    <div class="chat-msg-avatar">
                        <img src="public/assets/img/Logo1a.php" alt="bot" onerror="this.outerHTML='<i class=\'fas fa-robot\'></i>'">
                    </div>
                    <div class="chat-msg-bubble">${text}</div>`;
            } else {
                msg.innerHTML = `<div class="chat-msg-bubble">${text}</div>`;
            }
            chatBody.appendChild(msg);
            chatBody.scrollTop = chatBody.scrollHeight;
            // Leer en voz alta si está activado
            if (!isUser) speakText(text);
        }

        function showTyping() {
            const typing = document.createElement('div');
            typing.className = 'chat-msg';
            typing.id = 'typingIndicator';
            typing.innerHTML = `
                <div class="chat-msg-avatar">
                    <img src="public/assets/img/Logo1a.php" alt="bot" onerror="this.outerHTML='<i class=\'fas fa-robot\'></i>'">
                </div>
                <div class="chat-msg-bubble">
                    <div class="chatbot-typing"><span></span><span></span><span></span></div>
                </div>`;
            chatBody.appendChild(typing);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        function hideTyping() {
            const t = document.getElementById('typingIndicator');
            if (t) t.remove();
        }

        function sendChatMsg() {
            const val = chatInput.value.trim();
            if (!val) return;
            addMsg(val, true);
            chatInput.value = '';
            showTyping();
            setTimeout(() => {
                hideTyping();
                addMsg(getBotResponse(val));
            }, 900);
        }

        function sendQuickMsg(msg) {
            if (!chatOpen) {
                chatOpen = true;
                chatModal.classList.add('open');
                const svgEl = document.getElementById('chatIconSvg');
                if (svgEl) svgEl.style.display = 'none';
                const existingX = document.getElementById('chatXIcon');
                if (!existingX) {
                    const xi = document.createElement('i');
                    xi.id = 'chatXIcon';
                    xi.className = 'fas fa-times';
                    xi.style.cssText = 'font-size:1.4rem;color:#fff;';
                    document.querySelector('.ai-icon').appendChild(xi);
                }
            }
            addMsg(msg, true);
            showTyping();
            setTimeout(() => {
                hideTyping();
                addMsg(getBotResponse(msg));
            }, 900);
        }

        // ===== SISTEMA DE COMENTARIOS — BD MySQL via API =====
        const LANG = '<?php echo $lang; ?>';
        const API_URL = '<?php
                            $proto = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
                            $host  = $_SERVER["HTTP_HOST"];
                            $dir   = rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\");
                            echo $proto . "://" . $host . $dir . "/comentarios_api.php";
                            ?>';

        let comments = [];
        let sortNewest = true;
        let selectedRating = 0;

        // ── Helper fetch — siempre parsea texto para detectar errores HTML ─
        async function apiPost(action, extra = {}) {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action,
                    ...extra
                })
            });
            const text = await res.text();
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('API no devolvio JSON:', text.substring(0, 300));
                return {
                    success: false,
                    error: 'La API devolvio HTML en vez de JSON. URL: ' + API_URL
                };
            }
        }

        // ── Registrar visita al cargar la página ─────────────────────────
        (async function registerVisit() {
            try {
                const r = await apiPost('register_visit');
                if (r.success) {
                    document.getElementById('statVisits').textContent = formatNum(r.data.visits);
                }
            } catch (e) {
                /* silencioso */
            }
        })();

        // ── Cargar estadísticas y badge inicial ───────────────────────────
        (async function loadInitialStats() {
            try {
                const r = await apiPost('get_stats');
                if (r.success) {
                    animateNum('statVisits', r.data.visits);
                    animateNum('statLikes', r.data.likes);
                    animateNum('statComments', r.data.comments);
                    document.getElementById('commentsBadge').textContent = r.data.comments;
                }
            } catch (e) {
                /* silencioso */
            }
        })();

        // ── Cargar comentarios desde BD ───────────────────────────────────
        async function loadComments() {
            const list = document.getElementById('cmList');
            list.innerHTML = `<div class="cm-empty">
                <i class="fas fa-spinner fa-spin" style="font-size:2rem;opacity:0.4;display:block;margin-bottom:.75rem;"></i>
                <p>${LANG==='es'?'Cargando comentarios...':'Loading comments...'}</p>
            </div>`;

            try {
                const sortParam = sortNewest ? 'newest' : 'popular';
                const r = await apiPost('get_comments', {
                    sort: sortParam
                });

                if (!r.success) throw new Error(r.error);

                comments = r.data.comments;
                renderStats();
                renderAvg();
                renderComments();
                updateBadge();

            } catch (e) {
                list.innerHTML = `<div class="cm-empty">
                    <i class="fas fa-exclamation-triangle" style="color:#ef4444;font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                    <p>${LANG==='es'?'Error al cargar comentarios':'Error loading comments'}</p>
                </div>`;
            }
        }

        // ── Estadísticas ──────────────────────────────────────────────────
        function renderStats() {
            const totalLikes = comments.reduce((a, c) => a + (c.likes || 0), 0);
            animateNum('statLikes', totalLikes);
            animateNum('statComments', comments.length);
        }

        function animateNum(id, target) {
            const el = document.getElementById(id);
            if (!el) return;
            target = parseInt(target) || 0;
            let current = 0;
            const step = Math.max(1, Math.ceil(target / 40));
            const t = setInterval(() => {
                current = Math.min(current + step, target);
                el.textContent = formatNum(current);
                if (current >= target) clearInterval(t);
            }, 30);
        }

        function formatNum(n) {
            n = parseInt(n) || 0;
            return n >= 1000 ? (n / 1000).toFixed(1) + 'k' : n;
        }

        // ── Promedio estrellas ────────────────────────────────────────────
        function renderAvg() {
            const wrap = document.getElementById('cmAvgWrap');
            if (!comments.length) {
                wrap.style.display = 'none';
                return;
            }
            const rated = comments.filter(c => c.rating > 0);
            if (!rated.length) {
                wrap.style.display = 'none';
                return;
            }
            const avg = rated.reduce((a, c) => a + c.rating, 0) / rated.length;
            wrap.style.display = 'flex';
            document.getElementById('cmAvgNum').textContent = avg.toFixed(1);
            const starsEl = document.getElementById('cmAvgStars');
            starsEl.innerHTML = '';
            for (let i = 1; i <= 5; i++) {
                const ic = document.createElement('i');
                ic.className = i <= Math.round(avg) ? 'fas fa-star' : 'fas fa-star half';
                starsEl.appendChild(ic);
            }
            document.getElementById('cmAvgLabel').textContent = LANG === 'es' ?
                `Basado en ${rated.length} opinión(es)` :
                `Based on ${rated.length} review(s)`;
        }

        // ── Renderizar lista ──────────────────────────────────────────────
        function renderComments() {
            const list = document.getElementById('cmList');

            if (!comments.length) {
                list.innerHTML = `<div class="cm-empty">
                    <i class="fas fa-comment-slash"></i>
                    <p>${LANG==='es'?'Sé el primero en comentar':'Be the first to comment'}</p>
                </div>`;
                return;
            }

            list.innerHTML = comments.map(c => {
                const initials = c.name.split(' ').map(w => w[0] || '').join('').toUpperCase().slice(0, 2) || '?';
                const liked = c.liked_by_me;
                const dateStr = new Date(c.date).toLocaleDateString(
                    LANG === 'es' ? 'es-MX' : 'en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    }
                );
                const stars = [1, 2, 3, 4, 5].map(i =>
                    `<i class="${i <= (c.rating||0) ? 'fas' : 'far'} fa-star ${i > (c.rating||0) ? 'empty':''}" style="font-size:.72rem;"></i>`
                ).join('');
                return `
                <div class="cm-card" id="card-${c.id}">
                    <div class="cm-card-top">
                        <div class="cm-avatar">${initials}</div>
                        <div class="cm-meta">
                            <div class="cm-author">${escHtml(c.name)}</div>
                            <div class="cm-date">${dateStr}</div>
                            ${c.rating ? `<div class="cm-stars-display">${stars}</div>` : ''}
                        </div>
                        ${c.verified ? `<div class="cm-verified">
                            <i class="fas fa-check-circle"></i>
                            ${LANG==='es'?'Verificado':'Verified'}
                        </div>` : ''}
                    </div>
                    <p class="cm-text">${escHtml(c.text)}</p>
                    <div class="cm-card-actions">
                        <button class="cm-like-btn ${liked?'liked':''}"
                                onclick="toggleLike(${c.id})" id="likeBtn-${c.id}">
                            <i class="${liked?'fas':'far'} fa-heart" id="likeIcon-${c.id}"></i>
                            <span id="likeCount-${c.id}">${c.likes||0}</span>
                            ${LANG==='es'?'Me gusta':'Like'}
                        </button>
                    </div>
                </div>`;
            }).join('');

            document.getElementById('cmListTitle').textContent = LANG === 'es' ?
                `${comments.length} comentario${comments.length!==1?'s':''}` :
                `${comments.length} comment${comments.length!==1?'s':''}`;
        }

        // ── Like — llama a la BD ──────────────────────────────────────────
        async function toggleLike(id) {
            const btn = document.getElementById(`likeBtn-${id}`);
            const count = document.getElementById(`likeCount-${id}`);
            const icon = document.getElementById(`likeIcon-${id}`);
            if (!btn || btn.disabled) return;

            btn.disabled = true;
            // Optimistic UI
            const wasLiked = btn.classList.contains('liked');
            const prev = parseInt(count.textContent) || 0;
            btn.classList.toggle('liked', !wasLiked);
            icon.className = wasLiked ? 'far fa-heart' : 'fas fa-heart';
            count.textContent = wasLiked ? Math.max(0, prev - 1) : prev + 1;
            if (!wasLiked) {
                btn.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    btn.style.transform = '';
                }, 200);
            }

            try {
                const r = await apiPost('toggle_like', {
                    comment_id: id
                });
                if (r.success) {
                    count.textContent = r.data.new_likes;
                    btn.classList.toggle('liked', r.data.liked);
                    icon.className = r.data.liked ? 'fas fa-heart' : 'far fa-heart';
                    // Actualizar array local
                    const idx = comments.findIndex(c => c.id === id);
                    if (idx > -1) {
                        comments[idx].likes = r.data.new_likes;
                        comments[idx].liked_by_me = r.data.liked;
                    }
                    renderStats();
                    // Refrescar stats globales
                    const s = await apiPost('get_stats');
                    if (s.success) animateNum('statLikes', s.data.likes);
                } else {
                    // Revertir si error
                    btn.classList.toggle('liked', wasLiked);
                    icon.className = wasLiked ? 'fas fa-heart' : 'far fa-heart';
                    count.textContent = prev;
                }
            } catch (e) {
                btn.classList.toggle('liked', wasLiked);
                icon.className = wasLiked ? 'fas fa-heart' : 'far fa-heart';
                count.textContent = prev;
            } finally {
                btn.disabled = false;
            }
        }

        // ── Ordenar ───────────────────────────────────────────────────────
        function toggleSort() {
            sortNewest = !sortNewest;
            document.getElementById('sortLabel').textContent = sortNewest ?
                (LANG === 'es' ? 'Recientes' : 'Recent') :
                (LANG === 'es' ? 'Populares' : 'Popular');
            loadComments();
        }

        // ── Estrellas interactivas ────────────────────────────────────────
        document.querySelectorAll('.cm-star').forEach(star => {
            star.addEventListener('click', () => {
                selectedRating = parseInt(star.dataset.val);
                document.getElementById('cmRating').value = selectedRating;
                document.querySelectorAll('.cm-star').forEach(s => {
                    s.classList.toggle('active', parseInt(s.dataset.val) <= selectedRating);
                });
            });
            star.addEventListener('mouseover', () => {
                const val = parseInt(star.dataset.val);
                document.querySelectorAll('.cm-star').forEach(s => {
                    s.style.color = parseInt(s.dataset.val) <= val ? '#f59e0b' : 'var(--gray-300)';
                });
            });
            star.addEventListener('mouseout', () => {
                document.querySelectorAll('.cm-star').forEach(s => {
                    s.style.color = parseInt(s.dataset.val) <= selectedRating ? '#f59e0b' : 'var(--gray-300)';
                });
            });
        });

        // ── Contador caracteres ───────────────────────────────────────────
        document.getElementById('cmText').addEventListener('input', function() {
            const len = this.value.length;
            const el = document.getElementById('cmCharCount');
            el.textContent = `${len} / 500`;
            el.style.color = len > 450 ? '#ef4444' : 'var(--gray-500)';
        });

        // ── Enviar comentario a BD ────────────────────────────────────────
        async function submitComment() {
            const name = document.getElementById('cmName').value.trim();
            const email = document.getElementById('cmEmail').value.trim();
            const text = document.getElementById('cmText').value.trim();
            const rating = selectedRating;

            if (!name) {
                flashField('cmName');
                alert(LANG === 'es' ? 'Por favor escribe tu nombre' : 'Please enter your name');
                return;
            }
            if (!text) {
                flashField('cmText');
                alert(LANG === 'es' ? 'Por favor escribe tu comentario' : 'Please write your comment');
                return;
            }
            if (!rating) {
                alert(LANG === 'es' ? 'Por favor selecciona una calificación' : 'Please select a star rating');
                return;
            }

            const btn = document.querySelector('.cm-submit-btn');
            btn.disabled = true;
            btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> ${LANG==='es'?'Guardando...':'Saving...'}`;

            try {
                const r = await apiPost('post_comment', {
                    name,
                    email,
                    text,
                    rating
                });

                if (!r.success) throw new Error(r.error);

                // Agregar al inicio del array local
                comments.unshift(r.data.comment);
                renderStats();
                renderAvg();
                renderComments();
                updateBadge();

                // Actualizar stats globales
                const s = await apiPost('get_stats');
                if (s.success) {
                    animateNum('statLikes', s.data.likes);
                    animateNum('statComments', s.data.comments);
                    animateNum('statVisits', s.data.visits);
                }

                // Limpiar
                document.getElementById('cmName').value = '';
                document.getElementById('cmText').value = '';
                document.getElementById('cmEmail').value = '';
                document.getElementById('cmCharCount').textContent = '0 / 500';
                selectedRating = 0;
                document.querySelectorAll('.cm-star').forEach(s => {
                    s.classList.remove('active');
                    s.style.color = '';
                });

                // Éxito visual
                btn.innerHTML = `<i class="fas fa-check"></i> ${LANG==='es'?'¡Publicado!':'Posted!'}`;
                btn.style.background = 'linear-gradient(135deg,#059669,#10b981)';
                setTimeout(() => {
                    btn.innerHTML = `<i class="fas fa-paper-plane"></i> ${LANG==='es'?'Publicar Comentario':'Post Comment'}`;
                    btn.style.background = '';
                    btn.disabled = false;
                }, 2200);

            } catch (e) {
                alert(LANG === 'es' ?
                    'Error al guardar: ' + e.message :
                    'Error saving: ' + e.message);
                btn.innerHTML = `<i class="fas fa-paper-plane"></i> ${LANG==='es'?'Publicar Comentario':'Post Comment'}`;
                btn.style.background = '';
                btn.disabled = false;
            }
        }

        function flashField(id) {
            const el = document.getElementById(id);
            el.style.borderColor = '#ef4444';
            setTimeout(() => {
                el.style.borderColor = '';
            }, 1500);
        }

        function escHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function updateBadge() {
            document.getElementById('commentsBadge').textContent = comments.length;
        }

        // ── Ocultar hint FAB después de 5s ────────────────────────────────
        setTimeout(() => {
            const h = document.getElementById('commentsFabHint');
            if (h) h.style.display = 'none';
        }, 5000);

        // ── Cargar al abrir el modal ──────────────────────────────────────
        document.getElementById('commentsModal').addEventListener('show.bs.modal', () => {
            loadComments();
        });

        console.log('🌿 Milagro de Vida Community Services - Landing Page v3.0');
        console.log('📍 Las Cruces, New Mexico | +20 Years of Service');
    </script>

    ?>

    <!-- ===== MODAL: TRABAJA CON NOSOTROS ===== -->
    <div class="modal fade" id="empleoModal" tabindex="-1" aria-labelledby="empleoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content" style="border-radius:20px;overflow:hidden;border:none;">

                <!-- Header -->
                <div class="modal-header" style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));border:none;padding:1.5rem 1.75rem;position:relative;overflow:hidden;">
                    <div style="position:absolute;inset:0;background:url('data:image/svg+xml,%3Csvg width=%2760%27 height=%2760%27 viewBox=%270 0 60 60%27 xmlns=%27http://www.w3.org/2000/svg%27%3E%3Cg fill=%27none%27%3E%3Cg fill=%27%23ffffff%27 fill-opacity=%270.03%27%3E%3Cpath d=%27M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4z%27/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
                    <div class="position-relative">
                        <h5 class="text-white fw-bold mb-1" id="empleoModalLabel">
                            <i class="fas fa-briefcase me-2"></i>
                            <?php echo $lang === 'es' ? 'Trabaja con Nosotros' : 'Work With Us'; ?>
                        </h5>
                        <p class="text-white mb-0" style="font-size:.85rem;opacity:.8;">
                            <?php echo $lang === 'es'
                                ? 'Únete a nuestro equipo y haz la diferencia en la vida de las personas'
                                : 'Join our team and make a difference in people\'s lives'; ?>
                        </p>
                    </div>
                    <button type="button" class="btn-close btn-close-white position-relative" data-bs-dismiss="modal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4" style="background:#f9fafb;">

                    <!-- Mensaje de éxito (oculto por defecto) -->
                    <div id="empleoSuccess" class="alert alert-success d-none" role="alert" style="border-radius:12px;">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $lang === 'es'
                            ? '¡Tu solicitud fue enviada con éxito! Nos pondremos en contacto contigo pronto.'
                            : 'Your application was sent successfully! We will contact you soon.'; ?>
                    </div>

                    <!-- Mensaje de error (oculto por defecto) -->
                    <div id="empleoError" class="alert alert-danger d-none" role="alert" style="border-radius:12px;">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <span id="empleoErrorMsg"></span>
                    </div>

                    <form id="empleoForm" novalidate>

                        <!-- Nombre y Apellido -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:.88rem;color:#1b4332;">
                                    <i class="fas fa-user me-1 text-success"></i>
                                    <?php echo $lang === 'es' ? 'Nombre *' : 'First Name *'; ?>
                                </label>
                                <input type="text" id="empNombre" name="nombre" class="form-control"
                                    maxlength="60" required
                                    placeholder="<?php echo $lang === 'es' ? 'Tu nombre' : 'Your first name'; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:.88rem;color:#1b4332;">
                                    <i class="fas fa-user me-1 text-success"></i>
                                    <?php echo $lang === 'es' ? 'Apellido *' : 'Last Name *'; ?>
                                </label>
                                <input type="text" id="empApellido" name="apellido" class="form-control"
                                    maxlength="60" required
                                    placeholder="<?php echo $lang === 'es' ? 'Tu apellido' : 'Your last name'; ?>">
                            </div>
                        </div>

                        <!-- Email y Teléfono -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:.88rem;color:#1b4332;">
                                    <i class="fas fa-envelope me-1 text-success"></i>
                                    <?php echo $lang === 'es' ? 'Correo electrónico *' : 'Email *'; ?>
                                </label>
                                <input type="email" id="empEmail" name="email" class="form-control"
                                    maxlength="100" required
                                    placeholder="correo@ejemplo.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:.88rem;color:#1b4332;">
                                    <i class="fas fa-phone me-1 text-success"></i>
                                    <?php echo $lang === 'es' ? 'Teléfono *' : 'Phone *'; ?>
                                </label>
                                <input type="tel" id="empTelefono" name="telefono" class="form-control"
                                    maxlength="20" required
                                    placeholder="(575) 000-0000">
                            </div>
                        </div>

                        <!-- Puesto al que aplica -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:.88rem;color:#1b4332;">
                                <i class="fas fa-briefcase me-1 text-success"></i>
                                <?php echo $lang === 'es' ? 'Puesto al que aplica *' : 'Position applying for *'; ?>
                            </label>
                            <select id="empCargo" name="cargo" class="form-select" required>
                                <option value="">-- <?php echo $lang === 'es' ? 'Selecciona un puesto' : 'Select a position'; ?> --</option>
                                <?php if ($lang === 'es'): ?>
                                    <option value="Direct Support Professional (DSP)">Direct Support Professional (DSP)</option>
                                    <option value="Terapeuta Físico">Terapeuta Físico / Physical Therapist</option>
                                    <option value="Terapeuta Ocupacional">Terapeuta Ocupacional / Occupational Therapist</option>
                                    <option value="Enfermero/a">Enfermero/a / Nurse</option>
                                    <option value="Coordinador de Servicios">Coordinador de Servicios / Service Coordinator</option>
                                    <option value="Trabajador Social">Trabajador Social / Social Worker</option>
                                    <option value="Conductor/Transporte">Conductor / Driver</option>
                                    <option value="Administración / Oficina">Administración / Office</option>
                                    <option value="Otro">Otro / Other</option>
                                <?php else: ?>
                                    <option value="Direct Support Professional (DSP)">Direct Support Professional (DSP)</option>
                                    <option value="Physical Therapist">Physical Therapist / Terapeuta Físico</option>
                                    <option value="Occupational Therapist">Occupational Therapist / Terapeuta Ocupacional</option>
                                    <option value="Nurse">Nurse / Enfermero/a</option>
                                    <option value="Service Coordinator">Service Coordinator / Coordinador</option>
                                    <option value="Social Worker">Social Worker / Trabajador Social</option>
                                    <option value="Driver / Transportation">Driver / Transportation</option>
                                    <option value="Administration / Office">Administration / Office</option>
                                    <option value="Other">Other / Otro</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Experiencia -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:.88rem;color:#1b4332;">
                                <i class="fas fa-star me-1 text-success"></i>
                                <?php echo $lang === 'es' ? 'Experiencia relevante' : 'Relevant experience'; ?>
                                <span class="text-muted fw-normal">(<?php echo $lang === 'es' ? 'opcional' : 'optional'; ?>)</span>
                            </label>
                            <textarea id="empExperiencia" name="experiencia" class="form-control"
                                rows="3" maxlength="600"
                                placeholder="<?php echo $lang === 'es'
                                                    ? 'Describe brevemente tu experiencia con personas con discapacidades del desarrollo...'
                                                    : 'Briefly describe your experience with individuals with developmental disabilities...'; ?>"></textarea>
                            <div class="text-end mt-1" style="font-size:.72rem;color:#6c757d;">
                                <span id="empCharCount">0</span> / 600
                            </div>
                        </div>

                        <!-- Upload CV -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:.88rem;color:#1b4332;">
                                <i class="fas fa-file-pdf me-1" style="color:#dc2626;"></i>
                                <?php echo $lang === 'es' ? 'CV / Currículum Vitae (PDF) *' : 'Resume / CV (PDF) *'; ?>
                            </label>
                            <input type="file" id="empCV" name="cv" class="form-control"
                                accept="application/pdf" required>
                            <div class="form-text" style="font-size:.75rem;">
                                <i class="fas fa-info-circle me-1"></i>
                                <?php echo $lang === 'es'
                                    ? 'Solo archivos PDF. Tamaño máximo: 5 MB.'
                                    : 'PDF files only. Maximum size: 5 MB.'; ?>
                            </div>
                            <!-- Barra de progreso (oculta) -->
                            <div id="empProgress" class="d-none mt-2">
                                <div class="progress" style="height:6px;border-radius:3px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                        style="width:100%;"></div>
                                </div>
                                <small class="text-muted" style="font-size:.75rem;">
                                    <?php echo $lang === 'es' ? 'Enviando solicitud...' : 'Sending application...'; ?>
                                </small>
                            </div>
                        </div>

                    </form><!-- /empleoForm -->
                </div><!-- /modal-body -->

                <!-- Footer -->
                <div class="modal-footer" style="border-top:1px solid #e9ecef;padding:1rem 1.75rem;background:#fff;">
                    <small class="text-muted me-auto" style="font-size:.78rem;">
                        <i class="fas fa-lock me-1 text-success"></i>
                        <?php echo $lang === 'es' ? 'Tu información es confidencial y segura.' : 'Your information is confidential and secure.'; ?>
                    </small>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <?php echo $lang === 'es' ? 'Cancelar' : 'Cancel'; ?>
                    </button>
                    <button type="button" class="btn btn-primary-custom" id="empleoSubmitBtn" onclick="submitEmpleo()">
                        <i class="fas fa-paper-plane me-2"></i>
                        <?php echo $lang === 'es' ? 'Enviar Solicitud' : 'Submit Application'; ?>
                    </button>
                </div>

            </div>
        </div>
    </div>
    <!-- /MODAL TRABAJA CON NOSOTROS -->

    <script>
        /* ── Contador de caracteres experiencia ── */
        document.getElementById('empExperiencia')?.addEventListener('input', function() {
            document.getElementById('empCharCount').textContent = this.value.length;
        });

        /* ── Enviar formulario de empleo ── */
        async function submitEmpleo() {
            const lang = '<?php echo $lang; ?>';
            const nombre = document.getElementById('empNombre').value.trim();
            const apellido = document.getElementById('empApellido').value.trim();
            const email = document.getElementById('empEmail').value.trim();
            const telefono = document.getElementById('empTelefono').value.trim();
            const cargo = document.getElementById('empCargo').value;
            const cvFile = document.getElementById('empCV').files[0];

            // Reset mensajes
            document.getElementById('empleoSuccess').classList.add('d-none');
            document.getElementById('empleoError').classList.add('d-none');

            /* Validaciones básicas */
            if (!nombre || !apellido) {
                showEmpleoError(lang === 'es' ? 'Por favor ingresa tu nombre y apellido.' : 'Please enter your first and last name.');
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showEmpleoError(lang === 'es' ? 'Por favor ingresa un correo electrónico válido.' : 'Please enter a valid email address.');
                return;
            }
            if (!/^[\d\s\-\+\(\)]{7,}$/.test(telefono)) {
                showEmpleoError(lang === 'es' ? 'Por favor ingresa un número de teléfono válido.' : 'Please enter a valid phone number.');
                return;
            }
            if (!cargo) {
                showEmpleoError(lang === 'es' ? 'Por favor selecciona el puesto al que aplicas.' : 'Please select the position you are applying for.');
                return;
            }
            if (!cvFile) {
                showEmpleoError(lang === 'es' ? 'Por favor adjunta tu CV en formato PDF.' : 'Please attach your resume in PDF format.');
                return;
            }
            if (cvFile.type !== 'application/pdf') {
                showEmpleoError(lang === 'es' ? 'Solo se aceptan archivos PDF.' : 'Only PDF files are accepted.');
                return;
            }
            if (cvFile.size > 5 * 1024 * 1024) {
                showEmpleoError(lang === 'es' ? 'El archivo supera los 5 MB permitidos.' : 'The file exceeds the 5 MB limit.');
                return;
            }

            /* Enviar */
            const btn = document.getElementById('empleoSubmitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>' + (lang === 'es' ? 'Enviando...' : 'Sending...');
            document.getElementById('empProgress').classList.remove('d-none');

            const fd = new FormData();
            fd.append('nombre', nombre);
            fd.append('apellido', apellido);
            fd.append('email', email);
            fd.append('telefono', telefono);
            fd.append('cargo', cargo);
            fd.append('experiencia', document.getElementById('empExperiencia').value.trim());
            fd.append('cv', cvFile);

            try {
                // Detección dinámica de la URL base (funciona en localhost y producción)
                const base = window.location.origin + window.location.pathname.replace(/\/landing\.php.*$/, '');
                const res = await fetch('/milagro_vida_sistema/public/empleo_api.php?action=postular', {
                    method: 'POST',
                    body: fd
                });
                const text = await res.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    throw new Error('La API devolvió una respuesta inesperada.');
                }

                if (!data.success) throw new Error(data.error || 'Error desconocido');

                /* Éxito */
                document.getElementById('empleoSuccess').classList.remove('d-none');
                document.getElementById('empleoForm').reset();
                document.getElementById('empCharCount').textContent = '0';

            } catch (e) {
                showEmpleoError(e.message);
            } finally {
                document.getElementById('empProgress').classList.add('d-none');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>' +
                    (lang === 'es' ? 'Enviar Solicitud' : 'Submit Application');
            }
        }

        function showEmpleoError(msg) {
            const el = document.getElementById('empleoError');
            document.getElementById('empleoErrorMsg').textContent = msg;
            el.classList.remove('d-none');
            el.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }
    </script>
    <!-- ===== BOTÓN FLOTANTE DE IDIOMA ===== -->
    <div id="langFloatBtn" style="
    position:fixed;
    bottom: 1.5rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9997;
    display: flex;
    background: rgba(27,36,67,0.95);
    backdrop-filter: blur(10px);
    border-radius: 50px;
    padding: .35rem .4rem;
    gap: .3rem;
    box-shadow: 0 8px 30px rgba(0,0,0,0.3);
    border: 1px solid rgba(255,255,255,0.1);
    animation: langBtnPop 0.5s ease 2s both;
">
        <a href="?lang=es<?php echo isset($_GET['lang']) ? '' : ''; ?>"
            style="
           padding: .45rem 1.1rem;
           border-radius: 40px;
           text-decoration: none;
           font-size: .82rem;
           font-weight: 700;
           transition: all .2s;
           display: flex; align-items: center; gap: .4rem;
           <?php echo $lang == 'es'
                ? 'background:var(--accent);color:var(--primary-dark);'
                : 'color:rgba(255,255,255,0.6);'; ?>
       "
            aria-label="Cambiar a Español">
            🇪🇸 Español
        </a>
        <a href="?lang=en"
            style="
           padding: .45rem 1.1rem;
           border-radius: 40px;
           text-decoration: none;
           font-size: .82rem;
           font-weight: 700;
           transition: all .2s;
           display: flex; align-items: center; gap: .4rem;
           <?php echo $lang == 'en'
                ? 'background:var(--accent);color:var(--primary-dark);'
                : 'color:rgba(255,255,255,0.6);'; ?>
       "
            aria-label="Switch to English">
            🇺🇸 English
        </a>
    </div>

    <style>
        @keyframes langBtnPop {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        /* En móvil lo subimos para no chocar con scroll-to-top */
        @media (max-width: 575.98px) {
            #langFloatBtn {
                bottom: 5rem;
            }
        }
    </style>
</body>

</html>