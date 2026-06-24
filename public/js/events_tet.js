const menuToggle = document.getElementById('menuToggle');
const mainNav = document.getElementById('mainNav');
if (menuToggle) {
    menuToggle.addEventListener('click', () => {
        mainNav.classList.toggle('open');
    });
}

document.addEventListener('DOMContentLoaded', () => {

    // Toggle Menu di động
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => {
            mainNav.classList.toggle('open');
            const icon = menuToggle.querySelector('i');
            if (mainNav.classList.contains('open')) {
                icon.className = 'fas fa-times';
            } else {
                icon.className = 'fas fa-bars';
            }
        });
    }

    // Logic Chuyển Đổi Tab linh hoạt mượt mà
    const menuBtns = document.querySelectorAll('.menu-btn');
    const tabContents = document.querySelectorAll('.tab-content');

});

const photoData = [
    {
        id: 1,
        title: "Hồng Y Vấn Xuân",
        author: "Nguyễn Thành Đạt",
        img: "https://i.pinimg.com/1200x/cf/e2/ce/cfe2ce4317172979cfafa25622de1cf2.jpg",
        desc: "Tớ chụp bức ảnh này với mong muốn tôn vinh vẻ đẹp truyền thống dịu hiền của người phụ nữ Việt Nam bên tà áo dài đỏ trong ngày xuân thắm.",
        likes: 142,
        voted: false
    },
    {
        id: 2,
        title: "Dạo Bước Phố Hà Nội",
        author: "Đặng Hoàng Linh",
        img: "https://i.pinimg.com/1200x/8e/4e/6f/8e4e6fab04bf8ef4674423a49e8b68ea.jpg",
        desc: "Hai cô bạn thân dạo quanh từng con phố nhỏ Hà Nội đượm mùi hoa ban trắng tinh khôi, lưu lại những năm tháng thanh xuân tươi đẹp.",
        likes: 254,
        voted: false
    },
    {
        id: 3,
        title: "Dáng Ngọc Ngày Xuân",
        author: "Trần Mai Anh",
        img: "https://i.pinimg.com/1200x/97/19/bb/9719bb0e3ac0df30e46f68beb3efe15b.jpg",
        desc: "Tà áo dài trắng đón ánh nắng vàng giòn dịu ngọt của sớm xuân đầu năm, toát lên sự tao nhã vô ngần của người phụ nữ Hà Thành.",
        likes: 198,
        voted: false
    },
    {
        id: 4,
        title: "Nón Lá Quê Hương",
        author: "Lê Minh Thảo",
        img: "https://i.pinimg.com/1200x/b8/84/79/b8847947306f8a7c33d7f378e37bd3c1.jpg",
        desc: "Nụ cười bẽn lẽn của em bé quê đón xuân mới bên chiếc nón lá đơn sơ rộc rỡ đậm vị mộc mạc quê nhà.",
        likes: 302,
        voted: false
    },
    {
        id: 5,
        title: "Nắng Xuân Rực Rỡ",
        author: "Hoàng Kiều Trinh",
        img: "https://i.pinimg.com/1200x/dc/29/6e/dc296e6c4a0999a479ef5176db686d60.jpg",
        desc: "Lấp lánh dưới làn nắng xuân sưởi ấm hoa mai, nụ cười hạnh phúc ngày sum họp của gia đình Việt.",
        likes: 185,
        voted: false
    },
    {
        id: 6,
        title: "Huyền Diệu Đêm Giao Thừa",
        author: "Phùng Gia Bảo",
        img: "https://i.pinimg.com/webp/736x/b4/a7/d1/b4a7d100c723a54f3cd1ef9db5e6a1f4.webp",
        desc: "Khoảnh khắc trầm mặc đầy suy tư giao hòa của trời đất vào thời khắc bước sang năm mới tràn trề ước vọng.",
        likes: 167,
        voted: false
    },
    {
        id: 7,
        title: "Tình Xuân Áo Gấm",
        author: "Nguyễn Hải Yến",
        img: "https://i.pinimg.com/1200x/2b/9d/9c/2b9d9c036bf04b98d6408b93fb0d78f4.jpg",
        desc: "Chiếc áo gấm hồng duyên dáng hòa vào sắc đào tươi thắm của núi rừng miền Bắc những ngày cuối đông đầu xuân.",
        likes: 243,
        voted: false
    },
    {
        id: 8,
        title: "Xuân Về Bên Cửa Đền",
        author: "Vũ Quốc Khánh",
        img: "https://i.pinimg.com/1200x/84/4e/c8/844ec830d6d93a209bad307a59388665.jpg",
        desc: "Khói nhang nghi ngút, tà áo bay bay thành tâm hướng phật cầu chúc vạn điều bình an của người Việt xưa.",
        likes: 215,
        voted: false
    },
    {
        id: 9,
        title: "Chợ Xuân",
        author: "Dương Tâm Như",
        img: "https://i.pinimg.com/webp/1200x/8a/26/8a/8a268af372afbf4f2412fcaeb51a9e8d.webp",
        desc: "Năm nay mình chọn Ngọc Dao trắng của Mây cho bộ ảnh áo dài Tết và chọn địa điểm chụp là một khu chợ tấp nập đặc trưng mộc mạc",
        likes: 179,
        voted: false
    },
    {
        id: 10,
        title: "Cặp Đôi Phố Xuân",
        author: "Phạm Tiến Dũng",
        img: "https://i.pinimg.com/1200x/05/bc/d0/05bcd036d60d6e91643ee4986c455d53.jpg",
        desc: "Sự thẹn thùng dễ thương của tình yêu đôi lứa ngày tết khi khoác lên mình tà áo dài thêu hạc.",
        likes: 290,
        voted: false
    },
    {
        id: 11,
        title: "Mang Tết Về Nhà",
        author: "Nguyễn Long Hải",
        img: "https://i.pinimg.com/1200x/29/ad/22/29ad2249ddc7f9261437042f4fcad973.jpg",
        desc: "Già trẻ lớn bé quây quần bên nhau tận tay gói những chiếc bánh chưng truyền thống",
        likes: 500,
        voted: false
    },
    {
        id: 12,
        title: "Bé Con Đón Tết",
        author: "Lê Thị Lan Anh",
        img: "https://i.pinimg.com/736x/1e/7a/3e/1e7a3ec48d20efb76eec663ad7a918b8.jpg",
        desc: "Hình ảnh lém lỉnh kháu khỉnh của em bé mầm non lẫm chẫm bước đi bên hiên nhà rộn tiếng cười.",
        likes: 412,
        voted: false
    },
    {
        id: 13,
        title: "Quây Quần Ngày Tết",
        author: "Nguyễn Trung Hiếu",
        img: "https://i.pinimg.com/1200x/52/e6/f7/52e6f7b886c2136bef92f851e98f6f5a.jpg",
        desc: "Cả nhà cùng nhau gói những chiếc bánh chưng xanh vuông vức bên bếp lửa hồng rực rỡ, nghe ông kể chuyện xưa.",
        likes: 420,
        voted: false
    },
    {
        id: 14,
        title: "Năng Động Áo Cách Tân",
        author: "Ngô Mỹ Huyền",
        img: "https://i.pinimg.com/1200x/95/a3/b9/95a3b90b49d72c33c93af2ffadbfbadd.jpg",
        desc: "Tà áo dài cách tân phá cách phối cùng cặp kính râm và búi tóc cá tính của thiếu nữ thế hệ mới.",
        likes: 278,
        voted: false
    },
    {
        id: 15,
        title: "Xuân Hướng Phật",
        author: "Hồ Việt Anh",
        img: "https://i.pinimg.com/1200x/fd/4d/db/fd4ddbfa271aca84085f8e56197904c4.jpg",
        desc: "Đến chùa những ngày đầu năm mới để chiêm bái, trút bỏ những âu lo và cầu chúc cho gia đạo bình an.",
        likes: 189,
        voted: false
    }
];

