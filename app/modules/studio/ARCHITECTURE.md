# MUCRM Studio — Explorador de arquivos e política de acesso

> **Status:** listagem, leitura, salvamento, **criação, renomeação/movimentação, cópia,
> exclusão para a lixeira (com restauração), upload e download** implementados
> (`support/studio_policy.php`, `support/studio_path_guard.php`, `support/studio_filesystem.php`,
> `handlers/fs_handler.php`; salvamento na §7.1, demais operações na §6.1). O produto aparece para o usuário como **MUCRM Editor**; o módulo
> continua se chamando `studio`.
> Este documento é de desenvolvimento e não faz parte da distribuição do módulo
> (assim como `frontend/`).
>
> **Regra de implementação:** toda operação de arquivo é feita pelo PHP com funções nativas
> (`scandir`, `realpath`, `file_get_contents`, `file_put_contents`, `rename`…). Nada de shell,
> SSH, processos externos ou pacotes do sistema operacional — o Studio roda em hospedagem
> cPanel e respeita as permissões que a hospedagem dá ao processo PHP.

## 1. Premissa de segurança

**Gravar em qualquer arquivo que o PHP executa equivale a executar código no servidor.**

Quem consegue salvar `themes/default/home.mucrm.php`, `routes/web.php` ou qualquer
`.php` de um módulo pode escrever código que lê `config/system.php`, acessa o banco
e altera qualquer arquivo — independentemente da denylist do Studio. Consequências
para o desenho:

1. A denylist impede que o **Studio** seja o meio de ler/alterar arquivos sensíveis.
   Ela não transforma escrita em PHP numa permissão "limitada".
2. Permissões de desenvolvedor precisam separar **assets** (CSS, JS, imagens, texto)
   de **código** (PHP). Conceder código é conceder confiança total.
3. Toda operação — inclusive negada — precisa ser auditada com o autor.
4. O próprio Studio e o engine nunca podem ser editáveis pelo Studio (senão a proteção
   pode ser desligada por dentro).

> **Decisão do owner (25/11/2026):** `app/http/` (middlewares e handlers, inclusive o login
> do admin), `app/shared/`, `database/`, `bootstrap/helpers.php` e `config/` — exceto
> `config/system.php` — ficam acessíveis, para que desenvolvedores possam criar handlers e
> ajustar configurações. Consequência aceita: quem acessa o Studio lê `config/app.php`
> (usuário/senha do admin) e `config/user.php` (tokens de pagamento) e, quando houver
> salvamento, pode alterar a autenticação do painel. As concessões da Fase 2 devem levar isso
> em conta.

## 2. Raiz do projeto

| Fonte | Valor |
|---|---|
| `app/autoload.php` | `MUCRM_ROOT = realpath(dirname(__DIR__))`, `MUCRM_BASE_PATH` (com `/`) |
| `bootstrap/app.php` | `kernel::boot(dirname(__DIR__))` |
| Helper | `base_path()` → `kernel::base_path()` |

Regras:

- A raiz do Studio é `realpath(base_path())`, calculada uma vez por requisição.
  Se `realpath` falhar, todas as operações são negadas.
- A raiz **nunca** vem da requisição, da sessão ou de configuração editável.
- O cliente só envia caminhos **relativos** à raiz; respostas só devolvem caminhos
  relativos (nunca o caminho absoluto do servidor).

## 3. Inventário da raiz e classificação

Levantado na estrutura real do projeto.

**Regra em vigor** (`support/studio_policy.php`): o explorador mostra **apenas** o que pode ser
acessado — itens bloqueados e links não aparecem.

| Acessível | Bloqueado (não aparece) |
|---|---|
| `themes/*`, `routes/`, `app/modules/*` (exceto `studio`) | `app/modules/studio/`, `app/engine/`, `app/autoload.php` |
| `app/http/`, `app/shared/` | `config/system.php` |
| `config/` (exceto `system.php`), `database/` | `bootstrap/app.php`, `bootstrap/scheduler.php` |
| `bootstrap/helpers.php` | `index.php`, `mucrm`, `composer.*`, `phpunit.xml`, `README.md` |
| | `vendor/`, `storage/`, `install/`, `public/`, `tests/`, `docs/`, `infinitepay-adicionar/` |
| | dotfiles (`.env`, `.git`, `.htaccess`, `.user.ini`…), `node_modules`, `error_log`, `php.ini`, `web.config`, extensões sensíveis |

A tabela abaixo é o levantamento original, mantido como referência do que cada pasta contém.

