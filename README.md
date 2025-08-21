# Mongomongoide

Aplicación Laravel + MongoDB /// test branch 2 para merge

## 🚀 Requisitos
- ⚡ PHP >= 8.2
- 📦 Composer
- 🍃 MongoDB (servidor y extensión PHP)
- 🟢 Node.js y npm (para assets)
- 🖥️ Laragon o similar

## 🛠️ Instalación

1️⃣ **Clona el repositorio**
   ```bash
   git clone <url-del-repo>
   cd mongomongoide
   ```

2️⃣ **Instala dependencias PHP**
   ```bash
   composer install
   ```

3️⃣ **Instala dependencias JS**
   ```bash
   npm install
   ```

4️⃣ **Copia y configura el archivo `.env`**
   ```bash
   cp .env.example .env
   ```
   Edita las variables de conexión a MongoDB:
   ```env
   DB_CONNECTION=mongodb
   DB_HOST=127.0.0.1
   DB_PORT=27017
   DB_DATABASE=crudmongo51
   DB_USERNAME=
   DB_PASSWORD=
   ```

5️⃣ **Genera la clave de la app**
   ```bash
   php artisan key:generate
   ```

6️⃣ **Configura la conexión MongoDB en `config/database.php`**
   ```php
   'mongodb' => [
       'driver'   => 'mongodb',
       'host'     => env('DB_HOST', '127.0.0.1'),
       'port'     => env('DB_PORT', 27017),
       'database' => env('DB_DATABASE'),
       'username' => env('DB_USERNAME'),
       'password' => env('DB_PASSWORD'),
       'options'  => [
           'database' => env('DB_AUTHENTICATION_DATABASE', 'admin'),
       ],
   ],
   ```

7️⃣ **Instala el paquete MongoDB para Laravel**
   ```bash
   composer require jenssegers/mongodb
   ```

8️⃣ **Ejecuta los seeders**
   ```bash
   php artisan db:seed
   ```

9️⃣ **Compila los assets**
   ```bash
   npm run build
   ```

🔟 **Inicia el servidor**
    ```bash
    php artisan serve
    ```
    Accede a [http://127.0.0.1:8000](http://127.0.0.1:8000)

## 📁 Estructura del proyecto
- `app/Models/Anime.php`: Modelo principal
- `database/seeders/AnimeSeeder.php`: Datos de ejemplo
- `routes/api.php`: Endpoints API
- `resources/views/`: Vistas Blade

## 🔗 Endpoints principales
- `GET /api/animes` — Listar animes
- `POST /api/animes` — Crear anime
- `PUT /api/animes/{id}` — Actualizar anime
- `DELETE /api/animes/{id}` — Eliminar anime

## 📝 Ejemplo de JSON para POST
```json
{
  "serie": "Naruto",
  "anio": 2002,
  "descripcion": "Un joven ninja busca reconocimiento y sueña con convertirse en Hokage.",
  "imagen": "https://ejemplo.com/naruto.jpg"
}
```

## 💡 Notas
- Si usas Laragon, MongoDB ya está disponible.
- Para desarrollo frontend, puedes usar Vite y Tailwind.
- Revisa los seeders para datos de ejemplo.

---

## 👤 Autor
- ANDRES CORBACHO - JESUS FLORES
