<?php
declare(strict_types=1);

require_once __DIR__ . '/../../nucleo/comun.php';
require_once __DIR__ . '/includes/video.php';

// El archivo físico permanece protegido: únicamente se entrega con
// consentimiento expreso y si el testimonio fue aprobado.
if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    no_encontrado('Archivo adjunto no disponible.');
}

$consulta = bd()->prepare(
    "SELECT video_archivo FROM tes_testimonios
     WHERE id = ? AND estado = 'aprobado' AND video_publico = 1"
);
$consulta->execute([$id]);
$archivo = $consulta->fetchColumn();

$mime = tes_mime_adjunto_guardado($archivo);
if ($mime === null) {
    no_encontrado('Archivo adjunto no disponible.');
}

tes_entregar_adjunto($archivo, $mime, ($_GET['descargar'] ?? null) === '1');
