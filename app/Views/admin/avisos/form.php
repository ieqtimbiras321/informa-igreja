<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-bullhorn me-2"></i><?= $aviso ? 'Editar Aviso' : 'Novo Aviso' ?></h4>
    <a href="<?= $baseUrl ?>/admin/avisos" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/avisos/<?= $aviso ? $aviso['id'] . '/atualizar' : 'salvar' ?>" enctype="multipart/form-data">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título *</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" value="<?= htmlspecialchars($aviso['titulo'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoria</label>
                        <select class="form-select" id="categoria_id" name="categoria_id">
                            <option value="">Selecione...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($aviso['categoria_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição *</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="5" required><?= htmlspecialchars($aviso['descricao'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="imagem" class="form-label">Imagem</label>
                        <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*">
                        <?php if (!empty($aviso['imagem'])): ?>
                            <small class="text-muted">Imagem atual: <?= basename($aviso['imagem']) ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="data_inicio" class="form-label">Data Início</label>
                        <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="<?= $aviso['data_inicio'] ?? '' ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="data_fim" class="form-label">Data Fim</label>
                        <input type="date" class="form-control" id="data_fim" name="data_fim" value="<?= $aviso['data_fim'] ?? '' ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="prioridade" class="form-label">Prioridade</label>
                        <select class="form-select" id="prioridade" name="prioridade">
                            <option value="baixa" <?= ($aviso['prioridade'] ?? '') === 'baixa' ? 'selected' : '' ?>>Baixa</option>
                            <option value="normal" <?= ($aviso['prioridade'] ?? 'normal') === 'normal' ? 'selected' : '' ?>>Normal</option>
                            <option value="alta" <?= ($aviso['prioridade'] ?? '') === 'alta' ? 'selected' : '' ?>>Alta</option>
                            <option value="urgente" <?= ($aviso['prioridade'] ?? '') === 'urgente' ? 'selected' : '' ?>>Urgente</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="rascunho" <?= ($aviso['status'] ?? 'rascunho') === 'rascunho' ? 'selected' : '' ?>>Rascunho</option>
                            <option value="publicado" <?= ($aviso['status'] ?? '') === 'publicado' ? 'selected' : '' ?>>Publicado</option>
                            <option value="arquivado" <?= ($aviso['status'] ?? '') === 'arquivado' ? 'selected' : '' ?>>Arquivado</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" id="exibir_na_tv" name="exibir_na_tv" value="1" <?= ($aviso['exibir_na_tv'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="exibir_na_tv">Exibir na TV</label>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/avisos" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
