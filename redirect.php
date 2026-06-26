<?php
require_once 'db.php';

if (isset($_GET['c'])) {
    $code = trim($_GET['c']);
    
    // Buscar la URL en la base de datos
    $stmt = $pdo->prepare("SELECT id, long_url FROM urls WHERE short_code = ? LIMIT 1");
    $stmt->execute([$code]);
    $url_data = $stmt->fetch();

    if ($url_data) {
        // Actualizar el contador de clicks en segundo plano
        $update_stmt = $pdo->prepare("UPDATE urls SET clicks = clicks + 1 WHERE id = ?");
        $update_stmt->execute([$url_data['id']]);

        // Redireccionar a la URL original de forma permanente (SEO friendly)
        header("Location: " . $url_data['long_url'], true, 301);
        exit;
    } else {
        // Si el alias no existe, mostrar un error 404 profesional
        header("HTTP/1.0 404 Not Found");
        ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Enlace no encontrado | SESCA.ME</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: #080c14;
            color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(239, 68, 68, 0.08) 0%, transparent 70%);
            top: -100px;
            right: -100px;
        }
        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.06) 0%, transparent 70%);
            bottom: -80px;
            left: -80px;
        }
        .wrapper {
            position: relative;
            z-index: 1;
            max-width: 440px;
            animation: fadeUp 0.5s ease-out;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .error-code {
            font-size: 6rem;
            font-weight: 800;
            letter-spacing: -0.04em;
            line-height: 1;
            background: linear-gradient(135deg, #ef4444, #f97316);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 16px;
        }
        .error-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .error-desc {
            font-size: 0.9375rem;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 32px;
        }
        .error-desc code {
            background: rgba(99, 102, 241, 0.12);
            color: #818cf8;
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 0.875rem;
        }
        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            font-family: inherit;
            font-size: 0.9375rem;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .btn-home:hover {
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.3);
            transform: translateY(-2px);
        }
        .btn-home svg { width: 18px; height: 18px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="error-code">404</div>
        <h1 class="error-title">Enlace no encontrado</h1>
        <p class="error-desc">
            El enlace <code>sesca.me/<?= htmlspecialchars($code) ?></code> no existe o fue eliminado.
        </p>
        <a href="login.php" class="btn-home">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            Ir al inicio
        </a>
    </div>
</body>
</html>
        <?php
        exit;
    }
} else {
    // Si entran directo a redirect.php sin parámetros
    header("Location: index.php");
    exit;
}
?>