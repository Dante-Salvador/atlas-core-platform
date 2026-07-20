# 14. MVP 1 Definitivo

**Nombre comercial del nuevo sistema:** Atlas Core.  
**DA POS:** sistema anterior y referencia funcional; no se copia su arquitectura vieja.

**Estado:** Aprobado documentalmente mediante documento 17; Laravel no creado.  
**Motor temporal propuesto para MVP 1:** MySQL.  
**MigraciÃ³n futura prevista:** PostgreSQL.

## 1. Objetivo del documento

Convertir la recomendaciÃ³n de â€œpiloto transaccional integradoâ€ del documento 13 en un contrato preciso de alcance para MVP 1.

Este documento define:

- QuÃ© se debe construir.
- QuÃ© debe quedar preparado.
- QuÃ© queda aplazado.
- QuÃ© datos, pantallas, APIs y hardware son mÃ­nimos.
- QuÃ© reglas y criterios bloquean la salida.
- QuÃ© decisiones siguen bloqueando el arranque tÃ©cnico.

JerarquÃ­a de alcance:

- El documento 12 permanece como alcance acumulado de la primera etapa.
- El documento 13 divide ese alcance en MVP 1, MVP 2 y MVP 3.
- Este documento 14 es la referencia especÃ­fica de MVP 1 cuando exista diferencia de profundidad o prioridad.
- Inventario mÃ­nimo se incorpora a MVP 1 por decisiÃ³n expresa, aunque el documento 13 recomendÃ³ aplazar su operaciÃ³n a MVP 2.
- Descuento global bÃ¡sico, descuento colaborador/asociado por item, propina simple y acciones mÃ­nimas por item se incorporan a MVP 1 por decisiÃ³n expresa posterior a la auditorÃ­a documental.
- Dividir cuenta / split payment bÃ¡sico se incorpora a MVP 1 para mantener paridad funcional con DA POS actual.
- La divisiÃ³n avanzada por persona, recomposiciÃ³n de cuentas, mÃºltiples tickets fiscales internos sin PAC, reglas complejas de propinas/descuentos por persona y reaperturas avanzadas permanecen en MVP 2.
- MVP 1 usarÃ¡ MySQL con un modelo portable a PostgreSQL; esta decisiÃ³n reemplaza temporalmente PostgreSQL como motor inicial sin cambiar la arquitectura por dominios.

Este documento queda aprobado documentalmente mediante el documento 17, pero no autoriza por si solo la creacion de Laravel.

## 2. DefiniciÃ³n de MVP 1

MVP 1 de **Atlas Core** es DA POS actual reconstruido funcionalmente con arquitectura nueva, sin copiar su arquitectura anterior, mas hotel basico integrado. DA POS queda como sistema anterior y referencia funcional.

- Una empresa activa.
- Una sucursal activa.
- Una terminal principal.
- Un restaurante con mesa y venta rÃ¡pida.
- Un hotel con operaciÃ³n bÃ¡sica.
- Una caja por terminal, turno y cajero.
- PreparaciÃ³n bÃ¡sica por KDS.
- ImpresiÃ³n POS mediante agente local.
- Inventario directo y bÃ¡sico.

El diseÃ±o y los datos quedan preparados para varias empresas, sucursales y terminales, pero MVP 1 no valida su operaciÃ³n comercial simultÃ¡nea.

MVP 1 no es todo el documento 12. Es el corte mÃ­nimo que debe demostrar estos dos recorridos:

1. Venta mesa/rÃ¡pida â†’ preparaciÃ³n â†’ cobro completo o split bÃ¡sico â†’ caja â†’ ticket final o parcial.
2. Reserva â†’ check-in â†’ cargo restaurante â†’ folio â†’ pago â†’ check-out.

## 3. QuÃ© problema debe resolver MVP 1

La plataforma debe probar que restaurante y hotel pueden operar sobre un nÃºcleo comÃºn sin repetir los defectos estructurales del sistema anterior.

MVP 1 debe resolver:

- Identidad y permisos sin depender solo del menÃº.
- Tenant, sucursal y terminal explÃ­citos.
- Caja no global.
- Orden/carrito persistido en backend.
- Pago ligado al turno correcto.
- Cobros parciales ligados a la orden, sus items, los pagos, el turno de caja y los tickets parciales.
- Venta y habitaciÃ³n integradas mediante cargo a estancia.
- PreparaciÃ³n persistente aunque falle una impresora.
- ImpresiÃ³n desacoplada mediante agente local.
- Inventario bÃ¡sico por producto/variante.
- Datos fiscales preparados sin fingir timbrado.
- AuditorÃ­a de toda acciÃ³n crÃ­tica.

MVP 1 no intenta resolver todavÃ­a escala comercial, proveedores externos ni automatizaciÃ³n avanzada.

## 4. Alcance funcional definido para revisiÃ³n

### Recorrido restaurante

1. Usuario autorizado inicia sesiÃ³n.
2. Selecciona contexto de sucursal/terminal permitido.
3. Abre turno de caja.
4. Abre mesa o venta rÃ¡pida.
5. Agrega productos, variantes y modificadores.
6. Puede quitar un item en borrador antes de enviarlo a preparaciÃ³n.
7. Puede aplicar descuento global bÃ¡sico a la orden o descuento colaborador/asociado a un item con motivo y autorizaciÃ³n.
8. Puede registrar propina simple por monto o porcentaje.
9. Guarda la orden en backend.
10. Genera precuenta si se solicita.
11. EnvÃ­a items a centro de preparaciÃ³n.
12. Si cancela un item enviado, registra motivo/autorizaciÃ³n y actualiza KDS, impresiÃ³n, inventario y totales segÃºn corresponda.
13. KDS cambia estado de preparaciÃ³n.
14. Cobra el total o selecciona items/productos pendientes para dividir la cuenta.
15. En split bÃ¡sico, registra cobro parcial en efectivo, tarjeta manual o pago mixto, identifica items pagados y pendientes y conserva totales consistentes con descuentos y propina simple.
16. Genera ticket final o ticket parcial cuando aplique, con descuentos y propina visibles mediante cola/agente.
17. Impide el cobro completo directo cuando ya existen pagos parciales activos; el saldo se liquida mediante el flujo de liquidaciÃ³n final de la cuenta dividida.
18. Registra salida de inventario en variantes controladas sin duplicarla por pagos parciales.
19. Cierra caja y registra diferencia, incluidos pagos parciales, descuentos y propina simple en los reportes mÃ­nimos.

### Recorrido hotel

1. RecepciÃ³n registra huÃ©sped y reserva.
2. Asigna tipo/habitaciÃ³n y tarifa bÃ¡sica.
3. Registra anticipo manual si existe.
4. Realiza check-in y abre estancia/folio.
5. Restaurante carga una orden a la estancia activa.
6. El cargo queda pendiente en folio, no pagado.
7. RecepciÃ³n/caja liquida el folio.
8. Realiza check-out.
9. HabitaciÃ³n cambia a sucia; limpieza avanzada queda fuera.

### Recorrido fiscal preparado

1. Se capturan datos fiscales bÃ¡sicos.
2. Se configura serie/folio interno.
3. Venta, pago y folio pueden relacionarse con documento fiscal interno.
4. El estado se muestra como preparado/no timbrado.
5. No existe llamada a PAC.

Regla de alcance: Sin timbrado PAC en MVP 1.

## 5. Alcance tÃ©cnico definido para revisiÃ³n

- Laravel nuevo, versiÃ³n por confirmar antes de iniciar.
- MySQL como base principal temporal de MVP 1.
- Modelo de datos compatible con una migraciÃ³n futura a PostgreSQL.
- Sin JSONB especÃ­fico de PostgreSQL en MVP 1.
- Sin enums nativos cerrados del motor.
- Dinero, descuentos, propinas, impuestos y totales con decimal exacto.
- Foreign keys, timestamps, estados string o catÃ¡logos y soft deletes solo donde apliquen.
- Arquitectura modular por dominios.
- Backend API-first.
- Inertia + Vue en el mismo proyecto.
- PWA base responsive e instalable, sin APK.
- Contexto tenant/sucursal/terminal/usuario en operaciones crÃ­ticas.
- Actions/Services/Queries segÃºn documento 10.
- Requests/Resources/Data para lÃ­mites de transporte.
- Events y Jobs despuÃ©s de confirmar transacciones.
- Outbox para eventos crÃ­ticos.
- Idempotencia en pagos, cargos y trabajos de hardware.
- Colas separadas para hardware/impresiÃ³n.
- Agente local autenticado y revocable.
- AuditorÃ­a append-only.
- Acceso a datos encapsulado y sin funciones SQL exclusivas de MySQL.
- Pruebas unitarias, feature, integraciÃ³n, arquitectura y UAT.

