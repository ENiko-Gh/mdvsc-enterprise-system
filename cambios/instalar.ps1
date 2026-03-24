# ================================================================
# MILAGRO DE VIDA COMMUNITY SERVICES, LLC
# Script de Instalación para Windows (XAMPP)
# PowerShell Script
# ================================================================

Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "  MILAGRO DE VIDA - INSTALACIÓN DEL SISTEMA" -ForegroundColor Cyan
Write-Host "  Sistema de Gestión v1.0" -ForegroundColor Cyan
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

# Función para verificar si un comando existe
function Test-Command {
    param($Command)
    try {
        if (Get-Command $Command -ErrorAction Stop) {
            return $true
        }
    }
    catch {
        return $false
    }
}

# Verificar si MySQL está instalado
Write-Host "Verificando instalación de MySQL..." -ForegroundColor Yellow
if (-not (Test-Command "mysql")) {
    Write-Host "[ERROR] MySQL no está instalado o no está en PATH" -ForegroundColor Red
    Write-Host "Por favor instale XAMPP desde: https://www.apachefriends.org/" -ForegroundColor Red
    Read-Host "Presione Enter para salir"
    exit 1
}
Write-Host "[OK] MySQL encontrado" -ForegroundColor Green

# Solicitar credenciales de MySQL
Write-Host ""
Write-Host "Configuración de MySQL:" -ForegroundColor Yellow
$mysqlHost = Read-Host "Host de MySQL (default: localhost)"
if ([string]::IsNullOrEmpty($mysqlHost)) { $mysqlHost = "localhost" }

$mysqlUser = Read-Host "Usuario de MySQL (default: root)"
if ([string]::IsNullOrEmpty($mysqlUser)) { $mysqlUser = "root" }

$mysqlPass = Read-Host "Contraseña de MySQL" -AsSecureString
$BSTR = [System.Runtime.InteropServices.Marshal]::SecureStringToBSTR($mysqlPass)
$mysqlPassPlain = [System.Runtime.InteropServices.Marshal]::PtrToStringAuto($BSTR)

# Directorio de la base de datos
$dbDir = Join-Path $PSScriptRoot "database"

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "PASO 1: Creando base de datos y tablas..." -ForegroundColor Cyan
Write-Host "================================================================" -ForegroundColor Cyan

$createDbFile = Join-Path $dbDir "01_crear_base_datos.sql"
if (Test-Path $createDbFile) {
    Write-Host "Ejecutando: 01_crear_base_datos.sql" -ForegroundColor Yellow
    if ([string]::IsNullOrEmpty($mysqlPassPlain)) {
        mysql -h $mysqlHost -u $mysqlUser -e "source $createDbFile" 2>&1 | Write-Host
    } else {
        mysql -h $mysqlHost -u $mysqlUser -p"$mysqlPassPlain" -e "source $createDbFile" 2>&1 | Write-Host
    }
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "[OK] Base de datos creada exitosamente" -ForegroundColor Green
    } else {
        Write-Host "[ERROR] Falló la creación de la base de datos" -ForegroundColor Red
        Read-Host "Presione Enter para salir"
        exit 1
    }
} else {
    Write-Host "[ERROR] No se encontró el archivo: $createDbFile" -ForegroundColor Red
    Read-Host "Presione Enter para salir"
    exit 1
}

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "PASO 2: Insertando datos de ejemplo..." -ForegroundColor Cyan
Write-Host "================================================================" -ForegroundColor Cyan

$insertDataFile = Join-Path $dbDir "02_insertar_datos.sql"
if (Test-Path $insertDataFile) {
    Write-Host "Ejecutando: 02_insertar_datos.sql" -ForegroundColor Yellow
    if ([string]::IsNullOrEmpty($mysqlPassPlain)) {
        mysql -h $mysqlHost -u $mysqlUser -e "source $insertDataFile" 2>&1 | Write-Host
    } else {
        mysql -h $mysqlHost -u $mysqlUser -p"$mysqlPassPlain" -e "source $insertDataFile" 2>&1 | Write-Host
    }
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "[OK] Datos insertados exitosamente" -ForegroundColor Green
    } else {
        Write-Host "[ERROR] Falló la inserción de datos" -ForegroundColor Red
        Read-Host "Presione Enter para salir"
        exit 1
    }
}

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "PASO 3: Creando usuarios, procedimientos y vistas..." -ForegroundColor Cyan
Write-Host "================================================================" -ForegroundColor Cyan

