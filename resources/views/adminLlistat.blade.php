<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <ul>
    @foreach ($admins as $admin)
        <li>{{$admin->user}}</li>  
        <li>{{$admin->pwd}}</li>  
        <a href="{{route('admin.show', $admin)}}">Ver</a> 
        <a href="{{route('admin.edit', $admin)}}">Editar</a> 
        

    @endforeach
    
    </ul>
    <form action="{{ route('logout') }}" method="POST">
    @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>