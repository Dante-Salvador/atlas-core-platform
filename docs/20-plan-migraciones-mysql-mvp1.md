# 20. Plan tecnico de migraciones MySQL MVP 1

> **Preparacion de reconstruccion limpia (2026-07-12).** Se corrigen las
> migraciones originales, no se agrega una migracion correctiva. El baseline
> incluye login por `username`, email opcional, identidad desglosada, actores
> operativos, fechas de autorizacion, snapshots financieros acotados y reversas
> compensatorias. Ejecutar `migrate:fresh` o `db:seed` permanece pendiente de
> autorizacion expresa en una fase posterior.

### Ajustes incluidos antes de reconstruir

| Area | Ajustes del baseline original |
|---|---|
| Usuarios | `username` por empresa, identidad desglosada, `display_name`, email nullable y sin `name` generico |
| POS/KDS | Mesero, cancelador de orden, usuario de envio/cancelacion de item y solicitante de comanda |
| Pagos/caja | Fechas de autorizacion, referencias de reversa y snapshots financieros |
| Hotel | Cancelacion de reserva, actores de check-in/check-out y fechas de autorizacion |
| Inventario | Movimientos compensatorios, referencia al original y ciclo temporal del ajuste |
| Auditoria | Entidad uniforme, before/after y `occurred_at` obligatorio |

No se crea `stock_counts` porque no pertenece al MVP1 aprobado. Ningun cambio de
este plan se aplica a MySQL hasta recibir autorizacion explicita para reconstruir.

### Comando de reconstruccion local

`php artisan atlas:db:rebuild --force` es la unica ruta automatizada aprobada
para crear la base local faltante y reconstruir sus tablas. La creacion de la
base no vive en una migracion porque Laravel necesita seleccionar la base antes
de ejecutar el historial. El comando fija literalmente `atlas_core`, exige
entorno local y MySQL, crea la base sin eliminarla y ejecuta una sola llamada a
`migrate:fresh --seed`.

Sin `--force` el comando termina antes de abrir una conexion o modificar MySQL.
La contraseña inicial debe existir en `MVP1_ADMIN_PASSWORD`; su valor, el PIN y
los hashes nunca se muestran.

## 1. Objetivo

Definir el plan tecnico documental para crear posteriormente las migraciones MySQL de Atlas Core MVP 1, a partir del modelo fisico corregido en `18-modelo-fisico-mysql-mvp1.md`.

Este documento no crea migraciones reales, no crea seeders reales, no contiene SQL ejecutable, no modifica `src` y no modifica base de datos.

## 2. Fuentes documentales

- `00-indice-general.md`
- `17-aprobacion-mvp1-y-matriz.md`
- `18-modelo-fisico-mysql-mvp1.md`

## 3. Criterios obligatorios

- MySQL es el motor inicial de MVP 1.
- PostgreSQL queda previsto como migracion futura, por lo que el diseno debe mantenerse portable.
- Las tablas referenciadas por FK deben existir antes de las tablas que consumen esas FKs.
- `cash_sessions` debe crearse antes de `orders` si `orders.cash_session_id` tendra FK desde el inicio.
- `hospitality_folios`, `room_charges` e `internal_invoices` deben existir antes de `payment_allocations` si sus FKs se aplicaran desde el inicio.
- `payment_allocations` debe crearse despues de todas sus tablas destino.
- No usar JSONB, enums nativos cerrados, indices parciales exclusivos de PostgreSQL ni SQL especifico de PostgreSQL.
- No usar SQL ejecutable en este documento.

## 4. Orden exacto recomendado de migraciones

La opcion recomendada es crear las FKs desde el inicio y ordenar las migraciones para que cada tabla destino exista antes de su tabla consumidora.

### Core

1. `companies`
2. `branches`
3. `terminals`
4. `users`
5. `roles`
6. `permissions`
7. `role_user`
8. `permission_role`

### Configuracion base

9. `settings`
10. `pos_settings`
11. `fiscal_settings`

`print_settings` se crea mas adelante porque referencia `printers`.

### Areas fisicas

12. `physical_areas`
13. `floors`
14. `dining_tables`
15. `preparation_centers`

### Catalogos y productos

16. `categories`
17. `products`
18. `product_variants`
19. `modifier_groups`
20. `modifier_options`
21. `product_modifier_groups`

### Hotel base

