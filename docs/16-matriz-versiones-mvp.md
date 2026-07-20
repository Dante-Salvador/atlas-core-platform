# 16. Matriz de Versiones MVP

**Nombre comercial del nuevo sistema:** Atlas Core.  
**DA POS:** sistema anterior y referencia funcional; no se copia su arquitectura vieja.

**Estado del documento:** Aprobado documentalmente.  
**Aprobacion del usuario:** Aprobada documentalmente mediante documento 17.  
**Autorizacion para crear Laravel:** No autorizada; solo queda permitido pasar a Fase 0 tecnica.  
**LÃ­nea base funcional:** Documento `14-mvp-1-definitivo.md`.
**Motor temporal de MVP 1:** MySQL, con migraciÃ³n futura prevista a PostgreSQL.

## 1. Objetivo del documento

Establecer la matriz final aprobada documentalmente para Atlas Core, con asignacion de alcance para MVP 1, MVP 2 y MVP 3/Futuro.

Este documento define:

- QuÃ© debe construirse en cada versiÃ³n.
- QuÃ© datos deben quedar preparados desde MVP 1.
- QuÃ© funciones no tendrÃ¡n pantalla completa en MVP 1.
- QuÃ© depende de proveedor, hardware, escala o validaciÃ³n operativa.
- QuÃ© no debe programarse en MVP 1 sin control de cambios.
- QuÃ© condiciones permiten autorizar el plan de implementaciÃ³n tÃ©cnica.
- QuÃ© condiciones siguen bloqueando la creaciÃ³n material del proyecto Laravel.

La matriz no contiene cÃ³digo, SQL, migraciones, modelos ni selecciÃ³n de paquetes. Con la Opcion A registrada en el documento 17, esta matriz queda aprobada documentalmente. No contiene codigo, SQL, migraciones, modelos ni seleccion de paquetes, y no autoriza crear Laravel.

## 2. Contexto de versiones

Las versiones se entienden asÃ­:

| VersiÃ³n | Nombre | PropÃ³sito |
|---|---|---|
| MVP 1 | Piloto transaccional integrado | Demostrar los recorridos completos de restaurante y hotel sobre un nÃºcleo comÃºn, seguro, auditable y persistente |
| MVP 2 | AmpliaciÃ³n operativa | Incorporar profundidad operativa, concurrencia, controles avanzados y mayor cobertura de pantallas |
| MVP 3/Futuro | Proveedores, escala y automatizaciÃ³n | Integrar servicios externos, hardware propietario, operaciÃ³n comercial multiunidad y automatizaciÃ³n avanzada |

MVP 1 debe operar con:

- Una empresa activa.
- Una sucursal activa.
- Una terminal principal.
- Una caja por terminal, turno y cajero.
- Un restaurante con venta en mesa y venta rÃ¡pida.
- Un hotel con operaciÃ³n bÃ¡sica.
- Un KDS bÃ¡sico como mÃ­nimo de preparaciÃ³n.
- Una impresora POS fÃ­sica validada para UAT.

La base y el contexto se preparan desde MVP 1 para varias empresas, sucursales y terminales, pero la operaciÃ³n comercial simultÃ¡nea y a escala no se valida hasta MVP 3/Futuro.

## 3. RelaciÃ³n con documentos 12, 13, 14 y 15

La jerarquÃ­a documental aplicable es:

1. El documento `12` conserva el alcance acumulado y el backlog general.
2. El documento `13` demuestra que ese alcance es demasiado grande para una sola entrega y propone dividirlo.
3. El documento `14` define el contrato especÃ­fico y definitivo recomendado para MVP 1.
4. El documento `15` clasifica los bloqueos por momento: plan, creaciÃ³n de Laravel, implementaciÃ³n de mÃ³dulo, UAT y piloto.
5. Este documento `16` consolida la asignaciÃ³n final por versiÃ³n y las compuertas de autorizaciÃ³n.

Cuando exista diferencia entre documentos anteriores, se aplica esta regla:

- Para MVP 1 prevalece el documento `14`.
- El alcance retirado del MVP 1 pasa a MVP 2 o MVP 3/Futuro segÃºn esta matriz.
- Pago mixto sÃ­ pertenece a MVP 1.
- Pago dividido o split payment bÃ¡sico por selecciÃ³n de items pertenece a MVP 1 para mantener paridad funcional con DA POS actual.
- La divisiÃ³n avanzada por persona, recomposiciÃ³n de cuentas, mÃºltiples tickets fiscales internos sin PAC, reglas complejas por persona y reaperturas avanzadas pertenecen a MVP 2.
- Descuento global bÃ¡sico y descuento colaborador/asociado por item pertenecen a MVP 1.
- Propina simple pertenece a MVP 1; su reparto avanzado pertenece a MVP 2.
- Quitar un item en borrador y cancelar un item enviado con efectos auditados pertenecen a MVP 1.
- Inventario directo bÃ¡sico sÃ­ pertenece a MVP 1 por decisiÃ³n expresa del documento `14`.
- KDS bÃ¡sico es obligatorio; la impresora de cocina es opcional si el KDS cubre el flujo operativo.
- PAC, banco automÃ¡tico, cerraduras, encoder, biomÃ©trico, APK e integraciones externas no pertenecen a MVP 1.

DA POS se usa solo como sistema anterior, referencia funcional y fuente de casos de validacion. Atlas Core es el nuevo sistema y no debe copiar su arquitectura, controladores grandes, JavaScript monolitico, caja global, configuracion global, tenant fijo, SQL legado o especifico del motor, estado operativo en sesion del navegador ni impresion directa desde Laravel.

## 4. DefiniciÃ³n de MVP 1

MVP 1 de **Atlas Core** es **DA POS actual reconstruido funcionalmente con arquitectura nueva + hotel basico integrado**, entregado como **piloto transaccional integrado**. DA POS queda solo como referencia funcional.

Debe demostrar estos recorridos:

1. Venta en mesa o rÃ¡pida â†’ preparaciÃ³n â†’ cobro completo o split bÃ¡sico â†’ caja â†’ ticket final/parcial â†’ salida directa de inventario.
2. Reserva â†’ check-in â†’ cargo de restaurante â†’ folio â†’ liquidaciÃ³n â†’ check-out.

Su alcance obligatorio es:

### NÃºcleo tÃ©cnico

- Laravel nuevo, una vez autorizado.
- MySQL como base principal temporal de MVP 1.
- Modelo compatible con migraciÃ³n futura a PostgreSQL.
- Sin JSONB especÃ­fico de PostgreSQL ni enums nativos cerrados.
- Decimal para dinero; foreign keys, timestamps, estados string/catÃ¡logos y soft deletes donde apliquen.
- Acceso a datos sin dependencia fuerte de funciones exclusivas de MySQL.
- Monolito modular por dominios.
- Backend API-first.
- Inertia + Vue en el mismo proyecto.
- PWA base responsive e instalable.
- Tenant preparado con una empresa activa.
- Sucursal preparada con una sucursal activa.
- Terminal preparada con una terminal principal.
- Contexto explÃ­cito de tenant, sucursal, terminal y usuario.
- Transacciones, idempotencia, outbox, colas y auditorÃ­a para flujos crÃ­ticos.

### Seguridad base

- Login y cierre de sesiÃ³n.
- Usuarios activos/inactivos.
- Roles y permisos base configurables.
- AutorizaciÃ³n por backend.
- PIN hasheado para acciones crÃ­ticas.
- Registro de solicitante, autorizador, motivo y resultado.
- AuditorÃ­a append-only de eventos crÃ­ticos.

El PIN es una autorizaciÃ³n adicional; no sustituye la identidad, la sesiÃ³n ni el permiso.

### ConfiguraciÃ³n y catÃ¡logos

- Empresa, sucursal y terminal.
- Ãreas fÃ­sicas, mesas y habitaciones.
- Dispositivos e impresoras lÃ³gicas.
- Productos, categorÃ­as, variantes y modificadores bÃ¡sicos.
- Clientes y huÃ©spedes bÃ¡sicos.
- Tipos de habitaciÃ³n y habitaciones.

### Caja y pagos

- Apertura.
- Turno activo.
- Ingresos, retiros y ajustes bÃ¡sicos.
- Cierre, esperado, declarado y diferencia.
- Efectivo.
- Tarjeta manual con referencia y autorizaciÃ³n cuando exista.
- Pago mixto para una liquidaciÃ³n completa o parcial.
- Split payment bÃ¡sico por selecciÃ³n de items/productos.
- Cobro parcial con control de items pagados y pendientes.
- Ticket parcial cuando aplique.
- Bloqueo del cobro completo directo si existen pagos parciales activos o aprobados.
- Propina simple por monto o porcentaje asociada a orden/pago y conciliada con caja.

Pago mixto significa que varios mÃ©todos suman exactamente el importe de una liquidaciÃ³n, sea completa o parcial. Split bÃ¡sico significa seleccionar items/productos pendientes para una liquidaciÃ³n parcial; no incluye divisiÃ³n avanzada por persona ni recomposiciÃ³n.

### POS

- POS touch inicial.
- Venta en mesa y venta rÃ¡pida.
- Orden y carrito persistidos en backend.
- Productos, variantes y modificadores bÃ¡sicos.
- Descuento global bÃ¡sico por porcentaje o monto, con motivo, PIN/autorizador y auditorÃ­a.
- Descuento colaborador/asociado por item, con motivo, PIN/autorizador y auditorÃ­a.
- Acciones mÃ­nimas por item: quitar borrador, cancelar enviado, colaborador/descuento y captura de motivo.
- Precuenta.
- CancelaciÃ³n bÃ¡sica con motivo, PIN y auditorÃ­a.
- Cobro completo o parcial en efectivo, tarjeta manual o pago mixto.
- Control persistente de items pagados y pendientes.
- Ticket final o parcial con descuentos y propina visibles.
- Comanda bÃ¡sica.

