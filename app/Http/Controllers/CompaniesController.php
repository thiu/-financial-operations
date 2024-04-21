<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyRequest;
use App\Models\Company;
use App\Models\Country;
use App\Services\Logger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class CompaniesController extends Controller
{
    /**
     * Display the companies view.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Companies/Index', [
            'canWrite' => $request->user()->can('write company'),
            'countries' => Cache::remember('countries', 43200, function () {
                return Country::select('name', 'id')->get();
            }),
            'companies' => Company::select(
                            'id',
                            'name',
                            'cnpj',
                            'fantasy_name',
                            'address',
                            'city_id'
                        )
                        ->with(
                            'city:id,name,state_id',
                            'city.state:id,abbreviation,country_id',
                            'city.state.country:id,name'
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
                            $q->where('name', 'like', request('search').'%');
                        })
                        ->paginate($request->per_page && $request->per_page < 51 ? $request->per_page : 20)
        ]);
    }

    /**
     * Create a new company
     */
    public function store(CompanyRequest $request): RedirectResponse
    {
        $data = Company::create($request->all());
        Cache::forget('companies');
        
        Logger::info(
            "Registro cadastrado com sucesso.",
            ['request' => $request->all(), 'data' => $data, 'status' => 201]
        );
        
        return redirect()->route('companies.index')->with("message", "Registro cadastrado com sucesso.");
    }

    /**
     * Update company by ID
     */
    public function update(CompanyRequest $request, int $id): JsonResponse
    {
        $data = Company::findOrFail($id);
        $data->update($request->all());
        Cache::forget('companies');

        Logger::info(
            "Registro {$id} atualizado com sucesso.",
            ['request' => $request->all(), 'data' => $data, 'status' => 201]
        );

        return response()->json([
            "message" => "Registro {$id} atualizado com sucesso.",
            "data" => $data->load('city','city.state', 'city.state.country')
        ]);
    }

     /**
     * Delete company by ID
     */
    public function destroy($id): JsonResponse
    {
        Company::find($id)->delete();
        Cache::forget('companies');

        Logger::info(
            "Registro {$id} deletado com sucesso.",
            ['id' => $id, 'status' => 200]
        );

        return response()->json([
            "message" => "Registro {$id} deletado sucesso."
        ]);
    }
}
