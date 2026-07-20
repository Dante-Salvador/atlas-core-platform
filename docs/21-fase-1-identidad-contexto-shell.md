# 21. Fase 1: Identidad, Contexto Operativo y Shell Autenticado Mínimo

> **Decision vigente (2026-07-12).** El shell autenticado se implementa con
> Blade, no con Inertia/Vue. El login operativo usa exclusivamente `username` y
> password; email es opcional. El panel disponible es temporal, sin dashboard,
> sidebar ni modulos. PIN y biometrico siguen fuera de alcance funcional.

### Estado tecnico preparado

- Login Blade con `username` + password y limitacion de intentos.
- Sesion regenerada al autenticar e invalidada al cerrar sesion.
- Usuario activo requerido en las credenciales.
- `display_name` es el nombre visible; password, PIN y remember token nunca se
  comparten con las vistas.
- Vistas principales en `resources/views`; JavaScript limitado a mejoras por
  pantalla cuando sea necesario.
- La reconstruccion limpia de la base sigue siendo una fase posterior separada.
- La reconstruccion local autorizada se encapsula en
  `php artisan atlas:db:rebuild --force`, protegido por ambiente, driver, base
  literal y presencia de la contraseña inicial.

**Estado del documento:** Aprobado documentalmente para Fase 1.  
**Estado de implementación:** No iniciada.  
**Autoriza código por sí solo:** No.  
**Sistema:** Atlas Core.  
**Base técnica disponible:** Laravel 12, MySQL `atlas_core`, migraciones y seeders MVP 1 ejecutados.

## 1. Propósito de la Fase 1

La Fase 1 debe construir la base de identidad y navegación sobre la cual se implementarán posteriormente los módulos funcionales de Atlas Core. Su objetivo no es adelantar POS, caja, hotel u otras operaciones, sino asegurar que toda pantalla futura nazca con identidad, contexto y autorización correctos.

La Fase 1 construirá:

- Autenticación propia con sesiones Laravel.
- Login y logout.
- Validación de usuario activo.
- Contexto operativo de empresa, sucursal y terminal.
- Resolución de modalidad comercial y módulos habilitados.
- Autorización backend por roles y permisos.
- Base para autorizaciones sensibles mediante PIN.
- Base conceptual para identificar al operador físico mediante PIN o biométrico futuro.
- Diseño de trazabilidad para caja compartida y acciones sensibles.
- Shell autenticado mínimo.
- Layout base.
- Header contextual.
- Sidebar colapsable y filtrado.
- Panel inicial mínimo.
- Estado de acceso denegado.
- Pruebas feature de identidad, contexto y acceso.

La Fase 1 no incluirá todavía:

- POS funcional.
- Caja funcional.
- Hotel funcional.
- KDS funcional.
- Reportes reales.
- Impresión real ni ejecución del agente local.
- CRUD completo de productos, usuarios, roles, permisos o configuración.
- Inventario operativo.
- Auditoría funcional completa.
- Módulos futuros o integraciones de proveedor.
- PAC, banco automático, cerraduras, encoder o biométrico.
- Captura biométrica real, enrolamiento o integración con dispositivos biométricos.

El shell puede mostrar módulos documentados como pendientes, ocultos o deshabilitados, pero no debe simular que existe funcionalidad interna que todavía no fue implementada.

## 2. Estado actual del proyecto

Estado confirmado antes de esta especificación:

- Laravel 12 arranca correctamente.
- `APP_KEY` está definida.
- `GET /` responde y muestra la vista estándar `welcome` de Laravel.
- `route:list` muestra únicamente `/`, `/up` y las rutas de storage provistas por Laravel.
- `routes/web.php` solo devuelve `view('welcome')`.
- `routes/api.php` no existe.
- No existe login.
- No existe logout funcional.
- No existe dashboard o panel.
- No existe sidebar.
- No existe layout propio de Atlas Core.
- Solo existe `App\Models\User` como modelo de aplicación.
- `User.php` conserva la estructura base de Laravel y no está adaptado a empresa, estado, PIN, roles o permisos.
- No existen controladores propios de Atlas Core.
- No existen vistas propias de Atlas Core.
- No existen middleware propios, Policies, Gates, Actions, Services ni dominios de aplicación.
- Tailwind CSS 4, Vite 7 y Axios están disponibles.
- Inertia y Vue no están instalados.
- Breeze, Jetstream y Fortify no están instalados.
- La base `atlas_core` existe.
- Las migraciones base Laravel y las 66 migraciones MVP 1 están ejecutadas.
- Los seeders mínimos MVP 1 están ejecutados.
- La validación post-instalación de base de datos fue aprobada.
- Los datos operativos permanecen sin ventas, órdenes, pagos, reservas, estancias, cargos, movimientos de caja ni trabajos de impresión de prueba.

## 3. Decisiones técnicas base

### 3.1 Decisiones cerradas

1. La autenticación será propia y controlada, usando sesiones nativas de Laravel.
2. No se usará Breeze, Jetstream ni Fortify en esta fase.
3. No se implementará un login Blade provisional que después deba desecharse.
4. Inertia + Vue se conserva como stack objetivo aprobado en los documentos 10, 14, 16 y 17.
5. Inertia + Vue solo se instalará cuando exista autorización explícita para iniciar implementación.
6. El backend será la fuente real de autorización.
7. El sidebar será una representación visual de permisos; nunca será la única defensa.
8. El PIN será una autorización adicional para acciones sensibles; no iniciará sesión ni reemplazará identidad o permiso.
9. Empresa, sucursal y terminal se resolverán en backend.
10. El frontend no podrá fijar libremente `company_id`, `branch_id` o `terminal_id` para cambiar de contexto.
11. Los módulos funcionales se implementarán después del shell, mediante cortes verticales controlados.
12. No se crearán enlaces activos hacia pantallas inexistentes.
13. La caja global operativa estará acotada a sucursal, terminal y turno; no será una caja global de todo Atlas Core.
14. La sesión del sistema y el operador físico podrán ser identidades distintas y ambas deberán quedar trazables.
15. La modalidad comercial y los módulos habilitados serán resueltos por backend.
16. La navegación efectiva será la intersección entre rol, permisos, modalidad, módulos habilitados y estado operativo.

### 3.2 Aprobaciones documentales finales

Quedan aprobadas para la futura implementación de Fase 1:

