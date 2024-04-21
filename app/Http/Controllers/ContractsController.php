<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContractsController extends Controller
{
    /**
     * Display the login view.
     */
    public function clientsIndex(Request $request): Response
    {
        return Inertia::render('Contracts/Clients/Index', [
            'canWrite' => $request->user()->can('write client contracts'),
            'contracts' => Contract::select(
                                    'id',
                                    'user_id',
                                    'client_id',
                                    'company_id',
                                    'department_id',
                                    'number',
                                    'scope',  
                                    'start_at',
                                    'expire_at',
                                    'signed_at',
                                    'contact',
                                    'telephone',
                                    'email',
                                    'observation',
                                    'file',
                                    'type'
                                )
                                ->with(
                                    'user:id,name',
                                    'client:id,name',
                                    'company:id,name',
                                    'department:id,description',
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
                                    $q->where('number', 'like', request('search').'%');
                                })
                                ->paginate($request->per_page && $request->per_page < 51 ? $request->per_page : 20)
                            ]);
    }
}