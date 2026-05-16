<?php
require_once __DIR__ . '/../../includes/helpers.php';
session_destroy();
header('Location: /lms/index.php');
exit;
