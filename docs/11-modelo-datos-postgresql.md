# 11. Modelo de Datos Compatible: MySQL Primero y PostgreSQL Futuro

## Nota actualizada sobre el nombre del archivo

Aunque el archivo conserva el nombre histÃ³rico "postgresql", la decisiÃ³n vigente es MySQL inicial para MVP 1, con diseÃ±o portable para migraciÃ³n futura a PostgreSQL.

## 1. Objetivo del documento

Definir el modelo de datos conceptual y tecnico de Atlas Core, la nueva plataforma hotel + restaurante + POS, sin generar SQL, migraciones, Models Laravel ni codigo de aplicacion. DA POS queda como sistema anterior y referencia funcional.

**DecisiÃ³n temporal de motor:**

- MVP 1 usarÃ¡ MySQL por disponibilidad y costo operativo inicial.
- La arquitectura debe quedar preparada para migrar posteriormente a PostgreSQL.
- El modelo se denomina: **Modelo de datos compatible MySQL primero y PostgreSQL futuro.**
- El nombre fÃ­sico de este archivo no se modifica todavÃ­a para conservar los enlaces documentales existentes.
- Esta decision no autoriza crear la base de datos ni el proyecto Laravel; solo sirve como base para Fase 0 tecnica.

El modelo traduce a entidades, relaciones, estados, restricciones y prioridades las decisiones de los documentos `00`, `04`, `05`, `06`, `07`, `08`, `09` y `10`.

Alcance:

- Preparar el sistema para multi-tenant, multi-sucursal y multi-terminal desde el inicio.
- Cubrir Hotel/PMS, POS restaurante, caja, pagos, KDS/Expo, inventario bÃ¡sico, impresiÃ³n, agente local, seguridad y auditorÃ­a en el MVP.
- Preparar CFDI, terminal bancaria, llaves, cerraduras y biomÃ©trico sin asumir proveedor.
- Separar tablas obligatorias del MVP de tablas que pueden esperar.
- Definir nombres y campos conceptuales; los tipos exactos se confirman antes de crear migraciones.
- Evitar tipos, Ã­ndices, funciones o consultas que acoplen el nÃºcleo de MVP 1 a un solo motor.

Este documento no es un diagrama fÃ­sico definitivo ni autoriza la creaciÃ³n de la base de datos.

## 2. Principios del modelo de datos

| Principio | AplicaciÃ³n |
|---|---|
| Tenant explÃ­cito | Toda tabla operativa crÃ­tica lleva `tenant_id` obligatorio, salvo entidades raÃ­z o catÃ¡logos globales justificados |
| Sucursal explÃ­cita | Ventas, caja, hotel, inventario, dispositivos, folios y operaciÃ³n fÃ­sica llevan `branch_id` cuando aplican |
| Terminal explÃ­cita | Operaciones originadas en POS, caja o agente conservan `terminal_id` cuando aplica |
| Estado backend | Orden, carrito, mesa, turno, estancia, pago, KDS y trabajo de hardware se persisten; no dependen del navegador |
| Sin configuraciÃ³n global | ConfiguraciÃ³n se resuelve por tenant, sucursal, terminal, dispositivo o centro de preparaciÃ³n |
| Sin caja global | Cada turno pertenece a tenant, sucursal, terminal y cajero |
| Folios con alcance | Series y consecutivos pertenecen a tenant/sucursal y tipo documental |
| Historial financiero inmutable | Pagos, movimientos, cargos, facturas y auditorÃ­a no se borran; se revierten o anulan |
| Relaciones verificables | Se prefieren llaves forÃ¡neas reales sobre referencias polimÃ³rficas en datos crÃ­ticos |
| Idempotencia | Cobros, cargos a habitaciÃ³n, cierres y trabajos fÃ­sicos tienen claves que evitan duplicados |
| Snapshot histÃ³rico | LÃ­neas de venta y documentos guardan nombre, precio, impuesto y datos necesarios aunque cambie el catÃ¡logo |
| Proveedor desacoplado | Datos internos estables; referencias y payloads del PAC, banco o hardware quedan en tablas/adaptadores propios |
| AuditorÃ­a | Actor, contexto, motivo y transiciÃ³n se registran en toda acciÃ³n crÃ­tica |
| Portabilidad MySQL/PostgreSQL | MVP 1 usa MySQL con tipos y reglas portables; PostgreSQL queda como migraciÃ³n futura planificada |
| Integridad relacional | Foreign keys, Ã­ndices explÃ­citos, transacciones e invariantes verificables protegen los datos en ambos motores |
| Datos variables portables | No se usa JSONB especÃ­fico de PostgreSQL en MVP 1; los datos variables se limitan a JSON portable o texto validado y nunca sustituyen relaciones centrales |
| EvoluciÃ³n por fases | El modelo inicial contiene anclas para integraciones futuras sin crear tablas especulativas innecesarias |

Reglas no negociables:

- No existirÃ¡n `tenant_id` nulos en tablas operativas para â€œresolver despuÃ©sâ€.
- No se buscarÃ¡ la primera configuraciÃ³n global como equivalente a `PosSetting::first()`.
- No se inferirÃ¡ la caja por â€œla Ãºnica abiertaâ€.
- No se guardarÃ¡ el carrito Ãºnicamente en sesiÃ³n, DOM o almacenamiento del navegador.
- No se accederÃ¡ a una impresora desde una transacciÃ³n de venta.
- No se almacenarÃ¡n secretos bancarios, PIN en texto claro ni plantillas biomÃ©tricas sin decisiÃ³n legal y tÃ©cnica.
- No se usarÃ¡n enums nativos cerrados del motor para estados operativos.
- No se usarÃ¡ JSONB especÃ­fico de PostgreSQL en MVP 1.
- Dinero, descuentos, propinas, impuestos y totales usarÃ¡n decimal exacto, nunca `float`.

## 3. Convenciones generales

| Elemento | ConvenciÃ³n recomendada |
|---|---|
| Tablas | Plural, minÃºsculas y `snake_case` |
| Llave primaria | `id` |
| Llaves forÃ¡neas | Nombre singular + `_id` |
| Tenant | `tenant_id` |
| Sucursal | `branch_id` |
| Terminal | `terminal_id` |
| Usuario actor | `created_by_user_id`, `updated_by_user_id`, `cancelled_by_user_id` o nombre especÃ­fico |
| Estado actual | `status` con valores controlados |
| Historial de estado | Tabla hija append-only cuando la transiciÃ³n sea operativamente relevante |
| Fechas tÃ©cnicas | `created_at`, `updated_at` y, solo cuando aplique, `deleted_at` |
| Fechas de negocio | Nombres explÃ­citos como `opened_at`, `checked_in_at`, `paid_at`, `business_date` |
| Dinero | `decimal` con precisiÃ³n uniforme, moneda explÃ­cita cuando pueda variar |
| Cantidades | `decimal` con escala adecuada para unidades fraccionarias |
| Porcentajes | `decimal`, nunca `float` |
| Datos variables | JSON portable o texto validado con nombre descriptivo: `metadata`, `payload_snapshot`, `provider_response` |
| Identificador externo | `external_reference`, `provider_reference` o nombre especÃ­fico |
| Idempotencia | `idempotency_key` con unicidad dentro del alcance correcto |
| Borrado lÃ³gico | Soft delete solo donde aplique: catÃ¡logos/configuraciÃ³n recuperable; no en libros financieros, inventario append-only ni auditorÃ­a |

### Campos de contexto

No todas las tablas requieren todos los campos. El contexto se agrega por significado:

- `tenant_id`: obligatorio en toda operaciÃ³n del cliente.
- `branch_id`: obligatorio cuando la entidad existe o produce efecto en una ubicaciÃ³n.
- `terminal_id`: obligatorio cuando una operaciÃ³n nace o se ejecuta en una terminal.
- `cash_shift_id`: obligatorio en pagos y movimientos que deban pertenecer a caja.
- `user_id`: actor o responsable, no sustituto de auditorÃ­a.
- `business_date`: fecha operativa de la sucursal, separada del timestamp UTC.

### Relaciones y borrado

- `ON DELETE RESTRICT` conceptual para Ã³rdenes, pagos, caja, estancias, cargos, facturas y auditorÃ­a.
- Cascada solo para hijos sin vida propia, por ejemplo lÃ­neas de un borrador que todavÃ­a pueda eliminarse segÃºn polÃ­tica.
- Entidades usadas histÃ³ricamente se desactivan, no se eliminan.
- Las llaves forÃ¡neas deben existir y sus Ã­ndices deben declararse de forma explÃ­cita cuando participen en bÃºsquedas o relaciones frecuentes.

## 4. Decisiones de compatibilidad MySQL / PostgreSQL

| Tema | RecomendaciÃ³n | Motivo | PrecauciÃ³n |
|---|---|---|---|
| UUID o BIGINT | Identificador generado por aplicaciÃ³n o estrategia portable aprobada antes de crear migraciones | Evita depender de una funciÃ³n exclusiva del motor | Confirmar representaciÃ³n compatible con MySQL y PostgreSQL |
| BIGINT | Reservarlo para secuencias internas de muy alto volumen no expuestas, si las pruebas lo justifican | Ãndices mÃ¡s compactos para logs internos | No mezclar estrategias sin una regla documentada |
| Dinero | `decimal(19,4)` como base conceptual; redondeo por moneda/regla fiscal | PrecisiÃ³n para impuestos, descuentos, costos y propinas | Definir escala final antes de migraciones y redondear en un solo lugar |
| Cantidades | `decimal(14,4)` conceptual | Inventario e insumos pueden ser fraccionarios | No usar `float` |
| Moneda | CÃ³digo ISO por operaciÃ³n o heredado con snapshot | Evita reinterpretar histÃ³ricos | No asumir que todo serÃ¡ siempre MXN aunque el MVP lo use |
| Fechas | Timestamps almacenados en UTC; fecha/hora local derivada de zona de sucursal | Consistencia multi-sucursal | Usar una convenciÃ³n portable y no guardar timestamps locales ambiguos |
| JSON portable | Solo para metadatos variables, capacidades, snapshots y respuestas externas | Flexibilidad controlada sin JSONB | No esconder relaciones, totales o estados centrales en JSON |
| Soft deletes | SÃ­ en catÃ¡logos/configuraciÃ³n seleccionada; no en libros operativos | Conserva historial sin ocultar anulaciones | Un `deleted_at` no reemplaza un estado de cancelaciÃ³n |
| Estados | Strings controlados o catÃ¡logos; tablas configurables para reglas de negocio | Integridad y evoluciÃ³n | No usar enums nativos cerrados de MySQL o PostgreSQL |
| Texto insensible a mayÃºsculas | NormalizaciÃ³n en aplicaciÃ³n y estrategia de Ã­ndice/collation portable | Portabilidad | No asumir `citext` ni una collation implÃ­cita |
| BÃºsqueda sobre JSON | Evitarla en MVP 1; promover a columnas/relaciones lo que deba filtrarse | Facilita migraciÃ³n futura | No depender de GIN ni funciones JSON especÃ­ficas |
| Grandes historiales | Ãndices compuestos portables; optimizaciones especÃ­ficas solo despuÃ©s de medir | AuditorÃ­a y eventos crecen de forma secuencial | BRIN u otras optimizaciones quedan para PostgreSQL futuro |
| Integridad | Foreign keys, unique, checks compatibles y validaciÃ³n transaccional | La base protege invariantes crÃ­ticas | No depender de restricciones parciales exclusivas ni delegar todo a Laravel |
| Concurrencia | Bloqueo transaccional u optimista segÃºn flujo | Evita doble cobro, doble check-in y doble cierre | DiseÃ±ar por caso de uso |
| Portabilidad | Acceso a datos encapsulado y consultas probadas en MySQL sin extensiones propietarias | Facilita la migraciÃ³n posterior | No copiar SQL legado ni introducir funciones exclusivas del motor |

### Ãndices mÃ­nimos a evaluar

- Compuestos por `tenant_id`, `branch_id`, `status` y fecha en Ã³rdenes, pagos, turnos, reservas y trabajos.
- Ãšnicos por tenant/sucursal para cÃ³digos, folios y nombres que deban ser exclusivos.
- Reglas portables para un turno abierto por terminal, una estancia activa por habitaciÃ³n y una sesiÃ³n activa por mesa, combinando Ã­ndices compatibles, transacciones y validaciÃ³n.
- Por `order_id`, `payment_id`, `cash_shift_id`, `stay_id`, `hospitality_folio_id` y `hardware_job_id`.
- Por claves de idempotencia.
- Por `next_attempt_at` y `status` en colas.
- Por `occurred_at` en auditorÃ­a e historiales.
- No usar GIN, Ã­ndices parciales ni Ã­ndices exclusivos de PostgreSQL en MVP 1.

