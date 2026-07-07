<!DOCTYPE html>
<html lang="en">
@include('head')

<body>
    @include('adminNav')
    <div class="mt-3">
        <h1>Departments</h1>
        <hr>
        <div class="container p-2">
            @if($edit_department)
            <div class="card container mb-2">
                <div class="card-body">
                    <h3 class="card-title">Update Department</h3>
                    <form class="container" action="{{ route('updateDepartment') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{$edit_department->id}}">
                        <div class="row mb-2">
                            <div class="form-group col-md-6">
                                <label for="department_name" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department_name" name="department_name" value="{{$edit_department->department_name}}">
                                @if ($errors->has('department_name'))
                                <div class="form-text text-danger">{{ $errors->first('department_name') }}</div>
                                @endif
                            </div>
                            <div class="form-group col-md-6">
                                <label for="department_description" class="form-label">Description</label>
                                <textarea name="department_description" id="department_description" class="form-control">{{$edit_department->department_description}}</textarea>
                                @if ($errors->has('department_description'))
                                <div class="form-text text-danger">{{ $errors->first('department_description') }}</div>
                                @endif
                            </div>
                        </div>
                        <button type="submit" class="btn btn-outline-info">Update</button>
                    </form>


                </div>
            </div>
            @else
            <div class="card container mb-2">
                <div class="card-body">
                    <h3 class="card-title">Add Department</h3>
                    <form class="container" action="{{ route('saveDepartment') }}" method="post">
                        @csrf
                        <div class="row mb-2">
                            <div class="form-group col-md-6">
                                <label for="department_name" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department_name" name="department_name" value="{{old('department_name')}}">
                                @if ($errors->has('department_name'))
                                <div class="form-text text-danger">{{ $errors->first('department_name') }}</div>
                                @endif
                            </div>
                            <div class="form-group col-md-6">
                                <label for="department_description" class="form-label">Description</label>
                                <textarea name="department_description" id="department_description" class="form-control">{{old('department_description')}}</textarea>
                                @if ($errors->has('department_description'))
                                <div class="form-text text-danger">{{ $errors->first('department_description') }}</div>
                                @endif
                            </div>
                        </div>
                        <button type="submit" class="btn btn-outline-primary">Add</button>
                    </form>


                </div>
            </div>
            @endif

            <div class="card container mb-2">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h3 class="card-title">Department List</h3>
                        </div>
                        <div class="col-md-6">
                            @if(session()->has('department_message'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('department_message') }}
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered mt-1">
                            <thead class="table-success">
                                <tr>
                                    <th scope="col">S No</th>
                                    <th scope="col">Department</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($department)> 0)

                                @foreach ($department as $department_data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $department_data->department_name }}</td>
                                    <td>{{ $department_data->department_description }}</td>
                                    <td>
                                        <a class="btn btn-outline-info m-1"
                                            href="{{ route('departments', ['edit_id' => $department_data->id]) }}">Edit</a>
                                        <a class="btn btn-outline-danger m1"
                                            href="{{ route('deleteDepartment', $department_data->id) }}">Delete</a>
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
                        {{ $department->links('pagination::bootstrap-5') }}
                    </div>


                </div>
            </div>
        </div>
    </div>
</body>

</html>