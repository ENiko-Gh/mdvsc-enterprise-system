#!/bin/bash

# ================================================================
# MILAGRO DE VIDA COMMUNITY SERVICES, LLC
# Script de Instalación para Linux/Mac
# Bash Script
# ================================================================

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

echo -e "${CYAN}================================================================${NC}"
echo -e "${CYAN}  MILAGRO DE VIDA - INSTALACIÓN DEL SISTEMA${NC}"
echo -e "${CYAN}  Sistema de Gestión v1.0${NC}"
echo -e "${CYAN}================================================================${NC}"
echo ""

# Función para verificar si un comando existe
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Verificar si MySQL está instalado
echo -e "${YELLOW}Verificando instalación de MySQL...${NC}"
if ! command_exists mysql; then
    echo -e "${RED}[ERROR] MySQL no está instalado${NC}"
    echo -e "${RED}Por favor instale MySQL primero${NC}"
    echo ""
    echo "En Ubuntu/Debian: sudo apt-get install mysql-server"
    echo "En macOS: brew install mysql"
    exit 1
fi
echo -e "${GREEN}[OK] MySQL encontrado${NC}"

# Solicitar credenciales de MySQL
echo ""
echo -e "${YELLOW}Configuración de MySQL:${NC}"
read -p "Host de MySQL (default: localhost): " MYSQL_HOST
MYSQL_HOST=${MYSQL_HOST:-localhost}

read -p "Usuario de MySQL (default: root): " MYSQL_USER
MYSQL_USER=${MYSQL_USER:-root}

read -sp "Contraseña de MySQL: " MYSQL_PASS
echo ""

# Directorio de la base de datos
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
DB_DIR="$SCRIPT_DIR/database"

# Función para ejecutar SQL
execute_sql() {
    local file=$1
    local description=$2
    
    echo -e "${YELLOW}Ejecutando: $(basename $file)${NC}"
    
    if [ -z "$MYSQL_PASS" ]; then
        mysql -h "$MYSQL_HOST" -u "$MYSQL_USER" < "$file" 2>&1
    else
        mysql -h "$MYSQL_HOST" -u "$MYSQL_USER" -p"$MYSQL_PASS" < "$file" 2>&1
    fi
    
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}[OK] $description${NC}"
        return 0
    else
        echo -e "${RED}[ERROR] Falló: $description${NC}"
        return 1
    fi
}

echo ""
echo -e "${CYAN}================================================================${NC}"
echo -e "${CYAN}PASO 1: Creando base de datos y tablas...${NC}"
echo -e "${CYAN}================================================================${NC}"

if [ -f "$DB_DIR/01_crear_base_datos.sql" ]; then
    execute_sql "$DB_DIR/01_crear_base_datos.sql" "Base de datos creada exitosamente"
    if [ $? -ne 0 ]; then
        exit 1
    fi
else
    echo -e "${RED}[ERROR] No se encontró el archivo: $DB_DIR/01_crear_base_datos.sql${NC}"
    exit 1
fi

echo ""
echo -e "${CYAN}================================================================${NC}"
echo -e "${CYAN}PASO 2: Insertando datos de ejemplo...${NC}"
echo -e "${CYAN}================================================================${NC}"

if [ -f "$DB_DIR/02_insertar_datos.sql" ]; then
    execute_sql "$DB_DIR/02_insertar_datos.sql" "Datos insertados exitosamente"
    if [ $? -ne 0 ]; then
        exit 1
    fi
fi

echo ""
echo -e "${CYAN}================================================================${NC}"
echo -e "${CYAN}PASO 3: Creando usuarios, procedimientos y vistas...${NC}"
echo -e "${CYAN}================================================================${NC}"

if [ -f "$DB_DIR/03_usuarios_procedimientos_vistas.sql" ]; then
    execute_sql "$DB_DIR/03_usuarios_procedimientos_vistas.sql" "Usuarios y procedimientos creados exitosamente"
    if [ $? -ne 0 ]; then
        exit 1
    fi
fi

echo ""
echo -e "${CYAN}================================================================${NC}"
echo -e "${CYAN}PASO 4: Configurando el sistema...${NC}"
echo -e "${CYAN}================================================================${NC}"

# Configurar permisos
echo -e "${YELLOW}Configurando permisos de directorios...${NC}"
chmod -R 755 "$SCRIPT_DIR"
chmod -R 777 "$SCRIPT_DIR/public/uploads"
chmod -R 777 "$SCRIPT_DIR/logs"
echo -e "${GREEN}[OK] Permisos configurados${NC}"

# Detectar servidor web
WEB_ROOT=""
if [ -d "/var/www/html" ]; then
    WEB_ROOT="/var/www/html"
elif [ -d "/usr/local/var/www" ]; then
    WEB_ROOT="/usr/local/var/www"
elif [ -d "/Applications/XAMPP/htdocs" ]; then
    WEB_ROOT="/Applications/XAMPP/htdocs"
fi

if [ -n "$WEB_ROOT" ]; then
    echo ""
    echo -e "${YELLOW}¿Desea copiar el sistema a $WEB_ROOT? (S/N)${NC}"
    read -r respuesta
    
    if [ "$respuesta" = "S" ] || [ "$respuesta" = "s" ]; then
        DEST_PATH="$WEB_ROOT/milagro_vida_sistema"
        
        if [ -d "$DEST_PATH" ]; then
            echo -e "${YELLOW}El directorio ya existe. ¿Desea sobrescribirlo? (S/N)${NC}"
            read -r respuesta2
            if [ "$respuesta2" = "S" ] || [ "$respuesta2" = "s" ]; then
                sudo rm -rf "$DEST_PATH"
            else
                echo -e "${RED}Instalación cancelada${NC}"
                exit 1
            fi
        fi
        
        echo -e "${YELLOW}Copiando archivos del sistema...${NC}"
        sudo cp -R "$SCRIPT_DIR" "$DEST_PATH"
        sudo chown -R www-data:www-data "$DEST_PATH" 2>/dev/null || sudo chown -R _www:_www "$DEST_PATH" 2>/dev/null
        echo -e "${GREEN}[OK] Archivos copiados exitosamente${NC}"
    fi
else
    echo -e "${YELLOW}[WARNING] No se detectó un servidor web${NC}"
    echo -e "${YELLOW}Por favor copie manualmente el sistema a la raíz de su servidor web${NC}"
fi

echo ""
echo -e "${GREEN}================================================================${NC}"
echo -e "${GREEN}  ¡INSTALACIÓN COMPLETADA EXITOSAMENTE!${NC}"
echo -e "${GREEN}================================================================${NC}"
echo ""
echo -e "${CYAN}Información de acceso:${NC}"
echo -e "URL del sistema: ${NC}http://localhost/milagro_vida_sistema/public"
echo ""
echo -e "${CYAN}Credenciales de prueba:${NC}"
echo "  Administrador: admin / Admin123!"
echo "  Gestor:        gestor1 / Admin123!"
echo "  Consulta:      consulta1 / Admin123!"
echo ""
echo -e "${CYAN}Usuarios de base de datos creados:${NC}"
echo "  mdv_admin    / MdvAdmin2024!"
echo "  mdv_gestor   / MdvGestor2024!"
echo "  mdv_consulta / MdvConsulta2024!"
echo ""
echo -e "${YELLOW}Para acceder al sistema, asegúrese de que Apache/Nginx y MySQL están ejecutándose${NC}"
echo ""

# Hacer el script ejecutable
chmod +x "$SCRIPT_DIR/instalar.sh"
