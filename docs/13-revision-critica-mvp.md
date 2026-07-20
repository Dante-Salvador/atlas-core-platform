# 13. Revisión Crítica del MVP

## 1. Objetivo del documento

Evaluar críticamente el alcance definido en `docs/12-alcance-mvp-y-backlog.md` y determinar si puede construirse y validarse como una sola primera versión o si debe dividirse en entregas menores.

La revisión contrasta el documento 12 con:

- La arquitectura modular y API-first del documento 04.
- Los requerimientos funcionales del documento 05.
- Las pantallas, módulos y roles del documento 06.
- La arquitectura de hardware del documento 07.
- El orden y dependencias del roadmap del documento 08.
- Las decisiones cerradas y pendientes del documento 09.
- La estructura interna del futuro Laravel del documento 10.
- El modelo conceptual MySQL primero y PostgreSQL futuro del documento 11.

Este documento no reemplaza las decisiones funcionales ya aprobadas. Propone una secuencia de entregas que reduzca riesgo, acelere validación y evite construir todos los dominios a la vez.

Nota de actualización: Esta revisión crítica fue superada parcialmente por decisiones posteriores documentadas en los documentos 14, 16 y 17. MySQL inicial reemplaza PostgreSQL inicial; descuentos básicos, propina simple, split payment básico e inventario básico quedan en MVP 1; y MVP 1 se define como DA POS actual reconstruido funcionalmente con arquitectura nueva + hotel básico integrado, no como piloto mínimo recortado.

## 2. Resumen del MVP definido

El documento 12 reúne en una sola etiqueta “MVP” los siguientes bloques:

- Laravel nuevo cuando sea autorizado, MySQL inicial portable a PostgreSQL futuro, arquitectura modular, API-first, Inertia/Vue y PWA.
- Tenant, sucursal y terminal preparados desde la base.
- Usuarios, roles, permisos, PIN y auditoría.
- Catálogos de restaurante y hotel.
- POS touch completo con mesa, venta rápida, variantes, modificadores, precuenta, propinas, descuentos, pagos divididos, tickets y cancelaciones.
- Caja por terminal, turno y cajero, incluidos turnos extendidos.
- Pagos en efectivo, mixtos, transferencia y tarjeta manual.
- Hotel/PMS con habitaciones, huéspedes, reservas, calendario, tarifas, anticipos, check-in, folio y check-out.
- Cargo de restaurante a habitación.
- KDS por centros de preparación y Expo configurable.
- Agente local, cola de hardware, impresión POS/cocina y cajón.
- Inventario básico.
- Limpieza y mantenimiento medibles.
- Facturación preparada sin PAC.
- Llaves, cerraduras y biométrico preparados sin integración real.
- PWA, UI premium touch y reportes operativos.

La exclusión de PAC, banco automático, cerraduras, encoder, biométrico, APK, offline transaccional, channel manager e inventario avanzado es correcta. El problema no está principalmente en lo que el documento 12 dejó fuera, sino en la cantidad de capacidades internas que todavía dejó dentro de una misma entrega.

## 3. Evaluación general del alcance

**Veredicto: el MVP del documento 12 está demasiado grande para construirse, integrarse y validarse como una sola primera entrega.**

No está demasiado grande como visión acumulada de la primera etapa del producto. Sí está demasiado grande como un único corte de desarrollo y aceptación.

| Dimensión | Evaluación | Motivo |
|---|---|---|
| Dirección técnica | Correcta | Laravel modular, MySQL inicial portable a PostgreSQL futuro, API-first y hardware desacoplado atacan los riesgos reales |
| Alcance funcional acumulado | Coherente | Restaurante y hotel deben terminar integrados |
| Tamaño de una sola entrega | Excesivo | Reúne demasiados dominios y rutas críticas simultáneas |
| Dependencias cruzadas | Altas | Sales, Payments, Cash, Hospitality, Fulfillment, Printing y Audit se cruzan |
| Riesgo de UAT tardía | Muy alto | Los errores aparecerían cuando casi todo esté construido |
| Dependencia de hardware | Media/alta | Impresión y cajón requieren validación física |
| Dependencia de proveedor | Bien contenida | PAC, banco y accesos físicos ya están fuera |
| Capacidad de recorte | Buena | Puede dividirse sin abandonar la arquitectura ni el modelo de datos |

