# 05. Requerimientos Plataforma Hotel + POS

## 1. Objetivo del documento

Definir los requerimientos funcionales iniciales de la nueva plataforma hotel + restaurante + POS, usando como base el inventario, reglas actuales, diagnostico arquitectonico y arquitectura objetivo ya documentados.

Nota de alcance: Este documento describe el alcance general objetivo del sistema. El corte operativo aprobado para desarrollo debe tomarse de los documentos 14 y 16, una vez aprobados por el usuario.

Este documento no define implementacion tecnica, codigo, migraciones ni proveedor especifico. Su funcion es establecer el alcance funcional que debera validarse antes de programar.

## 2. Alcance general

La plataforma debe cubrir operacion integrada para restaurante, hotel, caja, pagos, facturacion, dispositivos, control de acceso y administracion multi-negocio.

| Area | Alcance esperado | Estado |
|---|---|---|
| Restaurante / POS | POS touch, venta en mesa, venta rapida, mesas, cocina, tickets y pagos | Requerido |
| Hotel / PMS | Habitaciones, reservas, huespedes, check-in, check-out, limpieza y mantenimiento | Requerido |
| Caja y pagos | Caja por sucursal/terminal/turno, cobros, movimientos, cierre y conciliacion | Requerido |
| Terminales bancarias | Registro, cobro, confirmacion, cancelacion, reembolso y conciliacion | Requerido; proveedor No verificado |
| Facturacion CFDI | Clientes fiscales, series, folios, timbrado, cancelacion y reenvio | Requerido; PAC No verificado |
| Tarjetas / llaves | Emision, vigencia, reposicion, bloqueo y auditoria | Requerido; hardware No verificado |
| Control de acceso | Tarjeta, PIN, biometrico, permisos y registros de acceso | Requerido; dispositivos No verificado |
| Dispositivos | POS Windows, tablets, celulares, KDS, impresoras, cajon, terminales, cerraduras | Requerido |
| Multi-negocio | Restaurante, hotel, restaurante + hotel, buffet, tienda y modulos activables | Requerido |
| UI/UX | Admin con sidebar/header, POS touch, KDS tablet, calendario hotel y PWA | Requerido |

## 3. Arquitectura funcional esperada

La plataforma debe seguir la arquitectura objetivo ya definida: modular por dominios, API-first, PWA touch y agente local para dispositivos.

| Componente funcional | Responsabilidad |
|---|---|
| Panel administrativo | Configuracion, catalogos, usuarios, reportes, dispositivos y facturacion |
| POS touch | Venta en mesa, venta rapida, carrito, modificadores, descuentos, pagos y tickets |
| PMS hotel | Habitaciones, reservas, huespedes, estancia, cargos y calendario de ocupacion |
| Caja | Apertura, movimientos, cobros, cortes, cierre, diferencias y conciliacion |
| Pagos | Efectivo, tarjeta, pagos mixtos, transferencias, terminal bancaria y reembolsos |
| CFDI | Datos fiscales, facturas, timbrado, cancelacion y reenvio |
| Dispositivos | Impresion, cajon, terminal bancaria, encoder, biometrico, cerraduras y KDS |
| Agente local | Servicio local para impresion y dispositivos fisicos |
| Auditoria | Registro de acciones criticas, errores, accesos y cambios operativos |

Reglas estructurales:

- Toda operacion critica debe estar asociada a tenant, sucursal, terminal y usuario cuando aplique.
- El estado de caja, orden, habitacion, pago, factura, tarjeta e impresion debe vivir en backend/API, no solo en la interfaz.
- La impresion y dispositivos deben manejarse por cola, estados, reintentos y auditoria.
- Hotel y restaurante deben compartir ventas, pagos, caja y facturacion, pero mantener pantallas y reglas propias.
- Todo lo dependiente de proveedor real debe quedar marcado como `No verificado` hasta confirmar integracion.

## 4. Modulos funcionales

