# 10. Estructura Técnica Laravel

> **Decision arquitectonica vigente (2026-07-12).** La presentacion principal
> se implementa con Laravel Blade, Tailwind CSS, Vite y JavaScript puntual.
> `routes/web.php` entrega controladores que retornan vistas en
> `resources/views`. Las secciones que describen Inertia/Vue se conservan solo
> como antecedente historico y no son normativas para la implementacion actual.
> No se implementan sidebar ni modulos funcionales durante la preparacion del
> baseline limpio.

### Convencion frontend normativa

```text
resources/views/
|-- layouts/
|-- components/
|-- partials/
|-- auth/
|-- panel/
|-- pos/
|-- cash/
|-- hotel/
|-- kds/
|-- catalog/
|-- inventory/
|-- reports/
|-- settings/
|-- security/
`-- audit/

resources/js/
|-- app.js
|-- bootstrap.js
|-- shared/        # helpers visuales o tecnicos reutilizables, sin negocio
`-- screens/        # solo cuando una pantalla requiera JavaScript puntual
```

- Las vistas reales viven en `resources/views` y son renderizadas por controladores.
- `resources/js` no contiene paginas ni layouts; solo comportamiento progresivo.
- Tailwind se compila desde `resources/css/app.css` mediante Vite.
- Las reglas de negocio permanecen fuera de Blade y JavaScript.
- El panel temporal no autoriza dashboard, sidebar ni modulos funcionales.

### Reconstruccion local segura

La preparacion y reconstruccion completa de la base local se realiza mediante:

```powershell
php artisan atlas:db:rebuild --force
```

El comando solo opera con `APP_ENV=local`, `DB_CONNECTION=mysql` y
`DB_DATABASE=atlas_core`. Requiere `--force`, crea exclusivamente `atlas_core`
si no existe con `utf8mb4`/`utf8mb4_unicode_ci` y luego delega en
`migrate:fresh --seed`. No ejecuta `DROP DATABASE`, no acepta nombres de base
dinamicos y redacta credenciales en mensajes de error.

### Assets locales, SweetAlert2 y flujo Vite

Las dependencias frontend se instalan con NPM y se compilan localmente mediante
Vite. No se permiten CDN para librerías de ejecución: una terminal POS, hotelera
o de caja debe conservar sus assets aunque no tenga acceso a Internet.

SweetAlert2 es la base visual aprobada para alertas, confirmaciones y toasts. Su
configuración compartida vive en `resources/js/shared/alerts.js`; no contiene
reglas de negocio. `app.js` y `app.css` permanecen como entradas globales
mínimas. Cada pantalla conserva su lógica en `resources/js/screens/` e importa
los helpers compartidos cuando necesite mostrar feedback.

Flujo recomendado durante desarrollo local, en dos terminales:

```powershell
# Terminal 1
cd C:\pos-hotel-platform\src
php artisan serve --host=127.0.0.1 --port=8000

# Terminal 2
cd C:\pos-hotel-platform\src
npm.cmd run dev
```

Mientras `npm.cmd run dev` está activo, Laravel detecta `public/hot` y carga los
assets desde el servidor Vite con recarga automática. Para generar los assets
locales finales se usa:

```powershell
npm.cmd run build
```

Si los cambios no se reflejan:

1. Confirmar si se está trabajando con `npm.cmd run dev` o con `public/build`;
   no mezclar ambos flujos durante una misma prueba.
2. Si Vite está apagado y `public/hot` sigue presente, confirmar que no exista un
   proceso Vite activo y eliminar solo ese archivo: `Remove-Item -LiteralPath public/hot`.
3. Para cambios de Blade, configuración o rutas, ejecutar
   `php artisan optimize:clear` cuando exista caché desactualizada.
4. Hacer hard reload con `Ctrl + F5` o activar DevTools → Network →
   Disable cache durante la prueba.
5. Para una verificación final reproducible, detener Vite, confirmar que
   `public/hot` no esté activo, ejecutar build y recargar desde `public/build`.

`public/hot` nunca debe borrarse mientras el servidor Vite que lo creó continúe
activo. Este flujo es exclusivamente local y no modifica la configuración de
producción.

## 1. Objetivo del documento

Definir la estructura técnica interna recomendada para el futuro sistema Laravel de la plataforma hotel + restaurante + POS, sin crear todavía el proyecto, migraciones, dependencias ni código de aplicación.

Este documento convierte la arquitectura objetivo y las decisiones funcionales ya aprobadas en una guía concreta de organización: dominios, capas, carpetas, rutas, controladores, casos de uso, frontend Inertia/Vue, PWA, colas, permisos, PostgreSQL y agente local de hardware.

La propuesta parte de los documentos `00` a `09` y mantiene la siguiente trazabilidad:

| Documento base | Aporte incorporado en esta estructura |
|---|---|
| `00-indice-general.md` | Dirección general: plataforma nueva, modular, API-first, PWA touch, PostgreSQL y agente local |
| `01-inventario-sistema-actual.md` | Inventario de POS, caja, pagos, cocina/KDS, reportes, catálogos, seguridad e impresión que sirve como referencia funcional |
| `02-reglas-negocio-actuales.md` | Flujos que deben preservarse conceptualmente: orden, variantes, split payment, caja, cocina, tickets y reportes |
| `03-diagnostico-arquitectura-actual.md` | Problemas que la nueva estructura debe evitar: controladores y JS grandes, configuración global, caja global, SQL específico e impresión directa |
| `04-arquitectura-objetivo.md` | Límites por dominio, API-first, estado operativo en backend, PWA touch, eventos, colas y agente local |
| `05-requerimientos-plataforma-hotel-pos.md` | Alcance funcional de restaurante, PMS, caja, pagos, CFDI, accesos, dispositivos, auditoría y multi-negocio |
| `06-menu-modulos-submenus.md` | Superficies de interfaz, módulos visibles, roles, acciones críticas y separación entre operación, administración, configuración y seguridad |
| `07-integraciones-hardware.md` | Contrato cloud/local, trabajos de hardware, estados, reintentos, pairing, seguridad y auditoría del agente |
| `08-roadmap-desarrollo.md` | Orden técnico: núcleo, tenant/sucursal/terminal, seguridad, catálogos, caja/pagos, POS, PMS, KDS, hardware, inventario y reportes |
| `09-preguntas-pendientes.md` | Decisiones cerradas de stack y MVP, además de dependencias pendientes de proveedor o validación operativa |

Alcance de este documento:

- Define una arquitectura base recomendada, no una estructura ya implementada.
- Usa nombres conceptuales de carpetas, clases y contratos para fijar responsabilidades.
- No define todavía tablas definitivas, migraciones, endpoints finales ni paquetes concretos.
- No selecciona proveedor cloud, PAC, terminal bancaria, impresoras, encoder, cerraduras ni biométrico.
- No autoriza copiar código del sistema actual.

## 2. Principios técnicos

