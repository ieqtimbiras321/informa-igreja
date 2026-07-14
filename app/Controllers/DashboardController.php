<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $data = [
            'title' => 'Dashboard',
            'totalAvisos' => $this->db->count('avisos', 'igreja_id = ?', [$igrejaId]),
            'totalEventos' => $this->db->count('eventos', 'igreja_id = ?', [$igrejaId]),
            'totalSlides' => $this->db->count('slides', 'igreja_id = ?', [$igrejaId]),
            'totalUsuarios' => $this->db->count('usuarios', 'igreja_id = ?', [$igrejaId]),
            'totalMidias' => $this->db->count('midias', 'igreja_id = ?', [$igrejaId]),
            'totalPlaylists' => $this->db->count('playlists', 'igreja_id = ?', [$igrejaId]),
            'totalNoticias' => $this->db->count('noticias', 'igreja_id = ?', [$igrejaId]),
            'totalVersiculos' => $this->db->count('versiculos', 'igreja_id = ?', [$igrejaId]),
            'recentAvisos' => $this->db->fetchAll(
                'SELECT * FROM avisos WHERE igreja_id = ? ORDER BY created_at DESC LIMIT 5',
                [$igrejaId]
            ),
            'recentEventos' => $this->db->fetchAll(
                'SELECT * FROM eventos WHERE igreja_id = ? AND data >= CURDATE() ORDER BY data ASC LIMIT 5',
                [$igrejaId]
            ),
            'avisosPorCategoria' => $this->db->fetchAll(
                'SELECT c.nome, COUNT(a.id) as total
                 FROM categorias c
                 LEFT JOIN avisos a ON a.categoria_id = c.id AND a.igreja_id = ?
                 WHERE c.igreja_id = ? AND c.tipo = ?
                 GROUP BY c.id, c.nome
                 ORDER BY total DESC',
                [$igrejaId, $igrejaId, 'aviso']
            ),
            'eventosPorMes' => $this->db->fetchAll(
                'SELECT MONTH(data) as mes, COUNT(*) as total
                 FROM eventos
                 WHERE igreja_id = ? AND YEAR(data) = YEAR(CURDATE())
                 GROUP BY MONTH(data)
                 ORDER BY mes',
                [$igrejaId]
            ),
            'atividadeRecente' => $this->db->fetchAll(
                'SELECT HOUR(created_at) as hora, COUNT(*) as total
                 FROM logs
                 WHERE usuario_id IN (SELECT id FROM usuarios WHERE igreja_id = ?)
                 AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                 GROUP BY HOUR(created_at)
                 ORDER BY hora',
                [$igrejaId]
            ),
        ];

        $this->render('admin.dashboard', $data);
    }
}
