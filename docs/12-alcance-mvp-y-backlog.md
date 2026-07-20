# 12. Alcance MVP y Backlog

## 1. Objetivo del documento

Definir el alcance acumulado y el backlog inicial de la nueva plataforma hotel + restaurante + POS antes de crear el proyecto Laravel, instalar dependencias, generar migraciones o escribir código.

Este documento usa como base los documentos `00`, `04`, `05`, `06`, `07`, `08`, `09`, `10` y `11`. Consolida:

- Qué debe quedar operativo en la primera versión.
- Qué solo debe quedar preparado.
- Qué queda expresamente fuera.
- En qué orden debe implementarse.
- Qué dependencias y riesgos tiene cada bloque.
- Qué criterios permiten aceptar o rechazar un entregable.

Este alcance acumulado no autoriza todavía la creación del Laravel nuevo. Primero deben revisarse y aprobarse formalmente los documentos 14 y 16, además de la compuerta técnica correspondiente.

## 2. Principios para definir el MVP

| Principio | Aplicación al alcance |
|---|---|
| Operación completa antes que amplitud | El MVP debe cerrar flujos reales de venta, caja, hotel, cocina e impresión |
| Arquitectura correcta desde el inicio | Tenant, sucursal, terminal, dominios, API y auditoría no se dejan para después |
| Una operación inicial, modelo escalable | Una empresa, sucursal y terminal activas; estructura preparada para varias |
| Sin integraciones ficticias | PAC, banco, cerraduras, encoder y biométrico no se presentan como integrados sin proveedor |
| Hardware desacoplado | El agente y la cola sí entran; los adaptadores propietarios esperan definición |
| Datos antes que pantallas aisladas | Cada pantalla opera sobre entidades, estados y permisos definidos |
| API-first real | Casos de uso críticos no dependen exclusivamente de Inertia o del navegador |
| PWA conectada | La experiencia es instalable y responsive, pero las transacciones requieren backend |
| Seguridad verificable | Menú visible no sustituye permisos, Policies, PIN y auditoría |
| Deuda explícita | Lo pospuesto queda registrado como futuro, no oculto dentro del MVP |
| Proveedor con frontera clara | Una dependencia externa bloquea su integración concreta, no todo el núcleo |
| Criterios observables | Cada entregable tiene resultado verificable, no solo “pantalla terminada” |

Reglas de control:

- Ningún elemento entra al MVP solo porque “sería útil”.
- Ningún elemento sale del MVP si rompe un flujo extremo a extremo ya decidido.
- Un placeholder visual no cuenta como funcionalidad terminada.
- “Preparado” significa que existen modelo, contratos y puntos de extensión necesarios; no significa integración física activa.
- El sistema actual se usa para validar comportamiento, no para copiar estructura o código.

## 3. Alineacion posterior de MVP 1

Este documento conserva el alcance acumulado y no debe leerse como contrato final de MVP 1. La línea base posterior de los documentos 14 y 16 define MVP 1 como DA POS actual reconstruido funcionalmente con arquitectura nueva + hotel básico integrado, usando MySQL inicial portable a PostgreSQL futuro.

MVP 1 debe conservar como alcance base: dashboard/panel básico, ventas, reportes mínimos, reimpresión auditada de tickets/precuentas/comandas/cortes según permisos, caja base, apertura, turno activo, mesas activas/cuentas abiertas, cobro rápido/venta rápida, ingresos/retiros/ajustes, efectivo, tarjeta manual, pago mixto, cierre, diferencias, POS touch, piso/mesas, productos, categorías, variantes, modificadores, precuenta, ticket final, comanda básica, KDS básico, split payment básico por selección de items, descuento global básico, descuento colaborador/asociado por item, propina simple, botones mínimos por item, seguridad, usuarios, roles, permisos, PIN, pisos/áreas, cocinas/centros de preparación básicos, configuración lógica de impresoras, agente local/cola de impresión, inventario básico, hotel básico y cargos de restaurante a habitación.

Los casos avanzados quedan para MVP 2 o MVP 3/Futuro según la matriz: split avanzado por persona, recomposición, reaperturas avanzadas, reglas complejas de propina/descuento, promociones, cortesías avanzadas, PAC real, banco automático, cerraduras, encoder, biométrico, apps, multiempresa/multisucursal real, BI, offline transaccional e inventario avanzado.

## 3. Qué significa MVP en este proyecto

El MVP es la primera versión operable para una empresa, una sucursal y una terminal principal, capaz de ejecutar en ambiente controlado los procesos diarios esenciales de restaurante y hotel.

No es:

- Una maqueta navegable.
- Un POS sin caja.
- Un PMS sin pagos ni cargos.
- Un KDS sin historial.
- Una pantalla que imprime directamente desde Laravel.
- Una base de datos diseñada solo para una sucursal.
- Una promesa de integraciones de proveedor todavía no verificadas.

El MVP debe demostrar estos recorridos completos:

1. Configurar tenant, sucursal, terminal, usuarios, roles, permisos, áreas, dispositivos y catálogos.
2. Abrir turno de caja.
3. Crear venta de mesa o venta rápida.
4. Enviar items a centros de preparación, KDS/Expo e impresión.
5. Cobrar completo, dividido, mixto o registrar tarjeta manual.
6. Cerrar caja con movimientos, conteo y diferencia.
7. Crear reserva, recibir anticipo, hacer check-in y operar una estancia.
8. Cargar una venta de restaurante a habitación.
9. Ejecutar check-out y liquidar el folio.
10. Asignar limpieza, medir inicio/fin y registrar mantenimiento.
11. Registrar inventario básico.
12. Preparar datos fiscales y relaciones sin timbrar con PAC.
13. Auditar acciones sensibles y fallos de hardware.

## 4. Alcance funcional del MVP

### Núcleo técnico

- Laravel nuevo cuando este contrato sea aprobado.
- MySQL como motor inicial de MVP 1 por disponibilidad/costo, con diseño portable para migración futura a PostgreSQL.
- Arquitectura modular por dominios.
- Backend API-first.
- Inertia + Vue dentro del mismo proyecto.
- Web/PWA responsive e instalable como primera superficie; APK Android después.
- Jobs, eventos, colas e idempotencia para procesos críticos.
- Trazabilidad de tenant, sucursal, terminal, usuario y turno.

