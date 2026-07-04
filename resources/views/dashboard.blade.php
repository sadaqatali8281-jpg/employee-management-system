<!DOCTYPE html>
<html lang="en">
@include('head')

<body>
    @include('adminNav')
    <div class="mt-3">
        <h1>Dashboard</h1>
        <div class="container">
            <div class="row">
                @foreach($departmentCounts as $department)
                <div class="col-md-4  mb-2">
                    <div class="container card pt-4 pb-4" style="background-color:darkseagreen;">
                        <div class="card-body">
                            <h6 class="text-muted text-uppercase fs-7 mb-2">{{ $department->employee_department}}</h6>
                            <h2 class="mb-0">{{ $department->total}}</h2>
                        </div>
                        <h3 style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
                            <span style="font-weight: bold;"></span>
                        </h3>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <hr>
    </div>
</body>

</html>