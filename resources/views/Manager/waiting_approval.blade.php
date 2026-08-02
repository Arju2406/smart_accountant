<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Waiting for Approval</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('public/css/main.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(145deg, #d1ebe7 0%, #bcd9d4 100%);
            font-family: 'Poppins', sans-serif;
        }

        .approval-card {
            max-width: 520px;
            width: 100%;
            background: rgba(255, 255, 255, 0.94);
            border-radius: 32px;
            border: 1px solid rgba(255,255,255,0.6);
            box-shadow: 0 30px 50px -20px rgba(15,118,110,0.45);
            padding: 42px 34px;
            text-align: center;
        }

        .approval-icon {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            margin: 0 auto 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff7ed;
            color: #f59e0b;
            font-size: 42px;
            box-shadow: 0 15px 35px rgba(245,158,11,0.22);
        }

        .approval-title {
            font-weight: 700;
            color: #0f766e;
            margin-bottom: 8px;
        }

        .approval-text {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .approval-box {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 18px;
            padding: 16px;
            text-align: left;
            margin-bottom: 24px;
        }

        .approval-box p {
            margin-bottom: 6px;
            font-size: 14px;
            color: #475569;
        }

        .btn-login {
    border-radius: 40px;
    padding: 10px 24px;
    font-weight: 600;
    min-width: 170px;
}
        .approval-box strong {
            color: #0f172a;
        }

        .btn-login {
            border-radius: 40px;
            padding: 10px 24px;
            font-weight: 600;
        }

        .pulse-dot {
            width: 10px;
            height: 10px;
            background: #f59e0b;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
            animation: pulse 1.3s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(245,158,11,0.6); }
            70% { box-shadow: 0 0 0 10px rgba(245,158,11,0); }
            100% { box-shadow: 0 0 0 0 rgba(245,158,11,0); }
        }
    </style>
</head>
<body>
    <div class="container d-flex align-items-center justify-content-center min-vh-100">
        <div class="approval-card">

            <div class="approval-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>

            <h3 class="approval-title">Waiting for Admin Approval</h3>

            <p class="approval-text">
                Hey {{ $user->name ?? 'User' }}, your registration request has been submitted successfully.
                Please wait until the admin reviews and approves your account.
            </p>

            <div class="approval-box">
                <p><strong>Name:</strong> {{ $user->name ?? '—' }}</p>
                <p><strong>Email:</strong> {{ $user->email ?? '—' }}</p>
                <p><strong>Status:</strong> <span class="pulse-dot"></span>{{ $user->admin_approval ?? 'Pending' }}</p>
            </div>

            <p class="text-muted small mb-3">
                Once approved, you can login and access your dashboard.
            </p>

            <div class="d-flex justify-content-center gap-2 flex-wrap">

    <a href="{{ route('manager.waiting.approval', $user->id) }}"
   class="btn btn-outline-warning btn-login">
    <i class="bi bi-arrow-clockwise me-1"></i> Refresh Status
</a>

    <a href="{{ route('manager.login') }}" class="btn btn-primary btn-login">
    <i class="bi bi-arrow-left me-1"></i> Back to Login
    </a>

</div>

        </div>
    </div>
</body>
</html>