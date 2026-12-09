<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function db(): PDO { static $connection; return $connection ??= getDatabaseConnection(); }
function e(mixed $value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . $path); exit; }
function flash(string $message, string $type = 'success'): void { $_SESSION['flash'] = ['message' => $message, 'type' => $type]; }
function takeFlash(): ?array { $value = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $value; }
function currentStudent(): ?array { return $_SESSION['student'] ?? null; }
function currentAdmin(): ?array { return $_SESSION['admin'] ?? null; }
function requireStudent(): array { if (!currentStudent()) redirect('../student/login.php'); return $_SESSION['student']; }
function requireAdmin(): array { if (!currentAdmin()) redirect('login.php'); return $_SESSION['admin']; }
function jsonResponse(array $data, int $status = 200): never { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit; }
function requestJson(): array { $data = json_decode(file_get_contents('php://input') ?: '{}', true); return is_array($data) ? $data : []; }
function requireApiStudent(): array { if (!currentStudent()) jsonResponse(['error' => 'Student authentication required.'], 401); return $_SESSION['student']; }
function requireApiAdmin(): array { if (!currentAdmin()) jsonResponse(['error' => 'Administrator authentication required.'], 401); return $_SESSION['admin']; }
