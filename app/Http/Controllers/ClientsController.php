<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Models\Country;
use App\Services\Logger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class ClientsController extends Controller
{
    /**
     * Display the clients view.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Clients/Index', [
            'canWrite' => $request->user()->can('write client'),
            'countries' => Cache::remember('countries', 43200, function () {
                return Country::select('name', 'id')->get();
            }),
            'breadcrumbs' => [
                ['label' => '', 'link' => "profile.index", 'icon' => 'home'],
                ['label' => 'Clientes', 'link' => 'clients.index', 'icon' => 'business']
            ],
            'clients' => Client::select(
                            'id',
                            'name',
                            'cnpj',
                            'contact',
                            'city_id',
                            'email',
                            'telephone',
                            'cellphone'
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
     * Create a new client
     */
    public function store(ClientRequest $request): RedirectResponse
    {
        $data = Client::create($request->all());
        
        Logger::info(
            "Registro cadastrado com sucesso.",
            ['request' => $request->all(), 'data' => $data, 'status' => 201]
        );
        
        return redirect()->route('clients.index')->with("message", "Registro cadastrado com sucesso.");
    }

     /**
     * Update client by ID
     */
    public function update(ClientRequest $request, int $id): JsonResponse
    {
        $data = Client::findOrFail($id);
        $data->update($request->all());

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
     * Delete client by ID
     */
    public function destroy(int $id): JsonResponse
    {
        Client::destroy($id);

        Logger::info(
            "Registro {$id} deletado com sucesso.",
            ['id' => $id, 'status' => 200]
        );

        return response()->json([
            "message" => "Registro {$id} deletado sucesso."
        ]);
    }
}