| Caminho | Conteúdo | Classificação |
|---|---|---|
| `themes/{tema}/**` (default, delta, muvoke, new…) | Views `.mucrm.php` (executam PHP), `_helpers.php`, `assets/`, overrides `modules/` | **Zona permitida** (concessão por tema) |
| `themes/mails/**`, `themes/gates/**` | Templates de e-mail e página gate | **Zona permitida** (concessão por tema) |
| `themes/panels/**` | Views do painel admin/subadmin, incluindo telas de login | **Somente owner** — alterar o login do admin permite capturar a senha |
| `routes/*.php` | Rotas globais, inclusive `routes/admin.php` (login e grupo `admin`) | **Somente owner** |
| `app/modules/{slug}/**` | Módulos | **Zona permitida** (concessão por módulo) |
| `app/modules/studio/**` | O próprio Studio | **Bloqueado sempre** (auto-proteção) |
| `app/engine/**` | Engine; na distribuição é codificado com ionCube (o instalador verifica `ioncube_loader`) | **Bloqueado sempre** |
| `app/http/**` | Middlewares (`admin_auth`, `subadm_auth`…), handlers de login do admin/subadmin | **Bloqueado sempre** — editar = contornar autenticação |
| `app/shared/**`, `app/autoload.php` | Serviços, jobs e autoload do core | **Bloqueado sempre** |
| `config/**` | Credenciais em **vários** arquivos: `app.php` (usuário/senha do admin), `system.php` (`license.master_key`, banco, e-mail), `user.php` (tokens Mercado Pago/InfinitePay) | **Bloqueado sempre** (diretório inteiro) |
| `bootstrap/**`, `index.php`, `mucrm` | Boot da aplicação e CLI | **Bloqueado sempre** |
| `composer.json`, `composer.lock`, `vendor/**` | Dependências; `autoload.files` executa no boot | **Bloqueado sempre** |
| `install/**` | Instalador; apagar `install.lock` permite reinstalar e reescrever `config/system.php` | **Bloqueado sempre** |
| `database/**` | Migrations (executadas pela CLI) | **Bloqueado sempre** |
| `storage/**` | Logs, cache (inclui dados de licença), sessões | **Bloqueado sempre** |
| `public/**` | Assets do core, uploads (`platform/`), build do Studio (`assets/studio/`) | **Bloqueado sempre** na v1 — um `.php` criado aqui fica executável pela web; alterar `assets/studio` = XSS dentro do Studio |
| `tests/**`, `phpunit.xml`, `docs/**` | Testes e site de documentação (Astro, com `node_modules`) | **Bloqueado sempre** |
| `infinitepay-adicionar/**` | Pasta local fora do git (integração de pagamento) | **Bloqueado sempre** |
| `.git/**`, `.gitignore`, `.htaccess` | Histórico (inclui `config/` versionado) e regras do Apache | **Bloqueado sempre** |

### Regras de bloqueio por nome (em qualquer profundidade)

- Qualquer segmento que comece com `.` (`.env`, `.git`, `.htaccess`, `.user.ini`, `.well-known`…).
- Qualquer segmento `node_modules`.
- Nomes: `php.ini`, `.user.ini`, `web.config` (equivalente ao `.htaccess` no IIS), `install.lock`.
- Extensões (espelhando o `FilesMatch` do `.htaccess`, ampliado): `env`, `log`, `cache`,
  `sql`, `sqlite`, `db`, `mdb`, `bak`, `backup`, `old`, `swp`, `zip`, `rar`, `7z`, `gz`,
  `tar`, `tgz`, `bz2`, `sh`, `bat`, `cmd`, `ps1`, `exe`, `dll`, `pem`, `key`, `crt`,
  `cer`, `pfx`, `p12`, `phar`.
- Variantes executáveis que nunca podem ser criadas/renomeadas: `phtml`, `pht`, `phps`,
  `php3`–`php8`, `phar`.

Tudo o que não está em uma zona permitida é negado (deny by default). As regras de
bloqueio têm precedência sobre zonas e concessões — nem o owner as atravessa.

## 4. Modelo de decisão

A política fica **em código** (`support/studio_policy.php`), não em `config/`:
regras de segurança viajam com o módulo e não podem ser afrouxadas por configuração.
Concessões individuais ficam no banco e só podem **restringir** dentro das zonas.

Ordem de avaliação para cada operação:

```
1. Validação sintática do caminho recebido          → falhou: negar
2. Política sobre o caminho LÉXICO normalizado      → bloqueado: negar
   (antes de tocar o disco: não revela se o arquivo existe)
3. Resolução canônica (realpath) + contenção na raiz → fora/indireção: negar
4. Política sobre o caminho CANÔNICO                 → bloqueado: negar
5. Permissão do ator (owner / concessão)             → sem habilidade: negar
6. Regras da operação (extensão, tamanho, texto…)    → violou: negar
7. Executar com o caminho canônico + auditar
```

Toda negação retorna a mesma resposta genérica ("Caminho não permitido"), seja o arquivo
inexistente, bloqueado ou sem permissão, e é registrada na auditoria.

