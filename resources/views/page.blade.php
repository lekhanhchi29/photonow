<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.head')
</head>

<body>

    <div class="container-fluid">
        {{-- <div class="row"> --}}
        {{-- Navbar --}}
        @include('layouts.home.header')
        {{-- Content --}}
        @yield('content')
        {{-- Footer --}}
        @include('layouts.home.footer')
        {{-- </div> --}}
    </div>
    {{-- Js --}}
    @include('layouts.footer')
    @yield('js')
</body>

</html>