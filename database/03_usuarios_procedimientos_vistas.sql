-- ===============================================
-- USUARIOS, PROCEDIMIENTOS, VISTAS Y VARIABLES DE SESIÓN
-- MILAGRO DE VIDA
-- ===============================================

USE milagro_vida_db;

-- ===============================================
-- SECCIÓN 1: CREACIÓN DE USUARIOS DE BASE DE DATOS
-- ===============================================

-- Eliminar usuarios si existen
DROP USER IF EXISTS 'mdv_admin'@'localhost';
DROP USER IF EXISTS 'mdv_gestor'@'localhost';
DROP USER IF EXISTS 'mdv_consulta'@'localhost';

-- Crear Usuario Administrador
CREATE USER 'mdv_admin'@'localhost' IDENTIFIED BY 'MdvAdmin2024!';
GRANT ALL PRIVILEGES ON milagro_vida_db.* TO 'mdv_admin'@'localhost';
GRANT CREATE, ALTER, DROP, INDEX ON milagro_vida_db.* TO 'mdv_admin'@'localhost';
GRANT EXECUTE ON milagro_vida_db.* TO 'mdv_admin'@'localhost';

-- Crear Usuario Gestor
CREATE USER 'mdv_gestor'@'localhost' IDENTIFIED BY 'MdvGestor2024!';
GRANT SELECT, INSERT, UPDATE ON milagro_vida_db.* TO 'mdv_gestor'@'localhost';
GRANT EXECUTE ON PROCEDURE milagro_vida_db.* TO 'mdv_gestor'@'localhost';
REVOKE SELECT, INSERT, UPDATE ON milagro_vida_db.usuarios_sistema FROM 'mdv_gestor'@'localhost';
REVOKE SELECT, INSERT, UPDATE ON milagro_vida_db.auditoria_logs FROM 'mdv_gestor'@'localhost';

-- Crear Usuario Consulta (Solo lectura)
CREATE USER 'mdv_consulta'@'localhost' IDENTIFIED BY 'MdvConsulta2024!';
GRANT SELECT ON milagro_vida_db.* TO 'mdv_consulta'@'localhost';
REVOKE SELECT ON milagro_vida_db.usuarios_sistema FROM 'mdv_consulta'@'localhost';

-- Aplicar privilegios
FLUSH PRIVILEGES;

-- ===============================================
-- SECCIÓN 2: VARIABLES DE SESIÓN Y DE USUARIO
-- ===============================================

-- Variables de sesión para control de auditoría
SET @usuario_actual = NULL;
SET @ip_sesion = NULL;
SET @fecha_operacion = NOW();

-- Variables para cálculos y estadísticas
SET @total_pacientes_activos = (SELECT COUNT(*) FROM pacientes WHERE estado_paciente = 'activo');
SET @total_citas_hoy = (SELECT COUNT(*) FROM citas WHERE fecha_cita = CURDATE());
SET @total_terapeutas_activos = (SELECT COUNT(*) FROM terapeutas WHERE estado = 'activo');

-- Variables para reportes
SET @fecha_inicio_reporte = DATE_SUB(CURDATE(), INTERVAL 30 DAY);
SET @fecha_fin_reporte = CURDATE();

-- Variables de configuración del sistema
SET @max_citas_por_dia = 10;
SET @max_pacientes_por_terapeuta = 15;
SET @duracion_sesion_estandar = 60;

-- ===============================================
-- SECCIÓN 3: PROCEDIMIENTOS ALMACENADOS
-- ===============================================

