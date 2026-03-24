-- ===============================================
-- DATOS DE EJEMPLO - MILAGRO DE VIDA
-- Población de tablas con información inicial
-- ===============================================

USE milagro_vida_db;

-- ===============================================
-- INSERTAR ESPECIALIDADES
-- ===============================================
INSERT INTO especialidades (codigo, nombre, descripcion, area_enfoque, estado) VALUES
('ESP001', 'Fisioterapia', 'Especialización en terapia física y rehabilitación motora', 'Motricidad', 'activo'),
('ESP002', 'Terapia Ocupacional', 'Desarrollo de habilidades para la vida diaria', 'Autonomía', 'activo'),
('ESP003', 'Terapia del Lenguaje', 'Comunicación y desarrollo del habla', 'Lenguaje', 'activo'),
('ESP004', 'Psicología Clínica', 'Apoyo emocional y conductual', 'Salud Mental', 'activo'),
('ESP005', 'Enfermería Especializada', 'Cuidados médicos especializados', 'Salud', 'activo'),
('ESP006', 'Trabajo Social', 'Apoyo familiar y comunitario', 'Social', 'activo'),
('ESP007', 'Terapia Conductual', 'Modificación de conductas y desarrollo de habilidades sociales', 'Conducta', 'activo'),
('ESP008', 'Nutrición Clínica', 'Planes alimenticios especializados', 'Nutrición', 'activo');

-- ===============================================
-- INSERTAR TERAPEUTAS
-- ===============================================
INSERT INTO terapeutas (cedula, nombre, apellido, fecha_nacimiento, telefono, email, direccion, id_especialidad, licencia_profesional, fecha_contratacion, salario, estado) VALUES
('NM-FT-001', 'Sylvia', 'Torres', '1975-03-15', '575-644-6306', 'sylvia.torres@milagrodevida.org', '1591 E. Lohman Ave. Suite A, Las Cruces, NM', 1, 'PT-NM-78945', '2003-06-01', 75000.00, 'activo'),
('NM-TO-002', 'María', 'González', '1982-07-22', '575-555-0102', 'maria.gonzalez@milagrodevida.org', '205 First Street, Anthony, NM', 2, 'OT-NM-65432', '2010-03-15', 62000.00, 'activo'),
('NM-SL-003', 'Carlos', 'Ramírez', '1978-11-30', '575-555-0103', 'carlos.ramirez@milagrodevida.org', '2249 Santa Ana, Las Cruces, NM', 3, 'SLP-NM-98765', '2008-09-01', 58000.00, 'activo'),
('NM-PSI-004', 'Ana', 'Martínez', '1985-05-18', '575-555-0104', 'ana.martinez@milagrodevida.org', '1591 E. Lohman Ave. Suite A, Las Cruces, NM', 4, 'PSY-NM-11223', '2012-01-10', 68000.00, 'activo'),
('NM-ENF-005', 'Roberto', 'Sánchez', '1980-09-25', '575-555-0105', 'roberto.sanchez@milagrodevida.org', '205 First Street, Anthony, NM', 5, 'RN-NM-44556', '2015-06-20', 55000.00, 'activo'),
('NM-TS-006', 'Laura', 'Hernández', '1988-02-14', '575-555-0106', 'laura.hernandez@milagrodevida.org', '2249 Santa Ana, Las Cruces, NM', 6, 'SW-NM-77889', '2016-08-05', 52000.00, 'activo'),
('NM-TC-007', 'José', 'López', '1983-12-08', '575-555-0107', 'jose.lopez@milagrodevida.org', '1591 E. Lohman Ave. Suite A, Las Cruces, NM', 7, 'BCBA-NM-99001', '2014-04-12', 72000.00, 'activo'),
('NM-NUT-008', 'Patricia', 'Flores', '1986-06-19', '575-555-0108', 'patricia.flores@milagrodevida.org', '205 First Street, Anthony, NM', 8, 'RD-NM-33445', '2017-10-30', 54000.00, 'activo');

