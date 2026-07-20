# 15. Bloqueos de Arranque Técnico

## 1. Objetivo del documento

Analizar los siete bloqueos explícitos de arranque técnico identificados en los documentos `00` y `14`, distinguir cuáles impiden realmente crear el nuevo proyecto Laravel y establecer condiciones prácticas para avanzar hacia el plan de implementación de MVP 1.

Este documento no autoriza por sí mismo decisiones que requieren aceptación del cliente, operación, arquitectura o responsables de UAT. Su propósito es:

- Evitar que decisiones de proveedor o de salida a piloto detengan innecesariamente la preparación técnica.
- Evitar que se cree el proyecto con alcance contractual o versiones tecnológicas todavía indefinidas.
- Convertir cada pendiente en una decisión, condición o compuerta con responsable.
- Conservar sin cambios injustificados el MVP 1 definido en el documento `14`.
- Separar cuatro momentos: planificación técnica, creación del proyecto, implementación de módulos y salida a piloto.

## 2. Contexto

El documento `12` consolidó un alcance acumulado. El documento `13` determinó que dicho alcance era demasiado grande para una sola entrega y propuso dividirlo en MVP 1, MVP 2 y MVP 3. El documento `14` cerró el contrato funcional y técnico recomendado para MVP 1, pero dejó siete pendientes antes de crear Laravel.

Los documentos `00` y `14` enumeran los mismos siete bloqueos:

1. Aprobación formal del documento `14` y sus exclusiones.
2. Aprobación de la matriz mínima de roles, permisos y acciones protegidas por PIN.
3. Aceptación operativa de que split payment básico, descuentos básicos y propina simple quedan dentro de MVP 1, mientras sus casos avanzados quedan en MVP 2.
4. Definición del modo de turno de la sucursal piloto: normal o extendido.
5. Selección de impresora POS y definición del sistema operativo y topología inicial del agente local para UAT.
6. Definición de versiones objetivo de Laravel, PHP, MySQL, Vue e Inertia, más criterios de portabilidad futura a PostgreSQL.
7. Definición de los datos iniciales que se cargarán y de los responsables de UAT.

Los bloqueos de arranque técnico no excluyen descuentos básicos, propina simple ni split básico del MVP 1. Esas funciones forman parte del alcance corregido; lo que permanece pendiente es su aceptación operativa exacta y la separación de sus casos avanzados hacia MVP 2.

La revisión muestra que la palabra “bloqueo” se utilizó para pendientes de distinta naturaleza. Algunos afectan la creación correcta del proyecto; otros afectan un módulo, la prueba física, la aceptación operativa o la salida a piloto. Mantenerlos todos como una sola barrera retrasaría trabajo técnico que ya tiene bases suficientes.

El sistema actual se conserva únicamente como referencia funcional y fuente de casos de validación. No se copiarán su arquitectura, caja global, configuración global, estado operativo en sesión de navegador, controladores grandes, JavaScript monolítico, SQL específico del motor ni impresión directa desde Laravel.

## 3. Criterios para considerar un bloqueo real

Un pendiente se considera **bloqueante real para crear Laravel** cuando, si se omite, puede provocar inmediatamente una de estas consecuencias:

- Crear el proyecto sobre un alcance no aprobado.
- Elegir un conjunto incompatible o no soportado de tecnologías.
- Invalidar la estructura modular, la autenticación o el contexto tenant/sucursal/terminal desde el inicio.
- Obligar a reconstruir el esqueleto del proyecto o sus dependencias base.
- Introducir una decisión ficticia de proveedor en la arquitectura central.

Un pendiente se considera **condicionante de MVP 1** cuando el proyecto puede crearse sin resolverlo, pero debe cerrarse antes de implementar, probar o liberar el módulo afectado.

Un pendiente se considera **no bloqueante** cuando ya existe un contrato abstracto suficiente o cuando pertenece expresamente a MVP 2, MVP 3, UAT, infraestructura de salida o a una integración futura de proveedor.

La clasificación se aplicará por compuerta:

| Compuerta | Pregunta de control | Consecuencia |
|---|---|---|
| Plan de implementación | ¿Existe información suficiente para ordenar entregables, dependencias y responsables? | Puede prepararse sin crear Laravel |
| Creación de Laravel | ¿Están aprobados alcance y matriz tecnológica compatible? | Sin ambos, no debe generarse el proyecto |
| Inicio de un módulo | ¿Están cerradas sus reglas operativas mínimas? | Solo se detiene el módulo afectado |
| UAT | ¿Existen hardware, datos, usuarios y criterios verificables? | La prueba afectada no puede aprobarse |
| Piloto | ¿Todos los criterios bloqueantes del documento `14` están validados? | No puede liberarse MVP 1 |