let activeIdx = 0; // Lưu chỉ số ảnh đang hiển thị trong Lightbox

function initCampaign() {
    // Toggle Menu di động
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => {
            mainNav.classList.toggle('open');
            const icon = menuToggle.querySelector('i');
            if (mainNav.classList.contains('open')) {
                icon.className = 'fas fa-times';
            } else {
                icon.className = 'fas fa-bars';
            }
        });
    }

    // Sinh lưới thẻ ảnh Polaroid Bình Chọn
    renderVotingGrid();

    // Khởi tạo các sự kiện điều khiển của Lightbox
    initLightboxControls();
}

// Sinh lưới thẻ ảnh Polaroid dự thi
function renderVotingGrid() {
    const grid = document.getElementById('votingGrid');
    if (!grid) return;
    grid.innerHTML = "";

    photoData.forEach((item, index) => {
        const card = document.createElement('div');
        card.className = "polaroid-card";
        card.onclick = () => openLightbox(index);

        card.innerHTML = `
            <div class="polaroid-img-box">
                <img src="${item.img}" alt="${item.title}">
                <div class="polaroid-logo-overlay">
                    <i class="fas fa-camera"></i> photonow
                </div>
            </div>
            <div class="polaroid-card-footer">
                <button class="polaroid-share-btn" onclick="sharePhoto(event, ${index})" title="Chia sẻ tác phẩm">
                    <i class="fas fa-share"></i>
                </button>
                <div class="polaroid-instax-brand">
                    instax<span>FUJIFILM</span>
                </div>
            </div>
        `;
        grid.appendChild(card);
    });
}

