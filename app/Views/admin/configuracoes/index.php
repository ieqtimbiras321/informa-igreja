<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-cog me-2"></i>Configurações</h4>
</div>

<form method="POST" action="<?= $baseUrl ?>/admin/configuracoes/salvar">
    <?= \App\Helpers\Security::csrfField() ?>

    <div class="row g-4">
        <!-- Dados da Igreja -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-church me-2"></i>Dados da Igreja</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nome da Igreja</label>
                        <input type="text" class="form-control" name="nome_igreja" value="<?= htmlspecialchars($configuracoes['nome_igreja'] ?? '') ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Telefone</label>
                                <input type="text" class="form-control" name="telefone" value="<?= htmlspecialchars($configuracoes['telefone'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">WhatsApp</label>
                                <input type="text" class="form-control" name="whatsapp" value="<?= htmlspecialchars($configuracoes['whatsapp'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Endereço</label>
                        <input type="text" class="form-control" name="endereco" value="<?= htmlspecialchars($configuracoes['endereco'] ?? '') ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Cidade</label>
                                <input type="text" class="form-control" name="cidade" value="<?= htmlspecialchars($configuracoes['cidade'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Estado</label>
                                <input type="text" class="form-control" name="estado" value="<?= htmlspecialchars($configuracoes['estado'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Redes Sociais -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-share-alt me-2"></i>Redes Sociais</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-instagram me-2"></i>Instagram</label>
                        <input type="text" class="form-control" name="instagram" value="<?= htmlspecialchars($configuracoes['instagram'] ?? '') ?>" placeholder="@usuario">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-facebook me-2"></i>Facebook</label>
                        <input type="text" class="form-control" name="facebook" value="<?= htmlspecialchars($configuracoes['facebook'] ?? '') ?>" placeholder="URL da página">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-youtube me-2"></i>YouTube</label>
                        <input type="text" class="form-control" name="youtube" value="<?= htmlspecialchars($configuracoes['youtube'] ?? '') ?>" placeholder="URL do canal">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-globe me-2"></i>Site</label>
                        <input type="text" class="form-control" name="website" value="<?= htmlspecialchars($configuracoes['website'] ?? '') ?>" placeholder="https://">
                    </div>
                </div>
            </div>
        </div>

        <!-- Configurações da TV -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-tv me-2"></i>Configurações da TV</h6>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="mostrar_relogio" name="mostrar_relogio" value="true" <?= ($configuracoes['mostrar_relogio'] ?? 'true') === 'true' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="mostrar_relogio">Mostrar relógio</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="mostrar_clima" name="mostrar_clima" value="true" <?= ($configuracoes['mostrar_clima'] ?? 'true') === 'true' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="mostrar_clima">Mostrar clima</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="mostrar_versiculo" name="mostrar_versiculo" value="true" <?= ($configuracoes['mostrar_versiculo'] ?? 'true') === 'true' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="mostrar_versiculo">Mostrar versículo do dia</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="mostrar_agenda" name="mostrar_agenda" value="true" <?= ($configuracoes['mostrar_agenda'] ?? 'true') === 'true' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="mostrar_agenda">Mostrar agenda</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="mostrar_noticias" name="mostrar_noticias" value="true" <?= ($configuracoes['mostrar_noticias'] ?? 'true') === 'true' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="mostrar_noticias">Mostrar notícias</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="mostrar_redes_sociais" name="mostrar_redes_sociais" value="true" <?= ($configuracoes['mostrar_redes_sociais'] ?? 'true') === 'true' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="mostrar_redes_sociais">Mostrar redes sociais</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tempo padrão do slide (segundos)</label>
                        <input type="number" class="form-control" name="tempo_slide_padrao" value="<?= $configuracoes['tempo_slide_padrao'] ?? 10 ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cidade para clima</label>
                        <input type="text" class="form-control" name="cidade_clima" value="<?= htmlspecialchars($configuracoes['cidade_clima'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Modo Emergência -->
        <div class="col-lg-6">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Modo Emergência</h6>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="modo_emergencia" name="modo_emergencia" value="true" <?= ($configuracoes['modo_emergencia'] ?? 'false') === 'true' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="modo_emergencia"><strong>Ativar modo emergência</strong></label>
                    </div>
                    <p class="text-muted small">Quando ativado, todas as telas exibirão apenas a mensagem de emergência.</p>
                    <div class="mb-3">
                        <label class="form-label">Mensagem de Emergência</label>
                        <textarea class="form-control" name="mensagem_emergencia" rows="3" placeholder="Digite a mensagem que será exibida em todas as telas..."><?= htmlspecialchars($configuracoes['mensagem_emergencia'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Salvar Configurações</button>
    </div>
</form>