| Módulo | Complejidad | Riesgo | Valor operativo | Recomendación |
|---|---|---|---|---|
| Laravel + MySQL portable modular | Alta | Alto | Crítico | MVP 1 completo cuando sea autorizado |
| API-first + Inertia/Vue | Media/alta | Alto | Crítico | MVP 1 con contratos esenciales |
| PWA | Media | Medio | Alto | Base instalable en MVP 1; pulido en MVP 2 |
| Tenant/sucursal/terminal preparados | Alta transversal | Crítico | Crítico | MVP 1 sin operación comercial múltiple |
| Seguridad, roles y PIN | Alta transversal | Crítico | Crítico | Núcleo mínimo en MVP 1; matriz ampliada en MVP 2 |
| Catálogos | Media | Alto | Crítico | Catálogo básico en MVP 1 |
| POS completo | Muy alta | Crítico | Crítico | Dividir base en MVP 1 y funciones avanzadas en MVP 2 |
| Caja y pagos | Muy alta | Crítico | Crítico | Núcleo completo y conciliable en MVP 1 |
| Hotel/PMS | Muy alta | Crítico | Crítico | PMS básico en MVP 1; operación ampliada en MVP 2 |
| Cargo a habitación | Alta | Crítico | Crítico | MVP 1 por ser integración diferenciadora |
| KDS/Expo | Alta | Alto | Alto | KDS básico en MVP 1; Expo completa en MVP 2 |
| Agente local/impresión | Alta | Alto | Crítico | Base y hardware esencial en MVP 1 |
| Inventario básico | Media/alta | Medio | Medio/alto | Existencias, entradas, salidas, ajustes y salida directa por variante en MVP 1; controles avanzados en MVP 2/3 |
| Limpieza/mantenimiento | Media | Medio | Alto para hotel | Estados mínimos en MVP 1; flujo completo en MVP 2 |
| Fiscal preparado | Media/alta | Alto futuro | Medio inmediato | Relaciones en MVP 1; UI en MVP 2; PAC en MVP 3 |
| Tarjetas/llaves lógicas | Media | Medio | Medio inmediato | Modelo en MVP 1; gestión en MVP 2 |
| Biométrico preparado | Baja en modelo, alta en integración | Alto | Bajo para piloto | Solo punto de extensión; integración en MVP 3 |
| Reportes | Alta | Alto | Crítico para control | Mínimos en MVP 1; completos en MVP 2 |
| Auditoría | Alta transversal | Crítico | Crítico | Eventos críticos en MVP 1; explorador en MVP 2 |
| UI premium touch | Media/alta | Medio | Alto | Sistema visual base en MVP 1; pulido en MVP 2 |

El alcance debe convertirse en tres entregas:

- MVP 1: piloto transaccional integrado.
- MVP 2: ampliación operativa y estabilización.
- MVP 3/futuro: integraciones externas, escala comercial y automatización avanzada.

## 4. Riesgo de construir todo el MVP como una sola entrega

Construir el documento 12 completo antes de liberar cualquier versión produciría estos riesgos:

1. **Demasiadas rutas críticas simultáneas.** Venta, split payment, caja, check-in, check-out, cargo a habitación, KDS, Expo, impresión e inventario tienen estados y transacciones distintas.
2. **Validación tardía del modelo.** Un error en órdenes, allocations de pago o folio hotelero podría descubrirse después de construir reportes, fiscal e inventario.
3. **UAT inmanejable.** La matriz de pruebas crecería de forma combinatoria por canales, métodos de pago, estados de habitación, estaciones de cocina y fallos de hardware.
4. **Hardware en el camino crítico.** Elegir impresoras y validar agente/cajón al final retrasaría toda la salida.
5. **Falsa sensación de avance.** Muchas pantallas pueden verse terminadas sin que los libros de caja, pagos y folios concilien.
6. **Acoplamiento por presión.** Para “terminar todo”, aumenta la tentación de poner reglas en controladores, componentes Vue o Services globales.
7. **Reportes sobre reglas inestables.** Los reportes podrían rehacerse varias veces.
8. **Dificultad para aislar defectos.** Un saldo incorrecto podría originarse en POS, pagos, caja, cargo o folio.
9. **Mayor superficie de seguridad.** Roles, PIN, auditoría, terminales y dispositivos tendrían que quedar completos en todos los módulos a la vez.
10. **Salida binaria.** Nada se considera usable hasta que todo esté listo.