### Constraints crÃ­ticos

- Montos y cantidades no negativos donde corresponda.
- Fecha final posterior a fecha inicial.
- Una sola moneda por documento, salvo diseÃ±o explÃ­cito de conversiÃ³n.
- Un nÃºmero de folio Ãºnico dentro de su serie.
- Un payment allocation no puede pertenecer simultÃ¡neamente a destinos incompatibles.
- Una orden de cargo a habitaciÃ³n no puede generar el mismo cargo dos veces.
- Un dispositivo no puede quedar asignado a otro tenant.
- Un actor no puede aprobar con PIN una acciÃ³n fuera de su alcance.

### Riesgos de migraciÃ³n futura de MySQL a PostgreSQL

- Identificadores autoincrementales o UUID deben conservar una estrategia documentada y mapeable.
- Booleanos deben tener semÃ¡ntica explÃ­cita, sin depender de representaciones particulares.
- No se permiten fechas cero ni timestamps locales ambiguos.
- Correos, cÃ³digos y claves deben normalizarse porque collations y comparaciones cambian entre motores.
- No se deben introducir funciones, concatenaciones, casts o consultas exclusivas de MySQL.
- Los campos decimal deben conservar precisiÃ³n y reglas de redondeo idÃ©nticas.
- Todo JSON portable debe validarse y poder transformarse sin depender de JSONB.
- Las foreign keys deben impedir registros huÃ©rfanos desde MVP 1.
- CodificaciÃ³n y texto deben mantenerse en UTF-8 compatible.
- La migraciÃ³n futura requiere pruebas de integridad, concurrencia, Ã­ndices, backups y restauraciÃ³n.

## 5. Entidades nÃºcleo

La tabla siguiente es el mapa general. Las secciones posteriores detallan campos y restricciones.

| Dominio | Entidad | Tabla sugerida | Depende de | RelaciÃ³n principal | Prioridad |
|---|---|---|---|---|---|
| Tenant | Empresa | `tenants` | Ninguna | RaÃ­z de aislamiento | MVP |
| Tenant | MÃ³dulo activo | `tenant_modules` | Tenant | Capacidades habilitadas | MVP |
| Tenant | ConfiguraciÃ³n | `tenant_settings` | Tenant | Valores base heredables | MVP |
| Branch | Sucursal | `branches` | Tenant | UbicaciÃ³n operativa | MVP |
| Branch | ConfiguraciÃ³n de sucursal | `branch_settings` | Branch | Override de tenant | MVP |
| Identity | Usuario | `users` | Ninguna | Identidad global | MVP |
| Identity | MembresÃ­a | `tenant_users` | Tenant, User | Usuario dentro de empresa | MVP |
| Identity | Rol | `roles` | Tenant | Grupo configurable de permisos | MVP |
| Identity | Permiso | `permissions` | Plataforma | CatÃ¡logo estable de acciones | MVP |
| Identity | AsignaciÃ³n de rol | `user_role_assignments` | TenantUser, Role | Alcance tenant/sucursal | MVP |
| Device | Terminal | `terminals` | Tenant, Branch | Origen POS/caja | MVP |
| Device | Agente local | `hardware_agents` | Tenant, Branch, Terminal | Ejecutor local | MVP |
| Device | Dispositivo | `devices` | Tenant, Branch | Impresora, cajÃ³n, KDS o futuro hardware | MVP |
| Branch | Ãrea fÃ­sica | `areas` | Tenant, Branch | JerarquÃ­a de espacios | MVP |
| Branch | Recurso fÃ­sico | `physical_resources` | Area | Mesa, habitaciÃ³n u otro recurso | MVP |
| Catalog | CategorÃ­a | `product_categories` | Tenant | ClasificaciÃ³n de productos | MVP |
| Catalog | Producto | `products` | Tenant | ArtÃ­culo vendible | MVP |
| Catalog | Variante | `product_variants` | Product | Unidad vendible concreta | MVP |
| Catalog | Modificador | `modifiers` | Tenant | Extra o instrucciÃ³n con efecto | MVP |
| Catalog | Cliente | `customers` | Tenant | Cliente comercial no necesariamente huÃ©sped | MVP |
| Catalog | Precio | `product_prices` | Variant, PriceList | Precio por lista | MVP |
| Inventory | AlmacÃ©n | `warehouses` | Branch | UbicaciÃ³n de stock | MVP |
| Inventory | Existencia | `stock_balances` | Warehouse, InventoryItem | Saldo actual | MVP |
| Inventory | Movimiento | `stock_movements` | StockItem, Branch | Libro de entradas/salidas | MVP |
| Sales | Canal | `sales_channels` | Tenant | Mesa, rÃ¡pida, habitaciÃ³n, delivery, mostrador, room service | MVP |
| Sales | Orden | `orders` | Tenant, Branch, Terminal | Carrito y venta persistente | MVP |
| Sales | LÃ­nea | `order_items` | Order, Variant | Snapshot de lo vendido | MVP |
| Sales | Modificador de lÃ­nea | `order_item_modifiers` | OrderItem, Modifier | Snapshot de extras | MVP |
| Payments | MÃ©todo de pago | `payment_methods` | Tenant | Efectivo, tarjeta, transferencia y otros | MVP |
| Payments | Pago | `payments` | Tenant, Branch, CashShift | Registro monetario | MVP |
| Payments | AplicaciÃ³n a orden | `order_payment_allocations` | Payment, Order | Pago aplicado al saldo de orden | MVP |
| Payments | Settlement de orden | `order_settlements` | Order | Cobro completo o parcial agrupado | MVP |
| Payments | SelecciÃ³n de items | `order_settlement_items` | Settlement, OrderItem | Items pagados o pendientes | MVP |
| Payments | AplicaciÃ³n por item | `order_item_payment_allocations` | Payment, OrderItem, Settlement | Split bÃ¡sico trazable | MVP |
| Payments | Ticket parcial | `partial_payment_tickets` | Settlement, PrintJob | Comprobante de cobro parcial | MVP |
| Payments | TransacciÃ³n bancaria | `bank_transactions` | Payment | Captura manual o futura integraciÃ³n | MVP |
| Cash | Turno | `cash_shifts` | Branch, Terminal, User | Caja no global | MVP |
| Cash | Movimiento | `cash_movements` | CashShift | Libro de efectivo | MVP |
| Restaurant | Mesa | `restaurant_tables` | PhysicalResource | ExtensiÃ³n de recurso mesa | MVP |
| Restaurant | SesiÃ³n de mesa | `table_sessions` | Table, Order | OcupaciÃ³n persistente | MVP |
| Fulfillment | Centro de preparaciÃ³n | `preparation_centers` | Branch, Area | Cocina, barra, empaque u otro | MVP |
| Fulfillment | EstaciÃ³n KDS | `kds_stations` | Branch, Device | Pantalla configurable | MVP |
| Fulfillment | EstaciÃ³n Expo | `expo_stations` | Branch | ConsolidaciÃ³n de preparaciÃ³n | MVP 1 preparado / MVP 2 operativo |
| Fulfillment | Ticket de preparaciÃ³n | `preparation_tickets` | Order, Center | Comanda lÃ³gica | MVP |
| Hospitality | Tipo de habitaciÃ³n | `room_types` | Tenant | CatÃ¡logo PMS | MVP |
| Hospitality | Tarifa hotelera | `room_rates` | RoomType, Branch | Tarifa base, ocupacion, extras e impuestos | MVP |
| Hospitality | Estado visual hotelero | `hotel_statuses` | Tenant, Branch | Catalogo configurable de colores/estados | MVP |
| Hospitality | HabitaciÃ³n | `rooms` | Branch, PhysicalResource | Recurso hotelero | MVP |
| Hospitality | HuÃ©sped | `guests` | Tenant | Persona hospedada | MVP |
| Hospitality | Reserva | `reservations` | Branch, Guest | Compromiso futuro | MVP |
| Hospitality | Estancia | `stays` | Reservation, Room | OcupaciÃ³n efectiva | MVP |
| Hospitality | Folio hotelero | `hospitality_folios` | Stay | Cuenta de estancia | MVP |
| Hospitality | Cargo a habitaciÃ³n | `room_charges` | Folio, Stay, Room, Guest, Order | Consumo pendiente | MVP |
| Hospitality | Corte diario hotelero | `hotel_daily_reports` | CashShift, User, Stay/Payment | Reporte diario tipo Excel | MVP |
| Hospitality | Limpieza | `housekeeping_tasks` | Room, Branch | Trabajo medible | MVP |
| Hospitality | Mantenimiento | `maintenance_tickets` | Room o Area | Incidencia operativa | MVP |
| Fiscal | Perfil fiscal | `fiscal_profiles` | Tenant | Datos del receptor | MVP preparado |
| Fiscal | Serie fiscal | `fiscal_series` | Tenant, Branch | Folios no globales | MVP preparado |
| Fiscal | Documento | `fiscal_documents` | FiscalProfile, Series | Factura preparada | MVP preparado |
| Printing | Trabajo de hardware | `hardware_jobs` | Agent, Device | Cola comÃºn local | MVP |
| Printing | Trabajo de impresiÃ³n | `print_jobs` | HardwareJob | ExtensiÃ³n imprimible | MVP |
| Access | Credencial | `access_credentials` | Tenant | Llave lÃ³gica, tarjeta o PIN de acceso | MVP preparado |
| Access | Llave de habitaciÃ³n | `room_keys` | Credential, Stay, Room, Guest | Vigencia hotelera | MVP preparado |
| Security | PIN de autorizaciÃ³n | `user_pins` | TenantUser | Credencial sensible | MVP |
| Security | AutorizaciÃ³n crÃ­tica | `authorization_grants` | User, Permission | AprobaciÃ³n por acciÃ³n | MVP |
| Audit | AuditorÃ­a | `audit_entries` | Tenant, User | Rastro inmutable | MVP |
| Integration | Outbox | `outbox_messages` | Evento de dominio | Entrega confiable | MVP |
| Integration | Idempotencia | `idempotency_keys` | Tenant, actor tÃ©cnico | PrevenciÃ³n de duplicados | MVP |
| Reporting | ExportaciÃ³n | `report_exports` | User, Tenant | Archivo de reporte | Futuro |

## 6. Tenant / Empresa

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `tenants` | Empresa o cliente aislado | `id`, `code`, `legal_name`, `trade_name`, `status`, `timezone`, `default_currency` | RaÃ­z de Branch, roles, catÃ¡logos y operaciÃ³n | MVP | No lleva `tenant_id`; es la raÃ­z |
| `tenant_modules` | MÃ³dulos habilitados | `tenant_id`, `module_key`, `status`, `enabled_at`, `disabled_at` | Tenant | MVP | Unique por tenant y mÃ³dulo |
| `tenant_settings` | ConfiguraciÃ³n base heredable | `tenant_id`, `setting_key`, `value_data`, `value_type` | Tenant | MVP | JSON portable o texto validado; no esconder entidades |
| `tenant_branding` | Logo, nombre y color de acento | `tenant_id`, `logo_path`, `accent_color`, `updated_at` | Tenant | MVP | Branding bÃ¡sico decidido |
| `business_units` | Unidades de negocio dentro del tenant | `tenant_id`, `code`, `name`, `status` | Tenant, Branch | Futuro | Crear solo si aparece necesidad distinta de sucursal |

Reglas:

- El MVP puede operar con un tenant activo, pero nunca hardcodeado.
- Los mÃ³dulos activos afectan rutas, permisos, menÃº y configuraciÃ³n.
- `tenant_settings` no reemplaza tablas de caja, dispositivos, impuestos o folios.
- Las credenciales de proveedores deben vivir cifradas en almacenamiento seguro, no como JSON libre.

