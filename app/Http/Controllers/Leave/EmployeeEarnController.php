<?php

// app/Http/Controllers/EmployeeEarnController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\EmployeeEarnRepository;
use App\Models\Employee;

class EmployeeEarnController extends Controller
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
        return view('employee_earn.index', compact('data', 'employees'));
    }
    public  function addemployeeleave()
    {
         $data = $this->repo->getAllWithEmployee();
        $employees = Employee::where('status', 1)->get();
        return view('employee_earn.index', compact('data', 'employees'));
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
}
