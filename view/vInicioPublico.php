<!DOCTYPE html>
<html lang="es">
    <!--
    Autor: Santiago González Vicente
    Fecha Modificacion: 2026-09-28
    Descripcion: Indice DAW2
    -->
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="image/jpg" href="webroot/favicon/favicon.ico">
        <link rel="stylesheet" type="text/css" href="webroot/css/estilos.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Santiago González Vicente</title>
    </head>
    <body>
        <nav>
            <img src="webroot/images/images.png" alt="Logo"/>
            <h1>Proyecto LogIn LogOff</h1>
            <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
                <select name="idioma" id="idioma" onchange="this.form.submit()">
                    <option value="es" <?php echo ($_COOKIE['cookieIdioma'] == 'es') ? 'selected' : ''; ?>>🇪🇸 Español</option>
                    <option value="en" <?php echo ($_COOKIE['cookieIdioma'] == 'en') ? 'selected' : ''; ?>>🇬🇧 English</option>
                    <option value="pt" <?php echo ($_COOKIE['cookieIdioma'] == 'pt') ? 'selected' : ''; ?>>🇵🇹 Português</option>
                </select>
            </form>
        </nav>
        <main>
            <div><img scr="webroot/images/esquema.png" alt="Esquema"/></div>
            <form name="input" action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post">
                <div class="botones"><input type="submit" name="submit" value="Login"/></div>
            </form>
        </main>
        <footer>
            <p><time datetime="2026-09-12">2026-2027</time> IES LOS SAUCES. ©Todos los derechos reservados</p>
            <p>Santiago González Vicente. 14/09/2026</p>
            <a href="https://github.com/CuentaSantiago/SGVTema5ProyectoLogInLogOff"><i class="fa fa-github" style="font-size:40px; margin-right: 15px;"></i></a>
            <a href="../../../SGVDWESProyectoDWES/indexProyectoDWES.php"><i class="fa fa-home" style="font-size:40px; margin-right: 15px;"></i></a>
        </footer>
    </body>
</html>
<?php
require_once '../controller/cInicioPublico.php';
?>