<?php
session_start();
session_unset();
session_destroy();

if (isset($_GET['from']) && $_GET['from'] === 'paciente') {
    header("Location: login_paciente.php");
} else {
    header("Location: login.php");
}
exit();
?>