<?php
session_start();
include("includes/db.php");

if ($_SESSION["user"]["tipo"] != "admin") {
    die("Acesso negado");
}

// Processar criação de alerta
// Processar criação de alerta
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['criar'])) {
    $tipo = $_POST['tipo'];
    $local = $_POST['local'];
    $freguesia = $_POST['freguesia'];
    $local_detalhe = $_POST['local_detalhe'];
    $viatura = $_POST['viatura'];
    $necessarios = (int)$_POST['necessarios'];

    $stmt = $conn->prepare("INSERT INTO bvf_alertas_alertas (tipo, localizacao, freguesia, local_detalhe, viatura, operacionais_necessarios) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $tipo, $local, $freguesia, $local_detalhe, $viatura, $necessarios);
    
    if ($stmt->execute()) {
        $novo_id = $stmt->insert_id;
        
        // Enviar notificação OneSignal
        $ch = curl_init();
        $postData = [
            'alerta_id' => $novo_id,
            'tipo' => $tipo,
            'local' => $local
        ];
        
        curl_setopt($ch, CURLOPT_URL, "ajax/enviar_notificacao.php");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        
        $resultado = curl_exec($ch);
        curl_close($ch);
        
        $mensagem_sucesso = "Alerta criado com sucesso! Notificações enviadas.";
    } else {
        $mensagem_erro = "Erro ao criar alerta: " . $stmt->error;
    }
    $stmt->close();
}

// Processar edição de alerta
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar'])) {
    $alerta_id = (int)$_POST['alerta_id'];
    $estado = $_POST['estado'];
    $recursos_adicionais = $_POST['recursos_adicionais'];
    $necessarios = (int)$_POST['necessarios'];
    
    $stmt = $conn->prepare("UPDATE bvf_alertas_alertas SET estado = ?, recursos_adicionais = ?, operacionais_necessarios = ? WHERE id = ?");
    $stmt->bind_param("ssii", $estado, $recursos_adicionais, $necessarios, $alerta_id);
    $stmt->execute();
    $stmt->close();
    
    $mensagem_sucesso = "Alerta atualizado com sucesso!";
}

// Buscar alertas
$estado_filtro = isset($_GET['estado']) ? $_GET['estado'] : '';
$where = "";
if ($estado_filtro && $estado_filtro != 'todos') {
    $where = "WHERE a.estado = '$estado_filtro'";
}

