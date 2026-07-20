# 07. Integraciones de Hardware

## 1. Objetivo del documento

Definir las integraciones de hardware que debe contemplar la nueva plataforma hotel + restaurante + POS, incluyendo terminales bancarias, impresoras, cajon de dinero, servicio local, tarjetas/llaves, cerraduras, biometrico, PIN y dispositivos operativos.

Este documento es una especificacion funcional y tecnica de alto nivel. No incluye codigo, migraciones, librerias, SDKs ni decisiones de proveedor.

## 2. Alcance de integraciones

La plataforma debe soportar hardware local en sucursales y terminales POS sin que el backend en nube dependa directamente de dispositivos fisicos.

| Hardware | Uso | Modulo relacionado | Requiere agente local | Riesgo | Decision pendiente |
|---|---|---|---|---|---|
| Terminal bancaria | Cobro con tarjeta, cancelacion, reembolso, conciliacion | Pagos, Caja, POS, Hotel | Si, salvo API cloud verificable | Alto | Proveedor, marca, modelo, API, flujo de confirmacion |
| Impresora POS termica USB | Ticket, precuenta, caja, recibos | POS, Caja, Facturacion | Si | Alto | Modelo, driver, comandos ESC/POS |
| Impresora compartida Windows | Ticket y documentos locales | POS, Caja | Si | Alto | Nombre compartido, permisos, driver |
| Impresora por red | Ticket, recibos, documentos | POS, Caja, Hotel | Si | Medio | IP, puerto, protocolo |
| Impresora de cocina TCP/IP | Comandas, cancelaciones, copias | Cocina/KDS, POS | Si | Alto | Centros de preparacion, protocolo, modelo |
| Cajon de dinero | Apertura por venta o manual autorizada | Caja, POS | Si | Alto | Interfaz fisica, pulso, caja asociada |
| Encoder de tarjetas | Emitir y reprogramar llaves | Hotel, Control de acceso | Si | Alto | Marca, modelo, SDK, tipo de tarjeta |
| Tarjetas RFID/MIFARE/NFC | Acceso a habitacion y areas | Hotel, Control de acceso | Si | Alto | Tecnologia exacta No verificado |
| Cerraduras electronicas | Acceso por tarjeta/PIN/biometrico | Hotel, Control de acceso | Si, salvo API cloud verificable | Alto | Proveedor, modo online/offline, auditoria |
| Biometrico | Acceso, asistencia, validacion de usuario | Control de acceso, Seguridad | Si, salvo API cloud verificable | Alto | Marca, modelo, tipo de biometria |
| PIN / codigos | Acceso temporal o permanente | Control de acceso, Hotel | No siempre | Medio | Politicas de vigencia e intentos |
| POS Windows | Terminal operativa y caja | POS, Caja, Dispositivos | Puede alojar agente | Alto | Requisitos minimos y permisos |
| Tablet KDS | Pantalla de cocina | Cocina/KDS | No para pantalla; si para impresora local | Medio | Navegador/PWA, red local |
| Celulares / tablets | Meseros, recepcion, limpieza | POS, Hotel, Limpieza | No directo | Medio | PWA, permisos por dispositivo |
| Lector de codigo de barras | Venta rapida, tienda, inventario | POS, Inventario, Tienda | No siempre | Medio | USB/HID/API, formato de codigos |
| Dispositivo administrativo | Panel, reportes, configuracion | Admin, Reportes | No | Bajo | Politicas de sesion y seguridad |

## 3. Principios tecnicos de integracion

- El backend en nube no debe depender directamente de impresoras, cajones, terminales bancarias, encoders, biometricos o cerraduras locales.
- Toda integracion local debe pasar por un servicio local/agente local, salvo que el proveedor ofrezca una API cloud verificable.
- Los dispositivos deben registrarse por tenant, sucursal, terminal POS y tipo de uso.
- Las acciones de hardware deben registrarse como trabajos con estado, no como llamadas invisibles.
- Cada trabajo debe tener auditoria: usuario, terminal, sucursal, fecha, payload minimo, resultado y error si existe.
- Deben existir reintentos controlados, estados visibles y manejo de contingencia.
- El POS, caja, KDS y hotel deben mostrar errores de hardware de forma clara para el usuario.
- Lo que dependa de marca, modelo, proveedor, SDK, protocolo o API real debe marcarse como `No verificado`.
- La comunicacion con el agente local debe ser segura, autenticada y revocable.
- Ningun flujo critico debe asumir que imprimir, abrir cajon, cobrar con terminal o codificar tarjeta siempre sera exitoso.