No se aprueban:

- Microservicios.
- Frontend separado.
- Base transaccional offline en navegador.
- SQL legado o especÃ­fico del motor.
- ImpresiÃ³n directa desde Laravel.
- ConfiguraciÃ³n global tipo `PosSetting::first()`.

## 6. MÃ³dulos incluidos en MVP 1

| MÃ³dulo | Entra en MVP 1 | Alcance exacto | Queda fuera | Motivo |
|---|---|---|---|---|
| NÃºcleo tÃ©cnico | SÃ­ | Laravel, MySQL portable a PostgreSQL, dominios, API, Inertia/Vue, PWA base | Microservicios y APK | Base del piloto |
| Tenant | SÃ­ | Modelo, contexto y una empresa activa | SaaS comercial | Evitar reescritura |
| Sucursal | SÃ­ | Modelo, contexto y una sucursal activa | OperaciÃ³n multi-sucursal real | Scoping obligatorio |
| Terminal | SÃ­ | Modelo, contexto y una terminal principal | Flota multi-terminal | Caja/hardware |
| Seguridad | SÃ­ | Login, usuarios, roles base, permisos base y PIN | Matriz avanzada | OperaciÃ³n segura |
| AuditorÃ­a | SÃ­ | Eventos crÃ­ticos y consulta bÃ¡sica | AnalÃ­tica avanzada | Trazabilidad |
| ConfiguraciÃ³n | SÃ­ | Empresa, sucursal, terminal, Ã¡reas y dispositivos | Constructor genÃ©rico | Contexto operativo |
| CatÃ¡logo | SÃ­ | Productos, categorÃ­as, variantes, modificadores, clientes y hotel | Promociones complejas | POS/PMS |
| Caja | SÃ­ | Apertura, turno, movimientos, cierre y diferencias | Cortes parciales/handoff avanzados | Control de cobro |
| Pagos | SÃ­ | Efectivo, tarjeta manual, mixto y split bÃ¡sico por selecciÃ³n de items | Split avanzado y banco automÃ¡tico | Paridad operativa bÃ¡sica con DA POS |
| Restaurante/POS | SÃ­ | Mesa, rÃ¡pida, orden, precuenta, descuentos bÃ¡sicos, propina simple, acciones por item, cobro completo o parcial, control pagado/pendiente, ticket final/parcial, comanda y cancelaciÃ³n bÃ¡sica | Split avanzado, reparto de propina, promociones y reglas comerciales avanzadas | Piloto real acotado |
| PreparaciÃ³n/KDS | SÃ­ | Centros bÃ¡sicos, routing simple, KDS y cuatro estados | Expo y routing avanzado | Cocina participa |
| Hotel/PMS | SÃ­ | Habitaciones, huÃ©spedes, reserva, calendario, tarifa, anticipo, check-in/out | Channel manager y operaciÃ³n avanzada | Flujo hotel bÃ¡sico |
| Cargo a habitaciÃ³n | SÃ­ | Orden â†’ estancia/habitaciÃ³n/huÃ©sped/folio | Reglas de crÃ©dito avanzadas | IntegraciÃ³n central |
| Hardware | SÃ­ | Agente base, cola, impresora POS y reintentos | Banco/cerradura/encoder/biomÃ©trico | Desacoplar Laravel |
| CajÃ³n | Preparado | Trabajo lÃ³gico y auditorÃ­a; validaciÃ³n fÃ­sica si hay hardware compatible | AutomatizaciÃ³n avanzada | No acoplar al ticket |
| Inventario | SÃ­ | Existencias, entradas, salidas, ajustes y salida directa por variante | Recetas, compras, mermas, traspasos | DecisiÃ³n expresa |
| Fiscal preparado | SÃ­ | Datos fiscales, serie/folio y relaciones | PAC, XML/PDF y cancelaciÃ³n real | Evitar rehacer datos |
| Reportes | SÃ­ | Ventas, caja, ocupaciÃ³n/folio, inventario y auditorÃ­a | BI/exportaciones complejas | Control del piloto |
| UI/UX | SÃ­ | Base premium touch, responsive, kiosco y branding bÃ¡sico | Constructor de temas | Experiencia objetivo |

## 7. MÃ³dulos excluidos de MVP 1

- APK Android.
- App iOS.
- Timbrado/cancelaciÃ³n CFDI real.
- Terminal bancaria automÃ¡tica.
- Cerraduras reales.
- Encoder real.
- Tarjetas fÃ­sicas.
- BiomÃ©trico real.
- Channel manager.
- Reservas pÃºblicas online.
- Tarifas dinÃ¡micas.
- Delivery automÃ¡tico o agregadores.
- Offline transaccional.
- Multi-tenant comercial real.
- OperaciÃ³n multi-sucursal real.
- Flota multi-terminal productiva.
- DivisiÃ³n por persona avanzada, recomposiciÃ³n de cuentas, mÃºltiples tickets fiscales internos sin PAC, reglas complejas de propinas/descuentos por persona y reaperturas avanzadas.
- Reparto avanzado de propinas.
- Promociones complejas.
- Descuentos combinables y reglas comerciales avanzadas.
- UniÃ³n/divisiÃ³n avanzada de mesas.
- Expo.
- Routing avanzado de preparaciÃ³n.
- Limpieza con asignaciÃ³n/tiempos/incidencias.
- Mantenimiento operativo completo.
- Inventario con recetas, mermas, compras, proveedores, traspasos o costeo.
- Reportes complejos, exportaciones y BI.
- Constructor de temas.
- MigraciÃ³n histÃ³rica completa.

Las exclusiones requieren aprobaciÃ³n operativa porque algunas existen en el sistema anterior o en el alcance acumulado.

## 8. Funcionalidades obligatorias por mÃ³dulo

