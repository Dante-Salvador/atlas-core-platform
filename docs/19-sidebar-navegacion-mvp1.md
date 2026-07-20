# 19. Sidebar y Navegacion MVP 1

> **Decision vigente (2026-07-12).** La futura navegacion se renderizara con
> Blade. Las referencias Vue/Inertia de este documento son historicas. Este
> cambio no autoriza implementar el sidebar ni rutas de modulos; durante la
> preparacion solo existe un panel Blade temporal de validacion de sesion.

## 1. Objetivo

Definir la navegacion real por rol para Atlas Core MVP 1, con un sidebar simple, operativo y sensible a permisos. El sistema no debe mostrar todos los modulos a todos los usuarios.

MVP 1 corresponde a DA POS reconstruido funcionalmente con arquitectura nueva + hotel basico integrado. DA POS queda solo como referencia funcional; Atlas Core no debe copiar su arquitectura vieja.

Este documento es funcional y de UX. No autoriza codigo, migraciones, base de datos, pantallas ni implementacion.

Nota vigente: la navegacion ya esta definida documentalmente, pero no se implementa todavia. Cuando sea autorizada se construira con Blade y permisos resueltos por backend; el panel temporal actual no incorpora sidebar.

## 2. Principios

- UI visible en espanol.
- Codigo, rutas internas, APIs, carpetas, modelos y nombres tecnicos en ingles.
- Sidebar colapsable.
- Menus ocultos por rol, permiso y estado operativo.
- Acciones sensibles protegidas por permiso y/o PIN.
- El panel no reemplaza reportes.
- Usuarios operativos ven solo lo necesario para trabajar.
- Administracion, configuracion, seguridad y reportes completos no deben aparecer a cajero ni mesero.
- El estado de caja, mesa, habitacion, orden, folio, KDS e impresion puede cambiar la pantalla inicial o las acciones disponibles.

## 3. Roles MVP 1

Roles minimos:

- SuperAdmin
- Admin
- Gerente
- Cajero
- Mesero
- Recepcion
- Cocina/KDS
- Limpieza
- Mantenimiento
- Auditor/Contador
- Soporte tecnico

## 4. Pantalla inicial por rol

- SuperAdmin: Panel.
- Admin: Panel.
- Gerente: Panel.
- Cajero sin caja abierta: Abrir caja.
- Cajero con caja abierta: Caja / Turno activo o Cobro rapido.
- Mesero: Pisos / Mesas.
- Recepcion: Hotel / Habitaciones.
- Cocina/KDS: KDS.
- Limpieza: Habitaciones asignadas.
- Mantenimiento: Incidencias.
- Auditor/Contador: Reportes.
- Soporte tecnico: Configuracion tecnica.

## 5. Navegacion por rol

### Cajero

Si no hay caja abierta, la pantalla inicial debe ser Abrir caja.

Menu visible:

- Caja
  - Abrir caja
  - Turno activo
  - Cobro rapido
  - Mesas activas / cuentas abiertas
  - Movimientos
  - Cierre de caja
- Pisos / Mesas
  - Ver mesas
  - Abrir cuenta
  - Cobrar cuenta
  - Precuenta
- Hotel
  - Habitaciones
  - Reservas basicas
  - Check-in
  - Check-out
  - Folios / cargos
- Reimpresiones
  - Tickets
  - Precuentas
  - Cortes

Ocultar:

- Productos.
- Configuracion.
- Seguridad.
- Permisos.
- Ajustes criticos.
- Reportes administrativos completos.

### Mesero

Pantalla inicial: Pisos / Mesas.

Menu visible:

- Pisos / Mesas
  - Ver pisos
  - Ver mesas
  - Abrir mesa
  - Agregar productos
  - Enviar comanda
  - Imprimir precuenta
  - Solicitar cobro
- Reimpresiones
  - Precuenta
  - Ticket, solo si tiene permiso

Regla: el mesero no debe ver el modulo completo de hotel. Si necesita cargar consumo a habitacion, debe hacerlo desde el flujo de orden con permiso especifico, sin ver reservas ni folios completos.

Ocultar:

- Caja.
- Cierre.
- Movimientos.
- Productos.
- Configuracion.
- Seguridad.
- Reportes administrativos.
- Hotel completo.

### Recepcion / Hotel

Pantalla inicial: Hotel / Habitaciones.

Menu visible:

- Hotel
  - Habitaciones
  - Reservas
  - Calendario
  - Huespedes
  - Check-in
  - Check-out
  - Folios / cargos
  - Corte hotelero
- Caja, si tiene permiso
  - Cobro hotelero
  - Pagos
  - Anticipos
