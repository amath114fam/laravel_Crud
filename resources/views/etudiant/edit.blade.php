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
        <h3 class="text-info text-center mb-3">Edit d'étudiant</h3>
        <form action="{{route('etudiant.update',$etudiant->id)}}" class="row" method="Post">
            @csrf
            @method('PUT')
            <div class="col-12">
                <input type="hidden" class="form-control" name="id" value="{{$etudiant->id}}">
            </div>
            <div class="col-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="{{$etudiant->nom}}">
            </div>
            <div class="col-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="{{$etudiant->prenom}}">
            </div>
            <div class="col-12 text-center my-3">
                <button type="submit" class="btn btn-success">Modifier</button>
            </div>
        </form>
    </div>
</body>
</html>