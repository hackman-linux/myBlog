<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>@yield('title')</title>
    </head>
    <body>
        {{-- <x-navbar/> --}}
        <main>
            @yield('content')
        </main>
        {{-- <x-footer/> --}}
    </body>
    </html>