- Reimpresiones
  - Folio
  - Ticket de hospedaje
  - Corte hotelero

Ocultar salvo permiso:

- POS restaurante completo.
- Productos.
- KDS.
- Seguridad.
- Configuracion critica.

### Gerente

Pantalla inicial: Panel.

Menu visible:

- Panel.
- Caja.
- Pisos / Mesas.
- Hotel.
- Cocina / KDS.
- Productos.
- Inventario basico.
- Reportes.
- Configuracion operativa.
- Reimpresiones.

Puede:

- Autorizar descuentos.
- Autorizar cortesias.
- Autorizar salida anticipada.
- Autorizar cancelaciones.
- Ver reportes.
- Cambiar precios, habitaciones o productos si tiene permiso.
- Revisar caja y cortes.

### Admin / SuperAdmin

Pantalla inicial: Panel.

Menu visible: todo el sistema.

Incluye:

- Panel.
- Caja.
- Pisos / Mesas.
- Hotel.
- Cocina / KDS.
- Productos.
- Inventario.
- Reportes.
- Configuracion.
- Seguridad.
- Auditoria.

### Cocina / KDS

Pantalla inicial: KDS.

Menu visible:

- KDS
  - Pedidos pendientes
  - En preparacion
  - Listos
  - Cancelaciones
  - Historial basico

Ocultar:

- Caja.
- Hotel.
- Productos.
- Reportes financieros.
- Seguridad.

### Limpieza

Pantalla inicial: Habitaciones asignadas.

Menu visible:

- Hotel
  - Habitaciones por limpiar
  - Estado de limpieza
  - Reportar incidencia

Ocultar:

- Caja.
- POS.
- Pagos.
- Reportes financieros.

### Mantenimiento

Pantalla inicial: Incidencias.

Menu visible:

- Hotel
  - Incidencias
  - Habitaciones bloqueadas
  - Cambiar estado de mantenimiento

Ocultar:

- Caja.
- POS.
- Pagos.

### Auditor / Contador

Pantalla inicial: Reportes.

Menu visible:

- Reportes
  - Ventas
  - Caja
  - Pagos
  - Hotel
  - Auditoria
- Reimpresiones, solo lectura si aplica.

Ocultar:

- POS operativo.
- Caja operativa.
- Cambios de configuracion.

### Soporte tecnico

Pantalla inicial: Configuracion tecnica.

Menu visible:

- Dispositivos.
- Impresoras.
- Agente local.
- Logs tecnicos.
- Estado del sistema.

Regla: sin acceso a modificar ventas, caja, pagos u hotel operativo salvo permiso explicito.

## 6. Tabla 1: Navegacion por rol

| Rol | Pantalla inicial | Menus visibles | Menus ocultos | Observaciones |
|---|---|---|---|---|
| SuperAdmin | Panel | Todo el sistema | Ninguno por defecto | Acceso total; acciones sensibles deben seguir auditadas |
| Admin | Panel | Panel, Caja, Pisos/Mesas, Hotel, KDS, Productos, Inventario, Reportes, Configuracion, Seguridad, Auditoria | Ninguno por defecto | Puede administrar operacion y configuracion |
| Gerente | Panel | Panel, Caja, Pisos/Mesas, Hotel, KDS, Productos, Inventario basico, Reportes, Configuracion operativa, Reimpresiones | Seguridad avanzada, ajustes tecnicos criticos salvo permiso | Rol autorizador operativo |
| Cajero | Abrir caja si no hay caja; Turno activo si ya hay caja | Caja, Pisos/Mesas, Hotel basico, Reimpresiones | Productos, Configuracion, Seguridad, Permisos, Reportes administrativos completos | Sidebar debe priorizar cobro y caja |
| Mesero | Pisos / Mesas | Pisos/Mesas, Reimpresiones limitadas | Caja, Cierre, Movimientos, Productos, Configuracion, Seguridad, Reportes, Hotel completo | Cargo a habitacion solo desde orden y con permiso |
| Recepcion | Hotel / Habitaciones | Hotel, Caja hotelera si tiene permiso, Reimpresiones hoteleras | POS completo, Productos, KDS, Seguridad, Configuracion critica | Flujo centrado en reservas, estancias y folios |
| Cocina/KDS | KDS | KDS | Caja, Hotel, Productos, Reportes financieros, Seguridad | Interfaz de preparacion, no administrativa |
| Limpieza | Habitaciones asignadas | Hotel: limpieza e incidencias | Caja, POS, Pagos, Reportes financieros | Solo estados de limpieza e incidencias |
| Mantenimiento | Incidencias | Hotel: incidencias, habitaciones bloqueadas, mantenimiento | Caja, POS, Pagos | Solo mantenimiento operativo |
| Auditor/Contador | Reportes | Reportes, Auditoria, Reimpresiones de solo lectura | POS operativo, Caja operativa, Cambios de configuracion | Consulta y auditoria, no operacion diaria |
| Soporte tecnico | Configuracion tecnica | Dispositivos, Impresoras, Agente local, Logs, Estado del sistema | Ventas, Caja, Pagos, Hotel operativo salvo permiso | Soporte sin alterar transacciones |

