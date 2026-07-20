<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Mvp1AccessSeeder extends Seeder
{
    use Mvp1SeederHelpers;

    public function run(): void
    {
        $companyId = (int) DB::table('companies')->where('legal_name', 'Atlas Core Empresa Inicial')->value('id');
        $branchId = (int) DB::table('branches')->where('company_id', $companyId)->where('code', 'main')->value('id');

        $roleIds = $this->seedRoles($companyId);
        $permissionIds = $this->seedPermissions();
        $this->seedRolePermissions($roleIds, $permissionIds);

        $adminId = $this->seedAdminUser($companyId);

        $this->upsertPivot('role_user', [
            'user_id' => $adminId,
            'role_id' => $roleIds['administrator'],
            'scope_type' => 'company',
            'scope_id' => $companyId,
        ], [
            'branch_id' => $branchId,
            'created_at' => now(),
        ]);
    }

    private function seedRoles(int $companyId): array
    {
        $roles = [
            'administrator' => 'Administrador',
            'manager' => 'Gerente',
            'cashier' => 'Cajero',
            'waiter' => 'Mesero',
            'kitchen' => 'Cocina',
            'hotel' => 'Hotel',
            'auditor' => 'Auditor',
        ];

        $ids = [];

        foreach ($roles as $code => $name) {
            $ids[$code] = $this->upsertRow('roles', [
                'company_id' => $companyId,
                'code' => $code,
            ], [
                'name' => $name,
                'status' => 'active',
            ]);
        }

        return $ids;
    }

    private function seedPermissions(): array
    {
        $permissions = [
            ['users.manage', 'Administrar usuarios', 'admin', true],
            ['roles.manage', 'Administrar roles', 'admin', true],
            ['permissions.manage', 'Administrar permisos', 'admin', true],
            ['settings.manage', 'Administrar configuracion', 'admin', true],
            ['dashboard.view', 'Ver panel', 'dashboard', false],
            ['pos.orders.manage', 'Gestionar ordenes POS', 'pos', false],
            ['pos.orders.cancel', 'Cancelar ordenes POS', 'pos', true],
            ['pos.discounts.apply', 'Aplicar descuentos', 'pos', true],
            ['pos.tables.view', 'Ver mesas POS', 'pos', false],
            ['catalog.view', 'Ver catalogo', 'catalog', false],
            ['payments.create', 'Registrar pagos', 'payments', false],
            ['payments.void', 'Anular pagos', 'payments', true],
            ['cash.view', 'Ver caja', 'cash', false],
            ['cash.sessions.manage', 'Gestionar caja', 'cash', true],
            ['cash.movements.create', 'Registrar movimientos de caja', 'cash', true],
            ['kds.manage', 'Gestionar KDS', 'kds', false],
            ['hotel.reservations.manage', 'Gestionar reservas', 'hotel', false],
            ['hotel.stays.manage', 'Gestionar estancias', 'hotel', false],
            ['hotel.room_status.change', 'Cambiar estado de habitacion', 'hotel', true],
            ['hotel.room_charges.void', 'Anular cargos de habitacion', 'hotel', true],
            ['hotel.courtesy.authorize', 'Autorizar cortesias hoteleras', 'hotel', true],
            ['inventory.view', 'Ver inventario', 'inventory', false],
            ['inventory.adjust', 'Ajustar inventario', 'inventory', true],
            ['devices.manage', 'Administrar dispositivos', 'devices', true],
            ['printing.manage', 'Administrar impresion', 'printing', true],
            ['printing.reprint', 'Reimprimir documentos', 'printing', true],
            ['reports.view', 'Ver reportes', 'reports', false],
            ['audit.view', 'Ver auditoria', 'audit', false],
        ];

        $ids = [];

        foreach ($permissions as [$code, $name, $domain, $requiresPin]) {
            $ids[$code] = $this->upsertRow('permissions', [
                'code' => $code,
            ], [
                'name' => $name,
                'domain' => $domain,
                'requires_pin' => $requiresPin,
                'status' => 'active',
            ]);
        }

        return $ids;
    }

    private function seedRolePermissions(array $roleIds, array $permissionIds): void
    {
        $rolePermissionCodes = [
            'administrator' => array_keys($permissionIds),
            'manager' => [
                'dashboard.view',
                'cash.view',
                'pos.tables.view',
                'catalog.view',
                'inventory.view',
                'devices.manage',
                'printing.manage',
                'audit.view',
                'pos.orders.manage',
                'pos.orders.cancel',
                'pos.discounts.apply',
                'payments.create',
                'payments.void',
                'cash.sessions.manage',
                'cash.movements.create',
                'hotel.reservations.manage',
                'hotel.stays.manage',
                'hotel.room_status.change',
                'hotel.room_charges.void',
                'hotel.courtesy.authorize',
                'inventory.adjust',
                'printing.reprint',
                'reports.view',
            ],
            'cashier' => [
                'cash.view',
                'pos.orders.manage',
                'payments.create',
                'cash.sessions.manage',
                'cash.movements.create',
                'printing.reprint',
            ],
            'waiter' => [
                'pos.tables.view',
                'pos.orders.manage',
                'pos.discounts.apply',
            ],
            'kitchen' => [
                'kds.manage',
            ],
            'hotel' => [
                'dashboard.view',
                'hotel.reservations.manage',
                'hotel.stays.manage',
                'hotel.room_status.change',
                'hotel.room_charges.void',
                'hotel.courtesy.authorize',
                'payments.create',
            ],
            'auditor' => [
                'dashboard.view',
                'audit.view',
                'reports.view',
            ],
        ];

        foreach ($rolePermissionCodes as $roleCode => $permissionCodes) {
            foreach ($permissionCodes as $permissionCode) {
                $this->upsertPivot('permission_role', [
                    'permission_id' => $permissionIds[$permissionCode],
                    'role_id' => $roleIds[$roleCode],
                ], [
                    'created_at' => now(),
                ]);
            }
        }
    }

    private function seedAdminUser(int $companyId): int
    {
        $username = trim((string) env('MVP1_ADMIN_USERNAME', 'julian')) ?: 'julian';
        $email = env('MVP1_ADMIN_EMAIL', 'julian@local.com') ?: 'julian@local.com';
        $password = env('MVP1_ADMIN_PASSWORD');
        $pin = env('MVP1_ADMIN_PIN');
        $existing = DB::table('users')->where('company_id', $companyId)->where('username', $username)->first();

        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('MVP1_ADMIN_PASSWORD must be defined before seeding the initial administrator.');
        }

        if ($existing) {
            DB::table('users')->where('id', $existing->id)->update([
                'first_name' => 'Julian',
                'middle_name' => null,
                'paternal_last_name' => 'Salvador',
                'maternal_last_name' => 'Galvan',
                'display_name' => 'Julian Salvador Galvan',
                'email' => $email,
                'status' => 'active',
                'updated_at' => now(),
            ]);

            return (int) $existing->id;
        }

        DB::table('users')->insert([
            'public_id' => (string) Str::uuid(),
            'company_id' => $companyId,
            'username' => $username,
            'first_name' => 'Julian',
            'middle_name' => null,
            'paternal_last_name' => 'Salvador',
            'maternal_last_name' => 'Galvan',
            'display_name' => 'Julian Salvador Galvan',
            'email' => $email,
            'email_verified_at' => $email ? now() : null,
            'password' => Hash::make($password),
            'pin_hash' => is_string($pin) && $pin !== '' ? Hash::make($pin) : null,
            'status' => 'active',
            'last_login_at' => null,
            'remember_token' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (int) DB::table('users')->where('company_id', $companyId)->where('username', $username)->value('id');
    }
}
