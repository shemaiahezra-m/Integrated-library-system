<?php
require_once __DIR__ . '/../config/api_client.php';
try { apiRequest('/auth.php', 'POST', ['action' => 'logout']); } catch (Throwable $exception) { /* Local cleanup still completes if the API is unavailable. */ }
unset($_SESSION['student']);
session_regenerate_id(true);
header('Location: login.php'); exit;
