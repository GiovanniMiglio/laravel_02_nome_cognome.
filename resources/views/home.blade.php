<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title>Blog Giornalistico - Homepage</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Blog Giornalistico</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Homepage</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('chi-siamo') }}">Chi siamo</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('servizi') }}">Servizi</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="bg-light py-5 text-center">
    <h1 class="display-4">Benvenuti nel nostro blog</h1>
    <p class="lead">Notizie, approfondimenti e opinioni dal mondo</p>
  </header>

  <footer class="bg-dark text-white text-center py-3">
    &copy; 2025 Blog Giornalistico
  </footer>
</body>
</html>