Reglas mÃ­nimas por item:

- Quitar un item antes de enviarlo a cocina no genera cancelaciÃ³n en KDS, impresiÃ³n ni inventario.
- Cancelar un item enviado actualiza KDS, genera impresiÃ³n de cancelaciÃ³n cuando aplique, evita o revierte inventario y recalcula totales.
- Toda cancelaciÃ³n sensible registra usuario, motivo, fecha y autorizaciÃ³n.

### Hotel/PMS

- Habitaciones, tipos y huÃ©spedes.
- Reservas y calendario bÃ¡sicos.
- Tarifas y anticipos bÃ¡sicos.
- Check-in y check-out.
- Estados mÃ­nimos de habitaciÃ³n.
- Estancia y folio hotelero.
- Cargo de restaurante a habitaciÃ³n.

### Hotel real MVP 1

MVP 1 debe documentar y soportar como configuracion inicial editable 13 habitaciones distribuidas asi: Estandar 3, Queen 1, Doble 5, Diamante 1, Habitacion King 1, Habitacion Suite 1 y Onix 1.

Onix queda creado como tipo pendiente de completar tarifa, ocupacion y amenidades; no bloquea Fase 0 ni arranque tecnico. Los numeros exactos de habitaciones quedan como datos iniciales/seeding pendiente y no bloquean estructura tecnica.

Tarifas base conocidas:

| Tipo de habitacion | Cantidad | Tarifa base | Ocupacion/regla conocida |
|---|---:|---:|---|
| Estandar | 3 | $885.00 | 2 personas maximo |
| Queen | 1 | $990.00 | 2 personas maximo |
| Doble | 5 | $1,100.00 | 3 personas maximo; persona extra +$300 |
| Diamante | 1 | $1,600.00 | 3 personas maximo; persona extra +$300; hasta dos personas extra |
| Habitacion King | 1 | $1,600.00 | 2 personas maximo; persona extra +$300 |
| Habitacion Suite | 1 | $2,100.00 | 4 personas maximo; persona extra +$300; hasta dos personas adicionales |
| Onix | 1 | Pendiente de completar; no bloquea Fase 0 | Pendiente de completar; no bloquea Fase 0 |

Impuestos y horarios: IVA 16%, impuesto por hospedaje 2%, check-in 2:00 PM y check-out 12:00 PM.

Estados visuales configurables por catalogo, no hardcodeados: verde = pagado precio normal; verde bajito = pagado precio descuento; blanco = hospedaje activo; amarillo = pendiente de pago / anticipo / reserva con porcentaje configurable, valor operativo inicial sugerido 50%; morado = anticipo y no show sin devolucion si no cancela 48 horas antes bajo politica configurable; rojo claro = salida anticipada con cobro completo por defecto salvo excepcion autorizada con PIN; turquesa = cortesia con PIN/autorizador.

Flujo hotelero minimo: reserva, anticipo configurable, pago completo, pago con descuento, cortesia con PIN/autorizador, no show con politica configurable 48 horas, salida anticipada con cobro completo por defecto y excepcion autorizada con PIN, check-in, check-out, estado de habitacion, cargo restaurante a habitacion, liquidacion de cuenta y corte/reporte diario.

El corte/reporte diario tipo Excel pertenece a MVP 1 como reporte minimo hotelero. Hotel y restaurante comparten la misma caja general por sucursal, terminal, turno y cajero, pero los reportes separan origen: restaurante, hotel, cargos a habitacion, gastos y otros movimientos. Debe incluir fecha, elaboro, efectivo en caja, concepto, forma de pago, precio, cobro tarjeta, numero de comanda, gastos, importe, total efectivo, gasto total, total y venta total, relacionado con caja, usuario, habitacion, huesped, reserva/estancia, pagos efectivo/tarjeta y gastos.
### Cargo a habitaciÃ³n

- Validar estancia activa.
- Relacionar orden, estancia, habitaciÃ³n, huÃ©sped y folio.
- Crear un cargo Ãºnico e idempotente.
- Mantenerlo pendiente; no registrarlo como pago inmediato.
- Liquidarlo antes del check-out mediante el flujo de caja/pagos definido.
- Auditar usuario, autorizador, motivo, estado y resultado.

### KDS y preparaciÃ³n

- Centros de preparaciÃ³n bÃ¡sicos.
- Routing mÃ­nimo por producto o categorÃ­a.
- EnvÃ­o persistente de comanda.
- KDS bÃ¡sico.
- Estados: pendiente, en preparaciÃ³n, listo y cancelado.
- Historial de estados.
- La falla de impresiÃ³n no borra ni revierte la orden.

### Hardware mÃ­nimo

- Contrato y documentaciÃ³n base del agente local.
- Pairing, autenticaciÃ³n y revocaciÃ³n.
- Cola persistente de impresiÃ³n.
- Impresora POS.
- Pantalla KDS.
- Impresora de cocina opcional si el KDS cumple el mÃ­nimo.
- CajÃ³n lÃ³gico; validaciÃ³n fÃ­sica si existe hardware compatible.
- Reintentos idempotentes y estado visible.

### FacturaciÃ³n preparada

- RFC.
- RazÃ³n social.
- RÃ©gimen fiscal.
- Uso CFDI.
- CÃ³digo postal fiscal.
- Series y folios internos.
- RelaciÃ³n de documento interno con venta, pago y folio.
- Estado visible como preparado/no timbrado.
- Sin PAC, timbrado, cancelaciÃ³n fiscal, XML ni PDF fiscal real.

### Inventario mÃ­nimo

- Existencias.
- Entradas.
- Salidas.
- Ajustes bÃ¡sicos.
- Una salida directa e idempotente por producto o variante inventariable al cerrar la venta.
- Sin recetas, compras, mermas, traspasos complejos ni costeo avanzado.

## 5. DefiniciÃ³n de MVP 2

MVP 2 es una **ampliaciÃ³n operativa** sobre un MVP 1 estable.

Puede incluir:

- DivisiÃ³n por persona avanzada.
- RecomposiciÃ³n de cuentas divididas.
- MÃºltiples tickets fiscales internos por cuenta dividida, sin timbrado PAC.
- Reglas complejas de propinas o descuentos por persona.
- Reaperturas avanzadas de cuentas con pagos parciales.
- Reparto avanzado de propinas.
- Descuentos combinables, cortesÃ­as, promociones y reglas comerciales avanzadas.
- UniÃ³n, divisiÃ³n y movimiento avanzado de mesas.
- Cortes parciales, handoff y reglas ampliadas de turno extendido.
- KDS multiestaciÃ³n, Expo, prioridades y routing avanzado.
- ImpresiÃ³n de cocina obligatoria o multiimpresora.
- RedirecciÃ³n y contingencias ampliadas de impresiÃ³n.
- Housekeeping con asignaciÃ³n, tiempos, revisiÃ³n e incidencias.
- Mantenimiento con tickets, responsables y prioridades.
- Flujo hotelero mÃ¡s robusto.
- GestiÃ³n lÃ³gica completa de llaves, sin integraciÃ³n fÃ­sica.
- Reportes operativos y exportaciones.
- Inventario con controles y reportes ampliados.
- AuditorÃ­a y consultas ampliadas.
- Segunda terminal de prueba y validaciÃ³n de concurrencia.
- UI/PWA mÃ¡s pulida y experiencia mÃ³vil mejorada.
- ConfiguraciÃ³n mÃ¡s granular de impresoras y centros de preparaciÃ³n.
- UI fiscal y documentos internos ampliados, todavÃ­a sin PAC.

MVP 2 no debe incorporar automÃ¡ticamente dependencias de proveedor de MVP 3.

## 6. DefiniciÃ³n de MVP 3 / Futuro

MVP 3/Futuro corresponde a **proveedores, escala y automatizaciÃ³n**.

Puede incluir:

- Timbrado, cancelaciÃ³n y consulta CFDI real con PAC.
- IntegraciÃ³n automÃ¡tica con terminal bancaria.
- Cerraduras, encoder y tarjetas fÃ­sicas.
- BiomÃ©trico real, sujeto a proveedor, seguridad y cumplimiento legal.
- APK Android.
- App iOS si se aprueba.
- Integraciones externas de delivery.
- Channel manager.
- Reservas pÃºblicas en lÃ­nea.
- Tarifas dinÃ¡micas avanzadas.
- Multi-tenant comercial real.
- Multi-sucursal productiva.
- Flota multi-terminal a escala.
- OperaciÃ³n transaccional offline, solo si se aprueba un proyecto especÃ­fico.
- Inventario avanzado con recetas, mermas, compras, proveedores, costeo y traspasos complejos.
- AnalÃ­tica avanzada y BI.
- Automatizaciones avanzadas.
- Integraciones pÃºblicas o de terceros.

Ninguna integraciÃ³n futura debe simularse en MVP 1 mediante campos, SDK, estados o pantallas propietarios no confirmados.

## 7. Matriz general por mÃ³dulo

**Tabla 1. Matriz general de versiones**

