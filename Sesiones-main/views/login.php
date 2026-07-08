<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .login-logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff;
        }
    </style>
</head>

<body class="login-page bg-dark">
    <div class="login-box">
        <div class="card card-outline card-primary shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header text-center bg-primary py-4">
                <div class="login-logo">
                    <i class="bi bi-shield-lock-fill me-2"></i>Sistema de Sesiones
                </div>
            </div>
            <div class="card-body login-card-body p-4">
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>Usuario o contraseña incorrectos.</div>
                    </div>
                <?php endif; ?>
                <p class="text-muted text-center mb-4">Ingrese sus credenciales para acceder</p>
                <form action="index.php?action=validar" method="post">
                    <div class="input-group mb-3">
                        <input type="text" name="usuario" class="form-control form-control-lg" placeholder="Usuario" required autofocus>
                        <div class="input-group-text">
                            <span class="bi bi-person-fill"></span>
                        </div>
                    </div>
                    <div class="input-group mb-4">
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Contraseña" required>
                        <div class="input-group-text">
                            <span class="bi bi-lock-fill"></span>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center text-muted py-3">
                <small>&copy; <?= date('Y') ?> Sistema de Sesiones</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/adminlte.js"></script>
</body>

</html>
