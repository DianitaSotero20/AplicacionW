<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de sesión | EventSpace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0 1rem;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -250px;
            right: -250px;
            animation: float 8s ease-in-out infinite;
        }
        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -200px;
            left: -200px;
            animation: float 10s ease-in-out infinite reverse;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(5deg); }
        }
        .login-container {
            display: flex;
            max-width: 900px;
            width: 100%;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.4);
        }
        .image-section {
            flex: 1;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&h=1000&fit=crop') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            position: relative;
        }
        .image-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.1), transparent);
        }
        .image-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
        }
        .image-content h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        .image-content p {
            font-size: 1.1rem;
            opacity: 0.95;
            line-height: 1.6;
        }
        .card-login {
            flex: 1;
            padding: 48px 40px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            color: #222;
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .text-center h4 {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.25rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .text-center p {
            color: #6b7280;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.05rem;
            padding: 14px 0;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        .btn-primary:hover::before {
            left: 100%;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            box-shadow: 0 12px 28px rgba(102, 126, 234, 0.5);
            transform: translateY(-2px);
        }
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
        }
        .form-control {
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            box-shadow: none;
            padding: 12px 18px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: #fff;
        }
        .alert-danger {
            font-weight: 600;
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 0.9rem;
            margin-bottom: 1.25rem;
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 2px solid #fca5a5;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            .image-section {
                min-height: 250px;
                padding: 40px 20px;
            }
            .image-content h2 {
                font-size: 1.8rem;
            }
            .card-login {
                padding: 40px 30px;
            }
        }
    </style>

</head>
<body>
    <div class="login-container">
        <div class="image-section">
            <div class="image-content">
                <h2>Bienvenido a EventSpace</h2>
                <p>Gestiona tus eventos de manera profesional y eficiente</p>
            </div>
        </div>

        <div class="card-login">
            <div class="text-center mb-3">
                <h4 class="fw-bold mb-1">EventSpace</h4>
                <p class="text-muted mb-0">Inicio de sesión</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('login') ?>">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="correo_electronico" class="form-control"
                           value="<?= old('correo_electronico') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="contrasena" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100 mt-2" type="submit">
                    Iniciar sesión
                </button>
            </form>
        </div>
    </div>
</body>
</html>