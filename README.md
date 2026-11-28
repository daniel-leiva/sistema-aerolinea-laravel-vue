# Sistema Aerolínea (Laravel + Vue.js)

Aplicación web académica desarrollada con Laravel y Vue.js 3 para la consulta y reservación de vuelos, registro de transacciones y gestión API de aerolíneas y hoteles.

## Vista previa

| Portada e inicio de sesión | Listado de vuelos y respuesta API |
| :---: | :---: |
| ![Portada e inicio de sesión](docs/screenshots/Diapositiva38.JPG) | ![Listado de vuelos y respuesta API](docs/screenshots/Diapositiva39.JPG) |
| **Reserva de vuelo y formulario de pago** | **Detalle de reserva y listado de reservas** |
| ![Reserva de vuelo y formulario de pago](docs/screenshots/Diapositiva40.JPG) | ![Detalle de reserva y listado de reservas](docs/screenshots/Diapositiva41.JPG) |

## Características principales

- Interfaz web con Blade, Bootstrap 5 y Vue.js 3 (CDN) para navegar por la portada (`/inicio`), consultar vuelos disponibles paginados (`/lista_vuelos`), reservar un vuelo (`/reservar_vuelo/{id}`) y listar vuelos reservados (`/vuelos_reservados`).
- API interna en `routes/web.php` para gestión de **Aerolíneas**, **Vuelos** (búsqueda por fecha/origen/destino, listado paginado, detalle, creación, edición y eliminación) y **Reservas de vuelos**.
- API interna para gestión de **Hoteles** (con tipos de habitación e imágenes relacionadas), **Reservas de hotel** y registro de **Transacciones de hotel y vuelo** (PayPal, Transferencia o Tarjeta de Crédito).
- Esquema relacional en MySQL mediante migraciones Eloquent para aerolíneas, vuelos, reservas, hoteles, huéspedes, habitaciones y transacciones.

## Tecnologías utilizadas

- **Backend:** PHP (`^8.0.2`), Laravel (`^9.19`), Laravel Sanctum (`^3.0`)
- **Frontend:** Blade, Vue.js 3 (CDN), Bootstrap 5 (`5.2.1`), Bootstrap Icons, Vite (`^3.0.0`), Axios
- **Base de datos:** MySQL (migraciones Eloquent)

## Contexto y estado del proyecto

Proyecto académico orientado a la integración de endpoints REST en Laravel con vistas reactivas en Vue.js; no está preparado para producción ni para procesar pagos reales.

Limitaciones comprobadas en el código actual:
- Los endpoints en `routes/web.php` no aplican middleware de autenticación ni autorización, y las tablas `transaccion_vuelos` y `transaccion_hotels` almacenan campos de tarjeta (`numero_tarjeta`, `ccv_tarjeta`) en texto numérico plano sin tokenización ni cumplimiento PCI-DSS.
- En `reservar_vuelo.blade.php` la validación previa de longitud de tarjeta utiliza `.lenght` en lugar de `.length`, y las vistas de frontend consumen URLs locales fijas (`http://127.0.0.1:8000/api/...`).
- La ruta raíz (`/`) está comentada en `routes/web.php` (la navegación inicia en `/inicio`) y no se incluyen seeders con datos iniciales ni pruebas automatizadas personalizadas.
- Los recursos gráficos en `public/imagenes/` y el texto descriptivo de `inicio.blade.php` contienen referencias e imágenes de terceros utilizadas únicamente con fines académicos de demostración.

## Autor y colaboradores

- **Daniel Alejandro Arita Leiva** — Desarrollo del proyecto (único contribuyente registrado en el historial Git).
