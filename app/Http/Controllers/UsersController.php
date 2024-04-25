<?php

namespace App\Http\Controllers;


use App\Http\Requests\UserPasswordRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\Logger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UsersController extends Controller
{
    /**
     * Display the users view.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Users/Index', [
            'canWrite' => $request->user()->can('write user'),
            'roles' => Cache::remember('roles', 43200, function () {
                return Role::where('name', '!=', 'system-access')->pluck('name');
            }),
            'breadcrumbs' => [
                ['label' => '', 'link' => "profile.index", 'icon' => 'home'],
                ['label' => 'Usuários', 'link' => '', 'icon' => 'manage_accounts']
            ],
            'users' => User::select(
                'id',
                'name',
                'email',
                'cellphone'
            )
            ->whereNull('client_id')
            ->with(['roles' => fn ($q) => $q->select('name')->where('name', '!=', 'system-access')])
            ->when($request->sort, function ($q) {
                $q->orderBy(request('sort'), request('descending') == 'true' || request('descending') == 1
                    ? 'desc' 
                    : 'asc');
            })
            ->when(!$request->sort, fn ($q) => $q->orderBy('id', 'desc'))
            ->when($request->search, fn ($q) => $q->where('name', 'like', request('search').'%'))
            ->paginate($request->per_page && $request->per_page < 51 ? $request->per_page : 20)
        ]);
    }

    /**
     * Create a new user
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $data = User::create($request->all());

        $request->admin
            ? $data->syncRoles(['super-admin'])
            : $data->syncRoles([$request->show_roles, $request->manage_roles]);
        $data->assignRole('system-access');
        
        Logger::info(
            "Registro cadastrado com sucesso.",
            [
                'request' => $request->all(),
                'data' => $data->load(['roles' => fn ($q) => $q->where('name', '!=', 'system-access')]),
                'status' => 201
            ]
        );
        
        return redirect()->route('users.index')->with("message", "Registro cadastrado com sucesso.");
    }

    /**
     * Update user by ID
     */
    public function update(UserRequest $request, int $id): JsonResponse
    {
        $data = User::findOrFail($id);
        $data->update($request->all());
        
        $request->admin
            ? $data->syncRoles(['super-admin'])
            : $data->syncRoles([$request->show_roles, $request->manage_roles]);
        $data->assignRole('system-access');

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
     * Update user password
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

    /**
     * Delete user by ID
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
}