| Principio | Aplicación obligatoria |
|---|---|
| Modular por dominios | Cada área de negocio tiene límites, lenguaje, casos de uso y dependencias explícitas |
| Monolito modular inicial | Un solo proyecto Laravel y un solo despliegue backend en el MVP, con módulos internos bien separados |
| API-first | Toda operación crítica debe existir como caso de uso reutilizable y tener contrato API cuando sea consumida por POS, PWA, KDS, agente o futuras apps |
| Inertia/Vue como interfaz | Panel y pantallas operativas usan Inertia + Vue sin duplicar reglas de negocio en el navegador |
| Estado operativo en backend | Orden, carrito persistente, turno de caja, estancia, pago, comanda y trabajo de hardware no dependen de la sesión o memoria del navegador |
| Contexto explícito | Tenant, sucursal, terminal, usuario y turno se validan en cada operación crítica cuando apliquen |
| Seguridad por acción | Menú visible no equivale a autorización; middleware, Policies y permisos protegen cada caso de uso |
| Transacciones consistentes | Ventas, pagos, caja, cargos y cambios de estado definen límites transaccionales claros |
| Idempotencia | Cobros, cargos a habitación, cierres y trabajos de hardware deben tolerar reintentos sin duplicarse |
| Eventos después de persistir | Otros dominios reaccionan a hechos confirmados; no se emiten efectos externos antes de confirmar la transacción |
| Hardware desacoplado | Laravel registra intención y estado; el agente local ejecuta la acción física |
| PostgreSQL desde el inicio | Consultas, tipos, índices y restricciones se diseñan para PostgreSQL, sin heredar SQL MySQL |
| Auditoría desde el núcleo | Acciones sensibles, transiciones, autorizaciones y errores dejan trazabilidad inmutable |
| Lecturas separadas de escrituras | Queries y read models pueden optimizar paneles y reportes sin contaminar reglas de escritura |
| Proveedor detrás de contratos | PAC, banco, cerraduras, encoder, biométrico e impresión se integran mediante adaptadores reemplazables |
| Fallo visible | Una impresora, agente o proveedor fallido produce un estado consultable; no una excepción invisible ni pérdida de operación |
| Evolución por fases | La estructura admite el MVP definido sin implementar por anticipado integraciones aún no verificadas |

Reglas de frontera:

- Un controlador no contiene reglas de negocio ni consultas complejas.
- Un Model no coordina flujos entre dominios.
- Un componente Vue no decide saldos, permisos, impuestos, estados de caja o disponibilidad hotelera.
- Un dominio no consulta tablas privadas de otro dominio para ejecutar una escritura.
- `Reporting` y `Audit` observan a otros dominios; los dominios operativos no deben depender de ellos para completar su regla principal.
- `Printing` y `Device` reciben trabajos o eventos; `Sales`, `Cash`, `Hospitality` y `Fulfillment` no llaman drivers físicos.
- Los datos de la sesión HTTP identifican al usuario, pero no representan caja abierta, orden activa, terminal operativa ni estancia.

## 3. Arquitectura elegida

La arquitectura elegida es:

**Monolito modular Laravel por dominios + API-first + Inertia/Vue + PWA touch + agente local de hardware.**

No se proponen microservicios para el MVP. Los dominios se despliegan juntos, pero sus límites internos deben permitir extraer una integración o proceso en el futuro sin reescribir toda la aplicación.

### Vista de capas

| Capa | Uso | Qué contiene | Qué no debe contener |
|---|---|---|---|
| Presentación Inertia/Vue | Panel, POS, hotel, caja, KDS y configuración | Pages, Layouts, Components, Modules, composables y estado visual | Reglas de saldo, autorización, impuestos, caja o disponibilidad |
| HTTP Web | Entregar páginas Inertia y navegación autenticada | Controladores Web delgados, props y respuestas Inertia | Casos de uso duplicados, SQL o acceso a hardware |
| HTTP API | Contratos para PWA, futuras apps y agente | Controladores API, Requests, Resources, autenticación y versionado | Reglas de dominio, plantillas visuales o drivers |
| Aplicación | Ejecutar un caso de uso | Actions, DTOs/Data, transacciones, coordinación por contratos | Detalles de Vue, HTTP, drivers o consultas ad hoc |
| Dominio | Proteger reglas y estados | Models, Policies, eventos, Services de dominio, invariantes | Dependencia de UI, sesión de navegador o proveedor físico |
| Consultas | Resolver lecturas y tableros | Queries, filtros, proyecciones y read models | Cambios de estado o efectos externos |
| Infraestructura | Conectar tecnología y proveedores | Repositorios cuando sean necesarios, adaptadores PAC/banco/hardware, persistencia | Decisiones funcionales del negocio |
| Asíncrona | Diferir y reintentar trabajo | Events, Listeners, Jobs, colas, outbox y políticas de reintento | Confirmar como exitoso algo que aún no ocurrió |
| Agente local | Ejecutar hardware de sucursal | Pairing, polling/recepción de trabajos, adaptadores, spool y reporte de resultados | Crear ventas, aprobar pagos por sí mismo o sustituir al backend |
| PostgreSQL | Persistir estado confiable | Datos operativos, restricciones, índices, auditoría y trabajos | Estado temporal exclusivo del navegador |

### Flujo general

1. La interfaz Inertia/Vue o un consumidor API envía una intención.
2. El middleware resuelve identidad y contexto de tenant, sucursal y terminal.
3. Un Request valida forma y datos básicos.
4. El controlador invoca una Action con un objeto Data.
5. La Action verifica Policies, ejecuta reglas y controla la transacción.
6. Los Models y Services de dominio protegen invariantes.
7. Se persiste el cambio y se registran eventos de dominio.
8. Después de confirmar la transacción, Listeners o Jobs actualizan KDS, impresión, inventario, reportes o auditoría.
9. La respuesta se transforma mediante Resource o props Inertia.
10. Si existe hardware, el backend crea un trabajo y el agente local reporta su resultado posteriormente.

### Contexto operativo común

Las operaciones críticas deben recibir un contexto validado, no valores libres enviados por la pantalla:

- Tenant activo.
- Sucursal activa.
- Terminal autorizada cuando la operación nace en un dispositivo operativo.
- Usuario autenticado.
- Turno de caja abierto cuando el canal requiere cobro por caja.
- Zona horaria y moneda efectivas.
- Módulos habilitados para tenant/sucursal.
- Permisos y, cuando aplique, autorización adicional por PIN.

## 4. Estructura general de carpetas

La siguiente estructura es una idea base. Los nombres pueden ajustarse antes de crear Laravel, pero no deben perderse los límites indicados.

```text
app/
├── Application/
│   ├── Context/
│   ├── Contracts/
│   └── Workflows/
├── Domains/
│   ├── Identity/
│   ├── Tenant/
│   ├── Branch/
│   ├── Device/
│   ├── Catalog/
│   ├── Sales/
│   ├── Payments/
│   ├── Cash/
│   ├── Restaurant/
│   ├── Hospitality/
│   ├── Fulfillment/
│   ├── Inventory/
│   ├── Access/
│   ├── Printing/
│   ├── Fiscal/
│   ├── Reporting/
│   └── Audit/
├── Http/
│   ├── Middleware/
│   └── Shared/
├── Infrastructure/
│   ├── Persistence/
│   ├── Providers/
│   ├── Realtime/
│   └── Observability/
├── Providers/
└── Support/
    ├── Database/
    ├── Exceptions/
    ├── Idempotency/
    └── ValueObjects/

bootstrap/
config/
database/
├── factories/
├── migrations/
└── seeders/

resources/
├── css/
├── js/
└── views/

routes/
├── web.php
├── api.php
├── agent.php
└── domains/
    ├── web/
    └── api/

tests/
├── Architecture/
├── Feature/
├── Integration/
├── Unit/
└── Support/
```

Criterios:

- `app/Domains` concentra negocio, no utilidades genéricas.
- `app/Application/Workflows` se reserva para coordinaciones reales entre varios dominios, por ejemplo liquidar una orden y registrar sus efectos; no debe convertirse en una segunda carpeta de Services globales.
- `app/Infrastructure` contiene adaptadores concretos y detalles técnicos reemplazables.
- `app/Support` debe ser pequeño. No se permite mover ahí lógica difícil de ubicar solo para evitar decidir su dominio.
- `app/Http` conserva middleware y piezas HTTP compartidas; los controladores específicos viven con su dominio.
- `resources/js/Modules` refleja capacidades de negocio, no archivos gigantes por pantalla.
- `tests/Architecture` verifica límites y dependencias; `Feature` prueba casos de uso y contratos HTTP; `Integration` prueba PostgreSQL, colas y adaptadores; `Unit` prueba reglas puras.
- La estructura de `database` se define aquí solo como ubicación futura. Este documento no crea ni autoriza migraciones.

