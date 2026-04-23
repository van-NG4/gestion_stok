<?php
$session_path = __DIR__ . DIRECTORY_SEPARATOR . 'sessions';
if (!is_dir($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);
@session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit();
?>
