<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Installment;
use Illuminate\Http\Request;

class InstallmentApiController extends Controller
{
    public function index()
    {
        return Installment::latest()->paginate(20);
    }

    public function store(Request $request)
    {
        $model = Installment::create($request->all());
        return response()->json($model, 201);
    }

    public function show(Installment $installment)
    {
        return $installment;
    }

    public function update(Request $request, Installment $installment)
    {
        $installment->update($request->all());
        return $installment;
    }

    public function destroy(Installment $installment)
    {
        $installment->delete();
        return response()->json([], 204);
    }
}
