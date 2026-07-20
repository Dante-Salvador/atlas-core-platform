# Inventario del sistema actual

## Objetivo del documento

Registrar de forma ordenada los modulos, pantallas, flujos, rutas, servicios, datos e integraciones detectadas en el sistema Laravel actual usado como referencia funcional para la nueva plataforma hotel + POS.

## Indice interno

- [Nota de alcance](#nota-de-alcance)
- [Tabla resumen](#tabla-resumen)
- [Inventario por modulo](#inventario-por-modulo)
- [Controladores detectados](#controladores-detectados)
- [Modelos detectados](#modelos-detectados)
- [Vistas detectadas](#vistas-detectadas)
- [JS y CSS detectados](#js-y-css-detectados)
- [Rutas detectadas](#rutas-detectadas)
- [Tablas detectadas](#tablas-detectadas)
- [Dependencias detectadas](#dependencias-detectadas)
- [Conclusiones](#conclusiones)
- [Pendientes](#pendientes)

## Nota de alcance

Este inventario resume el analisis previo del proyecto Laravel actual `C:\da-pos`. No se inspecciono codigo Laravel dentro de esta carpeta nueva `C:\pos-hotel-platform`; esta carpeta solo contiene documentacion.

Cuando una parte no quedo comprobada en codigo durante el analisis previo, se marca como `No verificado`.

## Tabla resumen

| Modulo | Estado detectado | Superficies principales | Riesgo |
|---|---|---|---|
| Autenticacion y shell | Detectado | `routes/auth.php`, `x-app-layout`, `AppLayout.php`, `layouts/app.blade.php`, `layouts/navigation.blade.php` | Medio |
| Dashboard | Detectado | Ruta `dashboard`, layout autenticado | Bajo |
| POS / venta | Detectado | `PosSaleController`, `resources/views/pos/sale.blade.php`, `resources/js/pos-sale.js`, `resources/css/pos-sale.css` | Critico |
| Mesas / floor | Detectado | Rutas `floor.*`, layout ancho sin panel estandar | Alto |
| Caja | Detectado | `CashController`, `resources/views/cash/index.blade.php`, `resources/js/cash.js`, `resources/css/cash.css` | Critico |
| Scanner de caja | Detectado | `CashScannerController`, `resources/js/cash-scanner.js` | Alto |
| Pagos POS | Detectado | `PosPaymentService`, `PosSplitPaymentService`, controladores de pago rapido/dividido | Critico |
| Cocina / KDS | Detectado | `KitchenOrderController`, `kds.*`, `KitchenPrinterService` | Alto |
| Reportes | Detectado | `ReportController`, rutas `reports.*`, reimpresion de tickets | Alto |
| Clientes | Detectado | Rutas `customers.*` | Medio |
| Productos / catalogo | Detectado | Productos, variantes, precios, impuestos | Alto |
| Admin / modulos / seguridad | Detectado | `admin.*`, `Admin\ModulesController`, Spatie permissions | Alto |
| Impresion | Detectado | `PosPrinterService`, `KitchenPrinterService`, impresora Windows local | Critico |
| Hotel / hospedaje | No verificado | No quedo comprobado como modulo operativo completo en el Laravel actual | Pendiente |

## Inventario por modulo

### Autenticacion, usuarios y shell

| Elemento | Detectado |
|---|---|
| Rutas | `routes/auth.php`, rutas `auth.*` |
| Layout real | `x-app-layout -> app/View/Components/AppLayout.php -> resources/views/layouts/app.blade.php` |
| Navegacion | `resources/views/layouts/navigation.blade.php` |
| Roles visibles | Cajero, Mesero, Gerente, Admin, SuperAdmin |
| Dependencias | Laravel auth, Spatie permissions |

Observaciones:

- El menu es condicionado por rol.
- El layout trata `pos.*`, `floor.*` y `cash.*` como modulos anchos, sin el panel estandar.
- La seguridad real debe verificarse combinando rutas, middlewares y navegacion; el menu por si solo no define permisos.

### POS / venta

| Elemento | Detectado |
|---|---|
| Controlador principal | `app/Http/Controllers/PosSaleController.php` |
| Vista principal | `resources/views/pos/sale.blade.php` |
| JS | `resources/js/pos-sale.js` |
| CSS | `resources/css/pos-sale.css` |
| Servicios relacionados | `PosPaymentService`, `PosSplitPaymentService`, `PosPrinterService`, `KitchenPrinterService` |
| Rutas | `pos.*` |
| Tablas relacionadas | `orders`, `order_items`, `payments`, `products`, `product_variants`, `pos_settings` |

Observaciones:

- El POS concentra venta, carrito, mesas, envio a cocina, pagos, tickets y pre-ticket.
- Existen contratos fuertes entre Blade y JS por `data-*` y rutas nombradas.
- El archivo `pos-sale.js` es una de las superficies mas grandes y sensibles.

### Mesas / floor

| Elemento | Detectado |
|---|---|
| Rutas | `floor.*` |
| Layout | Render ancho sin panel estandar |
| Relacion principal | POS, orden activa, mesa/recurso fisico |
| Tablas relacionadas | `orders`, `order_items`; tablas de mesas no verificadas por nombre exacto |

Observaciones:

- El modulo funciona como interfaz operativa de mesas o recursos fisicos.
- La relacion con carrito y orden activa debe tratarse como critica.
- El uso de sesion del navegador como estado operativo debe revisarse en la nueva arquitectura.

### Caja

| Elemento | Detectado |
|---|---|
| Controlador principal | `app/Http/Controllers/CashController.php` |
| Vista principal | `resources/views/cash/index.blade.php` |
| JS | `resources/js/cash.js`, `resources/js/cash-scanner.js`, `resources/js/cash-pending-tables.js` |
| CSS | `resources/css/cash.css` |
| Servicios relacionados | `PosPrinterService`, servicios de pagos/caja |
| Rutas | `cash.*` |
| Tablas relacionadas | `cash_sessions`, `cash_movements`, `payments`, `orders`, `pos_settings` |

Observaciones:

- La caja depende de una sesion abierta global por estado.
- `CashSession::where('status', CashSession::STATUS_OPEN)` aparece como patron clave.
- `CashSession::wasOpenedBeforeToday()` esta desactivado y devuelve `false`, lo que refleja operacion 24h.
- Caja, tickets y apertura de cajon comparten dependencias de impresion.

### Scanner de caja

| Elemento | Detectado |
|---|---|
| Controlador principal | `CashScannerController` |
| JS | `resources/js/cash-scanner.js` |
| Relacion | Caja, productos, ordenes, pagos |
| Riesgo | Alto por su cercania a operaciones de cobro |

Observaciones:

- El scanner participa en flujos operativos rapidos.
- Debe conservarse separado de reglas de pago y cierre para la nueva arquitectura.

### Pagos, split payment y folios

| Elemento | Detectado |
|---|---|
| Servicios | `PosPaymentService`, `PosSplitPaymentService`, `SaleFolioService` |
| Controladores relacionados | `PosQuickPaymentController`, `PosSplitPaymentController`, `CashQuickPaymentController`, `CashAdministrativePaymentController` |
| Tablas relacionadas | `payments`, `orders`, `order_items`, `cash_sessions`, `cash_movements` |
| Datos relevantes | `Payment.details`, `split_item_ids`, `split_selections`, `source = pos_split_payment` |

Observaciones:

- Esta zona fue marcada como de alta criticidad.
- No conviene tocarla sin pruebas de regresion y sin mapa completo de pagos, tickets, folios y caja.

### Cocina / KDS

| Elemento | Detectado |
|---|---|
| Controlador | `KitchenOrderController` |
| Servicios | `KitchenPrinterService` |
| Rutas | `kds.*`, `kds/*` |
| Tablas relacionadas | `kitchens`, `orders`, `order_items` |
| Impresion | Tickets de cocina y copias relacionadas |

Observaciones:

- En el archivo de rutas visible, `kds/*` estaba fuera del grupo `auth`; esto requiere revision de seguridad.
- Cocina comparte flujo con POS y con impresion.

### Reportes

| Elemento | Detectado |
|---|---|
| Controlador | `ReportController.php` |
| Rutas | `reports.*`, `reports/sales/orders/{order}/reprint-ticket` |
| Servicios relacionados | `PosPrinterService` para reimpresion de ticket POS |
| Tablas relacionadas | `orders`, `order_items`, `payments`, `cash_sessions`, `cash_movements` |

Observaciones:

- Los reportes usan consultas agregadas y `DB::raw`.
- La reimpresion desde reportes pasa por `PosPrinterService::reprintReceipt($order)`.
- No se verifico que la reimpresion genere todas las copias de cocina/pago; el analisis previo detecto que no reimprime copias tipo Cocina 2 en ese flujo.

### Productos, catalogo, variantes e impuestos

| Elemento | Detectado |
|---|---|
| Tablas relacionadas | `products`, `product_variants`, `order_items`, `pos_settings` |
| Controladores | No verificado en detalle para todos los catalogos |
| Riesgos | Variantes, impuestos, nombres compuestos, agrupacion de items |

Observaciones:

- El POS usa productos y variantes.
- En analisis previo aparecio SQL con `CONCAT(products.name, ' - ', pv.name)` y logica para variante `Unico`.
- Hubo riesgo funcional identificado alrededor de `product_variant_id` en `OrderItem`.

### Administracion, modulos y permisos

| Elemento | Detectado |
|---|---|
| Rutas | `admin.*` |
| Controlador relevante | `app/Http/Controllers/Admin/ModulesController.php` |
| Middleware relevante | `app/Http/Middleware/EnsureModuleEnabled.php` |
| Roles | Cajero, Mesero, Gerente, Admin, SuperAdmin |
| Dependencias | Spatie permissions, menu por rol |

Observaciones:

- `tenantId = 1` aparece en `EnsureModuleEnabled` y `Admin\ModulesController`.
- Hay una base conceptual de modulos, pero el contexto multi-tenant actual esta hardcodeado.

### Impresion

| Elemento | Detectado |
|---|---|
| Servicios | `PosPrinterService`, `KitchenPrinterService` |
| Configuracion | `PosSetting::first()`, `pos_printer_name` |
| Destino | Impresora Windows local |
| Flujos | Ticket POS, apertura de caja, cierre de caja, cocina |

Observaciones:

- `printReceipt()`, `printCashOpening()` y `printCashClose()` terminan en `sendToWindowsPrinter()`.
- La impresion depende de configuracion global y del entorno Windows.
- La apertura de cajon esta acoplada a comandos de impresion.

### Hotel / hospedaje

| Elemento | Detectado |
|---|---|
| Estado | No verificado como modulo completo en el Laravel actual |
| Relacion esperada | Habitaciones, reservas, huespedes, cargos, pagos |
| Relevancia para nueva plataforma | Alta |

Observaciones:

- La nueva plataforma si debe contemplar hotel, pero el sistema Laravel actual analizado parece estar centrado en restaurante POS.
- Cualquier inventario funcional de hotel debe levantarse como requerimiento nuevo o verificarse en codigo si existe en otra rama/proyecto.

## Controladores detectados

| Controlador | Modulo | Observacion |
|---|---|---|
| `PosSaleController` | POS | Superficie grande y critica; contiene logica de venta y consultas relevantes |
| `CashController` | Caja | Apertura, cierre, estado de caja y relacion con impresion |
| `CashScannerController` | Caja / scanner | Flujo operativo rapido vinculado a caja |
| `PosQuickPaymentController` | Pagos POS | Pago rapido |
| `PosSplitPaymentController` | Pagos POS | Division de cuenta |
| `CashQuickPaymentController` | Caja / pagos | Pago desde caja |
| `CashAdministrativePaymentController` | Caja / pagos | Pago administrativo |
| `ReportController` | Reportes | Reportes y reimpresion |
| `KitchenOrderController` | Cocina / KDS | Gestion operativa de cocina |
| `PosSettingsController` | Configuracion POS | Configuracion usada por POS, caja e impresion |
| `Admin\ModulesController` | Admin / modulos | Contiene `tenantId = 1` detectado |

## Modelos detectados

| Modelo | Uso principal | Notas |
|---|---|---|
| `Order` | Ordenes, totales, estados | Puede servir como ancla futura para reglas de totales/estado |
| `OrderItem` | Items vendidos | Riesgo detectado con `product_variant_id` y variantes |
| `Payment` | Pagos | Usa `details` para informacion adicional y split payment |
| `CashSession` | Sesiones de caja | Busqueda global por estado abierto |
| `CashMovement` | Movimientos de caja | Afectado por caja y pagos |
| `PosSetting` | Configuracion POS/impresion | Consulta global con `PosSetting::first()` |
| `Product` | Catalogo | Relacion con variantes y ordenes |
| `ProductVariant` | Variantes | Usada en POS y armado de nombres |
| `Kitchen` | Cocina | Relacion con KDS/impresion |
| `User` | Usuarios/roles | Relacion con permisos y navegacion |

## Vistas detectadas

| Vista / layout | Modulo | Observacion |
|---|---|---|
| `resources/views/layouts/app.blade.php` | Shell | Layout autenticado real |
| `resources/views/layouts/navigation.blade.php` | Navegacion | Menu condicionado por roles |
| `resources/views/pos/sale.blade.php` | POS | Vista grande, acoplada al JS via `data-*` |
| `resources/views/cash/index.blade.php` | Caja | Pantalla de caja abierta/cerrada y parciales |
| Vistas de reportes | Reportes | No inventariadas archivo por archivo en esta documentacion |
| Vistas KDS/cocina | Cocina | No inventariadas archivo por archivo en esta documentacion |

## JS y CSS detectados

| Archivo | Uso | Observacion |
|---|---|---|
| `resources/js/app.js` | Base frontend | Incluido por Vite |
| `resources/css/app.css` | Estilos base | Incluido por Vite |
| `resources/js/pos-sale.js` | POS | Orquestacion extensa del POS |
| `resources/css/pos-sale.css` | POS | Estilos POS |
| `resources/js/cash.js` | Caja | Orquestacion extensa de caja |
| `resources/js/cash-scanner.js` | Scanner | Flujo scanner |
| `resources/js/cash-pending-tables.js` | Caja / mesas pendientes | Relacion caja-mesas |
| `resources/css/cash.css` | Caja | Archivo grande con estilos, modales y duplicidades |

## Rutas detectadas

El analisis previo ejecuto `php artisan route:list` y obtuvo 143 rutas. Grupos relevantes:

| Grupo | Uso |
|---|---|
| `dashboard` | Entrada autenticada |
| `auth.*` | Login, registro/verificacion segun Laravel auth |
| `pos.*` | POS y venta |
| `floor.*` | Mesas / piso |
| `cash.*` | Caja |
| `reports.*` | Reportes |
| `customers.*` | Clientes |
| `admin.*` | Administracion |
| `kds.*` | Cocina / KDS |

Observaciones:

- `routes/web.php` concentra casi toda la app operativa.
- `routes/auth.php` se limita a autenticacion/verificacion.
- `Route::resource()` puede exponer `show` aunque algunos controladores no lo implementen.

## Tablas detectadas

| Tabla | Modulos relacionados | Observacion |
|---|---|---|
| `orders` | POS, caja, reportes, cocina | Orden principal |
| `order_items` | POS, cocina, reportes | Items de orden |
| `payments` | POS, caja, reportes | Pagos y detalles |
| `cash_sessions` | Caja | Sesiones abiertas/cerradas |
| `cash_movements` | Caja | Movimientos |
| `pos_settings` | POS, caja, impresion | Configuracion global |
| `products` | Catalogo, POS | Productos |
| `product_variants` | Catalogo, POS | Variantes |
| `kitchens` | Cocina/KDS | Preparacion / impresion |
| `users` | Seguridad | Usuarios |
| Tablas de roles/permisos | Seguridad | Spatie permissions |
| Tablas de mesas/recursos | Floor/POS | Nombre exacto No verificado |
| Tablas de hotel | Hotel | No verificado |

## Dependencias detectadas

| Dependencia | Uso |
|---|---|
| Laravel | Framework base |
| Blade | Vistas server-rendered |
| Vite | Build de assets |
| Tailwind / Alpine | Frontend base detectado en auditoria previa |
| Spatie permissions | Roles y permisos |
| MySQL-oriented SQL | `IF(...)`, `DB::raw`, `COALESCE` en consultas actuales |
| Windows printer path | Impresion local desde servidor |
| Browser session / estado frontend | Estado operativo en POS/caja; debe revisarse |

## Conclusiones

El sistema actual funciona como un monolito Laravel centrado en restaurante POS, caja, mesas, cocina/KDS, reportes, administracion e impresion local. La mayor parte del riesgo se concentra en POS, caja, pagos, impresion y reportes.

La nueva plataforma debe tomar este sistema como referencia funcional, no como base estructural directa. Los modulos de hotel deben levantarse como requerimientos propios porque no quedaron verificados como modulo completo en el sistema actual.

## Pendientes

- Verificar inventario archivo por archivo si se vuelve a abrir el proyecto `C:\da-pos`.
- Confirmar nombres exactos de tablas de mesas, recursos fisicos y cualquier modulo de hotel existente.
- Completar inventario de vistas de reportes, KDS, catalogos y administracion.
- Separar reglas verificadas en codigo de reglas inferidas por operacion.