22. `hotel_statuses`
23. `room_types`
24. `rooms`
25. `room_rates`
26. `guests`
27. `reservations`
28. `stays`
29. `hospitality_folios`

### Caja base antes de ordenes

30. `cash_sessions`

Esta posicion permite que `orders.cash_session_id` tenga FK desde el inicio.

### POS y restaurante

31. `orders`
32. `order_items`
33. `order_item_modifiers`
34. `order_discounts`
35. `order_item_discounts`
36. `order_tips`
37. `order_splits`
38. `order_split_items`

### Cargos hoteleros

39. `room_charges`

`room_charges` queda despues de `hospitality_folios` y despues de `orders`, porque puede registrar cargo restaurante a habitacion con FK directa a la orden.

### Fiscal preparado antes de allocations

40. `fiscal_customers`
41. `internal_invoices`
42. `internal_invoice_lines`

### Pagos

43. `payment_methods`
44. `payments`
45. `payment_references`
46. `payment_allocations`

`payment_allocations` queda despues de `payments`, `orders`, `order_items`, `order_splits`, `order_split_items`, `reservations`, `hospitality_folios`, `room_charges` e `internal_invoices`.

### Caja movimientos y cierres

47. `cash_movements`
48. `cash_closures`
49. `cash_closure_lines`

### KDS

50. `kitchen_tickets`
51. `kitchen_ticket_items`

### Inventario minimo

52. `inventory_items`
53. `stock_movements`
54. `stock_adjustments`

### Impresion y agente local

55. `devices`
56. `local_agents`
57. `printers`
58. `print_settings`
59. `print_jobs`
60. `print_job_attempts`

### Reportes hoteleros

61. `hotel_daily_reports`
62. `hotel_daily_report_lines`

### Auditoria e historiales

63. `audit_logs`
64. `authorization_logs`
65. `order_status_history`
66. `room_status_history`

## 5. Lista tentativa de nombres de migraciones

Usar la fecha real al momento de crear los archivos. Los nombres siguientes son tentativos y no representan archivos creados.

