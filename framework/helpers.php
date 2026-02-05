<?php

function calculate_dashboard_stats(array $links, array $users): array
{
    // Usamos funciones de arrays nativas de PHP
    $total_links = count($links);
    $total_users = count($users);
    
    // Lógica simple para encontrar el último usuario registrado (asumiendo ID incremental)
    $last_user_email = 'N/A';
    if (!empty($users)) {
        $last_user = end($users); // end() mueve el puntero al final y devuelve el elemento
        $last_user_email = $last_user['email'];
    }
    
    return [
        'total_links' => $total_links,
        'total_users' => $total_users,
        'last_user_email' => $last_user_email,
    ];
}