<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use App\Services\Logger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class DepartmentsController extends Controller
{
    /**
     * Display the departments view.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Departments/Index', [
            'canWrite' => $request->user()->can('write department'),
            'departments' => Department::select(
                            'id',
                            'cost_center',
                            'description'
                        )
                        ->when($request->sort, function($q) {
                            $q->orderBy(request('sort'), request('descending') == 'true' || request('descending') == 1
                                ? 'desc' 
                                : 'asc');
                        })
                        ->when(!$request->sort, function($q) {
                            $q->orderBy('id', 'desc');
                        })
                        ->when($request->search, function($q) {
                            $q->where('description', 'like', request('search').'%');
                        })
                        ->paginate($request->per_page && $request->per_page < 51 ? $request->per_page : 20)
        ]);
    }

    /**
     * Create a new department
     */
    public function store(DepartmentRequest $request): RedirectResponse
    {
        $data = Department::create($request->all());
        Cache::forget('departments');

        Logger::info(
            "Registro cadastrado com sucesso.",
            ['request' => $request->all(), 'data' => $data, 'status' => 201]
        );
        
        return redirect()->route('departments.index')->with("message", "Registro cadastrado com sucesso.");
    }

    /**
     * Update department by ID
     */
    public function update(DepartmentRequest $request, int $id): JsonResponse
    {
        $data = Department::findOrFail($id);
        $data->update($request->all());
        Cache::forget('departments');

        Logger::info(
            "Registro {$id} atualizado com sucesso.",
            ['request' => $request->all(), 'data' => $data, 'status' => 201]
        );

        return response()->json([
            "message" => "Registro {$id} atualizado com sucesso.",
            "data" => $data
        ]);
    }

     /**
     * Delete department by ID
     */
    public function destroy($id): JsonResponse
    {
        Department::find($id)->delete();
        Cache::forget('departments');

        Logger::info(
            "Registro {$id} deletado com sucesso.",
            ['id' => $id, 'status' => 200]
        );

        return response()->json([
            "message" => "Registro {$id} deletado sucesso."
        ]);
    }
}
