<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Escalas</h4>
    <a href="<?= $baseUrl ?>/admin/escalas/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Nova Escala</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($escalas)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Ministério</th>
                            <th>Culto</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($escalas as $escala): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($escala['nome']) ?></strong></td>
                                <td><span class="badge bg-info"><?= htmlspecialchars($escala['ministerio_nome']) ?></span></td>
                                <td><?= htmlspecialchars($escala['culto_nome'] ?? '-') ?></td>
                                <td><?= date('d/m/Y', strtotime($escala['data'])) ?></td>
                                <td>
                                    <?php
                                    $stClass = ['rascunho' => 'bg-secondary', 'publicada' => 'bg-success', 'cancelada' => 'bg-danger'];
                                    ?>
                                    <span class="badge <?= $stClass[$escala['status']] ?? 'bg-secondary' ?>"><?= ucfirst($escala['status']) ?></span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= $baseUrl ?>/admin/escalas/<?= $escala['id'] ?>/editar" class="btn btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form method="POST" action="<?= $baseUrl ?>/admin/escalas/<?= $escala['id'] ?>/excluir" class="d-inline">
                                            <?= \App\Helpers\Security::csrfField() ?>
                                            <button type="submit" class="btn btn-outline-danger" data-confirm="Tem certeza?"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhuma escala encontrada</h5>
            </div>
        <?php endif; ?>
    </div>
</div>
