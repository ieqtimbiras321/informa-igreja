<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-list me-2"></i><?= $playlist ? 'Editar Playlist' : 'Nova Playlist' ?></h4>
    <a href="<?= $baseUrl ?>/admin/playlists" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/playlists/<?= $playlist ? $playlist['id'] . '/atualizar' : 'salvar' ?>">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome *</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($playlist['nome'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-select" id="tipo" name="tipo">
                            <option value="slides" <?= ($playlist['tipo'] ?? 'slides') === 'slides' ? 'selected' : '' ?>>Slides</option>
                            <option value="midias" <?= ($playlist['tipo'] ?? '') === 'midias' ? 'selected' : '' ?>>Mídias</option>
                            <option value="misto" <?= ($playlist['tipo'] ?? '') === 'misto' ? 'selected' : '' ?>>Misto</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="tempo_slide" class="form-label">Tempo/Slide (seg)</label>
                        <input type="number" class="form-control" id="tempo_slide" name="tempo_slide" value="<?= $playlist['tempo_slide'] ?? 10 ?>">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="3"><?= htmlspecialchars($playlist['descricao'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="loop" name="loop" value="1" <?= ($playlist['loop'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="loop">Repetir em loop</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="ativo" <?= ($playlist['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                            <option value="inativo" <?= ($playlist['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/playlists" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
