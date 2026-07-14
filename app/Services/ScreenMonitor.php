<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class ScreenMonitor
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Registra acesso de uma tela
     */
    public function registerAccess(string $identifier, ?string $ip = null): bool
    {
        $tela = $this->db->fetch(
            'SELECT id FROM telas WHERE identificador = ?',
            [$identifier]
        );

        if (!$tela) {
            // Criar tela automaticamente
            $this->db->insert('telas', [
                'igreja_id' => 1,
                'nome' => 'TV ' . $identifier,
                'identificador' => $identifier,
                'status' => 'online',
                'ultimo_acesso' => date('Y-m-d H:i:s'),
                'ip' => $ip ?? $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } else {
            $this->db->update('telas', [
                'status' => 'online',
                'ultimo_acesso' => date('Y-m-d H:i:s'),
                'ip' => $ip ?? $_SERVER['REMOTE_ADDR'] ?? null,
            ], 'id = ?', [$tela['id']]);
        }

        return true;
    }

    /**
     * Marca tela como offline (chamado por cron ou heartbeat)
     */
    public function markOffline(int $minutesThreshold = 5): int
    {
        $threshold = date('Y-m-d H:i:s', strtotime("-{$minutesThreshold} minutes"));

        return $this->db->update(
            'telas',
            ['status' => 'offline'],
            'status = ? AND ultimo_acesso < ?',
            ['online', $threshold]
        );
    }

    /**
     * Retorna todas as telas
     */
    public function getAllScreens(int $igrejaId): array
    {
        return $this->db->fetchAll(
            'SELECT t.*, p.nome as playlist_nome
             FROM telas t
             LEFT JOIN playlists p ON t.playlist_id = p.id
             WHERE t.igreja_id = ?
             ORDER BY t.nome',
            [$igrejaId]
        );
    }

    /**
     * Retorna status das telas
     */
    public function getScreenStatus(int $igrejaId): array
    {
        $total = $this->db->count('telas', 'igreja_id = ?', [$igrejaId]);
        $online = $this->db->count('telas', 'igreja_id = ? AND status = ?', [$igrejaId, 'online']);
        $offline = $total - $online;

        return [
            'total' => $total,
            'online' => $online,
            'offline' => $offline,
        ];
    }

    /**
     * Atualiza playlist de uma tela
     */
    public function updateScreenPlaylist(string $identifier, int $playlistId): bool
    {
        $result = $this->db->update(
            'telas',
            ['playlist_id' => $playlistId],
            'identificador = ?',
            [$identifier]
        );

        return $result > 0;
    }

    /**
     * Retorna tela por identificador
     */
    public function getScreen(string $identifier): ?array
    {
        return $this->db->fetch(
            'SELECT t.*, p.nome as playlist_nome
             FROM telas t
             LEFT JOIN playlists p ON t.playlist_id = p.id
             WHERE t.identificador = ?',
            [$identifier]
        );
    }

    /**
     * Cria nova tela
     */
    public function createScreen(array $data): string
    {
        return $this->db->insert('telas', $data);
    }

    /**
     * Atualiza tela
     */
    public function updateScreen(int $id, array $data): int
    {
        return $this->db->update('telas', $data, 'id = ?', [$id]);
    }

    /**
     * Remove tela
     */
    public function deleteScreen(int $id): int
    {
        return $this->db->delete('telas', 'id = ?', [$id]);
    }

    /**
     * Retorna versão do player
     */
    public function getPlayerVersion(): string
    {
        $config = require ROOT_PATH . '/config/app.php';
        return $config['version'] ?? '1.0.0';
    }
}