Una decisión de proveedor no es un bloqueo de creación si el diseño ya define un contrato desacoplado y no necesita campos, SDK o comportamientos propietarios. Sí puede bloquear el ambiente productivo, una prueba física o la integración correspondiente.

## 4. Lista de bloqueos detectados

**Tabla 1. Clasificación general**

| Bloqueo | Categoría | Impacto | Bloquea Laravel | Bloquea MVP 1 | Recomendación |
|---|---|---|---|---|---|
| 1. Aprobación formal del documento `14` | Alcance | Define qué se construye y qué se excluye | Sí | Sí | Obtener aceptación formal antes de crear el proyecto |
| 2. Matriz mínima de roles, permisos y PIN | Funcional / Técnico | Condiciona autorización, auditoría y UAT | No | Sí, antes de cerrar Seguridad y flujos sensibles | Aprobar una matriz mínima antes de implementar acciones críticas |
| 3. Aceptación de exclusiones operativas | Alcance / Operativo | Evita rechazo del piloto y crecimiento no controlado | No | Sí, como aceptación del piloto | Registrar aceptación antes de congelar el backlog de ejecución |
| 4. Modo de turno del piloto | Operativo | Define reglas concretas de apertura, cierre y fecha operativa | No | Sí, antes de cerrar Caja | Elegir normal o extendido antes de implementar el módulo Caja |
| 5. Impresora POS y topología del agente | Hardware / Técnico | Condiciona adaptador, despliegue y UAT del ticket | No | Sí, para UAT física y salida | Mantener contrato abstracto y seleccionar hardware temprano |
| 6. Versiones objetivo del stack | Técnico | Define compatibilidad, soporte y creación reproducible | Sí | Sí | Aprobar una matriz compatible y soportada antes de crear Laravel |
| 7. Datos iniciales y responsables de UAT | Operativo | Condiciona carga, escenarios, aceptación y trazabilidad | No | Sí, para UAT y piloto | Definirlos durante la implementación, antes de preparar UAT |

Resultado de la clasificación:

- Dos bloqueos afectan directamente la creación de Laravel: `1` y `6`.
- Cinco bloqueos condicionan módulos, UAT o piloto: `2`, `3`, `4`, `5` y `7`.
- Ningún proveedor futuro de PAC, banco, cerraduras, encoder o biométrico bloquea la creación.

## 5. Análisis bloqueo por bloqueo

| Bloqueo | Descripción | Tipo | Bloquea crear Laravel | Bloquea MVP 1 | Puede resolverse después | Decisión recomendada | Responsable | Estado |
|---|---|---|---:|---:|---:|---|---|---|
| 1. Aprobación formal del documento `14` | Confirma que MVP 1 y sus exclusiones son la línea base contractual | Alcance | Sí | Sí | No; debe ocurrir antes de crear el proyecto | Aprobar el documento `14` sin incorporar alcance de MVP 2/3; cualquier cambio posterior pasa por control de cambios | Producto / Cliente / Patrocinador | Bloqueante real |
| 2. Matriz mínima de roles, permisos y acciones PIN | Define quién ejecuta y quién autoriza acciones críticas | Funcional | No | Sí | Sí, después de crear el proyecto, pero antes de implementar y probar acciones sensibles | Usar los roles y acciones sugeridos en el documento `14` como borrador; aprobar la matriz operativa antes del corte de Seguridad/Caja/POS/Hotel | Seguridad / Operación / Producto | Condicionante |
| 3. Aceptación de alcance operativo actualizado | Formaliza que split básico, descuentos básicos y propina simple sí existen en MVP 1, y que los casos avanzados quedan fuera | Alcance | No | Sí | Sí, después de crear el proyecto, pero antes de congelar ejecución y UAT | Validar el alcance actualizado: split básico por items, descuento global, descuento colaborador/asociado por item y propina simple en MVP 1; avanzados en MVP 2 | Operación restaurante / Producto / Cliente | Requiere decisión inmediata |
| 4. Modo de turno del piloto | Determina si la sucursal opera turno normal o extendido y sus reglas de cierre | Operativo | No | Sí | Sí, después de crear el proyecto, pero antes del módulo Caja | Conservar un modelo capaz de asociar fecha operativa, terminal, cajero, apertura y cierre; elegir una sola modalidad para el piloto antes de implementar Caja | Operación / Contabilidad / Producto | Condicionante |
| 5. Impresora POS y agente local para UAT | Define hardware físico, sistema operativo de ejecución y ubicación del agente | Hardware | No | Sí | Sí, hasta antes de integrar y aprobar impresión física | Crear primero el contrato lógico de trabajos; seleccionar impresora, equipo, sistema operativo y topología antes del corte de Hardware/UAT | Infraestructura / Hardware / QA | Pendiente de proveedor |
| 6. Versiones objetivo del stack | Fija una combinación compatible de Laravel, PHP, MySQL, Vue e Inertia, más portabilidad a PostgreSQL | Técnico | Sí | Sí | No; debe definirse inmediatamente antes de crear el proyecto | Registrar versiones estables, soportadas y compatibles entre sí; validar ciclo de soporte, requisitos de despliegue y ausencia de dependencia fuerte del motor | Arquitectura / Backend / Infraestructura | Bloqueante real |
| 7. Datos iniciales y responsables de UAT | Define catálogos, saldos de apertura, habitaciones, usuarios, escenarios y aprobadores | Operativo | No | Sí | Sí, durante la implementación, antes de UAT | Preparar inventario de datos mínimos, reglas de limpieza/conciliación y responsables por recorrido; no migrar historial completo por defecto | Producto / Operación / Datos / QA | Condicionante |