## 4. Arquitectura propuesta de hardware

### 4.1 Componentes

| Componente | Responsabilidad |
|---|---|
| Backend/API | Crear trabajos, validar permisos, registrar estados, exponer cola y auditoria |
| PWA / Web | Solicitar acciones y mostrar estado de dispositivos/trabajos |
| Servicio local de hardware | Ejecutar acciones fisicas en la sucursal o terminal |
| Dispositivos fisicos | Impresoras, cajon, terminal bancaria, encoder, biometrico, cerraduras |
| Cola de trabajos | Mantener trabajos pendientes, en proceso, exitosos, fallidos o cancelados |
| Auditoria | Registrar acciones, resultados, errores, usuarios y dispositivos |

### 4.2 Flujo general

1. Usuario ejecuta accion en POS, caja, hotel, KDS o administracion.
2. Backend valida permisos, contexto y estado del negocio.
3. Backend crea trabajo de hardware.
4. Agente local consulta o recibe trabajos pendientes.
5. Agente local ejecuta accion contra el dispositivo.
6. Agente reporta resultado al backend.
7. Interfaz muestra estado final o accion requerida.

### 4.3 Regla cloud/local

| Caso | Integracion permitida |
|---|---|
| Hardware local sin API cloud | Siempre via agente local |
| Proveedor con API cloud verificable | Backend puede usar API cloud, dejando auditoria y fallback |
| Dispositivo USB | Via agente local instalado en la terminal |
| Dispositivo TCP/IP local | Via agente local de la red/sucursal |
| Captura manual | Permitida solo con permiso, evidencia y auditoria |

## 5. Servicio local de hardware

El servicio local de hardware es el puente entre la plataforma en nube/PWA y los dispositivos fisicos de la sucursal.

### 5.1 Responsabilidades

| Responsabilidad | Descripcion |
|---|---|
| Pairing | Vincular agente con tenant, sucursal y terminal autorizada |
| Autenticacion | Usar token, credencial o mecanismo seguro revocable |
| Consulta de trabajos | Consultar cola de impresion, cajon, pagos o dispositivos |
| Ejecucion local | Imprimir, abrir cajon, invocar SDK/API local o leer dispositivo |
| Reporte de estado | Enviar estado online/offline, version, errores y ultimo contacto |
| Logs locales | Mantener logs tecnicos para soporte |
| Reintentos | Reintentar trabajos segun regla por tipo de hardware |
| Seguridad | Validar firma/token y no aceptar comandos no autorizados |

### 5.2 Comunicacion con dispositivos

| Dispositivo | Funcion del agente |
|---|---|
| Impresora POS | Enviar ticket, precuenta, apertura/cierre de caja, reimpresion |
| Impresora cocina | Enviar comandas, cancelaciones y copias por centro de preparacion |
| Cajon de dinero | Enviar pulso ESC/POS o comando equivalente |
| Terminal bancaria | Comunicar cobro/cancelacion/reembolso si el proveedor lo permite |
| Encoder de tarjetas | Generar, reprogramar o bloquear tarjeta segun SDK/protocolo |
| Biometrico | Sincronizar usuarios, leer eventos o validar acceso si aplica |
| Cerraduras | Sincronizar permisos o registrar eventos si el proveedor lo permite |

### 5.3 Seguridad del agente

- Debe vincularse mediante token o pairing de dispositivo.
- Debe poder revocarse desde el panel de dispositivos.
- Debe identificar tenant, sucursal, terminal y version.
- No debe ejecutar trabajos de otro tenant o sucursal.
- Debe usar comunicacion cifrada cuando se conecte al backend.
- Debe registrar logs locales sin exponer datos sensibles innecesarios.
- Debe limitar comandos disponibles por permisos y tipo de dispositivo.

### 5.4 Estados del agente

| Estado | Significado |
|---|---|
| Online | Agente conectado y reportando |
| Offline | Agente sin comunicacion reciente |
| Degraded | Agente conectado, pero con uno o mas dispositivos fallando |
| Updating | Agente en actualizacion |
| Disabled | Agente desactivado desde administracion |
| Pairing pending | Agente instalado pero no vinculado |

## 6. Terminales bancarias

### 6.1 Alcance

