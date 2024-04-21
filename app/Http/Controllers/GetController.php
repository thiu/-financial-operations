<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class GetController extends Controller
{
    /**
     * Get states by country id
     */
    public function states(Request $request): Collection
    {
        return State::whereCountryId($request->id)->get();
    }

    /**
     * Get cities by state id
     */
    public function cities(Request $request): Collection
    {
        return City::whereStateId($request->id)->get();
    }
}