| MÃ³dulo | MVP 1 | MVP 2 | MVP 3/Futuro | Observaciones |
|---|---|---|---|---|
| NÃºcleo tÃ©cnico | Laravel nuevo, MySQL portable a PostgreSQL, API-first, Inertia/Vue, dominios, PWA base | EvoluciÃ³n y preparaciÃ³n de migraciÃ³n | PostgreSQL futuro, escala y servicios externos si se justifican | Monolito modular inicial |
| Tenant | Modelo y una empresa activa | Pruebas de configuraciÃ³n ampliada | Multi-tenant comercial real | Scoping desde MVP 1 |
| Sucursal | Modelo y una sucursal activa | Segunda sucursal de prueba si se aprueba | Multi-sucursal productiva | No usar configuraciÃ³n global |
| Terminal | Una terminal principal | Segunda terminal y concurrencia | Flota multi-terminal | Caja y hardware ligados a terminal |
| Seguridad | Login, usuarios, roles/permisos base y PIN | Matriz y polÃ­ticas ampliadas | SSO/biometrÃ­a si aplica | Backend siempre autoriza |
| AuditorÃ­a | Eventos crÃ­ticos y consulta base | Cobertura y filtros ampliados | AnalÃ­tica y alertas avanzadas | Append-only |
| ConfiguraciÃ³n | Empresa, sucursal, terminal, Ã¡reas y dispositivos | ConfiguraciÃ³n granular | AdministraciÃ³n comercial multiunidad | Alcance por contexto |
| CatÃ¡logos | Productos, categorÃ­as, variantes, modificadores, clientes y hotel | Reglas y catÃ¡logos ampliados | Integraciones externas | Snapshots en transacciones |
| Caja | Apertura, movimientos, cierre y diferencia | Cortes, handoff y 24/7 ampliado | TesorerÃ­a/automatizaciÃ³n | No hay caja global |
| Pagos | Efectivo, tarjeta manual, mixto, propina simple y split bÃ¡sico por items | Split avanzado, reparto de propina y conciliaciÃ³n ampliada | Banco automÃ¡tico | Parciales ligados a orden, items, caja y tickets |
| Restaurante/POS | Mesa, rÃ¡pida, orden, descuentos bÃ¡sicos, acciones por item, precuenta, cobro completo/parcial, pagados/pendientes, ticket final/parcial y cancelaciÃ³n auditada | POS, split avanzado, promociones y reglas comerciales avanzadas | Canales externos | Orden persistida en backend |
| Hotel/PMS | Reserva, calendario, estancia, folio, check-in/out y tarifas bÃ¡sicas | OperaciÃ³n hotelera robusta | Channel manager y reservas pÃºblicas | Cargo a habitaciÃ³n en MVP 1 |
| KDS/Expo | KDS y cuatro estados | MultiestaciÃ³n, Expo y routing avanzado | OptimizaciÃ³n/automatizaciÃ³n | ImpresiÃ³n cocina opcional en MVP 1 |
| Hardware | Agente, cola, impresora POS y reintentos | Multiimpresora y contingencias | Banco, acceso y mÃ¡s adaptadores | Sin hardware directo desde Laravel |
| Inventario | Existencias y movimientos directos | Controles/reportes ampliados | Recetas, compras, mermas y costeo | Variante inventariable |
| Fiscal | Datos, series, folios y documento interno | UI/documento interno ampliado | PAC real | Siempre indicar â€œno timbradoâ€ |
| Reportes | Ventas, caja, pagos, ocupaciÃ³n, folio, inventario y auditorÃ­a | Exportaciones y operaciÃ³n ampliada | BI y analÃ­tica | Deben conciliar con fuentes |
| UI/PWA | Base touch, responsive, instalable y kiosco | Pulido mÃ³vil y UX ampliada | APK/iOS si se aprueba | Sin offline transaccional |

## 8. Matriz funcional detallada

**Tabla 2. AsignaciÃ³n funcional, prioridad y aceptaciÃ³n**

| Funcionalidad | VersiÃ³n asignada | Prioridad | Dependencias | Criterio de aceptaciÃ³n |
|---|---|---|---|---|
| Login y sesiÃ³n | MVP 1 | P0 | Usuarios, seguridad | Autentica y bloquea usuarios inactivos |
| Usuarios, roles y permisos base | MVP 1 | P0 | Tenant, sucursal | La API rechaza acciones no autorizadas |
| PIN para acciones crÃ­ticas | MVP 1 | P0 | Matriz mÃ­nima de autorizaciÃ³n | PIN hasheado; registra solicitante, autorizador y resultado |
| AuditorÃ­a base | MVP 1 | P0 | Identidad, contexto | Reconstruye ambos recorridos integrados |
| Empresa, sucursal y terminal | MVP 1 | P0 | NÃºcleo tÃ©cnico | Toda operaciÃ³n crÃ­tica conserva contexto vÃ¡lido |
| Ãreas, mesas y habitaciones | MVP 1 | P1 | Sucursal | Recursos activos y scoped |
| Productos y categorÃ­as | MVP 1 | P0 | CatÃ¡logo | Productos activos disponibles en POS |
| Variantes y modificadores bÃ¡sicos | MVP 1 | P0 | Producto | La lÃ­nea guarda snapshot completo |
| Clientes y huÃ©spedes bÃ¡sicos | MVP 1 | P1 | Identidad comercial | Alta y consulta sin duplicaciÃ³n evidente |
| Apertura y turno de caja | MVP 1 | P0 | Terminal, usuario, modo de turno | Solo existe un turno compatible activo |
| Movimientos bÃ¡sicos de caja | MVP 1 | P0 | Turno abierto, permisos | Ingreso, retiro y ajuste quedan auditados |
| Cierre y diferencia | MVP 1 | P0 | Pagos, movimientos | Esperado, declarado y diferencia concilian |
| Efectivo | MVP 1 | P0 | Turno abierto | Pago se aplica una sola vez |
| Tarjeta manual | MVP 1 | P0 | Terminal externa, turno | Guarda monto y referencia sin datos sensibles |
| Pago mixto | MVP 1 | P0 | MÃ©todos de pago | Los mÃ©todos suman exactamente el importe de la liquidaciÃ³n completa o parcial |
| Pago dividido/split bÃ¡sico por items | MVP 1 | P0 | Orden, items, payments, settlements, allocations, caja | Cobra una selecciÃ³n pendiente sin duplicar items, saldos ni pagos parciales |
| Control de items pagados/pendientes | MVP 1 | P0 | Split bÃ¡sico, allocations | Un item o cantidad pagada no puede cobrarse de nuevo |
| Ticket parcial | MVP 1 | P0 | Split bÃ¡sico, impresiÃ³n/agente | Relaciona items, pagos, descuentos, propina y saldo restante |
| ProtecciÃ³n de cobro completo | MVP 1 | P0 | Estado de liquidaciones | Bloquea cobro completo directo si existen parciales activos/aprobados y permite liquidar solo el remanente |
| Split avanzado por persona/recomposiciÃ³n | MVP 2 | P1 | Split bÃ¡sico estable | Recompone cuentas y personas sin perder trazabilidad |
| Propina simple | MVP 1 | P0 | Orden, pago, caja | Monto/porcentaje coincide en ticket, caja y reporte |
| Reparto avanzado de propina | MVP 2 | P1 | Propina simple estable, reglas operativas | DistribuciÃ³n y beneficiarios son trazables |
| Descuento global bÃ¡sico | MVP 1 | P0 | Permisos, PIN, impuestos | Monto/porcentaje, motivo, autorizaciÃ³n, ticket, caja y reporte coinciden |
| Descuento colaborador/asociado por item | MVP 1 | P0 | Item, permisos, PIN | Solo afecta el item elegido y conserva motivo/autorizador |
| Promociones/cortesÃ­as/descuentos combinables | MVP 2 | P1 | Descuentos bÃ¡sicos estables | Reglas comerciales afectan totales correctamente |
| Venta en mesa | MVP 1 | P0 | Mesa, orden, turno | Flujo completo hasta ticket |
| Venta rÃ¡pida | MVP 1 | P0 | Orden, turno | Flujo completo sin mesa |
| Orden/carrito persistente | MVP 1 | P0 | Backend, MySQL | Se recupera despuÃ©s de recargar o cambiar pantalla |
| Quitar item en borrador | MVP 1 | P0 | Orden persistente | No crea cancelaciÃ³n KDS, impresiÃ³n ni stock |
| Cancelar item enviado | MVP 1 | P0 | PIN, KDS, impresiÃ³n, inventario | Actualiza todos los efectos y conserva auditorÃ­a |
| Precuenta | MVP 1 | P1 | Orden | No paga ni cierra la orden |
| CancelaciÃ³n bÃ¡sica | MVP 1 | P0 | PIN, permisos, auditorÃ­a | No borra; registra motivo y actores |
| Ticket POS | MVP 1 | P0 | Cola, agente, impresora | Imprime o muestra fallo y reintento sin duplicar venta |
| Comanda/KDS bÃ¡sico | MVP 1 | P0 | Centros de preparaciÃ³n | Items recorren cuatro estados sin eliminarse |
| Expo | MVP 2 | P1 | KDS estable | Consolida y libera sin perder historial |
| Reservas bÃ¡sicas | MVP 1 | P0 | HuÃ©sped, habitaciÃ³n, tarifa | Fechas, huÃ©sped y asignaciÃ³n son vÃ¡lidos |
| Tipos reales de habitaciÃ³n | MVP 1 | P0 | ConfiguraciÃ³n hotel | 13 habitaciones documentadas por tipo y cantidad |
| Tarifas base hotel | MVP 1 | P0 | Room types/rates | Tarifas conocidas cargables; Onix queda pendiente de completar; no bloquea Fase 0 |
| OcupaciÃ³n y persona extra | MVP 1 | P1 | Tarifas/reglas hotel | MÃ¡ximos y extra de $300 aplican segÃºn tipo conocido |
| Estados visuales hoteleros | MVP 1 | P1 | CatÃ¡logo/configuraciÃ³n | Colores se configuran por estado, no hardcodeados |
| Corte diario hotelero | MVP 1 | P1 | Caja, pagos, estancia, usuario | Reporte tipo Excel cuadra con caja, pagos y gastos |
| Calendario bÃ¡sico | MVP 1 | P1 | Reservas, estancias | Refleja reserva y ocupaciÃ³n |
| Check-in | MVP 1 | P0 | Reserva/habitaciÃ³n | Abre estancia y folio; ocupa habitaciÃ³n |
| Anticipos bÃ¡sicos | MVP 1 | P1 | Reserva, pagos | Pago queda aplicado y auditable |
| Cargo a habitaciÃ³n | MVP 1 | P0 | Estancia activa, orden, folio | Una orden genera un solo cargo pendiente |
| LiquidaciÃ³n de folio | MVP 1 | P0 | Caja, pagos | Folio llega a saldo cero |
| Check-out | MVP 1 | P0 | Folio liquidado | Cierra estancia y deja habitaciÃ³n sucia |
| Housekeeping completo | MVP 2 | P1 | Estados de habitaciÃ³n | Asigna, mide, revisa e informa incidencias |
| Mantenimiento completo | MVP 2 | P2 | Habitaciones, usuarios | Ticket conserva responsable, prioridad e historial |
| Existencias | MVP 1 | P1 | AlmacÃ©n, producto/variante | Saldo coincide con libro de movimientos |
| Entradas, salidas y ajustes | MVP 1 | P1 | Permisos, PIN | Son append-only y conciliables |
| Recetas, mermas, compras y traspasos | MVP 3/Futuro | P2 | Inventario bÃ¡sico estable | Costos y existencias concilian entre procesos |
| Datos fiscales | MVP 1 | P2 | Cliente/huÃ©sped, tenant | Captura campos requeridos y distingue no timbrado |
| Documento fiscal interno | MVP 1 | P2 | Venta, pago, folio, serie | Relaciona operaciones sin invocar PAC |
| Timbrado CFDI | MVP 3/Futuro | P2 | PAC, reglas SAT vigentes | CFDI real verificable en sandbox y producciÃ³n |
| Reportes mÃ­nimos | MVP 1 | P1 | Dominios fuente | Totales cuadran con transacciones |
| PWA instalable | MVP 1 | P1 | HTTPS/manifest/service worker | Instalable, responsive y muestra conectividad |
| Offline transaccional | MVP 3/Futuro | P3 | Proyecto especÃ­fico de sincronizaciÃ³n | Sin pÃ©rdida, duplicaciÃ³n ni conflicto de transacciones |
| Multi-tenant comercial | MVP 3/Futuro | P3 | Aislamiento probado, operaciÃ³n comercial | Aislamiento y administraciÃ³n comercial validados |

