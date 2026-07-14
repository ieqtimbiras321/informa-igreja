<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-users me-2"></i>Ministérios</h4>
    <a href="<?= $baseUrl ?>/admin/ministerios/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Novo Ministério</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($ministerios)): ?>
            <div class="row g-3">
                <?php foreach ($ministerios as $m): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card h-100 text-center">
                            <div class="card-body">
                                <i class="fas <?= htmlspecialchars($m['icone']) ?> fa-3x mb-3" style="color:<?= $m['cor'] ?>"></i>
                                <h6 class="card-title"><?= htmlspecialchars($m['nome']) ?></h6>
                                <?php if ($m['lider']): ?>
                                    <small class="text-muted"><i class="fas fa-user me-1"></i><?= htmlspecialchars($m['lider']) ?></small>
                                <?php endif; ?>
                                <div class="mt-2">
                                    <span class="badge <?= $m['status'] === 'ativo' ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= ucfirst($m['status']) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="btn-group btn-group-sm w-100">
                                    <a href="<?= $baseUrl ?>/admin/ministerios/<?= $m['id'] ?>/editar" class="btn btn-outline-primary"><i class="fas fa-edit"></i></a>
                                    <form method="POST" action="<?= $baseUrl ?>/admin/ministerios/<?= $m['id'] ?>/excluir" class="d-inline flex-fill">
                                        <?= \App\Helpers\Security::csrfField() ?>
                                        <button type="submit" class="btn btn-outline-danger w-100" data-confirm="Tem certeza?"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhum ministério encontrado</h5>
            </div>
        <?php endif; ?>
    </div>
</div>
