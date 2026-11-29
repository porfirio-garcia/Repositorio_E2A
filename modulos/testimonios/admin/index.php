<?php
require_once __DIR__ . '/../../../nucleo/comun.php';
requerir_rol('coordinacion');

$estados = [
    'pendiente' => 'Enviado',
    'en_revision' => 'En revisión',
    'aprobado' => 'Publicado',
    'rechazado' => 'Rechazado',
];
$filtro = $_GET['estado'] ?? '';
if (!is_string($filtro) || !isset($estados[$filtro])) {
    $filtro = '';
}

$conexion = bd();
$porPagina = 30;
$conteo = $conexion->prepare("SELECT COUNT(*) FROM tes_testimonios WHERE (? = '' OR estado = ?)");
$conteo->execute([$filtro, $filtro]);
$total = (int) $conteo->fetchColumn();
$conteo->closeCursor();
$paginas = max(1, (int) ceil($total / $porPagina));
$paginaSolicitada = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
$pagina = min($paginaSolicitada, $paginas);
$offset = ($pagina - 1) * $porPagina;

$consulta = $conexion->prepare(
    "SELECT t.id, t.nombre, t.estado, c.nombre AS carrera
     FROM tes_testimonios AS t
     LEFT JOIN carreras AS c ON c.id = t.carrera_id
     WHERE (? = '' OR t.estado = ?)
     ORDER BY t.creado_en DESC, t.id DESC
     LIMIT ? OFFSET ?"
);
$consulta->bindValue(1, $filtro);
$consulta->bindValue(2, $filtro);
$consulta->bindValue(3, $porPagina, PDO::PARAM_INT);
$consulta->bindValue(4, $offset, PDO::PARAM_INT);
$consulta->execute();
$testimonios = $consulta->fetchAll();
$parametros = $filtro === '' ? [] : ['estado' => $filtro];

cabecera('Panel de Moderación', '', '../css/admin.css?v=' . filemtime(__DIR__ . '/../css/admin.css'));
?>

<section class="contenedor seccion">
    <p><a class="boton boton--secundario boton--pequeno" href="../index.php"><span aria-hidden="true">←</span> Ver testimonios públicos</a></p>
    <h1>Bandeja de Moderación TES</h1>
    <?php pintar_mensajes(); ?>
    <p><a class="boton boton--secundario" href="etiquetas.php">Administrar etiquetas</a></p>
    <form class="tes-filtro" method="GET" action="index.php">
        <label class="campo__etiqueta" for="estado">Filtrar por estado</label>
        <select class="campo__control" id="estado" name="estado">
            <option value="">Todos</option>
            <?php foreach ($estados as $valor => $etiqueta): ?>
                <option value="<?= e($valor) ?>" <?= $filtro === $valor ? 'selected' : '' ?>>
                    <?= e($etiqueta) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="boton boton--secundario" type="submit">Filtrar</button>
    </form>

    <?php if (!$testimonios): ?>
        <p>No hay testimonios para mostrar.</p>
    <?php else: ?>
        <div class="tabla-envoltura">
            <table class="tabla tes-tabla" role="table" aria-label="Testimonios">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Nombre</th>
                        <th scope="col" role="columnheader">Carrera</th>
                        <th scope="col" role="columnheader">Estado</th>
                        <th scope="col" role="columnheader">Acciones</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    <?php foreach ($testimonios as $t): ?>
                        <tr role="row">
                            <td role="cell"><span class="tes-etiqueta" aria-hidden="true">Nombre</span><?= e($t['nombre']) ?></td>
                            <td role="cell"><span class="tes-etiqueta" aria-hidden="true">Carrera</span><?= e($t['carrera'] ?? 'No especificada') ?></td>
                            <td role="cell">
                                <span class="tes-etiqueta" aria-hidden="true">Estado</span>
                                <span class="insignia"><?= e($estados[$t['estado']] ?? $t['estado']) ?></span>
                            </td>
                            <td role="cell" class="tes-acciones">
                                <?php $idTestimonio = (int) $t['id']; ?>
                                <span class="tes-etiqueta" aria-hidden="true">Acciones</span>
                                <div class="tes-acciones__botones">
                                    <?php if ($t['estado'] === 'pendiente'): ?>
                                        <form method="POST" action="actualizar_estado.php">
                                            <?= campo_token() ?>
                                            <input type="hidden" name="id" value="<?= $idTestimonio ?>">
                                            <button class="boton boton--primario boton--pequeno"
                                                    type="submit" name="accion" value="revisar">Iniciar revisión</button>
                                        </form>
                                    <?php else: ?>
                                        <a class="boton boton--secundario boton--pequeno" href="revision.php?id=<?= $idTestimonio ?>">
                                            <?= $t['estado'] === 'en_revision' ? 'Continuar revisión' : 'Ver testimonio' ?>
                                        </a>
                                    <?php endif; ?>
                                    <form method="POST" action="eliminar_testimonio.php" class="form-eliminar">
                                        <?= campo_token() ?>
                                        <input type="hidden" name="id" value="<?= $idTestimonio ?>">
                                        <button class="boton boton--peligro tes-acciones__icono" type="submit"
                                                aria-label="Eliminar" title="Eliminar">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5m4-5v5"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <nav aria-label="Páginas de moderación">
            <ul class="paginacion">
                <?php for ($numero = 1; $numero <= $paginas; $numero++): ?>
                    <li>
                        <?php if ($numero === $pagina): ?>
                            <span aria-current="page"><?= $numero ?></span>
                        <?php else: ?>
                            <a href="?<?= e(http_build_query($parametros + ['pagina' => $numero])) ?>"><?= $numero ?></a>
                        <?php endif; ?>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</section>

<script src="../assets/js/tes.js" defer></script>
<?php pie();