- El mapeo de roles de la sección 4.
- Los permisos mínimos de la sección 5.
- La modalidad comercial en `settings` con alcance `company` para MVP 1.
- Los feature flags conceptuales y el cálculo backend de navegación.
- La caja global operativa acotada por empresa, sucursal, terminal y turno.
- Inertia + Vue como stack objetivo, manteniendo Tailwind y Vite como base.
- El alcance limitado de código y la lista de archivos autorizables descritos en las secciones 10 y 11.
- Las políticas de auditoría, inmutabilidad financiera y compuertas por dominio.

Esta aprobación es exclusivamente documental. No autoriza modificar `src`, instalar paquetes, ejecutar ajustes de seeders ni iniciar la implementación.

### 3.3 Decisiones pospuestas que no bloquean Fase 1

- Separar `SuperAdmin` de `administrator`.
- Crear roles específicos `reception`, `support`, Limpieza o Mantenimiento.
- Permitir overrides de modalidad o módulos por sucursal.
- Integrar PIN o biométrico para identificar al operador físico.
- Elegir la estructura definitiva de reversos de `cash_movements` antes de Caja funcional.
- Diseñar el perfil fiscal de productos y snapshots SAT antes de Facturación.
- Integrar PAC, CFDI, XML/PDF, certificados, sellos o cancelación fiscal.
- Incorporar índices adicionales sin evidencia de consultas y `EXPLAIN`.
- Definir operación multiempresa, multisucursal y multiterminal comercial más allá del contexto inicial MVP 1.

Las versiones exactas compatibles de Inertia y Vue se verificarán al preparar la implementación real. Su instalación requiere autorización separada.

## 4. Mapeo de roles documentados contra roles sembrados

Los documentos 10 y 19 describen once perfiles de navegación. El seeder actual crea siete roles. La siguiente matriz queda aprobada para Fase 1; no modifica seeders ni base de datos.

| Rol documental | Rol sembrado equivalente | Estado | Comentario |
|---|---|---|---|
| SuperAdmin | `administrator` | Aprobado temporal | Comparte acceso con Admin durante Fase 1. El rol separado queda para una fase posterior. |
| Admin | `administrator` | Aprobado directo | Rol administrativo principal del MVP 1. Debe recibir los permisos aprobados del shell. |
| Gerente | `manager` | Aprobado directo | Acceso a panel y supervisión según permisos. |
| Cajero | `cashier` | Aprobado directo | En Fase 1 accede al shell; la operación real de Caja queda fuera. |
| Mesero | `waiter` | Aprobado directo | En Fase 1 accede al shell; Pisos/Mesas funcional permanece fuera. |
| Recepción | `hotel` | Aprobado temporal | `hotel` representa recepción mientras no exista un rol `reception`; su separación queda para fase posterior. |
| Cocina | `kitchen` | Aprobado directo | En Fase 1 accede al shell; KDS funcional permanece fuera. |
| Limpieza | Sin equivalente | Aprobado oculto | Fuera del shell activo MVP 1, salvo estados mínimos de habitación usados por otros flujos. |
| Mantenimiento | Sin equivalente | Aprobado oculto | Fuera del shell activo MVP 1, salvo estados mínimos de habitación usados por otros flujos. |
| Auditor | `auditor` | Aprobado directo | Acceso de solo lectura según permisos; reportes funcionales permanecen fuera de Fase 1. |
| Soporte | Sin equivalente | Aprobado oculto | El rol separado queda para una fase posterior si Atlas Core se comercializa o administra globalmente. |

### 4.1 Reglas del mapeo

- El nombre visible puede estar en español; el código técnico del rol permanece en inglés.
- No se deben codificar condicionales dispersos del tipo `if role == administrator` como mecanismo único de autorización.
- Los roles agrupan permisos; las Policies, middleware o resolutores validan capacidades reales.
- El mapeo temporal no autoriza a crear nuevos roles directamente en base de datos.
- Antes de implementar Limpieza, Mantenimiento o Soporte debe existir una fase posterior de ajuste de roles, permisos y navegación.
- Si `SuperAdmin` se separa de `administrator`, debe definirse primero su alcance real, especialmente frente a multiempresa, que no opera comercialmente en MVP 1.

### 4.2 Perfiles administrativos, soporte y prueba

Atlas Core debe distinguir documentalmente tres perfiles de uso amplio:

| Perfil | Propósito | Regla Fase 1 |
|---|---|---|
| Administrador del cliente | Configurar y supervisar la empresa operativa | Se representa mediante `administrator` en MVP 1. Sus acciones siguen sujetas a permisos y auditoría. |
| Soporte técnico | Diagnóstico de dispositivos, agente, impresión y estado técnico | Queda como perfil futuro o especial. No debe usar acceso invisible, saltarse permisos ni quedar fuera de auditoría. |
| Usuario local/demo/test | Validación local, demostración o pruebas controladas | Debe identificarse explícitamente por ambiente. No debe confundirse con un usuario productivo ni recibir secretos productivos. |

Reglas:

- Un rol amplio no queda exento de autorización backend.
- Toda acción de administrador, soporte o prueba debe registrar identidad, contexto y resultado.
- Soporte no puede alterar ventas, caja, pagos u hotel operativo sin permiso y autorización explícitos.
- Las cuentas demo/test no se crean ni habilitan automáticamente en producción.
- En MVP 1 `administrator` puede cubrir administración amplia, pero la comercialización futura exige evaluar la separación de `support` y `superadmin`.

## 5. Matriz mínima de permisos para Fase 1

Los 18 permisos sembrados actuales son:

- `users.manage`
- `settings.manage`
- `pos.orders.manage`
- `pos.orders.cancel`
- `pos.discounts.apply`
- `payments.create`
- `payments.void`
- `cash.sessions.manage`
- `cash.movements.create`
- `kds.manage`
- `hotel.reservations.manage`
- `hotel.stays.manage`
- `hotel.room_status.change`
- `hotel.room_charges.void`
- `hotel.courtesy.authorize`
- `inventory.adjust`
- `printing.reprint`
- `reports.view`

### 5.1 Cruce aprobado para el shell y la navegación