## 9. Matriz tÃ©cnica detallada

Esta secciÃ³n separa la **versiÃ³n funcional** de las **versiones numÃ©ricas del stack**. La arquitectura estÃ¡ decidida, pero no deben inventarse nÃºmeros de versiÃ³n. La combinaciÃ³n exacta de Laravel, PHP, MySQL, Vue e Inertia debe verificarse y aprobarse inmediatamente antes de crear el proyecto, junto con criterios verificables de portabilidad futura a PostgreSQL.

| Componente tÃ©cnico | MVP 1 | MVP 2 | MVP 3/Futuro | Estado / compuerta |
|---|---|---|---|---|
| Laravel | Proyecto nuevo, monolito modular | Actualizaciones compatibles | EvoluciÃ³n segÃºn escala | VersiÃ³n exacta pendiente; bloquea creaciÃ³n |
| PHP | VersiÃ³n soportada por Laravel elegido | ActualizaciÃ³n planificada | EvoluciÃ³n de soporte | VersiÃ³n exacta pendiente; bloquea creaciÃ³n |
| MySQL | Base principal temporal; foreign keys, decimal, timestamps y estados portables | EstabilizaciÃ³n y preparaciÃ³n de migraciÃ³n | Sustituible por PostgreSQL tras proyecto aprobado | VersiÃ³n exacta pendiente; bloquea creaciÃ³n |
| PostgreSQL futuro | No es motor de MVP 1 | Pruebas de compatibilidad/migraciÃ³n cuando se autoricen | Motor objetivo futuro | No bloquea MVP 1; no usar JSONB anticipadamente |
| Vue | Vue dentro de Inertia | Componentes y UX ampliados | ReutilizaciÃ³n vÃ­a API | VersiÃ³n exacta compatible pendiente |
| Inertia | IntegraciÃ³n Laravel/Vue | EvoluciÃ³n compatible | SegÃºn estrategia de clientes | VersiÃ³n exacta compatible pendiente |
| API | Contratos para flujos crÃ­ticos | Cobertura ampliada | API de terceros si se aprueba | API-first obligatoria |
| Arquitectura | Dominios, Actions/Services/Queries, lÃ­mites explÃ­citos | OptimizaciÃ³n interna | Servicios separados solo si existe evidencia | No copiar arquitectura anterior |
| Persistencia operativa | Backend/MySQL como fuente principal | Concurrencia y portabilidad ampliadas | PostgreSQL y offline solo por proyectos separados | Navegador no es fuente de verdad |
| Persistencia de split | Liquidaciones completas/parciales, items seleccionados, pagos, allocations y tickets parciales | Persona, recomposiciÃ³n, reaperturas y mÃºltiples tickets fiscales internos | Timbrado real de esos documentos mediante PAC | Totales e idempotencia son P0 |
| Contexto | Tenant, sucursal, terminal y usuario | Pruebas multiunidad | OperaciÃ³n comercial multiunidad | Scoping obligatorio |
| Transacciones | Caja, pago completo/parcial, asignaciÃ³n de items, cargo, inventario y cierre atÃ³micos | Casos ampliados | Procesamiento distribuido si aplica | Criterio P0 |
| Idempotencia | Pagos completos/parciales, asignaciones, cargos y hardware | MÃ¡s comandos y contingencias | Integraciones externas | Criterio P0 |
| Outbox/eventos | Eventos crÃ­ticos despuÃ©s de confirmar | Cobertura ampliada | Integraciones y automatizaciÃ³n | No ejecutar efectos externos antes del commit |
| Colas | Hardware/impresiÃ³n separadas | Prioridades y contingencias | Adaptadores externos | Persistentes y observables |
| Agente local | Contrato, pairing, heartbeat, jobs y reintentos | TopologÃ­as y adaptadores ampliados | Banco/acceso fÃ­sico | Sistema operativo/topologÃ­a condicionan UAT |
| Seguridad | Policies/permisos/PIN/auditorÃ­a | PolÃ­ticas ampliadas | SSO/biometrÃ­a si se aprueba | Matriz operativa pendiente |
| Pruebas | Unitarias, feature, integraciÃ³n, arquitectura y UAT | RegresiÃ³n/concurrencia | Escala, seguridad e integraciones | Obligatorias por corte |
| Ambientes | Desarrollo, UAT y objetivo de despliegue definidos en el plan | OperaciÃ³n estabilizada | Alta disponibilidad si aplica | Proveedor cloud pendiente |
| Backup/restore | Estrategia y restauraciÃ³n probada antes del piloto | AutomatizaciÃ³n ampliada | Continuidad avanzada | Bloquea salida, no creaciÃ³n |

No se aprueban para MVP 1:

- Microservicios.
- Frontend separado.
- Base transaccional offline en el navegador.
- ImpresiÃ³n directa desde Laravel.
- SQL legado o especÃ­fico de MySQL que impida la migraciÃ³n futura.
- JSONB especÃ­fico de PostgreSQL.
- Enums nativos cerrados del motor.
- Dependencias o SDK de proveedor no confirmado.

## 10. Matriz de hardware

**Tabla 4. Proveedores y hardware por versiÃ³n**