Comparações de caminho são feitas sempre em minúsculas (`mb_strtolower`) sobre o caminho
relativo com `/`. No Windows isso reflete o sistema de arquivos; no Linux é mais
restritivo (`Config/` também cai no bloqueio de `config/`), o que é aceitável.

## 5. Validação de caminhos (`studio_path_guard`)

Ponto único de validação. Nenhuma outra classe aceita caminhos vindos da requisição.
O engine já usa um padrão semelhante em `safe_public_path()` (`app/engine/core/helpers.php`),
que serve de referência, mas o Studio precisa das regras adicionais abaixo.

### 5.1 Validação sintática

- String UTF-8 válida, até 1024 bytes, sem `\0` nem caracteres de controle.
- `\` convertido para `/`.
- Rejeitar: caminho absoluto (`/…`), letra de unidade (`C:`), UNC (`//server`),
  esquemas (`php://`, `file://`, `phar://`, `data:`), `~` inicial.
- Por segmento:
  - rejeitar `..`; ignorar `.` e segmentos vazios;
  - rejeitar `:` (fluxos alternativos NTFS — ver 5.4);
  - rejeitar ponto ou espaço no final (`system.php.`, `system.php `);
  - rejeitar `< > " | ? *`;
  - rejeitar nomes de dispositivo do Windows com ou sem extensão
    (`CON`, `PRN`, `AUX`, `NUL`, `COM1`–`COM9`, `LPT1`–`LPT9`);
  - rejeitar padrão de nome curto 8.3 (`~` seguido de dígito, ex.: `CONFIG~1`);
  - até 255 bytes por segmento.

### 5.2 Resolução e contenção

Para alvo **existente**:

1. `$canonical = realpath($root . '/' . $relative)`; `false` → negar.
2. Contenção: `$canonical` igual à raiz ou começando com `$root . DIRECTORY_SEPARATOR`.
3. **Igualdade canônica**: `$canonical` deve ser exatamente `$root/$relative` normalizado
   (comparação sem diferenciar maiúsculas no Windows). Se diferir, existe indireção no
   caminho — link simbólico, junction, nome curto 8.3 — e a operação é negada.
   Essa regra cobre links em **qualquer** componente, não só no último.
4. Arquivo com `stat()['nlink'] > 1` (hard link) → negar. Hard links não são detectados
   por `realpath`; um hard link em `themes/` apontando para `config/system.php` passaria.

Para alvo **novo** (criar, destino de rename/upload):

1. O diretório pai precisa existir e passar pela validação completa acima.
2. O nome final passa pela validação sintática de segmento (5.1).
3. Caminho final = `realpath(pai) . '/' . nome`; a política é aplicada sobre ele.
4. Se o arquivo passar a existir entre a validação e a escrita, a operação vira "editar"
   e é revalidada.

### 5.3 Corridas (TOCTOU)

- Revalidar imediatamente antes da operação e usar **somente** o caminho canônico
  devolvido pelo guard (nunca a string original).
- `clearstatcache()` antes de cada validação.
- O Studio não oferece nenhuma operação que crie links. O risco residual exige que
  alguém já tenha acesso ao sistema de arquivos fora do Studio.

### 5.4 Comportamentos verificados no Windows (PHP 8.2, XAMPP)

Testados durante esta análise:

| Entrada | `realpath()` | Efeito real |
|---|---|---|
| `CONFIG/SYSTEM.PHP` | resolve para `config\system.php` | acessa o arquivo → política deve usar o caminho canônico ou comparar sem caixa |
| `C:/PROGRA~1` | resolve para `C:\Program Files` | nome curto é expandido → regra de igualdade canônica detecta |
| `system.php::$DATA` | **`false`** | `file_put_contents` **sobrescreve `system.php`** |
| `system.php.` / `system.php ` | `false` | escrita falhou neste ambiente; outras APIs do Windows normalizam — rejeitar sempre |
| `themes/CON` | `false` | nome de dispositivo — rejeitar |

O caso `::$DATA` mostra por que o fluxo de "arquivo novo" (em que `realpath` retorna
`false` por definição) precisa da validação de segmento: sem ela, criar
`config/system.php::$DATA` passaria como "arquivo inexistente" e reescreveria a configuração.

## 6. Operações

Todas passam pelo guard. Listagem e interface **não** são mecanismos de segurança:
esconder um arquivo na árvore não substitui a negação no backend.

