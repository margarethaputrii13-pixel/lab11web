<?php
$base = $basePath ?? rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');

Auth::logout();
header('Location: ' . $base . '/auth/login');
exit;