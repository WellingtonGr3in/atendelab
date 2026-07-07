<?php

class DashboardController
{
    private PDO $pdo;

    public function __construct()
    {
        require __DIR__ . '/../../config/database.php';
        $this->pdo = $pdo;
    }

    private function json(array $dados, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    }

    public function resumo(): void
    {
        try {
            $indicadores = [];

            // Conta total de pessoas
            $stmt = $this->pdo->query('SELECT COUNT(*) AS total_pessoas FROM pessoas');
            $indicadores['total_pessoas'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_pessoas'];

            // Conta total de tipos
            $stmt = $this->pdo->query('SELECT COUNT(*) AS total_tipos FROM tipos_atendimentos');
            $indicadores['total_tipos'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_tipos'];

            // Conta total de atendimentos
            $stmt = $this->pdo->query('SELECT COUNT(*) AS total_atendimentos FROM atendimentos');
            $indicadores['total_atendimentos'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_atendimentos'];

            // Puxa os últimos 5 atendimentos recentes
            $sql = 'SELECT a.id, p.nome AS pessoa_nome,
                           t.nome AS tipo_nome,
                           u.nome AS responsavel_nome,
                           a.descricao, a.status,
                           a.data_atendimento, a.horario_atendimento,
                           a.observacao_final
                    FROM atendimentos a
                    INNER JOIN pessoas p ON p.id = a.pessoa_id
                    INNER JOIN tipos_atendimentos t ON t.id = a.tipo_atendimento_id
                    INNER JOIN usuarios u ON u.id = a.usuario_id
                    ORDER BY a.id DESC LIMIT 5';
            
            $atendimentos_recentes = $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

            // Retorna o JSON exigido pela página 11
            $this->json([
                'indicadores' => $indicadores,
                'atendimentos_recentes' => $atendimentos_recentes
            ]);

        } catch (PDOException $e) {
            $this->json(['erro' => 'Erro ao carregar o resumo do dashboard.'], 500);
        }
    }
}