| Operação | Regras específicas |
|---|---|
| **Listar** ✅ | Só diretórios permitidos; devolve **apenas** itens acessíveis — bloqueados, nomes que o guard não aceitaria e links (symlink, junction, link pendente) não aparecem; até 2000 entradas por pasta; pastas primeiro. Devolve só nome, caminho relativo e tipo (`dir`/`file`). |
| **Ler** ✅ | Só arquivos permitidos; até 2 MB; rejeita binário (byte `\0`) e conteúdo que não seja UTF-8 válido; sem permissão de leitura na hospedagem → erro claro; devolve conteúdo + `sha256` (será exigido no salvamento). |
| **Gravar** (editar) | Exige o `sha256` lido (bloqueio otimista: se o arquivo mudou, recusa); mesmo limite de tamanho; para `.php`/`.mucrm.php`, valida sintaxe com `token_get_all($code, TOKEN_PARSE)` (não depende de `exec`) para não derrubar o site por erro de digitação; backup da versão anterior; escrita com `LOCK_EX`; `opcache_invalidate($path, true)` após salvar PHP (sem isso, hospedagens com `opcache.validate_timestamps=0` continuam executando a versão antiga). |
| **Criar** | Fluxo de alvo novo (5.2); extensão na lista de editáveis; criar código exige `allow_code`; nunca variantes executáveis nem nomes bloqueados. |
| **Renomear/Mover** | Origem e destino validados; sem mudar de zona na v1; não pode transformar asset em código (`.txt` → `.php`) sem `allow_code`. |
| **Excluir** | Somente arquivos (sem exclusão recursiva na v1); move para a lixeira em vez de `unlink`. |
| **Download** | Mesmas regras de leitura; `Content-Disposition: attachment` com nome sanitizado; `X-Content-Type-Options: nosniff`. |
| **Upload** (futuro) | Extensões de asset apenas; limite de tamanho; nome validado pelo guard. |

Extensões editáveis (proposta inicial): `php` (somente `.php` e `.mucrm.php`), `js`, `mjs`,
`css`, `scss`, `html`, `htm`, `json`, `md`, `txt`, `xml`, `yml`, `yaml`, `svg`.
Imagens e fontes: listar/baixar apenas.

Backups e lixeira ficam em `storage/app/studio/` — área bloqueada para o explorador, mas
gravada pelo próprio serviço do Studio no backend.

### 6.1 Operações de arquivo ✅ (29/11/2026)

| Operação | Comportamento |
|---|---|
| **Criar** arquivo/pasta | Destino não pode existir; `allows_new()` recusa nomes bloqueados e extensões executáveis alternativas (`phtml`, `pht`, `php3…8`, `phps`, `shtml`, `cgi`, `pl`, `py`, `asp(x)`, `jsp`); pastas que faltam no caminho são criadas (`partials/header.mucrm.php`); conteúdo passa pelas mesmas regras do salvamento (UTF-8, 2 MB, sintaxe PHP). Arquivo `.php` novo começa com `<?php`. |
| **Renomear/Mover** | Origem e destino validados; destino não pode existir; pasta não entra nela mesma; troca só de maiúsculas no Windows em duas etapas; `opcache_invalidate` no PHP antigo. |
| **Copiar/Duplicar** | Arquivo ou pasta (sem seguir links, até 2000 itens / 200 MB); duplicar gera `nome (cópia).ext`, `nome (cópia 2).ext`… |
| **Excluir** | Arquivo ou pasta vai para `storage/app/studio/trash/{id}/` com `meta.json`; restaurável por 30 dias (purga automática); restaurar não sobrescreve o caminho original se ele estiver ocupado. |
| **Upload** | Um arquivo por requisição (multipart, `is_uploaded_file`), até 20 MB ou o limite da hospedagem (o menor); envio de pasta recria a estrutura; conflito responde 409 e o frontend pergunta (Substituir / Pular / aplicar aos demais); substituir guarda backup da versão anterior (também de binários). |
| **Download/prévia** (`raw`) | Mesmas regras da leitura, até 50 MB; `X-Content-Type-Options: nosniff` e `Content-Security-Policy: … sandbox`; tipos conhecidos (imagens, fontes, áudio, vídeo, PDF) podem ser exibidos, o resto sempre como anexo. |

Protegidos (não podem ser excluídos, renomeados nem movidos; o conteúdo continua editável):
pastas de navegação, `app/http`, `app/shared`, `bootstrap/helpers.php`, `config`, `database`,
`routes`, `themes/panels`, `themes/mails`, `themes/gates` e o **tema ativo** (`config('system.theme')`).

Escritas são limitadas a 300 por minuto por IP (`rate_limiter`) e registradas em
`storage/logs/studio_files.log` (operação, caminhos, resultado, IP; sem conteúdo).

No editor: botões Novo arquivo / Nova pasta / Enviar no topo do explorador, menu de contexto
completo, nome editado no próprio item (F2), Delete, Ctrl+C/X/V/D, arrastar itens para mover
(Ctrl copia), arrastar arquivos e pastas do computador para enviar, Lixeira no trilho lateral,
avisos com "Desfazer" e abas de pré-visualização para imagens, mídia, fontes e binários. As abas
abertas acompanham renomeações e movimentações (inclusive com alterações não salvas).

### Frontend

- Nomes de arquivos e mensagens sempre inseridos com `textContent` (nomes como
  `<img onerror=…>.css` são válidos no disco).
