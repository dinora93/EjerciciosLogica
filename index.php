<?php
/* -------------------- Funciones -------------------- */
function generarFibonacci(int $n): array
{
    $n = max(0, $n);
    $serie = [];
    $a = 0;
    $b = 1;
    for ($i = 0; $i < $n; $i++) {
        $serie[] = $a;
        $siguiente = $a + $b;
        $a = $b;
        $b = $siguiente;
    }
    return $serie;
}

function esPrimo(int $numero): bool
{
    if ($numero <= 1)
        return false;
    if ($numero === 2)
        return true;
    if ($numero % 2 === 0)
        return false;
    $lim = (int) floor(sqrt($numero));
    for ($i = 3; $i <= $lim; $i += 2) {
        if ($numero % $i === 0)
            return false;
    }
    return true;
}

function esPalindromo(string $texto): bool
{
    // Normaliza: minúsculas, quita espacios y signos no alfanuméricos.
    $normal = mb_strtolower($texto, 'UTF-8');
    $normal = preg_replace('/[^a-záéíóúüñ0-9]/iu', '', $normal);
    $invert = mb_strrev($normal);
    return $normal === $invert;
}

/* mb_strrev: helper seguro para UTF-8 */
function mb_strrev(string $str): string
{
    $r = '';
    for ($i = mb_strlen($str, 'UTF-8') - 1; $i >= 0; $i--) {
        $r .= mb_substr($str, $i, 1, 'UTF-8');
    }
    return $r;
}

/* --------------- Manejo de formularios --------------- */
$resultados = [
    'fibonacci' => null,
    'primo' => null,
    'palindromo' => null,
    'errores' => [],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'fibonacci') {
        $n = (int) ($_POST['n'] ?? 0);
        if ($n < 0 || $n > 1000) {
            $resultados['errores'][] = 'El número de términos debe estar entre 0 y 1000.';
        } else {
            $resultados['fibonacci'] = generarFibonacci($n);
        }
    }

    if ($accion === 'primo') {
        // Acepta negativos, pero no son primos.
        $num = (int) ($_POST['numero'] ?? 0);
        $resultados['primo'] = [
            'numero' => $num,
            'es' => esPrimo($num),
        ];
    }

    if ($accion === 'palindromo') {
        $texto = (string) ($_POST['texto'] ?? '');
        if ($texto === '') {
            $resultados['errores'][] = 'Ingresa una palabra o frase para verificar palíndromo.';
        } else {
            $resultados['palindromo'] = [
                'texto' => $texto,
                'es' => esPalindromo($texto),
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <title>Ejercicios de Lógica en PHP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <header>
        <h1>Actividad – Estructuras de Control y Funciones en PHP</h1>
    </header>
    <main>
        <?php if (!empty($resultados['errores'])): ?>
            <div class="errores">
                <strong>Revisa estos detalles:</strong>
                <ul>
                    <?php foreach ($resultados['errores'] as $e): ?>
                        <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="grid">
            <!-- Fibonacci -->
            <section class="card">
                <h2>1) Serie Fibonacci</h2>
                <p class="muted">Genera los primeros <em>n</em> términos.</p>
                <form method="post">
                    <input type="hidden" name="accion" value="fibonacci">
                    <label for="n">¿Cuántos términos quieres? (0–1000)</label>
                    <input type="number" id="n" name="n" min="0" max="1000"
                        value="<?= isset($_POST['n']) ? (int) $_POST['n'] : 10 ?>">
                    <button type="submit">Generar</button>
                </form>
                <?php if (is_array($resultados['fibonacci'])): ?>
                    <div class="resultado" style="margin-top:10px;">
                        <?= htmlspecialchars(implode(', ', $resultados['fibonacci']), ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Primos -->
            <section class="card">
                <h2>2) Número Primo</h2>
                <p class="muted">Comprueba si un número es primo.</p>
                <form method="post">
                    <input type="hidden" name="accion" value="primo">
                    <label for="numero">Número a verificar</label>
                    <input type="number" id="numero" name="numero"
                        value="<?= isset($_POST['numero']) ? (int) $_POST['numero'] : 7 ?>">
                    <button type="submit">Verificar</button>
                </form>
                <?php if (is_array($resultados['primo'])): ?>
                    <div class="resultado" style="margin-top:10px;">
                        <?php
                        $pp = $resultados['primo'];
                        echo htmlspecialchars($pp['numero'] . ' ' . ($pp['es'] ? 'es primo' : 'no es primo'), ENT_QUOTES, 'UTF-8');
                        ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Palíndromos -->
            <section class="card">
                <h2>3) Palíndromos</h2>
                <p class="muted">Indica si una palabra o frase se lee igual al derecho y al revés.</p>
                <form method="post">
                    <input type="hidden" name="accion" value="palindromo">
                    <label for="texto">Texto</label>
                    <input type="text" id="texto" name="texto" placeholder="Anita lava la tina"
                        value="<?= isset($_POST['texto']) ? htmlspecialchars($_POST['texto'], ENT_QUOTES, 'UTF-8') : '' ?>">
                    <button type="submit">Comprobar</button>
                </form>
                <?php if (is_array($resultados['palindromo'])): ?>
                    <div class="resultado" style="margin-top:10px;">
                        <?php
                        $pal = $resultados['palindromo'];
                        echo htmlspecialchars(
                            '“' . $pal['texto'] . '” ' . ($pal['es'] ? 'SÍ es palíndromo' : 'NO es palíndromo'),
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>


    </main>
    <footer>
        ©Dinora Sánchez — Bootcamp FullStack
    </footer>
</body>

</html>