| Capacidad Fase 1 | Permiso actual reutilizable | Estado | Decisión aprobada |
|---|---|---|---|
| Iniciar sesión | No requiere permiso granular | Base | Requiere credenciales válidas y usuario activo. |
| Cerrar sesión | No requiere permiso granular | Base | Disponible para toda sesión autenticada. |
| Acceder al shell | No requiere permiso granular | Base | Requiere sesión válida y contexto resoluble. |
| Ver sidebar | Derivado de permisos de destino | Base | No crear `sidebar.view`; el sidebar se compone con capacidades reales. |
| Ver contexto empresa/sucursal/terminal | No requiere permiso granular | Base | Es información obligatoria de la sesión y se muestra sin permitir cambio libre. |
| Ver panel | Ninguno | Faltante crítico | Agregar `dashboard.view` antes de autorización real del panel. |
| Configuración básica | `settings.manage` | Reutilizable | Permite mostrar Configuración a Admin/Gerente autorizado. |
| Seguridad/usuarios | `users.manage` | Parcial | Reutilizable para usuarios; no cubre administrar roles y permisos. |
| Administrar roles | Ninguno | Faltante | Agregar `roles.manage` antes de CRUD o asignación real. |
| Administrar permisos | Ninguno | Faltante | Agregar `permissions.manage` antes de CRUD o asignación real. |
| Ver POS/órdenes | `pos.orders.manage` | Reutilizable | Puede gobernar visibilidad inicial del módulo POS. |
| Ver Pisos/Mesas | Ninguno específico | Faltante | Agregar `pos.tables.view` o aprobar uso temporal de `pos.orders.manage`. |
| Ver Caja | Ninguno específico | Faltante aprobado | Agregar `cash.view`; no concede apertura, cobro, retiro, ajuste ni cierre. |
| Ver Pagos | `payments.create` o `payments.void` | Parcial | No usar `create` como permiso genérico de lectura; definir permisos del módulo al implementarlo. |
| Ver KDS | `kds.manage` | Reutilizable | Permite mostrar KDS a Cocina/Admin/Gerente autorizado. |
| Ver Hotel | `hotel.reservations.manage` o `hotel.stays.manage` | Reutilizable amplio | Puede gobernar visibilidad inicial mientras se define `hotel.view`. |
| Ver Productos/Catálogo | Ninguno | Faltante | Agregar `catalog.view` y posteriormente permisos de administración. |
| Ver Inventario | Ninguno | Faltante | `inventory.adjust` es sensible y no debe usarse como permiso de consulta. Agregar `inventory.view`. |
| Ver Reportes | `reports.view` | Reutilizable | Permiso adecuado para visibilidad inicial. |
| Ver Reimpresiones | `printing.reprint` | Reutilizable | Acción sensible; no equivale a configurar impresoras. |
| Configurar dispositivos/agente | Ninguno | Faltante | Agregar `devices.manage`. |
| Configurar impresoras | Ninguno | Faltante | Agregar `printing.manage`. |
| Ver Auditoría | Ninguno | Faltante crítico | Agregar `audit.view`. |

### 5.2 Permisos mínimos aprobados para Fase 1

Lista mínima aprobada:

- `dashboard.view`
- `roles.manage`
- `permissions.manage`
- `pos.tables.view`
- `catalog.view`
- `inventory.view`
- `devices.manage`
- `printing.manage`
- `audit.view`
- `cash.view`

Permisos que pueden esperar al módulo correspondiente:

- Separación completa entre ver, crear, editar, cancelar, cerrar, reabrir y autorizar.
- Permisos detallados de caja para apertura, retiro, ajuste, diferencia y cierre.
- Permisos detallados de hotel para huéspedes, reservas, check-in, cargos y check-out.
- Permisos detallados de catálogo para categorías, productos, variantes y modificadores.
- Permisos detallados de impresión para reintento, redirección, cancelación y pairing.
- Permisos avanzados de reportes, exportaciones y filtros.

Login y logout no requieren permiso granular. El sidebar no requiere `sidebar.view`: se deriva de los permisos del destino. Los permisos no activan módulos deshabilitados y los feature flags no sustituyen permisos. El backend debe proteger rutas y acciones aunque el menú correspondiente esté oculto.

Ningún permiso se agrega en este documento ni se insertará manualmente en la base. Como los seeders iniciales ya fueron ejecutados, los permisos faltantes deberán incorporarse mediante un ajuste idempotente del seeder de acceso o un mecanismo versionado equivalente. Modificar y ejecutar ese ajuste requiere autorización posterior y separada.

### 5.3 Permisos y autorizaciones futuras de caja

Antes de implementar el módulo Caja, el permiso amplio `cash.sessions.manage` deberá separarse al menos conceptualmente en capacidades de consulta, operación y autorización. Nombres finales pendientes de aprobación:

- Ver caja/turno.
- Abrir caja.
- Registrar cobro.
- Registrar ingreso.
- Registrar retiro.
- Registrar ajuste.
- Ejecutar corte.
- Cerrar caja.
- Anular o revertir movimiento.
- Autorizar apertura, retiro, ajuste, diferencia, anulación, corte o cierre sensible.

El gerente puede abrir o autorizar la caja inicial y autorizar cortes o diferencias conforme a política. Tener acceso visual al módulo no concede automáticamente esas capacidades.

## 6. Contexto operativo empresa/sucursal/terminal

### 6.1 Contexto MVP 1

MVP 1 opera con:

- Una empresa activa.
- Una sucursal activa.
- Una terminal principal activa.
- Un usuario autenticado con rol y permisos asignados.

Aunque la base está preparada para múltiples registros, la operación multiempresa, multisucursal y multiterminal real queda fuera del alcance comercial de MVP 1.

### 6.2 Resolución backend

El contexto efectivo debe resolverse en backend a partir de datos autorizados:

1. La sesión identifica al usuario.
2. El usuario debe pertenecer a una empresa activa.
3. Sus asignaciones y roles determinan la sucursal permitida.
4. La terminal debe obtenerse de una asignación confiable de dispositivo/sesión o de una selección validada.
5. El backend crea un objeto o servicio de contexto operativo.
6. Middleware, Requests, Actions, Queries y Policies consumen ese contexto.

El frontend puede mostrar el contexto, pero no debe poder sustituirlo enviando IDs arbitrarios.

### 6.3 Disponibilidad del contexto

Debe estar disponible de forma consistente en:

- Middleware.
- Request o contenedor de aplicación.
- Sesión, únicamente como referencia validada y no como fuente libre.
- Props globales de Inertia.
- Policies y resolutores de permisos.
- Logs y auditoría cuando aplique.

El header debe mostrar:

- Empresa.
- Sucursal.
- Terminal.
- Usuario.
- Rol o alcance principal.
- Estado de caja, conexión y agente solo cuando esos módulos existan.

Caja, impresión y reportes no deben operar sin contexto válido. POS, hotel, pagos, inventario y auditoría también deberán usarlo al implementarse.

