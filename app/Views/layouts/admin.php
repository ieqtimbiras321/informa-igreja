<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Informa Igreja' ?> - Informa Igreja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= $baseUrl ?>/assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="<?= $baseUrl ?>/admin" class="logo">
                    <i class="fas fa-church"></i>
                    <span>Informa Igreja</span>
                </a>
            </div>

            <ul class="sidebar-menu">
                <li class="menu-item <?= ($_SERVER['REQUEST_URI'] ?? '') === '/admin' ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/avisos') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/avisos"><i class="fas fa-bullhorn"></i><span>Avisos</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/eventos') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/eventos"><i class="fas fa-calendar-alt"></i><span>Eventos</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/cultos') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/cultos"><i class="fas fa-church"></i><span>Cultos</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/slides') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/slides"><i class="fas fa-desktop"></i><span>Slides</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/playlists') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/playlists"><i class="fas fa-list"></i><span>Playlists</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/midias') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/midias"><i class="fas fa-photo-video"></i><span>Mídias</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/versiculos') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/versiculos"><i class="fas fa-bible"></i><span>Versículos</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/escalas') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/escalas"><i class="fas fa-clipboard-list"></i><span>Escalas</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/ministerios') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/ministerios"><i class="fas fa-users"></i><span>Ministérios</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/noticias') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/noticias"><i class="fas fa-newspaper"></i><span>Notícias</span></a>
                </li>

                <li class="menu-divider"></li>
                <li class="menu-title">Sistema</li>

                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/configuracoes') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/configuracoes"><i class="fas fa-cog"></i><span>Configurações</span></a>
                </li>
                <li class="menu-item <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/usuarios') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/admin/usuarios"><i class="fas fa-user-cog"></i><span>Usuários</span></a>
                </li>
                <li class="menu-item">
                    <a href="<?= $baseUrl ?>/tv" target="_blank"><i class="fas fa-tv"></i><span>Ver TV</span></a>
                </li>
            </ul>
        </nav>

        <!-- Content -->
        <div class="content">
            <!-- Top Bar -->
            <nav class="topbar">
                <button class="btn btn-link" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="topbar-right">
                    <div class="dropdown">
                        <button class="btn btn-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-2"></i>
                            <?= $_SESSION['user']['nome'] ?? 'Usuário' ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Meu Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= $baseUrl ?>/logout"><i class="fas fa-sign-out-alt me-2"></i>Sair</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="page-content">
                <?php if (!empty($_SESSION['flash'])): ?>
                    <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
                        <?= $_SESSION['flash']['message'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['flash']); ?>
                <?php endif; ?>

                <?= $content ?? '' ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>const BASE_URL = '<?= $baseUrl ?>';</script>
    <script src="<?= $baseUrl ?>/assets/js/admin.js"></script>
</body>
</html>
