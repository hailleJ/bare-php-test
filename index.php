<?php
header('Content-Type: text/html; charset=utf-8');
echo "<h1>Bare PHP works</h1>";
echo "<p>Served by PHP " . phpversion() . " on port " . ($_SERVER['SERVER_PORT'] ?? '?') . "</p>";
echo "<p>Time: " . date('c') . "</p>";