| Modulo | Obligatorio | Descripcion |
|---|---|---|
| Identidad y seguridad | Si | Usuarios, roles, permisos, sesiones y auditoria |
| Tenant / negocio | Si | Empresas, modulos activables y reglas por tenant |
| Sucursales | Si | Operacion por ubicacion fisica |
| Terminales POS | Si | Puntos de venta, cajas, tablets, KDS y dispositivos |
| Restaurante / POS | Si | Venta, mesas, cocina, tickets, pagos y descuentos |
| Hotel / PMS | Si | Habitaciones, reservas, huespedes, estancia y cargos |
| Caja | Si | Turnos, apertura, movimientos, cierre y conciliacion |
| Pagos | Si | Efectivo, tarjeta, mixtos, transferencia y reembolsos |
| Terminal bancaria | Si | Integracion con dispositivos/proveedor bancario |
| Facturacion CFDI | Si | Facturas, clientes fiscales, timbrado y cancelacion |
| Catalogo | Si | Productos, servicios, variantes, modificadores, precios e impuestos |
| Cocina / KDS | Opcional por negocio | Comandas, preparacion y estados |
| Inventario | Opcional inicial | Existencias, insumos, movimientos y ajustes |
| Tarjetas / llaves | Si para hotel | Tarjetas de habitacion, limpieza, mantenimiento y maestras |
| Control de acceso | Si para hotel | Accesos por tarjeta, PIN, biometrico, rol, horario y estancia |
| Dispositivos | Si | Impresoras, cajon, encoder, biometrico, cerraduras y terminal bancaria |
| Reportes | Si | Ventas, caja, pagos, ocupacion, facturacion y auditoria |
| PWA / apps | Si | POS, KDS, recepcion y consultas operativas |

## 5. Requerimientos por modulo

### 5.1 Restaurante / POS

| Requerimiento | Descripcion | Prioridad |
|---|---|---|
| POS touch | Pantalla tactil con botones grandes, categorias, productos, carrito y acciones rapidas | Alta |
| Venta en mesa | Abrir, editar, mover, dividir y cobrar cuentas asociadas a mesa | Alta |
| Venta rapida | Cobro directo sin mesa para mostrador, tienda o barra | Alta |
| Piso / mesas | Vista grafica o tablero de mesas con estados: libre, ocupada, pendiente, por cobrar | Alta |
| Cocina / KDS | Enviar items a preparacion y visualizar comandas por centro de preparacion | Alta |
| Precuenta | Generar precuenta sin cerrar la venta | Alta |
| Comandas | Imprimir o enviar comandas a cocina/barra segun producto o area | Alta |
| Cobro completo | Liquidar una orden completa en un solo pago o varios metodos | Alta |
| Pago dividido | Dividir por item, monto, persona o seleccion manual | Alta |
| Propinas | Registrar propina por monto o porcentaje, vinculada al pago y reporte | Media |
| Descuentos | Aplicar descuentos autorizados por item, orden o porcentaje | Media |
| Modificadores | Agregar instrucciones, extras o cambios a productos | Alta |
| Variantes | Manejar tamanos, presentaciones o variantes de producto | Alta |
| Tickets | Imprimir ticket, reimprimir, registrar estado de impresion y contingencia | Alta |

Reglas especificas:

- Una orden puede iniciar como mesa, venta rapida, cargo a habitacion o canal configurable.
- Los items deben conservar producto, variante, modificadores, notas, impuestos, descuentos y estado de cocina.
- La orden debe soportar estados como borrador, abierta, enviada a cocina, por cobrar, pagada, cancelada y cerrada.
- La division de cuenta no debe alterar historico de items ya pagados.
- La precuenta no debe cerrar caja ni generar factura por si sola.

### 5.2 Hotel / PMS

| Requerimiento | Descripcion | Prioridad |
|---|---|---|
| Habitaciones | Alta, edicion, bloqueo y consulta de habitaciones | Alta |
| Tipos de habitacion | Catalogo de tipos, capacidad, tarifas y caracteristicas | Alta |
| Reservas | Crear, modificar, cancelar y consultar reservas | Alta |
| Huespedes | Registro de datos de huesped principal y acompanantes | Alta |
| Check-in | Convertir reserva o llegada directa en estancia activa | Alta |
| Check-out | Cerrar estancia, liquidar cargos, bloquear tarjetas y liberar habitacion | Alta |
| Estado de habitacion | Libre, ocupada, sucia, limpia, mantenimiento, bloqueada | Alta |
| Limpieza | Asignar, iniciar, completar y auditar limpieza de habitaciones | Media |
| Mantenimiento | Registrar bloqueos, incidencias y liberacion por mantenimiento | Media |
| Cargos a habitacion | Agregar cargos manuales o automaticos durante estancia | Alta |
| Consumos restaurante a habitacion | Transferir consumo POS a una estancia activa | Alta |
| Calendario de ocupacion | Vista calendario por fecha, habitacion, reserva y estado | Alta |

