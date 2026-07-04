<!DOCTYPE html>
<html lang="en">
@include('head')

<body style="background-color:darkslategrey">
    <div class="container p-3">
        <div class="row">
            <div class="col-4 card m-auto p-2">
                <h2>Register</h2>
                <hr>
                <form action="{{ route('registerSave') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">User Name</label>
                        <input type="text" class="form-control" id="name" name="name">
                        @if ($errors->has('name'))
                        <div class="form-text text-danger">{{ $errors->first('name') }}</div>
                        @endif
                    </div>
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
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Confirmation Password</label>
                        <input type="password" class="form-control" id="password" name="password_confirmation">
                        @if ($errors->has('password'))
                        <div class="form-text text-danger">{{ $errors->first('password') }}</div>
                        @endif
                    </div>
                    <div class="d-grid gap-2 col-12 m-2 mx-auto">
                        <button class="btn btn-outline-primary" type="submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>