| Proveedor / Hardware | MVP 1 | MVP 2 | MVP 3/Futuro | Bloquea MVP 1 | Observaciones |
|---|---|---|---|---:|---|
| Proveedor MySQL MVP 1 | Puede ser local, administrado o infraestructura aprobada | Ambiente estabilizado | MigraciÃ³n futura | SÃ­ para ambiente objetivo/UAT, no para definir modelo | Proveedor final: No verificado |
| Proveedor PostgreSQL futuro | Sin integraciÃ³n en MVP 1 | EvaluaciÃ³n de migraciÃ³n | Motor futuro/escala | No | Proveedor futuro: No verificado |
| Equipo del agente local | Contrato base y equipo piloto | TopologÃ­a ampliada | MÃ¡s nodos/adaptadores | SÃ­ para UAT fÃ­sica | SO y ubicaciÃ³n: No verificado |
| Impresora POS | Una fÃ­sica mediante agente | Multiimpresora/contingencia | MÃ¡s modelos | SÃ­ para UAT de ticket | Marca, modelo y driver: No verificado |
| Pantalla KDS | Una o las mÃ­nimas del piloto | MultiestaciÃ³n/Expo | OptimizaciÃ³n | SÃ­ para preparaciÃ³n operativa | Puede usar navegador/PWA |
| Impresora de cocina | Opcional si KDS cumple | Ampliada u obligatoria segÃºn operaciÃ³n | MÃ¡s adaptadores | No | Modelo/protocolo: No verificado |
| CajÃ³n de dinero | LÃ³gico; fÃ­sico si es compatible | Reglas y contingencias ampliadas | AutomatizaciÃ³n | No para crear; fÃ­sico segÃºn UAT | Pulso/interfaz: No verificado |
| Terminal bancaria | Externa con captura manual | ConciliaciÃ³n ampliada manual | IntegraciÃ³n automÃ¡tica | No | Banco, modelo y API: No verificado |
| PAC CFDI | Sin integraciÃ³n | Sin integraciÃ³n real | Timbrado/cancelaciÃ³n | No | Proveedor y API: No verificado |
| Encoder | Registro lÃ³gico neutral | GestiÃ³n lÃ³gica de llaves | IntegraciÃ³n fÃ­sica | No | Marca, SDK y protocolo: No verificado |
| Cerraduras | Sin integraciÃ³n | GestiÃ³n lÃ³gica neutral | IntegraciÃ³n fÃ­sica | No | Marca, modo y API: No verificado |
| Tarjetas RFID/NFC/MIFARE | Sin emisiÃ³n fÃ­sica | GestiÃ³n lÃ³gica si se aprueba | Credencial fÃ­sica | No | Tipo: No verificado |
| BiomÃ©trico | Sin integraciÃ³n; solo punto de extensiÃ³n | Sin integraciÃ³n fÃ­sica | IntegraciÃ³n real si se aprueba | No | Proveedor y marco legal: No verificado |
| Tablets/celulares | PWA responsive | PWA pulida | APK/iOS | No | No APK en MVP 1 |
| Agregador delivery | Sin integraciÃ³n | PreparaciÃ³n funcional si se aprueba | IntegraciÃ³n externa | No | Proveedor/API: No verificado |

## 11. Matriz de hotel / PMS

| Capacidad | MVP 1 | MVP 2 | MVP 3/Futuro |
|---|---|---|---|
| Tipos y habitaciones | ConfiguraciÃ³n bÃ¡sica | Atributos y operaciÃ³n ampliada | Integraciones externas |
| HuÃ©spedes | Datos mÃ­nimos | Expediente ampliado | CRM/integraciones |
| Reservas | Internas y bÃ¡sicas | Reglas/cambios ampliados | PÃºblicas y channel manager |
| Calendario | OcupaciÃ³n bÃ¡sica | Filtros y operaciÃ³n avanzada | OptimizaciÃ³n |
| Tarifas | BÃ¡sicas y manuales | Reglas ampliadas | DinÃ¡micas |
| Anticipos | Manuales y aplicados a reserva | Reglas ampliadas | Pasarela externa |
| Check-in/out | Flujo completo bÃ¡sico | Cambios y excepciones | Accesos fÃ­sicos integrados |
| Estados de habitaciÃ³n | Disponible, reservada, ocupada, sucia/limpia y mantenimiento mÃ­nimo | Housekeeping completo | AutomatizaciÃ³n |
| Folio | Un folio operativo por estancia | MÃºltiples reglas/ajustes | Factura mixta avanzada |
| Cargo restaurante | Ãšnico, pendiente e idempotente | Ajustes y anulaciones avanzadas | Integraciones externas |
| Llaves | Datos neutrales preparados | GestiÃ³n lÃ³gica completa | Encoder/cerradura real |

Reglas bloqueantes de MVP 1:

- No puede haber dos estancias activas para la misma habitaciÃ³n.
- El check-in abre estancia y folio.
- El cargo exige estancia activa.
- El check-out exige saldo cero y cambia la habitaciÃ³n a sucia.

## 12. Matriz de restaurante / POS

| Capacidad | MVP 1 | MVP 2 | MVP 3/Futuro |
|---|---|---|---|
| POS touch | Inicial, responsive y persistente | UX y productividad ampliadas | Canales externos |
| Venta mesa | SÃ­ | Movimientos/uniones avanzadas | AutomatizaciÃ³n |
| Venta rÃ¡pida | SÃ­ | Mejoras | Integraciones |
| Productos | CatÃ¡logo base | Reglas comerciales | SincronizaciÃ³n externa |
| Variantes/modificadores | BÃ¡sicos | Reglas avanzadas | Configuradores complejos |
| Descuento global | Monto o porcentaje, motivo, PIN y auditorÃ­a | Combinaciones/promociones | AutomatizaciÃ³n |
| Descuento colaborador/asociado | Por item, motivo, PIN y auditorÃ­a | Elegibilidad y reglas ampliadas | Fidelidad/integraciones |
| Propina | Simple por monto o porcentaje | Reparto y reportes avanzados | DistribuciÃ³n automatizada |
| Acciones por item | Quitar borrador, cancelar enviado, colaborador/descuento y motivo | Casos avanzados | AutomatizaciÃ³n |
| Precuenta | SÃ­ | Versiones/reimpresiÃ³n avanzada | No aplica |
| Dividir cuenta | SelecciÃ³n de items, cobro parcial y control pagado/pendiente | Persona, recomposiciÃ³n, reaperturas y mÃºltiples tickets fiscales internos | Timbrado real mediante PAC |
| Cobro | Completo o parcial; efectivo, tarjeta manual, mixto y propina simple | ConciliaciÃ³n ampliada | Banco automÃ¡tico |
| CancelaciÃ³n | Borrador sin comanda; enviado con PIN, auditorÃ­a y efectos KDS/stock/total | Casos avanzados | No aplica |
| Ticket | Final o parcial mediante cola/agente | Plantillas, recomposiciÃ³n, mÃºltiples tickets fiscales internos y contingencias ampliadas | Timbrado real mediante PAC y mÃ¡s adaptadores |
| Comanda | KDS bÃ¡sico | MultiestaciÃ³n/Expo | OptimizaciÃ³n |
| Delivery | Sin integraciÃ³n externa | Flujo interno solo si se aprueba | Agregadores externos |

La orden, sus lÃ­neas y el carrito deben vivir en backend. La sesiÃ³n del navegador nunca es la fuente principal de estado.

## 13. Matriz de caja y pagos

| Capacidad | MVP 1 | MVP 2 | MVP 3/Futuro |
|---|---|---|---|
| Caja por contexto | Sucursal, terminal, turno y cajero | Concurrencia ampliada | OperaciÃ³n multiunidad |
| Apertura | Fondo, usuario, terminal y hora | PolÃ­ticas ampliadas | AutomatizaciÃ³n |
| Movimientos | Ingreso, retiro y ajuste | Tipos y aprobaciones ampliadas | TesorerÃ­a |
| Cierre | Esperado, declarado y diferencia | Cortes/handoff | ConsolidaciÃ³n |
| Efectivo | SÃ­ | Mejoras | AutomatizaciÃ³n si aplica |
| Tarjeta | Captura manual | ConciliaciÃ³n manual ampliada | IntegraciÃ³n bancaria |
| Pago mixto | SÃ­; liquidaciÃ³n completa o parcial | Reglas ampliadas | Banco automÃ¡tico |
| Split payment | BÃ¡sico por selecciÃ³n de items; cobro parcial y pagados/pendientes | DivisiÃ³n por persona, recomposiciÃ³n, reaperturas y mÃºltiples tickets fiscales internos | Timbrado real/casos de proveedor |
| ProtecciÃ³n de doble cobro | Bloquea cobro completo directo si hay parciales activos/aprobados | ResoluciÃ³n avanzada de conflictos | ConciliaciÃ³n externa |
| Ticket parcial | SÃ­, cuando aplique; ligado a items, pagos y saldo | ReimpresiÃ³n, recomposiciÃ³n y mÃºltiples tickets fiscales internos | Timbrado real con PAC |
| Propina | Simple; monto/porcentaje visible en caja/ticket | Reparto avanzado | DistribuciÃ³n automatizada |
| Descuentos | Global bÃ¡sico y colaborador/asociado por item | Combinables, promociones y cortesÃ­as | AutomatizaciÃ³n |
| Reembolsos | Solo definiciÃ³n futura; no flujo completo | Reglas internas si se aprueban | Proveedor bancario |

La modalidad de turno normal o extendido debe decidirse antes de implementar las reglas concretas de Caja. Esa decisiÃ³n no autoriza una caja global.

## 14. Matriz de KDS / Expo

| Capacidad | MVP 1 | MVP 2 | MVP 3/Futuro |
|---|---|---|---|
| Centros de preparaciÃ³n | BÃ¡sicos | ConfiguraciÃ³n granular | OptimizaciÃ³n |
| Routing | Producto/categorÃ­a | Canal, Ã¡rea, prioridad y contingencia | Automatizado |
| KDS | BÃ¡sico | MultiestaciÃ³n | Optimizado |
| Estados | Pendiente, en preparaciÃ³n, listo, cancelado | Estados y flujos ampliados | AutomatizaciÃ³n |
| Historial | SÃ­ | MÃ©tricas ampliadas | AnalÃ­tica |
| Expo | Datos preparados, sin pantalla completa | Pantalla y consolidaciÃ³n | OptimizaciÃ³n |
| ImpresiÃ³n cocina | Opcional | Multiimpresora/redirecciÃ³n | MÃ¡s adaptadores |
| Temporizadores/SLA | Indicadores bÃ¡sicos si se aprueban | MÃ©tricas operativas | PredicciÃ³n |

KDS es la fuente mÃ­nima de preparaciÃ³n en MVP 1. Cambiar un estado nunca elimina items ni su historial.

## 15. Matriz de inventario