| Orden | Nombre tentativo |
|---:|---|
| 001 | `2026_XX_XX_000001_create_companies_table` |
| 002 | `2026_XX_XX_000002_create_branches_table` |
| 003 | `2026_XX_XX_000003_create_terminals_table` |
| 004 | `2026_XX_XX_000004_create_users_table` |
| 005 | `2026_XX_XX_000005_create_roles_table` |
| 006 | `2026_XX_XX_000006_create_permissions_table` |
| 007 | `2026_XX_XX_000007_create_role_user_table` |
| 008 | `2026_XX_XX_000008_create_permission_role_table` |
| 009 | `2026_XX_XX_000009_create_settings_table` |
| 010 | `2026_XX_XX_000010_create_pos_settings_table` |
| 011 | `2026_XX_XX_000011_create_fiscal_settings_table` |
| 012 | `2026_XX_XX_000012_create_physical_areas_table` |
| 013 | `2026_XX_XX_000013_create_floors_table` |
| 014 | `2026_XX_XX_000014_create_dining_tables_table` |
| 015 | `2026_XX_XX_000015_create_preparation_centers_table` |
| 016 | `2026_XX_XX_000016_create_categories_table` |
| 017 | `2026_XX_XX_000017_create_products_table` |
| 018 | `2026_XX_XX_000018_create_product_variants_table` |
| 019 | `2026_XX_XX_000019_create_modifier_groups_table` |
| 020 | `2026_XX_XX_000020_create_modifier_options_table` |
| 021 | `2026_XX_XX_000021_create_product_modifier_groups_table` |
| 022 | `2026_XX_XX_000022_create_hotel_statuses_table` |
| 023 | `2026_XX_XX_000023_create_room_types_table` |
| 024 | `2026_XX_XX_000024_create_rooms_table` |
| 025 | `2026_XX_XX_000025_create_room_rates_table` |
| 026 | `2026_XX_XX_000026_create_guests_table` |
| 027 | `2026_XX_XX_000027_create_reservations_table` |
| 028 | `2026_XX_XX_000028_create_stays_table` |
| 029 | `2026_XX_XX_000029_create_hospitality_folios_table` |
| 030 | `2026_XX_XX_000030_create_cash_sessions_table` |
| 031 | `2026_XX_XX_000031_create_orders_table` |
| 032 | `2026_XX_XX_000032_create_order_items_table` |
| 033 | `2026_XX_XX_000033_create_order_item_modifiers_table` |
| 034 | `2026_XX_XX_000034_create_order_discounts_table` |
| 035 | `2026_XX_XX_000035_create_order_item_discounts_table` |
| 036 | `2026_XX_XX_000036_create_order_tips_table` |
| 037 | `2026_XX_XX_000037_create_order_splits_table` |
| 038 | `2026_XX_XX_000038_create_order_split_items_table` |
| 039 | `2026_XX_XX_000039_create_room_charges_table` |
| 040 | `2026_XX_XX_000040_create_fiscal_customers_table` |
| 041 | `2026_XX_XX_000041_create_internal_invoices_table` |
| 042 | `2026_XX_XX_000042_create_internal_invoice_lines_table` |
| 043 | `2026_XX_XX_000043_create_payment_methods_table` |
| 044 | `2026_XX_XX_000044_create_payments_table` |
| 045 | `2026_XX_XX_000045_create_payment_references_table` |
| 046 | `2026_XX_XX_000046_create_payment_allocations_table` |
| 047 | `2026_XX_XX_000047_create_cash_movements_table` |
| 048 | `2026_XX_XX_000048_create_cash_closures_table` |
| 049 | `2026_XX_XX_000049_create_cash_closure_lines_table` |
| 050 | `2026_XX_XX_000050_create_kitchen_tickets_table` |
| 051 | `2026_XX_XX_000051_create_kitchen_ticket_items_table` |
| 052 | `2026_XX_XX_000052_create_inventory_items_table` |
| 053 | `2026_XX_XX_000053_create_stock_movements_table` |
| 054 | `2026_XX_XX_000054_create_stock_adjustments_table` |
| 055 | `2026_XX_XX_000055_create_devices_table` |
| 056 | `2026_XX_XX_000056_create_local_agents_table` |
| 057 | `2026_XX_XX_000057_create_printers_table` |
| 058 | `2026_XX_XX_000058_create_print_settings_table` |
| 059 | `2026_XX_XX_000059_create_print_jobs_table` |
| 060 | `2026_XX_XX_000060_create_print_job_attempts_table` |
| 061 | `2026_XX_XX_000061_create_hotel_daily_reports_table` |
| 062 | `2026_XX_XX_000062_create_hotel_daily_report_lines_table` |
| 063 | `2026_XX_XX_000063_create_audit_logs_table` |
| 064 | `2026_XX_XX_000064_create_authorization_logs_table` |
| 065 | `2026_XX_XX_000065_create_order_status_history_table` |
| 066 | `2026_XX_XX_000066_create_room_status_history_table` |

## 6. Dependencias por tabla

