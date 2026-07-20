<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Mvp1HospitalitySeeder extends Seeder
{
    use Mvp1SeederHelpers;

    public function run(): void
    {
        $companyId = (int) DB::table('companies')->where('legal_name', 'Atlas Core Empresa Inicial')->value('id');
        $branchId = (int) DB::table('branches')->where('company_id', $companyId)->where('code', 'main')->value('id');

        $this->seedHotelStatuses($companyId, $branchId);
        $roomTypeIds = $this->seedRoomTypes($companyId);
        $this->seedRoomRates($companyId, $branchId, $roomTypeIds);
    }

    private function seedHotelStatuses(int $companyId, int $branchId): void
    {
        $statuses = [
            ['paid_normal', 'Pagado normal', 'green', 'Pagado precio normal'],
            ['paid_discount', 'Pagado descuento', 'light_green', 'Pagado precio descuento'],
            ['active_stay', 'Hospedaje activo', 'white', 'Hospedaje activo hasta termino de estancia'],
            ['pending_payment', 'Pendiente de pago', 'yellow', 'Pendiente de pago, anticipo o reserva'],
            ['no_show_deposit_kept', 'No show con anticipo', 'purple', 'Anticipo conservado por no show'],
            ['early_departure_charged', 'Salida anticipada cobrada', 'light_red', 'Salida anticipada con cobro'],
            ['courtesy', 'Cortesia', 'turquoise', 'Cortesia con autorizacion'],
        ];

        foreach ($statuses as $index => [$code, $name, $colorKey, $meaning]) {
            $this->upsertRow('hotel_statuses', [
                'branch_id' => $branchId,
                'code' => $code,
            ], [
                'company_id' => $companyId,
                'name' => $name,
                'color_key' => $colorKey,
                'meaning' => $meaning,
                'sort_order' => $index + 1,
                'status' => 'active',
            ]);
        }
    }

    private function seedRoomTypes(int $companyId): array
    {
        $types = [
            ['standard', 'Estandar', 3, 2, 2, 'active'],
            ['queen', 'Queen', 1, 2, 2, 'active'],
            ['double', 'Doble', 5, 2, 3, 'active'],
            ['diamond', 'Diamante', 1, 3, 5, 'active'],
            ['king_room', 'Habitacion King', 1, 2, 2, 'active'],
            ['suite_room', 'Habitacion Suite', 1, 4, 6, 'active'],
            ['onix', 'Onix', 1, 1, 1, 'pending_configuration'],
        ];

        $ids = [];

        foreach ($types as [$code, $name, $initialQuantity, $baseCapacity, $maxCapacity, $status]) {
            $ids[$code] = $this->upsertRow('room_types', [
                'company_id' => $companyId,
                'code' => $code,
            ], [
                'name' => $name,
                'initial_quantity' => $initialQuantity,
                'base_capacity' => $baseCapacity,
                'max_capacity' => $maxCapacity,
                'status' => $status,
            ]);
        }

        return $ids;
    }

    private function seedRoomRates(int $companyId, int $branchId, array $roomTypeIds): void
    {
        $rates = [
            ['standard', 'Tarifa base Estandar', '885.00', 2, 2, '0.00', 0, 'active'],
            ['queen', 'Tarifa base Queen', '990.00', 2, 2, '0.00', 0, 'active'],
            ['double', 'Tarifa base Doble', '1100.00', 2, 3, '300.00', 1, 'active'],
            ['diamond', 'Tarifa base Diamante', '1600.00', 3, 5, '300.00', 2, 'active'],
            ['king_room', 'Tarifa base Habitacion King', '1600.00', 2, 2, '300.00', 0, 'active'],
            ['suite_room', 'Tarifa base Habitacion Suite', '2100.00', 4, 6, '300.00', 2, 'active'],
            ['onix', 'Tarifa base Onix pendiente', '0.00', 1, 1, '0.00', 0, 'pending_configuration'],
        ];

        foreach ($rates as [$roomTypeCode, $rateName, $baseAmount, $includedOccupancy, $maxOccupancy, $extraPersonAmount, $maxExtraPersons, $status]) {
            $this->upsertRow('room_rates', [
                'branch_id' => $branchId,
                'room_type_id' => $roomTypeIds[$roomTypeCode],
                'rate_name' => $rateName,
            ], [
                'company_id' => $companyId,
                'base_amount' => $baseAmount,
                'included_occupancy' => $includedOccupancy,
                'max_occupancy' => $maxOccupancy,
                'extra_person_amount' => $extraPersonAmount,
                'max_extra_persons' => $maxExtraPersons,
                'iva_rate' => '16.00',
                'lodging_tax_rate' => '2.00',
                'check_in_time' => '14:00:00',
                'check_out_time' => '12:00:00',
                'status' => $status,
            ]);
        }
    }
}
