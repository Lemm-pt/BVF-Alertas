<?php
session_start();
include("includes/db.php");

if ($_SESSION["user"]["tipo"] != "admin") {
    die("Acesso negado");
}

$alerta_id = isset($_GET['alerta_id']) ? (int)$_GET['alerta_id'] : 0;
if ($alerta_id <= 0) {
    die("ID inválido");
}

// Buscar dados do alerta
$alerta_res = $conn->query("SELECT * FROM bvf_alertas_alertas WHERE id = $alerta_id");
$alerta = $alerta_res->fetch_assoc();

// Buscar respostas com dados dos utilizadores
$respostas_res = $conn->query("
    SELECT r.*, u.nome 
    FROM bvf_alertas_respostas r 
    JOIN bvf_alertas_utilizadores u ON r.utilizador_id = u.id 
    WHERE r.alerta_id = $alerta_id 
    ORDER BY r.id
");
?>

<h2>Respostas para o Alerta #<?= $alerta_id ?></h2>

<p><strong>Tipo:</strong> <?= htmlspecialchars($alerta['tipo']) ?></p>
<p><strong>Local:</strong> <?= htmlspecialchars($alerta['localizacao']) ?></p>
<p><strong>Viatura:</strong> <?= htmlspecialchars($alerta['viatura'] ?? '') ?></p>
<p><strong>Operacionais necessários:</strong> <?= $alerta['operacionais_necessarios'] ?></p>

<h3>Lista de Respostas</h3>

<?php if ($respostas_res->num_rows == 0): ?>
    <p>Nenhuma resposta ainda.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Operacional</th>
            <th>Resposta</th>
            <th>Tempo estimado</th>
            <th>Observações</th>
            <th>Data/Hora</th>
        </tr>
        <?php while ($resp = $respostas_res->fetch_assoc()): ?>
        <tr>
            <td><?= $resp['id'] ?></td>
            <td><?= htmlspecialchars($resp['nome']) ?></td>
            <td><?= $resp['resposta'] ?></td>
            <td><?= $resp['tempo_estimado'] ? $resp['tempo_estimado'].' min' : '-' ?></td>
            <td><?= htmlspecialchars($resp['observacoes'] ?? '') ?></td>
            <td><?= $resp['criado_em'] ?? '' ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<br>
<a href="admin.php">Voltar</a>