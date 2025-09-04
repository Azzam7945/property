<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>RBS-Property | @yield('title','')</title>
    @include('admin.includes.head')
</head>
<body>

    @include('admin.includes.loader')


    @include('admin.includes.navbar')
    @include('admin.includes.sidebar')
@include('admin.includes.switcher')


        @yield('content')
        @stack('modals')
    @include('admin.includes.scripts')


    @include('admin.includes.footer')
    </div>
</body>
</html>
