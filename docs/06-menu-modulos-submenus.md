# 06. Menu, Modulos y Submenus

## 1. Objetivo del documento

Definir el menu final propuesto para la nueva plataforma hotel + restaurante + POS, incluyendo modulos, submenus, pantallas, acciones, roles, obligatoriedad y aplicacion por tipo de negocio.

Nota de alcance: Este documento describe el alcance general objetivo del sistema. El corte operativo aprobado para desarrollo debe tomarse de los documentos 14 y 16, una vez aprobados por el usuario.

Este documento usa como base la arquitectura objetivo y los requerimientos funcionales ya definidos. No representa implementacion, rutas reales ni codigo.

## 2. Principios de navegacion

| Principio | Aplicacion en el menu |
|---|---|
| Operacion primero | POS, mesas, hotel, caja y KDS deben estar a uno o dos clics |
| Menu por rol | Cada usuario ve solo modulos y acciones permitidas |
| Menu por modulo activo | El sidebar cambia segun negocio: restaurante, hotel, buffet, tienda o combinado |
| Touch/responsive | Pantallas operativas deben funcionar en PC, tablet y celular |
| Modo kiosco | POS debe poder abrirse sin navegacion administrativa visible |
| Sidebar + header | Admin usa sidebar lateral, header contextual, busqueda y accesos rapidos |
| Estados visibles | Caja, mesas, habitaciones, impresoras y terminales deben mostrar estado claro |
| Separacion operativa | Operacion, administracion, configuracion y seguridad no deben mezclarse |
| Acciones criticas protegidas | Cancelar, reembolsar, cerrar caja, cancelar CFDI y emitir tarjeta maestra requieren permiso |

## 3. Menu principal recomendado

### 3.1 Orden visual del sidebar

| Grupo visual | Modulos |
|---|---|
| Operacion | Panel, Operacion Restaurante, Operacion Hotel, Caja, Pagos, Facturacion |
| Administracion | Control de acceso, Dispositivos, Catalogos, Inventario, Reportes |
| Configuracion | Configuracion |
| Seguridad | Seguridad |

### 3.2 Menu principal

| Orden | Modulo | Uso principal | Visibilidad base |
|---|---|---|---|
| 1 | Panel | Resumen del dia, alertas y accesos rapidos | Todos segun rol |
| 2 | Operacion Restaurante | POS touch, mesas, venta rapida, cocina/KDS | Restaurante, buffet, tienda parcial |
| 3 | Operacion Hotel | Habitaciones, reservas, huespedes, check-in/out | Hotel, restaurante + hotel |
| 4 | Caja | Apertura, movimientos, cierre y cortes | Cajero, Gerente, Admin tenant |
| 5 | Pagos | Cobros, terminal bancaria, reembolsos y conciliacion | Cajero, Gerente, Recepcion |
| 6 | Facturacion | CFDI, clientes fiscales, series, cancelaciones | Cajero, Recepcion, Gerente, Admin tenant |
| 7 | Control de acceso | Tarjetas, PIN, biometrico y accesos | Hotel, Admin, Seguridad, Recepcion |
| 8 | Dispositivos | Impresoras, cajon, terminales, encoder, agente local | Admin tenant, Gerente tecnico |
| 9 | Catalogos | Productos, servicios, habitaciones, tarifas, clientes | Admin tenant, Gerente |
| 10 | Inventario | Existencias, movimientos, compras y ajustes | Gerente, Inventario, Admin tenant |
| 11 | Reportes | Ventas, caja, pagos, ocupacion, CFDI y auditoria | Gerente, Admin tenant, Auditor |
| 12 | Configuracion | Negocio, sucursales, terminales, modulos y reglas | Admin tenant, SuperAdmin |
| 13 | Seguridad | Usuarios, roles, permisos, sesiones y auditoria | Admin tenant, SuperAdmin, Auditor |

## 4. Modulos y submenus

