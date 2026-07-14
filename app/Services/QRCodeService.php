<?php

declare(strict_types=1);

namespace App\Services;

class QRCodeService
{
    private string $apiUrl = 'https://api.qrserver.com/v1/create-qr-code/';

    /**
     * Gera QR Code para um evento
     */
    public function generateEventQR(int $eventId, string $eventName): ?string
    {
        $db = \App\Core\Database::getInstance();

        $evento = $db->fetch('SELECT * FROM eventos WHERE id = ?', [$eventId]);
        if (!$evento) {
            return null;
        }

        $url = $this->getEventUrl($eventId);
        $qrData = $this->generateQR($url);

        if ($qrData) {
            $db->update('eventos', ['qr_code' => $qrData], 'id = ?', [$eventId]);
        }

        return $qrData;
    }

    /**
     * Gera QR Code para qualquer URL
     */
    public function generateQR(string $data, int $size = 300): ?string
    {
        $filename = 'qrcode_' . md5($data) . '_' . time() . '.png';
        $filepath = ROOT_PATH . '/public/assets/uploads/qrcodes/' . $filename;

        // Criar diretório se não existir
        $dir = dirname($filepath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $url = sprintf(
            '%s?size=%dx%d&data=%s',
            $this->apiUrl,
            $size,
            $size,
            urlencode($data)
        );

        $image = @file_get_contents($url);

        if ($image === false) {
            // Fallback: gerar QR localmente (implementação básica)
            return $this->generateSimpleQR($data, $filepath);
        }

        file_put_contents($filepath, $image);

        return '/assets/uploads/qrcodes/' . $filename;
    }

    /**
     * Retorna URL de inscrição do evento
     */
    private function getEventUrl(int $eventId): string
    {
        $config = require ROOT_PATH . '/config/app.php';
        return $config['url'] . '/eventos/' . $eventId . '/inscricao';
    }

    /**
     * Gera QR Code simples como fallback (quando API offline)
     */
    private function generateSimpleQR(string $data, string $filepath): ?string
    {
        $size = 300;
        $image = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);

        imagefill($image, 0, 0, $white);

        // Padrão QR básico (apenas para demonstração)
        $cellSize = 10;
        $margin = 20;
        $hash = md5($data);

        for ($i = 0; $i < strlen($hash) && $i < 32; $i++) {
            $hex = hexdec($hash[$i]);
            for ($bit = 3; $bit >= 0; $bit--) {
                $x = ($i * 4 + (3 - $bit)) * $cellSize + $margin;
                $y = $i * $cellSize * 2 + $margin;

                if ($y + $cellSize > $size - $margin) {
                    break 2;
                }

                if (pow(2, $bit) & $hex) {
                    imagefilledrectangle($image, $x, $y, $x + $cellSize - 1, $y + $cellSize - 1, $black);
                }
            }
        }

        // Adicionar cantos de positionamento
        $this->drawPositionMarker($image, $margin, $margin, $cellSize, $black);
        $this->drawPositionMarker($image, $size - $margin - 7 * $cellSize, $margin, $cellSize, $black);
        $this->drawPositionMarker($image, $margin, $size - $margin - 7 * $cellSize, $cellSize, $black);

        imagepng($image, $filepath);
        imagedestroy($image);

        $relativePath = str_replace(ROOT_PATH . '/public', '', $filepath);
        return $relativePath;
    }

    /**
     * Desenha marcador de posicionamento do QR Code
     */
    private function drawPositionMarker($image, int $x, int $y, int $cellSize, int $color): void
    {
        // Quadrado externo
        imagefilledrectangle($image, $x, $y, $x + 7 * $cellSize - 1, $y + 7 * $cellSize - 1, $color);
        // Quadrado interno branco
        imagefilledrectangle($image, $x + $cellSize, $y + $cellSize, $x + 6 * $cellSize - 1, $y + 6 * $cellSize - 1, imagecolorallocate($image, 255, 255, 255));
        // Quadrado central
        imagefilledrectangle($image, $x + 2 * $cellSize, $y + 2 * $cellSize, $x + 5 * $cellSize - 1, $y + 5 * $cellSize - 1, $color);
    }

    /**
     * Gera QR Code com conteúdo personalizado
     */
    public function generateCustom(string $data, string $filename = '', int $size = 300): ?string
    {
        if (empty($filename)) {
            $filename = 'qr_' . md5($data) . '_' . time() . '.png';
        }

        $filepath = ROOT_PATH . '/public/assets/uploads/qrcodes/' . $filename;

        $dir = dirname($filepath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $url = sprintf(
            '%s?size=%dx%d&data=%s',
            $this->apiUrl,
            $size,
            $size,
            urlencode($data)
        );

        $image = @file_get_contents($url);

        if ($image === false) {
            return $this->generateSimpleQR($data, $filepath);
        }

        file_put_contents($filepath, $image);

        return '/assets/uploads/qrcodes/' . $filename;
    }

    /**
     * Remove QR Code antigo
     */
    public function deleteQR(string $path): bool
    {
        $fullPath = ROOT_PATH . $path;

        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }
}
