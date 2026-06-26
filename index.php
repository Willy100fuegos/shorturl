<?php
require_once 'db.php';

// Auth Guard
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$msg = '';
$msgType = '';

// Lógica para acortar URL
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['long_url'])) {
    $long_url = filter_var($_POST['long_url'], FILTER_SANITIZE_URL);
    $alias = trim($_POST['alias'] ?? '');

    if (filter_var($long_url, FILTER_VALIDATE_URL)) {
        // Si no hay alias, generar uno random (4 caracteres)
        if (empty($alias)) {
            $alias = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 4);
        } else {
            // Sanitizar alias custom (solo alfanumérico y guiones)
            $alias = preg_replace('/[^a-zA-Z0-9_-]/', '', $alias);
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO urls (long_url, short_code) VALUES (?, ?)");
            $stmt->execute([$long_url, $alias]);
            $msg = "URL acortada con éxito: sesca.me/" . $alias;
            $msgType = "success";
        } catch (PDOException $e) {
            // Error 23000 es duplicado (alias ya existe)
            if ($e->getCode() == 23000) {
                $msg = "Error: El alias '$alias' ya está en uso.";
                $msgType = "error";
            } else {
                $msg = "Error interno al guardar la URL.";
                $msgType = "error";
            }
        }
    } else {
        $msg = "Por favor ingresa una URL válida (incluye http:// o https://).";
        $msgType = "error";
    }
}

// Configuración de Paginación y Búsqueda
$limit = 30;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$search = $_GET['q'] ?? '';

