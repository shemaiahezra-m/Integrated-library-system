<?php
require_once __DIR__ . '/../config/auth.php';
unset($_SESSION['admin']); session_regenerate_id(true); flash('You have been signed out.'); redirect('login.php');
