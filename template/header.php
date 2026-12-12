<?php $currentUser = Auth::user(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? "ArticleHub") ?> | ArticleHub</title>
    <link rel="stylesheet" href="/Lab10Web/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<div class="app-container">
    <header class="topbar">
        <div class="brand">
            <div class="brand-icon">A</div>
            <div class="brand-text">
                <h1>ArticleHub</h1>
                <span>Content Management System</span>
            </div>
        </div>
        <div class="topbar-right">
            <span class="system-status"><span class="status-dot"></span>System Online</span>
            <?php if ($currentUser): ?>
            <div class="profile">
                <div class="profile-avatar"><?= e(strtoupper(substr($currentUser["nama"], 0, 1))) ?></div>
                <div class="profile-info">
                    <strong><?= e($currentUser["nama"]) ?></strong>
                    <small><?= e(ucfirst($currentUser["role"])) ?></small>
                </div>
            </div>
            <?php else: ?>
            <div class="profile-info"><a href="/Lab10Web/auth/login">Login</a></div>
            <?php endif; ?>
        </div>
    </header>
    <div class="layout">
        <?php include __DIR__ . "/sidebar.php"; ?>
        <main class="main-content">
