<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientAnalysisRequest;
use App\Http\Requests\CreditAnalysisIndexRequest;
use App\Models\Client;
use App\Models\CreditAnalysisDocument;
use Inertia\Inertia;
use Inertia\Response;
use App\Services\Logger;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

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
    public function client(CreditAnalysisIndexRequest $request): Response
    {
        $client = Client::with('credit_analysis_documents')->find($request->id);

        return Inertia::render('Documents/CreditAnalysis/Client/Index', [
            'canWrite' => $request->user()->can('write credit analysis'),
            'client' => $client,
            'breadcrumbs' => [
                ['label' => '', 'link' => "profile.index", 'icon' => 'home'],
                ['label' => 'Análise de Crédito', 'link' => 'documents.credit-analysis.index', 'icon' => 'business'],
                ['label' => $client->name, 'link' => '', 'icon' => 'find_in_page']
            ],
        ]); 
    }

    /**
     * Upload file.
     */
    public function upload(ClientAnalysisRequest $request): RedirectResponse
    {        
        foreach($request->file('files') as $key => $file) {
            $file_name = time() . $key . '.' .$file->extension();
            $file_path = "{$request->client_id}/documents/credit-analysis/{$request->category}/{$file_name}";
            
            Storage::disk('s3')->put($file_path, file_get_contents($file));
            
            CreditAnalysisDocument::create([
                'client_id' => $request->client_id,
                'file' => $file_name,
                'category' => $request->category
            ]);
        }
        Logger::info(
            "Upload realizado!",
            ['request' => $request->all(), 'status' => 201]
        );
        
        return redirect()->back()->with([
            "message" => 'Upload realizado!'
        ]);
    }

    /**
     * Delete file.
     */
    public function destroy(int $id): RedirectResponse
    {
        $data = CreditAnalysisDocument::findOrFail($id);
        Storage::disk('s3')->delete("{$data->client_id}/documents/credit-analysis/{$data->category}/{$data->file}");
        $data->delete();

        Logger::info(
            "Arquivo deletado!",
            ['request' => $id, 'data' => $data, 'status' => 201]
        );
            
        return redirect()->back()->with([
            "message" => "Arquivo {$id} deletado!"
        ]);
    }
}
