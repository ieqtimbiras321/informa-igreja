<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-church me-2"></i><?= $culto ? 'Editar Culto' : 'Novo Culto' ?></h4>
    <a href="<?= $baseUrl ?>/admin/cultos" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/cultos/<?= $culto ? $culto['id'] . '/atualizar' : 'salvar' ?>">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome *</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($culto['nome'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="dia_semana" class="form-label">Dia da Semana *</label>
                        <select class="form-select" id="dia_semana" name="dia_semana" required>
                            <option value="0" <?= ($culto['dia_semana'] ?? 0) == 0 ? 'selected' : '' ?>>Domingo</option>
                            <option value="1" <?= ($culto['dia_semana'] ?? 0) == 1 ? 'selected' : '' ?>>Segunda-feira</option>
                            <option value="2" <?= ($culto['dia_semana'] ?? 0) == 2 ? 'selected' : '' ?>>Terça-feira</option>
                            <option value="3" <?= ($culto['dia_semana'] ?? 0) == 3 ? 'selected' : '' ?>>Quarta-feira</option>
                            <option value="4" <?= ($culto['dia_semana'] ?? 0) == 4 ? 'selected' : '' ?>>Quinta-feira</option>
                            <option value="5" <?= ($culto['dia_semana'] ?? 0) == 5 ? 'selected' : '' ?>>Sexta-feira</option>
                            <option value="6" <?= ($culto['dia_semana'] ?? 0) == 6 ? 'selected' : '' ?>>Sábado</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="hora_inicio" class="form-label">Hora Início *</label>
                        <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" value="<?= $culto['hora_inicio'] ?? '' ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="hora_fim" class="form-label">Hora Fim</label>
                        <input type="time" class="form-control" id="hora_fim" name="hora_fim" value="<?= $culto['hora_fim'] ?? '' ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="local" class="form-label">Local</label>
                        <input type="text" class="form-control" id="local" name="local" value="<?= htmlspecialchars($culto['local'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="responsavel" class="form-label">Responsável</label>
                        <input type="text" class="form-control" id="responsavel" name="responsavel" value="<?= htmlspecialchars($culto['responsavel'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="ativo" <?= ($culto['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                            <option value="inativo" <?= ($culto['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="3"><?= htmlspecialchars($culto['descricao'] ?? '') ?></textarea>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/cultos" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
