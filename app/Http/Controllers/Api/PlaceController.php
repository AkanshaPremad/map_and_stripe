<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Place;
class PlaceController extends Controller
{
    public function store(Request $request)
    {
        Place::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'lat' => $request->lat,
            'lng' => $request->lng,
        ]);

        return response()->json(['success' => true]);
    }
}
