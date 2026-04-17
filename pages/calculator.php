<?php
$pageTitle = 'Calculadora | Grafik Universo';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="form-card p-4">
        <h1 class="h3 mb-3">Simulador de costos</h1>
        <form id="calc-form" class="row g-3">
          <div class="col-md-4">
            <label for="metros" class="form-label">Metros</label>
            <input type="number" step="0.1" min="0" value="1" class="form-control" id="metros">
          </div>
          <div class="col-md-4">
            <label for="material" class="form-label">Material</label>
            <select id="material" class="form-select">
              <option value="estandar">Estándar</option>
              <option value="premium">Premium</option>
              <option value="eco">Eco</option>
            </select>
          </div>
          <div class="col-md-4">
            <label for="complejidad" class="form-label">Complejidad</label>
            <select id="complejidad" class="form-select">
              <option value="baja">Baja</option>
              <option value="media">Media</option>
              <option value="alta">Alta</option>
            </select>
          </div>
        </form>
        <hr>
        <h2 class="h5">Estimado: <span id="calc-total" class="text-info"></span></h2>
        <p id="ia-recomendacion" class="small text-warning mb-0"></p>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