- O frontend nunca monta caminhos absolutos nem confia na própria árvore para decidir acesso.

## 7. API HTTP

Registrada em `app/modules/studio/routes.php`, dentro do mesmo grupo `studio` com o
middleware de acesso. Respostas JSON via `responder::json()`.

| Método | Rota | Nome | Ação | Estado |
|---|---|---|---|---|
| GET | `/studio/api/fs/tree?path=` | `studio.fs.tree` | listar diretório | ✅ |
| GET | `/studio/api/fs/file?path=` | `studio.fs.file` | ler arquivo (+ hash) | ✅ |
| POST | `/studio/api/fs/save` | `studio.fs.save` | salvar (`path`, `content`, `base_hash`) | ✅ §7.1 |
| GET | `/studio/api/terminal/commands` | `studio.terminal.commands` | comandos do CLI liberados no Studio | ✅ §15 |
| POST | `/studio/api/terminal/run` | `studio.terminal.run` | executar comando (`line`, `confirm_token`, `confirm_text`) | ✅ §15 |
| POST | `/studio/api/fs/create` | `studio.fs.create` | criar (`path`, `type`: `file`/`dir`, `content`) | ✅ §6.1 |
| POST | `/studio/api/fs/rename` | `studio.fs.rename` | renomear/mover (`from`, `to`) | ✅ §6.1 |
| POST | `/studio/api/fs/copy` | `studio.fs.copy` | copiar (`from`, `to`) ou duplicar (só `from`) | ✅ §6.1 |
| POST | `/studio/api/fs/delete` | `studio.fs.delete` | mover para a lixeira (`path`) | ✅ §6.1 |
| GET | `/studio/api/fs/trash` | `studio.fs.trash` | itens da lixeira | ✅ §6.1 |
| POST | `/studio/api/fs/restore` | `studio.fs.restore` | restaurar (`id`) | ✅ §6.1 |
| POST | `/studio/api/fs/upload` | `studio.fs.upload` | upload multipart (`file`, `path`, `overwrite`) | ✅ §6.1 |
| GET | `/studio/api/fs/raw?path=&download=1` | `studio.fs.raw` | download / pré-visualização | ✅ §6.1 |

Respostas: `{ "ok": true, ... }` ou `{ "ok": false, "error": "..." }`. Status 403 para caminho
negado/inexistente (mensagem genérica) e 422 para erros de um arquivo permitido (tamanho,
binário, permissão da hospedagem). O frontend recebe as URLs pela view (`to()`), então
funciona em subpastas; sem sessão, o `admin_auth` redireciona para o login e o frontend
mostra "Sessão expirada".

### 7.1 Fluxo de salvamento ✅

Requisição `POST /studio/api/fs/save` (JSON, header `X-CSRF-Token`). POST em vez de PUT
porque muitas hospedagens cPanel bloqueiam PUT via ModSecurity.

```json
{ "path": "themes/default/home.mucrm.php", "content": "…", "base_hash": "<sha256 da leitura>" }
```

No backend, em `fs_handler::save()` → `studio_filesystem::write()`:

1. Autenticação pelo middleware da rota (`admin_auth`) e CSRF pelo dispatcher do engine.
2. *(Fase 2, ainda não implementado)* Permissão do ator para gravar naquele caminho
   (owner/concessão; `allow_code` para PHP). Hoje quem acessa o editor é o admin (owner).
3. Guard + política sobre o caminho (mesmo fluxo da leitura; arquivo precisa existir).
4. Regras de conteúdo: UTF-8, até 2 MB; para `.php`/`.mucrm.php`,
   `token_get_all($content, TOKEN_PARSE)` — erro de sintaxe é devolvido e nada é gravado.
5. `base_hash` igual ao `sha256` atual do arquivo; se mudou no disco, recusar (conflito).
6. `is_writable()` no arquivo; se a hospedagem não permitir, responder
   "O PHP não tem permissão para gravar este arquivo na hospedagem." — sem tentar contornar.
7. Backup da versão atual em `storage/app/studio/backups/` (área do próprio Studio).
8. Gravar com o PHP: arquivo temporário oculto (`.studio-*.tmp`) no mesmo diretório +
   `rename()` sobre o original (troca atômica), reaplicando as permissões originais com
   `chmod(fileperms(...))`. Se a pasta não permitir criar arquivos, grava direto com `LOCK_EX`.
9. `opcache_invalidate($arquivo, true)` quando for PHP.
10. Resposta `{ "ok": true, "hash": "<novo sha256>", "size": … }`. *(Auditoria em banco —
    `mucrm_studio_logs`, §9 — ainda não implementada; por enquanto o histórico fica nos backups.)*

Erros: 409 quando o arquivo mudou no servidor depois de aberto; 422 para erro de sintaxe PHP
(com a linha), conteúdo inválido, falta de permissão da hospedagem ou falha no backup.