### 6.4 Caja global operativa acotada

“Caja global operativa” significa una caja compartida por la operación de una sucursal y terminal durante un turno. No significa una caja única global para todas las empresas, sucursales o terminales.

Reglas:

- La caja pertenece principalmente a empresa, sucursal, terminal y turno.
- Debe existir como máximo el turno activo compatible definido por la política de esa sucursal/terminal.
- `cashier_user_id`, el usuario o la sesión que abre la caja son referencias operativas de apertura; no representan propiedad personal exclusiva de la caja ni son el único mecanismo de trazabilidad.
- Varias personas autenticadas y autorizadas pueden operar dentro del mismo turno de caja.
- Puede existir una cuenta operativa compartida de caja, siempre que la auditoría permita identificar al operador real cuando la acción lo requiera.
- Mientras no exista biométrico, el cobro normal registra al usuario autenticado y no exige PIN o biométrico en cada operación.
- Como mínimo, apertura, cierre o corte, retiros, ajustes, diferencias relevantes, anulaciones, reversos y reimpresiones sensibles pueden exigir permiso adicional y autorización de gerente conforme a política.
- Un gerente puede abrir o autorizar la caja inicial y autorizar cortes conforme a política.
- La trazabilidad debe permitir identificar quién abrió, quién autorizó, quién cobró, quién retiró, quién ajustó, quién anuló y quién cerró.
- Cada pago y movimiento debe conservar el contexto de empresa, sucursal, terminal y turno.
- La caja no puede depender únicamente del usuario autenticado actual ni de estado almacenado solo en el navegador.
- La regla de máximo un turno abierto compatible por sucursal y terminal debe validarse de forma transaccional cuando se implemente Caja.

### 6.5 Sesión del sistema y operador físico

La sesión del sistema no siempre equivale a la persona física que ejecuta una acción.

La auditoría debe poder registrar, cuando aplique:

- Usuario o cuenta de la sesión del sistema.
- Operador físico identificado.
- Autorizador real.
- Método de identificación o autorización: sesión, PIN, biométrico futuro u otro mecanismo aprobado.
- Momento y vigencia de la autorización.
- Acción, entidad, motivo y resultado.

El PIN o biométrico futuro servirá para:

- Identificar al operador real.
- Autorizar acciones sensibles.
- Reforzar auditoría.
- Asociar eventos a una persona aunque exista una cuenta operativa compartida.

El biométrico no inicia ni reemplaza por sí solo la sesión principal del sistema. Tampoco sustituye permisos, contexto o reglas de negocio. No deben guardarse plantillas biométricas o secretos en logs; la integración física queda fuera de Fase 1.

### 6.6 Modalidad comercial

Atlas Core debe poder operar en tres modalidades:

| Código conceptual | Modalidad | Dominios disponibles |
|---|---|---|
| `hotel_restaurant` | Hotel + Restaurante | Hotel, restaurante/POS y cargo de restaurante a habitación. |
| `hotel_only` | Solo Hotel | Hotel, reservas, estancias, folios y caja/pagos aplicables al hotel. |
| `restaurant_only` | Solo Restaurante | Restaurante/POS, mesas, KDS y caja/pagos aplicables al restaurante. |

Reglas:

- La modalidad efectiva se resuelve en backend a partir de configuración autorizada.
- El frontend no puede elegir o alterar libremente la modalidad.
- En `hotel_only` se ocultan o deshabilitan POS restaurante, Pisos/Mesas, KDS y funciones exclusivas de restaurante.
- En `restaurant_only` se ocultan o deshabilitan Hotel, Reservas, Estancias, Folios y funciones exclusivas de hospitalidad.
- En `hotel_restaurant` están disponibles ambos dominios y la integración de cargo restaurante a habitación.
- Caja, pagos, reportes, dispositivos y seguridad pueden seguir disponibles según la modalidad y la configuración efectiva.
- La decisión aprobada es persistir la modalidad como un `setting` resuelto por backend.
- Para MVP 1 se aprueba alcance `company`, coherente con la operación inicial de una empresa y una sucursal.
- Una fase futura podrá permitir override por `branch` cuando una misma empresa opere sucursales con modalidades diferentes.
- El valor predeterminado aprobado es `hotel_restaurant`, salvo configuración explícita válida en otro sentido.
- Si la modalidad no existe o es inválida, el sistema entra en comportamiento seguro: no expone módulos incompatibles, registra una advertencia técnica y permite únicamente Panel y Configuración mínima para corregirla.
- Esta persistencia, alcance y comportamiento seguro quedan aprobados para construir el sidebar de Fase 1.

### 6.7 Módulos habilitados y feature flags operativos

Debe existir un concepto backend de módulos disponibles o feature flags operativos. La implementación exacta se definirá después, pero el resolver de navegación debe contemplar al menos:

- `module:hotel`
- `module:restaurant_pos`
- `module:cash`
- `module:kds`
- `module:inventory`
- `module:reports`
- `module:devices_printing`
- `module:audit_security`

La disponibilidad efectiva de una opción de navegación será:

> sesión válida + contexto válido + rol + permiso + modalidad compatible + módulo habilitado + estado operativo compatible.

Reglas:

- Un feature flag no reemplaza permisos.
- Un permiso no activa un módulo deshabilitado.
- La modalidad limita qué módulos pueden activarse.
- El estado operativo puede cambiar la pantalla inicial o las acciones disponibles.
- Fase 1 prepara el contrato y la visibilidad, pero no implementa la funcionalidad interna de todos los módulos.
- La decisión aprobada para MVP 1 es usar `settings` scoped a empresa, manteniendo los códigos anteriores como contrato estable.
- Un override por sucursal puede incorporarse en una fase futura con una precedencia explícita sobre el valor de empresa.
- La ausencia o invalidez de un flag debe resolverse de forma segura y no debe habilitar por accidente un módulo incompatible.
- El backend debe proteger cada ruta y acción; ocultar o deshabilitar una entrada del sidebar no constituye autorización.
- Estos códigos, su fuente conceptual y sus reglas de composición quedan aprobados para la navegación y protección inicial de Fase 1.
- Fase 1 no implementa la funcionalidad interna de ninguno de estos módulos.

### 6.8 Sobre de auditoría mínimo

Toda acción sensible debe poder producir una traza con:

