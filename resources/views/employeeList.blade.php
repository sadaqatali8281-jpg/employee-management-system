<!DOCTYPE html>
<html lang="en">
@include('head')

<body>
    @include('adminNav')
    <div class="mt-3">
        <h1>Employees</h1>
        <hr>
        <div class="container p-2">
            @if(session()->has('employee_message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('employee_message') }}
            </div>
            @endif
            <a class=" mb-2 btn btn-outline-primary" href="{{ route('addEmployee') }}">Add Employee</a>
            <form action="{{ route('employeeList') }}" method="get">
                <div class="row mb-2">
                    <div class="form-group col-md-3">
                        <select class="form-control" name="employee_department" id="">
                            <option value="" hidden>Select Department</option>
                            <option value="HR Department">HR Department</option>
                            <option value="Finance">Finance</option>
                            <option value="Sales">Sales</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Operations">Operations</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <select class="form-control" name="employee_gender" id="">
                            <option value="" hidden>Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <input type="text" class="form-control" id="" name="employee_search" placeholder="Search...">
                    </div>
                    <div class="form-group align-center col-md-2">
                        <button type="submit" class="btn btn-outline-primary">Search</button>
                        @if(request()->hasAny(['employee_search','employee_gender','employee_department']))
                        <a href="{{ route('employeeList') }}" class="btn btn-outline-secondary ml-2">Clear</a>
                        @endif
                    </div>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-bordered mt-1">
                    <thead class="table-success">
                        <tr>
                            <th scope="col">S No</th>
                            <th scope="col">Name</th>
                            <th scope="col">Date of Birth</th>
                            <th scope="col">Gender</th>
                            <th scope="col">Email Address</th>
                            <th scope="col">Contact No</th>
                            <th scope="col">Address</th>
                            <th scope="col">Department</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($employee)> 0)

                        @foreach ($employee as $employee_data)
                        <tr>
                            <td>{{ $employee->firstItem() + $loop->index }}</td>
                            <td>{{ $employee_data->employee_name }}</td>
                            <td>{{ $employee_data->employee_dob }}</td>
                            <td>{{ $employee_data->employee_gender }}</td>
                            <td>{{ $employee_data->employee_email }}</td>
                            <td>{{ $employee_data->employee_contact }}</td>
                            <td>{{ $employee_data->employee_address }}</td>
                            <td>{{ $employee_data->employee_department }}</td>
                            <td>
                                <!-- <a href="edit/{{$employee_data->employee_id}}">Edit</a> -->
                                <a class="btn btn-outline-info m-1"
                                    href="{{ route('editEmployee', $employee_data->id) }}">Edit</a>
                                <a class="btn btn-outline-danger m1"
                                    href="{{ route('deleteEmployee', $employee_data->id) }}">Delete</a>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="8" align="center"><b>Record Not Found.!!</b></td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $employee->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</body>

</html>