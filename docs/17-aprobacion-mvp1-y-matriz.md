# 17. AprobaciÃ³n MVP 1 y Matriz de Versiones

> **Actualizacion de arquitectura (2026-07-12).** Se aprueba Laravel + Blade +
> Tailwind CSS + Vite como stack de interfaz. Inertia/Vue queda retirado. El
> login operativo usa `username` + password; email es opcional. Las migraciones
> originales se preparan para una reconstruccion limpia posterior que aun no
> esta autorizada.

**Estado del documento:** Aprobado documentalmente por seleccion de Opcion A.  
**Estado del MVP 1:** Aprobado documentalmente.  
**Estado de la matriz de versiones:** Aprobada documentalmente.  
**Estado de Laravel:** Laravel 12 operativo; login y panel temporal preparados en Blade; sin dashboard, sidebar ni modulos funcionales.  
**Motor temporal definido para revisiÃ³n:** MySQL, con migraciÃ³n futura prevista a PostgreSQL.
**Nombre comercial del nuevo sistema:** Atlas Core.  
**Sistema anterior / referencia funcional:** DA POS.

## 1. Objetivo del documento

Registrar la aprobacion documental del MVP 1 definitivo y de la matriz de versiones MVP 1, MVP 2 y MVP 3/Futuro, con Opcion A seleccionada. Estado actualizado: Laravel 12 existe en `src`; mediante autorizaciones posteriores se crearon `atlas_core`, las migraciones y los seeders MVP 1. La siguiente compuerta documental es el documento 21 para identidad, contexto y shell autenticado.

Este documento:

- Resume la lÃ­nea base definida en los documentos `14` y `16`.
- Conserva las condiciones y bloqueos identificados en el documento `15`.
- Separa completitud documental, aprobaciÃ³n del usuario y autorizaciÃ³n tÃ©cnica.
- Presenta listas de comprobaciÃ³n verificables.
- Registra la Opcion A seleccionada por el usuario.
- Conserva la separación entre aprobación documental y autorización técnica. La base de datos ya fue completada posteriormente, pero este documento no autoriza por sí solo código de autenticación, pantallas o módulos.

Este documento cierra la aprobacion documental del alcance ya corregido. Las acciones de base de datos fueron autorizadas y ejecutadas en etapas posteriores. La implementación de identidad/UI sigue requiriendo aprobación separada del documento 21 y autorización explícita de código.

## Estado actualizado posterior a Fase 0 tecnica

Laravel 12 existe en `C:\pos-hotel-platform\src`, arranca correctamente y tiene `APP_KEY` configurada.

Posteriormente se aprobaron y ejecutaron de forma controlada las etapas de base de datos:

- Base `atlas_core` creada.
- Migraciones base Laravel ejecutadas.
- 66 migraciones MVP 1 ejecutadas.
- Seeders mínimos MVP 1 ejecutados.
- Validación post-instalación aprobada.
- Sin migraciones pendientes.

El proyecto todavía no tiene login, dashboard, sidebar, rutas funcionales, controladores propios, vistas propias ni módulos de aplicación.

Reglas vigentes para la siguiente etapa:

- No avanzar código sin autorización explícita de Fase 1.
- No reinstalar ni repetir migraciones o seeders.
- El documento 21 está aprobado; no implementar pantallas antes de una autorización separada de código.
- No implementar POS, caja, hotel, pagos, KDS, reportes o impresión funcional durante el shell inicial.
- No instalar Inertia/Vue hasta autorizar versiones y alcance de implementación.

Orden obligatorio antes de desarrollo funcional:

1. Tomar `21-fase-1-identidad-contexto-shell.md` como especificación documental aprobada.
2. Preparar el prompt de implementación conforme a su alcance.
3. Verificar versiones compatibles de Inertia + Vue.
4. Autorizar separadamente archivos, dependencias y ajuste idempotente de permisos.
5. Autorizar separadamente la implementación real de Fase 1.

## 2. Documentos revisados

**Tabla 1. Estado de los documentos de referencia**

| Documento | Estado documental | Requiere aprobaciÃ³n | Observaciones |
|---|---|---:|---|
| `00-indice-general.md` | Completo y actualizado. | No | Define el orden documental y remite la siguiente compuerta al documento 21 |
| `14-mvp-1-definitivo.md` | Aprobado documentalmente. | No | Base contractual documental de MVP 1 |
| `15-bloqueos-arranque-tecnico.md` | Completo documentalmente. | No | Concluye â€œArranque tÃ©cnico condicionadoâ€ y clasifica siete condiciones |
| `16-matriz-versiones-mvp.md` | Aprobada documentalmente. | No | Distribuye funciones entre MVP 1, MVP 2 y MVP 3/Futuro |
| `17-aprobacion-mvp1-y-matriz.md` | Aprobado documentalmente y actualizado. | No | Registra Opcion A y el avance posterior de base de datos |
| `18-modelo-fisico-mysql-mvp1.md` | Validado como base del plan de migraciones. | Si | Recibio auditoria con ajustes mayores; correcciones aplicadas a IDs, pagos, idempotencia, split, caja, hotel, impresion, trazabilidad, compatibilidad local/produccion futura, orden de migraciones y seeders minimos; no genera SQL ni modifica base de datos |

