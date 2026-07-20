# 09. Preguntas Pendientes y Decisiones Previas

## 1. Objetivo del documento

Registrar las preguntas, decisiones y validaciones que deben resolverse antes de crear el proyecto Laravel nuevo, disenar la base de datos definitiva o empezar a programar modulos de la nueva plataforma hotel + restaurante + POS.

Este documento funciona como checklist previo de arranque. Ninguna decision sobre proveedor, hardware, marca, modelo, API o alcance debe asumirse sin confirmacion. Todo lo dependiente de proveedor o hardware real se marca como `No verificado`.

## Decisiones ya respondidas

Los siguientes acuerdos provienen de la revision funcional del nuevo sistema hotel + restaurante + POS. Una decision marcada como `Decidido parcialmente` fija el alcance funcional o tecnico inicial, pero conserva una dependencia explicita que debe resolverse antes de implementar la integracion correspondiente.

| No. | Tema | Decision y respuesta tecnica | Estado | Pendiente explicito |
|---:|---|---|---|---|
| 1 | Tipo de sistema | Web/PWA primero y APK Android despues. La primera version sera una plataforma web responsive con PWA instalable para POS, tablets, celulares y KDS. La APK Android no sera obligatoria en el MVP, pero la arquitectura permitira empaquetarla posteriormente con Capacitor u otra tecnologia equivalente. | Decidido | Ninguno para el MVP |
| 2 | Frontend | Laravel + Inertia + Vue. Vue mediante Inertia construira el panel administrativo, POS touch, hotel, configuracion, reportes y pantallas operativas. | Decidido | Ninguno |
| 3 | Backend | Laravel API-first + Inertia/Vue dentro del mismo proyecto. Laravel sera el backend principal y expondra reglas de negocio consumibles por POS, panel, KDS, PWA, futuro APK Android y servicio local de hardware. | Decidido | Ninguno |
| 4 | Base de datos | PostgreSQL compatible con cloud. El diseno sera compatible con Supabase, Neon, Railway, VPS propio u otro proveedor equivalente, sin amarrarse todavia a uno especifico. | Decidido parcialmente | Definir proveedor cloud PostgreSQL final |
| 5 | Multi-tenant | Preparado desde arquitectura, con una empresa activa al inicio. El MVP podra operar con un tenant principal, pero las tablas criticas incluiran tenant/empresa desde el diseno inicial. | Decidido | Ninguno |
| 6 | Multi-sucursal | Preparado desde arquitectura, con una sucursal activa al inicio. Cajas, terminales, dispositivos, impresoras, folios, habitaciones, areas, mesas, reportes, inventario y configuraciones operativas se relacionaran con sucursal. | Decidido | Ninguno |
| 7 | Multi-terminal | Preparado desde arquitectura, con una terminal principal al inicio. Cajas, turnos, impresoras, cajon, terminal bancaria, operador, POS touch, agente local y sesiones de dispositivo podran relacionarse con terminal. | Decidido | Ninguno |
| 8 | Hotel/PMS | Hotel/PMS basico desde la primera version: habitaciones, tipos, huespedes, check-in, check-out, estados y cargos a habitacion. Cerraduras, encoder, biometrico, channel manager y tarifas dinamicas quedan para fases posteriores. | Decidido | Integraciones avanzadas fuera del MVP |
| 9 | Cargos restaurante a habitacion | Si, desde la primera version. Una venta de mesa o venta rapida podra cargarse a una estancia activa y quedara ligada con orden, habitacion, huesped/estancia y folio hotelero. Sera un cargo pendiente liquidable en check-out, no un pago inmediato. | Decidido | Ninguno |
| 10 | Facturacion CFDI | Estructura fiscal preparada y timbrado PAC despues. Se contemplan clientes fiscales, RFC, regimen fiscal, uso CFDI, codigo postal fiscal, razon social, series, folios, impuestos y relaciones entre venta, pago, factura y datos fiscales. | Decidido parcialmente | Definir PAC/proveedor CFDI |
| 11 | Terminal bancaria | Registro manual de pagos con tarjeta; integracion automatica despues. Se capturaran monto, referencia bancaria, codigo de autorizacion, terminal usada, operador, turno de caja y estado. Inicialmente sera un dispositivo externo. | Decidido parcialmente | Definir proveedor/modelo y tipo de integracion |
| 12 | Agente local | Agente local desde la primera version. El backend no imprimira directamente al hardware local; un servicio instalado en sucursal o terminal POS ejecutara impresion, apertura de cajon y futuras integraciones con terminal bancaria, encoder, biometrico o cerraduras. | Decidido | Definir despliegue y hardware final durante implementacion |
| 13 | Tarjetas / llaves de habitacion | Modulo preparado desde la primera version e integracion fisica despues. Permitira registrar tarjetas/llaves, asignarlas a habitacion, huesped y estancia, definir vigencia, registrar reposiciones, bloquearlas en check-out y conservar auditoria. | Decidido parcialmente | Definir cerraduras, encoder y tipo de tarjeta |
| 14 | Biometrico y PIN | PIN desde la primera version; biometrico preparado para despues. El PIN servira para autorizacion rapida. La arquitectura y base de datos contemplaran biometria futura sin conexion fisica hasta conocer marca, modelo, tipo de biometria y API. | Decidido parcialmente | Definir equipo biometrico |
| 15 | Operacion offline | Offline solo para agente local, impresion pendiente y reintentos. Venta, cobro, caja, hotel, cargos a habitacion, inventario y facturacion requeriran conexion al backend. | Decidido | Ninguno |
| 16 | Caja | Caja por terminal, turno y cajero. Aperturas, movimientos, ventas, pagos, retiros, ajustes, cortes, diferencias y cierres quedaran ligados a sucursal, terminal, turno y operador. No habra caja global. | Decidido | Ninguno |
| 17 | Turno normal y 24/7 | Turnos normales y extendidos 24/7 configurables por sucursal, con cortes parciales, conciliaciones y cuentas pendientes entre turnos. No sera una regla global. | Decidido | Validar reglas operativas detalladas por sucursal |
| 18 | Inventario | Inventario basico desde la primera version: existencias, entradas, salidas y ajustes. Compras, proveedores, recetas, mermas, traspasos y costeo avanzado quedaran preparados para fases posteriores. | Decidido | Alcance avanzado fuera del MVP |
| 19 | POS restaurante | POS restaurante completo desde la primera version: mesa, venta rapida, piso/mesas, cocina/KDS, variantes, modificadores, precuenta, pago completo y dividido, propinas, descuentos, tickets, comandas y cancelaciones. | Decidido | Ninguno |
| 20 | Cocina / KDS | KDS completo e impresion desde la primera version, configurables por centro de preparacion, impresora, KDS, categoria, producto y canal. Cada centro podra operar como solo KDS, solo impresora, ambos o solo registro interno. | Decidido | Hardware final de impresoras |
| 21 | Canales, pisos y preparacion | Mesa, venta rapida, cargo a habitacion y delivery desde la primera version. Cada venta se relacionara con sucursal, area, piso, mesa o recurso, canal, terminal, centro de preparacion, caja/turno e impresora o KDS. | Decidido | Hardware final de impresoras |
| 22 | Areas fisicas | Areas fisicas generales por sucursal desde la primera version: pisos, salones, terrazas, VIP, barra, cocina, almacen, habitaciones, areas comunes y de empleados, entrega, mantenimiento y limpieza, con sus recursos asociados. | Decidido | Ninguno |
| 23 | Hotel/PMS ampliado | Habitaciones, huespedes, check-in/check-out, cargos a habitacion, reservas, calendario, tipos de habitacion, tarifas basicas y anticipos desde la primera version. | Decidido | Ninguno |
| 24 | Limpieza y mantenimiento | Estados basicos, asignacion, inicio/fin de limpieza e incidencias desde la primera version. Tras check-out la habitacion pasara a sucia/pendiente; se registraran asignacion, tiempos, responsable, revision, disponibilidad o mantenimiento. Los tiempos iniciales se mediran, no se fijaran. | Decidido | Validar reglas operativas con datos reales |
| 25 | Prioridad de habitaciones | Prioridad automatica sugerida y editable por recepcion o supervisor, considerando check-in proximo, huesped esperando, salida reciente, mantenimiento resuelto, VIP o alta demanda. | Decidido | Validar ponderaciones en operacion |
| 26 | Roles | Roles configurables desde Seguridad, no fijos en codigo, por tenant/sucursal y con permisos granulares por modulo, pantalla y accion. Roles iniciales sugeridos: SuperAdmin, Admin, Gerente, Cajero, Mesero, Recepcion, Limpieza, Mantenimiento, Cocina/KDS, Auditor/Contador y Soporte tecnico. | Decidido | Validar matriz final de permisos |
| 27 | PIN | PIN para autorizar acciones sensibles desde la primera version: descuentos, cancelaciones, retiros, ajustes, cierres, reaperturas, reimpresiones, apertura manual de cajon, cortesias, cambios de precio, anulaciones, cambios criticos de reserva y configuracion sensible. | Decidido | Validar politicas y responsables |
| 28 | UI/UX | Plantilla premium fija, oscura, elegante y touch, con negro, gris carbon y dorado/acento. No habra constructor completo de temas; solo branding basico de logo, nombre comercial, color de acento y datos de empresa. | Decidido | Ninguno |
| 29 | Layout | Sidebar izquierdo colapsable, header superior, contenido central, responsive, modo kiosco POS y KDS horizontal. El header mostrara empresa/sucursal, terminal, caja/turno, usuario, conexion, agente local y alertas. | Decidido | Ninguno |
| 30 | POS touch | Layout adaptable: grid y carrito lateral fijo en pantallas grandes; carrito lateral o deslizable en tablet; y vista compacta con carrito inferior/deslizable, busqueda rapida y acciones agrupadas en celular. | Decidido | Ninguno |
| 31 | KDS / Expo | KDS por centros de preparacion y estacion Expo configurable. Expo consolidara pedidos, mostrara productos listos y permitira armar y liberar. Estados: nuevo/pendiente, en preparacion, listo, en Expo, liberado y cancelado, todos con temporizador. Tocar una tarjeta cambiara su estado; no eliminara registros y conservara historial/auditoria. | Decidido | Ninguno |

