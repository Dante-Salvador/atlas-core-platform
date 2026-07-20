# Diagnostico de arquitectura actual

## Objetivo del documento

Analizar la estructura tecnica del sistema actual, sus acoplamientos, riesgos y limitaciones antes de definir la arquitectura de la nueva plataforma.

## Indice interno

- [Nota de alcance](#nota-de-alcance)
- [Resumen ejecutivo](#resumen-ejecutivo)
- [Problemas criticos](#problemas-criticos)
- [Problemas altos](#problemas-altos)
- [Problemas medios](#problemas-medios)
- [Problemas bajos](#problemas-bajos)
- [Acoplamientos principales](#acoplamientos-principales)
- [Riesgos para PostgreSQL](#riesgos-para-postgresql)
- [Riesgos para nube](#riesgos-para-nube)
- [Riesgos para apps moviles y tablets](#riesgos-para-apps-moviles-y-tablets)
- [Riesgos para multi-sucursal](#riesgos-para-multi-sucursal)
- [Riesgos para multi-negocio](#riesgos-para-multi-negocio)
- [Partes que se pueden reutilizar](#partes-que-se-pueden-reutilizar)
- [Partes que conviene rehacer](#partes-que-conviene-rehacer)
- [Conclusiones](#conclusiones)
- [Pendientes](#pendientes)

## Nota de alcance

Diagnostico basado en el analisis previo de `C:\da-pos`. No se modifico ni ejecuto el proyecto Laravel desde esta carpeta nueva. Los hallazgos son utiles para disenar la nueva plataforma, no para asumir que todo sigue igual si el repo original cambio despues.

## Resumen ejecutivo

El sistema actual es un monolito Laravel orientado a restaurante POS local. El nucleo operativo esta concentrado en POS, caja, cocina/KDS, reportes, pagos e impresion. Funciona como referencia de negocio, pero presenta riesgos importantes para evolucionar hacia PostgreSQL, nube, tablets, multi-sucursal y multi-negocio.

El principal problema arquitectonico no es Laravel como framework, sino la concentracion de responsabilidades en controladores, servicios grandes, JS monolitico, configuracion global y dependencias locales de hardware. La recomendacion tecnica es no convertir el monolito actual directamente en la nueva plataforma, sino usarlo como referencia funcional para una version nueva modular.

## Problemas criticos

| Problema | Evidencia detectada | Impacto |
|---|---|---|
| Caja global | `CashSession::where('status', CashSession::STATUS_OPEN)` sin scope verificado por tenant/sucursal/terminal | Cierres mezclados, errores multi-terminal |
| Configuracion global | `PosSetting::first()` usado por POS, caja e impresion | Una configuracion puede afectar a todo |
| Impresion directa local | `sendToWindowsPrinter()` desde servicios de impresion | No escala a nube/tablets |
| POS/caja/pagos altamente acoplados | `PosSaleController`, `CashController`, `PosPaymentService`, `PosSplitPaymentService` | Cambios pequenos pueden romper cobros |
| JS operativo monolitico | `pos-sale.js`, `cash.js` muy grandes | Riesgo alto de regresion UI/operacion |
| SQL orientado a MySQL | `IF(...)`, `DB::raw`, `COALESCE` en consultas | Riesgo de migracion a PostgreSQL |

## Problemas altos

| Problema | Evidencia detectada | Impacto |
|---|---|---|
| `tenantId = 1` hardcodeado | `EnsureModuleEnabled`, `Admin\ModulesController` | Bloquea multi-tenant real |
| KDS fuera de auth en ruta visible | `kds/*` fuera del grupo `auth` detectado en `routes/web.php` | Riesgo de seguridad |
| Rutas operativas concentradas | `routes/web.php` concentra casi toda la app | Dificulta ownership por dominio |
| Contratos Blade/JS fragiles | Dependencia de `data-*` y rutas nombradas | Mover vistas/rutas rompe frontend |
| Servicios de impresion grandes | `PosPrinterService`, `KitchenPrinterService` | Dificil probar y aislar hardware |
| `Route::resource()` con `show` no implementado | Detectado en auditoria previa | URLs expuestas con errores potenciales |

## Problemas medios

| Problema | Evidencia detectada | Impacto |
|---|---|---|
| CSS sobredimensionado | `cash.css` grande, duplicidades y `!important` | Mantenimiento visual dificil |
| Scripts inline en vistas | Vistas con `<script>` / `<style>` detectados | Dificulta modularizacion |
| Servicios placeholder | `PosCartService.php`, `PosKitchenService.php` vacios | Intencion arquitectonica incompleta |
| Reportes con consultas crudas | `ReportController`, `DB::raw` | Dificil portar y testear |
| Layout con excepciones por ruta | `pos.*`, `floor.*`, `cash.*` render ancho | Regla visual acoplada al nombre de ruta |

## Problemas bajos

| Problema | Evidencia detectada | Impacto |
|---|---|---|
| Textos mojibake en algunos assets | Detectado en auditorias previas | Deuda visual/higienica |
| Logs debug en frontend | `[CASH DEBUG]` detectado en `cash.js` | Ruido operativo |
| Nombres especificos de restaurante | Conceptos de mesa/cocina muy directos | Requiere abstraccion para otros negocios |

## Acoplamientos principales

| Acoplamiento | Componentes | Riesgo |
|---|---|---|
| POS -> caja | Ordenes, pagos, sesion de caja, movimientos | Cobros y cierres incorrectos |
| POS -> cocina/KDS | Orden/items, envio a cocina, impresion | Comandas faltantes o duplicadas |
| POS -> reportes | Ordenes, pagos, reimpresion | Reportes inconsistentes |
| Caja -> impresion | Apertura, cierre, ticket, cajon | Bloqueos por impresora |
| Reportes -> impresion | Reimpresion POS | Copias incompletas o distintas |
| Blade -> JS | `data-*`, rutas nombradas, DOM esperado | UI rota al reorganizar |
| Admin -> tenant/modulos | `tenantId = 1`, modulo habilitado | Multi-tenant incompleto |
| Configuracion -> todos | `PosSetting::first()` | Sin scope por sucursal/terminal |

## Riesgos para PostgreSQL

| Riesgo | Detalle |
|---|---|
| SQL MySQL-specific | Uso de `IF(...)` en `PosSaleController` |
| `DB::raw` y agregados | Consultas de reportes con `COALESCE/DB::raw` deben revisarse |
| Concatenacion y aliases | Nombres compuestos de producto/variante pueden requerir sintaxis portable |
| Tipos y casts | No verificado; requiere auditoria de migraciones y queries |
| Collations/encoding | Mojibake previo indica que hay que cuidar UTF-8 de punta a punta |

## Riesgos para nube

| Riesgo | Detalle |
|---|---|
| Impresion local desde servidor | En nube no existe acceso directo fiable a impresoras Windows locales |
| Cajon de dinero acoplado a ticket | El pulso fisico debe salir del punto de venta local, no del servidor cloud |
| Estado operativo en navegador | Si se cae red o cambia dispositivo, puede perderse contexto |
| Configuracion global | No permite configurar terminales/sucursales de forma limpia |
| Sesion de caja global | No representa multiples cajas simultaneas |

## Riesgos para apps moviles y tablets

| Riesgo | Detalle |
|---|---|
| UI Blade + JS monolitico | Dificulta reutilizar API en apps moviles |
| Estado en DOM y `data-*` | Apps necesitan contratos API, no atributos Blade |
| Impresion no API-first | Tablets requieren cola/agente local |
| Layouts pensados para navegador desktop | Touch/PWA requiere componentes especificos |
| Operacion offline/parcial | No verificado en sistema actual |

## Riesgos para multi-sucursal

| Riesgo | Detalle |
|---|---|
| Caja sin branch/terminal scope | Una sesion abierta global no sirve para varias sucursales |
| Configuracion POS global | Impresora, impuestos o reglas pueden variar por sucursal |
| Reportes sin scoping claro | Riesgo de mezclar ventas entre sucursales |
| Cocina/impresion local | Cada sucursal requiere centros de preparacion y dispositivos propios |
| Permisos por sucursal | No verificado |

## Riesgos para multi-negocio

| Riesgo | Detalle |
|---|---|
| Conceptos de restaurante directos | Mesa/cocina/KDS no aplican igual a hotel, tienda o servicios |
| Modulos no desacoplados por dominio | Dificulta activar solo lo necesario por negocio |
| Hotel no verificado como dominio actual | Debe disenarse desde cero o levantarse aparte |
| Reglas de caja/pagos demasiado especificas | Deben generalizarse para canales, terminales y turnos |
| Menu por rol no basta | Se necesita menu por negocio, plan, modulo y permiso |

## Partes que se pueden reutilizar

| Parte | Forma de reutilizacion recomendada |
|---|---|
| Flujos funcionales POS | Usarlos como referencia de negocio y regresion |
| Reglas de split payment | Documentarlas y reimplementarlas con pruebas |
| Reportes existentes | Usarlos como base de requisitos y comparacion |
| Tickets actuales | Usarlos como referencia de contenido, no de mecanismo |
| Roles actuales | Usarlos como punto de partida para matriz de permisos |
| `Order` como concepto | Mantener orden/venta como entidad central, redisenada por dominio |
| Experiencia operativa touch | Rescatar patrones utiles de POS/caja |

## Partes que conviene rehacer

| Parte | Motivo |
|---|---|
| Arquitectura de impresion | Debe ser cola + agente local, no impresion directa server-to-Windows |
| Modelo de caja | Debe ser por sucursal, terminal, turno y usuario |
| Configuracion POS | Debe tener scope por negocio/sucursal/terminal |
| Estado operativo POS | Debe vivir en backend/API, no depender del navegador |
| Rutas monoliticas | Deben separarse por dominio |
| JS monolitico | Debe dividirse por componentes/casos de uso o migrarse a PWA |
| Multi-tenant | Debe tener tenant real, no `tenantId = 1` |
| Hotel | Debe disenarse como dominio propio |

## Conclusiones

El sistema actual es valioso como mapa de operaciones reales, pero no como base directa para la nueva plataforma. Sus dependencias locales, reglas globales y acoplamientos entre POS, caja, cocina, pagos, reportes e impresion hacen riesgoso escalarlo por refactor incremental hacia nube, PostgreSQL, tablets y multi-negocio.

La opcion mas segura es construir una nueva version modular, API-first, con PWA touch y agente local para hardware, migrando funcionalidad por dominios y comparando contra el sistema actual como referencia.

## Pendientes

- Auditar migraciones completas para detectar incompatibilidades PostgreSQL.
- Confirmar todas las rutas KDS y middlewares efectivos.
- Levantar matriz real de permisos por rol/accion.
- Inventariar estados exactos de orden, item, pago, caja y cocina.
- Definir pruebas de regresion para pagos, caja, tickets, cocina, folios y reportes.
