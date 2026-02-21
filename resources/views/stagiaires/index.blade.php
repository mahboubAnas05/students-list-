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
    <h1>Liste des stagiaires</h1>
    @session('success')
        <p class="alert alert-success">{{session('success')}}</p>
    @endsession
    <a href="{{route('stagiaires.create')}}" class="btn btn-primary">
        Ajouter
    </a>
    <table class="table table-scripted table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Genre</th>
                <th>Note</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stagiaires as $stagiaire)
            <tr>
                <td>{{$stagiaire->id}}</td>
                <td>{{$stagiaire->completedName}}</td>
                <td>{{$stagiaire->gender}}</td>
                <td>{{$stagiaire->note}}</td>
                <td>
                                                        {{-- hadi equivalant dial compact  ['stagiaire' //"hadi l stagiaire wa7d"// => "$stagiaire->id"] --}}
                    <a href="{{route('stagiaires.show', ['stagiaire' => "$stagiaire->id"])}}" class="btn btn-info">Afficher</a>
                    <a href="{{route('stagiaires.edit', ['stagiaire' => "$stagiaire->id"])}}" class="btn btn-warning">Modifier</a>
                    <form onsubmit="return confirm('suppression ?')" action="{{route('stagiaires.destroy', ['stagiaire' => $stagiaire->id])}}" method="post" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr> 
            @endforeach
        </tbody>
    </table>
</body>
</html>
