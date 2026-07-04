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
            $employee = $employees->latest('id')->paginate(10)->withQueryString();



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

    public function saveEmployee(Request $request)
    {

        if (Auth::check()) {
            $data = $request->validate([
                'employee_name' => 'required',
                'employee_gender' => 'required',
                'employee_dob' => 'required',
                'employee_email' => 'required|email',
                'employee_contact' => 'required',
                'employee_address' => 'required',
                'employee_department' => 'required',
            ]);

            $employee_data = Employee::create($data);

            if ($employee_data) {
                return redirect()->route('employeeList')->with('employee_message', 'Data has been inserted successfully.!');
            } else {
                return "Data not inserted something is wrong.!";
            }
        } else {
            return redirect()->route('login');
        }
    }

    public function editEmployee($id)
    {
        if (Auth::check()) {
            $employee_data = Employee::find($id);

            return view('editForm', ['employee' => $employee_data]);
        } else {
            return redirect()->route('login');
        }
    }

    public function updateEmployee(Request $request)
    {

        if (Auth::check()) {
            $data = $request->validate([
                'employee_name' => 'required',
                'employee_dob' => 'required',
                'employee_gender' => 'required',
                'employee_email' => 'required|email',
                'employee_contact' => 'required',
                'employee_address' => 'required',
                'employee_department' => 'required',
            ]);

            $employee_update = Employee::findOrFail($request->employee_id)->update($data);

            $employee_message = "";

            if ($employee_update) {
                $employee_message = "Employee updated successfully.!";
            } else {
                $employee_message = "Failed to update employee.";
            }

            return redirect()->route('employeeList')->with('employee_message', $employee_message);
        } else {
            return redirect()->route('login');
        }
    }
    public function deleteEmployee(Request $request, $id)
    {
        if (Auth::check()) {

            $employee_delete = Employee::where('id', $id)->update([
                'employee_status' => 0
            ]);

            $employee_message = '';

            if ($employee_delete) {
                $employee_message = 'Employee deleted successfully.!';
            } else {
                $employee_message = 'Employee deleted successfully.!';
            }

            // $employee_delete = Employee::findOrFail($request->employee_id)->update($data);
            // if (DB::table('employee')->where('employee_id', $id)->delete()) {
            //     $request->session()->flash('employee_message', 'Data has been deleted.');
            // } else {
            //     $request->session()->flash('employee_message', 'Data not deleted. Something is wrong with query.');
            // }
            return redirect()->route('employeeList')->with('employee_message', $employee_message);
        } else {
            return redirect()->route('login');
        }
    }
    //
}
