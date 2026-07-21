<?php
require_once __DIR__ . '/../config.php';
redirect(!empty($_SESSION['admin_id']) ? '/admin/dashboard.php' : '/admin/login.php');