### 5.1 Bloqueo 1: aprobación formal del documento 14

Es un bloqueo real porque crear Laravel constituye el inicio material de una ejecución sobre un alcance. Sin aceptación formal, el equipo podría construir funciones excluidas o recibir después exigencias incompatibles con el recorte aprobado.

La aprobación no debe interpretarse como aceptación de todo el alcance acumulado del documento `12`. Debe referirse específicamente al MVP 1 del documento `14`, incluidos:

- KDS básico obligatorio e impresora de cocina opcional.
- Pago completo, mixto y tarjeta manual.
- Inclusión de split payment básico, descuentos básicos, propina simple y acciones mínimas por item en MVP 1; los casos avanzados quedan en MVP 2.
- Inventario directo por variante.
- Fiscal preparado sin PAC.
- Una empresa, una sucursal y una terminal activas, con estructura escalable.

### 5.2 Bloqueo 2: matriz mínima de roles, permisos y PIN

No impide crear el esqueleto Laravel porque la arquitectura ya establece roles configurables, permisos granulares, Policies, PIN hasheado, autorizador distinto del solicitante cuando aplique y auditoría.

Sí condiciona la implementación de acciones sensibles. Antes de cerrar Seguridad, Caja, POS, Hotel e Inventario deben aprobarse como mínimo:

- Roles operativos del piloto.
- Permiso requerido por acción.
- Acciones que exigen PIN.
- Quién puede autorizar a quién.
- Reglas de bloqueo, intento, motivo y auditoría.

La matriz debe ser configuración operativa, no una lista rígida codificada como arquitectura inmutable.

### 5.3 Bloqueo 3: aceptación de split básico, descuentos básicos y propina simple dentro de MVP 1

No excluye del MVP 1 el split básico, los descuentos básicos ni la propina simple. El bloqueo consiste en aceptar el alcance operativo exacto: qué entra en MVP 1 y qué se reserva para MVP 2. Por ello no bloquea crear Laravel por sí solo, pero sí condiciona congelar ejecución y UAT.

Sí representa un riesgo alto de aceptación si se vuelve a interpretar como exclusión. La decisión vigente de los documentos 14, 16 y 17 es mantener en MVP 1: split payment básico por selección de items/productos, cobro parcial, control de items pagados/pendientes, ticket parcial cuando aplique, protección contra doble cobro, auditoría mínima y relación con caja, pagos, ticket y orden. Debe funcionar con efectivo, tarjeta manual o pago mixto según reglas mínimas. Quedan para MVP 2 la división avanzada por persona, recomposición, reaperturas avanzadas con pagos parciales, reglas complejas de propina/descuento por persona y múltiples tickets fiscales internos complejos.

### 5.4 Bloqueo 4: modo de turno normal o extendido

No impide crear Laravel porque la estructura base ya exige caja por sucursal, terminal, turno y cajero. Tampoco debe resolverse con una caja global.

Sí bloquea la finalización del módulo Caja si no se define antes:

- Regla de apertura y cierre.
- Fecha operativa.
- Cruce de medianoche.
- Existencia o ausencia de handoff.
- Tratamiento de cuentas abiertas al cierre.
- Autoridad para diferencia, reapertura o ajuste.

