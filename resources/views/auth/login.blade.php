{{-- <!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="apple-touch-icon" href="{{ asset('/') }}frontend/assets/images/favicon.png" />
    <link rel="shortcut icon" href="{{ asset('/') }}frontend/assets/images/favicon.ico" />
    <link rel="stylesheet" href="{{ asset('/') }}frontend/assets/css/feather.css" />
    <link rel="stylesheet" href="{{ asset('/') }}frontend/assets/css/aos.css" />
    <link rel="stylesheet" href="{{ asset('/') }}frontend/assets/css/nice-select2.css" />
    <link href="{{ asset('/') }}frontend/assets/css/glightbox.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('/') }}frontend/assets/css/swiper-bundle.min.css" />
    <!-- Style css -->
    <link rel="stylesheet" href="{{ asset('/') }}frontend/assets/css/style.css" />
  </head>
  <body>
  <!-- SignUp Section Start -->
	<section class="signup-sec full-screen">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-xl-5 col-md-5">
					<div class="signup-thumb">
						<img class="img-fluid" src="{{ asset('/') }}frontend/assets/images/shape-bg.png" alt="Sign Up">
					</div>
				</div>
				<div class="col-xl-7 col-md-7">
					<div class="login-form">
						<h1 class="display-3 text-center mb-5">Let’s Sign In Eduxo</h1>
						<form method="POST" action="{{ route('login') }}">
							@csrf
							<div class="form-group position-relative">
								<span><i class="feather-icon icon-mail"></i></span>
								<input type="email" placeholder="Your Email" name="email" required value="{{ old('email') }}">
								@error('email')
								<small class="text-danger">{{ $message }}</small>
							@enderror					
							</div>
							<div class="form-group position-relative">
								<span><i class="feather-icon icon-lock"></i></span>
								<input type="password" placeholder="Password" name="password" required>
								@error('password')
								<small class="text-danger">{{ $message }}</small>
							@enderror
							</div>
							<button class="btn btn-primary w-100">Sign In</button>
							@if (session('status'))
							<div class="text-danger mt-2">{{ session('status') }}</div>
						@endif
							<div class="form-footer mt-4 text-center">
								<div class="d-flex justify-content-between">
									<div class="form-check">
										<input type="checkbox" class="form-check-input" id="logged-in">
										<label class="form-check-label" for="logged-in">Stay Logged In</label>
									</div>
									<a href="#" class="text-reset">Forget Password?</a>
								</div>
								<div class="alter overly"><p>OR</p></div>
								<a href="#" class="btn border w-100"><img src="images/icons/facebook.png" alt=""> Continue with Facebook</a>
								<a href="#" class="btn border w-100"><img src="images/icons/google.png" alt="">Continue with Google</a>

								<p>Don't have account? <a href="{{ route('register') }}" class="text-primary fw-bold">Sign Up Now</a></p>

							</div>

						</form>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- SignUp Section End -->

   <!--Javascript
========================================================-->
<script src="{{ asset('/') }}frontend/assets/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/swiper-bundle.min.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/nice-select2.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/glightbox.min.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/isotope.pkgd.min.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/purecounter_vanilla.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/plyr.min.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/lenis.min.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/aos.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/custom.js"></script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"91e1aed55ac11d40","version":"2025.1.0","r":1,"serverTiming":{"name":{"cfExtPri":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"389fa74406c44f21b129709ce8a3ec16","b":1}' crossorigin="anonymous"></script>
  </body>
</html> --}}



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-container {
      max-width: 450px;
      margin: auto;
      padding: 60px 20px;
    }

    /* .logo {
      width: 80px;
      margin-bottom: 20px;
    } */

    .btn-google {
      background-color: #0d1117;
      color: white;
      border: none;
    }

    .btn-google:hover {
      background-color: #21262d;
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-login, .btn-signup {
      background-color: #0d1117;
      color: white;
      border-radius: 10px;
    }

    .btn-login:hover, .btn-signup:hover {
      background-color: #21262d;
    }

    .rounded-pill-btn {
      border-radius: 50px;
    }

    .toggle-link {
      cursor: pointer;
      color: #007bff;
      font-weight: 600;
    }

    .toggle-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container pt-4">
  <div class="d-flex justify-content-between align-items-center">
    <img src="your-logo.png" class="logo" alt="Logo" />
<div>
  <a href="#" id="loginBtn" onclick="toggleForm('login')" class="btn btn-light rounded-pill me-2">
    <i class="bi bi-box-arrow-in-right"></i> Login
  </a>
  <a href="#" id="signupBtn" onclick="toggleForm('signup')" class="btn btn-outline-dark rounded-pill">
    <i class="bi bi-person-plus"></i> Sign Up
  </a>
</div>

  </div>
</div>


  <div class="login-container text-center">

    <!-- Login Form -->
    <div id="login-form">
      <h2 class="fw-bold">Welcome Back!</h2>
      <p class="mb-4 fs-5">Sign in with your credentials.</p>

      <a href="{{ route('google.login') }}" class="btn btn-google w-100 mb-3">
            <i class="bi bi-google me-2"></i> Sign in with Google
        </a>

      <p class="text-muted">Or, Sign in with your email</p>

     	<form method="POST" action="{{ route('login') }}">
		 @csrf
        <div class="mb-3 text-start">
          <label for="email" class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control" name="email" id="email" placeholder="Email" />
        {{-- <input type="email" placeholder="Your Email" id="email" name="email" required value="{{ old('email') }}"> --}}
			@error('email')
			  <small class="text-danger">{{ $message }}</small>
			@enderror
        </div>
        <div class="mb-2 text-start">
          <label for="password" class="form-label fw-semibold">Password</label>
          <div class="input-group">
            <input type="password" class="form-control" name="password" id="password" placeholder="Password" />
          	{{-- <input type="password" placeholder="Password" name="password" required> --}}
				@error('password')
								<small class="text-danger">{{ $message }}</small>
							@enderror
            <button class="btn btn-outline-secondary" type="button"><i class="bi bi-eye"></i></button>
				@if (session('status'))
							<div class="text-danger mt-2">{{ session('status') }}</div>
						@endif
          </div>
        </div>
        <div class="text-end mb-3">
          <a href="#" class="text-decoration-none fw-semibold">Forgot Password?</a>
        </div>
        <button type="submit" class="btn btn-login w-100">Sign In</button>
      </form>

      <p class="mt-3">Don’t have an account?
        <span class="toggle-link" onclick="toggleForm()">Sign Up</span>
      </p>
    </div>

    <!-- Sign Up Form -->
    <div id="signup-form" style="display: none;">
   <h2 class="fw-bold">
  Join us today!
  <div class="mt-2">Get Temporary numbers.</div>
</h2>

      <p class="mt-3 fs-6 text-muted">Register with your email</p>

      <!-- <button class="btn btn-google w-100 mb-3">
        <i class="bi bi-google me-2"></i> Sign up with Google
      </button> -->

      <!-- <p class="text-muted">Or, sign up with your email</p> -->

      <form>
        <div class="mb-3 text-start">
          <label class="form-label fw-semibold">Name</label>
          <input type="text" class="form-control" placeholder="Your Name" />
        </div>
        <div class="mb-3 text-start">
          <label class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control" placeholder="Email" />
        </div>
        <div class="mb-3 text-start">
          <label class="form-label fw-semibold">Password</label>
          <input type="password" class="form-control" placeholder="Password" />
        </div>

           <div class="mb-3 text-start">
          <label class="form-label fw-semibold">Repeat Password</label>
          <input type="password" class="form-control" placeholder="repeat Password" />
        </div>
        <button type="submit" class="btn btn-signup w-100">Sign Up</button>
      </form>

        <p class="mt-3">Already have an account? <a href="#" onclick="toggleForm('login')">Sign In</a></p>
      
    </div>

  </div>

<script>
  function toggleForm(form) {
    const loginForm = document.getElementById("login-form");
    const signupForm = document.getElementById("signup-form");
    const loginBtn = document.getElementById("loginBtn");
    const signupBtn = document.getElementById("signupBtn");

    if (form === "login") {
      loginForm.style.display = "block";
      signupForm.style.display = "none";
      loginBtn.classList.remove("btn-outline-dark");
      loginBtn.classList.add("btn-light");

      signupBtn.classList.remove("btn-light");
      signupBtn.classList.add("btn-outline-dark");
    } else {
      loginForm.style.display = "none";
      signupForm.style.display = "block";
      signupBtn.classList.remove("btn-outline-dark");
      signupBtn.classList.add("btn-light");

      loginBtn.classList.remove("btn-light");
      loginBtn.classList.add("btn-outline-dark");
    }
  }
</script>


</body>
</html>

