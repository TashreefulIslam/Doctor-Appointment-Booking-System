@extends('master.site')
@section('content')

<style>
	.signup-hero {
		background: radial-gradient(circle at 10% 20%, rgba(99,102,241,0.08), transparent 20%),
					linear-gradient(120deg, #f8fafc, #ffffff);
		min-height: 70vh;
		display: flex;
		align-items: center;
		padding: 60px 0;
	}
	.signup-card {
		border-radius: 12px;
		overflow: hidden;
	}
	.signup-brand {
		font-weight: 700;
		letter-spacing: .4px;
	}
	.form-label {font-weight:600}
</style>

<section class="signup-hero">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-12 col-md-10 col-lg-8">
				<div class="card signup-card shadow-sm">
					<div class="row g-0">
						<div class="col-md-5 d-none d-md-flex align-items-center justify-content-center" style="background: linear-gradient(135deg,#6366f1,#06b6d4); color: #fff; padding: 40px;">
							<div class="text-center px-3">
								<h2 class="signup-brand">Join Us</h2>
								<p class="mb-0">Create an account to get the best experience.</p>
							</div>
						</div>
						<div class="col-md-7">
							<div class="card-body p-4 p-md-5">
								<h3 class="mb-3">Sign Up</h3>
								<p class="text-muted small">Enter your details below to create your account.</p>

								@if ($errors->any())
									<div class="alert alert-danger">
										<ul>
											@foreach ($errors->all() as $error)
												<li>{{ $error }}</li>
											@endforeach
										</ul>
									</div>
								@endif

								<form action="/signup" method="post">
                                    @csrf
									<div class="mb-3">
										<label class="form-label">Name</label>
										<input type="text" name="name" class="form-control" placeholder="Full name" required>
									</div>

									<div class="mb-3">
										<label class="form-label">Email</label>
										<input type="email" name="email" class="form-control" placeholder="you@example.com" required>
									</div>

									<div class="mb-3">
										<label class="form-label">Phone</label>
										<input type="tel" name="phone" class="form-control" placeholder="+1 555 555 5555" required>
									</div>
									@error('phone')
										<div class="text-danger">{{ $message }}</div>
									@enderror

									<div class="mb-3">
										<label class="form-label">Address</label>
										<textarea name="address" class="form-control" rows="3" placeholder="Street, city, state, zip" required></textarea>
									</div>

                                    <div class="mb-3">
										<label class="form-label">Password</label>
										<input type="password" name="password" class="form-control" placeholder="**********" required>
									</div>

									<div class="mb-3">
										<label class="form-label">About</label>
										<textarea name="about" class="form-control" rows="3" placeholder="write your text here" required></textarea>
									</div>
									<div class="d-grid">
										<button type="submit" class="btn btn-primary btn-lg">Create account</button>
									</div>

									<div class="text-center mt-3">
										<small class="text-muted">Already have account? login here: <a href="{{ url('/login') }}">login</a>.</small>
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