La revision de estos documentos queda cerrada documentalmente con Opcion A seleccionada. En particular:

- El documento `14` queda aprobado documentalmente como contrato de MVP 1.
- El documento `16` queda aprobado documentalmente como matriz de versiones.
- Este documento `17` registra la decision del usuario.

## 3. Estado actual del proyecto

El proyecto cierra la etapa documental de MVP 1 y matriz. Laravel 12 ya existe como cascaron tecnico, pero el proceso vuelve al orden correcto: validar base fisica, planear migraciones, preparar MySQL/base de datos y solo despues avanzar codigo.

**Tabla 2. Estado actual de los elementos de decisiÃ³n**

| Elemento | Estado actual | Aprobado | Pendiente | Observaciones |
|---|---|---:|---:|---|
| Alcance de MVP 1 | Aprobado documentalmente. | Si | No | Definido en el documento 14 |
| Exclusiones de MVP 1 | Aprobadas documentalmente. | Si | No | Incluyen split avanzado, reparto avanzado de propina, promociones, descuentos avanzados e integraciones futuras |
| Matriz MVP 1/MVP 2/MVP 3 | Aprobada documentalmente. | Si | No | Definida en el documento 16 |
| Condiciones de arranque | Fase 0 permitida. | Si | No | Clasificadas en el documento 15 |
| Combinacion tecnologica exacta | Pendiente de validar en Fase 0. | No | Si | PHP, Composer, Node, NPM, MySQL, Laravel, Inertia y Vue; sin fijar versiones sin revisar ambiente local |
| Estrategia final de IDs | Cerrada documentalmente. | Si | No | `id` BIGINT autoincremental interno y `public_id` UUID en tablas criticas |
| Reglas minimas de concurrencia | Cerradas documentalmente. | Si | No | Caja, mesas/ordenes, pagos, hotel e impresion quedan contemplados |
| Matriz minima de roles, permisos y PIN | Cerrada documentalmente para MVP 1. | Si | No | Puede ampliarse por modulo sin bloquear Fase 0 |
| Modo de turno del piloto | Condicionado de implementacion. | No | Si | Se define antes del modulo Caja |
| Impresora POS y topologia del agente | Condicionado. | No | Si | Requisito del corte fisico y de UAT |
| Datos iniciales de Onix y habitaciones | No bloqueantes para Fase 0. | Si | No | Tarifa, ocupacion, amenidades de Onix y numeros exactos se cargaran como datos configurables/seeders |
| Responsables UAT | Condicionados para UAT. | No | Si | No bloquean Fase 0 |
| Laravel 12 | Operativo; GET `/` muestra welcome estándar. | Si | No | Aún sin autenticación ni módulos funcionales |
| Base `atlas_core` | Creada, migrada, sembrada y validada. | Si | No | 74 tablas y 69 registros de migraciones en la validación aprobada |
| Migraciones MVP 1 | Ejecutadas. | Si | No | 000001 a 000066 en estado Ran |
| Seeders MVP 1 | Ejecutados. | Si | No | Datos mínimos iniciales validados |
| Fase 1 identidad/contexto/shell | Especificación aprobada documentalmente. | Si | No | Documento 21 cierra roles, permisos, modalidad, módulos, caja global acotada, operador/autorizador y auditoría; no autoriza código por sí solo |

Estado consolidado:

- Documentacion de MVP 1: aprobada documentalmente.
- Documentacion de la matriz: aprobada documentalmente.
- Aprobacion del MVP 1: registrada documentalmente.
- Aprobacion de la matriz: registrada documentalmente.
- Decision del usuario en este documento: Opcion A seleccionada.
- Laravel 12 y base MVP 1: operativos y validados.
- Siguiente paso obligatorio: preparar y autorizar separadamente el código de Fase 1 conforme al documento 21 aprobado.

## 4. Resumen del MVP 1 definitivo

MVP 1 de **Atlas Core** queda definido como **DA POS actual reconstruido funcionalmente con arquitectura nueva + hotel basico integrado**, en modalidad de **piloto transaccional integrado**. DA POS queda solo como sistema anterior y referencia funcional.

- Una empresa activa.
- Una sucursal activa.
- Una terminal principal.
- Un restaurante con venta en mesa y venta rÃ¡pida.
- Un hotel con operaciÃ³n bÃ¡sica.
- Una caja por terminal, turno y cajero.
- PreparaciÃ³n bÃ¡sica mediante KDS.
- ImpresiÃ³n POS mediante agente local.
- Inventario directo y bÃ¡sico.

Debe demostrar dos recorridos:

1. Venta en mesa o rÃ¡pida â†’ preparaciÃ³n â†’ cobro completo o split bÃ¡sico â†’ caja â†’ ticket final/parcial â†’ salida directa de inventario.
2. Reserva â†’ check-in â†’ cargo de restaurante â†’ folio â†’ liquidaciÃ³n â†’ check-out.

El alcance documental de MVP 1 incluye:

| Ãrea | Alcance conservado |
|---|---|
| NÃºcleo tÃ©cnico | Laravel nuevo cuando sea autorizado, MySQL portable a PostgreSQL, API-first, Inertia/Vue, PWA base y arquitectura modular por dominios |
| Contexto | Tenant, sucursal y terminal preparados; una unidad activa de cada tipo |
| Seguridad | Login, usuarios, roles/permisos base, PIN mÃ­nimo y auditorÃ­a base |
| ConfiguraciÃ³n | Empresa, sucursal, terminal, Ã¡reas, mesas, habitaciones, dispositivos e impresoras lÃ³gicas |
| CatÃ¡logos | Productos, categorÃ­as, variantes, modificadores, clientes, huÃ©spedes, tipos y habitaciones |
| Caja | Apertura, turno, movimientos, cierre, esperado, declarado y diferencia |
| Pagos | Efectivo, tarjeta manual con referencia/autorizaciÃ³n, pago mixto, propina simple y split bÃ¡sico por selecciÃ³n de items |
| POS | Mesa, venta rÃ¡pida, orden persistente, descuentos bÃ¡sicos, acciones por item, precuenta, cancelaciÃ³n auditada, cobro completo/parcial, control pagado/pendiente, ticket final/parcial y comanda |
| Hotel/PMS | Reservas, calendario, tarifas, anticipos, check-in/out, estancia, folio y estados mÃ­nimos |
| Cargo a habitaciÃ³n | Estancia activa, relaciÃ³n completa, cargo pendiente, liquidaciÃ³n y auditorÃ­a |
| KDS | Centros bÃ¡sicos, routing mÃ­nimo y estados pendiente, en preparaciÃ³n, listo y cancelado |
| Hardware | Agente base, cola, impresora POS, KDS, cajÃ³n preparado y reintentos |
| Fiscal | Datos fiscales, series, folios y documento interno claramente no timbrado |
| Inventario | Existencias, entradas, salidas, ajustes y salida directa por variante inventariable |

No se modifica ninguna regla del documento `14`.

Detalle hotelero real agregado a la base documental:

- Tipos y cantidades: Estandar 3, Queen 1, Doble 5, Diamante 1, Habitacion King 1, Habitacion Suite 1 y Onix 1; total 13 habitaciones.
- Tarifas base: Estandar $885.00, Queen $990.00, Doble $1,100.00, Diamante $1,600.00, Habitacion King $1,600.00, Habitacion Suite $2,100.00 y Onix pendiente de completar; no bloquea Fase 0.
- Ocupacion: Estandar 2, Queen 2, Doble 3 con extra +$300, Diamante 3 con extra +$300 hasta dos extras, King 2 con extra +$300, Suite 4 con extra +$300 hasta dos adicionales y Onix pendiente de completar; no bloquea Fase 0.
- Impuestos y horarios: IVA 16%, impuesto por hospedaje 2%, check-in 2:00 PM y check-out 12:00 PM.
- Estados visuales configurables: verde, verde bajito, blanco, amarillo, morado, rojo claro y turquesa segun significado operativo; no deben hardcodearse.
- Flujo MVP 1 hotelero: reserva, anticipo, pago completo, pago con descuento, cortesia, no show, cancelacion 48 horas, salida anticipada con cobro, check-in, check-out, estado de habitacion, cargo restaurante a habitacion, liquidacion y corte/reporte diario.
- Corte diario tipo Excel: fecha, elaboro, efectivo en caja, concepto, forma de pago, precio, cobro tarjeta, numero de comanda, gastos, importe, total efectivo, gasto total, total y venta total, relacionado con caja, usuario, habitacion, huesped, reserva/estancia, pagos y gastos.

Decisiones hoteleras cerradas para MVP 1: misma caja general por sucursal, terminal, turno y cajero; reportes separados por origen restaurante, hotel, cargos a habitacion, gastos y otros movimientos; anticipo configurable con valor operativo inicial sugerido de 50%; cortesia con PIN/autorizador y auditoria; salida anticipada cobra completo por defecto salvo excepcion autorizada con PIN; no show conserva anticipo si no cancela 48 horas antes, con politica configurable; Onix queda como tipo pendiente de completar tarifa, ocupacion y amenidades, sin bloquear arranque tecnico; numeros exactos de habitaciones quedan como datos iniciales/seeding pendiente, sin bloquear estructura tecnica.

Precisiones obligatorias:

- Pago mixto sÃ­ pertenece a MVP 1.
- Pago mixto puede liquidar una cuenta completa o una liquidaciÃ³n parcial; los mÃ©todos deben sumar exactamente el importe correspondiente.
- Split payment bÃ¡sico por selecciÃ³n de items pertenece a MVP 1.
- El split bÃ¡sico incluye cobro parcial, items pagados/pendientes, ticket parcial cuando aplique, auditorÃ­a y protecciÃ³n contra doble cobro.
- DivisiÃ³n por persona avanzada, recomposiciÃ³n de cuentas, mÃºltiples tickets fiscales internos, reglas complejas por persona y reaperturas avanzadas pertenecen a MVP 2.
- Descuento global bÃ¡sico pertenece a MVP 1.
- Descuento colaborador/asociado por item pertenece a MVP 1.
- Propina simple pertenece a MVP 1.
- Reparto avanzado de propina, promociones y descuentos combinables pertenecen a MVP 2.
- Quitar item en borrador no genera cancelaciÃ³n de cocina.
- Cancelar item enviado exige auditorÃ­a y efectos definidos en KDS, impresiÃ³n, inventario y totales.
- KDS bÃ¡sico es obligatorio.
- La impresora de cocina es opcional si KDS cubre la preparaciÃ³n.
- La impresora POS fÃ­sica es requisito de UAT, no una autorizaciÃ³n para avanzar `src`.
- Fiscal preparado no significa CFDI timbrado.
- El inventario de MVP 1 descuenta unidad vendible, no recetas.

