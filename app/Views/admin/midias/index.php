<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-photo-video me-2"></i>Mídias</h4>
    <div>
        <a href="<?= $baseUrl ?>/admin/midias?tipo=imagem" class="btn btn-sm <?= ($tipo ?? '') === 'imagem' ? 'btn-primary' : 'btn-outline-primary' ?>">Imagens</a>
        <a href="<?= $baseUrl ?>/admin/midias?tipo=video" class="btn btn-sm <?= ($tipo ?? '') === 'video' ? 'btn-primary' : 'btn-outline-primary' ?>">Vídeos</a>
        <a href="<?= $baseUrl ?>/admin/midias?tipo=documento" class="btn btn-sm <?= ($tipo ?? '') === 'documento' ? 'btn-primary' : 'btn-outline-primary' ?>">Documentos</a>
        <a href="<?= $baseUrl ?>/admin/midias" class="btn btn-sm btn-outline-secondary">Todos</a>
    </div>
</div>

<!-- Upload Area -->
<div class="card mb-4">
    <div class="card-body">
        <form method="POST" action="<?= $baseUrl ?>/admin/midias/upload" enctype="multipart/form-data" id="uploadForm">
            <?= \App\Helpers\Security::csrfField() ?>
            
            <!-- Drop Zone -->
            <div id="dropZone" class="border border-2 border-dashed rounded-3 p-5 text-center mb-3" style="border-color: #dee2e6 !important; cursor: pointer; transition: all 0.3s;">
                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Arraste os arquivos aqui</h5>
                <p class="text-muted mb-3">ou clique para selecionar</p>
                <input type="file" class="d-none" id="arquivos" name="arquivos[]" multiple accept="image/*,video/*,.pdf">
                <button type="button" class="btn btn-outline-primary" id="btnSelectFiles">
                    <i class="fas fa-folder-open me-2"></i>Selecionar Arquivos
                </button>
            </div>

            <!-- Progress Bar -->
            <div id="uploadProgress" class="d-none mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span>Enviando arquivos...</span>
                    <span id="progressText">0%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" id="progressBar" style="width: 0%"></div>
                </div>
            </div>

            <!-- File List -->
            <div id="fileList" class="mb-3"></div>

            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    Formatoss: PNG, JPG, GIF, SVG, WEBP, MP4, WEBM, PDF. Tamanho máximo: 50MB por arquivo. Seleção múltipla permitida.
                </small>
                <button type="submit" class="btn btn-primary" id="btnUpload" disabled>
                    <i class="fas fa-upload me-2"></i>Enviar Todos
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Media Grid -->
<div class="card">
    <div class="card-body">
        <?php if (!empty($midias)): ?>
            <div class="row g-3">
                <?php foreach ($midias as $midia): ?>
                    <div class="col-md-3 col-lg-2">
                        <div class="card h-100">
                            <?php if ($midia['tipo'] === 'imagem'): ?>
                                <img src="<?= $midia['arquivo'] ?>" class="card-img-top" style="height:140px;object-fit:cover" alt="">
                            <?php elseif ($midia['tipo'] === 'video'): ?>
                                <div class="card-img-top bg-dark d-flex align-items-center justify-content-center" style="height:140px">
                                    <i class="fas fa-play-circle fa-2x text-white"></i>
                                </div>
                            <?php else: ?>
                                <div class="card-img-top bg-danger d-flex align-items-center justify-content-center" style="height:140px">
                                    <i class="fas fa-file-pdf fa-2x text-white"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body p-2">
                                <p class="card-text small text-muted mb-1" title="<?= htmlspecialchars($midia['nome']) ?>">
                                    <?= \App\Helpers\Str::limit($midia['nome'], 25) ?>
                                </p>
                                <small class="text-muted"><?= \App\Helpers\Upload::formatSize($midia['tamanho'] ?? 0) ?></small>
                            </div>
                            <div class="card-footer bg-transparent p-1 text-center">
                                <form method="POST" action="<?= $baseUrl ?>/admin/midias/<?= $midia['id'] ?>/excluir" class="d-inline">
                                    <?= \App\Helpers\Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Excluir este arquivo?"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-photo-video fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhuma mídia encontrada</h5>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('arquivos');
    const fileList = document.getElementById('fileList');
    const btnUpload = document.getElementById('btnUpload');
    const uploadForm = document.getElementById('uploadForm');
    const uploadProgress = document.getElementById('uploadProgress');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');

    // Drag and drop events
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, function() {
            dropZone.classList.add('border-primary');
            dropZone.style.borderColor = '#0d6efd';
            dropZone.style.backgroundColor = '#f8f9fa';
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, function() {
            dropZone.classList.remove('border-primary');
            dropZone.style.borderColor = '#dee2e6';
            dropZone.style.backgroundColor = 'transparent';
        }, false);
    });

    dropZone.addEventListener('drop', function(e) {
        const files = e.dataTransfer.files;
        fileInput.files = files;
        updateFileList(files);
    }, false);

    dropZone.addEventListener('click', function() {
        fileInput.click();
    });

    fileInput.addEventListener('change', function() {
        updateFileList(this.files);
    });

    function updateFileList(files) {
        fileList.innerHTML = '';
        btnUpload.disabled = files.length === 0;

        if (files.length > 0) {
            let html = '<div class="list-group list-group-flush">';
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const icon = file.type.startsWith('image/') ? 'fa-image' :
                            file.type.startsWith('video/') ? 'fa-video' : 'fa-file';
                const size = formatSize(file.size);

                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas ${icon} me-2 text-muted"></i>
                            <span>${file.name}</span>
                            <small class="text-muted ms-2">(${size})</small>
                        </div>
                        <span class="badge bg-secondary" id="status-${i}">Pendente</span>
                    </div>
                `;
            }
            html += '</div>';
            fileList.innerHTML = html;
        }
    }

    function formatSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // AJAX Upload
    uploadForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const files = fileInput.files;

        if (files.length === 0) return;

        btnUpload.disabled = true;
        btnUpload.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enviando...';
        uploadProgress.classList.remove('d-none');

        const xhr = new XMLHttpRequest();

        xhr.upload.addEventListener('progress', function(e) {
            if (e.lengthComputable) {
                const percent = Math.round((e.loaded / e.total) * 100);
                progressBar.style.width = percent + '%';
                progressText.textContent = percent + '%';
            }
        });

        xhr.addEventListener('load', function() {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    window.location.reload();
                } else {
                    alert('Erro: ' + response.message);
                    resetForm();
                }
            } else {
                alert('Erro ao enviar arquivos');
                resetForm();
            }
        });

        xhr.addEventListener('error', function() {
            alert('Erro de conexão');
            resetForm();
        });

        xhr.open('POST', BASE_URL + '/admin/midias/upload-ajax');
        xhr.send(formData);
    });

    function resetForm() {
        btnUpload.disabled = false;
        btnUpload.innerHTML = '<i class="fas fa-upload me-2"></i>Enviar Todos';
        uploadProgress.classList.add('d-none');
        progressBar.style.width = '0%';
        progressText.textContent = '0%';
    }
});
</script>

<style>
.border-dashed {
    border-style: dashed !important;
}
.border-primary {
    border-color: #0d6efd !important;
}
</style>
