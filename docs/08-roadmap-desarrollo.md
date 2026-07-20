# 08. Roadmap de Desarrollo

## 1. Objetivo del documento

Organizar el desarrollo de la nueva plataforma hotel + restaurante + POS por fases, con dependencias claras, entregables verificables y criterios de aceptacion.

Este roadmap asume una plataforma nueva, separada del Laravel actual, construida con Laravel nuevo cuando sea autorizado, MySQL inicial portable a PostgreSQL futuro, arquitectura modular por dominios, API-first, PWA touch, multi-tenant, multi-sucursal, multi-terminal, caja por turno, integraciones de hardware desacopladas y auditoria desde el inicio.

Nota de actualizacion de motor y alcance: MVP 1 usa MySQL por disponibilidad/costo inicial y debe evitar dependencia fuerte de MySQL o PostgreSQL. PostgreSQL queda como migracion futura. El alcance operativo vigente de MVP 1 debe leerse desde los documentos 14 y 16, una vez aprobados por el usuario: DA POS actual reconstruido funcionalmente con arquitectura nueva + hotel basico integrado.

El sistema actual no se modifica. Solo se usa como referencia funcional para validar reglas de negocio, flujos operativos y reportes.

## 2. Principios del roadmap

- No empezar por POS visual ni hotel visual sin antes construir tenant, sucursal, terminal, usuario, roles/permisos, dispositivos, caja/turnos, catalogos base y API base.
- Construir primero la base multi-tenant y multi-sucursal; corregir eso despues es caro y riesgoso.
- Mantener separacion por dominios: Identity, Tenant, Branch, Device, Catalog, Sales, Payments, Cash, Fulfillment, Hospitality, Inventory, Reporting, Printing, Fiscal y Access Control.
- API-first: cada flujo critico debe tener contrato API antes o junto con su pantalla.
- PWA touch: POS, KDS, caja y recepcion deben estar pensados para tablet/touch desde el diseno.
- MySQL inicial en MVP 1 por disponibilidad/costo; PostgreSQL queda como migracion futura. No usar SQL especifico del motor ni dependencia fuerte de MySQL o PostgreSQL.
- Hardware desacoplado: impresion, cajon, terminal bancaria, encoder, biometrico y cerraduras deben pasar por agente local o API cloud verificable.
- Auditoria obligatoria en pagos, caja, facturacion, tarjetas, accesos, dispositivos, cancelaciones y permisos.
- Cada fase debe cerrar con pruebas funcionales y criterios de aceptacion.
- Migracion desde el sistema actual debe ocurrir al final, despues de validar el nuevo modelo.

## 3. Dependencias antes de programar

| Dependencia | Decision requerida | Impacto |
|---|---|---|
| Stack definitivo | Laravel nuevo, version, frontend/PWA, estrategia API | Base tecnica |
| Base de datos | MySQL inicial, portabilidad a PostgreSQL futuro, ambientes y estrategia de backups | Modelo y despliegue |
| Alcance MVP | Restaurante + hotel desde inicio, modulos exactos | Roadmap y prioridades |
| Multi-sucursal | Confirmar si habra varias sucursales desde v1 | Modelo de datos |
| Terminal bancaria | Proveedor, marca/modelo, API/SDK/agente/manual | Pagos y conciliacion |
| PAC CFDI | Proveedor, ambiente pruebas, timbrado/cancelacion | Facturacion |
| Impresoras | Modelos POS/cocina, USB/Windows/TCP/IP | Agente local |
| Cajon de dinero | Interfaz fisica y pulso | Caja |
| Cerraduras/encoder | Marca/modelo, tarjetas, SDK, offline | Hotel/accesos |
| Biometrico/PIN | Marca/modelo, API, uso real | Control de acceso |
| Offline | Sin offline, offline parcial o operativo | PWA, agente, sincronizacion |
| Datos actuales | Que se migrara: productos, usuarios, historico, ventas | Migracion |

### Tabla general de fases