Las terminales bancarias deben registrarse por sucursal y relacionarse con una terminal POS, caja o punto de cobro.

| Requerimiento | Descripcion |
|---|---|
| Registro por sucursal | Alta de terminal bancaria asociada a tenant y sucursal |
| Relacion con terminal POS | Vincular terminal bancaria a terminal POS o caja |
| Cobro con tarjeta | Iniciar solicitud de cobro desde POS, caja u hotel |
| Pago aprobado | Registrar aprobacion, referencia, autorizacion y asociar a `Payment` |
| Pago rechazado | Registrar rechazo sin cerrar saldo |
| Pago pendiente | Mantener transaccion pendiente para conciliacion |
| Cancelacion | Cancelar transaccion segun regla del proveedor |
| Reembolso | Registrar reembolso total o parcial si aplica |
| Referencia bancaria | Guardar referencia/lote/folio externo cuando exista |
| Codigo de autorizacion | Guardar codigo de autorizacion cuando exista |
| Conciliacion con caja | Asociar pago/transaccion a `CashShift` |
| Relacion con Payment | Cada cobro aprobado debe crear o actualizar `Payment` |
| Relacion con CashShift | Cada pago debe quedar dentro del turno de caja correcto |
| Terminal sin respuesta | Registrar timeout, dejar pendiente o fallido segun regla |
| Cobro manual externo | Permitir captura manual con permiso, referencia y auditoria |

### 6.2 Estados de transaccion

| Estado | Uso |
|---|---|
| pending | Solicitud enviada o capturada sin confirmacion final |
| approved | Pago aprobado por terminal/proveedor |
| rejected | Pago rechazado |
| cancelled | Transaccion cancelada |
| refunded | Pago reembolsado total o parcialmente |
| error | Error tecnico o terminal no disponible |
| manual_confirmed | Usuario registro cobro manual externo con autorizacion |

### 6.3 Reglas

- No se debe cerrar una venta, cuenta o estancia con tarjeta si la transaccion esta rechazada.
- Una transaccion pendiente debe quedar visible para conciliacion.
- Si la terminal no responde, el sistema debe mostrar estado claro y permitir reintento o captura manual autorizada.
- Si el usuario cobra manualmente en una terminal externa, debe capturar monto, referencia, codigo de autorizacion si existe, terminal usada, motivo y evidencia si se define.
- Cancelaciones y reembolsos deben conservar relacion con el pago original.
- Proveedor, marca, modelo, API, SDK, campos exactos, lotes y reglas de cancelacion/reembolso estan `No verificado`.

## 7. Impresoras POS

### 7.1 Tipos soportados

| Tipo | Uso | Requiere agente |
|---|---|---|
| Termica USB | Tickets locales conectados a POS Windows | Si |
| Compartida Windows | Impresora compartida en red Windows | Si |
| Impresora por red | Impresora TCP/IP o similar | Si |

### 7.2 Documentos POS

| Documento | Modulo origen |
|---|---|
| Ticket de venta | POS, venta rapida, tienda |
| Precuenta | Restaurante / mesas |
| Apertura de caja | Caja |
| Movimiento de caja | Caja |
| Cierre de caja | Caja |
| Reimpresion | POS, caja, reportes |
| Recibo de hospedaje | Hotel |
| Cargo a habitacion | Hotel + restaurante |

### 7.3 Reglas

- Toda impresion POS debe crear un trabajo en cola.
- La reimpresion debe quedar auditada.
- El estado de impresora debe ser visible desde POS, caja y dispositivos.
- Deben existir reintentos controlados.
- El error de impresion no debe borrar ni duplicar la venta.
- La impresion debe relacionarse con terminal, sucursal, usuario, documento y dispositivo.
- La impresora puede estar offline, sin papel, con error de driver o inaccesible; detalles exactos dependen de modelo/driver y estan `No verificado`.

## 8. Impresoras de cocina

### 8.1 Alcance

Las impresoras de cocina deben manejar comandas por centros de preparacion.

| Centro de preparacion | Ejemplos de impresion |
|---|---|
| Cocina | Alimentos, cancelaciones, cambios |
| Barra | Bebidas, modificadores, cancelaciones |
| Empaque | Para llevar, delivery, pedidos cerrados |

### 8.2 Documentos de cocina