// Construir Query
$queryBase = "FROM urls";
$params = [];
if (!empty($search)) {
    $queryBase .= " WHERE long_url LIKE ? OR short_code LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Contar totales para paginación
$stmtCount = $pdo->prepare("SELECT COUNT(*) " . $queryBase);
$stmtCount->execute($params);
$totalRows = $stmtCount->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Obtener datos
$stmtData = $pdo->prepare("SELECT * $queryBase ORDER BY id DESC LIMIT $limit OFFSET $offset");
$stmtData->execute($params);
$urls = $stmtData->fetchAll();

// Stats rápidos
$stmtTotalLinks = $pdo->query("SELECT COUNT(*) FROM urls");
$totalLinks = $stmtTotalLinks->fetchColumn();

$stmtTotalClicks = $pdo->query("SELECT COALESCE(SUM(clicks), 0) FROM urls");
$totalClicks = $stmtTotalClicks->fetchColumn();

$stmtToday = $pdo->query("SELECT COUNT(*) FROM urls WHERE DATE(created_at) = CURDATE()");
$todayLinks = $stmtToday->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — SESCA.ME</title>
    <meta name="description" content="Panel de administración del acortador de URLs SESCA.ME">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-body: #080c14;
            --bg-surface: rgba(15, 23, 42, 0.55);
            --bg-surface-hover: rgba(15, 23, 42, 0.75);
            --bg-input: rgba(15, 23, 42, 0.6);
            --border-subtle: rgba(99, 138, 255, 0.1);
            --border-input: rgba(99, 138, 255, 0.18);
            --border-focus: rgba(99, 102, 241, 0.5);
            --accent: #6366f1;
            --accent-hover: #818cf8;
            --accent-glow: rgba(99, 102, 241, 0.3);
            --cyan: #06b6d4;
            --cyan-glow: rgba(6, 182, 212, 0.25);
            --green: #10b981;
            --green-glow: rgba(16, 185, 129, 0.2);
            --amber: #f59e0b;
            --amber-glow: rgba(245, 158, 11, 0.2);
            --red: #ef4444;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --text-dim: #475569;
            --success-bg: rgba(16, 185, 129, 0.12);
            --success-border: rgba(16, 185, 129, 0.35);
            --success-text: #6ee7b7;
            --error-bg: rgba(239, 68, 68, 0.12);
            --error-border: rgba(239, 68, 68, 0.35);
            --error-text: #fca5a5;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-body);
            color: var(--text-primary);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Background effects */
        .bg-effects {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .bg-effects::before {
            content: '';
            position: absolute;
            width: 700px;
            height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.08) 0%, transparent 70%);
            top: -200px;
            right: -150px;
            animation: drift1 20s ease-in-out infinite;
        }
        .bg-effects::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.06) 0%, transparent 70%);
            bottom: -100px;
            left: -100px;
            animation: drift2 25s ease-in-out infinite;
        }
        @keyframes drift1 {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-40px, 60px); }
        }
        @keyframes drift2 {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(60px, -50px); }
        }

        /* Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(8, 12, 20, 0.8);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-subtle);
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .nav-logo {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--accent), var(--cyan));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px var(--accent-glow);
        }
        .nav-logo svg { width: 18px; height: 18px; color: white; }
        .nav-title {
            font-size: 1.125rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .nav-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8125rem;
            color: var(--text-muted);
        }
        .nav-status .dot {
            width: 8px;
            height: 8px;
            background: var(--green);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--green-glow);
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #fca5a5;
            font-family: inherit;
            font-size: 0.8125rem;
            font-weight: 500;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.4);
            transform: translateY(-1px);
        }
        .btn-logout svg { width: 14px; height: 14px; }

        /* Main container */
        .main-container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 24px 60px;
        }

        /* Alert messages */
        .alert {
            padding: 14px 20px;
            border-radius: 14px;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.35s ease-out;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert svg { width: 18px; height: 18px; flex-shrink: 0; }
        .alert-success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }
        .alert-error {
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            color: var(--error-text);
        }

        /* Stats cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }
        @media (max-width: 640px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
        .stat-card {
            background: var(--bg-surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.25s ease;
        }
        .stat-card:hover {
            background: var(--bg-surface-hover);
            border-color: rgba(99, 138, 255, 0.2);
            transform: translateY(-2px);
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .stat-icon svg { width: 22px; height: 22px; }
        .stat-icon.purple {
            background: rgba(99, 102, 241, 0.15);
            color: var(--accent-hover);
        }
        .stat-icon.cyan {
            background: rgba(6, 182, 212, 0.15);
            color: var(--cyan);
        }
        .stat-icon.amber {
            background: rgba(245, 158, 11, 0.15);
            color: var(--amber);
        }
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1;
        }
        .stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 500;
        }

        /* Shortener card */
        .card {
            background: var(--bg-surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .card-title {
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-title svg { width: 20px; height: 20px; color: var(--accent-hover); }
        .card-body { padding: 24px; }

        /* Shortener form */
        .shortener-form {
            display: flex;
            gap: 16px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .form-group {
            flex: 1;
            min-width: 200px;
        }
        .form-group.alias {
            flex: 0 1 280px;
        }
        .form-label {
            display: block;
            font-size: 0.6875rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 8px;
        }
        .form-input {
            width: 100%;
            padding: 11px 14px;
            background: var(--bg-input);
            border: 1px solid var(--border-input);
            border-radius: 10px;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            outline: none;
        }
        .form-input::placeholder { color: var(--text-dim); }
        .form-input:focus {
            border-color: var(--border-focus);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        .input-prepend {
            display: flex;
            align-items: stretch;
        }
        .input-prefix {
            display: flex;
            align-items: center;
            padding: 0 12px;
            background: rgba(99, 102, 241, 0.08);
            border: 1px solid var(--border-input);
            border-right: none;
            border-radius: 10px 0 0 10px;
            font-size: 0.8125rem;
            color: var(--accent-hover);
            font-weight: 500;
            white-space: nowrap;
        }
        .input-prepend .form-input {
            border-radius: 0 10px 10px 0;
        }
        .btn-shorten {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 28px;
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            color: white;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.25s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .btn-shorten:hover {
            box-shadow: 0 8px 24px var(--accent-glow);
            transform: translateY(-1px);
        }
        .btn-shorten:active { transform: translateY(0); }
        .btn-shorten svg { width: 16px; height: 16px; }
        .form-hint {
            font-size: 0.75rem;
            color: var(--text-dim);
            margin-top: 12px;
        }

        /* Search */
        .search-form {
            display: flex;
            width: 100%;
            max-width: 320px;
        }
        .search-input {
            width: 100%;
            padding: 9px 14px;
            background: var(--bg-input);
            border: 1px solid var(--border-input);
            border-radius: 10px 0 0 10px;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.8125rem;
            outline: none;
            transition: all 0.2s ease;
        }
        .search-input::placeholder { color: var(--text-dim); }
        .search-input:focus {
            border-color: var(--border-focus);
            box-shadow: 0 0 0 2px var(--accent-glow);
        }
        .btn-search {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            background: rgba(99, 102, 241, 0.12);
            border: 1px solid var(--border-input);
            border-left: none;
            border-radius: 0 10px 10px 0;
            color: var(--accent-hover);
            font-family: inherit;
            font-size: 0.8125rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-search:hover {
            background: rgba(99, 102, 241, 0.2);
        }
        .btn-search svg { width: 14px; height: 14px; }

        /* Table */
        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead th {
            padding: 12px 20px;
            font-size: 0.6875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-subtle);
            text-align: left;
            white-space: nowrap;
        }
        thead th.center { text-align: center; }
        tbody tr {
            border-bottom: 1px solid rgba(99, 138, 255, 0.05);
            transition: background 0.15s ease;
        }
        tbody tr:hover {
            background: rgba(99, 102, 241, 0.04);
        }
        tbody tr:last-child { border-bottom: none; }
        tbody td {
            padding: 14px 20px;
            font-size: 0.8125rem;
            vertical-align: middle;
        }
        .link-cell {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .link-text {
            color: var(--accent-hover);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }
        .link-text:hover {
            color: #a5b4fc;
        }
        .btn-copy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background: transparent;
            border: 1px solid var(--border-input);
            border-radius: 7px;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .btn-copy:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: var(--accent);
            color: var(--accent-hover);
        }
        .btn-copy.copied {
            background: var(--green-glow);
            border-color: var(--green);
            color: var(--green);
        }
        .btn-copy svg { width: 14px; height: 14px; }
        .url-dest {
            color: var(--text-secondary);
            max-width: 360px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: block;
        }
        .click-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
        }
        .click-badge.high {
            background: rgba(99, 102, 241, 0.15);
            color: var(--accent-hover);
        }
        .click-badge.medium {
            background: rgba(6, 182, 212, 0.12);
            color: var(--cyan);
        }
        .click-badge.low {
            background: rgba(100, 116, 139, 0.15);
            color: var(--text-secondary);
        }
        .date-cell {
            color: var(--text-muted);
            font-size: 0.75rem;
            white-space: nowrap;
        }
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--text-muted);
        }
        .empty-state svg {
            width: 40px;
            height: 40px;
            margin: 0 auto 12px;
            opacity: 0.4;
        }

        /* Pagination */
        .pagination {
            padding: 16px 20px;
            border-top: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: 9px;
            font-size: 0.8125rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }
        .page-link.inactive {
            color: var(--text-secondary);
            background: transparent;
            border-color: var(--border-subtle);
        }
        .page-link.inactive:hover {
            background: rgba(99, 102, 241, 0.08);
            border-color: rgba(99, 102, 241, 0.2);
            color: var(--text-primary);
        }
        .page-link.active {
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            color: white;
            border-color: transparent;
            box-shadow: 0 4px 12px var(--accent-glow);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar { padding: 0 16px; }
            .main-container { padding: 20px 16px 40px; }
            .shortener-form { flex-direction: column; }
            .form-group.alias { flex: 1; }
            .btn-shorten { width: 100%; justify-content: center; }
            .card-header { flex-direction: column; align-items: flex-start; }
            .search-form { max-width: 100%; }
            .nav-status { display: none; }
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-delay-1 { animation-delay: 0.05s; animation-fill-mode: backwards; }
        .fade-in-delay-2 { animation-delay: 0.1s; animation-fill-mode: backwards; }
        .fade-in-delay-3 { animation-delay: 0.15s; animation-fill-mode: backwards; }

        /* Tooltip */
        .tooltip {
            position: absolute;
            bottom: calc(100% + 6px);
            left: 50%;
            transform: translateX(-50%);
            padding: 4px 10px;
            background: var(--text-primary);
            color: var(--bg-body);
            font-size: 0.6875rem;
            font-weight: 500;
            border-radius: 6px;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.15s;
        }
        .btn-copy:hover .tooltip { opacity: 1; }
    </style>
</head>
<body>
    <div class="bg-effects"></div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-brand">
            <div class="nav-logo">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                </svg>
            </div>
            <span class="nav-title">SESCA.ME</span>
        </div>
        <div class="nav-right">
            <div class="nav-status">
                <span class="dot"></span>
                Sesión activa
            </div>
            <a href="logout.php" class="btn-logout">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                </svg>
                Cerrar sesión
            </a>
        </div>
    </nav>

    <div class="main-container">

        <!-- Alert messages -->
        <?php if ($msg): ?>
            <div class="alert <?= $msgType == 'success' ? 'alert-success' : 'alert-error' ?>">
                <?php if ($msgType == 'success'): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                <?php else: ?>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                <?php endif; ?>
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card fade-in fade-in-delay-1">
                <div class="stat-icon purple">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                    </svg>
                </div>
                <div>
                    <div class="stat-value"><?= number_format($totalLinks) ?></div>
                    <div class="stat-label">Enlaces totales</div>
                </div>
            </div>
            <div class="stat-card fade-in fade-in-delay-2">
                <div class="stat-icon cyan">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.042 21.672 13.684 16.6m0 0-2.51 2.225.569-9.47 5.227 7.917-3.286-.672ZM12 2.25V4.5m5.834.166-1.591 1.591M20.25 10.5H18M7.757 14.743l-1.59 1.59M6 10.5H3.75m4.007-4.243-1.59-1.59" />
                    </svg>
                </div>
                <div>
                    <div class="stat-value"><?= number_format($totalClicks) ?></div>
                    <div class="stat-label">Clicks totales</div>
                </div>
            </div>
            <div class="stat-card fade-in fade-in-delay-3">
                <div class="stat-icon amber">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div>
                    <div class="stat-value"><?= number_format($todayLinks) ?></div>
                    <div class="stat-label">Creados hoy</div>
                </div>
            </div>
        </div>

        <!-- Shortener Card -->
        <div class="card fade-in">
            <div class="card-header">
                <h2 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Crear enlace corto
                </h2>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php" class="shortener-form" id="shortenForm">
                    <div class="form-group">
                        <label class="form-label" for="long_url">URL Destino</label>
                        <input type="url" name="long_url" id="long_url" class="form-input" placeholder="https://ejemplo.com/pagina/larga" required>
                    </div>
                    <div class="form-group alias">
                        <label class="form-label" for="alias">Alias personalizado</label>
                        <div class="input-prepend">
                            <span class="input-prefix">sesca.me/</span>
                            <input type="text" name="alias" id="alias" class="form-input" placeholder="mi-alias">
                        </div>
                    </div>
                    <button type="submit" class="btn-shorten">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                        </svg>
                        Acortar
                    </button>
                </form>
                <p class="form-hint">* Si dejas el alias vacío, se generará uno aleatorio automáticamente (Ej: sesca.me/Ew5t)</p>
            </div>
        </div>

        <!-- History Card -->
        <div class="card fade-in">
            <div class="card-header">
                <h2 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                    </svg>
                    Historial de enlaces
                    <span style="font-size: 0.75rem; font-weight: 400; color: var(--text-muted); margin-left: 4px;">(<?= $totalRows ?>)</span>
                </h2>
                <form method="GET" action="index.php" class="search-form">
                    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Buscar URL o alias..." class="search-input">
                    <button type="submit" class="btn-search">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        Buscar
                    </button>
                </form>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Enlace corto</th>
                            <th>URL destino</th>
                            <th class="center">Clicks</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($urls) > 0): ?>
                            <?php foreach ($urls as $u): ?>
                            <tr>
                                <td>
                                    <div class="link-cell">
                                        <a href="https://sesca.me/<?= htmlspecialchars($u['short_code']) ?>" target="_blank" class="link-text">
                                            sesca.me/<?= htmlspecialchars($u['short_code']) ?>
                                        </a>
                                        <button type="button" class="btn-copy" onclick="copyLink(this, 'https://sesca.me/<?= htmlspecialchars($u['short_code']) ?>')" title="Copiar enlace" style="position:relative;">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="icon-copy">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9.75a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" />
                                            </svg>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="icon-check" style="display:none;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <span class="url-dest" title="<?= htmlspecialchars($u['long_url']) ?>">
                                        <?= htmlspecialchars($u['long_url']) ?>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <?php
                                        $clicks = $u['clicks'];
                                        $badgeClass = 'low';
                                        if ($clicks >= 100) $badgeClass = 'high';
                                        elseif ($clicks >= 20) $badgeClass = 'medium';
                                    ?>
                                    <span class="click-badge <?= $badgeClass ?>"><?= number_format($clicks) ?></span>
                                </td>
                                <td class="date-cell">
                                    <?= date('d/m/Y H:i', strtotime($u['created_at'])) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                                        </svg>
                                        <p>No se encontraron registros.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>&q=<?= urlencode($search) ?>" class="page-link <?= $i == $page ? 'active' : 'inactive' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function copyLink(btn, url) {
            navigator.clipboard.writeText(url).then(() => {
                const iconCopy = btn.querySelector('.icon-copy');
                const iconCheck = btn.querySelector('.icon-check');
                iconCopy.style.display = 'none';
                iconCheck.style.display = 'block';
                btn.classList.add('copied');

                setTimeout(() => {
                    iconCopy.style.display = 'block';
                    iconCheck.style.display = 'none';
                    btn.classList.remove('copied');
                }, 1500);
            });
        }
    </script>
</body>
</html>