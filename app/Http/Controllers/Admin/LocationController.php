<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function edit()
    {
        $location = Location::first();
        return view('admin.location.edit', compact('location'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'google_maps_embed' => 'required',
        ]);

        $location = Location::first();

        if (!$location) {
            $location = Location::create([
                'google_maps_embed' => $request->google_maps_embed,
            ]);
        } else {
            $location->update([
                'google_maps_embed' => $request->google_maps_embed,
            ]);
        }

        return redirect()->back()->with('success', 'Lokasi berhasil disimpan');
    }
}
