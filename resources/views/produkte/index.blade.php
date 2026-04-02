<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alle Produkte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('produkte.index') }}">Produktverwaltung</a>
            <div>
                <a href="{{ route('produkte.index') }}" class="btn btn-outline-light btn-sm">Alle Produkte</a>
                <a href="{{ route('produkte.create') }}" class="btn btn-success btn-sm">+ Neues Produkt</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mb-4">Alle Produkte</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Preis</th>
                            <th width="220">Aktionen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produkte as $produkt)
                            <tr>
                                <td>{{ $produkt->id }}</td>
                                <td>{{ $produkt->name }}</td>
                                <td>{{ number_format($produkt->preis, 2, ',', '.') }} €</td>
                                <td>
                                    <a href="{{ route('produkte.edit', $produkt->id) }}" class="btn btn-warning btn-sm">
                                        Bearbeiten
                                    </a>

                                    <form action="{{ route('produkte.destroy', $produkt->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Wirklich löschen?')">
                                            Löschen
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Keine Produkte vorhanden.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>