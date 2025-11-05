<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * MNS Workflow Module - Installation Script
 *
 * Este módulo não precisa criar tabelas no banco de dados.
 * Ele funciona interceptando o hook 'project_copied' e ajustando
 * as datas das tarefas automaticamente.
 *
 * @author Lucas Vasconcelos - MNS
 * @version 1.0.0
 */

$CI = &get_instance();

// Log de instalação
log_activity('MNS Workflow Module: Módulo instalado e ativado com sucesso!');

// Mensagem de sucesso
echo '<div class="alert alert-success">';
echo '<h4><i class="fa fa-check"></i> MNS Workflow instalado com sucesso!</h4>';
echo '<p>O módulo está agora interceptando a cópia de projetos.</p>';
echo '<p><strong>Funcionamento:</strong></p>';
echo '<ul>';
echo '<li>Quando você copiar um projeto, as tarefas serão automaticamente ajustadas</li>';
echo '<li>As datas serão recalculadas mantendo os mesmos dias da semana</li>';
echo '<li>Exemplo: Se uma tarefa vencia numa terça-feira, continuará vencendo numa terça-feira no novo mês</li>';
echo '</ul>';
echo '<p><strong>Não é necessária nenhuma configuração adicional!</strong></p>';
echo '</div>';
