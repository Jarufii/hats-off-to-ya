<?php
require __DIR__ . '/../Auth/middleware.php';
require __DIR__ . '/../Config/db.php';
requireRole('admin');

echo "<h2>System Control Panel</h2>";
?>