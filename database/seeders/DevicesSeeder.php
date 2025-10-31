<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Device;

class DevicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Load parsed devices from JSON file
        $jsonFile = storage_path('app/parsed_devices.json');

        if (!file_exists($jsonFile)) {
            $this->command->error("Parsed devices JSON file not found at: {$jsonFile}");
            $this->command->error("Please run: php scripts/parse_apple_wiki.php first");
            return;
        }

        $devices = json_decode(file_get_contents($jsonFile), true);

        if (empty($devices)) {
            $this->command->error("No devices found in JSON file");
            return;
        }

        $this->command->info("Importing " . count($devices) . " devices...");

        $imported = 0;
        $skipped = 0;

        foreach ($devices as $device) {
            try {
                // Use updateOrCreate to avoid duplicates
                Device::updateOrCreate(
                    [
                        'model' => $device['model'],
                        'identifier' => $device['identifier'],
                        'finish' => $device['finish'],
                        'capacity' => $device['capacity'],
                    ],
                    $device
                );
                $imported++;
            } catch (\Exception $e) {
                $this->command->warn("Skipped device: " . ($device['model'] ?? 'unknown') . " - " . $e->getMessage());
                $skipped++;
            }
        }

        $this->command->info("Import complete!");
        $this->command->info("Imported: {$imported}");
        $this->command->info("Skipped: {$skipped}");
    }
}

