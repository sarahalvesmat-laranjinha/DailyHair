<?php require_once __DIR__ . '/locale.php'; ?>
<!DOCTYPE html>
<html lang="<?= site_language() === 'en' ? 'en' : 'pt-BR' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termos de Uso - DailyHair</title>
    
<style>
    :root {
        --primary: #cf552d;
        --primary-dark: #b94622;
        --bg: #f8f0e7;
        --card: #fffaf5;
        --text: #3e3029;
        --muted: #74645b;
        --border: #eadbd0;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        background: var(--bg);
        color: var(--text);
        font-family: Arial, Helvetica, sans-serif;
        line-height: 1.7;
    }

    .topbar {
        height: 90px;
        background: var(--primary);
        border-radius: 0 0 24px 24px;
        box-shadow: 0 4px 12px rgba(0,0,0,.12);
    }

    .legal-container {
        width: min(1000px, calc(100% - 32px));
        margin: 40px auto 60px;
    }

    .legal-card {
        background: var(--card);
        border-radius: 22px;
        padding: 42px 48px;
        box-shadow: 0 8px 25px rgba(70,45,30,.12);
    }

    h1 {
        margin: 0 0 8px;
        color: var(--primary);
        font-size: 34px;
    }

    .updated {
        color: var(--muted);
        margin-bottom: 32px;
        font-size: 14px;
    }

    h2 {
        margin-top: 34px;
        margin-bottom: 12px;
        color: var(--primary-dark);
        font-size: 22px;
    }

    h3 {
        margin-top: 24px;
        color: var(--text);
        font-size: 18px;
    }

    p, li {
        font-size: 15px;
    }

    ul, ol {
        padding-left: 25px;
    }

    a {
        color: var(--primary-dark);
        font-weight: 600;
    }

    .contact {
        background: #f5e4d8;
        border-left: 4px solid var(--primary);
        padding: 16px 18px;
        border-radius: 10px;
        margin: 18px 0;
    }

    .notice {
        background: #fff3e9;
        border: 1px solid var(--border);
        padding: 16px 18px;
        border-radius: 10px;
        margin: 20px 0;
    }

    footer {
        text-align: center;
        color: var(--muted);
        font-size: 13px;
        margin-top: 24px;
    }

    @media (max-width: 600px) {
        .legal-container {
            width: min(100% - 20px, 1000px);
            margin-top: 20px;
        }

        .legal-card {
            padding: 28px 20px;
            border-radius: 16px;
        }

        h1 { font-size: 28px; }
        h2 { font-size: 20px; }
    }
</style>

<link rel="stylesheet" href="language.css">
<script src="language.js" defer></script>
</head>
<body>
<?= site_language_switcher() ?>

<div class="topbar"></div>

