<?php
// ══════════════════════════════════════════════
//  SOPA DE LETRAS BÍBLICA — Lógica PHP
// ══════════════════════════════════════════════

// Categorías de palabras bíblicas
$categorias = [
    'personajes' => [
        'palabras' => ['MOISES','DAVID','JESUS','PABLO','PEDRO','MARIA','ABRAHAM','NOEH','DANIEL','EZEQUIEL','JOSUE','RUTH','ESTER','SALOMON','ELIAS','ISAIAS','JEREMIAS','LUCAS','MARCOS','JUAN','MATEO','TOMAS','FELIPE','ANDRES','SARA','REBECA','RAQUEL','DEBORA','ANA'],
        'icono' => '✦',
        'color' => 'personajes'
    ],
    'libros' => [
        'palabras' => ['GENESIS','EXODO','SALMOS','PROVERBIOS','LUCAS','MARCOS','MATEO','JUAN','HECHOS','ROMANOS','GALATAS','EFESIOS','COLOSENSES','APOCALIPSIS','DANIEL','ISAIAS','EZEQUIEL','JOB','RUTH','ESTER'],
        'icono' => '✦',
        'color' => 'libros'
    ],
    'lugares' => [
        'palabras' => ['BELEN','NAZARET','JERUSALEN','JERICO','EGIPTO','SINAI','GALILEA','JORDAN','EDEN','BABEL','CANAAN','NINIVE','SODOMA','DAMASCO','EFESO','CORINTO','ROMA','ATENAS','BABILONIA','SAMARIA'],
        'icono' => '✦',
        'color' => 'lugares'
    ]
];

// ── Parámetros de sesión / solicitud ──────────────
session_start();

$categoria_actual = $_GET['cat'] ?? 'personajes';
if (!array_key_exists($categoria_actual, $categorias)) $categoria_actual = 'personajes';

$tamaño     = 15;   // grilla 15×15
$num_palabras = 8;  // palabras por partida

// Generar nueva partida o recuperar la existente
if (!isset($_SESSION['sopa']) || isset($_GET['nueva']) || ($_SESSION['cat'] ?? '') !== $categoria_actual) {
    $lista = $categorias[$categoria_actual]['palabras'];
    shuffle($lista);
    $palabras_elegidas = array_slice($lista, 0, $num_palabras);
    $resultado = generarSopa($tamaño, $palabras_elegidas);
    $_SESSION['sopa']      = $resultado['grid'];
    $_SESSION['soluciones']= $resultado['soluciones'];
    $_SESSION['palabras']  = $palabras_elegidas;
    $_SESSION['cat']       = $categoria_actual;
}

$grid      = $_SESSION['sopa'];
$soluciones= $_SESSION['soluciones'];
$palabras  = $_SESSION['palabras'];

// ── Verificar palabra encontrada (AJAX) ──────────
if (isset($_POST['celdas'])) {
    header('Content-Type: application/json');
    $celdas = json_decode($_POST['celdas'], true);

    // Extraer letras seleccionadas
    $letras = '';
    foreach ($celdas as $celda) {
        $r = (int)$celda['r'];
        $c = (int)$celda['c'];
        if ($r >= 0 && $r < $tamaño && $c >= 0 && $c < $tamaño) {
            $letras .= $grid[$r][$c];
        }
    }
    $letras_rev = strrev($letras);

    $encontrada = null;
    foreach ($soluciones as $sol) {
        if ($sol['palabra'] === $letras || $sol['palabra'] === $letras_rev) {
            $encontrada = $sol;
            break;
        }
    }
    echo json_encode(['encontrada' => $encontrada, 'letras' => $letras]);
    exit;
}

// ══════════════════════════════════════════════
//  FUNCIONES DE GENERACIÓN DE SOPA
// ══════════════════════════════════════════════