/* --- LIGHTBOX LOGIC --- */
const overlay = document.getElementById('lightboxOverlay');
const img = document.getElementById('lightboxImg');
const counter = document.getElementById('lightboxCounter');
const title = document.getElementById('lightboxTitle');
const desc = document.getElementById('lightboxDesc');
const author = document.getElementById('lightboxAuthor');

const btnPrev = document.getElementById('btnPrevPhoto');
const btnNext = document.getElementById('btnNextPhoto');
const btnClose = document.getElementById('btnCloseLightbox');

const btnVoteDetail = document.getElementById('btnVoteDetail');
const heartIcon = document.getElementById('heartIconDetail');
const voteCountText = document.getElementById('voteCountDetail');

// Hàm mở Lightbox xem chi tiết
function openLightbox(index) {
    activeIdx = index;
    updateLightboxContent();
    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden'; // Ngăn cuộn trang phía dưới
}

// Đóng Lightbox
function closeLightbox() {
    overlay.style.display = 'none';
    document.body.style.overflow = 'auto'; // Khôi phục cuộn trang
}

// Cập nhật nội dung trong Lightbox
function updateLightboxContent() {
    const current = photoData[activeIdx];
    if (!current) return;

    img.src = current.img;
    counter.innerText = `${activeIdx + 1} / ${photoData.length}`;
    title.innerText = current.title;
    desc.innerText = current.desc;
    author.innerText = current.author;
    voteCountText.innerText = current.likes;

    // Đồng bộ icon trái tim
    if (current.voted) {
        btnVoteDetail.classList.add('active');
        heartIcon.className = "fas fa-heart";
    } else {
        btnVoteDetail.classList.remove('active');
        heartIcon.className = "far fa-heart";
    }
}

// Chuyển ảnh trước đó
function showPrevPhoto() {
    if (activeIdx > 0) {
        activeIdx--;
    } else {
        activeIdx = photoData.length - 1; // Quay đầu về cuối
    }
    updateLightboxContent();
}

// Chuyển ảnh tiếp theo
function showNextPhoto() {
    if (activeIdx < photoData.length - 1) {
        activeIdx++;
    } else {
        activeIdx = 0; // Trở lại đầu
    }
    updateLightboxContent();
}

