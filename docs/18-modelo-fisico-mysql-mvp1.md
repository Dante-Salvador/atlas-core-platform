# 18. Modelo Físico MySQL MVP 1

> **Baseline limpio vigente (2026-07-12).** Este modelo incorpora identidad
> operativa separada en `users`, actores de ejecucion distintos de autorizadores,
> fechas de autorizacion, historiales obligatorios para cambios relevantes y
> reversas compensatorias para caja e inventario. La reconstruccion de la base
> no forma parte de esta preparacion y requiere autorizacion separada.

### Trazabilidad transversal del baseline

- Ordenes: `waiter_user_id`, cancelador, fecha y motivo; el historial de estado
  conserva ejecutor y autorizador para cada cambio relevante.
- Items y KDS: `sent_by`, `cancelled_by` y `kitchen_tickets.requested_by` separan
  origen humano, cancelacion y autorizacion.
- Pagos y caja: las autorizaciones tienen fecha; los movimientos no se eliminan,
  se revierten mediante un movimiento compensatorio ligado al original.
- Hotel: reservas registran cancelador; estancias registran usuarios de check-in
  y check-out; cargos separan creador, autorizador y anulador.
- Inventario: movimientos compensatorios preservan el original y los ajustes
  registran envio, ocurrencia, autorizacion y reversa.
- Auditoria: actor nullable solo para eventos de sistema; toda accion humana debe
  incluir actor. `occurred_at` es obligatorio y existen `before_values` y
  `after_values`.
- La nulabilidad de actores de transicion es intencional. El backend los exige
  cuando el estado de negocio correspondiente se materializa.
- Los snapshots de nombres/sucursal/terminal se limitan a pagos, movimientos y
  cierres de caja, cargos de habitacion y facturas internas.

## 1. Objetivo

Definir el diseno fisico de base de datos MySQL para Atlas Core MVP 1 antes de crear el proyecto Laravel.

Este documento no genera SQL ejecutable, no crea migraciones, no crea base de datos, no crea Laravel y no autoriza escribir codigo de aplicacion.

Atlas Core es el nuevo sistema. DA POS queda solo como sistema anterior y referencia funcional. MVP 1 reconstruye funcionalmente DA POS con arquitectura nueva, base MySQL inicial portable a PostgreSQL futuro y hotel basico integrado.

## 2. Decisiones MySQL / PostgreSQL futuro

- MVP 1 usa MySQL por disponibilidad y costo inicial.
- PostgreSQL queda como migracion futura.
- El modelo debe evitar dependencia fuerte de MySQL o PostgreSQL.
- No usar SQL especifico del motor en reglas de negocio centrales.
- No usar JSONB.
- No usar enums nativos cerrados del motor.
- Usar estados como strings controlados o catalogos.
- Usar foreign keys claras.
- Usar decimal para dinero.
- No usar float.
- Usar timestamps.
- Usar soft deletes donde aplique.
- Usar `BIGINT` autoincremental como identificador interno principal.
- Usar `public_id` UUID en tablas criticas expuestas a API, tickets, integraciones o futuras sincronizaciones.
- Los indices y constraints deben ser expresables en MySQL y migrables a PostgreSQL.

Decisiones minimas cerradas antes de Fase 0:

- Estrategia final de IDs: `id` interno `BIGINT` autoincremental y `public_id` UUID externo en tablas criticas.
- Concurrencia minima MVP 1: caja, mesas/ordenes, pagos, hotel e impresion deben protegerse contra duplicidad y solapamientos.
- Matriz minima de roles, permisos y PIN: queda contemplada desde MVP 1 para acciones sensibles.
- Datos iniciales de Onix y numeros exactos de habitaciones: no bloquean Fase 0; se cargaran despues como datos configurables o seeders.
- Stack local: debe validarse antes de avanzar el cascaron Laravel, sin fijar versiones por adelantado.

## 3. Convenciones de nombres

- Tablas en ingles, plural, `snake_case`.
- Columnas en ingles, `snake_case`.
- Modelos Laravel futuros en ingles, singular, `PascalCase`.
- Actions, Services, Policies, APIs y dominios/carpetas futuros en ingles.
- UI visible, menus, botones, tickets, reportes y textos operativos en espanol.
- No mezclar nombres tecnicos en espanol e ingles.

Ejemplos correctos: `orders`, `order_items`, `payments`, `cash_sessions`, `rooms`, `room_types`, `guests`, `reservations`, `stays`, `hospitality_folios`, `room_charges`, `print_jobs`, `local_agents`.

Ejemplos incorrectos: `ordenes`, `pagos`, `habitaciones`, `room_tipos`, `caja_sessions`.

## 4. Regla de idioma técnico

Todo nombre tecnico de base de datos debe estar en ingles. La traduccion al espanol vive en la interfaz y configuracion visible:

| Concepto visible | Nombre tecnico |
|---|---|
| Caja | `cash_sessions`, `cash_movements`, `cash_closures` |
| Habitaciones | `rooms` |
| Tipos de habitacion | `room_types` |
| Cocinas / centros de preparacion | `preparation_centers` |
| Comanda | `kitchen_tickets` |
| Propina | `order_tips` |
| Descuento | `order_discounts`, `order_item_discounts` |
| Corte diario hotelero | `hotel_daily_reports` |

## 5. Tipos de datos recomendados

Estos tipos son recomendaciones fisicas para MySQL, expresadas sin SQL ejecutable.

| Uso | Tipo recomendado | Regla de portabilidad |
|---|---|---|
| Identificador primario interno | `bigint unsigned` conceptual autoincremental | Mantener estrategia portable a PostgreSQL; no depender de funciones especificas |
| Identificador publico | `uuid` conceptual en columna `public_id` | Usar para API, URLs, tickets, integraciones futuras y referencias externas |
| Foreign key | `bigint unsigned` conceptual | Igual tipo que la llave primaria relacionada |
| Dinero | `decimal(19,4)` | Nunca `float`; redondeo en una sola capa |
| Cantidades | `decimal(14,4)` | Permite inventario fraccional futuro |
| Porcentaje | `decimal(8,4)` | IVA, hospedaje, descuentos, propina |
| Estado | `varchar(50)` | String controlado o catalogo |
| Codigo | `varchar(50)` | Unico por empresa/sucursal cuando aplique |
| Nombre | `varchar(150)` | Normalizar busquedas en aplicacion |
| Texto corto | `varchar(255)` | Motivos, referencias, notas breves |
| Texto largo | `text` | Solo para notas o payload no central |
| Fecha | `date` | Fecha operativa o calendario |
| Fecha/hora | `timestamp` / `datetime` conceptual | Definir zona en aplicacion; guardar momento auditable |
| Booleano | `boolean` conceptual | Migrable a PostgreSQL |
| JSON portable | `json` limitado | Solo para snapshots no consultados como regla central; no JSONB |

Campos comunes sugeridos:

- `id`
- `public_id` en tablas criticas.
- `company_id` donde aplique.
- `branch_id` donde aplique.
- `terminal_id` donde aplique.
- `status`
- `created_at`
- `updated_at`
- `deleted_at` donde aplique.
- `created_by` donde aplique.
- `updated_by` donde aplique.
- `deleted_by` donde aplique.
- `authorized_by` en acciones sensibles.

Estrategia final de identificadores:

- `id` se usa como llave primaria interna y para relaciones entre tablas.
- `id` debe ser `BIGINT` autoincremental en MVP 1.
- `public_id` se usa para API, URLs, tickets, integraciones futuras, referencias externas y posibles sincronizaciones.
- No usar UUID como llave primaria en MVP 1, salvo justificacion tecnica posterior.
- Las foreign keys deben apuntar a `id`, no a `public_id`.
- `public_id` debe ser unico en su tabla y no debe reutilizarse.

Tablas criticas sugeridas con `public_id` desde MVP 1:

- `companies`
- `branches`
- `terminals`
- `users`
- `orders`
- `order_items`
- `payments`
- `cash_sessions`
- `rooms`
- `reservations`
- `stays`
- `hospitality_folios`
- `room_charges`
- `print_jobs`
- `local_agents`
- `devices`

Stack local a validar en Fase 0:

- `php -v`
- `composer -V`
- `node -v`
- `npm -v`
- `mysql --version`
- `git --version`

La falta de version exacta no bloquea este diseno fisico. Si bloquea avanzar `src`, crear migraciones, ejecutar migraciones o iniciar codigo sin validacion previa del entorno local.

## 6. Tabla general de entidades MVP 1

Numero aproximado de tablas MVP 1 propuestas: **66**.

| Dominio | Tablas |
|---|---|
| Core | `companies`, `branches`, `terminals`, `users`, `roles`, `permissions`, `role_user`, `permission_role` |
| Audit / history | `audit_logs`, `authorization_logs`, `order_status_history`, `room_status_history` |
| Configuration | `settings`, `pos_settings`, `fiscal_settings`, `print_settings` |
| Physical areas | `physical_areas`, `floors`, `dining_tables`, `preparation_centers` |
| Products | `categories`, `products`, `product_variants`, `modifier_groups`, `modifier_options`, `product_modifier_groups` |
| Restaurant / POS | `orders`, `order_items`, `order_item_modifiers`, `order_discounts`, `order_item_discounts`, `order_tips`, `order_splits`, `order_split_items`, `kitchen_tickets`, `kitchen_ticket_items` |
| Payments | `payment_methods`, `payments`, `payment_references`, `payment_allocations` |
| Cash | `cash_sessions`, `cash_movements`, `cash_closures`, `cash_closure_lines` |
| Hotel / Hospitality | `room_types`, `rooms`, `room_rates`, `guests`, `reservations`, `stays`, `hospitality_folios`, `room_charges`, `hotel_statuses`, `hotel_daily_reports`, `hotel_daily_report_lines` |
| Inventory | `inventory_items`, `stock_movements`, `stock_adjustments` |
| Printing / local agent | `devices`, `printers`, `print_jobs`, `print_job_attempts`, `local_agents` |
| Prepared fiscal | `fiscal_customers`, `internal_invoices`, `internal_invoice_lines` |

## 7. Orden recomendado de migraciones MVP 1

Regla general: toda tabla referenciada por una FK debe existir antes de la tabla que consume esa FK, salvo que el plan de migraciones documente expresamente crear la columna primero y agregar la FK en una migracion posterior.

Orden recomendado:

