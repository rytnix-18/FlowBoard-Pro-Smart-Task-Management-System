<?php
declare(strict_types=1);

require_once __DIR__ . '/api/db.php';

$existingUser = getCurrentUserFromSession();
if ($existingUser !== null) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FlowBoard Pro | Sign In</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
  <div class="auth-layout">
    <aside class="auth-brand-panel">
      <p class="brand-kicker">FlowBoard Pro</p>
      <h1>Task management for modern teams.</h1>
      <p class="brand-copy">Plan faster, organize priorities, and ship work with a clean SaaS-style dashboard backed by PHP + MySQL.</p>
      <ul class="brand-points">
        <li>Session-based authentication</li>
        <li>Priority and status workflow</li>
        <li>Smart sorting and filtering</li>
      </ul>
    </aside>

    <main class="auth-card">
      <div class="auth-tabs" role="tablist" aria-label="Authentication">
        <button type="button" class="auth-tab active" data-auth-tab="signin">Sign In</button>
        <button type="button" class="auth-tab" data-auth-tab="register">Create User</button>
      </div>

      <form id="signinForm" class="auth-form" novalidate>
        <h2>Welcome back</h2>
        <p class="auth-subtext">Sign in to continue to your dashboard.</p>
        <div class="field-group">
          <label for="signinUsername">Username</label>
          <input id="signinUsername" name="username" type="text" autocomplete="username" required>
        </div>
        <div class="field-group">
          <label for="signinPassword">Password</label>
          <input id="signinPassword" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Sign In</button>
      </form>

      <form id="registerForm" class="auth-form hidden" novalidate>
        <h2>Create your account</h2>
        <p class="auth-subtext">Start managing tasks with a clean workflow.</p>
        <div class="field-group">
          <label for="registerUsername">Username</label>
          <input id="registerUsername" name="username" type="text" autocomplete="username" required>
        </div>
        <div class="field-group">
          <label for="registerPassword">Password</label>
          <input id="registerPassword" name="password" type="password" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Create User</button>
      </form>

      <p id="authStatus" class="auth-status hidden" aria-live="polite"></p>
    </main>
  </div>

  <script src="js/auth.js"></script>
</body>
</html>
