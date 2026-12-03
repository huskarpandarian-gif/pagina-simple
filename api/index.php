<?php
declare(strict_types=1);

$page = $_GET['pagina'] ?? 'inicio';

$pages = [
    'inicio' => __DIR__ . '/secciones/inicio.php',
    'nosotros' => __DIR__ . '/secciones/nosotros.php',
];

if (!array_key_exists($page, $pages)) {
    http_response_code(404);
    $pageTitle = 'Página no encontrada';
    $contentFile = __DIR__ . '/secciones/no-encontrada.php';
} else {
    $pageTitle = $page === 'nosotros' ? 'Nosotros' : 'Inicio';
    $contentFile = $pages[$page];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Una página web sencilla creada con PHP.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Mi página</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #1f2937;
            background: #f3f4f6;
        }
        header {
            padding: 22px 8%;
            color: white;
            background: #1d4ed8;
        }
        header h1 { margin: 0 0 12px; font-size: 24px; }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 18px;
        }
        main {
            width: min(900px, 90%);
            margin: 48px auto;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }
        .button {
            display: inline-block;
            margin-top: 12px;
            padding: 12px 18px;
            color: white;
            background: #1d4ed8;
            border-radius: 7px;
            text-decoration: none;
        }
        footer {
            padding: 22px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <h1>Mi página web</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="index.php?pagina=nosotros">Nosotros</a>
        </nav>
    </header>

    <main>
        <?php require $contentFile; ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Mi página web. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
