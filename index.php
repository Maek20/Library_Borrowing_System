<?php
require_once 'init/init.php';
if (isAdmin() || isStudent()) redirect('dashboard.php');
redirect('login.php');