## 2. Decisiones criticas antes de programar

| Area | Pregunta | Impacto | Prioridad | Responsable de responder | Estado | Observaciones |
|---|---|---|---|---|---|---|
| Arquitectura | El sistema nuevo sera solo web/PWA o tambien tendra APK con Capacitor? | Define frontend, empaquetado, pruebas y despliegue | Critica | Cliente / Arquitectura | Decidido | Web/PWA instalable en MVP; APK Android posterior |
| Arquitectura | El backend sera Laravel API-first con Blade, Livewire, Inertia o frontend separado para administracion? | Define stack y estructura del proyecto | Critica | Arquitectura | Decidido | Laravel API-first + Inertia/Vue en el mismo proyecto |
| PostgreSQL/nube | La base estara en Supabase, Neon, Railway, servidor propio u otro proveedor? | Define conexion, backups, costos y despliegue | Critica | Cliente / Infraestructura | Pendiente de proveedor | PostgreSQL decidido; proveedor cloud final pendiente |
| Multi-tenant | Habra varios clientes/empresas desde la primera version? | Define modelo de datos y scoping | Critica | Cliente / Producto | Decidido | Preparado desde arquitectura; un tenant activo al inicio |
| Sucursales | Habra varias sucursales desde la primera version? | Define caja, folios, dispositivos y reportes | Critica | Cliente / Producto | Decidido | Preparado desde arquitectura; una sucursal activa al inicio |
| Caja | Habra una caja por terminal o una caja compartida por sucursal? | Define CashShift y pagos | Critica | Cliente / Operacion | Decidido | Caja por sucursal, terminal, turno y cajero; no global |
| Hardware | Se requiere agente local desde la primera version? | Define arquitectura de impresion, cajon, encoder y terminal bancaria | Critica | Cliente / Tecnologia | Decidido | Servicio local desde la primera version |
| Terminal bancaria | Que proveedor o marca de terminal se usara? | Define integracion de pagos | Critica | Cliente / Banco / Proveedor | Pendiente de proveedor | Captura manual decidida; proveedor/modelo e integracion pendientes |
| CFDI | Que PAC o proveedor de facturacion se usara? | Define timbrado, cancelacion y XML/PDF | Critica | Cliente / Contabilidad | Pendiente de proveedor | Estructura fiscal decidida; timbrado pendiente de PAC |
| Hotel | Se manejaran check-in/check-out desde la primera version? | Define PMS base | Alta | Cliente / Operacion hotel | Decidido | PMS basico y ampliado incluidos en el MVP |
| Restaurante | El restaurante podra cargar consumos a habitacion desde la primera version? | Une POS, hotel, caja y pagos | Alta | Cliente / Operacion | Decidido | Cargo a estancia activa, liquidable en check-out |
| Acceso hotel | Que marca/modelo de cerraduras y encoder se usara? | Define tarjetas/llaves y control de acceso | Alta | Cliente / Proveedor hardware | Pendiente de proveedor | Modulo preparado; integracion fisica pendiente |
| Biometrico | Que marca/modelo de biometrico se usara? | Define acceso y asistencia | Alta | Cliente / Proveedor hardware | Pendiente de proveedor | PIN en MVP; biometrico fisico posterior |
| Offline | Se requiere operacion offline parcial? | Define PWA, agente, sincronizacion y contingencias | Alta | Cliente / Operacion | Decidido | Solo agente local, cola de impresion y reintentos; operacion transaccional requiere conexion |
| Migracion | Que datos se migraran desde el sistema actual? | Define mapeo y limpieza | Alta | Cliente / Operacion / Datos | Pendiente | El sistema actual no se modifica |

Prioridades:

- Critica: bloquea base de datos o arquitectura.
- Alta: bloquea modulos principales.
- Media: puede definirse durante desarrollo.
- Baja: puede definirse despues.