Reglas especificas:

- Una habitacion solo puede tener una estancia activa a la vez.
- Una reserva debe tener fechas, tipo de habitacion, huesped responsable y estado.
- El check-in debe poder generar tarjeta/llave si el modulo y hardware estan activos.
- El check-out debe validar pagos pendientes, cargos abiertos, tarjetas activas y estado de habitacion.
- Los consumos de restaurante cargados a habitacion deben conservar referencia a orden POS, estancia, huesped y pago final.

### 5.3 Terminales de cobro

| Requerimiento | Descripcion | Estado |
|---|---|---|
| Registro de terminales bancarias | Registrar terminal por tenant, sucursal y terminal POS | Requerido |
| Cobro con tarjeta | Iniciar solicitud de cobro desde POS/caja/hotel | Requerido |
| Confirmacion de pago | Registrar respuesta aprobada o rechazada | Requerido |
| Referencia/autorizacion bancaria | Guardar autorizacion, referencia, lote o dato equivalente | Requerido; campos exactos No verificado |
| Estatus de transaccion | Aprobado, rechazado, pendiente, cancelado, error, reembolsado | Requerido |
| Cancelacion | Cancelar transaccion segun reglas de proveedor | Requerido; reglas No verificado |
| Reembolso | Registrar reembolso total o parcial cuando aplique | Requerido; reglas No verificado |
| Conciliacion con caja | Asociar transacciones a turno de caja y corte | Requerido |
| Error sin respuesta | Manejar timeout, terminal desconectada o respuesta perdida | Requerido |
| Proveedor/modelo | No asumir marca, modelo ni protocolo | No verificado |

Reglas especificas:

- Un pago con tarjeta no debe marcarse como aprobado sin confirmacion valida o captura manual autorizada.
- Las transacciones pendientes deben quedar visibles para conciliacion.
- Un pago rechazado no debe cerrar venta, estancia ni caja.
- Una transaccion cancelada o reembolsada debe conservar historico y usuario responsable.
- La integracion real dependera del proveedor bancario; marca, modelo, protocolo, SDK o API estan `No verificado`.

### 5.4 Facturacion CFDI

| Requerimiento | Descripcion | Estado |
|---|---|---|
| Clientes fiscales | Alta y consulta de datos fiscales por cliente/huesped/empresa | Requerido |
| RFC | Capturar y validar RFC segun reglas fiscales aplicables | Requerido |
| Regimen fiscal | Capturar regimen fiscal del receptor | Requerido |
| Uso CFDI | Capturar uso CFDI | Requerido |
| Codigo postal fiscal | Capturar codigo postal fiscal del receptor | Requerido |
| Series y folios | Configurar series por sucursal/tipo de documento | Requerido |
| Factura restaurante | Facturar consumos POS | Requerido |
| Factura hospedaje | Facturar estancia y cargos hoteleros | Requerido |
| Factura mixta | Facturar hotel + restaurante en un mismo documento cuando aplique | Requerido |
| Timbrado CFDI | Timbrar factura con PAC | Requerido; PAC No verificado |
| Cancelacion CFDI | Cancelar CFDI segun reglas SAT/PAC | Requerido; flujo exacto No verificado |
| Reenvio de factura | Enviar o reenviar XML/PDF al cliente | Requerido |
| Relacion venta-pago-factura-cliente | Mantener trazabilidad completa | Requerido |

Reglas especificas:

- Una venta, estancia o cargo facturado debe conservar relacion con cliente fiscal, pago y documento CFDI.
- Debe soportar facturacion posterior cuando el cliente pide factura despues del pago, si la regla fiscal lo permite.
- Debe evitar doble facturacion de la misma venta/cargo sin relacion o cancelacion correspondiente.
- El PAC, API, credenciales, formato de errores y politica de cancelacion estan `No verificado`.

### 5.5 Tarjetas / llaves de habitacion

