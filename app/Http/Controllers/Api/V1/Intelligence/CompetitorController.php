<?php

namespace App\Http\Controllers\Api\V1\Intelligence;

use App\Http\Controllers\Controller;
use App\Models\Intelligence\Competitor;
use Illuminate\Http\Request;

class CompetitorController extends Controller
{
    public function index()
    {
        return response()->json(Competitor::all());
    }

    public function store(Request $request)
    {
        $competitor = Competitor::create($request->all());
        return response()->json($competitor, 201);
    }

    public function show($id)
    {
        return response()->json(Competitor::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $competitor = Competitor::findOrFail($id);
        $competitor->update($request->all());
        return response()->json($competitor);
    }

    public function destroy($id)
    {
        Competitor::destroy($id);
        return response()->json(null, 204);
    }
}
