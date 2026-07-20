# Arquitectura objetivo

## Objetivo del documento

Definir la arquitectura deseada para la nueva plataforma hotel + POS, incluyendo modulos, responsabilidades, limites internos y criterios de evolucion.

## Indice interno

- [Vision objetivo](#vision-objetivo)
- [Principios de la nueva arquitectura](#principios-de-la-nueva-arquitectura)
- [Arquitectura propuesta](#arquitectura-propuesta)
- [Menu principal recomendado](#menu-principal-recomendado)
- [Modulos base obligatorios](#modulos-base-obligatorios)
- [Modulos opcionales por tipo de negocio](#modulos-opcionales-por-tipo-de-negocio)
- [Reestructura por dominios](#reestructura-por-dominios)
- [Separacion Web, API y Apps](#separacion-web-api-y-apps)
- [Nueva forma de manejar impresion](#nueva-forma-de-manejar-impresion)
- [Nueva forma de manejar caja](#nueva-forma-de-manejar-caja)
- [Nueva forma de manejar mesas y carrito](#nueva-forma-de-manejar-mesas-y-carrito)
- [Nueva forma de manejar multi-negocio](#nueva-forma-de-manejar-multi-negocio)
- [Recomendacion final](#recomendacion-final)
- [Conclusiones](#conclusiones)
- [Pendientes](#pendientes)

## Vision objetivo

La nueva plataforma debe ser una aplicacion modular para hotel + POS, preparada para operar en nube, en sucursales multiples, con tablets/PWA touch, integraciones de hardware locales y activacion de modulos segun tipo de negocio.

La arquitectura recomendada es: modular por dominios + API-first + PWA touch + agente local.

## Principios de la nueva arquitectura

| Principio | Aplicacion practica |
|---|---|
| Dominios claros | POS, caja, hotel, pagos, inventario, reportes e impresion separados |
| API-first | Toda operacion critica debe estar disponible por API, no solo por Blade |
| Estado del negocio en backend | Orden activa, caja, terminal y estado de impresion no deben depender del navegador |
| Hardware desacoplado | Impresoras, cajon y lectores se manejan mediante cola y agente local |
| Multi-tenant real | Tenant, negocio, sucursal y terminal deben estar en el modelo base |
| Modulos activables | Cada negocio activa solo hotel, restaurante, tienda, cocina, inventario, etc. |
| Observabilidad | Impresiones, pagos, caja y errores deben tener trazabilidad |
| Compatibilidad PostgreSQL | Evitar SQL especifico de MySQL y encapsular consultas complejas |
| UX touch | POS, caja, mesas y hotel deben ser usables en pantallas tactiles |
| Migracion por dominios | El sistema actual sirve como referencia, no como molde estructural |

## Arquitectura propuesta

### Capas principales

| Capa | Responsabilidad |
|---|---|
| Web admin | Configuracion, reportes, administracion, catalogos |
| PWA operativa | POS touch, caja, mesas, recepcion hotel, cocina |
| API | Contratos para web, PWA, apps moviles y agentes |
| Dominios | Reglas de negocio por modulo |
| Jobs/colas | Impresiones, sincronizaciones, tareas pesadas |
| Agente local | Hardware fisico en cada terminal/sucursal |
| Base de datos | Datos multi-tenant, multi-sucursal y auditables |

### Componentes objetivo

| Componente | Descripcion |
|---|---|
| Identity/Security | Usuarios, roles, permisos, sesiones |
| Tenant/Business | Tenant, negocio, plan, modulos habilitados |
| Branch | Sucursales, areas, centros operativos |
| Terminal/Device | Terminales, tablets, cajas, impresoras |
| Catalog | Productos, servicios, variantes, precios, impuestos |
| Sales/POS | Ordenes, carrito, venta, canales |
| Payments | Pagos, split payment, devoluciones, conciliacion |
| Cash | Turnos de caja, movimientos, cortes |
| Fulfillment | Cocina, preparacion, entrega, estados |
| Hospitality | Habitaciones, reservas, huespedes, check-in/check-out |
| Inventory | Existencias, movimientos, insumos |
| Reporting | Reportes operativos, financieros y auditoria |
| Printing | Cola de impresion, plantillas, dispositivos |
| Fiscal | Folios, series, documentos fiscales si aplica |

## Menu principal recomendado

| Grupo | Submenus sugeridos |
|---|---|
| Inicio | Dashboard, actividad del dia, alertas |
| Operacion | POS, mesas/recursos, caja, cocina/KDS |
| Hotel | Reservas, recepcion, habitaciones, huespedes, cargos |
| Catalogos | Productos, servicios, variantes, precios, impuestos, clientes |
| Inventario | Existencias, movimientos, compras, ajustes |
| Reportes | Ventas, caja, pagos, ocupacion, inventario, auditoria |
| Configuracion | Negocio, sucursales, terminales, impresoras, modulos |
| Seguridad | Usuarios, roles, permisos, sesiones |

## Modulos base obligatorios

| Modulo | Por que es obligatorio |
|---|---|
| Identidad y seguridad | Control de acceso y auditoria |
| Tenant / negocio | Separacion por cliente o empresa |
| Sucursales | Operacion multi-sede desde el inicio |
| Terminales y dispositivos | Caja, POS, tablets e impresion necesitan contexto local |
| Configuracion de modulos | Activar/desactivar capacidades por negocio |
| Catalogo base | Productos/servicios compartidos por POS y hotel |
| Ventas / ordenes | Motor comun para cargos y consumos |
| Pagos | Cobro unificado |
| Caja | Control operativo de efectivo y cortes |
| Reportes base | Validacion diaria de operacion |
| Auditoria | Trazabilidad de acciones criticas |

## Modulos opcionales por tipo de negocio

| Tipo de negocio | Modulos opcionales |
|---|---|
| Restaurante | Mesas, cocina/KDS, comandas, split payment, propinas |
| Hotel | Habitaciones, reservas, recepcion, huespedes, cargos a habitacion |
| Bar | Mesas, cuentas abiertas, turnos, inventario de bebidas |
| Tienda | Scanner, inventario avanzado, devoluciones, etiquetas |
| Cafeteria | POS rapido, cocina ligera, comandas, combos |
| Multi-negocio | Modulos por sucursal, canales de venta, centros de preparacion |
| Dark kitchen | KDS, delivery, canales externos, preparacion |

## Reestructura por dominios

| Dominio | Responsabilidad | Debe conocer |
|---|---|---|
| Identity | Usuarios, roles, permisos | Tenant |
| Tenant | Negocios, planes, modulos | Billing/licencia si aplica |
| Branch | Sucursales, areas, recursos fisicos | Tenant |
| Device | Terminales, impresoras, agente local | Branch |
| Catalog | Productos, servicios, variantes, precios | Tenant/branch |
| Sales | Ordenes, carrito, canales, estados | Catalog, branch, terminal |
| Payments | Pagos, saldos, devoluciones, split | Sales, cash |
| Cash | Turnos, movimientos, apertura/cierre | Branch, terminal, user |
| Fulfillment | Cocina, preparacion, entrega | Sales, branch |
| Hospitality | Habitaciones, reservas, huespedes | Sales, payments, branch |
| Inventory | Stock, movimientos, insumos | Catalog, branch |
| Reporting | Lectura consolidada | Todos por eventos/query models |
| Printing | Jobs, plantillas, dispositivos | Device, sales, cash, fulfillment |

## Separacion Web, API y Apps

### Web admin

- Orientada a administracion, configuracion, reportes y catalogos.
- Puede usar vistas server-rendered o frontend SPA segun decision futura.
- No debe ser el unico canal para operar el negocio.

### API

- Contrato principal para operaciones.
- Debe exponer endpoints para POS, caja, hotel, pagos, impresion, cocina y reportes.
- Debe versionarse desde el inicio.
- Debe validar tenant, sucursal, terminal y permisos en cada operacion critica.

### PWA touch

- Primera pantalla operativa para POS, caja, mesas, cocina y recepcion.
- Debe estar optimizada para tablets y pantallas tactiles.
- Debe usar componentes grandes, estados claros y tolerancia a reconexion.

### Apps moviles futuras

- Deben consumir la misma API.
- No deben depender de Blade, DOM ni `data-*`.
- Pueden enfocarse en meseros, gerentes, inventario o recepcion movil.

### Agente local

- Proceso instalado en terminal o red local.
- Recibe jobs de impresion y comandos de cajon.
- Reporta estado: pendiente, impreso, fallido, reintentado.
- Aisla el servidor cloud de drivers Windows, USB, red local y hardware.

## Nueva forma de manejar impresion

| Antes | Objetivo |
|---|---|
| Servicios llaman directo a impresora Windows | API crea `print_jobs` |
| Configuracion global `PosSetting::first()` | Impresoras por tenant/sucursal/terminal/centro |
| Ticket y cajon acoplados | Job de impresion y comando de cajon separados pero coordinados |
| Fallo de impresora rompe flujo | Estado de job, reintentos y alertas |
| Plantillas mezcladas en servicio | Plantillas versionadas por tipo de documento |

Modelo objetivo:

1. Dominio genera documento imprimible.
2. API registra job de impresion.
3. Agente local consulta o recibe jobs.
4. Agente imprime en dispositivo configurado.
5. Agente reporta resultado.
6. Usuario puede reintentar, redirigir o marcar contingencia.

Tipos de impresion:

- Ticket POS.
- Pre-ticket.
- Comanda cocina.
- Copia de caja.
- Apertura/cierre de caja.
- Cargo a habitacion.
- Recibo de hospedaje.

## Nueva forma de manejar caja

| Antes | Objetivo |
|---|---|
| Sesion abierta global por estado | Turno de caja por tenant/sucursal/terminal/usuario |
| Caja ligada a pantalla | Caja como dominio backend |
| Configuracion global | Configuracion por terminal |
| Apertura/cierre acoplados a impresora | Apertura/cierre generan eventos y jobs |

Modelo objetivo:

- `cash_shift` por sucursal, terminal, usuario y fecha/hora.
- Estados claros: draft, open, suspended, closing, closed, audited.
- Movimientos tipificados: apertura, venta, retiro, ingreso, ajuste, cierre.
- Pagos asociados al turno correcto.
- Cierre con totales esperados, declarados, diferencia y auditoria.
- Soporte para operacion 24h sin perder corte por turno.

## Nueva forma de manejar mesas y carrito

| Antes | Objetivo |
|---|---|
| Mesa/carrito ligados al navegador o pantalla | Orden activa persistida en backend |
| Concepto restaurante directo | Recurso fisico generico |
| Carrito POS acoplado a Blade/JS | API de carrito/orden reusable |

Modelo objetivo:

- `physical_resource`: mesa, habitacion, barra, terraza, punto de atencion.
- `sales_channel`: restaurante, hotel, mostrador, delivery, tienda.
- `cart/order draft`: estado persistido y recuperable.
- Bloqueo o ownership temporal por usuario/terminal.
- Cambio de mesa/recurso con historial.
- Cargos de restaurante transferibles a habitacion si hotel esta activo.

## Nueva forma de manejar multi-negocio

| Concepto | Objetivo |
|---|---|
| Tenant | Cliente o grupo empresarial |
| Business unit | Negocio dentro del tenant si aplica |
| Branch | Sucursal fisica |
| Module | Capacidad activable |
| Plan | Paquete comercial o licencia |
| Terminal | Dispositivo operativo |
| Sales channel | Canal de venta |
| Preparation center | Cocina, barra, almacen o area de entrega |

Reglas objetivo:

- Ninguna consulta operativa debe depender de `tenantId = 1`.
- Toda orden, pago, caja, impresion y reporte debe tener contexto de tenant y sucursal.
- Las configuraciones deben poder heredarse: tenant -> sucursal -> terminal.
- Los modulos opcionales deben activar rutas, menu, permisos, configuracion y reportes relacionados.
- Restaurante, hotel y tienda deben compartir ventas/pagos/caja, pero no forzar las mismas pantallas.

## Recomendacion final

Crear una nueva version modular usando el sistema actual como referencia funcional y migrar por modulos.

No se recomienda intentar convertir el Laravel actual directamente en la plataforma final mediante refactor grande. La ruta mas segura es:

1. Documentar reglas actuales criticas.
2. Definir contratos API por dominio.
3. Construir base multi-tenant, sucursal, terminal, seguridad y configuracion.
4. Implementar POS/caja/pagos como nucleo operativo.
5. Agregar impresion por cola + agente local.
6. Agregar hotel como dominio propio.
7. Migrar reportes y validar resultados contra el sistema actual.
8. Migrar operacion por sucursal/modulo, no todo de golpe.

## Conclusiones

La arquitectura objetivo debe separar negocio, interfaz y hardware. POS, caja, hotel, pagos, cocina, reportes e impresion deben vivir como dominios conectados por API y eventos, no como una sola pantalla con controladores y JS monoliticos.

El sistema actual es la mejor referencia para no perder reglas operativas, pero la nueva plataforma necesita una base distinta: modular, API-first, PWA touch, multi-tenant y preparada para agente local de hardware.

## Pendientes

- Definir stack tecnico definitivo.
- Definir si la primera version sera Laravel modular, Laravel API + frontend separado, o backend separado por servicios internos.
- Crear modelo entidad-relacion objetivo.
- Definir contratos API iniciales.
- Definir alcance MVP: restaurante primero, hotel primero o nucleo comun primero.
- Documentar requerimientos exactos de hotel antes de implementar.
