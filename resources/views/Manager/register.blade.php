<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Sign up · Employee Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- favicon -->
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('public/images/logo.jpg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('public/images/logo.jpg') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('public/images/logo.jpg') }}">
  <link rel="manifest" href="{{ asset('images/favicon_io/site.webmanifest') }}">

  <!-- main.css (your base) -->
  <link rel="stylesheet" href="{{ asset('public/css/main.css') }}">
  <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">

  <style>
    .form-select:focus {
      border-color: #0F766E;
      outline: 0;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 18px;
      color: #6b7280;
    }

    .toggle-password:hover {
      color: #0F766E;
    }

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

    .form-control, .form-check-input {
      border-radius: 18px;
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

    .form-container {
      width: 100%;
    }

    .form-check-input {
      margin-top: 0.2rem;
    }

    .invalid-feedback {
      font-size: 0.75rem;
      display: none;
    }

    .is-invalid {
      border-color: #dc3545 !important;
    }

    .show-error {
      display: block !important;
    }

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
  <div class="container d-flex align-items-center justify-content-center py-5" style="min-height:100vh;">
    <div class="card unique-card" style="max-width:520px; width:100%;">
      <div class="card-body p-5">

        <div class="text-center mb-2">
          <div class="logo-wrapper">
            <img src="{{ asset('public/images/logo.jpg') }}" alt="logo">
          </div>
          <h1 class="unique-heading h4 mt-2">Create account</h1>
          <p class="text-muted small" style="margin-top: -0.2rem;">Join the team · Manage employees</p>
        </div>

        @if(session('reject_reason'))
<div class="alert alert-danger">
    <strong>Application Rejected:</strong><br>
    {{ session('reject_reason') }}
</div>
@endif

        @if(session('error'))
          <div class="alert alert-danger mb-3">{{ session('error') }}</div>
        @endif

        <div class="form-container">
          <form id="registerForm" action="{{ route('manager.register.submit') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf

            <div class="section-tag">
              <hr>
              <span>Company Details</span>
              <hr>
            </div>

            <div class="mb-3">
              <label for="name" class="form-label">Company Name <span class="text-danger">*</span></label>
              <input id="name" name="name" type="text"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="company Name" value="{{ old('name') }}">
              <div class="invalid-feedback">@error('name'){{ $message }}@else Please enter company name. @enderror</div>
            </div>

            <div class="mb-3">
              <label class="form-label">
                Mobile Number <span class="text-danger">*</span>
              </label>

              <div class="input-group">
                <select id="mobile_country_id" name="mobile_country_id"
                  class="form-select border-end-0 @error('mobile_country_id') is-invalid @enderror"
                  style="max-width: 90px; border-radius: 18px 0 0 18px;">
                  <option value="">Code</option>
                  @foreach($countries as $country)
                  <option value="{{ $country->id }}"
                    data-min="{{ $country->min_digit }}"
                    data-max="{{ $country->max_digit }}"
                    {{ old('mobile_country_id') == $country->id ? 'selected' : '' }}>
                    {{ $country->phonecode }}
                </option>
                @endforeach
                
                </select>

                <input id="mobile" name="mobile" type="tel"
                  class="form-control border-start-0 @error('mobile') is-invalid @enderror"
                  style="border-radius: 0 18px 18px 0;"
                  placeholder="Mobile Number"
                  value="{{ old('mobile') }}">
              </div>

              <div class="invalid-feedback country-error">
                @error('mobile_country_id'){{ $message }}@else Please select country code. @enderror
              </div>

              <div class="invalid-feedback mobile-error">
                @error('mobile'){{ $message }}@else Enter valid mobile number. @enderror
              </div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
              <input id="email" name="email" type="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Email" value="{{ old('email') }}">
              <div class="invalid-feedback">@error('email'){{ $message }}@else Valid email required. @enderror</div>
            </div>
            <!-- <div class="mb-3">
    <label for="address" class="form-label">
        Company Address <span class="text-danger">*</span>
    </label>

    <textarea
        id="address"
        name="address"
        rows="3"
        class="form-control @error('address') is-invalid @enderror"
        placeholder="Enter company address">{{ old('address') }}</textarea>

    <div class="invalid-feedback">
        @error('address')
            {{ $message }}
        @else
            Please enter company address.
        @enderror
    </div>
</div> -->

           <div class="row g-3">

    <div class="col-md-6">
        <label for="company_country" class="form-label">
            Company Country <span class="text-danger">*</span>
        </label>

        <select id="company_country"
                name="company_country"
                class="form-control @error('company_country') is-invalid @enderror">
            <option value="">Select Country</option>

            @foreach($currencies as $currency)
                <option value="{{ $currency->id }}"
                    {{ old('company_country') == $currency->id ? 'selected' : '' }}>
                    {{ $currency->country_name }}
                </option>
            @endforeach
        </select>

        <div class="invalid-feedback">
            @error('company_country')
                {{ $message }}
            @else
                Please select country.
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <label for="company_currency" class="form-label">
            Company Currency <span class="text-danger">*</span>
        </label>

        <select id="company_currency"
                name="company_currency"
                class="form-control @error('company_currency') is-invalid @enderror">
            <option value="">Select Currency</option>

            @foreach($currencies as $currency)
                <option value="{{ $currency->id }}"
                    {{ old('company_currency') == $currency->id ? 'selected' : '' }}>
                    {{ $currency->code }} ({{ $currency->symbol }})
                </option>
            @endforeach
        </select>

        <div class="invalid-feedback">
            @error('company_currency')
                {{ $message }}
            @else
                Please select currency.
            @enderror
        </div>
    </div>

</div>

            <div class="row g-3 mb-3">
              <div class="col-6">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <div class="position-relative">
                  <input id="password" name="password" type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="password">
                  <i class="ti ti-eye toggle-password" data-target="password"></i>
                </div>
                <div class="invalid-feedback">@error('password'){{ $message }}@else Password must be at least 6 characters. @enderror</div>
              </div>

              <div class="col-6">
                <label for="password_confirmation" class="form-label">Confirm <span class="text-danger">*</span></label>
                <div class="position-relative">
                  <input id="password_confirmation" name="password_confirmation" type="password"
                    class="form-control"
                    placeholder="confirm password">
                  <i class="ti ti-eye toggle-password" data-target="password_confirmation"></i>
                </div>
                <div class="invalid-feedback">Passwords must match.</div>
              </div>
            </div>
            <div class="section-tag">
    <hr>
    <span>Invoice Details</span>
    <hr>
</div>

<div class="row g-3">

    <!-- <div class="col-md-4">
        <label class="form-label">Door No</label>
        <input id="door_no" type="text" name="door_no" class="form-control"
            value="{{ old('door_no') }}">
            <div class="invalid-feedback"></div>
    </div> -->

    <div class="col-md-12">
        <label class="form-label">Address Line 1</label>
        <input id="address_line_1" type="text" name="address_line_1" class="form-control"
            value="{{ old('address_line_1') }}">
            <div class="invalid-feedback"></div>
    </div>

    <div class="col-12">
        <label class="form-label">Address Line 2</label>
        <input id="address_line_2" type="text" name="address_line_2" class="form-control"
            value="{{ old('address_line_2') }}">
            <div class="invalid-feedback"></div>
    </div>

    <div class="col-md-4">
        <label class="form-label">Postal Code</label>
        <input id="zipcode" type="text" name="zipcode" class="form-control"
            value="{{ old('zipcode') }}">
            <div class="invalid-feedback"></div>
    </div>

    <div class="col-md-4">
        <label class="form-label">Tell/Fax No</label>
        <input id="fax_no" type="text" name="fax_no" class="form-control"
            value="{{ old('fax_no') }}">
            <div class="invalid-feedback"></div>
    </div>

    <div class="col-md-4">
        <label class="form-label">H.p No</label>
        <input id="hr_no" type="text" name="hr_no" class="form-control"
            value="{{ old('hr_no') }}">
            <div class="invalid-feedback"></div>
    </div>
</div>

            <div class="section-tag">
              <hr>
              <span>Contact Details</span>
              <hr>
            </div>

            <div class="mb-3">
              <label for="contact_name" class="form-label">Contact Name <span class="text-danger">*</span></label>
              <input id="contact_name" name="contact_name" type="text"
                class="form-control @error('contact_name') is-invalid @enderror"
                placeholder="HR or team lead" value="{{ old('contact_name') }}">
              <div class="invalid-feedback">@error('contact_name'){{ $message }}@else Enter contact name. @enderror</div>
            </div>

            <div class="mb-3">
              <label class="form-label">
                Contact Mobile <span class="text-danger">*</span>
              </label>

              <div class="input-group">
                <select id="emergency_country_id" name="emergency_country_id"
                  class="form-select border-end-0 @error('emergency_country_id') is-invalid @enderror"
                  style="max-width: 90px; border-radius: 18px 0 0 18px;" disabled>
                  @foreach($countries as $country)
                  <option value="{{ $country->id }}"
                    data-min="{{ $country->min_digit }}"
                    data-max="{{ $country->max_digit }}"
                    {{ old('emergency_country_id') == $country->id ? 'selected' : '' }}>
                    {{ $country->phonecode }}
                </option>
                 @endforeach
                 
                </select>

                <input id="contact_mobile" type="text" name="contact_mobile"
                  class="form-control border-start-0 @error('contact_mobile') is-invalid @enderror"
                  style="border-radius: 0 18px 18px 0;"
                  placeholder="Enter mobile number"
                  value="{{ old('contact_mobile') }}">
              </div>

              <div class="invalid-feedback country-error">
                @error('emergency_country_id'){{ $message }}@else Please select country code. @enderror
              </div>

              <div class="invalid-feedback mobile-error">
                @error('contact_mobile'){{ $message }}@else Enter valid contact mobile. @enderror
              </div>
            </div>

            <div class="mb-3">
    <label class="form-label">
        Emergency SOS Number <span class="text-danger">*</span>
    </label>

    <div class="input-group">
        <select id="sos_country_id"
            name="sos_country_id"
            class="form-select border-end-0 @error('sos_country_id') is-invalid @enderror"
            style="max-width: 90px; border-radius: 18px 0 0 18px;" disabled>

            @foreach($countries as $country)
                <option value="{{ $country->id }}"
                    data-min="{{ $country->min_digit }}"
                    data-max="{{ $country->max_digit }}"
                    {{ old('sos_country_id') == $country->id ? 'selected' : '' }}>
                    {{ $country->phonecode }}
                </option>
            @endforeach

        </select>

        <input id="emergency_sos_number"
            type="text"
            name="emergency_sos_number"
            class="form-control border-start-0 @error('emergency_sos_number') is-invalid @enderror"
            style="border-radius: 0 18px 18px 0;"
            placeholder="Enter SOS number"
            value="{{ old('emergency_sos_number') }}">
    </div>

    <div class="invalid-feedback country-error">
        @error('sos_country_id')
            {{ $message }}
        @else
            Please select country code.
        @enderror
    </div>

    <div class="invalid-feedback mobile-error">
        @error('emergency_sos_number')
            {{ $message }}
        @else
            Enter valid SOS number.
        @enderror
    </div>
</div>

            <div class="section-tag">
              <hr>
              <span>Company Info</span>
              <hr>
            </div>

            <div class="mb-3">
              <label for="company_website" class="form-label">Company Website</label>
              <input id="company_website" name="company_website" type="url"
                class="form-control @error('company_website') is-invalid @enderror"
                placeholder="https://yourcompany.com" value="{{ old('company_website') }}">
              <div class="invalid-feedback">@error('company_website'){{ $message }}@else Valid URL expected. @enderror</div>
            </div>

            <div class="mb-3">
              <label for="instagram_link" class="form-label">Instagram Link</label>
              <input id="instagram_link" name="instagram_link" type="url"
                class="form-control @error('instagram_link') is-invalid @enderror"
                placeholder="https://instagram.com/yourhandle" value="{{ old('instagram_link') }}">
              <div class="invalid-feedback">@error('instagram_link'){{ $message }}@else Valid URL expected. @enderror</div>
            </div>

            <div class="mb-3">
              <label for="youtube_link" class="form-label">YouTube Link</label>
              <input id="youtube_link" name="youtube_link" type="url"
                class="form-control @error('youtube_link') is-invalid @enderror"
                placeholder="https://youtube.com/@channel" value="{{ old('youtube_link') }}">
              <div class="invalid-feedback">@error('youtube_link'){{ $message }}@else Valid URL expected. @enderror</div>
            </div>

            <!-- <div class="mb-3">
              <label for="company_doc" class="form-label">
                Company Document <span class="text-danger">*</span>
                <small class="text-muted fw-normal">(PDF/JPG/PNG, max 5MB)</small>
              </label>
              <input id="company_doc" name="company_doc" type="file"
                class="form-control @error('company_doc') is-invalid @enderror"
                accept=".pdf,.jpg,.jpeg,.png">
              <div class="invalid-feedback">@error('company_doc'){{ $message }}@else Please upload document. @enderror</div>
            </div> -->
            <div class="mb-3">
              <label for="company_doc" class="form-label">
                  Company Document <span class="text-danger">*</span>
                  <small class="text-muted fw-normal">(PDF/JPG/PNG, max 5MB)</small>
              </label>

              <input id="company_doc"
                    name="company_doc"
                    type="file"
                    class="form-control @error('company_doc') is-invalid @enderror"
                    accept=".pdf,.jpg,.jpeg,.png">

              <div class="invalid-feedback">
                  @error('company_doc')
                      {{ $message }}
                  @else
                      Please upload document.
                  @enderror
              </div>

              @if(session('old_company_doc'))

    @php
        $oldDoc = session('old_company_doc');
        $extension = strtolower(pathinfo($oldDoc, PATHINFO_EXTENSION));
    @endphp

    <div class="mt-3 p-3 border rounded-4 bg-light">

        <div class="d-flex align-items-center justify-content-between mb-2">
            <small class="fw-semibold text-muted">
                Previously Uploaded Document
            </small>

            <a href="{{ asset('storage/' . $oldDoc) }}"
               target="_blank"
               class="btn btn-sm btn-outline-primary rounded-pill">
                <i class="bi bi-download me-1"></i>
                Open
            </a>
        </div>

              @if(in_array($extension, ['jpg', 'jpeg', 'png']))
                  <img src="{{ asset('storage/app/public/' . $oldDoc) }}"
                      class="img-fluid rounded-4 border"
                      style="max-height:250px; width:100%; object-fit:cover;">
              @elseif($extension == 'pdf')
                  <iframe src="{{ asset('storage/app/public/' . $oldDoc) }}"
                          width="100%"
                          height="300"
                          class="rounded-4 border bg-white">
                  </iframe>
              @endif

          </div>

      @endif
          </div>

            <div class="mb-3 form-check">
              <input id="terms" name="accept_terms_privacy"
                class="@error('accept_terms_privacy') is-invalid @enderror"
                type="checkbox"
                value="1"
                {{ old('accept_terms_privacy') ? 'checked' : '' }}
                required>
              <label class="form-check-label small" for="terms">
                I agree to the <a href="{{ route('company.terms') }}" target="_blank" class="text-decoration-none">
                  Terms and Privacy
                </a>
              </label>
              <div class="invalid-feedback">@error('accept_terms_privacy'){{ $message }}@else You must agree. @enderror</div>
            </div>

            <button class="btn btn-primary w-100" type="submit">
              SIGN UP
            </button>
          </form>

          <div class="signin-strap-flow">
            <a href="{{ route('manager.login') }}">Already registered? Sign in</a>
          </div>

        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/js/main.js') }}" type="module"></script>

  <script>
    document.querySelectorAll('.toggle-password').forEach(function(icon) {
      icon.addEventListener('click', function () {
        const input = document.getElementById(this.getAttribute('data-target'));

        if (input.type === 'password') {
          input.type = 'text';
          this.classList.remove('ti-eye');
          this.classList.add('ti-eye-off');
        } else {
          input.type = 'password';
          this.classList.remove('ti-eye-off');
          this.classList.add('ti-eye');
        }
      });
    });

    document.addEventListener('DOMContentLoaded', function () {
      const form = document.getElementById('registerForm');

      const name = document.getElementById('name');
      const mobile = document.getElementById('mobile');
      const mobileCountry = document.getElementById('mobile_country_id');
      const email = document.getElementById('email');
      const password = document.getElementById('password');
      const passwordConfirmation = document.getElementById('password_confirmation');
      const contactName = document.getElementById('contact_name');
      const contactMobile = document.getElementById('contact_mobile');
      const contactCountry = document.getElementById('emergency_country_id');
      const companyCurrency = document.getElementById('company_currency');
      const companyCountry = document.getElementById('company_country');
      const companyDoc = document.getElementById('company_doc');
      const terms = document.getElementById('terms');
      // const doorNo = document.getElementById('door_no');
      const addressLine1 = document.getElementById('address_line_1');
      const addressLine2 = document.getElementById('address_line_2');
      const zipcode = document.getElementById('zipcode');
      const faxNo = document.getElementById('fax_no');
      const hrNo = document.getElementById('hr_no');
      const sosCountry = document.getElementById('sos_country_id');
const emergencySosNumber = document.getElementById('emergency_sos_number');

      function getWrapper(input) {
    return input
        ? input.closest('.mb-3, .col-6, .col-md-4, .col-md-6, .col-md-8, .col-12')
        : null;
}

      function getDefaultErrorDiv(input) {
        const wrapper = getWrapper(input);
        return wrapper ? wrapper.querySelector('.invalid-feedback') : null;
      }

      function getCountryErrorDiv(input) {
        const wrapper = getWrapper(input);
        return wrapper ? wrapper.querySelector('.country-error') : null;
      }
      function validateEmergencySos() {

    const value = emergencySosNumber.value.trim();
    const selectedOption = sosCountry.options[sosCountry.selectedIndex];

    if (value === '') {
        clearError(sosCountry, 'country');
        showError(emergencySosNumber, 'Please enter SOS number.', 'mobile');
        return false;
    }

    if (sosCountry.value.trim() === '') {
        showError(sosCountry, 'Please select country code.', 'country');
        clearError(emergencySosNumber, 'mobile');
        return false;
    }

    const min = parseInt(selectedOption.dataset.min || 0);
    const max = parseInt(selectedOption.dataset.max || 0);

    if (!/^[0-9]+$/.test(value) || value.length < min || value.length > max) {
        showError(
            emergencySosNumber,
            `SOS number must be ${min === max ? min : min + ' to ' + max} digits.`,
            'mobile'
        );
        return false;
    }

    clearError(sosCountry, 'country');
    clearError(emergencySosNumber, 'mobile');

    return true;
}

      function getMobileErrorDiv(input) {
        const wrapper = getWrapper(input);
        return wrapper ? wrapper.querySelector('.mobile-error') : null;
      }

      function showError(input, message, errorType = 'default') {
        if (!input) return;

        input.classList.add('is-invalid');

        let errorDiv = null;

        if (errorType === 'country') {
          errorDiv = getCountryErrorDiv(input);
        } else if (errorType === 'mobile') {
          errorDiv = getMobileErrorDiv(input);
        } else {
          errorDiv = getDefaultErrorDiv(input);
        }

        if (errorDiv) {
          errorDiv.textContent = message;
          errorDiv.classList.add('show-error');
        }
      }

      function clearError(input, errorType = 'default') {
        if (!input) return;

        input.classList.remove('is-invalid');

        let errorDiv = null;

        if (errorType === 'country') {
          errorDiv = getCountryErrorDiv(input);
        } else if (errorType === 'mobile') {
          errorDiv = getMobileErrorDiv(input);
        } else {
          errorDiv = getDefaultErrorDiv(input);
        }

        if (errorDiv) {
          errorDiv.classList.remove('show-error');
        }
      }

      function scrollToFirstError() {
        const firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid) {
          firstInvalid.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
          });
          if (typeof firstInvalid.focus === 'function') {
            firstInvalid.focus({ preventScroll: true });
          }
        }
      }

      function validateName() {
        if (name.value.trim() === '') {
          showError(name, 'Please enter company name.');
          return false;
        }
        clearError(name);
        return true;
      }

      function validateMobile() {
        const value = mobile.value.trim();
        const selectedOption = mobileCountry.options[mobileCountry.selectedIndex];

        if (value === '') {
          clearError(mobileCountry, 'country');
          showError(mobile, 'Please enter mobile number.', 'mobile');
          return false;
        }

        if (mobileCountry.value.trim() === '') {
          showError(mobileCountry, 'Please select country code.', 'country');
          clearError(mobile, 'mobile');
          return false;
        }

        const min = parseInt(selectedOption.dataset.min || 0);
        const max = parseInt(selectedOption.dataset.max || 0);

        if (!/^[0-9]+$/.test(value) || value.length < min || value.length > max) {
          showError(mobile, `Mobile number must be ${min === max ? min : min + ' to ' + max} digits.`, 'mobile');
          return false;
        }

        clearError(mobileCountry, 'country');
        clearError(mobile, 'mobile');
        return true;
      }
  

function validateAddressLine1() {
    if (addressLine1.value.trim() === '') {
        showError(addressLine1, 'Please enter address line 1.');
        return false;
    }
    clearError(addressLine1);
    return true;
}

function validateAddressLine2() {
    if (addressLine2.value.trim() === '') {
        showError(addressLine2, 'Please enter address line 2.');
        return false;
    }
    clearError(addressLine2);
    return true;
}

function validateZipcode() {
    if (zipcode.value.trim() === '') {
        showError(zipcode, 'Please enter zip code.');
        return false;
    }

    if (!/^[A-Za-z0-9\- ]+$/.test(zipcode.value.trim())) {
        showError(zipcode, 'Please enter a valid zip code.');
        return false;
    }

    clearError(zipcode);
    return true;
}

function validateFaxNo() {
    if (faxNo.value.trim() === '') {
        showError(faxNo, 'Please enter fax number.');
        return false;
    }

    clearError(faxNo);
    return true;
}

function validateHrNo() {
    if (hrNo.value.trim() === '') {
        showError(hrNo, 'Please enter HR number.');
        return false;
    }

    clearError(hrNo);
    return true;
} 

      function validateEmail() {
        const value = email.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (value === '') {
          showError(email, 'Please enter email address.');
          return false;
        }

        if (!emailPattern.test(value)) {
          showError(email, 'Please enter a valid email address.');
          return false;
        }

        clearError(email);
        return true;
      }

      function validatePassword() {
        if (password.value.trim() === '') {
          showError(password, 'Please enter password.');
          return false;
        }

        if (password.value.length < 6) {
          showError(password, 'Password must be at least 6 characters.');
          return false;
        }

        clearError(password);
        return true;
      }

      function validatePasswordConfirmation() {
        if (passwordConfirmation.value.trim() === '') {
          showError(passwordConfirmation, 'Please confirm password.');
          return false;
        }

        if (password.value !== passwordConfirmation.value) {
          showError(passwordConfirmation, 'Passwords must match.');
          return false;
        }

        clearError(passwordConfirmation);
        return true;
      }

      function validateContactName() {
        if (contactName.value.trim() === '') {
          showError(contactName, 'Please enter contact name.');
          return false;
        }

        clearError(contactName);
        return true;
      }

      function validateContactMobile() {
        const value = contactMobile.value.trim();
        const selectedOption = contactCountry.options[contactCountry.selectedIndex];

        if (value === '') {
          clearError(contactCountry, 'country');
          showError(contactMobile, 'Please enter contact mobile number.', 'mobile');
          return false;
        }

        if (contactCountry.value.trim() === '') {
          showError(contactCountry, 'Please select country code.', 'country');
          clearError(contactMobile, 'mobile');
          return false;
        }

        const min = parseInt(selectedOption.dataset.min || 0);
        const max = parseInt(selectedOption.dataset.max || 0);

        if (!/^[0-9]+$/.test(value) || value.length < min || value.length > max) {
          showError(contactMobile, `Contact mobile must be ${min === max ? min : min + ' to ' + max} digits.`, 'mobile');
          return false;
        }

        clearError(contactCountry, 'country');
        clearError(contactMobile, 'mobile');
        return true;
      }

      function validateCompanyCurrency() {
        if (companyCurrency.value.trim() === '') {
          showError(companyCurrency, 'Please select currency.');
          return false;
        }

        clearError(companyCurrency);
        return true;
      }

      function validateCompanyDoc() {
        const file = companyDoc.files[0];
        const hasOldCompanyDoc = "{{ session('old_company_doc') ? 'yes' : 'no' }}";

        // If rejected user already has old document, new upload is optional
        if (!file && hasOldCompanyDoc === 'yes') {
            clearError(companyDoc);
            return true;
        }

        if (!file) {
            showError(companyDoc, 'Please upload company document.');
            return false;
        }

        const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        const fileName = file.name.toLowerCase();
        const fileExtension = fileName.split('.').pop();

        if (!allowedExtensions.includes(fileExtension)) {
            showError(companyDoc, 'Only PDF, JPG, JPEG, PNG files are allowed.');
            return false;
        }

        if (file.size > 5 * 1024 * 1024) {
            showError(companyDoc, 'File size must be less than 5MB.');
            return false;
        }

        clearError(companyDoc);
        return true;
    }
    function validateCountryCurrency() {

    if (companyCountry.value === '') {
        showError(companyCountry, 'Please select country.');
        return false;
    }

    if (companyCurrency.value === '') {
        showError(companyCurrency, 'Please select currency.');
        return false;
    }

    if (companyCountry.value != companyCurrency.value) {
        showError(companyCurrency, 'Selected country and currency do not match.');
        return false;
    }

    clearError(companyCountry);
    clearError(companyCurrency);

    return true;
}

      function validateTerms() {
        if (!terms.checked) {
          showError(terms, 'You must agree.');
          return false;
        }

        clearError(terms);
        return true;
      }

      if (companyCountry && companyCurrency) {

    companyCountry.addEventListener('change', function () {
        companyCurrency.value = this.value;
        validateCompanyCurrency();
    });

}
if (companyCountry && companyCurrency) {

    if (!companyCountry.value && companyCurrency.value) {
        companyCountry.value = companyCurrency.value;
    }

}
if (mobileCountry.value) {
    contactCountry.value = mobileCountry.value;
    sosCountry.value = mobileCountry.value;
}

      mobile.addEventListener('input', function () {
          const selectedOption = mobileCountry.options[mobileCountry.selectedIndex];
          const max = parseInt(selectedOption.dataset.max || 15);
          this.value = this.value.replace(/[^0-9]/g, '').slice(0, max);
        });

        contactMobile.addEventListener('input', function () {
          const selectedOption = contactCountry.options[contactCountry.selectedIndex];
          const max = parseInt(selectedOption.dataset.max || 15);
          this.value = this.value.replace(/[^0-9]/g, '').slice(0, max);
        });

      name.addEventListener('blur', validateName);
      mobile.addEventListener('blur', validateMobile);
      // mobileCountry.addEventListener('change', validateMobile);
      mobileCountry.addEventListener('change', function () {
      contactCountry.value = this.value;
      sosCountry.value = this.value;

  validateMobile();
  validateContactMobile();
  validateEmergencySos();
});
      email.addEventListener('blur', validateEmail);
      companyCurrency.addEventListener('change', validateCompanyCurrency);
      password.addEventListener('blur', validatePassword);
      passwordConfirmation.addEventListener('blur', validatePasswordConfirmation);
      contactName.addEventListener('blur', validateContactName);
      contactMobile.addEventListener('blur', validateContactMobile);
      contactCountry.addEventListener('change', validateContactMobile);
      companyDoc.addEventListener('change', validateCompanyDoc);
      terms.addEventListener('change', validateTerms);
     
addressLine1.addEventListener('blur', validateAddressLine1);
addressLine2.addEventListener('blur', validateAddressLine2);
zipcode.addEventListener('blur', validateZipcode);
faxNo.addEventListener('blur', validateFaxNo);
hrNo.addEventListener('blur', validateHrNo);
companyCountry.addEventListener('change', validateCountryCurrency);
companyCurrency.addEventListener('change', validateCountryCurrency);
emergencySosNumber.addEventListener('blur', validateEmergencySos);
sosCountry.addEventListener('change', validateEmergencySos);

emergencySosNumber.addEventListener('input', function () {
    const selectedOption = sosCountry.options[sosCountry.selectedIndex];
    const max = parseInt(selectedOption.dataset.max || 15);

    this.value = this.value.replace(/[^0-9]/g, '').slice(0, max);
});

      form.addEventListener('submit', function (e) {
        let isValid = true;

        if (!validateName()) isValid = false;
        if (!validateMobile()) isValid = false;
        if (!validateEmail()) isValid = false;
        if (!validateCompanyCurrency()) isValid = false;
        if (!validatePassword()) isValid = false;
        if (!validatePasswordConfirmation()) isValid = false;
        if (!validateContactName()) isValid = false;
        if (!validateContactMobile()) isValid = false;
        if (!validateCompanyDoc()) isValid = false;
        if (!validateAddressLine1()) isValid = false;
        if (!validateCountryCurrency()) isValid = false;
        if (!validateAddressLine2()) isValid = false;
        if (!validateEmergencySos()) isValid = false;
        if (!validateZipcode()) isValid = false;
        if (!validateFaxNo()) isValid = false;
        if (!validateHrNo()) isValid = false;
        if (!validateTerms()) isValid = false;

        if (!isValid) {
          e.preventDefault();
          setTimeout(function () {
            scrollToFirstError();
          }, 100);
        }
      });
    });
  </script>
</body>
</html>