La solución no es quitar arquitectura base. Es reducir profundidad funcional por entrega y validar verticalmente.

## 5. Funciones realmente indispensables para MVP 1

MVP 1 debe reconstruir la operación funcional base de DA POS actual y agregar hotel básico integrado, sin incorporar todavía integraciones externas ni automatizaciones avanzadas.

### Base técnica indispensable

- Laravel nuevo cuando sea autorizado y MySQL inicial portable a PostgreSQL futuro.
- Arquitectura modular por dominios.
- API v1 y adaptador Inertia/Vue.
- PWA instalable básica con estado de conexión.
- Una empresa, sucursal y terminal activas; modelo preparado para varias.
- Contexto obligatorio de tenant, sucursal, terminal y usuario.
- Idempotencia en cobros, cargos y trabajos.
- Colas y auditoría crítica.

### Seguridad indispensable

- Login y sesiones revocables.
- Roles iniciales configurables.
- Permisos mínimos por acción.
- PIN para descuentos, cancelaciones, diferencias, cierre y apertura manual de cajón.
- Auditoría de venta, pago, caja, estancia, cargo y hardware.

### POS/caja indispensable

- Productos, categorías, variantes y modificadores básicos.
- Orden persistente.
- Venta en mesa y venta rápida.
- Precuenta.
- Pago completo, mixto y tarjeta manual.
- Pago dividido por monto o items si la operación actual lo exige; no incluir todavía todas las variantes de división social o reagrupación.
- Propina simple sin reparto avanzado.
- Descuento y cancelación con motivo/PIN.
- Apertura, movimientos, conteo, diferencia y cierre de caja.

### Preparación indispensable

- Centros de preparación básicos.
- Routing simple por producto o categoría.
- KDS básico con pendiente, preparando, listo, liberado y cancelado.
- Comanda lógica persistente.
- Impresión de cocina.
- Expo avanzada no es indispensable para el primer piloto.

### Hotel indispensable

- Tipos de habitación, habitaciones y estado.
- Huéspedes.
- Reservas y calendario básico.
- Tarifa básica.
- Anticipo manual.
- Check-in, estancia, folio y check-out.
- Estados sucia/limpia/mantenimiento sin flujo avanzado de asignaciones.
- Cargo de restaurante a estancia activa.

### Hardware y control indispensable

- Agente local base.
- Pairing, heartbeat, revocación y cola.
- Impresora POS, impresora de cocina y cajón.
- Reportes mínimos de venta, caja, ocupación y auditoría.

## 6. Funciones importantes pero aplazables para MVP 2

MVP 2 completa el alcance operativo originalmente agrupado en el documento 12:

- Split payment avanzado por persona, selecciones complejas y continuidad de parciales.
- Unión, división y transferencia avanzada de mesas.
- Reglas ampliadas de propinas, descuentos, cortesías y reimpresiones.
- Routing de preparación por canal, área, producto y prioridad.
- Múltiples centros KDS y Expo completa.
- Redirección de impresión y contingencias ampliadas.
- Cortes parciales y handoff de pendientes entre turnos.
- Operación 24/7 afinada con reglas reales.
- Inventario ampliado: controles, reportes y reglas adicionales sobre el inventario básico ya incluido en MVP 1.
- Limpieza con asignación, inicio, fin, revisión, incidencias y tiempos.
- Mantenimiento con responsables, prioridad y liberación.
- Prioridad automática sugerida de habitaciones.
- Pantallas de datos fiscales y documentos internos preparados.
- Gestión lógica visible de llaves, vigencias, reposiciones y revocaciones.
- Reportes más completos y exportaciones.
- Explorador ampliado de auditoría.
- Operación con más de una terminal dentro de la misma sucursal para validar concurrencia.
- Mayor cobertura móvil y pulido de PWA.

