# API REST con PHP, JWT y MySQL

## Descripción del Proyecto

Este proyecto consiste en el desarrollo de una API REST utilizando PHP, MySQL y JWT (JSON Web Token) para la autenticación de usuarios.

La aplicación permite:

- Registrar usuarios.
- Iniciar sesión mediante credenciales.
- Generar tokens JWT.
- Gestionar productos mediante operaciones CRUD.
- Proteger contraseñas utilizando hash seguro.
- Consumir servicios REST mediante Postman.

---

## Objetivos

Implementar una API REST segura utilizando PHP y MySQL aplicando:

- Arquitectura MVC.
- Composer para gestión de dependencias.
- JWT para autenticación.
- CRUD completo.
- Buenas prácticas de programación.

---

# Tecnologías Utilizadas

- PHP 8
- MySQL
- Apache (WAMP)
- Composer
- Firebase PHP-JWT
- HTML5
- CSS3
- JavaScript
- Postman

---

# Dependencias

Instalada mediante Composer:

```bash
composer require firebase/php-jwt
```

Biblioteca utilizada:

- firebase/php-jwt

---

# Estructura del Proyecto

```text
proyecto_api_rest/
│
├── config/
│   └── config.php
│
├── database/
│   └── database.sql
│
├── public/
│   ├── index.php
│   └── login.html
│
├── src/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   └── ProductController.php
│   │
│   ├── Models/
│   │   ├── Database.php
│   │   ├── Product.php
│   │   └── User.php
│   │
│   └── Services/
│       └── AuthService.php
│
├── vendor/
│
├── composer.json
├── composer.lock
└── README.md
```

---

# Base de Datos

## Base de datos

```sql
api_rest_db
```

---

## Tabla usuarios

```sql
CREATE TABLE usuarios(
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## Tabla productos

```sql
CREATE TABLE productos(
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    producto VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    cantidad INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

# Seguridad Implementada

## Hash de Contraseñas

Las contraseñas no se almacenan en texto plano.

Se utiliza:

```php
password_hash($password, PASSWORD_BCRYPT);
```

---

## Verificación de Contraseñas

```php
password_verify($password, $hash);
```

---

## JWT

Para autenticar usuarios se generan tokens JWT mediante:

```php
JWT::encode()
```

Los tokens contienen:

- Fecha de emisión
- Fecha de expiración
- Información del usuario

---

# Funcionalidades

## Usuarios

### Registro

Permite registrar nuevos usuarios.

### Login

Permite iniciar sesión y obtener un token JWT.

---

## Productos

CRUD completo:

- Crear producto
- Consultar productos
- Actualizar producto
- Eliminar producto

---

# Endpoints

---

## Registrar Usuario

### POST

```http
/index.php?route=register
```

### Body

```json
{
    "usuario":"admin",
    "password":"123456"
}
```

---

## Login

### POST

```http
/index.php?route=login
```

### Body

```json
{
    "usuario":"admin",
    "password":"123456"
}
```

### Respuesta

```json
{
    "token":"eyJ..."
}
```

---

## Obtener Productos

### GET

```http
/index.php?route=products
```

---

## Crear Producto

### POST

```http
/index.php?route=products
```

### Body

```json
{
    "codigo":"P004",
    "producto":"Laptop Lenovo",
    "precio":850,
    "cantidad":4
}
```

---

## Actualizar Producto

### PUT

```http
/index.php?route=products&id=1
```

### Body

```json
{
    "codigo":"P001",
    "producto":"Mouse Gamer RGB",
    "precio":29.99,
    "cantidad":15
}
```

---

## Eliminar Producto

### DELETE

```http
/index.php?route=products&id=1
```

---

# Instalación

## 1. Clonar el repositorio

```bash
git clone URL_DEL_REPOSITORIO
```

---

## 2. Entrar al proyecto

```bash
cd proyecto_api_rest
```

---

## 3. Instalar dependencias

```bash
composer install
```

---

## 4. Crear la base de datos

```sql
CREATE DATABASE api_rest_db;
```

---

## 5. Importar

```text
database/database.sql
```

---

## 6. Configurar conexión

Editar:

```text
config/config.php
```

Con los datos de MySQL y JWT.

---

## 7. Ejecutar

Colocar el proyecto dentro de:

```text
C:\wamp64\www\
```

Acceder a:

```text
http://localhost/proyecto_api_rest/public/login.html
```

---

# Pruebas Realizadas

## Registro de Usuario

### Resultado esperado

Usuario creado correctamente.

<img width="641" height="416" alt="image" src="https://github.com/user-attachments/assets/37681bf6-983f-4ee2-a912-a4b690ab6103" />

---

## Login

### Resultado esperado

Generación correcta del token JWT.
<img width="646" height="229" alt="image" src="https://github.com/user-attachments/assets/9f7ec43b-9f1d-41c0-a7ae-9dde886595f0" />

---

## Consulta de Productos

### Resultado esperado

Listado completo de productos.
<img width="921" height="598" alt="image" src="https://github.com/user-attachments/assets/46d10c00-4d6c-4d18-ace2-bae2de67428f" />

---

## Creación de Producto

### Resultado esperado

Producto insertado correctamente.
<img width="921" height="594" alt="image" src="https://github.com/user-attachments/assets/9e6f3c4c-1e26-499c-874b-130223d7730a" />

---

## Actualización de Producto

### Resultado esperado

Producto actualizado correctamente.
<img width="921" height="593" alt="image" src="https://github.com/user-attachments/assets/f01c7c4a-2e5a-439f-9652-982cbaee6c8e" />

---

## Eliminación de Producto

### Resultado esperado

Producto eliminado correctamente.
<img width="921" height="605" alt="image" src="https://github.com/user-attachments/assets/b96a1437-b148-4afa-a271-70881cdc280d" />

---

# Resultados Obtenidos

Se logró implementar una API REST funcional utilizando PHP y MySQL, incorporando autenticación mediante JWT, protección de contraseñas y operaciones CRUD completas sobre la entidad Producto.

La aplicación permite consumir servicios REST desde Postman y cumple con los principios básicos de una arquitectura MVC.

---

# Conclusiones

- Se comprendió el funcionamiento de las API REST.
- Se aplicó autenticación basada en JWT.
- Se implementó un CRUD completo utilizando PHP.
- Se utilizó Composer para administrar dependencias.
- Se fortaleció la seguridad mediante el uso de hash para contraseñas.
- Se integró correctamente MySQL con PHP utilizando PDO.

---

  ##  Autores
  Este laboratorio ha sido desarrollado por los estudiantes de la Universidad Tecnológica de Panamá:

| Campo | Información |
|------|------------|
| Nombre | Elisa Oses , Irvin González|
| Correo | elisa.oses@utp.ac.pa, irvin.gonzalez3@utp.ac.pa |
| Curso | Desarrollo De Software VII |
| Instructor | Ing. Irina Fong |
| Fecha | 16 de junio 2026 |


Proyecto académico desarrollado con PHP, MySQL y JWT.
