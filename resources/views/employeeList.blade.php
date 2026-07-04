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
        </div>
    </div>
</body>

</html>