Estas funciones son valiosas y muchas deben formar parte de la primera etapa productiva, pero no necesitan bloquear el primer piloto transaccional.

## 7. Funciones avanzadas para MVP 3 o fases futuras

- Timbrado y cancelación CFDI con PAC.
- Integración automática con terminal bancaria.
- Conciliación bancaria automática.
- Cerraduras y encoder reales.
- Tarjetas físicas y tarjetas maestras.
- Biometría real.
- APK Android y, si se decide, app iOS.
- Multi-sucursal operando en producción.
- Multi-tenant comercial con onboarding, planes y billing.
- Channel manager.
- Reservas públicas online.
- Tarifas dinámicas y revenue management.
- Integraciones Uber Eats, DiDi Food, Rappi u otros canales.
- Offline transaccional.
- Inventario avanzado con recetas, compras, proveedores, mermas, traspasos y costeo.
- BI, data warehouse y analítica predictiva.
- Automatizaciones avanzadas de limpieza, mantenimiento y alertas.

## 8. Propuesta de división MVP 1 / MVP 2 / MVP 3

La división sugerida por el usuario es correcta en espíritu, pero necesita dos ajustes:

1. **KDS básico debe permanecer en MVP 1.** Un restaurante con preparación no puede validar el flujo completo solo con POS y dejar toda cocina para después.
2. **Limpieza completa debe pasar a MVP 2; inventario básico queda en MVP 1 por decisión posterior.** La operación avanzada de inventario, reportes ampliados, recetas, compras, mermas y costeo quedan fuera del MVP 1.

| Funcionalidad | MVP 1 | MVP 2 | MVP 3/Futuro | Motivo |
|---|---:|---:|---:|---|
| Laravel nuevo + MySQL portable | Sí | Evolución y migración PostgreSQL | Escala | Base no aplazable cuando sea autorizada |
| API-first + Inertia/Vue | Sí | Ampliación | Clientes externos | Evita duplicar reglas |
| PWA básica | Sí | Pulido móvil | APK | PWA es la primera superficie |
| Tenant preparado | Sí | Pruebas de aislamiento ampliadas | Multi-tenant comercial | El scoping no se puede agregar tarde |
| Sucursal preparada | Sí | Segunda sucursal de prueba | Multi-sucursal productiva | El modelo debe nacer correcto |
| Terminal preparada | Sí | Concurrencia multi-terminal | Flota productiva | Caja y hardware dependen de ella |
| Roles/permisos mínimos | Sí | Matriz completa y editor ampliado | Gobierno avanzado | Seguridad desde el primer flujo |
| PIN crítico | Sí | Políticas ampliadas | Integración con biométrico si aplica | Autoriza acciones sensibles |
| Catálogo restaurante/hotel | Sí básico | Reglas ampliadas | Catálogos avanzados | POS y PMS lo requieren |
| POS mesa/rápida | Sí | Funciones avanzadas | Canales externos | Núcleo de restaurante |
| Pago completo/mixto | Sí | Conciliación ampliada | Banco automático | Necesario para cerrar venta |
| Split payment | Sí mínimo | Sí avanzado | Reglas especiales | Es crítico, pero debe recortarse |
| Propina | Simple | Distribución/reportes | Automatización | No debe bloquear por reglas avanzadas |
| Caja por turno/cajero | Sí | 24/7 y handoff ampliados | Tesorería | Libro operativo obligatorio |
| Hotel/PMS básico | Sí | Operación ampliada | PMS avanzado | Dominio decidido desde v1 |
| Reservas/calendario/tarifa | Básico | Mejoras de calendario | Online/dinámicas | Suficiente para piloto |
| Cargo a habitación | Sí | Ajustes y factura mixta preparada | Integraciones externas | Diferenciador central |
| KDS básico | Sí | Multi-centro avanzado | Optimización | Cocina debe participar en piloto |
| Expo | No o mínima visual | Sí completa | Analítica | Puede esperar sin romper cocina |
| Agente e impresión | Sí | Contingencias ampliadas | Más adaptadores | No imprimir directo desde Laravel |
| Inventario básico | Sí | Controles/reportes ampliados | Avanzado | En MVP 1 entra inventario directo básico; recetas, compras, mermas y costeo quedan fuera |
| Limpieza/mantenimiento | Estados mínimos | Flujo completo | Automatización | Hotel puede pilotar con estado básico |
| Fiscal preparado | Modelo y relaciones | Pantallas/documentos internos | PAC real | Evita rehacer datos |
| Llaves preparadas | Modelo | Gestión lógica | Hardware real | No bloquear PMS |
| Biométrico preparado | Modelo mínimo | Sin pantalla completa | Hardware real | Evitar datos sensibles prematuros |
| Reportes | Mínimos | Completos/exportables | BI | MVP 1 necesita conciliación |
| UI premium touch | Sistema base | Pulido y cobertura | Constructor | Consistencia sin retrasar negocio |
| Delivery | Canal registrado | Flujo manual mejorado | Agregadores | No es camino crítico |

