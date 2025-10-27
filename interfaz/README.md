# TELEFERICO

Teleferico - Conexión a la base de datos

Este proyecto contiene una configuración mínima para conectar a una base de datos MySQL llamada BDteleferico.

Archivos relevantes:

- config.php: Define la función getPDO() y proporciona la configuración de conexión (no subir credenciales reales).
- index.php: Página web que muestra el estado de la conexión.
- 	est_db_connection.php: Script CLI para probar la conexión desde la terminal.

Configuración por defecto:

- host: 127.0.0.1
- puerto: 3306
- base de datos: BDteleferico
- usuario: oot
- contraseña: ` (vacía)

Opciones para cambiar credenciales:

- Establecer variables de entorno DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_PORT antes de ejecutar PHP/Apache.
- O copiar config.example.php a config.php y editarlo localmente (no recomendado subir config.php).

Probar localmente:

Desde el navegador:

- Abre http://localhost/teleferico/ (ajusta según tu configuración de XAMPP).

Desde PowerShell (CLI):

`powershell
C:\xampp\php\php.exe c:\xampp\htdocs\teleferico\test_db_connection.php
`

Si obtienes "php no se reconoce", añade PHP al PATH o usa la ruta completa al ejecutable de XAMPP.

Preparar el proyecto antes de subir a GitHub:

1. NO subir config.php con credenciales reales. Usa config.example.php como plantilla.
2. Verifica que .gitignore contiene config.php (ya incluido).
3. Crear el repo remoto en GitHub (web o gh CLI) y conectar origin.

Ejemplo de pasos (PowerShell):

`powershell
cd C:\xampp\htdocs\teleferico
git init
git add .
git commit -m "Init proyecto teleferico (sin credenciales)"
git remote add origin https://github.com/sofiOsiel/TELEFERICO.git
git branch -M main
git push -u origin main
`

Si quieres que lo haga por ti, puedo ejecutar los pasos en tu máquina (ya hay origin configurado) y empujar los cambios.
