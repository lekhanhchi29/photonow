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
});


const photoData = [
    {
        id: 1,
        title: "Thu Vàng Phố Cổ",
        author: "Phạm Thu Hương",
        img: "https://i.pinimg.com/736x/c2/e9/e2/c2e9e20635187bee478804bedbc70422.jpg",
        desc: "Nắng thu chiếu xuyên qua những rặng xà cừ cổ, soi bóng gánh hàng hoa vàng tươi thắm dạo bước lừng lững dọc phố cổ rêu phong.",
        likes: 342,
        voted: false
    },
    {
        id: 2,
        title: "Chiều Buông Tây Hồ",
        author: "Nguyễn Tuấn Anh",
        img: "https://i.pinimg.com/1200x/62/b2/85/62b2858ca626e395c205047a7ce5ae57.jpg",
        desc: "Khoảnh khắc hoàng hôn lấp lánh như dát vàng dát ngọc lên bề mặt Tây Hồ lộng gió, mang nét trầm mặc yên ả rợn ngợp.",
        likes: 421,
        voted: false
    },
    {
        id: 3,
        title: "Ký Ức Cầu Long Biên",
        author: "Trần Minh Đức",
        img: "https://i.pinimg.com/736x/21/29/35/21293566f433acbf3055a0523b8cf3be.jpg",
        desc: "Cây cầu lịch sử trăm tuổi tắm mình trong làn sương sớm bảng lảng trôi trên dòng sông Hồng, gợi nhớ bao hoài niệm lịch sử.",
        likes: 298,
        voted: false
    },
    {
        id: 4,
        title: "Gánh Hoa Rong Ruổi",
        author: "Lê Đình Nam",
        img: "https://i.pinimg.com/1200x/fd/bf/2f/fdbf2ff1450b1b7a7c367c44a2669772.jpg",
        desc: "Những chiếc xe đạp chở đầy cúc họa mi trắng muốt và sen hồng, mang cả mùa thu lãng mạn đi khắp nẻo đường thủ đô.",
        likes: 512,
        voted: false
    },
    {
        id: 5,
        title: "Trầm Mặc Văn Miếu",
        author: "Hoàng Hải Yến",
        img: "https://i.pinimg.com/736x/a6/5c/0c/a65c0c2ccdd9bb15d29c8bea9f8ff3ff.jpg",
        desc: "Góc Khuê Văn Các uy nghiêm in bóng trầm tư cổ xưa tĩnh lặng dưới bóng mát cây cổ thụ buổi ban mai bình yên.",
        likes: 185,
        voted: false
    },
    {
        id: 6,
        title: "Nhịp Sống Phố Đường Tàu",
        author: "Vũ Hoàng Lâm",
        img: "https://i.pinimg.com/1200x/7b/8e/d0/7b8ed07a3977ee878878c0158bc483db.jpg",
        desc: "Vẻ đẹp độc đáo pha lẫn chút cổ điển thơ mộng của con phố đường tàu nổi tiếng lấp loáng những ánh đèn ấm cúng.",
        likes: 277,
        voted: false
    },
    {
        id: 7,
        title: "Hương Vị Sớm Hà Nội",
        author: "Đỗ Thanh Nhã",
        img: "https://i.pinimg.com/736x/3e/ac/09/3eac096d071f69b543f0ee411a64c3cc.jpg",
        desc: "Thưởng thức ly cà phê trứng nóng hổi ngắm nhìn nhịp sống bình lặng đầu ngày của con phố ngập tràn sương lạnh.",
        likes: 319,
        voted: false
    },
    {
        id: 8,
        title: "Hồ Gươm Mờ Sương",
        author: "Nguyễn Việt Hùng",
        img: "https://i.pinimg.com/1200x/51/36/b7/5136b7f53ee7bf82717f916031b531e6.jpg",
        desc: "Tháp Rùa linh thiêng ẩn hiện mờ ảo giữa màn sương thu se lạnh mướt mải bóng liễu rủ ven hồ.",
        likes: 489,
        voted: false
    },
    {
        id: 9,
        title: "Góc Ban Công Cổ",
        author: "Bùi Linh Chi",
        img: "https://i.pinimg.com/736x/71/ed/29/71ed29301ef94bcbb2cb23eabe21fdc2.jpg",
        desc: "Những hành lang đặc trưng kiến trúc cổ bên giàn hoa giấy rực hồng thơ mộng vươn mình đón nắng sớm.",
        likes: 226,
        voted: false
    },
    {
        id: 10,
        title: "Mưa Đêm Hà Nội",
        author: "Tống Duy Tân",
        img: "https://i.pinimg.com/1200x/91/13/36/9113364089194c261356f09bd41cafd6.jpg",
        desc: "Mặt đường ướt nhẹp loang loáng ánh điện neon rực rỡ sắc màu từ các biển hiệu phố xá trung tâm sau cơn mưa rào.",
        likes: 311,
        voted: false
    },
    {
        id: 11,
        title: "Áo Dài Dưới Tán Sấu Già",
        author: "Nguyễn Mỹ Tâm",
        img: "https://i.pinimg.com/1200x/3f/c8/77/3fc877ca1c5476389fc7e299af38ddab.jpg",
        desc: "Tà áo dài trắng tinh khôi thướt tha dạo bước dưới bóng mát rợp của hàng sấu cổ thụ lịch sử trên con đường Hoàng Diệu.",
        likes: 395,
        voted: false
    },
    {
        id: 12,
        title: "Uy Nghiêm Kính Thiên",
        author: "Phan Tiến Đạt",
        img: "https://i.pinimg.com/736x/76/7c/94/767c9464ab5dc9f01fe95877bbde07d4.jpg",
        desc: "Rồng đá thềm điện Kính Thiên trầm lặng chứng kiến thăng trầm dâu bể của ngàn năm văn hiến Kinh kỳ Thăng Long.",
        likes: 215,
        voted: false
    }
];