| Requerimiento | Descripcion | Estado |
|---|---|---|
| Generar tarjeta al check-in | Emitir tarjeta/llave para estancia activa | Requerido |
| Asignar tarjeta a habitacion | Asociar tarjeta con habitacion y estancia | Requerido |
| Asignar tarjeta a huesped | Asociar tarjeta con huesped titular o acompanante | Requerido |
| Vigencia de tarjeta | Definir fecha/hora inicio y fin | Requerido |
| Bloquear en check-out | Inhabilitar tarjeta al cerrar estancia | Requerido |
| Reprogramar tarjeta | Cambiar vigencia, habitacion o permisos | Requerido |
| Reposicion por perdida | Emitir nueva tarjeta y bloquear anterior | Requerido |
| Tarjetas maestras | Tarjetas con acceso amplio controlado | Requerido |
| Tarjetas de limpieza | Acceso operativo por area/horario | Requerido |
| Tarjetas de mantenimiento | Acceso operativo por incidencia/area | Requerido |
| Historial de tarjetas emitidas | Registro de emision, reposicion, bloqueo y usuario | Requerido |
| Auditoria de accesos | Registrar accesos e intentos cuando el hardware lo permita | Requerido; capacidad No verificado |

Reglas especificas:

- La tarjeta debe estar asociada a estancia activa o permiso operativo vigente.
- La reposicion por perdida debe invalidar la tarjeta anterior.
- Tarjetas maestras, limpieza y mantenimiento requieren permisos especiales y auditoria.
- Marca/modelo de cerradura, encoder, SDK, protocolo, lectura offline y capacidad de auditoria estan `No verificado`.

### 5.6 Control de acceso

| Requerimiento | Descripcion | Estado |
|---|---|---|
| Acceso por tarjeta | Validar acceso mediante tarjeta/llave | Requerido |
| Acceso por PIN | Permitir PIN configurable para usuarios o huespedes cuando aplique | Requerido |
| Acceso por biometrico | Validar acceso por dispositivo biometrico | Requerido; dispositivo No verificado |
| Permisos por usuario | Accesos de empleados segun usuario | Requerido |
| Permisos por huesped | Acceso por estancia activa | Requerido |
| Permisos por rol | Accesos por rol operativo | Requerido |
| Permisos por area | Habitacion, piso, bodega, caja, cocina, administracion | Requerido |
| Acceso por horario | Ventanas de acceso por fecha/hora | Requerido |
| Acceso por estancia activa | Acceso valido solo durante estancia | Requerido |
| Bloqueo de accesos vencidos | Desactivar permisos expirados | Requerido |
| Registro de intentos | Registrar permitido/denegado cuando el dispositivo lo permita | Requerido; capacidad No verificado |

Reglas especificas:

- Un acceso vencido debe bloquearse automaticamente.
- El acceso de huesped debe depender de estancia activa y vigencia.
- El acceso de empleado debe depender de usuario, rol, area, horario y estado activo.
- Marca/modelo de biometrico, API, sincronizacion offline y eventos disponibles estan `No verificado`.

### 5.7 Dispositivos e integraciones

| Dispositivo | Uso esperado | Requerimiento |
|---|---|---|
| POS Windows | Punto de venta y caja principal | Compatible con agente local |
| Tablets | POS, KDS, meseros, recepcion o limpieza | PWA responsive |
| Celulares | Consulta, autorizaciones, limpieza o mantenimiento | PWA responsive |
| KDS | Cocina/barra/preparacion | Vista tablet con estados |
| Impresoras termicas | Tickets, precuenta, recibos | Cola de impresion |
| Impresoras de cocina | Comandas por area | Cola por centro de preparacion |
| Cajon de dinero | Apertura controlada | Comando por agente local |
| Terminal bancaria | Cobro con tarjeta | Integracion No verificada |
| Lector/encoder de tarjetas | Emision/reprogramacion de llaves | Hardware No verificado |
| Biometrico | Control de acceso | Hardware No verificado |
| Cerraduras | Acceso a habitacion/areas | Hardware No verificado |
| Servicio local | Puente entre nube/PWA y hardware fisico | Requerido |

Requerimientos comunes:

- Registrar estado en linea/offline.
- Registrar ultimo contacto, version, sucursal y terminal.
- Permitir reintentos de impresion, pago o sincronizacion.
- Registrar errores, usuario, dispositivo y accion.
- Permitir desactivar o reemplazar dispositivo con auditoria.

### 5.8 Caja y pagos