### Núcleo operativo

- Tenant, módulos y branding básico.
- Sucursal, áreas físicas y configuración heredable.
- Terminal principal y registro de dispositivos.
- Usuarios, membresías, roles y permisos configurables.
- PIN para acciones sensibles.
- Auditoría base y eventos de seguridad.
- Reportes operativos mínimos.

### Restaurante / POS

- POS touch, mesa, venta rápida y mostrador.
- Piso, áreas y mesas persistentes.
- Productos, categorías, variantes, modificadores, precios e impuestos.
- Orden/carrito persistente en backend.
- Precuenta, propinas, descuentos y cancelaciones.
- Pago completo, dividido y mixto.
- Tickets y comandas.
- Delivery manual como canal, sin agregador.

### Caja / pagos

- Caja por sucursal, terminal, turno y cajero.
- Turno normal o extendido configurable.
- Apertura, movimientos, cortes parciales, conteo, diferencias y cierre.
- Efectivo, transferencia manual, tarjeta manual y pagos mixtos.
- Referencia y autorización bancaria.
- Conciliación operativa.

### Hotel / PMS

- Tipos de habitación, habitaciones y estados.
- Huéspedes, reservas, calendario, tarifas básicas y anticipos.
- Check-in, estancia, folio, cargos y check-out.
- Cargo de restaurante a estancia activa.
- Limpieza, revisión, mantenimiento y prioridad editable.
- Registro lógico de llaves preparado, sin programación física.

### KDS / Expo

- Centros de preparación configurables.
- Routing por producto, categoría, canal y área.
- KDS por centro.
- Expo configurable.
- Estados, temporizadores e historial.
- KDS, impresora, ambos o solo registro.

### Hardware

- Agente local base.
- Pairing, heartbeat, revocación y estado.
- Cola de trabajos con reintentos.
- Impresora POS, impresoras de cocina y cajón.
- Registro lógico de terminal bancaria, encoder, cerraduras y biométrico.

### Inventario y fiscal

- Existencias, entradas, salidas y ajustes.
- Datos fiscales, RFC, régimen, uso CFDI y código postal.
- Series y folios internos por sucursal.
- Relación venta/pago/factura/cliente/folio.
- Sin timbrado PAC.

## 5. Módulos incluidos en MVP

| Módulo | Entra en MVP | Alcance MVP | Fuera del MVP | Motivo |
|---|---|---|---|---|
| Núcleo Laravel | Sí | Proyecto nuevo modular, configuración base y ambientes | Microservicios | Reducir complejidad inicial |
| MySQL inicial / PostgreSQL futuro | Sí | Modelo aprobado, constraints, índices y scoping portables | PostgreSQL queda como migración futura | El motor inicial es MySQL y debe evitar dependencia fuerte de un motor |
| API | Sí | Contratos v1 para flujos críticos | API pública para terceros | Necesaria para PWA, agente y APK futura |
| Inertia/Vue | Sí | Panel y operación | Frontend separado | Stack cerrado |
| PWA | Sí | Instalable, responsive, conectividad visible | Offline transaccional y APK real | Decisión cerrada |
| Tenant | Sí | Modelo y contexto; una empresa activa | SaaS comercial multi-cliente | Preparación estructural |
| Sucursal | Sí | Modelo y contexto; una sucursal activa | Varias sucursales productivas iniciales | Evitar complejidad operativa prematura |
| Terminal | Sí | Modelo, contexto y una terminal principal | Flota productiva multi-terminal | Caja y hardware la necesitan |
| Seguridad | Sí | Usuarios, roles, permisos, sesiones y PIN | Biométrico real | Operación segura |
| Auditoría | Sí | Acciones críticas, estados y errores | BI de auditoría avanzado | Trazabilidad obligatoria |
| Catálogo | Sí | Productos, variantes, modificadores, servicios, precios e impuestos | Promociones avanzadas | Base compartida |
| Restaurante/POS | Sí | Mesa, rápida, piso, carrito, precuenta, cobros y cancelaciones | Agregadores y logística avanzada | Núcleo comercial |
| Caja | Sí | Turnos, movimientos, cortes, diferencias y cierre | Tesorería corporativa | Todo cobro requiere control |
| Pagos | Sí | Efectivo, mixto, transferencia y tarjeta manual | Integración bancaria automática | Proveedor pendiente |
| KDS/Expo | Sí | Centros, estaciones, estados, tiempos y routing | Optimización predictiva | Operación de cocina |
| Hotel/PMS | Sí | Reservas, calendario, tarifas, estancia, folio y cargos | Channel manager y revenue management | Dominio decidido desde v1 |
| Limpieza/mantenimiento | Sí | Tareas, tiempos, incidencias y prioridad | SLA avanzado y automatización | Flujo básico medible |
| Inventario | Sí | Existencias, entradas, salidas y ajustes | Recetas, compras, mermas, traspasos y costeo | Alcance básico cerrado |
| Dispositivos | Sí | Registro, asignación, estado y agente | Gestión MDM completa | Hardware necesita contexto |
| Impresión | Sí | Cola, plantillas, POS, cocina, caja y reintentos | Diseño visual avanzado | Requisito operativo |
| Cajón | Sí | Comando separado y auditado | Automatizaciones propietarias | Caja física |
| Facturación preparada | Sí | Datos fiscales, series, documentos y relaciones | Timbrado/cancelación PAC real | PAC pendiente |
| Llaves/acceso preparado | Sí | Credencial lógica, asignación, vigencia y revocación | Encoder/cerraduras reales | Hardware pendiente |
| Reportes | Sí | Ventas, caja, pagos, ocupación, inventario, dispositivos y auditoría | BI predictivo | Validación operativa |
| Branding | Sí | Logo, nombre y color de acento | Constructor de temas | UI base fija |

## 6. Módulos fuera del MVP

Quedan expresamente fuera:

- APK Android real.
- App nativa iOS.
- Timbrado, cancelación y consulta CFDI con PAC real.
- Integración automática con terminal bancaria.
- Reembolsos o cancelaciones ejecutados automáticamente en banco.
- Programación física con encoder.
- Integración real con cerraduras.
- Integración biométrica real.
- Channel manager.
- Reservas públicas online.
- Motor de tarifas dinámicas y revenue management.
- Inventario avanzado con recetas, mermas, compras, proveedores, traspasos y costeo.
- Offline transaccional de ventas, cobros, caja, hotel, inventario o facturación.
- Multi-tenant comercial con varios clientes reales.
- Varias sucursales operando en producción desde el primer día.
- Flota multi-terminal desplegada desde el primer día.
- Constructor completo de temas.
- Integración automática con Uber Eats, DiDi Food, Rappi u otros agregadores.
- Logística avanzada de delivery.
- BI avanzado, predicciones y data warehouse.
- Migración histórica completa sin alcance y conciliación aprobados.
- Control de asistencia laboral biométrico.
- Tarjetas maestras físicas sin hardware verificado.

Regla: excluir una integración no elimina su entidad o contrato cuando el modelo aprobado exige dejarla preparada.

## 7. Backlog por fases

Prioridades:

- `P0`: bloquea el inicio o la consistencia del sistema.
- `P1`: obligatorio para operar el MVP.
- `P2`: obligatorio para completar o estabilizar el MVP, pero puede desarrollarse después del núcleo.
- `P3`: futuro, no forma parte del MVP.

| Backlog | Prioridad | Fase sugerida | Dependencias | Riesgo | Observaciones |
|---|---|---|---|---|---|
| Aprobar alcance y backlog | P0 | Fase 0 | Documentos 00–11 | Alcance móvil | Este documento es el contrato |
| Definir ambientes MySQL inicial y ruta futura PostgreSQL | P0 producción | Fase 0 | Infraestructura | Salida sin backups | El proveedor no cambia el modelo portable |
| Crear núcleo modular Laravel | P0 | Fase 1 | Alcance aprobado | Monolito sin límites | Aún no autorizado por este documento |
| Configurar MySQL inicial y health checks | P0 | Fase 1 | Proveedor/ambiente | Fallos tardíos | Sin migraciones improvisadas; portabilidad a PostgreSQL documentada |
| Definir contexto tenant/sucursal/terminal | P0 | Fase 2 | Núcleo | Fuga de datos | Una unidad activa inicial |
| Implementar usuarios, roles y permisos | P0 | Fase 2 | Contexto | Acceso inseguro | Roles configurables |
| Implementar auditoría e idempotencia base | P0 | Fase 2 | Contexto/Identity | Duplicados sin rastro | Transversal |
| Registrar terminales, agentes y dispositivos | P1 | Fase 2 | Branch/Identity | Hardware cruzado | Agente lógico desde base |
| Implementar áreas y recursos físicos | P1 | Fase 3 | Branch | POS/PMS sin ubicación | Mesas y habitaciones derivan de recursos |
| Implementar catálogo base | P1 | Fase 3 | Tenant/Branch | Venta inconsistente | Variantes y snapshots |
| Implementar inventario básico | P2 | Fase 3/12 | Catálogo/Branch | Stock no conciliable | Sin recetas |
| Implementar caja y turnos | P0 | Fase 4 | Terminal/Identity | Cobros sin turno | Incluye 24/7 configurable |
| Implementar pagos base | P0 | Fase 4 | Caja/Catálogo | Saldos incorrectos | Efectivo, mixto, tarjeta manual |
| Implementar conciliación y diferencias | P1 | Fase 4 | Pagos/Caja | Cierre incorrecto | Motivos y PIN |
| Implementar orden/carrito persistente | P0 | Fase 5 | Catálogo/Terminal | Estado perdido | No sesión navegador |
| Implementar POS mesa y venta rápida | P1 | Fase 5 | Orden/Caja | Flujo incompleto | Touch |
| Implementar split, propina y descuentos | P1 | Fase 5 | Pagos/Permisos | Totales incorrectos | Casos de regresión |
| Implementar cancelaciones | P1 | Fase 5 | Audit/PIN | Fraude o inconsistencias | Sin borrar registros |
| Implementar centros y routing | P1 | Fase 6 | POS/Catálogo/Áreas | Comandas mal dirigidas | Configurable |
| Implementar KDS y estados | P1 | Fase 6 | Preparation | Pedidos perdidos | Historial y temporizador |
| Implementar Expo | P1 | Fase 6 | KDS | Liberación incompleta | Consolidación |
| Implementar habitaciones y tarifas | P1 | Fase 7 | Branch/Catálogo | PMS aislado | Tarifas básicas |
| Implementar huéspedes y reservas | P1 | Fase 7 | Rooms/Rates | Calendario inconsistente | Anticipos |
| Implementar check-in/out y folio | P1 | Fase 7 | Pagos/Caja | Saldos hoteleros incorrectos | Validar estancia activa |
| Implementar limpieza y mantenimiento | P2 | Fase 7 | Rooms/Identity | Habitaciones no disponibles | Tiempos reales |
| Implementar cargo POS a habitación | P0 integración | Fase 8 | POS/PMS/Payments | Doble cargo | Idempotencia |
| Implementar estructura fiscal | P2 | Fase 9 | Sales/PMS/Payments | Rehacer relaciones | Sin PAC |
| Implementar agente local base | P1 | Fase 10 | Device/API/Queues | Hardware acoplado | Pairing y heartbeat |
| Implementar cola de impresión | P1 | Fase 10 | Agent/Printing | Tickets perdidos | Reintentos |
| Integrar impresoras y cajón MVP | P1 salida | Fase 10 | Hardware real | UAT incompleta | Modelos pendientes de seleccionar |
| Preparar llaves/accesos lógicos | P2 | Fase 11 lógica | PMS/Device | Integración futura difícil | Sin SDK |
| Implementar reportes mínimos | P1 | Fase 13 | Datos estabilizados | Reportes no cuadran | Comparar contra operación |
| Completar PWA/kiosco/responsive | P1 | Fase 14 | Flujos estables | UI sin operación real | Conectividad visible |
| Ejecutar UAT y regresión | P0 salida | Fase 15 | Todo MVP | Fallos productivos | Escenarios extremos |
| Definir migración mínima | P2 salida | Fase 16 | UAT/datos fuente | Migrar deuda | Historial completo fuera |
| Integraciones de proveedor | P3 | Futuro | Proveedor real | Adaptador ficticio | PAC, banco, accesos |

## 8. Backlog técnico

