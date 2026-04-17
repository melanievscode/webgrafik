<?php
$pageTitle = 'Inicio | Grafik Universo';
require_once __DIR__ . '/includes/header.php';
$services = fetch_services();
?>
<section id="inicio" class="hero-section text-light d-flex align-items-center">
  <div class="container py-5">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6" data-aos="fade-right">
        <p class="hero-script mb-1">Tu idea no es</p>
        <h1 class="display-1 fw-bold text-uppercase">común</h1>
        <p class="lead">Cada proyecto es un universo diferente.</p>
        <div class="d-flex gap-3">
          <a href="#servicios" class="btn btn-cyan btn-lg">Explorar</a>
          <a href="/pages/quote.php" class="btn btn-outline-light btn-lg">Iniciar proyecto</a>
        </div>
      </div>
      <div class="col-lg-6 text-center" data-aos="fade-left">
        <img src="https://images.unsplash.com/photo-1446776877081-d282a0f896e2?q=80&w=900&auto=format&fit=crop" class="img-fluid rounded-4 shadow-lg" alt="Astronauta creativo" loading="lazy">
      </div>
    </div>
  </div>
</section>

<section class="section-light py-5">
  <div class="container" data-aos="fade-up">
    <div class="card glass-card p-4 p-md-5 mx-auto section-box">
      <h2 class="fw-bold text-center">¿Quiénes somos?</h2>
      <p class="text-center mb-0">Grafik Universo es un estudio creativo que desarrolla soluciones personalizadas combinando diseño, creatividad e innovación.</p>
    </div>
  </div>
</section>

<section class="py-5 bg-black text-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-4" data-aos="fade-up">Nuestro proceso</h2>
    <div class="row g-3">
      <?php foreach (["Exploramos tu idea", "Diseñamos tu universo", "Desarrollamos el proyecto", "Despegamos contigo"] as $index => $step): ?>
        <div class="col-6 col-lg-3" data-aos="zoom-in" data-aos-delay="<?= $index * 100 ?>">
          <div class="process-card"><span>✓</span><p><?= e($step) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="servicios" class="py-5 services-section">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold text-light mb-0">Servicios dinámicos</h2>
      <a href="/pages/quote.php" class="btn btn-warning">Solicitar cotización</a>
    </div>
    <div class="row g-4">
      <?php foreach ($services as $service): ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up">
          <article class="card service-card h-100">
            <img src="<?= e($service['imagen']) ?>" class="card-img-top" alt="<?= e($service['nombre']) ?>" loading="lazy">
            <div class="card-body d-flex flex-column">
              <small class="badge text-bg-dark mb-2"><?= e($service['tipo']) ?></small>
              <h3 class="h5"><?= e($service['nombre']) ?></h3>
              <p class="text-muted"><?= e($service['descripcion']) ?></p>
              <p class="fw-bold mt-auto">Desde $<?= number_format((float) $service['precio'], 2) ?></p>
              <a href="/pages/service.php?id=<?= (int) $service['id'] ?>" class="btn btn-outline-dark">Ver detalle</a>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
      <?php if (!$services): ?>
        <p class="text-light">No hay servicios cargados aún.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section id="proyectos" class="py-5 bg-dark text-light">
  <div class="container" data-aos="fade-up">
    <h2 class="fw-bold mb-3">Simulador / Calculadora</h2>
    <p>Calcula costos en tiempo real por metros, material y complejidad.</p>
    <a href="/pages/calculator.php" class="btn btn-cyan">Abrir calculadora</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
