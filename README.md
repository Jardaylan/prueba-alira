# Prueba Técnica - Módulo de Notas de Clientes (DDD + CQRS)

Este proyecto implementa el módulo de gestión de notas asociadas a clientes solicitado para la prueba técnica de Desarrollador Laravel. La solución ha sido diseñada bajo los principios de **Arquitectura Limpia**, **Domain-Driven Design (DDD)** básico y segregación de responsabilidades mediante **CQRS**.

## 🚀 Arquitectura y Decisiones de Diseño
- **Desacoplamiento del Framework:** El dominio (`src/Notes/Domain`) está compuesto por código PHP puro, abstrayendo por completo el ORM (Eloquent) y el framework para garantizar la mantenibilidad y escalabilidad del negocio.
- **CQRS Básico:** Separación explícita del flujo de escritura (`CreateNoteCommand` y `CreateNoteCommandHandler`) para el manejo del endpoint `POST`.
- **Encapsulación Cohesiva:** El módulo se registra de forma autónoma mediante su propio `NoteServiceProvider`, facilitando su modularidad.

---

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

   o

   php artisan test
   ```
   *Todos los tests deben pasar exitosamente en verde.*

6. **Ejecutar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```
   *El servidor estará disponible en http://localhost:8000*