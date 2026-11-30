
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Membership Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            color: #202c3a;
        }

        .navbar {
            background: #173b60;
        }

        .card {
            border: 0;
            box-shadow: 0 2px 15px #15314b12;
            border-radius: 12px;
        }

        .table th {
            color: #476077;
            font-size: .85rem;
        }

        .btn-primary {
            background: #185a91;
        }

        .page-title {
            font-weight: 700;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold"
           href="{{ auth()->check() ? route('dashboard') : route('login') }}">
            Membership Manager
        </a>

        @auth
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menu"
                    aria-controls="menu"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">

                <div class="navbar-nav me-auto">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        Dashboard
                    </a>

                    <a class="nav-link" href="{{ route('members.index') }}">
                        Members
                    </a>

                    <a class="nav-link" href="{{ route('categories.index') }}">
                        Categories
                    </a>

                    <a class="nav-link" href="{{ route('levels.index') }}">
                        Levels
                    </a>

                    <a class="nav-link" href="{{ route('transactions.index') }}">
                        Transactions
                    </a>

                    <a class="nav-link" href="{{ route('payments.index') }}">
                        Payments
                    </a>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>

            </div>
        @endauth

    </div>
</nav>

<main class="container pb-5">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
