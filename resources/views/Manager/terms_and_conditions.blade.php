<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management · Terms & Conditions</title>
    <!-- Bootstrap 5 + your color #c44242 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* your site colour: #c44242 – applied as primary */
        :root {
            --site-primary: #c44242;
            --site-primary-light: #d67676;
            --site-primary-dark: #9e3535;
        }

        /* custom overrides & modern touches */
        .bg-primary {
            background-color: var(--site-primary) !important;
        }
        .btn-primary {
            background-color: var(--site-primary);
            border-color: var(--site-primary);
        }
        .btn-primary:hover {
            background-color: var(--site-primary-dark);
            border-color: var(--site-primary-dark);
        }
        .text-primary {
            color: var(--site-primary) !important;
        }
        .link-primary {
            color: var(--site-primary);
        }
        .link-primary:hover {
            color: var(--site-primary-dark);
        }
        .border-primary {
            border-color: var(--site-primary) !important;
        }
        .outline-primary {
            outline: 2px solid var(--site-primary);
        }

        /* card elegance */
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

        /* typography & spacing */
        h5 {
            color: #2c2c2c;
            font-weight: 600;
            margin-top: 1.8rem;
            margin-bottom: 0.75rem;
            font-size: 1.2rem;
            padding-left: 1rem;
            transition: 0.1s;
        }
        h5:first-of-type {
            margin-top: 0.5rem;
        }
        p {
            color: #3f3f3f;
            line-height: 1.6;
            margin-bottom: 1.2rem;
            font-size: 1rem;
        }

        /* soft accent for strong text */
        strong {
            color: #1f1f1f;
            font-weight: 600;
        }

        /* mobile first fine‑tuning */
        @media (max-width: 576px) {
            .card-header {
                padding: 1.2rem 1.2rem;
            }
            .card-body {
                padding: 1.5rem 1.2rem;
            }
            h5 {
                font-size: 1.1rem;
                padding-left: 0.8rem;
                border-left-width: 4px;
            }
            p {
                font-size: 0.95rem;
                line-height: 1.5;
            }
            .container {
                padding-left: 12px;
                padding-right: 12px;
            }
        }

        /* extra small devices */
        @media (max-width: 380px) {
            .card-header h3 {
                font-size: 1.6rem;
            }
        }

        /* divider line as subtle accent */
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
        <div class="col-lg-8 col-md-10 col-12">   <!-- col-12 added for tiny screens -->

            <!-- main card with shadow and hover refinement -->
            <div class="card shadow-lg border-0">
                <div class="card-header text-white">
                    <h3 class="mb-0 d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-brush me-2" viewBox="0 0 16 16" style="opacity:0.9;">
                            <path d="M15.825.12a.5.5 0 0 1 .132.584c-1.53 3.43-4.743 8.17-7.095 10.64a6.1 6.1 0 0 1-2.373 1.534c-.018.227-.06.538-.16.868-.213.722-.647 1.335-1.238 1.733-.735.495-1.63.76-2.556.76-.633 0-1.247-.135-1.794-.393-.543-.257-1.003-.64-1.317-1.113-.313-.473-.48-1.028-.48-1.61 0-.582.167-1.137.48-1.61.314-.473.774-.856 1.317-1.113.547-.258 1.16-.393 1.794-.393.424 0 .84.064 1.235.182.286.086.555.206.8.35 1.198-.91 2.38-2.188 3.46-3.557 2.308-2.92 4.7-7.3 5.882-10.56a.5.5 0 0 1 .58-.344l.003.001.002.001.478.095zM4.756 9.283c.31.278.574.608.756.972.18.36.277.752.277 1.155 0 .832-.366 1.584-.962 2.066-.579.468-1.353.724-2.164.724-.444 0-.87-.076-1.24-.219-.37-.144-.683-.362-.9-.619-.217-.258-.35-.57-.35-.892 0-.322.133-.634.35-.892.217-.257.53-.475.9-.619.37-.143.796-.219 1.24-.219.22 0 .44.023.656.07.143.03.286.072.426.126.402-.386.836-.74 1.29-1.056l.37-.26z"/>
                        </svg>
                        Terms & Conditions
                    </h3>
                </div>

                <!-- <div class="card-body"> -->
                {!! $terms !!}
<!-- </div> -->
            </div>
        </div>
    </div>
</div>

<!-- optional bootstrap js (not needed for layout) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>