| Modulo | Submenus |
|---|---|
| Panel | Inicio, Actividad del dia, Alertas, Accesos rapidos |
| Operacion Restaurante | POS touch, Piso / mesas, Venta rapida, Cocina / KDS, Ordenes abiertas, Precuentas, Comandas |
| Operacion Hotel | Calendario, Habitaciones, Reservas, Huespedes, Check-in / Check-out, Cargos a habitacion, Limpieza, Mantenimiento |
| Caja | Apertura, Caja actual, Movimientos, Cortes parciales, Cierre, Diferencias, Historial de cajas |
| Pagos | Cobros, Pagos mixtos, Terminales bancarias, Transacciones, Cancelaciones, Reembolsos, Conciliacion |
| Facturacion | Clientes fiscales, CFDI restaurante, CFDI hospedaje, CFDI mixto, Series y folios, Cancelaciones CFDI, Reenvios |
| Control de acceso | Tarjetas / llaves, PIN, Biometrico, Permisos de acceso, Areas, Intentos de acceso, Tarjetas maestras |
| Dispositivos | Impresoras, Cajon de dinero, Terminales bancarias, Encoder de tarjetas, Biometricos, Cerraduras, KDS, Servicio local de hardware |
| Catalogos | Productos, Variantes, Modificadores, Servicios, Clientes, Huespedes, Tipos de habitacion, Tarifas, Impuestos |
| Inventario | Existencias, Movimientos, Compras, Ajustes, Insumos, Almacenes, Conteos |
| Reportes | Ventas, Caja, Pagos, Restaurante, Hotel, Ocupacion, Inventario, CFDI, Dispositivos, Auditoria |
| Configuracion | Negocio, Sucursales, Areas, Terminales POS, Modulos, Reglas por tenant/sucursal, Plantillas, Parametros fiscales |
| Seguridad | Usuarios, Roles, Permisos, Sesiones, Politicas de acceso, Bitacora de seguridad |

## 5. Pantallas por modulo

