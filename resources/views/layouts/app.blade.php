{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <!-- CSS failu vai citu resursu iekļaušana -->
</head>
<body>
    <header>
        <nav>
            <!-- Navigācija vai citi elementi -->
        </nav>
    </header>

    <div class="container">
        @yield('content')  {{-- Šeit tiks ievietots katra skata saturs --}}
    </div>

    <footer>
        <!-- Pēdējais saturs -->
    </footer>
</body>
</html>