## 9. MVP 1 recomendado

Nombre recomendado: **DA POS reconstruido + hotel básico integrado**.

Objetivo:

> Demostrar que una venta de restaurante y una estancia hotelera pueden compartir identidad, catálogo, pagos, caja, cargos, auditoría e impresión sin usar estado global ni hardware directo desde Laravel.

Alcance:

- Núcleo Laravel/MySQL portable modular cuando sea autorizado.
- API v1, Inertia/Vue y PWA básica.
- Tenant/sucursal/terminal preparados con una unidad activa.
- Usuarios, roles mínimos, permisos, PIN y auditoría crítica.
- Áreas y recursos para mesas/habitaciones.
- Catálogo básico.
- Caja base.
- Pago efectivo, mixto y tarjeta manual.
- Split payment mínimo validado con operación.
- POS mesa y venta rápida.
- KDS básico y comandas.
- PMS básico.
- Cargo restaurante a habitación.
- Agente local, impresión POS/cocina y cajón.
- Reportes mínimos de conciliación.
- Estructura de datos fiscal, inventario, acceso y biométrico preparada solo donde evite migraciones destructivas posteriores.

No incluye:

- Expo completa.
- Inventario operativo completo.
- Flujo completo de limpieza/mantenimiento.
- Fiscal UI completo.
- Gestión completa de llaves.
- Reportes amplios.
- Integraciones de proveedor.

## 10. MVP 2 recomendado

Nombre recomendado: **Ampliación operativa y estabilización**.

Objetivo:

> Completar la operación diaria definida en el documento 12 y endurecer el sistema antes de ampliar sucursales o integrar proveedores.

Alcance:

- POS avanzado: mesas, split, propinas, descuentos, cancelaciones y reimpresiones.
- Caja 24/7, cortes parciales, handoff y conciliación ampliada.
- KDS multi-centro y Expo.
- Routing avanzado y redirección de impresión.
- Inventario ampliado con controles y reportes posteriores al inventario directo básico de MVP 1.
- Limpieza, mantenimiento y prioridad de habitaciones.
- Fiscal preparado con pantallas y documentos internos.
- Llaves lógicas con vigencia, reposición y revocación.
- Reportes completos del alcance inicial.
- Auditoría consultable por dominio.
- Segunda terminal de prueba y concurrencia.
- Pulido PWA para tablet/celular.
- UAT ampliada y contingencias.

MVP 2 sigue sin incluir PAC, banco automático, cerraduras, encoder ni biometría física.

## 11. MVP 3 recomendado

Nombre recomendado: **Integraciones, escala y automatización**.

Objetivo:

> Conectar proveedores reales y escalar una base ya validada.

Alcance condicionado:

- PAC CFDI real.
- Terminal bancaria automática.
- Encoder, cerraduras y tarjetas físicas.
- Biometría.
- APK Android.
- Multi-sucursal productiva.
- Multi-tenant comercial.
- Reservas públicas y channel manager.
- Tarifas avanzadas.
- Integraciones delivery.
- Inventario avanzado.
- BI y automatizaciones.