| ID | Entregable técnico | Prioridad | Dependencias | Criterio de aceptación |
|---|---|---|---|---|
| TEC-001 | Estructura modular por dominios | P0 | Alcance aprobado | Dependencias entre dominios documentadas y verificables |
| TEC-002 | Conexión MySQL inicial y ambientes | P0 | Infraestructura | Aplicación conecta con configuración separada por ambiente y criterios de portabilidad a PostgreSQL |
| TEC-003 | Contexto operativo | P0 | Tenant/Branch/Terminal | Toda operación crítica resuelve contexto válido |
| TEC-004 | API v1 | P0 | Núcleo | Flujos críticos tienen contrato estable |
| TEC-005 | Adaptador Web/Inertia | P1 | Actions/Queries | Web no duplica reglas de API |
| TEC-006 | Idempotencia | P0 | Base de datos portable | Repetir solicitud crítica no duplica efecto |
| TEC-007 | Outbox/eventos post-commit | P1 | Jobs/DB | Eventos críticos no se pierden entre transacción y cola |
| TEC-008 | Colas separadas | P1 | Infraestructura | Hardware, impresión, fiscal y reportes tienen aislamiento |
| TEC-009 | Manejo uniforme de errores | P1 | API/Web | Validación, conflicto, permiso y fallo externo se distinguen |
| TEC-010 | Observabilidad base | P1 | Logs/Jobs | Errores, jobs y agentes pueden diagnosticarse |
| TEC-011 | Backups y restauración | P0 producción | Proveedor MySQL inicial y ruta PostgreSQL futura | Restauración probada antes de producción |
| TEC-012 | Pruebas de arquitectura | P1 | Estructura modular | Se detectan dependencias prohibidas |
| TEC-013 | Pruebas de scoping | P0 | Contexto | Un tenant/sucursal no accede a otro |
| TEC-014 | Estrategia de concurrencia | P0 | Casos críticos | Doble pago, turno o estancia quedan protegidos |
| TEC-015 | Política PWA conectada | P1 | Frontend/API | Desconexión bloquea mutaciones y evita reenvío duplicado |

No entra en este backlog técnico MVP:

- Separar microservicios.
- Kubernetes por defecto.
- Event sourcing completo.
- Base local transaccional en navegador.
- Sincronización offline de ventas.

## 9. Backlog funcional

| ID | Entregable funcional transversal | Prioridad | Dependencias | Criterio de aceptación |
|---|---|---|---|---|
| FUN-001 | Configuración de empresa | P1 | Tenant | Nombre, logo, acento, moneda y zona horaria visibles |
| FUN-002 | Configuración de sucursal | P1 | Branch | Áreas, horario y reglas operativas disponibles |
| FUN-003 | Configuración de terminal | P1 | Device | Terminal, caja y dispositivos asignables |
| FUN-004 | Catálogos base | P1 | Tenant/Branch | Productos, servicios, variantes, precios e impuestos operables |
| FUN-005 | Clientes y huéspedes | P1 | Identity/Catalog/PMS | Datos separados y reutilizables según contexto |
| FUN-006 | Alertas operativas | P2 | Devices/Cash/PMS/KDS | Caja, habitación y hardware muestran estados críticos |
| FUN-007 | Reportes mínimos | P1 | Dominios estables | Ventas, caja, pagos, ocupación y auditoría cuadran |
| FUN-008 | Búsqueda y filtros | P2 | Queries | Pantallas principales filtran por sucursal, fecha y estado |
| FUN-009 | Motivos y confirmaciones | P1 | Security/Audit | Acciones sensibles exigen motivo cuando corresponda |
| FUN-010 | Exportación mínima | P2 | Reporting | Formato final sujeto a validación operativa |

## 10. Backlog de hardware

| ID | Entregable | MVP/Futuro | Dependencia | Criterio de aceptación |
|---|---|---|---|---|
| HW-001 | Registro de terminales y dispositivos | MVP | Tenant/Branch | Cada dispositivo tiene alcance y estado |
| HW-002 | Pairing de agente | MVP | API/Seguridad | Agente se vincula y puede revocarse |
| HW-003 | Heartbeat y salud | MVP | Agent | Estado y último contacto visibles |
| HW-004 | Cola común de hardware | MVP | Jobs/base de datos portable | Claim, lease, resultado y reintento auditables |
| HW-005 | Impresión POS | MVP | Impresora seleccionada | Ticket se imprime o queda en error/reintento |
| HW-006 | Impresión cocina | MVP | Centros/impresoras | Comanda se enruta por centro |
| HW-007 | Reimpresión | MVP | Permiso/PIN | Reimpresión deja auditoría |
| HW-008 | Apertura de cajón | MVP | Cajón/impresora | Comando separado del ticket y ligado al turno |
| HW-009 | Redirección de impresión | MVP | Más de una ruta válida | Fallo permite redirigir con permiso |
| HW-010 | Registro de terminal bancaria externa | MVP | Modelo manual | Pago guarda referencia/autorización |
| HW-011 | Contrato para banco automático | Preparado | Proveedor pendiente | Existe frontera sin adaptador real |
| HW-012 | Registro lógico de encoder/cerradura | Preparado | Device | Se pueden catalogar sin integración |
| HW-013 | Integración encoder/cerradura | Futuro | Marca/modelo/SDK | Fuera del MVP |
| HW-014 | Registro lógico biométrico | Preparado | Seguridad/Device | Sin plantilla biométrica |
| HW-015 | Integración biométrica | Futuro | Proveedor/Legal | Fuera del MVP |

Bloqueos:

- La selección de impresoras y cajón no bloquea el núcleo, pero sí las pruebas físicas y la salida operativa del MVP.
- Terminal bancaria, encoder, cerraduras y biométrico no bloquean el MVP porque su integración real está fuera.

## 11. Backlog de facturación

