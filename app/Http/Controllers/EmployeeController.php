<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::check()) {

            $employees = Employee::where('employee_status', 1);
            if ($request->employee_gender != "") {
                $employees->where('employee_gender', $request->employee_gender);
            }
            if ($request->employee_department != "") {
                $employees->where('employee_department', $request->employee_department);
            }
            if ($request->employee_search != "") {
                $search = $request->employee_search;
                $employees->where('employee_name', 'like', "%{$search}%");
            }
            $employee = $employees->latest('id')->paginate(25)->withQueryString();



            return view('employeeList', compact('employee'));
        } else {
            return redirect()->route('login');
        }
    }

    public function addEmployee()
    {
        if (Auth::check()) {
            return view("employeeForm");
        } else {
            return redirect()->route('login');
        }
    }
    //
}
