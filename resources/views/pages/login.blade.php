@extends('master.site')
@section('content')

<style>
    .login-hero {
        background: linear-gradient(180deg,#f8fafc,#ffffff);
        min-height: 70vh;
        display: flex;
        align-items: center;
        padding: 60px 0;
    }
    .login-card { border-radius: 12px; }
    .login-side { background: linear-gradient(135deg,#06b6d4,#6366f1); color:#fff }
</style>

<section class="login-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card login-card shadow-sm">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-flex align-items-center justify-content-center login-side p-4">
                            <div class="text-center">
                                <h3 class="mb-1">Welcome Back</h3>
                                <p class="small mb-0">Log in to continue to your account.</p>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4 p-md-5">
                                <h4 class="mb-3">Login</h4>
                                <form method="POST" action="{{ route('loginCheck') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" placeholder="••••••" required>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                        <label class="form-check-label" for="remember">Remember me</label>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Sign in</button>
                                    </div>
                                    <div class="text-center mt-3">
                                        <small class="text-muted">Don't have an account? <a href="{{ url('/signup') }}">Sign up</a></small>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
