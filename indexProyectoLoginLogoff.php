<?php
require_once 'config/configApp.php';
session_start();
if (!isset($_SESSION['paginaEnCurso'])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header("Location: ".$AVistas[$_SESSION['paginaEnCurso']]);
    exit();
}
 else {
    header("Location: ".$AVistas[$_SESSION['paginaEnCurso']]);
    exit();
 }
?>