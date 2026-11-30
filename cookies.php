<?php require_once __DIR__ . '/locale.php'; ?>
<!doctype html>
<html lang="<?= site_language() === 'en' ? 'en' : 'pt-BR' ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Declaração de Cookies — Daily Hair</title><link rel="stylesheet" href="cookie-consent.css"><style>body{margin:0;background:#f8f1e9;color:#403331;font:16px/1.65 Arial,sans-serif}main{max-width:820px;margin:36px auto;padding:30px;background:#fffaf6;border-radius:16px}h1,h2{color:#b64e2e}a{color:#a94427}table{border-collapse:collapse;width:100%}th,td{text-align:left;border:1px solid #e6d8cd;padding:12px}@media(max-width:600px){main{margin:12px;padding:20px}}</style><link rel="stylesheet" href="language.css">
<script src="language.js" defer></script>
</head><body>
<?= site_language_switcher() ?><main>
<a href="index.php">← Voltar ao Daily Hair</a>
<h1>Declaração de Cookies</h1>
<p>Última atualização: 15 de outubro de 2026.</p>
<p>O Daily Hair utiliza recursos essenciais de sessão e autenticação para permitir acesso seguro às contas. Esses recursos não podem ser desativados pelo painel de preferências sem comprometer o funcionamento do serviço.</p>
<h2>Categorias</h2><table><tr><th>Categoria</th><th>Finalidade</th><th>Escolha</th></tr>
<tr><td>Necessários</td><td>Manter login, sessão e proteção da conta, inclusive recursos utilizados pelo provedor de autenticação.</td><td>Sempre ativos</td></tr>
<tr><td>Opcionais</td><td>Preferências ou análises, caso ferramentas desse tipo sejam implementadas futuramente.</td><td>Dependem de consentimento</td></tr></table>
<p>Nesta versão, o Daily Hair não instala ferramentas próprias de publicidade ou análise opcionais por meio deste painel. Aceitar cookies opcionais apenas registra a preferência; não ativa ferramentas de rastreamento inexistentes.</p>
<h2>Como alterar sua escolha</h2><p>Selecione “⚙ Cookies” na página inicial ou nas páginas internas para reabrir o painel. A escolha fica salva no armazenamento local deste navegador; apagar dados do navegador poderá fazer o aviso reaparecer.</p>
<p>Serviços externos usados na autenticação podem tratar dados de acordo com suas próprias políticas. Para informações adicionais, consulte nossa <a href="privacidade.php">Política de Privacidade</a> ou escreva para dailyhairsenac@gmail.com.</p>
</main><?php include __DIR__ . '/cookie-banner.php'; ?></body></html>