| Modulo | Submenu | Pantalla | Acciones | Roles | Obligatorio/Opcional | Tipo de negocio |
|---|---|---|---|---|---|---|
| Panel | Inicio | Dashboard operativo | Ver resumen, abrir accesos rapidos, revisar alertas | Todos segun rol | Obligatorio | Todos |
| Panel | Actividad del dia | Actividad por sucursal | Filtrar, consultar, abrir detalle | Gerente, Admin tenant, Auditor | Obligatorio | Todos |
| Panel | Alertas | Alertas operativas | Reconocer, abrir origen, escalar | Gerente, Admin tenant | Obligatorio | Todos |
| Operacion Restaurante | POS touch | Venta POS | Agregar productos, variantes, modificadores, descuentos, propinas, cobrar, imprimir ticket | Cajero, Mesero, Gerente | Opcional | Restaurante, Restaurante + hotel, Buffet, Tienda |
| Operacion Restaurante | Piso / mesas | Tablero de mesas | Abrir mesa, mover mesa, unir, dividir, cerrar, enviar a cobro | Mesero, Cajero, Gerente | Opcional | Restaurante, Restaurante + hotel, Buffet |
| Operacion Restaurante | Venta rapida | Mostrador / tienda | Escanear, agregar, cobrar, imprimir, cancelar | Cajero, Gerente | Opcional | Restaurante, Buffet, Tienda |
| Operacion Restaurante | Cocina / KDS | KDS tablet | Ver comandas, cambiar estado, marcar listo, retrasar, filtrar por area | Cocina/KDS, Gerente | Opcional | Restaurante, Restaurante + hotel, Buffet |
| Operacion Restaurante | Ordenes abiertas | Lista de ordenes | Consultar, editar, cobrar, cancelar con permiso | Cajero, Mesero, Gerente | Opcional | Restaurante, Restaurante + hotel, Buffet |
| Operacion Restaurante | Precuentas | Precuenta | Generar, imprimir, reimprimir, marcar entregada | Cajero, Mesero, Gerente | Opcional | Restaurante, Restaurante + hotel, Buffet |
| Operacion Restaurante | Comandas | Comandas enviadas | Consultar, reimprimir, reenviar, auditar | Cocina/KDS, Gerente | Opcional | Restaurante, Restaurante + hotel, Buffet |
| Operacion Hotel | Calendario | Calendario de ocupacion | Crear reserva, mover reserva, bloquear habitacion, ver ocupacion | Recepcion, Gerente | Opcional | Hotel, Restaurante + hotel |
| Operacion Hotel | Habitaciones | Tablero de habitaciones | Cambiar estado, abrir estancia, bloquear, enviar limpieza/mantenimiento | Recepcion, Ama de llaves, Mantenimiento, Gerente | Opcional | Hotel, Restaurante + hotel |
| Operacion Hotel | Reservas | Reservas | Crear, editar, confirmar, cancelar, convertir a check-in | Recepcion, Gerente | Opcional | Hotel, Restaurante + hotel |
| Operacion Hotel | Huespedes | Expediente de huesped | Crear, editar, consultar historial, asociar estancia | Recepcion, Gerente | Opcional | Hotel, Restaurante + hotel |
| Operacion Hotel | Check-in / Check-out | Recepcion | Hacer check-in, hacer check-out, liquidar, bloquear tarjetas, facturar | Recepcion, Cajero, Gerente | Opcional | Hotel, Restaurante + hotel |
| Operacion Hotel | Cargos a habitacion | Cuenta de habitacion | Agregar cargo, transferir POS, eliminar con permiso, liquidar | Recepcion, Cajero, Gerente | Opcional | Hotel, Restaurante + hotel |
| Operacion Hotel | Limpieza | Tablero de limpieza | Asignar, iniciar, completar, reportar incidencia | Ama de llaves, Gerente | Opcional | Hotel, Restaurante + hotel |
| Operacion Hotel | Mantenimiento | Incidencias | Crear, asignar, cerrar, bloquear/liberar habitacion | Mantenimiento, Gerente | Opcional | Hotel, Restaurante + hotel |
| Caja | Apertura | Apertura de caja | Abrir turno, declarar fondo inicial, imprimir comprobante | Cajero, Gerente | Obligatorio | Todos con cobro |
| Caja | Caja actual | Turno activo | Ver totales, movimientos, pagos, pendientes | Cajero, Gerente | Obligatorio | Todos con cobro |
| Caja | Movimientos | Entradas / salidas | Registrar ingreso, retiro, ajuste, motivo | Cajero, Gerente | Obligatorio | Todos con cobro |
| Caja | Cortes parciales | Corte parcial | Generar corte, imprimir, auditar | Cajero, Gerente | Opcional | Todos con cobro |
| Caja | Cierre | Cierre de caja | Declarar efectivo, cerrar turno, registrar diferencia | Cajero, Gerente | Obligatorio | Todos con cobro |
| Caja | Diferencias | Diferencias de cierre | Justificar, autorizar, consultar | Gerente, Admin tenant, Auditor | Obligatorio | Todos con cobro |
| Caja | Historial de cajas | Historial | Consultar, filtrar, exportar, reimprimir cierre | Gerente, Auditor, Admin tenant | Obligatorio | Todos con cobro |
| Pagos | Cobros | Cobro general | Cobrar venta, estancia, cargo o saldo | Cajero, Recepcion, Gerente | Obligatorio | Todos |
| Pagos | Pagos mixtos | Pago mixto | Dividir por metodo, registrar referencias, confirmar | Cajero, Recepcion, Gerente | Obligatorio | Todos |
| Pagos | Terminales bancarias | Cobro con terminal | Enviar cobro, confirmar, marcar error, consultar estado | Cajero, Recepcion, Gerente | Opcional | Todos |
| Pagos | Transacciones | Transacciones bancarias | Consultar, filtrar, revisar pendiente/aprobado/rechazado | Cajero, Gerente, Auditor | Opcional | Todos |
| Pagos | Cancelaciones | Cancelacion de pago | Cancelar con permiso, registrar motivo, auditar | Gerente, Admin tenant | Opcional | Todos |
| Pagos | Reembolsos | Reembolso | Reembolsar, asociar pago original, auditar | Gerente, Admin tenant | Opcional | Todos |
| Pagos | Conciliacion | Conciliacion de pagos | Comparar caja, terminal, transferencia y pagos | Gerente, Auditor, Admin tenant | Obligatorio | Todos |
| Facturacion | Clientes fiscales | Clientes fiscales | Crear, editar, validar datos, asociar cliente | Cajero, Recepcion, Admin tenant | Obligatorio si CFDI activo | Todos |
| Facturacion | CFDI restaurante | Factura restaurante | Facturar venta POS, timbrar, reenviar | Cajero, Gerente | Opcional | Restaurante, Restaurante + hotel, Buffet, Tienda |
| Facturacion | CFDI hospedaje | Factura hospedaje | Facturar estancia, timbrar, reenviar | Recepcion, Cajero, Gerente | Opcional | Hotel, Restaurante + hotel |
| Facturacion | CFDI mixto | Factura mixta | Facturar hotel + restaurante, timbrar, reenviar | Recepcion, Gerente | Opcional | Restaurante + hotel |
| Facturacion | Series y folios | Configuracion fiscal | Crear serie, asignar sucursal, consultar folios | Admin tenant, SuperAdmin | Obligatorio si CFDI activo | Todos |
| Facturacion | Cancelaciones CFDI | Cancelacion CFDI | Solicitar cancelar, consultar estado, auditar | Gerente, Admin tenant | Obligatorio si CFDI activo | Todos |
| Facturacion | Reenvios | Reenvio CFDI | Reenviar XML/PDF, consultar historial | Cajero, Recepcion, Gerente | Obligatorio si CFDI activo | Todos |
| Control de acceso | Tarjetas / llaves | Llaves de habitacion | Emitir, reprogramar, bloquear, reponer | Recepcion, Gerente | Opcional | Hotel, Restaurante + hotel |
| Control de acceso | PIN | PIN de acceso | Crear, cambiar, bloquear, asignar vigencia | Recepcion, Admin tenant, Gerente | Opcional | Hotel, Restaurante + hotel |
| Control de acceso | Biometrico | Control biometrico | Enrolar, bloquear, sincronizar, consultar errores | Admin tenant, Seguridad, Gerente | Opcional | Hotel, Restaurante + hotel |
| Control de acceso | Permisos de acceso | Matriz de acceso | Asignar usuario/huesped/rol/area/horario | Admin tenant, Gerente | Opcional | Hotel, Restaurante + hotel |
| Control de acceso | Areas | Areas de acceso | Crear area, asociar cerraduras, horarios | Admin tenant, Gerente | Opcional | Hotel, Restaurante + hotel |
| Control de acceso | Intentos de acceso | Registro de accesos | Consultar permitido/denegado, filtrar, auditar | Seguridad, Gerente, Auditor | Opcional | Hotel, Restaurante + hotel |
| Control de acceso | Tarjetas maestras | Tarjetas maestras | Crear, bloquear, auditar, renovar | Admin tenant, Gerente | Opcional | Hotel, Restaurante + hotel |
| Dispositivos | Impresoras | Impresoras | Registrar, probar, asignar, desactivar | Admin tenant, Gerente tecnico | Obligatorio | Todos |
| Dispositivos | Cajon de dinero | Cajon | Registrar, probar apertura, asignar terminal | Admin tenant, Gerente tecnico | Opcional | Restaurante, Restaurante + hotel, Buffet, Tienda |
| Dispositivos | Terminales bancarias | Terminal bancaria | Registrar, vincular, probar, consultar estado | Admin tenant, Gerente | Opcional | Todos |
| Dispositivos | Encoder de tarjetas | Encoder | Registrar, probar, asignar recepcion | Admin tenant, Gerente tecnico | Opcional | Hotel, Restaurante + hotel |
| Dispositivos | Biometricos | Biometricos | Registrar, sincronizar, probar, desactivar | Admin tenant, Seguridad | Opcional | Hotel, Restaurante + hotel |
| Dispositivos | Cerraduras | Cerraduras | Registrar, asignar habitacion/area, sincronizar | Admin tenant, Seguridad | Opcional | Hotel, Restaurante + hotel |
| Dispositivos | KDS | Pantallas KDS | Registrar pantalla, asignar centro, ver estado | Admin tenant, Gerente tecnico | Opcional | Restaurante, Restaurante + hotel, Buffet |
| Dispositivos | Servicio local de hardware | Agente local | Vincular, ver version, reiniciar, ver errores | Admin tenant, Gerente tecnico | Obligatorio | Todos con hardware |
| Catalogos | Productos | Productos | Crear, editar, activar, asignar categoria | Gerente, Admin tenant | Obligatorio | Restaurante, Buffet, Tienda |
| Catalogos | Variantes | Variantes | Crear tamanos/presentaciones, precios | Gerente, Admin tenant | Opcional | Restaurante, Buffet, Tienda |
| Catalogos | Modificadores | Modificadores | Crear extras, notas, grupos obligatorios | Gerente, Admin tenant | Opcional | Restaurante, Buffet |
| Catalogos | Servicios | Servicios | Crear servicios hoteleros o cargos | Recepcion, Gerente, Admin tenant | Opcional | Hotel, Restaurante + hotel |
| Catalogos | Clientes | Clientes | Crear, editar, consultar historial | Cajero, Recepcion, Gerente | Obligatorio | Todos |
| Catalogos | Huespedes | Huespedes | Crear, editar, consultar historial | Recepcion, Gerente | Opcional | Hotel, Restaurante + hotel |
| Catalogos | Tipos de habitacion | Tipos de habitacion | Crear tipo, capacidad, reglas | Admin tenant, Gerente | Opcional | Hotel, Restaurante + hotel |
| Catalogos | Tarifas | Tarifas | Crear tarifa, temporada, restriccion | Admin tenant, Gerente | Opcional | Hotel, Restaurante + hotel |
| Catalogos | Impuestos | Impuestos | Configurar impuestos por producto/servicio | Admin tenant | Obligatorio | Todos |
| Inventario | Existencias | Stock | Consultar existencias por sucursal/almacen | Inventario, Gerente | Opcional | Restaurante, Buffet, Tienda |
| Inventario | Movimientos | Kardex / movimientos | Registrar entrada, salida, ajuste | Inventario, Gerente | Opcional | Restaurante, Buffet, Tienda |
| Inventario | Compras | Compras | Registrar compra, proveedor, recepcion | Inventario, Gerente | Opcional | Restaurante, Buffet, Tienda |
| Inventario | Ajustes | Ajustes | Ajustar stock con motivo y autorizacion | Inventario, Gerente | Opcional | Restaurante, Buffet, Tienda |
| Inventario | Insumos | Insumos | Crear insumo, unidad, costo | Inventario, Gerente | Opcional | Restaurante, Buffet |
| Inventario | Almacenes | Almacenes | Crear almacen, asignar sucursal | Admin tenant, Inventario | Opcional | Restaurante, Buffet, Tienda |
| Inventario | Conteos | Conteo fisico | Crear conteo, capturar, conciliar | Inventario, Gerente | Opcional | Restaurante, Buffet, Tienda |
| Reportes | Ventas | Reporte de ventas | Filtrar, exportar, reimprimir ticket | Gerente, Auditor, Admin tenant | Obligatorio | Todos |
| Reportes | Caja | Reporte de caja | Consultar cortes, diferencias, movimientos | Gerente, Auditor, Admin tenant | Obligatorio | Todos |
| Reportes | Pagos | Reporte de pagos | Consultar metodo, estado, conciliacion | Gerente, Auditor, Admin tenant | Obligatorio | Todos |
| Reportes | Restaurante | Reporte restaurante | Mesas, productos, comandas, propinas | Gerente, Auditor | Opcional | Restaurante, Restaurante + hotel, Buffet |
| Reportes | Hotel | Reporte hotel | Ocupacion, reservas, estancias, cargos | Gerente, Auditor | Opcional | Hotel, Restaurante + hotel |
| Reportes | Ocupacion | Ocupacion | Ver calendario, porcentaje, noches | Gerente, Auditor | Opcional | Hotel, Restaurante + hotel |
| Reportes | Inventario | Reporte inventario | Existencias, costos, movimientos | Gerente, Auditor, Inventario | Opcional | Restaurante, Buffet, Tienda |
| Reportes | CFDI | Reporte fiscal | Facturas, cancelaciones, estatus | Gerente, Auditor, Admin tenant | Obligatorio si CFDI activo | Todos |
| Reportes | Dispositivos | Reporte dispositivos | Errores, offline, reintentos | Admin tenant, Auditor | Obligatorio con hardware |
| Reportes | Auditoria | Auditoria | Filtrar eventos, exportar, revisar detalle | Auditor, Admin tenant, SuperAdmin | Obligatorio |
| Configuracion | Negocio | Datos del negocio | Editar datos, logo, moneda, zona horaria | Admin tenant, SuperAdmin | Obligatorio | Todos |
| Configuracion | Sucursales | Sucursales | Crear, editar, activar, reglas | Admin tenant, SuperAdmin | Obligatorio | Todos |
| Configuracion | Areas | Areas operativas | Crear areas, pisos, centros, zonas | Admin tenant | Obligatorio | Todos |
| Configuracion | Terminales POS | Terminales | Crear, asignar caja, vincular dispositivos | Admin tenant | Obligatorio | Todos |
| Configuracion | Modulos | Modulos activos | Activar/desactivar modulos por sucursal | Admin tenant, SuperAdmin | Obligatorio | Todos |
| Configuracion | Reglas por tenant/sucursal | Reglas operativas | Configurar caja, POS, hotel, facturacion | Admin tenant | Obligatorio | Todos |
| Configuracion | Plantillas | Plantillas | Editar ticket, comanda, recibo, factura visual | Admin tenant | Opcional | Todos |
| Configuracion | Parametros fiscales | Fiscal | Configurar CFDI, regimen, certificados/PAC | Admin tenant | Obligatorio si CFDI activo | Todos |
| Seguridad | Usuarios | Usuarios | Crear, editar, bloquear, resetear acceso | Admin tenant, SuperAdmin | Obligatorio | Todos |
| Seguridad | Roles | Roles | Crear rol, asignar permisos | Admin tenant, SuperAdmin | Obligatorio | Todos |
| Seguridad | Permisos | Permisos | Configurar permisos por accion/modulo | Admin tenant, SuperAdmin | Obligatorio | Todos |
| Seguridad | Sesiones | Sesiones activas | Consultar, cerrar sesion, auditar | Admin tenant, SuperAdmin | Obligatorio | Todos |
| Seguridad | Politicas de acceso | Politicas | Configurar PIN, biometrico, horarios | Admin tenant, Seguridad | Opcional | Hotel, Restaurante + hotel |
| Seguridad | Bitacora de seguridad | Seguridad | Consultar eventos de seguridad | Auditor, Admin tenant, SuperAdmin | Obligatorio | Todos |