-- Procedimiento 1: Registrar nueva cita con validaciones
DELIMITER //
CREATE PROCEDURE sp_registrar_cita(
    IN p_codigo_cita VARCHAR(20),
    IN p_id_paciente INT,
    IN p_id_terapeuta INT,
    IN p_id_servicio INT,
    IN p_id_instalacion INT,
    IN p_fecha_cita DATE,
    IN p_hora_inicio TIME,
    IN p_duracion INT,
    IN p_modalidad VARCHAR(20),
    OUT p_resultado VARCHAR(100)
)
BEGIN
    DECLARE v_hora_fin TIME;
    DECLARE v_citas_terapeuta INT;
    DECLARE v_paciente_activo INT;
    DECLARE v_costo DECIMAL(10,2);
    
    -- Validar que el paciente esté activo
    SELECT COUNT(*) INTO v_paciente_activo 
    FROM pacientes 
    WHERE id_paciente = p_id_paciente AND estado_paciente = 'activo';
    
    IF v_paciente_activo = 0 THEN
        SET p_resultado = 'ERROR: Paciente no está activo';
    ELSE
        -- Calcular hora de fin
        SET v_hora_fin = ADDTIME(p_hora_inicio, SEC_TO_TIME(p_duracion * 60));
        
        -- Verificar disponibilidad del terapeuta
        SELECT COUNT(*) INTO v_citas_terapeuta
        FROM citas
        WHERE id_terapeuta = p_id_terapeuta 
        AND fecha_cita = p_fecha_cita
        AND estado_cita NOT IN ('cancelada', 'no_asistio')
        AND (
            (hora_inicio <= p_hora_inicio AND hora_fin > p_hora_inicio)
            OR (hora_inicio < v_hora_fin AND hora_fin >= v_hora_fin)
            OR (hora_inicio >= p_hora_inicio AND hora_fin <= v_hora_fin)
        );
        
        IF v_citas_terapeuta > 0 THEN
            SET p_resultado = 'ERROR: Terapeuta no disponible en ese horario';
        ELSE
            -- Obtener costo del servicio
            SELECT costo INTO v_costo FROM servicios WHERE id_servicio = p_id_servicio;
            
            -- Insertar cita
            INSERT INTO citas (codigo_cita, id_paciente, id_terapeuta, id_servicio, id_instalacion, 
                             fecha_cita, hora_inicio, hora_fin, duracion_minutos, estado_cita, 
                             modalidad, costo_sesion)
            VALUES (p_codigo_cita, p_id_paciente, p_id_terapeuta, p_id_servicio, p_id_instalacion,
                   p_fecha_cita, p_hora_inicio, v_hora_fin, p_duracion, 'programada',
                   p_modalidad, v_costo);
            
            SET p_resultado = 'ÉXITO: Cita registrada correctamente';
        END IF;
    END IF;
END //
DELIMITER ;

-- Procedimiento 2: Calcular estadísticas de paciente
DELIMITER //
CREATE PROCEDURE sp_estadisticas_paciente(
    IN p_id_paciente INT,
    OUT p_total_citas INT,
    OUT p_citas_completadas INT,
    OUT p_porcentaje_asistencia DECIMAL(5,2),
    OUT p_ultima_evaluacion DATE,
    OUT p_progreso_promedio DECIMAL(5,2)
)
BEGIN
    -- Total de citas programadas
    SELECT COUNT(*) INTO p_total_citas
    FROM citas
    WHERE id_paciente = p_id_paciente;
    
    -- Citas completadas
    SELECT COUNT(*) INTO p_citas_completadas
    FROM citas
    WHERE id_paciente = p_id_paciente AND estado_cita = 'completada';
    
    -- Calcular porcentaje de asistencia
    IF p_total_citas > 0 THEN
        SET p_porcentaje_asistencia = (p_citas_completadas * 100.0) / p_total_citas;
    ELSE
        SET p_porcentaje_asistencia = 0;
    END IF;
    
    -- Última evaluación
    SELECT MAX(fecha_evaluacion) INTO p_ultima_evaluacion
    FROM evaluaciones
    WHERE id_paciente = p_id_paciente;
    
    -- Progreso promedio
    SELECT AVG(porcentaje_progreso) INTO p_progreso_promedio
    FROM evaluaciones
    WHERE id_paciente = p_id_paciente;
    
    IF p_progreso_promedio IS NULL THEN
        SET p_progreso_promedio = 0;
    END IF;
END //
DELIMITER ;

-- Procedimiento 3: Generar reporte de ocupación por instalación
DELIMITER //
CREATE PROCEDURE sp_reporte_ocupacion_instalacion(
    IN p_fecha_inicio DATE,
    IN p_fecha_fin DATE
)
BEGIN
    SELECT 
        i.nombre AS instalacion,
        i.ciudad,
        COUNT(DISTINCT c.id_cita) AS total_citas,
        COUNT(DISTINCT c.id_paciente) AS pacientes_atendidos,
        COUNT(DISTINCT c.id_terapeuta) AS terapeutas_asignados,
        SUM(c.duracion_minutos) AS minutos_totales,
        SUM(c.costo_sesion) AS ingresos_totales,
        ROUND(AVG(c.duracion_minutos), 2) AS duracion_promedio
    FROM instalaciones i
    LEFT JOIN citas c ON i.id_instalacion = c.id_instalacion
    WHERE c.fecha_cita BETWEEN p_fecha_inicio AND p_fecha_fin
    AND c.estado_cita IN ('completada', 'confirmada', 'en_progreso')
    GROUP BY i.id_instalacion, i.nombre, i.ciudad
    ORDER BY total_citas DESC;
END //
DELIMITER ;