-- ===============================================
-- INSERTAR PACIENTES
-- ===============================================
INSERT INTO pacientes (codigo_paciente, nombre, apellido, fecha_nacimiento, edad, genero, tipo_sangre, alergias, telefono, email, direccion, ciudad, estado_usa, codigo_postal, contacto_emergencia, telefono_emergencia, relacion_emergencia, diagnostico_principal, tipo_discapacidad, nivel_severidad, fecha_diagnostico, requiere_apoyo_24h, seguro_medico, numero_poliza, estado_paciente) VALUES
('PAC-2024-001', 'Miguel', 'Ángel Rodríguez', '2005-04-15', 19, 'M', 'O+', 'Penicilina', '575-555-1001', 'mrodriguez@email.com', '123 Main Street', 'Las Cruces', 'New Mexico', '88001', 'Rosa Rodríguez', '575-555-1002', 'Madre', 'Trastorno del Espectro Autista (TEA) - Nivel 2', 'Autismo', 'Moderado', '2007-03-10', FALSE, 'Medicaid New Mexico', 'MED-NM-45678', 'activo'),
('PAC-2024-002', 'Sofia', 'Martínez García', '2010-08-22', 14, 'F', 'A+', 'Ninguna', '575-555-2001', 'smartinez@email.com', '456 Oak Avenue', 'Las Cruces', 'New Mexico', '88001', 'Juan Martínez', '575-555-2002', 'Padre', 'Síndrome de Down', 'Síndrome de Down', 'Moderado', '2010-08-22', FALSE, 'Blue Cross Blue Shield', 'BCBS-98765', 'activo'),
('PAC-2024-003', 'Daniel', 'Fernández Cruz', '2008-11-30', 15, 'M', 'B+', 'Látex', '575-555-3001', NULL, '789 Elm Street', 'Anthony', 'New Mexico', '88021', 'Carmen Cruz', '575-555-3002', 'Madre', 'Parálisis Cerebral Espástica', 'Parálisis Cerebral', 'Severo', '2009-01-15', TRUE, 'Medicaid New Mexico', 'MED-NM-11223', 'activo'),
('PAC-2024-004', 'Isabella', 'López Ramírez', '2012-05-18', 12, 'F', 'AB+', 'Mariscos', '575-555-4001', 'ilopez@email.com', '321 Pine Road', 'Las Cruces', 'New Mexico', '88011', 'Pedro López', '575-555-4002', 'Padre', 'Discapacidad Intelectual Moderada', 'Intelectual', 'Moderado', '2014-06-20', FALSE, 'Presbyterian Health Plan', 'PHP-55678', 'activo'),
('PAC-2024-005', 'Alejandro', 'Torres Sánchez', '2006-03-10', 18, 'M', 'O-', 'Aspirina', '575-555-5001', 'atorres@email.com', '654 Cedar Lane', 'Las Cruces', 'New Mexico', '88001', 'María Torres', '575-555-5002', 'Madre', 'TDAH con Trastorno de Aprendizaje', 'TDAH', 'Leve', '2011-09-15', FALSE, 'United Healthcare', 'UHC-77889', 'activo'),
('PAC-2024-006', 'Valentina', 'Gómez Pérez', '2015-09-25', 9, 'F', 'A-', 'Ninguna', '575-555-6001', NULL, '987 Maple Drive', 'Anthony', 'New Mexico', '88021', 'Luis Gómez', '575-555-6002', 'Padre', 'Trastorno del Espectro Autista (TEA) - Nivel 1', 'Autismo', 'Leve', '2017-04-08', FALSE, 'Molina Healthcare', 'MOL-33445', 'activo'),
('PAC-2024-007', 'Gabriel', 'Ruiz Morales', '2009-12-12', 14, 'M', 'B-', 'Polen', '575-555-7001', 'gruiz@email.com', '147 Birch Avenue', 'Las Cruces', 'New Mexico', '88011', 'Ana Morales', '575-555-7002', 'Madre', 'Síndrome de Williams', 'Síndrome de Williams', 'Moderado', '2010-08-30', FALSE, 'Medicaid New Mexico', 'MED-NM-99001', 'activo'),
('PAC-2024-008', 'Emma', 'Díaz Castillo', '2013-07-07', 11, 'F', 'O+', 'Gluten', '575-555-8001', 'ediaz@email.com', '258 Spruce Street', 'Las Cruces', 'New Mexico', '88001', 'Carlos Díaz', '575-555-8002', 'Padre', 'Trastorno de Ansiedad Generalizada con Discapacidad de Aprendizaje', 'Ansiedad', 'Moderado', '2018-02-14', FALSE, 'Presbyterian Health Plan', 'PHP-66778', 'activo'),
('PAC-2024-009', 'Lucas', 'Herrera Silva', '2007-02-28', 17, 'M', 'AB-', 'Penicilina, Frutos secos', '575-555-9001', 'lherrera@email.com', '369 Willow Court', 'Anthony', 'New Mexico', '88021', 'Elena Silva', '575-555-9002', 'Madre', 'Trastorno del Espectro Autista (TEA) - Nivel 3', 'Autismo', 'Severo', '2008-10-15', TRUE, 'Medicaid New Mexico', 'MED-NM-22334', 'activo'),
('PAC-2024-010', 'Mia', 'Castro Ortiz', '2011-10-20', 13, 'F', 'A+', 'Ninguna', '575-555-1101', 'mcastro@email.com', '741 Ash Boulevard', 'Las Cruces', 'New Mexico', '88001', 'Jorge Castro', '575-555-1102', 'Padre', 'Síndrome de Asperger', 'Asperger', 'Leve', '2014-05-22', FALSE, 'Blue Cross Blue Shield', 'BCBS-44556', 'activo');

