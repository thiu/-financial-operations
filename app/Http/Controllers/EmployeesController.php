<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeBankAccountsRequest;
use App\Http\Requests\EmployeeRequest;
use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\Company;
use App\Models\Country;
use App\Models\Department;
use App\Models\Employee;
use App\Models\WorkSchedule;
use App\Services\Logger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class EmployeesController extends Controller
{
    /**
     * Display the employees view.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Employees/Index', [
            'canWrite' => $request->user()->can('write employees'),
            'countries' => Cache::remember('countries', 43200, function () {
                return Country::select('name', 'id')->get();
            }),
            'managers' => Employee::select('name', 'id')->isManager()->get(),
            'departments' => Cache::remember('departments', 43200, function () {
                return Department::select('description', 'id')->get();
            }),
            'companies' => Cache::remember('companies', 43200, function () {
                return Company::select('name', 'id')->get();
            }),
            'banks' => Cache::remember('banks', 43200, function () {
                return Bank::select('name', 'id')->get();
            }),
            'workSchedules' => Cache::remember('work_schedules', 43200, function () {
                return WorkSchedule::select('description', 'id')->get();
            }),
            'employees' => Employee::select(
                            'id',
                            'name',
                            'birthday',
                            'maritial_status',
                            'admission_date',
                            'rg',
                            'cpf',
                            'salary',
                            'additional',
                            'contract',
                            'email',
                            'telephone',
                            'cellphone',
                            'address',
                            'city_id',
                            'company_id',
                            'address',
                            'manager_id',
                            'department_id',
                            'work_schedule_id',
                            'is_manager',
                            'surcharge',
                            'trust_position',
                            'emergency_contact',
                            'emergency_telephone'
                        )
                        ->with(
                            'city.state:id,country_id,name',
                            'company:id,name',
                            'manager:id,name',
                            'bank_accounts:id,account,agency,bank_id,employee_id,pix'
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
     * Update employee by ID
     */
    public function update(EmployeeRequest $request, int $id): JsonResponse
    {
        $data = Employee::findOrFail($id);
        $data->update($request->all());

        Logger::info(
            "Registro {$id} atualizado com sucesso.",
            ['request' => $request->all(), 'data' => $data, 'status' => 201]
        );

        return response()->json([
            "message" => "Registro {$id} atualizado com sucesso.",
            "data" => $data->load('city.state', 'company', 'manager', 'bank_accounts')
        ]);
    }
    

    /**
     * Create a new employee
     */
    public function store(EmployeeRequest $request): RedirectResponse
    {
        $data = Employee::create($request->all());
        
        Logger::info(
            "Registro cadastrado com sucesso.",
            ['request' => $request->all(), 'data' => $data, 'status' => 201]
        );
        
        return redirect()->route('employees.index')->with("message", "Registro cadastrado com sucesso.");
    }

     /**
     * Delete employee by ID
     */
    public function destroy($id): JsonResponse
    {
        Employee::destroy($id);

        Logger::info(
            "Registro {$id} deletado com sucesso.",
            ['id' => $id, 'status' => 200]
        );

        return response()->json([
            "message" => "Registro {$id} deletado sucesso."
        ]);
    }

     /**
     * Update employee bank accounts by ID
     */
    public function banks(EmployeeBankAccountsRequest $request, $id): JsonResponse
    {
        $data = Employee::findOrFail($id);

        $ids = array_map(fn ($res) => $res['id'] ?? '', $request->bank_accounts);

        BankAccount::whereEmployeeId($id)
                    ->whereNotIn('id', array_filter($ids))
                    ->get()
                    ->each(fn ($item) => $item->delete());

        foreach($request->bank_accounts as $account) {
            BankAccount::updateOrCreate([
                'id' => $account['id'] ?? null
            ], [
                'agency' => $account['agency'],
                'account' => $account['account'],
                'bank_id' => $account['bank_id'],
                'pix' => $account['pix'],
                'employee_id' => $account['employee_id']
            ]);
        }
        Logger::info(
            "Registro {$id} atualizado com sucesso.",
            ['request' => $request->all(), 'data' => $data, 'status' => 201]
        );

        return response()->json([
            "message" => "Registro {$id} atualizado com sucesso.",
            "data" => $data->load('city','city.state', 'city.state.country', 'manager', 'bank_accounts')
        ]);
    }
}
