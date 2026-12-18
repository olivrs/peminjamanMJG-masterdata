<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $hal ?? 'Login' }} - Meeting Room Booking System | PT Medquest Jaya Global</title>
    <link rel="icon" href="{{ asset('assets/img/logo_medquest.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/login.css') }}?v=laravel_en_v1">
</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-card-header">
                <img src="{{ asset('assets/img/logo_medquest.png') }}" alt="PT Medquest Jaya Global">
                <h4>Meeting Room Booking System</h4>
                <p>PT Medquest Jaya Global</p>
            </div>

            <div class="auth-card-body">
                @if(session('pesan_error'))
                <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:8px 12px; margin-bottom:14px; font-size:12px;">
                    {{ session('pesan_error') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf
                    <div class="mq-form-group">
                        <label class="mq-form-label" for="username">Username</label>
                        <input id="username" type="text" name="username" class="mq-form-control" value="{{ old('username') }}" placeholder="Enter your username" required autofocus />
                    </div>

                    <div class="mq-form-group">
                        <label class="mq-form-label" for="password">Password</label>
                        <input id="password" type="password" name="password" class="mq-form-control" placeholder="Enter your password" required />
                    </div>

                    <button type="submit" class="btn-auth-submit">
                        Sign In
                    </button>
                </form>
            </div>
        </div>
    </div>

    <footer class="mq-auth-footer">
        &copy; {{ date('Y') }} PT Medquest Jaya Global &middot; Meeting Room Booking System
    </footer>

</body>
</html>