-- ===============================================
-- INSERTAR SERVICIOS
-- ===============================================
INSERT INTO servicios (codigo_servicio, nombre, descripcion, tipo_servicio, duracion_minutos, costo, requiere_autorizacion, capacidad_maxima, id_especialidad, ubicacion, estado) VALUES
('SRV-001', 'Habilitación de Día Intensiva', 'Programa diurno completo con actividades estructuradas para desarrollo de habilidades', 'Habilitacion_Dia', 480, 150.00, TRUE, 15, 2, 'Lohman Ave', 'activo'),
('SRV-002', 'Inclusión Comunitaria Grupal', 'Actividades en la comunidad para fomentar la integración social', 'Inclusion_Comunitaria', 240, 80.00, FALSE, 8, 6, 'Anthony', 'activo'),
('SRV-003', 'Acceso Comunitario Educativo', 'Participación en clases y actividades educativas apropiadas', 'Acceso_Comunitario', 180, 60.00, FALSE, 10, 2, 'Santa Ana', 'activo'),
('SRV-004', 'Vida con Apoyo 24 Horas', 'Supervisión y apoyo continuo en entorno residencial', 'Vida_Apoyo', 1440, 250.00, TRUE, 4, 5, 'Residencia', 'activo'),
('SRV-005', 'Vida Independiente - Apoyo Parcial', 'Servicios de apoyo menos de 24 horas para vida independiente', 'Vida_Independiente', 360, 100.00, TRUE, 6, 6, 'Domicilio', 'activo'),
('SRV-006', 'Vida en Familia - Apoyo Especializado', 'Apoyo diseñado para familias que cuidan a su ser querido', 'Vida_Familia', 240, 90.00, FALSE, 5, 6, 'Domicilio', 'activo'),
('SRV-007', 'Empleo Integrado - Capacitación', 'Preparación y apoyo para empleo en la comunidad', 'Empleo_Integrado', 300, 75.00, FALSE, 6, 2, 'Lohman Ave', 'activo'),
('SRV-008', 'Terapia Física Individual', 'Sesiones individuales de fisioterapia', 'Terapia_Fisica', 60, 85.00, TRUE, 1, 1, 'Lohman Ave', 'activo'),
('SRV-009', 'Terapia Ocupacional Grupal', 'Desarrollo de habilidades para vida diaria en grupo', 'Terapia_Ocupacional', 90, 70.00, TRUE, 4, 2, 'Anthony', 'activo'),
('SRV-010', 'Enfermería Especializada a Domicilio', 'Servicios de enfermería en el hogar del paciente', 'Enfermeria', 120, 95.00, TRUE, 1, 5, 'Domicilio', 'activo'),
('SRV-011', 'Apoyo en el Hogar - Cuidado Directo', 'Asistencia personal y cuidado en el hogar', 'Apoyo_Hogar', 240, 65.00, FALSE, 1, 5, 'Domicilio', 'activo'),
('SRV-012', 'Terapia del Lenguaje Individual', 'Sesiones individuales para desarrollo del habla y comunicación', 'Terapia_Ocupacional', 60, 80.00, TRUE, 1, 3, 'Santa Ana', 'activo');