- Usuario/sesión del sistema.
- Operador físico cuando sea distinto.
- Autorizador cuando aplique.
- Empresa, sucursal, terminal y turno.
- Modalidad y módulo efectivos cuando sean relevantes.
- Acción ejecutada.
- Entidad y `public_id` o identificador afectado.
- Fecha y hora.
- Motivo.
- Resultado.
- Valores relevantes antes y después cuando aplique.
- Correlation ID y origen de la solicitud cuando estén disponibles.

No todas las eliminaciones deben ser físicas. Las operaciones financieras y operativas sensibles deben anularse, cancelarse o revertirse con bitácora. Ocultar un menú nunca sustituye la autorización backend ni la auditoría.

#### 6.8.1 Soporte actual de base de datos

La estructura existente permite registrar, según la tabla y el flujo:

- `user_id` como usuario ejecutor.
- `authorized_by` en varias operaciones sensibles.
- `company_id`, `branch_id` y `terminal_id`.
- Acción, entidad, motivo y momento del evento.
- Valores anteriores y posteriores como texto.
- `audit_logs` y `authorization_logs`.
- Historiales dedicados de estados de órdenes y habitaciones.

Fase 1 debe definir el uso mínimo de estas estructuras para login, logout, resolución o cambio controlado de contexto, decisiones de permisos y acciones sensibles del shell.

#### 6.8.2 Capacidades futuras no explícitas en el modelo actual

Todavía no existen como campos o contratos estructurados completos:

- Operador físico separado del usuario o cuenta de sesión.
- Método de identificación o autorización: sesión, PIN o biométrico.
- `cash_session_id` directo en `audit_logs`.
- Correlation ID.
- Origen técnico y metadata de la solicitud.
- Resultado estructurado en `audit_logs`.
- Vigencia de la autorización.
- Actor de desactivación en todos los catálogos.
- Contrato JSON formal para los snapshots anteriores y posteriores.

La auditoría funcional completa se cerrará por dominio al implementar POS, Caja, Hotel, Fiscal, Inventario, Impresión y demás módulos. Fase 1 solo debe fijar el contrato mínimo común y no debe afirmar que estas capacidades futuras ya existen.

### 6.9 Política de inmutabilidad financiera

Las operaciones financieras no se eliminan físicamente ni se ocultan mediante borrado lógico como mecanismo normal de corrección.

Reglas:

- Órdenes, ítems, pagos, movimientos de caja, cargos de habitación, facturas internas y asignaciones de pago deben anularse, cancelarse, revertirse o compensarse con motivo, actor, fecha y auditoría.
- La existencia de `deleted_at` en `orders` y `order_items` no autoriza a eliminar operaciones enviadas, cobradas o con efecto financiero.
- Una orden pagada no se elimina.
- Una orden enviada a cocina no se elimina como corrección silenciosa.
- Un ítem enviado o cobrado se cancela o anula con motivo y actor, conforme a permisos.
- Los reportes financieros deben incluir todo registro que produjo efecto operativo, aunque posteriormente haya sido anulado, cancelado, revertido o marcado lógicamente.
- Las eliminaciones físicas quedan reservadas a mantenimiento excepcional, expresamente autorizado y fuera de los flujos normales del sistema.

Esta política debe aprobarse y traducirse a reglas backend y pruebas antes del módulo POS. No requiere modificar la base durante Fase 1.

### 6.10 Reversos y estados de movimientos de caja

La revisión del modelo físico confirmó una compuerta posterior:

- El seeder define estados operativos para `cash_movements`, pero la tabla actual no contiene una columna `status`.
- La tabla tampoco contiene `reversal_of_id`, `reversed_by` ni `reversed_at`.
- Para MVP 1 puede adoptarse una política de movimiento compensatorio auditado, pero debe quedar definida antes de implementar Caja.

Antes de Caja funcional debe elegirse y aprobarse una de estas estrategias:

1. Agregar estado y relación explícita de reverso mediante una migración futura autorizada.
2. Representar todo reverso como un nuevo movimiento compensatorio, enlazado y auditado mediante un contrato de aplicación claramente definido.

Esta decisión no bloquea login, contexto, permisos, layout, sidebar ni Panel mínimo. Sí bloquea la operación real de Caja. Este documento no autoriza cambios de base de datos.

### 6.11 Compuerta fiscal de productos y conceptos

El modelo actual contiene `fiscal_settings`, `fiscal_customers`, `internal_invoices` e `internal_invoice_lines`. Esto soporta una factura interna o pre-factura básica, pero no un CFDI real ni una pre-factura fiscal robusta.

Actualmente `products` y `product_variants` no definen:

- Clave de producto o servicio SAT.
- Clave de unidad SAT.
- Objeto de impuesto.
- Tasa de IVA.
- Perfil fiscal.
- Retenciones.

Actualmente `order_items` e `internal_invoice_lines` no congelan por concepto:

- Clave SAT.
- Unidad SAT.
- Objeto de impuesto.
- Base gravable.
- Tasa.
- Desglose de traslados y retenciones.

Antes de implementar facturación preparada funcional debe aprobarse un diseño fiscal específico para productos, variantes y snapshots por concepto. También debe decidirse si una factura interna necesita relación múltiple con órdenes o folios hoteleros.

PAC, XML/PDF fiscales, UUID, certificados, sellos, timbrado y cancelación SAT/PAC quedan fuera de Fase 1 y se mantienen en la fase fiscal futura prevista por la documentación. Esta compuerta no bloquea identidad ni shell; sí bloquea facturación real y fiscal preparada avanzada.

### 6.12 Escalabilidad e índices

El modelo físico e índices actuales son suficientes para el volumen esperado de MVP 1.

Decisiones:

- No se requiere particionado en MVP 1.
- No se requiere caché avanzada ni arquitectura distribuida para iniciar.
- No se agregarán índices compuestos a ciegas.
- Los índices futuros se decidirán con consultas reales, métricas y `EXPLAIN`.
- La paginación, los filtros obligatorios por contexto y la disciplina transaccional forman parte del diseño de cada módulo.

Tablas de alto crecimiento que deberán monitorearse:

- `orders`
- `order_items`
- `payments`
- `cash_movements`
- `audit_logs`
- `print_jobs`
- `stock_movements`
- `room_charges`
- `payment_allocations`
- `internal_invoices`

La eventual necesidad de índices adicionales, archivado, colas o caché se evaluará por dominio. No bloquea Fase 1 y no justifica sobreingeniería previa.

## 7. Reglas de autenticación

