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
  <title>FlowBoard Pro | Dashboard</title>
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
        <a class="sidebar-link active" href="#overview">Dashboard</a>
        <a class="sidebar-link" href="#tasks">Tasks</a>
        <a class="sidebar-link" href="#completed">Completed</a>
        <a class="sidebar-link" href="#priority">Priority</a>
        <a class="sidebar-link" href="settings.php">Settings</a>
      </nav>
      <p class="sidebar-note">Create momentum daily with focused execution and clean workflows.</p>
    </aside>

    <main class="app-main">
      <header class="top-header card">
        <div>
          <p class="brand-kicker">Overview</p>
          <h1>Project Dashboard</h1>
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

      <section id="overview" class="stats-grid">
        <article class="card stat-card">
          <p>Total Tasks</p>
          <h3 id="totalCount">0</h3>
        </article>
        <article class="card stat-card">
          <p>Pending</p>
          <h3 id="pendingCount">0</h3>
        </article>
        <article class="card stat-card">
          <p>In Progress</p>
          <h3 id="progressCount">0</h3>
        </article>
        <article class="card stat-card">
          <p>Completed</p>
          <h3 id="completedCount">0</h3>
        </article>
        <article class="card stat-card stat-card-accent">
          <p>High Priority</p>
          <h3 id="highPriorityCount">0</h3>
        </article>
      </section>

      <section id="tasks" class="card panel">
        <div class="panel-heading">
          <h2>Create Task</h2>
          <p class="panel-subtext">Add complete task details with status, due date, and category.</p>
        </div>
        <form id="taskForm" class="task-form" novalidate>
          <div class="field-group field-span-2">
            <label for="title">Title</label>
            <input id="title" type="text" maxlength="255" required>
          </div>
          <div class="field-group field-span-2">
            <label for="description">Description</label>
            <textarea id="description" rows="4"></textarea>
          </div>
          <div class="field-group">
            <label for="priority">Priority</label>
            <select id="priority">
              <option value="High">High</option>
              <option value="Medium" selected>Medium</option>
              <option value="Low">Low</option>
            </select>
          </div>
          <div class="field-group">
            <label for="status">Status</label>
            <select id="status">
              <option value="Pending" selected>Pending</option>
              <option value="In Progress">In Progress</option>
              <option value="Completed">Completed</option>
            </select>
          </div>
          <div class="field-group">
            <label for="dueDate">Due Date</label>
            <input id="dueDate" type="date">
          </div>
          <div class="field-group">
            <label for="category">Category</label>
            <input id="category" type="text" maxlength="100" placeholder="General">
          </div>
          <div class="field-group field-span-2">
            <button type="submit" class="btn btn-primary">Add Task</button>
          </div>
        </form>
      </section>

      <section class="card panel">
        <div class="panel-heading">
          <h2>Task Board</h2>
          <p class="panel-subtext">Search, filter, and sort your tasks in real time.</p>
        </div>
        <div class="task-utilities">
          <button id="refreshTasksBtn" type="button" class="btn btn-muted">Refresh</button>
          <button id="exportTasksBtn" type="button" class="btn btn-muted">Export JSON</button>
          <button id="clearCompletedBtn" type="button" class="btn btn-danger">Clear Completed</button>
        </div>
        <div class="smart-filters">
          <button id="smartAllBtn" type="button" class="btn btn-muted smart-filter active">All Tasks</button>
          <button id="smartUrgentBtn" type="button" class="btn btn-muted smart-filter">Urgent</button>
          <button id="smartOverdueBtn" type="button" class="btn btn-muted smart-filter">Overdue</button>
          <button id="smartEasyBtn" type="button" class="btn btn-muted smart-filter">Easy (Low Priority)</button>
        </div>
        <div class="task-controls">
          <input id="searchInput" type="text" class="control-input" placeholder="Search title, description, or category">
          <select id="priorityFilter" class="control-select">
            <option value="all">All Priorities</option>
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
          </select>
          <select id="statusFilter" class="control-select">
            <option value="all">All Status</option>
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
          </select>
          <select id="sortSelect" class="control-select">
            <option value="newest">Newest</option>
            <option value="oldest">Oldest</option>
            <option value="due-soon">Due Date (Soonest)</option>
            <option value="priority">Priority (High → Low)</option>
            <option value="status">Status</option>
            <option value="title">Title A → Z</option>
          </select>
          <button id="clearFilters" type="button" class="btn btn-muted">Clear</button>
        </div>
        <p id="resultInfo" class="result-info">Showing 0 of 0 tasks</p>
        <div id="smartAlerts" class="smart-alerts hidden"></div>
        <p id="emptyState" class="empty-state hidden">No tasks found. Create your first task to get started.</p>
        <div id="taskGrid" class="task-grid"></div>
      </section>

      <section class="card panel">
        <div class="panel-heading">
          <h2>Productivity Insights</h2>
          <p class="panel-subtext">Quick signals to help you plan your day.</p>
        </div>
        <div class="insights-grid">
          <article class="card insight-card">
            <p>Completed This Week</p>
            <h3 id="completedThisWeek">0</h3>
          </article>
          <article class="card insight-card">
            <p>Most Productive Day</p>
            <h3 id="mostProductiveDay">N/A</h3>
          </article>
          <article class="card insight-card">
            <p>Pending Workload</p>
            <h3 id="pendingWorkload">0</h3>
          </article>
        </div>
      </section>

      <section class="card panel">
        <div class="panel-heading">
          <h2>Timeline View</h2>
          <p class="panel-subtext">What needs to be done next in sequence.</p>
        </div>
        <div id="timelineView" class="timeline-view"></div>
      </section>

      <section class="card panel">
        <div class="panel-heading">
          <h2>Task Intelligence</h2>
          <p class="panel-subtext">AI-style prioritization based on urgency, due dates, and status.</p>
        </div>
        <div class="intelligence-grid">
          <article class="card intelligence-card">
            <p>Next Best Task</p>
            <h3 id="nextBestTaskTitle">No recommendation yet</h3>
            <small id="nextBestTaskReason">Create tasks with due dates or high priority to get recommendations.</small>
          </article>
          <article class="card intelligence-card">
            <p>Daily Focus (Top 3)</p>
            <div id="dailyFocusList" class="daily-focus-list"></div>
          </article>
        </div>
      </section>

      <section class="mini-grid">
        <article id="completed" class="card panel mini-panel">
          <h2>Completed</h2>
          <p><strong id="completedMiniCount">0</strong> tasks are marked as completed.</p>
        </article>
        <article id="priority" class="card panel mini-panel">
          <h2>Priority</h2>
          <p><strong id="priorityMiniCount">0</strong> tasks currently need high-priority focus.</p>
        </article>
        <article id="settings" class="card panel mini-panel">
          <h2>Settings</h2>
          <p>Open the dedicated settings page to customize task defaults and dashboard behavior.</p>
          <a class="btn btn-muted" href="settings.php">Open Settings</a>
        </article>
      </section>

      <section id="contact" class="card panel contact-panel">
        <h2>Contact Us</h2>
        <p class="contact-company">FlowBoard Pro</p>
        <p class="panel-subtext">Share feedback or product questions and our team will reply by email.</p>
        <form id="contactForm" class="contact-form" novalidate>
          <div class="field-group">
            <label for="contactName">Name</label>
            <input id="contactName" type="text" maxlength="120" required>
          </div>
          <div class="field-group">
            <label for="contactEmail">Email</label>
            <input id="contactEmail" type="email" maxlength="190" required>
          </div>
          <div class="field-group field-span-2">
            <label for="contactMessage">Message</label>
            <textarea id="contactMessage" rows="4" required></textarea>
          </div>
          <div class="field-group field-span-2">
            <button type="submit" class="btn btn-primary">Send Message</button>
          </div>
        </form>
      </section>

      <footer class="app-footer">© <?= date('Y') ?> FlowBoard Pro. Built with PHP, MySQL, and session-based security.</footer>
    </main>
  </div>

  <aside id="editModal" class="modal" aria-hidden="true">
    <div class="modal-card card">
      <h2>Edit Task</h2>
      <form id="editForm" class="task-form" novalidate>
        <div class="field-group field-span-2">
          <label for="editTitle">Title</label>
          <input id="editTitle" type="text" maxlength="255" required>
        </div>
        <div class="field-group field-span-2">
          <label for="editDescription">Description</label>
          <textarea id="editDescription" rows="4"></textarea>
        </div>
        <div class="field-group">
          <label for="editPriority">Priority</label>
          <select id="editPriority">
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
          </select>
        </div>
        <div class="field-group">
          <label for="editStatus">Status</label>
          <select id="editStatus">
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
          </select>
        </div>
        <div class="field-group">
          <label for="editDueDate">Due Date</label>
          <input id="editDueDate" type="date">
        </div>
        <div class="field-group">
          <label for="editCategory">Category</label>
          <input id="editCategory" type="text" maxlength="100">
        </div>
        <div class="modal-actions field-span-2">
          <button id="cancelEdit" class="btn btn-muted" type="button">Cancel</button>
          <button class="btn btn-primary" type="submit">Save Changes</button>
        </div>
      </form>
    </div>
  </aside>

  <div id="statusMessage" class="status-message hidden" aria-live="polite"></div>
  <script>window.APP_USER = <?= $encodedUser ?: '{"id":0,"username":""}' ?>;</script>
  <script src="js/app.js"></script>
</body>
</html>
