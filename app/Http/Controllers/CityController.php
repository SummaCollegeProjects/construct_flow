<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::withCount('projects')->orderBy('name')->get(['name']);
        return view('cities.index', compact('cities'));
    }

    public function create()
    {
        return view('cities.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255','unique:cities,name'],
        ]);

        City::create($data);
        return redirect()->route('cities.index');
    }

    public function show(City $city)
    {
        $city->load('projects');
        return view('cities.show', compact('city'));
    }

    public function edit(City $city)
    {
        return view('cities.edit', compact('city'));
    }

    public function update(Request $request, City $city)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255','unique:cities,name,'.$city->id],
        ]);

        $city->update($data);
        return redirect()->route('cities.show', $city);
    }

    public function destroy(City $city)
    {
        if ($city->projects()->exists()) {
            return redirect()->route('cities.index');
        }

        $city->delete();
        return redirect()->route('cities.index');
    }
}
