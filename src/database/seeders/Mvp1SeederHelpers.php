<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait Mvp1SeederHelpers
{
    protected function upsertRow(string $table, array $keys, array $values, string $timestamps = 'both'): int
    {
        $existing = DB::table($table)->where($keys)->first();
        $now = now();

        if ($existing) {
            $update = $values;

            if ($timestamps === 'both') {
                $update['updated_at'] = $now;
            }

            DB::table($table)->where('id', $existing->id)->update($update);

            return (int) $existing->id;
        }

        $insert = array_merge($keys, $values);

        if ($timestamps === 'both') {
            $insert['created_at'] = $now;
            $insert['updated_at'] = $now;
        } elseif ($timestamps === 'created') {
            $insert['created_at'] = $now;
        }

        DB::table($table)->insert($insert);

        return (int) DB::table($table)->where($keys)->value('id');
    }

    protected function upsertPublicRow(string $table, array $keys, array $values): int
    {
        $existing = DB::table($table)->where($keys)->first();
        $now = now();

        if ($existing) {
            DB::table($table)->where('id', $existing->id)->update(array_merge($values, [
                'updated_at' => $now,
            ]));

            return (int) $existing->id;
        }

        DB::table($table)->insert(array_merge($keys, [
            'public_id' => (string) Str::uuid(),
        ], $values, [
            'created_at' => $now,
            'updated_at' => $now,
        ]));

        return (int) DB::table($table)->where($keys)->value('id');
    }

    protected function upsertPivot(string $table, array $keys, array $values = []): void
    {
        if (DB::table($table)->where($keys)->exists()) {
            return;
        }

        DB::table($table)->insert(array_merge($keys, $values));
    }
}
