<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachUserClientRequest;
use App\Http\Requests\UserPasswordRequest;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Client;
use App\Services\Logger;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class ClientAccessesControllers extends Controller
{
    /**
     * Display the clients accesses view.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Clients/Accesses/Index', [
            'canWrite' => $request->user()->can('write client'),
            'client' => Client::find($request->id),
            'breadcrumbs' => [
                ['label' => '', 'link' => "profile.index", 'icon' => 'home'],
                ['label' => 'Clientes', 'link' => 'clients.index', 'icon' => 'business'],
                ['label' => 'Acessos', 'link' => '', 'icon' => 'manage_accounts']
            ],
            'users' => User::select(
                            'id',
                            'name',
                            'email',
                            'cellphone'
                        )
                        ->whereHas('clients', function($q) use ($request) {
                            $q->whereId($request->id);
                        })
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
     * Create a new user for client
     */
    public function store(UserRequest $request, int $id): RedirectResponse
    {
        $data = User::create($request->all());
        $data->assignRole([
            'show-credit-analysis', 'system-access'
        ]);
        $data->clients()->syncWithoutDetaching($id);
        
        Logger::info(
            "Registro cadastrado com sucesso.",
            [
                'request' => $request->all(),
                'data' => $data->load(['roles' => fn ($q) => $q->where('name', '!=', 'system-access')]),
                'status' => 201
            ]
        );
        
        return redirect()->route('clients.accesses.index', $request->id)->with("message", "Registro cadastrado com sucesso.");
    }

    /**
     * Update client user by ID
     */
    public function update(UserRequest $request, int $id): JsonResponse
    {
        $data = User::findOrFail($id);
        $data->update($request->all());

        Logger::info(
            "Registro {$id} atualizado com sucesso.",
            [
                'request' => $request->all(),
                'data' => $data->load(['roles' => fn ($q) => $q->where('name', '!=', 'system-access')]),
                'status' => 201
            ]
        );

        return response()->json([
            "message" => "Registro {$id} atualizado com sucesso.",
            "data" => $data
        ]);
    }

    /**
     * Delete client user by ID
     */
    public function destroy(int $id): JsonResponse
    {
        $user = User::find($id);
        $user->syncRoles([]);
        $user->delete();

        Logger::info(
            "Registro {$id} deletado com sucesso.",
            ['id' => $id, 'status' => 200]
        );

        return response()->json([
            "message" => "Registro {$id} deletado sucesso."
        ]);
    }
    
     /**
     * Attach existing user for client
     */
    public function attach(AttachUserClientRequest $request, int $id): RedirectResponse
    {
        $data = User::find($request->user_id);
        $data->clients()->syncWithoutDetaching($id);
        $data->assignRole([
            'show-credit-analysis'
        ]);
        Logger::info(
            "Usuário anexado com sucesso.",
            [
                'request' => $request->all(),
                'data' => $data,
                'status' => 201
            ]
        );
        return redirect()->route('clients.accesses.index', $request->id)->with("message", "Usuário anexado com sucesso.");
    }

     /**
     * Detach existing user for client
     */
    public function detach(AttachUserClientRequest $request, int $id): RedirectResponse
    {
        $data = User::find($request->user_id);
        $data->clients()->detach($id);
        Logger::info(
            "Usuário desvinculado com sucesso.",
            [
                'request' => $request->all(),
                'data' => $data,
                'status' => 201
            ]
        );
        return redirect()->route('clients.accesses.index', $request->id)->with("message", "Usuário desvinculado com sucesso.");
    }

    /**
     * Update user password for the client
     */
    public function password(UserPasswordRequest $request, int $id): JsonResponse
    {
        $data = User::find($id);
        $data->update($request->all());

        Logger::info(
            "Senha redefinada com sucesso para {$id}.",
            [
                'request' => $request->all(),
                'data' => $data->load(['roles' => fn ($q) => $q->where('name', '!=', 'system-access')]),
                'status' => 201
            ]
        );

        return response()->json([
            "message" =>  "Senha redefinada com sucesso para {$id}.",
            "data" => $data
        ]);
    }
    
}