| Fase | Nombre | Objetivo | Entregables | Dependencias | Riesgo | Prioridad |
|---|---|---|---|---|---|---|
| 0 | Preparacion tecnica | Definir stack, ambientes y decisiones bloqueantes | Documento tecnico, backlog, criterios MVP | Documentos 04-07, decisiones cliente/proveedor | Medio | Alta |
| 1 | Nucleo base | Crear base Laravel/MySQL portable/API modular cuando sea autorizado | Proyecto base, dominios, convenciones, health checks | Fase 0 | Alto | Alta |
| 2 | Seguridad, tenant, sucursales y terminales | Crear contexto operativo real | Tenant, sucursal, terminal, usuarios, roles | Fase 1 | Critico | Alta |
| 3 | Catalogos base | Crear datos compartidos por hotel/POS | Productos, servicios, clientes, impuestos, habitaciones base | Fase 2 | Alto | Alta |
| 4 | Caja, turnos y pagos | Crear caja por sucursal/terminal/turno y pagos | CashShift, movimientos, Payment, conciliacion base | Fase 3 | Critico | Alta |
| 5 | POS restaurante | Crear venta restaurante sobre base estable | POS API, mesas, ordenes, venta rapida, descuentos | Fase 4 | Critico | Alta |
| 6 | Cocina / KDS | Separar preparacion y comandas | Centros, KDS, estados, comandas | Fase 5 | Alto | Alta |
| 7 | Hotel / PMS | Crear habitaciones, reservas y estancias | PMS API, calendario, check-in/out | Fase 4 | Critico | Alta |
| 8 | Cargos a habitacion | Integrar restaurante + hotel | Transferencia POS a estancia, cuenta habitacion | Fases 5 y 7 | Critico | Alta |
| 9 | Facturacion CFDI | Crear fiscal y timbrado | Clientes fiscales, series, CFDI, cancelacion | Fases 4, 5, 7, proveedor PAC | Critico | Alta |
| 10 | Impresion y agente local | Desacoplar hardware local | Cola, agente, tickets, cajon, impresoras | Fases 4-6, decisiones hardware | Critico | Alta |
| 11 | Tarjetas, cerraduras y control de acceso | Integrar accesos hoteleros | Llaves, PIN, biometrico, cerraduras, auditoria | Fase 7, hardware definido | Alto | Media |
| 12 | Inventario | Controlar existencias e insumos | Stock, movimientos, compras, ajustes | Fases 3 y 5 | Medio | Media |
| 13 | Reportes | Consolidar operacion | Ventas, caja, pagos, hotel, CFDI, auditoria | Fases 4-12 | Alto | Alta |
| 14 | PWA, tablets y modo kiosco | Pulir experiencia touch | PWA, POS kiosco, KDS tablet, responsive | Fases funcionales estables | Medio | Alta |
| 15 | Pruebas operativas | Validar negocio extremo a extremo | Matriz de pruebas, UAT, regresion | Fases 1-14 | Critico | Alta |
| 16 | Migracion desde sistema actual | Migrar datos necesarios | Scripts/plan de migracion, validacion | Fase 15, datos actuales | Alto | Media |
| 17 | Puesta en produccion | Salida controlada | Deploy, monitoreo, soporte, rollback | Fase 16 | Critico | Alta |

### Orden recomendado de desarrollo