## 7. Sucursales

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `branches` | Sucursal fÃ­sica | `id`, `tenant_id`, `code`, `name`, `timezone`, `currency`, `status` | Tenant; padre de operaciÃ³n | MVP | Unique `tenant_id + code` |
| `branch_settings` | Override por sucursal | `branch_id`, `setting_key`, `value_data`, `value_type` | Branch | MVP | Hereda de tenant; datos variables en formato portable |
| `branch_modules` | ActivaciÃ³n excepcional por sucursal | `branch_id`, `module_key`, `status` | Branch, TenantModule | MVP | No puede habilitar algo prohibido por tenant |
| `branch_business_hours` | Horarios y cambio de fecha operativa | `branch_id`, `weekday`, `opens_at`, `closes_at`, `crosses_midnight` | Branch | MVP | Ayuda a turnos 24/7 sin usar fecha calendario como regla |
| `branch_tax_registrations` | Datos fiscales propios de sucursal | `branch_id`, `registration_type`, `registration_value`, `valid_from` | Branch | Futuro/PAC | Se confirma con reglas fiscales |

Reglas:

- Caja, terminales, dispositivos, folios, habitaciones, Ã¡reas, mesas, inventario y reportes deben poder filtrarse por sucursal.
- Zona horaria se define por sucursal; timestamps se guardan de forma consistente.
- El cierre de dÃ­a y el turno no se infieren Ãºnicamente por medianoche.

## 8. Usuarios, roles y permisos

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `users` | Identidad global | `id`, `name`, `email_normalized`, `password_hash`, `status`, `last_login_at` | TenantUsers, Sessions | MVP | Un usuario puede pertenecer a varios tenants |
| `tenant_users` | MembresÃ­a del usuario | `id`, `tenant_id`, `user_id`, `employee_code`, `status` | Tenant, User | MVP | Unique tenant + user |
| `tenant_user_branches` | Sucursales permitidas | `tenant_user_id`, `branch_id`, `is_default` | TenantUser, Branch | MVP | Impide acceso cruzado |
| `roles` | Rol configurable | `id`, `tenant_id`, `name`, `status`, `cloned_from_role_id` | Tenant | MVP | No depender de roles fijos en cÃ³digo |
| `permissions` | CatÃ¡logo estable de acciones | `id`, `permission_key`, `domain`, `description` | RolePermissions | MVP | Puede ser global al sistema |
| `role_permissions` | Permisos del rol | `role_id`, `permission_id`, `conditions_data` | Role, Permission | MVP | JSON portable solo para condiciones simples y documentadas |
| `user_role_assignments` | Rol del usuario con alcance | `tenant_user_id`, `role_id`, `branch_id`, `valid_from`, `valid_until` | TenantUser, Role, Branch | MVP | Branch puede ser nulo solo para alcance tenant |
| `user_sessions` | Sesiones autenticadas | `user_id`, `tenant_id`, `terminal_id`, `started_at`, `ended_at`, `revoked_at` | User, Tenant, Terminal | MVP | Identidad, no estado de caja/orden |
| `user_security_events` | Bloqueos y cambios sensibles | `user_id`, `tenant_id`, `event_type`, `occurred_at`, `metadata` | User, Audit | MVP | No guardar secretos |

Restricciones:

- El usuario autenticado no obtiene acceso por aparecer en el menÃº.
- Roles se asignan dentro de tenant y, cuando aplique, sucursal.
- Las Policies consultan permiso, mÃ³dulo, contexto y estado del recurso.
- Desactivar un usuario revoca sesiones y autorizaciones activas, sin borrar histÃ³ricos.

## 9. Terminales y dispositivos

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `terminals` | Terminal operativa | `id`, `tenant_id`, `branch_id`, `code`, `name`, `terminal_type`, `status` | Branch, CashShift, Orders | MVP | Una principal al inicio, varias preparadas |
| `terminal_settings` | ConfiguraciÃ³n por terminal | `terminal_id`, `setting_key`, `value_data`, `value_type` | Terminal | MVP | Sustituye configuraciÃ³n POS global con formato portable |
| `hardware_agents` | InstalaciÃ³n del agente local | `id`, `tenant_id`, `branch_id`, `terminal_id`, `agent_key`, `version`, `status`, `last_seen_at` | Terminal y Jobs | MVP | `terminal_id` puede ser nulo si la topologÃ­a final es por sucursal |
| `agent_credentials` | Credencial revocable del agente | `hardware_agent_id`, `credential_hash`, `issued_at`, `expires_at`, `revoked_at` | HardwareAgent | MVP | Secreto cifrado/hasheado; no visible |
| `agent_heartbeats` | Historial de salud | `hardware_agent_id`, `reported_at`, `status`, `version`, `metadata` | HardwareAgent | MVP | Puede retenerse por ventana |
| `devices` | Dispositivo fÃ­sico o lÃ³gico | `id`, `tenant_id`, `branch_id`, `device_type`, `name`, `vendor`, `model`, `status`, `capabilities_data` | Agent, Terminal, Jobs | MVP | Capacidades en JSON portable; vendor/model pueden quedar nulos |
| `terminal_device_assignments` | AsignaciÃ³n de dispositivo | `terminal_id`, `device_id`, `usage_type`, `priority`, `active_from` | Terminal, Device | MVP | Impresoras y cajÃ³n no globales |
| `device_status_events` | Cambios de conectividad/error | `device_id`, `status`, `error_code`, `occurred_at`, `hardware_agent_id` | Device, Agent | MVP | Append-only |

Reglas:

- Un agente o dispositivo nunca ejecuta trabajo de otro tenant/sucursal.
- `capabilities_data` describe capacidades variables en formato portable, no reglas centrales.
- KDS display, impresora, cajÃ³n, terminal bancaria, encoder, cerradura y biomÃ©trico usan `devices` con tipo distinto.
- No se inventan campos especÃ­ficos de proveedor hasta conocer su API.

## 10. Ãreas fÃ­sicas y recursos

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `areas` | JerarquÃ­a de espacios | `id`, `tenant_id`, `branch_id`, `parent_area_id`, `area_type`, `code`, `name`, `status` | Branch, self-reference | MVP | Pisos, salones, cocina, almacÃ©n, habitaciones, empleados y mantenimiento |
| `physical_resources` | Recurso ubicable | `id`, `tenant_id`, `branch_id`, `area_id`, `resource_type`, `code`, `name`, `status` | Area; extensiÃ³n en mesa o habitaciÃ³n | MVP | Unique por branch + tipo + cÃ³digo |
| `resource_status_history` | Historial genÃ©rico de disponibilidad | `physical_resource_id`, `from_status`, `to_status`, `changed_by_user_id`, `occurred_at`, `reason` | Resource, User | MVP | Mesa y habitaciÃ³n pueden tener ademÃ¡s historial de dominio |
| `area_device_assignments` | Dispositivo ligado a Ã¡rea | `area_id`, `device_id`, `usage_type`, `active_from` | Area, Device | MVP | Cocina, barra, recepciÃ³n o acceso |

Reglas:

- Mesa y habitaciÃ³n son extensiones uno a uno de `physical_resources`.
- No se mezclan estados especÃ­ficos de mesa y habitaciÃ³n en una sola columna genÃ©rica.
- La jerarquÃ­a permite piso â†’ salÃ³n â†’ zona, o edificio â†’ piso â†’ habitaciones.

## 11. CatÃ¡logo de productos

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `product_categories` | CategorÃ­as jerÃ¡rquicas | `tenant_id`, `parent_id`, `code`, `name`, `status` | Tenant, self-reference | MVP | Usadas por POS y routing de preparaciÃ³n |
| `products` | Producto base | `tenant_id`, `category_id`, `sku`, `name`, `description`, `status`, `requires_preparation` | Category | MVP | No se duplica por variante |
| `product_variants` | PresentaciÃ³n vendible | `product_id`, `sku`, `name`, `status`, `is_default`, `stock_tracked` | Product | MVP | Incluso producto simple puede tener variante default |
| `modifier_groups` | Grupo de opciones | `tenant_id`, `name`, `min_selections`, `max_selections`, `status` | Tenant | MVP | Extras, tÃ©rminos, instrucciones |
| `modifiers` | OpciÃ³n individual | `modifier_group_id`, `code`, `name`, `price_delta`, `status` | ModifierGroup | MVP | Precio exacto se snapshot en venta |
| `product_modifier_groups` | Grupos permitidos por producto/variante | `product_id`, `product_variant_id`, `modifier_group_id`, `sort_order` | Product, Variant, Group | MVP | Constraint para alcance vÃ¡lido |
| `services` | Servicios vendibles no inventariables | `tenant_id`, `code`, `name`, `service_type`, `status` | Tenant | MVP | Hospedaje, cargos y servicios hoteleros |
| `customers` | Cliente comercial | `tenant_id`, `customer_number`, `name`, `email`, `phone`, `status` | Tenant; FiscalProfile opcional | MVP | No confundir con huÃ©sped; una persona puede vincularse despuÃ©s si se requiere |
| `tax_profiles` | Regla tributaria | `tenant_id`, `code`, `name`, `status` | Tenant | MVP | Preparada para fiscal |
| `tax_rates` | Tasa vigente | `tax_profile_id`, `rate`, `valid_from`, `valid_until` | TaxProfile | MVP | HistÃ³rica por vigencia |
| `product_tax_profiles` | Impuesto aplicable | `product_id`, `product_variant_id`, `tax_profile_id` | Product, Variant, Tax | MVP | Evita impuesto global POS |
| `price_lists` | Lista de precios | `tenant_id`, `code`, `name`, `currency`, `status` | Tenant | MVP | Permite futura variaciÃ³n por sucursal |
| `branch_price_lists` | Lista activa por sucursal/canal | `branch_id`, `price_list_id`, `sales_channel_id`, `priority` | Branch, PriceList, Channel | MVP | Resuelve decisiÃ³n global/override sin duplicar producto |
| `product_prices` | Precio de variante | `price_list_id`, `product_variant_id`, `amount`, `valid_from`, `valid_until` | PriceList, Variant | MVP | Unique por lista, variante y vigencia |

No se guarda el precio histÃ³rico solo por referencia al catÃ¡logo. `order_items` conserva snapshots.

## 12. Inventario bÃ¡sico

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `warehouses` | AlmacÃ©n por sucursal | `tenant_id`, `branch_id`, `area_id`, `code`, `name`, `status` | Branch, Area | MVP | Al menos uno si inventario estÃ¡ activo |
| `inventory_items` | Unidad controlada | `tenant_id`, `product_variant_id`, `unit_code`, `status` | Variant | MVP | Evita doble FK producto/variante |
| `stock_balances` | Saldo actual optimizado | `tenant_id`, `branch_id`, `warehouse_id`, `inventory_item_id`, `quantity`, `updated_at` | Warehouse, Item | MVP | Unique warehouse + item; reconciliable con movimientos |
| `stock_movements` | Libro append-only | `tenant_id`, `branch_id`, `warehouse_id`, `inventory_item_id`, `movement_type`, `quantity`, `occurred_at`, `reference` | Warehouse, Item, User | MVP | Entradas, salidas y ajustes |
| `stock_adjustments` | Encabezado de ajuste | `tenant_id`, `branch_id`, `warehouse_id`, `status`, `reason`, `authorized_by_user_id` | Warehouse, User | MVP | AcciÃ³n sensible con PIN si polÃ­tica lo exige |
| `stock_adjustment_lines` | Detalle del ajuste | `stock_adjustment_id`, `inventory_item_id`, `expected_quantity`, `counted_quantity`, `difference` | Adjustment, Item | MVP | Genera movimientos al aprobar |
| `inventory_reservations` | Reserva de stock | `inventory_item_id`, `warehouse_id`, `order_id`, `quantity`, `status` | Item, Order | Futuro | Solo si operaciÃ³n lo requiere |

Alcance MVP: existencias, entradas, salidas y ajustes. Compras, proveedores, recetas, mermas, traspasos y costeo avanzado quedan fuera.

