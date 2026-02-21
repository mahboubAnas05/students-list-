<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <h1>
        Détails stagiaire
    </h1>
    <div class="card rounded">
        <p class="p-3 border-bottom"><strong>Nom :</strong> {{$stagiaire->completedName}} </p>
        <p class="p-3 border-bottom"><strong>Genre :</strong> {{$stagiaire->gender}} </p>
        <p class="p-3 border-bottom"><strong>Date :</strong>{{$stagiaire->dateNaissance}}</p>
        <p class="p-3 border-bottom"><strong>Note :</strong> {{$stagiaire->note}} </p>
        <p class="p-3 border-bottom"><strong>Groupe :</strong> {{$stagiaire->groupe}} </p>
    </div>
    <a href="{{route('stagiaires.index')}}" class="btn btn-secondary mt-3">Retour</a>
</body>
</html>