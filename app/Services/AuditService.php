<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class AuditService
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Registra log de auditoria
     */
    public function log(
        string $action,
        ?string $table = null,
        ?int $recordId = null,
        ?string $details = null,
        ?int $userId = null
    ): bool {
        try {
            $this->db->insert('logs', [
                'usuario_id' => $userId ?? ($_SESSION['user_id'] ?? null),
                'acao' => $action,
                'tabela' => $table,
                'registro_id' => $recordId,
                'detalhes' => $details,
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            ]);

            return true;
        } catch (\Exception $e) {
            error_log("Erro ao registrar log: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Registra login
     */
    public function logLogin(int $userId, bool $success = true): void
    {
        $this->log(
            $success ? 'login_sucesso' : 'login_falha',
            'usuarios',
            $userId,
            $success ? 'Login realizado com sucesso' : 'Tentativa de login falhou'
        );
    }

    /**
     * Registra logout
     */
    public function logLogout(int $userId): void
    {
        $this->log('logout', 'usuarios', $userId, 'Logout realizado');
    }

    /**
     * Registra criação de registro
     */
    public function logCreate(string $table, int $recordId, ?array $data = null): void
    {
        $details = $data ? json_encode($data, JSON_UNESCAPED_UNICODE) : null;

        $this->log('criar', $table, $recordId, $details);
    }

    /**
     * Registra atualização de registro
     */
    public function logUpdate(string $table, int $recordId, ?array $oldData = null, ?array $newData = null): void
    {
        $details = [
            'antes' => $oldData,
            'depois' => $newData,
        ];

        $this->log('atualizar', $table, $recordId, json_encode($details, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Registra exclusão de registro
     */
    public function logDelete(string $table, int $recordId, ?array $data = null): void
    {
        $details = $data ? json_encode($data, JSON_UNESCAPED_UNICODE) : null;

        $this->log('excluir', $table, $recordId, $details);
    }

    /**
     * Registra acesso à API
     */
    public function logApiAccess(string $endpoint, string $method, ?string $ip = null): void
    {
        $this->log('api_acesso', null, null, json_encode([
            'endpoint' => $endpoint,
            'method' => $method,
            'ip' => $ip ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
        ]));
    }

    /**
     * Retorna logs de auditoria
     */
    public function getLogs(
        ?string $action = null,
        ?string $table = null,
        ?int $userId = null,
        ?string $startDate = null,
        ?string $endDate = null,
        int $limit = 100,
        int $offset = 0
    ): array {
        $where = "1=1";
        $params = [];

        if ($action) {
            $where .= " AND l.acao = ?";
            $params[] = $action;
        }

        if ($table) {
            $where .= " AND l.tabela = ?";
            $params[] = $table;
        }

        if ($userId) {
            $where .= " AND l.usuario_id = ?";
            $params[] = $userId;
        }

        if ($startDate) {
            $where .= " AND l.created_at >= ?";
            $params[] = $startDate . ' 00:00:00';
        }

        if ($endDate) {
            $where .= " AND l.created_at <= ?";
            $params[] = $endDate . ' 23:59:59';
        }

        $sql = "SELECT l.*, u.nome as usuario_nome
                FROM logs l
                LEFT JOIN usuarios u ON l.usuario_id = u.id
                WHERE {$where}
                ORDER BY l.created_at DESC
                LIMIT {$limit} OFFSET {$offset}";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Retorna estatísticas de auditoria
     */
    public function getStats(?string $startDate = null, ?string $endDate = null): array
    {
        $where = "1=1";
        $params = [];

        if ($startDate) {
            $where .= " AND created_at >= ?";
            $params[] = $startDate . ' 00:00:00';
        }

        if ($endDate) {
            $where .= " AND created_at <= ?";
            $params[] = $endDate . ' 23:59:59';
        }

        $total = $this->db->fetch(
            "SELECT COUNT(*) as total FROM logs WHERE {$where}",
            $params
        )['total'] ?? 0;

        $porAcao = $this->db->fetchAll(
            "SELECT acao, COUNT(*) as total FROM logs WHERE {$where} GROUP BY acao ORDER BY total DESC",
            $params
        );

        $porTabela = $this->db->fetchAll(
            "SELECT tabela, COUNT(*) as total FROM logs WHERE {$where} AND tabela IS NOT NULL GROUP BY tabela ORDER BY total DESC",
            $params
        );

        $porUsuario = $this->db->fetchAll(
            "SELECT u.nome, COUNT(*) as total FROM logs l LEFT JOIN usuarios u ON l.usuario_id = u.id WHERE {$where} GROUP BY l.usuario_id ORDER BY total DESC LIMIT 10",
            $params
        );

        $porDia = $this->db->fetchAll(
            "SELECT DATE(created_at) as data, COUNT(*) as total FROM logs WHERE {$where} GROUP BY DATE(created_at) ORDER BY data DESC LIMIT 30",
            $params
        );

        return [
            'total' => $total,
            'por_acao' => $porAcao,
            'por_tabela' => $porTabela,
            'por_usuario' => $porUsuario,
            'por_dia' => $porDia,
        ];
    }

    /**
     * Limpa logs antigos
     */
    public function cleanOldLogs(int $daysToKeep = 90): int
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysToKeep} days"));

        $deleted = $this->db->delete('logs', 'created_at < ?', [$cutoffDate]);

        return $deleted;
    }
}
