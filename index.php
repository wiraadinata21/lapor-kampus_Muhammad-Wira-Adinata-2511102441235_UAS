<?php
require 'config/koneksi.php';
ke(isset($_SESSION['id']) ? 'pages/dashboard.php' : 'auth/login.php');