## 3. Preguntas sobre arquitectura

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| El sistema nuevo sera solo web/PWA o tambien tendra APK con Capacitor? | Define frontend, instalacion y soporte movil | Critica | Cliente / Arquitectura | Decidido | Web/PWA primero; APK Android posterior |
| El backend sera Laravel API-first con Blade, Livewire, Inertia o frontend separado para administracion? | Define estructura de proyecto | Critica | Arquitectura | Decidido | Laravel API-first + Inertia/Vue en el mismo proyecto |
| El POS touch sera web/PWA desde la primera version? | Define experiencia operativa | Alta | Producto / Operacion | Decidido | PWA instalable y responsive desde el MVP |
| El KDS sera PWA o app instalada? | Define despliegue en tablet/pantalla | Alta | Producto / Operacion | Decidido | KDS web/PWA; APK no obligatoria en MVP |
| El panel administrativo usara Blade, Livewire, Inertia o frontend separado? | Define UI admin | Alta | Arquitectura | Decidido | Inertia + Vue dentro del proyecto Laravel |
| La API sera versionada desde v1? | Define compatibilidad futura | Alta | Arquitectura | Pendiente | Recomendado versionar |
| Se usara un monolito modular Laravel o servicios separados? | Define complejidad operativa | Critica | Arquitectura | Pendiente | Recomendado monolito modular inicial |
| Los dominios seran carpetas internas, paquetes Laravel o modulos formales? | Define mantenibilidad | Alta | Arquitectura | Pendiente | No iniciar estructura sin convencion |
| Se requiere cola de jobs desde la primera version? | Afecta impresion, dispositivos, correos y CFDI | Alta | Arquitectura | Pendiente | Recomendado desde base |
| Se requiere auditoria generica desde el nucleo base? | Afecta trazabilidad | Critica | Arquitectura / Seguridad | Pendiente | Recomendado obligatorio |

## 4. Preguntas sobre PostgreSQL y nube

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| La base estara en Supabase, Neon, Railway, servidor propio u otro proveedor? | Define hosting, backup, red y costos | Critica | Cliente / Infraestructura | Pendiente de proveedor | PostgreSQL decidido; proveedor cloud final pendiente |
| Se requiere operacion offline parcial? | Define sincronizacion y PWA | Alta | Cliente / Operacion | Decidido | Solo agente local, impresion pendiente y reintentos |
| Que datos deben seguir operando si se pierde internet? | Define cache local y contingencias | Alta | Operacion / Arquitectura | Decidido | No habra operacion transaccional offline; ventas, cobros, caja, hotel, inventario y CFDI requieren backend |
| Habra respaldo local o solo nube? | Define continuidad operativa | Alta | Cliente / Infraestructura | Pendiente | Respaldo local No verificado |
| Se requiere alta disponibilidad desde la primera version? | Define costos y despliegue | Media | Cliente / Infraestructura | Pendiente | Puede afectar proveedor |
| Se requiere separar ambientes local, staging y produccion? | Define flujo de pruebas | Alta | Arquitectura | Pendiente | Recomendado obligatorio |
| Como se manejaran backups y restauracion? | Riesgo de perdida de datos | Critica | Infraestructura | Pendiente | Debe probarse antes de produccion |
| Habra almacenamiento de archivos en nube? | CFDI, reportes, evidencias y documentos | Media | Arquitectura | Pendiente | Proveedor No verificado |
| Que zona horaria y moneda usara cada tenant/sucursal? | Reportes, caja y reservas | Alta | Cliente / Operacion | Pendiente | Relevante para multi-sucursal |

## 5. Preguntas sobre multi-tenant y sucursales

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Habra varios clientes/empresas desde la primera version? | Modelo tenant | Critica | Cliente / Producto | Decidido | Preparado desde arquitectura; un tenant activo al inicio |
| Habra varias sucursales desde la primera version? | Caja, dispositivos, reportes | Critica | Cliente / Producto | Decidido | Preparado desde arquitectura; una sucursal activa al inicio |
| Cada sucursal tendra sus propias cajas, terminales, impresoras y folios? | Configuracion por sucursal | Critica | Operacion / Contabilidad | Decidido | Recursos y configuracion operativa relacionados con sucursal |
| Los productos seran globales o por sucursal? | Catalogo e inventario | Alta | Operacion | Pendiente | Puede ser global con override por sucursal |
| Los precios seran globales o por sucursal? | POS, hotel y reportes | Alta | Operacion | Pendiente | Bloquea catalogo/precios |
| Los impuestos seran globales o por sucursal? | CFDI y ventas | Alta | Contabilidad | Pendiente | Debe validarse fiscalmente |
| Los usuarios podran operar varias sucursales? | Seguridad y permisos | Alta | Cliente / Seguridad | Pendiente | Define permisos por sucursal |
| Los reportes deben consolidar varias sucursales? | Reporting | Alta | Gerencia | Pendiente | Debe existir filtro por sucursal |
| Habra reglas distintas por tenant/sucursal? | Configuracion | Alta | Producto | Pendiente | Reglas configurables desde base |

## 6. Preguntas sobre restaurante / POS

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Se mantendra venta en mesa desde la primera version? | POS, mesas, KDS y pagos | Alta | Operacion restaurante | Decidido | Incluida en el MVP |
| Se mantendra venta rapida? | Mostrador, buffet, tienda | Alta | Operacion restaurante | Decidido | Incluida en el MVP |
| Se mantendra pago dividido? | Pagos y caja | Alta | Operacion restaurante | Decidido | Incluido en el MVP |
| Se mantendran propinas? | Caja, pagos, reportes | Media | Operacion / Contabilidad | Decidido parcialmente | Incluidas; asignacion y reglas contables requieren validacion operativa |
| Se mantendran modificadores y variantes? | Catalogo y ordenes | Alta | Operacion restaurante | Decidido | Incluidos en el MVP |
| El restaurante podra cargar consumos a habitacion desde la primera version? | POS + PMS + pagos | Alta | Operacion hotel/restaurante | Decidido | Cargo a estancia activa y folio hotelero |
| Se requiere precuenta impresa? | Impresion POS | Media | Operacion restaurante | Decidido parcialmente | Incluida; salida fisica depende de impresora final |
| Se requiere reimpresion de tickets y comandas? | Auditoria e impresion | Alta | Operacion | Decidido parcialmente | Accion contemplada con PIN; hardware final pendiente |
| Se manejaran cancelaciones por item y por orden? | Auditoria y cocina | Alta | Operacion | Decidido | Incluidas con autorizacion, motivo e historial |
| Se manejara cambio de mesa, union y division de mesa? | Piso/mesas | Media | Operacion | Pendiente | Definir en MVP |

## 7. Preguntas sobre hotel / PMS

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Cuantos hoteles se contemplan inicialmente? | Tenant/sucursal/PMS | Critica | Cliente | Pendiente | Define modelo multi-hotel |
| Cuantas habitaciones por hotel? | Rendimiento y UI calendario | Alta | Cliente / Operacion hotel | Pendiente | Necesario para diseno de tablero |
| Se requiere calendario visual de ocupacion desde la primera version? | UI PMS | Alta | Operacion hotel | Decidido | Incluido en el PMS del MVP |
| Se manejaran tipos de habitacion y tarifas? | Catalogo hotel | Alta | Operacion hotel | Decidido | Tipos y tarifas basicas incluidos |
| Se manejaran reservas con anticipo? | Pagos/caja | Alta | Operacion hotel / Contabilidad | Decidido | Reservas y anticipos incluidos |
| Se manejara check-in/check-out desde la primera version? | PMS base | Critica | Operacion hotel | Decidido | Incluidos desde la primera version |
| Se manejaran habitaciones fuera de servicio o bloqueadas? | Mantenimiento | Media | Operacion hotel | Decidido | Estados e incidencias de mantenimiento incluidos |
| Se manejara limpieza por ama de llaves? | Operacion hotel | Media | Operacion hotel | Decidido | Asignacion, inicio, fin, revision e incidencias incluidos |
| Se manejaran acompanantes por habitacion? | Huespedes/accesos | Media | Operacion hotel | Pendiente | Afecta tarjetas/accesos |
| Se requiere historial de huespedes? | CRM/reportes | Media | Operacion hotel | Pendiente | Definir datos personales |

