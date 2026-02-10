@extends('layouts.app')   
   
@section('content')   
<div class="container">   
    <div class="row justify-content-center align-items-center" style="min-height: 80vh">   
        <div class="col-md-5">   
   
            <!-- ngasih tau error !-->
            @if (session('error'))   
                <div class="alert alert-danger alert-dismissible fade show" role="alert">   
                    {{ session('error') }}   
                    <button type="button" class="btn-close" data-bsdismiss="alert"></button>   
                </div>   
            @endif   
 
             <!-- ngasih tau nama akun !-->
            <div class="alert alert-info alert-dismissible fade show" role="alert"> 
                <strong>Akun untuk admin:</strong> 
                <br> 
                <small> 
                    <strong>Email:</strong> admin@example.com<br> 
                    <strong>Password:</strong> admin123 
                </small> 
                <button type="button" class="btn-close" data-bsdismiss="alert"></button> 
            </div> 
   
             <!-- form input !-->
            <div class="card shadow-sm">   
                <div class="card-header text-center bg-primary text-white">   
                    <h4 class="mb-0">Login</h4>   
                    <small>Silakan masuk untuk melanjutkan</small>   
                </div>   
   
                <div class="card-body p-4">   
                    <form action="/login" method="POST">   
                        @csrf   
   
                        <div class="mb-3">   
                            <label class="form-label">Email / Username</label>   
                            <input type="text"   
                                   name="email"   
                                   class="form-control"   
                                   placeholder="Masukkan email atau username"   
                                   autofocus   
                                   required>   
                        </div>   
   
                        <div class="mb-3">   
                            <label class="form-label">Password</label>   
                            <input type="password"   
                                   name="password"   
                                   class="form-control"   
                                   placeholder="Masukkan password"   
                                   required>   
                        </div>   
   
                        <div class="d-grid">   
                            <button type="submit" class="btn btn-primary">   
                                Login   
                            </button>   
                        </div>   
                    </form>   
                </div>   
   
                <div class="card-footer text-center text-muted small">   
                    © {{ date('Y') }} Aplikasi Kasir   
                </div>   
            </div>   
   
        </div>   
    </div>   
</div>   
@endsection 