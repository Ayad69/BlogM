@php use Illuminate\Support\Facades\Auth; @endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>


<form action="/blogs" method="post">
    <label for="">Titre du blog</label>
    <input type="text" name="titre">

    <label for="">Texte</label>
    <input type="text" name="text">

    <select>
        @foreach($themes as $t)
            <p></p>
            <option name="theme_id" value="{{$t->id}}">{{$t->libTheme}} </option>
        @endforeach

    </select>
    @php
        $user = Auth::user();
    @endphp
    <input type="hidden" value="{{$user->id}}" name="blogueur_id">

    <button type="submit">Envoyer</button>
</form>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
</body>
</html>