No frontend, o botão Salvar e o Ctrl+S só ficam ativos quando a aba ativa tem alterações;
após salvar, a aba passa a usar o novo hash (salvamentos seguidos funcionam sem reabrir).

- **CSRF:** o dispatcher do engine já valida `_token` / `X-CSRF-Token` em métodos que
  alteram estado (`app/engine/http/web/request.php::validate_csrf`). O layout do Studio
  expõe `<meta name="csrf-token">`; o frontend envia o header. Rotas GET não têm efeito colateral.
- **Rate limit:** usar `MUCRM\engine\support\rate_limiter` (já usado no login do admin)
  nas operações de escrita.
- **Erros:** genéricos para o cliente; detalhes só na auditoria.

## 8. Autenticação e permissões

### Situação atual (verificada)

- `admin_auth` só verifica `session::has('admin_session')`, que é `true` — **não há
  identidade**. Existe uma única conta de admin, lida de `config/app.php`
  (`app/http/admin/handlers/auth_handler.php`).
- `subadm_auth` guarda `memb___id` e nome (contas do jogo com `is_subadmin`).
- Precedentes de permissão e auditoria: `mucrm_forum_category_permissions` /
  `forum_permission_service` e `mucrm_item_editor_logs` / `item_editor_audit`.

### Fase 1 — somente owner

- Acesso apenas via `admin_auth` (como hoje).
- Ator registrado na auditoria como `admin`.
- Owner acessa todas as zonas permitidas, inclusive "somente owner"; nunca as bloqueadas.

### Fase 2 — desenvolvedores

**Decisão (25/11/2026):** o login do Studio usará **credenciais próprias**, separadas da conta
do admin e das contas do jogo. O desenho desse login ainda será feito; ele deve reaproveitar
a infraestrutura do Core (sessão, CSRF, `rate_limiter`, middleware por FQCN) e guardar senhas
com `password_hash`.

- **Autenticação:** credenciais do Studio (a definir) ou sessão de admin (`admin_session`).
- **Autorização:** concessões do Studio por desenvolvedor.
- **Middleware:** `support/studio_access.php`, referenciado por FQCN no `routes.php`
  (o `middleware_registry::resolve()` devolve FQCNs sem alteração). Aceita admin, ou
  usuário autenticado com ao menos uma concessão ativa.

Tabela `mucrm_studio_grants` (proposta):

| Coluna | Uso |
|---|---|
| `id` (uuid) | |
| `account` | `memb___id` do desenvolvedor |
| `scope_type` | `module` \| `theme` |
| `scope_value` | slug do módulo ou nome do tema |
| `can_read`, `can_write`, `can_create`, `can_delete` | habilidades |
| `allow_code` | permite gravar/criar PHP (confiança total — ver §1) |
| `expires_at` | concessão temporária (opcional) |
| `granted_by`, `created_at`, `revoked_at` | rastreabilidade |

Concessões nunca abrangem zonas "somente owner" nem bloqueadas.

## 9. Auditoria

Tabela `mucrm_studio_logs`, no padrão de `mucrm_item_editor_logs`:
`id`, `actor_type` (`admin` \| `developer`), `actor`, `operation`, `path` (relativo),
`result` (`ok` \| `denied` \| `error`), `reason`, `old_hash`, `new_hash`, `bytes`, `ip`,
`user_agent`, `created_at`. Negações também são registradas.

Migration em `database/migrations/` (onde ficam todas as migrations do Core).

## 10. Arquivos futuros

Nomes no padrão real dos módulos (`snake_case`, classes em `support/` como em
`item_editor`, `forum`, `guide`):

✅ = já existe.