| Capacidad | MVP 1 | MVP 2 | MVP 3/Futuro |
|---|---|---|---|
| AlmacÃ©n | Uno bÃ¡sico | Varios controlados si se aprueba | OperaciÃ³n multiunidad |
| Existencias | SÃ­ | Consultas/reportes ampliados | PlaneaciÃ³n |
| Entradas | BÃ¡sicas | Flujos ampliados | Compras integradas |
| Salidas | BÃ¡sicas | Flujos ampliados | Consumo por receta |
| Ajustes | Motivo, PIN y auditorÃ­a | Conteos y controles ampliados | AutomatizaciÃ³n |
| Salida por venta | Una por variante inventariable | Reglas ampliadas | Recetas/mermas |
| Recetas | No | No por defecto | SÃ­ |
| Mermas | No | No por defecto | SÃ­ |
| Compras/proveedores | No | No por defecto | SÃ­ |
| Traspasos complejos | No | No por defecto | SÃ­ |
| Costeo avanzado | No | No por defecto | SÃ­ |

MVP 1 descuenta unidad vendible, no ingredientes. No deben crearse pantallas ni reglas de inventario avanzado sin cambio de alcance.

## 16. Matriz de facturaciÃ³n


| Capacidad | MVP 1 | MVP 2 | MVP 3/Futuro |
|---|---|---|---|
| Perfil fiscal | Captura bÃ¡sica | Validaciones/UI ampliadas | SincronizaciÃ³n externa |
| RFC, razÃ³n social, rÃ©gimen, uso CFDI y CP | SÃ­ | CatÃ¡logos/validaciones ampliadas | Reglas vigentes integradas |
| Series/folios internos | SÃ­ | AdministraciÃ³n ampliada | RelaciÃ³n con PAC |
| Documento interno | RelaciÃ³n venta/pago/folio | Flujo y representaciÃ³n ampliados | Base para CFDI |
| Estado | Preparado/no timbrado | Interno/no timbrado | Timbrado/cancelado cuando sea real |
| PAC | No | No | SÃ­, con proveedor |
| XML/PDF fiscal | No | No como CFDI real | SÃ­ |
| CancelaciÃ³n fiscal | No | No | SÃ­ |

La interfaz no debe usar lenguaje que haga creer que existe un CFDI timbrado en MVP 1 o MVP 2.

## 17. Matriz de seguridad y auditorÃ­a

| Capacidad | MVP 1 | MVP 2 | MVP 3/Futuro |
|---|---|---|---|
| Login/sesiÃ³n | SÃ­ | PolÃ­ticas ampliadas | SSO si aplica |
| Roles/permisos | Base configurable | Matriz y editor ampliados | Gobierno comercial |
| PIN | Acciones crÃ­ticas mÃ­nimas | LÃ­mites y polÃ­ticas ampliadas | Complemento biomÃ©trico |
| Policies/API | Obligatorias | Cobertura ampliada | Integraciones |
| AuditorÃ­a | Eventos crÃ­ticos | Consultas y alertas ampliadas | AnalÃ­tica avanzada |
| Autorizador | Solicitante y autorizador identificados | Reglas jerÃ¡rquicas | AutomatizaciÃ³n |
| Datos sensibles | No registrar secretos, PIN ni plantilla biomÃ©trica | Controles ampliados | Cumplimiento de proveedores |
| Acceso cruzado | Pruebas tenant/sucursal | Concurrencia ampliada | Escala comercial |

Acciones PIN mÃ­nimas:

- Descuento global bÃ¡sico.
- Descuento colaborador/asociado por item.
- CancelaciÃ³n de item u orden.
- Diferencia y ajuste de caja.
- Reapertura si la polÃ­tica la permite.
- Apertura manual de cajÃ³n.
- Ajuste de inventario.
- AnulaciÃ³n de cargo a habitaciÃ³n.

## 18. Matriz de UI / PWA

| Capacidad | MVP 1 | MVP 2 | MVP 3/Futuro |
|---|---|---|---|
| DiseÃ±o | Base elegante, sobria, touch y consistente | Pulido integral | Temas avanzados si se justifican |
| Responsive | Escritorio, tablet y celular operativos | OptimizaciÃ³n especÃ­fica | Apps nativas |
| PWA | Instalable y con conectividad visible | Cache estÃ¡tico y UX ampliados | Empaquetado APK/iOS |
| POS kiosco | Base | Productividad avanzada | Dispositivos dedicados |
| Acciones por item | Quitar borrador, cancelar enviado, colaborador/descuento y motivo | Casos avanzados | AutomatizaciÃ³n |
| Descuento/propina | Controles simples, visibles y touch | Reglas y reparto ampliados | Promociones/automatizaciÃ³n |
| Dividir cuenta | SelecciÃ³n touch de items pendientes, avance pagado/pendiente y cobro parcial | Persona/recomposiciÃ³n/reaperturas | AutomatizaciÃ³n/proveedores |
| KDS horizontal | Base | MultiestaciÃ³n/Expo | OptimizaciÃ³n |
| Estados visibles | Caja, habitaciÃ³n, mesa, impresiÃ³n y conexiÃ³n | Alertas ampliadas | AutomatizaciÃ³n |
| Branding | Logo, nombre y acento | ConfiguraciÃ³n ampliada | Constructor solo si se aprueba |
| Offline transaccional | No | No | Solo proyecto especÃ­fico |

La PWA puede informar pÃ©rdida de conectividad y conservar recursos estÃ¡ticos seguros, pero ventas, cobros, caja, hotel, cargos, inventario y fiscal requieren conexiÃ³n al backend en MVP 1.

## 19. Funcionalidades preparadas en datos pero sin pantalla completa

**Tabla 3. PreparaciÃ³n de datos y pantallas futuras**

| Funcionalidad | Preparar datos en MVP 1 | Pantalla en MVP 1 | Pantalla futura | Motivo |
|---|---:|---:|---|---|
| Varios tenants | SÃ­, scoping y restricciones | ConfiguraciÃ³n de una empresa | MVP 3/Futuro | Evitar reescritura sin validar SaaS |
| Varias sucursales | SÃ­, relaciones y scoping | ConfiguraciÃ³n de una sucursal | MVP 3/Futuro | Preparar contexto sin operaciÃ³n productiva |
| Varias terminales | SÃ­ | Una terminal principal | MVP 2 de prueba / MVP 3 escala | Caja y hardware requieren contexto |
| Liquidaciones y allocations de pago | SÃ­, completas/parciales por item y mÃ©todo | Cobro completo, mixto y split bÃ¡sico | Persona/recomposiciÃ³n en MVP 2 | Evitar doble cobro y conservar trazabilidad |
| Items pagados/pendientes | SÃ­, por cantidad e importe | SÃ­, dentro de dividir cuenta | Reasignaciones avanzadas en MVP 2 | Controlar saldo por item |
| Tickets parciales | SÃ­, relaciÃ³n neutral no fiscal | SÃ­, cuando aplique | ReimpresiÃ³n/recomposiciÃ³n y mÃºltiples fiscales internos en MVP 2; PAC en MVP 3 | Relacionar orden, items, pagos y saldo |
| Descuentos de orden/item | SÃ­, estructura y operaciÃ³n bÃ¡sica | Global e item en MVP 1 | Reglas avanzadas en MVP 2 | Evitar modelos paralelos |
| Propina | SÃ­, orden/pago/monto/tipo | Captura simple en MVP 1 | Reparto avanzado en MVP 2 | Conciliar caja y ticket |
| TransacciÃ³n bancaria | SÃ­, registro manual neutral | Captura manual mÃ­nima | IntegraciÃ³n en MVP 3 | No depender de proveedor |
| ExpoStation/Batch | SÃ­, modelo aprobado | No | MVP 2 | Evitar incluir Expo en MVP 1 |
| HousekeepingTask | SÃ­, modelo aprobado | No; solo estado mÃ­nimo de habitaciÃ³n | MVP 2 | Check-out necesita estado, no flujo completo |
| MaintenanceTicket | SÃ­, modelo aprobado | No; estado mÃ­nimo | MVP 2 | Mantenimiento completo es aplazable |
| Documento fiscal y relaciones | SÃ­ | Captura/documento interno mÃ­nimo | MVP 2 ampliado; PAC en MVP 3 | Evitar rehacer relaciones |
| DrawerCommand | SÃ­, trabajo lÃ³gico | Estado/acciÃ³n mÃ­nima si aplica | MVP 2 ampliado | Desacoplar cajÃ³n de impresiÃ³n |
| AccessCredential/RoomKey | SÃ­, neutral y mÃ­nimo | No | MVP 2 lÃ³gica / MVP 3 fÃ­sica | Proveedor y tarjeta no verificados |
| BiometricProfile | Solo punto de extensiÃ³n conceptual | No | MVP 3/Futuro | No almacenar plantilla ni asumir proveedor |
| Canal delivery | CatÃ¡logo de canal neutral si lo requiere el modelo | No integraciÃ³n | MVP 3/Futuro | No simular agregador |
| Jobs de hardware | SÃ­ | Consulta mÃ­nima de estados | MVP 2 ampliada | Reintentos y soporte desde MVP 1 |

Preparar datos no autoriza:

- Crear tablas especulativas de proveedor.
- Guardar plantillas biomÃ©tricas.
- Implementar SDK, API, pantalla o flujo futuro.
- Programar divisiÃ³n por persona avanzada, recomposiciÃ³n, mÃºltiples tickets fiscales internos, reglas complejas por persona o reaperturas avanzadas.
- Programar reparto avanzado de propina o promociones/descuentos combinables.
- Crear recetas, compras, mermas o costeo avanzado.

## 20. Funcionalidades prohibidas en MVP 1 sin aprobaciÃ³n

**Tabla 5. Exclusiones controladas de MVP 1**