## 5. Dominios principales

| Dominio | Responsabilidad | Entidades | Services | Actions | Eventos | Depende de | No debe depender de |
|---|---|---|---|---|---|---|---|
| Identity | Usuarios, credenciales, sesiones, roles, permisos y autorizaciones PIN | User, Role, Permission, UserSession, AuthorizationGrant | PermissionResolver, PinAuthorizationService | CreateUser, AssignRole, AuthorizeSensitiveAction, RevokeSession | UserCreated, RoleAssigned, SensitiveActionAuthorized, SessionRevoked | Tenant, Branch | Sales, Cash, Vue, sesión como estado operativo |
| Tenant | Empresa, módulos activos, branding y reglas base | Tenant, BusinessUnit, ModuleSubscription, TenantSetting | ModuleAvailabilityService, SettingResolver | CreateTenant, EnableModule, UpdateBranding | TenantCreated, ModuleEnabled, TenantSettingChanged | Ninguno de negocio | POS, PMS, hardware |
| Branch | Sucursales, áreas físicas, pisos, recursos y configuración heredable | Branch, Area, PhysicalResource, BranchSetting | OperationalContextResolver, SettingInheritanceService | CreateBranch, RegisterArea, AssignPhysicalResource | BranchCreated, AreaRegistered, ResourceAssigned | Tenant | Sales, Payments, Printing |
| Device | Terminales, agentes y dispositivos registrados | Terminal, Device, HardwareAgent, DeviceBinding, Heartbeat | PairingService, DeviceStatusService | RegisterTerminal, PairAgent, BindDevice, RevokeAgent | TerminalRegistered, AgentPaired, DeviceOffline, AgentRevoked | Tenant, Branch, Identity | Sales, Cash, drivers dentro de Laravel |
| Catalog | Productos, variantes, modificadores, servicios, precios e impuestos configurables | Product, ProductVariant, ModifierGroup, Service, Price, TaxProfile, Customer | PricingService, TaxCalculationService | CreateProduct, ChangePrice, ConfigureModifier, AssignTax | ProductCreated, PriceChanged, TaxProfileChanged | Tenant, Branch | Orders concretas, pagos, impresoras |
| Sales | Orden genérica, items, totales, canales, folios y ciclo de venta | Order, OrderItem, SalesChannel, SaleFolio, Discount | OrderTotalsService, DiscountService, FolioService | CreateOrder, AddOrderItem, ApplyDiscount, CancelOrder, CloseOrder | OrderCreated, ItemAdded, OrderPriced, OrderCancelled, OrderClosed | Catalog, Branch, Identity | Drivers, PAC, interfaz Vue, Reporting |
| Restaurant | Flujo restaurante, mesas, cuentas, precuenta, propina y operación de piso | TableServiceSession, TableAssignment, Precheck, Tip | TableAvailabilityService, RestaurantOrderService | OpenTableOrder, MoveTable, SplitTableAccount, GeneratePrecheck, AddTip | TableOrderOpened, TableChanged, PrecheckGenerated, TipAdded | Sales, Catalog, Branch | Hospitality internals, Printing físico |
| Payments | Obligaciones, pagos, desglose por método, tarjeta manual, reembolso y conciliación | Payment, PaymentAllocation, PaymentMethod, BankTransaction, Refund | PaymentAllocationService, ReconciliationService | RegisterPayment, CaptureManualCardPayment, SplitPayment, RefundPayment, VoidPayment | PaymentRegistered, PaymentApproved, PaymentRejected, PaymentRefunded | Sales, Hospitality por contrato, Cash por contrato, Identity | Impresora, controlador, proveedor sin adaptador |
| Cash | Turnos, fondo, movimientos, cortes, diferencias y cierre por terminal/cajero | CashShift, CashMovement, PartialCut, CashCount, CashDifference | CashBalanceService, ShiftReconciliationService | OpenCashShift, RegisterCashMovement, CreatePartialCut, CloseCashShift, ReopenCashShift | CashShiftOpened, CashMovementRecorded, PartialCutCreated, CashShiftClosed | Branch, Device, Identity | Caja global, navegador, Printing físico |
| Hospitality | Habitaciones, tipos, tarifas básicas, reservas, huéspedes, estancias, folios y cargos | Room, RoomType, Rate, Guest, Reservation, Stay, HospitalityFolio, RoomCharge | AvailabilityService, StayBalanceService, RoomPriorityService | CreateReservation, CheckIn, PostRoomCharge, CheckOut, ChangeRoom | ReservationCreated, GuestCheckedIn, RoomChargePosted, GuestCheckedOut, RoomStateChanged | Catalog, Branch, Payments por contrato, Identity | Restaurant internals, cerraduras físicas |
| Fulfillment | Centros de preparación, comandas, KDS, Expo y estados de preparación | PreparationCenter, PreparationTicket, PreparationItem, KdsStation, ExpoBatch | RoutingService, PreparationTimingService | RouteOrderItems, StartPreparation, MarkItemReady, AssembleAtExpo, ReleaseOrder | ItemsRouted, PreparationStarted, ItemReady, OrderAssembled, OrderReleased | Sales, Catalog, Branch, Device | Payments, PAC, impresoras físicas |
| Inventory | Existencias, entradas, salidas y ajustes básicos por sucursal/almacén | StockItem, StockBalance, StockMovement, Warehouse, StockAdjustment | StockAvailabilityService, StockMovementService | ReceiveStock, IssueStock, AdjustStock, RecordSaleConsumption | StockReceived, StockIssued, StockAdjusted, LowStockDetected | Catalog, Branch, Identity | POS UI, pagos, costeo avanzado no aprobado |
| Access | Llaves/tarjetas lógicas, vigencias, reposiciones, PIN de acceso y permisos por área | AccessCredential, RoomKey, AccessGrant, AccessAttempt | AccessEligibilityService, CredentialLifecycleService | IssueRoomKey, ReplaceRoomKey, RevokeCredential, GrantAreaAccess | CredentialIssued, CredentialRevoked, AccessGranted, AccessDenied | Hospitality, Identity, Branch, Device | SDK específico, biometría física sin proveedor |
| Printing | Documentos imprimibles, plantillas versionadas, enrutamiento y trabajos de impresión | PrintableDocument, PrintTemplate, PrintJob, PrintAttempt | PrintRoutingService, TemplateRenderingService | QueuePrintJob, RetryPrintJob, RedirectPrintJob, CancelPrintJob | PrintJobQueued, PrintJobSucceeded, PrintJobFailed | Device y contratos de origen | Drivers Windows, caja o venta como dependencia inversa |
| Fiscal | Clientes fiscales, series, folios, documentos y estado CFDI preparado | FiscalProfile, FiscalSeries, FiscalDocument, FiscalRelation | FiscalDocumentService, TaxDocumentValidationService | PrepareFiscalDocument, RequestStamping, RequestCancellation, ResendFiscalDocument | FiscalDocumentPrepared, FiscalDocumentStamped, FiscalCancellationRequested | Sales, Hospitality, Payments, Tenant, Branch | PAC concreto fuera de adaptador, Vue |
| Reporting | Lecturas consolidadas, paneles, exportaciones y conciliaciones consultables | ReadModel, ReportDefinition, ExportRequest | ReportProjectionService, ExportService | BuildProjection, RequestExport, RebuildReadModel | ProjectionUpdated, ExportCompleted, ExportFailed | Eventos y contratos de lectura de todos los dominios | Escrituras operativas, control de transacciones |
| Audit | Bitácora inmutable de acciones, cambios, autorizaciones y errores | AuditEntry, AuditSubject, SecurityEvent | AuditRecorder, ChangeSnapshotService | RecordAuditEntry, RecordSecurityEvent | AuditRecorded, SecurityEventRecorded | Eventos, Identity y contexto operativo | Cambiar estado de negocio, UI, proveedores |

