<?php
require_once '../config/configApp.php';
if (isset($_REQUEST['Cancelar'])) {
    $_SESSION['paginaAnterior'] = $_SESSION['paginaEnCurso'];
    $_SESSION['paginaEnCurso'] = $AVistas['inicioPrivado'];
    header('Location: ../indexProyectoLoginLogoff.php');
}
?>