| Funcionalidad prohibida en MVP 1 | Motivo | VersiÃ³n sugerida | Riesgo si se mete antes |
|---|---|---|---|
| DivisiÃ³n por persona avanzada | El split bÃ¡sico por items cubre la paridad de MVP 1 | MVP 2 | Multiplica ownership y reglas individuales |
| RecomposiciÃ³n de cuentas divididas | Excede la liquidaciÃ³n bÃ¡sica y requiere reversas controladas | MVP 2 | Pierde trazabilidad o duplica saldos |
| MÃºltiples tickets fiscales por split | Excede el ticket parcial bÃ¡sico; en MVP 2 solo puede definirse el flujo interno, sin timbrado PAC | MVP 2 | Documentos internos o fiscales inconsistentes |
| Reglas complejas de propina/descuento por persona | Exceden propina y descuentos bÃ¡sicos | MVP 2 | Totales o distribuciÃ³n incorrectos |
| Reaperturas avanzadas con parciales | Requieren reglas de reversa y cierre adicionales | MVP 2 | Doble cobro y caja inconsistente |
| Reparto avanzado de propina | Excede la captura simple | MVP 2 | DistribuciÃ³n y caja inconsistentes |
| Promociones/cortesÃ­as/descuentos combinables | Exceden los dos descuentos bÃ¡sicos | MVP 2 | Crecimiento silencioso y errores de total |
| UniÃ³n/divisiÃ³n avanzada de mesas | No es necesaria para los recorridos mÃ­nimos | MVP 2 | Complejidad de ownership y estados |
| Expo | KDS bÃ¡sico cubre el mÃ­nimo | MVP 2 | Duplica flujo de preparaciÃ³n |
| Routing avanzado | Routing bÃ¡sico es suficiente | MVP 2 | ConfiguraciÃ³n y contingencias prematuras |
| Housekeeping completo | Estado mÃ­nimo cubre check-out | MVP 2 | AmplÃ­a mÃ³vil, roles y mÃ©tricas |
| Mantenimiento completo | No bloquea piloto transaccional | MVP 2 | Crea un dominio adicional completo |
| PAC/timbrado CFDI | Requiere proveedor y reglas vigentes | MVP 3/Futuro | IntegraciÃ³n ficticia y retraso fiscal |
| Terminal bancaria automÃ¡tica | Requiere proveedor/modelo/API | MVP 3/Futuro | Cobros duplicados o inconclusos |
| Cerraduras reales | Requieren marca/protocolo | MVP 3/Futuro | Acceso fÃ­sico inseguro |
| Encoder real | Requiere SDK y tipo de tarjeta | MVP 3/Futuro | Credenciales incompatibles |
| BiomÃ©trico real | Requiere proveedor, seguridad y cumplimiento | MVP 3/Futuro | Riesgo legal y de datos sensibles |
| APK Android | PWA es la primera superficie | MVP 3/Futuro | Duplica despliegue y QA |
| App iOS | No estÃ¡ justificada para el piloto | MVP 3/Futuro | Duplica costo y soporte |
| Integraciones delivery | Requieren proveedor/API | MVP 3/Futuro | Estados externos inconsistentes |
| Channel manager | Requiere proveedor y PMS estable | MVP 3/Futuro | Sobreventa y sincronizaciÃ³n incorrecta |
| Reservas pÃºblicas online | PMS interno debe estabilizarse | MVP 3/Futuro | ExposiciÃ³n prematura y sobreventa |
| Tarifas dinÃ¡micas | Requieren datos y reglas maduras | MVP 3/Futuro | Precios incorrectos |
| Multi-tenant comercial | MVP 1 valida una empresa | MVP 3/Futuro | Riesgo de aislamiento y soporte |
| Multi-sucursal productiva | MVP 1 valida una sucursal | MVP 3/Futuro | Concurrencia y folios no validados |
| Offline transaccional | Requiere sincronizaciÃ³n especÃ­fica | MVP 3/Futuro | Duplicados, conflictos y pÃ©rdida |
| Inventario avanzado | Excede salida directa por variante | MVP 3/Futuro | El MVP vuelve al alcance acumulado |
| BI/analÃ­tica avanzada | Reportes mÃ­nimos cubren control | MVP 3/Futuro | Retrasa recorridos crÃ­ticos |
| Microservicios | No existe necesidad probada | MVP 3/Futuro si se justifica | Complejidad operativa prematura |
| ImpresiÃ³n directa desde Laravel | Viola arquitectura objetivo | No sugerida | Acoplamiento y fallas locales |
| Copiar cÃ³digo/SQL/arquitectura anterior | El sistema actual es solo referencia | No sugerida | Reproduce deuda estructural |

Agregar cualquiera de estas funciones exige documentar valor, dependencias, riesgos, impacto en datos/seguridad/QA/plazo, criterio de aceptaciÃ³n y aprobaciÃ³n explÃ­cita de cambio de alcance.

## 21. Dependencias por versiÃ³n

| VersiÃ³n | Dependencias de entrada | Dependencias que no la bloquean | Dependencias de salida |
|---|---|---|---|
| MVP 1 | Aprobacion documental cerrada en documentos 14, 16 y 17; Fase 0 tecnica permitida; stack local por validar antes de crear Laravel; compuertas por modulo | PostgreSQL futuro, PAC, banco automÃ¡tico, cerraduras, encoder, biomÃ©trico, APK, delivery | UAT de dos recorridos, split bÃ¡sico, descuentos/propina/cancelaciones, conciliaciÃ³n, hardware POS, backup/restore |
| MVP 2 | MVP 1 estable; mÃ©tricas del piloto; prioridades operativas aprobadas | Proveedores fÃ­sicos de MVP 3 | RegresiÃ³n, concurrencia y aceptaciÃ³n de funciones ampliadas |
| MVP 3/Futuro | Caso de negocio; proveedor/contrato; API/SDK; seguridad; ambiente de pruebas | Funciones futuras no seleccionadas | UAT de integraciÃ³n, contingencia, soporte y operaciÃ³n a escala |

Dependencias obligatorias antes de cada corte de MVP 1:

| Compuerta | Momento de cierre |
|---|---|
| Aprobacion de documento 14 y exclusiones | Cerrada documentalmente en documento 17; base de Fase 0 |
| Aprobacion de documento 16 | Cerrada documentalmente en documento 17; base de Fase 0 |
| Stack local PHP/Composer/Node/NPM/MySQL/Laravel/Inertia/Vue validado | Durante Fase 0, antes de crear Laravel; no fijar versiones sin revisar ambiente local |
| Matriz de roles, permisos y PIN | Antes de implementar acciones sensibles |
| AceptaciÃ³n de split bÃ¡sico dentro y de los casos avanzados fuera, junto con el alcance mÃ­nimo de descuentos/propina | Antes de congelar backlog y UAT operativa |
| Modo de turno normal o extendido | Antes del corte de Caja |
| Impresora POS, SO y topologÃ­a del agente | Antes del adaptador fÃ­sico y UAT de ticket |
| Datos iniciales y responsables | Antes de preparar y ejecutar UAT |
| Proveedor cloud y restauraciÃ³n | Antes de UAT de infraestructura y piloto |

## 22. Criterios para aprobar MVP 1

La aprobaciÃ³n documental de MVP 1 requiere:

- AprobaciÃ³n explÃ­cita del documento `14`.
- AprobaciÃ³n explÃ­cita de esta matriz.
- AceptaciÃ³n explÃ­cita de las exclusiones.
- ConfirmaciÃ³n del split bÃ¡sico por selecciÃ³n de items, cobro parcial, control pagado/pendiente, ticket parcial, bloqueo de doble cobro y liquidaciÃ³n del remanente.
- ConfirmaciÃ³n de que efectivo, tarjeta manual y pago mixto aplican tanto a liquidaciones completas como parciales.
- ConfirmaciÃ³n de que divisiÃ³n por persona avanzada, recomposiciÃ³n, mÃºltiples tickets fiscales internos sin PAC, reglas complejas por persona y reaperturas avanzadas quedan fuera de MVP 1.
- ConfirmaciÃ³n del descuento global bÃ¡sico y del descuento colaborador/asociado por item como alcance cerrado de MVP 1.
- ConfirmaciÃ³n de propina simple sin reparto avanzado.
- ConfirmaciÃ³n de los efectos de quitar/cancelar items sobre KDS, impresiÃ³n, inventario y totales.
- ConfirmaciÃ³n de KDS bÃ¡sico obligatorio e impresora de cocina opcional.
- ConfirmaciÃ³n de inventario directo bÃ¡sico.
- ConfirmaciÃ³n de fiscal preparado sin PAC.
- ConfirmaciÃ³n de una empresa, una sucursal y una terminal activas.
- Registro de responsables para cerrar las compuertas del documento `15`.
- Control de cambios para cualquier incorporaciÃ³n.

La salida del MVP 1 a piloto requiere ademÃ¡s:

- Dos recorridos integrados aprobados en UAT.
- Caja, pagos, folio e inventario conciliados.
- Sin defectos crÃ­ticos de saldo, permisos, aislamiento o pÃ©rdida de datos.
- Orden y carrito recuperables desde backend.
- Cargo a habitaciÃ³n Ãºnico e idempotente.
- Descuentos y propina simple conciliados con ticket, caja y reportes.
- Split bÃ¡sico conciliado con orden, items, pagos, caja, tickets parciales, descuentos y propina simple.
- Cobro completo directo bloqueado cuando existan parciales activos o aprobados; liquidaciÃ³n final del remanente validada.
- Cancelaciones por item verificadas antes y despuÃ©s del envÃ­o a cocina.
- KDS operativo.
- Ticket POS validado mediante agente local.
- PIN y auditorÃ­a verificados.
- Reportes mÃ­nimos conciliados.
- PWA instalable y responsive.
- Backup, restauraciÃ³n, rollback y contingencia probados.
- Datos iniciales conciliados.

