<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-users me-2"></i><?= $ministerio ? 'Editar Ministério' : 'Novo Ministério' ?></h4>
    <a href="<?= $baseUrl ?>/admin/ministerios" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/ministerios/<?= $ministerio ? $ministerio['id'] . '/atualizar' : 'salvar' ?>">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome *</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($ministerio['nome'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="icone" class="form-label">Ícone (FontAwesome)</label>
                        <input type="text" class="form-control" id="icone" name="icone" value="<?= htmlspecialchars($ministerio['icone'] ?? 'fa-users') ?>" placeholder="fa-users">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="cor" class="form-label">Cor</label>
                        <input type="color" class="form-control form-control-color" id="cor" name="cor" value="<?= $ministerio['cor'] ?? '#28a745' ?>">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="3"><?= htmlspecialchars($ministerio['descricao'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="lider" class="form-label">Líder</label>
                        <input type="text" class="form-control" id="lider" name="lider" value="<?= htmlspecialchars($ministerio['lider'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="telefone_lider" class="form-label">Telefone do Líder</label>
                        <input type="text" class="form-control" id="telefone_lider" name="telefone_lider" value="<?= htmlspecialchars($ministerio['telefone_lider'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="ativo" <?= ($ministerio['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                            <option value="inativo" <?= ($ministerio['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/ministerios" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
