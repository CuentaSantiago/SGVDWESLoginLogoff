<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../config/ConexionDB_Users.php'; //archivo para conexion a la base de datos
require_once'../core/231018libreriaValidacion.php'; //archivo para validaciones
$miDB = new PDO($host,$USER,$PASSWORD); //conexion a la base de datos
// Inicialización de variables
$entradaOk = true; // Variable que nos indica que todo va bien
$aErrores = [
    'Usuario' => '',
    'Password' => ''
]; // Array donde recogemos los mensajes de error
$aRespuestas = [
    'Usuario' => '',
    'Password' => '',
    'DescUsuario' => '',
    'FechaHoraUltimaConexion' => '',
    'NumConexiones' => '',
    'Perfil' => '',
    'ImagenUsuario' => ''
]; // Array donde recogeremos las respuestas correctas (si $entradaOK)
if(isset($_POST["submit"])){
    // Validamos los datos para cada campo del formulario.
    $aRespuestas['Usuario'] = $_POST['TUsuario'] ?? '';
    $aRespuestas['Password'] = $_POST['TPassword'] ?? '';
    $aErrores['Usuario'] = validacionFormularios::comprobarAlfabetico($aRespuestas['Usuario'],100,0,1);// comprobamos si hay algun error.
    $aErrores['Password'] = validacionFormularios::comprobarAlfabetico($aRespuestas['Password'],100,0,1);// comprobamos si hay algun error.
    foreach ($aErrores as $campo => $valor) {
        if($valor !== null){
            $entradaOk = false;
        }
    }
} else{
    $entradaOk = false;        // Si el formulario no se ha rellenado nunca.
}
// Tratamiento del formulario
try{
    if($entradaOk){
        $resultadoConsulta = $miDB->prepare("select * from T01_Usuario where BINARY T01_CodUsuario = :usuario and BINARY T01_Password = SHA2(:password, 256)");//consulta
        $ActualizacionConsulta = $miDB->prepare("update T01_Usuario set T01_NumConexiones=T01_NumConexiones+1, T01_FechaHoraUltimaConexion=now() WHERE BINARY T01_CodUsuario = :usuario");//consulta
        if($resultadoConsulta->execute([
                ':usuario' =>$aRespuestas['Usuario'],
                ':password' =>$aRespuestas['Password']
        ])){
            $ActualizacionConsulta->execute([
                ':usuario' =>$aRespuestas['Usuario']]);
            $registro = $resultadoConsulta ->fetchObject();
            $aRespuestas['DescUsuario']=$registro->T01_DescUsuario;
            $aRespuestas['FechaHoraUltimaConexion']=$registro->T01_FechaHoraUltimaConexion;
            $aRespuestas['NumConexiones']=$registro->T01_NumConexiones;
            $aRespuestas['Perfil']=$registro->T01_Perfil;
            $aRespuestas['ImagenUsuario']=$registro->T01_ImagenUsuario;
            session_start();
            $_SESSION['usuarioDAW2SGVAppLoginLogoff']=$aRespuestas;
            $aRespuestas['Password']="";
            $aRespuestas['Usuario']="";
            setcookie('sessionID', $_SESSION['SSL_SESSION_ID']);
            header("Location: ./Programa.php");
            exit();
        }
    }
}catch(PDOException $e){//para atrapar excepciones
    echo $e->getMessage()."<br>";
}
finally {
// Cierra la conexion con la base de datos
    unset($resultadoConsulta);
}
/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

?>