<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Sign in · Employee Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- favicon -->
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('public/images/logo.jpg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('public/images/logo.jpg') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('public/images/logo.jpg') }}">
  <link rel="manifest" href="{{ asset('images/favicon_io/site.webmanifest') }}">

  <!-- main.css (your base) -->
  <link rel="stylesheet" href="{{ asset('public/css/main.css') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>


    /* === UNIQUE MODERN BACKGROUND & CARD === */
    body {
      background: linear-gradient(145deg, #d1ebe7 0%, #bcd9d4 100%);
      font-family: 'Poppins', sans-serif;
    }
    .form-control {
	font-weight: 300;
}

    .card.unique-card {
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid rgba(255,255,255,0.5);
      box-shadow: 0 30px 50px -20px rgba(15,118,110,0.4);
      border-radius: 32px;
      transition: 0.25s;
    }

    /* logo with artistic shape */
    .logo-wrapper {
      background: var(--bs-primary-bg-subtle);
      width: 72px;
      height: 72px;
      border-radius: 40% 60% 30% 70% / 40% 50% 50% 60%;
      margin: 0 auto 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid white;
    }
    .logo-wrapper img {
      width: 48px;
      height: 48px;
      object-fit: cover;
      border-radius: 30% 70% 50% 50% / 30% 40% 60% 70%;
    }

    h1.unique-heading {
      font-weight: 600;
      background: linear-gradient(135deg, var(--bs-primary) 0%, #0b6b63 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 0.25rem;
    }

    /* === UPDATED SECTION TAGS WITH LINE - TEXT - LINE (CENTERED) === */
    .section-tag {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin: 1.5rem 0 1.2rem;
    }

    .section-tag span {
      background: var(--bs-primary);
      color: white;
      font-size: 0.75rem;
      font-weight: 600;
      padding: 0.35rem 1.5rem;
      border-radius: 40px;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 10px rgba(var(--bs-primary-rgb),0.3);
      text-align: center;
      white-space: nowrap;
      min-width: 110px;
    }

    .section-tag hr {
      flex: 1;
      border: none;
      height: 2px;
      margin: 0;
    }

    .section-tag hr:first-child {
      background: linear-gradient(90deg, transparent, var(--bs-primary));
    }

    .section-tag hr:last-child {
      background: linear-gradient(90deg, var(--bs-primary), transparent);
    }

    /* form fields */
    .form-control, .form-check-input {
      /* border-radius: 18px !important; */

      padding: 0.7rem 1.2rem;
    }
   
    .form-label {
      font-weight: 600;
      font-size: 0.8rem;
      display: flex;
      align-items: center;
      gap: 5px;
      margin-bottom: 0.3rem;
    }
    .form-label::before {
      content: "✦";
      color: var(--bs-primary);
      font-size: 1rem;
    }

    /* signup button */
    .btn-signup-flow {
      background: linear-gradient(115deg, var(--bs-primary) 0%, #0b8f80 120%);
      border: none;
      border-radius: 40px !important;
      padding: 0.9rem 1.8rem;
      font-weight: 700;
      font-size: 1.1rem;
      letter-spacing: 0.8px;
      color: white;
      box-shadow: 0 16px 30px -12px #0F766E;
      transition: 0.25s;
      width: 100%;
      text-transform: uppercase;
      margin-top: 1.5rem;
    }
    .btn-signup-flow:hover {
      background: linear-gradient(115deg, #095c55 0%, #0F766E 100%);
      box-shadow: 0 22px 35px -12px #0b5e57;
      transform: translateY(-3px);
    }

    /* sign in link */
    .signin-strap-flow {
      text-align: center;
      margin: 1.2rem 0 0.5rem 0;
    }
    .signin-strap-flow a {
      background: white;
      padding: 0.4rem 1.8rem;
      border-radius: 60px;
      color: var(--bs-primary);
      font-weight: 600;
      text-decoration: none;
      border: 1px solid rgba(15,118,110,0.3);
      transition: 0.15s;
      display: inline-block;
      font-size: 0.9rem;
    }
    .signin-strap-flow a:hover {
      background: var(--bs-primary);
      color: white;
      border-color: var(--bs-primary);
    }

    /* form container */
    .form-container {
      width: 100%;
    }
    

    /* terms checkbox */
    .form-check-input {
      margin-top: 0.2rem;
    }
    .invalid-feedback {
      font-size: 0.75rem;
    }

    /* mobile fine-tune */
    @media (max-width: 480px) {
      .card-body.p-5 { padding: 1.5rem !important; }
      .section-tag span { 
        min-width: 90px;
        padding: 0.25rem 1rem;
        font-size: 0.7rem;
      }
    }
  </style>
</head>
<body data-bs-theme="light">
  <div class="container d-flex align-items-center justify-content-center min-vh-100">
    <!-- unique card with same design as register page -->
    <div class="card unique-card" style="max-width:460px; width:100%;">
      <div class="card-body p-4 p-xl-5">

        <!-- top content with artistic logo (matching register page) -->
        <div class="text-center mb-3">
          <div class="logo-wrapper">
            <img src="{{ asset('public/images/logo.jpg') }}" alt="logo">
          </div>
          <h1 class="unique-heading h4 mt-3">Welcome back</h1>
          <p class="text-muted small" style="margin-top: -0.2rem;">sign in to your account</p>
        </div>

        <!-- optional decorative section tag (just for visual consistency) -->
        <div class="section-tag">
          <hr>
          <span>✦ SIGN IN ✦</span>
          <hr>
        </div>

        <!-- alerts (unchanged) -->
        @if(session('success'))
          <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger mb-3">{{ session('error') }}</div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger mb-3" style="display: none;">
            <ul class="mb-0 ps-3">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- login form (same action & method, same flow) -->
        <div class="form-container">
          <form action="{{ route('manager.login.submit') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input id="email" name="email" type="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Email"
                value="{{ old('email') }}"
                required autofocus>
              <div class="invalid-feedback">
                @error('email'){{ $message }}@else Please enter a valid email. @enderror
              </div>
            </div>

            <!-- <div class="mb-3">
              <label for="password" class="form-label">
                <span>Password</span>
               
              </label>
              <div class="input-group">
          <input id="password" name="password" type="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Password"
            required minlength="6">

          {{-- In the button --}}
      <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
          <i id="eyeIcon" class="bi bi-eye"></i>
      </button>
        </div>

        <div class="invalid-feedback">
          @error('password'){{ $message }}@else Please provide a password (min 6 characters). @enderror
        </div>
              <div class="invalid-feedback">
                @error('password'){{ $message }}@else Please provide a password (min 6 characters). @enderror
              </div>
            </div> -->
            <div class="mb-3">
  <label for="password" class="form-label">Password</label>

  <div class="input-group has-validation">
    <input id="password" name="password" type="password"
      class="form-control @error('password') is-invalid @enderror"
      placeholder="Password"
      required minlength="6">

    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
      <i id="eyeIcon" class="bi bi-eye"></i>
    </button>

    <!-- ✅ IMPORTANT: inside input-group -->
    <div class="invalid-feedback">
      @error('password')
        {{ $message }}
      @else
        Please provide a password (min 6 characters).
      @enderror
    </div>
  </div>
</div>

            <div class="d-flex justify-content-between align-items-center mb-3">
              <!-- <div class="form-check">
                <input id="remember" name="remember" class="" type="checkbox" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Remember me</label>
              </div> -->
            </div>

            <!-- SIGN IN BUTTON with same style as register page -->
            <button class="btn btn-primary w-100" type="submit">
              SIGN IN
            </button>
          </form>

          <!-- SIGN UP LINK with same style as register page -->
          <div class="signin-strap-flow">
            <a href="{{ route('manager.register') }}">Don't have an account? Sign up</a>
          </div>
        </div>

      </div> <!-- card-body -->
    </div> <!-- card -->
  </div> <!-- container -->

  <script src="{{ asset('js/main.js') }}" type="module"></script>
  <script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>
</body>
</html>