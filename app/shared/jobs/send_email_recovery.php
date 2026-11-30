<?php

namespace MUCRM\shared\jobs;

use MUCRM\engine\mail\mailer;
use MUCRM\engine\queue\job;
use MUCRM\shared\mailers\recovery_mail;

class send_email_recovery extends job
{
    public string $queue = 'email';

    public function handle(): void
    {
        mailer::send(
            $this->data['email'],
            new recovery_mail(
                $this->data['memb_name'],
                $this->data['memb___id'],
                $this->data['memb__pwd']
            )
        );
    }
}
