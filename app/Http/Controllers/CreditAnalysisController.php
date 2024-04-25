<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Services\Logger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CreditAnalysisController extends Controller
{
    /**
     * Display the login view.
     */
    public function index(): Response
    {
        return Inertia::render('Documents/CreditAnalysis/Index', [
            'breadcrumbs' => [
                ['label' => '', 'link' => "profile.index", 'icon' => 'home'],
                ['label' => 'Análise de Crédito', 'link' => '', 'icon' => 'find_in_page']
            ],
        ]);
    }
}
