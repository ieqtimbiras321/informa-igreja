<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-clipboard-list me-2"></i><?= $escala ? 'Editar Escala' : 'Nova Escala' ?></h4>
    <a href="<?= $baseUrl ?>/admin/escalas" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/escalas/<?= $escala ? $escala['id'] . '/atualizar' : 'salvar' ?>">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome da Escala *</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($escala['nome'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="ministerio_id" class="form-label">Ministério *</label>
                        <select class="form-select" id="ministerio_id" name="ministerio_id" required>
                            <option value="">Selecione...</option>
                            <?php foreach ($ministerios as $m): ?>
                                <option value="<?= $m['id'] ?>" <?= ($escala['ministerio_id'] ?? '') == $m['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="culto_id" class="form-label">Culto</label>
                        <select class="form-select" id="culto_id" name="culto_id">
                            <option value="">Nenhum</option>
                            <?php foreach ($cultos as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ($escala['culto_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="data" class="form-label">Data *</label>
                        <input type="date" class="form-control" id="data" name="data" value="<?= $escala['data'] ?? '' ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="hora" class="form-label">Hora</label>
                        <input type="time" class="form-control" id="hora" name="hora" value="<?= $escala['hora'] ?? '' ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="rascunho" <?= ($escala['status'] ?? 'rascunho') === 'rascunho' ? 'selected' : '' ?>>Rascunho</option>
                            <option value="publicada" <?= ($escala['status'] ?? '') === 'publicada' ? 'selected' : '' ?>>Publicada</option>
                            <option value="cancelada" <?= ($escala['status'] ?? '') === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="observacoes" class="form-label">Observações</label>
                <textarea class="form-control" id="observacoes" name="observacoes" rows="3"><?= htmlspecialchars($escala['observacoes'] ?? '') ?></textarea>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/escalas" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
