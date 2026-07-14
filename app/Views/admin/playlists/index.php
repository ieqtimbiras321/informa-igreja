<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-list me-2"></i>Playlists</h4>
    <a href="<?= $baseUrl ?>/admin/playlists/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Nova Playlist</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($playlists)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Tipo</th>
                            <th>Mídias</th>
                            <th>Tempo/Slide</th>
                            <th>Loop</th>
                            <th>Status</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($playlists as $playlist): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($playlist['nome']) ?></strong></td>
                                <td><span class="badge bg-info"><?= ucfirst($playlist['tipo']) ?></span></td>
                                <td><?= $playlist['total_midias'] ?> itens</td>
                                <td><?= $playlist['tempo_slide'] ?>s</td>
                                <td><?= $playlist['loop'] ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>' ?></td>
                                <td>
                                    <span class="badge <?= $playlist['status'] === 'ativo' ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= ucfirst($playlist['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= $baseUrl ?>/admin/playlists/<?= $playlist['id'] ?>/editar" class="btn btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form method="POST" action="<?= $baseUrl ?>/admin/playlists/<?= $playlist['id'] ?>/excluir" class="d-inline">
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
                <i class="fas fa-list fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhuma playlist encontrada</h5>
            </div>
        <?php endif; ?>
    </div>
</div>
