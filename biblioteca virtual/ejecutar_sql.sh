#!/bin/bash
# Script simple para ejecutar database.sql en PostgreSQL de Railway
# Uso: ./ejecutar_sql.sh

echo "=========================================="
echo "  Ejecutar database.sql en Railway"
echo "=========================================="
echo ""

# Verificar si psql está instalado
if ! command -v psql &> /dev/null; then
    echo "❌ psql no está instalado."
    echo ""
    echo "Instalando postgresql-client..."
    sudo apt update
    sudo apt install -y postgresql-client
    echo ""
fi

echo "📋 Necesitas el DATABASE_URL de Railway"
echo ""
echo "Para obtenerlo:"
echo "1. Ve a https://railway.app en tu navegador"
echo "2. Haz clic en tu servicio PostgreSQL"
echo "3. Ve a la pestaña 'Variables'"
echo "4. Copia el valor de 'DATABASE_URL'"
echo ""
echo "El DATABASE_URL se ve así:"
echo "postgresql://usuario:contraseña@servidor:5432/base_datos"
echo ""
read -p "Pega aquí tu DATABASE_URL: " DATABASE_URL

if [ -z "$DATABASE_URL" ]; then
    echo "❌ Error: No ingresaste el DATABASE_URL"
    exit 1
fi

echo ""
echo "🔄 Ejecutando database.sql..."
echo ""

# Ejecutar el script SQL
psql "$DATABASE_URL" -f database.sql

if [ $? -eq 0 ]; then
    echo ""
    echo "✅ ¡Éxito! Las tablas se crearon correctamente."
    echo ""
    echo "Para verificar, ejecuta:"
    echo "psql \"$DATABASE_URL\" -c \"\\dt\""
else
    echo ""
    echo "❌ Hubo un error al ejecutar el script."
    echo "Verifica que:"
    echo "1. El DATABASE_URL sea correcto"
    echo "2. El archivo database.sql exista en esta carpeta"
    echo "3. Tengas conexión a internet"
fi