Para MVP 1 debe elegirse una modalidad concreta para la sucursal piloto. Cortes parciales, handoff avanzado y operación 24/7 completa permanecen fuera del alcance salvo aprobación de cambio.

### 5.5 Bloqueo 5: impresora POS y topología del agente local

La impresora física no bloquea crear Laravel. El backend puede diseñarse contra el contrato ya definido: agente autenticado y revocable, pairing, heartbeat, trabajo persistente, claim/lease, intentos, resultado, error sanitizado, idempotencia y reintentos.

La decisión física sí bloquea:

- Desarrollo del adaptador concreto.
- Instalación del agente en el ambiente de prueba.
- UAT de ticket y reimpresión.
- Procedimiento de contingencia.
- Salida del piloto.

El mínimo de MVP 1 es una impresora POS física validada mediante agente local. La impresora de cocina no es obligatoria si el KDS básico cubre preparación; no debe convertirse en un octavo bloqueo.

### 5.6 Bloqueo 6: versiones objetivo del stack

Es un bloqueo real para crear el proyecto porque define compatibilidad, requisitos de plataforma, soporte, herramientas de compilación y reproducibilidad. No es necesario decidir proveedores comerciales, pero sí una matriz técnica coherente.

La decisión debe registrar, antes de crear Laravel:

- Versión objetivo de Laravel.
- Versión compatible de PHP.
- Versión objetivo de MySQL para MVP 1.
- Versiones compatibles de Vue e Inertia.
- Criterios de portabilidad futura a PostgreSQL.
- Política de soporte y actualizaciones durante MVP 1.
- Compatibilidad con los ambientes de desarrollo, UAT y despliegue previstos.

Este documento no fija números concretos porque deben validarse contra versiones estables y soportadas disponibles en la fecha efectiva de creación del proyecto.

### 5.7 Bloqueo 7: datos iniciales y responsables de UAT

No bloquea la creación del proyecto. Los datos pueden definirse durante los primeros cortes verticales, cuando estén confirmados catálogos y recorridos.

Sí bloquea UAT y piloto. Debe existir una carga mínima conciliada:

- Empresa, sucursal, terminal y contextos permitidos.
- Usuarios, roles, permisos y PIN de prueba.
- Áreas, mesas, habitaciones y tipos.
- Productos, categorías, variantes, modificadores y precios.
- Centros de preparación y KDS.
- Almacén y existencias iniciales si se usarán saldos reales.
- Series y folios internos.
- Perfiles fiscales de prueba sin PAC.
- Dispositivos y asignaciones de impresión.
- Casos de reserva, estancia, caja, venta y cargo a habitación.

La migración histórica completa del sistema actual no es requisito de MVP 1. Debe diferenciarse entre carga inicial necesaria, saldos conciliados y datos históricos opcionales.

### 5.8 Evaluación de los temas especiales

**Tabla 2. Decisiones pendientes y recomendación para MVP 1**

| Decisión pendiente | Opciones | Recomendación para MVP 1 | Riesgo | Estado |
|---|---|---|---|---|
| Proveedor MySQL inicial y ruta PostgreSQL futura | Servicio administrado, plataforma cloud compatible o infraestructura propia | Mantener MySQL inicial portable, sin SQL específico del motor; decidir proveedor antes de UAT de infraestructura, backups y producción | Retrasar ambiente objetivo y prueba de restauración | Pendiente de proveedor |
| Definición exacta del agente local | Un agente por terminal, por sucursal o topología híbrida | Contrato común desde el inicio; elegir para el piloto una topología mínima según equipo y red disponibles | Rehacer despliegue o adaptador si se acopla al hardware | Condicionante |
| Impresión mínima | Impresora POS; cocina opcional; ambas | Exigir una impresora POS física; cocina opcional si KDS cumple operación | No aprobar ticket ni contingencia | Pendiente de proveedor |
| KDS o impresión de cocina | KDS básico, impresora cocina o ambos | KDS básico obligatorio; impresora cocina opcional en MVP 1 | Cocina sin contingencia impresa | No bloqueante |
| Cargo a habitación | Cargo a estancia activa o cobro inmediato | Cargo único a estancia/folio activo, pendiente hasta liquidación; no se registra como pago | Doble cargo o saldo hotelero incorrecto | Condicionante |
| Caja y cierre | Turno normal o extendido | Una modalidad para el piloto; apertura, movimientos, esperado, declarado, diferencia y cierre ligados a terminal/cajero | Rehacer fecha operativa y cierres | Requiere decisión inmediata |
| Datos fiscales sin PAC | Omitir fiscal, preparar estructura interna o integrar PAC | Preparar perfiles, series, folios y relaciones; mostrar siempre “no timbrado” | Confusión del usuario o retrabajo futuro | No bloqueante |
| Terminal bancaria | Registro manual o integración automática | Registro manual de monto, referencia, autorización cuando exista, terminal externa, operador y turno; sin datos sensibles | Conciliación manual deficiente | No bloqueante |
| PIN crítico | Lista fija o matriz configurable | Matriz configurable con mínimo del documento `14`; aprobarla antes de implementar acciones sensibles | Autorizaciones inseguras o bloqueo operativo | Condicionante |
| Inventario mínimo | Sin inventario, directo por variante o avanzado | Existencias, entrada, salida, ajuste y una salida idempotente por venta de variante inventariable | Stock duplicado o alcance creciente | No bloqueante |
| Split payment | Básico en MVP 1 o avanzado en MVP 2 | Mantener split básico por items en MVP 1 y reservar división por persona/recomposición/reaperturas para MVP 2 | Rechazo operativo o doble cobro si no se delimita | Requiere decisión inmediata |
| Migración desde sistema actual | Historial completo, carga mínima o inicio limpio | Carga mínima y saldos necesarios; historia completa solo tras análisis separado | Migrar deuda, datos inconsistentes o retrasar piloto | Puede esperar |
| Diseño inicial UI/PWA | Diseño final previo o sistema visual base iterativo | Aplicar base oscura/elegante/touch, layouts definidos, conectividad visible y PWA conectada; pulir durante cortes verticales | Retrabajo visual o UI desconectada del flujo | No bloqueante |