| Requerimiento | Descripcion | Prioridad |
|---|---|---|
| Caja por sucursal | Cada sucursal opera sus propias cajas | Alta |
| Caja por terminal | Cada terminal POS puede tener caja propia | Alta |
| Turno por cajero | Apertura/cierre por usuario responsable | Alta |
| Apertura | Registrar fondo inicial, usuario, terminal y hora | Alta |
| Movimientos | Entradas, salidas, retiros, ajustes y notas | Alta |
| Cobros | Registrar cobros de POS, hotel, cargos y ventas rapidas | Alta |
| Cierre | Declarar efectivo, tarjetas, transferencias y diferencias | Alta |
| Diferencias | Registrar sobrante/faltante y autorizacion | Alta |
| Conciliacion | Comparar ventas, pagos, terminal bancaria y efectivo | Alta |
| Pagos efectivo | Registrar efectivo recibido y cambio | Alta |
| Pagos tarjeta | Asociar transaccion bancaria a pago | Alta |
| Pagos mixtos | Combinar efectivo, tarjeta, transferencia u otros | Alta |
| Transferencia | Registrar referencia y confirmacion manual/automatica | Media |
| Cortes parciales | Permitir cortes durante turno sin cerrar caja | Media |
| Pendientes entre turnos | Transferir pendientes autorizados | Media |
| Auditoria | Registrar acciones criticas y cambios de estado | Alta |

Reglas especificas:

- Ningun cobro debe quedar sin turno de caja cuando el canal requiera caja.
- La caja debe soportar operacion 24h mediante turnos, no por fecha calendario fija.
- Los pagos mixtos deben conservar desglose por metodo.
- Las diferencias de cierre deben requerir motivo y permiso.
- Cancelaciones, reembolsos y ajustes deben dejar rastro auditable.

### 5.9 Multi-negocio

| Tipo | Requerimientos |
|---|---|
| Restaurante | POS, mesas, cocina, comandas, precuenta, propinas y tickets |
| Hotel | Habitaciones, reservas, huespedes, check-in/out, tarjetas y cargos |
| Restaurante + hotel | Cargos de restaurante a habitacion, factura mixta, caja integrada |
| Buffet | Productos por tipo de buffet, variantes, cargos por persona y control de consumo |
| Tienda | Venta rapida, scanner, inventario, tickets y caja |
| Modulos activables | Activar/desactivar hotel, restaurante, tienda, KDS, inventario, facturacion y accesos |
| Reglas configurables | Configuracion por tenant, sucursal, terminal, modulo y rol |

Reglas especificas:

- Un tenant puede tener una o varias sucursales.
- Una sucursal puede tener distintos modulos activos.
- El menu, permisos, reportes y configuracion deben responder a modulos activos.
- Restaurante y hotel deben compartir pagos, caja, clientes y facturacion cuando operan juntos.

## 6. Flujos principales

### 6.1 Venta en mesa con cocina y cobro completo

1. Mesero selecciona mesa en piso.
2. Abre orden.
3. Agrega productos, variantes, modificadores y notas.
4. Envia comanda a cocina/KDS.
5. Cocina cambia estados de preparacion.
6. Mesero solicita precuenta.
7. Cajero cobra completo.
8. Sistema registra pago, caja, ticket e historial.

### 6.2 Venta rapida

1. Cajero abre POS rapido.
2. Agrega productos o escanea codigo.
3. Aplica descuento o propina si corresponde.
4. Cobra efectivo, tarjeta, transferencia o mixto.
5. Imprime ticket.
6. Registra venta en caja y reportes.

### 6.3 Pago dividido

1. Usuario abre orden por cobrar.
2. Selecciona division por item, monto, persona o seleccion manual.
3. Registra uno o varios pagos.
4. Cada pago queda asociado a items/montos.
5. La orden se cierra solo cuando el saldo queda liquidado.

### 6.4 Reserva hotelera

1. Recepcion crea reserva con fechas, tipo de habitacion y huesped.
2. Sistema valida disponibilidad.
3. Reserva queda pendiente, confirmada o cancelada.
4. Calendario muestra ocupacion futura.
5. Reserva puede convertirse en check-in.

### 6.5 Check-in con tarjeta

1. Recepcion selecciona reserva o llegada directa.
2. Captura/valida huespedes.
3. Asigna habitacion.
4. Define estancia y permisos de acceso.
5. Genera tarjeta/llave si hardware esta disponible.
6. Habitacion cambia a ocupada.

### 6.6 Cargo de restaurante a habitacion

1. Mesero/cajero selecciona pago "cargo a habitacion".
2. Sistema busca estancia activa.
3. Se valida huesped, habitacion y permiso.
4. Orden POS queda asociada a estancia.
5. Cargo aparece en cuenta hotelera.
6. Se liquida al check-out o antes.

### 6.7 Check-out

