<?php

namespace MUCRM\shared\mailers;

use MUCRM\engine\mail\mail;

class recovery_mail extends mail
{
    public function __construct(
        private string $memb_name,
        private string $memb___id,
        private string $memb__pwd
    ) {
    }

    public function subject(): string
    {
        return "Recuperar Senha - " . config('app.server.name');
    }

    public function view(): string
    {
        return 'mails.recovery';
    }

    public function data(): array
    {
        return [
            'memb_name' => $this->memb_name,
            'memb___id' => $this->memb___id,
            'memb__pwd' => $this->memb__pwd,
        ];
    }
}
