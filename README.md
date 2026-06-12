## ⚙️ Instrucciones de Instalación y Ejecución Local

### Requisitos Previos
- PHP >= 8.2
- Composer
- Extensión `pdo_sqlite` habilitada

### Pasos
1. **Instalar Dependencias de Composer:**
   ```bash
   composer install
   ```
2. **Configurar Entorno (`.env`):**
   Asegúrate de que tu archivo `.env` apunte a SQLite:
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```
3. **Crear archivo de base de datos vacío si no existe:**
   ```bash
   touch database/database.sqlite
   ```
4. **Ejecutar las Migraciones:**
   ```bash
   php artisan migrate
   ```
5. **Ejecutar la suite de tests:**
   ```bash
   vendor/bin/phpunit
   ```
   *Todos los tests deben pasar exitosamente en verde.*

6. **Ejecutar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```
   *El servidor estará disponible en http://localhost:8000*