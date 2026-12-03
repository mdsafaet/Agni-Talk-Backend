<?php

namespace Database\Seeders;

use App\Models\CallingRate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class CallingRateSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/international-rates.json');

        if (! is_file($path)) {
            throw new RuntimeException(
                "Rates JSON file not found: {$path}"
            );
        }

        $rows = json_decode(
            file_get_contents($path),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        // Validate every record before writing anything.
        Validator::make(
            ['rates' => $rows],
            [
                'rates' => ['required', 'array', 'min:1'],

                'rates.*.country' => [
                    'required',
                    'string',
                    'max:100',
                ],

                'rates.*.prefix' => [
                    'required',
                    'string',
                    'max:10',
                    'regex:/^\+[1-9][0-9]{0,8}$/',
                ],

                'rates.*.rate_per_minute' => [
                    'required',
                    'numeric',
                    'min:0',
                    'max:999999.9999',
                    'decimal:0,4',
                ],

                'rates.*.pulse' => [
                    'required',
                    'string',
                    'max:20',
                    'regex:/^[1-9][0-9]{0,5}\/[1-9][0-9]{0,5}$/',
                ],
            ]
        )->validate();

        $seen = [];

        foreach ($rows as $row) {
            $key = mb_strtolower($row['country'])
                . '|'
                . $row['prefix'];

            if (isset($seen[$key])) {
                throw new RuntimeException(
                    "Duplicate country and prefix in JSON: {$key}"
                );
            }

            $seen[$key] = true;
        }

        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                CallingRate::updateOrCreate(
                    [
                        'country' => $row['country'],
                        'prefix' => $row['prefix'],
                    ],
                    [
                        'rate_per_minute' => $row['rate_per_minute'],
                        'pulse' => $row['pulse'],
                    ]
                );
            }
        });

        $this->command?->info(
            count($rows) . ' calling rates seeded successfully.'
        );
    }
}