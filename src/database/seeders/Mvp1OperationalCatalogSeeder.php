<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Mvp1OperationalCatalogSeeder extends Seeder
{
    use Mvp1SeederHelpers;

    public function run(): void
    {
        $companyId = (int) DB::table('companies')->where('legal_name', 'Atlas Core Empresa Inicial')->value('id');
        $adminId = (int) DB::table('users')
            ->where('company_id', $companyId)
            ->where('username', trim((string) env('MVP1_ADMIN_USERNAME', 'julian')) ?: 'julian')
            ->value('id');

        $this->seedPaymentMethods($companyId);
        $this->seedStatusSettings($companyId, $adminId);
    }

    private function seedPaymentMethods(int $companyId): void
    {
        $methods = [
            ['cash', 'Efectivo', 'cash', false, true],
            ['card', 'Tarjeta', 'card', true, true],
            ['mixed', 'Mixto', 'mixed', false, true],
        ];

        foreach ($methods as [$code, $name, $type, $requiresReference, $requiresCashSession]) {
            $this->upsertRow('payment_methods', [
                'company_id' => $companyId,
                'code' => $code,
            ], [
                'name' => $name,
                'method_type' => $type,
                'requires_reference' => $requiresReference,
                'requires_cash_session' => $requiresCashSession,
                'status' => 'active',
            ]);
        }
    }

    private function seedStatusSettings(int $companyId, int $adminId): void
    {
        $statusGroups = [
            'statuses.orders' => 'draft|open|sent_to_kitchen|partially_paid|paid|closed|cancelled',
            'statuses.order_items' => 'draft|sent|preparing|ready|served|partially_paid|paid|cancelled',
            'statuses.payments' => 'pending|approved|rejected|voided|refunded',
            'statuses.cash_sessions' => 'open|closing|closed|cancelled',
            'statuses.cash_movements' => 'active|voided|reversed',
            'statuses.cash_closures' => 'draft|closed|review_pending|approved|cancelled',
            'statuses.kds' => 'queued|preparing|ready|cancelled',
            'statuses.hotel.rooms' => 'available|reserved|occupied|dirty|cleaning|maintenance|blocked',
            'statuses.hotel.reservations' => 'draft|confirmed|deposit_pending|deposit_paid|checked_in|cancelled|no_show|completed',
            'statuses.hotel.stays' => 'pending_check_in|active|checkout_pending|checked_out|cancelled',
            'statuses.room_charges' => 'pending|posted|settled|voided',
            'statuses.print_jobs' => 'queued|claimed|printing|printed|failed|retrying|cancelled',
            'statuses.print_job_attempts' => 'pending|processing|printed|failed|cancelled',
            'statuses.internal_invoices' => 'draft|prepared|issued_internal|cancelled',
            'statuses.hotel_daily_reports' => 'draft|prepared|closed|cancelled',
            'statuses.authorization_logs' => 'approved|denied|expired',
        ];

        foreach ($statusGroups as $key => $value) {
            $this->upsertRow('settings', [
                'scope_type' => 'company',
                'scope_id' => $companyId,
                'key' => $key,
            ], [
                'company_id' => $companyId,
                'branch_id' => null,
                'value' => $value,
                'value_type' => 'pipe_list',
                'status' => 'active',
                'created_by' => $adminId ?: null,
                'updated_by' => $adminId ?: null,
            ]);
        }
    }
}
