<meta charset="UTF-8" />
<title>@yield('title')</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon_io/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('public/images/logo.jpg') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon_io/favicon-16x16.png') }}">
<link rel="manifest" href="{{ asset('images/favicon_io/site.webmanifest') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

<link rel="stylesheet" href="{{ asset('public/css/main.css') }}">
<link rel="stylesheet" href="{{ asset('public/css/manager.css') }}">

<!-- Global Loader with Company Logo - Using Site Theme Colors -->
<!-- <div id="global-loader" style="display: none; position: fixed; inset: 0; z-index: 99999; background-color: #ffffff; display: flex; flex-direction: column; align-items: center; justify-content: center; opacity: 1; visibility: visible; transition: opacity 0.5s ease-out, visibility 0.5s ease-out; overflow: hidden;">
  
  <style>
    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    @keyframes spinReverse {
      from { transform: rotate(360deg); }
      to { transform: rotate(0deg); }
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.6; }
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
    }

    @keyframes slideInDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes progressShimmer {
      0% {
        transform: translateX(-100%);
      }
      100% {
        transform: translateX(400%);
      }
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .loader-container {
      animation: float 3s ease-in-out infinite;
      position: relative;
      z-index: 10;
      text-align: center;
    }

    .spinner-outer {
      animation: spin 2.5s linear infinite;
    }

    .spinner-inner {
      animation: spinReverse 3.5s linear infinite;
    }

    .logo-wrapper {
      animation: slideInDown 0.8s ease-out 0.1s both;
    }

    .loader-text {
      animation: slideInDown 0.8s ease-out 0.3s both;
    }

    .loader-subtext {
      animation: slideInUp 0.8s ease-out 0.5s both;
    }

    .dot {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: #0F766E; /* Primary color */
      margin: 0 4px;
      animation: pulse 1.4s ease-in-out infinite;
    }

    .dot:nth-child(2) {
      animation-delay: 0.2s;
    }

    .dot:nth-child(3) {
      animation-delay: 0.4s;
    }

    .progress-bar-container {
      animation: slideInUp 0.8s ease-out 0.7s both;
      width: 180px;
      height: 3px;
      background: #e0f0ee; /* Light primary tint */
      border-radius: 3px;
      margin: 0 auto 1.5rem;
      overflow: hidden;
      position: relative;
    }

    .progress-bar-shimmer {
      height: 100%;
      background: linear-gradient(90deg, transparent, #0F766E, #0891B2, transparent);
      background-size: 200% 100%;
      animation: progressShimmer 1.5s ease-in-out infinite, gradientShift 3s ease infinite;
      width: 60%;
      position: absolute;
      top: 0;
      left: 0;
    }

    /* Loading text with gradient */
    .loading-text {
      background: linear-gradient(90deg, #0F766E, #0891B2, #0F766E);
      background-size: 200% auto;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: gradientShift 3s ease infinite;
      font-weight: 700;
    }

    /* Optional: Add a subtle glow effect */
    .spinner-outer circle:last-child,
    .spinner-inner circle {
      filter: drop-shadow(0 0 4px rgba(15, 118, 110, 0.5));
    }
  </style> -->

  <!-- Main Container -->
  <!-- <div class="loader-container">
    
    <div style="position: relative; width: 140px; height: 140px; margin: 0 auto 2rem;">
    
      <svg class="spinner-outer" style="position: absolute; inset: 0; width: 100%; height: 100%;" viewBox="0 0 120 120">
        <circle cx="60" cy="60" r="55" fill="none" stroke="#0F766E" stroke-width="2" opacity="0.15" />
        <circle cx="60" cy="60" r="55" fill="none" stroke="#0F766E" stroke-width="3" stroke-dasharray="172" stroke-dashoffset="43" stroke-linecap="round" />
      </svg>

      
      <svg class="spinner-inner" style="position: absolute; inset: 0; width: 100%; height: 100%;" viewBox="0 0 120 120">
        <circle cx="60" cy="60" r="40" fill="none" stroke="#0891B2" stroke-width="2" opacity="0.3" stroke-dasharray="130" stroke-dashoffset="32" stroke-linecap="round" />
      </svg>

    
      <div class="logo-wrapper" style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;">
        <img src="{{ asset('public/images/logo.jpg') }}" alt="Company Logo" style="width: 60px; height: 60px; object-fit: contain; border-radius: 30% 70% 50% 50% / 30% 40% 60% 70%;">
      </div>
    </div>

   
    <p class="loader-subtext loading-text" style="margin: 0 0 1.5rem 0; font-size: 0.9rem; font-weight: 700; letter-spacing: 1.5px;">
      LOADING
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </p>

   
    <div class="progress-bar-container">
      <div class="progress-bar-shimmer"></div>
    </div>

  
    <p class="loader-subtext" style="margin: 0; font-size: 0.8rem; color: #0891B2; font-style: italic; letter-spacing: 0.5px; opacity: 0.8;">
      Preparing your experience...
    </p>
  </div> -->
</div>

<!-- <script>
  // Global Loader Functionality
  (function() {
    const loader = document.getElementById('global-loader');
    
    if (!loader) return;

    // Show loader function
    window.showLoader = function() {
      if (loader) {
        loader.style.display = 'flex';
        loader.style.opacity = '1';
        loader.style.visibility = 'visible';
      }
    };

    // Hide loader function
    window.hideLoader = function() {
      if (loader) {
        loader.style.opacity = '0';
        loader.style.visibility = 'hidden';
        setTimeout(() => {
          loader.style.display = 'none';
        }, 500);
      }
    };

    // Auto-show loader on page load/refresh
    document.addEventListener('DOMContentLoaded', function() {
      showLoader();
      
      if (document.readyState === 'complete') {
        setTimeout(() => hideLoader(), 800);
      } else {
        window.addEventListener('load', function() {
          setTimeout(() => hideLoader(), 800);
        });
      }
    });

    // Auto-show loader on form submissions
    document.addEventListener('submit', function(e) {
      if (e.target.tagName === 'FORM') {
        showLoader();
      }
    });

    // Auto-show loader on link clicks with specific classes
    document.addEventListener('click', function(e) {
      if (e.target.closest('a.loader-link') || e.target.closest('button.loader-btn')) {
        showLoader();
      }
    });

    // For AJAX/fetch requests
    const originalFetch = window.fetch;
    window.fetch = function() {
      showLoader();
      return originalFetch.apply(this, arguments)
        .finally(() => hideLoader());
    };
  })();
</script> -->

<!-- <style>
  .ti {
	color: cadetblue;
}
  </style> -->
