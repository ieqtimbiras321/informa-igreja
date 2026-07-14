<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class BackupService
{
    private Database $db;
    private string $backupPath;
    private string $dbName;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $config = require ROOT_PATH . '/config/database.php';
        $this->dbName = $config['database'];
        $this->backupPath = ROOT_PATH . '/database/backups/';

        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    /**
     * Cria backup completo do banco de dados
     */
    public function createFullBackup(?string $description = null): ?array
    {
        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $this->backupPath . $filename;

        $tables = $this->getAllTables();
        $sql = "-- Informa Igreja Backup\n";
        $sql .= "-- Data: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Descrição: " . ($description ?? 'Backup automático') . "\n\n";
        $sql .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
        $sql .= "SET AUTOCOMMIT = 0;\n";
        $sql .= "START TRANSACTION;\n";
        $sql .= "SET time_zone = \"-03:00\";\n\n";

        foreach ($tables as $table) {
            $sql .= $this->exportTable($table);
        }

        $sql .= "\nCOMMIT;\n";

        $result = file_put_contents($filepath, $sql);

        if ($result === false) {
            return null;
        }

        $filesize = filesize($filepath);

        // Registrar no log de backups
        $this->db->insert('backup_logs', [
            'arquivo' => $filename,
            'tamanho' => $filesize,
            'status' => 'sucesso',
            'observacoes' => $description ?? 'Backup completo',
        ]);

        return [
            'filename' => $filename,
            'filepath' => $filepath,
            'size' => $filesize,
            'size_formatted' => $this->formatSize($filesize),
            'tables' => count($tables),
            'created_at' => date('Y-m-d H:i:s'),
        ];
    }

    /**
     * Cria backup de uma tabela específica
     */
    public function backupTable(string $tableName): ?string
    {
        $filename = "backup_{$tableName}_" . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $this->backupPath . $filename;

        $sql = "-- Backup da tabela: {$tableName}\n";
        $sql .= "-- Data: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= $this->exportTable($tableName);

        $result = file_put_contents($filepath, $sql);

        return $result !== false ? $filename : null;
    }

    /**
     * Restaura backup de um arquivo SQL
     */
    public function restore(string $filename): bool
    {
        $filepath = $this->backupPath . $filename;

        if (!file_exists($filepath)) {
            return false;
        }

        $sql = file_get_contents($filepath);

        if ($sql === false) {
            return false;
        }

        // Dividir em consultas individuais
        $queries = array_filter(
            array_map('trim', explode(';', $sql)),
            fn($q) => !empty($q) && !str_starts_with($q, '--')
        );

        $connection = $this->db->getConnection();

        foreach ($queries as $query) {
            try {
                $connection->exec($query);
            } catch (\Exception $e) {
                $this->db->insert('backup_logs', [
                    'arquivo' => $filename,
                    'status' => 'erro',
                    'observacoes' => 'Erro ao restaurar: ' . $e->getMessage(),
                ]);
                return false;
            }
        }

        $this->db->insert('backup_logs', [
            'arquivo' => $filename,
            'status' => 'sucesso',
            'observacoes' => 'Restauração concluída',
        ]);

        return true;
    }

    /**
     * Lista backups disponíveis
     */
    public function listBackups(): array
    {
        $files = glob($this->backupPath . 'backup_*.sql');
        $backups = [];

        foreach ($files as $file) {
            $filename = basename($file);
            $backups[] = [
                'filename' => $filename,
                'size' => filesize($file),
                'size_formatted' => $this->formatSize(filesize($file)),
                'created_at' => date('Y-m-d H:i:s', filemtime($file)),
            ];
        }

        // Ordenar por data (mais recente primeiro)
        usort($backups, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));

        return $backups;
    }

    /**
     * Remove backup antigo
     */
    public function deleteBackup(string $filename): bool
    {
        $filepath = $this->backupPath . $filename;

        if (!file_exists($filepath)) {
            return false;
        }

        return unlink($filepath);
    }

    /**
     * Remove backups antigos mantendo apenas os N mais recentes
     */
    public function cleanOldBackups(int $keep = 10): int
    {
        $backups = $this->listBackups();
        $deleted = 0;

        if (count($backups) > $keep) {
            $toDelete = array_slice($backups, $keep);

            foreach ($toDelete as $backup) {
                if ($this->deleteBackup($backup['filename'])) {
                    $deleted++;
                }
            }
        }

        return $deleted;
    }

    /**
     * Retorna todas as tabelas do banco
     */
    private function getAllTables(): array
    {
        $result = $this->db->fetchAll("SHOW TABLES");
        return array_column($result, "Tables_in_{$this->dbName}");
    }

    /**
     * Exporta estrutura e dados de uma tabela
     */
    private function exportTable(string $tableName): string
    {
        $sql = "";

        // Estrutura da tabela
        $createTable = $this->db->fetch("SHOW CREATE TABLE {$tableName}");
        if ($createTable) {
            $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
            $sql .= $createTable['Create Table'] . ";\n\n";
        }

        // Dados
        $rows = $this->db->fetchAll("SELECT * FROM `{$tableName}`");

        if (!empty($rows)) {
            $columns = array_keys($rows[0]);
            $columnList = '`' . implode('`, `', $columns) . '`';

            $sql .= "INSERT INTO `{$tableName}` ({$columnList}) VALUES\n";

            $valueRows = [];
            foreach ($rows as $row) {
                $values = array_map(function ($value) {
                    if ($value === null) {
                        return 'NULL';
                    }
                    return "'" . addslashes((string) $value) . "'";
                }, $row);

                $valueRows[] = '(' . implode(', ', $values) . ')';
            }

            $sql .= implode(",\n", $valueRows) . ";\n\n";
        }

        return $sql;
    }

    /**
     * Formata tamanho do arquivo
     */
    private function formatSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
