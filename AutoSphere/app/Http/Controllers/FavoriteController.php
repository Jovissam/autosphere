<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\RedirectResponse;

class FavoriteController extends Controller
{
    public function store(Car $car): RedirectResponse
    {
        auth()->user()->favoriteCars()->syncWithoutDetaching([$car->id]);

        return back()->with('success', 'Car saved to your favorites.');
    }

    public function destroy(Car $car): RedirectResponse
    {
        auth()->user()->favoriteCars()->detach($car->id);

        return back()->with('success', 'Car removed from your favorites.');
    }
}