1. El login usa exclusivamente `username` y password; email es un dato opcional y no autentica.
2. El usuario debe existir y estar activo.
3. La contraseña permanece hasheada y se valida con los mecanismos de Laravel.
4. El PIN no se usa como contraseña de login.
5. La sesión se regenera después de autenticación exitosa.
6. El logout invalida la sesión y regenera el token CSRF.
7. No se muestran contraseña, PIN, hash ni detalles internos de autenticación.
8. Los mensajes de error no revelan si falló email, password, estado, rol o contexto por separado.
9. Debe existir limitación de intentos o mecanismo equivalente para reducir fuerza bruta.
10. Un usuario inactivo no puede iniciar sesión ni conservar acceso operativo.
11. Una sesión sin empresa/sucursal/terminal resoluble no entra a módulos operativos.
12. La redirección posterior se determina en backend según rol y estado operativo.
13. Una cuenta operativa compartida no elimina la obligación de identificar al operador real en acciones sensibles.
14. El login establece la sesión del sistema; PIN/biométrico futuro identifica o autoriza a la persona física cuando corresponda.

### 7.1 Redirección temporal durante Fase 1

Mientras los módulos internos no existan:

- `administrator` y `manager` van al Panel mínimo.
- `cashier`, `waiter`, `hotel`, `kitchen` y `auditor` pueden ir al Panel mínimo con navegación filtrada y estado “módulo pendiente”.
- No se redirige todavía a Abrir caja, Pisos/Mesas, Hotel, KDS o Reportes si esas rutas no existen.
- La redirección final por estado operativo se activa con cada módulo, respetando el documento 19.

## 8. Pantallas mínimas de Fase 1

| Pantalla/superficie | Alcance mínimo | Fuera de alcance |
|---|---|---|
| Login | Email, password, errores seguros, branding básico | Recuperación, registro público, MFA, SSO |
| Layout protegido | Contenedor de páginas autenticadas | Diseño final de todos los módulos |
| Header contextual | Empresa, sucursal, terminal, modalidad, usuario/sesión y logout | Caja/agente en tiempo real antes de sus módulos |
| Sidebar colapsable | Menús filtrados y estados activo/pendiente/oculto | Funcionalidad interna de módulos |
| Panel mínimo | Identidad, contexto y accesos disponibles | KPIs o reportes operativos reales |
| Logout | Cierre seguro de sesión | Gestión avanzada de sesiones |
| Acceso denegado | Mensaje seguro y navegación de retorno | Explicación de permisos internos o datos sensibles |

## 9. Sidebar inicial de Fase 1

### 9.1 Estados permitidos

- **Visible y activo:** existe ruta y pantalla funcional dentro de Fase 1.
- **Visible pero pendiente:** se muestra como parte del alcance aprobado, sin enlace operativo ni simulación de datos.
- **Deshabilitado:** el rol tiene visibilidad futura, pero la función no fue implementada o carece de contexto/permiso final.
- **Oculto:** el rol no tiene permiso, el módulo está fuera de MVP 1 o falta una decisión obligatoria.

### 9.2 Estado inicial por módulo

| Módulo | Estado Fase 1 | Regla de visibilidad |
|---|---|---|
| Panel | Visible y activo | Requiere `dashboard.view`. |
| Caja | Visible pero pendiente | Requiere `cash.view`; sin enlaces operativos. |
| Pisos/Mesas | Visible pero pendiente | Requiere `pos.tables.view` y modalidad restaurante compatible; sin funcionalidad interna. |
| Hotel | Visible pero pendiente | Rol `hotel`, Admin y Gerente con permisos hoteleros. |
| KDS | Visible pero pendiente | `kitchen`, Admin y Gerente con `kds.manage`. |
| Productos | Oculto hasta permiso | Requiere `catalog.view`. |
| Inventario básico | Oculto hasta permiso | Requiere `inventory.view`; `inventory.adjust` no basta. |
| Reportes | Visible pero pendiente | Requiere `reports.view`. |
| Configuración | Visible pero pendiente | Requiere `settings.manage`. |
| Seguridad | Visible pero pendiente | `users.manage`, `roles.manage` o `permissions.manage`, según destino. |
| Auditoría | Oculto hasta permiso | Requiere `audit.view`. |
| Reimpresiones | Visible pero pendiente | Requiere `printing.reprint`. |
| Dispositivos/impresoras/agente | Oculto hasta permiso | Requiere `devices.manage` y/o `printing.manage`. |

### 9.3 Módulos ocultos en Fase 1

- Limpieza completa.
- Mantenimiento completo.
- Configuración multiempresa comercial.
- PAC y CFDI real.
- Banco automático.
- Cerraduras, encoder, tarjetas físicas y biométrico.
- Channel manager y reservas públicas.
- Delivery integrado.
- Inventario avanzado.
- BI y analítica avanzada.

El estado visual nunca concede acceso. Toda ruta futura debe volver a validar sesión, contexto, módulo habilitado, permiso, estado del recurso y PIN cuando aplique.

### 9.4 Filtros obligatorios del sidebar

El sidebar debe construirse desde una definición backend o contrato compartido y aplicar, en este orden lógico:

1. Modalidad comercial activa.
2. Módulos habilitados.
3. Rol y permisos efectivos.
4. Contexto empresa/sucursal/terminal.
5. Estado operativo.
6. Existencia real de ruta/pantalla.

Un módulo fuera de modalidad se oculta. Un módulo compatible pero no implementado puede mostrarse pendiente o deshabilitado solo si existe una decisión UX explícita. Un módulo sin permiso se oculta, aunque esté habilitado para la sucursal.

## 10. Alcance aprobado y orden de implementación

### 10.1 Stack visual aprobado

- Inertia + Vue es el stack objetivo de la implementación.
- Tailwind y Vite se mantienen como base disponible.
- No se usarán Breeze, Jetstream ni Fortify por ahora.
- Las versiones compatibles y la instalación de Inertia + Vue se resolverán únicamente después de una autorización separada para implementar.

### 10.2 Alcance exacto de Fase 1 de código

La futura implementación de Fase 1 incluirá únicamente:

- Instalación y configuración mínima de Inertia + Vue.
- Adaptación de `User`.
- Modelos mínimos de identidad y contexto.
- Login y logout.
- Middleware de autenticación y usuario activo.
- Resolver de contexto empresa/sucursal/terminal.
- Resolver de modalidad y módulos habilitados.
- Resolver backend de permisos.
- Layout protegido.
- Header contextual.
- Sidebar filtrado.
- Panel mínimo.
- Pruebas básicas de autenticación, autorización y contexto.