### 5.9 Flujo exacto mínimo de cargo a habitación

Los documentos existentes definen suficiente estructura para no bloquear el arranque. El flujo mínimo de MVP 1 debe conservar estas reglas:

1. La orden pertenece al tenant, sucursal, terminal y canal correctos.
2. La habitación debe tener una estancia activa autorizada para recibir cargos.
3. Se muestra la identidad operativa necesaria de habitación, estancia y huésped.
4. La orden cerrada genera un único cargo idempotente en el folio.
5. El cargo referencia orden, estancia, habitación, huésped/folio, actor y fecha.
6. El cargo no se registra como pago inmediato.
7. La anulación exige permiso, PIN, motivo y auditoría.
8. El check-out no se completa mientras el folio conserve saldo no resuelto según la política aprobada.

Las reglas de crédito, límites, firmas y múltiples folios pueden ampliarse después sin cambiar este contrato central.

### 5.10 Alcance exacto mínimo de caja

El mínimo ya está definido y no debe crecer:

- Una caja lógica por terminal y turno.
- Un cajero responsable, con actores autorizadores registrados cuando corresponda.
- Apertura con fondo, fecha y hora.
- Ingreso, retiro y ajuste auditados.
- Pagos en efectivo, tarjeta manual y mixto.
- Total esperado calculado por movimientos válidos.
- Declaración de efectivo.
- Diferencia y motivo.
- Cierre irreversible o reapertura solo si la matriz aprobada lo permite.
- Sin caja global.
- Sin cortes parciales, handoff avanzado ni tesorería en MVP 1.

La única decisión pendiente para implementar este bloque es si el piloto usa turno normal o extendido.

## 6. Bloqueos que sí impiden crear Laravel

Solo dos de los siete pendientes impiden justificadamente crear el proyecto:

### 6.1 Aprobación formal del MVP 1

Debe existir una aceptación identificable del documento `14`, incluyendo sus exclusiones. Sin esta aprobación no hay línea base contractual y cualquier avance material corre riesgo de convertirse en trabajo desechable o en crecimiento silencioso del alcance.

### 6.2 Matriz de versiones tecnológicas

Debe quedar registrada una combinación estable, soportada y compatible de Laravel, PHP, MySQL, Vue e Inertia, junto con criterios de portabilidad futura a PostgreSQL. La selección debe hacerse inmediatamente antes de crear el proyecto para evitar decisiones obsoletas y no debe incluir integraciones todavía no autorizadas.

Estos dos bloqueos no impiden elaborar el plan de implementación, organizar cortes verticales, preparar criterios de aceptación o asignar responsables. Sí impiden ejecutar la creación material del proyecto Laravel.

## 7. Bloqueos que no impiden crear Laravel pero condicionan el MVP 1

Los siguientes cinco puntos se convierten en compuertas específicas:

| Condicionante | No bloquea | Debe cerrarse antes de |
|---|---|---|
| Matriz de roles, permisos y PIN | Crear el proyecto y estructura modular | Implementar y aprobar acciones sensibles |
| Aceptación de exclusiones operativas | Crear el proyecto | Congelar backlog de ejecución y comenzar UAT operativa |
| Modo de turno del piloto | Crear núcleo, contexto y catálogos | Implementar reglas concretas de Caja |
| Impresora POS y topología del agente | Crear backend y contrato de trabajos | Adaptador físico, UAT de ticket y salida a piloto |
| Datos iniciales y responsables de UAT | Crear e implementar primeros cortes | Preparar ambiente, ejecutar UAT y aprobar piloto |

Este cambio de clasificación no elimina los pendientes ni reduce sus responsables. Evita únicamente que una compuerta tardía detenga trabajo anterior que no depende de ella.

## 8. Bloqueos que pueden moverse a MVP 2 o MVP 3

### MVP 2

- Split payment.
- Propinas.
- Descuentos, cortesías y promociones.
- Cortes parciales y handoff avanzado.
- Operación extendida/24/7 completa si no fue la modalidad del piloto.
- Expo y routing avanzado.
- Impresión de cocina obligatoria o multiimpresora si KDS cubre MVP 1.
- Housekeeping y mantenimiento ampliados.
- Inventario con controles y reportes ampliados, sin convertirlo automáticamente en inventario avanzado.
- Pulido móvil/PWA y concurrencia con terminal adicional.
- Migración histórica parcial, solo si tiene valor y calidad comprobados.

### MVP 3 o fases futuras dependientes de proveedor y escala

- Timbrado CFDI y cancelación real con PAC.
- Integración automática con terminal bancaria.
- Cerraduras y encoder.
- Tarjetas físicas y tipo de credencial.
- Biométrico.
- APK Android y aplicaciones nativas.
- Integraciones automáticas con agregadores de delivery.
- Multi-tenant comercial.
- Operación multi-sucursal productiva a escala.
- Channel manager y reservas públicas.
- Migración histórica completa si se aprueba como proyecto separado.

Estos puntos no deben introducir campos propietarios, SDK simulados ni promesas funcionales en MVP 1.

## 9. Decisiones recomendadas para destrabar MVP 1

Se recomienda adoptar las siguientes decisiones documentales:

1. Aprobar formalmente el documento `14` como única línea base de MVP 1.
2. Mantener el alcance actualizado: split básico, descuentos básicos y propina simple dentro de MVP 1; avanzados en MVP 2.
3. Aprobar antes de crear Laravel una matriz de versiones compatible y soportada.
4. Tratar roles/PIN, modo de turno, hardware y datos UAT como compuertas del corte que afectan.
5. Mantener MySQL inicial portable a PostgreSQL futuro, sin dependencia de un proveedor cloud específico ni SQL específico del motor.
6. Mantener KDS básico como fuente de preparación mínima; impresión de cocina opcional.
7. Mantener impresora POS física como requisito de UAT, no de creación del proyecto.
8. Mantener agente local con contrato abstracto; decidir sistema operativo y topología antes de su implementación física.
9. Mantener cargo a estancia activa, único, pendiente en folio e idempotente.
10. Mantener caja mínima por terminal, turno y cajero; decidir modalidad del piloto antes del módulo Caja.
11. Mantener fiscal interno preparado y claramente no timbrado.
12. Mantener tarjeta bancaria como registro manual, sin proveedor ni datos sensibles.
13. Mantener inventario directo por variante y excluir recetas, compras, mermas, traspasos y costeo avanzado.
14. Limitar datos iniciales a la operación piloto; no asumir migración histórica.

Estas recomendaciones destraban la planificación técnica y reducen los bloqueos previos a la creación a dos decisiones verificables.

## 10. Riesgos de iniciar sin resolver cada bloqueo

| Bloqueo | Riesgo si se ignora al crear | Riesgo si se ignora durante MVP 1 | Control |
|---|---|---|---|
| Aprobación del documento `14` | Construir sobre alcance no aceptado | Rechazo, retrabajo y crecimiento sin control | Firma o aceptación formal y control de cambios |
| Matriz roles/permisos/PIN | Bajo si se conserva modelo configurable | Acciones expuestas, roles insuficientes o UAT bloqueada | Aprobar antes del corte de Seguridad |
| Exclusiones operativas | Bajo para el esqueleto | Piloto rechazado por falta de funciones esperadas | Aceptación operativa temprana |
| Modo de turno | Bajo si el modelo conserva contexto y fecha operativa | Rehacer cierres, cruces de fecha y cuentas abiertas | Elegir antes de Caja |
| Impresora/agente | Bajo si existe contrato abstracto | Ticket no validado, agente inestable y UAT detenida | Hardware temprano y pruebas físicas |
| Versiones del stack | Dependencias incompatibles o sin soporte | Actualización forzada y ambientes divergentes | Matriz técnica aprobada antes de crear |
| Datos/UAT | Ninguno para el esqueleto | Pruebas irreales, saldos no conciliados y ausencia de aceptación | Plan de datos y RACI de UAT |

