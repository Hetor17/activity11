<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Football Passion - @yield('title')</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; display: flex; flex-direction: column; min-height: 100vh; background-color: #f4f4f4; }
        nav { background-color: #DA291C; padding: 15px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        nav a { color: white; text-decoration: none; padding: 10px 20px; margin: 0 5px; border-radius: 5px; transition: 0.3s; }
        nav a:hover { background-color: #fbe122; color: #000; }
        
        /* Active section highlight */
        nav a.active { background-color: #000; color: #fff; font-weight: bold; }
        
        main { flex: 1; padding: 40px; text-align: center; }
        footer { background-color: #111; color: #fff; text-align: center; padding: 20px; font-size: 0.9em; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); max-width: 800px; margin: auto; }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('stadiums') }}" class="{{ request()->routeIs('stadiums') ? 'active' : '' }}">Stadiums</a>
        <a href="{{ route('tactics') }}" class="{{ request()->routeIs('tactics') ? 'active' : '' }}">Tactics</a>
    </nav>

    <main>
        <div class="card">
            @yield('content')
        </div>
    </main>

    <footer>
        Activity 11 - Web Application Design<br>
        Developed by: Héctor Edmundo Morgan Ravelo
    </footer>

</body>
</html>