## 7. Tabla 2: Acciones, permisos y PIN

| Rol | Accion | Permitida | Requiere PIN | Requiere permiso | Observaciones |
|---|---|---:|---:|---:|---|
| Cajero | Abrir caja | Si | No | Si | Solo terminal/sucursal asignada |
| Cajero | Registrar cobro efectivo | Si | No | Si | Requiere caja activa |
| Cajero | Registrar tarjeta manual | Si | No | Si | Requiere referencia/autorizacion |
| Cajero | Cobro mixto | Si | No | Si | Totales deben cuadrar |
| Cajero | Retiro de caja | Si | Si | Si | Accion sensible |
| Cajero | Ajuste de caja | Si | Si | Si | Debe auditar motivo |
| Cajero | Cerrar caja con diferencia | Si | Si | Si | Requiere autorizacion |
| Cajero | Reimprimir ticket/precuenta/corte | Si | Segun politica | Si | Toda reimpresion auditada |
| Cajero | Administrar productos | No | No | No | Oculto |
| Mesero | Abrir mesa | Si | No | Si | Segun piso asignado |
| Mesero | Agregar productos | Si | No | Si | Antes de cobro |
| Mesero | Enviar comanda | Si | No | Si | Genera KDS/comanda |
| Mesero | Imprimir precuenta | Si | No | Si | No equivale a ticket final |
| Mesero | Solicitar cobro | Si | No | Si | Cajero completa el cobro |
| Mesero | Cancelar item enviado | Limitada | Si | Si | Requiere autorizacion |
| Mesero | Cargar consumo a habitacion | Limitada | Segun politica | Si | Sin acceso a hotel completo |
| Recepcion | Crear reserva | Si | No | Si | Hotel MVP 1 |
| Recepcion | Registrar anticipo | Si | No | Si | Si opera caja hotelera |
| Recepcion | Check-in | Si | No | Si | Requiere habitacion disponible |
| Recepcion | Check-out | Si | No | Si | Debe validar saldo |
| Recepcion | Aplicar cortesia | Limitada | Si | Si | Requiere autorizador |
| Recepcion | Salida anticipada con excepcion | Limitada | Si | Si | Por defecto cobra completo |
| Recepcion | Anular cargo a habitacion | Limitada | Si | Si | Accion auditada |
| Gerente | Autorizar descuento global | Si | Si | Si | Motivo obligatorio |
| Gerente | Autorizar descuento por item | Si | Si | Si | Colaborador/asociado |
| Gerente | Autorizar cancelacion | Si | Si | Si | Debe afectar totales/KDS segun regla |
| Gerente | Ver reportes | Si | No | Si | Operativos y administrativos permitidos |
| Admin | Gestionar usuarios/roles | Si | Si | Si | Seguridad y auditoria |
| Admin | Configuracion critica | Si | Si | Si | No visible a roles operativos |
| SuperAdmin | Acceso total | Si | Segun politica | Si | Toda accion sensible se audita |
| Cocina/KDS | Cambiar estado de pedido | Si | No | Si | Pendiente, en preparacion, listo |
| Cocina/KDS | Ver reportes financieros | No | No | No | Oculto |
| Limpieza | Cambiar estado de limpieza | Si | No | Si | Solo habitaciones asignadas |
| Mantenimiento | Cambiar estado de mantenimiento | Si | Segun criticidad | Si | Habitacion bloqueada/liberada |
| Auditor/Contador | Ver reportes | Si | No | Si | Solo lectura |
| Auditor/Contador | Modificar ventas/caja | No | No | No | Oculto |
| Soporte tecnico | Configurar impresora/agente | Si | Si | Si | Sin modificar transacciones |
| Soporte tecnico | Modificar ventas/caja | No | No | No | Solo permiso explicito excepcional |

## 8. Tabla 3: Menus y submenus MVP 1