-- Procedimiento 4: Actualizar cupos de horarios
DELIMITER //
CREATE PROCEDURE sp_actualizar_cupos_horario(
    IN p_id_horario INT
)
BEGIN
    DECLARE v_cupo_actual INT;
    
    -- Contar inscripciones activas para este horario
    SELECT COUNT(*) INTO v_cupo_actual
    FROM inscripciones i
    INNER JOIN horarios h ON i.id_servicio = h.id_servicio
    WHERE h.id_horario = p_id_horario
    AND i.estado_inscripcion = 'activa';
    
    -- Actualizar cupo ocupado
    UPDATE horarios
    SET cupo_ocupado = v_cupo_actual
    WHERE id_horario = p_id_horario;
END //
DELIMITER ;

-- Procedimiento 5: Registrar evaluación con actualización de progreso
DELIMITER //
CREATE PROCEDURE sp_registrar_evaluacion(
    IN p_id_paciente INT,
    IN p_id_terapeuta INT,
    IN p_id_cita INT,
    IN p_tipo_evaluacion VARCHAR(50),
    IN p_area_evaluada VARCHAR(100),
    IN p_puntaje_obtenido DECIMAL(5,2),
    IN p_puntaje_maximo DECIMAL(5,2),
    IN p_habilidades_adquiridas TEXT,
    IN p_areas_mejorar TEXT,
    OUT p_resultado VARCHAR(100)
)
BEGIN
    DECLARE v_porcentaje DECIMAL(5,2);
    DECLARE v_progreso_anterior DECIMAL(5,2);
    DECLARE v_diferencia DECIMAL(5,2);
    
    -- Calcular porcentaje de progreso
    SET v_porcentaje = (p_puntaje_obtenido * 100.0) / p_puntaje_maximo;
    
    -- Obtener progreso anterior en la misma área
    SELECT porcentaje_progreso INTO v_progreso_anterior
    FROM evaluaciones
    WHERE id_paciente = p_id_paciente 
    AND area_evaluada = p_area_evaluada
    ORDER BY fecha_evaluacion DESC
    LIMIT 1;
    
    IF v_progreso_anterior IS NULL THEN
        SET v_progreso_anterior = 0;
    END IF;
    
    SET v_diferencia = v_porcentaje - v_progreso_anterior;
    
    -- Insertar evaluación
    INSERT INTO evaluaciones (id_paciente, id_terapeuta, id_cita, fecha_evaluacion,
                            tipo_evaluacion, area_evaluada, puntaje_obtenido, 
                            puntaje_maximo, porcentaje_progreso, habilidades_adquiridas,
                            areas_mejorar)
    VALUES (p_id_paciente, p_id_terapeuta, p_id_cita, CURDATE(),
            p_tipo_evaluacion, p_area_evaluada, p_puntaje_obtenido,
            p_puntaje_maximo, v_porcentaje, p_habilidades_adquiridas,
            p_areas_mejorar);
    
    SET p_resultado = CONCAT('Evaluación registrada. Progreso: ', v_porcentaje, 
                            '%. Cambio: ', v_diferencia, '%');
END //
DELIMITER ;

-- Procedimiento 6: Obtener agenda del terapeuta
DELIMITER //
CREATE PROCEDURE sp_agenda_terapeuta(
    IN p_id_terapeuta INT,
    IN p_fecha DATE
)
BEGIN
    SELECT 
        c.codigo_cita,
        c.hora_inicio,
        c.hora_fin,
        c.duracion_minutos,
        c.estado_cita,
        CONCAT(p.nombre, ' ', p.apellido) AS paciente,
        p.codigo_paciente,
        s.nombre AS servicio,
        i.nombre AS instalacion,
        c.modalidad,
        c.observaciones
    FROM citas c
    INNER JOIN pacientes p ON c.id_paciente = p.id_paciente
    INNER JOIN servicios s ON c.id_servicio = s.id_servicio
    INNER JOIN instalaciones i ON c.id_instalacion = i.id_instalacion
    WHERE c.id_terapeuta = p_id_terapeuta
    AND c.fecha_cita = p_fecha
    AND c.estado_cita NOT IN ('cancelada')
    ORDER BY c.hora_inicio;
END //
DELIMITER ;