1. Core: `companies`, `branches`, `terminals`.
2. Users/roles/permissions: `users`, `roles`, `permissions`, `role_user`, `permission_role`.
3. Settings: `settings`, `pos_settings`, `fiscal_settings`, `print_settings`.
4. Areas/floors/tables/preparation centers: `physical_areas`, `floors`, `dining_tables`, `preparation_centers`.
5. Catalog/products/modifiers: `categories`, `products`, `product_variants`, `modifier_groups`, `modifier_options`, `product_modifier_groups`.
6. Hospitality base: `room_types`, `rooms`, `hotel_statuses`, `room_rates`, `guests`.
7. Cash base: `cash_sessions` antes de `orders` si `orders.cash_session_id` tendra FK desde el inicio.
8. Orders/order_items: `orders`, `order_items`, `order_item_modifiers`.
9. Splits/discounts/tips: `order_splits`, `order_split_items`, `order_discounts`, `order_item_discounts`, `order_tips`.
10. Hospitality transactions: `reservations`, `stays`, `hospitality_folios`, `room_charges`.
11. Prepared fiscal: `fiscal_customers`, `internal_invoices`, `internal_invoice_lines`.
12. Payments/payment_methods: `payment_methods`, `payments`, `payment_references`.
13. Payment allocations: `payment_allocations` despues de `payments`, `orders`, `order_items`, `order_splits`, `order_split_items`, `reservations`, `hospitality_folios`, `room_charges` e `internal_invoices` si esas FKs se crean desde el inicio.
14. Cash movements/closures: `cash_movements`, `cash_closures`, `cash_closure_lines`.
15. KDS/kitchen tickets: `kitchen_tickets`, `kitchen_ticket_items`.
16. Printing/local agents: `devices`, `printers`, `local_agents`, `print_jobs`, `print_job_attempts`.
17. Inventory: `inventory_items`, `stock_movements`, `stock_adjustments`.
18. Reports/daily reports: `hotel_daily_reports`, `hotel_daily_report_lines`.
19. Audit/history/authorization logs: `audit_logs`, `authorization_logs`, `order_status_history`, `room_status_history`.

Precisiones obligatorias para FKs desde el inicio:

- `cash_sessions` debe crearse antes de `orders` si `orders.cash_session_id` tendra FK desde el inicio.
- `hospitality_folios` debe existir antes de `payment_allocations` si `payment_allocations.hospitality_folio_id` tendra FK desde el inicio.
- `room_charges` debe existir antes de `payment_allocations` si `payment_allocations.room_charge_id` tendra FK desde el inicio.
- `internal_invoices` debe existir antes de `payment_allocations` si `payment_allocations.internal_invoice_id` tendra FK desde el inicio.

Decision tecnica para `payment_allocations`: la opcion elegida y recomendada es crear `payment_allocations` despues de las tablas destino que referencia, dejando sus FKs activas desde su migracion inicial. Como alternativa permitida, solo si el plan de migraciones lo justifica, se puede crear `payment_allocations` primero sin algunas FKs y agregar esas FKs en una migracion posterior.

## 8. Tablas núcleo

### companies