## 13. Ventas / Ã³rdenes

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `sales_channels` | Canal configurable | `tenant_id`, `code`, `name`, `channel_type`, `status` | Tenant | MVP | Tipos iniciales: mesa, rÃ¡pida, habitaciÃ³n, delivery, mostrador, room service |
| `sales_folio_series` | Serie de venta | `tenant_id`, `branch_id`, `code`, `prefix`, `next_number`, `status` | Branch | MVP | Folio no global; actualizaciÃ³n concurrente segura |
| `orders` | Carrito y venta persistente | `id`, `tenant_id`, `branch_id`, `terminal_id`, `sales_channel_id`, `status`, `currency`, `subtotal`, `tax_total`, `discount_total`, `tip_total`, `grand_total`, `opened_by_user_id`, `opened_at` | Channel, Terminal, User | MVP | `draft/open` sustituye carrito del navegador |
| `sales_folios` | NÃºmero asignado a orden | `sales_folio_series_id`, `order_id`, `folio_number`, `issued_at` | Series, Order | MVP | Unique serie + nÃºmero y una asignaciÃ³n por orden |
| `order_discounts` | Descuento global o por item | `order_id`, `order_item_id`, `discount_scope`, `discount_type`, `value`, `amount`, `reason`, `requested_by_user_id`, `authorized_by_user_id`, `association_reference` | Order, Item, Users | MVP | Global bÃ¡sico o colaborador/asociado por item; porcentaje o monto, PIN, motivo y auditorÃ­a |
| `order_status_history` | Transiciones de orden | `order_id`, `from_status`, `to_status`, `changed_by_user_id`, `occurred_at`, `reason` | Order, User | MVP | Append-only |
| `order_assignments` | Ownership temporal | `order_id`, `user_id`, `terminal_id`, `assigned_at`, `released_at` | Order, User, Terminal | MVP | Evita depender del navegador |
| `order_cancellations` | CancelaciÃ³n auditable | `order_id`, `reason`, `requested_by_user_id`, `authorized_by_user_id`, `cancelled_at` | Order, Users | MVP | No borrar orden |

Constraints:

- Totales no negativos salvo casos de devoluciÃ³n modelados explÃ­citamente.
- Tenant y branch de orden, terminal, serie y canal deben coincidir.
- Una clave de idempotencia evita crear dos Ã³rdenes por reintento.
- Cerrar una orden requiere saldos vÃ¡lidos segÃºn el canal.
- Una orden cargada a habitaciÃ³n no queda marcada como pago inmediato.

## 14. LÃ­neas de venta, variantes y modificadores

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `order_items` | LÃ­nea vendida | `order_id`, `product_id`, `product_variant_id`, `quantity`, `unit_price`, `tax_amount`, `discount_amount`, `line_total`, `product_name_snapshot`, `variant_name_snapshot`, `status` | Order, Product, Variant | MVP | Conserva `product_variant_id` y snapshot |
| `order_item_modifiers` | Modificador vendido | `order_item_id`, `modifier_id`, `name_snapshot`, `price_delta`, `quantity`, `notes` | OrderItem, Modifier | MVP | Historial independiente del catÃ¡logo |
| `order_item_notes` | Nota operativa | `order_item_id`, `note_type`, `content`, `created_by_user_id` | OrderItem, User | MVP | Separar nota de cocina y nota interna |
| `order_item_status_history` | Estado de lÃ­nea | `order_item_id`, `from_status`, `to_status`, `occurred_at`, `changed_by_user_id` | OrderItem, User | MVP | CancelaciÃ³n y preparaciÃ³n auditables |
| `order_item_cancellations` | CancelaciÃ³n parcial | `order_item_id`, `quantity`, `reason`, `requested_by_user_id`, `authorized_by_user_id` | Item, Users | MVP | No eliminar lÃ­nea |

Reglas:

- Producto y variante deben corresponder.
- Cantidad debe ser positiva.
- Una variante â€œÃºnicaâ€ sigue siendo una variante real o default; no se pierde trazabilidad.
- Modificar catÃ¡logo no altera Ã³rdenes existentes.
- Quitar un item mientras la orden sigue en borrador y antes de enviarlo a preparaciÃ³n no genera cancelaciÃ³n de cocina, impresiÃ³n de cancelaciÃ³n ni movimiento de inventario.
- Cancelar un item ya enviado crea cancelaciÃ³n auditable con usuario, motivo, fecha y autorizador cuando aplique.
- La cancelaciÃ³n de un item enviado cambia su estado, actualiza KDS y genera trabajo de impresiÃ³n de cancelaciÃ³n cuando exista impresora de cocina configurada.
- Si la salida de inventario todavÃ­a no fue registrada, el item cancelado no la genera; si ya existe un movimiento confirmado, se registra el reverso correspondiente sin borrar historial.
- Totales, descuento, propina, impuestos y saldo se recalculan de forma transaccional despuÃ©s de una cancelaciÃ³n permitida.
- Split payment bÃ¡sico usa relaciones explÃ­citas con estas lÃ­neas desde MVP 1.

Reglas de descuento y propina de MVP 1:

- Descuento global bÃ¡sico: porcentaje o monto sobre la orden completa, con motivo, PIN/autorizador, auditorÃ­a, reflejo en ticket, caja y reportes.
- Descuento colaborador/asociado: porcentaje o monto aplicado a un item, con referencia del colaborador/asociado, motivo, PIN/autorizador, auditorÃ­a y reflejo en totales/ticket.
- Propina simple: monto o porcentaje asociado a orden y pago, visible en ticket y caja.
- Descuentos combinables, promociones complejas y reparto avanzado de propina quedan en MVP 2.
- Split payment bÃ¡sico por selecciÃ³n de items pertenece a MVP 1.
- DivisiÃ³n avanzada por persona, recomposiciÃ³n de cuentas, mÃºltiples tickets fiscales internos sin PAC y reglas complejas por persona permanecen en MVP 2; el timbrado real sigue en MVP 3/Futuro.

## 15. Pagos

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `payment_methods` | MÃ©todos configurables | `tenant_id`, `code`, `name`, `method_type`, `requires_cash_shift`, `status` | Tenant | MVP | Efectivo, tarjeta, transferencia y otros |
| `payments` | Pago recibido o intentado | `id`, `tenant_id`, `branch_id`, `terminal_id`, `cash_shift_id`, `payment_method_id`, `amount`, `currency`, `status`, `received_by_user_id`, `paid_at`, `idempotency_key` | Branch, Terminal, Shift, Method, User | MVP | Un pago pendiente/rechazado no liquida saldo |
| `order_payment_allocations` | AplicaciÃ³n a orden | `payment_id`, `order_id`, `amount` | Payment, Order | MVP | Suma no supera pago ni saldo |
| `order_settlements` | Grupo de cobro completo o parcial | `id`, `order_id`, `settlement_type`, `sequence_number`, `status`, `items_total`, `discount_total`, `tip_total`, `amount_due`, `created_by_user_id`, `idempotency_key`, `created_at` | Order, User | MVP | Agrupa selecciÃ³n de items y uno o varios mÃ©todos de pago |
| `order_settlement_items` | Items seleccionados para cobro parcial | `order_settlement_id`, `order_item_id`, `quantity`, `amount`, `status` | Settlement, OrderItem | MVP | No permite seleccionar cantidad ya pagada |
| `order_settlement_payments` | Pagos aplicados al grupo | `order_settlement_id`, `payment_id`, `amount` | Settlement, Payment | MVP | Permite efectivo, tarjeta manual o mixto |
| `order_item_payment_allocations` | AplicaciÃ³n aprobada por item | `payment_id`, `order_item_id`, `order_settlement_id`, `quantity`, `amount` | Payment, OrderItem, Settlement | MVP | Conserva items pagados y pendientes sin duplicaciÃ³n |
| `partial_payment_tickets` | Ticket parcial no fiscal | `order_settlement_id`, `order_id`, `sequence_number`, `amount_snapshot`, `remaining_balance_snapshot`, `print_job_id`, `issued_by_user_id`, `issued_at` | Settlement, Order, PrintJob, User | MVP | Muestra items cobrados, mÃ©todos, propina y saldo pendiente |
| `hospitality_payment_allocations` | AplicaciÃ³n a folio/estancia | `payment_id`, `hospitality_folio_id`, `room_charge_id`, `amount` | Payment, Folio, Charge | MVP | FK reales, sin target polimÃ³rfico |
| `reservation_payment_allocations` | Anticipo de reserva | `payment_id`, `reservation_id`, `amount` | Payment, Reservation | MVP | Se transfiere/relaciona al folio en check-in |
| `bank_transactions` | Registro de tarjeta | `payment_id`, `device_id`, `capture_mode`, `amount`, `status`, `bank_reference`, `authorization_code`, `provider_reference`, `occurred_at` | Payment, Device | MVP | `capture_mode = manual_external` inicialmente |
| `payment_refunds` | Reembolso | `payment_id`, `refund_payment_id`, `amount`, `reason`, `authorized_by_user_id`, `status` | Payment, User | MVP preparado | IntegraciÃ³n automÃ¡tica futura |
| `payment_status_history` | Cambios de estado | `payment_id`, `from_status`, `to_status`, `occurred_at`, `source`, `metadata` | Payment | MVP | Metadatos portables y mÃ­nimos |
| `payment_reconciliations` | ConciliaciÃ³n manual/automÃ¡tica | `tenant_id`, `branch_id`, `cash_shift_id`, `status`, `prepared_by_user_id`, `completed_at` | Shift, User | MVP | Detalle por mÃ©todo en tabla hija |
| `payment_reconciliation_lines` | Diferencias por mÃ©todo | `payment_reconciliation_id`, `payment_method_id`, `expected_amount`, `declared_amount`, `difference` | Reconciliation, Method | MVP | Base de cierre y auditorÃ­a |

Reglas:

- Registro manual con referencia y autorizaciÃ³n es vÃ¡lido con permiso y auditorÃ­a.
- No almacenar nÃºmero completo de tarjeta, CVV ni datos sensibles innecesarios.
- El proveedor/modelo bancario queda pendiente.
- Idempotencia y estado pendiente evitan cobro duplicado ante timeout.
- Un settlement parcial selecciona items o cantidades pendientes y calcula su saldo despuÃ©s de descuentos e impuestos.
- Un item o cantidad ya pagada no puede incluirse en otro settlement activo o aprobado.
- Un pago parcial aprobado cambia la orden a `partially_paid`; un pago pendiente, rechazado o fallido no marca items como pagados.
- El cobro completo se bloquea cuando existen settlements parciales activos o pagos parciales aprobados; el saldo restante se liquida mediante un settlement final.
- Cada settlement puede pagarse con efectivo, tarjeta manual o varios mÃ©todos como pago mixto.
- El descuento global bÃ¡sico se distribuye de forma determinista entre items para conservar el total; el descuento colaborador/asociado permanece ligado al item.
- La propina simple puede asociarse al settlement/pago correspondiente, no liquida el saldo de productos y su suma debe coincidir con orden, caja y tickets.
- La orden solo cambia a pagada/cerrada cuando todos los items y el saldo de productos quedan liquidados.
- El ticket parcial no es CFDI: muestra selecciÃ³n pagada, pagos aplicados, descuentos, propina y saldo restante.
- Reintentar settlement, pago o ticket parcial no duplica allocations, cobros ni impresiÃ³n.

## 16. Caja, turnos y movimientos

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `cash_shifts` | Turno de caja | `id`, `tenant_id`, `branch_id`, `terminal_id`, `cashier_user_id`, `status`, `business_date`, `opened_at`, `closed_at`, `opening_amount` | Branch, Terminal, User | MVP | No global |
| `cash_movements` | Libro de caja | `cash_shift_id`, `movement_type`, `amount`, `currency`, `payment_id`, `order_id`, `reason`, `created_by_user_id`, `occurred_at` | Shift, Payment, Order, User | MVP | Append-only; correcciÃ³n por movimiento inverso |
| `cash_counts` | Conteo declarado | `cash_shift_id`, `count_type`, `declared_total`, `counted_by_user_id`, `counted_at` | Shift, User | MVP | Apertura, parcial o cierre |
| `cash_count_lines` | Conteo por mÃ©todo/denominaciÃ³n | `cash_count_id`, `payment_method_id`, `denomination`, `quantity`, `amount` | Count, Method | MVP | Denominaciones opcionales |
| `partial_cuts` | Corte sin cerrar turno | `cash_shift_id`, `sequence_number`, `expected_total`, `declared_total`, `difference`, `created_at` | Shift | MVP 2 | Turnos extendidos |
| `cash_differences` | Sobrante/faltante | `cash_shift_id`, `partial_cut_id`, `amount`, `reason`, `authorized_by_user_id`, `status` | Shift, Cut, User | MVP | AcciÃ³n sensible |
| `cash_shift_handoffs` | Transferencia de pendientes | `from_cash_shift_id`, `to_cash_shift_id`, `status`, `authorized_by_user_id`, `notes` | Dos Shifts, User | MVP 2 | Regla detallada pendiente de validaciÃ³n |
| `cash_shift_status_history` | Transiciones | `cash_shift_id`, `from_status`, `to_status`, `occurred_at`, `changed_by_user_id` | Shift, User | MVP | Reapertura auditada |

Constraints recomendados:

