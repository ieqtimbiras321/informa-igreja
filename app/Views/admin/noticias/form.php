<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-newspaper me-2"></i><?= $noticia ? 'Editar Notícia' : 'Nova Notícia' ?></h4>
    <a href="<?= $baseUrl ?>/admin/noticias" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/noticias/<?= $noticia ? $noticia['id'] . '/atualizar' : 'salvar' ?>" enctype="multipart/form-data">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título *</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" value="<?= htmlspecialchars($noticia['titulo'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoria</label>
                        <select class="form-select" id="categoria_id" name="categoria_id">
                            <option value="">Selecione...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($noticia['categoria_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="resumo" class="form-label">Resumo</label>
                <textarea class="form-control" id="resumo" name="resumo" rows="2"><?= htmlspecialchars($noticia['resumo'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label for="conteudo" class="form-label">Conteúdo *</label>
                <textarea class="form-control" id="conteudo" name="conteudo" rows="10" required><?= htmlspecialchars($noticia['conteudo'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="imagem" class="form-label">Imagem</label>
                        <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="autor" class="form-label">Autor</label>
                        <input type="text" class="form-control" id="autor" name="autor" value="<?= htmlspecialchars($noticia['autor'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="data_publicacao" class="form-label">Data Publicação</label>
                        <input type="date" class="form-control" id="data_publicacao" name="data_publicacao" value="<?= $noticia['data_publicacao'] ?? date('Y-m-d') ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="rascunho" <?= ($noticia['status'] ?? 'rascunho') === 'rascunho' ? 'selected' : '' ?>>Rascunho</option>
                            <option value="publicado" <?= ($noticia['status'] ?? '') === 'publicado' ? 'selected' : '' ?>>Publicado</option>
                            <option value="arquivado" <?= ($noticia['status'] ?? '') === 'arquivado' ? 'selected' : '' ?>>Arquivado</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" id="destaque" name="destaque" value="1" <?= ($noticia['destaque'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="destaque">Notícia de destaque</label>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/noticias" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
