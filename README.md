# Seguro Viaje - API (Backend)

API REST para cotización y contratación de seguros de viaje, desarrollada como prueba técnica para Gestión Segura Cía. Ltda.

Construida con **Laravel 12**, **MySQL** y **Pest** para testing.

---

## Instalación

### Requisitos previos

- PHP >= 8.2 con extensiones `pdo_mysql` y `pdo_sqlite` habilitadas
- Composer
- MySQL

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/JhonJimenez10/seguro-viaje-api.git
cd seguro-viaje-api

# 2. Instalar dependencias
composer install

# 3. Configurar el entorno
cp .env.example .env
php artisan key:generate

# 4. Configurar la base de datos en .env
DB_DATABASE=seguro_viaje
DB_USERNAME=root
DB_PASSWORD=tu_password

# 5. Crear la base de datos
mysql -u root -p -e "CREATE DATABASE seguro_viaje CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 6. Ejecutar migraciones y poblar con datos de ejemplo
php artisan migrate --seed

# 7. Levantar el servidor
php artisan serve
```

La API queda disponible en `http://127.0.0.1:8000/api`.

### Ejecutar los tests

```bash
php artisan test
```

---

## Arquitectura

Se utilizó una **arquitectura en capas** con el **patrón Action** para la lógica de negocio, evitando concentrar reglas de negocio en Controllers o Models, según lo solicitado.

- **Controllers**: delgados. Reciben el request ya validado, delegan a una Action, devuelven una respuesta.
- **Form Requests**: validación de entrada (`StoreQuoteRequest`, `HireQuoteRequest`).
- **Actions** (`app/Actions/Quotes/`): una clase por cada operación de negocio (`CreateQuoteAction`, `HireQuoteAction`, `DeleteQuoteAction`, `ListQuotesAction`, `CalculateQuoteAction`, `GenerateQuotePdfAction`). Cada una tiene una única responsabilidad y es fácil de testear de forma aislada.
- **Services** (`app/Services/`): lógica reutilizable e integraciones externas.
    - `PricingCalculator`: cálculo puro de tarifas (sin BD ni HTTP), la lógica de negocio más importante del sistema.
    - `CountriesDevService`: integración con el proveedor externo de países, implementando la interfaz `CountriesApiService`.
- **Inyección de dependencias**: se usa el Service Container de Laravel (`AppServiceProvider`) para resolver `CountriesApiService` y `PricingCalculator`. Esto aplica el **Principio de Inversión de Dependencias** (SOLID): el resto de la app depende de una interfaz, no de una implementación concreta — si el proveedor de países cambia, solo se toca un archivo.
- **Resources**: (`QuoteResource`) dan forma consistente a las respuestas JSON.
- **Excepciones de dominio**: `CountriesApiException`, `ActiveQuoteExistsException`, manejadas centralmente en `bootstrap/app.php` para devolver siempre JSON con el código HTTP adecuado (422, 409, 503).

### Integración con proveedor de países

Se migró a una v5 con API key de pago (free tier: 500 requests/mes). Para no depender de una key compartida ni introducir un costo/registro innecesario para una prueba técnica, se optó por **[countries.dev](https://countries.dev)**, una alternativa gratuita, sin API key, con datos equivalentes (nombre, código ISO, región, bandera).

Gracias a que la integración está detrás de la interfaz `CountriesApiService`, este cambio de proveedor **no afectó ninguna otra capa de la aplicación** — solo se reemplazó la clase `CountriesDevService` y su binding en `AppServiceProvider`.

**Manejo de errores del API externo** (`CountriesDevService`):

- Timeout configurado (5s) + 2 reintentos automáticos.
- Captura de errores de conexión y respuestas HTTP fallidas, traducidos a excepciones de dominio propias (nunca se expone el error crudo del cliente HTTP).
- Validación de forma de la respuesta (descarta países con datos incompletos en vez de romper todo el listado).
- **Caché de 12 horas**: los datos de países cambian con muy poca frecuencia, así que se evita golpear el API externo en cada request y la app sigue funcionando aunque el proveedor esté temporalmente caído.

### Cálculo de la cotización

Vive exclusivamente en `PricingCalculator` (tarifa base × días + recargo % según región). Es una clase pura, sin dependencias de infraestructura, por lo que se testea con datos de entrada/salida sin necesidad de BD ni mocks (ver `tests/Unit/PricingCalculatorTest.php`).

### Decisiones de negocio relevantes

- **Una cotización activa por identificación**: no se permite crear una nueva cotización si la misma identificación ya tiene una cotización en estado `quoted` (pendiente). Si existe, la API responde `409 Conflict` con los datos de la cotización activa. Sí se permite cotizar de nuevo una vez que la anterior fue `hired` (contratada) — una persona puede viajar varias veces.
- **Eliminación de cotizaciones**: solo se pueden eliminar cotizaciones en estado `quoted`. Una vez `hired`, se considera un contrato y se conserva como registro histórico.
- **Snapshot de datos**: la cotización guarda el nombre/región del país y los valores de la tarifa al momento de cotizar (no solo referencias), para que el histórico no cambie si el proveedor externo actualiza sus datos más adelante.

---

## Pruebas automatizadas

15 tests con Pest, cubriendo:

- Cálculo de tarifas: ejemplo del enunciado, casos sin recargo, recargo por defecto.
- Endpoints de cotización: creación, validaciones, contratación, doble contratación, listado, eliminación, conflicto por identificación duplicada.
- Integración con API externa: respuesta exitosa, error 500, timeout — usando `Http::fake()` para no depender del servicio real en los tests.

```bash
php artisan test
```

---

## 📮 Endpoints principales

| Método | Endpoint                | Descripción                                           |
| ------ | ----------------------- | ----------------------------------------------------- |
| GET    | `/api/countries`        | Lista de países disponibles                           |
| GET    | `/api/quotes`           | Listado paginado, con filtros `?status=` y `?search=` |
| POST   | `/api/quotes`           | Crear cotización                                      |
| GET    | `/api/quotes/{id}`      | Ver detalle                                           |
| POST   | `/api/quotes/{id}/hire` | Contratar                                             |
| DELETE | `/api/quotes/{id}`      | Eliminar (solo si está `quoted`)                      |
| GET    | `/api/quotes/{id}/pdf`  | Descargar PDF                                         |

---

## 🔮 Mejoras futuras

Si el proyecto evolucionara hacia producción, se consideraría:

- Autenticación (Sanctum) para proteger los endpoints de escritura.
- Logs estructurados y monitoreo de las llamadas al API externo.
- Job en cola para la generación de PDF si el volumen crece.
- Un endpoint de "actualizar" cotización y modificar una cotización ya calculada introduce ambigüedad de negocio.
