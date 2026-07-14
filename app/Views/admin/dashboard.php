<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h4>
    <small class="text-muted"><?= date('d/m/Y H:i') ?></small>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1">Avisos</h6>
                        <h2 class="text-white mb-0"><?= $totalAvisos ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-bullhorn"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1">Eventos</h6>
                        <h2 class="text-white mb-0"><?= $totalEventos ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1">Slides</h6>
                        <h2 class="text-white mb-0"><?= $totalSlides ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-desktop"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1">Usuários</h6>
                        <h2 class="text-white mb-0"><?= $totalUsuarios ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Second Row -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2)">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1">Mídias</h6>
                        <h2 class="text-white mb-0"><?= $totalMidias ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-photo-video"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c)">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1">Playlists</h6>
                        <h2 class="text-white mb-0"><?= $totalPlaylists ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-list"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe)">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1">Notícias</h6>
                        <h2 class="text-white mb-0"><?= $totalNoticias ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7)">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1">Versículos</h6>
                        <h2 class="text-white mb-0"><?= $totalVersiculos ?? 0 ?></h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-bible"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row g-4 mb-4">
    <!-- Chart: Avisos por Categoria -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Avisos por Categoria</h5>
            </div>
            <div class="card-body">
                <canvas id="chartAvisosCategoria" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart: Eventos por Mês -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Eventos por Mês</h5>
            </div>
            <div class="card-body">
                <canvas id="chartEventosMes" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart: Atividade Recente -->
<div class="row g-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Atividade dos Últimos 7 Dias (por Hora)</h5>
            </div>
            <div class="card-body">
                <canvas id="chartAtividade" height="150"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row g-4">
    <!-- Recent Avisos -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Avisos Recentes</h5>
                <a href="<?= $baseUrl ?>/admin/avisos" class="btn btn-sm btn-outline-primary">Ver todos</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentAvisos)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentAvisos as $aviso): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($aviso['titulo']) ?></h6>
                                        <small class="text-muted"><?= date('d/m/Y', strtotime($aviso['created_at'])) ?></small>
                                    </div>
                                    <span class="badge" style="background-color: <?= $aviso['categoria_cor'] ?? '#007bff' ?>">
                                        <?= htmlspecialchars($aviso['categoria_nome'] ?? 'Sem categoria') ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>Nenhum aviso encontrado</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Upcoming Eventos -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Próximos Eventos</h5>
                <a href="<?= $baseUrl ?>/admin/eventos" class="btn btn-sm btn-outline-success">Ver todos</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentEventos)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentEventos as $evento): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= htmlspecialchars($evento['nome']) ?></h6>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= date('d/m/Y', strtotime($evento['data'])) ?>
                                            <?php if ($evento['hora']): ?>
                                                às <?= date('H:i', strtotime($evento['hora'])) ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <span class="badge" style="background-color: <?= $evento['categoria_cor'] ?? '#28a745' ?>">
                                        <?= htmlspecialchars($evento['categoria_nome'] ?? 'Sem categoria') ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                        <p>Nenhum evento agendado</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Avisos por Categoria (Doughnut)
    const ctxAvisos = document.getElementById('chartAvisosCategoria').getContext('2d');
    const avisosData = <?= json_encode($avisosPorCategoria ?? []) ?>;
    new Chart(ctxAvisos, {
        type: 'doughnut',
        data: {
            labels: avisosData.map(d => d.nome || 'Sem categoria'),
            datasets: [{
                data: avisosData.map(d => d.total),
                backgroundColor: [
                    '#e94560', '#0f3460', '#16213e', '#1a1a2e',
                    '#4facfe', '#43e97b', '#f093fb', '#667eea'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#ccc' } }
            }
        }
    });

    // Eventos por Mês (Bar)
    const ctxEventos = document.getElementById('chartEventosMes').getContext('2d');
    const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    const eventosMes = <?= json_encode($eventosPorMes ?? []) ?>;
    const eventosArray = Array(12).fill(0);
    eventosMes.forEach(d => { eventosArray[d.mes - 1] = d.total; });

    new Chart(ctxEventos, {
        type: 'bar',
        data: {
            labels: meses,
            datasets: [{
                label: 'Eventos',
                data: eventosArray,
                backgroundColor: 'rgba(79, 172, 254, 0.8)',
                borderColor: '#4facfe',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { color: '#ccc' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                x: { ticks: { color: '#ccc' }, grid: { display: false } }
            },
            plugins: { legend: { display: false } }
        }
    });

    // Atividade Recente (Line)
    const ctxAtividade = document.getElementById('chartAtividade').getContext('2d');
    const atividadeData = <?= json_encode($atividadeRecente ?? []) ?>;
    const horasArray = Array(24).fill(0);
    atividadeData.forEach(d => { horasArray[d.hora] = d.total; });

    new Chart(ctxAtividade, {
        type: 'line',
        data: {
            labels: Array.from({length: 24}, (_, i) => `${i.toString().padStart(2, '0')}h`),
            datasets: [{
                label: 'Acessos',
                data: horasArray,
                borderColor: '#e94560',
                backgroundColor: 'rgba(233, 69, 96, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 3,
                pointBackgroundColor: '#e94560'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { color: '#ccc' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                x: { ticks: { color: '#ccc', maxTicksLimit: 12 }, grid: { display: false } }
            },
            plugins: { legend: { display: false } }
        }
    });
</script>