| Menu | Submenu | Pantalla | Rol principal | MVP 1/MVP 2/Futuro |
|---|---|---|---|---|
| Panel | Resumen operativo | Panel | Admin, SuperAdmin, Gerente | MVP 1 |
| Caja | Abrir caja | Apertura de caja | Cajero | MVP 1 |
| Caja | Turno activo | Turno activo | Cajero | MVP 1 |
| Caja | Cobro rapido | Venta/cobro rapido | Cajero | MVP 1 |
| Caja | Mesas activas / cuentas abiertas | Cuentas abiertas | Cajero | MVP 1 |
| Caja | Movimientos | Ingresos, retiros, ajustes | Cajero, Gerente | MVP 1 |
| Caja | Cierre de caja | Cierre | Cajero, Gerente | MVP 1 |
| Pisos / Mesas | Ver pisos | Piso operativo | Mesero | MVP 1 |
| Pisos / Mesas | Ver mesas | Mesas | Mesero, Cajero | MVP 1 |
| Pisos / Mesas | Abrir mesa | Orden de mesa | Mesero | MVP 1 |
| Pisos / Mesas | Agregar productos | Orden | Mesero | MVP 1 |
| Pisos / Mesas | Enviar comanda | Comanda/KDS | Mesero | MVP 1 |
| Pisos / Mesas | Precuenta | Precuenta | Mesero, Cajero | MVP 1 |
| Pisos / Mesas | Cobrar cuenta | Cobro de orden | Cajero | MVP 1 |
| Hotel | Habitaciones | Estado de habitaciones | Recepcion | MVP 1 |
| Hotel | Reservas | Reservas | Recepcion | MVP 1 |
| Hotel | Calendario | Calendario hotelero | Recepcion | MVP 1 |
| Hotel | Huespedes | Huespedes | Recepcion | MVP 1 |
| Hotel | Check-in | Check-in | Recepcion | MVP 1 |
| Hotel | Check-out | Check-out | Recepcion | MVP 1 |
| Hotel | Folios / cargos | Folio hotelero | Recepcion | MVP 1 |
| Hotel | Corte hotelero | Corte/reporte hotel | Recepcion, Gerente | MVP 1 |
| KDS | Pedidos pendientes | KDS pendientes | Cocina/KDS | MVP 1 |
| KDS | En preparacion | KDS preparacion | Cocina/KDS | MVP 1 |
| KDS | Listos | KDS listos | Cocina/KDS | MVP 1 |
| KDS | Cancelaciones | KDS cancelaciones | Cocina/KDS | MVP 1 |
| KDS | Historial basico | Historial KDS | Cocina/KDS | MVP 1 |
| Productos | Productos | Catalogo productos | Gerente, Admin | MVP 1 |
| Productos | Categorias | Categorias | Gerente, Admin | MVP 1 |
| Productos | Variantes | Variantes | Gerente, Admin | MVP 1 |
| Productos | Modificadores | Modificadores | Gerente, Admin | MVP 1 |
| Inventario | Existencias | Inventario basico | Gerente, Admin | MVP 1 |
| Inventario | Ajustes | Ajuste basico | Gerente, Admin | MVP 1 |
| Reportes | Ventas | Reporte ventas | Gerente, Auditor/Contador | MVP 1 |
| Reportes | Caja | Reporte caja | Gerente, Auditor/Contador | MVP 1 |
| Reportes | Pagos | Reporte pagos | Gerente, Auditor/Contador | MVP 1 |
| Reportes | Hotel | Reporte hotel | Gerente, Auditor/Contador | MVP 1 |
| Reportes | Auditoria | Auditoria | Auditor/Contador, Admin | MVP 1 |
| Configuracion | Operativa | Ajustes operativos | Gerente, Admin | MVP 1 |
| Configuracion | Dispositivos | Dispositivos | Soporte tecnico, Admin | MVP 1 |
| Configuracion | Impresoras | Impresoras | Soporte tecnico, Admin | MVP 1 |
| Configuracion | Agente local | Agente local | Soporte tecnico, Admin | MVP 1 |
| Seguridad | Usuarios | Usuarios | Admin, SuperAdmin | MVP 1 |
| Seguridad | Roles | Roles | Admin, SuperAdmin | MVP 1 |
| Seguridad | Permisos | Permisos | Admin, SuperAdmin | MVP 1 |
| Auditoria | Logs | Auditoria | Admin, Auditor/Contador | MVP 1 |
| Reimpresiones | Tickets | Reimpresion ticket | Cajero | MVP 1 |
| Reimpresiones | Precuentas | Reimpresion precuenta | Cajero, Mesero | MVP 1 |
| Reimpresiones | Cortes | Reimpresion corte | Cajero, Gerente | MVP 1 |
| Reimpresiones | Folio | Reimpresion folio | Recepcion | MVP 1 |
| Configuracion avanzada | Multiempresa real | Administracion multiempresa | SuperAdmin | MVP 3/Futuro |
| Integraciones | PAC/banco/cerraduras | Integraciones externas | Admin, Soporte tecnico | MVP 3/Futuro |