## 5. Resumen de la matriz MVP 1 / MVP 2 / MVP 3

La matriz del documento `16` distribuye el alcance sin cambiar el contrato de MVP 1:

| VersiÃ³n | DefiniciÃ³n | Contenido resumido |
|---|---|---|
| MVP 1 | DA POS actual reconstruido con arquitectura nueva + hotel bÃ¡sico integrado; piloto transaccional integrado | MySQL portable, nÃºcleo, seguridad, configuraciÃ³n, catÃ¡logos, caja, split bÃ¡sico, pagos, descuentos bÃ¡sicos, propina simple, acciones por item, POS base, PMS, cargo a habitaciÃ³n, KDS, agente, fiscal preparado e inventario mÃ­nimo |
| MVP 2 | AmpliaciÃ³n operativa | Split avanzado por persona/recomposiciÃ³n/reaperturas y mÃºltiples tickets fiscales internos, reparto avanzado de propina, promociones/descuentos combinables, POS avanzado, KDS/Expo, housekeeping/mantenimiento, reportes, inventario y UI/PWA ampliados |
| MVP 3/Futuro | Proveedores, escala y automatizaciÃ³n | PAC, banco automÃ¡tico, cerraduras, encoder, biomÃ©trico, APK/iOS, delivery, channel manager, reservas pÃºblicas, escala multiunidad, offline e inventario avanzado |

Reglas de interpretaciÃ³n:

- El documento `12` conserva el alcance acumulado.
- El documento `13` divide ese alcance en MVP 1, MVP 2 y MVP 3.
- El documento `14` define el MVP 1 definitivo.
- El documento `15` concluye â€œArranque tÃ©cnico condicionadoâ€.
- El documento `16` deja la matriz lista para revisiÃ³n.
- Este documento `17` registra la aprobacion documental mediante Opcion A.

Las funciones preparadas en datos no se convierten automÃ¡ticamente en pantallas o flujos de MVP 1. La preparaciÃ³n tampoco permite inventar SDK, API, campos o estados propietarios de proveedores no confirmados.

## 6. Condiciones heredadas del documento 15

Las siete condiciones del documento `15` se conservan con una actualizaciÃ³n explÃ­cita de alcance:

1. AprobaciÃ³n formal del documento `14` y sus exclusiones.
2. AprobaciÃ³n de la matriz mÃ­nima de roles, permisos y acciones protegidas por PIN.
3. AceptaciÃ³n operativa de que split payment bÃ¡sico por items entra en MVP 1 y sus casos avanzados quedan fuera, junto con el alcance mÃ­nimo de descuento global, descuento colaborador/asociado y propina simple.
4. DefiniciÃ³n del modo de turno normal o extendido de la sucursal piloto.
5. SelecciÃ³n de impresora POS y definiciÃ³n del sistema operativo y topologÃ­a del agente local para UAT.
6. DefiniciÃ³n de versiones compatibles de Laravel, PHP, MySQL, Vue e Inertia, mÃ¡s criterios de portabilidad a PostgreSQL.
7. DefiniciÃ³n de datos iniciales y responsables de UAT.

El documento `16` agrega como compuerta documental su propia aprobaciÃ³n formal.

La redacciÃ³n anterior del documento `15` que excluÃ­a toda propina y descuento queda superada para esta revisiÃ³n por los documentos `14` y `16` actualizados. El documento `15` no autoriza por sÃ­ solo alcance ni desarrollo.

**Tabla 3. Condiciones y efecto sobre el arranque**

| CondiciÃ³n | Cumplida | Pendiente | Bloquea plan tÃ©cnico | Bloquea avanzar `src` |
|---|---:|---:|---:|---:|
| Documento 14 completo documentalmente | SÃ­ | No | No | No |
| Aprobacion formal del documento 14 | Si | No | No | No |
| Documento 16 completo documentalmente | SÃ­ | No | No | No |
| Aprobacion formal del documento 16 | Si | No | No | No |
| Decision registrada en documento 17 | Si | No | No | No |
| Stack local PHP/Composer/Node/NPM/MySQL/Laravel/Inertia/Vue validado | No | Si | No | Si |
| Matriz minima de roles, permisos y PIN | Si | No | No | No |
| AceptaciÃ³n de split bÃ¡sico dentro, split avanzado fuera y alcance mÃ­nimo de descuentos/propina | No | SÃ­ | SÃ­, para congelar ejecuciÃ³n | No por sÃ­ sola |
| Modo de turno del piloto | Condicionado de implementacion. | No | Si | Se define antes del modulo Caja |
| Impresora POS y topologia del agente | Condicionado. | No | Si | Requisito del corte fisico y de UAT |
| Datos iniciales de Onix y habitaciones | Si | No | No | No |
| Responsables UAT | No | Si | No | No |
| Proveedores PAC/banco/acceso definidos | No | SÃ­ | No | No |

