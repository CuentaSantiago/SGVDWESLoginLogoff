<?php
require_once '../config/configApp.php';
session_start();
/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
if (!isset($_COOKIE['cookieIdioma'])) {
    setcookie("cookieIdioma", "es", strtotime("+1 week"));
}
//si el usuario cambia de idioma a uno no saleccionado 
if (isset($_REQUEST['idioma'])&&$_COOKIE['cookieIdioma']!=$_REQUEST['idioma']) {
    setcookie("cookieIdioma", $_REQUEST['idioma'], strtotime("+1 week"));
    // Recargamos la pagina para que $_COOKIE ya tenga el idioma nuevo y se marque su bandera
    header("Location: ". $_SERVER['PHP_SELF']);
    exit;
}
if (isset($_POST['submit'])) {
    $_SESSION['paginaAnterior']=$_SESSION ['paginaEnCurso'];
    $_SESSION['paginaEnCurso']=$AVistas['Login'];
    header("Location: ../".$_SESSION['paginaEnCurso']);
    exit();
}
?>