| ID | Entregable | Prioridad | MVP/Futuro | Criterio de aceptación |
|---|---|---|---|---|
| FIS-001 | Perfil fiscal | P1 | MVP | RFC, razón social, régimen, uso y código postal se validan |
| FIS-002 | Series y folios internos | P1 | MVP | Serie pertenece a tenant/sucursal y no colisiona |
| FIS-003 | Documento fiscal interno | P1 | MVP | Conserva totales, conceptos y estado preparado |
| FIS-004 | Relación con orden | P1 | MVP | Venta facturable se vincula sin duplicarse |
| FIS-005 | Relación con folio hotelero | P1 | MVP | Hospedaje y cargos quedan trazables |
| FIS-006 | Relación con pagos | P1 | MVP | Documento identifica pagos aplicados |
| FIS-007 | Factura mixta preparada | P2 | MVP preparado | Modelo soporta orden + folio; regla final pendiente |
| FIS-008 | Timbrado PAC | P3 | Futuro | Requiere PAC y sandbox |
| FIS-009 | Cancelación PAC | P3 | Futuro | Requiere reglas SAT/PAC |
| FIS-010 | XML/PDF y reenvío | P3 | Futuro | Requiere PAC y almacenamiento |

El MVP no debe afirmar que emite CFDI timbrado. Debe mostrar con claridad que el documento está preparado o pendiente de integración fiscal.

## 12. Backlog de hotel

| ID | Entregable | Prioridad | Dependencias | Criterio de aceptación |
|---|---|---|---|---|
| PMS-001 | Tipos de habitación | P1 | Tenant | Capacidad y tarifa base configurables |
| PMS-002 | Habitaciones y estados | P1 | Branch/Areas | Estado e historial por habitación |
| PMS-003 | Tarifas básicas | P1 | RoomType | Vigencias no se superponen inválidamente |
| PMS-004 | Huéspedes | P1 | Tenant | Titular y acompañantes registrables |
| PMS-005 | Reservas | P1 | Rooms/Rates/Guests | Crear, editar, confirmar y cancelar |
| PMS-006 | Calendario de ocupación | P1 | Reservations/Stays | Muestra reservas, ocupación y bloqueos |
| PMS-007 | Anticipos | P1 | Payments | Pago se asigna a reserva y conserva trazabilidad |
| PMS-008 | Check-in | P1 | Reservation/Room | Crea estancia activa sin doble ocupación |
| PMS-009 | Folio hotelero | P1 | Stay | Saldo y cargos consultables |
| PMS-010 | Check-out | P1 | Folio/Payments | Liquida, cierra estancia y cambia habitación |
| PMS-011 | Limpieza | P2 | Rooms/Users | Asignar, iniciar, terminar y revisar con tiempos |
| PMS-012 | Mantenimiento | P2 | Rooms/Areas | Incidencia bloquea y libera con historial |
| PMS-013 | Prioridad de habitación | P2 | Reservation/Housekeeping | Sugerencia editable por rol autorizado |
| PMS-014 | Llave lógica | P2 | Stay/Access | Asignar, vencer, reponer y revocar sin hardware |
| PMS-015 | Reservas públicas | P3 | Portal/pagos | Fuera del MVP |
| PMS-016 | Channel manager | P3 | Proveedor | Fuera del MVP |
| PMS-017 | Tarifas dinámicas | P3 | Motor avanzado | Fuera del MVP |

## 13. Backlog de restaurante/POS

| ID | Entregable | Prioridad | Dependencias | Criterio de aceptación |
|---|---|---|---|---|
| POS-001 | Catálogo touch | P1 | Catalog | Categorías, productos y búsqueda operables |
| POS-002 | Variantes | P1 | Catalog | Variante vendida queda trazable |
| POS-003 | Modificadores | P1 | Catalog | Selecciones y precio quedan en línea |
| POS-004 | Orden persistente | P0 | Sales/API | Recuperable en otra carga/dispositivo autorizado |
| POS-005 | Piso y mesas | P1 | Areas/Resources | Mesa libre/ocupada y sesión activa consistentes |
| POS-006 | Venta en mesa | P1 | TableSession/Order | Abrir, agregar, preparar y cobrar |
| POS-007 | Venta rápida/mostrador | P1 | Order | Cobro sin mesa |
| POS-008 | Delivery manual | P2 | SalesChannel | Orden se identifica como delivery sin agregador |
| POS-009 | Precuenta | P1 | Order/Printing | No cierra ni paga la orden |
| POS-010 | Pago completo | P1 | Payments/Cash | Saldo termina en cero |
| POS-011 | Pago dividido | P1 | PaymentAllocations | Items/montos pagados no se duplican |
| POS-012 | Pago mixto | P1 | PaymentMethods | Desglose por método conserva total |
| POS-013 | Propina | P1 | Payment/Order | Monto/porcentaje queda reportable |
| POS-014 | Descuento | P1 | Permission/PIN | Motivo y autorizador quedan auditados |
| POS-015 | Cancelación de item/orden | P1 | Permission/Audit | No elimina historial ni preparación |
| POS-016 | Ticket | P1 | Printing/Agent | Estado visible y reintento disponible |
| POS-017 | Cambio de mesa | P2 | TableSession | Historial de origen/destino |
| POS-018 | Unión/división de mesas | P3 o validación | Operación | No bloquea MVP salvo decisión operativa |

## 14. Backlog de caja/pagos

| ID | Entregable | Prioridad | Dependencias | Criterio de aceptación |
|---|---|---|---|---|
| CASH-001 | Apertura de turno | P0 | Terminal/User | Fondo, cajero, terminal y hora registrados |
| CASH-002 | Turno normal/24h | P1 | BranchSettings | Configurable sin depender de medianoche |
| CASH-003 | Movimientos | P1 | CashShift | Ingreso, retiro y ajuste con motivo |
| CASH-004 | Cortes parciales | P2 | CashShift | No cierran el turno |
| CASH-005 | Conteo y cierre | P0 | Payments | Esperado, declarado y diferencia quedan guardados |
| CASH-006 | Diferencias | P1 | Permission/PIN | Sobrante/faltante requiere justificación |
| CASH-007 | Pago efectivo | P1 | OpenShift | Recibido, cambio y aplicación correctos |
| CASH-008 | Tarjeta manual | P1 | OpenShift/Device | Referencia y autorización registradas |
| CASH-009 | Transferencia manual | P2 | PaymentMethod | Referencia y confirmación auditables |
| CASH-010 | Pago mixto | P1 | Allocations | Total aplicado coincide |
| CASH-011 | Pago dividido | P1 | OrderItems | Parciales no alteran items ya pagados |
| CASH-012 | Conciliación | P1 | Payments/Counts | Diferencias por método visibles |
| CASH-013 | Pendientes entre turnos | P2 | HandoffRule | Transferencia autorizada y trazable |
| CASH-014 | Reembolso interno | P2 | Permission/Audit | Relación con pago original |
| CASH-015 | Integración bancaria | P3 | Proveedor | Fuera del MVP |

