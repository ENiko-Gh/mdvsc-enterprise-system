# Sistema de Gestión - Milagro de Vida Community Services, LLC

## 📋 Descripción

Sistema completo de gestión para Milagro de Vida Community Services, LLC, una organización dedicada a proporcionar servicios especializados para personas con discapacidades del desarrollo en Las Cruces y Anthony, Nuevo México.

**Versión:** 1.0.0  
**Fecha:** Febrero 2024  
**Desarrollado para:** Milagro de Vida Community Services, LLC

---

## 🏥 Sobre Milagro de Vida

Milagro de Vida Community Services, LLC es una agencia local dirigida por profesionales con más de 20 años de experiencia en la atención a personas con discapacidades del desarrollo.

### Misión
Proporcionar un entorno familiar donde los individuos puedan desarrollar sus talentos y habilidades, fomentando la elección individual y manteniendo sus derechos humanos e integridad.

### Servicios Principales
- **Habilitación de Día e Inclusión Comunitaria**
- **Acceso Comunitario**
- **Vida con Apoyo (Supported Living)**
- **Vida Independiente**
- **Vida en Familia**
- **Empleo Integrado**
- **Terapias Especializadas** (Física, Ocupacional, Lenguaje)
- **Enfermería para Adultos**
- **Apoyo en el Hogar**

### Contacto
- **Oficina Principal:** 1591 E. Lohman Ave. Suite A, Las Cruces, NM 88001
- **Sucursal Anthony:** 205 First Street, Anthony, NM 88021
- **Oficina Santa Ana:** 2249 Santa Ana, Las Cruces, NM 88011
- **Teléfono Oficina:** (575) 644-6306
- **Teléfono Celular:** (575) 650-4444
- **Email:** milagrodevida1@gmail.com
- **Facebook:** Milagro de Vida

---

## ✨ Características del Sistema

### Base de Datos
- ✅ **8+ tablas relacionadas** con integridad referencial
- ✅ **3 usuarios** con roles diferenciados (Administrador, Gestor, Consulta)
- ✅ **7 procedimientos almacenados** para lógica de negocio compleja
- ✅ **6 vistas** para consultas optimizadas
- ✅ **Variables de sesión MySQL** (@variables)
- ✅ **Triggers de auditoría** automática
- ✅ **Datos de ejemplo** realistas

### Aplicación Web PHP
- ✅ **Arquitectura MVC** completa y modular
- ✅ **Sistema de autenticación** con roles
- ✅ **CRUD completo** para todas las entidades
- ✅ **Dashboard con estadísticas** en tiempo real
- ✅ **Interfaz profesional** responsive
- ✅ **Gráficos interactivos** con Chart.js
- ✅ **DataTables** para listados
- ✅ **Validación de formularios**
- ✅ **Sistema de auditoría** completo

### Funcionalidades Principales

#### Gestión de Pacientes
- Registro completo de pacientes con datos médicos
- Historial de citas y evaluaciones
- Seguimiento de progreso y habilidades
- Inscripción a servicios
- Cálculo automático de estadísticas

#### Gestión de Terapeutas
- Registro de profesionales con especialidades
- Asignación de pacientes
- Control de disponibilidad
- Evaluación de desempeño

#### Sistema de Citas
- Programación inteligente de citas
- Validación de disponibilidad
- Estados múltiples (programada, confirmada, completada, etc.)
- Notificaciones y alertas
- Agenda del terapeuta

#### Servicios e Inscripciones
- Catálogo de servicios ofrecidos
- Gestión de inscripciones
- Control de autorizaciones de seguros
- Seguimiento de copagos

#### Reportes y Estadísticas
- Dashboard con KPIs principales
- Estadísticas de asistencia
- Servicios más demandados
- Distribución de pacientes por discapacidad
- Ocupación de instalaciones
- Reportes financieros

---

## 🛠️ Requisitos del Sistema

### Software Necesario
- **PHP:** 7.4 o superior
- **MySQL:** 5.7 o superior / MariaDB 10.3+
- **Apache:** 2.4+ o Nginx
- **Navegador:** Chrome, Firefox, Safari, Edge (versiones recientes)

