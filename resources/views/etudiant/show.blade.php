<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <div class="container py-5">
        <div class="card" style="width: 18rem;">
            <img src="{{ asset('storage/' . $etudiant->image) }}" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title fw-bold">Id : {{$etudiant->id}}</h5>
                <h5 class="card-title fw-bold">Nom : {{$etudiant->nom}}</h5>
                <h5 class="card-title fw-bold">Prénom : {{$etudiant->prenom}}</h5>
            </div>
        </div>
    </div>
</body>
</html>