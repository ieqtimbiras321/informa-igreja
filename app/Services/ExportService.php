<?php

declare(strict_types=1);

namespace App\Services;

class ExportService
{
    public function exportCsv(array $data, string $filename, array $headers = []): void
    {
        if (empty($data)) {
            return;
        }

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');

        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        if (!empty($headers)) {
            fputcsv($output, $headers, ';');
        } else {
            fputcsv($output, array_keys($data[0]), ';');
        }

        foreach ($data as $row) {
            $cleanRow = [];
            foreach ($row as $value) {
                $cleanRow[] = is_string($value) ? strip_tags($value) : $value;
            }
            fputcsv($output, $cleanRow, ';');
        }

        fclose($output);
        exit;
    }

    public function exportExcel(array $data, string $filename, array $headers = []): void
    {
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office"
              xmlns:x="urn:schemas-microsoft-com:office:excel"
              xmlns="http://www.w3.org/TR/REC-html40">';
        echo '<head><meta charset="UTF-8"></head>';
        echo '<body>';
        echo '<table border="1">';

        if (!empty($headers)) {
            echo '<tr>';
            foreach ($headers as $header) {
                echo '<th style="background:#e94560;color:#fff;font-weight:bold;">' . htmlspecialchars($header) . '</th>';
            }
            echo '</tr>';
        } else {
            echo '<tr>';
            foreach (array_keys($data[0] ?? []) as $key) {
                echo '<th style="background:#e94560;color:#fff;font-weight:bold;">' . htmlspecialchars(ucfirst(str_replace('_', ' ', $key))) . '</th>';
            }
            echo '</tr>';
        }

        foreach ($data as $row) {
            echo '<tr>';
            foreach ($row as $value) {
                $cleanValue = is_string($value) ? strip_tags($value) : ($value ?? '');
                echo '<td>' . htmlspecialchars((string) $cleanValue) . '</td>';
            }
            echo '</tr>';
        }

        echo '</table></body></html>';
        exit;
    }

    public function generateHtmlReport(string $title, array $data, array $columns): string
    {
        $html = '<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <title>' . htmlspecialchars($title) . '</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { color: #1a1a2e; border-bottom: 2px solid #e94560; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #1a1a2e; color: #fff; padding: 12px; text-align: left; }
        td { padding: 10px 12px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .header { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .date { color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>' . htmlspecialchars($title) . '</h1>
        <div class="date">Gerado em: ' . date('d/m/Y H:i') . '</div>
    </div>
    <table>';

        $html .= '<tr>';
        foreach ($columns as $key => $label) {
            $html .= '<th>' . htmlspecialchars($label) . '</th>';
        }
        $html .= '</tr>';

        foreach ($data as $row) {
            $html .= '<tr>';
            foreach ($columns as $key => $label) {
                $value = $row[$key] ?? '';
                $html .= '<td>' . htmlspecialchars((string) $value) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</table></body></html>';

        return $html;
    }
}