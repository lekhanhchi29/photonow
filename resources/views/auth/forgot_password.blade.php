@extends('auth')

@section('content')
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-4">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-center">
                    <img src="{{ asset('images/logo.png') }}" width="150">
                </div>
                <div class="d-flex justify-content-center mb-2">
                    <h4>Quên mật khẩu</h4>
                </div>

                @if(session('success'))
                    <div class="alert alert-success small">{{ session('success') }}</div>
                @endif

                <form action="{{ url('forgot-password') }}" method="post" id="forgot_password_form">
                    @csrf <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary" id="btn_submit">Đặt lại mật khẩu</button>
                        <p id="countdown_text" class="text-danger small mt-2" style="display:none;"></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('forgot_password_form').onsubmit = function() {
        const btn = document.getElementById('btn_submit');
        const countdownText = document.getElementById('countdown_text');
        let timeLeft = 60; 

        // Vô hiệu hóa nút để tránh double-click
        btn.disabled = true;
        countdownText.style.display = 'block';

        const timer = setInterval(function() {
            if (timeLeft <= 0) {
                clearInterval(timer);
                btn.disabled = false;
                countdownText.style.display = 'none';
                btn.innerText = 'Đặt lại mật khẩu';
            } else {
                btn.innerText = 'Chờ (' + timeLeft + 's)';
                countdownText.innerText = 'Bạn có thể gửi lại yêu cầu sau ' + timeLeft + ' giây.';
            }
            timeLeft -= 1;
        }, 1000);
    };
</script>
@endsection