| Orden | Modulo | Motivo | Depende de | Puede desarrollarse en paralelo |
|---|---|---|---|---|
| 1 | Base tecnica Laravel/MySQL portable/API | Todo lo demas depende del esqueleto estable | Fase 0 | Documentacion tecnica |
| 2 | Tenant y sucursales | Scoping de todos los datos | Base tecnica | Seguridad |
| 3 | Usuarios, roles y permisos | Control de acceso desde el inicio | Base tecnica | Tenant/sucursales |
| 4 | Terminales y dispositivos | Caja, POS, impresion y agente necesitan terminal | Tenant/sucursales | Catalogos base |
| 5 | API base y auditoria | Contratos y trazabilidad para todos los dominios | Seguridad | Catalogos |
| 6 | Catalogos base | Productos, servicios, clientes, habitaciones e impuestos | Tenant/sucursal | Dispositivos |
| 7 | Caja y turnos | Ningun cobro serio sin caja por turno | Usuarios, terminales, catalogos | Pagos base |
| 8 | Pagos | POS y hotel necesitan pagos consistentes | Caja/turnos | Terminal bancaria simulada |
| 9 | POS restaurante API | Ventas dependen de catalogos, caja y pagos | Catalogos, caja, pagos | PMS base |
| 10 | Hotel/PMS API | Hotel debe nacer junto al sistema, no despues | Catalogos, caja, pagos | POS API |
| 11 | Cocina/KDS | Depende de ordenes POS y centros de preparacion | POS | Agente/impresion |
| 12 | Cargos a habitacion | Une POS y PMS | POS, PMS, pagos | CFDI |
| 13 | CFDI | Requiere ventas/pagos/hotel claros | Pagos, POS/PMS | Impresion |
| 14 | Agente local e impresion | Debe integrarse con POS, caja y KDS | Dispositivos, POS/caja | CFDI |
| 15 | Tarjetas/cerraduras/acceso | Depende del PMS y hardware real | PMS, dispositivos | Reportes |
| 16 | Inventario | Usa catalogos y ventas | Catalogos/POS | Reportes |
| 17 | Reportes | Debe leer datos estables | Fases funcionales | PWA polish |
| 18 | PWA/kiosco/tablets | Capa de experiencia sobre flujos estables | API funcional | Pruebas |
| 19 | Pruebas operativas | Validar punta a punta | Todo lo anterior | Preparacion migracion |
| 20 | Migracion y produccion | Salida controlada | Pruebas aprobadas | Capacitacion |

## 4. Fase 0 - Preparacion tecnica

| Campo | Detalle |
|---|---|
| Objetivo | Cerrar decisiones tecnicas y de alcance antes de iniciar codigo |
| Modulos involucrados | Arquitectura, seguridad, dispositivos, pagos, CFDI, hotel, POS |
| Entregables | Stack definido, backlog inicial, convenciones, criterios MVP, matriz de decisiones pendientes |
| Dependencias previas | Documentos 04, 05, 06 y 07; aprobacion de alcance |
| Riesgos | Empezar sin proveedores definidos o sin alcance MVP claro |
| Criterios de aceptacion | Stack aprobado, MVP aprobado, dependencias criticas listadas, prioridades confirmadas |
| Queda fuera | Codigo Laravel, migraciones, UI final, integraciones reales |

Puntos clave:

- Confirmar Laravel nuevo, MySQL inicial y criterios de portabilidad a PostgreSQL futuro.
- Definir si el frontend sera Blade enriquecido, SPA/PWA separada o hibrido.
- Confirmar ambientes: local, staging, produccion.
- Confirmar estrategia de API versionada.
- Confirmar proveedor PAC, terminal bancaria y hardware critico o marcarlos como bloqueantes.

## 5. Fase 1 - Nucleo base del sistema

| Campo | Detalle |
|---|---|
| Objetivo | Crear la base tecnica de la nueva plataforma |
| Modulos involucrados | Core, API, dominios, auditoria base, MySQL inicial portable a PostgreSQL |
| Entregables | Laravel nuevo cuando sea autorizado, conexion MySQL inicial, estructura modular, API base, health checks, convenciones y portabilidad a PostgreSQL |
| Dependencias previas | Fase 0 |
| Riesgos | Crear una base monolitica sin limites de dominio |
| Criterios de aceptacion | Proyecto inicia, conecta a MySQL inicial, expone health check, estructura dominios documentada y evita dependencia especifica del motor |
| Queda fuera | POS visual, hotel visual, caja completa, pagos reales, hardware |

Notas:

- Esta fase crea el esqueleto, no pantallas operativas completas.
- Se deben definir namespaces, carpetas de dominios, contratos API y estrategia de pruebas.
- No se deben portar controladores grandes del sistema actual.

## 6. Fase 2 - Seguridad, tenant, sucursales y terminales

| Campo | Detalle |
|---|---|
| Objetivo | Crear el contexto operativo obligatorio para todos los modulos |
| Modulos involucrados | Identity, Tenant, Branch, Terminal, Security, Audit |
| Entregables | Tenants, sucursales, terminales POS, usuarios, roles, permisos, sesiones, auditoria base |
| Dependencias previas | Fase 1 |
| Riesgos | Dejar tenant/sucursal/terminal para despues y tener que reescribir todo |
| Criterios de aceptacion | Toda API critica exige tenant/sucursal/terminal/usuario donde aplique |
| Queda fuera | Flujos POS/hotel visuales, pagos bancarios reales, CFDI |