### Reglas de dependencia

- `Tenant`, `Branch` e `Identity` forman el contexto base.
- `Device` conoce su sucursal y terminal; no conoce cómo se calcula una venta.
- `Sales` no confirma pagos, mueve caja, imprime ni timbra.
- `Payments` registra y asigna dinero; no cambia por acceso directo el estado interno de una orden o estancia. Comunica el resultado por contrato o evento.
- `Cash` controla el turno y sus movimientos; no es propietario de la orden ni del pago bancario.
- `Restaurant` extiende la operación de venta sin convertir `Sales` en un módulo exclusivo de mesas.
- `Hospitality` es un dominio propio. No es una tabla adicional dentro de POS.
- `Fulfillment` representa preparación y entrega; KDS y Expo son interfaces de este dominio.
- `Inventory`, `Printing`, `Fiscal`, `Reporting` y `Audit` reaccionan a hechos confirmados sin bloquear innecesariamente la transacción principal.
- Las dependencias entre dominios se expresan mediante Contracts, objetos Data, Queries o Events; no mediante controladores ni acceso arbitrario a tablas ajenas.

## 6. Estructura interna por dominio

No todos los dominios necesitan todas las carpetas desde el primer día. Se crea una carpeta cuando existe una responsabilidad real, no para llenar una plantilla.

```text
app/Domains/{Domain}/
├── Models/
├── Actions/
├── Services/
├── Data/
├── Events/
├── Listeners/
├── Jobs/
├── Policies/
├── Queries/
├── Contracts/
├── Controllers/
│   ├── Api/
│   └── Web/
├── Requests/
│   ├── Api/
│   └── Web/
├── Resources/
├── Enums/
├── Exceptions/
└── Support/
```

| Carpeta | Responsabilidad | Regla |
|---|---|---|
| Models | Estado persistente, relaciones locales e invariantes cercanas a la entidad | No coordina varios dominios ni consume HTTP |
| Actions | Un caso de uso con verbo claro y límite transaccional | Una entrada Data, un resultado explícito, autorización y efectos controlados |
| Services | Cálculo o política de dominio reutilizable | No sirve como contenedor genérico de métodos |
| Data | Entrada/salida tipada entre HTTP, Actions, Jobs y Contracts | No consulta base de datos ni decide permisos |
| Events | Hechos de negocio en pasado | Solo se publican cuando el cambio que describen está confirmado |
| Listeners | Reacciones desacopladas a eventos | Deben ser idempotentes cuando exista reintento |
| Jobs | Trabajo asíncrono reintentable | Conserva contexto, idempotencia y política de fallo |
| Policies | Autorización sobre recurso y acción | Usa usuario, contexto y permiso; no sustituye reglas de negocio |
| Queries | Lecturas, filtros y proyecciones | No modifica entidades |
| Contracts | Interfaces estables entre dominios o proveedores | No filtra detalles del adaptador concreto |
| Controllers | Traducción HTTP hacia Actions o Queries | Delgado, sin reglas ni SQL |
| Requests | Validación de transporte y normalización básica | No calcula totales ni consulta múltiples dominios |
| Resources | Forma de respuesta API | No decide qué operación es válida |
| Enums | Estados y categorías cerradas del dominio | Evitar strings libres para estados críticos |
| Exceptions | Errores de negocio significativos | Deben traducirse de forma uniforme a HTTP/UI |
| Support | Utilidades realmente privadas del dominio | No debe convertirse en cajón de sastre |

Ejemplo conceptual de separación para un cobro:

- `Payments/Requests` valida monto, método y referencia recibidos.
- `Payments/Actions/RegisterPayment` ejecuta el caso de uso.
- `Payments/Services/PaymentAllocationService` distribuye el monto.
- `Payments/Models/Payment` conserva estado y referencias.
- `Payments/Events/PaymentRegistered` comunica el hecho.
- `Cash` reacciona si corresponde registrar efecto en el turno.
- `Audit` registra actor, contexto y resultado.
- `Printing` puede crear un recibo.
- Ninguna de esas piezas abre directamente el cajón o imprime.

## 7. Separación API / Web / Blade

API-first no significa duplicar la lógica entre endpoints API y controladores Blade. La regla vive debajo de HTTP y puede ser invocada desde cualquiera de los dos adaptadores.

| Superficie | Responsabilidad | Autenticación prevista | Respuesta |
|---|---|---|---|
| Web/Blade | Navegación, vistas y formularios del panel | Sesión web segura | Vista Blade, redirect o errores de formulario |
| API v1 | Operaciones consumibles por PWA desacoplada, futuras apps y clientes autorizados | Mecanismo API definido para cada cliente | Resources JSON versionados |
| API agente | Heartbeat, claim de trabajos, resultados, errores y versión del agente | Credencial de dispositivo revocable | JSON técnico limitado |
| Integraciones externas | Webhooks PAC, banco u otros proveedores cuando existan | Firma/credencial del proveedor | Acuse idempotente |

Reglas:

- Las Actions y Queries son las mismas para Web e API.
- Los controladores Web devuelven vistas Blade; los controladores API devuelven Resources.
- Las props de una página no se convierten en una descarga indiscriminada de todo el dominio.
- Operaciones críticas como cobro, cierre, cancelación, check-in, check-out y cargo a habitación deben tener contratos estables e idempotencia.
- La API se versiona desde `v1`; versionar no obliga a duplicar código interno.
- La autenticación web identifica usuario y sesión. Tenant, sucursal y terminal se resuelven y validan por contexto, no se aceptan ciegamente desde campos ocultos.
- El agente usa identidad de dispositivo, no una sesión de empleado.
- Las futuras APK con Capacitor u otra tecnología consumen los mismos casos de uso y contratos; no dependen de Blade, DOM o atributos `data-*`.
- No se usa la sesión del navegador para guardar el carrito como única copia, la caja abierta, el turno, la mesa activa o el estado de una impresión.

## 8. Referencia historica Vue/Inertia (no normativa)

El arbol siguiente documenta la alternativa descartada. No debe recrearse
`resources/js/Pages`, layouts Vue, componentes Vue ni un segundo sistema de
vistas. La convencion Blade normativa se encuentra al inicio de este documento.

```text
resources/js/
├── app.js
├── bootstrap/
├── Layouts/
│   ├── Admin/
│   ├── Operational/
│   ├── Kiosk/
│   └── Kds/
├── Pages/
│   ├── Panel/
│   ├── Restaurant/
│   ├── Hotel/
│   ├── POS/
│   ├── Cash/
│   ├── KDS/
│   ├── Catalog/
│   ├── Inventory/
│   ├── Reports/
│   ├── Configuration/
│   └── Security/
├── Components/
│   ├── Base/
│   ├── Feedback/
│   ├── Forms/
│   ├── Navigation/
│   └── Tables/
├── Modules/
│   ├── Identity/
│   ├── Tenant/
│   ├── Branch/
│   ├── Device/
│   ├── Catalog/
│   ├── Sales/
│   ├── Payments/
│   ├── Cash/
│   ├── Restaurant/
│   ├── Hospitality/
│   ├── Fulfillment/
│   ├── Inventory/
│   ├── Access/
│   ├── Printing/
│   ├── Fiscal/
│   ├── Reporting/
│   └── Audit/
├── Composables/
├── Stores/
├── Services/
├── Pwa/
└── Support/
```

Responsabilidades:

| Carpeta | Uso | No debe contener |
|---|---|---|
| Layouts | Sidebar, header, modo kiosco, shell KDS y contexto visible | Reglas de permisos como única defensa |
| Pages | Composición de una ruta Inertia | Lógica extensa compartida o acceso físico |
| Components/Base | Controles visuales reutilizables | Conocimiento de órdenes, habitaciones o pagos |
| Modules | Componentes y lógica de presentación de un dominio | Reglas que cambien saldos o estados sin backend |
| Composables | Comportamientos de UI reutilizables | Estado operativo que deba sobrevivir al dispositivo |
| Stores | Estado visual temporal y caché de interfaz | Fuente de verdad de caja, orden, pago, estancia o KDS |
| Services | Cliente HTTP, realtime, notificaciones y capacidades del navegador | Cálculos de negocio definitivos |
| Pwa | Registro, manifest, ciclo de actualización y conectividad | Cola offline de ventas o cobros |
| Support | Formato de fechas, moneda y utilidades visuales | Servicios de negocio genéricos |

Reglas frontend:

- Las páginas son pequeñas y componen módulos.
- POS, Cash y KDS no se implementan como un único archivo JavaScript.
- Los estados críticos recibidos del backend incluyen identificador y versión cuando exista riesgo de concurrencia.
- La UI puede calcular una vista previa, pero el backend vuelve a calcular y valida el resultado definitivo.
- El header operativo muestra tenant/empresa, sucursal, terminal, usuario, turno, conexión, agente local y alertas.
- El tema base será oscuro, elegante y touch; el branding configurable se limita a logo, nombre, color de acento y datos empresariales.
- Los permisos controlan visibilidad para mejorar UX, pero la autorización final siempre ocurre en backend.

## 9. Estructura PWA touch

La PWA será la primera superficie instalable para POS, tablets, celulares y KDS. La APK Android queda como empaquetado posterior, no como requisito del MVP.

Componentes conceptuales:

```text
resources/js/Pwa/
├── Install/
├── Connectivity/
├── Updates/
├── Notifications/
├── CachePolicy/
└── DeviceContext/

public/
├── manifest
└── pwa-assets/
```

La forma y nombres finales dependerán de la herramienta PWA seleccionada al crear el proyecto. Esta estructura no implica instalarla todavía.

### Modos operativos

| Modo | Uso | Layout |
|---|---|---|
| Admin | Configuración, seguridad, catálogos y reportes | Sidebar colapsable + header |
| POS kiosco | Venta touch con foco en productos y carrito | Sin navegación administrativa |
| POS tablet | Grid adaptable y carrito lateral o deslizable | Controles grandes |
| POS celular | Búsqueda rápida y carrito inferior/deslizable | Flujo compacto |
| KDS | Tarjetas por centro de preparación | Horizontal, temporizadores y estados |
| Expo | Consolidación de centros y liberación | Pedido completo y avance por items |
| Recepción | Calendario, habitaciones, reservas y check-in/out | Escritorio/tablet responsive |
| Limpieza/mantenimiento | Asignaciones, inicio, fin e incidencias | Flujo móvil guiado |

### Política offline

- La PWA puede cachear shell, iconos y activos estáticos.
- Puede mostrar el último estado visual solo como referencia claramente marcada.
- Ventas, cobros, caja, hotel, cargos, inventario y facturación requieren conexión al backend.
- Al perder conexión, se bloquean mutaciones críticas y se informa qué operación no fue enviada.
- No se crea una segunda base de datos operativa en el navegador.
- El único componente autorizado para conservar y reintentar trabajo offline es el agente local para tareas de hardware ya registradas o recibidas.
- Una reconexión no debe reenviar una mutación crítica sin clave de idempotencia.

## 10. Estructura del agente local de hardware

El agente local es un proceso independiente del runtime web de Laravel. Puede vivir en un proyecto o paquete separado cuando se elija su tecnología, pero debe obedecer un contrato definido por el backend.

Estructura lógica propuesta:

```text
hardware-agent/
├── Core/
│   ├── AgentIdentity/
│   ├── Pairing/
│   ├── Heartbeat/
│   ├── WorkClaiming/
│   ├── LocalSpool/
│   └── ResultReporting/
├── Adapters/
│   ├── Printers/
│   ├── CashDrawer/
│   ├── BankTerminal/
│   ├── Encoder/
│   ├── Locks/
│   └── Biometric/
├── Security/
├── Configuration/
├── Logging/
└── Updates/
```

No se define todavía lenguaje, framework, instalador ni sistema operativo final.

### Contrato backend/agente

| Capacidad | Responsabilidad del backend | Responsabilidad del agente |
|---|---|---|
| Pairing | Emitir vínculo revocable con tenant/sucursal/terminal | Completar vínculo y guardar credencial segura |
| Heartbeat | Registrar versión, estado y último contacto | Reportar salud y dispositivos disponibles |
| Claim | Ofrecer trabajos autorizados con lease | Reclamar solo trabajos compatibles |
| Ejecución | Mantener intención, payload mínimo y dispositivo objetivo | Ejecutar adaptador físico |
| Resultado | Validar transición y conservar auditoría | Reportar éxito, fallo, error e información técnica permitida |
| Reintento | Definir política, límite y próxima ejecución | Conservar spool local y reintentar cuando corresponda |
| Revocación | Desactivar agente/token/dispositivo | Rechazar trabajo al perder autorización |

Estados mínimos de trabajo:

- `queued`.
- `claimed`.
- `processing`.
- `succeeded`.
- `failed`.
- `retrying`.
- `cancelled`.
- `expired`.
- `manual_resolved`.

Reglas obligatorias:

- Cada trabajo tiene identificador idempotente, tenant, sucursal, agente/dispositivo objetivo, origen, prioridad, intentos y fechas.
- El agente no puede reclamar trabajos de otro tenant o sucursal.
- Un lease vencido permite recuperación controlada, no ejecución duplicada silenciosa.
- Logs locales no deben almacenar datos bancarios, PIN, biometría ni datos personales innecesarios.
- La captura manual de tarjeta se registra en `Payments`; no se presenta como integración automática.
- Impresión y apertura de cajón son trabajos separados, aunque una operación pueda coordinarlos.
- KDS continúa como registro operativo aunque una impresora falle.
- Los adaptadores de PAC, banco, encoder, cerraduras y biométrico no se implementan hasta definir proveedor real.
- Laravel nunca llama directamente a impresoras Windows, USB, TCP/IP local, cajón, encoder, cerradura o biométrico.

## 11. Convenciones de nombres

| Elemento | Convención | Ejemplo conceptual |
|---|---|---|
| Dominio | Singular, PascalCase y lenguaje de negocio | `Hospitality`, `Fulfillment`, `Cash` |
| Model | Singular, PascalCase | `CashShift`, `PreparationTicket` |
| Tabla | Plural, `snake_case` | `cash_shifts`, `preparation_tickets` |
| Clave foránea | Singular + `_id` | `tenant_id`, `branch_id`, `terminal_id` |
| Action | Verbo imperativo + objeto | `CloseCashShift`, `PostRoomCharge` |
| Service | Sustantivo de política/cálculo + `Service` | `OrderTotalsService` |
| Query | Intención de lectura + `Query` | `OpenOrdersQuery`, `OccupancyCalendarQuery` |
| Event | Hecho en pasado | `PaymentRegistered`, `GuestCheckedIn` |
| Job | Trabajo imperativo | `ProcessPrintJob`, `RebuildSalesProjection` |
| Listener | Reacción explícita | `CreateKitchenTicketsAfterOrderSent` |
| Request | Acción + `Request` | `CloseCashShiftRequest` |
| Resource | Entidad o vista + `Resource` | `OrderResource`, `CashShiftResource` |
| Data/DTO | Caso de uso + `Data` | `RegisterPaymentData` |
| Policy | Model o recurso + `Policy` | `OrderPolicy`, `RoomKeyPolicy` |
| Permiso | Dominio.recurso.acción | `cash.shifts.close`, `sales.orders.cancel` |
| Ruta API | Sustantivos plurales y versión | `/api/v1/...` |
| Ruta de comando | Recurso + acción de estado cuando REST no basta | `/.../{id}/close`, `/.../{id}/check-in` |
| Cola | Área técnica o prioridad | `payments`, `hardware`, `printing`, `reports` |