| Funcionalidad | Obligatoria MVP 1 | Aplazada MVP 2 | Aplazada MVP 3 | Comentario |
|---|---:|---:|---:|---|
| Login y sesiÃ³n | SÃ­ | Mejoras | SSO externo | Base |
| Roles/permisos base | SÃ­ | Editor/matriz ampliada | Gobierno comercial | Backend autoriza |
| PIN mÃ­nimo | SÃ­ | PolÃ­ticas ampliadas | BiomÃ©trico complementario | No sustituye identidad |
| Tenant/branch/terminal | SÃ­ preparados | Pruebas multi-terminal | OperaciÃ³n multi real | Una unidad activa |
| Productos/categorÃ­as | SÃ­ | CatÃ¡logo avanzado | Integraciones | Base POS |
| Variantes/modificadores | SÃ­ bÃ¡sicos | Reglas avanzadas | Configuradores complejos | Snapshot en orden |
| Venta en mesa | SÃ­ | Movimientos avanzados | Canales externos | Flujo principal |
| Venta rÃ¡pida | SÃ­ | Mejoras | Integraciones | Flujo principal |
| Orden persistente | SÃ­ | Ownership avanzado | Offline | Nunca solo navegador |
| Precuenta | SÃ­ | ReimpresiÃ³n avanzada | No aplica | No cierra venta |
| Cobro completo | SÃ­ | Mejoras | Banco automÃ¡tico | Obligatorio cuando no hay pagos parciales activos; si los hay, se liquida el remanente |
| Pago mixto | SÃ­ | ConciliaciÃ³n ampliada | Banco automÃ¡tico | MÃ©todos suman total |
| Split payment bÃ¡sico por items | SÃ­ | Casos avanzados | Reglas especiales/proveedores | Cobro parcial, control pagado/pendiente y auditorÃ­a |
| Ticket parcial | SÃ­, cuando aplique | ReimpresiÃ³n/recomposiciÃ³n y mÃºltiples tickets fiscales internos | Timbrado real mediante PAC | Identifica liquidaciÃ³n parcial y saldo pendiente |
| Tarjeta manual | SÃ­ | Mejoras | IntegraciÃ³n automÃ¡tica | Referencia/autorizaciÃ³n |
| Propina simple | SÃ­ | Reparto y reglas ampliadas | DistribuciÃ³n automÃ¡tica | Monto o porcentaje; orden/pago/ticket/caja |
| Descuento global bÃ¡sico | SÃ­ | Combinaciones/reglas ampliadas | Promociones | Orden completa, monto o porcentaje |
| Descuento colaborador/asociado por item | SÃ­ | PolÃ­ticas y combinaciones ampliadas | Fidelidad/automatizaciÃ³n | Item, motivo, PIN y auditorÃ­a |
| Quitar item en borrador | SÃ­ | Mejoras UX | No aplica | No genera cancelaciÃ³n de cocina |
| Cancelar item enviado | SÃ­ | Casos avanzados | No aplica | PIN, auditorÃ­a y efectos operativos |
| CancelaciÃ³n bÃ¡sica | SÃ­ | Casos avanzados | No aplica | PIN + auditorÃ­a |
| Caja base | SÃ­ | 24/7/cortes/handoff ampliados | TesorerÃ­a | Una caja por turno |
| KDS bÃ¡sico | SÃ­ | Multi-centro/Expo | OptimizaciÃ³n | Fuente de preparaciÃ³n |
| ImpresiÃ³n cocina | Alternativa | SÃ­ ampliada | MÃ¡s adaptadores | KDS satisface mÃ­nimo |
| Reserva/calendario | SÃ­ bÃ¡sico | Mejoras | Reservas pÃºblicas | OperaciÃ³n interna |
| Tarifa/anticipo | SÃ­ bÃ¡sico | Reglas ampliadas | DinÃ¡micas/pasarela | Manual |
| Check-in/check-out | SÃ­ | Mejoras | Integraciones acceso | Folio consistente |
| Cargo a habitaciÃ³n | SÃ­ | Ajustes avanzados | Factura mixta real | Idempotente |
| Estado sucia/limpia | SÃ­ | Housekeeping completo | AutomatizaciÃ³n | Estado mÃ­nimo |
| Inventario directo | SÃ­ | Reportes/ampliaciones | Recetas/costeo | Variante vendible |
| Fiscal preparado | SÃ­ | UI ampliada | PAC real | Nunca mostrar timbrado |
| Agente/print jobs | SÃ­ | Contingencias ampliadas | MÃ¡s hardware | Sin impresiÃ³n directa |
| Reportes mÃ­nimos | SÃ­ | Exportaciones | BI | ConciliaciÃ³n |

## 9. Funcionalidades aplazadas a MVP 2

- DivisiÃ³n por persona avanzada.
- RecomposiciÃ³n de cuentas divididas.
- MÃºltiples tickets fiscales internos derivados de una divisiÃ³n, sin timbrado PAC.
- Reglas complejas de propinas o descuentos por persona.
- Reaperturas avanzadas de cuentas con pagos parciales.
- Reparto avanzado de propinas.
- Promociones, cortesÃ­as y reglas comerciales avanzadas.
- Descuentos combinables, automÃ¡ticos, por campaÃ±as o con reglas de elegibilidad complejas.
- Cambio, uniÃ³n y divisiÃ³n avanzada de mesas.
- Cortes parciales, handoff y reglas completas de turno 24/7.
- Expo.
- Routing por canal, Ã¡rea y prioridad.
- MÃºltiples estaciones KDS y contingencias avanzadas.
- ImpresiÃ³n cocina obligatoria si MVP 1 usa solo KDS.
- RedirecciÃ³n de impresora.
- Housekeeping con asignaciÃ³n, inicio, fin, revisiÃ³n, incidencias y mÃ©tricas.
- Mantenimiento con tickets, responsables y prioridad.
- Prioridad sugerida de habitaciones.
- GestiÃ³n lÃ³gica completa de llaves.
- UI fiscal ampliada y documentos internos completos.
- Reportes completos y exportaciones.
- AuditorÃ­a ampliada.
- Segunda terminal de prueba y concurrencia.
- Pulido mÃ³vil/PWA.
- Inventario con reportes y controles ampliados, sin entrar aÃºn a recetas/compras.

## 10. Funcionalidades aplazadas a MVP 3

- PAC.
- Banco automÃ¡tico.
- Encoder, cerraduras, tarjetas fÃ­sicas y biomÃ©trico.
- APK e iOS.
- Multi-tenant comercial.
- Multi-sucursal productiva.
- Multi-terminal a escala.
- Channel manager y reservas pÃºblicas.
- Tarifas dinÃ¡micas.
- Delivery externo.
- Offline transaccional.
- Inventario avanzado.
- BI y automatizaciones.
- Constructor visual de temas.

## 11. Reglas de negocio mÃ­nimas para MVP 1

### Contexto

- Toda operaciÃ³n crÃ­tica tiene `tenant_id`.
- Sucursal y terminal son explÃ­citas cuando aplican.
- El cliente no puede elegir libremente otro tenant/sucursal.
- ConfiguraciÃ³n, impresoras y folios no son globales.

### Caja/pagos

- Solo existe un turno activo compatible por terminal.
- Un cobro que requiere caja debe tener turno abierto.
- Apertura registra fondo, cajero, terminal y hora.
- Movimientos bÃ¡sicos: ingreso, retiro y ajuste.
- Cierre guarda esperado, declarado y diferencia.
- Tarjeta manual exige monto, referencia, autorizaciÃ³n cuando exista, terminal externa usada, operador y turno.
- Pago mixto debe sumar exactamente el importe de la liquidaciÃ³n completa o parcial correspondiente.
- Split payment bÃ¡sico divide por selecciÃ³n de items/productos pendientes, admite cobro parcial y registra quÃ© items o cantidades quedan pagados y cuÃ¡les pendientes.
- Cada cobro parcial puede liquidarse con efectivo, tarjeta manual o pago mixto conforme a las mismas reglas mÃ­nimas de caja.
- Un ticket parcial se genera cuando aplique y se relaciona con orden, items seleccionados, pagos, turno de caja y saldo restante.
- Si existen pagos parciales activos o aprobados, se bloquea el cobro completo directo para evitar doble cobro; el remanente se liquida por el flujo de cuenta dividida.
- Todo cobro parcial registra usuario, fecha, turno, terminal, mÃ©todos, importes y auditorÃ­a mÃ­nima.

### Venta

- Orden y lÃ­neas viven en backend.
- LÃ­nea conserva producto, variante, modificadores, cantidad, precio e impuestos snapshot.
- Precuenta no paga ni cierra.
- Descuento global bÃ¡sico acepta porcentaje o monto sobre la orden completa, exige motivo, PIN/autorizador y auditorÃ­a.
- Descuento colaborador/asociado acepta porcentaje o monto sobre un item, identifica el contexto de colaborador/asociado, exige motivo, PIN/autorizador y auditorÃ­a.
- Todo descuento se refleja en totales, ticket, caja y reportes mÃ­nimos.
- Propina simple acepta monto o porcentaje, se asocia a orden/pago y se refleja en ticket, caja y reportes mÃ­nimos.
- Split bÃ¡sico debe conservar descuentos y propina simple sin duplicarlos ni alterar los totales de la orden; el descuento por item permanece ligado al item y el descuento global se distribuye con una regla determinista.
- Un pago parcial no cierra la orden; solo se cierra cuando todos los items y el saldo quedan liquidados.
- Quitar un item en borrador antes de enviarlo a cocina no genera cancelaciÃ³n de preparaciÃ³n, impresiÃ³n de cancelaciÃ³n ni movimiento de inventario.
- Cancelar un item enviado no borra; registra usuario, fecha, motivo, solicitante y autorizador.
- Cancelar un item enviado cambia el estado del item en KDS, genera impresiÃ³n de cancelaciÃ³n si hay impresora configurada, evita o revierte inventario segÃºn el momento y recalcula totales.
- Un fallo de impresiÃ³n de cancelaciÃ³n no revierte la cancelaciÃ³n; el trabajo queda visible y reintentable.
- Una venta pagada no se reabre sin flujo futuro explÃ­cito.

