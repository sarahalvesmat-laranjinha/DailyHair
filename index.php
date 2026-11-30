<?php

require_once __DIR__ . '/auth.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Language preference for the login screen.
if (isset($_GET['lang']) && in_array($_GET['lang'], ['pt', 'en'], true)) {
    $_SESSION['site_language'] = $_GET['lang'];
}
$lang = $_SESSION['site_language'] ?? 'pt';
$isEnglish = $lang === 'en';

if (!function_exists('login_text')) {
    function login_text(string $pt, string $en): string {
        return ($_SESSION['site_language'] ?? 'pt') === 'en' ? $en : $pt;
    }
}

$_SESSION['auth_csrf'] ??= bin2hex(random_bytes(32));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $attempts = $_SESSION['login_attempts'] ?? [];
    $attempts = array_values(array_filter($attempts, static fn($time) => is_int($time) && $time > time() - 900));
    $_SESSION['login_attempts'] = $attempts;
    if (count($attempts) >= 10) {
        http_response_code(429);
        $error = login_text('Muitas tentativas. Aguarde alguns minutos para entrar.', 'Too many attempts. Please wait a few minutes before trying again.');
    } else {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$email || !$password) {
        $error = login_text('Preencha seu e-mail e sua senha.', 'Please enter your email and password.');
    } else {
        $stmt = db()->prepare('SELECT id, password FROM users WHERE lower(email) = lower(?) LIMIT 1');
        $stmt->bindValue(1, $email, PDO::PARAM_STR);
        $stmt->execute();
        $found = $stmt->fetch();
        if ($found && password_verify($password, $found['password'])) {
            session_regenerate_id(true);
            unset($_SESSION['login_attempts']);
            $_SESSION['user_id'] = (int) $found['id'];
            header('Location: dashboard.php');
            exit;
        }
        $_SESSION['login_attempts'][] = time();
        $error = login_text('E-mail ou senha incorretos.', 'Incorrect email or password.');
    }
    }
}
?>
<!doctype html>
<html lang="<?= $isEnglish ? 'en' : 'pt-BR' ?>">
<head>
    <meta charset="utf-8">
    <meta name="auth-csrf" content="<?= e($_SESSION['auth_csrf']) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= login_text('Entrar', 'Sign in') ?> — Daily Hair</title>
    <link rel="icon" type="image/png" href="Logo.png">
    <link rel="apple-touch-icon" href="Logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="password-visibility.js" defer></script>
    <style>
      body.auth-page{display:block;padding:0}
      .dh-auth-entry{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:110px 20px 55px;position:relative}
      .auth-top{z-index:0}
      .language-switcher{position:absolute;top:26px;right:30px;z-index:5}
      .language-switcher select{appearance:none;background:#fff;color:#5b392d;border:1px solid #e5d5ce;border-radius:24px;padding:10px 38px 10px 15px;font:600 13px 'DM Sans',sans-serif;cursor:pointer;box-shadow:0 3px 14px rgba(80,45,30,.08)}
      .language-switcher:after{content:'⌄';position:absolute;right:15px;top:7px;color:#8a5945;pointer-events:none;font-size:17px}
      @media(max-width:600px){.language-switcher{top:16px;right:16px}.dh-auth-entry{padding-top:90px}}
    </style>
</head>
<body class="auth-page" data-auth-page="login">
    <main class="dh-auth-entry">
    <div class="auth-top"></div>
    <div class="language-switcher">
        <label for="site-language" class="sr-only"><?= login_text('Idioma do site', 'Website language') ?></label>
        <select id="site-language" aria-label="<?= login_text('Idioma do site', 'Website language') ?>" onchange="window.location.href='index.php?lang='+this.value">
            <option value="pt" <?= !$isEnglish ? 'selected' : '' ?>>🇧🇷 Português</option>
            <option value="en" <?= $isEnglish ? 'selected' : '' ?>>🇺🇸 English</option>
        </select>
    </div>
    <section class="auth-card">
    <div class="logo-circle"><img src="Imagem%20do%20ChatGPT%2027%20de%20out.%20de%202026%2C%2014_26_48%20%281%29.png" alt="Daily Hair"></div>
    <h1><?= login_text('Bem-vindo de volta!', 'Welcome back!') ?></h1>
    <p class="auth-subtitle"><?= login_text('Faça login para continuar cuidando do<br>que é seu.', 'Sign in to keep taking care of<br>what makes your hair unique.') ?></p>
    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <?php if (!empty($_GET['registered'])): ?>
        <div class="alert success"><?= login_text('Conta criada! Agora é só entrar.', 'Account created! You can sign in now.') ?></div><?php endif; ?>

    <div id="firebase-message" class="alert error" hidden></div>
    <form method="post" class="auth-form">
        <?= csrf_field() ?>
        <label for="email"><?= login_text('E-mail:', 'Email:') ?></label>
        <input id="email" name="email" type="email" autocomplete="email" required placeholder="<?= login_text('Digite seu e-mail (ex.: nome@exemplo.com)', 'Enter your email (e.g. name@example.com)') ?>">
        <label for="password"><?= login_text('Senha:', 'Password:') ?></label>
        <span class="password-visibility-field"><input id="password" name="password" type="password" autocomplete="current-password" required placeholder="<?= login_text('Digite sua senha de acesso', 'Enter your password') ?>"><button type="button" class="password-visibility-toggle" aria-label="<?= login_text('Mostrar senha', 'Show password') ?>" aria-pressed="false"><?= login_text('Mostrar', 'Show') ?></button></span>
        <p class="create-account"><a href="senha.php"><?= login_text('Esqueci minha senha', 'Forgot my password?') ?></a></p>
        <button class="btn primary wide" type="submit"><?= login_text('Entrar', 'Sign in') ?></button>
    </form>
    <button id="google-login" class="btn wide" type="button"><?= login_text('Entrar com Google', 'Continue with Google') ?></button>
    <p class="create-account"><?= login_text('Ainda não tem uma conta?', 'Don’t have an account yet?') ?> <a href="register.php"><?= login_text('Criar conta', 'Create an account') ?></a></p>
    </section>
    </main>
    <script type="module" src="firebase-auth.js"></script>
    <?php include __DIR__ . '/cookie-banner.php'; ?>
    <?php $dh_footer_without_main = true; include __DIR__ . '/footer.php'; ?>
