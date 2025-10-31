<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    /**
     * Display a listing of devices
     */
    public function index(Request $request)
    {
        $search = $request->input('search', '');

        $devices = Device::search($search)
            ->orderBy('generation')
            ->orderBy('model')
            ->paginate(50);

        return view('devices.index', [
            'devices' => $devices,
            'search' => $search,
        ]);
    }

    /**
     * API endpoint for DataTables
     */
    public function api(Request $request)
    {
        $search = $request->input('search.value', '');
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);

        $query = Device::query();

        // Apply search
        if (!empty($search)) {
            $query->search($search);
        }

        // Get total count
        $totalRecords = Device::count();
        $filteredRecords = $query->count();

        // Apply pagination
        $devices = $query->orderBy('generation')
            ->orderBy('model')
            ->skip($start)
            ->take($length)
            ->get();

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $devices,
        ]);
    }
}

