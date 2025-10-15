<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title>Servizi - Blog Giornalistico</title>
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
          <li class="nav-item"><a class="nav-link active" href="{{ route('servizi') }}">Servizi</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-5">
    <h2>Articoli recenti</h2>
    <div class="row">
      @foreach ($articoli as $articolo)
        <div class="col-md-6 mb-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">{{ $articolo['titolo'] }}</h5>
              <h6 class="card-subtitle mb-2 text-muted">{{ $articolo['sottotitolo'] }}</h6>
              <p class="card-text">{{ $articolo['contenuto'] }}</p>
              <p class="text-end"><em>{{ $articolo['autore'] }}</em></p>
              <a href="{{ route('articoli', ['id' => $articolo['id']]) }}" class="btn btn-primary">Leggi di più</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <footer class="bg-dark text-white text-center py-3">
    &copy; 2025 Blog Giornalistico
  </footer>
</body>
</html>