- Un turno abierto por terminal segÃºn la polÃ­tica operativa.
- Un cajero no abre turnos incompatibles simultÃ¡neos.
- Cierre exige conteo y conciliaciÃ³n requeridos.
- Reapertura no reescribe el cierre; crea transiciÃ³n y auditorÃ­a.
- Cambio de dÃ­a no cierra automÃ¡ticamente un turno 24/7.

## 17. Restaurante, mesas y canales de venta

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `restaurant_tables` | ConfiguraciÃ³n de mesa | `id`, `tenant_id`, `branch_id`, `physical_resource_id`, `capacity`, `status` | Resource | MVP | Uno a uno con recurso tipo mesa |
| `table_sessions` | OcupaciÃ³n persistente | `id`, `tenant_id`, `branch_id`, `restaurant_table_id`, `status`, `opened_by_user_id`, `opened_at`, `closed_at` | Table, User | MVP | Una activa por mesa |
| `table_session_orders` | Ã“rdenes de una sesiÃ³n | `table_session_id`, `order_id`, `attached_at`, `detached_at` | Session, Order | MVP | Permite uniÃ³n/divisiÃ³n futura sin perder historial |
| `table_transfers` | Cambio de mesa | `table_session_id`, `from_table_id`, `to_table_id`, `moved_by_user_id`, `moved_at`, `reason` | Session, Tables, User | MVP 2 | Movimiento avanzado con historial |
| `prechecks` | Precuenta emitida | `order_id`, `sequence_number`, `amount_snapshot`, `issued_by_user_id`, `issued_at`, `print_job_id` | Order, User, PrintJob | MVP | No cierra venta ni caja |
| `tips` | Propina simple registrada | `order_id`, `payment_id`, `tip_type`, `value`, `amount`, `created_by_user_id`, `created_at` | Order, Payment, User | MVP | Monto o porcentaje, visible en ticket/caja; reparto avanzado queda en MVP 2 |
| `delivery_details` | Datos de entrega | `order_id`, `delivery_status`, `recipient_name`, `address_snapshot`, `scheduled_at` | Order | Futuro | Canal delivery existe en MVP; logÃ­stica avanzada puede esperar |

Canales obligatorios en `sales_channels`:

- Mesa.
- Venta rÃ¡pida.
- Cargo a habitaciÃ³n.
- Delivery.
- Mostrador.
- Room service.

## 18. Centros de preparaciÃ³n, KDS y Expo

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `preparation_centers` | Cocina/barra/empaque configurable | `tenant_id`, `branch_id`, `area_id`, `code`, `name`, `operation_mode`, `status` | Branch, Area | MVP | Modos: KDS, impresora, ambos o registro |
| `preparation_routing_rules` | Enrutamiento de items | `preparation_center_id`, `product_id`, `product_variant_id`, `category_id`, `sales_channel_id`, `area_id`, `priority`, `status` | Center, Catalog, Channel, Area | MVP | Constraint: al menos un criterio; reglas mÃ¡s especÃ­ficas ganan |
| `kds_stations` | Pantalla KDS | `tenant_id`, `branch_id`, `device_id`, `code`, `name`, `status` | Branch, Device | MVP | Configurable por centro |
| `kds_station_centers` | Centros visibles en KDS | `kds_station_id`, `preparation_center_id`, `sort_order` | KDS, Center | MVP | Many-to-many |
| `expo_stations` | EstaciÃ³n Expo | `tenant_id`, `branch_id`, `device_id`, `code`, `name`, `status` | Branch, Device | MVP 1 preparado / MVP 2 operativo | Sin pantalla completa en MVP 1 |
| `expo_station_centers` | Centros consolidados | `expo_station_id`, `preparation_center_id` | Expo, Center | MVP 1 preparado / MVP 2 operativo | Define alcance futuro |
| `preparation_tickets` | Comanda lÃ³gica | `tenant_id`, `branch_id`, `order_id`, `preparation_center_id`, `status`, `queued_at`, `started_at`, `ready_at`, `released_at` | Order, Center | MVP | Existe aunque falle impresiÃ³n |
| `preparation_items` | Item preparado | `preparation_ticket_id`, `order_item_id`, `quantity`, `status`, `priority`, `started_at`, `ready_at` | Ticket, OrderItem | MVP | No duplica lÃ­nea vendida |
| `preparation_status_history` | Transiciones y temporizador | `preparation_item_id`, `from_status`, `to_status`, `changed_by_user_id`, `station_id`, `occurred_at` | Item, User, Station | MVP | Base de mÃ©tricas |
| `expo_batches` | Pedido consolidado en Expo | `expo_station_id`, `order_id`, `status`, `assembled_at`, `released_at` | Expo, Order | MVP 1 preparado / MVP 2 operativo | No se ejecuta flujo Expo en MVP 1 |
| `expo_batch_items` | Items incluidos | `expo_batch_id`, `preparation_item_id`, `status` | Batch, PrepItem | MVP 1 preparado / MVP 2 operativo | Vista futura del pedido |

Estados iniciales: nuevo/pendiente, en preparaciÃ³n, listo, en Expo, liberado y cancelado.

## 19. Hotel / PMS

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `room_types` | Tipo de habitaciÃ³n | `tenant_id`, `code`, `name`, `capacity`, `base_rate`, `status` | Tenant | MVP | Tarifas dinÃ¡micas avanzadas futuras |
| `room_rates` | Tarifa base configurable | `tenant_id`, `branch_id`, `room_type_id`, `currency`, `base_amount`, `extra_person_amount`, `included_occupancy`, `max_occupancy`, `max_extra_persons`, `tax_profile_id`, `status` | RoomType, Branch, TaxProfile | MVP | Equivale a tarifa base conocida; portable y sin revenue management |
| `hotel_statuses` | CatÃ¡logo de estados visuales | `tenant_id`, `branch_id`, `status_code`, `name`, `color_key`, `meaning`, `sort_order`, `status` | Tenant, Branch | MVP | Verde, verde bajito, blanco, amarillo, morado, rojo claro y turquesa como configuraciÃ³n, no hardcodeados |
| `rooms` | HabitaciÃ³n fÃ­sica | `tenant_id`, `branch_id`, `physical_resource_id`, `room_type_id`, `room_number`, `status` | Branch, Resource, RoomType | MVP | Unique branch + room_number |
| `room_features` | CaracterÃ­stica | `tenant_id`, `code`, `name` | Tenant | Futuro | Si el calendario/venta lo requiere |
| `room_feature_assignments` | CaracterÃ­sticas por habitaciÃ³n | `room_id`, `room_feature_id` | Room, Feature | Futuro | No necesario para PMS bÃ¡sico |
| `rate_plans` | Tarifa bÃ¡sica | `tenant_id`, `branch_id`, `room_type_id`, `code`, `name`, `currency`, `status` | RoomType, Branch | MVP | Base, no revenue management |
| `rate_plan_periods` | Vigencia de tarifa | `rate_plan_id`, `starts_on`, `ends_on`, `nightly_rate` | RatePlan | MVP | Fechas no superpuestas |
| `room_status_history` | Estado operativo | `room_id`, `from_status`, `to_status`, `changed_by_user_id`, `occurred_at`, `reason` | Room, User | MVP | OcupaciÃ³n, sucia, limpieza, mantenimiento |
| `room_blocks` | Bloqueo temporal | `room_id`, `block_type`, `starts_at`, `ends_at`, `reason`, `status` | Room | MVP | Mantenimiento o bloqueo operativo |

Una habitaciÃ³n no puede tener dos estancias activas. El estado actual se conserva en `rooms`; el historial explica cada transiciÃ³n.
Configuracion hotelera real MVP 1:

- `room_types` debe permitir documentar los tipos reales: Estandar, Queen, Doble, Diamante, Habitacion King, Habitacion Suite y Onix.
- La cantidad inicial conocida suma 13 habitaciones: Estandar 3, Queen 1, Doble 5, Diamante 1, King 1, Suite 1 y Onix 1.
- Las tarifas base conocidas son: Estandar 885.00, Queen 990.00, Doble 1100.00, Diamante 1600.00, Habitacion King 1600.00, Habitacion Suite 2100.00 y Onix pendiente de completar, sin bloquear Fase 0.
- Las reglas de ocupacion y persona extra deben quedar como configuracion portable por tipo de habitacion: maximos conocidos, cargo extra de 300.00 cuando aplique y limite de extras cuando exista.
- IVA 16%, impuesto por hospedaje 2%, check-in 2:00 PM y check-out 12:00 PM deben quedar como configuracion por tenant/sucursal, no como valores hardcodeados.
- Los estados visuales por color deben modelarse como catalogo/configuracion de estados visuales, no como valores hardcodeados.

- Misma caja general por sucursal, terminal, turno y cajero para hotel/restaurante; los reportes separan origen restaurante, hotel, cargos a habitacion, gastos y otros movimientos.
- Cortesia requiere PIN/autorizador y auditoria; salida anticipada cobra completo por defecto salvo excepcion autorizada con PIN; no show conserva anticipo si no cancela 48 horas antes bajo politica configurable.
- Onix queda como tipo pendiente de completar tarifa, ocupacion y amenidades, sin bloquear Fase 0; los numeros exactos de habitaciones son datos iniciales/seeding pendiente.

## 20. Reservas, estancias y huÃ©spedes

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `guests` | HuÃ©sped | `id`, `tenant_id`, `first_name`, `last_name`, `email`, `phone`, `status` | Reservations, Stays | MVP | Datos personales con acceso limitado |
| `guest_documents` | Documento de identidad | `guest_id`, `document_type`, `document_number_encrypted`, `country_code`, `expires_on` | Guest | Futuro/validaciÃ³n | MÃ­nimo necesario y protecciÃ³n reforzada |
| `reservations` | Reserva | `id`, `tenant_id`, `branch_id`, `reservation_number`, `primary_guest_id`, `status`, `arrival_date`, `departure_date`, `currency`, `estimated_total`, `deposit_required_amount`, `deposit_percentage`, `cancellation_deadline_at`, `cancellation_policy_code`, `no_show_policy_code` | Branch, Guest | MVP | Fechas validas; anticipo configurable sugerido 50%; cancelacion 48 horas y no show auditables |
| `reservation_rooms` | HabitaciÃ³n/tipo reservado | `reservation_id`, `room_type_id`, `room_id`, `rate_plan_id`, `adults`, `children`, `nightly_rate_snapshot`, `status` | Reservation, RoomType, Room, Rate | MVP | Room puede asignarse despuÃ©s |
| `reservation_guests` | HuÃ©spedes asociados | `reservation_id`, `guest_id`, `is_primary` | Reservation, Guest | MVP | AcompaÃ±antes |
| `reservation_status_history` | Transiciones | `reservation_id`, `from_status`, `to_status`, `occurred_at`, `changed_by_user_id`, `reason` | Reservation, User | MVP | CancelaciÃ³n/no-show auditable |
| `stays` | Estancia efectiva | `id`, `tenant_id`, `branch_id`, `reservation_id`, `room_id`, `primary_guest_id`, `status`, `checked_in_at`, `expected_checkout_at`, `checked_out_at` | Reservation, Room, Guest | MVP | Una activa por habitaciÃ³n |
| `stay_guests` | Ocupantes | `stay_id`, `guest_id`, `is_primary`, `checked_in_at`, `checked_out_at` | Stay, Guest | MVP | Vigencia individual |
| `stay_room_changes` | Cambio de habitaciÃ³n | `stay_id`, `from_room_id`, `to_room_id`, `changed_by_user_id`, `changed_at`, `reason` | Stay, Rooms, User | MVP | No sobrescribir historial |

Notas de compatibilidad:

- Los solapamientos de reserva se validan por transacciÃ³n con reglas portables; PostgreSQL futuro puede agregar optimizaciones sin cambiar el contrato.
- La ocupaciÃ³n real se protege mediante transacciÃ³n, locking y una regla de unicidad compatible; no depende de un Ã­ndice parcial exclusivo.
- Anticipos se registran en `payments` y `reservation_payment_allocations`; el porcentaje es configurable, con valor operativo inicial sugerido 50%.