$proceduresFile = Join-Path $dbDir "03_usuarios_procedimientos_vistas.sql"
if (Test-Path $proceduresFile) {
    Write-Host "Ejecutando: 03_usuarios_procedimientos_vistas.sql" -ForegroundColor Yellow
    if ([string]::IsNullOrEmpty($mysqlPassPlain)) {
        mysql -h $mysqlHost -u $mysqlUser -e "source $proceduresFile" 2>&1 | Write-Host
    } else {
        mysql -h $mysqlHost -u $mysqlUser -p"$mysqlPassPlain" -e "source $proceduresFile" 2>&1 | Write-Host
    }
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "[OK] Usuarios y procedimientos creados exitosamente" -ForegroundColor Green
    } else {
        Write-Host "[ERROR] Falló la creación de usuarios y procedimientos" -ForegroundColor Red
        Read-Host "Presione Enter para salir"
        exit 1
    }
}

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "PASO 4: Configurando el sistema..." -ForegroundColor Cyan
Write-Host "================================================================" -ForegroundColor Cyan

# Copiar sistema a htdocs de XAMPP
$xamppPath = "C:\xampp\htdocs"
if (Test-Path $xamppPath) {
    $destPath = Join-Path $xamppPath "milagro_vida_sistema"
    
    Write-Host "Copiando archivos del sistema a: $destPath" -ForegroundColor Yellow
    
    if (Test-Path $destPath) {
        Write-Host "El directorio ya existe. ¿Desea sobrescribirlo? (S/N)" -ForegroundColor Yellow
        $respuesta = Read-Host
        if ($respuesta -eq "S" -or $respuesta -eq "s") {
            Remove-Item $destPath -Recurse -Force
        } else {
            Write-Host "Instalación cancelada" -ForegroundColor Red
            Read-Host "Presione Enter para salir"
            exit 1
        }
    }
    
    Copy-Item -Path $PSScriptRoot -Destination $destPath -Recurse -Force
    Write-Host "[OK] Archivos copiados exitosamente" -ForegroundColor Green
} else {
    Write-Host "[WARNING] No se encontró XAMPP en la ruta por defecto" -ForegroundColor Yellow
    Write-Host "Por favor copie manualmente el sistema a htdocs" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "================================================================" -ForegroundColor Green
Write-Host "  ¡INSTALACIÓN COMPLETADA EXITOSAMENTE!" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Green
Write-Host ""
Write-Host "Información de acceso:" -ForegroundColor Cyan
Write-Host "URL del sistema: http://localhost/milagro_vida_sistema/public" -ForegroundColor White
Write-Host ""
Write-Host "Credenciales de prueba:" -ForegroundColor Cyan
Write-Host "  Administrador: admin / Admin123!" -ForegroundColor White
Write-Host "  Gestor:        gestor1 / Admin123!" -ForegroundColor White
Write-Host "  Consulta:      consulta1 / Admin123!" -ForegroundColor White
Write-Host ""
Write-Host "Usuarios de base de datos creados:" -ForegroundColor Cyan
Write-Host "  mdv_admin    / MdvAdmin2024!" -ForegroundColor White
Write-Host "  mdv_gestor   / MdvGestor2024!" -ForegroundColor White
Write-Host "  mdv_consulta / MdvConsulta2024!" -ForegroundColor White
Write-Host ""
Write-Host "Para acceder al sistema, asegúrese de que Apache y MySQL están ejecutándose en XAMPP" -ForegroundColor Yellow
Write-Host ""

Read-Host "Presione Enter para finalizar"
