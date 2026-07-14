<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-church me-2"></i>Cultos</h4>
    <a href="<?= $baseUrl ?>/admin/cultos/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Novo Culto</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($cultos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Dia</th>
                            <th>Horário</th>
                            <th>Local</th>
                            <th>Status</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cultos as $culto): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($culto['nome']) ?></strong></td>
                                <td>
                                    <span class="badge bg-primary"><?= $culto['dia_semana_nome'] ?></span>
                                </td>
                                <td>
                                    <?= date('H:i', strtotime($culto['hora_inicio'])) ?>
                                    <?php if ($culto['hora_fim']): ?>
                                        às <?= date('H:i', strtotime($culto['hora_fim'])) ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($culto['local'] ?? '-') ?></td>
                                <td>
                                    <span class="badge <?= $culto['status'] === 'ativo' ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= ucfirst($culto['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= $baseUrl ?>/admin/cultos/<?= $culto['id'] ?>/editar" class="btn btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form method="POST" action="<?= $baseUrl ?>/admin/cultos/<?= $culto['id'] ?>/excluir" class="d-inline">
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
                <i class="fas fa-church fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhum culto encontrado</h5>
            </div>
        <?php endif; ?>
    </div>
</div>
