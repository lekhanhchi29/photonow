@extends('page')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/events_hanoi/events_hanoi.css') }}">
@endpush
@section('content')
<section class="container">
    <div class="hanoi-campaign-banner"></div>
</section>

<!-- CONTENT LAYOUT -->
<section class="container">
    <div class="campaign-layout">
        <!-- Left Sidebar Menu -->
        <div class="sidebar-menu">
            <a href="{{ route('events.hanoi.introduce') }}" class="menu-btn" data-tab="intro">
                <i class="fas fa-info-circle"></i> Giới thiệu
            </a>
            <a href="{{ route('events.hanoi.rules') }}" class="menu-btn" data-tab="rules">
                <i class="fas fa-file-alt"></i> Thể lệ
            </a>
            <a href="{{ route('events.hanoi.vote') }}" class="menu-btn active" data-tab="vote">
                <i class="fas fa-heart"></i> Bình chọn
            </a>
            <a href="{{ route('events.hanoi.result') }}" class="menu-btn" data-tab="results">
                <i class="fas fa-trophy"></i> Kết quả
            </a>
        </div>

        <!-- Right Content Panel -->
        <div class="content-panel">
            <h2>
                <i class="fas fa-camera"></i> Cổng bình chọn tác phẩm - Hanoi In Focus
            </h2>

            <!-- Polaroid Gallery Grid -->
            <div class="voting-grid" id="votingGrid">
                <!-- Các card ảnh Polaroid sẽ được JS render động -->
            </div>
        </div>
    </div>
</section>
@endsection
@push('scripts')
<script src="{{ asset('js/events_hanoi.js') }}"></script>
@endpush