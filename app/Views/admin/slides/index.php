<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-desktop me-2"></i>Slides</h4>
    <a href="<?= $baseUrl ?>/admin/slides/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Novo Slide</a>
</div>

<div class="card">
    <div class="card-header bg-light">
        <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Arraste os slides para reordenar. A ordem será salva automaticamente.</small>
    </div>
    <div class="card-body">
        <?php if (!empty($slides)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50"><i class="fas fa-grip-vertical"></i></th>
                            <th width="50">Ord.</th>
                            <th>Tipo</th>
                            <th>Título / Conteúdo</th>
                            <th>Playlist</th>
                            <th>Tempo</th>
                            <th>Ativo</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="slidesList">
                        <?php foreach ($slides as $slide): ?>
                            <tr data-id="<?= $slide['id'] ?>">
                                <td class="text-center drag-handle" style="cursor:grab;color:#ccc">
                                    <i class="fas fa-grip-vertical"></i>
                                </td>
                                <td class="text-center fw-bold"><?= $slide['ordem'] ?></td>
                                <td>
                                    <?php
                                    $tipos = [
                                        'imagem' => ['icon' => 'fa-image', 'class' => 'bg-primary'],
                                        'video' => ['icon' => 'fa-video', 'class' => 'bg-danger'],
                                        'texto' => ['icon' => 'fa-font', 'class' => 'bg-success'],
                                        'versiculo' => ['icon' => 'fa-bible', 'class' => 'bg-info'],
                                        'mixto' => ['icon' => 'fa-layer-group', 'class' => 'bg-warning'],
                                    ];
                                    $t = $tipos[$slide['tipo']] ?? $tipos['texto'];
                                    ?>
                                    <span class="badge <?= $t['class'] ?>"><i class="fas <?= $t['icon'] ?> me-1"></i><?= ucfirst($slide['tipo']) ?></span>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($slide['titulo'] ?? 'Sem título') ?></strong>
                                    <?php if ($slide['conteudo']): ?>
                                        <br><small class="text-muted"><?= \App\Helpers\Str::limit(strip_tags($slide['conteudo']), 60) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($slide['playlist_nome'] ?? 'Nenhuma') ?></td>
                                <td><?= $slide['tempo_exibicao'] ?>s</td>
                                <td>
                                    <?php if ($slide['ativo']): ?>
                                        <span class="badge bg-success">Ativo</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inativo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= $baseUrl ?>/admin/slides/<?= $slide['id'] ?>/editar" class="btn btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <form method="POST" action="<?= $baseUrl ?>/admin/slides/<?= $slide['id'] ?>/excluir" class="d-inline">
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
                <i class="fas fa-desktop fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhum slide encontrado</h5>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slidesList = document.getElementById('slidesList');
    if (slidesList) {
        new Sortable(slidesList, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'table-active',
            onEnd: function() {
                const order = [];
                slidesList.querySelectorAll('tr').forEach(function(row, index) {
                    order.push({
                        id: row.dataset.id,
                        ordem: index + 1
                    });
                });

                fetch(BASE_URL + '/admin/slides/reordenar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ order: order })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        slidesList.querySelectorAll('tr').forEach(function(row, index) {
                            const ordCell = row.querySelector('td:nth-child(2)');
                            if (ordCell) ordCell.textContent = index + 1;
                        });
                    }
                })
                .catch(error => console.error('Erro ao reordenar:', error));
            }
        });
    }
});
</script>
