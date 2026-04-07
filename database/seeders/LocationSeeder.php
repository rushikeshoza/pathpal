<?php declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');
        $this->seedCountries();
        $this->seedStates();
        $this->seedCities();
    }

    /**
     * Seeds countires from JSON file.
     *
     * @return void
     */
    private function seedCountries(): void
    {
        $path = database_path('seeders/data/countries.json');
        if (!File::exists($path)) {
            return;
        }

        $countries = json_decode(File::get($path), true);
        $data = [];
        foreach ($countries as $country) {
            $data[] = [
                'id'         => $country['id'],
                'uuid'       => (string) Str::uuid(),
                'name'       => $country['name'],
                'code'       => $country['iso2'],
                'phone_code' => '+' . $country['phonecode'],
                'flag'       => "<span class='imoji-flag'>{$country['emoji']}</span>" ?? '',
                'status'     => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('countries')->upsert($chunk, ['id'], ['name', 'code', 'phone_code', 'flag', 'updated_at']);
        }
    }

    /**
     * Seeds states from JSON file.
     *
     * @return void
     */
    private function seedStates(): void
    {
        $path = database_path('seeders/data/states.json');
        if (!File::exists($path)) {
            return;
        }

        $states = json_decode(File::get($path), true);
        $data = [];
        foreach ($states as $state) {
            $data[] = [
                'id'         => $state['id'],
                'uuid'       => (string) Str::uuid(),
                'name'       => $state['name'],
                'code'       => $state['iso2'] ?? substr($state['name'], 0, 10),
                'country_id' => $state['country_id'],
                'status'     => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($data, 500) as $chunk) {
            DB::table('states')->upsert($chunk, ['id'], ['name', 'code', 'country_id', 'updated_at']);
        }
    }

    /**
     * Seeds cities from JSON file.
     *
     * @return void
     */
    private function seedCities(): void
    {
        $path = database_path('seeders/data/cities.json');
        if (!File::exists($path)) {
            return;
        }

        $cities = json_decode(File::get($path), true);
        if (!$cities) {
            return;
        }

        $chunks = array_chunk($cities, 1000);
        foreach ($chunks as $chunk) {
            $data = [];
            foreach ($chunk as $city) {
                $data[] = [
                    'id'         => $city['id'],
                    'uuid'       => (string) Str::uuid(),
                    'name'       => $city['name'],
                    'code'       => substr((string)$city['id'], 0, 10),
                    'country_id' => $city['country_id'],
                    'state_id'   => $city['state_id'],
                    'latitude'   => $city['latitude'],
                    'longitude'  => $city['longitude'],
                    'status'     => '1',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('cities')->upsert($data, ['id'], ['name', 'code', 'country_id', 'state_id', 'latitude', 'longitude', 'updated_at']);
        }
    }
}