// Sự kiện phím tắt và cử chỉ vuốt chạm
function initLightboxControls() {
    if (btnPrev) btnPrev.onclick = showPrevPhoto;
    if (btnNext) btnNext.onclick = showNextPhoto;
    if (btnClose) btnClose.onclick = closeLightbox;

    // Bấm tim bình chọn
    if (btnVoteDetail) {
        btnVoteDetail.onclick = () => {
            const current = photoData[activeIdx];
            if (!current) return;

            current.voted = !current.voted;
            if (current.voted) {
                current.likes += 1;
            } else {
                current.likes -= 1;
            }
            updateLightboxContent();
            renderVotingGrid(); // Cập nhật lại tim ngoài lưới trang chính
        };
    }

    // Nút chia sẻ
    const btnShare = document.getElementById('btnShareDetail');
    if (btnShare) {
        btnShare.onclick = () => {
            sharePhoto(null, activeIdx);
        };
    }

    // Zoom In / Zoom Out đơn giản giả lập
    const zoomIn = document.getElementById('btnZoomIn');
    const zoomOut = document.getElementById('btnZoomOut');
    if (zoomIn && img) {
        zoomIn.onclick = () => {
            img.style.transform = "scale(1.2)";
            img.style.transition = "transform 0.3s";
        };
    }
    if (zoomOut && img) {
        zoomOut.onclick = () => {
            img.style.transform = "scale(1)";
        };
    }

    // Đóng Lightbox khi bấm click ra ngoài khung Polaroid
    overlay.onclick = (e) => {
        if (e.target === overlay || e.target === document.querySelector('.lightbox-middle-container')) {
            closeLightbox();
        }
    };

    // Phím tắt bàn phím
    document.addEventListener('keydown', (e) => {
        if (overlay.style.display === 'flex') {
            if (e.key === 'ArrowLeft') showPrevPhoto();
            if (e.key === 'ArrowRight') showNextPhoto();
            if (e.key === 'Escape') closeLightbox();
        }
    });

    // Cử chỉ vuốt chạm trên Mobile
    let touchStartX = 0;
    let touchEndX = 0;

    overlay.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    overlay.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    }, { passive: true });

    function handleSwipe() {
        const swipeThreshold = 50; // pixel
        if (touchEndX < touchStartX - swipeThreshold) {
            showNextPhoto(); // Vuốt sang trái -> Xem ảnh tiếp theo
        }
        if (touchEndX > touchStartX + swipeThreshold) {
            showPrevPhoto(); // Vuốt sang phải -> Xem ảnh trước đó
        }
    }
}

// Trình giả lập tính năng chia sẻ
function sharePhoto(event, index) {
    if (event) event.stopPropagation(); // Ngăn sự kiện mở lightbox
    const item = photoData[index];
    if (!item) return;

    // Copy nội dung liên kết giả lập
    const dummyText = `https://photonow.vn/campaign/tet-oi-tet-a/vote/${item.id}`;
    const tempInput = document.createElement("input");
    document.body.appendChild(tempInput);
    tempInput.value = dummyText;
    tempInput.select();
    document.execCommand('copy');
    document.body.removeChild(tempInput);

    // Hiển thị hộp thoại nhỏ thông báo thành công thay cho alert()
    const msgBox = document.createElement('div');
    msgBox.style.position = 'fixed';
    msgBox.style.bottom = '40px';
    msgBox.style.left = '50%';
    msgBox.style.transform = 'translateX(-50%)';
    msgBox.style.background = '#333333';
    msgBox.style.color = '#ffffff';
    msgBox.style.padding = '12px 24px';
    msgBox.style.borderRadius = '50px';
    msgBox.style.fontSize = '14px';
    msgBox.style.fontWeight = '500';
    msgBox.style.zIndex = '4000';
    msgBox.style.boxShadow = '0 10px 25px rgba(0,0,0,0.2)';
    msgBox.innerHTML = `<i class="fas fa-check-circle" style="color:var(--accent-mint); margin-right:8px;"></i> Đã sao chép liên kết chia sẻ của "${item.title}"!`;

    document.body.appendChild(msgBox);
    setTimeout(() => {
        msgBox.style.transition = 'opacity 0.4s';
        msgBox.style.opacity = '0';
        setTimeout(() => document.body.removeChild(msgBox), 400);
    }, 2500);
}

// Tự động kiểm tra trạng thái tải để tránh lỗi Iframe Sandbox
if (document.readyState !== 'loading') {
    initCampaign();
} else {
    document.addEventListener('DOMContentLoaded', initCampaign);
}