| Documento | Descripcion |
|---|---|
| Comanda | Items enviados a preparacion |
| Cancelacion | Item u orden cancelada |
| Cambio de comanda | Modificador, nota o cambio relevante |
| Copia de cuenta | Copia operativa si el negocio la requiere |
| Reimpresion de comanda | Reenvio autorizado por error o perdida |

### 8.3 Reglas

- La impresion de cocina debe poder hacerse por TCP/IP u otro protocolo soportado por el agente.
- Cada producto o categoria puede mapearse a un centro de preparacion.
- Si una impresora esta desconectada, el POS y KDS deben mostrar error visible.
- KDS debe seguir operando aunque falle la impresion, marcando el trabajo como fallido o pendiente.
- Deben existir reintentos y opcion de redirigir a otra impresora autorizada.
- Los detalles de protocolo, comandos, caracteres y corte dependen de marca/modelo y estan `No verificado`.

## 9. Cajon de dinero

### 9.1 Alcance

El cajon de dinero debe abrirse desde caja/POS mediante agente local y quedar relacionado con terminal, turno y usuario.

| Caso | Regla |
|---|---|
| Venta en efectivo | Puede abrir cajon al confirmar cobro en efectivo |
| Pago mixto con efectivo | Puede abrir cajon si hay componente efectivo |
| Apertura manual | Requiere permiso y motivo |
| Apertura por retiro/ingreso | Debe asociarse al movimiento de caja |
| Prueba tecnica | Requiere permiso de administracion/dispositivos |

### 9.2 Reglas

- La apertura debe usar pulso ESC/POS o comando equivalente segun hardware.
- La apertura no debe depender de que el ticket se imprima correctamente.
- Debe ser posible abrir cajon aun si la impresion falla, siempre que el cobro/accion lo autorice.
- Toda apertura debe registrar usuario, terminal, sucursal, `CashShift`, motivo y resultado.
- No se debe permitir apertura manual sin permiso.
- El pulso, puerto, interfaz y compatibilidad dependen de cajon/impresora/modelo y estan `No verificado`.

## 10. Tarjetas / llaves de habitacion

### 10.1 Alcance

Las tarjetas o llaves de habitacion deben generarse, reprogramarse, bloquearse y auditarse desde el modulo de hotel/control de acceso.

| Requerimiento | Descripcion |
|---|---|
| Encoder de tarjetas | Dispositivo usado para grabar o reprogramar tarjetas |
| Tecnologia | RFID, MIFARE, NFC u otra tecnologia No verificado |
| Generacion al check-in | Emitir tarjeta al iniciar estancia |
| Vigencia por estancia | Definir inicio/fin de acceso |
| Asignacion a huesped | Asociar tarjeta a huesped principal o acompanante |
| Asignacion a habitacion | Asociar acceso a habitacion asignada |
| Reposicion por perdida | Emitir nueva tarjeta y bloquear anterior |
| Bloqueo en check-out | Desactivar acceso al cerrar estancia |
| Tarjetas maestras | Acceso amplio con permiso especial |
| Tarjetas de limpieza | Acceso por area/horario para limpieza |
| Tarjetas de mantenimiento | Acceso por area/incidencia para mantenimiento |
| Historial de emision | Registrar emision, reprogramacion, bloqueo y reposicion |
| Auditoria | Registrar operador, encoder, tarjeta, habitacion y resultado |

### 10.2 Reglas

- Una tarjeta de huesped debe depender de estancia activa y vigencia.
- El check-out debe bloquear o invalidar accesos activos.
- La reposicion por perdida debe invalidar la tarjeta anterior.
- Las tarjetas maestras requieren permiso alto y auditoria reforzada.
- Marca, modelo, SDK, protocolo, tipo de tarjeta y capacidad offline estan `No verificado`.

## 11. Cerraduras de hotel

### 11.1 Alcance

Las cerraduras electronicas deben integrarse con hotel y control de acceso para habitaciones, areas comunes y areas de empleados.

| Requerimiento | Descripcion |
|---|---|
| Cerraduras electronicas | Dispositivos por habitacion o area |
| Apertura por tarjeta | Acceso mediante tarjeta/llave |
| Apertura por PIN | Acceso por codigo si el hardware lo permite |
| Apertura por biometrico | Solo si el proveedor/hardware lo soporta |
| Vigencia del acceso | Acceso limitado por fecha/hora |
| Acceso por area | Habitaciones, areas comunes, empleados |
| Acceso por horario | Reglas por turno o estancia |
| Habitaciones | Acceso principal de huesped |
| Areas comunes | Accesos compartidos por estancia o rol |
| Areas de empleados | Accesos por rol/area/horario |
| Bloqueo por check-out | Revocar acceso al cerrar estancia |
| Auditoria de accesos | Registrar eventos si el proveedor lo permite |

