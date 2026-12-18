<?php
require_once '../config/configApp.php';
session_start();
if (isset($_POST['Cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = $AVistas['Login'];
    header("Location: ../indexProyectoLoginLogoff.php");
}
if (isset($_POST['Detalles'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = $AVistas['Detalles'];
    header("Location: ../indexProyectoLoginLogoff.php");
}
?>