function generarSopa(int $size, array $palabras): array {
    $grid = [];
    for ($r = 0; $r < $size; $r++) {
        $grid[$r] = array_fill(0, $size, '');
    }

    $direcciones = [
        [0, 1],   // →
        [1, 0],   // ↓
        [1, 1],   // ↘
        [0, -1],  // ←
        [-1, 0],  // ↑
        [-1, -1], // ↖
        [1, -1],  // ↙
        [-1, 1],  // ↗
    ];

    $soluciones = [];

    foreach ($palabras as $palabra) {
        $palabra = strtoupper(trim($palabra));
        $colocada = false;
        $intentos = 0;

        while (!$colocada && $intentos < 200) {
            $intentos++;
            $dir = $direcciones[array_rand($direcciones)];
            $dr  = $dir[0];
            $dc  = $dir[1];
            $len = strlen($palabra);

            // Punto de inicio aleatorio válido
            $r0 = rand(0, $size - 1);
            $c0 = rand(0, $size - 1);

            $rEnd = $r0 + $dr * ($len - 1);
            $cEnd = $c0 + $dc * ($len - 1);

            if ($rEnd < 0 || $rEnd >= $size || $cEnd < 0 || $cEnd >= $size) continue;

            // Verificar superposición
            $valido = true;
            for ($i = 0; $i < $len; $i++) {
                $ri = $r0 + $dr * $i;
                $ci = $c0 + $dc * $i;
                $celda = $grid[$ri][$ci];
                if ($celda !== '' && $celda !== $palabra[$i]) {
                    $valido = false;
                    break;
                }
            }

            if ($valido) {
                $celdas = [];
                for ($i = 0; $i < $len; $i++) {
                    $ri = $r0 + $dr * $i;
                    $ci = $c0 + $dc * $i;
                    $grid[$ri][$ci] = $palabra[$i];
                    $celdas[] = ['r' => $ri, 'c' => $ci];
                }
                $soluciones[] = ['palabra' => $palabra, 'celdas' => $celdas];
                $colocada = true;
            }
        }
    }

    // Rellenar celdas vacías con letras aleatorias
    $letras = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    for ($r = 0; $r < $size; $r++) {
        for ($c = 0; $c < $size; $c++) {
            if ($grid[$r][$c] === '') {
                $grid[$r][$c] = $letras[rand(0, 25)];
            }
        }
    }

    return ['grid' => $grid, 'soluciones' => $soluciones];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sopa de Letras Bíblica</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;900&family=Crimson+Pro:ital,wght@0,300;0,400;0,600;1,300;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="pergamino-bg"></div>

<div class="contenedor">

  <!-- CABECERA -->
  <header class="cabecera">
    <div class="corona-ornament">✦ ✦ ✦</div>
    <h1>Sopa de Letras</h1>
    <p class="subtitulo">Las Sagradas Escrituras</p>
  </header>

  <!-- CATEGORÍAS -->
  <nav class="categorias">
    <?php foreach ($categorias as $key => $cat): ?>
    <a href="?cat=<?= $key ?>"
       class="btn-cat <?= $key === $categoria_actual ? 'activa' : '' ?>">
      <?= ucfirst($key) ?>
    </a>
    <?php endforeach; ?>
    <a href="?cat=<?= $categoria_actual ?>&nueva=1" class="btn-nueva">
      Nueva partida
    </a>
  </nav>

  <!-- ÁREA PRINCIPAL -->
  <main class="area-juego">

    <!-- GRILLA -->
    <section class="grilla-wrap">
      <div class="grilla" id="grilla"
           data-size="<?= $tamaño ?>"
           data-cat="<?= $categoria_actual ?>">
        <?php foreach ($grid as $ri => $fila): ?>
          <?php foreach ($fila as $ci => $letra): ?>
            <div class="celda"
                 data-r="<?= $ri ?>"
                 data-c="<?= $ci ?>">
              <?= htmlspecialchars($letra) ?>
            </div>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </div>
      <div class="instruccion">Haz clic y arrastra para seleccionar una palabra</div>
    </section>

    <!-- PANEL DE PALABRAS -->
    <aside class="panel">
      <h2 class="panel-titulo">Encuentra estas palabras</h2>
      <ul class="lista-palabras" id="lista">
        <?php foreach ($palabras as $p): ?>
          <li class="palabra-item" data-palabra="<?= $p ?>">
            <span class="check">✓</span>
            <?= htmlspecialchars($p) ?>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="marcador">
        <div class="marcador-num" id="marcador">0</div>
        <div class="marcador-label">de <?= $num_palabras ?> encontradas</div>
      </div>

      <div class="mensaje" id="mensaje"></div>

      <div id="victoria" class="victoria hidden">
        <div class="victoria-icon">✦</div>
        <h3>¡Completado!</h3>
        <p>Encontraste todas las palabras</p>
        <a href="?cat=<?= $categoria_actual ?>&nueva=1" class="btn-nueva-grande">
          Jugar de nuevo
        </a>
      </div>
    </aside>

  </main>
</div>

<!-- Datos de soluciones para resaltado automático (ocultos al usuario) -->
<script>
const SOLUCIONES = <?= json_encode($soluciones) ?>;
const TAMAÑO = <?= $tamaño ?>;
</script>
<script src="juego.js"></script>
</body>
</html>
