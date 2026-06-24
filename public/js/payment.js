function openPaymentModal(id, title, photographer, date, total) {
    document.getElementById('b_title').innerText = title;
    document.getElementById('b_photographer').innerText = photographer;
    document.getElementById('b_date').innerText = date;
    document.getElementById('b_amount_due').innerText = total.toLocaleString('vi-VN') + ' VNĐ';

    document.getElementById('input_booking_id').value = id;
    document.getElementById('input_amount').value = total;

    var qrUrl = 'https://img.vietqr.io/image/970422-123456789-compact.png?amount=' + total + '&addInfo=ThanhToan_' + id;
    document.getElementById('qrImage').src = qrUrl;

    document.getElementById('paymentModal').classList.remove('hidden');
    selectMethod('cash');
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
}

function selectMethod(method) {
    document.getElementById('input_method').value = method;

    if (method === 'qr') {
        document.getElementById('modalContainer').classList.add('expanded');
        document.getElementById('qrCodeSection').classList.remove('hidden');
        document.getElementById('btnQR').classList.add('active');
        document.getElementById('btnCash').classList.remove('active');
        document.getElementById('btnSubmitPayment').innerText = 'Xác nhận Chuyển Khoản & In Bill ➔';
    } else {
        document.getElementById('modalContainer').classList.remove('expanded');
        document.getElementById('qrCodeSection').classList.add('hidden');
        document.getElementById('btnCash').classList.add('active');
        document.getElementById('btnQR').classList.remove('active');
        document.getElementById('btnSubmitPayment').innerText = 'Xác nhận Tiền Mặt & In Bill ➔';
    }
}

// XỬ LÝ IN BẰNG CSS MEDIA (SẠCH, KHÔNG LỖI)
document.addEventListener('DOMContentLoaded', function() {
    
    let paymentForm = document.getElementById('paymentForm');
    
    // Kiểm tra an toàn: Đảm bảo ở trang này có tồn tại Form thanh toán
    if (paymentForm) {
        paymentForm.addEventListener('submit', function (event) {
            event.preventDefault(); // Chặn form không cho nhảy trang ngay lập tức

            // Đẩy dữ liệu từ Modal vào Khung Bill ẩn để chuẩn bị in
            document.getElementById('p_id').innerText = '#' + document.getElementById('input_booking_id').value;
            document.getElementById('p_printdate').innerText = new Date().toLocaleString('vi-VN');
            document.getElementById('p_method').innerText = document.getElementById('input_method').value === 'qr' ? 'Chuyển khoản (QR)' : 'Tiền mặt';

            document.getElementById('p_title').innerText = document.getElementById('b_title').innerText;
            document.getElementById('p_photo').innerText = document.getElementById('b_photographer').innerText;
            document.getElementById('p_bdate').innerText = document.getElementById('b_date').innerText;
            document.getElementById('p_total').innerText = document.getElementById('b_amount_due').innerText;

            // Bật bộ đếm thời gian 150ms để trình duyệt kịp hiển thị text lên DOM ẩn
            setTimeout(function() {
                window.print(); // Gọi hộp thoại in

                // Đợi 500ms sau khi tắt hộp thoại in mới submit dữ liệu thật
                setTimeout(function () {
                    event.target.submit();
                }, 500);
            }, 150); 
        });
    }
});