## 21. Cargos a habitaciÃ³n

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `hospitality_folio_series` | Serie de folio hotelero | `tenant_id`, `branch_id`, `code`, `prefix`, `next_number`, `status` | Branch | MVP | No global |
| `hospitality_folios` | Cuenta de estancia | `id`, `tenant_id`, `branch_id`, `stay_id`, `series_id`, `folio_number`, `status`, `currency`, `balance` | Stay, Series | MVP | Equivale al concepto `hotel_folios`; una estancia puede tener uno o varios segÃºn futura regla |
| `room_charges` | Cargo al folio | `id`, `tenant_id`, `branch_id`, `hospitality_folio_id`, `stay_id`, `room_id`, `guest_id`, `order_id`, `charge_type`, `description_snapshot`, `amount`, `status`, `posted_at`, `idempotency_key` | Folio, Stay, Room, Guest, Order | MVP | Equivale al concepto `hotel_charges`; para restaurante, todas las relaciones indicadas son obligatorias |
| `room_charge_lines` | Detalle del cargo | `room_charge_id`, `order_item_id`, `description_snapshot`, `quantity`, `unit_amount`, `line_total` | Charge, OrderItem | MVP | Permite auditorÃ­a y factura mixta |
| `room_charge_status_history` | Transiciones | `room_charge_id`, `from_status`, `to_status`, `changed_by_user_id`, `occurred_at`, `reason` | Charge, User | MVP | AnulaciÃ³n con PIN/permiso |
| `folio_adjustments` | Ajuste del folio | `hospitality_folio_id`, `amount`, `adjustment_type`, `reason`, `authorized_by_user_id`, `occurred_at` | Folio, User | MVP | No editar cargos originales |
| `hotel_daily_reports` | Corte/reporte diario hotelero | `tenant_id`, `branch_id`, `business_date`, `cash_shift_id`, `prepared_by_user_id`, `cash_on_hand`, `total_cash`, `total_card`, `total_expenses`, `total`, `total_sales`, `status` | Branch, CashShift, User | MVP | Misma caja general por terminal/turno; reporte tipo Excel separado por origen: restaurante, hotel, cargos a habitacion, gastos y otros movimientos |
| `hotel_daily_report_lines` | Detalle del corte hotelero | `hotel_daily_report_id`, `origin_type`, `room_id`, `guest_id`, `reservation_id`, `stay_id`, `payment_id`, `order_id`, `concept`, `payment_method_snapshot`, `price`, `card_amount`, `command_number`, `expense_amount`, `amount` | Report, Room, Guest, Reservation, Stay, Payment, Order | MVP | Fecha/elaboro viven en encabezado; conserva concepto, origen, forma de pago, precio, cobro tarjeta, comanda, gastos e importe |

Reglas:

- Una orden de restaurante solo se carga a una estancia activa.
- `idempotency_key` y unique sobre `order_id` segÃºn regla evitan doble cargo.
- El cargo no crea un pago inmediato.
- El pago final se aplica al folio mediante `hospitality_payment_allocations`.
- No se requiere una tabla separada `hotel_payments` en MVP 1 si `payments`, `reservation_payment_allocations` y `hospitality_payment_allocations` cubren la relaciÃ³n con reserva, estancia, folio y caja.
- Check-out requiere saldo liquidado o una excepciÃ³n autorizada.

## 22. Limpieza y mantenimiento

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `housekeeping_tasks` | Tarea de limpieza | `tenant_id`, `branch_id`, `room_id`, `status`, `priority`, `assigned_to_user_id`, `assigned_at`, `started_at`, `finished_at`, `reviewed_at` | Room, User | MVP | DuraciÃ³n se mide, no se fija inicialmente |
| `housekeeping_task_events` | Historial de tarea | `housekeeping_task_id`, `event_type`, `from_status`, `to_status`, `user_id`, `occurred_at`, `notes` | Task, User | MVP | Append-only |
| `housekeeping_incidents` | Incidencia durante limpieza | `housekeeping_task_id`, `incident_type`, `description`, `reported_by_user_id`, `reported_at`, `status` | Task, User | MVP | Puede generar mantenimiento |
| `maintenance_tickets` | Incidencia de mantenimiento | `tenant_id`, `branch_id`, `room_id`, `area_id`, `status`, `priority`, `description`, `assigned_to_user_id`, `opened_at`, `resolved_at` | Room o Area, User | MVP | Constraint: room o area requerido |
| `maintenance_ticket_events` | Historial | `maintenance_ticket_id`, `from_status`, `to_status`, `user_id`, `occurred_at`, `notes` | Ticket, User | MVP | LiberaciÃ³n auditable |
| `room_priority_overrides` | Prioridad manual | `room_id`, `priority`, `reason`, `set_by_user_id`, `valid_until` | Room, User | MVP | Sugerencia automÃ¡tica puede calcularse |
| `room_priority_snapshots` | PuntuaciÃ³n sugerida | `room_id`, `score`, `factors_data`, `calculated_at` | Room | Futuro | Datos portables; crear si se necesita explicar el algoritmo |

Check-out genera o habilita tarea pendiente y cambia habitaciÃ³n a sucia. La secuencia limpieza â†’ revisiÃ³n â†’ disponible queda registrada.

## 23. FacturaciÃ³n / CFDI preparada

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `fiscal_profiles` | Datos fiscales del receptor | `tenant_id`, `customer_id`, `guest_id`, `rfc`, `legal_name`, `tax_regime_code`, `cfdi_use_code`, `fiscal_postal_code`, `status` | Customer/Guest | MVP preparado | At most one owner o perfil independiente segÃºn regla final |
| `fiscal_series` | Serie por sucursal/documento | `tenant_id`, `branch_id`, `document_type`, `code`, `prefix`, `next_number`, `status` | Branch | MVP preparado | No global |
| `fiscal_documents` | Documento fiscal interno | `id`, `tenant_id`, `branch_id`, `fiscal_profile_id`, `fiscal_series_id`, `folio_number`, `status`, `currency`, `subtotal`, `tax_total`, `total`, `issued_at`, `uuid_external` | Profile, Series | MVP preparado | `uuid_external` nulo hasta PAC |
| `fiscal_document_lines` | Conceptos facturados | `fiscal_document_id`, `description_snapshot`, `quantity`, `unit_amount`, `tax_amount`, `line_total`, `sat_product_code` | FiscalDocument | MVP preparado | CÃ³digos exactos se validan fiscalmente |
| `fiscal_document_orders` | Ã“rdenes incluidas | `fiscal_document_id`, `order_id`, `amount` | FiscalDocument, Order | MVP preparado | FK real |
| `fiscal_document_folios` | Folios hoteleros incluidos | `fiscal_document_id`, `hospitality_folio_id`, `amount` | FiscalDocument, Folio | MVP preparado | Soporta factura mixta |
| `fiscal_document_payments` | Pagos relacionados | `fiscal_document_id`, `payment_id`, `amount` | FiscalDocument, Payment | MVP preparado | Trazabilidad venta-pago-factura |
| `fiscal_status_history` | Estado fiscal | `fiscal_document_id`, `from_status`, `to_status`, `occurred_at`, `changed_by_user_id`, `provider_reference` | FiscalDocument, User | MVP preparado | Sin PAC real inicialmente |
| `fiscal_provider_attempts` | Solicitud/respuesta PAC | `fiscal_document_id`, `operation`, `status`, `request_snapshot`, `response_snapshot`, `attempted_at` | FiscalDocument | Futuro/PAC | Snapshot portable sanitizado; no secretos |
| `fiscal_files` | XML/PDF y comprobantes | `fiscal_document_id`, `file_type`, `storage_key`, `checksum`, `created_at` | FiscalDocument | Futuro/PAC | Almacenamiento cloud por definir |

La estructura fiscal se crea preparada, pero timbrado, cancelaciÃ³n y archivos reales esperan PAC y validaciÃ³n contable.

## 24. ImpresiÃ³n y trabajos de hardware

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `print_templates` | Plantilla versionada | `tenant_id`, `branch_id`, `document_type`, `name`, `version`, `status`, `template_body`, `effective_from` | Tenant, Branch | MVP | Branch puede ser nulo para default tenant |
| `printer_assignments` | Enrutamiento a impresora | `tenant_id`, `branch_id`, `terminal_id`, `preparation_center_id`, `sales_channel_id`, `document_type`, `device_id`, `priority`, `status` | Contexto, Device | MVP | Impresoras no globales |
| `hardware_jobs` | Cola comÃºn | `id`, `tenant_id`, `branch_id`, `terminal_id`, `hardware_agent_id`, `device_id`, `job_type`, `status`, `priority`, `idempotency_key`, `origin_type`, `origin_id`, `available_at`, `claimed_at`, `lease_expires_at`, `completed_at` | Agent, Device | MVP | `origin_type/id` es referencia tÃ©cnica auditada; dominios conservan FK al job cuando sea crÃ­tico |
| `hardware_job_attempts` | Intentos de ejecuciÃ³n | `hardware_job_id`, `attempt_number`, `status`, `started_at`, `finished_at`, `error_code`, `error_message`, `result_metadata` | HardwareJob | MVP | Append-only y sanitizado |
| `print_jobs` | ExtensiÃ³n de impresiÃ³n | `hardware_job_id`, `print_template_id`, `document_type`, `copies`, `payload_snapshot`, `render_checksum` | HardwareJob, Template | MVP | Snapshot portable del documento, no consulta cambiante |
| `drawer_commands` | Apertura de cajÃ³n | `hardware_job_id`, `cash_shift_id`, `reason`, `requested_by_user_id`, `authorized_by_user_id` | HardwareJob, Shift, Users | MVP | Separado del ticket |
| `hardware_job_status_history` | Transiciones de cola | `hardware_job_id`, `from_status`, `to_status`, `occurred_at`, `source` | HardwareJob | MVP | RecuperaciÃ³n y soporte |

Reglas:

- Laravel crea trabajos; el agente ejecuta.
- Venta o caja no se revierten por un fallo de impresiÃ³n.
- El agente puede conservar trabajo pendiente y reintentar.
- El job usa lease para evitar doble ejecuciÃ³n.
- Drivers y comandos especÃ­ficos quedan fuera del modelo central.

## 25. Tarjetas, llaves y control de acceso

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `access_credentials` | Credencial lÃ³gica | `id`, `tenant_id`, `credential_type`, `public_identifier_hash`, `status`, `valid_from`, `valid_until`, `metadata` | Tenant | MVP preparado | No guardar secreto fÃ­sico crudo sin necesidad |
| `room_keys` | Llave asignada | `access_credential_id`, `stay_id`, `room_id`, `guest_id`, `status`, `issued_at`, `revoked_at`, `replaced_key_id` | Credential, Stay, Room, Guest | MVP preparado | ReposiciÃ³n enlaza credencial anterior |
| `access_grants` | Permiso por Ã¡rea/horario | `access_credential_id`, `area_id`, `valid_from`, `valid_until`, `grant_type`, `status` | Credential, Area | MVP preparado | HuÃ©sped, limpieza, mantenimiento o maestra |
| `credential_events` | EmisiÃ³n, bloqueo y reposiciÃ³n | `access_credential_id`, `event_type`, `user_id`, `device_id`, `hardware_job_id`, `occurred_at`, `result` | Credential, User, Device, Job | MVP preparado | AuditorÃ­a lÃ³gica incluso sin encoder |
| `access_attempts` | Intentos permitidos/denegados | `tenant_id`, `branch_id`, `device_id`, `access_credential_id`, `area_id`, `result`, `occurred_at`, `provider_event_id` | Device, Credential, Area | Futuro/hardware | Depende de capacidad del proveedor |
| `lock_area_bindings` | Cerradura asignada | `device_id`, `area_id`, `room_id`, `status`, `active_from` | Device, Area, Room | Futuro/hardware | Proveedor no definido |
| `master_key_policies` | Alcance de llaves maestras | `tenant_id`, `name`, `area_scope_data`, `validity_rule`, `status` | Tenant | Futuro | Formato portable; solo tras validar operaciÃ³n |

El MVP registra ciclo lÃ³gico de la llave. La programaciÃ³n fÃ­sica, auditorÃ­a de cerradura y modo offline esperan proveedor, encoder y tipo de tarjeta.