1. Recepcion abre estancia activa.
2. Sistema lista hospedaje, consumos, pagos, cargos y pendientes.
3. Se liquidan saldos.
4. Se factura si aplica.
5. Se bloquean tarjetas/llaves.
6. Habitacion cambia a sucia o estado configurado.
7. Se registra auditoria.

### 6.8 Cobro con terminal bancaria

1. Cajero elige metodo tarjeta.
2. Sistema envia solicitud a terminal/proveedor.
3. Terminal responde aprobado, rechazado, pendiente, cancelado o error.
4. Si aprueba, pago se registra y concilia con caja.
5. Si falla o queda pendiente, venta no debe cerrarse sin autorizacion.
6. Respuesta, referencia y usuario quedan auditados.

### 6.9 Facturacion CFDI

1. Usuario selecciona venta, estancia o cargos a facturar.
2. Captura cliente fiscal: RFC, regimen, uso CFDI y codigo postal.
3. Sistema genera documento con serie y folio.
4. Se envia a timbrado con PAC.
5. Se guarda UUID, XML/PDF y relacion con pago/venta/cliente.
6. Se permite reenvio o cancelacion segun reglas.

## 7. Reglas de negocio

| Regla | Descripcion |
|---|---|
| Contexto obligatorio | Operaciones criticas deben tener tenant, sucursal, terminal y usuario cuando aplique |
| Caja abierta | POS/caja no deben registrar cobros sin turno abierto, salvo regla configurada |
| Orden persistente | Mesa, carrito y cargos deben persistir en backend |
| Habitacion unica ocupada | Una habitacion no debe tener dos estancias activas simultaneas |
| Cargo a habitacion | Solo permitido contra estancia activa y autorizada |
| Pago aprobado | Solo un pago aprobado o autorizado debe cerrar saldo |
| Pago pendiente | No cierra venta ni estancia sin permiso especial |
| Pago rechazado | No afecta saldo como pagado |
| Reembolso | Debe relacionarse con pago original y caja/turno |
| Factura | Debe relacionar venta, pago, cliente fiscal y documento CFDI |
| Cancelacion CFDI | Debe conservar motivo, usuario, fecha y respuesta del PAC |
| Tarjeta de habitacion | Debe tener vigencia y relacion con estancia/huesped |
| Acceso vencido | Debe bloquearse al terminar vigencia o estancia |
| Modulos | Menu, permisos y flujos deben depender de modulos activos |
| Auditoria | Cambios criticos no deben borrarse; deben anularse o corregirse con rastro |

## 8. Permisos y roles

### Roles iniciales sugeridos

| Rol | Alcance |
|---|---|
| SuperAdmin | Administracion global de plataforma |
| Admin tenant | Configuracion del negocio, sucursales, usuarios y modulos |
| Gerente | Operacion, reportes, autorizaciones y cortes |
| Cajero | POS, cobros, caja y tickets |
| Mesero | Mesas, ordenes y comandas |
| Cocina/KDS | Ver y actualizar preparacion |
| Recepcion | Reservas, check-in, check-out, huespedes y cargos |
| Ama de llaves | Limpieza y estado de habitacion |
| Mantenimiento | Habitaciones bloqueadas, incidencias y liberacion |
| Auditor | Consulta de reportes, bitacoras y conciliaciones |

### Permisos clave

| Permiso | Debe controlar |
|---|---|
| Abrir caja | Apertura de turno |
| Cerrar caja | Cierre, diferencias y conciliacion |
| Autorizar descuento | Descuentos fuera de regla base |
| Cancelar venta | Cancelacion de orden o ticket |
| Reembolsar pago | Reembolso total/parcial |
| Dividir cuenta | Pago dividido |
| Cargar a habitacion | Transferencia POS -> estancia |
| Check-in | Inicio de estancia |
| Check-out | Cierre de estancia |
| Emitir tarjeta | Generacion/reprogramacion de llave |
| Crear tarjeta maestra | Acceso amplio; permiso restringido |
| Facturar | Crear CFDI |
| Cancelar CFDI | Cancelacion fiscal |
| Configurar dispositivos | Alta/baja de impresoras, terminales, encoders y biometrico |
| Ver auditoria | Consulta de bitacoras |

## 9. Dispositivos e integraciones

