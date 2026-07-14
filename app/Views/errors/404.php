<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Página não encontrada</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #1a1a2e; color: #fff; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { text-align: center; }
        h1 { font-size: 120px; color: #e94560; margin-bottom: 0; }
        h2 { font-size: 24px; margin: 20px 0; }
        p { color: #aaa; margin-bottom: 30px; }
        a { color: #e94560; text-decoration: none; padding: 12px 30px; border: 2px solid #e94560; border-radius: 5px; transition: all 0.3s; }
        a:hover { background: #e94560; color: #fff; }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>Página não encontrada</h2>
        <p>O recurso solicitado não foi encontrado no servidor.</p>
        <a href="<?= $baseUrl ?>/">Voltar ao Início</a>
    </div>
</body>
</html>
