<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Avisos</h4>
    <a href="<?= $baseUrl ?>/admin/avisos/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Novo Aviso</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($avisos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Categoria</th>
                            <th>Prioridade</th>
                            <th>Período</th>
                            <th>Status</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($avisos as $aviso): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($aviso['titulo']) ?></strong>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: <?= $aviso['categoria_cor'] ?? '#6c757d' ?>">
                                        <?= htmlspecialchars($aviso['categoria_nome'] ?? 'Sem categoria') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $prioridades = [
                                        'baixa' => ['label' => 'Baixa', 'class' => 'bg-secondary'],
                                        'normal' => ['label' => 'Normal', 'class' => 'bg-info'],
                                        'alta' => ['label' => 'Alta', 'class' => 'bg-warning'],
                                        'urgente' => ['label' => 'Urgente', 'class' => 'bg-danger'],
                                    ];
                                    $p = $prioridades[$aviso['prioridade']] ?? $prioridades['normal'];
                                    ?>
                                    <span class="badge <?= $p['class'] ?>"><?= $p['label'] ?></span>
                                </td>
                                <td>
                                    <small>
                                        <?php if ($aviso['data_inicio']): ?>
                                            <?= date('d/m/Y', strtotime($aviso['data_inicio'])) ?>
                                            <?php if ($aviso['data_fim']): ?>
                                                até <?= date('d/m/Y', strtotime($aviso['data_fim'])) ?>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            Sem período definido
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <?php
                                    $status = [
                                        'rascunho' => ['label' => 'Rascunho', 'class' => 'bg-secondary'],
                                        'publicado' => ['label' => 'Publicado', 'class' => 'bg-success'],
                                        'arquivado' => ['label' => 'Arquivado', 'class' => 'bg-dark'],
                                    ];
                                    $s = $status[$aviso['status']] ?? $status['rascunho'];
                                    ?>
                                    <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= $baseUrl ?>/admin/avisos/<?= $aviso['id'] ?>/editar" class="btn btn-outline-primary" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?= $baseUrl ?>/admin/avisos/<?= $aviso['id'] ?>/excluir" class="d-inline">
                                            <?= \App\Helpers\Security::csrfField() ?>
                                            <button type="submit" class="btn btn-outline-danger" title="Excluir" data-confirm="Tem certeza que deseja excluir este aviso?">
                                                <i class="fas fa-trash"></i>
                                            </button>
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
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhum aviso encontrado</h5>
                <p class="text-muted">Clique em "Novo Aviso" para criar o primeiro.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