-- ===============================================
-- INSERTAR INSTALACIONES
-- ===============================================
INSERT INTO instalaciones (codigo_instalacion, nombre, direccion, ciudad, estado_usa, codigo_postal, telefono, capacidad_total, tiene_acceso_discapacitados, tiene_estacionamiento, numero_salas, horario_apertura, horario_cierre, encargado, estado) VALUES
('INST-001', 'Centro Principal Lohman', '1591 E. Lohman Ave. Suite A', 'Las Cruces', 'New Mexico', '88001', '575-644-6306', 50, TRUE, TRUE, 8, '07:00:00', '18:00:00', 'Sylvia Torres', 'activo'),
('INST-002', 'Centro Comunitario Anthony', '205 First Street', 'Anthony', 'New Mexico', '88021', '575-650-4444', 30, TRUE, TRUE, 5, '08:00:00', '17:00:00', 'María González', 'activo'),
('INST-003', 'Centro de Terapias Santa Ana', '2249 Santa Ana', 'Las Cruces', 'New Mexico', '88011', '575-644-6306', 25, TRUE, TRUE, 4, '08:00:00', '16:00:00', 'Carlos Ramírez', 'activo');

-- ===============================================
-- INSERTAR INSCRIPCIONES
-- ===============================================
INSERT INTO inscripciones (codigo_inscripcion, id_paciente, id_servicio, fecha_inscripcion, fecha_inicio, fecha_fin, estado_inscripcion, numero_autorizacion, aseguradora, monto_cubierto, monto_copago, observaciones) VALUES
('INS-2024-001', 1, 1, '2024-01-15', '2024-02-01', '2024-12-31', 'activa', 'AUTH-2024-0001', 'Medicaid New Mexico', 140.00, 10.00, 'Requiere seguimiento conductual'),
('INS-2024-002', 2, 3, '2024-01-20', '2024-02-05', '2024-12-31', 'activa', 'AUTH-2024-0002', 'Blue Cross Blue Shield', 55.00, 5.00, 'Progreso satisfactorio'),
('INS-2024-003', 3, 4, '2024-01-10', '2024-01-15', '2025-01-15', 'activa', 'AUTH-2024-0003', 'Medicaid New Mexico', 250.00, 0.00, 'Requiere apoyo 24/7'),
('INS-2024-004', 4, 2, '2024-02-01', '2024-02-15', '2024-12-31', 'activa', NULL, 'Presbyterian Health Plan', 75.00, 5.00, 'Buena adaptación social'),
('INS-2024-005', 5, 7, '2024-01-25', '2024-02-10', '2024-12-31', 'activa', NULL, 'United Healthcare', 70.00, 5.00, 'Interesado en empleo de jardinería'),
('INS-2024-006', 6, 9, '2024-02-05', '2024-02-20', '2024-12-31', 'activa', 'AUTH-2024-0006', 'Molina Healthcare', 65.00, 5.00, 'Desarrollo de habilidades motoras finas'),
('INS-2024-007', 7, 1, '2024-01-18', '2024-02-01', '2024-12-31', 'activa', 'AUTH-2024-0007', 'Medicaid New Mexico', 140.00, 10.00, 'Excelente progreso en comunicación'),
('INS-2024-008', 8, 12, '2024-02-10', '2024-02-25', '2024-12-31', 'activa', 'AUTH-2024-0008', 'Presbyterian Health Plan', 75.00, 5.00, 'Trabajo en ansiedad social'),
('INS-2024-009', 9, 4, '2024-01-12', '2024-01-20', '2025-01-20', 'activa', 'AUTH-2024-0009', 'Medicaid New Mexico', 250.00, 0.00, 'Necesita entorno estructurado'),
('INS-2024-010', 10, 8, '2024-02-08', '2024-02-22', '2024-12-31', 'activa', 'AUTH-2024-0010', 'Blue Cross Blue Shield', 80.00, 5.00, 'Mejora en coordinación motora');

