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
    <h1>Ajouter stagiaire</h1>
    @session('success')
        <p class="alert alert-success">{{session('success')}}</p>
    @endsession
    <form action="{{ route('stagiaires.store')}}" method="post">
        @csrf
        @include('form')
    </form>
</body>
</html>