Requisitos de fase:

- Tenant y sucursal deben estar en el modelo desde el inicio.
- Terminal POS debe poder asociarse a sucursal, caja y dispositivos.
- Roles iniciales: SuperAdmin, Admin tenant, Gerente, Cajero, Mesero, Recepcion, Cocina/KDS, Ama de llaves, Mantenimiento, Auditor.
- Auditoria minima para login, cambios de permisos y configuracion.

## 7. Fase 3 - Catalogos base

| Campo | Detalle |
|---|---|
| Objetivo | Crear datos maestros compartidos por restaurante, hotel, caja, pagos y facturacion |
| Modulos involucrados | Catalog, Hospitality catalog, Fiscal base |
| Entregables | Productos, variantes, modificadores, servicios, clientes, huespedes, impuestos, tipos de habitacion, tarifas base |
| Dependencias previas | Fase 2 |
| Riesgos | Crear catalogos aislados para POS y hotel que despues no compartan ventas/pagos |
| Criterios de aceptacion | Catalogos tienen tenant/sucursal cuando aplique y API base funcional |
| Queda fuera | Inventario avanzado, POS visual, reservas completas, CFDI timbrado |

Requisitos de fase:

- Productos y servicios deben poder usarse por POS y hotel.
- Clientes y huespedes deben poder relacionarse con pagos y facturacion futura.
- Impuestos deben quedar preparados para CFDI, sin amarrarse aun a PAC.
- Habitaciones y tipos de habitacion pueden iniciar como catalogo antes del PMS completo.

## 8. Fase 4 - Caja, turnos y pagos

| Campo | Detalle |
|---|---|
| Objetivo | Crear el nucleo financiero operativo antes de vender o hospedar |
| Modulos involucrados | Cash, Payments, Terminal, Audit |
| Entregables | CashShift, apertura, movimientos, cierre, diferencias, Payment, pagos efectivo/tarjeta/mixto/transferencia, conciliacion base |
| Dependencias previas | Fase 3 |
| Riesgos | Cobros sin turno, pagos sin conciliacion, estados ambiguos |
| Criterios de aceptacion | No se puede cobrar sin turno cuando la regla lo exige; pagos quedan asociados a CashShift |
| Queda fuera | Terminal bancaria real, POS completo, PMS completo, CFDI |

Requisitos de fase:

- Caja por sucursal, terminal y cajero.
- Estados de turno: draft, open, closing, closed, audited.
- Movimientos: apertura, ingreso, retiro, ajuste, venta, cierre.
- Payment con estados: pending, approved, rejected, cancelled, refunded.
- Preparar soporte para terminal bancaria, aunque se use simulacion al inicio.

## 9. Fase 5 - POS restaurante

| Campo | Detalle |
|---|---|
| Objetivo | Construir venta restaurante sobre catalogos, caja y pagos ya estables |
| Modulos involucrados | Sales/POS, Catalog, Cash, Payments, Audit |
| Entregables | Ordenes, items, venta rapida, venta en mesa, descuentos, propinas, pago completo, pago dividido, tickets logicos |
| Dependencias previas | Fase 4 |
| Riesgos | Empezar por POS visual sin reglas financieras solidas |
| Criterios de aceptacion | Orden puede abrirse, editarse, cobrarse, dividirse y cerrarse con auditoria |
| Queda fuera | Cocina/KDS completa, impresion fisica real, cargos a habitacion, CFDI |

Requisitos de fase:

- API de ordenes y carrito persistente.
- POS touch puede existir como interfaz inicial, pero no debe anteceder API/caja/pagos.
- Mesa/recurso fisico debe estar persistido, no depender del navegador.
- Variantes y modificadores deben quedar en el item vendido.
- Pago dividido debe conservar relacion con items/montos.

## 10. Fase 6 - Cocina / KDS / centros de preparacion