$result = $conn->query("
    SELECT a.*, COUNT(r.id) as total_respostas,
           AVG(r.tempo_estimado) as media_tempo_estimado
    FROM bvf_alertas_alertas a 
    LEFT JOIN bvf_alertas_respostas r ON a.id = r.alerta_id 
    $where
    GROUP BY a.id 
    ORDER BY 
        CASE a.estado 
            WHEN 'ativo' THEN 1 
            WHEN 'em_curso' THEN 2 
            WHEN 'em_resolucao' THEN 3 
            WHEN 'conclusao' THEN 4 
        END,
        a.criado_em DESC
");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - BV Fão</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            padding: 30px 20px;
            color: #333;
        }
        .container { max-width: 1400px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
        h1 { font-size: 28px; display: flex; align-items: center; gap: 10px; }
        .btn-sair { background: #e53e3e; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; }
        .card { background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 25px; margin-bottom: 30px; }
        h2 { font-size: 22px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #2d3748; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #4a5568; }
        .form-group input, .form-group select, .form-group textarea { padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px; font-family: 'Inter', sans-serif; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #667eea; }
        button { background: #667eea; color: white; border: none; border-radius: 10px; padding: 12px 25px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
        button:hover { background: #5a67d8; }
        
        /* Filtros - Cores correspondentes aos estados */
        .filtros { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .filtro-btn { 
            padding: 10px 20px; 
            border-radius: 30px; 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: 600;
            transition: all 0.3s;
            background: #edf2f7;
            color: #4a5568;
        }
        .filtro-btn.ativo { 
            background: #667eea; 
            color: white; 
            box-shadow: 0 2px 8px rgba(102,126,234,0.3);
        }
        .filtro-btn:hover:not(.ativo) { 
            background: #e2e8f0; 
            transform: translateY(-2px);
        }
        
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f7fafc; padding: 14px 12px; text-align: left; font-size: 13px; text-transform: uppercase; color: #4a5568; border-bottom: 2px solid #e2e8f0; }
        td { padding: 14px 12px; border-bottom: 1px solid #edf2f7; vertical-align: middle; }
        
        /* Badges de estado com cores */
        .badge-estado { 
            display: inline-block; 
            padding: 6px 14px; 
            border-radius: 30px; 
            font-size: 12px; 
            font-weight: 600;
            text-align: center;
            min-width: 100px;
        }
        .badge-estado i { margin-right: 6px; }
        
        /* Estado ATIVO */
        .badge-ativo, tr.estado-ativo-row { background-color: #fef5e7; }
        .badge-ativo { color: #c47d2e; border-left: 3px solid #ed8936; background-color: #fef5e7; }
        
        /* Estado EM CURSO */
        .badge-em_curso, tr.estado-em_curso-row { background-color: #ebf8ff; }
        .badge-em_curso { color: #2b6cb0; border-left: 3px solid #4299e1; background-color: #ebf8ff; }
        
        /* Estado EM RESOLUÇÃO */
        .badge-em_resolucao, tr.estado-em_resolucao-row { background-color: #f0fff4; }
        .badge-em_resolucao { color: #2f855a; border-left: 3px solid #48bb78; background-color: #f0fff4; }
        
        /* Estado CONCLUSÃO */
        .badge-conclusao, tr.estado-conclusao-row { background-color: #faf5ff; }
        .badge-conclusao { color: #6b46c1; border-left: 3px solid #9f7aea; background-color: #faf5ff; }
        
        .badge { background: #ebf4ff; color: #5a67d8; font-weight: 600; padding: 5px 10px; border-radius: 20px; font-size: 13px; display: inline-block; }
        .btn-link { background: none; color: #667eea; padding: 5px 10px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; border: none; cursor: pointer; }
        .btn-link:hover { color: #5a67d8; text-decoration: underline; background: none; }
        .progress-bar { background: #e2e8f0; border-radius: 20px; height: 8px; width: 80px; overflow: hidden; }
        .progress-fill { background: #667eea; height: 100%; border-radius: 20px; }
        .btn-editar { background: none; color: #667eea; padding: 5px 10px; font-size: 13px; border: none; cursor: pointer; border-radius: 6px; }
        .btn-editar:hover { background: #ebf4ff; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background: white; border-radius: 16px; padding: 30px; max-width: 500px; width: 90%; }
        .mensagem { background: #c6f6d5; color: #22543d; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
        @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } th, td { font-size: 12px; padding: 10px 8px; } .badge-estado { font-size: 10px; padding: 4px 8px; min-width: 80px; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-shield-alt" style="color:#667eea;"></i> Painel Administrativo</h1>
            <a href="logout.php" class="btn-sair"><i class="fas fa-sign-out-alt"></i> Sair</a>
        </div>

        <?php if (isset($mensagem_sucesso)): ?>
            <div class="mensagem"><i class="fas fa-check-circle"></i> <?= $mensagem_sucesso ?></div>
        <?php endif; ?>

        <!-- Card de criação de alerta -->
        <div class="card">
            <h2><i class="fas fa-plus-circle"></i> Criar Novo Alerta</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Tipo</label>
                        <input type="text" name="tipo" placeholder="Ex: incêndio, acidente..." required>
                    </div>
                    <div class="form-group">
                        <label>Freguesia</label>
                        <input type="text" name="freguesia" placeholder="Ex: Fão, Apúlia..." required>
                    </div>
                    <div class="form-group">
                        <label>Local</label>
                        <input type="text" name="local" placeholder="Ex: Rua Principal, nº 123" required>
                    </div>
                    <div class="form-group">
                        <label>Local detalhado</label>
                        <input type="text" name="local_detalhe" placeholder="Pontos de referência...">
                    </div>
                    <div class="form-group">
                        <label>Viatura</label>
                        <input type="text" name="viatura" placeholder="Ex: VC-12">
                    </div>
                    <div class="form-group">
                        <label>Operacionais necessários</label>
                        <input type="number" name="necessarios" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <button type="submit" name="criar"><i class="fas fa-paper-plane"></i> Criar Alerta</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Filtros por estado com cores -->
        <div class="card">
            <h2><i class="fas fa-filter"></i> Alertas</h2>
            <div class="filtros">
                <a href="?estado=todos" class="filtro-btn <?= $estado_filtro == '' || $estado_filtro == 'todos' ? 'ativo' : '' ?>">
                    <i class="fas fa-list"></i> Todos
                </a>
                <a href="?estado=ativo" class="filtro-btn <?= $estado_filtro == 'ativo' ? 'ativo' : '' ?>">
                    <i class="fas fa-bell" style="color:#ed8936;"></i> Ativo
                </a>
                <a href="?estado=em_curso" class="filtro-btn <?= $estado_filtro == 'em_curso' ? 'ativo' : '' ?>">
                    <i class="fas fa-play" style="color:#4299e1;"></i> Em curso
                </a>
                <a href="?estado=em_resolucao" class="filtro-btn <?= $estado_filtro == 'em_resolucao' ? 'ativo' : '' ?>">
                    <i class="fas fa-tools" style="color:#48bb78;"></i> Em resolução
                </a>
                <a href="?estado=conclusao" class="filtro-btn <?= $estado_filtro == 'conclusao' ? 'ativo' : '' ?>">
                    <i class="fas fa-check-circle" style="color:#9f7aea;"></i> Conclusão
                </a>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ESTADO</th>
                            <th>TIPO</th>
                            <th>FREGUESIA</th>
                            <th>LOCAL</th>
                            <th>VIATURA</th>
                            <th>NECESSÁRIOS</th>
                            <th>RESPOSTAS</th>
                            <th>TEMPO ESTIMADO</th>
                            <th>EQUIPA COMPLETA</th>
                            <th>AÇÕES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): 
                            $equipa_completa = $row['total_respostas'] >= $row['operacionais_necessarios'];
                            $tempo_estimado = $row['media_tempo_estimado'] ? round($row['media_tempo_estimado']) : '-';
                            $estado = $row['estado'];
                            
                            // Definir ícone e cor para cada estado
                            $estado_icones = [
                                'ativo' => ['icon' => 'fa-bell', 'nome' => 'Ativo'],
                                'em_curso' => ['icon' => 'fa-play', 'nome' => 'Em curso'],
                                'em_resolucao' => ['icon' => 'fa-tools', 'nome' => 'Em resolução'],
                                'conclusao' => ['icon' => 'fa-check-circle', 'nome' => 'Conclusão']
                            ];
                            $icone = $estado_icones[$estado]['icon'] ?? 'fa-circle';
                            $nome_estado = $estado_icones[$estado]['nome'] ?? ucfirst(str_replace('_', ' ', $estado));
                        ?>
                        <tr class="estado-<?= $estado ?>-row">
                            <td>
                                <span class="badge-estado badge-<?= $estado ?>">
                                    <i class="fas <?= $icone ?>"></i> <?= $nome_estado ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['tipo']) ?></td>
                            <td><?= htmlspecialchars($row['freguesia'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['localizacao']) ?></td>
                            <td><?= htmlspecialchars($row['viatura'] ?? '-') ?></td>
                            <td><?= $row['operacionais_necessarios'] ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span><?= $row['total_respostas'] . ' / ' . $row['operacionais_necessarios'] ?></span>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?= min(100, ($row['total_respostas']/$row['operacionais_necessarios'])*100) ?>%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= $tempo_estimado != '-' ? $tempo_estimado . ' min' : '-' ?></td>
                            <td>
                                <?php if ($equipa_completa): ?>
                                    <i class="fas fa-check-circle" style="color:#48bb78;"></i> Sim
                                <?php else: ?>
                                    <i class="fas fa-clock" style="color:#ed8936;"></i> Não
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn-editar" onclick="abrirModal(<?= $row['id'] ?>, '<?= addslashes($row['estado']) ?>', <?= $row['operacionais_necessarios'] ?>, '<?= addslashes($row['recursos_adicionais'] ?? '') ?>')">
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                                <a href="ver_respostas.php?id=<?= $row['id'] ?>" class="btn-editar" style="text-decoration:none;">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($result->num_rows == 0): ?>
                        <tr><td colspan="10" style="text-align:center;">Nenhum alerta encontrado.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para editar alerta -->
    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <h2 style="margin-bottom:20px;"><i class="fas fa-edit"></i> Editar Alerta</h2>
            <form method="POST">
                <input type="hidden" name="alerta_id" id="edit_alerta_id">
                <div class="form-group" style="margin-bottom:15px;">
                    <label>Estado</label>
                    <select name="estado" id="edit_estado" required>
                        <option value="ativo">Ativo</option>
                        <option value="em_curso">Em curso</option>
                        <option value="em_resolucao">Em resolução</option>
                        <option value="conclusao">Conclusão</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:15px;">
                    <label>Operacionais necessários</label>
                    <input type="number" name="necessarios" id="edit_necessarios" min="1" required>
                </div>
                <div class="form-group" style="margin-bottom:20px;">
                    <label>Recursos adicionais (requisitar mais meios)</label>
                    <textarea name="recursos_adicionais" id="edit_recursos" rows="3" placeholder="Ex: mais 2 viaturas, equipa de apoio..."></textarea>
                </div>
                <div style="display:flex; gap:10px; justify-content:flex-end;">
                    <button type="button" onclick="fecharModal()" style="background:#cbd5e0; color:#4a5568;">Cancelar</button>
                    <button type="submit" name="editar">Salvar alterações</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModal(id, estado, necessarios, recursos) {
            document.getElementById('edit_alerta_id').value = id;
            document.getElementById('edit_estado').value = estado;
            document.getElementById('edit_necessarios').value = necessarios;
            document.getElementById('edit_recursos').value = recursos;
            document.getElementById('modalEditar').style.display = 'flex';
        }
        
        function fecharModal() {
            document.getElementById('modalEditar').style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('modalEditar')) {
                fecharModal();
            }
        }
    </script>
</body>
</html>