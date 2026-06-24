
$(document).ready(function () {
    // Tự động submit form khi chọn xong ảnh đại diện
    $('#avatar-input').on('change', function () {
        $('#avatar-form').submit();
    });

    // Sau này bạn có thể viết thêm các chức năng khác ở đây:
    // - Xử lý upload ảnh portfolio
    // - Xóa ảnh
    // - Validate các form cập nhật thông tin
});
$(document).ready(function () {
    // 1. Xử lý tự động submit cho AVATAR (Code cũ)
    $('#avatar-input').on('change', function () {
        $('#avatar-form').submit();
    });

    // 2. Xử lý tự động submit cho ẢNH BÌA (THÊM ĐOẠN NÀY VÀO)
    $('#cover-input').on('change', function () {
        $('#cover-form').submit();
    });
    // 3. Xử lý tự động submit cho PORTFOLIO
    $('#portfolio-input').on('change', function () {
        if (this.files.length > 0) {
            $('#portfolio-form').submit();
        }
    });

    // 4. Các nút thao tác Portfolio
    $('#btn-add-portfolio').on('click', function () {
        $('#portfolio-input').click();
    });

    $('#btn-delete-portfolio').on('click', function () {
        $('.portfolio-toolbar').hide();
        $('#bulk-delete-toolbar').show();
        $('.portfolio-checkbox').show();
        $('.portfolio-checkbox').prop('checked', false);
        updateBulkDeleteCount();
    });

    $('#btn-cancel-delete').on('click', function () {
        $('.portfolio-toolbar').show();
        $('#bulk-delete-toolbar').hide();
        $('.portfolio-checkbox').hide();
        $('.portfolio-checkbox').prop('checked', false);
    });

    $('#select-all-portfolio').on('change', function () {
        $('.portfolio-checkbox').prop('checked', this.checked);
        updateBulkDeleteCount();
    });

    $('.portfolio-checkbox').on('change', function () {
        updateBulkDeleteCount();
        const total = $('.portfolio-checkbox').length;
        const checked = $('.portfolio-checkbox:checked').length;
        $('#select-all-portfolio').prop('checked', total === checked && total > 0);
    });

    function updateBulkDeleteCount() {
        const total = $('.portfolio-checkbox').length;
        const checked = $('.portfolio-checkbox:checked').length;
        $('#bulk-delete-count').text(checked + '/' + total);

        if (checked > 0) {
            $('#btn-confirm-delete').prop('disabled', false).css({
                'border-color': '#ff7b00',
                'color': '#ff7b00'
            });
        } else {
            $('#btn-confirm-delete').prop('disabled', true).css({
                'border-color': '#ffdbb9',
                'color': '#ff914d'
            });
        }
    }

    $('#bulk-delete-form').on('submit', function (e) {
        if ($('.portfolio-checkbox:checked').length === 0) {
            e.preventDefault();
            alert('Vui lòng chọn ít nhất 1 ảnh để xóa.');
        } else {
            if (!confirm('Bạn có chắc chắn muốn xóa các ảnh đã chọn?')) {
                e.preventDefault();
            }
        }
    });

    // Khi đang ở chế độ xóa, nhấn vào ảnh sẽ tích checkbox thay vì mở ảnh
    $('.portfolio-item a').on('click', function (e) {
        if ($('.portfolio-checkbox').is(':visible')) {
            e.preventDefault();
            const checkbox = $(this).siblings('.portfolio-checkbox');
            checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
        }
    });

    $('#btn-sort-portfolio').on('click', function () {
        $('.portfolio-toolbar').hide();
        $('#sort-toolbar').show();

        // Enable drag & drop
        if (window.portfolioSortable) {
            window.portfolioSortable.option('disabled', false);
            $('.portfolio-item').css('cursor', 'move');
            $('.portfolio-item a').css('pointer-events', 'none'); // Prevent opening image while dragging
        }
    });

    $('#btn-cancel-sort').on('click', function () {
        $('.portfolio-toolbar').show();
        $('#sort-toolbar').hide();

        // Disable drag & drop and revert DOM order (refresh page to be safe)
        location.reload();
    });

    $('#btn-confirm-sort').on('click', function () {
        const orderIds = [];
        $('.portfolio-checkbox').each(function () {
            orderIds.push($(this).val());
        });

        // Change button state
        $(this).text('Đang lưu...').prop('disabled', true);

        // AJAX POST to save new order
        $.ajax({
            url: '/photographer/portfolio/update-order',
            type: 'POST',
            data: {
                _token: $('input[name="_token"]').val(),
                ordered_ids: orderIds
            },
            success: function (response) {
                if (response.success) {
                    alert('Lưu thứ tự thành công!');
                    location.reload();
                } else {
                    alert('Có lỗi xảy ra: ' + response.message);
                    $('#btn-confirm-sort').text('Lưu thứ tự').prop('disabled', false);
                }
            },
            error: function () {
                alert('Có lỗi xảy ra trong quá trình lưu. Vui lòng thử lại.');
                $('#btn-confirm-sort').text('Lưu thứ tự').prop('disabled', false);
            }
        });
    });
});
document.addEventListener('DOMContentLoaded', function () {
    // 1. Đóng banner thông báo
    const closeAlert = document.querySelector('.close-alert');
    const alertBanner = document.querySelector('.alert-banner');
    if (closeAlert) {
        closeAlert.addEventListener('click', () => {
            alertBanner.style.display = 'none';
        });
    }

    // 2. Chuyển đổi tab buổi chụp mở / khách chọn tôi
    const jobTabs = document.querySelectorAll('.job-tabs button');
    jobTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            jobTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            // Thêm logic filter dữ liệu ở đây nếu cần
        });
    });

    /*  // 3. Logic nút Đề nghị chụp
      const proposeBtns = document.querySelectorAll('.btn-propose');
      proposeBtns.forEach(btn => {
          btn.addEventListener('click', function () {
              const jobName = this.closest('.job-card').querySelector('.job-name').innerText;
              alert(`Đã xác nhận chụp cho buổi: ${jobName}`);
              this.innerText = 'Đã xác nhận';
              this.style.background = '#ccc';
              this.disabled = true;
          });
      });*/
    function toggleMenu() {
        const menu = document.getElementById('userMenu');
        menu.classList.toggle('hidden');
    }
    /*const btnMenu = document.getElementById('menu-button');
    const menuContent = document.getElementById('menu-content');

    if (btnMenu && menuContent) {
        btnMenu.addEventListener('click', (event) => {
            // Ngăn chặn sự kiện click lan ra ngoài window
            event.stopPropagation();
            // Bật/tắt class hidden
            menuContent.classList.toggle('hidden');
            console.log("Đã click menu!"); // Dòng này để bạn kiểm tra trong F12
        });
    }

    // Click ra ngoài thì đóng menu
    window.addEventListener('click', () => {
        if (menuContent && !menuContent.classList.contains('hidden')) {
            menuContent.classList.add('hidden');
        }
    });*/
});

