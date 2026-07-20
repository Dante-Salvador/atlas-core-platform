# Reglas de negocio actuales

## Objetivo del documento

Documentar las reglas de negocio observadas en el sistema actual para conservar, revisar o redisenar su comportamiento en la nueva plataforma hotel + POS.

## Indice interno

- [Nota de alcance](#nota-de-alcance)
- [Resumen por modulo](#resumen-por-modulo)
- [Reglas de negocio por modulo](#reglas-de-negocio-por-modulo)
- [Flujos principales](#flujos-principales)
- [Validaciones detectadas](#validaciones-detectadas)
- [Tablas afectadas](#tablas-afectadas)
- [Servicios usados](#servicios-usados)
- [Impresiones](#impresiones)
- [Dependencias](#dependencias)
- [Riesgos funcionales](#riesgos-funcionales)
- [Conclusiones](#conclusiones)
- [Pendientes](#pendientes)

## Nota de alcance

Este documento resume reglas identificadas en el analisis previo del Laravel actual `C:\da-pos`. No se ejecutaron comandos sobre el proyecto actual desde esta carpeta documental.

Cuando una regla no quedo comprobada por codigo, se marca como `No verificado`.

## Resumen por modulo

| Modulo | Regla central | Tablas afectadas | Servicios clave | Riesgo |
|---|---|---|---|---|
| POS | Crear y operar ordenes con items, variantes, pagos, cocina y ticket | `orders`, `order_items`, `payments` | `PosPaymentService`, `PosSplitPaymentService`, `PosPrinterService`, `KitchenPrinterService` | Critico |
| Caja | Operar contra una sesion de caja abierta | `cash_sessions`, `cash_movements`, `payments`, `orders` | `PosPrinterService` y controladores de caja | Critico |
| Pagos | Registrar pagos completos, rapidos o divididos sin romper saldos | `payments`, `orders`, `order_items` | `PosPaymentService`, `PosSplitPaymentService` | Critico |
| Cocina/KDS | Enviar items a cocina y producir impresion de preparacion | `orders`, `order_items`, `kitchens` | `KitchenPrinterService` | Alto |
| Reportes | Consultar ventas, pagos y reimprimir tickets | `orders`, `payments`, `cash_sessions`, `cash_movements` | `PosPrinterService` | Alto |
| Productos | Vender productos y variantes con nombre/precio/impuesto correctos | `products`, `product_variants`, `order_items` | No verificado | Alto |
| Usuarios/permisos | Mostrar navegacion y accesos segun rol | `users`, tablas Spatie | Spatie permissions | Alto |
| Hotel | Reglas actuales No verificadas | No verificado | No verificado | Pendiente |

## Reglas de negocio por modulo

### POS / ventas

- Una venta se representa como una orden (`Order`) con items (`OrderItem`).
- El POS permite agregar productos y variantes a la orden.
- El POS se conecta con pagos, cocina, impresion y posiblemente mesas/floor.
- Los items deben conservar datos suficientes para reportes, tickets, cocina y pagos divididos.
- El frontend POS depende de rutas nombradas y atributos `data-*` definidos en Blade.
- Las variantes deben distinguirse correctamente; se detecto riesgo si `product_variant_id` no participa en asignacion o deduplicacion de items.

### Caja y sesiones

- La operacion de caja depende de encontrar una sesion abierta.
- El patron detectado busca caja abierta por estado: `CashSession::where('status', CashSession::STATUS_OPEN)`.
- La caja no quedo verificada como scoped por sucursal, terminal o turno.
- `CashSession::wasOpenedBeforeToday()` devuelve `false`, lo que indica que la app permite operacion 24h sin bloqueo automatico por cambio de dia.
- Apertura, cierre, pagos y movimientos de caja afectan reportes y tickets.

### Pagos, cancelaciones y split payment

- Los pagos se registran en `payments` y se asocian a ordenes.
- Split payment usa datos como `split_item_ids`, `split_selections` y `source = pos_split_payment`.
- El sistema evita mezclar ciertos flujos cuando una orden ya tiene pagos parciales; el mensaje detectado indica continuar desde "Dividir cuenta".
- Pagos, caja, tickets, folios y reportes son una zona critica.
- Reglas de cancelacion/devolucion completas: No verificado.

### Cocina / KDS

- El POS puede enviar ordenes/items a cocina.
- Cocina/KDS se relaciona con `KitchenPrinterService`.
- La impresion de cocina es distinta al ticket POS.
- KDS aparecio como grupo de rutas separado; su proteccion por autenticacion debe revisarse.

### Reportes y cierres

- Reportes consultan ventas, pagos, caja y ordenes.
- Existen consultas con `DB::raw`, `COALESCE` y otros patrones SQL.
- La reimpresion de ticket POS desde reportes usa `PosPrinterService::reprintReceipt($order)`.
- No se verifico que desde reportes se reimpriman todas las copias de cocina o copias especiales.

### Productos, precios e impuestos

- POS usa productos y variantes.
- Se detecto armado de nombre compuesto con producto + variante.
- Hay logica especifica alrededor de variante `Unico`.
- Reglas completas de impuestos, descuentos y promociones: No verificado.

### Usuarios, permisos y seguridad

- El menu principal es dependiente de roles: Cajero, Mesero, Gerente, Admin y SuperAdmin.
- La navegacion no debe considerarse seguridad suficiente.
- Deben validarse middlewares, rutas y permisos reales por accion.
- `EnsureModuleEnabled` usa `tenantId = 1`, lo que limita la regla actual de modulos por tenant.

### Hotel / hospedaje

- Reglas de habitaciones, reservas, check-in, check-out, huespedes y cargos: No verificado en el Laravel actual analizado.
- Para la nueva plataforma, hotel debe documentarse como dominio propio, no como extension menor del POS.

## Flujos principales

### Flujo POS basico

1. Usuario entra al POS desde menu autorizado.
2. Se carga la pantalla POS con datos y rutas en Blade.
3. `pos-sale.js` orquesta productos, carrito, mesa/orden y acciones.
4. Se agregan items a una orden.
5. Se envia a cocina si aplica.
6. Se cobra con pago completo, rapido o dividido.
7. Se imprime ticket POS.
8. La venta queda disponible para reportes.

### Flujo caja

1. Usuario entra a caja.
2. El sistema busca sesion de caja abierta.
3. Si no existe, se realiza apertura.
4. Durante la sesion se registran pagos y movimientos.
5. Apertura/cierre pueden imprimir comprobante y abrir cajon.
6. El cierre consolida datos para reportes.

### Flujo split payment

1. Se identifica una orden con items pendientes.
2. Se seleccionan items o montos para dividir.
3. Se registra pago parcial con detalles.
4. La orden conserva estado parcial hasta completar saldo.
5. Si ya hay pagos parciales, el sistema fuerza continuidad por el flujo de dividir cuenta.

### Flujo cocina/KDS

1. POS identifica items que requieren preparacion.
2. Se envia orden o items a cocina.
3. KDS muestra trabajo pendiente.
4. `KitchenPrinterService` imprime comanda si aplica.
5. Estado de preparacion se refleja en operacion.

### Flujo reimpresion desde reportes

1. Usuario consulta reporte de ventas/ordenes.
2. Selecciona una orden.
3. La ruta de reimpresion llama a `PosPrinterService::reprintReceipt($order)`.
4. Se imprime ticket POS.

## Validaciones detectadas

| Validacion | Modulo | Estado |
|---|---|---|
| Caja abierta antes de operar caja | Caja | Detectado |
| Estado abierto/cerrado de `CashSession` | Caja | Detectado |
| Continuar split si hay pagos parciales | Pagos | Detectado |
| Rutas por rol/menu | Seguridad | Detectado en navegacion |
| Modulo habilitado por tenant | Admin/modulos | Detectado, pero con `tenantId = 1` |
| Variante de producto al agregar item | POS | Riesgo detectado |
| Autenticacion de KDS | Seguridad | No verificado; requiere revision |
| Validaciones de hotel | Hotel | No verificado |

## Tablas afectadas

| Flujo | Tablas |
|---|---|
| Venta POS | `orders`, `order_items`, `payments`, `products`, `product_variants` |
| Pago rapido | `payments`, `orders`, `cash_sessions`, `cash_movements` |
| Split payment | `payments`, `orders`, `order_items` |
| Caja | `cash_sessions`, `cash_movements`, `payments`, `orders` |
| Cocina/KDS | `orders`, `order_items`, `kitchens` |
| Reportes | `orders`, `order_items`, `payments`, `cash_sessions`, `cash_movements` |
| Configuracion POS | `pos_settings` |
| Seguridad | `users`, tablas Spatie |

## Servicios usados

| Servicio | Uso |
|---|---|
| `PosPaymentService` | Registro de pagos POS |
| `PosSplitPaymentService` | Division de cuenta/pagos parciales |
| `SaleFolioService` | Folios de venta |
| `PosPrinterService` | Tickets POS, apertura/cierre de caja, reimpresion |
| `KitchenPrinterService` | Impresion de cocina/KDS |
| `PosCartService` | Servicio placeholder detectado; implementacion No verificada |
| `PosKitchenService` | Servicio placeholder detectado; implementacion No verificada |

## Impresiones

| Impresion | Servicio | Dependencias |
|---|---|---|
| Ticket POS | `PosPrinterService` | `PosSetting::first()`, `pos_printer_name`, impresora Windows |
| Apertura de caja | `PosPrinterService::printCashOpening()` | Misma ruta de impresion POS |
| Cierre de caja | `PosPrinterService::printCashClose()` | Misma ruta de impresion POS |
| Reimpresion POS | `PosPrinterService::reprintReceipt($order)` | Reportes/orden |
| Cocina/KDS | `KitchenPrinterService` | Cocina y preparacion |
| Cajon de dinero | Acoplado a payload de impresion | Pulso antes de corte |

## Dependencias

| Dependencia | Impacto funcional |
|---|---|
| `PosSetting::first()` | Configuracion global para POS, caja e impresion |
| Impresora Windows local | Tickets, caja y cajon dependen del entorno fisico |
| Browser session / JS state | Riesgo si se usa como estado operativo critico |
| Rutas nombradas | Contrato fuerte entre Blade y JS |
| Atributos `data-*` | Contrato fuerte entre Blade y JS |
| MySQL raw SQL | Riesgo para PostgreSQL |
| Roles/permisos | Acceso operativo y navegacion |

## Riesgos funcionales

| Riesgo | Modulo | Impacto |
|---|---|---|
| Caja abierta global sin sucursal/terminal | Caja | Mezcla de operaciones y cierres incorrectos |
| Configuracion global de POS | POS/caja/impresion | Mala impresora o regla para otra terminal |
| Split payment acoplado a items | Pagos | Saldos incorrectos si se alteran items |
| Variante no conservada | POS/productos | Venta de variante equivocada o reporte incorrecto |
| Reimpresion parcial | Reportes/impresion | Ticket reimpreso no igual al flujo original |
| KDS sin auth verificada | Cocina/seguridad | Exposicion operativa |
| SQL MySQL-specific | Reportes/POS | Fallos en PostgreSQL |
| JS grande y acoplado | POS/caja | Regresiones visuales y operativas |
| Impresion directa al servidor | Impresion/caja | Fallos en nube o tablets |

## Conclusiones

Las reglas actuales estan fuertemente concentradas en POS, caja, pagos, cocina, reportes e impresion. La operacion actual parece funcional para restaurante local, pero las reglas no estan preparadas de forma limpia para multi-sucursal, nube, tablets ni multi-negocio.

La nueva plataforma debe rescatar los comportamientos de negocio, pero redisenar los limites: caja por sucursal/terminal/turno, impresion desacoplada, pagos como dominio protegido, y hotel como dominio propio.

## Pendientes

- Confirmar reglas exactas de cancelaciones, devoluciones, descuentos e impuestos.
- Levantar reglas completas de hotel: habitaciones, reservas, huespedes, cargos, check-in y check-out.
- Verificar middlewares reales de cada ruta critica.
- Documentar estados exactos de orden, item, pago, caja y cocina.
- Crear matriz de regresion para pagos, caja, cocina, tickets, folios y reportes antes de migrar.