### 11.2 Reglas

- Acceso de huesped debe depender de estancia activa.
- Acceso de empleado debe depender de usuario, rol, area y horario.
- Check-out debe bloquear accesos vencidos.
- Debe contemplarse modo offline si las cerraduras no dependen de internet.
- Proveedor, modelo, protocolo, sincronizacion, auditoria real y eventos disponibles estan `No verificado`.

## 12. Biometrico

### 12.1 Alcance

El biometrico puede usarse para control de acceso, acceso administrativo o asistencia si el dispositivo lo permite.

| Requerimiento | Descripcion |
|---|---|
| Registro de huella | Enrolamiento segun dispositivo |
| Registro de rostro | Enrolamiento si aplica |
| PIN segun dispositivo | Alternativa o complemento segun equipo |
| Acceso de empleados | Validacion para areas o acciones |
| Acceso administrativo | Acceso a areas administrativas o funciones criticas |
| Control de asistencia | Entrada/salida de personal si aplica |
| Permisos por rol | Relacion con rol y permisos |
| Accesos por area | Permitir o negar area especifica |
| Logs de entrada | Registrar intentos permitidos/denegados si aplica |
| Integracion con usuarios | Asociar plantilla/identificador biometrico a usuario |

### 12.2 Reglas

- El biometrico no debe reemplazar permisos del sistema; debe complementarlos.
- Debe existir revocacion cuando el usuario se desactive.
- Debe registrarse evento de acceso o intento cuando el hardware lo permita.
- Huella, rostro, PIN, plantillas, SDK, API y eventos disponibles dependen del equipo real y estan `No verificado`.

## 13. PIN y accesos temporales

### 13.1 Alcance

Los PIN o codigos de acceso deben servir como mecanismo configurable para empleados, huespedes o accesos temporales.

| Requerimiento | Descripcion |
|---|---|
| PIN para empleados | Acceso por usuario/rol/area |
| PIN para huespedes | Acceso por estancia activa si aplica |
| PIN temporal | Codigo con vigencia corta |
| Vigencia | Fecha/hora de inicio y fin |
| Revocacion | Bloqueo manual o automatico |
| Auditoria de intentos | Registro de intentos permitidos y fallidos |
| Bloqueo por intentos fallidos | Politica contra fuerza bruta |
| Permisos por area | PIN limitado por habitacion, area o rol |

### 13.2 Reglas

- Un PIN debe tener propietario, alcance y vigencia.
- PIN de huesped debe expirar al check-out.
- PIN temporal debe tener expiracion obligatoria.
- Intentos fallidos deben contarse y poder bloquear acceso.
- Si el PIN depende de cerradura o biometrico real, compatibilidad y sincronizacion estan `No verificado`.

## 14. Dispositivos operativos

### 14.1 Tipos

| Dispositivo | Uso |
|---|---|
| POS Windows | Venta, caja, impresion, agente local |
| Tablets KDS | Cocina, barra, empaque |
| Celulares | Meseros, gerentes, limpieza, mantenimiento |
| Tablets de meseros | Toma de ordenes, mesas, precuenta |
| Pantallas de cocina | KDS fijo |
| Lector de codigo de barras | Venta rapida, tienda, inventario |
| Scanner | Productos, codigos, inventario |
| Dispositivo de caja | Caja, cobros, cortes |
| Dispositivo administrativo | Configuracion, reportes, auditoria |

### 14.2 Registro y permisos

| Requerimiento | Descripcion |
|---|---|
| Registro | Alta de dispositivo por tenant/sucursal |
| Pairing | Vinculacion mediante codigo, token o autorizacion |
| Permisos por dispositivo | Limitar uso a POS, KDS, caja, hotel o admin |
| Estado | Online, offline, desactivado, pendiente |
| Ultimo contacto | Registrar fecha/hora de actividad |
| Revocacion | Desactivar dispositivo perdido o no autorizado |
| Auditoria | Registrar acciones realizadas desde el dispositivo |

## 15. Cola de trabajos de hardware

La cola de trabajos debe ser el mecanismo comun para imprimir, abrir cajon, ejecutar comandos de terminal bancaria cuando aplique, codificar tarjetas y sincronizar dispositivos.

