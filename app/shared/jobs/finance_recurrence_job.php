<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\shared\jobs;

use MUCRM\engine\queue\job;
use MUCRM\engine\support\log;
use MUCRM\modules\finance\support\finance_recurrence;

/**
 * Processa templates financeiros recorrentes diariamente.
 */
class finance_recurrence_job extends job
{
    public int $tries = 1;

    // Abaixo de 90 s: depois disso o worker considera a reserva abandonada e outro
    // worker poderia gerar os mesmos lançamentos ao mesmo tempo.
    public int $timeout = 80;

    public bool $unique = true;

    /**
     * Cron: todo dia às 03:10.
     */
    public function schedule(): ?string
    {
        $flag = config('app.plugins.finance');

        if (is_array($flag) && !($flag['active'] ?? false)) {
            return null;
        }

        if (!is_array($flag) && !$flag) {
            return null;
        }

        return '10 3 * * *';
    }

    public function handle(): void
    {
        $created = finance_recurrence::process_due();

        if ($created > 0) {
            log::info("finance_recurrence_job: {$created} lançamento(s) gerado(s).");
        }
    }
}