| Tabla | Debe existir antes | FKs principales | Puede crearse sola | Requiere seeders antes de operar |
|---|---|---|---|---|
| `companies` | Ninguna | Ninguna obligatoria | Si | Si, empresa inicial |
| `branches` | `companies` | `company_id` | No | Si, sucursal inicial |
| `terminals` | `companies`, `branches` | `company_id`, `branch_id` | No | Si, terminal inicial |
| `users` | `companies` | `company_id` cuando aplique | No | Si, admin inicial |
| `roles` | `companies` cuando aplique | `company_id` cuando aplique | Parcial | Si, roles iniciales |
| `permissions` | Ninguna o `companies` segun scoping | `company_id` cuando aplique | Parcial | Si, permisos iniciales |
| `role_user` | `users`, `roles`, `branches` opcional | `user_id`, `role_id`, `branch_id` | No | Si, usuario/roles |
| `permission_role` | `permissions`, `roles` | `permission_id`, `role_id` | No | Si, roles/permisos |
| `settings` | `companies`, `branches` opcional | `company_id`, `branch_id` | No | Si, configuracion base |
| `pos_settings` | `branches`, `terminals` opcional | `branch_id`, `terminal_id` | No | Si, configuracion POS |
| `fiscal_settings` | `companies`, `branches` | `company_id`, `branch_id` | No | Si, configuracion fiscal |
| `physical_areas` | `branches` | `branch_id` | No | No obligatorio |
| `floors` | `physical_areas` | `physical_area_id` | No | No obligatorio |
| `dining_tables` | `floors` | `floor_id`, orden activa opcional por regla | No | No obligatorio |
| `preparation_centers` | `branches`, `physical_areas` opcional | `branch_id`, `physical_area_id` | No | Si, cocinas iniciales |
| `categories` | `companies`, categoria padre opcional | `company_id`, `parent_id` opcional | No | No obligatorio |
| `products` | `categories`, `preparation_centers` opcional | `category_id`, `preparation_center_id` | No | No obligatorio |
| `product_variants` | `products` | `product_id` | No | No obligatorio |
| `modifier_groups` | `companies` | `company_id` | No | No obligatorio |
| `modifier_options` | `modifier_groups` | `modifier_group_id` | No | No obligatorio |
| `product_modifier_groups` | `products`, `modifier_groups` | `product_id`, `modifier_group_id` | No | No obligatorio |
| `hotel_statuses` | `companies`, `branches` cuando aplique | `company_id`, `branch_id` opcional | No | Si, colores configurables |
| `room_types` | `companies`, `branches` cuando aplique | `company_id`, `branch_id` opcional | No | Si, tipos de habitacion |
| `rooms` | `room_types`, `floors`, `hotel_statuses` | `room_type_id`, `floor_id`, `hotel_status_id` | No | Si, estados hoteleros |
| `room_rates` | `room_types`, `branches` | `room_type_id`, `branch_id` | No | Si, tarifas base |
| `guests` | `companies`, `branches` cuando aplique | `company_id`, `branch_id` opcional | Parcial | No obligatorio |
| `reservations` | `guests`, `room_types`, `rooms` opcional | `guest_id`, `room_type_id`, `room_id` | No | Si, estados hoteleros |
| `stays` | `reservations`, `guests`, `rooms` | `reservation_id`, `guest_id`, `room_id` | No | Si, estados hoteleros |
| `hospitality_folios` | `stays` | `stay_id` | No | No obligatorio |
| `room_charges` | `hospitality_folios`, `stays`, `rooms`, `guests`, `orders` opcional | `hospitality_folio_id`, `stay_id`, `room_id`, `guest_id`, `order_id` | No | Si, estados de cargos/hotel |
| `cash_sessions` | `branches`, `terminals`, `users` | `branch_id`, `terminal_id`, `cashier_user_id` | No | Si, estados de caja |
| `orders` | `branches`, `terminals`, `users`, `cash_sessions` si FK inicial | `branch_id`, `terminal_id`, `cash_session_id`, usuarios | No | Si, estados de ordenes |
| `order_items` | `orders`, `products`, `product_variants`, `preparation_centers` | `order_id`, `product_id`, `product_variant_id`, `preparation_center_id` | No | Si, estados de orden/items |
| `order_item_modifiers` | `order_items`, `modifier_groups`, `modifier_options` | `order_item_id`, `modifier_group_id`, `modifier_option_id` | No | No obligatorio |
| `order_discounts` | `orders`, `users` | `order_id`, usuarios | No | No obligatorio |
| `order_item_discounts` | `order_items`, `users` | `order_item_id`, usuarios | No | No obligatorio |
| `order_tips` | `orders`, `payments` opcional | `order_id`, `payment_id` opcional | No | No obligatorio |
| `order_splits` | `orders`, `cash_sessions` | `order_id`, `cash_session_id` | No | Si, estados de ordenes/pagos |
| `order_split_items` | `order_splits`, `order_items` | `order_split_id`, `order_item_id` | No | No obligatorio |
| `fiscal_customers` | `companies`, `branches` cuando aplique | `company_id`, `branch_id` opcional | Parcial | Si, configuracion fiscal |
| `internal_invoices` | `fiscal_customers`, `orders` opcional, `hospitality_folios` opcional | `fiscal_customer_id`, `order_id`, `hospitality_folio_id` | No | Si, estados fiscales internos |
| `internal_invoice_lines` | `internal_invoices` | `internal_invoice_id` | No | No obligatorio |
| `payment_methods` | `companies`, `branches` cuando aplique | `company_id`, `branch_id` opcional | Parcial | Si, metodos de pago |
| `payments` | `cash_sessions`, `payment_methods`, `orders` opcional, `hospitality_folios` opcional | `cash_session_id`, `payment_method_id`, `order_id`, `hospitality_folio_id` | No | Si, metodos y estados de pagos |
| `payment_references` | `payments` | `payment_id` | No | No obligatorio |
| `payment_allocations` | `payments`, `orders`, `order_items`, `order_splits`, `order_split_items`, `reservations`, `hospitality_folios`, `room_charges`, `internal_invoices` | FKs a todos los destinos aplicables | No | Si, estados de pagos/ordenes/hotel |
| `cash_movements` | `cash_sessions`, `payments` opcional, `orders` opcional | `cash_session_id`, `payment_id`, `order_id` | No | Si, estados de caja |
| `cash_closures` | `cash_sessions`, `users` | `cash_session_id`, usuarios | No | Si, estados de caja |
| `cash_closure_lines` | `cash_closures`, `payment_methods` | `cash_closure_id`, `payment_method_id` | No | Si, metodos de pago |
| `kitchen_tickets` | `orders`, `preparation_centers` | `order_id`, `preparation_center_id` | No | Si, estados KDS |
| `kitchen_ticket_items` | `kitchen_tickets`, `order_items` | `kitchen_ticket_id`, `order_item_id` | No | Si, estados KDS |
| `inventory_items` | `product_variants` opcional | `product_variant_id` opcional | Parcial | No obligatorio |
| `stock_movements` | `inventory_items`, `order_items` opcional | `inventory_item_id`, `order_item_id` opcional | No | No obligatorio |
| `stock_adjustments` | `inventory_items` | `inventory_item_id` | No | No obligatorio |
| `devices` | `branches`, `terminals` opcional | `branch_id`, `terminal_id` opcional | Parcial | No obligatorio |
| `local_agents` | `branches`, `terminals` | `branch_id`, `terminal_id` | No | No obligatorio |
| `printers` | `devices` opcional, `branches` | `device_id`, `branch_id` | No | Si, configuracion de impresion |
| `print_settings` | `printers`, `branches`, `terminals` opcional | `printer_id`, `branch_id`, `terminal_id` | No | Si, configuracion de impresion |
| `print_jobs` | `printers`, `local_agents`, `terminals`, `users` | `printer_id`, `local_agent_id`, `terminal_id`, usuarios | No | Si, estados de impresion |
| `print_job_attempts` | `print_jobs`, `local_agents` | `print_job_id`, `local_agent_id` | No | Si, estados de impresion |
| `hotel_daily_reports` | `cash_sessions`, `users` | `cash_session_id`, usuarios | No | Si, estados hoteleros/caja |
| `hotel_daily_report_lines` | `hotel_daily_reports`, `orders`, `room_charges`, `cash_movements`, `payments`, `payment_methods`, `rooms`, `guests`, `reservations`, `stays` | FKs al reporte y documentos operativos cuando aplique | No | Si, estados hoteleros/pagos |
| `audit_logs` | `companies`, `branches`, `terminals`, `users` cuando aplique | FKs operativas y referencia logica a entidad auditada | No | No obligatorio |
| `authorization_logs` | `companies`, `branches`, `terminals`, `users` | FKs a usuarios/autorizadores cuando aplique | No | No obligatorio |
| `order_status_history` | `orders`, `users` | `order_id`, usuarios | No | Si, estados de ordenes |
| `room_status_history` | `rooms`, `hotel_statuses`, `users` | `room_id`, `hotel_status_id`, usuarios | No | Si, estados hoteleros |

