<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puerto Espacial — Restaurante Intergaláctico</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 local -->
    <link href="assets/libs/bootstrap/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome local -->
    <link href="assets/libs/fontawesome/all.min.css" rel="stylesheet">

    <!-- AOS local -->
    <link href="assets/libs/aos/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ===== CANVAS FONDO ANIMADO ===== -->
<canvas id="spaceCanvas"></canvas>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="#">
            <span class="brand-icon">⚡</span> Puerto<span class="brand-accent"> Espacial</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="#nosotros">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link" href="#menu">Menú</a></li>
                <li class="nav-item"><a class="nav-link" href="#galeria">Galería</a></li>
                <li class="nav-item"><a class="nav-link" href="#reservas">Reservas</a></li>
                <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== HERO ===== -->
<section id="inicio" class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content text-center">
        <div class="hero-badge" data-aos="fade-down">⚡ Experiencia Intergaláctica</div>
        <h1 class="hero-title" data-aos="zoom-in" data-aos-delay="200">
            PUERTO<br><span class="text-glow">ESPACIAL</span>
        </h1>
        <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="400">
            Donde el universo se encuentra en tu plato.<br>
            Gastronomía de otro mundo, en el corazón de la galaxia.
        </p>
        <div class="hero-buttons" data-aos="fade-up" data-aos-delay="600">
            <a href="#reservas" class="btn btn-glow me-3">Reservar Mesa</a>
            <a href="#menu" class="btn btn-outline-glow">Ver Menú</a>
        </div>
        <div class="scroll-indicator" data-aos="fade-up" data-aos-delay="800">
            <div class="scroll-line"></div>
            <span>Explorar</span>
        </div>
    </div>
</section>

<!-- ===== NOSOTROS ===== -->
<section id="nosotros" class="section-dark py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="about-image-wrapper">
                    <div class="about-planet"></div>
                    <div class="about-ring"></div>
                    <div class="about-text-center">
                        <span class="about-year">Est. 2024</span>
                        <span class="about-tagline">Sector 7-G</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <div class="section-label">Nuestra Historia</div>
                <h2 class="section-title">Un restaurante <span class="text-glow">fuera de este mundo</span></h2>
                <p class="section-text">
                    Nacimos con la misión de llevar la gastronomía a una nueva dimensión. Cada plato es una expedición, cada sabor un planeta por descubrir. Nuestros chefs, entrenados en las mejores cocinas del universo conocido, fusionan técnicas ancestrales con innovación culinaria.
                </p>
                <p class="section-text">
                    Ambientados en la inmensidad del cosmos, nuestro espacio te transporta a una experiencia sensorial única donde la comida, el diseño y la atmósfera se convierten en una sola galaxia de sensaciones.
                </p>
                <div class="stats-row mt-4">
                    <div class="stat-item">
                        <span class="stat-number" data-count="150">0</span><span>+</span>
                        <span class="stat-label">Platos</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" data-count="12">0</span><span>+</span>
                        <span class="stat-label">Chefs</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" data-count="5000">0</span><span>+</span>
                        <span class="stat-label">Clientes</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== MENÚ ===== -->
<section id="menu" class="section-space py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">Carta Galáctica</div>
            <h2 class="section-title">Nuestro <span class="text-glow">Menú</span></h2>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-pills menu-tabs justify-content-center mb-5" data-aos="fade-up" data-aos-delay="100">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#entradas">Entradas</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#principales">Principales</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#postres">Postres</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#bebidas">Bebidas</button></li>
        </ul>

        <div class="tab-content">
            <?php include 'includes/menu.php'; ?>
        </div>
    </div>
</section>

