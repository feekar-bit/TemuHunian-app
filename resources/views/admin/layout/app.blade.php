<!DOCTYPE html>
<html>

    <head>

        <title>Admin - TemuHunian</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="icon" href="{{ asset('asset/img/LogoTab.png') }}" type="image/png">
        <link rel="shortcut icon" href="{{ asset('asset/img/LogoTab.png') }}" type="image/png">
    </head>

    <body>

        <div class="d-flex">

            @include('admin.layout.sidebar')

            <div class="flex-grow-1 p-4">

                @yield('content')

            </div>

        </div>

    </body>

</html>