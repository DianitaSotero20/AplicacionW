<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= esc($titulo ?? 'EventSpace') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.1), transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(102, 126, 234, 0.1), transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        .container-fluid {
            position: relative;
            z-index: 1;
        }
        .sidebar {
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            min-height: 100vh;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            padding: 2rem 1.5rem !important;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .menu-title {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 1rem;
        }
        .nav-pills .nav-link {
            color: rgba(255, 255, 255, 0.85);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        .nav-pills .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: white;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }
        .nav-pills .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }
        .nav-pills .nav-link.active {
            background: white;
            color: #667eea;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .nav-pills .nav-link.active::before {
            transform: scaleY(1);
        }
        .user-info {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: white;
            margin-bottom: 0.25rem;
        }
        .user-role {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
        }
        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.6rem 1rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        .btn-logout:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        .content-area {
            padding: 2rem;
            background: transparent;
        }
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }
        hr {
            border-color: rgba(255, 255, 255, 0.2);
            margin: 1.5rem 0;
        }
        .badge-estado {
            border-radius: 999px;
            padding: 0.35rem 0.85rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        .badge-pendiente { 
            background: linear-gradient(135deg, #ffd89b 0%, #ffb347 100%);
            color: #7a5d00;
            box-shadow: 0 2px 8px rgba(255, 179, 71, 0.3);
        }
        .badge-confirmada { 
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
            color: #006b3b;
            box-shadow: 0 2px 8px rgba(132, 250, 176, 0.3);
        }
        .badge-cancelada { 
            background: linear-gradient(135deg, #ffa6a6 0%, #ff6b6b 100%);
            color: #7a0010;
            box-shadow: 0 2px 8px rgba(255, 107, 107, 0.3);
        }

        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                position: relative;
            }
            .content-area {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">