## 6. Acciones principales por pantalla

| Pantalla | Acciones principales |
|---|---|
| Dashboard operativo | Ver indicadores, abrir POS, abrir caja, abrir calendario, revisar alertas |
| POS touch | Agregar producto, agregar variante, agregar modificador, aplicar descuento, agregar propina, cobrar, imprimir ticket |
| Piso / mesas | Abrir mesa, cambiar mesa, unir mesas, dividir cuenta, generar precuenta, enviar a cobro |
| KDS tablet | Ver comanda, aceptar, preparar, marcar listo, marcar entregado, filtrar por area |
| Venta rapida | Escanear, buscar producto, cobrar, cancelar, imprimir |
| Calendario de ocupacion | Crear reserva, mover reserva, bloquear fechas, abrir estancia |
| Tablero de habitaciones | Cambiar estado, asignar limpieza, asignar mantenimiento, abrir detalle |
| Reservas | Crear, editar, confirmar, cancelar, check-in |
| Check-in / Check-out | Registrar huesped, asignar habitacion, emitir tarjeta, cobrar, facturar, liberar habitacion |
| Cargos a habitacion | Agregar cargo, transferir POS, quitar con permiso, liquidar |
| Caja actual | Ver turno, registrar movimiento, hacer corte parcial, cerrar caja |
| Cobros | Registrar efectivo, tarjeta, transferencia, mixto, validar saldo |
| Terminal bancaria | Enviar cobro, consultar estatus, cancelar, reembolsar, registrar error |
| CFDI | Capturar cliente fiscal, timbrar, cancelar, reenviar, consultar estado |
| Tarjetas / llaves | Emitir, reprogramar, bloquear, reponer, ver historial |
| PIN | Crear, modificar, bloquear, definir vigencia |
| Biometrico | Enrolar, sincronizar, bloquear, consultar intentos |
| Impresoras | Registrar, probar, asignar, poner offline, ver cola |
| Servicio local de hardware | Vincular, verificar estado, ver errores, reiniciar, actualizar |
| Usuarios | Crear, editar, bloquear, asignar rol, cerrar sesiones |
| Auditoria | Filtrar, consultar detalle, exportar, abrir origen |