| Campo | Detalle |
|---|---|
| Objetivo | Separar preparacion de venta y permitir operacion de cocina/barra/empaque |
| Modulos involucrados | Fulfillment, POS, Device, Printing logical |
| Entregables | Centros de preparacion, KDS, comandas, estados de preparacion, cancelaciones |
| Dependencias previas | Fase 5 |
| Riesgos | Comandas perdidas o estados de cocina inconsistentes |
| Criterios de aceptacion | Items se enrutan a centros y KDS muestra estados actualizados |
| Queda fuera | Impresion fisica final, agente local completo, inventario por receta |

Requisitos de fase:

- Centros: cocina, barra, empaque.
- Estados: pendiente, aceptado, preparando, listo, entregado, cancelado.
- KDS tablet con vista responsive.
- La comanda debe existir como evento/registro aun si la impresion fisica se implementa despues.

## 11. Fase 7 - Hotel / PMS

| Campo | Detalle |
|---|---|
| Objetivo | Construir PMS desde el inicio como dominio propio |
| Modulos involucrados | Hospitality, Catalog, Cash, Payments, Audit |
| Entregables | Habitaciones, tipos, reservas, huespedes, calendario, check-in, check-out, limpieza, mantenimiento |
| Dependencias previas | Fase 4 |
| Riesgos | Agregar hotel tarde y romper pagos/caja/facturacion |
| Criterios de aceptacion | Reserva puede pasar a estancia activa y cerrar check-out con pagos/cargos |
| Queda fuera | Tarjetas/cerraduras reales, cargos desde POS, CFDI timbrado final |

Requisitos de fase:

- Habitacion no puede tener dos estancias activas.
- Estados: libre, ocupada, sucia, limpia, mantenimiento, bloqueada.
- Calendario de ocupacion funcional.
- Check-in y check-out con auditoria.
- Limpieza y mantenimiento como flujos operativos.

## 12. Fase 8 - Cargos a habitacion

| Campo | Detalle |
|---|---|
| Objetivo | Integrar restaurante y hotel mediante cuenta de habitacion |
| Modulos involucrados | POS, Hospitality, Payments, Cash, Audit |
| Entregables | Cargo POS a estancia, cuenta de habitacion, liquidacion al check-out, validaciones |
| Dependencias previas | Fases 5 y 7 |
| Riesgos | Cargos duplicados, cargos a estancia incorrecta, saldos inconsistentes |
| Criterios de aceptacion | Consumo restaurante puede cargarse a estancia activa y liquidarse correctamente |
| Queda fuera | CFDI mixto timbrado, terminal bancaria real, tarjetas/cerraduras |

Requisitos de fase:

- Validar estancia activa antes de cargar.
- Relacionar orden POS, estancia, huesped, cargo y pago final.
- Permitir anulacion solo con permiso y auditoria.
- Preparar datos para factura mixta hotel + restaurante.

## 13. Fase 9 - Facturacion CFDI

| Campo | Detalle |
|---|---|
| Objetivo | Implementar facturacion fiscal para restaurante, hospedaje y factura mixta |
| Modulos involucrados | Fiscal, Sales, Hospitality, Payments, Catalog, Audit |
| Entregables | Clientes fiscales, RFC, regimen, uso CFDI, CP fiscal, series, folios, CFDI restaurante, hospedaje y mixto |
| Dependencias previas | Fases 4, 5, 7, 8; PAC definido |
| Riesgos | Doble facturacion, cancelaciones mal registradas, dependencia PAC no resuelta |
| Criterios de aceptacion | Venta/estancia pagada puede facturarse y relacionarse con cliente/pago/documento |
| Queda fuera | Integracion PAC productiva si proveedor aun no esta confirmado |

Requisitos de fase:

- Timbrado y cancelacion dependen de PAC real; lo no confirmado queda `No verificado`.
- Relacion venta-pago-factura-cliente obligatoria.
- Soporte para reenvio XML/PDF.
- Reporte fiscal base.

## 14. Fase 10 - Impresion y agente local

