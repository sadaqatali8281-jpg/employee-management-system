<!DOCTYPE html>
<html lang="en">
@include('head')

<body>
    @include('adminNav')
    <div class="mt-3">
        <h1>Update Employee Data</h1>
        <hr>
        <form class="container" action="{{ route('updateEmployee') }}" method="post">
            @csrf
            <input type="hidden" name="employee_id" value="{{$employee->id}}">
            <div class="row mb-2">
                <div class="form-group col-md-6">
                    <label for="employee_name">Name</label>
                    <input type="text" class="form-control" id="employee_name" placeholder="Name" name="employee_name"
                        value="{{$employee->employee_name}}">
                    @if ($errors->has('employee_name'))
                    <div class="form-text text-danger">{{ $errors->first('employee_name') }}</div>
                    @endif
                </div>
                <div class="form-group col-md-6">
                    <label for="employee_dob">Date of Birth</label>
                    <input type="date" class="form-control" id="employee_dob" name="employee_dob"
                        value="{{$employee->employee_dob}}">
                    @if ($errors->has('employee_dob'))
                    <div class="form-text text-danger">{{ $errors->first('employee_dob') }}</div>
                    @endif
                </div>
            </div>
            <div class="row mb-2">
                <div class="form-group col-md-6">
                    <label for="employee_gender">Gender</label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="employee_gender" id="employee_gender_male" value="Male"
                            {{ $employee->employee_gender == 'Male' ? 'checked' : '' }}>
                        <label class="form-check-label" for="employee_gender_male">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="employee_gender" id="employee_gender_female" value="Female"
                            {{ $employee->employee_gender == 'Female' ? 'checked' : '' }}>


                        <label class="form-check-label" for="employee_gender_female">Female</label>
                    </div>
                    @if ($errors->has('employee_gender'))
                    <div class="form-text text-danger">{{ $errors->first('employee_gender') }}</div>
                    @endif
                </div>
                <div class="form-group col-md-6">
                    <label for="employee_email">Email Address</label>
                    <input type="email" class="form-control" id="employee_email" name="employee_email"
                        placeholder="xyz@gmail.com" value="{{$employee->employee_email}}">
                    @if ($errors->has('employee_email'))
                    <div class="form-text text-danger">{{ $errors->first('employee_email') }}</div>
                    @endif
                </div>
            </div>
            <div class="row mb-2">
                <div class="form-group col-md-6">
                    <label for="employee_contact">Contact No</label>
                    <input type="text" class="form-control" id="employee_contact" name="employee_contact"
                        placeholder="03xxxxxxxxx" value="{{$employee->employee_contact}}">
                    @if ($errors->has('employee_contact'))
                    <div class="form-text text-danger">{{ $errors->first('employee_contact') }}</div>
                    @endif
                </div>
                <div class="form-group col-md-6">
                    <label for="employee_department">Department</label>
                    <select class="form-control" name="employee_department" id="employee_department">
                        <option value="" hidden>Select Here</option>
                        <option value="HR Department" @selected($employee->employee_department == 'HR Department')>HR Department</option>
                        <option value="Finance" @selected($employee->employee_department == 'Finance')>Finance</option>
                        <option value="Sales" @selected($employee->employee_department == 'Sales')>Sales</option>
                        <option value="Marketing" @selected($employee->employee_department == 'Marketing')>Marketing</option>
                        <option value="Operations" @selected($employee->employee_department == 'Operations')>Operations</option>
                    </select>

                    @if ($errors->has('employee_department'))
                    <div class="form-text text-danger">{{ $errors->first('employee_department') }}</div>
                    @endif
                </div>
            </div>

            <div class="row mb-2">
                <div class="form-group col-md-12">
                    <label for="employee_address">Address</label>
                    <input type="text" class="form-control" id="employee_address" name="employee_address"
                        placeholder="1234 Main St........." value="{{$employee->employee_address}}">
                    @if ($errors->has('employee_address'))
                    <div class="form-text text-danger">{{ $errors->first('employee_address') }}</div>
                    @endif
                </div>
            </div>
            <button type="submit" class="btn btn-outline-primary">Update</button>
        </form>
    </div>
</body>

</html>