Cada bloque de MVP 3 debe aprobarse como proyecto de integración independiente, con proveedor, sandbox, credenciales, hardware, contingencia y criterios de aceptación propios.

## 12. Dependencias técnicas obligatorias antes de programar

| Dependencia | Bloquea MVP 1 | Puede esperar | Motivo |
|---|---|---|---|
| Alcance MVP 1 aprobado | Sí | No | Evita que el documento 12 entero se convierta en entrega única |
| Versiones objetivo de Laravel, PHP, MySQL, Vue e Inertia, más criterios de portabilidad a PostgreSQL | Sí | No | Define compatibilidad base |
| Estrategia UUID/identificadores | Sí | No | Afecta todas las relaciones |
| Modelo de datos MVP 1 revisado | Sí | No | Evita migraciones contradictorias |
| Límites de dominios y dependencias | Sí | No | Previene nuevo monolito acoplado |
| Contexto tenant/sucursal/terminal | Sí | No | Scoping obligatorio |
| Estrategia de autenticación Web/API/agente | Sí | No | Tres tipos de actor |
| Estrategia de permisos y Policies | Sí | No | Seguridad de casos de uso |
| Idempotencia y concurrencia | Sí | No | Cobros, cargos, turnos y jobs |
| Colas y outbox | Sí | No | KDS, impresión y auditoría confiables |
| Contrato backend/agente | Sí para hardware | No | Laravel no puede imprimir directo |
| Estrategia de pruebas | Sí | No | Flujos críticos requieren regresión |
| Ambientes local/staging/producción | Sí | No | Separación operativa |
| Proveedor MySQL inicial y ruta PostgreSQL futura | No para iniciar | Sí, antes de producción | Motor inicial definido como MySQL; PostgreSQL queda como migración futura |
| Backups y restauración productivos | No para primer código | Sí, antes de UAT final | Bloquea salida, no diseño |
| Observabilidad productiva completa | No para iniciar | Sí, antes de salida | Núcleo de logs sí entra |

Además debe fijarse una regla: no crear tablas o módulos de MVP 2/3 dentro de MVP 1 solo para aparentar avance, salvo anclas explícitas del modelo que eviten una reescritura estructural.

## 13. Dependencias funcionales obligatorias antes de programar

- Matriz mínima de roles y permisos de MVP 1.
- Acciones exactas que requieren PIN.
- Reglas de apertura, cierre, diferencia y reapertura de caja.
- Definición mínima de turno normal y extendido.
- Métodos de pago habilitados.
- Alcance mínimo de split payment.
- Regla de propina simple.
- Límites de descuento y cancelación.
- Estados de orden e item.
- Estados mínimos de KDS.
- Criterio de routing inicial.
- Contenido de ticket POS y comanda.
- Tipos de habitación y tarifa inicial.
- Estados de habitación.
- Reglas de reserva, anticipo, check-in y check-out.
- Regla exacta del folio hotelero.
- Quién puede cargar restaurante a habitación.
- Qué valida una estancia activa.
- Qué ocurre con un cargo anulado.
- Reportes mínimos y totales de conciliación.
- Datos iniciales a cargar desde el sistema actual.
- Criterios de UAT y responsables de aprobación.

Si estas reglas no se cierran, la arquitectura puede iniciarse, pero no deben implementarse a ciegas los módulos afectados.

## 14. Dependencias de proveedor que no deben bloquear MVP 1

| Dependencia | Bloquea MVP 1 | Puede esperar | Motivo |
|---|---|---|---|
| Proveedor MySQL inicial y ruta PostgreSQL futura | No para desarrollo | Sí, hasta preparación productiva | El modelo es proveedor-neutral y portable |
| PAC CFDI | No | Sí | MVP 1 solo prepara relaciones |
| Terminal bancaria/proveedor | No | Sí | Se usa captura manual |
| Cerraduras | No | Sí | PMS funciona sin integración física |
| Encoder | No | Sí | Llave lógica basta |
| Tipo de tarjeta | No | Sí | Sin programación física |
| Biométrico | No | Sí | PIN cubre autorización rápida |
| APK/Capacitor | No | Sí | PWA primero |
| Agregador delivery | No | Sí | Canal manual |
| Channel manager | No | Sí | Reservas internas |
| Hardware final de impresoras | No para núcleo; sí para UAT físico | Hasta fase de hardware | La cola y contratos pueden desarrollarse con simulación |
| Interfaz final del cajón | No para núcleo; sí para UAT físico | Hasta fase de hardware | El comando lógico se diseña antes |
| Sistema operativo/topología final del agente | No para dominios; sí para empaquetado | Hasta fase de agente | El contrato backend/agente sí debe definirse |

