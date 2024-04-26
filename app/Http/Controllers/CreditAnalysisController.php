<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientAnalysisRequest;
use App\Models\Client;
use Inertia\Inertia;
use Inertia\Response;
use App\Services\Logger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CreditAnalysisController extends Controller
{
    /**
     * Display the credit analysis view.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Documents/CreditAnalysis/Index', [
            'clients' => Client::select('id', 'name')
                            ->when($request->sort, function($q) {
                                $q->orderBy(request('sort'), request('descending') == 'true' || request('descending') == 1
                                    ? 'desc' 
                                    : 'asc');
                            })
                            ->when(!$request->user()->hasRole('super-admin'), function ($q) use ($request) {
                                $q->whereHas('users', function ($query) use ($request) {
                                    $query->whereUserId($request->user()->id);
                                });
                            })
                            ->when(!$request->sort, function($q) {
                                $q->orderBy('id', 'desc');
                            })
                            ->when($request->search, function($q) {
                                $q->where('name', 'like', request('search').'%');
                            })
                            ->paginate($request->per_page && $request->per_page < 51 ? $request->per_page : 20),
            'breadcrumbs' => [
                ['label' => '', 'link' => "profile.index", 'icon' => 'home'],
                ['label' => 'Análise de Crédito', 'link' => '', 'icon' => 'find_in_page']
            ],
        ]);
    }

    /**
     * Display the credit analysis for one client view.
     */
    public function client(ClientAnalysisRequest $request): Response
    {
        $client = Client::find($request->id);
        return Inertia::render('Documents/CreditAnalysis/Client/Index', [
            'breadcrumbs' => [
                ['label' => '', 'link' => "profile.index", 'icon' => 'home'],
                ['label' => 'Análise de Crédito', 'link' => 'documents.credit-analysis.index', 'icon' => 'business'],
                ['label' => $client->name, 'link' => '', 'icon' => 'find_in_page']
            ],
        ]); 
    }
}