Reglas adicionales:

- Elegir un solo idioma para nombres técnicos. Se recomienda inglés para clases, carpetas, tablas y eventos; español para etiquetas de UI y documentación operativa.
- No reutilizar nombres ambiguos como `Manager`, `Helper`, `CommonService` o `GeneralController`.
- Los estados críticos usan Enum o catálogo controlado, no strings dispersos.
- `Hotel` se usa en navegación; `Hospitality` se usa como dominio técnico para abarcar reserva, estancia, huésped, habitación y folio.
- `Restaurant` representa experiencia y flujo de servicio; `Sales` conserva la orden común.
- `KDS` y `Expo` son superficies de `Fulfillment`, no dominios aislados.
- La estrategia de identificadores se define antes de migraciones y se aplica consistentemente; este documento no impone UUID, ULID o secuencia.

## 12. Organización de rutas

Estructura conceptual:

```text
routes/
├── web.php
├── api.php
├── agent.php
└── domains/
    ├── web/
    │   ├── panel.php
    │   ├── restaurant.php
    │   ├── hospitality.php
    │   ├── cash.php
    │   └── configuration.php
    └── api/
        ├── identity.php
        ├── catalog.php
        ├── sales.php
        ├── payments.php
        ├── cash.php
        ├── hospitality.php
        ├── fulfillment.php
        ├── inventory.php
        └── devices.php
```

Reglas:

- `routes/web.php` registra navegación Inertia y carga archivos por dominio.
- `routes/api.php` concentra el grupo versionado `v1` y carga rutas API por dominio.
- `routes/agent.php` expone únicamente pairing, heartbeat, trabajos y resultados del agente.
- Autenticación, contexto de tenant/sucursal/terminal, módulo habilitado y permisos se aplican por grupos coherentes.
- Una ruta operativa no queda pública solo porque su pantalla sea un KDS.
- No usar `Route::resource` de forma indiscriminada si expone acciones no implementadas o no autorizadas.
- Los nombres de ruta reflejan dominio y acción.
- Los endpoints de cobro, cierre, reembolso, cargo a habitación y trabajos de hardware requieren idempotencia.
- Los webhooks externos se separan de rutas de usuario y validan firma, proveedor y repetición.
- No se construye un nuevo `routes/web.php` monolítico.

## 13. Organización de controladores

Los controladores se ubican junto al dominio:

```text
app/Domains/Sales/Controllers/
├── Api/
└── Web/
```

Un controlador puede:

- Recibir un Request.
- Obtener el contexto ya resuelto.
- Construir o recibir un objeto Data.
- Invocar una Action o Query.
- Transformar el resultado con Resource o respuesta Inertia.
- Traducir errores conocidos a la respuesta correspondiente.

Un controlador no puede:

- Calcular totales, impuestos, propinas, saldos o diferencias.
- Abrir o cerrar transacciones manuales dispersas.
- Consultar varias tablas para implementar una regla.
- Cambiar Models de distintos dominios directamente.
- Resolver permisos solo con condicionales de rol.
- Imprimir, abrir cajón o invocar SDKs.
- Formatear plantillas de ticket o CFDI.
- Acumular muchos casos de uso en un `PosSaleController`, `CashController` o `ReportController` grande.

Se prefieren controladores pequeños por recurso o intención. La cantidad de controladores no es un problema si cada uno tiene una responsabilidad clara y comparte Actions en lugar de duplicar reglas.

## 14. Organización de Actions y Services

### Actions

Una Action representa un caso de uso completo:

- Tiene nombre de verbo y objeto.
- Recibe Data y contexto explícito.
- Autoriza la acción.
- Revalida invariantes.
- Define el límite de transacción.
- Coordina Models, Services y Contracts.
- Registra eventos y auditoría.
- Devuelve un resultado definido.

Ejemplos conceptuales:

- `Sales/Actions/AddOrderItem`.
- `Payments/Actions/RegisterPayment`.
- `Cash/Actions/CloseCashShift`.
- `Hospitality/Actions/CheckIn`.
- `Hospitality/Actions/PostRoomCharge`.
- `Fulfillment/Actions/ReleaseOrder`.
- `Printing/Actions/QueuePrintJob`.

### Services

Un Service se usa para una política o cálculo de dominio que:

- No pertenece naturalmente a una sola entidad.
- Se reutiliza en más de una Action.
- Tiene entradas y salidas claras.
- No depende de HTTP o Vue.

Ejemplos conceptuales:

- Cálculo de totales de orden.
- Asignación de pagos a saldos.
- Disponibilidad de habitación.
- Enrutamiento a centro de preparación.
- Herencia de configuración tenant → sucursal → terminal.

### Workflows

`app/Application/Workflows` coordina procesos que atraviesan varios dominios, por ejemplo:

- Cobrar una orden y reflejar el pago en el turno.
- Cargar una orden de restaurante a una estancia.
- Ejecutar check-out, liquidar saldo y revocar credenciales.

El Workflow usa contratos y Actions públicas de cada dominio. No modifica directamente Models privados de varios dominios.

No se permite:

- Un `PosService`, `HotelService` o `GeneralService` con decenas de responsabilidades.
- Services estáticos como acceso global a configuración.
- Actions que reciban el Request HTTP completo.
- Duplicar la misma regla en Action, controlador y componente Vue.

## 15. Organización de Models y Policies

### Models

- Cada Model tiene un dominio propietario.
- Las relaciones internas del dominio pueden expresarse directamente.
- Relaciones entre dominios se mantienen mínimas y se consumen por IDs, Contracts o Queries cuando el acoplamiento pueda crecer.
- Los estados críticos tienen transiciones válidas.
- Las eliminaciones de datos operativos sensibles se sustituyen por cancelación, revocación o anulación auditable.
- Tenant y sucursal forman parte de las entidades críticas cuando corresponda.
- La configuración no se resuelve mediante un único `first()` global.
- Los totales históricos conservan snapshots necesarios para no cambiar cuando se edita el catálogo.

### Policies

Las Policies responden si el actor puede ejecutar una acción sobre un recurso y contexto:

- Permiso granular.
- Tenant del actor y del recurso.
- Sucursal permitida.
- Terminal autorizada cuando aplique.
- Estado actual del recurso.
- Módulo habilitado.
- Requisito de autorización adicional por PIN.

La Policy no reemplaza una regla funcional. Por ejemplo, puede permitir que un gerente intente cerrar caja; la Action todavía valida que el turno esté abierto y que los conteos sean válidos.

Reglas multi-tenant:

- Ninguna consulta operativa usa `tenantId = 1`.
- No se confía solo en un parámetro enviado por el cliente.
- El contexto efectivo se resuelve una vez y se propaga.
- Las Queries, Actions, Jobs y eventos conservan el contexto necesario.
- Deben existir pruebas que intenten acceso cruzado entre tenants y sucursales.

## 16. Organización de Events, Jobs y Queues

### Events

Los eventos describen hechos confirmados:

- `OrderSentToPreparation`.
- `PaymentRegistered`.
- `CashShiftClosed`.
- `GuestCheckedIn`.
- `RoomChargePosted`.
- `PreparationItemReady`.
- `PrintJobFailed`.

Un evento incluye:

- Identificador único.
- Tipo y versión.
- Entidad origen.
- Tenant y sucursal.
- Actor y terminal cuando apliquen.
- Fecha/hora.
- Correlation ID y causation ID.
- Payload mínimo necesario.