## 26. PIN, biomÃ©trico y autorizaciones

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `user_pins` | PIN de autorizaciÃ³n rÃ¡pida | `tenant_user_id`, `pin_hash`, `status`, `failed_attempts`, `locked_until`, `rotated_at` | TenantUser | MVP | Nunca texto claro |
| `authorization_policies` | Acciones que requieren autorizaciÃ³n | `tenant_id`, `branch_id`, `permission_id`, `action_key`, `requires_pin`, `reason_required`, `status` | Tenant, Branch, Permission | MVP | Configurable |
| `authorization_grants` | AprobaciÃ³n de acciÃ³n crÃ­tica | `tenant_id`, `branch_id`, `terminal_id`, `cash_shift_id`, `action_key`, `resource_type`, `resource_id`, `requested_by_user_id`, `authorized_by_user_id`, `status`, `reason`, `expires_at`, `used_at` | Contexto, Users | MVP | Alcance corto y auditable |
| `pin_verification_attempts` | Intento de PIN | `tenant_user_id`, `terminal_id`, `action_key`, `result`, `occurred_at` | TenantUser, Terminal | MVP | No guardar PIN |
| `biometric_profiles` | Referencia lÃ³gica biomÃ©trica | `tenant_user_id`, `device_id`, `provider_subject_reference`, `biometric_type`, `status` | TenantUser, Device | Futuro | Preferir referencia, no plantilla |
| `biometric_sync_jobs` | SincronizaciÃ³n con equipo | `biometric_profile_id`, `hardware_job_id`, `status`, `last_error` | Profile, HardwareJob | Futuro | Proveedor/modelo pendientes |

Reglas:

- PIN de autorizaciÃ³n y PIN de acceso fÃ­sico son conceptos distintos.
- El PIN no sustituye sesiÃ³n ni permiso.
- `authorization_grants` relaciona solicitante, autorizador, acciÃ³n, recurso, terminal, turno, motivo y vigencia.
- Longitud, expiraciÃ³n, intentos y bloqueo requieren validaciÃ³n operativa.
- No almacenar plantillas biomÃ©tricas hasta resolver proveedor, seguridad y obligaciones legales.

## 27. AuditorÃ­a

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `audit_entries` | BitÃ¡cora inmutable | `id`, `tenant_id`, `branch_id`, `terminal_id`, `actor_user_id`, `authorized_by_user_id`, `event_type`, `subject_type`, `subject_id`, `occurred_at`, `reason`, `before_snapshot`, `after_snapshot`, `correlation_id` | Contexto y sujeto lÃ³gico | MVP | Append-only; snapshots portables y sanitizados |
| `security_events` | Login, bloqueo, revocaciÃ³n | `tenant_id`, `user_id`, `terminal_id`, `event_type`, `result`, `occurred_at`, `metadata` | User, Terminal | MVP | RetenciÃ³n reforzada |
| `outbox_messages` | Eventos pendientes de publicar | `id`, `tenant_id`, `event_type`, `aggregate_type`, `aggregate_id`, `payload`, `occurred_at`, `published_at`, `attempts` | Agregado lÃ³gico | MVP | Evita perder eventos post-commit |
| `idempotency_keys` | Resultado de solicitudes repetibles | `tenant_id`, `scope`, `key`, `request_hash`, `status`, `resource_type`, `resource_id`, `expires_at` | Recurso lÃ³gico | MVP | Unique tenant + scope + key |
| `data_change_reasons` | CatÃ¡logo de motivos | `tenant_id`, `domain`, `code`, `name`, `status` | Tenant | Futuro | Ãštil cuando operaciÃ³n estabilice motivos |

Auditar como mÃ­nimo:

- Login/logout y revocaciÃ³n.
- Apertura, cortes, movimientos, diferencias y cierre de caja.
- Descuentos, cancelaciones, reembolsos y anulaciones.
- Pago manual con tarjeta.
- CreaciÃ³n, modificaciÃ³n, aprobaciÃ³n o cancelaciÃ³n de settlement parcial.
- SelecciÃ³n de items, pagos parciales, allocations y emisiÃ³n/reimpresiÃ³n de ticket parcial.
- Check-in/check-out, cambio de habitaciÃ³n y cargo a folio.
- EmisiÃ³n/bloqueo de llave.
- PIN y autorizaciÃ³n crÃ­tica.
- Cambios de configuraciÃ³n y dispositivos.
- Trabajos de hardware y errores.
- PreparaciÃ³n/KDS cuando la transiciÃ³n afecte operaciÃ³n.

La auditorÃ­a no guarda contraseÃ±as, PIN, CVV, nÃºmeros completos de tarjeta ni plantillas biomÃ©tricas.

## 28. Reportes y vistas futuras

Los reportes iniciales deben leer tablas operativas normalizadas. Las vistas o proyecciones se crean despuÃ©s de estabilizar reglas y medir consultas.

| Tabla | PropÃ³sito | Campos clave | Relaciones | MVP/Futuro | Observaciones |
|---|---|---|---|---|---|
| `report_exports` | Solicitud y archivo generado | `tenant_id`, `branch_id`, `report_key`, `filters_data`, `status`, `requested_by_user_id`, `storage_key`, `completed_at` | Tenant, Branch, User | Futuro | Formato portable; no guardar datos sensibles |
| `projection_checkpoints` | Progreso de proyecciÃ³n | `projection_name`, `tenant_id`, `last_event_id`, `updated_at` | Outbox/Event | Futuro | Para reconstrucciÃ³n |
| `daily_sales_projections` | Resumen diario | `tenant_id`, `branch_id`, `business_date`, `channel_id`, `gross`, `discounts`, `taxes`, `net` | Branch, Channel | Futuro | Derivada, nunca fuente de verdad |
| `cash_shift_projections` | Resumen de turno | `cash_shift_id`, `expected`, `declared`, `difference`, `updated_at` | Shift | Futuro | Puede ser vista materializada |
| `occupancy_daily_projections` | OcupaciÃ³n por dÃ­a | `tenant_id`, `branch_id`, `stay_date`, `room_type_id`, `occupied`, `available` | Branch, RoomType | Futuro | Para calendario/BI |
| `device_health_projections` | Estado actual de dispositivos | `tenant_id`, `branch_id`, `device_id`, `last_status`, `last_seen_at` | Device | Futuro | Derivada de heartbeats/eventos |

Reportes MVP:

- Ventas por sucursal, terminal, canal, usuario y fecha.
- Caja por turno, cajero, terminal, movimientos y diferencias.
- Pagos por mÃ©todo, estado, referencia y conciliaciÃ³n.
- Restaurante, KDS y tiempos de preparaciÃ³n.
- Reservas, ocupaciÃ³n, estancia, limpieza y mantenimiento.
- Cargos a habitaciÃ³n y folios.
- Inventario y movimientos.
- Dispositivos, impresiÃ³n y errores.
- AuditorÃ­a.

## 29. Relaciones principales entre dominios

| Origen | RelaciÃ³n | Destino | Regla |
|---|---|---|---|
| Tenant | Tiene muchas | Branches | Todo contexto operativo desciende de tenant |
| Branch | Tiene muchas | Terminals, Areas, Warehouses, Rooms | No mezclar sucursales |
| Terminal | Origina | Orders, CashShifts, Payments, HardwareJobs | Solo cuando aplica |
| PhysicalResource | Se especializa como | RestaurantTable o Room | Uno a uno por tipo |
| Product | Tiene muchas | ProductVariants | Variante conserva identidad |
| ProductVariant | Aparece en | OrderItems, InventoryItems, Prices | Venta guarda snapshot |
| Order | Tiene muchas | OrderItems | Carrito persistente |
| Order | Se vincula con | TableSession | Canal mesa |
| Order | Genera | PreparationTickets | Items enrutados por centro |
| Order | Recibe | OrderPaymentAllocations | Pago inmediato |
| Order | Tiene | OrderSettlements | Cobros completos o parciales |
| OrderSettlement | Selecciona | OrderItems | Solo cantidades pendientes |
| OrderSettlement | Recibe | Payments | Efectivo, tarjeta manual o mixto |
| OrderSettlement | Genera | PartialPaymentTicket | Ticket parcial y saldo restante |
| Order | Genera | RoomCharge | Cargo diferido a estancia |
| Payment | Pertenece cuando aplica a | CashShift | SegÃºn mÃ©todo/canal |
| CashShift | Pertenece a | Branch, Terminal, Cashier | Nunca global |
| Reservation | Puede generar | Stay | Check-in |
| Stay | Ocupa | Room | Una activa por habitaciÃ³n |
| Stay | Tiene | HospitalityFolio | Cuenta hotelera |
| RoomCharge | Relaciona | Order, Stay, Room, Guest, Folio | Obligatorio para restaurante a habitaciÃ³n |
| PreparationCenter | Recibe | PreparationTickets | SegÃºn reglas configurables |
| KdsStation | Muestra | PreparationCenters | Many-to-many |
| ExpoStation | Consolida | PreparationCenters y Order | No borra historial |
| HardwareJob | Se ejecuta por | HardwareAgent y Device | Lease e idempotencia |
| PrintJob | Extiende | HardwareJob | ImpresiÃ³n desacoplada |
| RoomKey | Relaciona | Credential, Stay, Room, Guest | Vigencia y revocaciÃ³n |
| FiscalDocument | Relaciona | Orders, Folios y Payments | Trazabilidad fiscal |
| AuditEntry | Observa | Cualquier sujeto crÃ­tico | No modifica el sujeto |

### Flujo restaurante a habitaciÃ³n

1. `orders` conserva la venta y sus lÃ­neas.
2. Se valida `stays.status = active`.
3. `room_charges` vincula orden, estancia, habitaciÃ³n, huÃ©sped y folio.
4. La orden se cierra como cargo transferido, no como pago inmediato.
5. El folio acumula saldo.
6. En check-out, `payments` se asigna al folio.
7. CFDI preparado puede relacionar orden, folio y pagos.

## 30. Estados principales del sistema

| Entidad | Estados iniciales recomendados | Transiciones sensibles |
|---|---|---|
| Tenant | active, suspended, disabled | Suspender afecta acceso, no borra datos |
| Branch | active, inactive, maintenance | Inactivar requiere cerrar operaciÃ³n |
| Terminal | pending, active, offline, disabled | Pairing y desactivaciÃ³n auditados |
| HardwareAgent | pairing_pending, online, degraded, offline, updating, disabled | RevocaciÃ³n crÃ­tica |
| Device | pending, online, offline, error, disabled | No asumir conectividad |
| Order | draft, open, sent_to_preparation, partially_paid, paid, charged_to_room, cancelled, closed | Pago, cargo, cancelaciÃ³n y cierre |
| OrderItem | pending, routed, preparing, ready, released, cancelled | CancelaciÃ³n despuÃ©s de envÃ­o |
| Payment | pending, approved, rejected, cancelled, refunded, error | Approved requiere evidencia vÃ¡lida |
| BankTransaction | manual_recorded, pending, approved, rejected, cancelled, refunded, error | IntegraciÃ³n futura |
| CashShift | draft, open, suspended, closing, closed, audited, reopened | Cierre y reapertura con autorizaciÃ³n |
| TableSession | open, occupied, awaiting_payment, transferred, closed, cancelled | Una activa por mesa |
| PreparationItem | new, pending, preparing, ready, in_expo, released, cancelled | No borrar al liberar |
| ExpoBatch | pending, assembling, assembled, released, cancelled | LiberaciÃ³n auditable |
| Room | available, reserved, occupied, dirty, cleaning, inspection, maintenance, blocked | Check-out, limpieza y mantenimiento |
| Reservation | draft, confirmed, checked_in, cancelled, no_show, completed | Fechas y anticipo |
| Stay | pending_check_in, active, checkout_pending, checked_out, cancelled | Una activa por habitaciÃ³n |
| HospitalityFolio | open, partially_paid, paid, closed, disputed | Check-out requiere regla de saldo |
| RoomCharge | pending, posted, voided, settled | AnulaciÃ³n con permiso |
| HousekeepingTask | pending, assigned, in_progress, review, completed, cancelled | Tiempos medidos |
| MaintenanceTicket | open, assigned, in_progress, resolved, verified, closed, cancelled | LiberaciÃ³n de habitaciÃ³n |
| FiscalDocument | draft, prepared, pending_stamp, stamped, cancellation_pending, cancelled, error | PAC futuro |
| HardwareJob | queued, claimed, processing, succeeded, failed, retrying, cancelled, expired, manual_resolved | Lease y reintentos |
| AccessCredential | pending, active, blocked, lost, replaced, revoked, expired | Check-out y reposiciÃ³n |
| AuthorizationGrant | requested, approved, denied, used, expired, revoked | Uso Ãºnico o vigencia corta |

Regla: la columna `status` ofrece lectura rÃ¡pida; las tablas de historial conservan quiÃ©n, cuÃ¡ndo, desde quÃ© estado y por quÃ©.

## 31. Riesgos del modelo

