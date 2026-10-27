<?php
namespace Database\Seeders;
use App\Models\District;
use App\Models\State;
use Illuminate\Database\Seeder;

class StateDistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Gujarat' => [
                'Ahmedabad',
                'Surat',
                'Vadodara',
                'Rajkot',
                'Gandhinagar',
            ],
            'Maharashtra' => [
                'Mumbai City',
                'Pune',
                'Nagpur',
                'Nashik',
            ],
            'Rajasthan' => [
                'Jaipur',
                'Jodhpur',
                'Udaipur',
            ],
        ];

        foreach ($data as $stateName => $districtNames) {
            $state = State::firstOrCreate([
                'state_name' => $stateName,
            ]);

            foreach ($districtNames as $districtName) {
                District::firstOrCreate([
                    'state_id' => $state->state_id,
                    'district_name' => $districtName,
                ]);
            }
        }
    }
}