Quedan expresamente excluidos:

- POS funcional.
- Caja funcional.
- Hotel funcional.
- KDS funcional.
- Reportes reales.
- Impresión real.
- Facturación.
- CRUD completo.
- Biométrico.
- PAC/CFDI.
- Inventario operativo.

### 10.3 Orden de implementación aprobado

Cuando exista autorización explícita para código:

1. Instalar y configurar Inertia + Vue con versiones compatibles y autorizadas.
2. Adaptar `User` a los campos y relaciones MVP 1.
3. Crear modelos mínimos de identidad y contexto: Role, Permission, Company, Branch y Terminal.
4. Definir el sobre de auditoría para sesión, operador, autorizador y contexto.
5. Crear login y logout mediante sesiones Laravel.
6. Crear middleware de autenticación y usuario activo.
7. Crear resolver y middleware de contexto operativo.
8. Crear resolver de modalidad comercial.
9. Crear resolver de módulos habilitados.
10. Crear resolver backend de permisos y las Policies mínimas.
11. Preparar el contrato futuro de operador/autorizador PIN/biométrico sin integrar hardware.
12. Crear layout, header y sidebar.
13. Crear Panel mínimo.
14. Crear pruebas feature.
15. Validar acceso, rechazo, modalidad, módulos y navegación por rol.

No deben construirse todos los módulos en paralelo. Después de Fase 1, cada dominio entra mediante un corte vertical con rutas, autorización, caso de uso, UI, pruebas y auditoría propias.

## 11. Archivos autorizables en una implementación futura

Con un prompt posterior y autorización separada, la implementación podrá tocar probablemente los siguientes archivos o grupos. Esta aprobación documental no modifica ni autoriza tocarlos ahora:

- `composer.json`
- `package.json`
- `vite.config.js`
- `resources/js/app.js`
- `resources/css/app.css`
- `routes/web.php`
- Posible archivo de rutas de Identity/Auth.
- Posible archivo de rutas del Panel.
- `bootstrap/app.php`
- `app/Models/User.php`
- Modelos mínimos Role, Permission, Company, Branch y Terminal.
- Controlador Web de sesión autenticada.
- Request de login.
- Action de autenticación.
- Middleware de usuario activo.
- Middleware/resolver de contexto operativo.
- Resolver de modalidad comercial.
- Resolver de módulos habilitados/feature flags.
- Resolver de permisos y Policies mínimas.
- Contrato de identidad de operador/autorizador.
- Grabador o contrato mínimo de auditoría.
- Páginas Vue de Login y Panel.
- Layouts y componentes Vue de header/sidebar.
- Props compartidas de Inertia.
- Pruebas Feature de autenticación, contexto y autorización.

La ubicación final debe respetar el monolito modular por dominios del documento 10 y evitar convertir `routes/web.php`, controladores o `app.js` en archivos monolíticos.

## 12. Riesgos

| Riesgo | Impacto | Mitigación exigida |
|---|---|---|
| Implementar dashboard antes de autenticación | Pantallas públicas o retrabajo | Login, sesión y middleware primero. |
| Crear sidebar sin permisos reales | Seguridad solo visual | Backend autoriza cada ruta y acción. |
| Ignorar empresa/sucursal/terminal | Caja, impresión y reportes mezclados | Resolver contexto en backend antes de módulos. |
| Interpretar caja global como caja de todo el sistema | Mezcla empresas, sucursales o terminales | Acotarla siempre a sucursal, terminal y turno. |
| Usar solo el usuario de sesión para trazabilidad | No identifica al operador físico real | Registrar sesión, operador y autorizador cuando aplique. |
| Permitir que el frontend elija modalidad | Exposición de módulos indebidos | Resolver modalidad exclusivamente en backend. |
| Tratar feature flags como permisos | Acceso no autorizado | Validar módulos y permisos como controles independientes. |
| Dar acceso invisible a soporte | Cambios sin responsabilidad | Identidad explícita, mínimo privilegio y auditoría completa. |
| Usar roles documentales no sembrados | Navegación o acceso inconsistente | Aprobar mapeo y ajustar datos versionadamente. |
| Usar `inventory.adjust` para permitir lectura | Escalación de privilegios | Crear `inventory.view`. |
| Usar permisos de creación como permisos de lectura | Menús y acciones demasiado amplios | Separar capacidades por intención. |
| Implementar Blade si el objetivo es Inertia/Vue | Trabajo desechable y doble arquitectura | Instalar stack objetivo antes de UI. |
| Instalar un starter kit | Estructura y flujos no alineados | Autenticación propia controlada. |
| Crear enlaces a módulos inexistentes | Navegación rota o falsa sensación de avance | Usar estado pendiente/deshabilitado sin enlaces. |
| Codificar roles directamente en cada vista | Matriz rígida y difícil de auditar | Resolver permisos centralmente. |
| Guardar contexto libre en sesión | Acceso cruzado o datos mezclados | Validar cada contexto contra asignaciones backend. |
| Separar SuperAdmin sin necesidad real | Complejidad multiempresa prematura | Mantener mapeo temporal hasta justificarlo. |
| Usar soft delete para ocultar una orden o ítem con efecto operativo | Reportes incompletos y pérdida de trazabilidad financiera | Aplicar estados, anulaciones, reversos o compensaciones auditadas. |
| Implementar Caja sin política de reversos | Movimientos imposibles de cuadrar o auditar | Aprobar estado/reverso explícito o movimiento compensatorio antes del módulo. |
| Emitir conceptos fiscales sin snapshot SAT | Pre-facturas históricas inconsistentes | Diseñar perfil fiscal de producto y snapshot por concepto antes de Fiscal. |
| Agregar índices sin consultas reales | Mayor costo de escritura y complejidad innecesaria | Medir y validar con `EXPLAIN`. |

### 12.1 Matriz de compuertas por fase

| Clasificación | Temas | Efecto |
|---|---|---|
| No bloquea Fase 1 | Facturación parcial, índices compuestos futuros, biométrico, PAC/CFDI real y Caja funcional todavía no implementada | Identidad, contexto, permisos y shell pueden avanzar una vez aprobadas sus decisiones propias. |
| Debe cerrarse antes del sidebar | Modalidad comercial, feature flags y reglas de visibilidad de módulos | Sin esta decisión no debe construirse navegación definitiva. |
| Debe cerrarse antes de POS | Política de no eliminar órdenes o ítems con efecto operativo y snapshots fiscales si se imprimen o pre-facturan conceptos | Bloquea flujos POS reales, no el shell. |
| Debe cerrarse antes de Caja | Semántica de caja compartida, acciones que requieren gerente, reversos/estado de movimientos y regla de caja abierta por sucursal/terminal | Bloquea Caja operativa. |
| Debe cerrarse antes de Facturación | Perfil fiscal de productos, snapshot fiscal por concepto y relación múltiple con órdenes/folios si aplica | Bloquea pre-factura avanzada y CFDI. |