<main class="legal-container">
    <article class="legal-card">
        <h1>Termos de Uso — DailyHair</h1>
        <div class="updated">Última atualização: 17 de setembro de 2026</div>

        <h2>1. Sobre o DailyHair</h2>
        <p>O <strong>DailyHair</strong> é um projeto acadêmico desenvolvido por estudantes do curso de <strong>Programador Web do Senac Minas, em Uberlândia/MG</strong>, com finalidade educacional e de desenvolvimento de conhecimentos relacionados à programação, tecnologia e cuidados capilares.</p>
        <p>O projeto disponibiliza funcionalidades relacionadas à organização e consulta de informações sobre cuidados com os cabelos, incluindo criação de perfil, cronograma capilar personalizado, cadastro de produtos, avaliações e interação entre usuários.</p>
        <p>O DailyHair não constitui, neste momento, uma empresa ou pessoa jurídica independente e não realiza atividades comerciais com finalidade de exploração econômica da plataforma.</p>

        <h2>2. Aceitação dos Termos</h2>
        <p>Ao criar uma conta ou utilizar determinadas funcionalidades do DailyHair, o usuário declara que leu e compreendeu estes Termos de Uso e a Política de Privacidade.</p>
        <p>Caso não concorde com estes termos, o usuário deverá deixar de utilizar as funcionalidades que dependam de cadastro ou informações pessoais.</p>

        <h2>3. Cadastro e conta</h2>
        <p>Para utilizar determinadas funcionalidades, poderá ser necessário criar uma conta.</p>
        <p>Durante o cadastro, poderão ser solicitadas informações como nome, endereço de e-mail, senha, tipo de cabelo, curvatura e principais necessidades relacionadas aos cuidados capilares.</p>
        <p>O usuário é responsável por fornecer informações verdadeiras e atualizadas e por manter sua senha em sigilo.</p>
        <p>O usuário poderá solicitar ou realizar a exclusão de sua conta por meio das funcionalidades disponibilizadas pelo DailyHair.</p>

        <h2>4. Perfil capilar</h2>
        <p>O DailyHair permite que o usuário informe características relacionadas aos seus cabelos e às suas necessidades de cuidados, como tipo de cabelo, curvatura, porosidade, espessura, necessidades relacionadas aos cuidados capilares e dias de lavagem.</p>
        <p>Essas informações são utilizadas para proporcionar funcionalidades personalizadas dentro do projeto, incluindo a organização de cronogramas capilares.</p>

        <h2>5. Cronograma capilar personalizado</h2>
        <p>O DailyHair pode utilizar as informações fornecidas pelo usuário para apresentar sugestões e organizar um cronograma de cuidados capilares.</p>
        <p>As informações disponibilizadas pelo sistema possuem <strong>caráter informativo e educacional</strong> e não substituem avaliação, diagnóstico ou orientação realizada por profissional habilitado.</p>
        <p>O usuário é responsável por avaliar se determinado produto ou prática é adequado às suas necessidades.</p>

        <h2>6. Cadastro de produtos</h2>
        <p>O DailyHair permite que usuários cadastrados contribuam com informações sobre produtos relacionados aos cuidados capilares.</p>
        <p>Os produtos poderão conter nome, marca, categoria, descrição, fotografia e avaliações realizadas pelos usuários.</p>
        <p>O usuário deverá evitar o envio de imagens ou informações que não estejam relacionadas ao produto cadastrado, especialmente documentos pessoais, informações privadas ou pessoas identificáveis sem autorização.</p>

        <h2>7. Avaliações e comentários</h2>
        <p>O DailyHair poderá permitir que usuários avaliem e comentem produtos cadastrados.</p>
        <p>As avaliações e comentários representam a <strong>experiência e opinião do usuário que os publicou</strong>, não constituindo necessariamente declaração ou recomendação oficial do DailyHair.</p>
        <p>Não é permitido publicar conteúdo ofensivo ou discriminatório, ameaças, informações pessoais de terceiros sem autorização, conteúdo ilegal, spam, publicidade não autorizada ou conteúdo que viole direitos autorais, de imagem ou outros direitos de terceiros.</p>

        <h2>8. Informações que podem aparecer para outros usuários</h2>
        <p>Algumas informações relacionadas ao perfil capilar poderão ser apresentadas a outros usuários quando estiverem associadas a uma avaliação, comentário ou outra interação pública dentro da plataforma.</p>
        <p>Isso pode incluir informações como tipo de cabelo, curvatura, necessidades relacionadas aos cuidados capilares e outras características do perfil que o DailyHair efetivamente disponibilizar na funcionalidade correspondente.</p>
        <p><strong>O endereço de e-mail, senha e informações internas de autenticação não devem ser exibidos publicamente.</strong></p>
        <p>O usuário deve estar ciente de que informações publicadas em áreas públicas ou comunitárias podem ser visualizadas por outros usuários.</p>

        <h2>9. Conteúdo publicado pelos usuários</h2>
        <p>Ao publicar comentários, avaliações, descrições ou outros conteúdos no DailyHair, o usuário continua sendo responsável pelo conteúdo que publicou.</p>
        <p>O DailyHair poderá remover conteúdo que viole estes Termos de Uso, a legislação aplicável ou os direitos de terceiros.</p>

        <h2>10. Informações sobre produtos e cuidados capilares</h2>
        <p>As informações disponibilizadas no DailyHair têm finalidade informativa e acadêmica.</p>
        <p>O DailyHair não garante que uma determinada rotina, produto ou prática produzirá determinado resultado para todos os usuários. Resultados podem variar de acordo com características individuais, utilização dos produtos e outros fatores.</p>
        <p>O usuário deve seguir as instruções fornecidas pelos fabricantes dos produtos utilizados e, quando necessário, procurar orientação de profissional qualificado.</p>

        <h2>11. Condutas proibidas</h2>
        <ol>
            <li>Tentar obter acesso não autorizado a contas ou informações de outros usuários;</li>
            <li>Interferir no funcionamento do sistema;</li>
            <li>Introduzir códigos maliciosos;</li>
            <li>Realizar tentativas de invasão;</li>
            <li>Utilizar informações de terceiros de forma indevida;</li>
            <li>Publicar conteúdo ilegal;</li>
            <li>Utilizar a plataforma para prejudicar outros usuários;</li>
            <li>Utilizar o sistema para finalidade diferente daquela para a qual suas funcionalidades foram desenvolvidas.</li>
        </ol>

        <h2>12. Propriedade intelectual</h2>
        <p>A estrutura, identidade visual, código, textos institucionais, elementos gráficos e demais materiais desenvolvidos especificamente para o DailyHair pertencem aos respectivos autores ou titulares dos direitos correspondentes.</p>
        <p>Conteúdos de terceiros eventualmente utilizados no projeto permanecem sujeitos às respectivas licenças e direitos autorais.</p>

        <h2>13. Disponibilidade do projeto</h2>
        <p>Por se tratar de um projeto acadêmico, o DailyHair poderá passar por alterações, atualizações, correções, períodos de indisponibilidade ou modificações de funcionalidades.</p>
        <p>As funcionalidades poderão ser modificadas, adicionadas ou removidas conforme o desenvolvimento do projeto. Não há garantia de disponibilidade contínua ou ininterrupta do sistema.</p>

        <h2>14. Segurança</h2>
        <p>São adotadas medidas técnicas e organizacionais compatíveis com a realidade e a finalidade do projeto para proteção das informações armazenadas.</p>
        <p>Entretanto, nenhum sistema conectado a dispositivos ou redes de computadores pode ser considerado completamente livre de riscos.</p>
        <p>O usuário também deve adotar medidas de segurança, principalmente mantendo sua senha em sigilo e utilizando dispositivos confiáveis.</p>

        <h2>15. Exclusão da conta</h2>
        <p>O usuário poderá excluir sua conta utilizando a funcionalidade disponibilizada pelo DailyHair.</p>
        <p>A exclusão da conta poderá resultar na remoção dos dados associados ao cadastro, observadas eventuais necessidades de manutenção de informações quando houver fundamento legal para sua conservação.</p>
        <p>O DailyHair <strong>não realiza exclusão automática de contas simplesmente por falta de utilização</strong>.</p>

        <h2>16. Crianças e adolescentes</h2>
        <p>O DailyHair não estabelece uma idade mínima específica para utilização.</p>
        <p>Quando houver tratamento de dados pessoais de crianças ou adolescentes, serão observadas as disposições da legislação aplicável e o princípio do melhor interesse da criança e do adolescente, considerando sua condição de pessoa em desenvolvimento.</p>

        <h2>17. Alterações destes Termos</h2>
        <p><strong>Estes Termos de Uso poderão ser alterados futuramente.</strong> Isso poderá ocorrer, por exemplo, quando houver mudanças nas funcionalidades do DailyHair, na forma de funcionamento do projeto, na legislação aplicável ou em outros aspectos relevantes.</p>
        <p>Quando houver alteração relevante, a nova versão deverá apresentar a respectiva data de atualização. A continuidade de utilização do DailyHair após a publicação de uma nova versão significará que o usuário teve acesso à versão atualizada dos Termos.</p>

        <h2>18. Contato</h2>
        <div class="contact">
            <strong>E-mail:</strong> dailyhairsenac@gmail.com
        </div>
        <p>Este canal poderá ser utilizado para dúvidas, solicitações ou questões relacionadas ao funcionamento, privacidade e proteção de dados do DailyHair.</p>

        <h2>19. Legislação aplicável</h2>
        <p>O uso do DailyHair será interpretado de acordo com a legislação brasileira aplicável, incluindo a Lei nº 13.709/2018 — Lei Geral de Proteção de Dados Pessoais (LGPD).</p>

        <footer>DailyHair — Projeto acadêmico | Última atualização: 17/09/2026</footer>
    </article>
</main>

</body>
</html>
