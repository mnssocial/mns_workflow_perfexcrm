<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: MNS Workflow - Ajuste Inteligente de Datas
Description: Ajusta automaticamente as datas das tarefas ao copiar projetos, mantendo os dias da semana originais e respeitando os limites do projeto.
Author: MNS -> Lucas Vasconcelos
Version: 1.1.0
Requires at least: 3.2.0
Author URI: http://mns.marketing
*/

define('MNS_WORKFLOW_MODULE_NAME', 'mns_workflow');

/**
 * Register activation hook
 */
register_activation_hook(MNS_WORKFLOW_MODULE_NAME, 'mns_workflow_module_activation_hook');

function mns_workflow_module_activation_hook()
{
    require_once(__DIR__ . '/install.php');
}

/**
 * Register module action links
 */
hooks()->add_filter('module_mns_workflow_action_links', 'module_mns_workflow_action_links');

function module_mns_workflow_action_links($actions)
{
    $actions[] = '<a href="https://mns.marketing" target="_blank">Documentação</a>';
    return $actions;
}

/**
 * Load workflow helper
 */
$CI = &get_instance();
$CI->load->helper('mns_workflow/workflow');

/**
 * Hook principal: Intercepta a cópia do projeto e ajusta as tarefas
 *
 * Este hook é disparado DEPOIS que o projeto foi copiado
 * Aqui vamos pegar as tarefas recém-criadas e ajustar suas datas
 * mantendo os mesmos dias da semana do projeto original
 */
hooks()->add_action('project_copied', 'mns_workflow_adjust_tasks_dates_on_copy', 10, 1);

function mns_workflow_adjust_tasks_dates_on_copy($data)
{
    $CI = &get_instance();

    $old_project_id = $data['project_id'];
    $new_project_id = $data['new_project_id'];

    // Carregar o modelo de projetos
    $CI->load->model('projects_model');
    $CI->load->model('tasks_model');

    // Pegar informações dos projetos
    $old_project = $CI->projects_model->get($old_project_id);
    $new_project = $CI->projects_model->get($new_project_id);

    if (!$old_project || !$new_project) {
        log_activity('MNS Workflow: Projetos não encontrados para ajuste de datas');
        return;
    }

    // Pegar todas as tarefas do projeto antigo
    $old_tasks = $CI->projects_model->get_tasks($old_project_id);

    // Pegar todas as tarefas do projeto novo
    $new_tasks = $CI->projects_model->get_tasks($new_project_id);

    if (empty($old_tasks) || empty($new_tasks)) {
        log_activity('MNS Workflow: Nenhuma tarefa para ajustar');
        return;
    }

    // Pegar a data de fim do projeto novo (se existir)
    $new_project_end = $new_project->deadline ?? null;

    // Ajustar cada tarefa nova baseada na tarefa antiga correspondente
    foreach ($new_tasks as $index => $new_task) {
        if (isset($old_tasks[$index])) {
            $old_task = $old_tasks[$index];

            // Ajustar data de início (com validação de limites)
            $adjusted_start = workflow_adjust_date_keeping_weekday(
                $old_task['startdate'],
                $old_project->start_date,
                $new_project->start_date,
                $new_project_end  // Passa a data limite
            );

            // Ajustar data de vencimento (com validação de limites)
            $adjusted_due = null;
            if ($old_task['duedate']) {
                $adjusted_due = workflow_adjust_date_keeping_weekday(
                    $old_task['duedate'],
                    $old_project->start_date,
                    $new_project->start_date,
                    $new_project_end  // Passa a data limite
                );
            }

            // Atualizar a tarefa no banco
            $update_data = [
                'startdate' => $adjusted_start
            ];

            if ($adjusted_due) {
                $update_data['duedate'] = $adjusted_due;
            }

            $CI->db->where('id', $new_task['id']);
            $CI->db->update(db_prefix() . 'tasks', $update_data);

            // Log detalhado para debug
            $log_msg = sprintf(
                'MNS Workflow: Tarefa #%d [%s] ajustada - Start: %s → %s',
                $new_task['id'],
                $new_task['name'],
                $old_task['startdate'],
                $adjusted_start
            );

            if ($adjusted_due) {
                $log_msg .= sprintf(' | Due: %s → %s', $old_task['duedate'], $adjusted_due);
            }

            log_activity($log_msg);
        }
    }

    log_activity('MNS Workflow: Ajuste de datas concluído para projeto ' . $new_project_id);
}

/**
 * Hook para adicionar informações no dashboard (opcional)
 */
hooks()->add_action('admin_init', 'mns_workflow_module_permissions');

function mns_workflow_module_permissions()
{
    // Não precisa de permissões específicas pois o módulo funciona automaticamente
    // Mas deixamos a estrutura caso precise adicionar no futuro
}
