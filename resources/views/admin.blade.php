<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.head')
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        {{-- Sidebar --}}
        @yield('sidebar')
        {{-- Content --}}
        @yield('content')
    </div>
</div>
{{-- Js --}}
@include('layouts.footer')
</body>
</html>
