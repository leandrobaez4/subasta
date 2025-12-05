# Aplicación de Subastas - Stack: Laravel + Vue.js + Docker

Una aplicación completa de subastas desarrollada con **Laravel** (backend), **Vue.js** (frontend) y **Docker** para gestionar subastas de forma eficiente.

## 🎯 Características

✅ **Crear subastas** con información básica (vendedor, descripción, precio inicial, fecha)  
✅ **Listar subastas** con estado actual y ofertas  
✅ **Realizar ofertas** (mayor a oferta anterior o precio inicial)  
✅ **Mostrar ganador** automáticamente basado en la oferta más alta  
✅ **Historial completo** de todas las ofertas realizadas  
✅ **Estadísticas** de ofertas (total, promedio, máximo)  
✅ **Interfaz responsiva** y moderna con Vue.js 3  
✅ **API REST** completa con validaciones  

## 📋 Requisitos Previos

- **Docker**: [Descargar Docker Desktop](https://www.docker.com/products/docker-desktop)
- **Docker Compose**: Incluido en Docker Desktop
- **Git**: Para clonar el repositorio (opcional)

> **Nota**: No es necesario tener instalados PHP, MySQL o Node.js localmente. Todo se ejecuta en contenedores Docker.

## 🚀 Inicio Rápido

### 1. Clonar o descargar el proyecto

```bash
cd /ruta/al/proyecto
```

### 2. Construir y levantar contenedores

```bash
docker-compose up -d --build
```

Este comando:
- Construye la imagen Docker personalizada
- Levanta los contenedores (aplicación, BD, phpMyAdmin)
- Ejecuta automáticamente migraciones
- Genera la clave de la aplicación

**Tiempo de inicio**: ~2-3 minutos en primera ejecución

### 3. Acceder a la aplicación

**Aplicación principal**: http://localhost:8000  
**phpMyAdmin**: http://localhost:8080  

Credenciales phpMyAdmin:
- Usuario: `subastas`
- Contraseña: `password123`

## 📝 Uso de la Aplicación

### Crear una Subasta

1. Haz clic en "Crear Subasta"
2. Completa los campos:
   - **Nombre del Vendedor**: Tu nombre
   - **Descripción**: Detalles del artículo/producto
   - **Precio Inicial**: Oferta mínima
   - **Fecha de Realización**: Cuándo se realiza la subasta
3. Haz clic en "Crear Subasta"

### Realizar una Oferta

1. Ve a "Subastas"
2. Selecciona una subasta haciendo clic en "Ver Detalles"
3. En la sección "Realizar Oferta":
   - Ingresa tu DNI
   - Ingresa una cantidad **mayor** a la oferta anterior (o precio inicial si no hay ofertas)
4. Haz clic en "Enviar Oferta"

### Ver Todas las Ofertas

1. Haz clic en "Todas las Ofertas"
2. Visualiza el historial completo con estadísticas

## 🛠️ Comandos Útiles

### Ver logs de la aplicación

```bash
docker-compose logs -f app
```

### Ejecutar comandos en el contenedor

```bash
# Acceder a la consola de Laravel (Tinker)
docker-compose exec app php artisan tinker

# Ejecutar migraciones manualmente
docker-compose exec app php artisan migrate

# Hacer rollback de migraciones
docker-compose exec app php artisan migrate:rollback
```

### Detener contenedores

```bash
docker-compose down
```

### Eliminar todo (contenedores + volúmenes)

```bash
docker-compose down -v
```

### Reiniciar contenedores

```bash
docker-compose restart
```

## 🏗️ Estructura del Proyecto

```
/
├── app/
│   ├── Models/
│   │   ├── Subasta.php          # Modelo de subastas
│   │   └── Oferta.php           # Modelo de ofertas
│   └── Http/Controllers/
│       ├── SubastaController.php # API de subastas
│       └── OfertaController.php  # API de ofertas
├── database/
│   ├── migrations/              # Migraciones de BD
│   └── seeders/                 # Seeders (opcional)
├── resources/
│   ├── views/
│   │   └── app.blade.php        # Vista principal
│   └── js/
│       ├── app.js               # Entry point
│       ├── App.vue              # Componente raíz
│       └── components/
│           ├── CreateSubasta.vue    # Crear subasta
│           ├── SubastaList.vue      # Listar subastas
│           ├── SubastaDetail.vue    # Detalle y ofertas
│           └── OfertaList.vue       # Todas las ofertas
├── routes/
│   ├── web.php                  # Rutas web
│   └── api.php                  # Rutas API
├── docker-compose.yml           # Configuración Docker
├── Dockerfile                   # Imagen Docker
├── package.json                 # Dependencias Node.js
├── composer.json                # Dependencias PHP
└── README.md                    # Este archivo
```

## 📊 Estructura de Base de Datos

### Tabla: subastas

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT | ID único |
| nombre_vendedor | STRING | Nombre del vendedor |
| descripcion | TEXT | Descripción del artículo |
| precio_inicial | DECIMAL(10,2) | Precio inicial |
| fecha_realizacion | DATETIME | Fecha de la subasta |
| created_at | TIMESTAMP | Fecha de creación |
| updated_at | TIMESTAMP | Fecha de actualización |

### Tabla: ofertas

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT | ID único |
| subasta_id | INT (FK) | ID de la subasta |
| dni | STRING | DNI del ofertante |
| monto | DECIMAL(10,2) | Monto de la oferta |
| created_at | TIMESTAMP | Fecha de creación |
| updated_at | TIMESTAMP | Fecha de actualización |

## 🔌 Endpoints API

### Subastas

```
GET    /api/subastas              # Listar todas las subastas
POST   /api/subastas              # Crear nueva subasta
GET    /api/subastas/{id}         # Obtener detalles de una subasta
```

### Ofertas

```
GET    /api/subastas/{id}/ofertas      # Listar ofertas de una subasta
POST   /api/subastas/{id}/ofertas      # Crear nueva oferta
GET    /api/ofertas                    # Listar todas las ofertas
```

### Ejemplo de Requests

**Crear Subasta**:
```bash
curl -X POST http://localhost:8000/api/subastas \
  -H "Content-Type: application/json" \
  -d '{
    "nombre_vendedor": "Juan García",
    "descripcion": "Laptop Dell XPS 13",
    "precio_inicial": 500.00,
    "fecha_realizacion": "2024-12-20T18:00"
  }'
```

**Crear Oferta**:
```bash
curl -X POST http://localhost:8000/api/subastas/1/ofertas \
  -H "Content-Type: application/json" \
  -d '{
    "dni": "12345678",
    "monto": 550.00
  }'
```

## 🐛 Troubleshooting

### "Error: No such container"

Solución:
```bash
docker-compose up -d --build
```

### "Error connecting to database"

Espera 30 segundos y recarga la página. El contenedor de BD puede tardar en iniciar.

```bash
# Ver estado de contenedores
docker-compose ps

# Ver logs de BD
docker-compose logs db
```

### "Port already in use"

Si el puerto 8000, 3306 u 8080 ya está en uso:

1. Edita `docker-compose.yml`
2. Cambia los puertos:
   ```yaml
   ports:
     - "8001:8000"  # Cambiar a 8001
   ```

### "Permission denied" en entrypoint.sh

```bash
chmod +x entrypoint.sh
docker-compose up -d --build
```

### Base de datos vacía sin migraciones

```bash
docker-compose exec app php artisan migrate --force
```

## 🔐 Variables de Entorno

Editables en `.env`:

```
APP_NAME="Aplicación de Subastas"
APP_ENV=local
APP_DEBUG=true
DB_HOST=db
DB_DATABASE=subastas
DB_USERNAME=subastas
DB_PASSWORD=password123
```

## 📦 Stack Tecnológico

**Backend**:
- Laravel 11
- PHP 8.2
- MySQL 8.0

**Frontend**:
- Vue.js 3
- Vite
- Axios

**DevOps**:
- Docker
- Docker Compose

## 🎨 Características de la Interfaz

- ✨ Diseño moderno y responsivo
- 🎯 Navegación intuitiva
- 📱 Compatible con dispositivos móviles
- 🌈 Gradient colors y animaciones suaves
- ⚡ Carga rápida con Vite
- 🔒 Validaciones en cliente y servidor

## 📝 Notas Importantes

1. **Las ofertas deben ser mayores** a la oferta anterior o al precio inicial
2. **El ganador** se determina automáticamente (mayor oferta)
3. **DNI** se enmascara en la visualización (solo muestran últimos 4 dígitos)
4. **Base de datos** se persiste en volumen Docker, sobrevive a reinicios

## 🚪 Acceso Rápido

| Servicio | URL | Puerto |
|----------|-----|--------|
| Aplicación | http://localhost:8000 | 8000 |
| phpMyAdmin | http://localhost:8080 | 8080 |
| API | http://localhost:8000/api | - |
| MySQL | localhost | 3306 |

## 📧 Soporte

Para problemas o sugerencias, revisa los logs:

```bash
docker-compose logs --tail=50 app
```

## 📄 Licencia

Este proyecto es de código abierto.

---

**¡Disfruta gestionando tus subastas! 🎉**
