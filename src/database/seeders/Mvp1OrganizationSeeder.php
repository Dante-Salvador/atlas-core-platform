<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class Mvp1OrganizationSeeder extends Seeder
{
    use Mvp1SeederHelpers;

    public function run(): void
    {
        $companyId = $this->upsertPublicRow('companies', [
            'legal_name' => 'Atlas Core Empresa Inicial',
        ], [
            'trade_name' => 'Atlas Core',
            'tax_id' => null,
            'status' => 'active',
        ]);

        $branchId = $this->upsertPublicRow('branches', [
            'company_id' => $companyId,
            'code' => 'main',
        ], [
            'name' => 'Sucursal Inicial',
            'timezone' => 'America/Mexico_City',
            'currency' => 'MXN',
            'status' => 'active',
        ]);

        $this->upsertPublicRow('terminals', [
            'branch_id' => $branchId,
            'code' => 'main',
        ], [
            'company_id' => $companyId,
            'name' => 'Terminal Inicial',
            'device_identifier' => 'local-terminal-01',
            'status' => 'active',
        ]);
    }
}