| Riesgo | Impacto | MitigaciÃ³n |
|---|---|---|
| `tenant_id` opcional en operaciÃ³n | Fuga de datos | Obligatorio, FK, scoping y pruebas cruzadas |
| ConfiguraciÃ³n genÃ©rica excesiva | Repite `PosSetting` en JSON | Normalizar configuraciones centrales y limitar settings |
| Folio global | Colisiones y mala conciliaciÃ³n | Serie por tenant/sucursal/tipo |
| Caja inferida por estado | Pagos en turno incorrecto | `cash_shift_id` explÃ­cito |
| RelaciÃ³n polimÃ³rfica en dinero | PÃ©rdida de integridad | Tablas de allocation con FK reales |
| Snapshot insuficiente | HistÃ³ricos cambian con catÃ¡logo | Snapshot en lÃ­neas/documentos |
| Snapshot excesivo | DuplicaciÃ³n y datos sensibles | Lista mÃ­nima por dominio |
| Soft delete financiero | Registros desaparecen de reportes | AnulaciÃ³n/reverso e historial |
| Doble cobro/cargo | PÃ©rdida financiera | Idempotencia, unique y locking |
| Dos estancias activas | Sobreventa/ocupaciÃ³n incorrecta | Constraint parcial y transacciÃ³n |
| Dos turnos incompatibles | Cierres mezclados | Constraint parcial por terminal/polÃ­tica |
| JSON como modelo principal | Consultas dÃ©biles y migraciÃ³n difÃ­cil | Relaciones normalizadas y JSON portable solo para metadatos |
| Ãndices insuficientes | Lentitud por tenant/fecha | Ãndices compuestos basados en queries |
| Ãndices excesivos | Escrituras lentas | MediciÃ³n y revisiÃ³n por fase |
| Evento perdido | KDS, impresiÃ³n o inventario incompleto | Outbox transaccional |
| Hardware duplicado | ImpresiÃ³n/cajÃ³n/llave repetidos | Job idempotente y lease |
| Datos biomÃ©tricos prematuros | Riesgo legal y de seguridad | Solo referencias futuras y proveedor validado |
| PAC/banco acoplados al core | Reescritura al cambiar proveedor | Tablas internas + adaptadores/intentos |
| Estados no gobernados | Transiciones imposibles | CatÃ¡logo/check + historial |
| Acoplamiento a MySQL | MigraciÃ³n futura costosa | Evitar SQL/funciones exclusivas y probar portabilidad por mÃ³dulo |
| Reportes sobre datos inestables | Totales que no cuadran | Estabilizar libros y luego proyectar |
| Datos personales sin polÃ­tica | Riesgo de privacidad | MÃ­nimo dato, cifrado selectivo y control de acceso |
| MigraciÃ³n histÃ³rica completa | Arrastra deuda y duplicados | Mapeo, limpieza y conciliaciÃ³n antes de importar |

## 32. Tablas que deben existir desde MVP

La lista representa necesidad conceptual. No autoriza crear todas las migraciones en una sola fase.

| Grupo | Tablas obligatorias | Motivo |
|---|---|---|
| Tenant/sucursal | `tenants`, `tenant_modules`, `tenant_settings`, `tenant_branding`, `branches`, `branch_settings`, `branch_modules`, `branch_business_hours` | Scoping y configuraciÃ³n |
| Seguridad | `users`, `tenant_users`, `tenant_user_branches`, `roles`, `permissions`, `role_permissions`, `user_role_assignments`, `user_sessions` | Acceso configurable |
| Terminales/dispositivos | `terminals`, `terminal_settings`, `hardware_agents`, `agent_credentials`, `agent_heartbeats`, `devices`, `terminal_device_assignments`, `device_status_events` | Multi-terminal y agente |
| Ãreas/recursos | `areas`, `physical_resources`, `resource_status_history`, `area_device_assignments` | Restaurante, hotel y hardware |
| CatÃ¡logo | `product_categories`, `products`, `product_variants`, `modifier_groups`, `modifiers`, `product_modifier_groups`, `services`, `customers`, `tax_profiles`, `tax_rates`, `product_tax_profiles`, `price_lists`, `branch_price_lists`, `product_prices` | POS y PMS |
| Inventario bÃ¡sico | `warehouses`, `inventory_items`, `stock_balances`, `stock_movements`, `stock_adjustments`, `stock_adjustment_lines` | Existencias, entradas, salidas, ajustes |
| Ventas | `sales_channels`, `sales_folio_series`, `orders`, `sales_folios`, `order_items`, `order_item_modifiers`, `order_item_notes`, `order_item_status_history`, `order_item_cancellations`, `order_discounts`, `order_status_history`, `order_assignments`, `order_cancellations` | POS completo y carrito persistente |
| Pagos | `payment_methods`, `payments`, `order_payment_allocations`, `order_settlements`, `order_settlement_items`, `order_settlement_payments`, `order_item_payment_allocations`, `partial_payment_tickets`, `hospitality_payment_allocations`, `reservation_payment_allocations`, `bank_transactions`, `payment_refunds`, `payment_status_history`, `payment_reconciliations`, `payment_reconciliation_lines` | Pago completo, parcial por items, mixto, propina simple y tarjeta manual |
| Caja | `cash_shifts`, `cash_movements`, `cash_counts`, `cash_count_lines`, `cash_differences`, `cash_shift_status_history` | Caja base por terminal/turno/cajero; cortes parciales y handoff esperan MVP 2 |
| Restaurante | `restaurant_tables`, `table_sessions`, `table_session_orders`, `prechecks`, `tips` | Mesa, venta rÃ¡pida, descuentos bÃ¡sicos y propina simple |
| PreparaciÃ³n | `preparation_centers`, `preparation_routing_rules`, `kds_stations`, `kds_station_centers`, `preparation_tickets`, `preparation_items`, `preparation_status_history` | KDS bÃ¡sico; Expo queda solo preparado para MVP 2 |
| PMS | `room_types`, `room_rates`, `hotel_statuses`, `rooms`, `rate_plans`, `rate_plan_periods`, `room_status_history`, `room_blocks`, `guests`, `reservations`, `reservation_rooms`, `reservation_guests`, `reservation_status_history`, `stays`, `stay_guests`, `stay_room_changes` | Hotel desde primera version |
| Folio/cargos | `hospitality_folio_series`, `hospitality_folios`, `room_charges`, `room_charge_lines`, `room_charge_status_history`, `folio_adjustments`, `hotel_daily_reports`, `hotel_daily_report_lines` | Restaurante a habitacion y corte diario hotelero |
| Limpieza/mantenimiento | `housekeeping_tasks`, `housekeeping_task_events`, `housekeeping_incidents`, `maintenance_tickets`, `maintenance_ticket_events`, `room_priority_overrides` | Flujo operativo hotelero |
| Fiscal preparado | `fiscal_profiles`, `fiscal_series`, `fiscal_documents`, `fiscal_document_lines`, `fiscal_document_orders`, `fiscal_document_folios`, `fiscal_document_payments`, `fiscal_status_history` | Estructura lista, sin PAC |
| Hardware/impresiÃ³n | `print_templates`, `printer_assignments`, `hardware_jobs`, `hardware_job_attempts`, `print_jobs`, `drawer_commands`, `hardware_job_status_history` | Cola y agente local |
| Acceso preparado | `access_credentials`, `room_keys`, `access_grants`, `credential_events` | Ciclo lÃ³gico de llaves |
| PIN/autorizaciÃ³n | `user_pins`, `authorization_policies`, `authorization_grants`, `pin_verification_attempts` | Acciones sensibles |
| AuditorÃ­a/integraciÃ³n | `audit_entries`, `security_events`, `outbox_messages`, `idempotency_keys` | Trazabilidad y entrega confiable |

â€œMVP preparadoâ€ significa que existe la estructura lÃ³gica y la relaciÃ³n de datos, no que la integraciÃ³n fÃ­sica o fiscal estÃ© activa.

## 33. Tablas que pueden quedar para fases posteriores

| Dominio | Tablas futuras | CondiciÃ³n para crearlas |
|---|---|---|
| Tenant | `business_units` | Multi-negocio requiera unidad distinta de sucursal |
| Inventario | `suppliers`, `purchase_orders`, `purchase_order_lines`, `recipes`, `recipe_items`, `waste_records`, `stock_transfers`, `inventory_reservations`, `cost_layers` | Compras, recetas, mermas, traspasos o costeo aprobados |
| Restaurante/delivery | `delivery_details`, `delivery_routes`, `delivery_providers` | LogÃ­stica delivery real |
| Hotel avanzado | `room_features`, `room_feature_assignments`, `seasonal_rates`, `rate_restrictions`, `channel_manager_mappings` | Tarifas dinÃ¡micas/channel manager |
| Limpieza | `room_priority_snapshots` | Se requiera explicar o analizar el algoritmo |
| Fiscal/PAC | `fiscal_provider_attempts`, `fiscal_files`, `fiscal_cancellation_requests` | PAC y almacenamiento definidos |
| Banco | `bank_provider_accounts`, `bank_settlement_batches`, `bank_webhook_events` | IntegraciÃ³n automÃ¡tica definida |
| Accesos fÃ­sicos | `access_attempts`, `lock_area_bindings`, `master_key_policies`, `encoder_profiles` | Cerraduras, encoder y tarjetas definidos |
| BiomÃ©trico | `biometric_profiles`, `biometric_sync_jobs`, `biometric_events` | Marca, modelo, API y decisiÃ³n legal aprobados |
| Reporting | `report_exports`, `projection_checkpoints`, `daily_sales_projections`, `cash_shift_projections`, `occupancy_daily_projections`, `device_health_projections` | Datos estables y necesidad de rendimiento |
| MigraciÃ³n | `legacy_import_batches`, `legacy_id_mappings`, `legacy_import_errors` | Alcance de migraciÃ³n aprobado |
| Plataforma | `plans`, `subscriptions`, `billing_accounts` | Modelo comercial SaaS definido |

No se crean tablas futuras â€œpor si acasoâ€. Cada una requiere una regla, pantalla, integraciÃ³n o criterio de aceptaciÃ³n aprobado.

## 34. Conclusiones

El modelo recomendado separa claramente identidad, tenant, sucursal, terminal, catÃ¡logo, ventas, pagos, caja, restaurante, preparaciÃ³n, PMS, inventario, fiscal, hardware, acceso y auditorÃ­a.

Las decisiones centrales son:

- UUID ordenable para entidades operativas, con estrategia final confirmada antes de migraciones.
- MySQL en MVP 1 y PostgreSQL futuro, con `decimal` para dinero exacto.
- Foreign keys, timestamps, estados string/catÃ¡logos y soft deletes solo donde aplique.
- Sin JSONB, enums nativos cerrados, Ã­ndices parciales ni funciones exclusivas del motor en MVP 1.
- Tenant obligatorio y sucursal/terminal explÃ­citas cuando aplican.
- ConfiguraciÃ³n, impresoras y folios con alcance; nunca globales.
- Orden `draft/open` como carrito persistente.
- Caja por terminal, turno y cajero.
- Pagos y sus allocations con relaciones verificables.
- Split payment bÃ¡sico con settlements, items pagados/pendientes, pagos parciales y tickets parciales auditables.
- Cargo a habitaciÃ³n relacionado con orden, estancia, habitaciÃ³n, huÃ©sped y folio.
- KDS/Expo y centros de preparaciÃ³n configurables.
- ImpresiÃ³n y hardware como trabajos idempotentes para agente local.
- PIN y auditorÃ­a desde el MVP.
- CFDI, llaves y biomÃ©trico preparados sin inventar proveedor.

DA POS solo sirve como referencia funcional. Atlas Core no copia caja global, `PosSetting::first()`, `tenant_id` nulo, sesion del navegador como estado operativo, SQL legado o especifico del motor ni impresion directa desde Laravel.

Antes de crear Laravel o migraciones debe ejecutarse Fase 0 tecnica para validar este modelo portable y el stack local: PHP, Composer, Node, NPM, MySQL, Laravel, Inertia y Vue, sin fijar versiones sin revisar ambiente. En hotel quedan como datos pendientes no bloqueantes: tarifa de Onix, ocupacion maxima de Onix, amenidades de Onix y numeros exactos de habitaciones/seeding. Ya quedan cerradas las reglas de caja compartida con reportes separados por origen, anticipo configurable, cortesia con PIN, salida anticipada con cobro completo por defecto y excepcion por PIN, y no show configurable a 48 horas. El siguiente paso tecnico no es generar SQL: es revisar entidades, relaciones, cardinalidades, restricciones y alcance de Fase 0.



