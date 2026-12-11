@php use App\Models\TypeUser;use App\Services\ThemeService; @endphp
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
@php
    $themes = ThemeService::allThemes();
    $typeUser = TypeUser::all();
@endphp
@foreach($themes as $t)
    <h1>{{$t->libTheme}}</h1>
@endforeach

<form action="/themes" method="post">
    <label for="">Libellé du Theme</label>
    <input type="text" name="libTheme">
    <button>Envoyer</button>
</form>

@foreach($typeUser as $type)
    <p>{{$type->id}} {{$type->libTypeUser}}</p>
@endforeach
</body>
</html>