Tabla: `companies`  
Proposito: Empresa o tenant operativo.  
Dominio: Core.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `legal_name`, `trade_name`, `tax_id`, `status`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`.  
Relaciones: Tiene muchas `branches`, `users`, settings, catalogos y operaciones.  
Indices: unique `public_id`; `status`, `tax_id`, unique conceptual por `tax_id` cuando aplique.  
Reglas: Toda operacion de negocio debe quedar asociada a `company_id` cuando aplique.  
Observaciones: Atlas Core puede iniciar con una empresa activa, sin cerrar la puerta a multiempresa futura.

### branches

Tabla: `branches`  
Proposito: Sucursal operativa.  
Dominio: Core.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `code`, `name`, `timezone`, `currency`, `status`, `created_at`, `updated_at`, `deleted_at`.  
Relaciones: Pertenece a `companies`; tiene `terminals`, areas, mesas, habitaciones, caja, ventas y hotel.  
Indices: unique `public_id`; unique `company_id` + `code`; `company_id`, `status`.  
Reglas: Caja, POS, hotel, inventario e impresion deben guardar `branch_id`.  
Observaciones: MVP 1 opera una sucursal, pero el modelo no debe ser global.

### terminals

Tabla: `terminals`  
Proposito: Terminal fisica o logica de operacion.  
Dominio: Core.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `code`, `name`, `device_identifier`, `status`, `created_at`, `updated_at`, `deleted_at`.  
Relaciones: Pertenece a `branches`; se relaciona con `cash_sessions`, `orders`, `payments`, `print_jobs`.  
Indices: unique `public_id`; unique `branch_id` + `code`; `branch_id`, `status`.  
Reglas: Caja debe estar ligada a sucursal, terminal, turno y cajero.  
Observaciones: No usar sesion de navegador como fuente principal de terminal.

### users

Tabla: `users`  
Proposito: Usuarios del sistema.  
Dominio: Core / Security.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `username`, `first_name`, `middle_name`, `paternal_last_name`, `maternal_last_name`, `display_name`, `email`, `email_verified_at`, `password`, `pin_hash`, `status`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `deleted_at`.  
Relaciones: Tiene roles via `role_user`; crea, actualiza, autoriza y audita operaciones.  
Indices: unique `public_id`; unique `company_id` + `username`; unique nullable `company_id` + `email`; `status`.  
Reglas: `username` + password es el unico login operativo; email es opcional; `display_name` es el nombre visual principal. PIN no sustituye autenticacion; acciones sensibles usan permiso + PIN/autorizador.  
Observaciones: `name` se elimina del baseline limpio. Nunca guardar password ni PIN en texto claro.

### roles

Tabla: `roles`  
Proposito: Roles configurables.  
Dominio: Core / Security.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `code`, `name`, `status`, `created_at`, `updated_at`, `deleted_at`.  
Relaciones: Muchos a muchos con `users` y `permissions`.  
Indices: unique `company_id` + `code`; `status`.  
Reglas: No depender solo del menu; backend debe validar permiso.  
Observaciones: Nombres visibles en espanol pueden vivir en UI/configuracion.

### permissions

Tabla: `permissions`  
Proposito: Permisos tecnicos de acciones.  
Dominio: Core / Security.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `code`, `name`, `domain`, `requires_pin`, `status`, `created_at`, `updated_at`.  
Relaciones: Muchos a muchos con `roles`.  
Indices: unique `code`; `domain`, `status`.  
Reglas: Acciones sensibles usan `requires_pin` y `authorized_by` en la tabla operativa.  
Observaciones: Codigos tecnicos en ingles, etiquetas visibles en espanol.

### role_user

Tabla: `role_user`  
Proposito: Asignacion de roles a usuarios.  
Dominio: Core / Security.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `user_id`, `role_id`, `branch_id`, `created_at`, `created_by`.  
Relaciones: FK a `users`, `roles`, opcional `branches`.  
Indices: unique `user_id` + `role_id` + `branch_id`; `role_id`.  
Reglas: Puede limitar rol por sucursal.  
Observaciones: Tabla pivote con auditoria minima.

### permission_role

Tabla: `permission_role`  
Proposito: Asignacion de permisos a roles.  
Dominio: Core / Security.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `permission_id`, `role_id`, `created_at`, `created_by`.  
Relaciones: FK a `permissions`, `roles`.  
Indices: unique `permission_id` + `role_id`; `role_id`.  
Reglas: Cambios de permisos deben auditarse.  
Observaciones: Permite matriz minima de permisos en MVP 1.

### audit_logs

Tabla: `audit_logs`  
Proposito: Auditoria transversal append-only.  
Dominio: Core / Audit.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `terminal_id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values_snapshot`, `new_values_snapshot`, `reason`, `authorized_by`, `occurred_at`, `created_at`.  
Relaciones: Referencia logica a entidad auditada; FK a company/branch/terminal/user cuando aplique.  
Indices: `company_id` + `occurred_at`, `auditable_type` + `auditable_id`, `user_id`, `action`.  
Reglas: No guardar PIN, CVV, secretos ni datos sensibles innecesarios.  
Observaciones: Puede usar snapshots JSON portables limitados; no JSONB ni reglas basadas en JSON.

### authorization_logs

Tabla: `authorization_logs`  
Proposito: Registro de autorizaciones por permiso/PIN sin guardar el PIN.  
Dominio: Core / Audit.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `terminal_id`, `user_id`, `authorized_by`, `permission_code`, `action`, `entity_type`, `entity_id`, `reason`, `result`, `occurred_at`, `created_at`.  
Relaciones: FK a company/branch/terminal/user/autorizador cuando aplique; referencia logica a entidad autorizada.  
Indices: `company_id` + `occurred_at`, `authorized_by`, `permission_code`, `entity_type` + `entity_id`.  
Reglas: No guardar PIN ni secretos; guardar solo resultado, accion, motivo y autorizador.  
Observaciones: Complementa `audit_logs` para descuentos, cortesias, salidas anticipadas, cierres con diferencia, reimpresiones y anulaciones.

### order_status_history

Tabla: `order_status_history`  
Proposito: Historial auditable de cambios de estado de orden.  
Dominio: Core / Audit / Restaurant.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `order_id`, `previous_status`, `new_status`, `reason`, `changed_by`, `authorized_by`, `changed_at`, `created_at`.  
Relaciones: FK a `orders` y usuarios.  
Indices: `order_id`, `new_status`, `changed_at`, `authorized_by`.  
Reglas: Cambios sensibles de orden pagada, cancelada o reabierta deben quedar aqui y en `audit_logs`.  
Observaciones: Evita perder trazabilidad cuando el estado final no explica el recorrido.

### room_status_history

Tabla: `room_status_history`  
Proposito: Historial auditable de estados operativos y visuales de habitacion.  
Dominio: Core / Audit / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `room_id`, `previous_status`, `new_status`, `previous_hotel_status_id`, `new_hotel_status_id`, `reason`, `changed_by`, `authorized_by`, `changed_at`, `created_at`.  
Relaciones: FK a `rooms`, `hotel_statuses` y usuarios.  
Indices: `room_id`, `new_status`, `new_hotel_status_id`, `changed_at`.  
Reglas: Cambios criticos de habitacion requieren permiso/PIN segun matriz.  
Observaciones: Complementa `audit_logs` para limpieza, mantenimiento, cortesia, no show y salida anticipada.

## 9. Configuración

### settings

Tabla: `settings`  
Proposito: Configuracion general scoped.  
Dominio: Configuration.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `key`, `value`, `value_type`, `status`, `created_at`, `updated_at`, `created_by`, `updated_by`.  
Relaciones: Pertenece a `companies` y opcionalmente `branches`.  
Indices: unique `company_id` + `branch_id` + `key`; `status`.  
Reglas: No usar esta tabla para reemplazar relaciones centrales.  
Observaciones: Evita patrones globales tipo configuracion unica sin scoping.

### pos_settings

Tabla: `pos_settings`  
Proposito: Configuracion operativa POS por sucursal/terminal.  
Dominio: Configuration / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `terminal_id`, `default_price_list`, `allow_split_payment`, `require_pin_for_discounts`, `require_pin_for_cancellations`, `status`, timestamps.  
Relaciones: FK a `branches`, opcional `terminals`.  
Indices: unique `branch_id` + `terminal_id`.  
Reglas: Split, descuentos y cancelaciones deben gobernarse por permisos y reglas explicitas.  
Observaciones: UI visible puede llamarlo "Ajustes POS".

### fiscal_settings

Tabla: `fiscal_settings`  
Proposito: Configuracion fiscal preparada sin PAC real.  
Dominio: Configuration / Prepared fiscal.  
MVP 1 / Futuro: MVP 1 preparado.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `internal_series`, `next_internal_number`, `tax_regime`, `status`, timestamps.  
Relaciones: FK a `companies`, `branches`.  
Indices: unique `branch_id` + `internal_series`.  
Reglas: No timbra CFDI real en MVP 1.  
Observaciones: Solo soporta factura interna/preparada.

### print_settings

Tabla: `print_settings`  
Proposito: Configuracion logica de impresion.  
Dominio: Configuration / Printing.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `terminal_id`, `printer_id`, `document_type`, `copies`, `status`, timestamps.  
Relaciones: FK a `printers`, `branches`, opcional `terminals`.  
Indices: `branch_id` + `document_type`; `printer_id`.  
Reglas: Impresion via cola; nunca directa desde Laravel.  
Observaciones: Documentos: ticket, precuenta, comanda, cierre, reimpresion.

## 10. Áreas físicas

### physical_areas

Tabla: `physical_areas`  
Proposito: Areas fisicas de sucursal.  
Dominio: Physical areas.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `code`, `name`, `area_type`, `status`, timestamps, soft deletes.  
Relaciones: Tiene `floors`, `dining_tables`, `rooms`, `preparation_centers`.  
Indices: unique `branch_id` + `code`; `area_type`.  
Reglas: `area_type` como string controlado.  
Observaciones: UI puede mostrar "Pisos", "Salon", "Hotel", "Cocina".

### floors

Tabla: `floors`  
Proposito: Pisos o zonas de operacion.  
Dominio: Physical areas.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `physical_area_id`, `code`, `name`, `sort_order`, `status`, timestamps, soft deletes.  
Relaciones: FK a `physical_areas`; contiene mesas y habitaciones.  
Indices: unique `branch_id` + `code`; `physical_area_id`.  
Reglas: Orden visual no debe ser regla de negocio critica.  
Observaciones: Sirve para POS touch y hotel.

### dining_tables

Tabla: `dining_tables`  
Proposito: Mesas de restaurante.  
Dominio: Physical areas / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `floor_id`, `code`, `name`, `capacity`, `status`, `current_order_id`, timestamps, soft deletes.  
Relaciones: FK a `floors`; opcional a `orders`.  
Indices: unique `branch_id` + `code`; `floor_id`, `status`.  
Reglas: Una mesa no debe tener dos ordenes activas sin regla aprobada.  
Observaciones: Estados visibles en espanol; tecnico en ingles.

### preparation_centers

Tabla: `preparation_centers`  
Proposito: Cocinas, barras o centros de preparacion.  
Dominio: Physical areas / KDS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `physical_area_id`, `code`, `name`, `center_type`, `status`, timestamps, soft deletes.  
Relaciones: Recibe `kitchen_tickets`; puede relacionarse con `printers`.  
Indices: unique `branch_id` + `code`; `center_type`, `status`.  
Reglas: Concepto tecnico obligatorio: `preparation_centers`.  
Observaciones: En UI puede mostrarse como "Cocinas" o "Centros de preparacion".

## 11. Productos

### categories

Tabla: `categories`  
Proposito: Categorias de productos.  
Dominio: Products.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `parent_id`, `code`, `name`, `sort_order`, `status`, timestamps, soft deletes.  
Relaciones: Tiene `products`; categoria padre opcional.  
Indices: unique `company_id` + `code`; `parent_id`, `status`.  
Reglas: No borrar si tiene productos activos; usar soft delete.  
Observaciones: Nombre visible puede estar en espanol.

### products

Tabla: `products`  
Proposito: Producto vendible.  
Dominio: Products.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `category_id`, `code`, `name`, `description`, `is_active`, `is_inventory_tracked`, `preparation_center_id`, `status`, timestamps, soft deletes.  
Relaciones: FK a `categories`, opcional `preparation_centers`; tiene variantes y modificadores.  
Indices: unique `company_id` + `code`; `category_id`, `preparation_center_id`, `status`.  
Reglas: Ventas guardan snapshot para no cambiar historicos.  
Observaciones: Sin recetas avanzadas en MVP 1.

### product_variants

Tabla: `product_variants`  
Proposito: Variante vendible de producto.  
Dominio: Products.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `product_id`, `sku`, `name`, `price`, `cost`, `barcode`, `is_inventory_tracked`, `status`, timestamps, soft deletes.  
Relaciones: FK a `products`; puede mapear a `inventory_items`.  
Indices: unique `company_id` + `sku`; `product_id`, `status`.  
Reglas: Dinero en decimal; no float.  
Observaciones: POS vende variantes, no solo producto base.

### modifier_groups

Tabla: `modifier_groups`  
Proposito: Grupo de modificadores.  
Dominio: Products / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `code`, `name`, `min_selection`, `max_selection`, `is_required`, `status`, timestamps, soft deletes.  
Relaciones: Tiene `modifier_options`; se asigna a productos.  
Indices: unique `company_id` + `code`; `status`.  
Reglas: Selecciones deben validarse al agregar item.  
Observaciones: UI puede mostrar "Modificadores".

### modifier_options

Tabla: `modifier_options`  
Proposito: Opcion elegible dentro de un grupo.  
Dominio: Products / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `modifier_group_id`, `code`, `name`, `price_delta`, `status`, timestamps, soft deletes.  
Relaciones: FK a `modifier_groups`; se copia como snapshot en `order_item_modifiers`.  
Indices: unique `modifier_group_id` + `code`; `status`.  
Reglas: `price_delta` decimal.  
Observaciones: No usar nombres tecnicos en espanol.

### product_modifier_groups

Tabla: `product_modifier_groups`  
Proposito: Asignacion de grupos de modificadores a productos.  
Dominio: Products / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `product_id`, `modifier_group_id`, `sort_order`, `status`, timestamps.  
Relaciones: FK a `products`, `modifier_groups`.  
Indices: unique `product_id` + `modifier_group_id`.  
Reglas: Solo grupos activos deben mostrarse al vender.  
Observaciones: Permite POS touch con opciones consistentes.

## 12. Restaurante / POS

### orders

Tabla: `orders`  
Proposito: Orden de venta restaurante/POS.  
Dominio: Restaurant / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `terminal_id`, `cash_session_id`, `dining_table_id`, `order_number`, `order_type`, `status`, `subtotal`, `discount_total`, `tip_total`, `tax_total`, `total`, `paid_total`, `balance_due`, `opened_by`, `closed_by`, `opened_at`, `closed_at`, timestamps, soft deletes.  
Relaciones: Tiene items, descuentos, propinas, splits, pagos, tickets de cocina, impresiones.  
Indices: unique `public_id`; unique `branch_id` + `order_number`; `cash_session_id`, `dining_table_id`, `status`, `opened_at`.  
Reglas: No depender de sesion de navegador; totales en decimal; cierre solo con saldo liquidado.  
Observaciones: Soporta venta en mesa y venta rapida.

### order_items

Tabla: `order_items`  
Proposito: Lineas de producto en orden.  
Dominio: Restaurant / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `order_id`, `product_id`, `product_variant_id`, `preparation_center_id`, `name_snapshot`, `quantity`, `unit_price`, `discount_total`, `tax_total`, `line_total`, `paid_quantity`, `status`, `sent_to_kitchen_at`, `cancelled_at`, `cancel_reason`, `created_by`, `authorized_by`, timestamps, soft deletes.  
Relaciones: FK a `orders`, products, variants, `preparation_centers`; tiene modifiers, item discounts, split items.  
Indices: unique `public_id`; `order_id`, `product_variant_id`, `status`, `preparation_center_id`.  
Reglas: Item enviado a cocina no se borra; se cancela con auditoria.  
Observaciones: `paid_quantity` ayuda a controlar items pagados/pendientes.

### order_item_modifiers

Tabla: `order_item_modifiers`  
Proposito: Modificadores elegidos para un item.  
Dominio: Restaurant / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `order_item_id`, `modifier_group_id`, `modifier_option_id`, `name_snapshot`, `price_delta`, `quantity`, `total`, timestamps.  
Relaciones: FK a `order_items`, modifier catalog.  
Indices: `order_item_id`, `modifier_option_id`.  
Reglas: Guardar snapshot para historico.  
Observaciones: Se imprime en comanda/ticket.

### order_discounts

Tabla: `order_discounts`  
Proposito: Descuento global por orden.  
Dominio: Restaurant / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `order_id`, `discount_type`, `discount_scope`, `amount`, `percentage`, `reason`, `authorized_by`, `applied_by`, `status`, `voided_by`, `voided_at`, `void_reason`, timestamps.  
Relaciones: FK a `orders`, usuarios.  
Indices: unique `public_id`; `order_id`, `authorized_by`, `applied_by`, `status`.  
Reglas: Tipo como string: amount/percentage; requiere motivo, PIN/autorizador y auditoria; anulacion requiere usuario, fecha y motivo.  
Observaciones: Visible en ticket, caja, totales y reportes; promociones, campanas y descuentos combinables quedan MVP 2.

### order_item_discounts

Tabla: `order_item_discounts`  
Proposito: Descuento por item, incluido colaborador/asociado.  
Dominio: Restaurant / POS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `order_item_id`, `discount_type`, `amount`, `percentage`, `reason`, `association_reference`, `authorized_by`, `applied_by`, `status`, `voided_by`, `voided_at`, `void_reason`, timestamps.  
Relaciones: FK a `order_items`, usuarios.  
Indices: `order_item_id`, `authorized_by`, `applied_by`, `association_reference`, `status`.  
Reglas: Solo afecta el item seleccionado; motivo y autorizador obligatorios; anulacion requiere auditoria.  
Observaciones: Modela descuento colaborador/asociado por item.

### order_tips

Tabla: `order_tips`  
Proposito: Propina simple.  
Dominio: Restaurant / POS / Payments.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `order_id`, `payment_id`, `amount`, `percentage`, `status`, `voided_by`, `voided_at`, `void_reason`, `created_by`, timestamps.  
Relaciones: FK a `orders`, opcional `payments`.  
Indices: `order_id`, `payment_id`, `status`.  
Reglas: Monto o porcentaje; asociada a orden/pago; sin reparto avanzado en MVP 1; anulacion auditada.  
Observaciones: Debe cuadrar con ticket, caja y reportes.

### order_splits

Tabla: `order_splits`  
Proposito: Liquidacion parcial por seleccion de items.  
Dominio: Restaurant / POS / Payments.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `order_id`, `cash_session_id`, `split_number`, `status`, `items_total`, `discount_total`, `tip_total`, `tax_total`, `amount_due`, `paid_total`, `ticket_print_job_id`, `created_by`, `closed_by`, `voided_by`, `voided_at`, `void_reason`, timestamps.  
Relaciones: FK a `orders`, `cash_sessions`; tiene `order_split_items`, `payment_allocations`, `print_jobs`.  
Indices: unique `order_id` + `split_number`; `cash_session_id`, `status`.  
Reglas: Protege contra doble cobro; no seleccionar item/cantidad ya pagada; una orden con split activo no puede cobrarse completa por error.  
Observaciones: Cubre split payment basico por seleccion de items/productos, cobro parcial, items pagados/pendientes, ticket parcial cuando aplique y auditoria minima; division avanzada por persona, recomposicion y reaperturas avanzadas quedan MVP 2.

### order_split_items

Tabla: `order_split_items`  
Proposito: Items o cantidades incluidas en una liquidacion parcial.  
Dominio: Restaurant / POS / Payments.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `order_split_id`, `order_item_id`, `quantity`, `amount`, `paid_quantity`, `status`, `created_by`, timestamps.  
Relaciones: FK a `order_splits`, `order_items`.  
Indices: `order_split_id`, `order_item_id`, `status`.  
Reglas: La suma de cantidades pagadas no puede superar la cantidad del item; un item pagado por split no puede volver a cobrarse.  
Observaciones: Base del control pagado/pendiente y de la relacion con `payment_allocations`.

### kitchen_tickets

Tabla: `kitchen_tickets`  
Proposito: Comanda/KDS basico.  
Dominio: Restaurant / POS / KDS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `order_id`, `preparation_center_id`, `ticket_number`, `status`, `queued_at`, `started_at`, `ready_at`, `cancelled_at`, timestamps.  
Relaciones: FK a `orders`, `preparation_centers`; tiene `kitchen_ticket_items`; puede generar `print_jobs`.  
Indices: unique `branch_id` + `ticket_number`; `preparation_center_id` + `status`, `order_id`.  
Reglas: KDS es fuente de preparacion aunque falle impresora.  
Observaciones: UI puede mostrar "Comanda".

### kitchen_ticket_items

Tabla: `kitchen_ticket_items`  
Proposito: Items incluidos en comanda/KDS.  
Dominio: Restaurant / POS / KDS.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `kitchen_ticket_id`, `order_item_id`, `quantity`, `status`, `notes`, `cancel_reason`, `authorized_by`, timestamps.  
Relaciones: FK a `kitchen_tickets`, `order_items`.  
Indices: `kitchen_ticket_id`, `order_item_id`, `status`.  
Reglas: Cancelacion de item enviado afecta KDS, impresion, inventario y totales segun reglas minimas.  
Observaciones: Permite auditoria de cocina.

## 13. Pagos

### payment_methods

Tabla: `payment_methods`  
Proposito: Catalogo de metodos de pago.  
Dominio: Payments.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `code`, `name`, `method_type`, `requires_reference`, `requires_cash_session`, `status`, timestamps.  
Relaciones: Usada por `payments`.  
Indices: unique `company_id` + `code`; `method_type`, `status`.  
Reglas: Efectivo, tarjeta manual y otros metodos configurables.  
Observaciones: UI visible en espanol.

### payments

Tabla: `payments`  
Proposito: Pago recibido o intentado.  
Dominio: Payments.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `terminal_id`, `cash_session_id`, `order_id`, `hospitality_folio_id`, `payment_method_id`, `amount`, `tip_amount`, `discount_amount`, `currency`, `status`, `reference`, `authorization_code`, `idempotency_key`, `paid_at`, `received_by`, `authorized_by`, `voided_by`, `voided_at`, `void_reason`, timestamps.  
Relaciones: FK a `cash_sessions`, `payment_methods`, opcional `orders` y `hospitality_folios`; se asigna mediante `payment_allocations`.  
Indices: unique `public_id`; unique conceptual `company_id` + `idempotency_key` cuando exista; `cash_session_id`, `payment_method_id`, `order_id`, `hospitality_folio_id`, `status`, `paid_at`.  
Reglas: Soporta efectivo, tarjeta manual, mixto y pagos parciales; pago mixto se modela como varios `payments` o allocations; anulaciones requieren usuario, fecha y motivo.  
Observaciones: Tarjeta manual usa referencias y autorizacion sin guardar datos sensibles.

### payment_references

Tabla: `payment_references`  
Proposito: Referencias manuales de pago, especialmente tarjeta.  
Dominio: Payments.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `payment_id`, `reference_type`, `reference_value`, `authorization_code`, `external_terminal_name`, `idempotency_key`, `captured_by`, `created_at`.  
Relaciones: FK a `payments`.  
Indices: `payment_id`, `authorization_code`, unique conceptual `payment_id` + `idempotency_key` cuando exista.  
Reglas: No guardar PAN completo, CVV ni secretos bancarios; idempotencia evita duplicar referencias manuales por reintento.  
Observaciones: Banco automatico queda futuro.

### payment_allocations

Tabla: `payment_allocations`  
Proposito: Aplicacion de pagos a orden, split, reserva, folio o cargo.  
Dominio: Payments.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `payment_id`, `order_id`, `order_item_id`, `order_split_id`, `order_split_item_id`, `reservation_id`, `room_charge_id`, `hospitality_folio_id`, `internal_invoice_id`, `amount`, `allocation_type`, `status`, `created_by`, timestamps.  
Relaciones: FK a `payments`, `orders`, `order_items`, `order_splits`, `order_split_items`, `reservations`, `room_charges`, `hospitality_folios` e `internal_invoices` cuando aplique.  
Indices: `payment_id`, `order_id`, `order_item_id`, `order_split_id`, `order_split_item_id`, `room_charge_id`, `hospitality_folio_id`, `internal_invoice_id`, `status`.  
Reglas: Un pago puede cubrir una orden completa, item, split item, cargo de habitacion, folio o factura interna; items pagados por split no pueden volver a cobrarse; la suma de allocations no debe exceder el monto del pago.  
Observaciones: Las constraints complejas de suma, doble cobro y destino unico deben documentarse como validacion transaccional en aplicacion cuando no sean portables entre MySQL y PostgreSQL.

## 14. Caja

### cash_sessions

Tabla: `cash_sessions`  
Proposito: Turno de caja por sucursal, terminal y cajero.  
Dominio: Cash.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `terminal_id`, `cashier_user_id`, `session_number`, `business_date`, `status`, `opening_amount`, `expected_amount`, `counted_amount`, `difference_amount`, `difference_reason`, `opened_by`, `closed_by`, `opened_at`, `closed_at`, `authorized_by`, timestamps.  
Relaciones: FK a `branches`, `terminals`, `users`; tiene pagos, movimientos y cierres.  
Indices: unique `public_id`; `branch_id` + `terminal_id` + `status`, unique `branch_id` + `session_number`.  
Reglas: Solo una caja abierta por `branch_id` + `terminal_id`; esta unicidad debe combinar indice portable, transaccion y validacion de aplicacion; pagos requieren `cash_session_id` cuando metodo lo exige.  
Observaciones: Caja ligada a sucursal, terminal, turno y cajero; cierre valida movimientos, pagos, esperado, contado y diferencia.

### cash_movements

Tabla: `cash_movements`  
Proposito: Ingresos, retiros y ajustes de caja.  
Dominio: Cash.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `terminal_id`, `cash_session_id`, `movement_type`, `origin_type`, `category`, `amount`, `currency`, `reason`, `payment_id`, `order_id`, `created_by`, `authorized_by`, `occurred_at`, timestamps.  
Relaciones: FK a `cash_sessions`, opcional `payments`, `orders`.  
Indices: `cash_session_id`, `movement_type`, `origin_type`, `category`, `occurred_at`.  
Reglas: Append-only; correcciones con movimiento inverso; retiros, ajustes y gastos sensibles requieren motivo y autorizacion si aplica.  
Observaciones: Gastos hoteleros pueden modelarse como `cash_movements` con origen/categoria o como lineas de reporte vinculadas.

### cash_closures

Tabla: `cash_closures`  
Proposito: Cierre de caja.  
Dominio: Cash.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `cash_session_id`, `closed_by`, `authorized_by`, `expected_total`, `counted_total`, `difference_total`, `difference_reason`, `status`, `closed_at`, `reprint_count`, timestamps.  
Relaciones: FK a `cash_sessions`, usuarios; tiene `cash_closure_lines`.  
Indices: unique `cash_session_id`; `status`, `closed_at`.  
Reglas: Diferencias requieren motivo/autorizacion segun politica.  
Observaciones: Reimpresion auditada con `print_jobs` y `audit_logs`.

### cash_closure_lines

Tabla: `cash_closure_lines`  
Proposito: Detalle de cierre por metodo/origen.  
Dominio: Cash.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `cash_closure_id`, `payment_method_id`, `origin_type`, `expected_amount`, `declared_amount`, `difference_amount`, timestamps.  
Relaciones: FK a `cash_closures`, `payment_methods`.  
Indices: `cash_closure_id`, `payment_method_id`, `origin_type`.  
Reglas: Origen como string: restaurant, hotel, room_charge, expense, other.  
Observaciones: Mismo turno de caja; reportes separados por origen.

## 15. Hotel / Hospitality

### room_types

Tabla: `room_types`  
Proposito: Tipos de habitacion.  
Dominio: Hotel / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `code`, `name`, `initial_quantity`, `base_capacity`, `max_capacity`, `status`, timestamps, soft deletes.  
Relaciones: Tiene `rooms`, `room_rates`, `reservations`.  
Indices: unique `company_id` + `code`; `status`.  
Reglas: Tipos iniciales: standard, queen, double, diamond, king_room, suite_room, onix.  
Observaciones: UI puede mostrar EstÃ¡ndar, Queen, Doble, Diamante, Habitacion King, Habitacion Suite, Onix.

### rooms

Tabla: `rooms`  
Proposito: Habitaciones fisicas.  
Dominio: Hotel / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `room_type_id`, `floor_id`, `room_number`, `name`, `status`, `hotel_status_id`, timestamps, soft deletes.  
Relaciones: FK a `room_types`, `floors`, `hotel_statuses`; tiene reservas/estancias.  
Indices: unique `public_id`; unique `branch_id` + `room_number`; `room_type_id`, `status`, `hotel_status_id`.  
Reglas: Una habitacion no debe tener dos estancias activas.  
Observaciones: Numeros exactos quedan como seeding pendiente no bloqueante.

### room_rates

Tabla: `room_rates`  
Proposito: Tarifas base y reglas de ocupacion.  
Dominio: Hotel / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `room_type_id`, `rate_name`, `base_amount`, `included_occupancy`, `max_occupancy`, `extra_person_amount`, `max_extra_persons`, `iva_rate`, `lodging_tax_rate`, `check_in_time`, `check_out_time`, `status`, timestamps.  
Relaciones: FK a `room_types`, `branches`.  
Indices: `room_type_id`, `branch_id`, `status`.  
Reglas: Dinero decimal; Onix permite valores pendientes controlados.  
Observaciones: IVA 16%, hospedaje 2%, check-in 2:00 PM, check-out 12:00 PM como configuracion.

### guests

Tabla: `guests`  
Proposito: Huespedes.  
Dominio: Hotel / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `first_name`, `last_name`, `email`, `phone`, `document_type`, `document_number`, `status`, timestamps, soft deletes.  
Relaciones: Tiene `reservations`, `stays`.  
Indices: `company_id` + `last_name`, `email`, `phone`, `status`.  
Reglas: Datos personales con minimo privilegio.  
Observaciones: Cifrado de documentos puede definirse en Fase 0.

### reservations

Tabla: `reservations`  
Proposito: Reserva hotelera y anticipo.  
Dominio: Hotel / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `reservation_number`, `guest_id`, `room_type_id`, `room_id`, `room_rate_id`, `arrival_date`, `departure_date`, `check_in_at`, `check_out_at`, `adult_count`, `child_count`, `extra_person_count`, `extra_person_amount`, `rate_snapshot`, `tax_snapshot`, `status`, `estimated_total`, `deposit_percentage`, `deposit_required_amount`, `deposit_paid_amount`, `cancellation_deadline_at`, `no_show_at`, `cancellation_policy_snapshot`, `created_by`, `authorized_by`, timestamps, soft deletes.  
Relaciones: FK a `guests`, `room_types`, opcional `rooms`; pagos por `payment_allocations`.  
Indices: unique `public_id`; unique `branch_id` + `reservation_number`; `guest_id`, `room_id`, `room_rate_id`, `arrival_date`, `departure_date`, `status`.  
Reglas: Anticipo configurable, sugerido 50%; no show conserva anticipo si no cancela 48 horas antes bajo politica configurable; cortesia y excepciones requieren PIN/autorizador.  
Observaciones: Evitar solapamientos con validacion transaccional portable; snapshots guardan tarifa, impuestos y politica vigente al reservar.

### stays

Tabla: `stays`  
Proposito: Estancia efectiva/check-in/check-out.  
Dominio: Hotel / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `reservation_id`, `guest_id`, `room_id`, `room_rate_id`, `adult_count`, `child_count`, `extra_person_count`, `extra_person_amount`, `rate_snapshot`, `tax_snapshot`, `check_in_at`, `check_out_at`, `status`, `checked_in_at`, `expected_check_out_at`, `checked_out_at`, `early_departure`, `early_departure_authorized_by`, `authorized_by`, timestamps.  
Relaciones: FK a `reservations`, `guests`, `rooms`; tiene folio.  
Indices: unique `public_id`; `room_id` + `status`, `guest_id`, `reservation_id`, `room_rate_id`, `checked_in_at`.  
Reglas: Una habitacion no debe tener dos estancias activas solapadas; la prevencion de solapamiento debe hacerse con validacion transaccional portable; salida anticipada cobra completo por defecto salvo excepcion autorizada con PIN.  
Observaciones: Check-out valida saldo/cargos pendientes y cambia estado de habitacion segun regla operativa.

### hospitality_folios

Tabla: `hospitality_folios`  
Proposito: Estado de cuenta hotelero.  
Dominio: Hotel / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `stay_id`, `folio_number`, `status`, `room_total`, `charge_total`, `discount_total`, `paid_total`, `balance_due`, timestamps.  
Relaciones: FK a `stays`; tiene `room_charges`; pagos via `payment_allocations`.  
Indices: unique `public_id`; unique `branch_id` + `folio_number`; `stay_id`, `status`.  
Reglas: Check-out requiere saldo liquidado o excepcion autorizada.  
Observaciones: Puede crecer a multiples folios en futuro.

### room_charges

Tabla: `room_charges`  
Proposito: Cargo de restaurante u otro concepto a habitacion/folio.  
Dominio: Hotel / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `order_id`, `stay_id`, `room_id`, `guest_id`, `hospitality_folio_id`, `charge_type`, `description`, `amount`, `status`, `idempotency_key`, `charged_at`, `voided_by`, `voided_at`, `void_reason`, `authorized_by`, `created_by`, timestamps.  
Relaciones: FK a folio, estancia, habitacion, huesped, orden.  
Indices: unique `public_id`; unique conceptual `company_id` + `idempotency_key` cuando exista; `hospitality_folio_id`, `stay_id`, `room_id`, `order_id`, `status`.  
Reglas: No doble cargo restaurante a habitacion por la misma orden; si viene de restaurante debe relacionarse con `orders`; cargo requiere estancia activa; anulacion requiere auditoria.  
Observaciones: Relacion central restaurante-hotel; cargo no es pago inmediato.

### hotel_statuses

Tabla: `hotel_statuses`  
Proposito: Catalogo configurable de estados visuales hoteleros.  
Dominio: Hotel / Hospitality.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `code`, `name`, `color_key`, `meaning`, `sort_order`, `status`, timestamps.  
Relaciones: Usada por `rooms`, reservas/estancias/reportes si aplica.  
Indices: unique `branch_id` + `code`; `color_key`, `status`.  
Reglas: Colores no hardcodeados.  
Observaciones: Verde, verde bajito, blanco, amarillo, morado, rojo claro, turquesa.

### hotel_daily_reports

Tabla: `hotel_daily_reports`  
Proposito: Corte/reporte diario hotelero tipo Excel.  
Dominio: Hotel / Hospitality / Cash.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `cash_session_id`, `business_date`, `prepared_by`, `cash_on_hand`, `total_cash`, `total_card`, `total_expenses`, `total_amount`, `total_sales`, `status`, timestamps.  
Relaciones: FK a `cash_sessions`, `users`; tiene lineas.  
Indices: `branch_id` + `business_date`, `cash_session_id`, `prepared_by`.  
Reglas: Misma caja general; reportes separados por origen.  
Observaciones: No crea caja separada para hotel en MVP 1.

### hotel_daily_report_lines

Tabla: `hotel_daily_report_lines`  
Proposito: Detalle del reporte diario.  
Dominio: Hotel / Hospitality / Cash.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `hotel_daily_report_id`, `origin_type`, `order_id`, `room_charge_id`, `cash_movement_id`, `payment_id`, `room_id`, `guest_id`, `reservation_id`, `stay_id`, `concept`, `payment_method_id`, `price`, `card_amount`, `cash_amount`, `expense_amount`, `total_amount`, `command_number`, `ticket_number`, `created_by`, timestamps.  
Relaciones: FK a reporte, orden, cargo de habitacion, movimiento de caja, pago, metodo de pago, habitacion, huesped, reserva y estancia cuando aplique.  
Indices: `hotel_daily_report_id`, `origin_type`, `payment_method_id`, `order_id`, `room_charge_id`, `cash_movement_id`, `payment_id`, `room_id`, `guest_id`, `stay_id`.  
Reglas: Origen como string controlado: restaurant, hotel, room_charge, expense, other.  
Observaciones: Soporta el corte diario tipo Excel sin perder trazabilidad; fecha/elaboro viven en encabezado y conceptos/importes por linea.

### Reglas reales de hotel MVP 1

Tipos y cantidades iniciales:

| Tipo visible | Codigo tecnico sugerido | Cantidad | Tarifa | Ocupacion |
|---|---|---:|---:|---|
| Estandar | `standard` | 3 | 885.00 | 2 personas maximo |
| Queen | `queen` | 1 | 990.00 | 2 personas maximo |
| Doble | `double` | 5 | 1100.00 | 3 personas maximo; extra 300.00 |
| Diamante | `diamond` | 1 | 1600.00 | 3 personas maximo; extra 300.00; hasta dos extras |
| Habitacion King | `king_room` | 1 | 1600.00 | 2 personas maximo; extra 300.00 |
| Habitacion Suite | `suite_room` | 1 | 2100.00 | 4 personas maximo; extra 300.00; hasta dos adicionales |
| Onix | `onix` | 1 | Pendiente | Pendiente |

Estados visuales como catalogo/configuracion:

| Color visible | Codigo sugerido | Significado |
|---|---|---|
| Verde | `paid_normal` | Pagado precio normal |
| Verde bajito | `paid_discount` | Pagado precio descuento |
| Blanco | `active_stay` | Hospedaje activo hasta que termina su estancia |
| Amarillo | `pending_payment` | Pendiente de pago / anticipo / reserva con porcentaje configurable, sugerido 50% |
| Morado | `no_show_deposit_kept` | Anticipo y no show sin devolucion si no cancela 48 horas antes |
| Rojo claro | `early_departure_charged` | Salida anticipada con cobro |
| Turquesa | `courtesy` | Cortesia con PIN/autorizador |

## 16. Inventario básico

### inventory_items

Tabla: `inventory_items`  
Proposito: Articulo controlado en inventario.  
Dominio: Inventory.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `product_variant_id`, `sku`, `name`, `unit`, `current_quantity`, `status`, timestamps, soft deletes.  
Relaciones: Opcional FK a `product_variants`; tiene movimientos.  
Indices: unique `branch_id` + `sku`; `product_variant_id`, `status`.  
Reglas: Existencias en decimal; no recetas en MVP 1.  
Observaciones: Control basico de variante vendible.

### stock_movements

Tabla: `stock_movements`  
Proposito: Entradas y salidas de inventario.  
Dominio: Inventory.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `inventory_item_id`, `movement_type`, `quantity`, `unit_cost`, `balance_after`, `order_item_id`, `reason`, `created_by`, `authorized_by`, `occurred_at`, timestamps.  
Relaciones: FK a `inventory_items`, opcional `order_items`.  
Indices: `inventory_item_id`, `movement_type`, `occurred_at`, `order_item_id`.  
Reglas: Append-only; cancelacion genera movimiento inverso si aplica; `balance_after` permite auditar existencia posterior al movimiento.  
Observaciones: Sin mermas avanzadas, compras avanzadas ni costeo complejo.

### stock_adjustments

Tabla: `stock_adjustments`  
Proposito: Ajustes manuales basicos de inventario.  
Dominio: Inventory.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `inventory_item_id`, `quantity_delta`, `reason`, `status`, `created_by`, `authorized_by`, timestamps.  
Relaciones: FK a `inventory_items`; puede generar `stock_movements`.  
Indices: `inventory_item_id`, `status`, `created_by`.  
Reglas: Requiere motivo y autorizacion cuando aplique.  
Observaciones: UI puede mostrar "Ajustes".

## 17. Impresión / agente local

### devices

Tabla: `devices`  
Proposito: Dispositivos logicos o fisicos.  
Dominio: Printing / Local agent.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `terminal_id`, `device_type`, `code`, `name`, `status`, `last_seen_at`, timestamps, soft deletes.  
Relaciones: Puede tener impresoras o agente local.  
Indices: unique `public_id`; unique `branch_id` + `code`; `device_type`, `status`.  
Reglas: No acoplar ventas a disponibilidad fisica inmediata.  
Observaciones: Banco/cerraduras/biometrico quedan futuro.

### printers

Tabla: `printers`  
Proposito: Impresoras configurables.  
Dominio: Printing / Local agent.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `device_id`, `code`, `name`, `printer_type`, `status`, timestamps, soft deletes.  
Relaciones: FK a `devices`; recibe `print_jobs`.  
Indices: unique `branch_id` + `code`; `printer_type`, `status`.  
Reglas: Impresora POS fisica se valida en UAT; cocina puede cubrirse con KDS.  
Observaciones: Tipos: pos, kitchen, cash_closure, precheck.

### print_jobs

Tabla: `print_jobs`  
Proposito: Cola de impresion.  
Dominio: Printing / Local agent.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `terminal_id`, `printer_id`, `local_agent_id`, `document_type`, `document_id`, `payload_hash`, `payload_snapshot`, `idempotency_key`, `status`, `attempts_count`, `is_reprint`, `original_print_job_id`, `requested_by`, `queued_at`, `printed_at`, `failed_at`, `last_error`, timestamps.  
Relaciones: FK a `printers`, `local_agents`, `terminals`, usuarios; puede referir orden/cierre/folio por `document_type` + `document_id`.  
Indices: unique `public_id`; unique conceptual `company_id` + `idempotency_key` cuando exista; `printer_id` + `status`, `local_agent_id`, `document_type` + `document_id`, `payload_hash`, `queued_at`.  
Reglas: Impresion siempre por cola; no impresion directa desde Laravel al hardware local; reimpresion auditada; duplicados se evitan por `idempotency_key` y `payload_hash`.  
Observaciones: Documentos: ticket, partial_ticket, precheck, kitchen_ticket, cash_closure; `original_print_job_id` relaciona reimpresiones.

### print_job_attempts

Tabla: `print_job_attempts`  
Proposito: Intentos/reintentos de impresion.  
Dominio: Printing / Local agent.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `print_job_id`, `local_agent_id`, `attempt_number`, `status`, `error_message`, `started_at`, `finished_at`, timestamps.  
Relaciones: FK a `print_jobs`, `local_agents`.  
Indices: `print_job_id`, `local_agent_id`, `status`.  
Reglas: Reintentos no duplican documentos finales.  
Observaciones: Soporte y trazabilidad del agente.

### local_agents

Tabla: `local_agents`  
Proposito: Agente local de hardware.  
Dominio: Printing / Local agent.  
MVP 1 / Futuro: MVP 1.  
Campos sugeridos: `id`, `public_id`, `company_id`, `branch_id`, `terminal_id`, `code`, `name`, `agent_version`, `status`, `last_heartbeat_at`, timestamps, soft deletes.  
Relaciones: FK a `branches`, `terminals`; ejecuta intentos de impresion.  
Indices: unique `public_id`; unique `branch_id` + `code`; `status`, `last_heartbeat_at`.  
Reglas: Hardware local se desacopla de la nube.  
Observaciones: No instalar agente en este documento.

## 18. Facturación preparada

### fiscal_customers

Tabla: `fiscal_customers`  
Proposito: Clientes fiscales preparados.  
Dominio: Prepared fiscal.  
MVP 1 / Futuro: MVP 1 preparado.  
Campos sugeridos: `id`, `company_id`, `tax_id`, `legal_name`, `tax_regime`, `cfdi_use`, `fiscal_zip_code`, `email`, `status`, timestamps, soft deletes.  
Relaciones: Puede relacionarse con `internal_invoices`.  
Indices: `company_id` + `tax_id`, `legal_name`, `status`.  
Reglas: No timbrado PAC real en MVP 1.  
Observaciones: RFC/razon social/regimen/uso CFDI/CP fiscal.

### internal_invoices

Tabla: `internal_invoices`  
Proposito: Documento interno preparado, no CFDI timbrado.  
Dominio: Prepared fiscal.  
MVP 1 / Futuro: MVP 1 preparado.  
Campos sugeridos: `id`, `company_id`, `branch_id`, `fiscal_customer_id`, `order_id`, `hospitality_folio_id`, `internal_series`, `internal_number`, `status`, `subtotal`, `tax_total`, `total`, `issued_at`, `created_by`, timestamps.  
Relaciones: FK a cliente fiscal, orden o folio; pagos relacionados mediante `payment_allocations.internal_invoice_id`.  
Indices: unique `branch_id` + `internal_series` + `internal_number`; `status`, `issued_at`.  
Reglas: Debe mostrarse claramente como no timbrado; relaciona venta/pago/factura interna sin timbrado PAC real.  
Observaciones: PAC real queda MVP 3/Futuro; no se crea pivote `internal_invoice_payments` en MVP 1 salvo que la auditoria posterior lo solicite.

### internal_invoice_lines

Tabla: `internal_invoice_lines`  
Proposito: Lineas de factura interna.  
Dominio: Prepared fiscal.  
MVP 1 / Futuro: MVP 1 preparado.  
Campos sugeridos: `id`, `internal_invoice_id`, `description`, `quantity`, `unit_price`, `discount_amount`, `tax_amount`, `line_total`, `source_type`, `source_id`, timestamps.  
Relaciones: FK a `internal_invoices`; referencia logica a orden/item/cargo.  
Indices: `internal_invoice_id`, `source_type` + `source_id`.  
Reglas: Montos en decimal; snapshots para historico.  
Observaciones: Sin XML, timbrado, cancelacion PAC ni PDF fiscal oficial en MVP 1.

## 19. Estados principales

Estados como strings controlados o catalogos, no enums nativos cerrados.

Decision MVP 1: los estados operativos se manejaran como strings controlados por aplicacion y respaldados por catalogos/configuracion sembrados cuando correspondan. Los seeders minimos deben incluir estados de ordenes, pagos, caja, KDS y hoteleros; `hotel_statuses` debe sembrarse como catalogo configurable con colores.

| Entidad | Estados sugeridos |
|---|---|
| `orders` | `draft`, `open`, `sent_to_kitchen`, `partially_paid`, `paid`, `closed`, `cancelled` |
| `order_items` | `draft`, `sent`, `preparing`, `ready`, `served`, `partially_paid`, `paid`, `cancelled` |
| `dining_tables` | `available`, `occupied`, `reserved`, `blocked`, `cleaning` |
| `payments` | `pending`, `approved`, `rejected`, `voided`, `refunded` |
| `cash_sessions` | `open`, `closing`, `closed`, `cancelled` |
| `rooms` | `available`, `reserved`, `occupied`, `dirty`, `cleaning`, `maintenance`, `blocked` |
| `reservations` | `draft`, `confirmed`, `deposit_pending`, `deposit_paid`, `checked_in`, `cancelled`, `no_show`, `completed` |
| `stays` | `pending_check_in`, `active`, `checkout_pending`, `checked_out`, `cancelled` |
| `kitchen_tickets` | `queued`, `preparing`, `ready`, `cancelled` |
| `print_jobs` | `queued`, `claimed`, `printing`, `printed`, `failed`, `retrying`, `cancelled` |
| `room_charges` | `pending`, `posted`, `settled`, `voided` |
| `internal_invoices` | `draft`, `prepared`, `issued_internal`, `cancelled` |
| `hotel_daily_reports` | `draft`, `prepared`, `closed`, `cancelled` |
| `authorization_logs` | `approved`, `denied`, `expired` |
| `order_status_history` | Usa `previous_status` y `new_status` de `orders` |
| `room_status_history` | Usa `previous_status` y `new_status` de `rooms` y catalogo `hotel_statuses` |

## 20. Relaciones críticas

- `companies` -> `branches` -> `terminals`.
- `cash_sessions` debe pertenecer a `branch_id`, `terminal_id` y `cashier_user_id`.
- `orders` debe guardar `branch_id`, `terminal_id` y, cuando aplique, `cash_session_id`.
- `orders` -> `order_items` -> `order_item_modifiers`.
- `orders` -> `order_discounts`; `order_items` -> `order_item_discounts`.
- `orders` -> `order_tips`.
- `orders` -> `order_splits` -> `order_split_items`.
- `payments` -> `payment_allocations` -> `orders`, `order_items`, `order_splits`, `order_split_items`, `reservations`, `hospitality_folios`, `room_charges` o `internal_invoices`.
- `orders` -> `kitchen_tickets` -> `kitchen_ticket_items`.
- `room_types` -> `rooms` y `room_rates`.
- `guests` -> `reservations` -> `stays` -> `hospitality_folios` -> `room_charges`.
- `room_charges` puede apuntar a `orders` para cargo restaurante a habitacion.
- `hotel_daily_reports` -> `hotel_daily_report_lines` y `cash_sessions`.
- `print_jobs` usa `document_type` + `document_id` para documentos imprimibles, con auditoria.
- `stock_movements` puede referir `order_items` para salidas/cancelaciones.
- `authorization_logs`, `order_status_history` y `room_status_history` complementan `audit_logs` para trazabilidad fuerte.

## 21. Índices recomendados

Indices minimos conceptuales:

- Unicos por `company_id` + `code` en catalogos.
- Unicos por `branch_id` + `code` en recursos fisicos.
- Unico `public_id` en tablas criticas expuestas a API, tickets, integraciones o futuras sincronizaciones.
- `orders`: `branch_id`, `terminal_id`, `cash_session_id`, `status`, `opened_at`.
- `order_items`: `order_id`, `status`, `product_variant_id`.
- `order_splits`: `order_id`, `status`.
- `order_split_items`: `order_item_id`, `order_split_id`, `status`.
- `payments`: `cash_session_id`, `payment_method_id`, `order_id`, `hospitality_folio_id`, `status`, `paid_at`, `idempotency_key`.
- `payment_references`: `payment_id`, `authorization_code`, `idempotency_key`.
- `payment_allocations`: `payment_id`, `order_id`, `order_item_id`, `order_split_id`, `order_split_item_id`, `room_charge_id`, `hospitality_folio_id`, `internal_invoice_id`.
- `cash_sessions`: `branch_id` + `terminal_id` + `status`.
- `cash_movements`: `cash_session_id`, `movement_type`, `origin_type`, `category`, `occurred_at`.
- `rooms`: unique `branch_id` + `room_number`, `room_type_id`, `status`.
- `reservations`: `arrival_date`, `departure_date`, `status`, `room_id`, `room_rate_id`.
- `stays`: `room_id` + `status`, `guest_id`, `reservation_id`, `room_rate_id`.
- `room_charges`: `hospitality_folio_id`, `order_id`, `idempotency_key`, `status`.
- `hotel_daily_report_lines`: `hotel_daily_report_id`, `origin_type`, `order_id`, `room_charge_id`, `cash_movement_id`, `payment_id`, `stay_id`.
- `print_jobs`: `printer_id` + `status`, `local_agent_id`, `document_type` + `document_id`, `payload_hash`, `idempotency_key`, `queued_at`.
- `audit_logs`: `auditable_type` + `auditable_id`, `user_id`, `occurred_at`.
- `authorization_logs`: `authorized_by`, `permission_code`, `entity_type` + `entity_id`, `occurred_at`.
- `order_status_history`: `order_id`, `new_status`, `changed_at`.
- `room_status_history`: `room_id`, `new_status`, `new_hotel_status_id`, `changed_at`.

No usar indices parciales exclusivos de PostgreSQL en MVP 1. Las invariantes que dependan de "solo uno activo" deben validarse con transaccion, bloqueo y constraints portables.

## 22. Constraints importantes

- Foreign keys obligatorias para relaciones centrales.
- No permitir pagos sin `cash_session_id` cuando el metodo requiere caja.
- No permitir cierre de orden con saldo pendiente, salvo excepcion documentada.
- No permitir doble asignacion de cantidad pagada en `order_split_items`.
- No permitir `payment_allocations` que excedan el monto del pago.
- No permitir que un `order_split` aprobado seleccione items ya pagados.
- No permitir doble pago por reintento cuando exista `idempotency_key`.
- No permitir doble cargo restaurante-habitacion por la misma orden y estancia.
- No permitir duplicar trabajos de impresion con la misma llave idempotente o payload equivalente.
- No permitir dos estancias activas para la misma habitacion.
- No permitir cargo a habitacion sin estancia activa.
- No permitir check-out con saldo abierto salvo excepcion autorizada.
- No borrar registros financieros; usar anulacion, reverso o estado.
- No usar `float` en dinero, impuestos, descuentos, propinas o totales.
- No usar enums nativos cerrados.
- No usar JSONB.
- No usar impresion directa desde Laravel; todo debe pasar por `print_jobs`.

Idempotencia operativa:

- `idempotency_key` no es obligatorio globalmente para todos los registros manuales o simples.
- `idempotency_key` si es obligatorio en pagos, cargos e impresion cuando el flujo soporte reintento, doble clic, cola, reconexion o ejecucion offline/local-agent.
- En pagos, la llave evita doble cobro o doble registro ante reintentos de captura.
- En cargos, la llave evita duplicar cargos de habitacion o cargos operativos generados por una misma accion.
- En impresion, la llave junto con `payload_hash` evita trabajos duplicados en cola, reintentos o reconexion del agente local.

Concurrencia minima MVP 1:

Caja:

- Solo puede existir una caja abierta por `branch_id` + `terminal_id`.
- Cada caja pertenece a un usuario/cajero y a un turno operativo.
- El cierre debe validar movimientos, pagos, esperado, declarado y diferencia.

Mesas y ordenes:

- Una mesa no debe tener dos ordenes activas principales al mismo tiempo, salvo regla futura aprobada.
- Una orden pagada no puede modificarse sin autorizacion.
- Una orden con split activo no puede cobrarse completa por error.
- Los items pagados por split no pueden volver a cobrarse.

Pagos:

- Cada pago debe quedar ligado a orden, caja, usuario y metodo de pago cuando aplique.
- Debe evitarse el doble registro de pagos por reintento operativo o tecnico.
- `payment_allocations` debe rastrear que pago cubrio que orden, item, split, split item, folio, cargo o factura interna.
- Las reglas de suma de allocations, bloqueo de doble cobro y destino unico deben ejecutarse transaccionalmente si no pueden expresarse con constraints portables.

Hotel:

- Una habitacion no debe tener dos estancias activas solapadas.
- La prevencion de solapamiento de estancias debe implementarse con transaccion y validacion portable; no depender de exclusion constraints exclusivas de PostgreSQL.
- Un cargo a habitacion requiere estancia activa.
- Check-out debe validar saldo, cargos pendientes y pagos asignados.
- No show, cortesia y salida anticipada deben auditar usuario y autorizacion cuando aplique.

Impresion:

- `print_jobs` debe soportar estados e intentos para evitar duplicados.
- Toda reimpresion debe quedar auditada.

## 23. Campos auditables

Campos recomendados segun criticidad:

- `created_by`
- `updated_by`
- `deleted_by`
- `authorized_by`
- `voided_by`
- `closed_by`
- `opened_by`
- `prepared_by`
- `cancel_reason`
- `void_reason`
- `authorization_reason`

Acciones que deben auditarse:

- Apertura/cierre de caja.
- Movimientos de caja.
- Diferencias de caja.
- Descuentos globales y por item.
- Propina agregada/cambiada.
- Cancelacion de item u orden.
- Split payment parcial y ticket parcial.
- Reimpresiones.
- Pago manual con tarjeta.
- Anticipo de reserva.
- Check-in/check-out.
- Cargo/anulacion a habitacion.
- Cortesia.
- Salida anticipada con excepcion.
- No show.
- Ajustes de inventario.
- Cambios de permisos/PIN.

Matriz minima de roles y PIN para MVP 1:

Roles iniciales:

- SuperAdmin
- Admin
- Gerente
- Cajero
- Mesero
- Recepcion
- Cocina/KDS
- Limpieza
- Mantenimiento
- Auditor/Contador
- Soporte tecnico

Acciones sensibles que requieren permiso y/o PIN:

- Descuento global.
- Descuento colaborador/asociado por item.
- Cancelar item enviado a cocina.
- Cancelar orden.
- Reimprimir ticket, precuenta o corte.
- Retiro de caja.
- Ajuste de caja.
- Cerrar caja con diferencia.
- Abrir cajon manualmente.
- Aplicar cortesia hotel.
- Autorizar salida anticipada con excepcion.
- Anular cargo a habitacion.
- Cambiar estado critico de habitacion.
- Modificar reserva con anticipo.
- Ajustes criticos de POS, caja, impresion o fiscal.

Esta matriz puede ampliarse por modulo, pero estas acciones deben quedar contempladas desde MVP 1.

## 24. Soft deletes

Usar `deleted_at` y `deleted_by` donde aplique:

- `companies`
- `branches`
- `terminals`
- `users`
- `roles`
- `categories`
- `products`
- `product_variants`
- `modifier_groups`
- `modifier_options`
- `physical_areas`
- `floors`
- `dining_tables`
- `preparation_centers`
- `room_types`
- `rooms`
- `guests`
- `devices`
- `printers`
- `local_agents`
- `fiscal_customers`

No usar soft delete como borrado financiero en:

- `orders`
- `order_items` enviados/cobrados
- `payments`
- `payment_allocations`
- `cash_sessions`
- `cash_movements`
- `cash_closures`
- `room_charges`
- `hospitality_folios`
- `internal_invoices`
- `stock_movements`
- `audit_logs`

En registros financieros u operativos criticos usar estados, anulaciones, reversos y auditoria.

## 25. Tablas obligatorias para MVP 1

Obligatorias para operar MVP 1:

- Core: `companies`, `branches`, `terminals`, `users`, `roles`, `permissions`, `role_user`, `permission_role`.
- Audit/history: `audit_logs`, `authorization_logs`, `order_status_history`, `room_status_history`.
- Configuration: `settings`, `pos_settings`, `print_settings`, `fiscal_settings`.
- Areas: `physical_areas`, `floors`, `dining_tables`, `preparation_centers`.
- Products: `categories`, `products`, `product_variants`, `modifier_groups`, `modifier_options`, `product_modifier_groups`.
- POS: `orders`, `order_items`, `order_item_modifiers`, `order_discounts`, `order_item_discounts`, `order_tips`, `order_splits`, `order_split_items`, `kitchen_tickets`, `kitchen_ticket_items`.
- Payments: `payment_methods`, `payments`, `payment_references`, `payment_allocations`.
- Cash: `cash_sessions`, `cash_movements`, `cash_closures`, `cash_closure_lines`.
- Hotel: `room_types`, `rooms`, `room_rates`, `guests`, `reservations`, `stays`, `hospitality_folios`, `room_charges`, `hotel_statuses`, `hotel_daily_reports`, `hotel_daily_report_lines`.
- Inventory: `inventory_items`, `stock_movements`, `stock_adjustments`.
- Printing: `devices`, `printers`, `print_jobs`, `print_job_attempts`, `local_agents`.
- Prepared fiscal: `fiscal_customers`, `internal_invoices`, `internal_invoice_lines`.

## 26. Seeders mínimos MVP 1

Los seeders MVP 1 deben ser datos iniciales configurables, no SQL fijo ni logica hardcodeada. No se crean seeders reales en este documento; solo se identifica el minimo requerido para el futuro plan de migraciones.

Seeders minimos:

- Empresa inicial.
- Sucursal inicial.
- Terminal inicial.
- Roles iniciales.
- Permisos iniciales.
- Usuario administrador inicial.
- Metodos de pago.
- Estados de ordenes.
- Estados de pagos.
- Estados de caja.
- Estados KDS.
- Estados hoteleros.
- `hotel_statuses` con colores configurables.
- Tipos de habitacion conocidos.
- Tarifas base conocidas.
- Configuracion POS inicial.
- Configuracion fiscal inicial.
- Configuracion de impresion inicial.
- Centros de preparacion / cocinas iniciales.
- Onix como tipo configurable pendiente o incompleto no bloqueante.

Precision sobre catalogos de estados:

- Los estados persistidos pueden guardarse como strings portables en las tablas operativas.
- La lista valida de estados debe estar controlada por aplicacion y, cuando aplique, por catalogos/configuracion sembrados en estos seeders minimos.
- Los estados hoteleros visuales se administran mediante `hotel_statuses`, con colores configurables y sin valores hardcodeados en codigo.

## 27. Tablas preparadas para futuro sin pantalla completa

Estas tablas pueden existir en MVP 1 como soporte minimo o preparacion, sin implicar pantalla completa ni integracion externa:

- `fiscal_customers`, `internal_invoices`, `internal_invoice_lines`: preparacion fiscal sin PAC.
- `devices`: base para hardware futuro, sin banco/cerraduras/biometrico real.
- `settings`: configuraciones scoped, sin constructor generico avanzado.
- `stock_adjustments`: ajuste basico, sin compras/mermas/costeo avanzado.
- `hotel_statuses`: catalogo visual configurable.
- `print_job_attempts`: soporte de reintentos.
- `authorization_logs`, `order_status_history`, `room_status_history`: trazabilidad fuerte sin implicar pantallas administrativas completas en MVP 1.

No incluir en MVP 1 sin aprobacion futura:

- PAC real.
- Banco automatico.
- Cerraduras/encoder/biometrico.
- Channel manager.
- Reservas publicas.
- Delivery integrado.
- Offline transaccional.
- Inventario avanzado con recetas, compras, mermas y costeo complejo.
- BI/analytics avanzado.

Datos iniciales hoteleros que no bloquean Fase 0:

- Tarifa de Onix.
- Ocupacion maxima de Onix.
- Amenidades de Onix.
- Numeros exactos de habitaciones.

Estos datos deben cargarse posteriormente como seeders o datos iniciales configurables. No deben quedar hardcodeados en codigo, migraciones, SQL fijo ni logica de negocio.

## Compatibilidad local y producción futura

Atlas Core MVP 1 puede correr localmente, pero el diseno fisico no debe quedar amarrado a una sola PC ni a rutas absolutas del entorno local.

Reglas obligatorias:

- El backend debe poder desplegarse despues en servidor, VPS o cloud sin redisenar la base.
- No guardar rutas absolutas tipo `C:\` en base de datos ni en reglas de negocio.
- La configuracion debe depender de `.env`, tablas scoped y datos iniciales versionables, no de valores globales implicitos.
- Usar `company_id`, `branch_id`, `terminal_id` y `device_id` donde aplique.
- La impresion y hardware local deben operar mediante agente local y cola (`print_jobs`, `print_job_attempts`, `local_agents`), no por llamadas directas desde Laravel al hardware.
- MySQL es inicial para MVP 1; PostgreSQL queda futuro y el modelo debe evitar SQL especifico, JSONB, enums nativos cerrados e indices no portables.
- Migraciones y seeders seran la fuente oficial para reconstruir ambientes cuando el modelo sea aprobado.
- No depender de una sola PC, una caja global, una impresora global ni configuraciones globales tipo `first()`.
- No usar POS settings, print settings, fiscal settings o cash sessions sin alcance de empresa, sucursal y terminal cuando aplique.
- `public_id` permite API, URLs, tickets, integraciones futuras y produccion/cloud sin exponer IDs internos.
- Las reglas de concurrencia que no sean portables como constraint fisico deben quedar implementadas con transacciones, bloqueos compatibles y validacion de aplicacion.

## 28. Riesgos

| Riesgo | Impacto | Mitigacion |
|---|---|---|
| Mezclar nombres tecnicos en espanol e ingles | Inconsistencia y mala mantenibilidad | Convencion estricta en ingles para DB/codigo; UI en espanol |
| Acoplarse a MySQL | Migracion futura costosa | Evitar SQL exclusivo, JSONB, enums nativos e indices no portables |
| Usar float en dinero | Diferencias de caja, impuestos y reportes | Usar `decimal` y reglas de redondeo centralizadas |
| Split mal modelado | Doble cobro o saldos incorrectos | `order_splits`, `order_split_items`, allocations e indices |
| Caja global | Pagos en turno incorrecto | `cash_sessions` con branch/terminal/cashier |
| Impresion directa | Fallas operativas y acoplamiento | `print_jobs`, `print_job_attempts`, `local_agents` |
| Hotel sin folio claro | Cargos y pagos inconsistentes | `stays`, `hospitality_folios`, `room_charges`, allocations |
| Estados hardcodeados de hotel | Dificil ajuste operativo | `hotel_statuses` configurable |
| Onix incompleto | Bloqueo innecesario | Tipo creado con tarifa/ocupacion/amenidades pendientes no bloqueantes |
| Datos exactos de habitaciones pendientes | Carga inicial incompleta | Seeding posterior; estructura tecnica no bloqueada |
| Factura preparada confundida con CFDI | Riesgo fiscal/comercial | Estados y UI deben indicar "no timbrado" |
| Copiar arquitectura DA POS | Repetir deuda tecnica | DA POS solo referencia funcional |

Estado del modelo despues de esta correccion:

- La auditoria tecnica previa concluyo: Modelo fisico requiere ajustes mayores.
- Las correcciones de `public_id`, pagos, idempotencia, split, caja, hotel, corte diario, impresion, inventario, facturacion preparada, compatibilidad local/produccion futura, orden de migraciones, seeders minimos, estados e idempotencia operativa quedan aplicadas en este documento.
- Estado actual: **Modelo fisico con ajuste menor documental aplicado antes de migraciones.**
- Este estado no aprueba el modelo ni autoriza migraciones, SQL, base de datos o codigo.

## Validación previa a migraciones

Antes de crear migraciones Laravel, crear base de datos o avanzar codigo, este modelo fisico debe pasar por una auditoria y aprobacion explicita del usuario.

Checklist obligatorio:

- [ ] Tablas obligatorias MVP 1 revisadas.
- [ ] Campos clave revisados.
- [ ] Relaciones revisadas.
- [ ] Indices revisados.
- [ ] Constraints revisados.
- [ ] Orden de migraciones revisado.
- [x] Seeders iniciales identificados documentalmente.
- [ ] Tablas futuras separadas.
- [ ] Riesgos detectados.
- [ ] Aprobacion del usuario pendiente.

Regla de congelamiento:

- Laravel 12 ya existe como cascaron tecnico en `src`.
- `src` queda congelado hasta aprobar este modelo fisico.
- No se deben crear migraciones todavia.
- No se debe crear la base de datos `atlas_core` todavia.
- No se debe ejecutar `php artisan migrate`.
- No se debe iniciar codigo de modulos, pantallas, POS, caja, hotel, pagos ni KDS.

## 29. Conclusión

El modelo fisico propuesto define una base MySQL inicial para Atlas Core MVP 1, con nomenclatura tecnica en ingles, relaciones explicitas, dinero decimal, estados portables, auditoria, soft deletes donde aplica y compatibilidad futura con PostgreSQL.

El diseno cubre Core, configuracion, areas fisicas, productos, POS/restaurante, pagos, caja, hotel/hospitality, inventario basico, impresion/agente local y facturacion preparada.

Split payment basico, descuentos basicos, descuento colaborador/asociado por item, propina simple, caja por sucursal/terminal/turno/cajero, cargo restaurante a habitacion y hotel real MVP 1 quedan modelados desde la base fisica.

La estrategia final de IDs, las reglas minimas de concurrencia, la matriz minima de roles/PIN, la idempotencia operativa, la trazabilidad fuerte y el tratamiento no bloqueante de Onix/numeros de habitaciones quedan documentados.

Estado final de este documento: **Modelo fisico con ajuste menor documental aplicado antes de migraciones.**

El modelo fisico completo aun requiere aprobacion final antes de migraciones.

Este documento no crea SQL, no crea migraciones y no crea base de datos. Laravel 12 ya existe como cascaron tecnico en `src`, pero queda congelado. El siguiente paso obligatorio es auditar y aprobar este modelo fisico MySQL MVP 1; despues se definira el plan de migraciones, se instalara/configurara MySQL si aplica, se creara la base `atlas_core`, se crearan migraciones basadas en este documento, se ejecutaran migraciones y solo despues iniciara el desarrollo por modulos.

## 30. Auditoría estructural post-reset REVIEW-01

Esta sección registra el diagnóstico posterior al reset limpio y prevalece sobre
las referencias anteriores que describen la base como todavía no construida. La
revisión fue de solo lectura y no autoriza cambios de esquema ni datos.

### 30.1 Empresa, sucursal, terminal y modalidad

La jerarquía `companies` → `branches` → `terminals` existe mediante FKs reales.
Los códigos de sucursal son únicos dentro de la empresa y los de terminal dentro
de la sucursal. El usuario pertenece directamente a una empresa; su alcance de
sucursal se expresa mediante `role_user.branch_id` y `scope_type`/`scope_id`. No
existe una asignación directa permanente usuario-terminal, por lo que la terminal
debe resolverse como contexto operativo validado.

`settings` permite alcance por empresa o sucursal, pero el seed actual contiene
solo catálogos de estados. No existe todavía `platform.mode` ni feature flags de
módulos. Antes del shell/sidebar debe existir modalidad efectiva por sucursal,
con valores `hotel_restaurant`, `hotel_only` o `restaurant_only`, herencia desde
empresa y rechazo seguro de valores ausentes o inválidos.

Para Hotel Diamante y Hotel Zafiro se recomienda una empresa operadora con varias
sucursales cuando compartan la misma entidad legal/RFC. Si son entidades legales
o fiscales distintas, deben ser `companies` separadas. CECO no sustituye esta
separación legal.

### 30.2 CECO / centros de costo

No existe `ceco`, `cost_center_code` ni equivalente contable. `branches.code`,
`terminals.code` y los `code` de áreas son identificadores operativos y no deben
reutilizarse como CECO porque su semántica y ciclo de vida son distintos.

La estructura recomendada es una entidad `cost_centers` con `company_id`,
`branch_id` nullable, `parent_id` nullable, `code` único por empresa, `name`,
`type` y `status`. Cada sucursal debe tener un CECO predeterminado. Una terminal
hereda ese CECO y solo conserva un override nullable cuando esté dedicada a una
línea distinta. `physical_areas` o espacios de evento pueden tener override para
separar hotel, restaurante y eventos dentro de la misma sucursal.

Pagos, movimientos/cierres de caja, cargos de habitación, facturas internas y
operaciones de eventos deben conservar `cost_center_id` y un snapshot del código
al contabilizarse. Esto permite reportes históricos aunque el catálogo cambie. La
decisión debe cerrarse antes de considerar definitivo el baseline financiero.

### 30.3 Eventos y reservaciones

La tabla `reservations` actual es exclusivamente hotelera: exige huésped y tipo
de habitación, utiliza llegada/salida y se relaciona con habitaciones y tarifas.
No existen tablas de eventos, salones o reservaciones de eventos; tampoco existe
un destino de pago o folio para eventos, porque `hospitality_folios` exige una
estancia.

No debe sobrecargarse `reservations` con eventos. Si eventos forman parte del
alcance cercano, se recomienda modelar `event_spaces` relacionados con
`physical_areas`, `event_reservations`, agenda inicio/fin, capacidad, responsable,
cancelación/autorización, CECO, anticipos, cargos/folio y enlace a pagos y
auditoría. Esta decisión debe resolverse antes de cerrar el baseline si eventos
son requisito de MVP1; de otro modo debe quedar explícitamente versionada para una
fase posterior.

### 30.4 Límites operativos y autorizaciones

La base contiene actores, fechas de autorización, `permissions.requires_pin` y
los flags POS para descuentos y cancelaciones. No existen settings numéricos para
mínimos, máximos o tolerancias de caja, POS, pagos, hotel o eventos.

Los valores predeterminados deben vivir en `settings` a nivel empresa, con
override por sucursal. Solo los límites realmente dependientes del dispositivo o
efectivo físico deben permitir override por terminal. Para MVP1 son obligatorios:
mínimo/máximo de apertura, retiro y ajuste sin autorización, diferencia máxima de
cierre, efectivo máximo, descuento máximo sin autorización, cancelación/reversa y
reimpresión sensible, anticipo hotelero y salida anticipada. Los límites de
eventos se vuelven obligatorios cuando ese dominio entre al alcance.

`audit_logs` y `authorization_logs` ya incluyen empresa, sucursal, terminal,
actor, autorizador, entidad, before/after y `occurred_at` obligatorio.
`authorization_logs` incluye resultado. Para cerrar el contrato de autorización
faltan `method`/`source`, `failure_reason` y `correlation_id`; IP y user agent deben
evaluarse para accesos web sin convertirlos en sustitutos del contexto operativo.

El rol `manager` existe y tiene permisos sensibles asignados; no existe un rol
`supervisor` separado. Antes de construir el flujo de autorizaciones debe decidirse
si Supervisor será un rol propio o un nombre operativo del Gerente, evitando
comprobar nombres de rol directamente en la UI o en reglas de negocio.

### 30.5 Criterio para "No aplica"

La base debe usar `NULL` cuando un dato realmente no aplica o todavía no existe.
Blade, reportes y tickets pueden presentarlo como "No aplica". Esa leyenda no se
persiste indiscriminadamente, no reemplaza FKs ausentes y nunca se usa como valor
ficticio en campos financieros o relaciones obligatorias.