| Integracion | Requerimiento funcional | Dependencia pendiente |
|---|---|---|
| Impresoras termicas | Tickets, precuenta, caja y recibos | Marca/modelo No verificado |
| Impresoras cocina | Comandas por area/centro | Marca/modelo No verificado |
| Cajon de dinero | Apertura controlada por evento autorizado | Interfaz fisica No verificado |
| Terminal bancaria | Cobro, cancelacion, reembolso y conciliacion | Proveedor/modelo/API No verificado |
| Encoder tarjetas | Generar y reprogramar llaves | Marca/modelo/API No verificado |
| Cerraduras | Acceso por tarjeta/PIN/biometrico segun hardware | Marca/modelo No verificado |
| Biometrico | Control de acceso por huella/rostro/otro | Marca/modelo/API No verificado |
| KDS | Pantalla de cocina con estados | Tipo de dispositivo No verificado |
| Servicio local | Impresion/dispositivos desde red local | Tecnologia a definir |

Estados obligatorios:

- En linea.
- Offline.
- Error.
- Pendiente de sincronizacion.
- Ultimo contacto.
- Reintentando.
- Desactivado.

Auditoria minima:

- Usuario que ejecuto la accion.
- Terminal/dispositivo utilizado.
- Fecha y hora.
- Resultado.
- Mensaje de error cuando exista.
- Referencia externa cuando exista.

## 10. Requerimientos de UI/UX

| Pantalla | Requerimientos |
|---|---|
| Panel administrativo | Sidebar, header, busqueda, filtros, tablas claras, acciones por permiso |
| POS touch | Botones grandes, categorias visibles, carrito persistente, estados claros, modo kiosco |
| Piso / mesas | Vista tablero, colores por estado, acceso rapido a orden y cobro |
| KDS | Optimizado para tablet, tarjetas de comanda, tiempos, estados y alertas |
| Hotel calendario | Ocupacion por dia/habitacion, reservas, bloqueos y cambios de estado |
| Habitaciones tablero | Estados visuales: libre, ocupada, sucia, limpia, mantenimiento, bloqueada |
| Caja | Estado visible de caja abierta/cerrada, turno, cajero, totales y diferencias |
| Dispositivos | Estado conectado/desconectado, errores y ultima sincronizacion |
| Facturacion | Flujo guiado para datos fiscales, timbrado, errores y reenvio |
| Control de acceso | Tarjetas activas, permisos, vigencias, bloqueos e historial |

Requisitos generales:

- Responsive para PC, tablet y celular.
- PWA instalable.
- Modo kiosco para POS.
- Estados visuales claros para caja abierta, habitacion ocupada, mesa ocupada, impresora con error y terminal bancaria conectada/desconectada.
- Acciones criticas deben pedir confirmacion y mostrar impacto.
- Los errores de dispositivos deben indicar si la operacion quedo pendiente, fallida o requiere reintento.

## 11. Requerimientos de auditoria

| Evento | Datos minimos |
|---|---|
| Login/logout | Usuario, terminal, IP/dispositivo, fecha |
| Apertura de caja | Usuario, sucursal, terminal, monto inicial |
| Movimiento de caja | Tipo, monto, motivo, usuario, autorizador si aplica |
| Cierre de caja | Totales esperados/declarados, diferencia, usuario |
| Descuento | Orden, monto, motivo, autorizador |
| Cancelacion venta | Orden, motivo, usuario, autorizador |
| Pago | Metodo, monto, referencia, estado, turno |
| Reembolso | Pago original, monto, motivo, autorizador |
| Transaccion bancaria | Estado, referencia/autorizacion, terminal, error si existe |
| Factura CFDI | Cliente, venta, UUID, serie/folio, estado |
| Cancelacion CFDI | Motivo, UUID, respuesta PAC, usuario |
| Check-in/check-out | Estancia, habitacion, huesped, usuario |
| Tarjeta emitida | Habitacion, huesped/usuario, vigencia, encoder, operador |
| Acceso | Permitido/denegado, area, tarjeta/PIN/biometrico, fecha |
| Dispositivo | Alta, baja, error, reintento, cambio de configuracion |

Reglas de auditoria:

- Los eventos criticos no deben borrarse desde la interfaz operativa.
- Cambios posteriores deben registrarse como correccion, anulacion o ajuste.
- La auditoria debe poder filtrarse por tenant, sucursal, usuario, terminal, fecha y modulo.

## 12. Riesgos tecnicos