## 8. Preguntas sobre cargos a habitacion

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Los cargos de restaurante a habitacion estaran en la primera version? | Integra POS y PMS | Alta | Cliente / Operacion | Decidido | Venta ligada a estancia activa y folio hotelero |
| Quien puede autorizar cargo a habitacion? | Permisos | Alta | Operacion | Pendiente | Mesero, cajero, recepcion o gerente |
| Se validara habitacion por numero, huesped, tarjeta o PIN? | Seguridad operativa | Alta | Operacion hotel | Pendiente | Metodo depende de flujo real |
| Se permitira cargo a habitacion sin huesped presente? | Riesgo operativo | Media | Operacion | Pendiente | Requiere permiso/auditoria |
| Se podra anular un cargo a habitacion? | Auditoria y saldos | Alta | Contabilidad / Gerencia | Pendiente | Requiere motivo |
| Los cargos se liquidan solo en check-out o tambien durante estancia? | Pagos | Alta | Operacion hotel | Pendiente | Define cuenta de habitacion |
| Los cargos a habitacion entran a factura mixta? | CFDI | Alta | Contabilidad | Pendiente | Depende de PAC/regla fiscal |

## 9. Preguntas sobre caja y turnos

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Habra una caja por terminal o una caja compartida por sucursal? | CashShift y cierres | Critica | Operacion / Gerencia | Decidido | Caja por sucursal, terminal, turno y cajero |
| Se permitiran turnos 24/7? | Corte por turno vs fecha | Alta | Operacion | Decidido | Configurables por sucursal, no como regla global |
| Se permitiran cortes parciales? | Caja/reportes | Media | Operacion | Decidido parcialmente | Incluidos para turnos extendidos; permisos y reglas requieren validacion operativa |
| Quien puede abrir, cerrar o reabrir caja? | Seguridad | Alta | Gerencia | Pendiente | Reabrir caja puede ser riesgoso |
| Que pasa con cuentas abiertas al cerrar turno? | POS/hotel/caja | Alta | Operacion | Pendiente | Definir transferencia de pendientes |
| Se permitiran movimientos manuales de caja? | Auditoria | Alta | Contabilidad / Gerencia | Pendiente | Requiere motivo y permiso |
| Se permitiran diferencias de caja? | Cierre | Alta | Contabilidad | Decidido | Toda diferencia quedara ligada a sucursal, terminal, turno y operador |
| Se necesita cierre por cajero, terminal y sucursal? | Reportes | Critica | Operacion | Decidido | Cierre ligado a sucursal, terminal, turno y cajero |
| Se permitira caja sin internet? | Offline | Alta | Operacion / Arquitectura | Decidido | No; caja y cobros requieren conexion al backend |

## 10. Preguntas sobre terminales bancarias

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Que proveedor o marca de terminal se usara? | Integracion pagos | Critica | Cliente / Banco | Pendiente de proveedor | Proveedor y modelo sin definir |
| La terminal tendra API local, API cloud o sera cobro manual externo? | Arquitectura de pagos | Critica | Proveedor / Arquitectura | Decidido parcialmente | En el MVP sera cobro manual externo; integracion futura depende del proveedor |
| Se requiere confirmar automaticamente pagos aprobados? | Estado Payment | Alta | Operacion / Banco | Pendiente | Depende de API real |
| Se requiere guardar autorizacion bancaria? | Auditoria/conciliacion | Alta | Contabilidad | Decidido | Se guardaran referencia y codigo de autorizacion |
| Se requiere reembolso desde el sistema? | Pagos | Alta | Contabilidad / Banco | Pendiente | Depende de proveedor |
| Se requiere cancelacion desde el sistema? | Pagos | Alta | Contabilidad / Banco | Pendiente | Depende de proveedor |
| Como se manejaran pagos pendientes por falta de respuesta? | Conciliacion | Alta | Operacion | Pendiente | Requiere estado pending |
| Se permitira captura manual de cobro externo? | Contingencia | Alta | Gerencia | Decidido | Flujo inicial con monto, referencia, autorizacion, terminal, operador, turno y estado |
| La conciliacion bancaria sera automatica, semiautomatica o manual? | Caja/reportes | Alta | Contabilidad | Pendiente | Depende del proveedor |

## 11. Preguntas sobre facturacion CFDI

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Que PAC o proveedor de facturacion se usara? | Timbrado | Critica | Cliente / Contabilidad | Pendiente de proveedor | Estructura fiscal preparada; PAC sin definir |
| Se requiere timbrado CFDI desde la primera version? | Fiscal/MVP | Alta | Contabilidad | Decidido | No; el timbrado real se implementara despues de definir PAC |
| Se facturara restaurante, hotel o ambos? | Alcance fiscal | Alta | Contabilidad | Pendiente | Define CFDI restaurante/hospedaje |
| Se requiere factura mixta hotel + restaurante? | Integracion POS/PMS | Alta | Contabilidad | Pendiente | Bloquea factura mixta |
| Se requiere cancelacion CFDI? | Fiscal | Alta | Contabilidad | Pendiente | Depende PAC/SAT |
| Se requiere reenvio por correo? | Cliente final | Media | Operacion | Pendiente | Proveedor email No verificado |
| Se requiere facturacion posterior al pago? | Operacion | Alta | Contabilidad | Pendiente | Definir limite y reglas |
| Las series y folios seran por sucursal? | Fiscal/multi-sucursal | Critica | Contabilidad | Pendiente | Recomendado confirmar |
| Se usaran certificados propios por tenant? | PAC/configuracion | Alta | Contabilidad | Pendiente | Depende PAC |

## 12. Preguntas sobre tarjetas / llaves de habitacion

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Que marca/modelo de cerraduras se usara? | Acceso hotel | Critica | Cliente / Proveedor | Pendiente de proveedor | Modulo preparado; protocolo real pendiente |
| Que marca/modelo de encoder se usara? | Emision de tarjetas | Critica | Cliente / Proveedor | Pendiente de proveedor | Integracion fisica y SDK pendientes |
| Que tipo de tarjeta sera: RFID, MIFARE, NFC u otra? | Hardware/acceso | Alta | Proveedor | Pendiente de proveedor | Tecnologia exacta pendiente |
| Se requiere generar tarjetas al check-in? | PMS/acceso | Alta | Operacion hotel | Decidido parcialmente | Registro y asignacion incluidos; programacion fisica pendiente |
| Se requiere bloquear tarjetas al check-out? | Seguridad | Alta | Operacion hotel | Decidido parcialmente | Bloqueo logico incluido; ejecucion fisica depende de proveedor |
| Se requieren tarjetas maestras, limpieza y mantenimiento? | Operacion hotel | Media | Gerencia hotel | Pendiente | Requiere permisos especiales |
| Se requiere reposicion por perdida? | Seguridad | Alta | Operacion hotel | Decidido | Reposicion e historial incluidos |
| Se requiere historial de tarjetas emitidas? | Auditoria | Alta | Seguridad / Gerencia | Decidido | Auditoria incluida desde el modulo inicial |
| Las tarjetas funcionaran si no hay internet? | Offline | Alta | Proveedor / Operacion | Pendiente de proveedor | Depende de cerradura, encoder y tipo de tarjeta |

