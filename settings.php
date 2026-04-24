<?php
declare(strict_types=1);

require_once __DIR__ . '/api/db.php';

$user = requireAuthenticatedPage('index.php');
$safeUsername = htmlspecialchars((string)$user['username'], ENT_QUOTES, 'UTF-8');
$avatarInitial = htmlspecialchars(strtoupper(substr((string)$user['username'], 0, 1)), ENT_QUOTES, 'UTF-8');
$encodedUser = json_encode(
    [
        'id' => (int)$user['id'],
        'username' => (string)$user['username'],
    ],
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FlowBoard Pro | Settings</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
  <div class="app-frame">
    <aside class="sidebar">
      <div class="sidebar-brand">
        <span class="brand-dot" aria-hidden="true"></span>
        <div>
          <p class="brand-kicker">Company</p>
          <h2>FlowBoard Pro</h2>
        </div>
      </div>
      <nav class="sidebar-nav">
        <a class="sidebar-link" href="dashboard.php#overview">Dashboard</a>
        <a class="sidebar-link" href="dashboard.php#tasks">Tasks</a>
        <a class="sidebar-link" href="dashboard.php#completed">Completed</a>
        <a class="sidebar-link" href="dashboard.php#priority">Priority</a>
        <a class="sidebar-link active" href="settings.php">Settings</a>
      </nav>
      <p class="sidebar-note">Tune defaults once and keep your daily workflow faster.</p>
    </aside>

    <main class="app-main">
      <header class="top-header card">
        <div>
          <p class="brand-kicker">Preferences</p>
          <h1>Workspace Settings</h1>
        </div>
        <div class="user-area">
          <div class="user-avatar"><?= $avatarInitial ?></div>
          <div class="user-meta">
            <strong><?= $safeUsername ?></strong>
            <span>Profile</span>
          </div>
          <button id="signOutBtn" type="button" class="btn btn-muted">Sign Out</button>
        </div>
      </header>

      <section class="card panel">
        <div class="panel-heading">
          <h2>Task Defaults</h2>
          <p class="panel-subtext">These defaults are applied whenever you create a new task.</p>
        </div>
        <form id="settingsForm" class="task-form" novalidate>
          <div class="field-group">
            <label for="defaultPriority">Default Priority</label>
            <select id="defaultPriority">
              <option value="High">High</option>
              <option value="Medium">Medium</option>
              <option value="Low">Low</option>
            </select>
          </div>
          <div class="field-group">
            <label for="defaultStatus">Default Status</label>
            <select id="defaultStatus">
              <option value="Pending">Pending</option>
              <option value="In Progress">In Progress</option>
              <option value="Completed">Completed</option>
            </select>
          </div>
          <div class="field-group field-span-2">
            <label for="defaultCategory">Default Category</label>
            <input id="defaultCategory" type="text" maxlength="100" placeholder="General">
          </div>
          <div class="field-group">
            <label for="defaultSort">Default Task Sorting</label>
            <select id="defaultSort">
              <option value="newest">Newest</option>
              <option value="oldest">Oldest</option>
              <option value="due-soon">Due Date (Soonest)</option>
              <option value="priority">Priority (High to Low)</option>
              <option value="status">Status</option>
              <option value="title">Title A to Z</option>
            </select>
          </div>
          <div class="field-group">
            <label for="confirmDelete" class="checkbox-label">
              <input id="confirmDelete" class="checkbox-input" type="checkbox">
              Ask for confirmation before deleting tasks
            </label>
          </div>
          <div class="field-group field-span-2">
            <button type="submit" class="btn btn-primary">Save Settings</button>
          </div>
        </form>
      </section>

      <section class="card panel mini-panel">
        <h2>Quick Actions</h2>
        <p>Need to start fresh? Reset your local preferences instantly.</p>
        <button id="resetSettingsBtn" type="button" class="btn btn-danger">Reset to Defaults</button>
      </section>

      <footer class="app-footer">© <?= date('Y') ?> FlowBoard Pro. Your settings are saved locally in this browser.</footer>
    </main>
  </div>

  <div id="statusMessage" class="status-message hidden" aria-live="polite"></div>
  <script>window.APP_USER = <?= $encodedUser ?: '{"id":0,"username":""}' ?>;</script>
  <script src="js/settings.js"></script>
</body>
</html>