## 9. Tabla 4: Estados operativos y pantalla inicial

| Estado operativo | Usuario | Pantalla que debe abrir | Motivo |
|---|---|---|---|
| Sin caja abierta | Cajero | Abrir caja | No puede cobrar ni mover efectivo sin turno activo |
| Caja abierta | Cajero | Turno activo / Cobro rapido | Debe operar cobros y movimientos |
| Mesa abierta pendiente | Mesero | Pisos / Mesas | Debe continuar ordenes activas |
| Mesa lista para cobro | Cajero | Mesas activas / cuentas abiertas | Debe cobrar o emitir precuenta/ticket |
| Orden con split activo | Cajero | Cobro parcial / split | Evita cobro completo por error |
| Habitacion disponible | Recepcion | Hotel / Habitaciones | Puede reservar o hacer check-in |
| Reserva con anticipo | Recepcion | Reservas / Folio | Debe controlar saldo y politica |
| Estancia activa | Recepcion | Folios / cargos | Debe cargar, cobrar o liquidar |
| Check-out pendiente de saldo | Recepcion | Check-out / Folio | Debe validar cargos pendientes |
| Pedidos pendientes | Cocina/KDS | KDS pendientes | Debe iniciar preparacion |
| Habitaciones por limpiar | Limpieza | Habitaciones asignadas | Debe actualizar estado de limpieza |
| Incidencia abierta | Mantenimiento | Incidencias | Debe atender bloqueo o reparacion |
| Cierre con diferencia | Gerente | Caja / Cierre | Debe autorizar o revisar diferencia |
| Revision contable | Auditor/Contador | Reportes | Debe consultar informacion sin operar |
| Falla de impresora/agente | Soporte tecnico | Configuracion tecnica | Debe revisar dispositivo o cola |

## 10. Reglas responsive y touch

- Sidebar colapsable en desktop y ocultable en tablet/movil.
- Acciones frecuentes deben estar a un toque desde la pantalla inicial del rol.
- Cajero debe tener botones grandes para abrir caja, cobro rapido, mesas activas, movimientos y cierre.
- Mesero debe tener navegacion visual por pisos/mesas, no menus administrativos.
- Recepcion debe ver habitaciones, reservas y folios como accesos primarios.
- Cocina/KDS debe operar en pantalla full-screen o sidebar minimo.
- Limpieza y mantenimiento deben ver listas simples, con estados claros y botones grandes.
- Reportes y administracion pueden usar vistas mas densas, pero no deben aparecer en roles operativos sin permiso.

## 11. Modulos administrativos ocultos a cajero y mesero

No deben aparecer a cajero ni mesero salvo permiso explicito:

- Seguridad.
- Usuarios.
- Roles.
- Permisos.
- Configuracion critica.
- Ajustes fiscales.
- Dispositivos e impresoras como configuracion.
- Productos completos.
- Inventario administrativo.
- Auditoria.
- Reportes administrativos completos.
- Integraciones externas.

## 12. Relacion con permisos y PIN

El sidebar decide visibilidad; los permisos deciden acceso; el PIN/autorizador decide si una accion sensible puede ejecutarse.

Reglas:

- Si un usuario no tiene permiso, el menu se oculta.
- Si un usuario tiene permiso limitado, puede ver solo la accion puntual.
- PIN no reemplaza permiso.
- Toda accion sensible debe auditar usuario, fecha, motivo y autorizador cuando aplique.
- Reimpresiones deben registrar origen, documento, usuario y motivo cuando aplique.
- Descuentos, cancelaciones, cortesias, retiros, ajustes y diferencias requieren permiso y/o PIN segun politica.

## 13. Conclusion

La navegacion MVP 1 de Atlas Core debe ser simple para operacion diaria y completa solo para roles administrativos. Cajero, mesero, recepcion, cocina, limpieza y mantenimiento deben ver flujos directos; gerente, admin, superadmin y auditor deben ver herramientas de supervision, configuracion o consulta segun permisos.

No se debe implementar codigo todavia. Este documento solo define reglas de navegacion, visibilidad y permisos para el futuro sidebar.

La navegacion aqui definida no debe convertirse en pantallas, rutas, componentes Vue/Inertia ni controladores hasta completar la auditoria del modelo fisico MySQL, aprobar migraciones y habilitar formalmente el desarrollo por modulos.
