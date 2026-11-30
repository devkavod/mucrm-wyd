<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\support;

/**
 * Erro do Studio com mensagem segura para o cliente. O código é o status HTTP.
 *
 * Caminho inexistente, bloqueado ou sem permissão geram a mesma mensagem (403),
 * para não revelar a estrutura protegida do servidor. As demais mensagens só são
 * usadas depois que o caminho já passou pela política.
 */
class studio_exception extends \RuntimeException
{
    public static function denied(): self
    {
        return new self('Caminho não permitido.', 403);
    }

    public static function unreadable(): self
    {
        return new self('O PHP não tem permissão para ler este arquivo na hospedagem.', 422);
    }

    public static function too_large(int $maxBytes): self
    {
        return new self('Arquivo maior que o limite do editor (' . intdiv($maxBytes, 1024 * 1024) . ' MB).', 422);
    }

    public static function not_text(): self
    {
        return new self('Arquivo binário ou com codificação diferente de UTF-8 não pode ser aberto no editor.', 422);
    }

    public static function not_writable(): self
    {
        return new self('O PHP não tem permissão para gravar este arquivo na hospedagem.', 422);
    }

    public static function conflict(): self
    {
        return new self('O arquivo foi alterado no servidor depois que você o abriu. Reabra o arquivo antes de salvar para não sobrescrever a outra alteração.', 409);
    }

    public static function syntax(string $message, int $line): self
    {
        return new self("Erro de sintaxe PHP na linha {$line}: {$message}. O arquivo não foi salvo.", 422);
    }

    /** Erro do terminal (comando não permitido, argumento inválido, execução em andamento…). */
    public static function terminal(string $message, int $status = 422): self
    {
        return new self($message, $status);
    }

    public static function backup_failed(): self
    {
        return new self('Não foi possível criar o backup da versão anterior. O arquivo não foi salvo.', 422);
    }

    public static function exists(string $name): self
    {
        return new self("Já existe um item chamado \"{$name}\" neste local.", 409);
    }

    public static function protected_path(): self
    {
        return new self('Esta pasta faz parte da estrutura do site e não pode ser excluída, renomeada nem movida pelo editor.', 422);
    }

    public static function invalid_name(): self
    {
        return new self('Nome inválido ou não permitido neste local. Evite os caracteres < > : " | ? * e extensões executáveis como .phtml.', 422);
    }

    public static function into_itself(): self
    {
        return new self('Não é possível mover uma pasta para dentro dela mesma.', 422);
    }

    public static function too_many(int $max): self
    {
        return new self("A pasta tem mais de {$max} itens; copie em partes menores.", 422);
    }

    public static function upload_failed(): self
    {
        return new self('O arquivo não chegou ao servidor. Verifique o limite de upload da hospedagem (upload_max_filesize).', 422);
    }

    public static function trash_missing(): self
    {
        return new self('Este item não está mais na lixeira.', 404);
    }

    public static function rate_limited(int $seconds): self
    {
        return new self("Muitas operações seguidas. Tente novamente em {$seconds} s.", 429);
    }
}
