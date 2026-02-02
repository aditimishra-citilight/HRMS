<?php

namespace App\Repositories;

use App\Model\Employee_Earn;

class EmployeeEarnRepository
{
    /**
     * Get all earn leave entries with employee details.
     */
    public function getAllWithEmployee()
    {
        return Employee_Earn::with('employee')->get();
    }

    /**
     * Add balance to an employee’s earn leave.
     */
    public function addBalance($employeeId, $amount)
    {
        $earn = Employee_Earn::firstOrCreate(['employee_id' => $employeeId]);
        $earn->balance += $amount;
        $earn->save();
        return $earn;
    }
}
