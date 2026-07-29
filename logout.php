<?php
require_once __DIR__ . '/config.php';
unset($_SESSION['student_id']);
redirect('/index.php');
