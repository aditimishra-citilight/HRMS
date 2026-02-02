<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Repositories\EmployeeEarnRepository;
use Illuminate\Http\Request;
use App\Model\Employee;
use App\Model\Employee_Earn;

class EmployeewiseEarnLeaveController extends Controller
{

    protected $repo;

    public function __construct(EmployeeEarnRepository $repo)
    {
        $this->repo = $repo;
    }

    public function index()
    {
        $data = $this->repo->getAllWithEmployee();
$employees = Employee::where('status', 1)->get();
        return view('admin.employee_earn.index', compact('data', 'employees'));
    }
 public  function addemployeeleave()
    {
         $data = $this->repo->getAllWithEmployee();
$employees = Employee::where('status', 1)->get();
        return view('admin.employee_earn.addemployeeearn', compact('data', 'employees'));
    }
    public function add(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employee,employee_id',
            'balance' => 'required|integer|min:1',
        ]);

        $this->repo->addBalance($request->employee_id, $request->balance);

        return redirect()->back()->with('success', 'Balance added successfully.');
    }


    public function edit($id)
{
    $record = Employee_Earn::findOrFail($id);
    $employees = Employee::where('status', 1)->get(); // Active employees only
    return view('admin.employee_earn.edit', compact('record', 'employees'));
}

public function update(Request $request, $id)
{
    
    $request->validate([
        'employee_id' => 'required|exists:employee,employee_id',
        'balance' => 'required|numeric|min:0'
    ]);
    $record = Employee_Earn::findOrFail($id);
    $record->update([
        'employee_id' => $request->employee_id,
        'balance' => $request->balance,
    ]);

    return redirect()->route('admin.employee_earn.index')->with('success', 'Leave balance updated successfully.');
}
}
