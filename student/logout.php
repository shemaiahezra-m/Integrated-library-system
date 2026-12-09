<?php
require_once __DIR__ . '/../config/auth.php';
unset($_SESSION['student']); session_regenerate_id(true); flash('You have been signed out.'); redirect('login.php');
