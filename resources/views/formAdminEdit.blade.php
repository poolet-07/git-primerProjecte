<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FormAdminEdit</title>
</head>
<body>
    <form action="{{route('admin.update', $admin->id)}}" method="post">
    @csrf
    @method('PUT')
    User:
    <input type="text" name="user" value="{{$admin->user}}">
    <br>
    Password:
    <input type="password" name="pwd">

    <input type="submit" value="Enviar">
</form>
    <a href="{{route('menu')}}">Menu2</a>    
</body>
</html>