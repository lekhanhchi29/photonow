// Logic phân trang đơn giản cho giao diện
document.querySelectorAll('.p-btn').forEach(btn => {
    btn.onclick = function() {
        if (this.innerText !== '...') {
            document.querySelector('.p-btn.active').classList.remove('active');
            this.classList.add('active');
        }
    }
});
// Logic điều khiển chuyển ảnh trong từng thẻ (Card)
document.querySelectorAll('.card').forEach(card => {
    const track = card.querySelector('.card-slider-track');
    const next = card.querySelector('.next');
    const prev = card.querySelector('.prev');
    let idx = 0;
    const limit = track.querySelectorAll('img').length - 1;

    next.onclick = (e) => {
        e.stopPropagation();
        if(idx < limit) idx++; else idx = 0;
        track.style.transform = `translateX(-${idx * 100}%)`;
    }
    prev.onclick = (e) => {
        e.stopPropagation();
        if(idx > 0) idx--; else idx = limit;
        track.style.transform = `translateX(-${idx * 100}%)`;
    }
});

// =========================================
// JAVASCRIPT CHO MODAL HỒ SƠ
// =========================================
const modal = document.getElementById('modalOverlay');
const closeBtn = document.getElementById('closeBtn');

/**
 * Hàm mở Profile và cập nhật tên
 * @param {string} name - Tên nhiếp ảnh gia
 */
function openProfile(name) {
    document.getElementById('pName').innerText = name;
    modal.style.display = 'flex'; // Hiển thị Modal
    document.body.style.overflow = 'hidden'; // Ngăn cuộn trang web khi đang xem profile
}

/**
 * Hàm đóng Profile
 */
function closeModal() {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto'; // Cho phép cuộn lại bình thường
}

closeBtn.onclick = closeModal;

// Đóng modal khi nhấn vào vùng nền tối
modal.onclick = (e) => { 
    if(e.target === modal) closeModal(); 
}