### Hotel/cargo

- Una habitaciÃ³n no tiene dos estancias activas.
- Reserva tiene fechas vÃ¡lidas, huÃ©sped y tarifa.
- Anticipo se registra como pago aplicado a reserva.
- Check-in abre estancia y folio.
- Cargo restaurante exige estancia activa.
- Cargo relaciona orden, estancia, habitaciÃ³n, huÃ©sped y folio.
- El cargo no es pago inmediato.
- Check-out requiere folio liquidado; no hay crÃ©dito hotelero en MVP 1.
- Check-out cambia habitaciÃ³n a sucia.

### Hotel real MVP 1

El hotel de MVP 1 debe partir de los tipos reales conocidos y documentarlos como configuracion inicial editable, no como codigo fijo.

Tipos reales y cantidad inicial:

| Tipo de habitacion | Cantidad conocida | Tarifa base conocida | Ocupacion conocida |
|---|---:|---:|---|
| Estandar | 3 | $885.00 | 2 personas maximo |
| Queen | 1 | $990.00 | 2 personas maximo |
| Doble | 5 | $1,100.00 | 3 personas maximo; persona extra +$300 |
| Diamante | 1 | $1,600.00 | 3 personas maximo; persona extra +$300; hasta dos personas extra |
| Habitacion King | 1 | $1,600.00 | 2 personas maximo; persona extra +$300 |
| Habitacion Suite | 1 | $2,100.00 | 4 personas maximo; persona extra +$300; hasta dos personas adicionales |
| Onix | 1 | Pendiente de completar; no bloquea Fase 0 | Pendiente de completar; no bloquea Fase 0 |
| **Total** | **13** |  |  |

Impuestos y horarios conocidos:

- IVA: 16%.
- Impuesto por hospedaje: 2%.
- Check-in / entrada: 2:00 PM.
- Check-out / salida: 12:00 PM.

Estados visuales del calendario/tablero hotelero:

| Color operativo | Significado |
|---|---|
| Verde | Pagado precio normal |
| Verde bajito | Pagado precio descuento |
| Blanco | Hospedaje activo hasta que termina su estancia |
| Amarillo | Pendiente de pago / anticipo / reserva con porcentaje configurable; valor operativo inicial sugerido 50% |
| Morado | Anticipo y no show; conserva anticipo si no cancela 48 horas antes, bajo politica configurable |
| Rojo claro | Salida anticipada; cobra completo por defecto salvo excepcion autorizada con PIN |
| Turquesa | Cortesia |

Los colores deben modelarse como catalogo/configuracion de estados visuales por tenant/sucursal, nunca como valores hardcodeados en codigo o base de datos.

Flujo hotelero minimo de MVP 1:

Reglas hoteleras cerradas para MVP 1:

- Misma caja general por sucursal, terminal, turno y cajero para hotel/restaurante.
- Reportes separados por origen: restaurante, hotel, cargos a habitacion, gastos y otros movimientos.
- Anticipo configurable; valor operativo inicial sugerido 50%, sin hardcodear.
- Cortesia requiere PIN/autorizador y auditoria.
- Salida anticipada cobra completo por defecto, salvo excepcion autorizada con PIN.
- No show conserva anticipo si no cancela 48 horas antes; politica configurable.
- Onix queda como tipo pendiente de completar tarifa, ocupacion y amenidades; no bloquea Fase 0.
- Numeros exactos de habitaciones quedan como datos iniciales/seeding pendiente; no bloquean estructura tecnica.


- Reserva.
- Anticipo.
- Pago completo.
- Pago con descuento.
- Cortesia.
- No show.
- Politica de cancelacion 48 horas.
- Salida anticipada con cobro.
- Check-in.
- Check-out.
- Estado de habitacion.
- Cargo restaurante a habitacion.
- Liquidacion de cuenta.
- Corte/reporte diario.

Reglas minimas adicionales:

- El anticipo debe quedar relacionado con reserva, huesped, usuario, forma de pago y caja cuando aplique.
- El no show con anticipo conserva el pago y aplica la politica de no devolucion si no cancela 48 horas antes.
- La salida anticipada cobra completo por defecto salvo excepcion autorizada con PIN y debe dejar auditoria.
- La cortesia debe quedar como estado/operacion auditable y requiere PIN/autorizador y auditoria.
- El pago con descuento debe conservar motivo, usuario y autorizacion cuando aplique.

Corte/reporte diario tipo Excel:

| Campo minimo | Relacion esperada |
|---|---|
| Fecha | Fecha operativa / turno / sucursal |
| Elaboro | Usuario que elaboro |
| Efectivo en caja | Caja / cash shift |
| Concepto | Cargo, pago, gasto o movimiento |
| Forma de pago | Metodo de pago |
| Precio | Tarifa/cargo aplicado |
| Cobro tarjeta | Payment / transaccion manual tarjeta |
| Numero de comanda | Orden/comanda si proviene de restaurante |
| Gastos | Movimientos/gastos registrados |
| Importe | Importe de linea |
| Total efectivo | Pagos efectivo del corte |
| Gasto total | Suma de gastos |
| Total | Total neto del corte |
| Venta total | Venta total del dia/corte |

El corte hotelero debe relacionarse con la misma caja general por sucursal, terminal, turno y cajero. Los reportes deben separar origen: restaurante, hotel, gastos, cargos a habitacion y otros movimientos. Tambien debe relacionarse con usuario que elaboro, habitacion, huesped, reserva/estancia, pagos efectivo/tarjeta y gastos.
### KDS/hardware

- Routing mÃ­nimo por producto o categorÃ­a.
- Estados: pendiente, en preparaciÃ³n, listo, cancelado.
- KDS no elimina items al cambiar estado.
- Ticket/comanda lÃ³gica existe aunque impresiÃ³n falle.
- Fallo de impresiÃ³n no revierte venta.
- Reintento no duplica trabajo.

### Inventario

- Inventario se controla por producto/variante marcada como inventariable.
- Entradas, salidas y ajustes son append-only.
- Venta cerrada genera una sola salida para variantes inventariables.
- Productos preparados se descuentan por unidad vendible, no por receta.
- Ajuste exige motivo y autorizaciÃ³n.

### Fiscal

- Perfil fiscal y serie son por tenant/sucursal.
- Documento interno relaciona venta/pago/folio.
- Estado fiscal de MVP 1 es interno/preparado, nunca timbrado.

## 12. Modelo de datos mÃ­nimo para MVP 1

El documento 11 sigue siendo el modelo general. Esta tabla define quÃ© subconjunto necesita MVP 1.

