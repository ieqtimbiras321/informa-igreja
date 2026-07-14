<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha - Informa Igreja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 45px rgba(0,0,0,0.3);
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header i {
            font-size: 50px;
            color: #e94560;
            margin-bottom: 15px;
        }
        .login-header h1 {
            color: #fff;
            font-size: 24px;
            font-weight: 600;
        }
        .login-header p {
            color: #aaa;
            font-size: 14px;
        }
        .form-floating {
            margin-bottom: 20px;
        }
        .form-floating .form-control {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: #fff;
            border-radius: 10px;
            padding: 15px;
            height: 55px;
        }
        .form-floating .form-control:focus {
            background: rgba(255,255,255,0.12);
            border-color: #e94560;
            box-shadow: 0 0 0 3px rgba(233,69,96,0.2);
            color: #fff;
        }
        .form-floating label {
            color: #aaa;
        }
        .form-floating .form-control:focus + label,
        .form-floating .form-control:not(:placeholder-shown) + label {
            color: #e94560;
        }
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #e94560, #c23152);
            border: none;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #c23152, #a02040);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(233,69,96,0.3);
        }
        .forgot-link {
            text-align: center;
            margin-top: 20px;
        }
        .forgot-link a {
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
        }
        .forgot-link a:hover {
            color: #e94560;
        }
        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .info-text {
            color: #aaa;
            font-size: 13px;
            text-align: center;
            margin-bottom: 20px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-key"></i>
            <h1>Recuperar Senha</h1>
            <p>Enviaremos instruções para seu e-mail</p>
        </div>

        <?php if (!empty($_SESSION['flash'])): ?>
            <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
                <?= $_SESSION['flash']['message'] ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <p class="info-text">
            Digite seu e-mail cadastrado e enviaremos um link para redefinir sua senha.
        </p>

        <form method="POST" action="<?= $baseUrl ?>/esqueci-senha">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="form-floating">
                <input type="email" class="form-control" id="email" name="email" placeholder="E-mail" required>
                <label for="email"><i class="fas fa-envelope me-2"></i>E-mail</label>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="fas fa-paper-plane me-2"></i>Enviar Instruções
            </button>
        </form>

        <div class="forgot-link">
            <a href="<?= $baseUrl ?>/login"><i class="fas fa-arrow-left me-2"></i>Voltar ao Login</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>