| Tipo de trabajo | Origen | Ejecuta | Resultado esperado |
|---|---|---|---|
| print_pos_ticket | POS/Caja/Reportes | Agente local | Ticket impreso o error |
| print_precheck | POS mesas | Agente local | Precuenta impresa |
| print_cash_open | Caja | Agente local | Comprobante apertura |
| print_cash_move | Caja | Agente local | Comprobante movimiento |
| print_cash_close | Caja | Agente local | Comprobante cierre |
| print_kitchen_order | POS/KDS | Agente local | Comanda impresa |
| open_cash_drawer | Caja/POS | Agente local | Cajon abierto o error |
| bank_charge | Pagos | Agente/proveedor | Transaccion aprobada/rechazada/pendiente |
| bank_refund | Pagos | Agente/proveedor | Reembolso registrado |
| encode_room_key | Hotel | Agente local | Tarjeta emitida |
| block_room_key | Hotel | Agente/proveedor | Tarjeta bloqueada |
| sync_lock_access | Control de acceso | Agente/proveedor | Permisos sincronizados |
| sync_biometric_user | Control de acceso | Agente/proveedor | Usuario sincronizado |

Campos minimos de un trabajo:

- Tenant.
- Sucursal.
- Terminal o dispositivo objetivo.
- Usuario solicitante.
- Tipo de trabajo.
- Entidad origen: orden, pago, caja, estancia, tarjeta, acceso.
- Prioridad.
- Estado.
- Intentos.
- Error tecnico.
- Resultado.
- Fechas de creacion, inicio y finalizacion.

## 16. Estados, errores y reintentos

| Proceso | Estado inicial | Estado exitoso | Estado fallido | Reintento | Auditoria |
|---|---|---|---|---|---|
| Cobro terminal bancaria | pending | approved | rejected/error | Si, si no hay respuesta final | Usuario, terminal, Payment, CashShift, referencia |
| Cancelacion bancaria | pending_cancel | cancelled | cancel_failed | Segun proveedor | Usuario, pago original, motivo |
| Reembolso bancario | pending_refund | refunded | refund_failed | Segun proveedor | Usuario, pago original, monto |
| Impresion POS | queued | printed | print_failed | Si | Usuario, documento, impresora, terminal |
| Impresion cocina | queued | printed | print_failed | Si | Orden, centro, impresora, usuario |
| Apertura cajon | queued | opened | open_failed | Limitado | Usuario, CashShift, terminal, motivo |
| Emision tarjeta | queued | encoded | encode_failed | Si | Huesped, estancia, encoder, operador |
| Bloqueo tarjeta | queued | blocked | block_failed | Si | Estancia, tarjeta, operador |
| Sincronizacion cerradura | queued | synced | sync_failed | Si | Area/habitacion, cerradura, regla |
| Biometrico | queued | synced | sync_failed | Si | Usuario, dispositivo, operador |
| PIN temporal | active_pending | active | failed/expired | No siempre | Usuario/huesped, area, vigencia |

Estados comunes:

- queued.
- claimed.
- processing.
- succeeded.
- failed.
- retrying.
- cancelled.
- expired.
- manual_resolved.

Errores comunes:

- Dispositivo offline.
- Agente offline.
- Timeout.
- Permiso denegado.
- Driver/protocolo no disponible.
- Papel agotado o impresora con error.
- Terminal bancaria sin respuesta.
- Proveedor externo no disponible.
- SDK/API no configurado.
- Token/pairing invalido.

## 17. Seguridad y auditoria

### 17.1 Seguridad

- El agente local debe autenticarse contra backend.
- Los tokens deben ser revocables.
- Un agente no debe ejecutar trabajos fuera de su tenant/sucursal autorizada.
- Las acciones criticas requieren permisos: abrir cajon, reembolsar, cancelar, emitir tarjeta maestra, bloquear acceso, configurar terminal bancaria.
- Los datos sensibles de pagos, tarjetas, biometricos y accesos deben tratarse con minimo privilegio.
- No se debe almacenar informacion bancaria sensible innecesaria.
- La informacion biometrica debe manejarse segun capacidades y obligaciones legales; proveedor y modelo de datos estan `No verificado`.

### 17.2 Auditoria

