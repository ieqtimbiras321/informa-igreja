<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class SlideScheduler
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Retorna slides válidos para exibição no momento atual
     */
    public function getActiveSlides(int $igrejaId, ?int $playlistId = null): array
    {
        $now = date('Y-m-d');
        $currentTime = date('H:i:s');
        $dayOfWeek = (int) date('w');

        $where = "s.igreja_id = ? AND s.ativo = 1";
        $params = [$igrejaId];

        // Filtro por playlist
        if ($playlistId) {
            $where .= " AND s.playlist_id = ?";
            $params[] = $playlistId;
        }

        // Filtro por data
        $where .= " AND (s.data_inicio IS NULL OR s.data_inicio <= ?)";
        $params[] = $now;
        $where .= " AND (s.data_fim IS NULL OR s.data_fim >= ?)";
        $params[] = $now;

        // Filtro por horário
        $where .= " AND (s.hora_inicio IS NULL OR s.hora_inicio <= ?)";
        $params[] = $currentTime;
        $where .= " AND (s.hora_fim IS NULL OR s.hora_fim >= ?)";
        $params[] = $currentTime;

        // Filtro por dia da semana
        $where .= " AND (s.dias_semana IS NULL OR JSON_CONTAINS(s.dias_semana, ?))";
        $params[] = json_encode($dayOfWeek);

        $sql = "SELECT s.*, 
                       v.texto as versiculo_texto, 
                       v.referencia as versiculo_referencia
                FROM slides s
                LEFT JOIN versiculos v ON s.versiculo_id = v.id
                WHERE {$where}
                ORDER BY s.ordem ASC, s.id ASC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Retorna próximo versículo aleatório para exibição
     */
    public function getRandomVerse(int $igrejaId): ?array
    {
        return $this->db->fetch(
            'SELECT * FROM versiculos WHERE igreja_id = ? AND status = ? ORDER BY RAND() LIMIT 1',
            [$igrejaId, 'ativo']
        );
    }

    /**
     * Retorna avisos ativos para exibição na TV
     */
    public function getActiveNotices(int $igrejaId): array
    {
        $now = date('Y-m-d');

        return $this->db->fetchAll(
            'SELECT a.*, c.nome as categoria_nome, c.cor as categoria_cor
             FROM avisos a
             LEFT JOIN categorias c ON a.categoria_id = c.id
             WHERE a.igreja_id = ? 
             AND a.status = ? 
             AND a.exibir_na_tv = 1
             AND (a.data_inicio IS NULL OR a.data_inicio <= ?)
             AND (a.data_fim IS NULL OR a.data_fim >= ?)
             ORDER BY FIELD(a.prioridade, "urgente", "alta", "normal", "baixa"), a.created_at DESC',
            [$igrejaId, 'publicado', $now, $now]
        );
    }

    /**
     * Retorna próximos eventos para exibição na TV
     */
    public function getUpcomingEvents(int $igrejaId, int $limit = 5): array
    {
        return $this->db->fetchAll(
            'SELECT e.*, c.nome as categoria_nome, c.cor as categoria_cor
             FROM eventos e
             LEFT JOIN categorias c ON e.categoria_id = c.id
             WHERE e.igreja_id = ? 
             AND e.status = ?
             AND e.data >= CURDATE()
             ORDER BY e.data ASC, e.hora ASC
             LIMIT ?',
            [$igrejaId, 'publicado', $limit]
        );
    }

    /**
     * Retorna cultos do dia
     */
    public function getTodayServices(int $igrejaId): array
    {
        $dayOfWeek = (int) date('w');

        return $this->db->fetchAll(
            'SELECT * FROM cultos 
             WHERE igreja_id = ? 
             AND status = ?
             AND dia_semana = ?
             ORDER BY hora_inicio ASC',
            [$igrejaId, 'ativo', $dayOfWeek]
        );
    }

    /**
     * Retorna notícias recentes
     */
    public function getRecentNews(int $igrejaId, int $limit = 3): array
    {
        return $this->db->fetchAll(
            'SELECT titulo, resumo, imagem, data_publicacao
             FROM noticias
             WHERE igreja_id = ?
             AND status = ?
             ORDER BY data_publicacao DESC
             LIMIT ?',
            [$igrejaId, 'publicado', $limit]
        );
    }

    /**
     * Retorna configurações da TV
     */
    public function getTVConfig(int $igrejaId): array
    {
        $configuracoes = $this->db->fetchAll(
            'SELECT chave, valor FROM configuracoes WHERE igreja_id = ?',
            [$igrejaId]
        );

        $config = [];
        foreach ($configuracoes as $c) {
            $config[$c['chave']] = $c['valor'];
        }

        return $config;
    }

    /**
     * Verifica se o modo emergência está ativo
     */
    public function isEmergencyMode(int $igrejaId): bool
    {
        $config = $this->db->fetch(
            'SELECT valor FROM configuracoes WHERE igreja_id = ? AND chave = ?',
            [$igrejaId, 'modo_emergencia']
        );

        return ($config['valor'] ?? 'false') === 'true';
    }

    /**
     * Retorna mensagem de emergência
     */
    public function getEmergencyMessage(int $igrejaId): ?string
    {
        $config = $this->db->fetch(
            'SELECT valor FROM configuracoes WHERE igreja_id = ? AND chave = ?',
            [$igrejaId, 'mensagem_emergencia']
        );

        return $config['valor'] ?: null;
    }
}