// ========================
// GLOBAL BOOKING FILTERS
// ========================

// Hàm dùng chung cho các tab: Tất cả, Chờ xử lý, Đã xác nhận, ...
window.filterBookings = function (group, btn) {
    document.querySelectorAll('.booking-tab-item').forEach(el => {
        el.style.color = '#666';
        el.style.borderBottom = 'none';
    });
    btn.style.color = '#ff6600';
    btn.style.borderBottom = '2px solid #ff6600';

    const cards = document.querySelectorAll('.job-card');
    let count = 0;

    cards.forEach(card => {
        if (group === 'all' || card.classList.contains('item-' + group)) {
            card.style.display = 'block';
            count++;
        } else {
            card.style.display = 'none';
        }
    });

    const emptyState = document.querySelector('.empty-state');
    if (emptyState) {
        if (count === 0) {
            emptyState.style.display = 'block';
        } else {
            emptyState.style.display = 'none';
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const btnApply = document.getElementById('btn-apply-filter');
    const btnReset = document.getElementById('btn-reset-filter');

    if (btnApply && btnReset) {
        const filterLocation = document.getElementById('filter-location');
        const filterPriceFrom = document.getElementById('filter-price-from');
        const filterPriceTo = document.getElementById('filter-price-to');
        const filterDateFrom = document.getElementById('filter-date-from');
        const filterDateTo = document.getElementById('filter-date-to');
        const jobCards = document.querySelectorAll('.job-card');

        btnApply.addEventListener('click', function () {
            const locValue = filterLocation.value.toLowerCase();
            const priceFrom = parseInt(filterPriceFrom.value) || 0;
            const priceTo = parseInt(filterPriceTo.value) || Infinity;
            const dateFrom = filterDateFrom.value ? new Date(filterDateFrom.value) : null;
            const dateTo = filterDateTo.value ? new Date(filterDateTo.value) : null;

            jobCards.forEach(card => {
                const cardLoc = card.getAttribute('data-location') || '';
                const cardPrice = parseInt(card.getAttribute('data-price')) || 0;
                const cardDateStr = card.getAttribute('data-date');
                const cardDate = cardDateStr ? new Date(cardDateStr) : null;

                let show = true;

                if (locValue && !cardLoc.includes(locValue)) show = false;
                if (cardPrice < priceFrom || cardPrice > priceTo) show = false;
                if (cardDate) {
                    if (dateFrom && cardDate < dateFrom) show = false;
                    if (dateTo && cardDate > dateTo) show = false;
                }

                card.style.display = show ? 'block' : 'none';
            });
        });

        btnReset.addEventListener('click', function () {
            filterLocation.value = '';
            filterPriceFrom.value = '';
            filterPriceTo.value = '';
            filterDateFrom.value = '';
            filterDateTo.value = '';

            jobCards.forEach(card => {
                card.style.display = 'block';
            });
        });
    }
});

// ========================
// PROFILE SHOW (show.blade.php)
// ========================
document.addEventListener('DOMContentLoaded', function () {
    const profileData = document.getElementById('profile-data');
    if (profileData) {
        const isMissingInfo = profileData.getAttribute('data-missing-info') === 'true';

        // Khởi tạo Sortable
        const portfolioGrid = document.querySelector('.portfolio-grid');
        if (portfolioGrid && typeof Sortable !== 'undefined') {
            window.portfolioSortable = new Sortable(portfolioGrid, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                disabled: true // Mặc định tắt kéo thả
            });
        }

        // JS cho Modal Cập nhật thông tin
        const updateModal = document.getElementById('update-info-modal');
        const btnOpenUpdateInfo = document.getElementById('btn-open-update-info');
        const btnCloseUpdateInfo = document.getElementById('btn-close-update-info');
        const btnCancelUpdateInfo = document.getElementById('btn-cancel-update-info');

        if (btnOpenUpdateInfo) btnOpenUpdateInfo.addEventListener('click', () => updateModal.classList.add('active'));
        if (btnCloseUpdateInfo) btnCloseUpdateInfo.addEventListener('click', () => updateModal.classList.remove('active'));
        if (btnCancelUpdateInfo) btnCancelUpdateInfo.addEventListener('click', () => updateModal.classList.remove('active'));

        // JS cho Modal Đổi mật khẩu
        const passwordModal = document.getElementById('change-password-modal');
        const btnOpenChangePassword = document.getElementById('btn-open-change-password');
        const btnCloseChangePassword = document.getElementById('btn-close-change-password');
        const btnCancelChangePassword = document.getElementById('btn-cancel-change-password');

        if (btnOpenChangePassword) btnOpenChangePassword.addEventListener('click', () => passwordModal.classList.add('active'));
        if (btnCloseChangePassword) btnCloseChangePassword.addEventListener('click', () => passwordModal.classList.remove('active'));
        if (btnCancelChangePassword) btnCancelChangePassword.addEventListener('click', () => passwordModal.classList.remove('active'));

        // Đóng modal khi click ra ngoài
        window.addEventListener('click', function (e) {
            if (updateModal && e.target == updateModal) updateModal.classList.remove('active');
            if (passwordModal && e.target == passwordModal) passwordModal.classList.remove('active');
        });

        if (isMissingInfo && updateModal) {
            updateModal.classList.add('active');
            // Cảnh báo nhẹ
            const title = updateModal.querySelector('h2');
            if (title) {
                title.innerHTML = 'Cập nhật thông tin <span style="color: red; font-size: 16px; font-weight: normal;">(Bạn chưa hoàn thiện hồ sơ)</span>';
            }
        }

        // Xử lý chuyển tab Ảnh đã chụp / Đánh giá
        const tabItems = document.querySelectorAll('.tab-item');
        const portfolioContainer = document.querySelector('.portfolio-container');
        const ratingsContainer = document.querySelector('.ratings-container');

        if (tabItems.length >= 2 && portfolioContainer && ratingsContainer) {
            // Tab Ảnh đã chụp
            tabItems[0].addEventListener('click', function () {
                tabItems[0].classList.add('active');
                tabItems[1].classList.remove('active');
                portfolioContainer.style.display = 'block';
                ratingsContainer.style.display = 'none';
            });

            // Tab Đánh giá
            tabItems[1].addEventListener('click', function () {
                tabItems[1].classList.add('active');
                tabItems[0].classList.remove('active');
                portfolioContainer.style.display = 'none';
                ratingsContainer.style.display = 'block';
            });
        }
    }
});