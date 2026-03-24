-- ===============================================
-- SISTEMA DE GESTIÓN MILAGRO DE VIDA COMMUNITY SERVICES, LLC
-- Base de Datos MySQL - Script Principal
-- Versión: 1.0
-- Fecha: 2024
-- ===============================================

-- Eliminar base de datos si existe
DROP DATABASE IF EXISTS milagro_vida_db;

-- Crear base de datos
CREATE DATABASE milagro_vida_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE milagro_vida_db;

-- ===============================================
-- TABLA: especialidades
-- Descripción: Tipos de discapacidades y especialidades médicas
-- ===============================================
CREATE TABLE especialidades (
    id_especialidad INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    area_enfoque VARCHAR(50),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_codigo (codigo),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: terapeutas
-- Descripción: Personal médico y terapeutas
-- ===============================================
CREATE TABLE terapeutas (
    id_terapeuta INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    fecha_nacimiento DATE,
    telefono VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    direccion VARCHAR(200),
    id_especialidad INT,
    licencia_profesional VARCHAR(50),
    fecha_contratacion DATE,
    salario DECIMAL(10,2),
    estado ENUM('activo', 'inactivo', 'vacaciones') DEFAULT 'activo',
    foto_perfil VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_especialidad) REFERENCES especialidades(id_especialidad) ON DELETE SET NULL,
    INDEX idx_cedula (cedula),
    INDEX idx_email (email),
    INDEX idx_estado (estado),
    INDEX idx_especialidad (id_especialidad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: pacientes
-- Descripción: Personas con discapacidades atendidas
-- ===============================================
CREATE TABLE pacientes (
    id_paciente INT AUTO_INCREMENT PRIMARY KEY,
    codigo_paciente VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    edad INT,
    genero ENUM('M', 'F', 'Otro') NOT NULL,
    tipo_sangre VARCHAR(5),
    alergias TEXT,
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion VARCHAR(200) NOT NULL,
    ciudad VARCHAR(50) DEFAULT 'Las Cruces',
    estado_usa VARCHAR(50) DEFAULT 'New Mexico',
    codigo_postal VARCHAR(10),
    contacto_emergencia VARCHAR(100),
    telefono_emergencia VARCHAR(20),
    relacion_emergencia VARCHAR(50),
    diagnostico_principal TEXT,
    tipo_discapacidad VARCHAR(100),
    nivel_severidad ENUM('Leve', 'Moderado', 'Severo', 'Profundo'),
    fecha_diagnostico DATE,
    requiere_apoyo_24h BOOLEAN DEFAULT FALSE,
    seguro_medico VARCHAR(100),
    numero_poliza VARCHAR(50),
    estado_paciente ENUM('activo', 'inactivo', 'alta_temporal', 'dado_alta') DEFAULT 'activo',
    notas_medicas TEXT,
    foto_paciente VARCHAR(255),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_codigo (codigo_paciente),
    INDEX idx_nombre (nombre, apellido),
    INDEX idx_estado (estado_paciente),
    INDEX idx_tipo_discapacidad (tipo_discapacidad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: servicios
-- Descripción: Programas y servicios ofrecidos
-- ===============================================
CREATE TABLE servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    codigo_servicio VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    tipo_servicio ENUM('Habilitacion_Dia', 'Inclusion_Comunitaria', 'Acceso_Comunitario', 
                       'Vida_Apoyo', 'Vida_Independiente', 'Vida_Familia', 
                       'Empleo_Integrado', 'Terapia_Fisica', 'Terapia_Ocupacional',
                       'Enfermeria', 'Apoyo_Hogar') NOT NULL,
    duracion_minutos INT,
    costo DECIMAL(10,2),
    requiere_autorizacion BOOLEAN DEFAULT FALSE,
    capacidad_maxima INT,
    id_especialidad INT,
    ubicacion VARCHAR(100),
    estado ENUM('activo', 'inactivo', 'mantenimiento') DEFAULT 'activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_especialidad) REFERENCES especialidades(id_especialidad) ON DELETE SET NULL,
    INDEX idx_codigo (codigo_servicio),
    INDEX idx_tipo (tipo_servicio),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: instalaciones
-- Descripción: Edificios y ubicaciones físicas
-- ===============================================
CREATE TABLE instalaciones (
    id_instalacion INT AUTO_INCREMENT PRIMARY KEY,
    codigo_instalacion VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    direccion VARCHAR(200) NOT NULL,
    ciudad VARCHAR(50) NOT NULL,
    estado_usa VARCHAR(50) NOT NULL,
    codigo_postal VARCHAR(10),
    telefono VARCHAR(20),
    capacidad_total INT,
    tiene_acceso_discapacitados BOOLEAN DEFAULT TRUE,
    tiene_estacionamiento BOOLEAN DEFAULT TRUE,
    numero_salas INT,
    horario_apertura TIME,
    horario_cierre TIME,
    encargado VARCHAR(100),
    estado ENUM('activo', 'inactivo', 'renovacion') DEFAULT 'activo',
    notas TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_codigo (codigo_instalacion),
    INDEX idx_ciudad (ciudad),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: inscripciones
-- Descripción: Inscripciones de pacientes a servicios
-- ===============================================
CREATE TABLE inscripciones (
    id_inscripcion INT AUTO_INCREMENT PRIMARY KEY,
    codigo_inscripcion VARCHAR(20) UNIQUE NOT NULL,
    id_paciente INT NOT NULL,
    id_servicio INT NOT NULL,
    fecha_inscripcion DATE NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE,
    estado_inscripcion ENUM('pendiente', 'activa', 'completada', 'cancelada', 'suspendida') DEFAULT 'pendiente',
    numero_autorizacion VARCHAR(50),
    aseguradora VARCHAR(100),
    monto_cubierto DECIMAL(10,2),
    monto_copago DECIMAL(10,2),
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id_paciente) ON DELETE CASCADE,
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON DELETE CASCADE,
    INDEX idx_codigo (codigo_inscripcion),
    INDEX idx_paciente (id_paciente),
    INDEX idx_servicio (id_servicio),
    INDEX idx_estado (estado_inscripcion),
    INDEX idx_fecha_inscripcion (fecha_inscripcion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: horarios
-- Descripción: Horarios de servicios y terapias
-- ===============================================
CREATE TABLE horarios (
    id_horario INT AUTO_INCREMENT PRIMARY KEY,
    id_servicio INT NOT NULL,
    id_terapeuta INT,
    id_instalacion INT NOT NULL,
    dia_semana ENUM('Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo') NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    duracion_minutos INT,
    cupo_maximo INT DEFAULT 10,
    cupo_ocupado INT DEFAULT 0,
    sala VARCHAR(50),
    modalidad ENUM('Presencial', 'Virtual', 'Híbrida') DEFAULT 'Presencial',
    estado ENUM('activo', 'cancelado', 'reprogramado') DEFAULT 'activo',
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON DELETE CASCADE,
    FOREIGN KEY (id_terapeuta) REFERENCES terapeutas(id_terapeuta) ON DELETE SET NULL,
    FOREIGN KEY (id_instalacion) REFERENCES instalaciones(id_instalacion) ON DELETE CASCADE,
    INDEX idx_servicio (id_servicio),
    INDEX idx_terapeuta (id_terapeuta),
    INDEX idx_instalacion (id_instalacion),
    INDEX idx_dia (dia_semana),
    INDEX idx_estado (estado),
    CONSTRAINT chk_cupo CHECK (cupo_ocupado <= cupo_maximo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: citas
-- Descripción: Citas programadas entre pacientes y terapeutas
-- ===============================================
CREATE TABLE citas (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    codigo_cita VARCHAR(20) UNIQUE NOT NULL,
    id_paciente INT NOT NULL,
    id_terapeuta INT NOT NULL,
    id_servicio INT NOT NULL,
    id_instalacion INT NOT NULL,
    fecha_cita DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    duracion_minutos INT,
    estado_cita ENUM('programada', 'confirmada', 'en_progreso', 'completada', 'cancelada', 'no_asistio') DEFAULT 'programada',
    modalidad ENUM('Presencial', 'Virtual', 'Domicilio') DEFAULT 'Presencial',
    motivo_consulta TEXT,
    diagnostico_sesion TEXT,
    tratamiento_aplicado TEXT,
    observaciones TEXT,
    proxima_cita DATE,
    costo_sesion DECIMAL(10,2),
    pago_realizado BOOLEAN DEFAULT FALSE,
    metodo_pago ENUM('Efectivo', 'Tarjeta', 'Seguro', 'Otro'),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id_paciente) ON DELETE CASCADE,
    FOREIGN KEY (id_terapeuta) REFERENCES terapeutas(id_terapeuta) ON DELETE CASCADE,
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON DELETE CASCADE,
    FOREIGN KEY (id_instalacion) REFERENCES instalaciones(id_instalacion) ON DELETE CASCADE,
    INDEX idx_codigo (codigo_cita),
    INDEX idx_paciente (id_paciente),
    INDEX idx_terapeuta (id_terapeuta),
    INDEX idx_servicio (id_servicio),
    INDEX idx_fecha (fecha_cita),
    INDEX idx_estado (estado_cita)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: evaluaciones
-- Descripción: Evaluaciones y progresos de pacientes
-- ===============================================
CREATE TABLE evaluaciones (
    id_evaluacion INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_terapeuta INT NOT NULL,
    id_cita INT,
    fecha_evaluacion DATE NOT NULL,
    tipo_evaluacion ENUM('Inicial', 'Seguimiento', 'Trimestral', 'Semestral', 'Anual', 'Alta') NOT NULL,
    area_evaluada VARCHAR(100),
    puntaje_obtenido DECIMAL(5,2),
    puntaje_maximo DECIMAL(5,2),
    porcentaje_progreso DECIMAL(5,2),
    habilidades_adquiridas TEXT,
    areas_mejorar TEXT,
    objetivos_cumplidos TEXT,
    objetivos_nuevos TEXT,
    recomendaciones TEXT,
    requiere_ajuste_plan BOOLEAN DEFAULT FALSE,
    archivo_adjunto VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id_paciente) ON DELETE CASCADE,
    FOREIGN KEY (id_terapeuta) REFERENCES terapeutas(id_terapeuta) ON DELETE CASCADE,
    FOREIGN KEY (id_cita) REFERENCES citas(id_cita) ON DELETE SET NULL,
    INDEX idx_paciente (id_paciente),
    INDEX idx_terapeuta (id_terapeuta),
    INDEX idx_fecha (fecha_evaluacion),
    INDEX idx_tipo (tipo_evaluacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: usuarios_sistema
-- Descripción: Usuarios del sistema web con roles
-- ===============================================
CREATE TABLE usuarios_sistema (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    rol ENUM('administrador', 'gestor', 'consulta') NOT NULL,
    id_terapeuta INT,
    activo BOOLEAN DEFAULT TRUE,
    ultimo_acceso TIMESTAMP NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_terapeuta) REFERENCES terapeutas(id_terapeuta) ON DELETE SET NULL,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- TABLA: auditoria_logs
-- Descripción: Registro de acciones del sistema
-- ===============================================
CREATE TABLE auditoria_logs (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    accion VARCHAR(100) NOT NULL,
    tabla_afectada VARCHAR(50),
    id_registro_afectado INT,
    descripcion TEXT,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    fecha_accion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_usuario (id_usuario),
    INDEX idx_fecha (fecha_accion),
    INDEX idx_tabla (tabla_afectada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===============================================
-- FIN DE CREACIÓN DE TABLAS
-- ===============================================
