<?php
// Configuración fácil de enlaces y proyectos
$siteTitle = "QB Dev | Desarrollo de Software a Medida";
$year = date("Y");

$projects = [
    [
        "badge" => "En Producción",
        "badge_class" => "badge-live",
        "title" => "Portal Web Profesional",
        "type" => "Sitio Corporativo / Producción",
        "description" => "Plataforma web profesional diseñada con enfoque en rendimiento, arquitectura limpia y experiencia de usuario adaptable.",
        "tech" => ["Web App", "UI/UX", "Responsive"],
        "url" => "https://qbexpa.com/public", // <-- Cambia este enlace por la URL real de tu página profesional
        "cta" => "Visitar Sitio",
        "disabled" => false
    ],
    [
        "badge" => "Demo Activa",
        "badge_class" => "badge-demo",
        "title" => "Sistema de Control de Granja",
        "type" => "Subdominio Demo • CodeIgniter 4",
        "description" => "Aplicación web para el control integral de producción avícola, inventario, roles de usuario, auditoría y dashboard analítico en tiempo real.",
        "tech" => ["PHP / CI4", "MySQL", "Chart.js"],
        "url" => "https://granja-demo.dev-qb.com",
        "cta" => "Probar Demo",
        "disabled" => false
    ],
    [
        "badge" => "Próximamente",
        "badge_class" => "badge-pending",
        "title" => "Sistema Institucional INDE",
        "type" => "Proyecto Institucional • Guatemala",
        "description" => "Desarrollo de módulo y gestión documental/operativa para el Instituto Nacional de Electrificación (INDE) de Guatemala.",
        "tech" => ["Gobierno", "Gestión", "En Desarrollo"],
        "url" => "#",
        "cta" => "Pendiente de Publicación",
        "disabled" => true
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteTitle) ?></title>
    <meta name="description" content="Desarrollo de software a medida, aplicaciones web, sistemas administrativos y soluciones digitales en Guatemala.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Fondo animado con partículas y gradiente -->
    <canvas id="bg-canvas"></canvas>
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>

    <!-- Barra de navegación -->
    <header class="navbar" id="navbar">
        <div class="container nav-content">
            <a href="#inicio" class="logo">
                <span class="logo-box">QB</span>
                <span class="logo-text">dev-qb<span>.com</span></span>
            </a>
            <nav class="nav-links">
                <a href="#servicios">Servicios</a>
                <a href="#portafolio">Proyectos</a>
                <a href="#contacto" class="btn-nav">Cotizar Proyecto</a>
            </nav>
            <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <!-- Sección Hero -->
    <section class="hero" id="inicio">
        <div class="container hero-content">
            <div class="status-pill reveal">
                <span class="pulse-dot"></span>
                <span>Sitio en renovación • Disponibles para nuevos proyectos</span>
            </div>
            <h1 class="hero-title reveal delay-1">
                Desarrollo de software <span class="gradient-text">a la medida</span> para impulsar tu operación
            </h1>
            <p class="hero-subtitle reveal delay-2">
                Construimos aplicaciones web, sistemas administrativos, paneles analíticos y soluciones escalables adaptadas exactamente a los procesos de tu empresa o institución.
            </p>
            <div class="hero-actions reveal delay-3">
                <a href="#portafolio" class="btn btn-primary">
                    Ver Proyectos y Demos
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
                <a href="#contacto" class="btn btn-secondary">Solicitar Información</a>
            </div>
        </div>
    </section>

    <!-- Sección Servicios -->
    <section class="section" id="servicios">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Lo que hacemos</span>
                <h2>Soluciones tecnológicas sin plantillas rígidas</h2>
                <p>Cada sistema se diseña desde la arquitectura de datos hasta la interfaz final pensando en rendimiento, seguridad y facilidad de uso.</p>
            </div>

            <div class="grid-3">
                <div class="card service-card reveal delay-1">
                    <div class="icon-box">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                    </div>
                    <h3>Aplicaciones Web a Medida</h3>
                    <p>Sistemas internos, ERPs ligeros, portales administrativos y módulos en PHP (CodeIgniter), APIs REST y bases de datos MySQL/SQLite.</p>
                </div>

                <div class="card service-card reveal delay-2">
                    <div class="icon-box">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                    </div>
                    <h3>Dashboards y Reportes</h3>
                    <p>Visualización clara de indicadores clave (KPIs), gráficas interactivas en tiempo real, trazabilidad de auditoría y exportación de datos.</p>
                </div>

                <div class="card service-card reveal delay-3">
                    <div class="icon-box">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                    </div>
                    <h3>Apps Multiplataforma</h3>
                    <p>Desarrollo de aplicaciones móviles y de escritorio con sincronización local y en la nube (.NET MAUI / C#) para operaciones en campo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Portafolio / Proyectos -->
    <section class="section" id="portafolio">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">Portafolio</span>
                <h2>Proyectos desarrollados y demos activas</h2>
                <p>Explora nuestras implementaciones en producción, entornos de demostración interactivos y desarrollos institucionales.</p>
            </div>

            <div class="grid-3">
                <?php foreach ($projects as $index => $project): ?>
                    <article class="card project-card reveal delay-<?= ($index + 1) ?>">
                        <div class="project-top">
                            <span class="badge <?= htmlspecialchars($project['badge_class']) ?>">
                                <?= htmlspecialchars($project['badge']) ?>
                            </span>
                        </div>
                        <span class="project-type"><?= htmlspecialchars($project['type']) ?></span>
                        <h3><?= htmlspecialchars($project['title']) ?></h3>
                        <p><?= htmlspecialchars($project['description']) ?></p>
                        
                        <div class="tech-tags">
                            <?php foreach ($project['tech'] as $tag): ?>
                                <span><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>

                        <div class="project-footer">
                            <?php if ($project['disabled']): ?>
                                <span class="project-link disabled">
                                    <?= htmlspecialchars($project['cta']) ?>
                                </span>
                            <?php else: ?>
                                <a href="<?= htmlspecialchars($project['url']) ?>" target="_blank" rel="noopener noreferrer" class="project-link">
                                    <?= htmlspecialchars($project['cta']) ?>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

        <!-- Sección Contacto con Formulario -->
    <section class="section" id="contacto">
        <div class="container">
            <div class="cta-box contact-grid reveal">
                <div class="contact-info">
                    <span class="section-tag">¿Tienes un proyecto en mente?</span>
                    <h2>Hablemos de tu próximo sistema</h2>
                    <p>Cuéntanos brevemente qué necesitas y te responderemos con una propuesta técnica a la medida de tu empresa o institución.</p>
                    <div class="contact-direct">
                        <span class="contact-label">Correo directo:</span>
                        <a href="mailto:contacto@dev-qb.com">contacto@dev-qb.com</a>
                    </div>
                </div>

                <form id="contact-form" class="contact-form" action="send_mail.php" method="POST">
                    <!-- Campo oculto anti-spam (no tocar) -->
                    <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nombre">Nombre completo *</label>
                            <input type="text" id="nombre" name="nombre" placeholder="Ej. Carlos Pérez" required>
                        </div>
                        <div class="form-group">
                            <label for="correo">Correo electrónico *</label>
                            <input type="email" id="correo" name="correo" placeholder="carlos@empresa.com" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="telefono">Teléfono / WhatsApp</label>
                            <input type="tel" id="telefono" name="telefono" placeholder="Ej. +502 5555-5555">
                        </div>
                        <div class="form-group">
                            <label for="servicio">Tipo de proyecto *</label>
                            <select id="servicio" name="servicio" required>
                                <option value="">Selecciona una opción...</option>
                                <option value="Aplicación Web a Medida">Aplicación Web a Medida</option>
                                <option value="Dashboard / Reportes">Dashboard / Reportes</option>
                                <option value="App Móvil / Escritorio">App Móvil / Escritorio</option>
                                <option value="Sitio Web Profesional">Sitio Web Profesional</option>
                                <option value="Otro">Otro requerimiento</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="mensaje">Detalles del proyecto *</label>
                        <textarea id="mensaje" name="mensaje" rows="4" placeholder="Describe brevemente qué proceso deseas automatizar o construir..." required></textarea>
                    </div>

                    <button type="submit" id="submit-btn" class="btn btn-primary btn-full">
                        Enviar Solicitud
                    </button>

                    <div id="form-feedback" class="form-feedback" role="alert" aria-live="polite"></div>
                </form>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-content">
            <p>&copy; <?= $year ?> <strong>dev-qb.com</strong> — Desarrollo de Software a Medida.</p>
            <p class="footer-note">Guatemala</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