## 15. Backlog de KDS/Expo

| ID | Entregable | Prioridad | Dependencias | Criterio de aceptación |
|---|---|---|---|---|
| KDS-001 | Centros de preparación | P1 | Branch/Areas | Crear y configurar modo operativo |
| KDS-002 | Routing | P1 | Catalog/Channels | Items llegan al centro correcto |
| KDS-003 | Estación KDS | P1 | Device/Center | Muestra solo centros asignados |
| KDS-004 | Ticket de preparación | P1 | OrderItems | Existe aunque la impresora falle |
| KDS-005 | Estados y temporizador | P1 | Realtime/API | Nuevo, preparando, listo y cancelado persistentes |
| KDS-006 | Expo | P1 | MultipleCenters | Consolida pedido y muestra faltantes |
| KDS-007 | Liberación | P1 | Expo/Permission | Cambia estado sin borrar tarjeta |
| KDS-008 | Cancelación | P1 | POS/Audit | Cocina recibe cambio y conserva historial |
| KDS-009 | Impresión por centro | P1 | Agent/Printer | Comanda enrutada o error visible |
| KDS-010 | Reimpresión/redirección | P2 | Printing/Permission | Acción auditada |
| KDS-011 | Métricas avanzadas | P3 | Historial estable | Fuera del MVP |

## 16. Backlog de inventario

| ID | Entregable | Prioridad | Dependencias | Criterio de aceptación |
|---|---|---|---|---|
| INV-001 | Almacenes básicos | P2 | Branch/Areas | Almacén pertenece a sucursal |
| INV-002 | Items inventariables | P2 | ProductVariant | Variante controlada de forma única |
| INV-003 | Existencias | P2 | Warehouse | Saldo consultable por almacén |
| INV-004 | Entradas | P2 | StockMovement | Movimiento incrementa y audita |
| INV-005 | Salidas | P2 | StockMovement | Movimiento decrementa según política |
| INV-006 | Ajustes | P2 | Permission/PIN | Diferencia, motivo y autorizador registrados |
| INV-007 | Reporte de movimientos | P2 | Queries | Saldo se reconcilia con libro |
| INV-008 | Descuento automático por venta | P2 validación | POS | Solo si regla básica queda aprobada |
| INV-009 | Recetas e insumos | P3 | Operación | Fuera del MVP |
| INV-010 | Compras/proveedores | P3 | Operación | Fuera del MVP |
| INV-011 | Mermas/traspasos/costeo | P3 | Inventario avanzado | Fuera del MVP |

## 17. Backlog de seguridad/auditoría

| ID | Entregable | Prioridad | Dependencias | Criterio de aceptación |
|---|---|---|---|---|
| SEC-001 | Usuarios y membresías | P0 | Tenant | Usuario opera solo tenants autorizados |
| SEC-002 | Roles configurables | P0 | Permissions | Crear, editar, clonar y asignar |
| SEC-003 | Permisos granulares | P0 | DomainActions | Backend protege cada acción crítica |
| SEC-004 | Alcance por sucursal | P0 | Branch | Usuario no cruza sucursal sin autorización |
| SEC-005 | Sesiones | P1 | Identity | Consultables y revocables |
| SEC-006 | PIN seguro | P0 | TenantUser | Hash, bloqueo e intentos controlados |
| SEC-007 | Autorización sensible | P0 | PIN/Permission | Solicitante, autorizador, acción y motivo auditados |
| SEC-008 | Auditoría de dominio | P0 | Context | Actor, terminal, sucursal y cambio registrados |
| SEC-009 | Auditoría de hardware | P1 | Agent/Jobs | Resultado y error investigables |
| SEC-010 | Idempotencia | P0 | API/PostgreSQL | Duplicado devuelve resultado coherente |
| SEC-011 | Outbox | P1 | Events/DB | Eventos no se pierden |
| SEC-012 | Biométrico | P3 | Proveedor/Legal | Fuera del MVP |

Matriz final de permisos y política de PIN requieren validación operativa antes de UAT.

## 18. Backlog de UI/UX

| ID | Entregable | Prioridad | Dependencias | Criterio de aceptación |
|---|---|---|---|---|
| UX-001 | Tema premium fijo | P1 | Branding | Negro/carbón/acento consistente |
| UX-002 | Branding básico | P1 | Tenant | Logo, nombre y acento configurables |
| UX-003 | Sidebar colapsable | P1 | Permissions/Modules | Menú responde a rol y módulos |
| UX-004 | Header contextual | P1 | Context | Empresa, sucursal, terminal, turno, usuario y red visibles |
| UX-005 | Modo kiosco POS | P1 | POS | Sin navegación administrativa |
| UX-006 | POS escritorio | P1 | POS | Grid y carrito lateral |
| UX-007 | POS tablet | P1 | POS | Carrito lateral/deslizable |
| UX-008 | POS celular | P2 | POS | Carrito inferior y acciones agrupadas |
| UX-009 | KDS horizontal | P1 | KDS | Tarjetas, tiempos y estados legibles |
| UX-010 | Expo | P1 | Fulfillment | Pedido consolidado claro |
| UX-011 | Calendario hotel | P1 | PMS | Ocupación y acciones visibles |
| UX-012 | Limpieza móvil | P2 | Housekeeping | Asignar, iniciar, terminar e incidencia |
| UX-013 | Estados de hardware | P1 | Device | Online, offline, error, reintentando |
| UX-014 | Estado de conectividad | P1 | PWA | Usuario sabe si puede transaccionar |
| UX-015 | Constructor de temas | P3 | Ninguna | Fuera del MVP |

Accesibilidad, tamaños touch, contraste, estados de foco y confirmaciones forman parte de la aceptación, no de una fase decorativa posterior.

## 19. Criterios para entrar al MVP

Un elemento puede incorporarse al backlog comprometido del MVP cuando:

