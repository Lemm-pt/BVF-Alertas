<?php
session_start();
include("includes/db.php");

if ($_SESSION["user"]["tipo"] != "admin") {
    die("Acesso negado");
}

$alerta_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($alerta_id <= 0) {
    die("ID inválido");
}

$alerta = $conn->query("SELECT * FROM bvf_alertas_alertas WHERE id = $alerta_id")->fetch_assoc();
if (!$alerta) {
    die("Alerta não encontrado");
}

$respostas = $conn->query("
    SELECT r.*, u.nome 
    FROM bvf_alertas_respostas r 
    JOIN bvf_alertas_utilizadores u ON r.utilizador_id = u.id 
    WHERE r.alerta_id = $alerta_id
    ORDER BY r.criado_em
");

$media_tempo = $conn->query("SELECT AVG(tempo_estimado) as media FROM bvf_alertas_respostas WHERE alerta_id = $alerta_id")->fetch_assoc()['media'];

// Definir cor do cabeçalho baseado no estado
$cores_estado = [
    'ativo' => ['bg' => '#fef5e7', 'border' => '#ed8936', 'icon' => 'fa-bell'],
    'em_curso' => ['bg' => '#ebf8ff', 'border' => '#4299e1', 'icon' => 'fa-play'],
    'em_resolucao' => ['bg' => '#f0fff4', 'border' => '#48bb78', 'icon' => 'fa-tools'],
    'conclusao' => ['bg' => '#faf5ff', 'border' => '#9f7aea', 'icon' => 'fa-check-circle']
];
$cor = $cores_estado[$alerta['estado']] ?? $cores_estado['ativo'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respostas do Alerta #<?= $alerta_id ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; padding: 30px 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .card { background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 20px; }
        h1 { font-size: 28px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        
        /* Cabeçalho com cor do estado */
        .header-estado {
            background: <?= $cor['bg'] ?>;
            border-left: 4px solid <?= $cor['border'] ?>;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        .header-estado h2 {
            color: #2d3748;
            font-size: 20px;
            margin-bottom: 10px;
        }
        .header-estado h2 i {
            color: <?= $cor['border'] ?>;
        }
        
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; background: #f7fafc; padding: 20px; border-radius: 12px; margin-bottom: 30px; }
        .info-item { display: flex; flex-direction: column; }
        .info-label { font-size: 12px; text-transform: uppercase; color: #718096; }
        .info-value { font-size: 18px; font-weight: 600; color: #2d3748; margin-top: 5px; }
        .badge-estado { display: inline-block; padding: 6px 14px; border-radius: 30px; font-size: 13px; font-weight: 600; background: <?= $cor['bg'] ?>; color: <?= $cor['border'] ?>; border-left: 3px solid <?= $cor['border'] ?>; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f7fafc; padding: 14px 12px; text-align: left; border-bottom: 2px solid #e2e8f0; }
        td { padding: 14px 12px; border-bottom: 1px solid #edf2f7; }
        .btn-voltar { display: inline-flex; align-items: center; gap: 8px; background: #667eea; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; margin-top: 20px; }
        .no-data { text-align: center; padding: 30px; color: #718096; }
        @media (max-width: 768px) { th, td { font-size: 12px; padding: 10px 8px; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header-estado">
                <h2><i class="fas <?= $cor['icon'] ?>"></i> Alerta #<?= $alerta_id ?> - <?= ucfirst(str_replace('_', ' ', $alerta['estado'])) ?></h2>
                <span class="badge-estado">
                    <i class="fas <?= $cor['icon'] ?>"></i> Estado: <?= ucfirst(str_replace('_', ' ', $alerta['estado'])) ?>
                </span>
            </div>

            <div class="info-grid">
                <div class="info-item"><span class="info-label">Tipo</span><span class="info-value"><?= htmlspecialchars($alerta['tipo']) ?></span></div>
                <div class="info-item"><span class="info-label">Freguesia</span><span class="info-value"><?= htmlspecialchars($alerta['freguesia'] ?? '-') ?></span></div>
                <div class="info-item"><span class="info-label">Local</span><span class="info-value"><?= htmlspecialchars($alerta['localizacao']) ?></span></div>
                <?php if ($alerta['local_detalhe']): ?>
                <div class="info-item"><span class="info-label">Referência</span><span class="info-value"><?= htmlspecialchars($alerta['local_detalhe']) ?></span></div>
                <?php endif; ?>
                <div class="info-item"><span class="info-label">Viatura</span><span class="info-value"><?= htmlspecialchars($alerta['viatura'] ?? '-') ?></span></div>
                <div class="info-item"><span class="info-label">Operacionais necessários</span><span class="info-value"><?= $alerta['operacionais_necessarios'] ?></span></div>
                <div class="info-item"><span class="info-label">Tempo médio resposta</span><span class="info-value"><?= $media_tempo ? round($media_tempo) . ' min' : '-' ?></span></div>
                <?php if ($alerta['recursos_adicionais']): ?>
                <div class="info-item"><span class="info-label">Recursos adicionais</span><span class="info-value"><?= htmlspecialchars($alerta['recursos_adicionais']) ?></span></div>
                <?php endif; ?>
                <div class="info-item"><span class="info-label">Criado em</span><span class="info-value"><?= date('d/m/Y H:i', strtotime($alerta['criado_em'])) ?></span></div>
            </div>

            <h2 style="margin-bottom: 15px;">Respostas dos Operacionais</h2>
            <?php if ($respostas->num_rows == 0): ?>
                <div class="no-data"><i class="fas fa-inbox" style="font-size: 40px; opacity: 0.5;"></i><p>Nenhuma resposta registada ainda.</p></div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead><tr><th>Operacional</th><th>Tempo estimado</th><th>Observações</th><th>Data/Hora</th></tr></thead>
                        <tbody>
                            <?php while ($r = $respostas->fetch_assoc()): ?>
                            <tr>
                                <td><i class="fas fa-user"></i> <?= htmlspecialchars($r['nome']) ?></td>
                                <td><?= $r['tempo_estimado'] ? $r['tempo_estimado'].' min' : '-' ?></td>
                                <td><?= htmlspecialchars($r['observacoes'] ?? '-') ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($r['criado_em'])) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <a href="admin.php" class="btn-voltar"><i class="fas fa-arrow-left"></i> Voltar</a>
        </div>
    </div>
</body>
</html>