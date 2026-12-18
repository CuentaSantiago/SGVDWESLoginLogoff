USE DBSGVDWESProyectoLoginLogoff;
INSERT INTO T02_Departamento () VALUES
  ('ADM', 'Administración', '2024-01-15 09:00:00', 125000.00, NULL),
  ('COM', 'Comercial',      '2024-01-15 09:00:00', 240000.00, NULL),
  ('FIN', 'Finanzas',       '2024-01-15 09:00:00', 180000.00, '2024-07-28 10:00:00'),
  ('TEC', 'Tecnología',     '2024-01-15 09:00:00', 310000.00, NULL),
  ('OPT', 'Optimizaciones',       '2024-01-15 09:00:00', 180000.00, '2024-07-28 10:00:00'),
  ('INV', 'Inversiones',     '2024-01-15 09:00:00', 310000.00, NULL),
  ('VEN', 'Ventas',         '2024-01-15 09:00:00', 275000.00, NULL);
INSERT INTO T01_Usuario(T01_CodUsuario, T01_Password, T01_DescUsuario) VALUES
    ('heraclio', SHA2('paso',256), 'Heraclio Borbujo'),
    ('alvaro', SHA2('paso',256), 'Alvaro Calderon'),
    ('moises', SHA2('paso',256), 'Moises Alberto Dominguez'),
    ('juanmi', SHA2('paso',256), 'Juan Miguel Dominguez'),
    ('juan', SHA2('paso',256), 'Juan Rivera'),
    ('santiago', SHA2('paso',256), 'Santiago Gonzalez'),
    ('yolanda', SHA2('paso',256), 'Yolanda Rodriguez');