En el momento original de esta aprobación quedó congelado el cascarón Laravel 12. Las etapas de base de datos fueron autorizadas y completadas posteriormente; la autorización pendiente actual corresponde al código de Fase 1.

La validacion minima del stack local usa `php -v`, `composer -V`, `node -v`, `npm -v`, `mysql --version` y `git --version`. Laravel 12 ya existe como cascaron; las carencias pendientes de MySQL/Git no habilitan codigo ni migraciones.

La matriz minima de roles/PIN queda cerrada en el documento 18 y puede ampliarse por modulo. La tarifa, ocupacion y amenidades de Onix, junto con los numeros exactos de habitaciones, no bloquean Fase 0 y se cargaran despues como datos configurables o seeders.

## 7. Puntos que requieren aprobaciÃ³n formal

El usuario selecciono expresamente Opcion A y aprueba documentalmente:

1. El documento `14` completo como contrato de MVP 1.
2. Las exclusiones expresas del MVP 1.
3. El documento `16` como distribuciÃ³n final entre MVP 1, MVP 2 y MVP 3/Futuro.
4. La inclusiÃ³n de split payment bÃ¡sico por selecciÃ³n de items, cobro parcial, pagados/pendientes, ticket parcial, auditorÃ­a y protecciÃ³n contra doble cobro.
5. La aplicaciÃ³n de efectivo, tarjeta manual o pago mixto a liquidaciones completas o parciales.
6. La inclusiÃ³n de descuento global bÃ¡sico y descuento colaborador/asociado por item en MVP 1.
7. La inclusiÃ³n de propina simple sin reparto avanzado en MVP 1 y su convivencia con split sin romper totales.
8. Las acciones mÃ­nimas por item y las reglas de cancelaciÃ³n antes/despuÃ©s de cocina.
9. La permanencia de divisiÃ³n por persona avanzada, recomposiciÃ³n, mÃºltiples tickets fiscales internos, reglas complejas por persona, reaperturas avanzadas, reparto avanzado de propina, promociones y descuentos combinables en MVP 2.
10. La permanencia de PAC, banco automÃ¡tico, cerraduras, encoder, biomÃ©trico, APK e integraciones externas en MVP 3/Futuro.
11. MySQL temporal con diseÃ±o portable a PostgreSQL.
12. KDS bÃ¡sico como mÃ­nimo obligatorio e impresora de cocina opcional en MVP 1.
13. Inventario directo bÃ¡sico en MVP 1 y avanzado en MVP 3/Futuro.
14. Fiscal preparado sin PAC en MVP 1.
15. Una empresa, una sucursal y una terminal activas durante el piloto.
16. La opciÃ³n de decisiÃ³n A, B, C o D de la secciÃ³n 14.

La aprobación documental registrada no equivale por sí sola a autorización técnica. Las autorizaciones posteriores completaron la base de datos; modificar `src` y escribir código de Fase 1 todavía requiere una autorización separada.

## 8. Puntos que quedan aceptados como base documental

En esta seccion, "base documental" significa que los puntos quedan aprobados para pasar a Fase 0 tecnica controlada.

Quedan completos documentalmente:

- La definiciÃ³n de MVP 1 como piloto transaccional integrado.
- Los dos recorridos transaccionales obligatorios.
- La asignaciÃ³n de funciones entre MVP 1, MVP 2 y MVP 3/Futuro.
- La convivencia de pago mixto y split bÃ¡sico: el primero combina mÃ©todos y el segundo selecciona items para una liquidaciÃ³n parcial.
- El control de items pagados/pendientes, tickets parciales y bloqueo de doble cobro.
- La decisiÃ³n temporal MySQL primero y la migraciÃ³n futura a PostgreSQL.
- El uso de decimal, foreign keys, timestamps, estados string/catÃ¡logos y soft deletes donde apliquen.
- La exclusiÃ³n de JSONB especÃ­fico de PostgreSQL y enums nativos cerrados en MVP 1.
- Los dos descuentos bÃ¡sicos, la propina simple y las acciones mÃ­nimas por item.
- Las reglas mÃ­nimas de cancelaciÃ³n antes y despuÃ©s del envÃ­o a cocina.
- La preparaciÃ³n fiscal sin timbrado.
- El inventario bÃ¡sico directo.
- Reglas reales del hotel: 13 habitaciones, tarifas conocidas, impuestos, horarios, estados visuales configurables, flujo hotelero mÃ­nimo y corte diario tipo Excel.
- El KDS bÃ¡sico.
- La arquitectura modular por dominios.
- El enfoque API-first con Inertia/Vue y PWA.
- El contexto tenant/sucursal/terminal.
- El agente local y la cola de hardware.
- La prohibiciÃ³n de impresiÃ³n directa desde Laravel.
- Las compuertas de mÃ³dulo, UAT y piloto.
- El uso del sistema actual Ãºnicamente como referencia funcional.
- La prohibiciÃ³n de copiar la arquitectura vieja.

Todos estos puntos quedan aprobados documentalmente para MVP 1 y matriz.

## 9. Puntos que siguen condicionados

Permanecen condicionados para Fase 0, modulo, UAT o piloto:

Stack local a validar en Fase 0, sin fijar versiones antes de revisar el ambiente: PHP, Composer, Node, NPM, MySQL, Laravel, Inertia y Vue. La validacion minima debe usar `php -v`, `composer -V`, `node -v`, `npm -v`, `mysql --version` y `git --version`.

- La linea base detallada del plan tecnico Fase 0.
- La combinaciÃ³n compatible Laravel/PHP/MySQL/Vue/Inertia y los criterios de portabilidad a PostgreSQL.
- La ampliacion por modulo de la matriz operativa de roles, permisos y PIN, partiendo de la base minima ya cerrada en el documento 18.
- La aceptaciÃ³n de exclusiones por operaciÃ³n restaurante.
- El modo de turno del piloto.
- La impresora POS, sistema operativo y topologÃ­a del agente.
- La carga inicial detallada y responsables de UAT; Onix y numeros exactos de habitaciones no bloquean Fase 0.
- El proveedor cloud y la prueba de backup/restauraciÃ³n.
- La UAT de ambos recorridos integrados.
- La salida del MVP 1 a piloto.

Permanecen fuera del bloqueo de creaciÃ³n, pero condicionan su propia integraciÃ³n futura:

- PAC.
- Proveedor de terminal bancaria.
- Cerraduras.
- Encoder.
- Tipo de tarjeta.
- BiomÃ©trico.
- APK o app iOS.
- Agregadores delivery.
- Channel manager.

No debe adelantarse una decisiÃ³n de proveedor mediante una integraciÃ³n ficticia.

## 10. Puntos que NO autorizan desarrollo todavÃ­a

Ninguno de los siguientes hechos autoriza avanzar `src`:

- Que el documento `14` estÃ© completo documentalmente.
- Que el documento `16` estÃ© completo documentalmente.
- Que este documento `17` exista.
- Que el usuario lea los documentos.
- Que se prepare un borrador del plan tÃ©cnico.
- Que MySQL, la portabilidad a PostgreSQL, API-first, Inertia/Vue y PWA estÃ©n definidos conceptualmente.
- Que existan entidades o pantallas descritas.
- Que el sistema actual tenga funciones equivalentes.
- Que un proveedor futuro parezca tÃ©cnicamente viable.
- Que se seleccione una de las opciones sin dejar constancia explÃ­cita.

TodavÃ­a no se autoriza:

- Modificar el cascaron Laravel.
- Instalar dependencias.
- Generar migraciones.
- Ejecutar migraciones.
- Crear modelos, controladores, servicios, jobs, eventos o componentes.
- Crear SQL o base de datos nueva.
- Programar mÃ³dulos.
- Integrar hardware.
- Copiar cÃ³digo o arquitectura del sistema actual.

La aprobación documental registrada no permite avanzar código por sí sola. La base de datos y la aprobación del documento 21 ya fueron completadas; el siguiente paso operativo es emitir una autorización explícita y separada para Fase 1.

## 11. Checklist de aprobaciÃ³n del MVP 1

**Tabla 5. Checklist consolidado de aprobaciÃ³n y bloqueo**

| Checklist | SÃ­/No/Pendiente | Observaciones |
|---|---|---|
| El usuario revisÃ³ el documento 14 completo | Si | No existe constancia en este documento |
| El usuario acepta MVP 1 como piloto transaccional integrado | Si | Requiere decisiÃ³n explÃ­cita |
| El usuario acepta los dos recorridos obligatorios | Si | Restaurante y hotel |
| El usuario acepta una empresa, sucursal y terminal activas | Si | Estructura preparada para futuro |
| El usuario acepta split bÃ¡sico en MVP 1 | Si | SelecciÃ³n de items, cobro parcial, pagados/pendientes y auditorÃ­a |
| El usuario acepta ticket parcial y protecciÃ³n de doble cobro | Si | Bloquea cobro completo directo con parciales activos/aprobados |
| El usuario acepta efectivo, tarjeta manual y mixto en cobros parciales | Si | MÃ©todos suman exactamente cada liquidaciÃ³n |
| El usuario acepta casos avanzados de split fuera de MVP 1 | Si | Persona, recomposiciÃ³n, mÃºltiples tickets fiscales internos, reglas complejas y reaperturas quedan en MVP 2 |
| El usuario acepta descuento global bÃ¡sico | Si | Monto/porcentaje, motivo, PIN, ticket, caja y auditorÃ­a |
| El usuario acepta descuento colaborador/asociado por item | Si | Item, motivo, PIN, ticket y totales |
| El usuario acepta propina simple | Si | Monto/porcentaje, orden/pago, caja y ticket |
| El usuario acepta acciones y cancelaciones mÃ­nimas por item | Si | Borrador frente a enviado; KDS, impresiÃ³n, inventario y totales |
| El usuario acepta MySQL temporal portable a PostgreSQL | Si | Sin JSONB ni enums nativos cerrados |
| El usuario acepta KDS bÃ¡sico e impresora cocina opcional | Si | Impresora POS sÃ­ se valida en UAT |
| El usuario acepta inventario directo bÃ¡sico | Si | Sin recetas ni compras |
| El usuario acepta las 13 habitaciones y tipos reales | Si | Estandar 3, Queen 1, Doble 5, Diamante 1, King 1, Suite 1, Onix 1 |
| El usuario acepta tarifas y reglas hoteleras conocidas | Si | Onix queda pendiente de completar; no bloquea Fase 0 |
| El usuario acepta estados visuales configurables | Si | Colores como catÃ¡logo/configuraciÃ³n, no hardcodeados |
| El usuario acepta corte diario hotelero tipo Excel | Si | Relacionado con caja, usuario, habitaciÃ³n, huÃ©sped, estancia, pagos y gastos |
| Estrategia final de IDs cerrada | Si | `id` BIGINT autoincremental interno y `public_id` UUID externo en tablas criticas |
| Reglas minimas de concurrencia cerradas | Si | Caja, mesas/ordenes, pagos, hotel e impresion contemplados desde MVP 1 |
| Matriz minima roles/PIN cerrada | Si | Roles iniciales y acciones sensibles definidas en documento 18 |
| Onix y numeros exactos de habitaciones no bloquean Fase 0 | Si | Se cargaran como datos configurables o seeders, no hardcodeados |
| El usuario acepta fiscal preparado sin PAC | Si | Nunca mostrar timbrado real |
| El usuario acepta las exclusiones de proveedor y escala | Si | MVP 3/Futuro |
| El usuario aprueba formalmente el documento 14 | Si | Aprobacion documental registrada; no autoriza avanzar codigo |
| El usuario aprueba formalmente el documento 16 | Si | Aprobacion documental registrada; no autoriza avanzar codigo |
| La decision A/B/C/D esta registrada | Si | Opcion A seleccionada |
| El stack local PHP/Composer/Node/NPM/MySQL/Laravel/Inertia/Vue queda validado | Pendiente | Se valida en Fase 0 con `php -v`, `composer -V`, `node -v`, `npm -v`, `mysql --version` y `git --version`; no fijar versiones sin revisar ambiente local |
| Existe autorizacion separada para avanzar `src` | No | Requiere aprobacion previa del modelo fisico y plan de migraciones |

