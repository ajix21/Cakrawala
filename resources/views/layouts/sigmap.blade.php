<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'SIGMAP')</title>
@yield('head')
</head>
<body class="@yield('body-class')">
@yield('content')
@yield('scripts')
</body>
</html>
