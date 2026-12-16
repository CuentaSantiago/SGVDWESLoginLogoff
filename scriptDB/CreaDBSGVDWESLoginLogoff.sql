CREATE DATABASE IF NOT EXISTS DBSGVDWESProyectoLoginLogoff;
USE DBSGVDWESProyectoLoginLogoff;

CREATE TABLE IF NOT EXISTS T01_Usuario (
    T01_CodUsuario VARCHAR(8) NOT NULL PRIMARY KEY,
    T01_Password VARCHAR(255) NOT NULL,
    T01_DescUsuario VARCHAR(255) NOT NULL,
    T01_FechaHoraUltimaConexion DATETIME DEFAULT now(),
    T01_NumConexiones INT NOT NULL DEFAULT 0,
    T01_Perfil ENUM('usuario', 'administrador') NOT NULL DEFAULT 'usuario',
    T01_ImagenUsuario LONGBLOB NULL,
    CHECK (CHAR_LENGTH(T01_CodUsuario) BETWEEN 4 AND 8)
);

CREATE TABLE IF NOT EXISTS T02_Departamento (
    T02_CodDepartamento CHAR(3) NOT NULL,
    T02_DescDepartamento VARCHAR(255) NOT NULL,
    T02_FechaCreacionDepartamento DATETIME NOT NULL DEFAULT now(),
    T02_VolumenDeNegocio FLOAT NOT NULL,
    T02_FechaBajaDepartamento DATETIME NULL,
    PRIMARY KEY (T02_CodDepartamento)
);

CREATE USER 'userSGVLoginLogoff'@'%' IDENTIFIED BY 'paso';
GRANT ALL ON DBSGVDWESProyectoLoginLogoff.* to 'userSGVLoginLogoff'@'%';

CREATE USER 'user1&1DAWSGV'@'%' IDENTIFIED BY 'paso';
GRANT ALL ON DBSGVDWESProyectoLoginLogoff.* to 'user1&1DAWSGV'@'%';