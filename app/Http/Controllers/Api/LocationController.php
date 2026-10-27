<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\State;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    // GET: All states
    public function states()
    {
        return response()->json(
            State::orderBy('state_name')
                ->get(['state_id', 'state_name'])
        );
    }

    // POST: Insert multiple states
    public function storeStates(Request $request)
    {
        $validated = $request->validate([
            'states' => 'required|array|min:1',
            'states.*.state_name' => 'required|string|max:100',
        ]);

        $insertedStates = [];

        foreach ($validated['states'] as $item) {
            $insertedStates[] = State::firstOrCreate([
                'state_name' => $item['state_name'],
            ]);
        }

        return response()->json([
            'message' => 'States inserted successfully.',
            'data' => $insertedStates,
        ], 201);
    }

    // GET: Districts by state ID
    public function districts(int $stateId)
    {
        $state = State::find($stateId);

        if (!$state) {
            return response()->json([
                'message' => 'State not found.',
            ], 404);
        }

        return response()->json(
            District::where('state_id', $stateId)
                ->orderBy('district_name')
                ->get([
                    'district_id',
                    'district_name',
                    'state_id',
                ])
        );
    }

    // POST: Insert multiple districts
    public function storeDistricts(Request $request)
    {
        $validated = $request->validate([
            'districts' => 'required|array|min:1',
            'districts.*.district_name' => 'required|string|max:100',
            'districts.*.state_id' => 'required|integer|exists:states,state_id',
        ]);

        $insertedDistricts = [];

        foreach ($validated['districts'] as $item) {
            $insertedDistricts[] = District::firstOrCreate([
                'district_name' => $item['district_name'],
                'state_id' => $item['state_id'],
            ]);
        }

        return response()->json([
            'message' => 'Districts inserted successfully.',
            'data' => $insertedDistricts,
        ], 201);
    }
}
