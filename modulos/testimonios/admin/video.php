<?php
require_once __DIR__ . '/../../../nucleo/comun.php';
requerir_rol('coordinacion');
require_once __DIR__ . '/../includes/video.php';

if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$id = $_GET['id'] ?? '';
$id = is_string($id) ? entero($id) : null;
if ($id === null) {
    no_encontrado();
}

$consulta = bd()->prepare('SELECT video_archivo FROM tes_testimonios WHERE id = ?');
$consulta->execute([$id]);
$archivo = $consulta->fetchColumn();

$mime = tes_mime_adjunto_guardado($archivo);
if ($mime === null) {
    no_encontrado('Este testimonio no tiene un archivo adjunto disponible.');
}

tes_entregar_adjunto($archivo, $mime, ($_GET['reproducir'] ?? null) !== '1');