let activeIdx = 0;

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

    renderVotingGrid();
    initLightboxControls();
}

// Tạo danh sách ảnh Polaroid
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

function openLightbox(index) {
    activeIdx = index;
    updateLightboxContent();
    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    overlay.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function updateLightboxContent() {
    const current = photoData[activeIdx];
    if (!current) return;

    img.src = current.img;
    counter.innerText = `${activeIdx + 1} / ${photoData.length}`;
    title.innerText = current.title;
    desc.innerText = current.desc;
    author.innerText = current.author;
    voteCountText.innerText = current.likes;

    if (current.voted) {
        btnVoteDetail.classList.add('active');
        heartIcon.className = "fas fa-heart";
    } else {
        btnVoteDetail.classList.remove('active');
        heartIcon.className = "far fa-heart";
    }
}

function showPrevPhoto() {
    if (activeIdx > 0) {
        activeIdx--;
    } else {
        activeIdx = photoData.length - 1;
    }
    updateLightboxContent();
}

function showNextPhoto() {
    if (activeIdx < photoData.length - 1) {
        activeIdx++;
    } else {
        activeIdx = 0;
    }
    updateLightboxContent();
}

function initLightboxControls() {
    if (btnPrev) btnPrev.onclick = showPrevPhoto;
    if (btnNext) btnNext.onclick = showNextPhoto;
    if (btnClose) btnClose.onclick = closeLightbox;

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
            renderVotingGrid();
        };
    }

    const btnShare = document.getElementById('btnShareDetail');
    if (btnShare) {
        btnShare.onclick = () => {
            sharePhoto(null, activeIdx);
        };
    }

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

    overlay.onclick = (e) => {
        if (e.target === overlay || e.target === document.querySelector('.lightbox-middle-container')) {
            closeLightbox();
        }
    };

    document.addEventListener('keydown', (e) => {
        if (overlay.style.display === 'flex') {
            if (e.key === 'ArrowLeft') showPrevPhoto();
            if (e.key === 'ArrowRight') showNextPhoto();
            if (e.key === 'Escape') closeLightbox();
        }
    });

    // Swipe gestures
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
        const swipeThreshold = 50;
        if (touchEndX < touchStartX - swipeThreshold) {
            showNextPhoto();
        }
        if (touchEndX > touchStartX + swipeThreshold) {
            showPrevPhoto();
        }
    }
}

// Sao chép liên kết chia sẻ của tác phẩm
function sharePhoto(event, index) {
    if (event) event.stopPropagation();
    const item = photoData[index];
    if (!item) return;

    const dummyText = `https://photonow.vn/campaign/hanoi-in-focus/vote/${item.id}`;
    const tempInput = document.createElement("input");
    document.body.appendChild(tempInput);
    tempInput.value = dummyText;
    tempInput.select();
    document.execCommand('copy');
    document.body.removeChild(tempInput);

    // Toast notification thông báo thành công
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
    msgBox.innerHTML = `<i class="fas fa-check-circle" style="color:var(--accent-mint); margin-right:8px;"></i> Đã sao chép liên kết bình chọn của "${item.title}"!`;

    document.body.appendChild(msgBox);
    setTimeout(() => {
        msgBox.style.transition = 'opacity 0.4s';
        msgBox.style.opacity = '0';
        setTimeout(() => document.body.removeChild(msgBox), 400);
    }, 2500);
}

if (document.readyState !== 'loading') {
    initCampaign();
} else {
    document.addEventListener('DOMContentLoaded', initCampaign);
}