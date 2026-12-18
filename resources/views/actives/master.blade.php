<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>{{$heroTitle}}</title>
</head>

<body>
    
    <div class="master-container">
        
        <div class="nav-bar">


            <a class="nav-link" href="{{ route('sys.index') }}">SysCatalogue</a>
            <a class="nav-link" href="{{ route('type_active.index') }}">Tipos de Ativo</a>
            <a class="nav-link" href="{{ route('actives.index') }}">Ativos</a>
            


        </div>
        <div class="content-container">
            <div class="title-container"><h1>{{$title}}</h1>
            <h4>{{$subTitle}}</h4>
            </div>
            <div class="content">
                @yield('content')
            </div>
            
        </div>

    </div>
</body>



</html>
