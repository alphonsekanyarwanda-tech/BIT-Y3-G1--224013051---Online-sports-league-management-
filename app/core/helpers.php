<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header('Location: '.$url); exit; }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'', $_POST['csrf_token']??'')){ http_response_code(419); exit('Invalid security token. Refresh and try again.'); } }
function require_login(): void { if(empty($_SESSION['user'])) redirect('index.php?route=login'); }
function require_admin(): void { require_login(); if(($_SESSION['user']['role']??'')!=='admin'){ http_response_code(403); exit('Administrator access required.'); } }
function flash(?string $message=null): ?string { if($message!==null){$_SESSION['flash']=$message;return null;} $m=$_SESSION['flash']??null; unset($_SESSION['flash']); return $m; }
function page_header(string $title): void { $user=$_SESSION['user']??null; echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' | Sports League</title><link rel="stylesheet" href="assets/css/style.css"></head><body><header class="top"><a class="brand" href="index.php">🏆 Sports League</a><nav><a href="index.php">Home</a>'; if($user){echo '<a href="index.php?route=dashboard">Dashboard</a><a href="index.php?route=teams">Teams</a><a href="index.php?route=leagues">Leagues</a><a href="index.php?route=matches">Matches</a><span class="who">'.e($user['username']).'</span><a href="index.php?route=logout">Logout</a>';}else{echo '<a href="index.php?route=register">Register</a><a href="index.php?route=login">Login</a>';} echo '</nav></header><main class="container">'; if($m=flash()) echo '<div class="alert">'.e($m).'</div>'; echo '<h1>'.e($title).'</h1>'; }
function page_footer(): void { echo '</main><footer>Online Sports League Management System · BIT Year 3 Project</footer><script src="assets/js/app.js"></script></body></html>'; }
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="'.e(csrf_token()).'">'; }
function is_admin(): bool { return ($_SESSION['user']['role']??'')==='admin'; }