## 7. Roles y permisos por modulo

| Rol | Modulos visibles |
|---|---|
| SuperAdmin | Todos los modulos, incluyendo configuracion global y seguridad |
| Admin tenant | Panel, configuracion, seguridad, dispositivos, catalogos, reportes, modulos activos |
| Gerente | Panel, operacion, caja, pagos, facturacion, catalogos, inventario, reportes, autorizaciones |
| Cajero | Panel, POS, venta rapida, caja, pagos, facturacion operativa |
| Mesero | Panel limitado, piso/mesas, POS mesa, comandas, precuenta |
| Cocina/KDS | KDS, comandas, estados de preparacion |
| Recepcion | Panel hotel, reservas, habitaciones, huespedes, check-in/out, cargos, pagos, facturacion |
| Ama de llaves | Habitaciones, limpieza, estados, incidencias simples |
| Mantenimiento | Habitaciones en mantenimiento, incidencias, cierre de tareas |
| Inventario | Catalogo limitado, existencias, movimientos, compras, conteos |
| Seguridad | Control de acceso, biometricos, intentos, politicas, dispositivos relacionados |
| Auditor | Reportes, auditoria, historial de caja, pagos, facturacion, accesos |

Permisos criticos:

- Cerrar caja.
- Registrar diferencia de caja.
- Autorizar descuento.
- Cancelar venta.
- Reembolsar pago.
- Cancelar CFDI.
- Emitir tarjeta maestra.
- Bloquear tarjeta o acceso.
- Cambiar estado de habitacion ocupada.
- Configurar terminal bancaria.
- Desactivar dispositivo.
- Ver auditoria.

