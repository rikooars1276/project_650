<?php
// Gerbang utama: arahkan ke login atau dashboard sesuai role
require_once 'config/helper.php';
alihkan(sudah_login() ? dashboard_role() : 'auth/login.php');