-- Procedimiento 7: Calcular ingresos por período
DELIMITER //
CREATE PROCEDURE sp_calcular_ingresos(
    IN p_fecha_inicio DATE,
    IN p_fecha_fin DATE,
    OUT p_ingresos_totales DECIMAL(10,2),
    OUT p_ingresos_seguros DECIMAL(10,2),
    OUT p_ingresos_copagos DECIMAL(10,2)
)
BEGIN
    -- Ingresos totales de citas completadas
    SELECT COALESCE(SUM(costo_sesion), 0) INTO p_ingresos_totales
    FROM citas
    WHERE fecha_cita BETWEEN p_fecha_inicio AND p_fecha_fin
    AND estado_cita = 'completada'
    AND pago_realizado = TRUE;
    
    -- Ingresos cubiertos por seguros
    SELECT COALESCE(SUM(monto_cubierto), 0) INTO p_ingresos_seguros
    FROM inscripciones
    WHERE fecha_inscripcion BETWEEN p_fecha_inicio AND p_fecha_fin
    AND estado_inscripcion = 'activa';
    
    -- Ingresos por copagos
    SELECT COALESCE(SUM(monto_copago), 0) INTO p_ingresos_copagos
    FROM inscripciones
    WHERE fecha_inscripcion BETWEEN p_fecha_inicio AND p_fecha_fin
    AND estado_inscripcion = 'activa';
END //
DELIMITER ;

-- ===============================================
-- SECCIÓN 4: VISTAS
-- ===============================================

-- Vista 1: Resumen de pacientes activos
CREATE OR REPLACE VIEW v_pacientes_activos AS
SELECT 
    p.codigo_paciente,
    CONCAT(p.nombre, ' ', p.apellido) AS nombre_completo,
    p.edad,
    p.genero,
    p.tipo_discapacidad,
    p.nivel_severidad,
    p.ciudad,
    p.telefono,
    p.email,
    p.contacto_emergencia,
    p.seguro_medico,
    COUNT(DISTINCT i.id_inscripcion) AS servicios_inscritos,
    COUNT(DISTINCT c.id_cita) AS total_citas,
    SUM(CASE WHEN c.estado_cita = 'completada' THEN 1 ELSE 0 END) AS citas_completadas,
    MAX(c.fecha_cita) AS ultima_cita
FROM pacientes p
LEFT JOIN inscripciones i ON p.id_paciente = i.id_paciente AND i.estado_inscripcion = 'activa'
LEFT JOIN citas c ON p.id_paciente = c.id_paciente
WHERE p.estado_paciente = 'activo'
GROUP BY p.id_paciente;

-- Vista 2: Agenda diaria consolidada
CREATE OR REPLACE VIEW v_agenda_diaria AS
SELECT 
    c.fecha_cita,
    c.hora_inicio,
    c.hora_fin,
    c.estado_cita,
    CONCAT(t.nombre, ' ', t.apellido) AS terapeuta,
    t.email AS email_terapeuta,
    CONCAT(p.nombre, ' ', p.apellido) AS paciente,
    p.telefono AS telefono_paciente,
    s.nombre AS servicio,
    s.tipo_servicio,
    i.nombre AS instalacion,
    i.ciudad,
    c.modalidad,
    c.observaciones
FROM citas c
INNER JOIN terapeutas t ON c.id_terapeuta = t.id_terapeuta
INNER JOIN pacientes p ON c.id_paciente = p.id_paciente
INNER JOIN servicios s ON c.id_servicio = s.id_servicio
INNER JOIN instalaciones i ON c.id_instalacion = i.id_instalacion
WHERE c.estado_cita IN ('programada', 'confirmada', 'en_progreso');

-- Vista 3: Estadísticas de terapeutas
CREATE OR REPLACE VIEW v_estadisticas_terapeutas AS
SELECT 
    t.id_terapeuta,
    CONCAT(t.nombre, ' ', t.apellido) AS terapeuta,
    t.email,
    t.telefono,
    e.nombre AS especialidad,
    t.estado,
    COUNT(DISTINCT c.id_paciente) AS pacientes_atendidos,
    COUNT(c.id_cita) AS total_citas,
    SUM(CASE WHEN c.estado_cita = 'completada' THEN 1 ELSE 0 END) AS citas_completadas,
    SUM(CASE WHEN c.estado_cita = 'no_asistio' THEN 1 ELSE 0 END) AS inasistencias,
    ROUND(AVG(CASE WHEN c.estado_cita = 'completada' THEN c.duracion_minutos END), 2) AS duracion_promedio,
    SUM(CASE WHEN c.estado_cita = 'completada' THEN c.costo_sesion ELSE 0 END) AS ingresos_generados
FROM terapeutas t
LEFT JOIN especialidades e ON t.id_especialidad = e.id_especialidad
LEFT JOIN citas c ON t.id_terapeuta = c.id_terapeuta
GROUP BY t.id_terapeuta;

