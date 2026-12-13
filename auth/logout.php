<?php
require_once '../config/helper.php';
$_SESSION = [];
session_destroy();
alihkan('auth/login.php');
