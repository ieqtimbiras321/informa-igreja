<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-desktop me-2"></i><?= $slide ? 'Editar Slide' : 'Novo Slide' ?></h4>
    <a href="<?= $baseUrl ?>/admin/slides" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/slides/<?= $slide ? $slide['id'] . '/atualizar' : 'salvar' ?>" enctype="multipart/form-data">
            <?= \App\Helpers\Security::csrfField() ?>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de Slide</label>
                        <select class="form-select" id="tipo" name="tipo">
                            <option value="texto" <?= ($slide['tipo'] ?? 'texto') === 'texto' ? 'selected' : '' ?>>Texto</option>
                            <option value="imagem" <?= ($slide['tipo'] ?? '') === 'imagem' ? 'selected' : '' ?>>Imagem</option>
                            <option value="video" <?= ($slide['tipo'] ?? '') === 'video' ? 'selected' : '' ?>>Vídeo</option>
                            <option value="versiculo" <?= ($slide['tipo'] ?? '') === 'versiculo' ? 'selected' : '' ?>>Versículo</option>
                            <option value="mixto" <?= ($slide['tipo'] ?? '') === 'mixto' ? 'selected' : '' ?>>Misto</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="playlist_id" class="form-label">Playlist</label>
                        <select class="form-select" id="playlist_id" name="playlist_id">
                            <option value="">Nenhuma</option>
                            <?php foreach ($playlists as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= ($slide['playlist_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="template_id" class="form-label">Template</label>
                        <select class="form-select" id="template_id" name="template_id">
                            <option value="">Nenhum</option>
                            <?php foreach ($templates as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= ($slide['template_id'] ?? '') == $t['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control" id="titulo" name="titulo" value="<?= htmlspecialchars($slide['titulo'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label for="conteudo" class="form-label">Conteúdo (HTML/Texto)</label>
                <textarea class="form-control" id="conteudo" name="conteudo" rows="4"><?= htmlspecialchars($slide['conteudo'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="imagem" class="form-label">Imagem de Fundo</label>
                        <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="video" class="form-label">Vídeo</label>
                        <input type="file" class="form-control" id="video" name="video" accept="video/*">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="versiculo_id" class="form-label">Versículo</label>
                <select class="form-select" id="versiculo_id" name="versiculo_id">
                    <option value="">Nenhum</option>
                    <?php foreach ($versiculos as $v): ?>
                        <option value="<?= $v['id'] ?>" <?= ($slide['versiculo_id'] ?? '') == $v['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($v['referencia']) ?> - <?= \App\Helpers\Str::limit($v['texto'], 50) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="cor_fundo" class="form-label">Cor de Fundo</label>
                        <input type="color" class="form-control form-control-color" id="cor_fundo" name="cor_fundo" value="<?= $slide['cor_fundo'] ?? '#000000' ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="cor_texto" class="form-label">Cor do Texto</label>
                        <input type="color" class="form-control form-control-color" id="cor_texto" name="cor_texto" value="<?= $slide['cor_texto'] ?? '#ffffff' ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="fonte_tamanho" class="form-label">Tamanho Fonte</label>
                        <input type="number" class="form-control" id="fonte_tamanho" name="fonte_tamanho" value="<?= $slide['fonte_tamanho'] ?? 48 ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="ordem" class="form-label">Ordem</label>
                        <input type="number" class="form-control" id="ordem" name="ordem" value="<?= $slide['ordem'] ?? 0 ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="animacao" class="form-label">Animação</label>
                        <select class="form-select" id="animacao" name="animacao">
                            <?php $animacoes = ['fadeIn', 'fadeInUp', 'fadeInDown', 'fadeInLeft', 'fadeInRight', 'zoomIn', 'bounceIn', 'flipInX']; ?>
                            <?php foreach ($animacoes as $a): ?>
                                <option value="<?= $a ?>" <?= ($slide['animacao'] ?? 'fadeIn') === $a ? 'selected' : '' ?>><?= $a ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="tempo_exibicao" class="form-label">Tempo (seg)</label>
                        <input type="number" class="form-control" id="tempo_exibicao" name="tempo_exibicao" value="<?= $slide['tempo_exibicao'] ?? 10 ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="data_inicio" class="form-label">Data Início</label>
                        <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="<?= $slide['data_inicio'] ?? '' ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="data_fim" class="form-label">Data Fim</label>
                        <input type="date" class="form-control" id="data_fim" name="data_fim" value="<?= $slide['data_fim'] ?? '' ?>">
                    </div>
                </div>
            </div>

            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1" <?= ($slide['ativo'] ?? 1) ? 'checked' : '' ?>>
                <label class="form-check-label" for="ativo">Slide ativo</label>
            </div>

            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Salvar</button>
                <a href="<?= $baseUrl ?>/admin/slides" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
