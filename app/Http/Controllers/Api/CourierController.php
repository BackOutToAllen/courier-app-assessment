<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourierRequest;
use App\Models\Courier;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    public function index(Request $request)
    {
        $query = Courier::query();

        if ($request->has('search') && !empty($request->search)) {
            $searchTerms = explode(' ', $request->search);
            $query->where(function ($q) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $q->where('name', 'like', '%' . $term . '%');
                }
            });
        }

        if ($request->has('level') && !empty($request->level)) {
            $levels = explode(',', $request->level);
            $query->whereIn('level', $levels);
        }

        // Fitur Sorting (Default: name | Override: tanggal daftar)
        if ($request->query('sort') === 'registered_date') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $couriers = $query->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $couriers
        ]);
    }

    public function store(CourierRequest $request)
    {
        $courier = Courier::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Courier created successfully',
            'data' => $courier
        ], 201);
    }

    public function show(Courier $courier)
    {
        return response()->json([
            'success' => true,
            'data' => $courier
        ]);
    }

    public function update(CourierRequest $request, Courier $courier)
    {
        $courier->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Courier updated successfully',
            'data' => $courier
        ]);
    }

    public function destroy(Courier $courier)
    {
        $courier->delete();

        return response()->json([
            'success' => true,
            'message' => 'Courier deleted successfully'
        ]);
    }
}