## 13. Preguntas sobre cerraduras

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Las cerraduras seran online, offline o mixtas? | Arquitectura acceso | Critica | Proveedor / Cliente | No verificado | Bloquea control de acceso |
| Las cerraduras permiten apertura por tarjeta? | Acceso huesped | Alta | Proveedor | No verificado | No asumir |
| Las cerraduras permiten apertura por PIN? | Acceso temporal | Media | Proveedor | No verificado | Depende modelo |
| Las cerraduras permiten apertura biometrica? | Acceso avanzado | Media | Proveedor | No verificado | Depende modelo |
| Las cerraduras entregan auditoria de accesos? | Seguridad | Alta | Proveedor | No verificado | Eventos disponibles pendientes |
| Como se sincronizan permisos a cerraduras? | Agente/API | Alta | Proveedor / Arquitectura | No verificado | SDK/API pendiente |
| Se controlaran areas comunes y areas de empleados? | Permisos por area | Media | Operacion hotel | Pendiente | Definir alcance |
| Que pasa si una cerradura no sincroniza? | Contingencia | Alta | Operacion / Proveedor | Pendiente | Definir protocolo |

## 14. Preguntas sobre biometrico

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Que marca/modelo de biometrico se usara? | Integracion acceso | Alta | Cliente / Proveedor | Pendiente de proveedor | Arquitectura preparada; equipo sin definir |
| Sera huella, rostro, PIN o combinacion? | Datos y UX | Alta | Cliente / Proveedor | Decidido parcialmente | PIN incluido en MVP; tipo de biometria futura pendiente |
| Se usara para empleados, huespedes o ambos? | Alcance funcional | Alta | Operacion | Pendiente | Huespedes puede elevar complejidad |
| Se usara para asistencia laboral? | Modulo adicional | Media | RRHH / Operacion | Pendiente | Puede ser fase posterior |
| Que areas estaran controladas por biometrico/PIN? | Permisos por area | Media | Seguridad / Operacion | Pendiente | Definir areas |
| El biometrico permite exportar logs? | Auditoria | Alta | Proveedor | No verificado | Depende API/SDK |
| Como se revoca acceso biometrico al desactivar usuario? | Seguridad | Alta | Arquitectura / Proveedor | Pendiente | Requiere sincronizacion |
| Se almacenaran plantillas biometricas en el sistema o solo en el dispositivo? | Legal/seguridad | Critica | Cliente / Legal / Proveedor | No verificado | No asumir almacenamiento |

## 15. Preguntas sobre PIN y control de acceso

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Se usara PIN para empleados? | Control acceso | Media | Operacion / Seguridad | Decidido | PIN para autorizar acciones sensibles desde el MVP |
| Se usara PIN para huespedes si aplica? | Experiencia hotel | Media | Operacion hotel | Pendiente | Depende cerradura |
| Se permitiran PIN temporales? | Acceso temporal | Media | Seguridad | Pendiente | Requiere vigencia |
| Cual sera la vigencia maxima de un PIN temporal? | Seguridad | Media | Seguridad | Pendiente | Definir politica |
| Se bloqueara por intentos fallidos? | Seguridad | Alta | Seguridad | Pendiente | Recomendado |
| Quien puede crear o revocar PIN? | Permisos | Alta | Seguridad / Gerencia | Pendiente | Accion critica |
| Se registraran intentos permitidos y fallidos? | Auditoria | Alta | Seguridad | Pendiente | Depende de dispositivo si es hardware |
| Los permisos seran por area, horario, rol y estancia? | Modelo acceso | Alta | Arquitectura / Seguridad | Pendiente | Recomendado |

## 16. Preguntas sobre impresoras y cajon

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Que impresoras POS se usaran? | Tickets/caja | Alta | Cliente / Proveedor | Pendiente de proveedor | Hardware final de impresoras pendiente |
| Que impresoras de cocina se usaran? | Comandas/KDS | Alta | Cliente / Proveedor | Pendiente de proveedor | Hardware final de impresoras pendiente |
| Seran USB, Windows compartida, red TCP/IP o Bluetooth? | Agente local | Alta | Proveedor / Tecnologia | Pendiente de proveedor | Interfaz fisica pendiente |
| El cajon abre por ESC/POS? | Caja | Alta | Proveedor | Pendiente de proveedor | Depende del hardware final |
| Se requiere agente local desde la primera version? | Arquitectura hardware | Critica | Arquitectura / Cliente | Decidido | Servicio local incluido desde la primera version |
| Que documentos se imprimiran: ticket, precuenta, apertura, movimiento, cierre, comanda? | Alcance impresion | Alta | Operacion | Pendiente | Definir plantillas |
| Se requiere reimpresion con auditoria? | Reportes/auditoria | Alta | Operacion | Decidido | Reimpresion como accion sensible autorizable con PIN |
| Que pasa si falla la impresora al cobrar? | Contingencia | Alta | Operacion | Decidido | El agente conservara el trabajo pendiente y reintentara; la venta no operara offline |
| El cajon debe abrir aunque falle el ticket? | Caja | Alta | Operacion | Pendiente | Recomendado separar trabajos |

## 17. Preguntas sobre servicio local de hardware

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| El agente local se instalara por sucursal o por terminal POS? | Arquitectura hardware | Critica | Arquitectura / Cliente | Pendiente de validación operativa | Se instalara en sucursal o terminal POS; falta definir topologia final |
| En que sistema operativo correra el agente? | Compatibilidad | Alta | Tecnologia | Pendiente | Windows probable, pero No verificado |
| Como se hara el pairing del agente? | Seguridad | Alta | Arquitectura | Pendiente | Token/codigo/autorizar desde panel |
| El agente consultara trabajos o recibira push? | Arquitectura | Media | Arquitectura | Pendiente | Depende red/firewall |
| El agente manejara impresoras, cajon, terminal bancaria, encoder, biometrico y cerraduras? | Alcance | Alta | Arquitectura / Proveedores | Decidido parcialmente | Impresion y cajon desde v1; integraciones futuras segun proveedor |
| Que logs locales debe guardar? | Soporte | Media | Tecnologia / Soporte | Pendiente | Evitar datos sensibles |
| Como se actualizara el agente? | Operacion | Media | Tecnologia | Pendiente | Versionado necesario |
| Que pasa si el agente esta offline? | Contingencia | Alta | Operacion | Decidido | Conservara trabajos pendientes y ejecutara reintentos |
| Como se revoca un agente comprometido? | Seguridad | Alta | Seguridad | Pendiente | Token revocable |

