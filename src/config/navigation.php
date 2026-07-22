<?php

$operation = [
    'label' => 'Operación',
    'items' => [
        [
            'key' => 'panel',
            'label' => 'Panel',
            'icon' => 'dashboard',
            'route' => 'panel',
            'content' => [
                'Resumen general',
                'Accesos rápidos',
                'Estado de caja',
                'Ventas del día',
                'Mesas abiertas',
                'Habitaciones',
                'Reservaciones',
                'Comandas pendientes',
                'Alertas',
                'Actividad reciente',
            ],
        ],
        [
            'key' => 'pos',
            'label' => 'Punto de venta',
            'icon' => 'cart',
            'home' => 'Nueva venta',
            'items' => ['Nueva venta', 'Órdenes abiertas', 'Cuentas pendientes', 'Ventas suspendidas'],
        ],
        [
            'key' => 'tables',
            'label' => 'Pisos y mesas',
            'icon' => 'tables',
            'home' => 'Plano de pisos',
            'items' => ['Reservaciones de mesa'],
        ],
        [
            'key' => 'cash',
            'label' => 'Caja',
            'icon' => 'cash',
            'home' => 'Turno actual',
            'items' => ['Movimientos', 'Arqueo y cierre', 'Sesiones anteriores', 'Diferencias y revisiones'],
        ],
        [
            'key' => 'hotel',
            'label' => 'Hotel',
            'icon' => 'hotel',
            'home' => 'Habitaciones',
            'items' => ['Habitaciones', 'Reservaciones', 'Calendario', 'Estancias', 'Huéspedes', 'Folios', 'Limpieza', 'Mantenimiento'],
        ],
        [
            'key' => 'kitchen',
            'label' => 'Cocina',
            'icon' => 'kitchen',
            'home' => 'KDS',
            'items' => ['Historial de comandas'],
        ],
    ],
];

$management = [
    'label' => 'Gestión',
    'items' => [
        [
            'key' => 'products',
            'label' => 'Productos',
            'icon' => 'catalog',
            'home' => 'Lista de productos',
            'items' => ['Categorías', 'Modificadores'],
        ],
        [
            'key' => 'inventory',
            'label' => 'Inventario',
            'icon' => 'inventory',
            'home' => 'Existencias',
            'items' => ['Existencias', 'Movimientos', 'Compras', 'Conteos físicos', 'Recetas', 'Almacenes', 'Proveedores'],
        ],
        [
            'key' => 'customers',
            'label' => 'Clientes',
            'icon' => 'customers',
            'content' => ['Lista', 'Historial', 'Facturación', 'Créditos', 'Saldos', 'Notas'],
        ],
        [
            'key' => 'reports',
            'label' => 'Reportes',
            'icon' => 'reports',
            'content' => ['Categorías', 'Filtros', 'Reportes guardados'],
        ],
    ],
];

$administration = [
    'label' => 'Administración',
    'items' => [
        [
            'key' => 'organization',
            'label' => 'Organización',
            'icon' => 'organization',
            'home' => 'Empresas',
            'items' => ['Empresas', 'Sucursales', 'Terminales', 'Estructura organizacional', 'Horarios y turnos'],
        ],
        [
            'key' => 'settings',
            'label' => 'Configuración',
            'icon' => 'settings',
            'home' => 'General',
            'items' => ['General', 'Punto de venta', 'Hotel', 'Caja', 'Pisos y mesas', 'Cocina y preparación', 'Impresión y dispositivos', 'Fiscal', 'Pagos', 'Módulos activos'],
        ],
        [
            'key' => 'security',
            'label' => 'Seguridad',
            'icon' => 'security',
            'home' => 'Usuarios',
            'items' => ['Usuarios', 'Roles y permisos', 'Sesiones', 'Políticas de acceso'],
        ],
        [
            'key' => 'audit',
            'label' => 'Auditoría',
            'icon' => 'audit',
            'content' => ['Ventas', 'Caja', 'Hotel', 'Productos', 'Seguridad', 'Impresiones', 'Configuración', 'Soporte', 'Integraciones'],
        ],
        [
            'key' => 'system',
            'label' => 'Sistema',
            'icon' => 'system',
            'home' => 'Estado general',
            'items' => ['Dispositivos', 'Trabajos de impresión'],
        ],
    ],
];

$supervision = [
    'label' => 'Supervisión',
    'items' => [
        [
            'key' => 'authorizations',
            'label' => 'Autorizaciones',
            'icon' => 'security',
            'content' => ['Descuentos', 'Cancelaciones', 'Cortesías', 'Correcciones', 'Diferencias de caja', 'Cambios de tarifa', 'Reimpresiones sensibles'],
        ],
        [
            'key' => 'operational-audit',
            'label' => 'Auditoría operativa',
            'icon' => 'audit',
            'content' => ['Ventas', 'Caja', 'Hotel', 'Productos', 'Seguridad', 'Impresiones'],
        ],
    ],
];

return [
    'admin_groups' => [$operation, $management, $administration],
    'manager_groups' => [$operation, $management, $supervision],

    'operational_profiles' => [
        'Cajero' => [
            ['label' => 'POS', 'icon' => 'cart'],
            ['label' => 'Mesas', 'icon' => 'tables'],
            ['label' => 'Caja', 'icon' => 'cash'],
            ['label' => 'Hotel', 'icon' => 'hotel'],
        ],
        'Mesero' => [
            ['label' => 'Mesas', 'icon' => 'tables'],
            ['label' => 'POS', 'icon' => 'cart'],
            ['label' => 'Comandas', 'icon' => 'kitchen'],
        ],
        'Recepción' => [
            ['label' => 'Hotel', 'icon' => 'hotel'],
            ['label' => 'Caja', 'icon' => 'cash'],
            ['label' => 'POS', 'icon' => 'cart'],
        ],
        'Cocina' => [
            ['label' => 'KDS', 'icon' => 'kitchen'],
            ['label' => 'Comandas', 'icon' => 'catalog'],
        ],
    ],
];