Ninguna de estas dependencias autoriza crear adaptadores ficticios. Deben permanecer detrás de contratos o como backlog futuro.

## 15. Qué módulos NO deben meterse en MVP 1

- PAC y timbrado real.
- Terminal bancaria automática.
- Cerraduras, encoder y tarjetas físicas.
- Biométrico.
- APK Android.
- Multi-sucursal productiva.
- Multi-tenant comercial.
- Channel manager.
- Reservas públicas.
- Tarifas dinámicas.
- Agregadores delivery.
- Offline transaccional.
- Inventario avanzado.
- Inventario ampliado con todas sus pantallas, reportes y controles avanzados; el inventario directo básico queda en MVP 1.
- Expo completa y reglas avanzadas multi-centro.
- Limpieza/mantenimiento completo.
- Fiscal UI completo.
- Reportes exportables amplios.
- BI.
- Constructor de temas.
- Gestión de planes, suscripciones o billing SaaS.
- Migración histórica completa.

Tampoco deben entrar “pequeños extras” sin criterio de aceptación: promociones, fidelidad, combos complejos, notificaciones avanzadas, CRM, asistencia laboral o automatizaciones predictivas.

## 16. Qué módulos sí deben quedar preparados en base de datos aunque no tengan pantalla completa

Preparar no significa implementar todo ni crear tablas especulativas. Significa conservar las relaciones y el scoping que serían costosos de agregar después.

| Módulo preparado | Preparación mínima en MVP 1 | Lo que puede esperar |
|---|---|---|
| Multi-tenant | `tenant_id` obligatorio y membresías | Onboarding/billing |
| Multi-sucursal | `branch_id`, configuración y series por sucursal | Operación simultánea real |
| Multi-terminal | `terminal_id`, assignments y caja por terminal | Flota y administración avanzada |
| Inventario | Relación producto-variante inventariable y modelo aprobado | Movimientos/UI en MVP 2 |
| Fiscal | Perfil, serie, documento y relaciones con venta/pago/folio | PAC y pantallas completas |
| Llaves/acceso | Credencial lógica, stay, room, guest, vigencia | Encoder/cerradura |
| Biométrico | Punto de extensión y referencia de dispositivo | Plantillas, enrolamiento y sincronización |
| Banco | Payment, BankTransaction y modo manual | API/webhook automático |
| KDS/Expo | PreparationTicket/Item y estados | Expo completa y métricas |
| Delivery | SalesChannel y datos mínimos de origen | Agregadores/logística |
| Reportes | Campos de fecha, actor, contexto y estado | Proyecciones/BI |
| Auditoría | Actor, autorizador, correlation ID y eventos críticos | Explorador avanzado |

No es necesario crear físicamente todas las tablas futuras en la primera migración. Sí debe evitarse un modelo MVP 1 que haga imposible agregarlas sin romper datos.

## 17. Riesgos de recortar demasiado el MVP

| Recorte excesivo | Riesgo |
|---|---|
| Quitar tenant/sucursal/terminal | Reescritura estructural |
| Quitar caja | Pagos sin libro operativo |
| Quitar split mínimo | Piloto restaurante no representa operación real |
| Quitar PMS | El producto deja de validar hotel + restaurante |
| Quitar cargo a habitación | Se pierde la principal integración diferenciadora |
| Quitar KDS básico | Cocina queda fuera del flujo real |
| Quitar agente/impresión | Se vuelve a impresión directa o no se valida hardware |
| Quitar PIN/permisos | Acciones sensibles quedan inseguras |
| Quitar auditoría | Incidentes no se pueden reconstruir |
| Quitar reportes mínimos | No se puede verificar que caja, pagos y folios cuadran |
| Quitar PWA/touch | Se valida una experiencia distinta de la objetivo |

