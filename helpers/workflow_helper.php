<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * MNS Workflow Helper
 *
 * Funções auxiliares para ajustar datas de tarefas mantendo os dias da semana
 *
 * @author Lucas Vasconcelos - MNS
 * @version 1.0.0
 */

if (!function_exists('workflow_adjust_date_keeping_weekday')) {
    /**
     * Ajusta uma data mantendo o mesmo dia da semana
     * e respeitando os limites do projeto (início e fim)
     *
     * REGRAS:
     * 1. Mantém o mesmo dia da semana da tarefa original
     * 2. NUNCA coloca data antes do início do projeto
     * 3. NUNCA coloca data depois do fim do projeto
     * 4. Se passar do limite, ajusta para o último dia permitido
     *
     * @param string $task_date Data da tarefa no projeto antigo (Y-m-d)
     * @param string $old_project_start Data início do projeto antigo (Y-m-d)
     * @param string $new_project_start Data início do projeto novo (Y-m-d)
     * @param string $new_project_end Data fim do projeto novo (Y-m-d) - OPCIONAL
     * @return string Nova data ajustada (Y-m-d)
     */
    function workflow_adjust_date_keeping_weekday($task_date, $old_project_start, $new_project_start, $new_project_end = null)
    {
        try {
            // Converter strings para objetos DateTime
            $oldTaskDate = new DateTime($task_date);
            $oldProjectStart = new DateTime($old_project_start);
            $newProjectStart = new DateTime($new_project_start);
            $newProjectEnd = $new_project_end ? new DateTime($new_project_end) : null;

            // Pegar o dia da semana da tarefa original (0=domingo, 6=sábado)
            $original_weekday = (int)$oldTaskDate->format('w');

            // Calcular diferença em dias entre início do projeto antigo e data da tarefa
            $diff_days = $oldProjectStart->diff($oldTaskDate)->days;

            // Aplicar a mesma diferença de dias ao novo projeto
            $newTaskDate = clone $newProjectStart;
            $newTaskDate->modify("+{$diff_days} days");

            // Pegar o dia da semana da nova data calculada
            $new_weekday = (int)$newTaskDate->format('w');

            // Calcular quantos dias precisamos ajustar para manter o mesmo dia da semana
            $weekday_diff = $original_weekday - $new_weekday;

            // Ajustar a data para o mesmo dia da semana
            if ($weekday_diff !== 0) {
                // Se a diferença for negativa, precisamos avançar
                // Se for positiva, precisamos voltar
                if ($weekday_diff < -3) {
                    // É melhor voltar uma semana e avançar
                    $weekday_diff += 7;
                } elseif ($weekday_diff > 3) {
                    // É melhor avançar uma semana e voltar
                    $weekday_diff -= 7;
                }

                $newTaskDate->modify("{$weekday_diff} days");
            }

            // VALIDAÇÃO 1: Não pode ser antes do início do projeto
            if ($newTaskDate < $newProjectStart) {
                // Se a data ajustada ficou antes do início, buscar o próximo dia da semana correto
                $newTaskDate = clone $newProjectStart;

                // Ajustar para o mesmo dia da semana, mas sempre para frente
                $current_weekday = (int)$newTaskDate->format('w');
                $days_to_add = ($original_weekday - $current_weekday + 7) % 7;

                if ($days_to_add > 0) {
                    $newTaskDate->modify("+{$days_to_add} days");
                }

                log_activity('MNS Workflow: Data ajustada para não ser antes do início do projeto');
            }

            // VALIDAÇÃO 2: Não pode ser depois do fim do projeto
            if ($newProjectEnd && $newTaskDate > $newProjectEnd) {
                // Se passou do fim do projeto, colocar no último dia do projeto
                $newTaskDate = clone $newProjectEnd;

                log_activity('MNS Workflow: Data ajustada para não passar do fim do projeto - Data limite: ' . $newProjectEnd->format('Y-m-d'));
            }

            return $newTaskDate->format('Y-m-d');

        } catch (Exception $e) {
            // Em caso de erro, retorna a data original
            log_activity('MNS Workflow Error: ' . $e->getMessage());
            return $task_date;
        }
    }
}