-- ===============================================
-- INSERTAR HORARIOS
-- ===============================================
INSERT INTO horarios (id_servicio, id_terapeuta, id_instalacion, dia_semana, hora_inicio, hora_fin, duracion_minutos, cupo_maximo, cupo_ocupado, sala, modalidad, estado) VALUES
(1, 2, 1, 'Lunes', '08:00:00', '16:00:00', 480, 15, 8, 'Sala Principal A', 'Presencial', 'activo'),
(1, 2, 1, 'Martes', '08:00:00', '16:00:00', 480, 15, 8, 'Sala Principal A', 'Presencial', 'activo'),
(1, 2, 1, 'Miércoles', '08:00:00', '16:00:00', 480, 15, 8, 'Sala Principal A', 'Presencial', 'activo'),
(1, 2, 1, 'Jueves', '08:00:00', '16:00:00', 480, 15, 8, 'Sala Principal A', 'Presencial', 'activo'),
(1, 2, 1, 'Viernes', '08:00:00', '16:00:00', 480, 15, 8, 'Sala Principal A', 'Presencial', 'activo'),
(2, 6, 2, 'Martes', '09:00:00', '13:00:00', 240, 8, 4, 'Sala Comunitaria', 'Presencial', 'activo'),
(2, 6, 2, 'Jueves', '09:00:00', '13:00:00', 240, 8, 4, 'Sala Comunitaria', 'Presencial', 'activo'),
(3, 2, 3, 'Lunes', '09:00:00', '12:00:00', 180, 10, 6, 'Aula Educativa', 'Presencial', 'activo'),
(3, 2, 3, 'Miércoles', '09:00:00', '12:00:00', 180, 10, 6, 'Aula Educativa', 'Presencial', 'activo'),
(3, 2, 3, 'Viernes', '09:00:00', '12:00:00', 180, 10, 6, 'Aula Educativa', 'Presencial', 'activo'),
(8, 1, 1, 'Lunes', '08:00:00', '09:00:00', 60, 1, 1, 'Sala Terapia 1', 'Presencial', 'activo'),
(8, 1, 1, 'Lunes', '09:30:00', '10:30:00', 60, 1, 1, 'Sala Terapia 1', 'Presencial', 'activo'),
(8, 1, 1, 'Martes', '08:00:00', '09:00:00', 60, 1, 1, 'Sala Terapia 1', 'Presencial', 'activo'),
(8, 1, 1, 'Miércoles', '08:00:00', '09:00:00', 60, 1, 1, 'Sala Terapia 1', 'Presencial', 'activo'),
(9, 2, 2, 'Martes', '10:00:00', '11:30:00', 90, 4, 3, 'Sala Ocupacional', 'Presencial', 'activo'),
(9, 2, 2, 'Jueves', '10:00:00', '11:30:00', 90, 4, 3, 'Sala Ocupacional', 'Presencial', 'activo'),
(12, 3, 3, 'Lunes', '09:00:00', '10:00:00', 60, 1, 1, 'Sala Lenguaje', 'Presencial', 'activo'),
(12, 3, 3, 'Miércoles', '09:00:00', '10:00:00', 60, 1, 1, 'Sala Lenguaje', 'Presencial', 'activo'),
(12, 3, 3, 'Viernes', '09:00:00', '10:00:00', 60, 1, 1, 'Sala Lenguaje', 'Presencial', 'activo');

