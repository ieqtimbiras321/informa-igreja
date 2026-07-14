<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informa Igreja - Tela <?= htmlspecialchars($tela['nome'] ?? 'TV') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Roboto', sans-serif;
            background: #0a0a1a;
            color: #fff;
            overflow: hidden;
            width: 100vw;
            height: 100vh;
        }
        .tv-container {
            width: 100%;
            height: 100%;
            position: relative;
        }
        .slide {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            display: none;
            animation: fadeIn 1s ease-in-out;
        }
        .slide.active { display: flex; }
        .slide-bg {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }
        .slide-content {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            text-align: center;
            background: rgba(0,0,0,0.4);
        }
        .slide-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
        }
        .slide-text {
            font-size: 2rem;
            font-weight: 300;
            max-width: 80%;
            line-height: 1.6;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
        }
        .widgets {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 30px 40px;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
        }
        .widget {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 15px;
            padding: 15px 25px;
            min-width: 200px;
        }
        .widget-clock {
            font-size: 2.5rem;
            font-weight: 700;
        }
        .widget-date {
            font-size: 1rem;
            opacity: 0.8;
        }
        .widget-verse {
            font-style: italic;
            font-size: 1rem;
            max-width: 400px;
        }
        .widget-verse .reference {
            display: block;
            margin-top: 8px;
            font-style: normal;
            font-weight: 600;
            color: #e94560;
        }
        .widget-weather {
            text-align: center;
        }
        .widget-weather i {
            font-size: 2rem;
        }
        .widget-weather .temp {
            font-size: 1.5rem;
            font-weight: 600;
        }
        .screen-info {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 10;
            background: rgba(233,69,96,0.8);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="screen-info">
        <i class="fas fa-tv me-2"></i><?= htmlspecialchars($tela['nome'] ?? 'TV') ?>
    </div>

    <div class="tv-container" id="tvContainer">
        <!-- Slides serão carregados via JavaScript -->
    </div>

    <!-- Widgets -->
    <div class="widgets">
        <div class="widget widget-clock">
            <div id="clock">00:00</div>
            <div class="widget-date" id="date"></div>
        </div>

        <div class="widget widget-verse" id="widgetVerse">
            <div id="verseText">Carregando versículo...</div>
            <span class="reference" id="verseRef"></span>
        </div>

        <div class="widget widget-weather" id="widgetWeather">
            <i class="fas fa-sun" id="weatherIcon"></i>
            <div class="temp" id="weatherTemp">--°C</div>
            <div id="weatherDesc">Clima</div>
        </div>
    </div>

    <script>
        const BASE_URL = '<?= $baseUrl ?>';
        const screenId = '<?= htmlspecialchars($tela['identificador'] ?? $tela['id'] ?? '') ?>';
        const playlistId = '<?= $tela['playlist_id'] ?? '' ?>';

        // Clock
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').textContent = now.toLocaleTimeString('pt-BR', {hour: '2-digit', minute: '2-digit'});
            document.getElementById('date').textContent = now.toLocaleDateString('pt-BR', {weekday: 'long', day: '2-digit', month: 'long', year: 'numeric'});
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Load slides from API
        async function loadSlides() {
            try {
                let url = BASE_URL + '/api/slides';
                if (playlistId) {
                    url += '?playlist_id=' + playlistId;
                }
                const response = await fetch(url);
                const data = await response.json();

                if (data.success && data.data.length > 0) {
                    renderSlides(data.data);
                } else {
                    renderDefaultSlide();
                }
            } catch (error) {
                console.error('Erro ao carregar slides:', error);
                renderDefaultSlide();
            }
        }

        function renderSlides(slides) {
            const container = document.getElementById('tvContainer');
            container.innerHTML = '';

            slides.forEach((slide, index) => {
                const div = document.createElement('div');
                div.className = 'slide' + (index === 0 ? ' active' : '');
                div.style.animationName = slide.animacao || 'fadeIn';

                let content = '';
                if (slide.imagem) {
                    content += `<img src="${slide.imagem}" class="slide-bg" alt="">`;
                }
                content += `<div class="slide-content">`;
                if (slide.titulo) {
                    content += `<h1 class="slide-title">${slide.titulo}</h1>`;
                }
                if (slide.conteudo) {
                    content += `<div class="slide-text">${slide.conteudo}</div>`;
                }
                if (slide.versiculo_texto) {
                    content += `<div class="slide-text">${slide.versiculo_texto}</div>`;
                    content += `<div style="margin-top:15px;font-size:1.2rem;color:#e94560">— ${slide.versiculo_referencia}</div>`;
                }
                content += `</div>`;

                div.innerHTML = content;
                container.appendChild(div);
            });

            // Rotation
            startRotation(slides);
        }

        function startRotation(slides) {
            let currentIndex = 0;
            const slideElements = document.querySelectorAll('.slide');
            const interval = <?= ($tela['intervalo_slide'] ?? 10) * 1000 ?>;

            setInterval(() => {
                slideElements[currentIndex].classList.remove('active');
                currentIndex = (currentIndex + 1) % slideElements.length;
                slideElements[currentIndex].classList.add('active');
            }, interval);
        }

        function renderDefaultSlide() {
            const container = document.getElementById('tvContainer');
            container.innerHTML = `
                <div class="slide active" style="background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);">
                    <div class="slide-content">
                        <h1 class="slide-title">Bem-vindo à Igreja</h1>
                        <div class="slide-text">Informa Igreja - Sistema de Comunicação Digital</div>
                    </div>
                </div>
            `;
        }

        // Load verse
        async function loadVerse() {
            try {
                const response = await fetch(BASE_URL + '/api/versiculos/aleatorio');
                const data = await response.json();
                if (data.success && data.data) {
                    document.getElementById('verseText').textContent = `"${data.data.texto}"`;
                    document.getElementById('verseRef').textContent = `— ${data.data.referencia}`;
                }
            } catch (error) {
                console.error('Erro ao carregar versículo:', error);
            }
        }

        // Heartbeat for monitoring
        async function sendHeartbeat() {
            try {
                await fetch(BASE_URL + '/api/tv/heartbeat', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({identificador: screenId})
                });
            } catch (error) {
                console.error('Erro no heartbeat:', error);
            }
        }

        // Init
        loadSlides();
        loadVerse();
        setInterval(loadVerse, 300000);
        sendHeartbeat();
        setInterval(sendHeartbeat, 60000);
    </script>
</body>
</html>