```text
app/modules/studio/
├── routes.php                          ✅ /studio, /studio/api/fs/tree, /studio/api/fs/file
├── handlers/
│   ├── studio_handler.php              ✅ página do editor
│   └── fs_handler.php                  ✅ endpoints JSON (tree, file; save futuro)
├── models/
│   ├── studio_grant.php                mucrm_studio_grants (fase 2)
│   └── studio_log.php                  mucrm_studio_logs
├── support/
│   ├── studio_policy.php               ✅ regras fixas: zonas, bloqueios, ocultos
│   ├── studio_path_guard.php           ✅ validação/resolução de caminhos (§5) — ponto único
│   ├── studio_filesystem.php           ✅ ÚNICA classe que acessa o disco (list, read; write futuro)
│   ├── studio_exception.php            ✅ erro com mensagem segura (código = status HTTP)
│   ├── studio_permission_service.php   ator + concessões → habilidades (fase 2)
│   ├── studio_audit.php                registro de operações e negações
│   └── studio_access.php               middleware do login próprio do Studio (fase 2)
├── views/
│   ├── index.mucrm.php                 ✅ interface (URLs da API via to())
│   └── layouts/app.mucrm.php           ✅ layout próprio; lê public/assets/studio/manifest.json
└── frontend/src/js/
    ├── main.js                         ✅ ligação dos componentes, comandos e atalhos
    ├── monaco.js                       ✅ workers, tema "mucrm-studio", opções do editor
    ├── api.js                          ✅ fetch JSON (+ header CSRF quando houver escrita)
    ├── explorer.js                     ✅ árvore sob demanda, teclado, reveal, refresh
    ├── file-index.js                   ✅ índice da busca rápida (usa o endpoint de listagem)
    ├── workspace.js                    ✅ abas + um modelo do Monaco por arquivo
    ├── layout.js                       ✅ barra lateral/painel redimensionáveis
    ├── panel.js                        ✅ painel inferior (Problemas, Saída)
    ├── palette.js                      ✅ busca rápida (Ctrl+P) e comandos (Ctrl+Shift+P)
    ├── codemap.js                      ✅ mapa de código legível (substitui o minimapa do Monaco)
    ├── settings.js                     ✅ preferências (localStorage) e painel de configurações
    ├── icons.js                        ✅ Lucide (interface) + Material Icon Theme (arquivos)
    ├── menu.js                         ✅ menu de contexto
    └── dialog.js                       ✅ diálogo de confirmação

database/migrations/2024_01_01_0000NN_create_mucrm_studio_tables.php
tests/studio/studio_filesystem_test.php ✅ guard, política, listagem e leitura
tests/studio/studio_file_ops_test.php   ✅ criar, renomear, copiar, lixeira, upload e download
```

Rodar os testes: `php vendor/bin/phpunit tests/studio/studio_filesystem_test.php`
(o arquivo precisa ser passado diretamente: o `phpunit.xml` só lista as suítes do Core).

Invariantes de código:

- Somente `studio_filesystem` chama funções de disco sobre caminhos de usuário, e só
  aceita o objeto resolvido devolvido por `studio_path_guard`, nunca strings.
- `fs_handler` não chama `realpath`, `file_get_contents`, `scandir` etc.

## 11. Testes do guard

Casos mínimos (todos devem ser negados, exceto os marcados):

- `../config/system.php`, `themes/../config/system.php`, `themes\..\config\system.php`
- `/etc/passwd`, `C:/Windows/win.ini`, `//server/share/x`, `php://filter/…`, `phar://…`
- `config/system.php`, `CONFIG/SYSTEM.PHP`, `Config/System.php`
- `themes/default/home.mucrm.php::$DATA`, `config/system.php::$DATA`
- `themes/default/x.php.`, `themes/default/x.php `, `themes/default/CON`, `themes/default/nul.txt`
- `CONFIG~1/system.php`
- `.env`, `themes/default/.htaccess`, `themes/default/.user.ini`, `themes/default/web.config`
- `app/modules/studio/routes.php`, `app/engine/core/kernel.php`, `app/autoload.php`, `bootstrap/app.php`
- `install/install.lock`, `public/assets/studio/manifest.json`, `vendor/autoload.php`
- `app/modules/slider/frontend/node_modules/x.js`
- link simbólico / junction dentro de `themes/` apontando para `config/`
- hard link dentro de `themes/` para `config/system.php`
- caminho com `\0`, UTF-8 inválido, segmento > 255 bytes
- criar `themes/default/x.phtml`, renomear `x.txt` → `x.php` sem `allow_code`
- **permitido:** `themes/default/home.mucrm.php` (owner), `app/modules/slider/views/home.mucrm.php` (owner ou concessão `slider`)

## 12. Hospedagem cPanel (Linux)

- **Raiz:** `realpath(base_path())`. No cPanel, `www` costuma ser link para `public_html`;
  como a raiz é canonizada, o acesso pelos dois caminhos resolve para o mesmo lugar.
- **Diferença entre maiúsculas e minúsculas:** o Linux diferencia; a política compara em
  minúsculas (mais restritiva) e a igualdade canônica do guard é exata no Linux.
- **Links simbólicos:** comuns em hospedagem; nunca são seguidos (aparecem bloqueados).
- **Arquivos do cPanel ocultos:** `error_log` (log de PHP gravado em cada pasta), `.user.ini`
  e `php.ini` (MultiPHP INI Editor), `.htaccess`, `.well-known` (AutoSSL).
- **Permissões:** com PHP-FPM/LSAPI/suPHP o PHP roda como o usuário da conta e normalmente
  pode gravar no projeto — por isso o guard e a política são obrigatórios. Quando a hospedagem
  negar leitura/escrita, o Studio devolve erro claro e não tenta contornar.
- **`open_basedir`:** o Studio nunca acessa caminhos fora da raiz, então é compatível.
- **Sem dependências do sistema:** nada de shell, `exec`, binários ou pacotes; só PHP nativo.

## 13. Decisões pendentes