| Campo | Detalle |
|---|---|
| Objetivo | Desacoplar impresion y hardware local mediante cola y agente |
| Modulos involucrados | Device, Printing, Cash, POS, KDS, Hotel, Audit |
| Entregables | Registro de dispositivos, pairing, cola de trabajos, agente local, tickets, precuenta, comandas, caja, cajon |
| Dependencias previas | Fases 4, 5, 6, 7; decisiones hardware |
| Riesgos | Impresion directa desde nube, cajon ligado al ticket, drivers inestables |
| Criterios de aceptacion | Backend crea trabajos y agente ejecuta/reporta estados con reintentos |
| Queda fuera | Terminal bancaria/encoder/biometrico real si proveedor no esta listo |

Requisitos de fase:

- El backend no imprime directo.
- El cajon debe abrir por trabajo separado, no depender de que el ticket se imprima.
- Estados: queued, processing, succeeded, failed, retrying, manual_resolved.
- POS, caja y KDS deben mostrar errores de impresion/dispositivo.

## 15. Fase 11 - Tarjetas, cerraduras y control de acceso

| Campo | Detalle |
|---|---|
| Objetivo | Integrar accesos hoteleros y operativos con tarjetas, PIN, biometrico y cerraduras |
| Modulos involucrados | Access Control, Hospitality, Device, Security, Audit |
| Entregables | Tarjetas/llaves, vigencias, reposicion, bloqueo check-out, PIN, biometrico, permisos por area/horario |
| Dependencias previas | Fase 7, Fase 10, hardware/proveedor definido |
| Riesgos | Hardware propietario, offline no definido, auditoria incompleta |
| Criterios de aceptacion | Check-in puede emitir acceso y check-out bloquearlo con auditoria |
| Queda fuera | Funciones que el proveedor/hardware no soporte; marcar `No verificado` |

Requisitos de fase:

- Encoder, cerraduras y biometrico dependen de proveedor real.
- Acceso por huesped depende de estancia activa.
- Acceso empleado depende de usuario, rol, area y horario.
- Tarjetas maestras requieren permiso alto.

## 16. Fase 12 - Inventario

| Campo | Detalle |
|---|---|
| Objetivo | Agregar control de existencias para restaurante, buffet y tienda |
| Modulos involucrados | Inventory, Catalog, POS, Reporting, Audit |
| Entregables | Existencias, almacenes, movimientos, compras, ajustes, conteos, insumos |
| Dependencias previas | Fases 3 y 5 |
| Riesgos | Intentar inventario avanzado sin reglas de productos/ventas maduras |
| Criterios de aceptacion | Producto/insumo puede tener stock por sucursal/almacen y movimientos auditados |
| Queda fuera | Costeo avanzado, recetas complejas, integraciones contables |

Requisitos de fase:

- Stock por sucursal/almacen.
- Movimientos auditados.
- Ajustes con motivo y permiso.
- Reporte basico de existencias y movimientos.

## 17. Fase 13 - Reportes

| Campo | Detalle |
|---|---|
| Objetivo | Consolidar reportes operativos y administrativos |
| Modulos involucrados | Reporting, POS, Cash, Payments, Hotel, Fiscal, Inventory, Device, Audit |
| Entregables | Reportes de ventas, caja, pagos, restaurante, hotel, ocupacion, inventario, CFDI, dispositivos y auditoria |
| Dependencias previas | Fases 4-12 |
| Riesgos | Reportes inconsistentes si se construyen antes de estabilizar dominios |
| Criterios de aceptacion | Reportes cuadran contra ventas, pagos, caja, estancia y CFDI |
| Queda fuera | BI avanzado, dashboards predictivos, integraciones externas |

Requisitos de fase:

- Filtros por tenant, sucursal, terminal, usuario, fecha y modulo.
- Exportacion si se define en alcance.
- Reportes deben leer datos consistentes, no recalcular reglas criticas de forma duplicada.
- Auditoria consultable.

## 18. Fase 14 - PWA, tablets y modo kiosco

| Campo | Detalle |
|---|---|
| Objetivo | Pulir la experiencia operativa touch/responsive |
| Modulos involucrados | PWA, POS, KDS, Hotel, Caja, Device |
| Entregables | PWA instalable, POS modo kiosco, KDS tablet, recepcion responsive, celulares para limpieza/mantenimiento |
| Dependencias previas | Fases funcionales estables |
| Riesgos | Disenar UI bonita sin flujos API estables |
| Criterios de aceptacion | Operacion principal funciona en PC, tablet y celular segun rol |
| Queda fuera | Apps nativas si no fueron aprobadas |