## 18. Preguntas sobre inventario

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Inventario entra en la primera version o fase posterior? | Roadmap | Media | Cliente / Operacion | Decidido | Inventario basico incluido desde la primera version |
| Se manejara inventario por sucursal? | Modelo stock | Alta | Operacion | Decidido | Existencias y configuracion relacionadas con sucursal |
| Se manejaran almacenes por sucursal? | Inventario | Media | Operacion | Pendiente | Definir |
| Se descontara inventario al vender? | POS/inventario | Alta | Operacion | Pendiente | Puede requerir recetas |
| Se manejaran insumos y recetas? | Restaurante/buffet | Media | Operacion | Pendiente | Puede ser fase posterior |
| Se manejaran compras y proveedores? | Inventario/compras | Media | Operacion | Pendiente | Definir alcance |
| Se permitiran ajustes con autorizacion? | Auditoria | Alta | Gerencia | Decidido | Ajustes incluidos; PIN contemplado para acciones sensibles |
| Se requiere lector/scanner para inventario? | Hardware | Media | Operacion | Pendiente | Dispositivo No verificado |

## 19. Preguntas sobre reportes

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Que reportes son obligatorios para MVP? | Alcance | Alta | Gerencia | Pendiente | Ventas, caja, pagos, ocupacion recomendados |
| Se requieren reportes por sucursal y consolidado? | Multi-sucursal | Alta | Gerencia | Pendiente | Recomendado |
| Se requieren reportes por terminal/cajero/turno? | Caja | Alta | Contabilidad / Gerencia | Pendiente | Recomendado |
| Se requieren reportes de ocupacion hotelera? | PMS | Alta | Gerencia hotel | Pendiente | Recomendado |
| Se requieren reportes CFDI? | Fiscal | Alta | Contabilidad | Pendiente | Si CFDI activo |
| Se requieren reportes de dispositivos y errores? | Soporte | Media | Tecnologia | Pendiente | Recomendado con agente |
| Se requiere exportacion a Excel/PDF? | Operacion | Media | Gerencia | Pendiente | Formato a definir |
| Se requiere BI avanzado o solo reportes operativos? | Roadmap | Baja | Gerencia | Pendiente | BI puede ser posterior |

## 20. Preguntas sobre UI/UX y operacion touch

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| El POS debe funcionar en pantalla touch sin teclado fisico? | UX POS | Alta | Operacion | Decidido | Layout touch adaptable a POS, tablet y celular |
| El sistema debe tener sidebar y header en panel administrativo? | UI admin | Media | Cliente / UX | Decidido | Sidebar colapsable y header superior |
| El POS debe tener modo kiosco? | Operacion POS | Alta | Operacion | Decidido | Incluido en el layout |
| El KDS se usara en tablet horizontal? | UX KDS | Media | Cocina / Operacion | Decidido | Vista horizontal optimizada |
| Se requiere vista movil para gerentes? | Mobile/PWA | Media | Gerencia | Decidido | Plataforma responsive y PWA instalable |
| Se requiere vista movil para meseros? | POS movil | Media | Operacion restaurante | Decidido | POS adaptable a tablet y celular |
| Se requiere vista movil para limpieza/mantenimiento? | Hotel | Media | Operacion hotel | Decidido | Plataforma responsive; flujo basico incluido |
| Que pantallas deben funcionar offline parcial? | UX/offline | Alta | Operacion / Arquitectura | Decidido | Ninguna operacion transaccional; solo agente local y reintentos de hardware |
| Que estados visuales son obligatorios? | UX operativa | Alta | UX / Operacion | Pendiente | Caja, mesa, habitacion, impresora, terminal |

## 21. Preguntas sobre permisos y roles

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Roles iniciales definitivos seran SuperAdmin, Admin tenant, Gerente, Cajero, Mesero, Cocina, Recepcion, Ama de llaves, Mantenimiento, Auditor? | Seguridad/menu | Alta | Cliente / Operacion | Decidido parcialmente | Roles iniciales sugeridos y configurables; matriz final requiere validacion |
| Que permisos tiene cada rol por modulo? | Seguridad | Critica | Cliente / Gerencia | Pendiente | Bloquea menu y API |
| Quien puede abrir caja? | Caja | Alta | Operacion | Pendiente | Critico |
| Quien puede cerrar o reabrir caja? | Caja/auditoria | Alta | Gerencia | Pendiente | Reabrir debe restringirse |
| Quien puede cancelar venta o item? | POS | Alta | Gerencia | Pendiente | Requiere motivo |
| Quien puede aplicar descuentos? | POS/pagos | Alta | Gerencia | Pendiente | Definir limite |
| Quien puede reembolsar pagos? | Pagos | Alta | Gerencia / Contabilidad | Pendiente | Critico |
| Quien puede cancelar CFDI? | Fiscal | Alta | Contabilidad | Pendiente | Critico |
| Quien puede emitir tarjetas maestras? | Acceso hotel | Alta | Seguridad / Gerencia | Pendiente | Critico |
| Los permisos seran por sucursal? | Multi-sucursal | Critica | Arquitectura / Cliente | Pendiente | Recomendado |

## 22. Preguntas sobre migracion desde el sistema actual

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| Que datos se migraran desde el sistema actual? | Migracion | Alta | Cliente / Datos | Pendiente | No migrar todo sin criterio |
| Se migraran productos, variantes y modificadores? | Catalogo | Alta | Operacion | Pendiente | Recomendado si se conservan |
| Se migraran clientes? | Catalogo/clientes | Media | Operacion | Pendiente | Validar calidad |
| Se migraran usuarios y roles? | Seguridad | Media | Admin | Pendiente | Recomendado revisar permisos |
| Se migrara historico de ventas? | Reportes | Media | Gerencia | Pendiente | Puede ser consulta externa |
| Se migraran pagos y caja historica? | Contabilidad | Media | Contabilidad | Pendiente | Riesgo alto |
| Se migraran reportes o solo datos base? | Reporting | Media | Gerencia | Pendiente | Definir |
| Como se validara que los datos migrados cuadran? | Calidad | Alta | Datos / Operacion | Pendiente | Checklist necesario |
| El sistema actual seguira en modo consulta? | Operacion | Media | Cliente | Pendiente | Recomendado para historico |
| Se confirma que el sistema actual no se modifica? | Seguridad de alcance | Critica | Cliente | Pendiente | Debe quedar confirmado |

## 23. Preguntas sobre alcance de la primera version

| Pregunta | Impacto | Prioridad | Responsable | Estado | Observaciones |
|---|---|---|---|---|---|
| La primera version incluye restaurante + hotel completos o nucleo comun primero? | Roadmap | Critica | Cliente / Producto | Decidido | MVP con Hotel/PMS y POS restaurante definidos |
| Que modulos son obligatorios en MVP? | Alcance | Critica | Cliente / Producto | Decidido parcialmente | Alcance funcional principal definido; reportes minimos y detalles operativos aun deben validarse |
| Facturacion CFDI entra en MVP? | Fiscal | Alta | Contabilidad | Decidido parcialmente | Estructura fiscal si; timbrado real despues de definir PAC |
| Terminal bancaria entra en MVP con integracion real o captura manual? | Pagos | Alta | Cliente / Banco | Decidido parcialmente | Captura manual en MVP; integracion real posterior |
| Tarjetas/llaves entran en MVP? | Hotel | Alta | Cliente / Proveedor | Decidido parcialmente | Modulo logico en MVP; programacion fisica posterior |
| Biometrico entra en MVP? | Control acceso | Media | Cliente | Decidido parcialmente | PIN en MVP; biometrico solo preparado para fase posterior |
| Inventario entra en MVP? | Operacion | Media | Cliente | Decidido | Inventario basico desde la primera version |
| Reportes minimos para MVP cuales son? | Gerencia | Alta | Gerencia | Pendiente | Ventas, caja, pagos, ocupacion |
| PWA instalable entra en MVP? | UX/dispositivos | Alta | Cliente / UX | Decidido | PWA instalable desde la primera version |
| Modo kiosco POS entra en MVP? | UX POS | Media | Operacion | Decidido | Incluido en el layout POS |

