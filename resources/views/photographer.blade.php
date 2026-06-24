<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.photographer.head')

</head>

<body>
    {{-- thanh menu --}}
    @include('layouts.home.header')
    {{-- Content --}}
    @yield('content')
    {{-- chân trang --}}
    @include('layouts.home.footer')
    <!-- JS Bootstrap -->
    @include('layouts.footer')
</body>

</html>