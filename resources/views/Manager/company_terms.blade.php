<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management · About Us</title>
    <!-- Bootstrap 5 + your color #c44242 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --site-primary: #c44242;
            --site-primary-light: #d67676;
            --site-primary-dark: #9e3535;
        }

        .bg-primary { background-color: var(--site-primary) !important; }
        .btn-primary { background-color: var(--site-primary); border-color: var(--site-primary); }
        .btn-primary:hover { background-color: var(--site-primary-dark); border-color: var(--site-primary-dark); }
        .text-primary { color: var(--site-primary) !important; }
        .link-primary { color: var(--site-primary); }
        .link-primary:hover { color: var(--site-primary-dark); }
        .border-primary { border-color: var(--site-primary) !important; }
        .outline-primary { outline: 2px solid var(--site-primary); }

        .card {
            border: none;
            border-radius: 1.5rem;
            overflow: hidden;
            transition: all 0.2s ease;
        }
        .card-header {
            border-bottom: 0;
            padding: 1.5rem 1.8rem;
            background: #0f766e;
        }
        .card-header h3 {
            font-weight: 600;
            letter-spacing: -0.02em;
            font-size: calc(1.4rem + 0.6vw);
        }
        .card-body {
            padding: 2rem 2rem;
            background-color: #ffffff;
        }

        h5 {
            color: #2c2c2c;
            font-weight: 600;
            margin-top: 1.8rem;
            margin-bottom: 0.75rem;
            font-size: 1.2rem;
            padding-left: 1rem;
            transition: 0.1s;
        }
        h5:first-of-type { margin-top: 0.5rem; }
        p {
            color: #3f3f3f;
            line-height: 1.6;
            margin-bottom: 1.2rem;
            font-size: 1rem;
        }
        strong { color: #1f1f1f; font-weight: 600; }

        @media (max-width: 576px) {
            .card-header { padding: 1.2rem 1.2rem; }
            .card-body { padding: 1.5rem 1.2rem; }
            h5 { font-size: 1.1rem; padding-left: 0.8rem; border-left-width: 4px; }
            p { font-size: 0.95rem; line-height: 1.5; }
            .container { padding-left: 12px; padding-right: 12px; }
        }

        @media (max-width: 380px) { .card-header h3 { font-size: 1.6rem; } }

        .divider-accent {
            height: 2px;
            background: linear-gradient(90deg, #0f766e, transparent);
            width: 100%;
            margin: 1.8rem 0 0.8rem 0;
            opacity: 0.25;
        }
    </style>
</head>
<body class="bg-light" style="font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-12">

            <div class="card shadow-lg border-0">
                <div class="card-header text-white">
                    <div class="text-center mb-3">
    <img src="{{ asset('public/images/logo.jpg') }}" 
         alt="Company Logo"
         style="height:60px; width:auto; border-radius:10px; background:#fff; padding:5px;">
</div>
                    <h3 class="mb-0 d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-info-circle me-2" viewBox="0 0 16 16" style="opacity:0.9;">
                            <path d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
                            <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 .875-.252 1.03-.598l.088-.416c.07-.326.192-.446.435-.446.176 0 .345.105.345.316 0 .176-.105.317-.288.446l-.088.416c-.194.897.105 1.319.808 1.319.545 0 .875-.252 1.03-.598l.088-.416c.07-.326.192-.446.435-.446.176 0 .345.105.345.316 0 .176-.105.317-.288.446l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 .875-.252 1.03-.598l.088-.416c.07-.326.192-.446.435-.446.176 0 .345.105.345.316 0 .176-.105.317-.288.446l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 .875-.252 1.03-.598l.088-.416c.07-.326.192-.446.435-.446.176 0 .345.105.345.316 0 .176-.105.317-.288.446z"/>
                        </svg>
                        Terms and conditions
                    </h3>
                </div>

                <div class="card-body">
                    {!! $terms ?? '<p>No Terms and conditions content available.</p>' !!}
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>