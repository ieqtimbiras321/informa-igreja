<?php

declare(strict_types=1);

/**
 * Informa Igreja - TV Player com Modo Kiosk
 * 
 * Esta página é projetada para ser aberta em modo kiosk em TVs e monitores.
 * Use Chrome em modo kiosk: chrome --kiosk http://localhost/informa-igreja/public/tv/kiosk
 */

use App\Services\SlideScheduler;
use App\Services\WeatherService;

$scheduler = new SlideScheduler();
$weather = new WeatherService();

$igrejaId = 1;
$config = $scheduler->getTVConfig($igrejaId);

// Verificar modo emergência
$isEmergency = $scheduler->isEmergencyMode($igrejaId);
$emergencyMessage = $scheduler->getEmergencyMessage($igrejaId);

// Buscar dados
$slides = $scheduler->getActiveSlides($igrejaId);
$versiculo = $scheduler->getRandomVerse($igrejaId);
$weatherData = $weather->getCurrentWeather();
$cultos = $scheduler->getTodayServices($igrejaId);
$eventos = $scheduler->getUpcomingEvents($igrejaId, 3);

// Se não houver slides, usar mensagem padrão
if (empty($slides)) {
    $slides = [[
        'titulo' => 'Bem-vindo',
        'conteudo' => 'Informa Igreja - Sistema de Comunicação Digital',
        'cor_fundo' => '#1a1a2e',
        'cor_texto' => '#ffffff',
        'animacao' => 'fadeIn',
    ]];
}
?>
<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <title>Informa Igreja - TV</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: 'Roboto', sans-serif;
            background: #000;
            cursor: none;
        }

        /* Kiosk Mode - Hide everything */
        ::-webkit-scrollbar { display: none; }
        ::-webkit-scrollbar-track { display: none; }
        ::-webkit-scrollbar-thumb { display: none; }

        .tv-container {
            width: 100vw;
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        /* Slides */
        .slide {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            display: none;
            opacity: 0;
        }

        .slide.active {
            display: flex;
            opacity: 1;
        }

        .slide-bg {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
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
            padding: 80px;
            text-align: center;
        }

        .slide-title {
            font-size: 5rem;
            font-weight: 700;
            margin-bottom: 30px;
            text-shadow: 3px 3px 10px rgba(0,0,0,0.5);
            animation: slideUp 1s ease-out;
        }

        .slide-text {
            font-size: 2.5rem;
            font-weight: 300;
            max-width: 80%;
            line-height: 1.6;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.5);
            animation: slideUp 1.2s ease-out;
        }

        /* Emergency Mode */
        .emergency-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: linear-gradient(135deg, #c0392b, #e74c3c);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            flex-direction: column;
            text-align: center;
            padding: 60px;
        }

        .emergency-overlay.active {
            display: flex;
            animation: pulse 2s infinite;
        }

        .emergency-icon {
            font-size: 8rem;
            color: #fff;
            margin-bottom: 30px;
            animation: bounce 1s infinite;
        }

        .emergency-title {
            font-size: 4rem;
            color: #fff;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .emergency-text {
            font-size: 2.5rem;
            color: #fff;
            max-width: 80%;
        }

        /* Widgets */
        .widgets-bottom {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 100;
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
            padding: 20px 30px;
            min-width: 220px;
        }

        .widget-clock {
            font-size: 3rem;
            font-weight: 700;
            color: #fff;
        }

        .widget-date {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.8);
            text-transform: capitalize;
        }

        .widget-verse {
            font-style: italic;
            font-size: 1.1rem;
            color: #fff;
            max-width: 450px;
        }

        .widget-verse .reference {
            display: block;
            margin-top: 10px;
            font-style: normal;
            font-weight: 600;
            color: #e94560;
        }

        .widget-weather {
            text-align: center;
            color: #fff;
        }

        .widget-weather i {
            font-size: 2.5rem;
            color: #f39c12;
        }

        .widget-weather .temp {
            font-size: 2rem;
            font-weight: 600;
        }

        .widget-weather .desc {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.7);
            text-transform: capitalize;
        }

        /* Sidebar Info */
        .widgets-sidebar {
            position: fixed;
            right: 0;
            top: 0;
            bottom: 0;
            z-index: 100;
            width: 350px;
            background: linear-gradient(to left, rgba(0,0,0,0.8), transparent);
            padding: 100px 30px 30px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .sidebar-item {
            background: rgba(255,255,255,0.08);
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 15px;
            color: #fff;
        }

        .sidebar-item h6 {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 8px;
        }

        .sidebar-item p {
            font-size: 1rem;
            margin: 0;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <!-- Emergency Overlay -->
    <div class="emergency-overlay" id="emergencyOverlay">
        <i class="fas fa-exclamation-triangle emergency-icon"></i>
        <h1 class="emergency-title">ATENÇÃO</h1>
        <p class="emergency-text" id="emergencyText"></p>
    </div>

    <!-- TV Container -->
    <div class="tv-container" id="tvContainer"></div>

    <!-- Sidebar -->
    <div class="widgets-sidebar" id="widgetsSidebar">
        <?php if (!empty($cultos)): ?>
            <div class="sidebar-item">
                <h6><i class="fas fa-church me-2"></i>Cultos de Hoje</h6>
                <?php foreach ($cultos as $culto): ?>
                    <p><?= date('H:i', strtotime($culto['hora_inicio'])) ?> - <?= htmlspecialchars($culto['nome']) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($eventos)): ?>
            <div class="sidebar-item">
                <h6><i class="fas fa-calendar me-2"></i>Próximos Eventos</h6>
                <?php foreach ($eventos as $evento): ?>
                    <p><?= date('d/m', strtotime($evento['data'])) ?> - <?= htmlspecialchars($evento['nome']) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Widgets Bottom -->
    <div class="widgets-bottom">
        <div class="widget widget-clock">
            <div id="clock">00:00</div>
            <div class="widget-date" id="date"></div>
        </div>

        <div class="widget widget-verse" id="widgetVerse">
            <div id="verseText"><?= $versiculo ? htmlspecialchars($versiculo['texto']) : '' ?></div>
            <span class="reference" id="verseRef"><?= $versiculo ? htmlspecialchars($versiculo['referencia']) : '' ?></span>
        </div>

        <div class="widget widget-weather">
            <i class="fas <?= $weatherData['icone'] ?>" id="weatherIcon"></i>
            <div class="temp" id="weatherTemp"><?= $weatherData['temperatura'] ?>°C</div>
            <div class="desc" id="weatherDesc"><?= htmlspecialchars($weatherData['descricao']) ?></div>
        </div>
    </div>

    <script>
        const BASE_URL = '<?= $baseUrl ?>';
        // Emergency Mode
        const isEmergency = <?= $isEmergency ? 'true' : 'false' ?>;
        const emergencyMessage = <?= json_encode($emergencyMessage) ?>;

        if (isEmergency && emergencyMessage) {
            document.getElementById('emergencyOverlay').classList.add('active');
            document.getElementById('emergencyText').textContent = emergencyMessage;
        }

        // Clock
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').textContent = now.toLocaleTimeString('pt-BR', {hour: '2-digit', minute: '2-digit'});
            document.getElementById('date').textContent = now.toLocaleDateString('pt-BR', {weekday: 'long', day: '2-digit', month: 'long', year: 'numeric'});
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Slides
        const slidesData = <?= json_encode($slides) ?>;
        let currentSlide = 0;
        const container = document.getElementById('tvContainer');

        function renderSlide(slide, index) {
            const div = document.createElement('div');
            div.className = 'slide';
            div.id = 'slide-' + index;

            let content = '';
            if (slide.imagem) {
                content += `<img src="${slide.imagem}" class="slide-bg" alt="">`;
            }

            const bgColor = slide.cor_fundo || '#1a1a2e';
            const textColor = slide.cor_texto || '#ffffff';

            content += `<div class="slide-content" style="background:${bgColor};">`;

            if (slide.titulo) {
                content += `<h1 class="slide-title" style="color:${textColor}">${slide.titulo}</h1>`;
            }

            if (slide.conteudo) {
                content += `<div class="slide-text" style="color:${textColor}">${slide.conteudo}</div>`;
            }

            if (slide.versiculo_texto) {
                content += `<div class="slide-text" style="color:${textColor}">"${slide.versiculo_texto}"</div>`;
                content += `<div style="margin-top:20px;font-size:1.5rem;color:#e94560">— ${slide.versiculo_referencia}</div>`;
            }

            content += '</div>';
            div.innerHTML = content;
            container.appendChild(div);
        }

        // Render all slides
        slidesData.forEach((slide, index) => renderSlide(slide, index));

        // Show first slide
        const allSlides = document.querySelectorAll('.slide');
        if (allSlides.length > 0) {
            allSlides[0].classList.add('active');
        }

        // Rotate slides
        function nextSlide() {
            if (allSlides.length <= 1) return;

            allSlides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % allSlides.length;
            allSlides[currentSlide].classList.add('active');
        }

        const slideTime = <?= ($config['tempo_slide_padrao'] ?? 10) * 1000 ?>;
        setInterval(nextSlide, slideTime);

        // Auto-refresh from API
        async function refreshContent() {
            try {
                const response = await fetch(BASE_URL + '/api/slides?igreja_id=<?= $igrejaId ?>');
                const data = await response.json();
                if (data.success && data.data.length > 0) {
                    // Reload page to get fresh content
                    location.reload();
                }
            } catch (e) {
                console.log('Refresh error:', e);
            }
        }

        setInterval(refreshContent, 300000); // 5 minutes

        // Heartbeat for screen monitoring
        async function sendHeartbeat() {
            try {
                await fetch(BASE_URL + '/api/tv/heartbeat?screen=<?= urlencode($_GET['screen'] ?? 'default') ?>');
            } catch (e) {
                console.log('Heartbeat error:', e);
            }
        }

        setInterval(sendHeartbeat, 30000); // 30 seconds
    </script>
</body>
</html>
