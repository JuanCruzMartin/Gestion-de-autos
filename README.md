# Sistema de Gestión para Agencia de Autos

Este proyecto es un sistema web desarrollado en PHP orientado a objetos, diseñado para gestionar el inventario de vehículos y el personal de una agencia de automóviles.

## Características Principales
- **Autenticación Segura**: Login con roles diferenciados (Administrador y Empleado).
- **Gestión de Vehículos**: CRUD completo (Alta, Baja, Modificación y Listado).
- **Gestión de Usuarios**: Los administradores pueden registrar nuevos empleados.
- **Interfaz Responsiva**: Desarrollada con Bootstrap 5.

## Conceptos de POO Aplicados
- **Clases y Objetos**: Representación de `User`, `Vehicle`, `Administrator`, `Employee`.
- **Herencia**: `Administrator` y `Employee` heredan de la clase abstracta `User`.
- **Interfaces**: Uso de `Autenticable` para estandarizar el inicio de sesión.
- **Encapsulamiento**: Atributos privados con acceso mediante getters y setters en la clase `Vehicle`.
- **Métodos y Propiedades Estáticas**: 
    - `Database::getInstance()` (Patrón Singleton).
    - `Vehicle::$contadorVehiculos` (Conteo en tiempo real de instancias).
- **Abstracción**: Clase `User` definida como abstracta.

## Requisitos Técnicos
- **PHP 7.4+**
- **MySQL / MariaDB**
- **PDO** para conexión a base de datos.

## Instalación
1. Importar el archivo `sql/setup.sql` en su servidor MySQL.
2. Configurar las credenciales en `classes/Database.php` si es necesario.
3. Acceder a `public/login.php`.

### Credenciales de Prueba:
- **Admin**: admin@agencia.com / admin123
- **Empleado**: empleado@agencia.com / empleado123

## Estructura del Proyecto
- `classes/`: Lógica de negocio y definiciones de clases.
- `public/`: Archivos accesibles vía web (vistas y controladores).
- `includes/`: Componentes reutilizables de la interfaz.
- `sql/`: Scripts de base de datos.
