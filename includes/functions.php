<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function sanitize_input(?string $value): string
{
    return trim((string) filter_var($value ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function is_admin(): bool
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_auth(): void
{
    if (!is_logged_in()) {
        header('Location: /pages/login.php');
        exit;
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        http_response_code(403);
        exit('Acceso denegado.');
    }
}

function fetch_services(): array
{
    $stmt = db()->query('SELECT * FROM servicios ORDER BY id DESC');
    return $stmt->fetchAll();
}

function fetch_service(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM servicios WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $service = $stmt->fetch();
    return $service ?: null;
}

function calculate_sublimation_price(float $basePrice, float $meters): float
{
    return max(0, $basePrice * $meters);
}

function pedido_progress(string $estado): int
{
    $map = [
        'recibido' => 20,
        'diseño' => 40,
        'producción' => 65,
        'impresión' => 85,
        'finalizado' => 100,
        'pendiente' => 15,
        'en proceso' => 60,
        'terminado' => 100,
    ];
    return $map[$estado] ?? 0;
}

function ai_recommendation(string $tipo, int $cantidad, float $metros, string $complejidad): string
{
    if ($tipo === 'sublimación' && $metros > 10) {
        return 'Recomendación IA: usa vinil premium para mayor durabilidad en tirajes grandes.';
    }
    if ($complejidad === 'alta') {
        return 'Recomendación IA: considera una prueba de color previa para diseños complejos.';
    }
    if ($cantidad >= 100) {
        return 'Recomendación IA: volumen alto detectado, podemos optimizar costos por lote.';
    }
    return 'Recomendación IA: para iniciar, el material estándar balancea costo y calidad.';
}
