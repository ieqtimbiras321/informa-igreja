<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i><?= $evento ? 'Editar Evento' : 'Novo Evento' ?></h4>
    <a href="<?= $baseUrl ?>/admin/eventos" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/eventos/<?= $evento ? $evento['id'] . '/atualizar' : 'salvar' ?>" enctype="multipart/form-data">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome do Evento *</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($evento['nome'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoria</label>
                        <select class="form-select" id="categoria_id" name="categoria_id">
                            <option value="">Selecione...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($evento['categoria_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="4"><?= htmlspecialchars($evento['descricao'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="data" class="form-label">Data *</label>
                        <input type="date" class="form-control" id="data" name="data" value="<?= $evento['data'] ?? '' ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="hora" class="form-label">Hora</label>
                        <input type="time" class="form-control" id="hora" name="hora" value="<?= $evento['hora'] ?? '' ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="local" class="form-label">Local</label>
                        <input type="text" class="form-control" id="local" name="local" value="<?= htmlspecialchars($evento['local'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="responsavel" class="form-label">Responsável</label>
                        <input type="text" class="form-control" id="responsavel" name="responsavel" value="<?= htmlspecialchars($evento['responsavel'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="imagem" class="form-label">Imagem</label>
                        <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="rascunho" <?= ($evento['status'] ?? 'rascunho') === 'rascunho' ? 'selected' : '' ?>>Rascunho</option>
                            <option value="publicado" <?= ($evento['status'] ?? '') === 'publicado' ? 'selected' : '' ?>>Publicado</option>
                            <option value="cancelado" <?= ($evento['status'] ?? '') === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                            <option value="finalizado" <?= ($evento['status'] ?? '') === 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="vagas" class="form-label">Vagas</label>
                        <input type="number" class="form-control" id="vagas" name="vagas" value="<?= $evento['vagas'] ?? '' ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="valor" class="form-label">Valor (R$)</label>
                        <input type="number" step="0.01" class="form-control" id="valor" name="valor" value="<?= $evento['valor'] ?? '0.00' ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" id="inscricao_necessaria" name="inscricao_necessaria" value="1" <?= ($evento['inscricao_necessaria'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="inscricao_necessaria">Inscrição necessária</label>
                        </div>
                        <div class="form-check form-switch mt-1">
                            <input class="form-check-input" type="checkbox" id="destaque" name="destaque" value="1" <?= ($evento['destaque'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="destaque">Destaque</label>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/eventos" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
