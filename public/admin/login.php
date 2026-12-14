<?php

require_once __DIR__ . '/../../config/app.php';

if (!setupIsComplete()) {
    redirect('../setup.php');
}

if (adminIsLoggedIn()) {
    redirect('dashboard.php');
}

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    if (isLoginRateLimited()) {
        $message = 'Trop de tentatives de connexion. Réessayez dans 10 minutes.';
    } else {
        $validator = Validator::make($_POST);
        $isValid = $validator->validate([
            'username' => 'required|string|min:3|max:64',
            'password' => 'required|string|min:1|max:255',
        ]);

        if (!$isValid) {
            recordLoginFailure();
            $message = $validator->firstError() ?? 'Identifiants invalides. Veuillez réessayer.';
        } else {
            $username = (string) $validator->get('username', '');
            $password = (string) $validator->get('password', '');

            if ($username === ADMIN_USERNAME && password_verify($password, adminPasswordHash())) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user'] = ADMIN_USERNAME;
                resetLoginFailures();
                redirect('dashboard.php');
            }

            recordLoginFailure();
            $message = 'Identifiants invalides. Veuillez réessayer.';
        }
    }
}

require_once BASE_PATH . '/src/admin_layout.php';
adminHead('Connexion', 'adm-auth');
?>
<main class="adm-auth-card">
    <div class="adm-auth-head">
        <span class="adm-logo">AS</span>
        <h1>Administration</h1>
        <p>Connectez-vous pour gérer le portfolio.</p>
    </div>

    <?php if ($message): ?>
        <div class="adm-flash is-error" role="alert">
            <?= adminIcon('alert'); ?>
            <span><?= e($message); ?></span>
        </div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()); ?>" />

        <label class="field">
            <span class="field-label">Nom d'utilisateur</span>
            <input type="text" name="username" value="<?= e(is_string($_POST['username'] ?? null) ? $_POST['username'] : ''); ?>" autocomplete="username" required autofocus />
        </label>

        <label class="field">
            <span class="field-label">Mot de passe</span>
            <input type="password" name="password" autocomplete="current-password" required />
        </label>

        <button type="submit" class="a-btn a-btn-primary a-btn-block">Se connecter</button>
    </form>

    <div class="adm-auth-foot">
        <a href="../index.html">← Retour au site</a>
    </div>
</main>
</body>
</html>
