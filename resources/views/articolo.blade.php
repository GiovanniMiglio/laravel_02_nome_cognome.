<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title>{{ $articolo['titolo'] }} - Blog Giornalistico</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Blog Giornalistico</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Homepage</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('chi-siamo') }}">Chi siamo</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('servizi') }}">Servizi</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-5">
    <h2>{{ $articolo['titolo'] }}</h2>
    <h6 class="text-muted">{{ $articolo['sottotitolo'] }}</h6>
    <p class="mt-4">{{ $articolo['contenuto'] }}</p>
    <p class="text-end"><em>{{ $articolo['autore'] }}</em></p>
  </div>

  <footer class="bg-dark text-white text-center py-3">
    &copy; 2025 Blog Giornalistico
  </footer>
</body>
</html>