## 8. Modulos obligatorios

| Modulo | Motivo |
|---|---|
| Panel | Entrada operativa y alertas |
| Caja | Todo cobro necesita control por turno |
| Pagos | Motor comun para restaurante, hotel y tienda |
| Catalogos | Productos, servicios, clientes, impuestos y datos base |
| Dispositivos | Impresion y terminales requieren administracion |
| Reportes | Control operativo y administrativo |
| Configuracion | Tenant, sucursal, terminales, modulos y reglas |
| Seguridad | Usuarios, roles, permisos y sesiones |
| Auditoria | Trazabilidad de acciones criticas |

## 9. Modulos opcionales por tipo de negocio

| Tipo de negocio | Modulos opcionales |
|---|---|
| Restaurante | POS touch, piso/mesas, cocina/KDS, comandas, precuenta, propinas, inventario de insumos |
| Hotel | Habitaciones, reservas, huespedes, check-in/out, tarjetas/llaves, control de acceso, limpieza, mantenimiento |
| Restaurante + hotel | Todos los anteriores, mas cargos a habitacion y CFDI mixto |
| Buffet | POS touch, venta rapida, variantes buffet, comandas opcionales, inventario, reportes buffet |
| Tienda | Venta rapida, scanner, inventario, pagos, facturacion, reportes de productos |

