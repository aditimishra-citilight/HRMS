<?php

namespace App\Http\Controllers\Pricing;

use App\Http\Controllers\Controller;

use App\Model\EmployeeAttendance;

use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

use App\Model\Department;

use App\Model\Employee;

use Carbon\Carbon;


class PricingController extends Controller
{
    public function index(){
        $plans = [
            [
                'id' => 1,
                'name' => 'Basic Plan',
                'price' => '$10/month',
                'description' => 'This is the basic plan with limited features.',
            ],
            [
                'id' => 2,
                'name' => 'Premium Plan',
                'price' => '$20/month',
                'description' => 'This is the premium plan with more features.',
            ],
            // Add more plans as needed
        ];
       
          return view('admin.pricing.index',compact('plans'));
      }
}