Riesgos transversales:

- Iniciar la implementación de Caja sin modo de turno puede alterar reglas de negocio y no solo pantallas.
- Implementar permisos antes de aprobar acciones PIN puede endurecer decisiones que deberían ser configurables.
- Diseñar el agente contra una impresora ficticia puede acoplar el backend al hardware.
- Presentar fiscal preparado como factura real genera un riesgo operativo y de cumplimiento.
- Confundir pago mixto con split payment avanzado produce criterios de aceptación contradictorios; MVP 1 debe conservar pago mixto y split básico por items como flujos distintos.
- Migrar datos sin perfilado y conciliación puede trasladar errores del sistema actual.

## 11. Riesgos de esperar demasiado para iniciar

Mantener los siete puntos como bloqueos absolutos también genera riesgos:

- La selección de impresora puede retrasar dominios que no dependen de ella.
- Los responsables de UAT pueden definirse antes del piloto sin impedir el núcleo técnico.
- El proveedor cloud puede demorar mientras el modelo MySQL inicial portable a PostgreSQL futuro ya está aprobado documentalmente.
- Los proveedores PAC, banco y acceso pueden convertir una espera indefinida en parálisis.
- Las decisiones de interfaz final pueden retrasar casos de uso que deben validarse de forma incremental.
- La documentación puede quedar obsoleta respecto de versiones tecnológicas si no se crea una compuerta breve y fechada.
- El equipo puede intentar recuperar tiempo construyendo demasiados módulos en paralelo y perder los límites definidos en los documentos `13` y `14`.

Por ello, esperar a cerrar proveedores y detalles de salida antes de preparar el plan técnico no agrega seguridad. La estrategia correcta es resolver ahora los dos bloqueos de creación y asignar fechas de cierre a las cinco condiciones restantes.

## 12. Recomendación final

El proyecto **sí puede pasar inmediatamente a plan de implementación técnica**, porque ya están definidos:

- Arquitectura modular por dominios.
- API-first, Inertia/Vue y PWA conectada.
- MySQL como motor inicial de MVP 1, portable a PostgreSQL futuro.
- Contexto tenant, sucursal y terminal.
- Caja por terminal, turno y cajero.
- Alcance mínimo de POS, Hotel/PMS, KDS, inventario y fiscal.
- Contrato desacoplado del agente local.
- Exclusiones de proveedor y de fases futuras.

La creación material de Laravel debe quedar condicionada únicamente a:

1. Aprobación formal del documento `14` y sus exclusiones.
2. Aprobación de una matriz de versiones objetivo compatible y soportada.

Una vez cerrados esos dos puntos, crear Laravel no debe esperar al proveedor cloud final, PAC, banco, cerraduras, encoder, biométrico, hardware de cocina, datos definitivos de UAT ni pulido visual.

Las otras cinco condiciones deben convertirse en hitos obligatorios del plan:

- Roles/PIN antes de Seguridad y acciones sensibles.
- Aceptación de exclusiones antes de congelar el backlog de ejecución.
- Modo de turno antes de Caja.
- Impresora/agente antes del adaptador físico y UAT de ticket.
- Datos y responsables antes de UAT.

Esta recomendación no amplía ni reduce silenciosamente MVP 1. Solo ordena las decisiones según el momento en que producen impacto real.

## 13. Estado de autorización de arranque técnico

**Tabla 3. Condiciones por etapa**