1. ~~Concessão para contas de jogo~~ — decidido: login com credenciais próprias do Studio (§8).
2. **Interruptor do Studio.** Permitir desabilitar o Studio por instalação
   (ex.: `config/studio.php` com `enabled`), útil para clientes que não querem edição
   de código pela web.
3. **`routes/` e `themes/panels/`.** Mantidos como "somente owner"; confirmar se devem
   ser concedíveis.
4. **`public/`.** Bloqueado na v1; avaliar uma zona de assets sem extensões executáveis.

## 14. Riscos fora do escopo (não alterados)

O Studio aumenta o impacto de um comprometimento do login do admin (passa a significar
execução de código no servidor). Hoje o login do admin compara usuário e senha de
`config/app.php` com `==` (comparação frouxa) e a senha fica em texto puro na
configuração. Recomenda-se tratar isso no Core antes de distribuir o explorador
(`password_hash` / `hash_equals`). Nenhuma alteração foi feita nesta etapa.

## 15. Terminal do MUCRM (CLI pelo Studio) ✅

**Um único mecanismo de comandos.** A lista de comandos e a execução ficam em
`app/engine/console/application.php`, usada pelas duas interfaces:

| Interface | Como chama |
|---|---|
| Arquivo `mucrm` (terminal do servidor) | inicia o engine (`autoload_runtime::boot`) quando o comando precisa e executa `application->run($argv, output::cli())` |
| MUCRM Studio (`support/studio_terminal.php`) | reaproveita o engine já iniciado na requisição e executa `application->run($argv, output::buffer())` |

`output::cli()` escreve no terminal (stdout via echo, erros em `php://stderr`); `output::buffer()`
guarda as linhas em memória como `out`/`err`. Nenhum comando usa `STDIN/STDOUT/STDERR`, `exit`,
`readline` ou funções de shell; a execução pelo PHP web foi validada no `php-cgi` (onde `STDERR`
não existe).

**Política do Studio** (`studio_terminal`): só define quais comandos da `application` o navegador
pode chamar e com quais argumentos — não há segunda implementação.

| Comando | No Studio |
|---|---|
| `help`, `migrate:status` | permitido |
| `migrate` | confirmação em duas etapas |
| `migrate:rollback [--step=1..10]` | confirmação digitada (nome do comando) |
| `make:*` | permitido; destino calculado e validado pela `studio_policy` (ex.: `modules/studio`, `engine/…` recusados) |
| `cache:clear`, `jobs:run` | permitido com aviso |
| `cache:compile`, `cron:run` | permitido |
| `migrate:reset`, `migrate:refresh`, `migrate:fresh` | bloqueado |
| qualquer outro | negado |

Sempre recusados no Studio: `--path`, `--pretend` (executa de verdade tudo o que não passa pelo
`schema`, como `\DB::statement` e models) e `--force` (adicionado pelo servidor em produção, só
depois da confirmação, nos comandos `migrate*`). A linha aceita só `[A-Za-z0-9_:./=-]`, com o
prefixo opcional `php mucrm`.

**Confirmação:** a 1ª chamada responde 428 com um token de uso único (sessão, 120 s, vinculado ao
comando e aos argumentos exatos). A 2ª chamada envia o token e, quando exigido, o nome do comando
digitado. Token reutilizado, expirado, de outro comando ou de outra sessão: 409.

**Concorrência:** trava do terminal (`storage/framework/studio-terminal.lock`) para comandos que
alteram algo, e trava de migrations (`storage/framework/migrate.lock`) compartilhada com o CLI.

**Registro:** `storage/logs/studio_terminal.log` — comando, argumentos, resultado, código de
saída, duração, IP e tentativas recusadas (sem tokens). O login do admin não guarda identidade na
sessão, então o usuário aparece como `admin`.

**Limites da hospedagem:** a resposta chega ao final do comando (sem streaming). Se o PHP for
interrompido por `max_execution_time`, o terminal informa o limite e sugere o cron do cPanel.
`ignore_user_abort(true)` evita que fechar o navegador interrompa uma migration em andamento.

**Correções no CLI feitas junto:** `migrate:fresh` só exclui tabelas `mucrm_*` criadas por
migrations (análise estática dos arquivos); `cache:compile` chamava um método inexistente;
`cache:clear` preserva o cache da licença; migration `000039` remove o índice de `tag_id` antes da
coluna no rollback.

**Também corrigido:**
- `drop_column` no SQL Server (`sql_server_grammar`) remove antes a restrição `DEFAULT` e os
  índices da coluna (como o MySQL faz sozinho). O rollback de todas as 37 migrations foi testado
  em banco separado.
- Quando uma migration falha, o `migrate_command` mostra antes o que já foi feito.
- `phpunit.xml` não aponta mais para pastas inexistentes e inclui a suíte `studio`.

**Pendente:** o log do terminal identifica o usuário como `admin` até existir o login próprio do
Studio (a sessão do admin não guarda identidade).