## 13. Cierre de aprobación documental

Las compuertas documentales de Fase 1 quedan cerradas:

- [x] El mapeo temporal de roles está aprobado.
- [x] `SuperAdmin` comparte temporalmente `administrator`; su separación queda pospuesta.
- [x] Los diez permisos mínimos faltantes están aprobados.
- [x] Los permisos se incorporarán posteriormente mediante un ajuste idempotente y versionado, nunca mediante inserción manual.
- [x] La resolución backend de empresa, sucursal y terminal está definida como requisito.
- [x] Las tres modalidades comerciales y su fuente `settings` con alcance `company` están aprobadas.
- [x] `hotel_restaurant` queda aprobado como valor predeterminado, con comportamiento seguro ante ausencia o invalidez.
- [x] Los ocho módulos/feature flags conceptuales están aprobados.
- [x] La navegación se deriva de sesión, contexto, rol, permiso, modalidad, módulo y estado operativo.
- [x] El backend protege rutas y acciones aunque el menú esté oculto.
- [x] La caja global por empresa/sucursal/terminal/turno está aprobada documentalmente.
- [x] `cashier_user_id` se interpreta como referencia operativa, no como propietario exclusivo.
- [x] El biométrico queda fuera y el usuario autenticado será la identidad del cobro normal futuro.
- [x] El sobre mínimo de auditoría para identidad, contexto y autorizaciones está aprobado.
- [x] Laravel Blade es el stack de vistas; Tailwind y Vite permanecen como base.
- [x] Breeze, Jetstream y Fortify quedan excluidos por ahora.
- [x] Los archivos probablemente autorizables están identificados.
- [x] Login, shell y Panel mínimo tienen límites de alcance claros.
- [x] POS, Caja, Hotel, Facturación, KDS, Reportes, Impresión e Inventario operativo quedan fuera de Fase 1.
- [x] No existe un cambio de estructura de base de datos que bloquee identidad y shell.
- [x] Las pruebas básicas de autenticación, contexto y autorización forman parte del alcance futuro.

### 13.1 Autorizaciones que siguen siendo separadas

La aprobación documental no concede todavía permiso para:

- Reconstruir o modificar la base `atlas_core`.
- Ejecutar migraciones, reset, refresh o seeders.
- Ejecutar el ajuste idempotente de permisos.
- Ejecutar migraciones o seeders.
- Implementar dashboard, sidebar o módulos funcionales.

Estas acciones solo podrán comenzar mediante un prompt posterior que autorice expresamente la implementación real de Fase 1.

## 14. Resultado documental

Este documento deja especificada la siguiente fase técnica de Atlas Core, pero no implementa ni autoriza automáticamente:

- Login.
- Dashboard.
- Sidebar.
- Rutas.
- Controladores.
- Vistas o páginas Vue.
- Modelos.
- Middleware.
- Cambios de base de datos.
- Instalación de paquetes.
- Integración biométrica o PIN físico.
- Operación real de caja compartida.
- POS, Caja, Hotel, Facturación, KDS, Reportes o Impresión funcional.

La Fase 1 sigue siendo viable y queda limitada a identidad, contexto operativo, autorización, layout, header, sidebar filtrado y Panel mínimo. Las compuertas fiscales, financieras, de Caja y escalabilidad se conservan para los cortes verticales posteriores correspondientes.

Las decisiones documentales de Fase 1 quedan aprobadas. La implementación real no ha comenzado y requiere un prompt separado que autorice alcance, archivos, instalación de dependencias y verificaciones.

Siguiente decisión esperada: preparar y revisar el prompt de implementación real de Fase 1; su preparación no implica ejecutarlo.

## 15. Criterio corregido de PIN y biometría (REVIEW-01)

El login operativo permanece limitado a `username` + password. El PIN no es un
método de inicio de sesión, no se presenta en la pantalla de acceso y se reserva
para una autorización interna adicional de gerente o supervisor sobre acciones
sensibles. Entre sus usos futuros están retiros y ajustes de caja, descuentos
especiales, cancelaciones, anulaciones o reversas, diferencias de cierre y
reimpresiones sensibles.

Cada autorización debe registrar, sin almacenar el PIN: actor solicitante,
autorizador, permiso y acción, entidad afectada, fecha/hora, empresa, sucursal,
terminal, motivo y resultado. El permiso previo sigue siendo obligatorio; conocer
un PIN no concede por sí solo acceso ni sustituye la identidad del autorizador.

La biometría tampoco se presenta como botón de login. Su flujo futuro comenzará
cuando el lector y el agente local detecten una huella, resuelvan un usuario activo
y permitan al backend aplicar contexto, permisos y auditoría. Deben registrarse
terminal, usuario resuelto, fecha/hora, resultado e intentos fallidos, sin guardar
imágenes de huella. El almacenamiento de plantillas biométricas y la integración
con SDK quedan fuera de esta fase y requieren una decisión específica de seguridad
y cumplimiento.

Resultado de REVIEW-01: los accesos visuales de PIN y biometría, junto con su
modal informativo, se retiraron del login Blade. Se conservan mostrar/ocultar
contraseña, prevención de doble envío, estado de carga y diseño responsivo.

## 16. Herramientas visuales y desarrollo local (UI-TOOLS-01)

SweetAlert2 se instala mediante NPM y se compila con Vite; no se carga desde CDN.
Los helpers reutilizables viven en `resources/js/shared/alerts.js` y las pantallas
los importan sin trasladar su lógica a `app.js`. La integración inicial no muestra
alertas al cargar el login ni reemplaza todavía la validación nativa.

Durante desarrollo se mantienen en ejecución `php artisan serve` y
`npm.cmd run dev` en terminales separadas. `npm.cmd run build` genera el paquete
final. Ante assets desactualizados se revisan el estado del servidor Vite y
`public/hot`, se limpia caché Laravel con `php artisan optimize:clear` cuando
corresponda y se usa hard reload o caché deshabilitada en DevTools. Ninguno de
estos pasos autoriza cambios de base de datos.
