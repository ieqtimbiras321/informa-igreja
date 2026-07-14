<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-newspaper me-2"></i>Notícias</h4>
    <a href="<?= $baseUrl ?>/admin/noticias/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Nova Notícia</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($noticias)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Categoria</th>
                            <th>Autor</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($noticias as $noticia): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($noticia['titulo']) ?></strong>
                                    <?php if ($noticia['destaque']): ?>
                                        <span class="badge bg-warning ms-1">Destaque</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($noticia['categoria_nome']): ?>
                                        <span class="badge bg-info"><?= htmlspecialchars($noticia['categoria_nome']) ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($noticia['autor'] ?? '-') ?></td>
                                <td><?= $noticia['data_publicacao'] ? date('d/m/Y', strtotime($noticia['data_publicacao'])) : '-' ?></td>
                                <td>
                                    <?php
                                    $stClass = ['rascunho' => 'bg-secondary', 'publicado' => 'bg-success', 'arquivado' => 'bg-dark'];
                                    ?>
                                    <span class="badge <?= $stClass[$noticia['status']] ?? 'bg-secondary' ?>"><?= ucfirst($noticia['status']) ?></span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= $baseUrl ?>/admin/noticias/<?= $noticia['id'] ?>/editar" class="btn btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form method="POST" action="<?= $baseUrl ?>/admin/noticias/<?= $noticia['id'] ?>/excluir" class="d-inline">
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
                <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhuma notícia encontrada</h5>
            </div>
        <?php endif; ?>
    </div>
</div>
