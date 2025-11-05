<?php
/**
 * MNS Workflow - Arquivo de Teste
 *
 * ATENÇÃO: Este arquivo é apenas para TESTE LOCAL
 * NÃO use em produção!
 *
 * Para testar:
 * 1. Copie este arquivo para a raiz do Perfex
 * 2. Acesse: http://seu-perfex.com/TEST.php
 * 3. Veja os resultados do algoritmo
 * 4. DELETE este arquivo após testar
 */

// Simular ambiente Perfex
define('BASEPATH', true);

// Incluir o helper
require_once(__DIR__ . '/helpers/workflow_helper.php');

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MNS Workflow - Teste de Algoritmo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            text-align: center;
        }

        .header h1 {
            color: #667eea;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
        }

        .test-case {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .test-case h2 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-box {
            padding: 15px;
            border-radius: 8px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
        }

        .info-box label {
            font-weight: bold;
            color: #667eea;
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            text-transform: uppercase;
        }

        .info-box .value {
            font-size: 18px;
            color: #333;
        }

        .info-box .weekday {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        .calculation {
            background: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
            margin: 20px 0;
        }

        .calculation h3 {
            color: #856404;
            margin-bottom: 15px;
        }

        .step {
            padding: 10px;
            margin: 10px 0;
            background: white;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
        }

        .result {
            background: #d4edda;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
            margin-top: 20px;
        }

        .result h3 {
            color: #155724;
            margin-bottom: 10px;
        }

        .result .final-date {
            font-size: 24px;
            font-weight: bold;
            color: #155724;
        }

        .validation {
            margin-top: 15px;
            padding: 15px;
            background: white;
            border-radius: 5px;
        }

        .validation.success {
            border: 2px solid #28a745;
        }

        .validation.error {
            border: 2px solid #dc3545;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge.success {
            background: #28a745;
            color: white;
        }

        .badge.error {
            background: #dc3545;
            color: white;
        }

        .calendar {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .calendar h4 {
            margin-bottom: 10px;
            color: #667eea;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }

        td.highlight {
            background: #ffc107;
            font-weight: bold;
        }

        td.result-highlight {
            background: #28a745;
            color: white;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            color: white;
            margin-top: 40px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔧 MNS Workflow - Teste de Algoritmo</h1>
            <p>Visualização do funcionamento do ajuste inteligente de datas</p>
        </div>

        <?php
        // TESTE 1: Outubro para Novembro
        $test1 = [
            'name' => 'Teste 1: Outubro → Novembro 2024',
            'task_date' => '2024-10-15',
            'old_project_start' => '2024-10-01',
            'new_project_start' => '2024-11-01'
        ];

        renderTest($test1);

        // TESTE 2: Final do mês
        $test2 = [
            'name' => 'Teste 2: Final do Mês (31/10 → Novembro)',
            'task_date' => '2024-10-31',
            'old_project_start' => '2024-10-01',
            'new_project_start' => '2024-11-01'
        ];

        renderTest($test2);

        // TESTE 3: Dezembro para Janeiro
        $test3 = [
            'name' => 'Teste 3: Dezembro → Janeiro (Mudança de Ano)',
            'task_date' => '2024-12-15',
            'old_project_start' => '2024-12-01',
            'new_project_start' => '2025-01-01'
        ];

        renderTest($test3);

        function renderTest($test) {
            $debug = workflow_debug_date_adjustment(
                $test['task_date'],
                $test['old_project_start'],
                $test['new_project_start']
            );

            $adjusted_date = workflow_adjust_date_keeping_weekday(
                $test['task_date'],
                $test['old_project_start'],
                $test['new_project_start']
            );

            ?>
            <div class="test-case">
                <h2><?php echo $test['name']; ?></h2>

                <div class="info-grid">
                    <div class="info-box">
                        <label>📅 Tarefa Original</label>
                        <div class="value"><?php echo date('d/m/Y', strtotime($test['task_date'])); ?></div>
                        <div class="weekday"><?php echo $debug['tarefa_antiga']['dia_semana']; ?></div>
                    </div>

                    <div class="info-box">
                        <label>🏁 Projeto Antigo</label>
                        <div class="value"><?php echo date('d/m/Y', strtotime($test['old_project_start'])); ?></div>
                        <div class="weekday"><?php echo $debug['projeto_antigo']['dia_semana']; ?></div>
                    </div>

                    <div class="info-box">
                        <label>🆕 Projeto Novo</label>
                        <div class="value"><?php echo date('d/m/Y', strtotime($test['new_project_start'])); ?></div>
                        <div class="weekday"><?php echo $debug['projeto_novo']['dia_semana']; ?></div>
                    </div>
                </div>

                <div class="calculation">
                    <h3>🧮 Cálculo do Algoritmo</h3>

                    <div class="step">
                        <strong>Passo 1:</strong> Diferença em dias =
                        <?php echo $debug['calculo']['diferenca_dias']; ?> dias
                    </div>

                    <div class="step">
                        <strong>Passo 2:</strong> Nova data (antes ajuste) =
                        <?php echo date('d/m/Y', strtotime($debug['calculo']['data_antes_ajuste'])); ?>
                        (<?php echo $debug['calculo']['dia_semana_antes']; ?>)
                    </div>

                    <div class="step">
                        <strong>Passo 3:</strong> Ajuste necessário =
                        <?php echo $debug['calculo']['ajuste_necessario']; ?>
                    </div>

                    <div class="step">
                        <strong>Passo 4:</strong> Data final ajustada =
                        <?php echo date('d/m/Y', strtotime($debug['calculo']['data_final'])); ?>
                        (<?php echo $debug['calculo']['dia_semana_final']; ?>)
                    </div>
                </div>

                <div class="result">
                    <h3>✅ Resultado Final</h3>
                    <div class="final-date">
                        <?php echo date('d/m/Y', strtotime($adjusted_date)); ?>
                        (<?php echo workflow_get_weekday_name($adjusted_date); ?>)
                    </div>

                    <div class="validation <?php echo strpos($debug['validacao']['manteve_dia_semana'], 'SIM') !== false ? 'success' : 'error'; ?>">
                        <strong>Validação:</strong>
                        Manteve o dia da semana?
                        <span class="badge <?php echo strpos($debug['validacao']['manteve_dia_semana'], 'SIM') !== false ? 'success' : 'error'; ?>">
                            <?php echo $debug['validacao']['manteve_dia_semana']; ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>

        <div class="footer">
            <p><strong>⚠️ ATENÇÃO:</strong> Este é um arquivo de TESTE. Delete após verificar o funcionamento!</p>
            <p>MNS Workflow v1.0.0 - Desenvolvido por Lucas Vasconcelos</p>
        </div>
    </div>
</body>
</html>