## 24. Tabla de decisiones pendientes

| Decision | Opciones posibles | Recomendacion inicial | Riesgo si no se define | Bloquea desarrollo de |
|---|---|---|---|---|
| Tipo de sistema<br>**Estado: Decidido** | Web/PWA, PWA + APK, app nativa | Web/PWA responsive e instalable en MVP; APK Android posterior con Capacitor o equivalente | Cerrado | No bloquea |
| Frontend<br>**Estado: Decidido** | Blade, Livewire, Inertia/Vue, SPA separada | Laravel + Inertia + Vue | Cerrado | No bloquea |
| Backend<br>**Estado: Decidido** | Laravel tradicional, API-first, servicios separados | Laravel API-first + Inertia/Vue en el mismo proyecto | Cerrado | No bloquea |
| Hosting PostgreSQL<br>**Estado: Pendiente de proveedor** | Supabase, Neon, Railway, VPS propio, otro | Mantener compatibilidad y elegir por costo, operacion, backups y despliegue | Sin proveedor no se define infraestructura productiva | Produccion, backups y operacion cloud |
| Operacion offline<br>**Estado: Decidido** | Sin offline, parcial, operativa | Solo agente local, trabajos pendientes y reintentos; transacciones con conexion | Cerrado | No bloquea |
| Multi-tenant desde v1<br>**Estado: Decidido** | Si/no | Preparado desde arquitectura; una empresa activa al inicio | Cerrado | No bloquea |
| Multi-sucursal desde v1<br>**Estado: Decidido** | Si/no | Preparado desde arquitectura; una sucursal activa al inicio | Cerrado | No bloquea |
| Multi-terminal desde v1<br>**Estado: Decidido** | Una terminal fija, varias terminales preparadas | Preparado desde arquitectura; una terminal principal al inicio | Cerrado | No bloquea |
| Caja por terminal o sucursal<br>**Estado: Decidido** | Por terminal, compartida, hibrida | Por sucursal, terminal, turno y cajero; no global | Cerrado | No bloquea |
| Turnos normales y 24/7<br>**Estado: Decidido** | Regla global, configuracion por sucursal | Configurables por sucursal con cortes parciales y conciliacion | Cerrado | No bloquea |
| Hotel/PMS en MVP<br>**Estado: Decidido** | Basico, ampliado, fase posterior | PMS con reservas, calendario, tarifas basicas, anticipos, check-in/out y cargos | Cerrado | No bloquea |
| Cargos a habitacion<br>**Estado: Decidido** | En MVP, fase posterior | En MVP como cargo a estancia y folio, liquidable en check-out | Cerrado | No bloquea |
| POS restaurante<br>**Estado: Decidido** | Basico, completo, fase posterior | POS completo desde la primera version | Cerrado | No bloquea |
| KDS / Expo e impresion<br>**Estado: Decidido** | KDS, impresora, ambos, registro interno | Configurable por centro, categoria, producto y canal; Expo incluida | La decision funcional esta cerrada; el hardware se valida por separado | Integracion fisica de impresion |
| Canales y areas fisicas<br>**Estado: Decidido** | Configuracion fija o por sucursal/recurso | Mesa, venta rapida, habitacion y delivery relacionados con areas y recursos | Cerrado | No bloquea |
| Inventario<br>**Estado: Decidido** | Sin inventario, basico, avanzado | Basico en MVP; compras, recetas, mermas, traspasos y costeo despues | Cerrado para MVP | No bloquea |
| Roles configurables<br>**Estado: Decidido** | Roles fijos, configurables, hibridos | Configurables por tenant/sucursal con catalogo inicial sugerido | La decision de arquitectura esta cerrada; la matriz se valida por separado | Configuracion final de Seguridad |
| PIN<br>**Estado: Decidido** | Sin PIN, PIN de acceso, PIN de autorizacion | PIN de autorizacion para acciones sensibles desde v1 | La inclusion esta cerrada; faltan politicas, responsables y limites por accion | Matriz final de autorizaciones |
| UI/UX y layout<br>**Estado: Decidido** | Tema fijo, constructor de temas, layouts separados | Plantilla oscura premium, branding basico, sidebar, header, modo kiosco y responsive | Cerrado | No bloquea |
| Terminal bancaria<br>**Estado: Pendiente de proveedor** | API local, API cloud, agente, manual externo | Captura manual en MVP; integracion automatica despues | Sin proveedor no se conoce API ni conciliacion posible | Integracion automatica, reembolsos y conciliacion |
| PAC CFDI<br>**Estado: Pendiente de proveedor** | Proveedores PAC por evaluar | Preparar estructura fiscal y elegir PAC antes de timbrar | Sin PAC no hay timbrado, cancelacion ni XML/PDF reales | Integracion CFDI |
| Cerraduras / encoder<br>**Estado: Pendiente de proveedor** | Marcas, modelos, SDK y protocolos por evaluar | Mantener modulo logico y definir hardware antes de integrar | Tarjetas no programables o incompatibles | Integracion fisica de accesos |
| Tipo de tarjeta<br>**Estado: Pendiente de proveedor** | RFID, MIFARE, NFC, otra | Definir junto con cerradura y encoder | Incompatibilidad de credenciales | Programacion fisica de llaves |
| Biometrico<br>**Estado: Pendiente de proveedor** | Huella, rostro, combinado y API disponible | Preparar arquitectura; integrar despues de definir equipo | Integracion inutil, insegura o incompatible | Integracion biometrica |
| Servicio local<br>**Estado: Decidido** | Por sucursal, por terminal, mixto | Agente local desde v1; topologia segun hardware y operacion final | La inclusion esta cerrada; una topologia incorrecta complica soporte y pairing | Despliegue final del agente |
| Hardware final de impresoras<br>**Estado: Pendiente de proveedor** | USB, compartida Windows, TCP/IP, Bluetooth; marcas/modelos | Seleccionar equipos compatibles con el agente y centros de preparacion | Impresion y cajon no verificables | Integracion fisica y pruebas en sitio |
| Productos globales o por sucursal<br>**Estado: Pendiente de validación operativa** | Globales, por sucursal, global con override | Global con override por sucursal | Catalogos duplicados o reglas de precio ambiguas | Catalogos, precios e inventario |
| CFDI mixto<br>**Estado: Pendiente de validación operativa** | Separado por dominio, factura mixta | Validar con Contabilidad y PAC | Rehacer relaciones fiscales | Facturacion y cargos a habitacion |
| Migracion<br>**Estado: Pendiente de validación operativa** | Datos base, historico parcial, historico completo | Datos base + historico solo si es necesario | Migrar deuda o perder trazabilidad requerida | Migracion y salida |