- Pertenece al alcance aprobado de este documento.
- Tiene dominio propietario.
- Tiene entidades y relaciones definidas en el documento 11.
- Tiene dependencia técnica identificada.
- Tiene actor, permiso y contexto operativo definidos.
- Tiene estados y transiciones conocidos.
- Tiene criterio de aceptación verificable.
- Tiene manejo de error y auditoría proporcional al riesgo.
- Si usa hardware, existe dispositivo real o simulación contractual suficiente.
- Si depende de proveedor y la integración es MVP, el proveedor está confirmado.
- No contradice las exclusiones.
- No requiere copiar estructura del sistema anterior.

Un elemento no entra si:

- Solo tiene diseño visual sin flujo.
- Su regla depende de “la primera configuración” o “la única caja”.
- Su estado vive únicamente en el navegador.
- Añade integración externa no acordada.
- No define qué ocurre ante reintento, cancelación o fallo.

## 20. Criterios para salir del MVP

El MVP puede considerarse listo para salida controlada cuando:

### Funcional

- Los recorridos de restaurante, caja, hotel, cargo a habitación, KDS/Expo, inventario y fiscal preparado pasan UAT.
- Pago completo, dividido, mixto y tarjeta manual concilian con caja.
- Reserva, anticipo, check-in, cargos y check-out mantienen saldo correcto.
- KDS y Expo conservan historial.
- Limpieza y mantenimiento registran tiempos y responsables.

### Técnico

- MySQL inicial tiene foreign keys, constraints e índices críticos revisados con criterios portables a PostgreSQL futuro.
- Tenant, sucursal y terminal se validan en todas las operaciones críticas.
- Idempotencia protege cobros, cargos, cierres y trabajos.
- Jobs fallidos son visibles y reintentables.
- Backups y restauración están probados.
- Logs no exponen secretos.

### Hardware

- Agente puede vincularse, revocarse y reportar estado.
- Impresora POS y cocina se validan con hardware final.
- Cajón se abre mediante trabajo separado.
- Fallo de impresora no borra ni duplica venta.

### Seguridad y auditoría

- Roles y permisos están aprobados.
- PIN protege acciones definidas.
- Auditoría permite reconstruir acciones críticas.
- Pruebas de aislamiento entre tenants/sucursales no encuentran fugas.

### Producto

- Las exclusiones están aceptadas por operación.
- Manual operativo y contingencias básicas están definidos.
- No se promete PAC, banco, cerraduras, encoder o biométrico real.
- Existe plan de soporte, rollback y monitoreo.

## 21. Riesgos de meter demasiado alcance

| Riesgo | Consecuencia | Control |
|---|---|---|
| Integrar PAC durante el MVP | Fiscal retrasa todo el núcleo | Mantener documento preparado |
| Integrar banco automático | Timeouts y conciliación sin proveedor | Tarjeta manual |
| Integrar accesos físicos | PMS depende de SDK desconocido | Llave lógica |
| Inventario avanzado | POS se bloquea por recetas/costeo | Inventario básico |
| Offline transaccional | Duplicados y conflictos complejos | Operación conectada |
| Multi-tenant comercial real | Soporte, billing y onboarding prematuros | Una empresa activa |
| Varias sucursales productivas | Multiplica UAT y hardware | Una sucursal activa |
| APK inmediata | Duplica pruebas y despliegue | PWA primero |
| Constructor de temas | Trabajo visual sin valor operativo | Branding básico |
| BI avanzado | Reportes sobre datos aún inestables | Reportes operativos |
| Migración histórica total | Arrastra deuda y retrasa salida | Migración mínima validada |
| Automatizar delivery | Integraciones externas no esenciales | Canal manual |

El principal peligro es convertir “preparado para futuro” en “implementar ahora”.

## 22. Riesgos de dejar fuera módulos críticos

| Módulo crítico | Riesgo si se excluye | Por qué permanece en MVP |
|---|---|---|
| Tenant/sucursal/terminal | Reescritura completa | Scoping base |
| Roles/permisos | Operación insegura | Acciones sensibles |
| Auditoría | Incidentes no investigables | Caja, pagos, hotel y hardware |
| Caja | Pagos sin control | Todo cobro requiere turno |
| Pagos divididos/mixtos | POS incompleto | Operación restaurante real |
| PMS | Hotel queda como accesorio | Dominio decidido desde v1 |
| Cargo a habitación | Restaurante y hotel no se integran | Flujo comercial central |
| KDS/Expo | Preparación no controlada | POS completo requiere cocina |
| Agente/impresión | Nube no opera hardware local | Tickets, comandas y cajón |
| Inventario básico | Sin control mínimo de existencias | Alcance decidido |
| Fiscal preparado | Rehacer ventas/pagos después | Relaciones deben nacer correctas |
| PIN | Descuentos/cancelaciones sin control | Autorización rápida |
| Reportes mínimos | No se puede conciliar UAT | Validación diaria |

## 23. Orden recomendado de implementación MVP

| Orden | Entregable | Depende de | Criterio de aceptación |
|---:|---|---|---|
| 1 | Alcance y backlog aprobados | Documentos 00–11 | Este documento firmado/aceptado |
| 2 | Núcleo Laravel/MySQL portable modular | Orden 1 | Base inicia, conecta y respeta dominios, sin bloquear migración futura a PostgreSQL |
| 3 | Tenant, sucursal y contexto | Orden 2 | Toda solicitud crítica tiene contexto |
| 4 | Usuarios, roles, permisos y auditoría | Orden 3 | Acciones protegidas y trazables |
| 5 | Terminales, dispositivos, áreas y recursos | Órdenes 3–4 | Terminal/mesa/habitación tienen alcance |
| 6 | Catálogo, precios e impuestos | Orden 3 | Productos/variantes disponibles por API |
| 7 | Caja, turnos y métodos de pago | Órdenes 4–6 | Abrir/cerrar y conciliar turno |
| 8 | Pagos y allocations | Orden 7 | Completo, dividido y mixto consistentes |
| 9 | Orden persistente y POS | Órdenes 6–8 | Mesa y rápida operan extremo a extremo |
| 10 | Centros, KDS y Expo | Orden 9 | Items se enrutan, preparan y liberan |
| 11 | PMS básico | Órdenes 4, 6–8 | Reserva a check-out funciona |
| 12 | Cargo restaurante a habitación | Órdenes 9 y 11 | Orden llega una sola vez al folio |
| 13 | Inventario básico | Órdenes 6 y 9 | Movimientos y saldos auditables |
| 14 | Fiscal preparado | Órdenes 8, 9, 11–12 | Relaciones fiscal/venta/pago/folio correctas |
| 15 | Agente, impresión y cajón | Órdenes 5, 7, 9–10 | Trabajos se ejecutan y reportan |
| 16 | Reportes mínimos | Datos estabilizados | Totales cuadran con libros |
| 17 | PWA, kiosco y responsive final | Flujos estables | PC/tablet/celular aprobados |
| 18 | UAT, regresión y contingencias | Todo lo anterior | Criterios de salida satisfechos |
| 19 | Migración mínima y producción | UAT aprobado | Datos conciliados y rollback listo |

