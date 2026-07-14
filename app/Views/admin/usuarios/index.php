<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-user-cog me-2"></i>Usuários</h4>
    <a href="<?= $baseUrl ?>/admin/usuarios/criar" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Novo Usuário</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($usuarios)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Grupos</th>
                            <th>Status</th>
                            <th>Último Acesso</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width:35px;height:35px;font-size:14px">
                                            <?= strtoupper(substr($usuario['nome'], 0, 1)) ?>
                                        </div>
                                        <strong><?= htmlspecialchars($usuario['nome']) ?></strong>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($usuario['email']) ?></td>
                                <td>
                                    <?php
                                    $grupos = explode(', ', $usuario['grupos'] ?? '');
                                    foreach ($grupos as $g):
                                        if ($g): ?>
                                            <span class="badge bg-info"><?= htmlspecialchars($g) ?></span>
                                        <?php endif;
                                    endforeach; ?>
                                </td>
                                <td>
                                    <?php
                                    $stClass = ['ativo' => 'bg-success', 'inativo' => 'bg-secondary', 'pendente' => 'bg-warning'];
                                    ?>
                                    <span class="badge <?= $stClass[$usuario['status']] ?? 'bg-secondary' ?>"><?= ucfirst($usuario['status']) ?></span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= $usuario['ultimo_acesso'] ? date('d/m/Y H:i', strtotime($usuario['ultimo_acesso'])) : 'Nunca' ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= $baseUrl ?>/admin/usuarios/<?= $usuario['id'] ?>/editar" class="btn btn-outline-primary"><i class="fas fa-edit"></i></a>
                                        <?php if ((int)$usuario['id'] !== (int)$_SESSION['user_id']): ?>
                                            <form method="POST" action="<?= $baseUrl ?>/admin/usuarios/<?= $usuario['id'] ?>/excluir" class="d-inline">
                                                <?= \App\Helpers\Security::csrfField() ?>
                                                <button type="submit" class="btn btn-outline-danger" data-confirm="Tem certeza que deseja excluir este usuário?"><i class="fas fa-trash"></i></button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhum usuário encontrado</h5>
            </div>
        <?php endif; ?>
    </div>
</div>