## 7. Seeders mínimos MVP 1

No se crean seeders reales en este documento. El orden recomendado para seeders futuros es:

1. Empresa inicial.
2. Sucursal inicial.
3. Terminal inicial.
4. Roles iniciales.
5. Permisos iniciales.
6. Relacion roles/permisos.
7. Usuario administrador inicial.
8. Relacion usuario administrador/rol.
9. Metodos de pago.
10. Estados de ordenes.
11. Estados de pagos.
12. Estados de caja.
13. Estados KDS.
14. Estados hoteleros.
15. Estados de impresion.
16. `hotel_statuses` con colores configurables.
17. Tipos de habitacion conocidos.
18. Tarifas base conocidas.
19. Configuracion POS inicial.
20. Configuracion fiscal inicial.
21. Configuracion de impresion inicial.
22. Cocinas / centros de preparacion iniciales.
23. Onix como tipo configurable pendiente o incompleto no bloqueante.

Los estados pueden persistirse como strings portables en las tablas operativas, pero la lista valida debe quedar controlada por aplicacion y respaldada por catalogos/configuracion sembrados cuando aplique.

Resultado de validacion documental: los seeders minimos listados son suficientes para iniciar operacion local MVP 1, siempre que se creen antes de operar los modulos que dependen de ellos. Onix queda como tipo configurable no bloqueante y puede completarse despues sin cambiar el modelo.

## 8. Decisiones tecnicas antes de migrar

