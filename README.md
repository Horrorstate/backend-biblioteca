# API Biblioteca

## Descripción

API REST para gestionar el catálogo y los préstamos de una biblioteca.
Permite registrar, consultar, actualizar y eliminar libros, y administrar
préstamos aplicando reglas propias: control de stock, límite de préstamos
por socio y registro de devoluciones.

## Tecnologías

- PHP 8.2+
- Laravel
- Composer
- SQLite (base de datos)
- Eloquent ORM (modelos y relaciones)


## Modelos

**Autor** (`autores`)
- `nombre`, `nacionalidad` (no utilizada hasta el momento)
- Tiene muchos libros (HasMany).

**Libro** (`libros`)
- `titulo`, `genero`, `anio`, `paginas`, `portada`, `sinopsis`, `stock`
- `autor_id` (clave foránea hacia Autor)
- Pertenece a un autor y tiene muchos préstamos (belongsTo y HasMany).

**Prestamo** (`prestamos`)
- `nombre_socio`, `correo_socio`, `fecha_prestamo`, `fecha_limite`, `fecha_devolucion`
- `libro_id` (clave foránea hacia Libro)
- Pertenece a un libro (belongsTo).

## Instalación

1. Clonar el repositorio e ingresar a la carpeta:

```bash
git clone https://github.com/Horrorstate/backend-biblioteca
cd backend-biblioteca
```

2. Instalar las dependencias:

```bash
composer install
```

3. Configurar el entorno. Copiar el archivo de ejemplo y generar la clave
   de la aplicación:

```bash
cp .env.example .env
php artisan key:generate
```

En Windows (PowerShell) usar `copy .env.example .env`.
El `.env.example` ya viene configurado para SQLite.

4. Crear la base de datos y cargar los datos de ejemplo:

```bash
php artisan migrate --seed
```


5. Levantar el servidor:

```bash
php artisan serve
```

La API queda disponible en `http://localhost:8000/api`.

## Endpoints

| Método | Endpoint | Descripción |
|---|---|---|
| GET | /api/libros | Listar libros |
| GET | /api/libros/{id} | Consultar un libro |
| POST | /api/libros | Registrar un libro |
| PUT | /api/libros/{id} | Actualizar un libro |
| DELETE | /api/libros/{id} | Eliminar un libro |
| GET | /api/prestamos | Listar préstamos (solo los no devueltos) |
| POST | /api/prestamos | Registrar un préstamo |
| PUT | /api/prestamos/{id}/devolver | Registrar la devolución |

## Lógica de negocio

- No se puede prestar un libro sin stock (409).
- Un socio no puede tener más de 3 préstamos activos (409).
- Al prestar, el stock baja en 1 y la fecha límite es de 14 días.
- Al devolver, el stock sube en 1 y se indica si hubo atraso.
- Un préstamo ya devuelto no puede devolverse de nuevo (409).

## Pruebas
Utilicé ThunderClient para las pruebas de los endpoints.

Las imagenes de las solicitudes está en `docs/img`.

- Prueba de GET para libros (200)
![GET LIBROS](docs/img/getlibros.png)


- Prueba de GET para UN libro (200)
![GET LIBRO](docs/img/getlibro.png)

- Prueba de GET para préstamos (200)
[GET PRESTAMOS 200](docs/img/getprestamo200.png)


- Prueba de dato invalido en GET (404)
![GET LIBRO 404](docs/img/getlibro404.png)


- Prueba de POST para un libro válido (201)
![POST LIBRO 201](docs/img/postlibro201.png)

- Prueba de POST con autor INVÁLIDO (422)
![POST LIBRO AUTOR INVALIDO 422](docs/img/postlibro422.png)


- Prueba de PUT para el libro creado en POST (200)
![PUT LIBRO 200](docs/img/putlibro200.png)


- Prueba de DELETE para el libro creado en POST (204)
![DELETE LIBRO 204](docs/img/deletelibro204.png)


- Prueba de POST para préstamos (201)
![POST PRESTAMO LIBRO 201](docs/img/postprestamo201.png)


- Prueba POST préstamo sin stock o sobre el límite para socios (3 máximo)
![POST PRESTAMO LIBRO 409](docs/img/postprestamo409.png)


- Prueba PUT devolver libro (200)
![PUT DEVOLVER LIBRO 200](docs/img/putdevolver200.png)



Ejemplo de body para `POST /api/libros`:
{
  "titulo": "El túnel",
  "genero": "Novela",
  "anio": 1948,
  "paginas": 160,
  "portada": "https://ejemplo.com/el-tunel.jpg",
  "sinopsis": "aqui iria la sinopsis.",
  "stock": 3,
  "autor_id": 1
}

Ejemplo de body para `POST /api/prestamos`:

```json
{
  "libro_id": 1,
  "nombre_socio": "Nicolas",
  "correo_socio": "nicolas@correo.com"
}
```


Proyecto realizado por Nicolás [Horrorstate] 
