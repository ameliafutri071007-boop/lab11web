<?php
Auth::requireLogin();

$user = Auth::user();
?>

<h2>Dashboard</h2>

<p>Selamat datang, <?= htmlspecialchars($user["nama"]); ?>!</p>

<p>Email: <?= htmlspecialchars($user["email"]); ?></p>

<p>Role: <?= htmlspecialchars($user["role"]); ?></p>

<a href="/lab10_php_oop/auth/logout">Logout</a>
