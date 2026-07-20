# 00. Indice General
> **Decision vigente (2026-07-12).** El stack oficial de interfaz de Atlas Core
> es Laravel + Blade + Tailwind CSS + Vite, con JavaScript puntual por pantalla.
> Inertia/Vue deja de ser la capa de paginas. El baseline de identidad usa
> `username` para login, email opcional y trazabilidad transversal. La
> reconstruccion limpia de `atlas_core` sigue pendiente de autorizacion expresa.

## 1. Objetivo del documento
Servir como indice maestro de la documentacion inicial de **Atlas Core**, la nueva plataforma hotel + restaurante + POS, separada de DA POS como sistema anterior y referencia funcional.
Este documento resume el estado del plan maestro y enlaza los documentos creados. MVP 1, la matriz, el modelo físico, la base `atlas_core`, las migraciones, los seeders y la validación post-instalación ya fueron completados mediante autorizaciones sucesivas. El siguiente paso es revisar el documento 21 antes de autorizar identidad, contexto operativo o UI.
## 2. Estado general del plan maestro
La primera etapa documental esta completa.
Nota de alineacion final: Atlas Core es el nombre comercial del nuevo sistema. DA POS queda como sistema anterior y referencia funcional. MySQL queda como motor inicial de MVP 1 y PostgreSQL como migracion futura. MVP 1 significa DA POS actual reconstruido funcionalmente con arquitectura nueva + hotel basico integrado. Los documentos 14 y 16 quedan aprobados documentalmente mediante el documento 17. Laravel 12 existe como cascaron tecnico en `src`, pero no se permite avanzar codigo, pantallas ni base de datos. Crear migraciones reales requiere instruccion posterior y explicita.

Nombre comercial: Atlas Core.
DA POS: sistema anterior / referencia funcional.