Requisitos de fase:

- POS con botones grandes y modo kiosco.
- KDS optimizado para tablet horizontal.
- Header con sucursal, terminal, usuario, caja activa y estado de red.
- Estados visuales claros: caja abierta, mesa ocupada, habitacion ocupada, impresora con error, terminal conectada/desconectada.

## 19. Fase 15 - Pruebas operativas

| Campo | Detalle |
|---|---|
| Objetivo | Validar operacion real antes de migrar o salir a produccion |
| Modulos involucrados | Todos los modulos activos |
| Entregables | Matriz de pruebas, pruebas UAT, pruebas de regresion, checklist de salida |
| Dependencias previas | Fases 1-14 |
| Riesgos | Pasar a produccion sin probar caja/pagos/facturacion/hardware |
| Criterios de aceptacion | Flujos criticos aprobados por escenarios reales |
| Queda fuera | Migracion definitiva y produccion |

Pruebas minimas:

- Apertura, movimientos, corte y cierre de caja.
- Venta en mesa, venta rapida, pago completo y pago dividido.
- KDS y comandas.
- Reserva, check-in, cargo a habitacion y check-out.
- CFDI restaurante, hospedaje y mixto.
- Impresion, cajon, terminal bancaria simulada/real.
- Tarjetas, PIN, cerraduras y biometrico si hardware esta disponible.
- Reportes de ventas, caja, pagos y ocupacion.

## 20. Fase 16 - Migracion desde sistema actual

| Campo | Detalle |
|---|---|
| Objetivo | Migrar solo los datos necesarios desde el sistema actual hacia la nueva plataforma |
| Modulos involucrados | Catalogos, usuarios, clientes, productos, historicos definidos |
| Entregables | Plan de migracion, mapeo de datos, pruebas de importacion, validacion |
| Dependencias previas | Fase 15 |
| Riesgos | Migrar deuda o datos incompatibles sin limpieza |
| Criterios de aceptacion | Datos migrados cuadran con validacion acordada |
| Queda fuera | Modificar sistema actual, migrar todo sin criterio, cambiar produccion vieja |

Reglas:

- El sistema actual no se modifica.
- Se usa como fuente de referencia o extraccion, no como base de desarrollo.
- Migrar solo datos aprobados: catalogos, clientes, usuarios, productos, historicos necesarios.
- Datos no confiables deben limpiarse o marcarse para revision.

## 21. Fase 17 - Puesta en produccion

| Campo | Detalle |
|---|---|
| Objetivo | Lanzar la nueva plataforma de forma controlada |
| Modulos involucrados | Todos los modulos aprobados para MVP |
| Entregables | Deploy, monitoreo, backups, soporte, capacitacion, plan rollback |
| Dependencias previas | Fase 16 |
| Riesgos | Salida sin soporte, sin respaldo o sin plan de contingencia |
| Criterios de aceptacion | Produccion activa, usuarios capacitados, monitoreo y soporte funcionando |
| Queda fuera | Nuevos modulos no incluidos en MVP |

Requisitos:

- Checklist de produccion aprobado.
- Backup y restauracion probados.
- Monitoreo de errores, jobs, agente local y dispositivos.
- Usuarios y permisos finales cargados.
- Plan de contingencia por caja, pagos, impresion y accesos.

## 22. Riesgos por fase

| Fase | Riesgo principal | Mitigacion |
|---|---|---|
| 0 | Alcance ambiguo | Cerrar MVP y decisiones bloqueantes |
| 1 | Base monolitica | Estructura modular y reglas de dominio |
| 2 | Multi-tenant tardio | Tenant/sucursal/terminal obligatorios desde el inicio |
| 3 | Catalogos duplicados | Catalogo compartido para POS/hotel/fiscal |
| 4 | Caja inconsistente | CashShift por sucursal/terminal/cajero |
| 5 | POS visual prematuro | API/caja/pagos antes de UI final |
| 6 | Comandas perdidas | Registrar eventos de preparacion aunque falle impresion |
| 7 | PMS aislado | Hotel integrado a pagos/caja/catalogos |
| 8 | Cargos duplicados | Relacion orden-estancia-cargo-pago |
| 9 | PAC no definido | Confirmar proveedor antes de integracion final |
| 10 | Hardware acoplado a nube | Agente local y cola de trabajos |
| 11 | Hardware propietario | Validar SDK/API antes de alcance final |
| 12 | Inventario complejo | Iniciar con stock/movimientos auditables |
| 13 | Reportes que no cuadran | Construir sobre datos ya estabilizados |
| 14 | UI sin flujo real | PWA despues de API funcional |
| 15 | Falta de regresion | Matriz de pruebas operativas |
| 16 | Migrar deuda | Mapeo, limpieza y validacion |
| 17 | Salida sin contingencia | Rollback, soporte y monitoreo |

