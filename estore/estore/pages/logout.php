<?php
// pages/logout.php
require_once __DIR__ . '/../session.php';
logoutUser();
header('Location: index.php?page=home');
exit;