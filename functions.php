<?php
function format_currency($amount)
{
    return '$' . number_format($amount, 2);
}

function redirect($url)
{
    header("Location: $url");
    exit();
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin()
{
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function requireAdmin()
{
    if (!isAdmin()) {
        redirect('index.php');
    }
}

function getStatusColor($status)
{
    return match (strtolower($status)) {
        'pending' => ['bg' => '#fef3c7', 'text' => '#92400e'],
        'completed' => ['bg' => '#dcfce7', 'text' => '#166534'],
        'cancelled' => ['bg' => '#fee2e2', 'text' => '#991b1b'],
        default => ['bg' => '#f1f5f9', 'text' => '#475569'],
    };
}
?>