-- Vista 4: Servicios más demandados
CREATE OR REPLACE VIEW v_servicios_demandados AS
SELECT 
    s.codigo_servicio,
    s.nombre AS servicio,
    s.tipo_servicio,
    s.costo,
    e.nombre AS especialidad_requerida,
    COUNT(DISTINCT i.id_inscripcion) AS inscripciones_activas,
    COUNT(DISTINCT c.id_cita) AS citas_programadas,
    SUM(CASE WHEN c.estado_cita = 'completada' THEN 1 ELSE 0 END) AS sesiones_completadas,
    ROUND(AVG(CASE WHEN c.estado_cita = 'completada' THEN c.duracion_minutos END), 2) AS duracion_promedio,
    SUM(CASE WHEN c.estado_cita = 'completada' THEN c.costo_sesion ELSE 0 END) AS ingresos_totales
FROM servicios s
LEFT JOIN especialidades e ON s.id_especialidad = e.id_especialidad
LEFT JOIN inscripciones i ON s.id_servicio = i.id_servicio AND i.estado_inscripcion = 'activa'
LEFT JOIN citas c ON s.id_servicio = c.id_servicio
WHERE s.estado = 'activo'
GROUP BY s.id_servicio
ORDER BY inscripciones_activas DESC;

-- Vista 5: Progreso de pacientes
CREATE OR REPLACE VIEW v_progreso_pacientes AS
SELECT 
    p.codigo_paciente,
    CONCAT(p.nombre, ' ', p.apellido) AS paciente,
    p.tipo_discapacidad,
    ev.area_evaluada,
    ev.fecha_evaluacion,
    ev.tipo_evaluacion,
    ev.porcentaje_progreso,
    CONCAT(t.nombre, ' ', t.apellido) AS terapeuta_evaluador,
    ev.habilidades_adquiridas,
    ev.areas_mejorar,
    ev.recomendaciones
FROM evaluaciones ev
INNER JOIN pacientes p ON ev.id_paciente = p.id_paciente
INNER JOIN terapeutas t ON ev.id_terapeuta = t.id_terapeuta
WHERE p.estado_paciente = 'activo'
ORDER BY ev.fecha_evaluacion DESC;

-- Vista 6: Reporte de ocupación de instalaciones
CREATE OR REPLACE VIEW v_ocupacion_instalaciones AS
SELECT 
    i.codigo_instalacion,
    i.nombre AS instalacion,
    i.ciudad,
    i.capacidad_total,
    COUNT(DISTINCT h.id_horario) AS horarios_configurados,
    SUM(h.cupo_maximo) AS capacidad_horarios,
    SUM(h.cupo_ocupado) AS cupos_ocupados,
    ROUND((SUM(h.cupo_ocupado) * 100.0) / NULLIF(SUM(h.cupo_maximo), 0), 2) AS porcentaje_ocupacion,
    COUNT(DISTINCT c.id_cita) AS citas_programadas,
    i.estado
FROM instalaciones i
LEFT JOIN horarios h ON i.id_instalacion = h.id_instalacion AND h.estado = 'activo'
LEFT JOIN citas c ON i.id_instalacion = c.id_instalacion 
    AND c.fecha_cita >= CURDATE() 
    AND c.estado_cita IN ('programada', 'confirmada')
WHERE i.estado = 'activo'
GROUP BY i.id_instalacion;

-- ===============================================
-- SECCIÓN 5: TRIGGERS PARA AUDITORÍA
-- ===============================================

-- Trigger: Auditoría en inserción de pacientes
DELIMITER //
CREATE TRIGGER trg_audit_paciente_insert
AFTER INSERT ON pacientes
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_logs (id_usuario, accion, tabla_afectada, id_registro_afectado, descripcion)
    VALUES (@usuario_actual, 'INSERT', 'pacientes', NEW.id_paciente, 
            CONCAT('Nuevo paciente registrado: ', NEW.nombre, ' ', NEW.apellido));
END //
DELIMITER ;

-- Trigger: Auditoría en actualización de citas
DELIMITER //
CREATE TRIGGER trg_audit_cita_update
AFTER UPDATE ON citas
FOR EACH ROW
BEGIN
    IF OLD.estado_cita != NEW.estado_cita THEN
        INSERT INTO auditoria_logs (id_usuario, accion, tabla_afectada, id_registro_afectado, descripcion)
        VALUES (@usuario_actual, 'UPDATE', 'citas', NEW.id_cita,
                CONCAT('Estado de cita cambiado de ', OLD.estado_cita, ' a ', NEW.estado_cita));
    END IF;
END //
DELIMITER ;

-- ===============================================
-- FIN DEL SCRIPT
-- ===============================================
