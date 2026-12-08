<?php

/**
 * Configuração de autenticação API (Sanctum leve) — MuCRM 2.0
 * Padrão de sessão: createLoginToken() / logout() usam login_token_name.
 */
return [
    /**
     * Prefixo do token em texto puro (ex: mcrm_a1b2c3...).
     */
    'token_prefix' => 'mcrm_',

    /**
     * Bytes aleatórios usados na geração do token (hex = bytes * 2).
     */
    'token_bytes' => 40,

    /**
     * Nome padronizado do token de sessão/login.
     * createLoginToken() / logout() usam este nome.
     */
    'login_token_name' => 'login',

    /**
     * Validade do token de login em dias (null = não expira sozinho).
     */
    'login_token_ttl_days' => 30,

    /**
     * Store de cache usado para validação de tokens e throttle de last_used_at.
     */
    'cache_store' => 'api_tokens',

    /**
     * TTL (minutos) do cache de validação do token.
     */
    'cache_ttl_minutes' => 5,

    /**
     * Intervalo mínimo (minutos) entre UPDATEs de last_used_at.
     */
    'last_used_throttle_minutes' => 5,

    /**
     * Model das contas do login (auth()->user(), auth::attempt()) e dos tokens da API.
     * Sem esta chave, o framework procuraria app/shared/models/user.php.
     */
    'model' => \MUCRM\modules\account\models\user::class,

    /**
     * Lista de origens liberadas para a API (aplicada automaticamente em /api/*).
     * Não precisa colocar middleware no grupo de rotas.
     *
     * Aberto (Qualquer IP/Origin):
     *   ['*']
     *
     * Lista de origens liberadas:
     *   [
     *     '127.0.0.1',
     *     '::1',
     *     'dominio.com',
     *     '*.dominio.com',
     *     'https://app.meudominio.com',
     *   ]
     */
    'allowed' => ['127.0.0.1', '::1'],
];