## 23. Criterios para pasar de MVP 1 a MVP 2

El paso a MVP 2 debe autorizarse solo cuando:

- MVP 1 estÃ© aceptado como piloto estable.
- No existan defectos crÃ­ticos abiertos de caja, pago, cargo, inventario o permisos.
- Existan mÃ©tricas y evidencia de uso real.
- Las solicitudes de operaciÃ³n estÃ©n priorizadas.
- Los casos avanzados de split â€”persona, recomposiciÃ³n, mÃºltiples tickets fiscales, reglas complejas por persona y reaperturasâ€” tengan reglas inequÃ­vocas y responsables.
- Reparto de propinas, promociones, descuentos combinables, cortesÃ­as y turnos ampliados tengan responsables contables y operativos.
- KDS/Expo y multiimpresora tengan topologÃ­a aprobada.
- Housekeeping y mantenimiento tengan estados, roles y SLA definidos.
- La segunda terminal de prueba tenga escenarios de concurrencia.
- Cada ampliaciÃ³n tenga criterio de aceptaciÃ³n y regresiÃ³n.

MVP 2 no es una autorizaciÃ³n general para incorporar funciones de proveedor o escala de MVP 3.

## 24. Criterios para pasar de MVP 2 a MVP 3

El paso a MVP 3/Futuro requiere, por iniciativa:

- Caso de negocio aprobado.
- Proveedor, marca, modelo o plataforma identificados.
- Contrato, costos, soporte y responsabilidades definidos.
- API, SDK, protocolo y sandbox verificados.
- Requisitos de seguridad, privacidad y cumplimiento aprobados.
- Modelo de datos propietario revisado sin contaminar el nÃºcleo.
- Adaptador desacoplado y plan de contingencia.
- Pruebas de idempotencia, reintento, conciliaciÃ³n y recuperaciÃ³n.
- UAT fÃ­sica o de proveedor.
- Plan de despliegue, observabilidad, soporte y reversiÃ³n.

Para multi-tenant, multi-sucursal, offline o inventario avanzado tambiÃ©n se requiere prueba de escala, aislamiento, concurrencia y consistencia.

## 25. Estado de aprobaciÃ³n documental

**Tabla 6. Estado de los documentos relacionados**

| Documento | Estado | Requiere aprobaciÃ³n antes de Laravel | Observaciones |
|---|---|---:|---|
| `00-indice-general.md` | Condicionado | No por sÃ­ solo | Ãndice y compuertas; debe actualizar su estado despuÃ©s de aprobar esta matriz |
| `04-arquitectura-objetivo.md` | Listo para revisiÃ³n | No por sÃ­ solo | DirecciÃ³n arquitectÃ³nica de referencia |
| `05-requerimientos-plataforma-hotel-pos.md` | Listo para revisiÃ³n | No por sÃ­ solo | Alcance general; no prevalece sobre el recorte de MVP 1 |
| `06-menu-modulos-submenus.md` | Listo para revisiÃ³n | No por sÃ­ solo | MenÃº objetivo; no obliga pantallas futuras en MVP 1 |
| `07-integraciones-hardware.md` | Condicionado | No | Proveedores y modelos siguen No verificado |
| `08-roadmap-desarrollo.md` | Condicionado | No | Debe aplicarse segÃºn cortes y versiones aprobados |
| `09-preguntas-pendientes.md` | Condicionado | No por sÃ­ solo | Pendientes pasan a compuertas por momento |
| `10-estructura-tecnica-laravel.md` | Listo para revisiÃ³n | No por sÃ­ solo | GuÃ­a tÃ©cnica; no autoriza crear proyecto |
| `11-modelo-datos-postgresql.md` | Listo para revisiÃ³n | No por sÃ­ solo | Archivo conservado; modelo compatible MySQL primero y PostgreSQL futuro |
| `12-alcance-mvp-y-backlog.md` | Listo para revisiÃ³n | No | Alcance acumulado, no contrato de MVP 1 |
| `13-revision-critica-mvp.md` | Listo para revisiÃ³n | No | Justifica la divisiÃ³n por versiones |
| `14-mvp-1-definitivo.md` | Aprobado documentalmente | No por si solo | Base contractual de MVP 1 |
| `15-bloqueos-arranque-tecnico.md` | Condicionado | No | Concluye â€œArranque tÃ©cnico condicionadoâ€ |
| `16-matriz-versiones-mvp.md` | Aprobada documentalmente | No por si sola | Matriz aprobada mediante documento 17 |

**Tabla 7. Condiciones de autorizaciÃ³n**

| CondiciÃ³n | Cumplida | Pendiente | Bloquea plan tÃ©cnico | Bloquea creaciÃ³n Laravel |
|---|---:|---:|---:|---:|
| Documento 14 elaborado | SÃ­ | No | No | No |
| Documento 14 aprobado explicitamente | Si | No | No | No |
| Documento 16 elaborado | SÃ­ | No | No | No |
| Documento 16 aprobado explicitamente | Si | No | No | No |
| DivisiÃ³n MVP 1/2/3 documentada | SÃ­ | No | No | No |
| Exclusiones de MVP 1 aceptadas por operaciÃ³n | No | SÃ­ | SÃ­, para congelar ejecuciÃ³n | No por sÃ­ sola |
| Stack local PHP/Composer/Node/NPM/MySQL/Laravel/Inertia/Vue validado | Durante Fase 0, antes de crear Laravel; no fijar versiones sin revisar ambiente local |
| Matriz mÃ­nima de roles, permisos y PIN aprobada | No | SÃ­ | No | No |
| Modo de turno del piloto definido | No | SÃ­ | No | No |
| Impresora POS, SO y topologÃ­a del agente definidos | No | SÃ­ | No | No |
| Datos iniciales y responsables UAT definidos | No | SÃ­ | No | No |
| PAC/banco/cerraduras/encoder/biomÃ©trico definidos | No | SÃ­ | No | No |

Estado resultante:

- El contenido de la matriz esta **Aprobado documentalmente**.
- La matriz esta **Aprobada documentalmente** mediante documento 17.
- El plan tecnico Fase 0 puede prepararse como siguiente paso.
- La autorizaciÃ³n de su lÃ­nea base final queda **Condicionada** a la aprobaciÃ³n explÃ­cita de los documentos 14 y 16.
- La creacion de Laravel sigue no autorizada hasta recibir prompt tecnico separado y validar stack.
- Las demÃ¡s decisiones son compuertas de mÃ³dulo, UAT o piloto.

## 26. RecomendaciÃ³n final

Se recomienda:

1. Revisar el documento `14` y esta matriz como una sola lÃ­nea base de alcance.
2. Aprobar o solicitar ajustes de forma explÃ­cita.
3. Mantener split payment bÃ¡sico por items en MVP 1 y reservar para MVP 2 la divisiÃ³n por persona avanzada, recomposiciÃ³n, mÃºltiples tickets fiscales internos sin PAC, reglas complejas por persona y reaperturas avanzadas.
4. Mantener en MVP 1 descuento global bÃ¡sico, descuento colaborador/asociado por item y propina simple; su reparto y combinaciones avanzadas quedan en MVP 2.
5. Mantener PAC, banco automÃ¡tico, cerraduras, encoder, biomÃ©trico, APK e integraciones externas en MVP 3/Futuro.
6. Aprobar la combinaciÃ³n tecnolÃ³gica MySQL compatible y los criterios de portabilidad a PostgreSQL inmediatamente antes de crear Laravel.
7. Convertir MVP 1 en un plan de implementaciÃ³n por cortes verticales y compuertas.
8. Cerrar roles/PIN, turno, hardware y UAT en el momento indicado, sin convertirlos en crecimiento de alcance.
9. No crear Laravel, instalar dependencias, generar migraciones ni escribir cÃ³digo antes de la autorizaciÃ³n explÃ­cita.

Esta matriz queda aprobada documentalmente y deja el proyecto listo para Fase 0 tecnica. No autoriza todavia la creacion material del proyecto.

## 27. Conclusiones

La matriz asigna de forma explÃ­cita cada grupo funcional a MVP 1, MVP 2 o MVP 3/Futuro; separa las funciones preparadas en datos de las pantallas futuras; identifica dependencias de proveedor; conserva las exclusiones del documento `14`; y convierte los pendientes del documento `15` en compuertas verificables.

MVP 1 de Atlas Core queda definido como DA POS actual reconstruido funcionalmente con arquitectura nueva mas hotel basico integrado, en modalidad de piloto transaccional integrado, no como la totalidad del alcance acumulado del documento `12`. MySQL portable a PostgreSQL, split payment basico por items, pago mixto, descuento global basico, descuento colaborador/asociado por item, propina simple, acciones/cancelaciones por item, cargo a habitacion, KDS basico, inventario directo, fiscal preparado, PWA y agente local permanecen dentro.

La matriz queda aprobada documentalmente por el usuario mediante documento `17` y no autoriza crear Laravel. El siguiente paso permitido es Fase 0 tecnica, con validacion del stack local antes de cualquier creacion material.

**Justificacion del estado:** el contenido y las compuertas solicitadas estan completos, coherentes con la linea base documental y aprobados documentalmente; la autorizacion tecnica para crear Laravel continua separada.

Matriz aprobada documentalmente; siguiente paso permitido: Fase 0 tecnica.





