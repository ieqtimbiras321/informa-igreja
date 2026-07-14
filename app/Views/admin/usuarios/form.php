<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-user-cog me-2"></i><?= $usuario ? 'Editar Usuário' : 'Novo Usuário' ?></h4>
    <a href="<?= $baseUrl ?>/admin/usuarios" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/usuarios/<?= $usuario ? $usuario['id'] . '/atualizar' : 'salvar' ?>">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome *</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($usuario['nome'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail *</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="senha" class="form-label"><?= $usuario ? 'Nova Senha (deixe vazio para manter)' : 'Senha *' ?></label>
                        <input type="password" class="form-control" id="senha" name="senha" <?= $usuario ? '' : 'required' ?> minlength="6">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="ativo" <?= ($usuario['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                            <option value="inativo" <?= ($usuario['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                            <option value="pendente" <?= ($usuario['status'] ?? '') === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Grupos de Permissão</label>
                <div class="row">
                    <?php foreach ($grupos as $grupo): ?>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="grupos[]" value="<?= $grupo['id'] ?>" id="grupo_<?= $grupo['id'] ?>" <?= in_array($grupo['id'], $usuarioGrupos ?? []) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="grupo_<?= $grupo['id'] ?>">
                                    <?= htmlspecialchars($grupo['nome']) ?>
                                    <br><small class="text-muted"><?= htmlspecialchars($grupo['descricao'] ?? '') ?></small>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/usuarios" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
