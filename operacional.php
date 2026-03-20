<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operacional - BV Fão</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- OneSignal SDK - Código oficial do dashboard -->
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
    <script>
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            await OneSignal.init({
                appId: "97a45edd-6cb7-446d-9f2b-94aeb325bb96",
            });
        });
    </script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            padding: 24px;
            position: relative;
        }
        
        /* Background pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path fill="rgba(255,255,255,0.02)" d="M10,50 L90,50 M50,10 L50,90" stroke="white" stroke-width="0.5"/><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.02)" stroke-width="0.5"/></svg>');
            background-size: 50px 50px;
            pointer-events: none;
        }
        
        .container { max-width: 800px; margin: 0 auto; position: relative; z-index: 1; }
        
        /* Header moderno */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 16px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 16px 24px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .header h1 {
            font-size: 24px;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }
        
        .header h1 i {
            background: linear-gradient(135deg, #f97316, #ef4444);
            padding: 10px;
            border-radius: 14px;
            font-size: 20px;
        }
        
        .logout {
            background: rgba(239, 68, 68, 0.9);
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .logout:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220,38,38,0.3);
        }
        
        /* Container de alertas */
        .alertas-grid {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        
        /* Card de alerta moderno */
        .alerta-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.02);
            animation: fadeInUp 0.5s ease-out;
        }
        
        .alerta-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(0,0,0,0.2);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Cabeçalho do card com gradiente */
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 24px;
            position: relative;
            overflow: hidden;
        }
        
        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 3s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        
        .card-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        
        .alerta-id {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .alerta-id i {
            font-size: 28px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }
        
        .alerta-id h2 {
            color: white;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        
        .status-badge {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            backdrop-filter: blur(8px);
            background: rgba(255,255,255,0.2);
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .status-completa {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        
        .status-incompleta {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        
        /* Corpo do card */
        .card-body {
            padding: 24px;
        }
        
        /* Grid de informações */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }
        
        .info-item {
            background: #f8fafc;
            padding: 12px 16px;
            border-radius: 16px;
            transition: all 0.2s;
        }
        
        .info-item:hover {
            background: #f1f5f9;
            transform: translateX(4px);
        }
        
        .info-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
        }
        
        /* Card de equipa */
        .equipa-card {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            padding: 16px;
            border-radius: 16px;
            margin: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .equipa-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .equipa-info i {
            font-size: 28px;
            color: #d97706;
        }
        
        .equipa-text {
            font-weight: 600;
            color: #92400e;
        }
        
        .equipa-text strong {
            font-size: 20px;
            color: #b45309;
        }
        
        .progresso-bar {
            flex: 1;
            min-width: 150px;
            background: rgba(255,255,255,0.5);
            border-radius: 20px;
            height: 8px;
            overflow: hidden;
        }
        
        .progresso-fill {
            background: linear-gradient(90deg, #f59e0b, #dc2626);
            height: 100%;
            border-radius: 20px;
            transition: width 0.5s ease;
        }
        
        /* Formulário de resposta */
        .form-resposta {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed #e2e8f0;
        }
        
        .campo-resposta {
            margin-bottom: 16px;
        }
        
        .campo-resposta label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #334155;
            font-size: 14px;
        }
        
        .campo-resposta label i {
            margin-right: 6px;
            color: #667eea;
        }
        
        .campo-resposta input,
        .campo-resposta textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.2s;
            background: white;
        }
        
        .campo-resposta input:focus,
        .campo-resposta textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        
        .btn-responder {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            border-radius: 16px;
            padding: 14px 24px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-responder:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16,185,129,0.3);
        }
        
        .btn-responder:disabled {
            background: #94a3b8;
            transform: none;
            cursor: not-allowed;
        }
        
        /* Mensagem de já respondeu */
        .ja-respondeu {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            padding: 20px;
            border-radius: 16px;
            color: #065f46;
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .ja-respondeu i {
            font-size: 24px;
        }
        
        /* Estado vazio */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 24px;
        }
        
        .empty-state i {
            font-size: 64px;
            color: #cbd5e1;
            margin-bottom: 20px;
        }
        
        .empty-state p {
            color: #64748b;
            font-size: 18px;
        }
        
        /* Loading */
        .loading-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 24px;
        }
        
        .loading-state i {
            font-size: 48px;
            color: #667eea;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @media (max-width: 640px) {
            body { padding: 16px; }
            .card-body { padding: 16px; }
            .info-grid { grid-template-columns: 1fr; }
            .equipa-card { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-fire-extinguisher"></i> Área Operacional</h1>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Sair</a>
        </div>
        
        <div id="alertas-container" class="alertas-grid">
            <div class="loading-state">
                <i class="fas fa-spinner fa-pulse"></i>
                <p>A carregar alertas...</p>
            </div>
        </div>
    </div>

    <script>
        let alertasData = [];
        let atualizando = false;
        const container = document.getElementById('alertas-container');
        
        function salvarValoresFormularios() {
            const valores = {};
            document.querySelectorAll('.alerta-card').forEach(card => {
                const alertaId = card.dataset.alertaId;
                if (alertaId) {
                    const tempoInput = card.querySelector(`input[id^="tempo_"]`);
                    const obsTextarea = card.querySelector(`textarea[id^="obs_"]`);
                    if (tempoInput) {
                        valores[alertaId] = {
                            tempo: tempoInput.value,
                            obs: obsTextarea ? obsTextarea.value : ''
                        };
                    }
                }
            });
            return valores;
        }
        
        function restaurarValoresFormularios(valores) {
            document.querySelectorAll('.alerta-card').forEach(card => {
                const alertaId = card.dataset.alertaId;
                if (valores[alertaId]) {
                    const tempoInput = card.querySelector(`input[id^="tempo_"]`);
                    const obsTextarea = card.querySelector(`textarea[id^="obs_"]`);
                    if (tempoInput) tempoInput.value = valores[alertaId].tempo;
                    if (obsTextarea) obsTextarea.value = valores[alertaId].obs;
                }
            });
        }
        
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        
        function renderizarAlertas(alertas, valoresSalvos = null) {
            if (!alertas || alertas.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        <p>Nenhum alerta ativo no momento.</p>
                        <p style="font-size: 14px; margin-top: 8px;">Fique atento, novos alertas aparecerão aqui!</p>
                    </div>
                `;
                return;
            }
            
            let html = '';
            for (const alerta of alertas) {
                const jaRespondeu = alerta.respondeu;
                const countRespostas = alerta.total_respostas;
                const necessarios = alerta.operacionais_necessarios;
                const faltam = necessarios - countRespostas;
                const equipaCompleta = countRespostas >= necessarios;
                const percentual = (countRespostas / necessarios) * 100;
                
                html += `
                    <div class="alerta-card" data-alerta-id="${alerta.id}" style="animation-delay: ${Math.random() * 0.3}s">
                        <div class="card-header">
                            <div class="card-header-content">
                                <div class="alerta-id">
                                    <i class="fas fa-bell"></i>
                                    <h2>ALERTA #${alerta.id}</h2>
                                </div>
                                <div class="status-badge ${equipaCompleta ? 'status-completa' : 'status-incompleta'}">
                                    <i class="fas ${equipaCompleta ? 'fa-check-circle' : 'fa-clock'}"></i>
                                    ${equipaCompleta ? 'Equipa completa' : `Aguardando ${faltam}`}
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-label"><i class="fas fa-fire"></i> TIPO</div>
                                    <div class="info-value">${escapeHtml(alerta.tipo)}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label"><i class="fas fa-map-marker-alt"></i> FREGUESIA</div>
                                    <div class="info-value">${escapeHtml(alerta.freguesia || '-')}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label"><i class="fas fa-location-dot"></i> LOCAL</div>
                                    <div class="info-value">${escapeHtml(alerta.localizacao)}</div>
                                </div>`;
                
                if (alerta.local_detalhe) {
                    html += `
                                <div class="info-item">
                                    <div class="info-label"><i class="fas fa-info-circle"></i> REFERÊNCIA</div>
                                    <div class="info-value">${escapeHtml(alerta.local_detalhe)}</div>
                                </div>`;
                }
                
                html += `
                                <div class="info-item">
                                    <div class="info-label"><i class="fas fa-truck"></i> VIATURA</div>
                                    <div class="info-value">${escapeHtml(alerta.viatura || '-')}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label"><i class="fas fa-users"></i> OPERACIONAIS</div>
                                    <div class="info-value">${necessarios} necessários</div>
                                </div>
                            </div>
                            
                            <div class="equipa-card">
                                <div class="equipa-info">
                                    <i class="fas fa-users"></i>
                                    <div class="equipa-text">
                                        <strong>${countRespostas}</strong> / ${necessarios} operacionais
                                        <span style="font-size: 12px;">• Faltam ${faltam}</span>
                                    </div>
                                </div>
                                <div class="progresso-bar">
                                    <div class="progresso-fill" style="width: ${Math.min(100, percentual)}%"></div>
                                </div>
                            </div>`;
                
                if (jaRespondeu) {
                    html += `
                            <div class="ja-respondeu">
                                <i class="fas fa-check-circle"></i>
                                <div>
                                    <strong>Já respondeste a este alerta</strong>
                                    ${alerta.meu_tempo ? `<br><span style="font-size: 13px;">⏱️ Tempo estimado: ${alerta.meu_tempo} min</span>` : ''}
                                    ${alerta.minhas_obs ? `<br><span style="font-size: 13px;">📝 Observações: ${escapeHtml(alerta.minhas_obs)}</span>` : ''}
                                </div>
                            </div>`;
                } else {
                    html += `
                            <div class="form-resposta">
                                <div class="campo-resposta">
                                    <label><i class="fas fa-hourglass-half"></i> Tempo estimado até chegar ao quartel</label>
                                    <input type="number" id="tempo_${alerta.id}" min="1" step="1" placeholder="Ex: 15 minutos">
                                </div>
                                <div class="campo-resposta">
                                    <label><i class="fas fa-comment"></i> Observações (opcional)</label>
                                    <textarea id="obs_${alerta.id}" rows="2" placeholder="Ex: estou a 10 minutos, já estou a caminho..."></textarea>
                                </div>
                                <button class="btn-responder" onclick="responder(${alerta.id})">
                                    <i class="fas fa-thumbs-up"></i> Estou disponível
                                </button>
                            </div>`;
                }
                
                html += `</div></div>`;
            }
            
            container.innerHTML = html;
            
            if (valoresSalvos) {
                restaurarValoresFormularios(valoresSalvos);
            }
        }
        
        async function carregarAlertas() {
            if (atualizando) return;
            atualizando = true;
            
            try {
                const valoresAtuais = salvarValoresFormularios();
                const response = await fetch("ajax/get_alertas_operacional.php");
                const data = await response.json();
                
                if (data.alertas) {
                    const novoHash = JSON.stringify(data.alertas.map(a => ({id: a.id, respondeu: a.respondeu, total: a.total_respostas})));
                    const hashAtual = JSON.stringify(alertasData.map(a => ({id: a.id, respondeu: a.respondeu, total: a.total_respostas})));
                    
                    if (novoHash !== hashAtual) {
                        alertasData = data.alertas;
                        renderizarAlertas(alertasData, valoresAtuais);
                    } else if (alertasData.length === 0 && data.alertas.length === 0) {
                        // manter
                    } else {
                        atualizarContagens(data.alertas);
                    }
                }
            } catch (err) {
                console.error("Erro ao carregar alertas:", err);
            } finally {
                atualizando = false;
            }
        }
        
        function atualizarContagens(novosAlertas) {
            if (!novosAlertas || novosAlertas.length === 0) return;
            
            const mapaNovos = {};
            novosAlertas.forEach(a => { mapaNovos[a.id] = a; });
            
            document.querySelectorAll('.alerta-card').forEach(card => {
                const alertaId = parseInt(card.dataset.alertaId);
                const novo = mapaNovos[alertaId];
                if (novo) {
                    const equipaDiv = card.querySelector('.equipa-text');
                    const progressoFill = card.querySelector('.progresso-fill');
                    const statusBadge = card.querySelector('.status-badge');
                    
                    if (equipaDiv) {
                        const count = novo.total_respostas;
                        const necessarios = novo.operacionais_necessarios;
                        const faltam = necessarios - count;
                        equipaDiv.innerHTML = `<strong>${count}</strong> / ${necessarios} operacionais <span style="font-size: 12px;">• Faltam ${faltam}</span>`;
                        
                        const percentual = (count / necessarios) * 100;
                        if (progressoFill) progressoFill.style.width = `${Math.min(100, percentual)}%`;
                        
                        const equipaCompleta = count >= necessarios;
                        if (statusBadge) {
                            statusBadge.className = `status-badge ${equipaCompleta ? 'status-completa' : 'status-incompleta'}`;
                            statusBadge.innerHTML = equipaCompleta 
                                ? '<i class="fas fa-check-circle"></i> Equipa completa'
                                : `<i class="fas fa-clock"></i> Aguardando ${faltam}`;
                        }
                    }
                }
            });
        }
        
        async function responder(alerta_id) {
            const tempoInput = document.getElementById('tempo_' + alerta_id);
            const obsTextarea = document.getElementById('obs_' + alerta_id);
            const btn = document.querySelector(`button[onclick="responder(${alerta_id})"]`);
            
            const tempo = tempoInput?.value;
            const obs = obsTextarea?.value;
            
            if (!tempo) {
                alert('Por favor, indique o tempo estimado.');
                tempoInput?.focus();
                return;
            }
            
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> A enviar...';
            }
            
            const formData = new URLSearchParams();
            formData.append('id', alerta_id);
            formData.append('tempo', tempo);
            formData.append('obs', obs || '');
            
            try {
                const response = await fetch("ajax/responder.php", {
                    method: 'POST',
                    body: formData
                });
                const data = await response.text();
                
                const notificacao = document.createElement('div');
                notificacao.style.cssText = `
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    background: #10b981;
                    color: white;
                    padding: 12px 24px;
                    border-radius: 12px;
                    font-weight: 500;
                    z-index: 1000;
                    animation: fadeInUp 0.3s ease;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                `;
                notificacao.innerHTML = `<i class="fas fa-check-circle"></i> ${data}`;
                document.body.appendChild(notificacao);
                setTimeout(() => notificacao.remove(), 3000);
                
                carregarAlertas();
            } catch (err) {
                alert("Erro na comunicação: " + err);
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-thumbs-up"></i> Estou disponível';
                }
            }
        }
        
        carregarAlertas();
        setInterval(carregarAlertas, 8000);
    </script>
</body>
</html>