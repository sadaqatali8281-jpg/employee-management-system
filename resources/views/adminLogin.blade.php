<!DOCTYPE html>
<html lang="en">

@include('head')

<body style="background-color:darkslategrey">
    <div class="container p-5">
        <div class="row">
            <div class="col-4 card m-auto p-2">
                <h2>Login</h2>
                <hr>
                @if(session()->has('admin_message'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('admin_message') }}
                </div>
                @endif

                <form action="{{ route('loginMatch') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email">
                        @if ($errors->has('email'))
                        <div class="form-text text-danger">{{ $errors->first('email') }}</div>
                        @endif

                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                        @if ($errors->has('password'))
                        <div class="form-text text-danger">{{ $errors->first('password') }}</div>
                        @endif
                    </div>
                    <div class="d-grid gap-2 col-12 m-2 mx-auto">
                        <button class="btn btn-outline-primary" type="submit">Submit</button>
                    </div>
                </form>
                <div class="d-grid gap-2 col-12 mx-auto">
                    <a class="btn btn-outline-info" type="button" href="{{ route('registration') }}">Register</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>