| Riesgo | Impacto | Mitigacion requerida |
|---|---|---|
| Proveedor bancario no definido | Retrasa pagos con tarjeta | Definir marca/modelo/API antes de programar integracion |
| PAC no definido | Retrasa CFDI | Elegir PAC y validar sandbox/documentacion |
| Cerraduras/encoder no definidos | Retrasa tarjetas y accesos | Confirmar hardware, SDK y capacidades offline |
| Biometrico no definido | Retrasa control de acceso | Confirmar dispositivo, API y eventos disponibles |
| Operacion offline indefinida | Afecta POS, hotel, accesos e impresion | Definir escenarios offline por modulo |
| Multi-sucursal tardio | Rehacer caja, reportes y configuracion | Modelar sucursal/terminal desde la primera version |
| Cargos a habitacion tardios | Rehacer POS/pagos/hotel | Definir desde MVP si restaurante + hotel va integrado |
| Impresion directa | Falla en nube/tablets | Usar agente local y cola desde el inicio |
| Caja sin turno/terminal | Cierres mezclados | Caja por sucursal, terminal y cajero |
| CFDI sin relacion completa | Doble facturacion o inconsistencia fiscal | Relacion venta-pago-factura-cliente obligatoria |

## 13. Decisiones pendientes antes de programar

| Decision | Opciones / pregunta | Impacto |
|---|---|---|
| Stack tecnico | Laravel modular, API + frontend separado, u otra opcion | Arquitectura base |
| Alcance MVP | Restaurante primero, hotel primero o nucleo comun primero | Roadmap |
| Multi-sucursal inicial | Si/no desde primera version | Modelo de datos y permisos |
| Operacion offline | Sin offline, offline parcial o offline operativo | PWA, sincronizacion y dispositivos |
| Terminal bancaria | Proveedor, modelo, API, SDK o conciliacion manual | Pagos |
| PAC CFDI | Proveedor, ambiente pruebas, cancelacion y descarga XML/PDF | Facturacion |
| Cerraduras y encoder | Marca/modelo, tarjetas, SDK, modo online/offline | Hotel/accesos |
| Biometrico | Marca/modelo, tipo de biometria, API | Control de acceso |
| Cargo a habitacion | Incluir desde primera version o fase posterior | Integracion POS + hotel |
| Inventario | Basico o avanzado desde MVP | Catalogo, compras y reportes |
| Propinas | Manejo por venta, pago, empleado o reparto | POS/caja/reportes |
| Factura mixta | Necesaria desde MVP o fase posterior | CFDI y relacion de cargos |

## 14. Conclusiones

La nueva plataforma debe nacer como sistema integrado hotel + restaurante + POS, no como POS al que despues se le agrega hotel. Los dominios de ventas, pagos, caja, facturacion, dispositivos, hotel y control de acceso deben definirse desde el inicio porque comparten datos y operaciones criticas.

Los requerimientos mas sensibles son pagos, caja, facturacion CFDI, impresion, cargos a habitacion, tarjetas/llaves y control de acceso. Todos requieren trazabilidad, permisos claros, estados explicitos y definicion previa de proveedores o hardware.

La recomendacion funcional es construir primero el nucleo comun: tenant, sucursal, terminal, usuarios, catalogo, ventas, pagos, caja, dispositivos y auditoria. Sobre ese nucleo deben activarse restaurante, hotel, CFDI, KDS, tarjetas y control de acceso segun el alcance validado.

## Decisiones que deben definirse con el cliente/proveedor

- Cual es la marca y modelo de la terminal bancaria.
- Que tipo de integracion tendra la terminal bancaria: API cloud, SDK local, integracion por agente, captura manual o archivo de conciliacion.
- Que proveedor de facturacion/PAC se usara para CFDI.
- Cual es la marca y modelo de las cerraduras.
- Cual es la marca y modelo del encoder de tarjetas.
- Que tipo de tarjetas se usaran: RFID, MIFARE, NFC u otra.
- Cual es la marca y modelo del biometrico.
- Si el sistema debe operar offline y en que modulos: POS, hotel, tarjetas, accesos, impresion o pagos.
- Si habra varias sucursales desde la primera version.
- Si habra cargos de restaurante a habitacion desde la primera version.
- Si la terminal bancaria debe soportar cancelacion y reembolso desde el sistema o solo desde el portal/proveedor.
- Si la conciliacion bancaria sera automatica, semiautomatica o manual.
- Si el PAC debe soportar factura mixta hotel + restaurante desde la primera version.
- Si las cerraduras y tarjetas deben funcionar cuando no haya internet.
- Si el biometrico debe validar empleados, huespedes o ambos.
