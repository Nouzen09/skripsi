<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>LOGIN</title>
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="stylesheet" href="./assets/compiled/css/app.css">
	<link rel="stylesheet" href="./assets/compiled/css/app-dark.css">
	<link rel="stylesheet" href="./assets/compiled/css/auth.css">
</head>

<body>
	<script src="assets/static/js/initTheme.js"></script>
	<div class="d-flex align-items-center justify-content-center vh-100 bg-light">
		<div class="card shadow-lg" style="max-width: 550px; width: 100%;">
			<div class="card-body p-5">
				<img src="/images/logo.png" alt="Logo" class="mb-4 d-block mx-auto" style="width: 100px; height: auto;">
				<h3 class="text-center mb-1 fw-bold">SISTEM PERSURATAN DESA</h3>
				<p class="text-center text-muted mb-4">
					Silahkan masukan username dan password
				</p>

				<form action="{{ route('login') }}" method="POST">
					@csrf

					<!-- Username -->
					<div class="mb-3">
						<label for="username" class="form-label">Username</label>
						<div class="input-group">
							<span class="input-group-text d-inline-flex">
								<i class="bi bi-person"></i>
							</span>
							<input type="text"
								name="username"
								id="username"
								value="{{ old('username') }}"
								class="form-control"
								placeholder="Masukkan username"
								required>
						</div>
					</div>

					<!-- Password -->
					<div class="mb-4">
						<label for="password" class="form-label">Password</label>
						<div class="input-group">
							<span class="input-group-text">
								<i class="bi bi-shield-lock"></i>
							</span>
							<input type="password"
								name="password"
								id="password"
								class="form-control"
								placeholder="Masukkan password"
								required>
						</div>
					</div>

					<!-- Tombol Login -->
					<button type="submit" class="btn btn-success w-100">
						<i class="bi bi-box-arrow-in-right me-1"></i> Log in
					</button>
				</form>
			</div>
		</div>
	</div>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	@if (session('swal'))
	<script>
		Swal.fire(@json(session('swal')));
	</script>
	@endif

</body>

</html>