| Evento | Datos minimos |
|---|---|
| Registro de dispositivo | Usuario, sucursal, tipo, identificador, fecha |
| Pairing de agente | Usuario, token/pairing, terminal, resultado |
| Impresion | Documento, impresora, usuario, estado, error |
| Apertura de cajon | Usuario, CashShift, terminal, motivo, resultado |
| Cobro terminal bancaria | Payment, CashShift, referencia, estado, usuario |
| Cobro manual externo | Usuario, referencia, monto, motivo, evidencia si aplica |
| Emision de tarjeta | Huesped, estancia, habitacion, encoder, operador |
| Bloqueo de tarjeta | Tarjeta, estancia, usuario, motivo |
| Acceso por cerradura | Area/habitacion, usuario/huesped, permitido/denegado |
| Biometrico | Usuario, dispositivo, evento, resultado |
| PIN | Usuario/huesped, area, intento, resultado |
| Error de hardware | Dispositivo, agente, codigo/mensaje, accion tomada |

## 18. Riesgos tecnicos

| Riesgo | Impacto | Mitigacion |
|---|---|---|
| Proveedor bancario sin API clara | Retrasa cobros integrados | Confirmar proveedor antes de programar |
| Terminal no responde | Pagos duplicados o pendientes | Estado pending, conciliacion y captura manual autorizada |
| Impresion directa desde nube | Falla por red local/driver | Usar agente local y cola |
| Cajon ligado al ticket | Caja no abre si falla impresion | Separar trabajo de apertura de trabajo de impresion |
| Driver Windows inestable | Tickets fallidos | Agente con logs, reintentos y pruebas |
| Cocina sin impresora | Comandas perdidas | KDS como respaldo y cola con reintentos |
| Encoder no documentado | Bloquea tarjetas hotel | Definir marca/modelo/SDK |
| Cerraduras offline | Accesos no sincronizados | Definir modo offline y proceso de contingencia |
| Biometrico propietario | Integracion costosa | Validar SDK/API antes de alcance |
| Agente comprometido | Riesgo operativo | Pairing, tokens revocables, permisos limitados |
| Falta de auditoria | Imposible investigar incidentes | Auditar todos los trabajos y acciones criticas |
| Multi-sucursal sin scoping | Dispositivos cruzados | Tenant/sucursal/terminal obligatorios |

## 19. Decisiones pendientes con proveedores

- Marca y modelo de terminal bancaria.
- Tipo de integracion de terminal bancaria: API cloud, SDK local, agente local, archivo de conciliacion o captura manual.
- Campos disponibles de terminal bancaria: referencia, autorizacion, lote, voucher, estado y cancelacion.
- Reglas de cancelacion y reembolso de la terminal bancaria.
- Marca y modelo de impresoras POS.
- Si las impresoras POS seran USB, compartidas Windows, TCP/IP o mixtas.
- Marca y modelo de impresoras de cocina.
- Protocolo de impresion de cocina: TCP/IP, ESC/POS u otro.
- Tipo de cajon de dinero y como recibe el pulso.
- Si el cajon depende de impresora o dispositivo dedicado.
- Marca y modelo del encoder de tarjetas.
- Tipo de tarjeta: RFID, MIFARE, NFC u otra.
- Marca, modelo y protocolo de cerraduras.
- Si las cerraduras trabajan online, offline o mixto.
- Si las cerraduras entregan auditoria de accesos.
- Marca y modelo del biometrico.
- Tipo de biometria: huella, rostro, PIN u otro.
- Si el biometrico soporta API, SDK o exportacion de eventos.
- Si el servicio local se instalara por sucursal o por terminal POS.
- Requisitos de sistema operativo para el agente local.
- Si el proveedor ofrece API cloud verificable para evitar agente local en algun caso.

## 20. Conclusiones

La plataforma debe tratar el hardware como una capa local desacoplada, no como una dependencia directa del backend en nube. El patron recomendado es backend/API + cola de trabajos + agente local + dispositivo fisico, con excepcion solo cuando exista una API cloud verificable del proveedor.

Las integraciones mas sensibles son terminal bancaria, impresion, cajon de dinero, encoder de tarjetas, cerraduras y biometrico. Todas deben tener estados, reintentos, auditoria, permisos y decisiones de proveedor antes de iniciar implementacion.

La separacion entre trabajo de impresion, apertura de cajon, cobro, emision de tarjeta y sincronizacion de accesos evita que un fallo de hardware bloquee o corrompa la operacion principal.
