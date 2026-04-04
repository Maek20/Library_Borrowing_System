<?php
$db_host = '127.0.0.1'; // you can use localhost
$db_name = 'library_db'; // database name
$db_user = 'root';
$db_pass = '';
$db_port = 3306;

define('FINE_PER_DAY', 0.50);

// MySQLi connect
$db = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);

if ($db->connect_error) {
    echo '
    <div style="font-family:system-ui;max-width:520px;margin:60px auto;padding:28px;
         background:#f8d7da;border:1px solid #f1aeb5;border-radius:10px;color:#58151c;">
        <h4>&#9888; Database Connection Error</h4>
        <p><strong>' . $db->connect_error . '</strong></p>
        <p class="mb-0">Edit credentials in <code>init/db.init.php</code> and ensure MySQL is running.</p>
    </div>';
    die();
}

$db->set_charset('utf8mb4');