Resultado del checklist de MVP 1: **Aprobado documentalmente.**

## 12. Checklist de aprobaciÃ³n de matriz de versiones

| Checklist | SÃ­/No/Pendiente | Observaciones |
|---|---|---|
| MVP 1 conserva exactamente el alcance del documento 14 | SÃ­ | VerificaciÃ³n documental; no equivale a aprobaciÃ³n del usuario |
| MVP 2 contiene la ampliaciÃ³n operativa | SÃ­ | VerificaciÃ³n documental |
| MVP 3/Futuro contiene proveedores, escala y automatizaciÃ³n | SÃ­ | VerificaciÃ³n documental |
| Split payment bÃ¡sico estÃ¡ en MVP 1 | SÃ­ | Items, cobros parciales, pagados/pendientes, ticket parcial y auditorÃ­a |
| Split avanzado estÃ¡ fuera de MVP 1 | SÃ­ | Persona, recomposiciÃ³n, mÃºltiples tickets fiscales internos, reglas complejas y reaperturas en MVP 2 |
| Descuentos bÃ¡sicos y propina simple estÃ¡n en MVP 1 | SÃ­ | Reglas mÃ­nimas auditadas |
| Reparto avanzado, promociones y descuentos combinables estÃ¡n en MVP 2 | SÃ­ | No amplÃ­an MVP 1 |
| MySQL es temporal y PostgreSQL futuro | SÃ­ | La portabilidad queda como requisito |
| PAC y banco automÃ¡tico estÃ¡n fuera de MVP 1 | SÃ­ | Asignados a MVP 3/Futuro |
| Cerraduras, encoder y biomÃ©trico estÃ¡n fuera de MVP 1 | SÃ­ | Asignados a MVP 3/Futuro |
| APK, apps e integraciones externas estÃ¡n fuera de MVP 1 | SÃ­ | Asignadas a MVP 3/Futuro |
| Funciones preparadas en datos no implican pantalla | SÃ­ | Regla documentada |
| Dependencias y compuertas estÃ¡n identificadas | SÃ­ | VerificaciÃ³n documental |
| El usuario aprobo la matriz | Si | Aprobacion documental registrada mediante Opcion A |

Los valores "Si" de este checklist confirman presencia, coherencia documental y aprobacion documental de la matriz.

Resultado del checklist de matriz: **Aprobada documentalmente.**

## 13. Checklist de congelamiento de Laravel

