<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Customer;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::with('customer')->latest()->get();
        
        $provinces = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/provinces.json')->json()['data'] ?? [];
        $provMap = collect($provinces)->pluck('name', 'code')->toArray();

        foreach ($addresses as $address) {
            $address->province_name = $provMap[$address->province_id] ?? $address->province_id;
            
            if ($address->province_id) {
                $kotaRes = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/regencies/'.$address->province_id.'.json')->json()['data'] ?? [];
                $address->city_name = collect($kotaRes)->firstWhere('code', $address->city_id)['name'] ?? $address->city_id;
            }

            if ($address->city_id) {
                $kecRes = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/districts/'.$address->city_id.'.json')->json()['data'] ?? [];
                $address->district_name = collect($kecRes)->firstWhere('code', $address->district_id)['name'] ?? $address->district_id;
            }

            if ($address->district_id) {
                $desaRes = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/villages/'.$address->district_id.'.json')->json()['data'] ?? [];
                $address->village_name = collect($desaRes)->firstWhere('code', $address->village_id)['name'] ?? $address->village_id;
            }
        }

        return view('addresses.index', compact('addresses'));
    }

    public function create()
    {
        $customers = Customer::all();
        $response = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/provinces.json');
        $provinces = $response->successful() ? ($response->json()['data'] ?? []) : [];

        return view('addresses.create', compact('customers', 'provinces'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'province_id' => 'required|string',
            'city_id' => 'required|string',
            'district_id' => 'required|string',
            'village_id' => 'required|string',
            'detail' => 'required|string',
        ]);
        Address::create($request->all());
        return redirect()->route('addresses.index')->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $address = Address::findOrFail($id);
        $customers = Customer::all();
        
        $responseProv = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/provinces.json');
        $provinces = $responseProv->successful() ? ($responseProv->json()['data'] ?? []) : [];

        $cities = [];
        if ($address->province_id) {
            $responseCity = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/regencies/'.$address->province_id.'.json');
            $cities = $responseCity->successful() ? ($responseCity->json()['data'] ?? []) : [];
        }

        $districts = [];
        if ($address->city_id) {
            $responseDist = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/districts/'.$address->city_id.'.json');
            $districts = $responseDist->successful() ? ($responseDist->json()['data'] ?? []) : [];
        }

        $villages = [];
        if ($address->district_id) {
            $responseVill = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/villages/'.$address->district_id.'.json');
            $villages = $responseVill->successful() ? ($responseVill->json()['data'] ?? []) : [];
        }

        return view('addresses.edit', compact('address', 'customers', 'provinces', 'cities', 'districts', 'villages'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'province_id' => 'required|string',
            'city_id' => 'required|string',
            'district_id' => 'required|string',
            'village_id' => 'required|string',
            'detail' => 'required|string',
        ]);
        Address::findOrFail($id)->update($request->all());
        return redirect()->route('addresses.index')->with('success', 'Alamat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Address::findOrFail($id)->delete();
        return redirect()->route('addresses.index')->with('success', 'Alamat berhasil dihapus.');
    }

    public function getCities(Request $request)
    {
        $response = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/regencies/'.$request->province_id.'.json');
        return response()->json($response->successful() ? ($response->json()['data'] ?? []) : []);
    }

    public function getDistricts(Request $request)
    {
        $response = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/districts/'.$request->city_id.'.json');
        return response()->json($response->successful() ? ($response->json()['data'] ?? []) : []);
    }

    public function getVillages(Request $request)
    {
        $response = \Illuminate\Support\Facades\Http::withoutVerifying()->get('https://wilayah.id/api/villages/'.$request->district_id.'.json');
        return response()->json($response->successful() ? ($response->json()['data'] ?? []) : []);
    }
}