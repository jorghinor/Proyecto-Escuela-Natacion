#!/bin/bash

# Script de verificación de instalación Multitenant
# Uso: ./verify-installation.sh

echo "🔍 Verificando Instalación de Arquitectura Multitenant..."
echo "========================================================"
echo ""

# Colores
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Contadores
PASS=0
FAIL=0
WARN=0

# Función para verificar archivo
check_file() {
    if [ -f "$1" ]; then
        echo -e "${GREEN}✓${NC} Archivo existe: $1"
        ((PASS++))
    else
        echo -e "${RED}✗${NC} Archivo falta: $1"
        ((FAIL++))
    fi
}

# Función para verificar contenido en archivo
check_content() {
    file=$1
    pattern=$2
    description=$3
    
    if grep -q "$pattern" "$file" 2>/dev/null; then
        echo -e "${GREEN}✓${NC} $description"
        ((PASS++))
    else
        echo -e "${RED}✗${NC} $description"
        ((FAIL++))
    fi
}

echo "1️⃣  Verificando archivos de migración..."
echo "----------------------------------------"
check_file "backend/database/migrations/2024_01_01_000001_create_tenants_table.php"
check_file "backend/database/migrations/2024_01_01_000002_add_tenant_id_to_tables.php"
echo ""

echo "2️⃣  Verificando modelos..."
echo "--------------------------"
check_file "backend/app/Models/Tenant.php"
check_file "backend/app/Models/Scopes/TenantScope.php"
check_file "backend/app/Models/Concerns/HasTenant.php"
echo ""

echo "3️⃣  Verificando middleware..."
echo "------------------------------"
check_file "backend/app/Http/Middleware/IdentifyTenant.php"
echo ""

echo "4️⃣  Verificando controladores..."
echo "---------------------------------"
check_file "backend/app/Http/Controllers/TenantController.php"
echo ""

echo "5️⃣  Verificando seeders..."
echo "--------------------------"
check_file "backend/database/seeders/TenantSeeder.php"
echo ""

echo "6️⃣  Verificando configuración..."
echo "---------------------------------"
check_content "backend/bootstrap/app.php" "IdentifyTenant" "Middleware tenant registrado en bootstrap/app.php"
check_content "backend/routes/api.php" "TenantController" "Rutas de tenants agregadas en api.php"
echo ""

echo "7️⃣  Verificando modelos con trait HasTenant..."
echo "-----------------------------------------------"
models=(
    "backend/app/Models/User.php"
    "backend/app/Models/Role.php"
    "backend/app/Models/Alumno.php"
    "backend/app/Models/Profesor.php"
    "backend/app/Models/Ayudante.php"
    "backend/app/Models/Modulo.php"
    "backend/app/Models/Horario.php"
    "backend/app/Models/Inscripcion.php"
    "backend/app/Models/Asistencia.php"
    "backend/app/Models/Pago.php"
    "backend/app/Models/Alerta.php"
    "backend/app/Models/Auditoria.php"
    "backend/app/Models/CalendarioClase.php"
)

for model in "${models[@]}"; do
    if grep -q "use HasTenant" "$model" 2>/dev/null; then
        echo -e "${GREEN}✓${NC} $(basename $model) tiene trait HasTenant"
        ((PASS++))
    else
        echo -e "${YELLOW}⚠${NC} $(basename $model) NO tiene trait HasTenant"
        ((WARN++))
    fi
done
echo ""

echo "8️⃣  Verificando Docker..."
echo "-------------------------"
if command -v docker &> /dev/null; then
    echo -e "${GREEN}✓${NC} Docker está instalado"
    ((PASS++))
    
    if docker-compose ps | grep -q "escuela_natacion_mysql"; then
        echo -e "${GREEN}✓${NC} Contenedor MySQL está corriendo"
        ((PASS++))
    else
        echo -e "${YELLOW}⚠${NC} Contenedor MySQL no está corriendo (ejecuta: docker-compose up -d mysql)"
        ((WARN++))
    fi
else
    echo -e "${RED}✗${NC} Docker no está instalado"
    ((FAIL++))
fi
echo ""

echo "9️⃣  Verificando PHP y Composer..."
echo "----------------------------------"
if command -v php &> /dev/null; then
    echo -e "${GREEN}✓${NC} PHP está instalado: $(php -v | head -n 1)"
    ((PASS++))
else
    echo -e "${RED}✗${NC} PHP no está instalado"
    ((FAIL++))
fi

if [ -f "backend/composer.json" ]; then
    echo -e "${GREEN}✓${NC} composer.json existe"
    ((PASS++))
else
    echo -e "${RED}✗${NC} composer.json no existe"
    ((FAIL++))
fi
echo ""

echo "📊 Resumen de Verificación"
echo "=========================="
echo -e "${GREEN}Exitosos:${NC} $PASS"
echo -e "${YELLOW}Advertencias:${NC} $WARN"
echo -e "${RED}Fallidos:${NC} $FAIL"
echo ""

if [ $FAIL -eq 0 ]; then
    if [ $WARN -gt 0 ]; then
        echo -e "${YELLOW}⚠️  Instalación completada con advertencias${NC}"
        echo "Revisa los items marcados con ⚠️ arriba."
    else
        echo -e "${GREEN}✅ ¡Instalación exitosa! Todo está listo.${NC}"
        echo ""
        echo "Próximos pasos:"
        echo "1. Ejecuta: docker-compose up -d mysql"
        echo "2. Ejecuta: cd backend && php artisan migrate:fresh --seed"
        echo "3. Lee: IMPLEMENTACION_COMPLETA.md para más detalles"
    fi
else
    echo -e "${RED}❌ Hay errores que deben resolverse.${NC}"
    echo "Revisa los items marcados con ✗ arriba."
    exit 1
fi

echo ""
echo "========================================================"