## 10. Menu para restaurante

| Grupo | Modulos visibles |
|---|---|
| Operacion | Panel, Operacion Restaurante, Caja, Pagos, Facturacion |
| Administracion | Dispositivos, Catalogos, Inventario, Reportes |
| Configuracion | Configuracion |
| Seguridad | Seguridad |

Submenus clave:

- POS touch.
- Piso / mesas.
- Venta rapida.
- Cocina / KDS.
- Ordenes abiertas.
- Precuentas.
- Comandas.
- Caja actual.
- Terminales bancarias.
- CFDI restaurante.
- Impresoras.
- Cajon de dinero.
- Servicio local de hardware.

## 11. Menu para hotel

| Grupo | Modulos visibles |
|---|---|
| Operacion | Panel, Operacion Hotel, Caja, Pagos, Facturacion |
| Administracion | Control de acceso, Dispositivos, Catalogos, Reportes |
| Configuracion | Configuracion |
| Seguridad | Seguridad |

Submenus clave:

- Calendario.
- Habitaciones.
- Reservas.
- Huespedes.
- Check-in / Check-out.
- Cargos a habitacion.
- Limpieza.
- Mantenimiento.
- Tarjetas / llaves de habitacion.
- PIN.
- Biometrico.
- Cerraduras.
- Encoder de tarjetas.
- CFDI hospedaje.