-- ===============================================
-- INSERTAR CITAS
-- ===============================================
INSERT INTO citas (codigo_cita, id_paciente, id_terapeuta, id_servicio, id_instalacion, fecha_cita, hora_inicio, hora_fin, duracion_minutos, estado_cita, modalidad, motivo_consulta, diagnostico_sesion, tratamiento_aplicado, observaciones, costo_sesion, pago_realizado, metodo_pago) VALUES
('CIT-2024-001', 1, 2, 1, 1, '2024-02-19', '08:00:00', '16:00:00', 480, 'completada', 'Presencial', 'Sesión regular de habilitación diurna', 'Progreso en habilidades sociales', 'Actividades grupales estructuradas, ejercicios de comunicación', 'Excelente participación', 150.00, TRUE, 'Seguro'),
('CIT-2024-002', 3, 1, 8, 1, '2024-02-19', '08:00:00', '09:00:00', 60, 'completada', 'Presencial', 'Terapia física para parálisis cerebral', 'Mejora en tono muscular', 'Ejercicios de estiramiento, fortalecimiento de tronco', 'Respuesta positiva al tratamiento', 85.00, TRUE, 'Seguro'),
('CIT-2024-003', 10, 1, 8, 1, '2024-02-19', '09:30:00', '10:30:00', 60, 'completada', 'Presencial', 'Seguimiento fisioterapéutico', 'Avance en coordinación motora', 'Ejercicios de equilibrio y marcha', 'Buena disposición', 85.00, TRUE, 'Seguro'),
('CIT-2024-004', 2, 3, 12, 3, '2024-02-19', '09:00:00', '10:00:00', 60, 'completada', 'Presencial', 'Terapia del lenguaje', 'Desarrollo de vocabulario', 'Ejercicios de articulación, juegos de lenguaje', 'Progreso notable', 80.00, TRUE, 'Seguro'),
('CIT-2024-005', 6, 2, 9, 2, '2024-02-20', '10:00:00', '11:30:00', 90, 'confirmada', 'Presencial', 'Terapia ocupacional grupal', NULL, NULL, 'Próxima sesión programada', 70.00, FALSE, NULL),
('CIT-2024-006', 4, 6, 2, 2, '2024-02-20', '09:00:00', '13:00:00', 240, 'confirmada', 'Presencial', 'Actividad de inclusión comunitaria', NULL, NULL, 'Visita al parque comunitario', 80.00, FALSE, NULL),
('CIT-2024-007', 8, 3, 12, 3, '2024-02-21', '09:00:00', '10:00:00', 60, 'programada', 'Presencial', 'Terapia del lenguaje', NULL, NULL, 'Primera sesión del mes', 80.00, FALSE, NULL),
('CIT-2024-008', 1, 2, 1, 1, '2024-02-21', '08:00:00', '16:00:00', 480, 'programada', 'Presencial', 'Sesión regular de habilitación diurna', NULL, NULL, 'Continuar con plan actual', 150.00, FALSE, NULL),
('CIT-2024-009', 7, 2, 1, 1, '2024-02-22', '08:00:00', '16:00:00', 480, 'programada', 'Presencial', 'Sesión regular de habilitación diurna', NULL, NULL, 'Enfoque en habilidades sociales', 150.00, FALSE, NULL),
('CIT-2024-010', 5, 2, 7, 1, '2024-02-23', '09:00:00', '14:00:00', 300, 'programada', 'Presencial', 'Capacitación para empleo', NULL, NULL, 'Práctica en jardinería', 75.00, FALSE, NULL);

