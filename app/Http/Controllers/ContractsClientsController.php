<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ContractsClientsController extends Controller
{
       /**
     * Display the login view.
     */
    public function index(Request $request): Response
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

    public function upload(Request $request)
    {
        if($request->hasFile('uploads')) {
            foreach($request->uploads as $file) {
                $file_name = time() . rand(10, 10) . '.' . $file->extension();
                $file_path = "/contracts/clients/{$request->id}/{$file_name}";

                Storage::disk('s3')->put($file_path, file_get_contents($file), 'public');

                ContractFile::create([
                    'contract_id' => $request->id,
                    'file' => $file_path
                ]);
            }
        }
        
        return redirect()->back()->with('message', 'Upload de arquivos realizado!');
    }

}