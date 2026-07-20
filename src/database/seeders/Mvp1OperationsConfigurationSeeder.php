<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Mvp1OperationsConfigurationSeeder extends Seeder
{
    use Mvp1SeederHelpers;

    public function run(): void
    {
        $companyId = (int) DB::table('companies')->where('legal_name', 'Atlas Core Empresa Inicial')->value('id');
        $branchId = (int) DB::table('branches')->where('company_id', $companyId)->where('code', 'main')->value('id');
        $terminalId = (int) DB::table('terminals')->where('branch_id', $branchId)->where('code', 'main')->value('id');

        $physicalAreaIds = $this->seedPhysicalAreas($companyId, $branchId);
        $this->seedPreparationCenters($companyId, $branchId, $physicalAreaIds['kitchen']);
        $this->seedPosSettings($companyId, $branchId);
        $this->seedFiscalSettings($companyId, $branchId);
        $this->seedPrinting($companyId, $branchId, $terminalId);
    }

    private function seedPhysicalAreas(int $companyId, int $branchId): array
    {
        $areas = [
            ['restaurant', 'Restaurante', 'restaurant'],
            ['kitchen', 'Cocina', 'kitchen'],
            ['hotel', 'Hotel', 'hotel'],
        ];

        $ids = [];

        foreach ($areas as [$code, $name, $areaType]) {
            $ids[$code] = $this->upsertRow('physical_areas', [
                'branch_id' => $branchId,
                'code' => $code,
            ], [
                'company_id' => $companyId,
                'name' => $name,
                'area_type' => $areaType,
                'status' => 'active',
            ]);
        }

        return $ids;
    }

    private function seedPreparationCenters(int $companyId, int $branchId, int $kitchenAreaId): void
    {
        $centers = [
            ['main_kitchen', 'Cocina principal', 'kitchen'],
            ['bar', 'Barra', 'bar'],
        ];

        foreach ($centers as [$code, $name, $centerType]) {
            $this->upsertRow('preparation_centers', [
                'branch_id' => $branchId,
                'code' => $code,
            ], [
                'company_id' => $companyId,
                'physical_area_id' => $kitchenAreaId,
                'name' => $name,
                'center_type' => $centerType,
                'status' => 'active',
            ]);
        }
    }

    private function seedPosSettings(int $companyId, int $branchId): void
    {
        $this->upsertRow('pos_settings', [
            'scope_type' => 'branch',
            'scope_id' => $branchId,
        ], [
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'terminal_id' => null,
            'default_price_list' => 'base',
            'allow_split_payment' => true,
            'require_pin_for_discounts' => true,
            'require_pin_for_cancellations' => true,
            'status' => 'active',
        ]);
    }

    private function seedFiscalSettings(int $companyId, int $branchId): void
    {
        $this->upsertRow('fiscal_settings', [
            'branch_id' => $branchId,
            'internal_series' => 'A',
        ], [
            'company_id' => $companyId,
            'next_internal_number' => 1,
            'tax_regime' => null,
            'status' => 'active',
        ]);
    }

    private function seedPrinting(int $companyId, int $branchId, int $terminalId): void
    {
        $deviceId = $this->upsertPublicRow('devices', [
            'branch_id' => $branchId,
            'code' => 'print_station_01',
        ], [
            'company_id' => $companyId,
            'terminal_id' => $terminalId,
            'device_type' => 'print_station',
            'name' => 'Estacion de impresion inicial',
            'status' => 'active',
            'last_seen_at' => null,
        ]);

        $this->upsertPublicRow('local_agents', [
            'branch_id' => $branchId,
            'code' => 'local_agent_01',
        ], [
            'company_id' => $companyId,
            'terminal_id' => $terminalId,
            'name' => 'Agente local inicial',
            'agent_version' => null,
            'status' => 'pending_connection',
            'last_heartbeat_at' => null,
        ]);

        $printerIds = [];
        $printers = [
            ['front_desk', 'Impresora recepcion', 'receipt'],
            ['kitchen', 'Impresora cocina', 'kitchen'],
        ];

        foreach ($printers as [$code, $name, $printerType]) {
            $printerIds[$code] = $this->upsertRow('printers', [
                'branch_id' => $branchId,
                'code' => $code,
            ], [
                'company_id' => $companyId,
                'device_id' => $deviceId,
                'name' => $name,
                'printer_type' => $printerType,
                'status' => 'active',
            ]);
        }

        $settings = [
            ['ticket', $printerIds['front_desk'], 1],
            ['precheck', $printerIds['front_desk'], 1],
            ['cash_closure', $printerIds['front_desk'], 1],
            ['room_charge', $printerIds['front_desk'], 1],
            ['kitchen_ticket', $printerIds['kitchen'], 1],
        ];

        foreach ($settings as [$documentType, $printerId, $copies]) {
            $this->upsertRow('print_settings', [
                'branch_id' => $branchId,
                'printer_id' => $printerId,
                'document_type' => $documentType,
            ], [
                'company_id' => $companyId,
                'terminal_id' => $terminalId,
                'copies' => $copies,
                'status' => 'active',
            ]);
        }
    }
}