-- ===============================================
-- INSERTAR EVALUACIONES
-- ===============================================
INSERT INTO evaluaciones (id_paciente, id_terapeuta, id_cita, fecha_evaluacion, tipo_evaluacion, area_evaluada, puntaje_obtenido, puntaje_maximo, porcentaje_progreso, habilidades_adquiridas, areas_mejorar, objetivos_cumplidos, objetivos_nuevos, recomendaciones, requiere_ajuste_plan) VALUES
(1, 2, 1, '2024-02-19', 'Trimestral', 'Habilidades Sociales', 75.00, 100.00, 75.00, 'Mejor interacción con pares, respeta turnos de conversación', 'Iniciación de conversaciones, lectura de señales sociales', 'Mantener contacto visual por 10 segundos, responder preguntas sociales básicas', 'Iniciar conversaciones espontáneas, participar en juegos grupales', 'Continuar con actividades grupales, incrementar complejidad social', FALSE),
(3, 1, 2, '2024-02-19', 'Seguimiento', 'Movilidad y Fuerza', 60.00, 100.00, 60.00, 'Mayor control de tronco, mejora en equilibrio sentado', 'Fortalecimiento de miembros inferiores, transiciones independientes', 'Mantener posición sentada 5 minutos, volteo independiente', 'Lograr sedestación independiente, gateo modificado', 'Incrementar frecuencia de terapia, incluir ejercicios en casa', TRUE),
(10, 1, 3, '2024-02-19', 'Seguimiento', 'Coordinación Motora', 80.00, 100.00, 80.00, 'Mejor coordinación ojo-mano, equilibrio mejorado', 'Coordinación bilateral, precisión en movimientos finos', 'Caminar en línea recta, lanzar pelota con dirección', 'Subir escaleras alternando pies, saltar en un pie', 'Excelente progreso, mantener programa actual', FALSE),
(2, 3, 4, '2024-02-19', 'Seguimiento', 'Lenguaje Expresivo', 70.00, 100.00, 70.00, 'Vocabulario ampliado, frases de 3-4 palabras', 'Articulación de fonemas complejos, narrativas coherentes', 'Nombrar 20 objetos comunes, formar frases simples', 'Contar experiencias personales, usar pronombres correctamente', 'Continuar con terapia semanal, reforzar en casa', FALSE);

-- ===============================================
-- INSERTAR USUARIOS DEL SISTEMA
-- Password para todos: Admin123! (hasheado con bcrypt)
-- ===============================================
INSERT INTO usuarios_sistema (username, password_hash, email, nombre_completo, rol, id_terapeuta, activo) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@milagrodevida.org', 'Sylvia Torres - Administrador', 'administrador', 1, TRUE),
('gestor1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gestor@milagrodevida.org', 'María González - Gestor', 'gestor', 2, TRUE),
('consulta1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'consulta@milagrodevida.org', 'Carlos Ramírez - Consulta', 'consulta', 3, TRUE);

-- ===============================================
-- INSERTAR LOGS DE AUDITORÍA
-- ===============================================
INSERT INTO auditoria_logs (id_usuario, accion, tabla_afectada, id_registro_afectado, descripcion, ip_address) VALUES
(1, 'LOGIN', NULL, NULL, 'Acceso al sistema', '192.168.1.100'),
(1, 'INSERT', 'pacientes', 1, 'Registro de nuevo paciente', '192.168.1.100'),
(2, 'LOGIN', NULL, NULL, 'Acceso al sistema', '192.168.1.101'),
(2, 'UPDATE', 'citas', 1, 'Actualización de estado de cita a completada', '192.168.1.101'),
(3, 'LOGIN', NULL, NULL, 'Acceso al sistema', '192.168.1.102'),
(3, 'SELECT', 'pacientes', NULL, 'Consulta de listado de pacientes', '192.168.1.102');

-- ===============================================
-- FIN DE INSERCIÓN DE DATOS
-- ===============================================
