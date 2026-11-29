<?php
declare(strict_types=1);

const TES_FORMATOS_ADJUNTO = [
    'jpg' => ['image/jpeg'],
    'png' => ['image/png'],
    'webp' => ['image/webp'],
    'gif' => ['image/gif'],
    'mp4' => ['video/mp4'],
    'webm' => ['video/webm'],
    'mov' => ['video/quicktime'],
    'avi' => ['video/x-msvideo', 'video/avi', 'video/msvideo'],
    'mkv' => ['video/x-matroska', 'video/matroska'],
];
const TES_FORMATOS_ADJUNTO_TEXTO = 'JPG, PNG, WebP, GIF, MP4, WebM, MOV, AVI y MKV';

function tes_extension_adjunto(string|false $mime): ?string
{
    foreach (TES_FORMATOS_ADJUNTO as $extension => $tipos) {
        if (in_array($mime, $tipos, true)) {
            return $extension;
        }
    }

    return null;
}

function tes_mime_adjunto_guardado(mixed $archivo): ?string
{
    if (!is_string($archivo) || !preg_match('/\A[a-f0-9]{32}\.([a-z0-9]+)\z/', $archivo, $partes)) {
        return null;
    }

    return TES_FORMATOS_ADJUNTO[$partes[1]][0] ?? null;
}

/** Entrega un archivo después de que el controlador comprueba el acceso. */
function tes_entregar_adjunto(string $archivo, string $mime, bool $descargar): never
{
    // La reproducción puede durar varios segundos. Libera la sesión para otras solicitudes.
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }

    $ruta = __DIR__ . '/../video/' . $archivo;
    if (!is_file($ruta) || !is_readable($ruta)) {
        no_encontrado('El archivo adjunto no está disponible.');
    }

    $tamano = filesize($ruta);
    if ($tamano === false || $tamano === 0) {
        no_encontrado('El archivo adjunto está vacío.');
    }

    $inicio = 0;
    $fin = $tamano - 1;
    $rango = $_SERVER['HTTP_RANGE'] ?? '';
    if ($rango !== '') {
        if (!is_string($rango) || !preg_match('/\\Abytes=(\\d*)-(\\d*)\\z/D', $rango, $m)
            || ($m[1] === '' && $m[2] === '')) {
            header("Content-Range: bytes */{$tamano}");
            http_response_code(416);
            exit;
        }

        if ($m[1] === '') {
            $longitud = (int) $m[2];
            $inicio = max(0, $tamano - $longitud);
        } else {
            $inicio = (int) $m[1];
            if ($m[2] !== '') {
                $fin = min($fin, (int) $m[2]);
            }
        }

        if ($inicio > $fin || $inicio >= $tamano || ($m[1] === '' && (int) $m[2] === 0)) {
            header("Content-Range: bytes */{$tamano}");
            http_response_code(416);
            exit;
        }
        http_response_code(206);
        header("Content-Range: bytes {$inicio}-{$fin}/{$tamano}");
    }

    $extension = pathinfo($archivo, PATHINFO_EXTENSION);
    $disposicion = $descargar ? 'attachment' : 'inline';
    header('Content-Type: ' . $mime);
    header('Content-Disposition: ' . $disposicion . '; filename="testimonio.' . $extension . '"');
    header('Content-Length: ' . ($fin - $inicio + 1));
    header('Accept-Ranges: bytes');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'HEAD') {
        exit;
    }

    $flujo = fopen($ruta, 'rb');
    if ($flujo === false) {
        exit;
    }
    fseek($flujo, $inicio);
    $restante = $fin - $inicio + 1;
    while ($restante > 0 && !feof($flujo) && !connection_aborted()) {
        $fragmento = fread($flujo, min(65536, $restante));
        if ($fragmento === false || $fragmento === '') {
            break;
        }
        echo $fragmento;
        $restante -= strlen($fragmento);
        flush();
    }
    fclose($flujo);
    exit;
}
