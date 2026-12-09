<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function studentEscape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function requireStudentSession(): array
{
    if (empty($_SESSION['student'])) {
        header('Location: login.php');
        exit;
    }
    return $_SESSION['student'];
}
