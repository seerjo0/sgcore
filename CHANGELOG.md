# Changelog

Formato: [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/), versionado por [SemVer](https://semver.org/lang/pt-BR/).

## [Unreleased]

### Planned
- Comentários nos posts do blog.
- Tags de post (além de categoria única).
- Feed RSS/Atom do blog.
- API headless (`/api/v1/posts`, `/api/v1/pages`).
- Multi-idioma de conteúdo por registro.

## [1.12.0] - 2026-12-01

Versão menor: **botão de configuração de módulo aponta para tela própria** — além da tela gerada pelo CMS (`settings` no `module.json`), um módulo com tela própria pode declarar `"settings_route"` (rota nomeada) ou `"settings_url"`, e o ícone de engrenagem em `/admin/modulos` leva para ela. Sem migration nova e sem nova dependência.

### Adicionado
- `Module::supportsSettings()`, `Module::settingsUrl()`; engrenagem usa `$module->valid && $module->supportsSettings()`; `settingsUrl` resolve URL explícita → rota nomeada (`route()`, tolerante a rota inexistente) → tela `admin.modulos.configuracoes.edit`.
- `ModuleManifest::validate`: `settings_route`/`settings_url` devem ser string.
- **Testes**: `ModuleSettingsTest` +3 (`settings_route`, `settings_url`, tipos inválidos).

## [1.11.0] - 2026-12-01

Versão menor: **tela de configuração por módulo** — um módulo que declara `"settings"` no `module.json` passa a ter um **ícone de configuração (engrenagem)** na página de Módulos e uma tela gerada para ajustar seus campos (ex.: número do WhatsApp, mensagem de início de chat). Sem migration nova e sem nova dependência.

### Adicionado
- **`module.json` → `settings`** (opcional): lista de campos `{key, label, type, required, default, placeholder, help, options}`; tipos `text`, `textarea`, `number`, `email`, `url`, `tel`, `checkbox`, `select`. Manifesto com schema inválido fica inválido. Sem `settings`, nada muda.
- **Rotas** (`can:manage-modules`): `GET/POST admin.modulos/{slug}/configuracoes` (`admin.modulos.configuracoes.edit/update`); tela `core::admin.modules.settings`; validação por campo; persistência na tabela `settings` namespace `module.{slug}.{key}`.
- **Contrato de leitura**: `Module::hasSettings()`, `Module::settings()`, `Module::setting($key,$default)` e helper global `module_setting($slug,$key,$default)`.
- **UI**: engrenagem no `core::admin.modules.card` só para módulo válido com configurações; i18n `modules.*` pt-BR + en-US.
- **Testes**: `ModuleSettingsTest` (12).

## [1.10.0] - 2026-11-30

Versão menor: **arrastar e soltar na Mídia** — envie imagens e vídeos para `/admin/midia` arrastando os arquivos do computador e soltando na página (ou em qualquer lugar dela); o envio começa automaticamente, sem precisar apertar botões. Sem migration nova e sem nova dependência.

### Adicionado
- **Drag & drop na biblioteca de mídia**: zona de soltura em `Mídia`, envio automático multi-arquivo reaproveitando `POST admin.midia.store`, feedback de progresso/sucesso/erro (`media.dropzone_*`, pt-BR + en-US); o botão "Enviar" continua disponível. Validação e limites inalterados (`ValidMediaUpload`, imagens JPG/PNG/WebP/GIF, vídeos MP4/WebM/MOV/OGV).

## [1.9.0] — 2026-11-25

Versão menor: **ordem de exibição manual das galerias** — setas ↑/↓ na tela de Galerias definem qual aparece primeiro nos temas, nos seletores e nos módulos.

### Adicionado
- **Ordem de galerias no painel** (`Mídia → Galerias`): coluna "Ordem" com botões ↑/↓ em cada linha (desabilitados nas pontas). O clique troca a galeria de posição com a vizinha e vale imediatamente para tudo que lista galerias: a tela, o seletor de galeria dos slots de tema (`Aparência → Editar conteúdo`) e — para quem usa — módulos como o *Galerias Alliance* (tema/themes e o JSON `galerias/ultimas.json` respeitam `galleries.sort_order`).
- **`galleries.sort_order`** (migration): seeded preservando a ordem pública histórica (mais recente primeiro; empate de criação = maior id primeiro). Galeria nova entra no topo, como antes.
- `Gallery::scopeOrdered()` passa a ser a ordem canônica de listagem; `moveItem` das fotos/vídeos dentro da galeria permanece independente (ordem interna de itens).

## [1.8.0] — 2026-11-25

Versão menor: **play de vídeo só no lightbox** — os tiles de vídeo viraram pôsteres clicáveis e a reprodução acontece exclusivamente no modal. Sem migration nova.

### Alterado
- **Galerias públicas (renderizador clássico)**: o tile de vídeo era um `<video controls>` embutido — o clique ia para o play nativo e nunca abria nada. Agora o tile é um **pôster clicável** (frame inicial + ícone ▶, acessível por teclado) que abre um **lightbox autossuficiente**: player com `controls autoplay`, navegação ‹ › entre os vídeos da galeria, legenda do item, fechar por ×/Esc/clique no fundo, foco devolvido ao gatilho. O CSS+JS do lightbox (~2 KB) só entra na página quando ela tem vídeo — páginas só-foto seguem byte a byte iguais.
- **Biblioteca de mídia (painel)**: clicar num vídeo não abre mais o arquivo cru em outra aba — agora abre o **modal do painel** com player, nome do arquivo e os mesmos gestos de fechar. Imagens mantêm o link normal; a tela de edição do arquivo segue com o player grande (é a visão de detalhe).

### Mantido
- O bloco **Vídeo do construtor** continua com player inline: ali o vídeo é conteúdo dedicado da página, não miniatura de grade.

## [1.7.1] — 2026-11-25

Patch de **usabilidade**: os três uploads de ZIP do painel ganharam o botão explícito de escolher arquivo, igual ao da Biblioteca de mídia. Sem migration nova.

### Corrigido
- **Botão "escolher arquivo" nos uploads de Módulos, Aparência e Atualizações**: essas telas usavam o `input type="file"` nativo "cru" (texto discreto, sem nada chamando para clicar). Agora compartilham o mesmo estilo da página de Mídia — botão `::file-selector-button` em `primary-600`, fonte semibold, branco — deixando o envio de tema/módulo/pacote .zip claramente clicável. Na tela **Atualizações**, o formulário de "Enviar e atualizar" (pacote offline) obedece a mesma trava do fluxo Baixar/Instalar (só aparece quando o ambiente permite aplicar atualização).

## [1.7.0] — 2026-11-25

Versão menor: **gestão do que está instalado** — dá para excluir um tema pela interface e reenviar o ZIP de um tema/módulo já instalado para atualizá-lo no lugar. Sem migration nova.

### Adicionado
- **Excluir tema** (`Aparência`): todo tema importado que não esteja em uso ganha o botão "Excluir tema" (com confirmação). A exclusão remove a pasta do tema do storage e limpa os valores de slots gravados por página daquele tema; as páginas já CONVERTIDAS pelo construtor continuam funcionando (carregam o próprio conteúdo). Guardas: temas embutidos (classic/gallery/moderno) são irredutíveis, o tema ativo precisa ser trocado antes de excluir, e um tema quebrado por ZIP inválido pode ser excluído — é o remédio previsto.
- **Reenvio atualiza instalação**: enviar por upload um ZIP cujo identificador já existe (tema ou módulo) **substitui** a instalação anterior em vez de ser rejeitado — a pasta antiga é apagada antes da cópia (nenhum arquivo órfão do pacote anterior) e o painel anuncia "atualizado com o arquivo enviado". O estado do módulo (ativo/inativo, data de instalação) é preservado. Válvula de segurança: itens **embutidos** no core nunca são substituídos (mensagem própria), e ao atualizar um módulo as dependências são validadas **antes** de destruir a versão que estava funcionando (erro claro, nada se perde).
- **Cache de views na atualização de módulo**: ao substituir um módulo importado, o Blade compilado antigo é descartado (`view:clear` interno preservando o diretório) — a interface nova aparece imediatamente, sem templates mesclados.
- Textos de ajuda dos formulários de upload explicam o comportamento de reenvio (pt-BR/en).

## [1.6.0] — 2026-11-25

Versão menor: **vídeo na biblioteca de mídia e nas galerias** — envie MP4/WebM/MOV/OGV pelo painel e eles tocam no site. Sem migration nova (a tabela `media` já armazenava tipo e caminho; o limite sai das opções de config).

### Adicionado
- **Upload de vídeos na Biblioteca de mídia**: MP4, WebM, MOV e OGV são aceitos lado a lado com as imagens (múltiplos arquivos por vez). Diferente das imagens, o arquivo é guardado **sem recodificar** (sem GD/ffmpeg): bytes verbatim, sem perdas. Limite próprio e maior — `cms.media.max_video_bytes` (padrão 100 MB, configurável via `CMS_MEDIA_MAX_VIDEO_BYTES`), enquanto imagens continuam em `max_upload_bytes` (10 MB). A validação aceita inclusive as variantes `application/mp4`/`application/ogg` que algumas versões do libmagic reportam para esses contêineres.
- **Player em todo o painel**: a biblioteca, a tela de edição do arquivo, as galerias e o media-picker (inclusive o navegador de mídia dentro do construtor) mostram o vídeo com prévia do primeiro frame (`#t=0.5`), badge "Vídeo" e metadados por espécie (imagens: largura×altura KB; vídeos: MB). O JSON do picker passou a expor o campo `type` (`image`/`video`).
- **Streaming com seek**: a rota pública `/media/{path}` serve vídeos com Content-Type correto e suporte a **Range/206** — o player do navegador consegue avançar/voltar mesmo em arquivos grandes.
- **Galerias aceitam vídeos**: um item de vídeo numa galeria renderiza `<video controls preload="metadata">` na página pública (tema clássico), com legenda quando houver.
- **Slots de imagem protegidos**: slots `image`/`logo` do tema agora **rejeitam vídeos explicitamente** (mensagem em pt-BR) — antes um vídeo selecionado no picker quebraria o `<img>` público silenciosamente.

### Técnica
- `MediaStorage::classify()`/`detectKind()` centralizam a checagem de espécie (mime farejado manda para imagens — cliente spoofado nunca chega ao GD; para vídeos aceita farejado ou declarado). `Medium::isVideo()`/`isImage()`/`kind()`; factory com estado `video()`. Nova regra `ValidMediaUpload` (tipo + tamanho por espécie).

## [1.5.1] — 2026-11-10

Patch: **fidelidade do construtor** — o Pré-visualizar mostra as edições na hora e o canvas nunca mais exibe HTML cru. Sem migration nova.

### Corrigido
- **Construtor: o Pré-visualizar (e autosave/publicar) passavam por cima das edições recentes**: no GrapesJS 0.22 a digitação em texto editável escreve direto no DOM e o model só é atualizado no blur — que nunca chega a ser serializado a tempo. Agora `serializeProject()` espelha o trigger oficial do core (`sync:content`) antes de autosave, preview e publish, com listeners de input durante a edição longa (autosave contínuo) e flush seguro em abas ocultas.
- **Construtor: canvas mostrando HTML cru**: o CSS da página (nas conversões, o `styles.css` do tema) agora é injetado dentro do iframe do canvas, junto de um baseline visual (seções, containers, headings, formulários, cards, botões) — os blocos aparecem compostos no editor, exatamente como no preview. Regras canvas-only; a saída publicada é intocada.

## [1.5.0] — 2026-11-09

Versão menor: o SMTP do painel **finalmente tem para quem falar** — formulário de contato no construtor e recuperação de senha no login. Sem migration nova.

### Adicionado
- **Bloco "Formulário de contato" no construtor**: páginas públicas com o bloco postam em `/contato/enviar`; o sistema maila o destinatário configurado (*Configurações → E-mail → Destinatário dos formulários*, com fallback para o remetente) usando o e-mail configurado no painel — visitante vira Reply-To e o assunto é editável em cada bloco. Proteção tripla: CSRF de sessão, throttle 8/min por IP e honeypot silencioso (robô preenchendo o campo invisível recebe sucesso falso e nada é enviado). Validação com mensagens em pt-BR, conteúdo preservado e alertas de sucesso/erro no próprio formulário. Páginas que contêm o bloco ficam fora do cache de documento (o token e o flash são por visitante) e o formulário renderiza até em contexto de template.
- **"Esqueci minha senha" no login**: o e-mail de redefinição sai pelo SMTP configurado. Rotas de convidado no caminho (customizável) do painel: o token do broker expira em 60 minutos e é de uso único; e-mail inexistente ou conta inativa recebem a MESMA resposta genérica (nenhuma sondagem de contas); no sucesso o usuário já entra autenticado no painel.

## [1.4.0] — 2026-11-09

Versão menor: **o painel agora configura o envio de e-mails (SMTP)** — formulários, recuperação de senha e avisos podem disparar sem tocar no `.env`. Sem migration nova (as opções vivem na tabela de configurações existente).

### Adicionado
- **E-mail (SMTP) nas Configurações** (`/admin/configuracoes`, somente admin): seção nova com transporte (`Sem envio (apenas log)` ↔ `SMTP`), host, porta, criptografia (TLS/SSL/nenhuma), usuário, senha e remetente (e-mail + nome). As configurações **sobrepõem o `.env` em runtime** (web e CLI) enquanto ativas — todo disparo via `Mail::` usa o servidor configurado; com transporte em "Sem envio" nada é entregue (fica no log).
- **Senha tratada como segredo**: cifrada no banco (Crypt), nunca reapresentada na tela; salvar com o campo vazio mantém a atual e o checkbox "Remover a senha salva" apaga.
- **E-mail de teste**: card com status ("SMTP configurado" / "Sem envio") e botão que envia um e-mail de verificação para o endereço do usuário logado mostrando **a causa real** de qualquer recusa do servidor SMTP na tela (ex.: exigir senha de app do Gmail). Limite de 3 testes por 5 minutos.

## [1.3.0-r2] — 2026-11-09

Revisão 2 da 1.3.0: **fotos com fundo transparente param de virar fundo preto no upload**. Sem migration nova.

### Corrigido
- **Upload de PNG/WebP transparentes salvava com fundo preto**: o `MediaStorage` re-encodeia toda imagem via GD, e o GD só grava o canal alfa se `imagesavealpha()` estiver ligado — sem isso, o alpha é achatado sobre o preto padrão do canvas truecolor. Duas trilhas afetadas: (1) a imagem pequena (abaixo do limite de dimensão) era re-salva sem nenhum flag; (2) na trilha de resize o `imagecopyresampled` rodava com blending **desligado**, escurecendo as bordas semitransparentes (pixels totalmente transparentes têm RGB preto e entravam na média sem peso). Agora ambas as trilhas ligam `savealpha` + o blending correto, e um teste novo (`MediaTransparencyTest`) confere o canto 100% transparente e o centro semitransparente nos dois caminhos.

## [1.3.0-r1] — 2026-11-09

Revisão 1 da 1.3.0: **o painel de atualização volta a funcionar de ponta a ponta** — corrigida a causa raiz de "As migrations falharam (exit 1)" em toda atualização por pacote desde a 1.2.0. Sem migration nova.

### Corrigido
- **Toda atualização por pacote falhava no passo de migrations com "exit 1" e rollback**: o `parseArgs` do updater removía os `--` antes de entregar as opções ao `Artisan::call`, então `migrate` recebia `['force' => true]` — que o ArrayInput do Symfony lê como **argumento**, não opção; o comando `migrate` não tem argumento `force` e lança *"The force argument does not exist"*. O `catch (Throwable)` do runner virava isso num "exit 1" mudo, sem nenhuma dica da causa, e o rollback deixava o site na versão antiga — aparentando estar tudo certo. O bug existe desde a 1.2.0 e nenhum teste o pegava porque todos injetam um runner fake que ignora os argumentos. Agora: opções mantêm os `--`, o output do artisan/exception capturada é anexado à mensagem ("Causa: …") e um teste cobre o runner real de ponta a ponta.
- **Validação em réplica real**: um site 1.2.2 (código + autoload do Windows→Linux) aplicando o pacote 1.3.0 reproduzia o erro exatamente como o log do usuário; com o fix, o mesmo passo retorna `Nothing to migrate` (exit 0).

### Nota
- **Quem está travado em "As migrations falharam (exit 1)"**: o código que roda o migrate é o **antigo** (o processo web nunca recarrega as classes no meio do update), então nenhum pacote novo resolve sozinho pelo painel. Duas saídas, ambas sem migration pendente entre 1.2.2→1.3.x:
  1. **Trocar só um arquivo no servidor** (File Manager): sobrescreva `app/Modules/Core/Services/PackageUpdater.php` com a versão deste commit — e aí *Baixar → Instalar* funciona; ou
  2. **Extração manual** do `sgcore-1.3.0-r1-public_html.zip` por cima (preservando `.env`/`storage`; abra *Configurações → Atualizações* depois, o guardião repara o handler de PHP do cPanel sozinho).

## [1.3.0] — 2026-11-09

Versão menor com o construtor "enxergando o tema": conversão fiel (estilos do tema carregados na página) + conversão em lote de todas as telas, somada às correções da 1.2.3 e da revisão r1. Sem migration nova.

### Adicionado
- **Conversão fiel de tema**: ao converter um template pelo menu Aparência, o `styles.css` do tema passa a acompanhar a página (gravado no CSS da página, injetado no Pré-visualizar e no site público), e as referências relativas do CSS (`url(...)`) e das imagens/blocos de código (`src`/`poster`) são reescritas para `/theme-assets/{tema}/...` — a página convertada fica com a cara do tema em qualquer hospedagem, inclusive temas importados via ZIP com assets próprios.
- **"Converter todas as telas"**: botão novo no card do tema que cria, num clique, uma página rascunho para cada template (home/page/404) — elas aparecem no menu **Páginas**, cada uma com seu projeto pronto no **construtor** — e devolve à lista com o resumo da importação.

### Corrigido
- **Clique único "Atualizar com progresso"** (revisão r1): a tela de progresso ecoa no stream o modo interno `update`, e o controller só conhecia a palavra `atualizar` — tudo caía no modo instalar (que exige pacote já baixado) e morria em "Nenhum pacote baixado." Os dois vocabulários agora valem, com teste do round-trip real da página.
- **Site Builder** (1.2.3): views de layout não escapam mais os filhos pré-renderizados (o "código HTML puro" no preview/páginas aninhadas) e a conversão de tema gera blocos tipados (`pb-*`), sem o lixo do `<head>` no canvas.

## [1.2.3-r1] — 2026-11-09

Revisão 1 da 1.2.3: o **atualizar com progresso em clique único volta a funcionar**. Sem migration nova, sem mudança no Site Builder além da 1.2.3.

### Corrigido
- **"Atualizar com progresso" falhava com "Nenhum pacote baixado."**: o link abre a tela com a palavra `?modo=atualizar`, a view injeta no JavaScript o modo **resolvido** (`update`) e o stream POST devolve `modo=update` — mas o controller só reconhecia a palavra `atualizar`. Todo clique único caía no modo `install`, que exige pacote na prateleira (descado) e morria em "Nenhum pacote baixado. Rollback foi tentado." O caminho em dois cliques (Baixar → Instalar agora) funcionava, por isso os testes (que postavam `instalar`) não pegaram. `mode()` agora aceita os dois vocabulários (`atualizar`/`update` e `instalar`/`install`), e um teste novo reproduz o round-trip real da página (GET com a palavra, POST com o valor interno, NDJSON baixando + aplicando).

### Nota
- Instalações na **1.2.2** ou **1.2.3** que tenham travado no clique único: atualize pelo painel usando **Baixar** e depois **Instalar agora** (esse caminho nunca quebrou), ou envie o `sgcore-1.2.3-r1-public_html.zip` em *Atualização manual → Pacote .zip*. Da 1.2.3-r1 em diante o clique único volta a funcionar.

## [1.2.3] — 2026-11-09

Correção pontual no Site Builder: o "código HTML puro" no Pré-visualizar/páginas aninhadas e a conversão de tema pelo menu Aparência, que abria blocos sem Propriedades e cheios de lixo do `<head>`. Sem migration nova.

### Corrigido
- **Pré-visualização e páginas aninhadas exibiam código HTML puro**: os componentes de layout (`section`, `container`, `row`, `column`, `card`) embrulhavam os filhos já renderizados com `{{ $children }}` — Blade escapava o markup, então qualquer página com blocos aninhados (incluindo toda página convertida de um tema) saía no "Pré-visualizar" do construtor e no site público como **código-fonte HTML literal**, com escape acumulado a cada nível. Agora os filhos são emitidos com `{!! $children !!}` — seguro por construção: cada nó já passou pelo registry allowlist e sanitiza o próprio conteúdo nas views-folha.
- **Conversão de tema para o construtor quebrava a página**: o importador (1) vazava o `<head>` do template como blocos de "HTML custom" (`<meta>`, `<title>`, `<link>` poluindo o canvas — o libxml achata `html/head/body` quando o arquivo é embrulhado para parsear), (2) não escrevia o campo `type` nos nós, e o `loadProjectData` do GrapesJS **não** roda a detecção por atributo em JSON — os blocos abriam como `divs` sem traits e sem painel de Propriedades. Agora cada nó sai tipado como o editor registra (`pb-<tipo>`; botão = built-in `link`, imagem = built-in `image`), os tags de head são descartados no parse, o bloco de HTML importado mostra o mesmo placeholder do bloco do palet e o slot com typo `site.nam` saiu do `SLOT_BINDINGS`.

## [1.2.2] — 2026-10-23

Atualização acompanhada: progresso em tempo real no painel, página de manutenção própria e `.htaccess` que preserva o handler PHP do cPanel. Sem migration nova.

### Adicionado
- **Tela de progresso da atualização**: `GET /admin/configuracoes/atualizacoes/executar` abre um terminal no tema do painel (barra, percentual e log com carimbo de hora). O envio é `POST` na mesma URL e a resposta é NDJSON em streaming (`StreamedResponse`), com etapas de download, verificação, extração, cópia (percentual a cada ponto ou 1 s), merge do `.htaccess`, migrations e caches. Se a aba fechar, a atualização continua no servidor; ao terminar, a página redireciona sozinha. O formulário de instalação e o botão "Atualizar" agora levam para essa tela.
- **Página de manutenção temática** (`resources/views/errors/503.blade.php`): 503 em português, com recado, tempo estimado e links para tentar de novo e para o painel. É a view usada por `artisan down --render=errors::503`.
- **Progresso no download**: `PackageSource::fetch()` informa bytes recebidos/total via callback do Guzzle.

### Corrigido
- **A manutenção não era ativada**: `artisan down --render=errors::503` falhava com código 1 porque a view `errors::503` não existia, e a falha passava batido — o site ficava no ar durante a cópia. A view existe agora e `PackageApply::enterMaintenance()` verifica o código de saída e a criação de `storage/framework/down`, abortando com mensagem clara se não der certo.
- **Atualização por File Manager apagava o PHP do cPanel**: extrair o pacote sobrescrevia o `.htaccess` e o site voltava a usar o PHP padrão da hospedagem. O `.htaccess` da raiz passa a ser gerado entre `# BEGIN sgcore` e `# END sgcore`, e o updater substitui **somente esse bloco**, mantendo o `# php -- BEGIN cPanel-generated handler` e qualquer regra do usuário. Um guardião (`PhpHandlerGuard`) guarda o handler em `storage/framework/php-handlers.json` e o reaproveita se o arquivo for sobrescrito; a página de Atualizações também repara sozinha ao abrir.
- **`.htaccess` legado (sem marcadores)**: o merge remove apenas as regras antigas do sgcore (a partir dos cabeçalhos conhecidos) e re-anexa o handler, sem duplicar `RewriteRule` a cada atualização.

### Nota
- O salto **1.2.1 → 1.2.2** já roda o updater corrigido da 1.2.1 e pode ser feito pelo painel, agora com progresso. Depois de atualizar, confira no File Manager se o bloco `# php -- BEGIN cPanel-generated handler` continua no `.htaccess` da raiz.

## [1.2.1] — 2026-10-22

Correções no updater depois do 503 ao atualizar pela primeira vez com a 1.2.0. Sem migration nova.

### Corrigido
- **O site ficava em 503 depois de atualizar**: o `artisan up` era chamado com `--secret`, opção que o comando `up` não aceita. O artisan saía com erro e `storage/framework/down` ficava para trás — tanto no fluxo por pacote (`PackageApply`, usado pelo painel e pelo `sgcore:auto-update`) quanto no fluxo Git (`UpdateRunner`, usado por `sgcore:update`). Agora o `up` roda sem opções, dentro de um `finally`; se o artisan não subir, os arquivos de manutenção são removidos à mão.
- **"Verificar" ignorava a rede**: a ação usava o cache de 6 h, então uma Release publicada depois da última consulta ficava invisível e o painel dizia "já está na última". A ação agora força a consulta. Falhas de rede/HTTP também deixaram de ser cacheadas (um 429 do GitHub travava a verificação por 6 h).
- **429 na tela de Atualizações**: os limites viraram mensagens ("Muitas tentativas, aguarde X s") em vez da página de erro do Laravel. Baixar: 3/5 min; instalar/aplicar: 2/5 min; verificar: 5/min.
- **Modo manutenção preso não precisava mais de FTP**: a página de Atualizações continua acessível durante a manutenção, libera sozinha um `down` sem atualização em andamento (sem lock) e ganhou o botão **Sair da manutenção**. Se o processo morrer por erro fatal, o `register_shutdown_function` tenta religar o site; `ignore_user_abort(true)` + `set_time_limit(0)` deixam a cópia terminar mesmo se o navegador abandonar a requisição. Um lock em `storage/framework/update.lock` impede duas atualizações simultâneas.

### Nota
- A atualização **1.2.0 → 1.2.1** ainda roda o updater da 1.2.0, que tem o bug do `--secret`. Se aplicar pelo painel, apague `storage/framework/down` (ou rode `php artisan up`) ao final; extração manual pelo File Manager continua sendo o caminho mais seguro nesse salto.

## [1.2.0] — 2026-10-22

Gerenciamento de atualizações no painel: baixar, instalar depois e automatizar. Sem migration nova.

### Adicionado
- **Gerenciamento de atualizações no painel**: a página *Configurações → Atualizações* agora separa **baixar** de **instalar**. O botão "Baixar pacote" guarda o `.zip` da Release em `storage/app/updates` (sem tocar no código), o card *Pacote de atualização* mostra versão, tamanho e data do download, com botões **Instalar agora** (confirmação por checkbox, entra em manutenção, extrai, roda migrations e limpa o cache) e **Descartar**. O envio manual de `.zip` continua disponível.
- **Preferências de atualização automática** (gravadas em `settings`, grupo `updater`, sem editar `.env`): *verificar automaticamente*, *baixar o pacote automaticamente* e *instalar automaticamente* (instalar implica baixar). O agendador roda `sgcore:auto-update` de hora em hora e respeita as opções; a verificação diária (`sgcore:check-updates`, 04:00) também é desligada pela preferência. A instalação automática prefere o pacote — funciona em hospedagem compartilhada — e cai para o fluxo Git quando a Release não traz `.zip` e o host é um clone limpo.
- Novos serviços `UpdatePackageStore` (prateleira de pacotes baixados), `UpdatePolicy` (preferências) e `PackageApply` (modo manutenção + `PackageUpdater`, compartilhado entre painel e agendador).

### Alterado
- `POST /admin/configuracoes/atualizacoes/baixar` passou a **apenas baixar** (antes baixava e aplicava de uma vez); a aplicação virou `POST /atualizacoes/instalar`, com `POST /atualizacoes/config` (preferências) e `POST /atualizacoes/pacote/descartar`.
- `CMS_UPDATER_AUTO` continua valendo como **padrão inicial** do checkbox "instalar automaticamente"; depois disso quem manda é o painel.
- Testes: 376 testes / 1547 asserções; Pint limpo.

## [1.1.0-r2] — 2026-10-22

Revisão 2 da 1.1.0: correções na tela de Atualizações e na preservação da versão de PHP. Sem migration nova.

### Corrigido
- **Tela de Atualizações mostrava o placeholder `:version`**: o texto `updater.available` ("Nova versão :version disponível…") era usado como rótulo estático do campo "disponível", sem o parâmetro, então a versão nunca aparecia. Agora a mensagem é um aviso de largura total (verde quando há atualização) com a tag interpolada; sem atualização, aparece apenas "Você está na última versão do SG Core" (novo texto de `updater.up_to_date`, sem versão). O card de versão passou a mostrar a versão atual em destaque e a disponível só quando existir.
- **Atualização por pacote devolvia o domínio à versão padrão de PHP**: o `.htaccess` da raiz é gerado pelo pacote (regras de rewrite/segurança) e, ao sobrescrever o do servidor, apagava o bloco `# php -- BEGIN/END cPanel-generated handler` onde o cPanel/MultiPHP grava a versão escolhida — era preciso reaplicar a versão manualmente a cada atualização. `PackageUpdater` agora captura esse bloco (ou uma linha `AddHandler`/`AddType` de PHP, em hosts sem cPanel) no `.htaccess` da raiz e em `public/.htaccess` e o recoloca após copiar os arquivos, sem duplicar. Extração manual por File Manager continua substituindo o `.htaccess`: está documentada em `COMO-INSTALAR.txt`/`docs/DEPLOYMENT.md`.
- **Suíte**: 359 testes / 1473 asserções; Pint limpo.

## [1.1.0-r1] — 2026-10-22

Revisão 1 da 1.1.0: correção de navegação no painel. Reempacotada sem mudanças de schema.

### Corrigido
- **Barra lateral destacava "Configurações" e "Atualizações" ao mesmo tempo**: o link de Configurações usava `request()->routeIs('admin.configuracoes.*', '!admin.configuracoes.atualizacoes.*')`, mas `routeIs()` não interpreta `!` como negação — o segundo padrão era comparado literalmente e nunca casava, então `admin.configuracoes.*` continuava valendo na página de Atualizações. Agora é `routeIs('admin.configuracoes.*') && ! routeIs('admin.configuracoes.atualizacoes.*')`, coberto por testes que inspecionam a classe ativa de cada link.

### Alterado
- **Comparação de versões ciente de revisão**: novo `App\Modules\Core\Support\Version`, usado pelo verificador de atualizações, pelo `sgcore:update` e pelo `sgcore:auto-update`. O `version_compare()` do PHP trata `1.1.0-r1` como *anterior* a `1.1.0` (qualificador desconhecido = pré-release), o que faria a revisão nunca ser oferecida; agora `1.1.0 < 1.1.0-r1 < 1.1.0-r2 < 1.1.1`.
- **Suíte**: 355 testes / 1457 asserções; Pint limpo.

## [1.1.0] — 2026-10-22

### Adicionado
- **Atualização automática opt-in** (`sgcore:auto-update`): comando agendável que consulta o GitHub, e — só quando há versão mais nova — delega ao `sgcore:update --force` (mesma cadeia segura: manutenção, backup do banco, `composer install --no-dev`, `migrate --force`, `optimize:clear` e rollback em falha). Exige opt-in duplo `CMS_UPDATER_AUTO=true` + `CMS_UPDATER_ALLOW_APPLY=true` e só faz sentido em instalação via Git (rejeita quando não é `git checkout` ou quando há bloqueios). Entrada no scheduler é registrada **só** com `CMS_UPDATER_AUTO=true` (horário, `withoutOverlapping`); último resultado gravado na setting `auto_update_last`. Flags do comando: `--dry-run`, `--no-backup`. 4 testes.
- **Página "Atualizações" no painel (barra lateral)**: `admin.configuracoes.atualizacoes.index` (rota GET, gate `manage-settings`) com card de versão (atual × disponível + link do Release + "Verificar"), card do **status do auto-update** (ligada/desligada, nota e o último resultado `auto_update_last`) e uma seção **"Atualização manual"** com as ações já existentes reaproveitadas — aplicar via Git (confirmação digitada), baixar o `.zip` da Release e enviar um `.zip` offline. Novo link `nav.updates` na sidebar. 3 testes.

## [1.0.1] — 2026-10-21

### Adicionado
- **Atualização por pacote `.zip` (estilo WordPress)** para shared hosting, sem `git`/`composer`/`node` no servidor:
  - O botão "Aplicar atualização" ganhou seletor de método **Git / Pacote .zip** (upload do `.zip` ou download do asset da Release).
  - `sgcore:package` gera o `.zip` autocontido a partir do HEAD (vendor + assets de build + front-controller raiz `index.php` + regras `.htaccess`/`web.config` endurecidas + manifesto `sgcore-package.json`), pronto para anexar à Release. Flags: `--pkg-version`, `--out`, `--skip-composer`, `--skip-npm`, `--php-min`.
  - Download do asset `.zip` com validação de host (só `github.com`/`*.githubusercontent.com`), teto de tamanho (`CMS_UPDATER_MAX_PACKAGE_BYTES`) e verificação de digest **sha256** quando a Release o fornece.
  - Aplicação in-place preservando `.env`, `storage/` e `bootstrap/cache/` (lista `cms.packager.protected`), sob modo de manutenção, com `migrate --force` e `optimize:clear`.
  - continua opt-in atrás de `CMS_UPDATER_ALLOW_APPLY=true`; sub-flags `CMS_UPDATER_ALLOW_PACKAGE`/`CMS_UPDATER_ALLOW_DOWNLOAD` (default `true` quando apply está ligado) e `CMS_UPDATER_DOWNLOAD_TIMEOUT`.
  - Serviços `PackageBuilder`/`PackageSource`/`PackageUpdater` + comando `sgcore:package`; suíte sobe para 315 testes, Pint limpo.
- **Biblioteca de blocos (Construtor)**: nova categoria **Blocos** com 10 presets compostos apenas por componentes já allowlisted — Hero (imagem+texto), Hero centralizado, Recursos, CTA, Depoimento, Preços, Galeria, Estatísticas, Equipe e Rodapé (usando os tokens `{site:name}`/`{year}` resolvidos no render).
- **Componente HTML custom (Embed)**: novo tipo `html`; o markup digitado passa pelo `BuilderSanitizer` no publicar **e** no render (sem `script`/`iframe`/`on*`/`javascript:`/`data:`). Prop salvo em `data-pb-code` (não `content`, para o extrator não sobrescrever).
- **CSS por página**: coluna `pages.builder_custom_css` (migration reversível), modal de edição no construtor, endpoint `admin.paginas.builder.css` (`can:manage-pages`); o `Renderer` sanitiza e injeta o CSS da página **por último** (ganha sobre tokens), com invalidação de cache da versão e reflexo imediato no preview.
- **Fluxo de publicação**: botões **Pré-visualizar** (renderiza o rascunho pelo mesmo pipeline do publicar em um iframe em tela cheia, sem persistir), **Ver publicado** (link à URL pública `/` ou `/slug`) e **Descartar** (rascunho volta à última revisão publicada, ou é limpo se nunca publicado).
- **Navegador de Camadas**: modal nativo com a árvore de componentes — seleção por clique e reordenação subir/descer via `component.move(parent, {at})`; a árvore se atualiza ao selecionar/editar.
- **Ferramentas de estilo**: **Copiar / Colar / Limpar estilo** na barra superior, usando a API pública `getStyle()`/`setStyle()`.
- **Navegador de mídia nativo** do construtor — substitui o seletor compartilhado em Tailwind (que, na página standalone do editor, ficava sem estilo e fora da tela): busca por `admin.midia.buscar` e **upload direto** por `admin.midia.store`, com grade e seleção que alimentam o contrato `pb-media-preview`/`pbApplyMediaSelection`. Reusa as traduções `media.*`.
- **Editor mais legível**: cabeçalhos de categoria/segmento com alto contraste (chip claro + texto escuro), **ícones SVG próprios por bloco** e botões da barra superior com ícones (salvar, publicar, histórico, ferramentas).
- **Manual de Desenvolvimento — Módulos & Temas** (PDF em `D:\Projetos\manual_sgcore`): arquitetura, convenções, boas práticas e **modelos de prompt para desenvolvimento com IA**; serve de guia e de contexto anexável a agentes.
- **Instalador pronto para shared hosting** (`sgcore-1.0.0-public_html.zip`, ~8,5 MB, 6.783 arquivos): pacote autocontido gerado do HEAD com `vendor/` de produção + assets + front-controller raiz + `.htaccess`/`web.config`, sem `.env`/dev, acompanhado de `COMO-INSTALAR.txt`.
- **Importar página do tema para o construtor**: novo `App\Modules\Themes\Services\ThemePageImporter` lê o HTML estático de um template do tema (`index.html`/`page.html`/`404.html`), descarta o chrome (header/footer/`<nav>` menus) e converte o `<main>` numa árvore de **componentes nativos do builder** (section/container/row/col/heading/text/image/button/list/blockquote), mapeando `data-cms-slot` dinâmico para os bindings do construtor (`site.name`→`{site:name}`, `page.title`→`{page:title}`) e o que não casa para um bloco `html` sanitizado. Gera um `builder_draft` editável e cria uma `Page` em rascunho. Botão **"Converter e editar"** em Aparência por tema válido (rota `admin.aparencia.importar`, exige `manage-appearance` + `manage-pages`), abrindo direto no construtor. Chaves `themes.import_*`/`imported_page` nos dois idiomas.
- **Páginas de erro personalizadas**: `App\Support\ErrorPresenter` + view autocontida `resources/views/errors/error.blade.php` (CSS embutido, sem depender de Vite) substituem as telas padrão do Laravel/Ignition para 400/401/403/404/405/413/419/429/500/503/504 e genéricas, com marca sgcore e CTAs. Em `APP_DEBUG=true` exibem os mesmos detalhes técnicos do Laravel (classe da exceção, mensagem, `arquivo:linha`, trecho do código com a linha do erro destacada, stack resumida e dados da requisição/cabeçalhos). `ValidationException` e `AuthenticationException` continuam com o redirect/JSON padrão do framework.
- **Suite de testes**: sobe para **337 testes / 1412 asserções** (novos: tela de erro, importação tema→construtor, preview/descartar/CSS por página, HTML sanitizado, upload de mídia JSON e formato por-páginas), Pint limpo; `pagebuilder.*`, `errors.*` e `themes.*` alinhados alfabeticamente em `en`/`pt_BR`.

### Corrigido
- **Salvamento/Publicação do Construtor (HTTP 422 em todo autosave/publicar)**: o GrapesJS ≥ 0.21 (page manager no core) serializa os componentes sob `pages[].frames[].component`, mas o backend exigia uma chave `components` no topo e devolvia 422 "Projeto do construtor inválido". `ProjectExtractor::roots()/isProject()` aceitam agora ambos os formatos (flat e por-páginas), o `PageBuilderController` valida por `ComponentRegistry::isProject()`, e o editor recarrega o rascunho quando há `pages`. O limite `max_json_bytes` foi ajustado a `8_000_000` (margem segura sob `post_max_size` de 8M).
- **Avisos do editor agora revelam a causa real**: novo `httpError()` exibe o status HTTP + mensagem do servidor (com caso dedicado de sessão expirada para 401/419 e aviso de erro de rede indicando o endpoint); os endpoints de autosave/publicar/preview/etc. são normalizados para **mesma origem** (evita falha cross-origin quando o painel é aberto por host/porta diferente de `APP_URL`).
- **`sgcore:package` não executava**: a opção `--version` do comando colidia com a opção global `--version` do console (`An option named "version" already exists`), travando qualquer invocação; renomeada para `--pkg-version` (os testes só cobriam `PackageBuilder::assemble`, nunca o comando).
- **Mídia dentro do editor**: o seletor de imagem parou de depender do `media::picker` em Tailwind (incompatível com a página standalone do construtor).

## [1.0.0] — 2026-10-13

Primeira versão estável (v1) do sgcore: CMS modular e self-hosted, construído com Laravel 13 e PHP ≥ 8.3. Distribuído via repositório Git (`git clone`) + assistentes de instalação web (`/instalar`) e CLI (`php artisan cms:install`).

### Adicionado
- **Núcleo modular**: `app/Modules/{Core,Installer,Auth,Media,Pages,PageBuilder,Themes,Blog}` com provider, migrations, rotas e views auto-descobertos. `core`/`installer`/`auth` são protegidos; todos os bundled são imutáveis (§8.13).
- **Instalador web** (`/instalar`) com verificação de requisitos, conexão de banco, dados do site/admin, lock em `storage/app/installed.lock`.
- **Instalador CLI** `php artisan cms:install` (equivalente, para automação). Flags `--sample`, `--lang`, e agora `--dev` (mantém `APP_ENV=local`/`APP_DEBUG=true`); default é produção.
- **Autenticação** com sessão, throttle, intended-redirect, contas inativas; middlewares `role` e `active`.
- **Usuários e permissões** (admin|editor) com gates por área (`manage-pages`, `manage-media`, `manage-menus`, `manage-blog`, `manage-users`, `manage-appearance`, `manage-modules`, `manage-settings`).
- **Biblioteca de mídia** com upload GD, redimensionamento, servir via `GET /media/{path}` (guard de traversal), galerias com legenda/ordenação, seletor de mídia reutilizável (modal).
- **Páginas e menus**: CRUD com slug único, estados rascunho/publicado, conteúdo rich-text sanitizado por allowlist, home única, menus aninhados (2 níveis), páginas reservadas (`admin`, `instalar`, `media`, `storage`, `theme-assets`, `blog`, `up`).
- **Engine de temas**: `theme.json` com templates, slots (`text`, `richtext`, `image`, `logo`, `gallery`) escopo global/página, menus via `data-cms-menu`, 3 temas embutidos (classic, modern, gallery), import de ZIP com proteção Zip-Slip, ativação por setting, fallback `Route::fallback` para `/{slug}` e 404 temático.
- **Configurações do painel**: modo claro/escuro + 6 cores de destaque (persistidas por usuário, remap `.dark` central em `app.css`), caminho custom do admin (`ADMIN_PATH`, default `admin`) com `admin_path()` em todas as rotas.
- **Configurações do site/SEO**: nome/logo/favicon/título/descrição/OG; `og:site_name/type/url` e defaults sobrepõem valores do tema.
- **i18n**: português (pt-BR) e inglês (en-US) no painel, instalação, login e site público; seletor em Configurações persiste `site_locale`.
- **Construtor visual (Page Builder)**: GrapesJS + Bootstrap 5 com autosave/publish, sanitização DOM de duplo estágio (publicar + render), render público standalone (chrome com header/footer/menus) e fallback para o tema quando a página não tem builder.
- **Visual Site Builder** (substitui/amplia o builder acima):
  - **Registry de componentes** com allowlist no servidor; HTML renderizado por Blade; conteúdo do usuário nunca é executado como código.
  - **18 componentes** (section, container, row, column, spacer, divider, heading, text, image, button, card, list, alert, badge, **video, youtube, blockquote, icon**).
  - **Publicação versionada** com `pages.builder_version` + `page_revisions` (snapshot da árvore + projeto GrapesJS) e restauração de revisões.
  - **Diff por linha** (`HtmlLineDiff`) entre qualquer revisão e a versão atual, com botão "Ver diferenças" no painel.
  - **Design system global** (cores, fontes, espaçamento, breakpoints) compartilhado entre editor (via breakpoints → dispositivos responsivos) e front-end; utilitários `--pb-*`/`pb-bg-*`/`pb-text-*`/`pb-pad-*`/`pb-gap-*`/`pb-bp-*`.
  - **Bindings dinâmicos**: `{site:name}`, `{page:title}`, `{page:description}`, `{year}`, `{media:ID}` resolvidos no render.
  - **Templates de site** (header/footer/not_found) editáveis no mesmo construtor, substituindo a chrome do tema enquanto ativos.
  - **Cache por página** com epoch global para invalidação segura.
- **Blog (módulo `blog`, bundled, imutável)**: `categories` + `posts` (título, slug auto/único, excerpt, corpo sanitizado, categoria FK, capa FK mídia, autor, SEO por post, `published_at`). CRUD admin sob `@can('manage-blog')`, arquivo público em `/blog` (com filtro por categoria) e artigo em `/blog/{slug}`; rascunhos e posts futuros ficam invisíveis e 404. `blog` entra em `RESERVED_SLUGS` das páginas para não sombrear a rota.
- **Verificador e atualizador de releases**:
  - `UpdateChecker` lê `releases/latest` do GitHub e cai para `/tags` quando não há Release (`source=auto|releases|tags`), comparação via `version_compare`; resultado cacheado 6h; URL aceito só se for `github.com/{repo}/releases/…`.
  - Banner só-admin no layout do painel (`View::composer`) com link ao release, "Verificar novamente" e "Dispensar esta versão".
  - `sgcore:check-updates` agendado (`Schedule::command(...)->dailyAt('04:00')`) — precisa do cron `schedule:run`.
  - **Atualizador opt-in one-click** (`sgcore:update` + botão "Aplicar" com confirmação datilografada): modo de manutenção, backup do banco (mysqldump/pg_dump/cópia sqlite), `git fetch`+`git checkout` da tag, `composer install --no-dev`, `migrate --force`, `optimize:clear`, `up`, e **rollback automático** em falha. Desligado por padrão (`CMS_UPDATER_ALLOW_APPLY=false`).
  - `sgcore:update --dry-run` mostra o plano e os commits de entrada sem tocar em nada.
- **Ferramental dev**: `sgcore:serve` / `composer serve` que mata workers `php -S` órfãos da porta antes de subir, evitando deadlock do built-in server no Windows.
- **`composer setup`** — script que instala dependências PHP/JS, copia `.env`, gera a `APP_KEY`, roda migrations e `npm run build`.
- **Responsivo do admin**: sidebar vira gaveta com toggle no mobile (overlay, ESC, fecha-ao-navegar), estática ≥ `lg`.
- **Suite de testes**: 300 testes, 1221 asserções (PHPUnit/`RefreshDatabase`, sqlite `:memory:`), Pint limpo.

### Segurança
- Sanitização por allowlist em todo conteúdo HTML rico (páginas, blog, builder, temas) — scripts/estilos/`javascript:`/`onerror`/etc. removidos.
- Proteção Zip-Slip no importador de temas e módulos.
- Guard de traversal em `GET /media/{path}`.
- Componentes de UI de terceiros só por allowlist (`icon` usa paths fixos de `config('pagebuilder.icons')`; `youtube` valida ID `^[A-Za-z0-9_-]{11}$` e monta iframe para `youtube-nocookie.com`).
- `APP_ENV=production`/`APP_DEBUG=false` por padrão em novas instalações (`cms:install` e web).

## [0.x] — Rascunhos de desenvolvimento (pré-1.0.0)

Histórico interno durante as Fases 1–9 (scaffold modular → auth → mídia/galerias → páginas/menus → engine de temas → config admin → slots → site/SEO → revisão final) — consolidado em `9d764f4` (2026-10-08). Não é uma release pública; listado apenas por rastreabilidade.

[Unreleased]: https://github.com/seerjo0/sgcore/compare/v1.2.2...HEAD
[1.2.2]: https://github.com/seerjo0/sgcore/releases/tag/v1.2.2
[1.2.1]: https://github.com/seerjo0/sgcore/releases/tag/v1.2.1
[1.2.0]: https://github.com/seerjo0/sgcore/releases/tag/v1.2.0
[1.1.0-r2]: https://github.com/seerjo0/sgcore/releases/tag/v1.1.0-r2
[1.1.0-r1]: https://github.com/seerjo0/sgcore/releases/tag/v1.1.0-r1
[1.1.0]: https://github.com/seerjo0/sgcore/releases/tag/v1.1.0
[1.0.1]: https://github.com/seerjo0/sgcore/releases/tag/v1.0.1
[1.0.0]: https://github.com/seerjo0/sgcore/releases/tag/v1.0.0
