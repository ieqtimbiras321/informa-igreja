<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-bible me-2"></i><?= $versiculo ? 'Editar Versículo' : 'Novo Versículo' ?></h4>
    <a href="<?= $baseUrl ?>/admin/versiculos" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/versiculos/<?= $versiculo ? $versiculo['id'] . '/atualizar' : 'salvar' ?>">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="livro" class="form-label">Livro *</label>
                        <input type="text" class="form-control" id="livro" name="livro" value="<?= htmlspecialchars($versiculo['livro'] ?? '') ?>" required placeholder="Ex: João">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label for="capitulo" class="form-label">Capítulo *</label>
                        <input type="number" class="form-control" id="capitulo" name="capitulo" value="<?= $versiculo['capitulo'] ?? '' ?>" required min="1">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label for="versiculo" class="form-label">Versículo *</label>
                        <input type="number" class="form-control" id="versiculo" name="versiculo" value="<?= $versiculo['versiculo'] ?? '' ?>" required min="1">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="referencia" class="form-label">Referência *</label>
                        <input type="text" class="form-control" id="referencia" name="referencia" value="<?= htmlspecialchars($versiculo['referencia'] ?? '') ?>" required placeholder="Ex: João 3:16">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="texto" class="form-label">Texto do Versículo *</label>
                <textarea class="form-control" id="texto" name="texto" rows="3" required><?= htmlspecialchars($versiculo['texto'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoria</label>
                        <select class="form-select" id="categoria" name="categoria">
                            <option value="">Selecione...</option>
                            <?php $cats = ['amor', 'fé', 'força', 'esperança', 'confiança', 'oração', 'louvor', 'sabedoria', 'perdão', 'proteção', 'conforto', 'criação']; ?>
                            <?php foreach ($cats as $c): ?>
                                <option value="<?= $c ?>" <?= ($versiculo['categoria'] ?? '') === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="ativo" <?= ($versiculo['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                            <option value="inativo" <?= ($versiculo['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/versiculos" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