| Condición de arranque | Se puede iniciar | Requiere resolución previa | Observaciones |
|---|---:|---:|---|
| Elaborar plan de implementación técnica | Sí | Ninguna adicional | Debe respetar documentos `10`, `11`, `13` y `14` |
| Definir cortes verticales, dependencias y criterios | Sí | Ninguna adicional | No implica crear proyecto ni código |
| Crear el proyecto Laravel | Condicionado | Aprobación formal del documento `14` y matriz de versiones | Son los dos bloqueos reales de creación |
| Crear estructura modular base | Condicionado | Proyecto autorizado | Debe respetar dominios y dependencias aprobadas |
| Implementar Seguridad y acciones PIN | Condicionado | Matriz operativa de roles, permisos y PIN | El modelo configurable ya está definido |
| Implementar Caja | Condicionado | Modo de turno del piloto | El núcleo sigue siendo caja por terminal/turno/cajero |
| Implementar backend de trabajos de hardware | Sí, después de autorizar el proyecto | Contrato lógico ya definido | Sin adaptador propietario ni impresión directa |
| Integrar impresora POS y agente físico | Condicionado | Hardware, sistema operativo y topología del piloto | Requisito de UAT, no de creación |
| Ejecutar UAT | No todavía | Datos, responsables, hardware y criterios del documento `14` | Debe probar ambos recorridos integrados |
| Liberar MVP 1 a piloto | No todavía | Todos los criterios de salida del documento `14` | PAC y banco automático no son requisitos |

Estado actual:

- **Plan de implementación técnica:** autorizado.
- **Creación del proyecto Laravel:** condicionada a dos resoluciones previas.
- **Implementación completa de MVP 1:** condicionada a las cinco compuertas restantes.
- **Salida a piloto:** no autorizada hasta aprobar todos los criterios de aceptación y salida.

**Tabla 4. Acciones inmediatas**

| Acción inmediata | Responsable | Documento afectado | Resultado esperado |
|---|---|---|---|
| Aprobar formalmente alcance y exclusiones de MVP 1 | Producto / Cliente / Patrocinador | Documento `14` | Línea base contractual aceptada |
| Aprobar matriz compatible de versiones objetivo | Arquitectura / Backend / Infraestructura | Registro técnico previo a creación | Stack reproducible y creación habilitada |
| Convertir el alcance en cortes verticales y compuertas | Arquitectura / Producto / QA | Plan de implementación técnica | Secuencia, dependencias y criterios verificables |
| Validar inclusión de split básico, descuentos básicos y propina simple | Operación restaurante / Producto | Acta de alcance MVP 1 y backlog MVP 2 para avanzados | Alcance aceptado sin crecimiento silencioso |
| Aprobar matriz mínima de roles, permisos y PIN | Seguridad / Operación / Producto | Matriz de autorización MVP 1 | Acciones sensibles listas para implementación y UAT |
| Elegir modo de turno de la sucursal piloto | Operación / Contabilidad | Especificación operativa de Caja | Una regla de turno inequívoca para MVP 1 |
| Seleccionar impresora POS, equipo y topología del agente | Infraestructura / Hardware | Plan de hardware y UAT | Ambiente físico listo antes del corte de impresión |
| Inventariar y conciliar datos iniciales | Datos / Operación | Plan de carga inicial | Catálogos y saldos mínimos controlados |
| Nombrar responsables y aprobadores de UAT | Producto / QA / Operación | Plan de UAT | Dueño y evidencia por recorrido |
| Elegir proveedor MySQL inicial y ruta PostgreSQL futura antes del ambiente objetivo | Infraestructura | Plan de ambientes y continuidad | UAT de infraestructura, respaldo y restauración ejecutables |

## 14. Conclusiones

El análisis confirma que los siete puntos de los documentos `00` y `14` son válidos, pero no todos tienen el mismo momento de impacto.

Dos son bloqueos reales para crear Laravel:

1. Aprobación formal del contrato de MVP 1.
2. Definición de la matriz de versiones tecnológicas.

Cinco son condicionantes de implementación, UAT o piloto:

1. Matriz de roles, permisos y PIN.
2. Aceptación operativa de exclusiones.
3. Modo de turno del piloto.
4. Impresora POS y topología del agente.
5. Datos iniciales y responsables de UAT.

El proveedor cloud para MySQL inicial y la ruta futura a PostgreSQL condicionan infraestructura objetivo, respaldo y restauración, pero no la arquitectura ni la creación inicial. PAC, terminal bancaria automática, cerraduras, encoder, tipo de tarjeta y biométrico permanecen pendientes de proveedor y fuera de MVP 1. KDS básico, cargo a habitación, caja mínima, tarjeta manual, PIN, inventario directo, fiscal preparado y PWA ya tienen definición suficiente para planearse sin inventar integraciones.

El proyecto puede pasar ahora al plan de implementación técnica. La creación de Laravel podrá autorizarse tan pronto se aprueben formalmente el documento `14` y la matriz de versiones. Las demás decisiones deberán conservarse como compuertas obligatorias, con responsables y momento de cierre, sin usarse para detener todo el trabajo previo.

Arranque técnico condicionado.