| Checklist | SÃ­/No/Pendiente | Observaciones |
|---|---|---|
| Documento 14 aprobado formalmente | Si | Aprobacion documental registrada |
| Documento 16 aprobado formalmente | Si | Aprobacion documental registrada |
| Decision del usuario registrada en documento 17 | Si | Opcion A seleccionada |
| Stack local Laravel/Blade/Tailwind/Vite validado | Si | Blade es la capa de vistas; Tailwind y Vite compilan correctamente |
| Documento 18 corregido despues de auditoria con ajustes mayores | Si | IDs, pagos, idempotencia, split, caja, hotel, impresion, trazabilidad y compatibilidad local/produccion futura quedan reforzados documentalmente |
| Alcance y exclusiones congelados documentalmente | Si | Base contractual; no habilita código funcional por sí sola |
| Modelo fisico MySQL MVP 1 validado documentalmente | Si | Base corregida para plan de migraciones |
| Plan de migraciones aprobado | Si | Documento 20 aprobado documentalmente; la creacion real requiere instruccion posterior |
| Proyecto Laravel creado | Si | Laravel 12 existe y arranca en `src` |
| Base MVP 1 preparada | Si | `atlas_core` migrada, sembrada y validada |
| Inertia/Vue | Retirado | Ya no forma parte del stack oficial |
| Migraciones generadas o ejecutadas | Si | Base Laravel y MVP 1 000001–000066 ejecutadas |
| Seeders ejecutados | Si | Seeders mínimos MVP 1 ejecutados y validados |
| CÃ³digo funcional de aplicaciÃ³n iniciado | No | Sin login, dashboard, sidebar o módulos |

Resultado: **Laravel 12 y base MVP 1 operativos; código funcional aún no iniciado.**

La siguiente autorización debe limitarse a la Fase 1 definida en el documento 21. Este documento no autoriza por sí solo modificar `src`.

## 14. Decision registrada del usuario

Opcion A seleccionada por el usuario: aprobar MVP 1 y matriz sin cambios estructurales, considerando las correcciones ya aplicadas.

- [x] **Opcion A: Aprobar MVP 1 y matriz sin cambios estructurales, considerando las correcciones ya aplicadas.**
- [ ] **Opcion B: Aprobar MVP 1 y matriz con ajustes menores.**
- [ ] **Opcion C: No aprobar todavia y solicitar ajustes.**
- [ ] **Opcion D: Regresar a revisar alcance MVP 1.**

Registro de decision:

| Campo | Valor registrado |
|---|---|
| Opcion seleccionada | Opcion A |
| Ajustes solicitados | Ningun cambio estructural adicional; se consideran incorporadas las correcciones previas |
| Motivo o criterio | Cierre documental de MVP 1 y matriz para pasar a plan tecnico Fase 0 |
| Nombre o responsable de la decision | Usuario |
| Fecha de decision | 2026-07-09 |
| Evidencia o referencia | Prompt del usuario solicitando cierre de aprobacion documental |

Reglas:

- La Opcion A queda como unica opcion marcada.
- La aprobacion se registra por instruccion explicita del usuario en este documento.
- La seleccion de una opcion no autoriza por si sola avanzar `src`.
- Cualquier autorizacion para crear migraciones, base de datos o codigo debe darse despues de aprobar el modelo fisico y el plan de migraciones.

## 15. Escenarios posibles de aprobacion

**Tabla 4. Escenarios de decision**

| Escenario | Que significa | Accion siguiente | Avance en `src` permitido |
|---|---|---|---:|
| Opcion A | MVP 1 y matriz se aprueban documentalmente sin cambios estructurales | Auditar modelo fisico MySQL MVP 1 | No |
| Opcion B | Referencia historica; no seleccionada | No aplica en este cierre | No |
| Opcion C | Referencia historica; no seleccionada | No aplica en este cierre | No |
| Opcion D | Referencia historica; no seleccionada | No aplica en este cierre | No |

Con Opcion A seleccionada, "avance en `src` permitido" permanece en "No" dentro de este documento. La autorizacion futura para migraciones, base de datos o codigo debe ser explicita, posterior y separada.
## 16. RecomendaciÃ³n final

Siguiente recomendación operativa:

1. Tomar el documento `21-fase-1-identidad-contexto-shell.md` como especificación aprobada.
2. Preparar el prompt de implementación real dentro de su alcance.
3. Verificar versiones compatibles de Inertia + Vue.
4. Autorizar separadamente archivos, dependencias y ajuste idempotente de permisos.
5. Autorizar separadamente el código de Fase 1.
6. Mantener POS, caja, hotel, KDS, reportes e impresión funcional fuera de esa primera implementación.

La base de datos ya no es el siguiente trabajo. La siguiente compuerta es identidad, contexto operativo y shell autenticado mínimo.

## 17. Conclusiones

El MVP 1 actualizado queda aprobado documentalmente. La matriz de versiones queda aprobada documentalmente. MySQL queda como motor temporal de MVP 1 y PostgreSQL como migracion futura. Split payment basico por items, descuentos basicos, propina simple, acciones/cancelaciones por item, hotel basico real, corte separado por origen y cargo a habitacion quedan dentro del alcance minimo; los casos avanzados permanecen en MVP 2 o Futuro segun la matriz.

Este documento registra Opcion A. Las etapas posteriores de modelo físico, base de datos, migraciones, seeders y validación post-instalación ya fueron completadas mediante autorizaciones separadas.

DA POS queda como sistema anterior y referencia funcional. Atlas Core es el nuevo sistema y no debe copiar la arquitectura vieja, sus componentes monoliticos, su estado global, su SQL legado o especifico del motor ni su impresion directa.

Este documento no autoriza instalar Inertia/Vue, implementar pantallas ni escribir código de aplicación. El documento 21 ya está aprobado; la autorización técnica debe emitirse de forma posterior y separada.

Aprobado documentalmente; siguiente paso recomendado: preparar el prompt de implementación real de Fase 1 sin ejecutarlo todavía.







