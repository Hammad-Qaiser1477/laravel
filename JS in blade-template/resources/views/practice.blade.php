<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Responsive Layout</title>
    <link rel="stylesheet" href="css/templatestyle.css">
</head>
<body>

    <!-- Header -->
    <header>
        <h1>My Website Header</h1>
    </header>
@stack('style')
    <!-- Navigation Bar -->
    <nav>
        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/about">About</a></li>
            <li><a href="/post">Post</a></li>
            <li><a href="/js">js_template_inheritance</a></li>
        </ul>
    </nav>

    <!-- Main Content and Sidebar -->
    <main class="container">
        <article class="content">
            @hasSection('Content')
            @yield('Content')
                @else
                <h2>No Content Found</h2>
            @endif
        </article>
        <aside class="sidebar">
            <h2>Sidebar</h2>
            <p>Yahan sidebar ka content hoga.</p>
        </aside>
    </main>

    <!-- Footer -->
    <footer>
        <p>Footer Content</p>
    </footer>


    @stack('scripts')

</body>
</html>
