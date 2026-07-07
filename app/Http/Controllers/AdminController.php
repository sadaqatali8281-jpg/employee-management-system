<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Department;
use App\Models\Employee;

class AdminController extends Controller
{
    //
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('adminLogin');
    }

    public function registration()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('adminRegistration');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed'
        ]);

        $admin = Admin::create($data);

        if ($admin) {
            return redirect()->route('login')->with('admin_message', 'Mr ' . $request->name . ', your account has been created!');
        }
    }

    public function login(Request $request)
    {

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        } else {

            return redirect()->route('login')->with('admin_message', 'User email or Password wrong. please enter correct email and password.!');
        }
    }

    public function dashboardPage()
    {
        if (Auth::check()) {
            $departmentCounts = Employee::selectRaw('employee_department, COUNT(*) as total')
                ->where('employee_status', 1)
                ->groupBy('employee_department')
                ->get();


            return view('dashboard', ['departmentCounts' => $departmentCounts]);
        } else {
            return redirect()->route('login');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function departments(Request $request)
    {
        $departments = Department::where('department_status', 1);
        $department = $departments->latest('id')->paginate(10);

        $edit_department = null;
        if ($request->has('edit_id')) {
            $edit_department = Department::find($request->edit_id);
        }
        //  return $department;
        return view('departments', compact('department', 'edit_department'));
    }

    public function saveDepartment(Request $request)
    {
        $data = $request->validate(
            [
                'department_name' => 'required',
                'department_description' => 'required',
            ],
            [
                'department_name.required' => 'Please add department.',
                'department_description.required' => 'Please add department description.'
            ]
        );

        $department = Department::create($data);

        if ($department) {
            return redirect()->route('departments')->with('department_message', $request->department_name . ' department has added!');
        }
    }

    public function updateDepartment(Request $request)
    {

        if (Auth::check()) {
            $data = $request->validate(
                [
                    'department_name' => 'required',
                    'department_description' => 'required',
                ],
                [
                    'department_name.required' => 'Please add department.',
                    'department_description.required' => 'Please add department description.'
                ]
            );

            $department_update = Department::findOrFail($request->id)->update($data);

            $department_message = "";

            if ($department_update) {
                $department_message = "Department updated successfully.!";
            } else {
                $department_message = "Failed to update employee.";
            }

            return redirect()->route('departments')->with('department_message', $department_message);
        } else {
            return redirect()->route('login');
        }
    }

    public function deleteDepartment(Request $request, $id)
    {
        if (Auth::check()) {


            $delete_department = Department::where('id', $id)->update([
                'department_status' => 0
            ]);

            $department_message = '';

            if ($delete_department) {
                $department_message = 'Deoartment deleted successfully.!';
            } else {
                $department_message = 'something is wrong in deletion of department';
            }

            return redirect()->route('departments')->with('department_message', $department_message);
        } else {
            return redirect()->route('login');
        }
    }
}