## 23. Criterios de aceptacion por fase

| Fase | Criterios de aceptacion |
|---|---|
| 0 | Stack, alcance MVP, proveedores criticos y backlog aprobados |
| 1 | Laravel nuevo corre con MySQL inicial, health check, estructura modular y criterios de portabilidad a PostgreSQL |
| 2 | Tenant, sucursal, terminal, usuarios, roles y permisos operan con auditoria |
| 3 | Catalogos base disponibles por API y scoping correcto |
| 4 | Caja abre/cierra por turno y pagos quedan conciliables |
| 5 | POS registra ordenes, items, descuentos, propinas, pago completo y dividido |
| 6 | KDS recibe comandas y gestiona estados de preparacion |
| 7 | PMS maneja reserva, check-in, estancia, limpieza, mantenimiento y check-out |
| 8 | POS puede cargar consumo a habitacion activa y liquidarlo |
| 9 | CFDI se relaciona con cliente, venta/estancia, pago y documento fiscal |
| 10 | Agente ejecuta trabajos de impresion/cajon y reporta estados |
| 11 | Accesos hoteleros se emiten, revocan y auditan segun hardware disponible |
| 12 | Inventario registra existencias y movimientos auditados |
| 13 | Reportes cuadran con datos de ventas, caja, pagos, hotel, CFDI e inventario |
| 14 | PWA funciona en PC/tablet/celular; POS kiosco y KDS tablet aprobados |
| 15 | Pruebas UAT y regresion criticas aprobadas |
| 16 | Datos migrados validados y sistema actual sin modificar |
| 17 | Produccion activa con monitoreo, soporte, backups y rollback |

## 24. Que NO debe hacerse todavia

- No crear proyecto Laravel hasta cerrar el alcance tecnico y funcional.
- No crear migraciones antes de definir tenant, sucursal, terminal, caja, pagos y catalogos base.
- No empezar por POS visual como primera pieza.
- No empezar por hotel visual como primera pieza.
- No copiar controladores, JS o vistas del sistema actual como base directa.
- No acoplar impresion al servidor en nube.
- No abrir cajon solo como efecto de imprimir ticket.
- No integrar terminal bancaria sin proveedor, API o flujo confirmado.
- No implementar CFDI sin PAC definido o estrategia de sandbox.
- No implementar cerraduras, encoder o biometrico sin marca/modelo/protocolo.
- No migrar datos historicos sin mapeo y validacion.
- No modificar el sistema actual; solo usarlo como referencia funcional.
- No dejar multi-sucursal, multi-terminal o auditoria para fases posteriores.
- No construir reportes finales antes de estabilizar pagos, caja y ventas.

## 25. Conclusiones

El desarrollo debe iniciar por la base operativa invisible: Laravel nuevo cuando sea autorizado, MySQL inicial portable a PostgreSQL futuro, API modular, tenant, sucursal, terminal, usuarios, roles, dispositivos, catalogos, caja y pagos. Esa base evita que POS, hotel, facturacion, hardware y reportes nazcan acoplados o incompletos.

Restaurante y hotel deben construirse desde el inicio como dominios de primera clase, compartiendo caja, pagos, catalogos, dispositivos, facturacion y auditoria. El sistema actual se conserva como referencia funcional, no como codigo a modificar ni como estructura a copiar.

El camino recomendado es avanzar por fases cerradas, con criterios de aceptacion por dominio, pruebas operativas y decisiones de proveedor antes de las integraciones fisicas.