if (!function_exists('workflow_get_weekday_name')) {
    /**
     * Retorna o nome do dia da semana em português
     *
     * @param string $date Data no formato Y-m-d
     * @return string Nome do dia da semana
     */
    function workflow_get_weekday_name($date)
    {
        $weekdays = [
            0 => 'Domingo',
            1 => 'Segunda-feira',
            2 => 'Terça-feira',
            3 => 'Quarta-feira',
            4 => 'Quinta-feira',
            5 => 'Sexta-feira',
            6 => 'Sábado'
        ];

        $datetime = new DateTime($date);
        $weekday_num = (int)$datetime->format('w');

        return $weekdays[$weekday_num];
    }
}

if (!function_exists('workflow_debug_date_adjustment')) {
    /**
     * Função de debug para entender o ajuste de datas
     *
     * @param string $task_date Data da tarefa antiga
     * @param string $old_project_start Início projeto antigo
     * @param string $new_project_start Início projeto novo
     * @return array Informações de debug
     */
    function workflow_debug_date_adjustment($task_date, $old_project_start, $new_project_start)
    {
        $oldTaskDate = new DateTime($task_date);
        $oldProjectStart = new DateTime($old_project_start);
        $newProjectStart = new DateTime($new_project_start);

        $original_weekday = (int)$oldTaskDate->format('w');
        $diff_days = $oldProjectStart->diff($oldTaskDate)->days;

        $newTaskDate = clone $newProjectStart;
        $newTaskDate->modify("+{$diff_days} days");
        $new_weekday = (int)$newTaskDate->format('w');

        $weekday_diff = $original_weekday - $new_weekday;

        if ($weekday_diff < -3) {
            $weekday_diff += 7;
        } elseif ($weekday_diff > 3) {
            $weekday_diff -= 7;
        }

        $finalDate = clone $newTaskDate;
        if ($weekday_diff !== 0) {
            $finalDate->modify("{$weekday_diff} days");
        }

        return [
            'tarefa_antiga' => [
                'data' => $task_date,
                'dia_semana' => workflow_get_weekday_name($task_date),
                'dia_semana_num' => $original_weekday
            ],
            'projeto_antigo' => [
                'inicio' => $old_project_start,
                'dia_semana' => workflow_get_weekday_name($old_project_start)
            ],
            'projeto_novo' => [
                'inicio' => $new_project_start,
                'dia_semana' => workflow_get_weekday_name($new_project_start)
            ],
            'calculo' => [
                'diferenca_dias' => $diff_days,
                'data_antes_ajuste' => $newTaskDate->format('Y-m-d'),
                'dia_semana_antes' => workflow_get_weekday_name($newTaskDate->format('Y-m-d')),
                'ajuste_necessario' => $weekday_diff . ' dias',
                'data_final' => $finalDate->format('Y-m-d'),
                'dia_semana_final' => workflow_get_weekday_name($finalDate->format('Y-m-d'))
            ],
            'validacao' => [
                'manteve_dia_semana' => $original_weekday === (int)$finalDate->format('w') ? 'SIM ✅' : 'NÃO ❌'
            ]
        ];
    }
}

if (!function_exists('workflow_log_adjustment')) {
    /**
     * Registra um ajuste de data no log do sistema
     *
     * @param int $task_id ID da tarefa
     * @param string $old_date Data antiga
     * @param string $new_date Data nova
     * @param string $type Tipo (startdate ou duedate)
     */
    function workflow_log_adjustment($task_id, $old_date, $new_date, $type = 'startdate')
    {
        $old_weekday = workflow_get_weekday_name($old_date);
        $new_weekday = workflow_get_weekday_name($new_date);

        $message = sprintf(
            'MNS Workflow: Tarefa #%d - %s ajustado de %s (%s) para %s (%s)',
            $task_id,
            $type === 'duedate' ? 'Vencimento' : 'Início',
            $old_date,
            $old_weekday,
            $new_date,
            $new_weekday
        );

        log_activity($message);
    }
}