## 12. Menu para restaurante + hotel

| Grupo | Modulos visibles |
|---|---|
| Operacion | Panel, Operacion Restaurante, Operacion Hotel, Caja, Pagos, Facturacion |
| Administracion | Control de acceso, Dispositivos, Catalogos, Inventario, Reportes |
| Configuracion | Configuracion |
| Seguridad | Seguridad |

Submenus clave:

- POS touch.
- Piso / mesas.
- Cocina / KDS.
- Venta rapida.
- Habitaciones.
- Reservas.
- Huespedes.
- Check-in / Check-out.
- Cargos a habitacion.
- Pagos mixtos.
- Terminales bancarias.
- CFDI restaurante.
- CFDI hospedaje.
- CFDI mixto.
- Tarjetas / llaves.
- Control de acceso.
- Reportes de ventas, caja, ocupacion y auditoria.

## 13. Menu para buffet

| Grupo | Modulos visibles |
|---|---|
| Operacion | Panel, Operacion Restaurante, Caja, Pagos, Facturacion |
| Administracion | Dispositivos, Catalogos, Inventario, Reportes |
| Configuracion | Configuracion |
| Seguridad | Seguridad |

Submenus clave:

- POS touch.
- Venta rapida.
- Piso / mesas si hay servicio en mesa.
- Cocina / KDS si hay preparacion por comanda.
- Productos buffet.
- Variantes.
- Modificadores.
- Tickets.
- Caja.
- Terminales bancarias.
- Inventario de insumos.
- Reportes buffet.

## 14. Menu para tienda

| Grupo | Modulos visibles |
|---|---|
| Operacion | Panel, Operacion Restaurante como Venta / POS, Caja, Pagos, Facturacion |
| Administracion | Dispositivos, Catalogos, Inventario, Reportes |
| Configuracion | Configuracion |
| Seguridad | Seguridad |

Submenus clave:

- Venta rapida.
- POS touch simplificado.
- Scanner.
- Productos.
- Variantes.
- Clientes.
- Caja.
- Pagos.
- Terminales bancarias.
- CFDI.
- Impresoras.
- Cajon de dinero.
- Inventario.
- Reportes de ventas e inventario.

## 15. Recomendaciones de UI/UX

- Usar sidebar colapsable en escritorio y menu inferior o drawer en movil.
- Mantener header con sucursal, terminal, usuario, caja activa, estado de red y alertas.
- POS touch debe tener modo kiosco sin sidebar administrativo.
- KDS debe tener vista tablet horizontal, tarjetas grandes, tiempos visibles y colores por estado.
- Recepcion hotel debe priorizar calendario, tablero de habitaciones y acciones rapidas de check-in/check-out.
- Caja debe mostrar de forma persistente si el turno esta abierto, cerrado, con diferencia o pendiente de cierre.
- Dispositivos deben mostrar conectado, desconectado, error, reintentando y ultimo contacto.
- Terminal bancaria conectada/desconectada debe ser visible antes de cobrar.
- Impresora con error debe ser visible en POS, caja y cocina.
- En celular, las acciones operativas deben reducirse a flujos guiados y botones principales.
- Acciones criticas deben usar confirmacion, motivo y permiso cuando aplique.

## 16. Conclusiones

El menu debe organizar la plataforma por trabajo real: operacion diaria primero, administracion despues, configuracion separada y seguridad al final. La navegacion debe ser modular, sensible al rol y al tipo de negocio.

La base comun debe permitir que restaurante, hotel, buffet y tienda compartan caja, pagos, facturacion, dispositivos, catalogos, reportes, configuracion y seguridad, sin obligarlos a usar las mismas pantallas operativas.

## 17. Pendientes

- Validar con el cliente que tipos de negocio estaran activos en la primera version.
- Definir nombres finales de modulos para usuarios no tecnicos.
- Confirmar roles definitivos por operacion.
- Definir permisos granulares por accion critica.
- Definir si tienda tendra modulo propio o usara POS simplificado.
- Definir si buffet requiere tablero propio o solo configuracion de productos/servicio.
- Confirmar si el modo kiosco POS sera obligatorio desde MVP.
