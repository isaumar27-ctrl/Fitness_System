<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title', 'Fitness System')</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<!-- Header -->
<header>

<h1>Fitness System</h1>

<!-- Navigation -->
<nav>
<a href="{{ route('home') }}">Home</a>

<a href="{{ route('home') }}#about">About</a>

<a href="{{ route('workouts.index') }}">Workouts</a>

<a href="{{ route('bookings.index') }}">Bookings</a>

@auth
<a href="{{ route('dashboard') }}">Dashboard</a>

<form action="{{ route('logout') }}" method="POST">
 @csrf
<button type="submit">Logout</button>
</form>
 @else
<a href="{{ route('login') }}">Login</a>

 <a href="{{ route('register') }}">Register</a>
@endauth

</nav>

</header>

<!-- Main Content -->
<main>

@yield('content')

</main>

<!-- Footer -->
<footer>

<p>&copy; {{ date('Y') }} Fitness System.All rights reserved.</p>

</footer>

</body>
</html>