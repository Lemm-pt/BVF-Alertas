<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION["user"])) {
    http_response_code(401);
    echo json_encode(['alertas' => []]);
    exit();
}

$user_id = $_SESSION["user"]["id"];

// Buscar apenas alertas com estado = 'ativo'
$res = $conn->query("SELECT * FROM bvf_alertas_alertas WHERE estado = 'ativo' ORDER BY id DESC");

$alertas = [];

if ($res->num_rows > 0) {
    while ($alerta = $res->fetch_assoc()) {
        $id = $alerta['id'];
        
        // Verificar se o utilizador já respondeu
        $check = $conn->query("SELECT tempo_estimado, observacoes FROM bvf_alertas_respostas WHERE alerta_id = $id AND utilizador_id = $user_id");
        $resposta = $check->fetch_assoc();
        $ja_respondeu = $check->num_rows > 0;
        
        // Contar respostas totais
        $count = $conn->query("SELECT COUNT(*) as total FROM bvf_alertas_respostas WHERE alerta_id = $id")->fetch_assoc();
        
        $alertas[] = [
            'id' => $id,
            'tipo' => $alerta['tipo'],
            'localizacao' => $alerta['localizacao'],
            'freguesia' => $alerta['freguesia'],
            'local_detalhe' => $alerta['local_detalhe'],
            'viatura' => $alerta['viatura'],
            'operacionais_necessarios' => (int)$alerta['operacionais_necessarios'],
            'total_respostas' => (int)$count['total'],
            'respondeu' => $ja_respondeu,
            'meu_tempo' => $ja_respondeu ? $resposta['tempo_estimado'] : null,
            'minhas_obs' => $ja_respondeu ? $resposta['observacoes'] : null
        ];
    }
}

header('Content-Type: application/json');
echo json_encode(['alertas' => $alertas]);
?>