| Entidad de datos | Obligatoria MVP 1 | Preparada sin pantalla completa | Futuro | Observaciones |
|---|---:|---:|---:|---|
| Tenant, modules, settings | SÃ­ | No | ComercializaciÃ³n | Una empresa activa |
| Branch, settings | SÃ­ | No | Varias productivas | Una sucursal activa |
| Terminal, settings | SÃ­ | No | Flota | Una principal |
| User, TenantUser, Session | SÃ­ | No | SSO | Identidad |
| Role, Permission, Assignments | SÃ­ | No | Matriz avanzada | Base configurable |
| UserPin, AuthorizationGrant | SÃ­ | No | BiomÃ©trico | PIN seguro |
| Area, PhysicalResource | SÃ­ | No | JerarquÃ­as avanzadas | Mesa/habitaciÃ³n |
| Device, HardwareAgent | SÃ­ | No | MÃ¡s adaptadores | Registro lÃ³gico |
| ProductCategory, Product, Variant | SÃ­ | No | CatÃ¡logo avanzado | Venta/inventario |
| ModifierGroup, Modifier | SÃ­ | No | Reglas avanzadas | BÃ¡sicos |
| Customer | SÃ­ | No | CRM | Cliente bÃ¡sico |
| RoomType, Room | SÃ­ | No | Features avanzadas | PMS |
| RoomRate, HotelStatus | SÃ­ | No | Tarifas dinamicas / estados avanzados | Tarifas base, ocupacion, impuestos y estados visuales configurables |
| Guest | SÃ­ | No | Expediente avanzado | Datos mÃ­nimos |
| SalesChannel | SÃ­ | No | Delivery externo | Mesa/rÃ¡pida/habitaciÃ³n |
| Order, OrderItem, Modifier snapshot | SÃ­ | No | Funciones avanzadas | Carrito persistente |
| OrderStatusHistory, Cancellation | SÃ­ | No | Reaperturas | AuditorÃ­a |
| OrderDiscount | SÃ­ | No | Reglas avanzadas | Global bÃ¡sico y colaborador/asociado por item |
| Tip | SÃ­ | No | Reparto avanzado | Propina simple por monto/porcentaje |
| SalesFolioSeries/Folio | SÃ­ | No | MÃ¡s series | Por sucursal |
| PaymentMethod, Payment | SÃ­ | No | Banco automÃ¡tico | Efectivo/tarjeta/mixto |
| OrderSettlement, OrderSettlementItem | SÃ­ | No | RecomposiciÃ³n/persona avanzada | Agrupa cada liquidaciÃ³n completa o parcial y sus items |
| OrderSettlementPayment | SÃ­ | No | Reglas avanzadas por persona | Relaciona liquidaciÃ³n con uno o varios pagos |
| OrderItemPaymentAllocation | SÃ­ | No | Reasignaciones avanzadas | Cantidad/importe pagado por item sin doble aplicaciÃ³n |
| PartialPaymentTicket | SÃ­ | No | MVP 2: mÃºltiples tickets fiscales internos; MVP 3: PAC | Ticket parcial interno relacionado con saldo restante |
| BankTransaction | SÃ­ manual | SÃ­ | AutomÃ¡tica | Sin datos sensibles |
| CashShift, CashMovement | SÃ­ | No | Handoff | Caja base |
| CashCount, CashDifference | SÃ­ | No | Cortes parciales | Cierre |
| RestaurantTable, TableSession | SÃ­ | No | UniÃ³n/divisiÃ³n | Mesa persistente |
| Precheck | SÃ­ | No | Versiones avanzadas | Snapshot |
| PreparationCenter | SÃ­ | No | Routing avanzado | BÃ¡sico |
| KdsStation | SÃ­ | No | Multi-estaciÃ³n | Una o pocas |
| PreparationTicket/Item/History | SÃ­ | No | Expo | Estados mÃ­nimos |
| ExpoStation/Batch | No | SÃ­ | MVP 2 | Sin pantalla |
| Reservation, ReservationRoom/Guest | SÃ­ | No | Online | BÃ¡sico |
| Stay, StayGuest | SÃ­ | No | Cambios avanzados | Estancia |
| HospitalityFolio/Series | SÃ­ | No | MÃºltiples folios | Cuenta |
| HotelDailyReport | SÃ­ | No | Exportaciones avanzadas | Corte diario tipo Excel relacionado con caja, usuario, habitacion, huesped, estancia, pagos y gastos |
| RoomCharge/Lines/History | SÃ­ | No | Ajustes avanzados | RelaciÃ³n completa |
| RoomStatusHistory | SÃ­ | No | Housekeeping | Estado mÃ­nimo |
| HousekeepingTask | No | SÃ­ | MVP 2 | Solo modelo aprobado |
| MaintenanceTicket | No | SÃ­ | MVP 2 | Solo modelo aprobado |
| Warehouse, InventoryItem | SÃ­ | No | MÃºltiples almacenes | Uno bÃ¡sico |
| StockBalance, StockMovement | SÃ­ | No | Reservas/costeo | Libro bÃ¡sico |
| StockAdjustment/Lines | SÃ­ | No | Conteos avanzados | Ajuste |
| FiscalProfile, FiscalSeries | SÃ­ | No | PAC | Captura bÃ¡sica |
| FiscalDocument/Relations | SÃ­ | SÃ­ | UI ampliada/PAC | Documento interno |
| PrintTemplate, PrinterAssignment | SÃ­ | No | Editor avanzado | Configurable |
| HardwareJob/Attempt/PrintJob | SÃ­ | No | MÃ¡s comandos | Cola |
| DrawerCommand | SÃ­ lÃ³gico | SÃ­ | ValidaciÃ³n fÃ­sica | Separado |
| AccessCredential/RoomKey | No | SÃ­ | MVP 2/3 | Sin pantalla |
| BiometricProfile | No | SÃ­ conceptual | MVP 3 | No plantilla |
| AuditEntry, SecurityEvent | SÃ­ | No | AnalÃ­tica | Append-only |
| OutboxMessage, IdempotencyKey | SÃ­ | No | Escala | Consistencia |

## 13. Pantallas mÃ­nimas para MVP 1

| Pantalla | MÃ³dulo | Prioridad | Usuario principal | Criterio de aceptaciÃ³n |
|---|---|---|---|---|
| Login | Seguridad | P0 | Todos | Autentica y bloquea usuario inactivo |
| Selector/contexto operativo | NÃºcleo | P0 | Todos | Muestra empresa, sucursal y terminal autorizadas |
| Panel mÃ­nimo | Inicio | P2 | Gerente | Estado de caja, habitaciones y dispositivos |
| Empresa/branding | ConfiguraciÃ³n | P1 | Admin | Edita datos bÃ¡sicos |
| Sucursal | ConfiguraciÃ³n | P1 | Admin | Configura zona, moneda y modo de turno |
| Terminal | ConfiguraciÃ³n | P1 | Admin | Asigna sucursal y dispositivos |
| Ãreas/recursos | ConfiguraciÃ³n | P1 | Admin | Registra mesas y habitaciones en Ã¡reas |
| Usuarios | Seguridad | P1 | Admin | Alta, bloqueo y membresÃ­a |
| Roles/permisos base | Seguridad | P1 | Admin | Asigna permisos MVP 1 |
| Productos/categorÃ­as | CatÃ¡logo | P1 | Admin/Gerente | CRUD y activaciÃ³n |
| Variantes/modificadores | CatÃ¡logo | P1 | Admin/Gerente | ConfiguraciÃ³n bÃ¡sica |
| Clientes | CatÃ¡logo | P2 | Cajero/RecepciÃ³n | Alta/consulta bÃ¡sica |
| Dispositivos/agente | Hardware | P1 | Admin tÃ©cnico | Pairing, estado y revocaciÃ³n |
| Apertura de caja | Caja | P0 | Cajero | Abre turno ligado a terminal/cajero |
| Caja actual/movimientos | Caja | P0 | Cajero | Registra movimientos bÃ¡sicos |
| Cierre/diferencia | Caja | P0 | Cajero/Gerente | Declara, diferencia y cierra |
| Piso/mesas | Restaurante | P1 | Mesero/Cajero | Estado libre/ocupada consistente |
| POS touch | Restaurante | P0 | Cajero/Mesero | Mesa y venta rÃ¡pida completas |
| Acciones por item | Restaurante | P0 | Cajero/Mesero | Quitar borrador, cancelar enviado y aplicar colaborador/descuento con motivo/PIN |
| Precuenta | Restaurante | P1 | Mesero/Cajero | Genera sin cerrar |
| Descuento/propina simple | Restaurante/Pagos | P0 | Cajero/Mesero/Gerente | Global o por item autorizado; propina visible y conciliable |
| Dividir cuenta | Pagos | P0 | Cajero/Mesero | Selecciona items pendientes, cobra parcial y muestra pagados/pendientes |
| Cobro | Pagos | P0 | Cajero | Efectivo, manual tarjeta o mixto para liquidaciÃ³n completa o parcial; bloquea doble cobro |
| Ticket parcial/final | Pagos/ImpresiÃ³n | P0 | Cajero | Relaciona items, pagos y saldo; imprime mediante cola/agente |
| KDS bÃ¡sico | PreparaciÃ³n | P0 | Cocina | Actualiza cuatro estados |
| Tipos/habitaciones | Hotel | P1 | RecepciÃ³n/Admin | Configura y consulta estado |
| HuÃ©spedes | Hotel | P1 | RecepciÃ³n | Alta y selecciÃ³n |
| Reservas | Hotel | P0 | RecepciÃ³n | Crea, edita y cancela bÃ¡sica |
| Calendario bÃ¡sico | Hotel | P1 | RecepciÃ³n | Muestra reserva/ocupaciÃ³n |
| Check-in | Hotel | P0 | RecepciÃ³n | Abre estancia/folio |
| Folio/cargos | Hotel | P0 | RecepciÃ³n/Cajero | Consulta y liquida cargos |
| Check-out | Hotel | P0 | RecepciÃ³n | Cierra estancia con saldo cero |
| Inventario existencias | Inventario | P1 | Gerente/Inventario | Consulta saldo |
| Movimiento/ajuste | Inventario | P1 | Inventario/Gerente | Entrada, salida y ajuste auditados |
| Datos fiscales | Fiscal | P2 | Cajero/RecepciÃ³n | Captura perfil vÃ¡lido |
| Series/documento interno | Fiscal | P2 | Admin/Cajero | Relaciona sin timbrar |
| Trabajos de impresiÃ³n | Hardware | P1 | Soporte/Gerente | Muestra pendiente, Ã©xito, fallo y reintento |
| AuditorÃ­a bÃ¡sica | AuditorÃ­a | P2 | Gerente/Auditor | Filtra eventos crÃ­ticos |
| Reportes mÃ­nimos | Reportes | P1 | Gerente/Auditor | Ventas, caja, ocupaciÃ³n, inventario |