- `idempotency_key` no sera obligatorio globalmente para todos los registros.
- `idempotency_key` si sera obligatorio en pagos, cargos e impresion cuando el flujo tenga reintento, doble clic, cola, reconexion o ejecucion offline/local-agent.
- Los estados seran strings controlados por aplicacion y respaldados por catalogos/configuracion cuando aplique.
- `hotel_statuses` debe manejar colores configurables y no valores hardcodeados.
- La unicidad de caja abierta por `branch_id` + `terminal_id` debe validarse transaccionalmente en aplicacion, con bloqueos y constraints portables; no depender solo de un indice parcial no portable.
- No usar JSONB.
- No usar enums nativos cerrados.
- No usar SQL especifico de PostgreSQL.
- No usar indices parciales exclusivos de PostgreSQL.
- No usar `float` para dinero, impuestos, descuentos, propinas o totales.
- No borrar registros financieros; usar estados, anulaciones, reversos y auditoria.
- No crear `payment_allocations` antes de sus destinos si se decide crear sus FKs desde el inicio.
- Si excepcionalmente se crea `payment_allocations` antes, el plan real debe documentar que algunas FKs se agregaran en migraciones posteriores.

## 9. Riesgos antes de crear migraciones reales

Revision de cierre:

- El estado anterior **Aprobado para crear migraciones reales: No** se debia a condiciones documentales pendientes dentro de este mismo plan: aprobacion del documento 18, aprobacion del plan, confirmacion de FKs iniciales y autorizacion separada para crear archivos reales.
- Al revisar el documento 18 y este plan, esas condiciones quedan resueltas documentalmente para pasar a la siguiente etapa de creacion de migraciones reales cuando el usuario lo solicite explicitamente.
- Se detecto y corrigio una inconsistencia de orden: `room_charges` estaba antes de `orders`, aunque puede tener FK a `orders`; ahora queda despues de `orders` y antes de `payment_allocations`.

No se detectaron inconsistencias bloqueantes vigentes en la documentacion base para crear posteriormente las migraciones reales.

Riesgos a controlar al crear migraciones reales:

- Confirmar campo por campo antes de implementar, porque este plan ordena migraciones pero no sustituye la definicion final de columnas.
- Mantener la decision documentada: FKs principales desde el inicio y `payment_allocations` despues de sus destinos.
- Mantener `orders.cash_session_id` con FK desde el inicio; por eso `cash_sessions` va antes de `orders`.
- Mantener `print_settings` despues de `printers` mientras conserve FK directa a impresora.
- Mantener catalogos de estados como seeders/configuracion y no como enums nativos cerrados.
- Mantener Onix como dato configurable no bloqueante, sin hardcodearlo en migraciones ni codigo.
- Confirmar nombres finales de columnas, indices, nullabilidad y reglas `on delete` antes de escribir archivos reales.

Bloqueos reales vigentes: ninguno.

| Bloqueo | Motivo | Archivo/seccion afectada | Correccion recomendada | Bloquea migraciones |
|---|---|---|---|---|
| Ninguno | El orden, seeders y decisiones tecnicas quedan documentados y consistentes | No aplica | No aplica | No |

## 10. Checklist de aprobacion para pasar a migraciones reales

- [x] Documento 18 revisado como base del plan.
- [x] Este plan tecnico revisado y corregido documentalmente.
- [x] Orden de migraciones validado por dependencias FK.
- [x] Decision final confirmada: FKs de `payment_allocations` desde el inicio.
- [x] Decision final confirmada: `orders.cash_session_id` con FK desde el inicio.
- [x] Seeders minimos aprobados como datos configurables suficientes para operacion local MVP 1.
- [x] Estados aprobados como strings controlados por aplicacion y catalogos/configuracion cuando aplique.
- [x] Reglas de idempotencia aprobadas.
- [x] Reglas de caja abierta aprobadas con validacion transaccional portable.
- [x] Portabilidad MySQL/PostgreSQL confirmada.
- [x] Sin JSONB, enums nativos cerrados ni SQL especifico de PostgreSQL.
- [x] Sin bloqueos documentales vigentes para crear migraciones reales en una etapa posterior.

Aprobado para crear migraciones reales: **Sí**.

Condiciones pendientes:

- Ninguna condicion documental pendiente dentro del plan.
- La creacion efectiva de archivos de migracion y seeders debe ocurrir solo en una instruccion posterior y explicita del usuario.
