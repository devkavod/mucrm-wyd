<?php

namespace MUCRM\modules\forum\support;

/**
 * Erro de regra do fórum com mensagem PRONTA para o usuário final
 * (ex.: "Este tópico está trancado.", "Sem permissão para banir.").
 *
 * Só exceções deste tipo têm a mensagem exibida na tela. Qualquer outra
 * (PDOException, erro do ORM, bug) vira mensagem genérica via forum_errors,
 * para não vazar SQL, nomes de tabela ou detalhes internos para o jogador.
 */
class forum_exception extends \RuntimeException
{
}