No se exige pantalla completa para llaves, biomÃ©trico, Expo, housekeeping ni mantenimiento.

## 14. APIs mÃ­nimas para MVP 1


No se fijan URLs en este documento. Se fijan capacidades contractuales:

| Ãrea API | Operaciones mÃ­nimas | Contexto/seguridad | Resultado esperado |
|---|---|---|---|
| Auth | Login, logout, sesiÃ³n actual | Usuario/sesiÃ³n | Identidad y permisos |
| Context | Tenant, branch, terminal activos | MembresÃ­a | Contexto validado |
| Configuration | Empresa, sucursal, terminal, Ã¡reas | Admin | ConfiguraciÃ³n scoped |
| Identity | Usuarios, roles, permisos, PIN | Admin/Policy | Acceso configurable |
| Catalog | Productos, categorÃ­as, variantes, modificadores, clientes | Tenant/Branch | CatÃ¡logo activo |
| Cash | Abrir, consultar, mover, cerrar | Terminal/User/PIN | Turno consistente |
| Orders | Crear, agregar, quitar borrador, cancelar enviado, aplicar descuentos, precuenta, cerrar | Branch/Terminal/User/PIN | Orden persistente y totales correctos |
| Payments | Efectivo, tarjeta manual, mixto, propina simple, crear/consultar liquidaciÃ³n parcial por items y liquidar remanente | CashShift/User/Idempotency | Items pagados/pendientes, saldo y propina consistentes sin doble cobro |
| Tables | Abrir/cerrar sesiÃ³n de mesa | Branch/User | Estado persistente |
| Preparation | Crear ticket y cambiar estado | Center/User | Historial KDS |
| Hospitality | Rooms, guests, reservations, check-in/out | Branch/User | PMS bÃ¡sico |
| Folio/charges | Crear cargo, consultar, liquidar | Stay/Permission/Idempotency | Cargo Ãºnico |
| Inventory | Saldos, entradas, salidas, ajustes | Warehouse/User/PIN | Libro consistente |
| Fiscal | Perfil, serie, documento interno | Tenant/Branch/User | Preparado no timbrado |
| Devices | Pairing, heartbeat, estado | Agent credential | Dispositivo validado |
| Hardware jobs | Claim, resultado, reintento | Agent/Lease | EjecuciÃ³n idempotente |
| Reports | Ventas, caja, ocupaciÃ³n, inventario | Permission/Filters | Totales conciliables |
| Audit | Consulta bÃ¡sica | Auditor/Admin | Trazabilidad |

Web/Inertia y API deben invocar los mismos casos de uso; no se duplican reglas.

## 15. Hardware mÃ­nimo para MVP 1

DecisiÃ³n de preparaciÃ³n: KDS bÃ¡sico es obligatorio. La impresora de cocina es opcional en MVP 1 si KDS cumple el flujo operativo; puede activarse cuando exista hardware validado.

| Hardware | MVP 1 | Preparado para futuro | Requiere proveedor | Observaciones |
|---|---|---|---|---|
| Terminal POS | Una principal | Varias | No | Contexto obligatorio |
| Equipo agente local | SÃ­ | TopologÃ­a ampliada | Sistema operativo por confirmar | Ejecuta impresiÃ³n |
| Impresora POS | SÃ­ fÃ­sica | MÃ¡s modelos | Hardware final | Bloquea UAT de ticket |
| Pantalla KDS | SÃ­ | Varias/Expo | Hardware genÃ©rico | Navegador/PWA |
| Impresora cocina | Opcional | SÃ­ | Hardware final | KDS satisface mÃ­nimo |
| CajÃ³n | LÃ³gico; fÃ­sico si disponible | SÃ­ | Interfaz/modelo | Comando separado |
| Terminal bancaria | Externa/manual | AutomÃ¡tica | Banco/proveedor | Captura referencia |
| Encoder | No | Registro lÃ³gico | Proveedor | Sin programaciÃ³n |
| Cerradura | No | Registro lÃ³gico | Proveedor | Sin integraciÃ³n |
| Tarjeta RFID/NFC/MIFARE | No | Modelo preparado | Proveedor | Tipo pendiente |
| BiomÃ©trico | No | Punto de extensiÃ³n | Proveedor/legal | No guardar plantilla |
| Tablet/celular | Responsive | PWA ampliada | No | No APK |

## 16. Reportes mÃ­nimos para MVP 1

| Reporte | Contenido mÃ­nimo | Filtros | Debe cuadrar con |
|---|---|---|---|
| Ventas | Ã“rdenes, subtotal, descuentos, propina, total, canal y estado | Fecha, sucursal, terminal | Orders/Discounts/Tips/Payments |
| Caja | Apertura, movimientos, esperado, declarado, diferencia | Turno, cajero, terminal | CashShift/CashMovements |
| Pagos | MÃ©todo, monto, propina, estado, referencia, liquidaciÃ³n parcial/final y saldo | Fecha, mÃ©todo, turno | Payments/Tips/Settlements/Allocations |
| OcupaciÃ³n | Reservas, estancias y estado de habitaciÃ³n | Fecha, habitaciÃ³n | Reservations/Stays |
| Folio hotelero | Cargos, pagos y saldo | Estancia, huÃ©sped | Folio/Charges/Payments |
| Corte diario hotelero | Fecha, elaboro, efectivo, conceptos, formas de pago, precios, cobro tarjeta, comanda, gastos, importes y totales | Fecha, usuario, habitacion, huesped, estancia | Caja/Payments/Expenses/Stays |
| Inventario | Saldo y movimientos | AlmacÃ©n, variante, fecha | StockMovements |
| PreparaciÃ³n | Tickets y estados | Centro, orden, fecha | PreparationItems |
| Hardware | Jobs, intentos y errores | Dispositivo, estado, fecha | HardwareJobs |
| AuditorÃ­a | Actor, acciÃ³n, sujeto, fecha y motivo | Usuario, dominio, fecha | AuditEntries |

No incluye exportaciones complejas, BI ni proyecciones predictivas.

## 17. Seguridad mÃ­nima para MVP 1

Roles base sugeridos:

- Admin.
- Gerente.
- Cajero.
- Mesero.
- RecepciÃ³n.
- Cocina/KDS.
- Inventario.
- Auditor/Soporte.

Permisos mÃ­nimos:

- Configurar empresa/sucursal/terminal.
- Administrar usuarios/roles.
- Abrir/cerrar caja.
- Registrar movimiento.
- Autorizar diferencia.
- Operar POS.
- Aplicar descuento global bÃ¡sico.
- Aplicar descuento colaborador/asociado por item.
- Registrar o corregir propina simple antes del cierre permitido.
- Cancelar item/orden.
- Cobrar.
- Dividir cuenta y cobrar items pendientes.
- Operar KDS.
- Crear reserva/check-in/check-out.
- Cargar a habitaciÃ³n.
- Ajustar inventario.
- Configurar dispositivos.
- Consultar auditorÃ­a/reportes.

PIN mÃ­nimo:

- Descuento global bÃ¡sico.
- Descuento colaborador/asociado por item.
- CancelaciÃ³n de item/orden.
- Diferencia y ajuste de caja.
- Cierre/reapertura si la polÃ­tica lo permite.
- Apertura manual de cajÃ³n.
- Ajuste de inventario.
- AnulaciÃ³n de cargo a habitaciÃ³n.

Reglas:

- PIN se guarda hasheado.
- PIN no reemplaza identidad ni permiso.
- Intentos y bloqueos se registran.
- La autorizaciÃ³n identifica solicitante y autorizador.
- Secretos de banco, PIN y biometrÃ­a no aparecen en logs.

## 18. AuditorÃ­a mÃ­nima para MVP 1

Eventos obligatorios:

- Login, logout, bloqueo y revocaciÃ³n.
- Alta/cambio de usuario, rol y permiso.
- Cambio de tenant/sucursal/terminal activa.
- Apertura, movimiento, diferencia y cierre de caja.
- CreaciÃ³n, modificaciÃ³n y cancelaciÃ³n de orden/item.
- RemociÃ³n de item en borrador cuando la polÃ­tica exija trazabilidad.
- Descuento global y descuento colaborador/asociado por item.
- Alta/cambio de propina simple.
- Precuenta y ticket/reimpresiÃ³n.
- Pago, tarjeta manual y pago mixto.
- CreaciÃ³n, modificaciÃ³n permitida, cobro y cierre de cada liquidaciÃ³n parcial.
- AsignaciÃ³n de items pagados/pendientes, emisiÃ³n/reimpresiÃ³n de ticket parcial e intento bloqueado de doble cobro.
- Cambio de estado KDS.
- Reserva, anticipo, check-in y check-out.
- Cargo, anulaciÃ³n y liquidaciÃ³n de folio.
- Entrada, salida y ajuste de inventario.
- Cambio de datos fiscales/serie/documento interno.
- Pairing, revocaciÃ³n y error de dispositivo/agente.
- Print job, reintento y resultado.
- VerificaciÃ³n PIN y autorizaciÃ³n crÃ­tica.

Campos mÃ­nimos:

- Tenant, sucursal y terminal cuando apliquen.
- Actor y autorizador.
- AcciÃ³n y sujeto.
- Fecha/hora.
- Estado previo/nuevo o snapshot mÃ­nimo.
- Motivo.
- Correlation ID.
- Resultado/error sanitizado.

## 19. Criterios de aceptaciÃ³n

| Criterio de aceptaciÃ³n | CÃ³mo se valida | Bloquea salida de MVP 1 | Responsable |
|---|---|---:|---|
| Alcance aprobado | Firma/aceptaciÃ³n del documento 14 | SÃ­ | Producto/Cliente |
| Arquitectura modular | RevisiÃ³n de dependencias y pruebas de arquitectura | SÃ­ | Arquitectura |
| MySQL portable a PostgreSQL | Pruebas de FK, decimal, timestamps, estados, concurrencia y ausencia de funciones exclusivas | SÃ­ | Backend/Datos |
| Aislamiento tenant/branch | Pruebas de acceso cruzado | SÃ­ | Seguridad/QA |
| Terminal/caja explÃ­citas | Cobros no operan sin contexto vÃ¡lido | SÃ­ | Caja/QA |
| Caja concilia | Apertura + pagos + movimientos = cierre esperado | SÃ­ | OperaciÃ³n/Contabilidad |
| Tarjeta manual | Registra referencia/autorizaciÃ³n sin datos sensibles | SÃ­ | Caja |
| Pago mixto | MÃ©todos suman exactamente saldo | SÃ­ | Caja/QA |
| Split payment bÃ¡sico | Selecciona items pendientes, cobra parcial y conserva items pagados/pendientes sin doble aplicaciÃ³n | SÃ­ | Restaurante/Caja/QA |
| MÃ©todos en cobro parcial | Efectivo, tarjeta manual y mixto liquidan exactamente el importe parcial | SÃ­ | Caja/QA |
| ProtecciÃ³n de cobro completo | Con parciales activos o aprobados, el cobro completo directo se bloquea y solo se liquida el remanente | SÃ­ | Caja/QA |
| Ticket parcial | Relaciona orden, items, pagos, descuentos, propina y saldo restante; cola/agente evita duplicado | SÃ­ | Caja/Hardware/QA |
| Totales con split | Descuentos y propina simple conviven con parciales y la suma de liquidaciones coincide con la orden | SÃ­ | Restaurante/Contabilidad/QA |
| Descuento global bÃ¡sico | Monto/porcentaje, motivo, PIN, auditorÃ­a, ticket, caja y reporte coinciden | SÃ­ | Restaurante/Caja/QA |
| Descuento colaborador/asociado | Solo afecta item elegido y conserva motivo, autorizador y totales | SÃ­ | Restaurante/Gerencia/QA |
| Propina simple | Monto/porcentaje coincide en orden, pago, caja, ticket y reporte | SÃ­ | Caja/QA |
| Quitar item en borrador | No crea cancelaciÃ³n KDS, impresiÃ³n ni movimiento de inventario | SÃ­ | Restaurante/Cocina/QA |
| Cancelar item enviado | Actualiza KDS, impresiÃ³n, inventario y totales con auditorÃ­a e idempotencia | SÃ­ | Restaurante/Cocina/Inventario |
| Orden persistente | Se recupera tras recarga | SÃ­ | Restaurante/QA |
| CancelaciÃ³n auditada | Motivo, PIN y actores visibles | SÃ­ | Gerencia |
| KDS bÃ¡sico | Items pasan por cuatro estados sin borrarse | SÃ­ | Cocina |
| Ticket POS | Cola/agente imprime o reporta fallo/reintento | SÃ­ | Hardware/QA |
| Reserva a check-out | Estancia y folio cierran con saldo cero | SÃ­ | RecepciÃ³n |
| Cargo a habitaciÃ³n | Una orden genera un solo cargo completo | SÃ­ | Restaurante/Hotel |
| Estado de habitaciÃ³n | Check-in ocupa y check-out ensucia | SÃ­ | RecepciÃ³n |
| Inventario bÃ¡sico | Entradas/salidas/ajustes concilian saldo | SÃ­ | Inventario |
| Salida por venta | Variante inventariable descuenta una vez | SÃ­ | Inventario/POS |
| Fiscal preparado | Documento interno relaciona venta/pago/folio sin PAC | SÃ­ | Contabilidad |
| PIN seguro | Hash, bloqueo y auditorÃ­a verificados | SÃ­ | Seguridad |
| AuditorÃ­a crÃ­tica | Se reconstruyen ambos recorridos | SÃ­ | Auditor/QA |
| Reportes mÃ­nimos | Cuadran con tablas fuente | SÃ­ | Gerencia/Contabilidad |
| PWA base | Instalable, responsive y muestra conectividad | SÃ­ | UX/QA |
| Sin alcance prohibido | No hay PAC/banco/biomÃ©trico/encoder ficticios | SÃ­ | Producto/Arquitectura |
| Backup/restore | RestauraciÃ³n probada en ambiente objetivo | SÃ­ para salida | Infraestructura |

## 20. Criterios de salida

MVP 1 puede salir a piloto cuando:

- Todos los criterios bloqueantes de la secciÃ³n 19 estÃ¡n aprobados.
- Los dos recorridos transaccionales completos pasan UAT.
- No existen defectos crÃ­ticos de saldo, aislamiento, permisos o pÃ©rdida de datos.
- El hardware elegido para ticket POS estÃ¡ validado.
- KDS bÃ¡sico estÃ¡ operativo.
- Las exclusiones estÃ¡n aceptadas por operaciÃ³n.
- Roles/PIN mÃ­nimos estÃ¡n aprobados.
- Los reportes cuadran con caja, pagos, folio e inventario.
- Descuentos bÃ¡sicos y propina simple cuadran con ticket, caja y reportes.
- Split bÃ¡sico pasa escenarios de selecciÃ³n de items, cobros parciales con los tres mÃ©todos mÃ­nimos, ticket parcial, bloqueo de doble cobro y liquidaciÃ³n final.
- Las cancelaciones por item pasan escenarios antes y despuÃ©s de envÃ­o a preparaciÃ³n.
- Existe plan de respaldo, restauraciÃ³n y rollback.
- Existe procedimiento de contingencia para impresora/agente offline.
- Datos iniciales del piloto estÃ¡n cargados y conciliados.
- El sistema anterior permanece disponible solo como referencia/consulta segÃºn se defina.

MVP 1 no necesita PAC, banco automÃ¡tico, cerraduras, encoder, biomÃ©trico ni APK para salir.

## 21. Riesgos del MVP 1

| Riesgo | Impacto | MitigaciÃ³n |
|---|---|---|
| Inventario reincorporado | Aumenta alcance y transacciones | Limitar a variante directa y cuatro operaciones |
| Split bÃ¡sico mal conciliado | Doble cobro, items pagados dos veces o saldo incorrecto | Liquidaciones explÃ­citas, asignaciones por item, idempotencia y pruebas de concurrencia |
| Descuentos bÃ¡sicos mal gobernados | Fuga de ingresos o totales fiscales incorrectos | PIN, motivo, lÃ­mites, auditorÃ­a y pruebas |
| Propina simple mal conciliada | Diferencias de caja y ticket | Una regla de cÃ¡lculo y relaciÃ³n orden/pago |
| CancelaciÃ³n de item incompleta | KDS, stock y total quedan desalineados | MÃ¡quina de estados y efectos idempotentes |
| KDS sin impresora cocina | Contingencia limitada | KDS como fuente; impresora opcional |
| Hardware tardÃ­o | Bloquea UAT | Seleccionar impresora/agente temprano |
| Caja 24/7 ambigua | Rehacer turnos | Definir modo del piloto antes de mÃ³dulo Caja |
| Fiscal â€œpreparadoâ€ mal comunicado | Usuario cree que factura | Etiquetas claras sin timbrado |
| Datos de huÃ©spedes/fiscales | Privacidad | MÃ­nimo privilegio y datos mÃ­nimos |
| Cargo duplicado | Saldo hotelero incorrecto | Idempotencia y constraint |
| Salida inventario duplicada | Stock incorrecto | Evento idempotente |
| Roles insuficientes | OperaciÃ³n bloqueada/insegura | Matriz mÃ­nima antes de UAT |
| Agente local subestimado | ImpresiÃ³n inestable | Contrato, logs, reintentos y soporte |
| Scope creep | MVP vuelve al tamaÃ±o del documento 12 | Control de cambios |

## 22. QuÃ© queda prohibido agregar al MVP 1 sin aprobaciÃ³n

- Cualquier funcionalidad de las secciones 9 y 10.
- DivisiÃ³n por persona avanzada, recomposiciÃ³n de cuentas, mÃºltiples tickets fiscales internos sin PAC, reglas complejas por persona y reaperturas avanzadas.
- Reparto avanzado de propinas.
- Promociones complejas, cortesÃ­as y descuentos combinables/automÃ¡ticos.
- Reglas comerciales avanzadas fuera de los dos descuentos bÃ¡sicos definidos.
- Expo.
- Housekeeping/mantenimiento completo.
- Integraciones PAC/banco/acceso.
- MÃ¡s sucursales/tenants productivos.
- APK.
- Offline transaccional.
- Reservas pÃºblicas.
- Delivery automÃ¡tico.
- Reportes/exportaciones fuera del mÃ­nimo.
- Inventario avanzado.
- Campos o tablas de proveedor no confirmado.
- Nuevos roles/acciones sensibles sin actualizar la matriz.
- Cambios que alteren entidades o relaciones del documento 11 sin revisiÃ³n.
- Copia de controladores, vistas, JS, SQL o impresiÃ³n del sistema anterior.

Toda solicitud debe documentar:

- Motivo.
- Valor operativo.
- Dependencias.
- Riesgo.
- Impacto en datos, seguridad, QA y plazo.
- Criterio de aceptaciÃ³n.
- DecisiÃ³n: MVP 1, MVP 2, MVP 3 o rechazado.

## 23. Pendientes hoteleros por confirmar

Puntos hoteleros cerrados para aprobacion documental y pendientes no bloqueantes:

- Tarifa de Onix: pendiente de completar; no bloquea Fase 0.
- Ocupacion maxima de Onix: pendiente de completar; no bloquea Fase 0.
- Amenidades de Onix: pendiente de completar; no bloquea Fase 0.
- Numeros exactos de habitaciones: datos iniciales/seeding pendiente; no bloquea estructura tecnica.
- Anticipo de reserva: configurable; valor operativo inicial sugerido 50%, sin hardcodear.
- Cortesia: requiere PIN/autorizador y auditoria.
- Salida anticipada: cobra completo por defecto, salvo excepcion autorizada con PIN.
- Corte hotel/restaurante: misma caja general por terminal/turno/cajero; reportes separados por origen.

Estos puntos no autorizan crear Laravel; cierran reglas operativas de MVP 1 para pasar a Fase 0 tecnica.
## 24. RecomendaciÃ³n final

MVP 1 queda correctamente acotado como piloto integrado, con una salvedad: sigue siendo un proyecto de complejidad alta porque contiene dos dominios operativos, caja, preparaciÃ³n, hardware e inventario.

La recomendaciÃ³n es:

1. Aprobar formalmente este documento.
2. Resolver los bloqueos indicados en la conclusiÃ³n.
3. Congelar backlog MVP 1.
4. Construir por cortes verticales, no por todas las tablas primero ni todas las pantallas primero.
5. Validar caja/POS antes de ampliar PMS.
6. Validar PMS antes de cargo a habitaciÃ³n.
7. Integrar agente/KDS desde temprano, no al final.
8. Ejecutar UAT incremental.
9. Mantener MVP 2 como backlog separado.

## 25. Conclusiones

**El alcance definido en este documento queda aprobado documentalmente como base contractual de MVP 1 mediante el documento 17.**

**Todavia no queda autorizado crear el Laravel nuevo; solo queda permitido preparar Fase 0 tecnica.**

Bloqueos reales para la creaciÃ³n material:

1. Aprobacion documental registrada en el documento 17.
2. Validacion en Fase 0 del stack local: PHP, Composer, Node, NPM, MySQL, Laravel, Inertia y Vue, sin fijar versiones sin revisar ambiente.
3. AutorizaciÃ³n tÃ©cnica posterior y separada para crear el proyecto.

Condiciones que no bloquean el esqueleto, pero deben cerrarse antes del mÃ³dulo, UAT o piloto correspondiente:

- Matriz mÃ­nima de roles, permisos y acciones PIN.
- AceptaciÃ³n operativa del split payment bÃ¡sico en MVP 1 y de que los casos avanzados de divisiÃ³n, propina y descuentos permanecen fuera.
- DefiniciÃ³n del modo de turno de la sucursal piloto: normal o extendido, sin asumir reglas.
- SelecciÃ³n de impresora POS y definiciÃ³n de sistema operativo/topologÃ­a inicial del agente para UAT.
- Alcance de datos iniciales a cargar y responsables de UAT.

No bloquean el arranque tÃ©cnico:

- Proveedor PAC.
- Proveedor de terminal bancaria.
- Cerraduras.
- Encoder.
- Tipo de tarjeta.
- BiomÃ©trico.
- APK.
- Agregadores delivery.

DA POS seguira siendo unicamente referencia funcional. Atlas Core no copiara caja global, configuracion global, tenant hardcodeado, sesion del navegador como estado operativo, controladores grandes, JavaScript monolitico, SQL legado o especifico del motor ni impresion directa desde Laravel.



