<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connect LINE Account - Children's Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5 text-center">
                        <h2 class="mb-4">Connect LINE Account</h2>

                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(Auth::user()->line_user_id)
                            <div class="mb-4">
                                <div class="alert alert-success">
                                    Your LINE account is connected!
                                </div>
                                <p>You will receive notifications about your bookings through LINE.</p>
                                
                                <form action="{{ route('line.disconnect') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        Disconnect LINE Account
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="mb-4">
                                <p>Connect your LINE account to receive booking notifications and updates.</p>
                                <a href="{{ route('line.connect') }}" class="btn btn-success">
                                    <img src="{{ asset('images/line-logo.png') }}" alt="LINE" height="20">
                                    Connect with LINE
                                </a>
                            </div>
                        @endif

                        <div class="mt-4">
                            <a href="{{ route('profile.index') }}" class="text-decoration-none">
                                ← Back to Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>