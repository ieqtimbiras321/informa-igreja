<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Eventos</h4>
    <a href="<?= $baseUrl ?>/admin/eventos/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Novo Evento</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($eventos)): ?>
            <div class="row g-3">
                <?php foreach ($eventos as $evento): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <?php if (!empty($evento['imagem'])): ?>
                                <img src="<?= $evento['imagem'] ?>" class="card-img-top" style="height:180px;object-fit:cover" alt="">
                            <?php else: ?>
                                <div class="card-img-top bg-gradient d-flex align-items-center justify-content-center" style="height:180px;background:linear-gradient(135deg,#e94560,#c23152)">
                                    <i class="fas fa-calendar-alt fa-3x text-white opacity-50"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0"><?= htmlspecialchars($evento['nome']) ?></h6>
                                    <?php
                                    $statusClass = [
                                        'rascunho' => 'bg-secondary',
                                        'publicado' => 'bg-success',
                                        'cancelado' => 'bg-danger',
                                        'finalizado' => 'bg-dark',
                                    ];
                                    ?>
                                    <span class="badge <?= $statusClass[$evento['status']] ?? 'bg-secondary' ?>">
                                        <?= ucfirst($evento['status']) ?>
                                    </span>
                                </div>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-calendar me-1"></i><?= date('d/m/Y', strtotime($evento['data'])) ?>
                                    <?php if ($evento['hora']): ?>
                                        às <?= date('H:i', strtotime($evento['hora'])) ?>
                                    <?php endif; ?>
                                </p>
                                <?php if ($evento['local']): ?>
                                    <p class="text-muted small mb-2"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($evento['local']) ?></p>
                                <?php endif; ?>
                                <?php if ($evento['categoria_nome']): ?>
                                    <span class="badge" style="background-color:<?= $evento['categoria_cor'] ?? '#6c757d' ?>"><?= htmlspecialchars($evento['categoria_nome']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="btn-group btn-group-sm w-100">
                                    <a href="<?= $baseUrl ?>/admin/eventos/<?= $evento['id'] ?>/editar" class="btn btn-outline-primary"><i class="fas fa-edit me-1"></i>Editar</a>
                                    <form method="POST" action="<?= $baseUrl ?>/admin/eventos/<?= $evento['id'] ?>/excluir" class="d-inline flex-fill">
                                        <?= \App\Helpers\Security::csrfField() ?>
                                        <button type="submit" class="btn btn-outline-danger w-100" data-confirm="Tem certeza?"><i class="fas fa-trash me-1"></i>Excluir</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhum evento encontrado</h5>
                <p class="text-muted">Clique em "Novo Evento" para criar o primeiro.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