### Jobs

Los Jobs ejecutan trabajo diferible:

- Crear o entregar trabajos de impresión.
- Procesar respuestas de proveedor.
- Actualizar proyecciones de reportes.
- Enviar documentos o notificaciones.
- Reintentar integraciones.
- Reconstruir una proyección.

Reglas:

- Los efectos asíncronos se despachan después del commit.
- Para eventos críticos se recomienda un patrón outbox o mecanismo equivalente que evite perder el evento entre base de datos y cola.
- Cada Job declara intentos, backoff, timeout y condición de fallo definitivo.
- Los Jobs son idempotentes.
- Un Job no asume que el usuario HTTP sigue conectado.
- El contexto de tenant/sucursal no se toma de una sesión web.
- Un Job fallido queda visible, auditable y reintentable con permiso.

### Colas sugeridas

| Cola | Uso | Prioridad |
|---|---|---|
| `payments` | Confirmaciones o integraciones de pago futuras | Crítica |
| `hardware` | Comandos generales del agente | Alta |
| `printing` | Tickets, comandas, caja y recibos | Alta |
| `fiscal` | Timbrado, cancelación y consulta PAC futura | Alta |
| `projections` | Read models y paneles | Media |
| `reports` | Exportaciones y cálculos pesados | Media |
| `notifications` | Correo y avisos no críticos | Baja |

El nombre final de colas y su infraestructura se definen al crear el proyecto. La separación conceptual sí debe conservarse.

## 17. Organización de Requests, Resources y DTOs

| Pieza | Responsabilidad | Ejemplo conceptual | No debe hacer |
|---|---|---|---|
| Request | Validar forma, tipos, presencia y formato de entrada HTTP | Monto presente, referencia con longitud válida | Calcular saldo o consultar cinco dominios |
| Data/DTO | Transportar datos tipados entre capas | Datos para registrar pago o check-in | Acceder a DB, sesión o contenedor |
| Resource | Presentar salida API estable | Orden con items y estados permitidos | Ejecutar queries o autorizar |
| Inertia Props Builder | Preparar datos de una página | Filtros, catálogos y resumen inicial | Cambiar estado de negocio |
| Query Result | Representar una lectura optimizada | Fila de reporte o tarjeta KDS | Convertirse en Model mutable |

Reglas:

- API y Web pueden tener Requests distintos si su transporte cambia, pero convergen en el mismo Data.
- Los Data no exponen Models a consumidores externos.
- Los Resources evitan filtrar columnas internas, secretos o datos de otro tenant.
- Fechas, dinero, estados y referencias externas tienen formato consistente.
- Los errores de validación, conflicto, autorización e idempotencia tienen respuesta uniforme.
- Los filtros de reportes se encapsulan en objetos de criterios o Queries, no en controladores extensos.

## 18. Organización de permisos y roles

Los roles son configurables desde Seguridad; no se codifican como el único mecanismo de autorización.

Roles iniciales sugeridos:

- SuperAdmin.
- Admin.
- Gerente.
- Cajero.
- Mesero.
- Recepción.
- Limpieza.
- Mantenimiento.
- Cocina / KDS.
- Auditor / Contador.
- Soporte técnico.

Estructura lógica:

| Concepto | Función |
|---|---|
| Permission | Capacidad estable y granular del sistema |
| Role | Conjunto configurable de permisos |
| UserRole | Asignación de rol con alcance de tenant/sucursal |
| DirectGrant | Excepción explícita y auditable cuando se permita |
| Policy | Evaluación del permiso sobre un recurso concreto |
| ModuleAvailability | Valida que el módulo esté activo |
| AuthorizationGrant | Autorización adicional temporal para una acción sensible |

Áreas de permisos:

- `sales.orders.*`.
- `restaurant.tables.*`.
- `payments.*`.
- `cash.shifts.*`.
- `hospitality.reservations.*`.
- `hospitality.stays.*`.
- `fulfillment.kds.*`.
- `inventory.*`.
- `access.credentials.*`.
- `printing.jobs.*`.
- `fiscal.documents.*`.
- `devices.*`.
- `reports.*`.
- `security.*`.

Reglas para PIN:

- El PIN autoriza una acción sensible; no sustituye la identidad del usuario ni inicia una sesión operativa.
- Se almacena de forma segura, nunca en texto claro.
- La autorización registra actor solicitante, autorizador, acción, recurso, terminal, turno, motivo y vigencia.
- Puede ser de un solo uso o de ventana corta según la política final.
- No se registra el PIN en auditoría.
- Descuentos, cancelaciones, retiros, ajustes, cierres, reaperturas, reimpresiones, apertura manual de cajón, cortesías, cambios de precio, anulaciones y configuración sensible pueden requerirlo.
- Longitud, intentos, bloqueo, vigencia y responsables siguen pendientes de validación operativa.

## 19. Organización para PostgreSQL

La nueva base se diseña para PostgreSQL desde el inicio y debe mantenerse portable entre proveedores PostgreSQL compatibles.

### Reglas de diseño

- Nombres en minúsculas y `snake_case`.
- Claves y estrategia de identificadores consistentes.
- `tenant_id` en entidades multi-tenant críticas.
- `branch_id` y `terminal_id` donde exista contexto operativo real.
- Restricciones `NOT NULL`, únicas y de integridad según la regla, no solo validación en PHP.
- Índices compuestos guiados por consultas reales de tenant, sucursal, estado y fecha.
- Fechas operativas almacenadas con zona temporal consistente; la presentación usa zona horaria de sucursal.
- Dinero con estrategia exacta y uniforme; nunca `float`.
- JSON/JSONB solo para metadatos variables, payloads externos o snapshots justificados; no para ocultar relaciones centrales.
- Estados controlados y transiciones auditables.
- Bloqueo transaccional u optimista para evitar doble cobro, doble cierre, doble check-in o asignación concurrente.
- Claves de idempotencia con unicidad en operaciones críticas.
- Consultas complejas encapsuladas en Queries, no dispersas en controladores.
- SQL específico de PostgreSQL solo cuando aporte valor y quede aislado, probado y documentado.
- No portar `IF(...)`, concatenaciones o `DB::raw` de MySQL sin rediseñarlos.

### Scoping mínimo por tipo de dato

| Dato | Tenant | Sucursal | Terminal | Usuario/turno |
|---|---|---|---|---|
| Orden | Obligatorio | Obligatorio | Cuando nace en POS | Operador |
| Pago | Obligatorio | Obligatorio | Cuando aplica | Operador y CashShift cuando aplica |
| CashShift | Obligatorio | Obligatorio | Obligatorio | Cajero responsable |
| Habitación/reserva/estancia | Obligatorio | Obligatorio | Solo operación que la ejecuta | Usuario |
| Trabajo de hardware | Obligatorio | Obligatorio | Agente/dispositivo objetivo | Solicitante |
| Inventario | Obligatorio | Obligatorio | No normalmente | Responsable de movimiento |
| CFDI | Obligatorio | Sucursal/serie | No normalmente | Usuario solicitante |
| Auditoría | Obligatorio | Cuando aplica | Cuando aplica | Actor/autorizador |

### Proveedor pendiente

Supabase, Neon, Railway, VPS propio u otro proveedor equivalente siguen sin decidirse. Por ello:

- No se depende de extensiones propietarias no confirmadas.
- Backups, restauración, alta disponibilidad, pool de conexiones y observabilidad quedan como decisiones de infraestructura.
- El diseño lógico y los contratos no cambian por el proveedor elegido.
- Cualquier uso futuro de RLS debe complementar, no sustituir, el scoping y autorización de la aplicación.

## 20. Qué se puede reutilizar conceptualmente del sistema actual

El sistema actual es fuente de conocimiento funcional y de casos de regresión.