### Recomendado: XAMPP
- **Windows:** [XAMPP para Windows](https://www.apachefriends.org/)
- **Linux:** [XAMPP para Linux](https://www.apachefriends.org/)
- **macOS:** [XAMPP para macOS](https://www.apachefriends.org/)

---

## 📦 Instalación

### Método 1: Instalación Automática (Recomendado)

#### En Windows (XAMPP):
1. Descargar y descomprimir el sistema
2. Abrir PowerShell como Administrador
3. Navegar a la carpeta del sistema
4. Ejecutar:
```powershell
.\instalar.ps1
```
5. Seguir las instrucciones en pantalla

#### En Linux/Mac:
1. Descargar y descomprimir el sistema
2. Abrir Terminal
3. Navegar a la carpeta del sistema
4. Dar permisos de ejecución:
```bash
chmod +x instalar.sh
```
5. Ejecutar:
```bash
./instalar.sh
```
6. Seguir las instrucciones en pantalla

### Método 2: Instalación Manual

#### Paso 1: Configurar Base de Datos
1. Iniciar MySQL/MariaDB
2. Abrir phpMyAdmin o terminal MySQL
3. Ejecutar en orden los siguientes scripts SQL:
   - `database/01_crear_base_datos.sql`
   - `database/02_insertar_datos.sql`
   - `database/03_usuarios_procedimientos_vistas.sql`

#### Paso 2: Copiar Archivos
1. Copiar la carpeta `milagro_vida_sistema` a:
   - **Windows (XAMPP):** `C:\xampp\htdocs\`
   - **Linux:** `/var/www/html/`
   - **macOS (XAMPP):** `/Applications/XAMPP/htdocs/`

#### Paso 3: Configurar Permisos (Linux/Mac)
```bash
chmod -R 755 /var/www/html/milagro_vida_sistema
chmod -R 777 /var/www/html/milagro_vida_sistema/public/uploads
chmod -R 777 /var/www/html/milagro_vida_sistema/logs
```

#### Paso 4: Configurar Conexión (Opcional)
Editar `config/config.php` si es necesario cambiar:
- Host de base de datos
- Usuario de base de datos
- Contraseña
- Nombre de base de datos

---

## 🔐 Acceso al Sistema

### URL de Acceso
```
http://localhost/milagro_vida_sistema/public
```

### Usuarios de Prueba

#### Administrador (Acceso Total)
- **Usuario:** `admin`
- **Contraseña:** `Admin123!`
- **Permisos:** Todos los permisos del sistema

#### Gestor (Gestión Operativa)
- **Usuario:** `gestor1`
- **Contraseña:** `Admin123!`
- **Permisos:** Crear, editar, consultar (sin acceso a configuración del sistema)

#### Consulta (Solo Lectura)
- **Usuario:** `consulta1`
- **Contraseña:** `Admin123!`
- **Permisos:** Solo consultar información

### Usuarios de Base de Datos Creados
- **mdv_admin** / `MdvAdmin2024!` - Acceso total
- **mdv_gestor** / `MdvGestor2024!` - Gestión de datos
- **mdv_consulta** / `MdvConsulta2024!` - Solo lectura

---

## 📊 Estructura de la Base de Datos

### Tablas Principales

1. **pacientes** - Información de pacientes atendidos
2. **terapeutas** - Personal médico y terapeutas
3. **especialidades** - Tipos de especialidades médicas
4. **servicios** - Catálogo de servicios ofrecidos
5. **instalaciones** - Ubicaciones físicas
6. **inscripciones** - Inscripciones de pacientes a servicios
7. **citas** - Programación de citas
8. **horarios** - Horarios de servicios
9. **evaluaciones** - Evaluaciones de progreso
10. **usuarios_sistema** - Usuarios de la aplicación web
11. **auditoria_logs** - Registro de acciones del sistema

### Procedimientos Almacenados

1. **sp_registrar_cita** - Registra nueva cita con validaciones
2. **sp_estadisticas_paciente** - Calcula estadísticas del paciente
3. **sp_reporte_ocupacion_instalacion** - Genera reporte de ocupación
4. **sp_actualizar_cupos_horario** - Actualiza cupos disponibles
5. **sp_registrar_evaluacion** - Registra evaluación de paciente
6. **sp_agenda_terapeuta** - Obtiene agenda del terapeuta
7. **sp_calcular_ingresos** - Calcula ingresos por período

### Vistas Predefinidas

1. **v_pacientes_activos** - Resumen de pacientes activos
2. **v_agenda_diaria** - Agenda consolidada del día
3. **v_estadisticas_terapeutas** - Estadísticas por terapeuta
4. **v_servicios_demandados** - Servicios más solicitados
5. **v_progreso_pacientes** - Progreso de pacientes
6. **v_ocupacion_instalaciones** - Ocupación de instalaciones

---

## 🗂️ Estructura del Proyecto

```
milagro_vida_sistema/
├── app/
│   ├── controllers/         # Controladores MVC
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PacientesController.php
│   │   ├── TerapeutasController.php
│   │   └── CitasController.php
│   ├── models/              # Modelos de datos
│   │   ├── UserModel.php
│   │   ├── PacienteModel.php
│   │   ├── DashboardModel.php
│   │   └── CitaModel.php
│   ├── views/               # Vistas HTML/PHP
│   │   ├── layouts/
│   │   ├── auth/
│   │   ├── dashboard/
│   │   ├── pacientes/
│   │   └── citas/
│   └── core/                # Clases base del framework
│       ├── Controller.php
│       └── Database.php
├── config/
│   └── config.php           # Configuración del sistema
├── database/
│   ├── 01_crear_base_datos.sql
│   ├── 02_insertar_datos.sql
│   └── 03_usuarios_procedimientos_vistas.sql
├── public/                  # Directorio público
│   ├── index.php            # Punto de entrada
│   ├── css/
│   ├── js/
│   └── uploads/
├── logs/                    # Logs del sistema
├── instalar.ps1             # Script instalación Windows
├── instalar.sh              # Script instalación Linux/Mac
└── README.md                # Este archivo
```

---

## 🎨 Tecnologías Utilizadas

### Backend
- **PHP 7.4+** - Lenguaje de programación
- **MySQL 5.7+** - Base de datos
- **PDO** - Capa de abstracción de base de datos

### Frontend
- **HTML5** - Estructura
- **CSS3** - Estilos
- **Bootstrap 5** - Framework CSS
- **JavaScript ES6+** - Interactividad
- **jQuery 3.7** - Manipulación DOM
- **Chart.js** - Gráficos
- **DataTables** - Tablas interactivas
- **Font Awesome 6** - Iconos
- **SweetAlert2** - Alertas modernas

### Arquitectura
- **MVC (Model-View-Controller)** - Patrón de diseño
- **Singleton** - Patrón para conexión DB
- **RESTful** - Estilo de arquitectura

---

## 🔧 Configuración Avanzada

### Cambiar Configuración de Base de Datos
Editar `config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'milagro_vida_db');
define('DB_USER', 'mdv_admin');
define('DB_PASS', 'MdvAdmin2024!');
```

### Activar Modo Debug
En `config/config.php`:
```php
define('DEBUG_MODE', true); // true para desarrollo, false para producción
```

### Configurar Zona Horaria
En `config/config.php`:
```php
date_default_timezone_set('America/Denver'); // Mountain Time (New Mexico)
```

---

## 📝 Uso del Sistema

### Gestionar Pacientes
1. Ir a menú **"Pacientes"**
2. Click en **"Nuevo Paciente"**
3. Llenar formulario con información completa
4. Guardar

### Programar Cita
1. Ir a menú **"Citas"**
2. Click en **"Nueva Cita"**
3. Seleccionar paciente, terapeuta, servicio
4. Elegir fecha y hora
5. Confirmar

### Generar Reportes
1. Ir a menú **"Reportes"** (solo administrador)
2. Seleccionar tipo de reporte
3. Elegir rango de fechas
4. Generar y descargar

---

## 🔒 Seguridad

- ✅ Contraseñas hasheadas con bcrypt
- ✅ Prevención de SQL Injection (PDO prepared statements)
- ✅ Prevención de XSS (htmlspecialchars)
- ✅ Validación de sesiones
- ✅ Control de acceso por roles
- ✅ Tokens CSRF para formularios
- ✅ Auditoría completa de acciones

---

## 🐛 Solución de Problemas

### Error: "Base de datos no encontrada"
**Solución:** Verificar que los scripts SQL se ejecutaron correctamente

### Error: "Acceso denegado"
**Solución:** Verificar credenciales de MySQL en `config/config.php`

### La página no carga estilos
**Solución:** Verificar que la URL en `config/config.php` sea correcta

### Error 500 en servidor
**Solución:** Activar `DEBUG_MODE` y revisar logs en `logs/error.log`

---

## 📞 Soporte

Para soporte técnico o preguntas sobre el sistema:

**Email:** milagrodevida1@gmail.com  
**Teléfono:** (575) 644-6306  
**Celular:** (575) 650-4444

---

## 📄 Licencia

© 2024 Milagro de Vida Community Services, LLC  
Todos los derechos reservados.

Este sistema fue desarrollado exclusivamente para Milagro de Vida Community Services, LLC.

---

## 👥 Créditos

**Organización:** Milagro de Vida Community Services, LLC  
**Directora:** Sylvia Torres (Fisioterapeuta)  
**Ubicación:** Las Cruces y Anthony, Nuevo México  
**Año:** 2024

---

## 🚀 Actualizaciones Futuras

- [ ] Módulo de reportes avanzados en PDF
- [ ] Sistema de notificaciones por email/SMS
- [ ] Aplicación móvil
- [ ] Integración con seguros médicos
- [ ] Portal para familiares
- [ ] Firma electrónica de documentos
- [ ] Telemedicina integrada

---

**¡Gracias por usar el Sistema de Gestión Milagro de Vida!**