<!-- ===== EXPERIENCIA ===== -->
<section class="section-dark py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">¿Por qué elegirnos?</div>
            <h2 class="section-title">La <span class="text-glow">Experiencia</span> Galáctica</h2>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['icon' => 'fa-meteor',       'title' => 'Ingredientes Únicos',    'desc' => 'Seleccionamos los mejores ingredientes de cada rincón del planeta para crear sabores extraordinarios.'],
                ['icon' => 'fa-satellite',    'title' => 'Ambiente Inmersivo',     'desc' => 'Nuestro diseño interior te transporta al cosmos. Luces, proyecciones y sonido envolvente.'],
                ['icon' => 'fa-rocket',       'title' => 'Chefs de Élite',         'desc' => 'Nuestro equipo culinario ha sido formado en las mejores escuelas gastronómicas del mundo.'],
                ['icon' => 'fa-star',         'title' => 'Eventos Especiales',     'desc' => 'Celebra tus momentos más importantes en un escenario que nadie olvidará jamás.'],
                ['icon' => 'fa-globe',        'title' => 'Cocina Fusión',          'desc' => 'Mezclamos tradiciones culinarias de distintas culturas en platos que desafían lo convencional.'],
                ['icon' => 'fa-shield-halved','title' => 'Calidad Garantizada',    'desc' => 'Cada plato pasa por rigurosos controles de calidad antes de llegar a tu mesa.'],
            ];
            foreach ($features as $i => $f): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas <?= $f['icon'] ?>"></i></div>
                    <h4 class="feature-title"><?= $f['title'] ?></h4>
                    <p class="feature-desc"><?= $f['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== GALERÍA ===== -->
<section id="galeria" class="section-space py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">Nuestro Espacio</div>
            <h2 class="section-title">Galería <span class="text-glow">Visual</span></h2>
        </div>
        <div class="gallery-grid" data-aos="fade-up" data-aos-delay="100">
            <?php
            $gallery = [
                ['bg' => '#0a0a2e', 'icon' => '🚀', 'label' => 'Sala Principal'],
                ['bg' => '#1a0a2e', 'icon' => '🌌', 'label' => 'Zona VIP'],
                ['bg' => '#0a1a2e', 'icon' => '⚡', 'label' => 'Bar Galáctico'],
                ['bg' => '#2e0a1a', 'icon' => '🍽️', 'label' => 'Cocina Abierta'],
                ['bg' => '#0a2e1a', 'icon' => '🌠', 'label' => 'Terraza Estelar'],
                ['bg' => '#2e2a0a', 'icon' => '🎭', 'label' => 'Sala de Eventos'],
            ];
            foreach ($gallery as $g): ?>
            <div class="gallery-item" style="background: <?= $g['bg'] ?>;">
                <div class="gallery-inner">
                    <span class="gallery-icon"><?= $g['icon'] ?></span>
                    <span class="gallery-label"><?= $g['label'] ?></span>
                </div>
                <div class="gallery-overlay">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== RESERVAS ===== -->
<section id="reservas" class="section-dark py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="fade-up">
                <div class="section-label">Reservaciones</div>
                <h2 class="section-title">Reserva tu <span class="text-glow">Misión</span></h2>
                <p class="section-text mb-5">Asegura tu lugar en la galaxia. Completa el formulario y nuestro equipo confirmará tu reserva en menos de 24 horas.</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
                <form class="reservation-form" id="reservationForm" method="POST" action="includes/reservar.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group-glow">
                                <label>Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Tu nombre" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-glow">
                                <label>Correo Electrónico</label>
                                <input type="email" name="email" class="form-control" placeholder="tu@email.com" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group-glow">
                                <label>Fecha</label>
                                <input type="date" name="fecha" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group-glow">
                                <label>Hora</label>
                                <select name="hora" class="form-control">
                                    <option>12:00 PM</option>
                                    <option>1:00 PM</option>
                                    <option>2:00 PM</option>
                                    <option>7:00 PM</option>
                                    <option>8:00 PM</option>
                                    <option>9:00 PM</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group-glow">
                                <label>N° de Personas</label>
                                <select name="personas" class="form-control">
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <option><?= $i ?> <?= $i === 1 ? 'persona' : 'personas' ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group-glow">
                                <label>Mensaje Especial (opcional)</label>
                                <textarea name="mensaje" class="form-control" rows="3" placeholder="Alergias, celebraciones, peticiones especiales..."></textarea>
                            </div>
                        </div>
                        <div class="col-12 text-center mt-3">
                            <div id="reservaMsg" class="mb-3" style="display:none"></div>
                            <button type="submit" class="btn btn-glow btn-lg px-5">
                                <i class="fas fa-rocket me-2"></i> Confirmar Reserva
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ===== CONTACTO ===== -->
<section id="contacto" class="section-space py-5">
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">Encuéntranos</div>
            <h2 class="section-title">Nuestras <span class="text-glow">Coordenadas</span></h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="contact-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h5>Ubicación</h5>
                    <p>Av. Galáctica 7700<br>Sector Nebulosa, Ciudad</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-card">
                    <i class="fas fa-clock"></i>
                    <h5>Horarios</h5>
                    <p>Lun – Vie: 12:00 – 23:00<br>Sáb – Dom: 11:00 – 00:00</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-card">
                    <i class="fas fa-phone-alt"></i>
                    <h5>Contacto</h5>
                    <p>+56 9 1234 5678<br>hola@galacticbites.cl</p>
                </div>
            </div>
        </div>
        <div class="social-row text-center mt-5" data-aos="fade-up" data-aos-delay="300">
            <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-btn"><i class="fab fa-facebook"></i></a>
            <a href="#" class="social-btn"><i class="fab fa-tiktok"></i></a>
            <a href="#" class="social-btn"><i class="fab fa-whatsapp"></i></a>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="container text-center py-4">
        <p class="footer-brand">⚡ Puerto<span class="brand-accent"> Espacial</span></p>
        <p class="footer-text">© <?= date('Y') ?> Puerto Espacial. Todos los derechos reservados. Hecho con ❤️ en la galaxia.</p>
    </div>
</footer>

<!-- Scripts locales -->
<script src="assets/libs/bootstrap/bootstrap.bundle.min.js"></script>
<script src="assets/libs/aos/aos.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