## 25. Prioridad de resolucion

### Critica

- Proveedor PostgreSQL/nube para produccion, backups y restauracion.
- Matriz granular de roles, permisos y responsables de autorizacion.
- Confirmar alcance y reglas fiscales con Contabilidad antes de integrar CFDI.
- Confirmar que el sistema actual no se modifica.
- Proveedor PAC antes de implementar timbrado real.
- Proveedor/modelo de terminal bancaria antes de implementar integracion automatica.

### Alta

- Validar reglas operativas detalladas de turnos, cortes parciales, cuentas abiertas y autorizaciones.
- Seleccionar hardware final de impresoras y cajon.
- Definir topologia, sistema operativo, pairing, actualizacion y revocacion del agente local.
- Definir cerraduras, encoder y tipo de tarjeta antes de la integracion fisica.
- Validar politicas de limpieza, mantenimiento y prioridad de habitaciones con datos reales.
- Reportes minimos.

### Media

- Alcance y calendario de inventario avanzado, compras, proveedores y recetas.
- Proveedor y equipo biometrico para una fase posterior.
- Politicas de PIN, limites, vigencia, bloqueo y auditoria.
- Definir productos y precios globales o por sucursal.
- Exportaciones Excel/PDF.
- Alcance de migracion y validacion de datos.

### Baja

- BI avanzado.
- APK Android y apps nativas adicionales.
- Automatizaciones no criticas.
- Reportes predictivos.
- Integraciones externas no operativas.

## 26. Conclusiones

La revision funcional ya cerro el stack principal, la estrategia Web/PWA, PostgreSQL como motor, la preparacion multi-tenant/multi-sucursal/multi-terminal, el modelo de caja, el alcance funcional de Hotel/PMS y POS restaurante, la operacion online, el agente local y la experiencia UI/UX.

Las dependencias de proveedor no deben bloquear el diseno logico del MVP, pero si bloquean sus integraciones reales. No debe asumirse proveedor cloud, PAC, terminal bancaria, cerradura, encoder, tipo de tarjeta, biometrico ni hardware de impresion hasta contar con marca, modelo, protocolo, SDK o API verificables.

El sistema actual debe permanecer intacto. Su papel es servir como referencia funcional para reglas, flujos y validaciones, no como base tecnica ni como proyecto a modificar.

## Resumen de decisiones cerradas

De las 31 decisiones registradas, 26 quedaron en estado `Decidido` y 5 en estado `Decidido parcialmente` porque su alcance inicial ya esta definido, pero conservan una dependencia externa identificada.

- Plataforma Web/PWA responsive e instalable primero; APK Android posterior.
- Laravel API-first con Inertia + Vue dentro del mismo proyecto.
- PostgreSQL como motor, sin proveedor cloud fijado todavia.
- Arquitectura preparada para tenant, sucursal y terminal desde el inicio, aunque el MVP opere con una unidad principal de cada una.
- Hotel/PMS desde el MVP con reservas, calendario, tarifas basicas, anticipos, check-in/check-out, cargos a habitacion, limpieza y mantenimiento.
- POS restaurante completo con mesa, venta rapida, delivery, cargo a habitacion, pagos completos/divididos, propinas, descuentos, variantes, modificadores, tickets, comandas y cancelaciones.
- KDS por centros de preparacion, estacion Expo e impresion configurable.
- Caja por sucursal, terminal, turno y cajero, con turnos normales o extendidos configurables.
- Inventario basico en la primera version.
- Agente local desde la primera version para impresion, cajon, trabajos pendientes y reintentos.
- Operacion transaccional en linea; no habra ventas, cobros, caja, hotel, inventario ni facturacion offline.
- Roles configurables y PIN para autorizaciones sensibles.
- Plantilla oscura/elegante/touch, branding basico, sidebar colapsable, header, modo kiosco y layouts adaptables.

## Decisiones que siguen pendientes por proveedor o validación operativa

| Dependencia | Estado | Falta definir o validar | Alcance ya decidido que no se reabre |
|---|---|---|---|
| Proveedor cloud PostgreSQL | Pendiente de proveedor | Supabase, Neon, Railway, VPS propio u otro; costos, backups, restauracion y despliegue | PostgreSQL y compatibilidad cloud |
| PAC CFDI | Pendiente de proveedor | PAC, API, timbrado, cancelacion, XML/PDF y ambiente de pruebas | Estructura fiscal y relaciones de datos |
| Terminal bancaria | Pendiente de proveedor | Marca, modelo, API local/cloud, conciliacion, cancelaciones y reembolsos | Captura manual externa en el MVP |
| Cerraduras | Pendiente de proveedor | Marca, modelo, modo online/offline, protocolo, auditoria y SDK/API | Modulo logico de llaves y accesos preparado |
| Encoder | Pendiente de proveedor | Marca, modelo, SDK, conexion y capacidades de programacion | Registro, asignacion, vigencia y bloqueo logico |
| Tipo de tarjeta | Pendiente de proveedor | RFID, MIFARE, NFC u otra tecnologia compatible | Historial, reposicion y auditoria de llaves |
| Biometrico | Pendiente de proveedor | Marca, modelo, huella/rostro, API, logs y manejo seguro de plantillas | PIN en el MVP y arquitectura preparada |
| Hardware final de impresoras | Pendiente de proveedor | Marcas, modelos, USB/Windows/TCP-IP/Bluetooth, ESC/POS y cajon | KDS, centros de preparacion, cola local y reintentos |
| Topologia del agente local | Pendiente de validación operativa | Instalacion por sucursal, por terminal o mixta; sistema operativo, pairing y actualizaciones | Agente local obligatorio desde la primera version |
| Turnos y caja | Pendiente de validación operativa | Reglas de cortes parciales, cuentas abiertas, reapertura, transferencias y responsables | Caja por sucursal, terminal, turno y cajero |
| Roles y permisos | Pendiente de validación operativa | Matriz final por modulo, pantalla, accion, sucursal y limites de autorizacion | Roles configurables y catalogo inicial sugerido |
| PIN | Pendiente de validación operativa | Longitud, vigencia, intentos, bloqueo, responsables y limites por accion | PIN de autorizacion sensible desde el MVP |
| Limpieza y prioridad de habitaciones | Pendiente de validación operativa | Ponderaciones, SLA, responsables y ajustes con tiempos reales | Flujo, medicion de tiempos y prioridad sugerida editable |
| Productos, precios e impuestos por sucursal | Pendiente de validación operativa | Alcance global, por sucursal o global con override | Sucursal presente en el modelo desde el inicio |
| CFDI mixto y reglas fiscales | Pendiente de validación operativa | Factura hotel + restaurante, series/folios, certificados y reglas de facturacion posterior | Datos fiscales y relacion venta-pago-factura preparados |
| Migracion | Pendiente de validación operativa | Datos base, historico parcial/completo y metodo de conciliacion | El sistema actual permanece sin modificaciones |
| Reportes minimos | Pendiente de validación operativa | Reportes obligatorios, filtros, consolidacion y formatos de exportacion | Trazabilidad por sucursal, terminal, turno y operador |
