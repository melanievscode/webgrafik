<?php
$pageTitle = 'Editor básico';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container py-5 text-light">
  <h1 class="h3 mb-3">Editor básico de diseño</h1>
  <div class="form-card p-3">
    <input type="file" id="imgInput" class="form-control mb-3" accept="image/*">
    <label>Tamaño <input type="range" id="sizeRange" min="50" max="500" value="200"></label>
    <canvas id="designCanvas" width="700" height="400" class="w-100 bg-white rounded mt-3"></canvas>
  </div>
</section>
<script>
(() => {
const input = document.getElementById('imgInput');
const canvas = document.getElementById('designCanvas');
const ctx = canvas.getContext('2d');
const size = document.getElementById('sizeRange');
let img = null, posX = 50, posY = 50;
const draw = () => { ctx.clearRect(0,0,canvas.width,canvas.height); if (img) ctx.drawImage(img, posX, posY, Number(size.value), Number(size.value)); };
input.addEventListener('change', e => { const f = e.target.files[0]; if (!f) return; img = new Image(); img.onload = draw; img.src = URL.createObjectURL(f); });
size.addEventListener('input', draw);
canvas.addEventListener('click', e => { const r = canvas.getBoundingClientRect(); posX = e.clientX - r.left; posY = e.clientY - r.top; draw(); });
})();
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
