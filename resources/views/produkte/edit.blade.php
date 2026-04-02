<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produkt bearbeiten</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body">
                <h1 class="h3 mb-4">Produkt bearbeiten</h1>

                <form action="{{ route('produkte.update', $produkt->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $produkt->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="preis" class="form-label">Preis</label>
                        <input type="number" step="0.01" name="preis" id="preis" class="form-control" value="{{ $produkt->preis }}" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Aktualisieren</button>
                        <a href="{{ route('produkte.index') }}" class="btn btn-secondary">Zurück</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>