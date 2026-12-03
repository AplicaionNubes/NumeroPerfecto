<?php
function esPrimo($n) {
    if ($n < 2) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

function obtenerNumerosPerfectos($cantidad) {
    $perfectos = [];
    $p = 2;

    while (count($perfectos) < $cantidad) {
        $mersenne = pow(2, $p) - 1;
        if (esPrimo($mersenne)) {
            $numeroPerfecto = pow(2, $p - 1) * $mersenne;
            $perfectos[] = [
                'p' => $p,
                'numero' => $numeroPerfecto
            ];
        }
        $p++;
    }
    return $perfectos;
}

$listaPerfectos = obtenerNumerosPerfectos(5);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Los 5 Primeros Números Perfectos</title>
    <style>
        body { font-family: system-ui, sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #f4f4f9; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 420px; }
        h2 { text-align: center; margin-top: 0; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #0070f3; color: white; }
        tr:hover { background-color: #f1f5f9; }
        .num { font-weight: bold; color: #137333; font-size: 1.1rem; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Los 5 Primeros Números Perfectos</h2>
        <p style="font-size: 0.9rem; color: #555; text-align: center;">
            Calculados en tiempo real mediante la fórmula de Euclides-Euler: <strong>2<sup>p-1</sup> × (2<sup>p</sup> - 1)</strong>
        </p>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Exponente (p)</th>
                    <th>Número Perfecto</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listaPerfectos as $index => $item): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td>p = <?= $item['p'] ?></td>
                    <td class="num"><?= number_format($item['numero'], 0, '', ',') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>









