## 24. Tabla MVP vs Futuro

| Funcionalidad | MVP | Futuro | Requiere proveedor | Bloquea desarrollo |
|---|---|---|---|---|
| Laravel modular | Sí | Evolución posible | No | Sí, base |
| MySQL inicial / PostgreSQL futuro | Sí | Migración futura y escalamiento | Proveedor cloud para producción | Sí, base lógica portable |
| Inertia + Vue | Sí | APK puede reutilizar API | No | Sí, UI |
| PWA touch | Sí | Empaquetado APK | No | Sí, operación |
| APK Android | No | Sí | Tecnología de empaquetado | No |
| iOS nativa | No | Sí | Ecosistema Apple | No |
| Tenant preparado | Sí | Multi-cliente comercial | No | Sí |
| Una empresa activa | Sí | Varias reales | No | No |
| Sucursal preparada | Sí | Varias productivas | No | Sí |
| Terminal preparada | Sí | Flota multi-terminal | No | Sí |
| Usuarios/roles/permisos | Sí | Matrices avanzadas | No | Sí |
| PIN | Sí | Políticas avanzadas | No | Sí para acciones sensibles |
| Biométrico | Solo preparado | Integración real | Sí | No |
| POS mesa/rápida | Sí | Canales externos | No | Sí |
| Delivery manual | Sí | Uber/DiDi/Rappi | Sí para integración | No |
| Pago efectivo | Sí | Más métodos | No | Sí |
| Tarjeta manual | Sí | Integración automática | Sí para futuro | Sí para cobro manual |
| Pago dividido/mixto | Sí | Reglas avanzadas | No | Sí |
| Caja por turno | Sí | Tesorería avanzada | No | Sí |
| Turno 24/7 | Sí configurable | Automatización avanzada | No | Sí si sucursal lo usa |
| KDS | Sí | Métricas avanzadas | Hardware pantalla | Sí para cocina |
| Expo | Sí | Optimización avanzada | Hardware pantalla | Sí para flujo decidido |
| Impresora POS | Sí | Más drivers | Sí, hardware final | Bloquea UAT físico |
| Impresora cocina | Sí | Redundancia avanzada | Sí, hardware final | Bloquea UAT físico |
| Cajón | Sí | Dispositivo dedicado | Sí, hardware final | Bloquea UAT caja |
| Agente local | Sí | Más adaptadores | Sistema operativo/hardware | Sí para impresión |
| PMS básico | Sí | PMS avanzado | No | Sí |
| Reservas/calendario | Sí | Reservas públicas | No para MVP | Sí |
| Tarifas básicas | Sí | Dinámicas | No | Sí |
| Anticipos | Sí | Pasarela online | No para manual | Sí |
| Cargo a habitación | Sí | Reglas avanzadas | No | Sí |
| Limpieza/mantenimiento | Sí básico | SLA/automatización | No | Sí para hotel operativo |
| Llaves lógicas | Sí preparadas | Encoder/cerradura real | Sí | No |
| Channel manager | No | Sí | Sí | No |
| Inventario básico | Sí | Recetas/compras/costeo | No | Sí por decisión |
| CFDI preparado | Sí | Timbrado/cancelación | PAC | Sí para modelo |
| PAC real | No | Sí | Sí | No para MVP |
| Offline agente | Sí | Mayor resiliencia local | No | Sí para reintentos |
| Offline ventas/cobros | No | Posible fase futura | Arquitectura adicional | No |
| Branding básico | Sí | Constructor de temas | No | No |
| Reportes operativos | Sí | BI avanzado | No | Sí para UAT |
| Migración histórica | No por defecto | Según alcance | Datos fuente | No para desarrollo |

Lectura de “Bloquea desarrollo”:

- “Sí” significa que bloquea el módulo o flujo indicado, no necesariamente todo el proyecto.
- Un proveedor pendiente puede bloquear UAT físico o producción, sin bloquear el desarrollo del contrato interno.

## 25. Conclusiones

El MVP acordado es amplio pero coherente: incluye el núcleo técnico, seguridad, restaurante/POS completo, caja y pagos, Hotel/PMS básico, cargos a habitación, KDS/Expo, agente e impresión, inventario básico, fiscal preparado, PWA y reportes mínimos.

Quedan fuera las integraciones que dependen de proveedor, el offline transaccional, las apps nativas, el inventario avanzado, las reservas públicas, el channel manager, las tarifas dinámicas, los agregadores delivery, el multi-tenant comercial real y el despliegue inicial de múltiples sucursales.

La aceptación del MVP exige flujos completos y conciliables, no solo pantallas. Cada operación crítica debe respetar tenant, sucursal, terminal, usuario y turno; mantener estado en backend; ser auditable; tolerar reintentos; y no depender de hardware o sesión del navegador para conservar la verdad del negocio.

El sistema actual sigue siendo únicamente referencia funcional. No se copiarán sus controladores grandes, JavaScript monolítico o inline, caja global, `PosSetting::first()`, tenant hardcodeado, estado operativo en navegador, SQL específico de MySQL ni impresión directa desde Laravel.

Este documento no debe aprobarse como contrato final de MVP 1; conserva el alcance acumulado. El contrato final de MVP 1 debe tomarse de los documentos 14 y 16, una vez aprobados por el usuario, antes de crear el Laravel nuevo. Cualquier incorporación posterior debe registrarse como cambio de alcance, con impacto en fase, dependencias, riesgo y criterio de aceptación.
