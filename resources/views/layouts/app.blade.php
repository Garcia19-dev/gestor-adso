<!doctype html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>@yield('title', 'App')</title>
<style>
body{font-family:system-ui,Segoe UI,Robot,Arial;margin:2rem;}
.danger{color: #b000b0;}
table{border-collapse:collapse: width: 100%}
th,td{border-bottom:1px solod #0bf62aff; padding:.5rem .75rem}
</style>
</head>
<body>
    <a href="{{route('aprendices.index')}}">Aprendices</a>
    @if(session('ok'))
    <div style="background:#e6ffed; padding: .5rem; margin: .5rem 0">{{session('ok')}}</div>
    @endif
    @yield('content')
</body>
</html>
    