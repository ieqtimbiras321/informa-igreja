<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informa Igreja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #1a1a2e; color: #fff; }
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 40px 20px;
        }
        .hero h1 { font-size: 3.5rem; font-weight: 700; margin-bottom: 20px; }
        .hero p { font-size: 1.3rem; color: #aaa; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto; }
        .btn-primary {
            background: linear-gradient(135deg, #e94560, #c23152);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(233,69,96,0.3);
            background: linear-gradient(135deg, #c23152, #a02040);
        }
        .btn-outline-light {
            border-radius: 10px;
            padding: 15px 40px;
            font-size: 1.1rem;
        }
        .features {
            padding: 100px 20px;
            background: #0f0f23;
        }
        .feature-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            border-color: #e94560;
            box-shadow: 0 20px 40px rgba(233,69,96,0.15);
        }
        .feature-card i { font-size: 3rem; color: #e94560; margin-bottom: 20px; }
        .feature-card h4 { margin-bottom: 15px; }
        .feature-card p { color: #aaa; font-size: 0.95rem; }
    </style>
</head>
<body>
    <section class="hero">
        <div>
            <h1><i class="fas fa-church me-3"></i>Informa Igreja</h1>
            <p>Sistema de comunicação digital para igrejas. Exiba avisos, eventos, versículos e muito mais em suas telas e monitores.</p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="<?= $baseUrl ?>/admin" class="btn btn-primary"><i class="fas fa-sign-in-alt me-2"></i>Acessar Painel</a>
                <a href="<?= $baseUrl ?>/tv" class="btn btn-outline-light" target="_blank"><i class="fas fa-tv me-2"></i>Ver TV</a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2 class="text-center mb-5">Funcionalidades</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-bullhorn"></i>
                        <h4>Avisos</h4>
                        <p>Publique avisos importantes para toda a congregação</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-calendar-alt"></i>
                        <h4>Eventos</h4>
                        <p>Agende e promova eventos da igreja</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-desktop"></i>
                        <h4>Slides Automáticos</h4>
                        <p>Apresente slides com transições suaves na TV</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-bible"></i>
                        <h4>Versículos</h4>
                        <p>Exiba versículos bíblicos diariamente</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-clipboard-list"></i>
                        <h4>Escalas</h4>
                        <p>Organize escalas de ministérios</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-photo-video"></i>
                        <h4>Mídias</h4>
                        <p>Gerencie imagens, vídeos e documentos</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center py-4" style="background: #0a0a1a">
        <p class="text-muted mb-0">&copy; <?= date('Y') ?> Informa Igreja - Sistema de Comunicação Digital</p>
    </footer>
</body>
</html>
