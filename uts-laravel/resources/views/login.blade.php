@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            
            <div class="card shadow-lg border-0" style="margin-top: 50px;">
                <div class="card-header bg-white py-4">
                    <h2 class="text-center heading-font">Login - Toko Madura</h2>
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('handle.login') }}" method="POST">
                        @csrf 
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                            <label for="username">Username</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                            <label for="password">Password</label>
                        </div>

                        <div class="d-grid mt-4">
                            <button class="btn btn-lg btn-merah-madura" type="submit">
                                Login
                            </button>
                        </div>
                    </form>
                    </div>
            </div>

        </div>
    </div>
</div>
@endsection