<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\District;
use App\Models\SubDistrict;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function provinces()
    {
        $provinces = Province::orderBy('name_th')->get();
        return response()->json($provinces);
    }

    public function districts($province)
    {
        $districts = District::where('province_id', $province)
            ->orderBy('name_th')
            ->get();
        return response()->json($districts);
    }

    public function subDistricts($district)
    {
        $subDistricts = SubDistrict::where('district_id', $district)
            ->orderBy('name_th')
            ->get();
        return response()->json($subDistricts);
    }
}
