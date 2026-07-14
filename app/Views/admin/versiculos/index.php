<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-bible me-2"></i>Versículos</h4>
    <a href="<?= $baseUrl ?>/admin/versiculos/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Novo Versículo</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($versiculos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Referência</th>
                            <th>Livro</th>
                            <th>Cap.</th>
                            <th>Ver.</th>
                            <th>Texto</th>
                            <th>Categoria</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($versiculos as $v): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($v['referencia']) ?></strong></td>
                                <td><?= htmlspecialchars($v['livro']) ?></td>
                                <td><?= $v['capitulo'] ?></td>
                                <td><?= $v['versiculo'] ?></td>
                                <td><small><?= \App\Helpers\Str::limit($v['texto'], 60) ?></small></td>
                                <td>
                                    <?php if ($v['categoria']): ?>
                                        <span class="badge bg-info"><?= htmlspecialchars($v['categoria']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= $baseUrl ?>/admin/versiculos/<?= $v['id'] ?>/editar" class="btn btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form method="POST" action="<?= $baseUrl ?>/admin/versiculos/<?= $v['id'] ?>/excluir" class="d-inline">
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
                <i class="fas fa-bible fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhum versículo encontrado</h5>
            </div>
        <?php endif; ?>
    </div>
</div>