| Concepto actual | Reutilización permitida |
|---|---|
| Orden e items | Validar ciclo de venta, totales, estados y contenido necesario |
| Productos y variantes | Conservar trazabilidad de variante y snapshots de venta |
| Pago completo, rápido y dividido | Reimplementar reglas de saldo y pagos parciales con pruebas |
| Folios | Levantar reglas de numeración y contenido esperado |
| Caja | Usar apertura, movimientos, cortes, diferencias y cierre como requerimientos |
| Operación 24/7 | Mantener turnos extendidos configurables, sin caja global |
| Mesas/floor | Rescatar estados, cambio de mesa, orden abierta y precuenta |
| Cocina/KDS | Conservar separación entre ticket POS y preparación |
| Tickets y comandas | Usar contenido y copias como referencia documental |
| Reportes | Comparar resultados y definir criterios de conciliación |
| Roles actuales | Punto de partida para roles configurables |
| Experiencia touch | Rescatar patrones operativos útiles, no sus archivos |

Forma correcta de reutilizar:

1. Describir la regla observada.
2. Confirmarla con operación.
3. Convertirla en criterio de aceptación.
4. Reimplementarla dentro del dominio correcto.
5. Probar el resultado contra escenarios actuales.

## 21. Qué NO se debe copiar del sistema actual

| Elemento anterior | Motivo | Sustitución en la nueva estructura |
|---|---|---|
| Controladores grandes como centro del negocio | Mezclan HTTP, consultas, reglas y efectos | Controllers delgados + Actions + Services + Queries |
| JS monolítico de POS/caja | Alta regresión y estado mezclado | Pages y Modules Vue por capacidad |
| Scripts y estilos inline | Acoplamiento con vistas y DOM | Componentes y assets modulares |
| Contratos basados en `data-*` y DOM | No sirven como API para PWA/apps | Data, Resources y API versionada |
| Caja abierta global | Mezcla sucursales, terminales y cajeros | CashShift por tenant/sucursal/terminal/cajero |
| `PosSetting::first()` | Configuración global sin alcance | Configuración heredable tenant → sucursal → terminal |
| `tenantId = 1` | Impide aislamiento real | Contexto tenant obligatorio |
| Sesión del navegador como estado operativo | Se pierde o mezcla al cambiar dispositivo | Estado persistido en backend |
| Impresión directa desde Laravel | No funciona de forma confiable en nube/tablets | PrintJob + agente local |
| Cajón acoplado al ticket | Un fallo de impresión bloquea apertura | Trabajos separados y coordinados |
| Drivers Windows dentro del backend | Acoplamiento a infraestructura local | Adaptadores del agente |
| SQL MySQL y `DB::raw` disperso | Riesgo en PostgreSQL y pruebas | Queries encapsuladas y SQL compatible |
| Rutas operativas monolíticas | Límites y permisos poco visibles | Rutas por dominio y superficie |
| KDS sin protección verificable | Exposición operativa | Autenticación, dispositivo, módulo y permiso |
| Reportes escribiendo o imprimiendo directamente | Mezcla lectura con efectos | Query/ReadModel + Action de reimpresión |
| Services genéricos o placeholders | Ocultan responsabilidades | Services de dominio con propósito concreto |
| Estructura hotel improvisada sobre POS | PMS tiene reglas propias | Dominio Hospitality de primera clase |

No se copiarán archivos, clases, vistas, JavaScript, CSS, consultas, migraciones ni servicios del sistema actual como base técnica.

## 22. Riesgos técnicos

| Riesgo | Impacto | Mitigación estructural |
|---|---|---|
| Monolito modular solo de nombre | Vuelve a concentrar lógica en HTTP o Services globales | Límites de dependencia y pruebas de arquitectura |
| Ciclos entre Sales, Payments, Cash y Hospitality | Cambios inseguros y transacciones inmanejables | Contracts, Events y ownership claro |
| Fuga entre tenants | Exposición crítica de datos | Contexto obligatorio, Policies, scoping y pruebas cruzadas |
| Multi-sucursal o terminal agregadas tarde | Reescritura de caja, dispositivos y reportes | IDs y contexto desde el modelo inicial |
| Doble cobro o doble cargo | Pérdida financiera | Idempotencia, constraints y locking |
| Dos cajas o estancias activas inválidas | Operación inconsistente | Restricciones e invariantes transaccionales |
| Eventos perdidos después de una venta | KDS, inventario o impresión incompletos | Dispatch after commit y outbox recomendado |
| Cola usada como sustituto de consistencia | Estados finales falsos | Estados intermedios, confirmación y conciliación |
| Reportes sobre Models operativos inestables | Totales lentos o inconsistentes | Queries y proyecciones versionadas |
| PWA interpretada como offline total | Ventas divergentes | Política offline explícita y bloqueo de mutaciones |
| Agente local comprometido | Ejecución de hardware no autorizada | Pairing, tokens revocables, alcance y auditoría |
| Trabajo físico duplicado | Tickets, cobros o llaves duplicadas | IDs idempotentes, leases y resultado persistido |
| PAC no definido | Fiscal incompleto | Fiscal preparado detrás de Contract; integración posterior |
| Terminal bancaria no definida | Conciliación ambigua | Captura manual auditada en MVP; adaptador posterior |
| Impresoras/encoder/cerraduras sin definir | Integraciones incompatibles | No implementar adaptadores hasta verificar proveedor |
| Datos biométricos sensibles | Riesgo legal y de seguridad | Mínimo dato, proveedor verificado y decisión legal previa |
| SQL no portable | Bloqueo con proveedor o fallo en producción | PostgreSQL desde inicio y Queries aisladas |
| Permisos solo visuales | Acciones críticas expuestas | Middleware + Policy + permiso + PIN cuando aplique |
| Auditoría excesiva o insuficiente | Costos o imposibilidad de investigar | Catálogo de eventos auditables y retención definida |
| Migrar deuda del sistema actual | Repite defectos estructurales | Migración al final, mapeada y validada |

Decisiones aún externas a esta estructura:

- Proveedor cloud PostgreSQL.
- PAC CFDI.
- Marca/modelo y tipo de integración de terminal bancaria.
- Hardware final de impresoras y cajón.
- Cerraduras, encoder y tipo de tarjeta.
- Equipo biométrico.
- Topología y sistema operativo final del agente.
- Matriz exacta de permisos y políticas de PIN.
- Reglas operativas finales de turnos, limpieza, prioridad y reportes.

Estas dependencias bloquean adaptadores o configuración final, no la definición de los límites internos del sistema.

## 23. Conclusiones

Atlas Core inicia como un monolito modular con dominios explícitos. Laravel es el backend principal; Blade construye las vistas web con Tailwind, Vite y JavaScript puntual; la API versionada conserva la posibilidad de clientes futuros y agente local; y el hardware se ejecuta fuera del backend mediante trabajos auditables.

La base técnica debe construirse en este orden lógico:

1. Contexto de tenant, sucursal, terminal e identidad.
2. Permisos, módulos activos y auditoría.
3. Catálogos y dispositivos.
4. Caja y pagos.
5. Sales y Restaurant.
6. Hospitality.
7. Fulfillment/KDS/Expo y cargos a habitación.
8. Printing y agente local.
9. Fiscal preparado e integraciones de proveedor cuando se definan.
10. Inventario, reportes, PWA y validación operativa.

El sistema anterior seguirá siendo únicamente referencia funcional para reglas, escenarios, tickets y conciliación. No se copiarán sus controladores grandes, JS inline o monolítico, caja global, `PosSetting` global, sesión de navegador como estado operativo, SQL específico de MySQL ni impresión directa desde Laravel.

Este documento define la estructura recomendada. La creación del proyecto Laravel, migraciones, dependencias y código queda fuera de alcance hasta que se autorice una fase posterior.