Se documentaron:
- Inventario funcional del sistema actual.
- Reglas de negocio actuales.
- Diagnostico de arquitectura actual.
- Arquitectura objetivo.
- Requerimientos de la nueva plataforma hotel + restaurante + POS.
- Menu, modulos, submenus, pantallas, acciones y roles.
- Integraciones de hardware.
- Roadmap de desarrollo.
- Preguntas pendientes y decisiones previas.
- Estructura tecnica interna del futuro Laravel.
- Modelo conceptual y tecnico compatible: MySQL primero y PostgreSQL futuro.
- Alcance MVP, exclusiones, backlog por fases y criterios de aceptacion.
- Revision critica del alcance acumulado y division en MVP 1, MVP 2 y MVP 3.
- MVP 1 definitivo como base contractual del primer desarrollo.
- Analisis y clasificacion de los bloqueos de arranque tecnico.
- Matriz final de versiones MVP 1, MVP 2 y MVP 3/Futuro.
- Documento de revision formal con Opcion A seleccionada: MVP 1 y matriz aprobados documentalmente.
- Modelo fisico MySQL MVP 1 corregido despues de auditoria con ajustes mayores, con ajuste menor documental aplicado, sin SQL ejecutable y validado como base del plan de migraciones.
- Sidebar y navegacion MVP 1 por rol, pantalla inicial, permisos, PIN y estado operativo.
- Estado actualizado: Laravel 12 operativo, `atlas_core` migrada y sembrada; código funcional de autenticación y módulos todavía no autorizado.
- Correccion de alcance restaurante: descuentos basicos, propina simple, acciones/cancelaciones por item y split payment basico en MVP 1.
- Reglas reales de hotel MVP 1: 13 habitaciones por tipo, tarifas base conocidas, ocupacion, impuestos, horarios, estados visuales configurables, flujo hotelero minimo, corte diario tipo Excel y decisiones operativas cerradas para Fase 0.
- Decisiones minimas cerradas para Fase 0: IDs, concurrencia, roles/PIN minimos y datos iniciales no bloqueantes de Onix/habitaciones.
Estado actual:
| Area | Estado |
|---|---|
| Documentacion base | Completa |
| Arquitectura objetivo | Definida a nivel documental |
| Requerimientos funcionales | Definidos a nivel documental |
| Menu y modulos | Definidos a nivel documental |
| Hardware e integraciones | Definidos a nivel documental |
| Roadmap | Definido a nivel documental |
| Decisiones pendientes | Actualizadas; quedan proveedores y validaciones operativas |
| Estructura tecnica Laravel | Completa |
| Modelo de datos MySQL/PostgreSQL | Completo; MySQL temporal y PostgreSQL futuro |
| Alcance MVP y backlog | Completo; alcance acumulado |
| Revision critica del MVP | Completa; division MVP 1/2/3 definida |
| MVP 1 definitivo | Aprobado documentalmente |
| Bloqueos de arranque tecnico | Analizados; arranque tecnico condicionado |
| Matriz de versiones MVP | Aprobada documentalmente |
| Aprobacion MVP 1 y matriz | Opcion A seleccionada; aprobacion documental registrada |
| Modelo fisico MySQL MVP 1 | Corregido despues de auditoria con ajustes mayores y ajuste menor documental aplicado; validado como base del plan de migraciones |
| Sidebar y navegacion MVP 1 | Definido documentalmente por rol, permiso y estado operativo |
| Alcance restaurante corregido | Aprobado documentalmente; incluye split basico |
| Alcance hotel real | Aprobado documentalmente; decisiones de caja, anticipo, cortesia, salida anticipada, no show y Onix cerradas para Fase 0 |
| Motor de base de datos MVP 1 | MySQL temporal; portabilidad a PostgreSQL obligatoria |
| Proyecto Laravel nuevo | Laravel 12 operativo en `src`; APP_KEY configurada; GET `/` muestra la bienvenida base |
| Base de datos nueva | `atlas_core` creada, migrada y validada |
| Migraciones | Base Laravel y 66 migraciones MVP 1 ejecutadas; ninguna pendiente |
| Seeders | Seeders mínimos MVP 1 ejecutados y validados |
| Codigo de aplicacion | Sin login, dashboard, sidebar ni modulos funcionales |
## 3. Documentos creados
| Documento | Estado | Descripcion |
|---|---|---|
| [01 - Inventario del sistema actual](01-inventario-sistema-actual.md) | Completo | Resume modulos, controladores, modelos, vistas, rutas, tablas y dependencias detectadas en el sistema actual usado como referencia funcional. |
| [02 - Reglas de negocio actuales](02-reglas-negocio-actuales.md) | Completo | Documenta reglas y flujos actuales de POS, caja, pagos, cocina, reportes, productos, permisos y riesgos funcionales. |
| [03 - Diagnostico de arquitectura actual](03-diagnostico-arquitectura-actual.md) | Completo | Identifica problemas criticos, acoplamientos y riesgos de portabilidad, nube, tablets, multi-sucursal y multi-negocio. |
| [04 - Arquitectura objetivo](04-arquitectura-objetivo.md) | Completo | Define la arquitectura propuesta: modular por dominios, API-first, PWA touch y agente local de hardware. |
| [05 - Requerimientos plataforma hotel POS](05-requerimientos-plataforma-hotel-pos.md) | Completo | Especifica requerimientos funcionales de restaurante/POS, hotel/PMS, caja, pagos, CFDI, acceso, dispositivos, UI/UX y auditoria. |
| [06 - Menu, modulos y submenus](06-menu-modulos-submenus.md) | Completo | Define menu principal, submenus, pantallas, acciones, roles, modulos obligatorios y opcionales por tipo de negocio. |
| [07 - Integraciones de hardware](07-integraciones-hardware.md) | Completo | Documenta terminales bancarias, impresoras, cajon, agente local, tarjetas, cerraduras, biometrico, PIN, colas, estados y auditoria. |
| [08 - Roadmap de desarrollo](08-roadmap-desarrollo.md) | Completo | Organiza el desarrollo por fases, dependencias, entregables, riesgos, criterios de aceptacion y lo que no debe hacerse todavia. |
| [09 - Preguntas pendientes y decisiones previas](09-preguntas-pendientes.md) | Completo | Lista decisiones criticas antes de programar, incluyendo arquitectura, nube, multi-tenant, POS, hotel, caja, pagos, CFDI y hardware. |
| [10 - Estructura tecnica Laravel](10-estructura-tecnica-laravel.md) | Completo | Define dominios, capas, API, Blade/Tailwind/Vite, agente local, permisos y colas; la decision de motor vigente se toma de los documentos 11, 14 y 16. |
| [11 - Modelo de datos compatible MySQL/PostgreSQL](11-modelo-datos-postgresql.md) | Completo | Define MySQL como motor temporal de MVP 1, portabilidad a PostgreSQL y relaciones para pagos parciales, items pagados/pendientes y tickets parciales. |
| [12 - Alcance MVP y backlog](12-alcance-mvp-y-backlog.md) | Completo | Define el alcance MVP, exclusiones, backlog por fases y criterios de aceptacion antes de iniciar el desarrollo. |
| [13 - Revision critica del MVP](13-revision-critica-mvp.md) | Completo | Revisa criticamente el alcance acumulado del documento 12 y propone dividirlo en MVP 1, MVP 2 y MVP 3. |
| [14 - MVP 1 definitivo](14-mvp-1-definitivo.md) | Aprobado documentalmente | Define MVP 1 de Atlas Core como reconstruccion funcional de DA POS con arquitectura nueva mas hotel basico integrado. |
| [15 - Bloqueos de arranque tecnico](15-bloqueos-arranque-tecnico.md) | Completo | Analiza y clasifica los bloqueos de arranque tecnico y concluye con â€œArranque tÃ©cnico condicionadoâ€. |
| [16 - Matriz de versiones MVP](16-matriz-versiones-mvp.md) | Aprobada documentalmente | Define split basico en MVP 1, casos avanzados en MVP 2, MySQL primero/PostgreSQL futuro y compuertas por version. |
| [17 - Aprobacion de MVP 1 y matriz](17-aprobacion-mvp1-y-matriz.md) | Aprobado documentalmente y estado actualizado | Registra Opcion A, el avance posterior de base de datos y la aprobación documental del documento 21; la siguiente compuerta es la autorización técnica separada. |
| [18 - Modelo fisico MySQL MVP 1](18-modelo-fisico-mysql-mvp1.md) | Validado como base del plan de migraciones | Define tablas fisicas conceptuales, IDs, concurrencia, roles/PIN, datos hoteleros no bloqueantes, idempotencia, trazabilidad, portabilidad, orden de migraciones y seeders minimos; no genera SQL ni modifica base de datos. |
| [19 - Sidebar y navegacion MVP 1](19-sidebar-navegacion-mvp1.md) | Completo documentalmente | Define navegacion por rol, pantalla inicial, menus visibles/ocultos, acciones, permisos/PIN y estados operativos del sidebar. |
| [20 - Plan tecnico de migraciones MySQL MVP 1](20-plan-migraciones-mysql-mvp1.md) | Completado como referencia técnica | Definió el orden posteriormente aplicado a las migraciones y seeders reales; se conserva como referencia histórica/técnica. |
| [21 - Fase 1: identidad, contexto operativo y shell autenticado mínimo](21-fase-1-identidad-contexto-shell.md) | Aprobado documentalmente | Define autenticación propia, contexto empresa/sucursal/terminal, caja global operativa acotada, modalidad comercial, módulos habilitados, operador/autorizador, roles, permisos, auditoría, shell y criterios para autorizar separadamente la primera fase de código. |
## 4. Orden recomendado de lectura
1. [01 - Inventario del sistema actual](01-inventario-sistema-actual.md)
2. [02 - Reglas de negocio actuales](02-reglas-negocio-actuales.md)
3. [03 - Diagnostico de arquitectura actual](03-diagnostico-arquitectura-actual.md)
4. [04 - Arquitectura objetivo](04-arquitectura-objetivo.md)
5. [05 - Requerimientos plataforma hotel POS](05-requerimientos-plataforma-hotel-pos.md)
6. [06 - Menu, modulos y submenus](06-menu-modulos-submenus.md)
7. [07 - Integraciones de hardware](07-integraciones-hardware.md)
8. [08 - Roadmap de desarrollo](08-roadmap-desarrollo.md)
9. [09 - Preguntas pendientes y decisiones previas](09-preguntas-pendientes.md)
10. [10 - Estructura tecnica Laravel](10-estructura-tecnica-laravel.md)
11. [11 - Modelo de datos compatible MySQL/PostgreSQL](11-modelo-datos-postgresql.md)
12. [12 - Alcance MVP y backlog](12-alcance-mvp-y-backlog.md)
13. [13 - Revision critica del MVP](13-revision-critica-mvp.md)
14. [14 - MVP 1 definitivo](14-mvp-1-definitivo.md)
15. [15 - Bloqueos de arranque tecnico](15-bloqueos-arranque-tecnico.md)
16. [16 - Matriz de versiones MVP](16-matriz-versiones-mvp.md)
17. [17 - Aprobacion de MVP 1 y matriz](17-aprobacion-mvp1-y-matriz.md)
18. [18 - Modelo fisico MySQL MVP 1](18-modelo-fisico-mysql-mvp1.md)
19. [19 - Sidebar y navegacion MVP 1](19-sidebar-navegacion-mvp1.md)
20. [20 - Plan tecnico de migraciones MySQL MVP 1](20-plan-migraciones-mysql-mvp1.md)
21. [21 - Fase 1: identidad, contexto operativo y shell autenticado mínimo](21-fase-1-identidad-contexto-shell.md)
Lectura recomendada antes de programar:
1. Leer [04 - Arquitectura objetivo](04-arquitectura-objetivo.md).
2. Leer [08 - Roadmap de desarrollo](08-roadmap-desarrollo.md).
3. Resolver [09 - Preguntas pendientes y decisiones previas](09-preguntas-pendientes.md).
4. Leer [10 - Estructura tecnica Laravel](10-estructura-tecnica-laravel.md).
5. Leer [11 - Modelo de datos compatible MySQL/PostgreSQL](11-modelo-datos-postgresql.md).
6. Leer [12 - Alcance MVP y backlog](12-alcance-mvp-y-backlog.md).
7. Leer [13 - Revision critica del MVP](13-revision-critica-mvp.md).
8. Leer [14 - MVP 1 definitivo](14-mvp-1-definitivo.md).
9. Leer [15 - Bloqueos de arranque tecnico](15-bloqueos-arranque-tecnico.md).
10. Leer [16 - Matriz de versiones MVP](16-matriz-versiones-mvp.md).
11. Leer [17 - Aprobacion de MVP 1 y matriz](17-aprobacion-mvp1-y-matriz.md).
12. Leer [18 - Modelo fisico MySQL MVP 1](18-modelo-fisico-mysql-mvp1.md).
13. Leer [19 - Sidebar y navegacion MVP 1](19-sidebar-navegacion-mvp1.md).
14. Confirmar que el documento 17 registra Opcion A, que el documento 18 quedo corregido, que el documento 19 define la navegacion y que el documento 20 conserva el plan tecnico ejecutado posteriormente.
15. Leer [21 - Fase 1: identidad, contexto operativo y shell autenticado mínimo](21-fase-1-identidad-contexto-shell.md), aprobado documentalmente, antes de preparar la autorización de código de autenticación o UI.
16. Mantener `src` sin cambios funcionales hasta una autorizacion posterior y explicita de implementacion Fase 1.
## 5. Resumen de arquitectura elegida
Arquitectura oficial: monolito modular por dominios + arquitectura limpia por capas + API-first + Laravel Blade + Tailwind + Vite + JavaScript puntual + agente local de hardware.
Principios clave:
- Separar dominios: seguridad, tenant, sucursales, terminales, catalogos, ventas, pagos, caja, hotel, cocina, inventario, reportes, facturacion, dispositivos y control de acceso.
- Toda operacion critica debe tener contexto de tenant, sucursal, terminal y usuario cuando aplique.
- El backend debe exponer API para POS, hotel, caja, pagos, CFDI, dispositivos, KDS y reportes.
- POS, KDS y operacion hotelera deben funcionar con experiencia touch/responsive.
- El hardware local no debe depender de llamadas directas desde la nube.
- Impresoras, cajon, terminales, tarjetas, biometrico y cerraduras deben pasar por agente local, salvo API cloud verificable.
- Auditoria debe estar presente desde el inicio.
- El modelo de datos debe respetar tenant, sucursal, terminal, caja por turno, Hotel/PMS, POS, KDS/Expo, impresion por agente local y portabilidad MySQL/PostgreSQL.
## 6. Resumen de tecnologia propuesta
- Laravel nuevo.
- MySQL como motor temporal de MVP 1.
- Migracion futura prevista a PostgreSQL.
- Decimal para dinero, foreign keys, timestamps, estados string/catalogos y soft deletes donde apliquen.
- Sin JSONB especifico de PostgreSQL ni enums nativos cerrados en MVP 1.
- Backend API-first.
- Panel administrativo web.
- POS touch PWA.
- KDS PWA/tablet.
- Modulo Hotel/PMS desde el inicio.
- Servicio local para impresion, cajon, terminales, tarjetas, biometrico y cerraduras.
- Multi-tenant.
- Multi-sucursal.
- Multi-terminal.
- Facturacion CFDI.
- Control de acceso.
- Auditoria.
## 7. Estado posterior a base de datos MVP 1
Laravel 12 existe y arranca correctamente en `src`. La base `atlas_core`, las migraciones y los seeders MVP 1 fueron ejecutados y la validacion post-instalacion fue aprobada.