Un MVP 1 demasiado pequeño sería un CRUD administrativo, no una prueba del negocio.

## 18. Riesgos de no recortar el MVP

| Riesgo | Efecto probable |
|---|---|
| Desarrollar todos los dominios a la vez | Integración tardía |
| Mantener inventario, fiscal UI y housekeeping completos | Retraso sin validar hipótesis central |
| Construir Expo antes de KDS básico estable | Rehacer estados |
| Reportes completos antes de estabilizar libros | Totales inconsistentes |
| UI premium terminada antes de flujos | Mucho acabado sobre reglas cambiantes |
| Preparar todos los proveedores en código | Interfaces especulativas |
| UAT única al final | Defectos acumulados |
| Migración histórica temprana | Arrastre de deuda |
| Intentar multi-sucursal real | Multiplica soporte y hardware |
| Confundir “primera versión” con “todo el roadmap” | Alcance sin control |

No recortar hace probable que el primer uso real ocurra demasiado tarde y que el sistema nuevo repita el acoplamiento del sistema anterior por presión de entrega.

## 19. Recomendación final

**No se recomienda construir el MVP del documento 12 como una sola primera versión.**

Se recomienda:

1. Aprobar el documento 12 como alcance acumulado de la primera etapa del producto.
2. Aprobar MVP 1 de este documento como primer piloto transaccional.
3. Mantener MVP 2 como compromiso de ampliación operativa posterior al piloto.
4. Tratar cada integración de MVP 3 como proyecto condicionado por proveedor.
5. Conservar desde MVP 1 el modelo multi-tenant, multi-sucursal y multi-terminal.
6. No aplazar caja, PMS, cargo a habitación, KDS básico, agente, PIN ni auditoría.
7. Aplazar inventario operativo, Expo completa, housekeeping completo, fiscal UI y reportes amplios a MVP 2.
8. Ejecutar UAT al final de cada entrega, no una sola vez al final de todo.

La medida correcta de MVP 1 no es el número de pantallas. Es demostrar dos recorridos conciliables:

- Mesa/venta rápida → preparación → pago → caja → impresión.
- Reserva → check-in → cargo restaurante → folio → pago → check-out.

Si esos recorridos funcionan con permisos, PIN, auditoría, idempotencia y contexto correcto, la arquitectura central queda validada.

## 20. Conclusiones

El alcance del documento 12 está **demasiado grande para una sola entrega**, pero **correctamente orientado como roadmap acumulado**. No debe desecharse; debe particionarse.

| Entrega | Objetivo | Criterio de aceptación | Riesgo principal |
|---|---|---|---|
| MVP 1 | Validar núcleo transaccional hotel + restaurante | Dos recorridos extremos concilian caja, pagos, folio, KDS e impresión | Recortar tanto que deje de representar operación real |
| MVP 2 | Completar operación diaria y control | POS avanzado, Expo, inventario, housekeeping, fiscal preparado y reportes pasan UAT | Reintroducir crecimiento sin control |
| MVP 3/Futuro | Integrar proveedores y escalar | Cada integración tiene proveedor, sandbox, contingencia y aceptación propia | Acoplar el core a hardware o APIs propietarias |

Laravel nuevo cuando sea autorizado, MySQL inicial portable a PostgreSQL futuro, API-first, Inertia/Vue, PWA, scoping por tenant/sucursal/terminal, caja por turno, PMS, cargo a habitación, KDS básico y agente local son fundamentos de MVP 1. No son extras.

El sistema actual permanece como referencia funcional. No se debe copiar su arquitectura de controladores grandes, JavaScript monolítico, caja global, configuración POS global, tenant hardcodeado, sesión de navegador como estado operativo ni impresión directa desde Laravel.

Antes de programar debe aprobarse formalmente esta división, la matriz mínima de permisos, las reglas de caja/pagos/hotel y los criterios de aceptación de MVP 1.
