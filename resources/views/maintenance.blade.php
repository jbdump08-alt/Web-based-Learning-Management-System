<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LMS') }} - Maintenance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        html,
        body {
            min-height: 100%;
        }

        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            place-items: center;
            background: #090b0f;
            color: #e9edf5;
            font-family: Arial, sans-serif;
        }

        .maintenance-card {
            width: min(640px, 100%);
            padding: 48px 32px;
            border: 1px solid #2a303a;
            border-radius: 16px;
            background: #15181e;
            box-shadow: 0 8px 32px rgba(0, 0, 0, .35);
            text-align: center;
        }

        .maintenance-icon {
            margin-bottom: 18px;
            color: #72aaff;
        }

        .maintenance-card h1 {
            margin-bottom: 14px;
            color: #72aaff;
        }

        .maintenance-card p {
            margin: 0 auto 24px;
            color: #aebbd0;
        }

        .maintenance-card .btn {
            border-color: #0d6efd;
            background: #0d6efd;
            color: #fff;
        }
    </style>
</head>
<body>
    <main class="maintenance-card">
        <i class="fas fa-screwdriver-wrench fa-3x maintenance-icon" aria-hidden="true"></i>
        <h1>System maintenance</h1>
        <p>The LMS is temporarily unavailable while we make improvements. Please try again later.</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn">Log out</button>
        </form>
    </main>
</body>
</html>