El proyecto cuenta con autenticación Blade y panel temporal de validación. Dashboard, sidebar y módulos funcionales siguen fuera de alcance. Inertia/Vue fue retirado oficialmente.

Orden vigente:

1. Preparar el prompt de implementación real conforme al documento 21 aprobado.
2. Autorizar separadamente los archivos y el alcance de código.
3. Verificar versiones compatibles de Inertia + Vue.
4. Autorizar la instalación de dependencias y el ajuste idempotente de permisos.
5. Ejecutar y validar Fase 1 únicamente después de esa autorización.

Antes de base de datos, migraciones o codigo de aplicacion, se deben revisar:
- [09 - Preguntas pendientes y decisiones previas](09-preguntas-pendientes.md)
- [10 - Estructura tecnica Laravel](10-estructura-tecnica-laravel.md)
- [11 - Modelo de datos compatible MySQL/PostgreSQL](11-modelo-datos-postgresql.md)
- [12 - Alcance MVP y backlog](12-alcance-mvp-y-backlog.md)
- [13 - Revision critica del MVP](13-revision-critica-mvp.md)
- [14 - MVP 1 definitivo](14-mvp-1-definitivo.md)
- [15 - Bloqueos de arranque tecnico](15-bloqueos-arranque-tecnico.md)
- [16 - Matriz de versiones MVP](16-matriz-versiones-mvp.md)
- [17 - Aprobacion de MVP 1 y matriz](17-aprobacion-mvp1-y-matriz.md)
- [18 - Modelo fisico MySQL MVP 1](18-modelo-fisico-mysql-mvp1.md)
- [19 - Sidebar y navegacion MVP 1](19-sidebar-navegacion-mvp1.md)
El documento 17 registra aprobacion documental de MVP 1 y matriz. El plan del documento 20 ya fue llevado a migraciones y seeders reales mediante autorizaciones posteriores. El documento 21 define la siguiente compuerta antes de iniciar autenticacion y UI.
1. [14 - MVP 1 definitivo](14-mvp-1-definitivo.md), incluida la aceptacion formal de su alcance y exclusiones.
2. [16 - Matriz de versiones MVP](16-matriz-versiones-mvp.md), incluida la asignacion final de funciones, exclusiones, dependencias y compuertas por version.
El documento 17 aprueba documentalmente MVP 1 y matriz. En hotel quedan cerradas las reglas de caja compartida con reportes separados por origen, anticipo configurable sugerido 50%, cortesia con PIN, salida anticipada con cobro completo por defecto y excepcion por PIN, no show con anticipo configurable y Onix como pendiente no bloqueante.
La combinacion compatible y soportada de PHP, Composer, Node, NPM, MySQL, Laravel, Inertia y Vue debe validarse durante Fase 0, sin fijar versiones sin revisar el ambiente local. La validacion minima debe usar `php -v`, `composer -V`, `node -v`, `npm -v`, `mysql --version` y `git --version`.
El documento 15 reclasifica los otros cinco pendientes como condiciones de implementacion, UAT o piloto, sin eliminarlos:
- Ampliacion por modulo de la matriz de roles, permisos y acciones protegidas por PIN; la base minima ya queda cerrada en el documento 18.
- Aceptacion operativa de que split payment basico queda dentro de MVP 1, sus casos avanzados quedan en MVP 2 y descuentos/propina se limitan al alcance basico actualizado.
- Modo de turno normal o extendido para la sucursal piloto.
- Impresora POS, sistema operativo y topologia inicial del agente local.
- Datos iniciales detallados y responsables de UAT; Onix y numeros exactos de habitaciones no bloquean Fase 0.
Estas condiciones deben cerrarse antes del modulo, prueba o salida que afecten, pero no impiden preparar insumos o un borrador del plan de implementacion tecnica.
La relacion entre los documentos de alcance queda asi:
- El documento 12 funciona como alcance acumulado de la primera etapa.
- El documento 13 determina que ese alcance es demasiado grande para una sola entrega y lo divide en MVP 1, MVP 2 y MVP 3.
- El documento 14 define el MVP 1 definitivo como base contractual del primer desarrollo.
- El documento 15 identifica los bloqueos reales y las condiciones de arranque, y concluye â€œArranque tÃ©cnico condicionadoâ€.
- El documento 16 consolida la matriz final de MVP 1, MVP 2 y MVP 3/Futuro y la deja lista para revision.
- El documento 17 registra la aprobacion formal documental con Opcion A.
El orden de base de datos ya fue completado: modelo validado, plan aprobado, `atlas_core` creada, migraciones y seeders ejecutados y validación post-instalación aprobada. La especificación de Fase 1 también está aprobada; el siguiente paso es preparar una autorización separada antes de cualquier código de autenticación o UI.
Decisiones y validaciones que deben conservarse visibles:
- Stack final de frontend/admin/PWA.
- Proveedor de MySQL para MVP 1 y estrategia futura de migracion a PostgreSQL.
- Alcance MVP.
- Multi-tenant y multi-sucursal desde la primera version.
- Modelo de caja por sucursal/terminal/turno.
- Terminal bancaria y tipo de integracion.
- PAC/proveedor CFDI.
- Impresoras, cajon y agente local.
- Cerraduras, encoder, tarjetas, biometrico y PIN.
- Operacion offline parcial o no.
- Datos que se migraran desde el sistema actual.
## 8. Relacion con el sistema actual
El sistema actual solo se usa como referencia funcional.
Reglas importantes:
- El sistema actual no debe modificarse como parte de esta etapa.
- El sistema nuevo no debe copiar la estructura vieja.
- Los nombres viejos solo sirven para entender procesos existentes.
- La nueva version debe usar modulos nuevos, dominios nuevos y estructura escalable.
- Los controladores, vistas, JS y servicios grandes del sistema actual no deben trasladarse como base directa.
- Los flujos actuales sirven para validar comportamiento, no para definir la arquitectura tecnica final.
- El modelo nuevo compatible MySQL/PostgreSQL debe conservar su propio scoping por tenant, sucursal y terminal, caja por turno, dominios Hotel/PMS y POS, KDS/Expo configurable e impresion desacoplada mediante agente local.
- El nuevo sistema no debe copiar la arquitectura vieja; las reglas actuales se reimplementan dentro de los nuevos dominios y contratos.
## 9. Proximos pasos
1. Preparar el prompt de implementación conforme al documento 21 aprobado.
2. Verificar versiones compatibles de Inertia + Vue.
3. Autorizar explícitamente archivos, dependencias y ajuste idempotente de permisos.
4. Emitir una autorización separada para implementar Fase 1.
5. Mantener fuera de alcance POS, caja, hotel, KDS, reportes e impresión funcionales durante el shell inicial.
## 10. Conclusion del estado actual
La etapa documental y de base de datos MVP 1 queda completada. El documento 21 abre la compuerta documental para identidad, contexto operativo y shell autenticado mínimo.
La direccion tecnica elegida para Atlas Core es monolito modular por dominios, arquitectura limpia por capas, API-first, Laravel Blade, Tailwind, Vite, JavaScript puntual, agente local de hardware, MySQL inicial y PostgreSQL futuro.
- El documento 17 registra la aprobacion formal documental con Opcion A.
- El documento 18 registra el modelo fisico MySQL MVP 1 corregido despues de auditoria con ajustes mayores y con ajuste menor documental aplicado; queda validado como base del plan de migraciones.
- El documento 19 define la navegacion MVP 1 por rol, pero no autoriza implementacion.
El documento 17 aprueba documentalmente MVP 1 y matriz. En hotel quedan cerradas las reglas de caja compartida con reportes separados por origen, anticipo configurable sugerido 50%, cortesia con PIN, salida anticipada con cobro completo por defecto y excepcion por PIN, no show con anticipo configurable y Onix como pendiente no bloqueante.
Laravel 12 arranca y la base `atlas_core` está migrada y sembrada. La especificación de Fase 1 está aprobada documentalmente. `src` permanece sin cambios funcionales hasta una autorización posterior y explícita de implementación.
DA POS continua siendo solo referencia funcional. Atlas Core no debe copiar la arquitectura vieja.

