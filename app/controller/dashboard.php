<?php

$title = "Dashboard";

// 1. Obtener los datos crudos (arrays) desde la base de datos
$links = $db->query('SELECT * FROM links')->get();
$users = $db->query('SELECT * FROM users')->get();

// 2. Procesar los arrays con nuestra función de ayuda
$stats = calculate_dashboard_stats($links, $users);

// 3. Pasar el array de estadísticas a la vista
require __DIR__ . '/../../resources/dashboard.template.php';