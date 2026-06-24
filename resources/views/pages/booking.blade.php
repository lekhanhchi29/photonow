@extends('page')
@push('styles')
{{-- CSS --}}
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">
@endpush
@section('content')
<main class="max-w-7xl mx-auto px-5 lg:px-8 py-8 lg:py-12">
    <div class="flex flex-col lg:flex-row gap-10">
        <form id="bookingForm" action="{{ url('/booking/submit/' . ($photographer ? $photographer->id : '')) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- Giữ lại thông tin Nhiếp ảnh gia nếu có -->
            <input type="hidden" name="photographer_id" id="photographer_id" value="{{ $photographer->id ?? $photographer_id ?? '' }}">
            <input type="hidden" name="category_id" id="category_id" value="">
            <input type="hidden" name="context_value" id="context_value" value="">
            <input type="hidden" name="booking_date" id="booking_date" value="">
            <input type="hidden" name="participants" id="participants" value="">
        </form>

        <div class="flex-1 space-y-8">
            <div>
                {{-- Thong bao khi dat lich thanh cong --}}
                @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-2xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
                @endif

                @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-2xl text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <h1 class="text-3xl lg:text-4xl font-extrabold tracking-tight">Đặt lịch chụp hình</h1>
                <div
                    class="mt-4 bg-blue-50 border border-blue-50 rounded-2xl p-4 flex flex-wrap items-center gap-2 text-sm">
                    <span class="bg-[#30CFD0] text-white text-[10px] px-2 py-0.5 rounded-full font-bold">Thời
                        hạn</span>
                    <p class="text-blue-800">Đề nghị chụp trước <strong>48 tiếng</strong>. Ngày đã qua (xám + gạch)
                        không thể đặt lịch.</p>
                </div>
            </div>

            <div class="mt-4 bg-white rounded-2xl p-4 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between">
                    @if(!empty($photographer))
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-500 font-medium">
                            Nhiếp ảnh gia đã chọn:
                        </span>
                        <img
                            src="{{ $photographer->avatar ? asset('storage/' . $photographer->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($photographer->name) . '&background=random' }}"
                            onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($photographer->name) }}&background=random';"
                            class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <a href="{{ url('/booking/' . $photographer->id) }}">
                                <div class="font-bold text-lg text-gray-800">
                                    {{ $photographer->name }}
                                </div>
                            </a>
                        </div>
                    </div>
                    <a href="{{ url('/booking') }}" class="btn-primary-header !px-4 !py-2 !text-sm">
                        Bỏ chọn
                    </a>
                    @else
                    <div class="text-gray-900 font-medium">
                        Đặt lịch trực tiếp với Nhiếp ảnh gia yêu thích.
                    </div>
                    <div>
                        <a href="{{ url('/photographers') }}">Thử ngay</a>
                    </div>
                    @endif
                </div>
            </div>

            <section class="space-y-4">
                <h2 class="text-xl font-bold">Chi tiết buổi chụp <span class="text-red-500">*</span></h2>
                <div><label class="font-bold text-sm">Tiêu đề <span class="text-red-500">*</span></label><input
                        name="title" form="bookingForm" id="shootTitle" class="form-input" placeholder="VD: Chụp ảnh kỷ yếu cùng bạn bè">
                </div>
                <div><label class="font-bold text-sm">Mô tả concept</label><textarea
                        name="description" form="bookingForm" id="shootDesc" rows="2" class="form-input" placeholder="Giúp nhiếp ảnh gia hình dung phong cách bạn mong muốn..." maxlength="500"></textarea></div>
            </section>

            <section>
                <h2 class="text-xl font-bold">Chọn thể loại <span class="text-red-500">*</span></h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-4" id="categoryGroup">
                    <div class="category-card" data-type="category" data-id="1" data-value="Cá nhân">
                        <div class="aspect-[4/3] overflow-hidden"><img
                                src="https://i.pinimg.com/736x/32/96/c4/3296c4df151b1022ca9235db264a856e.jpg"
                                class="w-full h-full object-cover"></div>
                        <div class="p-2 text-center">
                            <p class="font-bold text-sm">Cá nhân</p>
                            <p class="text-[12px] text-gray-400 mt-1">(1 Người)</p>
                            <input type="hidden" class="card-participants" value="1">
                        </div>
                    </div>
                    <div class="category-card" data-type="category" data-id="2" data-value="Cặp đôi">
                        <div class="aspect-[4/3] overflow-hidden"><img
                                src="https://i.pinimg.com/736x/68/c8/60/68c860eb789d48c3ef4715cd23686f36.jpg"
                                class="w-full h-full object-cover"></div>
                        <div class="p-2 text-center">
                            <p class="font-bold text-sm">Cặp đôi</p>
                            <p class="text-[12px] text-gray-400 mt-1">(2 Người)</p>
                            <input type="hidden" class="card-participants" value="2">
                        </div>
                    </div>
                    <div class="category-card" data-type="category" data-id="3" data-value="Gia đình">
                        <div class="aspect-[4/3] overflow-hidden"><img
                                src="https://i.pinimg.com/736x/8c/fb/1b/8cfb1b1548620c59c1c19eced28f5f46.jpg"
                                class="w-full h-full object-cover"></div>
                        <div class="p-2 text-center relative">
                            <p class="font-bold text-sm">Gia đình</p>
                            <div class="relative mt-1">
                                <select class="card-participants absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    @for($i=3; $i<=10; $i++)
                                    <option value="{{$i}}">{{$i}} Người</option>
                                    @endfor
                                </select>
                                <p class="text-[12px] text-gray-500 card-participants-text pointer-events-none">(3-10 Người) ▾</p>
                            </div>
                        </div>
                    </div>
                    <div class="category-card" data-type="category" data-id="4" data-value="Nhóm">
                        <div class="aspect-[4/3] overflow-hidden"><img
                                src="https://i.pinimg.com/1200x/f4/ec/48/f4ec4838a7dc3987190198f500d41391.jpg"
                                class="w-full h-full object-cover"></div>
                        <div class="p-2 text-center relative">
                            <p class="font-bold text-sm">Nhóm</p>
                            <div class="relative mt-1">
                                <select class="card-participants absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    @for($i=2; $i<=10; $i++)
                                    <option value="{{$i}}">{{$i}} Người</option>
                                    @endfor
                                </select>
                                <p class="text-[12px] text-gray-500 card-participants-text pointer-events-none">(2-10 Người) ▾</p>
                            </div>
                        </div>
                    </div>
                    <div class="category-card" data-type="category" data-id="5" data-value="HSSV">
                        <div class="aspect-[4/3] overflow-hidden"><img
                                src="https://i.pinimg.com/736x/63/f9/b1/63f9b16cc2a226c624df7a13ed741df9.jpg"
                                class="w-full h-full object-cover"></div>
                        <div class="p-2 text-center relative">
                            <p class="font-bold text-sm">HSSV</p>
                            <div class="relative mt-1">
                                <select class="card-participants absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    @for($i=1; $i<=10; $i++)
                                    <option value="{{$i}}">{{$i}} Người</option>
                                    @endfor
                                </select>
                                <p class="text-[12px] text-gray-500 card-participants-text pointer-events-none">(1-10 Người) ▾</p>
                            </div>
                        </div>
                    </div>
                    <div class="category-card" data-type="category" data-id="6" data-value="Sự kiện">
                        <div class="aspect-[4/3] overflow-hidden"><img
                                src="https://i.pinimg.com/1200x/49/8e/0f/498e0f47529f9c4ff7105a293265ce8a.jpg"
                                class="w-full h-full object-cover"></div>
                        <div class="p-2 text-center">
                            <p class="font-bold text-sm">Sự kiện</p>
                            <p class="text-[12px] text-gray-400 mt-1">Liên hệ</p>
                            <input type="hidden" class="card-participants" value="10">
                        </div>
                    </div>
                </div>
            </section>

            <section>
                <h2 class="text-xl font-bold">Chọn bối cảnh <span class="text-red-500">*</span></h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4" id="contextGroup">
                    <div class="category-card" data-type="context" data-value="1"><img
                            src="https://i.pinimg.com/1200x/9e/e9/a1/9ee9a1c50c3e9fd030ca52212fafe374.jpg"
                            class="h-20 w-full object-cover">
                        <p class="py-1 text-center text-xs font-bold">Ngoại cảnh</p>
                    </div>
                    <div class="category-card" data-type="context" data-value="2"><img
                            src="https://i.pinimg.com/webp/1200x/96/1d/89/961d89f250ecf1e0dae8cde791ba5b0a.webp"
                            class="h-20 w-full object-cover">
                        <p class="py-1 text-center text-xs font-bold">Tại nhà</p>
                    </div>
                    <div class="category-card" data-type="context" data-value="3"><img
                            src="https://i.pinimg.com/webp/1200x/ee/53/dd/ee53ddddc8801eaa90470f5c25934df9.webp"
                            class="h-20 w-full object-cover">
                        <p class="py-1 text-center text-xs font-bold">Studio</p>
                    </div>
                    <div class="category-card" data-type="context" data-value="4"><img
                            src="https://i.pinimg.com/1200x/cb/9c/00/cb9c00afd361b0399ad51aa64adbcd20.jpg"
                            class="h-20 w-full object-cover">
                        <p class="py-1 text-center text-xs font-bold">Phim trường</p>
                    </div>
                </div>
            </section>

            <section class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="text-sm font-bold">Tỉnh thành <span
                                class="text-red-500">*</span></label><select name="location_id" form="bookingForm" class="form-input">
                            @foreach ($locations as $location)
                            <option value="{{ $location->id }}">
                                {{ $location->name }}
                            </option>
                            @endforeach
                        </select></div>
                    <div><label class="text-sm font-bold">Địa chỉ chi tiết <span class="text-red-500">*</span></label><input
                            type="text" name="address" id="shootAddress" form="bookingForm" class="form-input" placeholder="Số nhà, đường..." required>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-bold mb-3">Ngày chụp dự kiến <span class="text-red-500">*</span></h2>
                    <div class="calendar-wrapper">
                        <div class="flex justify-between items-center mb-4 px-1">
                            <button id="prevMonthBtn"
                                class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center text-lg font-bold disabled:opacity-20 disabled:cursor-not-allowed">←</button>
                            <span id="monthYearDisplay" class="font-extrabold text-base month-year-text">📅 Tháng 04
                                2026</span>
                            <button id="nextMonthBtn"
                                class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center text-lg font-bold disabled:opacity-20 disabled:cursor-not-allowed">→</button>
                        </div>
                        <div class="grid grid-cols-7 gap-1 text-center mb-2">
                            <div class="weekday-header">T2</div>
                            <div class="weekday-header">T3</div>
                            <div class="weekday-header">T4</div>
                            <div class="weekday-header">T5</div>
                            <div class="weekday-header">T6</div>
                            <div class="weekday-header text-blue-500">T7</div>
                            <div class="weekday-header text-blue-500">CN</div>
                        </div>
                        <div id="calendarGrid"></div>
                        <div class="flex flex-wrap justify-center gap-4 mt-4 text-[9px] text-gray-400">
                            <span class="flex items-center gap-1"><span
                                    class="inline-block w-2.5 h-2.5 bg-gray-300 rounded-full"></span> Ngày đã qua
                                (gạch)</span>
                            <span class="flex items-center gap-1"><span
                                    class="inline-block w-2.5 h-2.5 bg-[#30CFD0] rounded-full"></span> Ngày được
                                chọn</span>
                            <span class="flex items-center gap-1"><span
                                    class="inline-block w-2.5 h-2.5 bg-blue-100 rounded-full"></span> Hôm nay</span>
                        </div>
                    </div>
                </div>
            </section>

            <section>
                <!-- Khối AI Gợi ý Giá -->
                <div id="popoPriceSuggestBox" class="bg-orange-50 border border-orange-100 rounded-xl p-4 mb-4 flex items-start gap-3 transition-all hidden">
                    <div class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-orange-100 rounded-full text-2xl">🤖</div>
                    <div>
                        <p class="text-xs font-bold text-orange-600 mb-1">Trợ lý Popo</p>
                        <p class="text-sm text-gray-700">Với yêu cầu này, bạn có thể tham khảo mức giá <strong id="popoSuggestedPrice" class="text-orange-600">800.000</strong> VNĐ nhé!</p>
                        <button type="button" onclick="applyPopoPrice()" class="mt-2 text-xs font-bold text-orange-500 border border-orange-500 rounded-full px-3 py-1 hover:bg-orange-500 hover:text-white transition">Áp dụng ngay!</button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-3">
                    <div>
                        <label class="text-xs text-gray-500 font-semibold">Mức giá mong muốn (VNĐ) *</label><input name="price"
                            form="bookingForm" id="priceMin" class="form-input font-semibold text-sm" placeholder="500,000" value="500,000">
                    </div>
                </div>
            </section>
        </div>

        <div class="w-full lg:w-[360px]">
            <div class="sticky top-28 space-y-5">
                <div id="popoChatContainer" class="bg-white rounded-2xl p-5 border border-gray-100 shadow-md transition-all duration-300 flex flex-col">
                    <!-- Nút mở chat -->
                    <div id="popoTrigger" class="popo-assistant cursor-pointer hover:bg-blue-50 transition popo-trigger-pulse" style="margin-bottom: 0; padding: 16px;" onclick="togglePopoChat()">
                        <div class="popo-title text-base flex items-center gap-2">
                            <span class="popo-avatar w-7 h-7 text-sm flex items-center justify-center bg-blue-100 rounded-full">🤖</span> 
                            <span class="font-bold text-blue-800">Trợ lý Popo</span>
                        </div>
                        <p class="text-sm mt-2 text-gray-600">Nhấn vào đây để đặt câu hỏi cho Popo nhé!</p>
                    </div>

                    <!-- Khung chat (ẩn mặc định) -->
                    <div id="popoChatbox" class="hidden flex flex-col h-[350px] min-h-0 transition-all duration-300">
                        <div class="flex justify-between items-center mb-3 border-b pb-2">
                            <div class="font-bold text-blue-800 flex items-center gap-2">
                                <span class="text-lg">🤖</span> Trợ lý Popo
                            </div>
                            <div class="flex items-center gap-1">
                                <button onclick="toggleMaximizeChat()" class="text-gray-400 hover:text-blue-500 transition font-bold bg-gray-100 hover:bg-blue-50 w-6 h-6 rounded-full flex items-center justify-center" title="Phóng to / Thu nhỏ">⤢</button>
                                <button onclick="togglePopoChat()" class="text-gray-400 hover:text-red-500 transition font-bold bg-gray-100 hover:bg-red-50 w-6 h-6 rounded-full flex items-center justify-center" title="Đóng">✕</button>
                            </div>
                        </div>
                        <div id="popoChatHistory" class="flex-1 min-h-0 overflow-y-auto text-sm space-y-4 mb-3 p-3 bg-gray-50 rounded-xl custom-scrollbar border border-gray-100">
                            <div class="flex gap-2 msg-anim">
                                <span class="text-lg">🤖</span>
                                <div class="bg-blue-50 border border-blue-100 text-blue-900 p-2 px-3 rounded-xl rounded-tl-none shadow-sm" style="max-width: 85%; word-break: break-word;">
                                    Xin chào! Popo có thể giúp gì cho buổi chụp của bạn?
                                </div>
                            </div>
                        </div>
                        <div class="flex relative w-full">
                            <input type="text" id="popoChatInput" class="form-input flex-1 w-full text-sm !rounded-full !py-2 !pr-10" style="box-sizing: border-box;" placeholder="Hỏi Popo...">
                            <button onclick="sendPopoMessage()" class="absolute right-1 top-1 w-8 h-8 flex items-center justify-center bg-[#30CFD0] text-white rounded-full hover:bg-blue-500 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                @if(auth()->check() && auth()->user()->role == 1)
                <button type="submit" form="bookingForm" id="bookingBtn" class="w-full btn-poto py-3 rounded-xl text-white font-bold shadow-md">📅
                    GỬI YÊU CẦU ĐẶT LỊCH</button>
                @elseif(!auth()->check())
                <a href="{{ url('/login') }}" class="w-full btn-poto py-3 rounded-xl text-white font-bold shadow-md block text-center bg-gray-500 hover:bg-gray-600 transition">📅
                    ĐĂNG NHẬP ĐỂ ĐẶT LỊCH</a>
                @else
                <button type="button" class="w-full btn-poto py-3 rounded-xl text-white font-bold shadow-md opacity-50 cursor-not-allowed">📅
                    CHỈ KHÁCH HÀNG MỚI CÓ THỂ ĐẶT LỊCH</button>
                @endif
                <p id="bookingMessage" class="text-xs text-center text-green-700 mt-2"></p>
                <div class="bg-blue-50 p-3 rounded-xl text-xs text-center"><span class="font-bold">📞 Cần hỗ
                        trợ?</span> Hotline 1900 6369</div>
            </div>
        </div>
    </div>
</main>


<script>
    let popoChatHistoryData = [];
    let selectedDate = null;
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    let displayMonth = today.getMonth();
    let displayYear = today.getFullYear();

    const startLimitDate = new Date(today.getFullYear(), today.getMonth(), 1);
    const endLimitDate = new Date(today.getFullYear(), today.getMonth() + 5, 1);

    function getMinAllowedDate() {
        let minDate = new Date(today);
        minDate.setDate(today.getDate() + 2);
        return minDate;
    }

    function isSelectable(dateObj) {
        const minAllowed = getMinAllowedDate();
        return dateObj >= minAllowed;
    }

    function renderCalendar() {
        const calendarGrid = document.getElementById('calendarGrid');
        const monthDisplay = document.getElementById('monthYearDisplay');
        if (!calendarGrid) return;

        const monthFormatted = (displayMonth + 1).toString().padStart(2, '0');
        monthDisplay.innerHTML = `📅 Tháng ${monthFormatted} ${displayYear}`;

        document.getElementById('prevMonthBtn').disabled = (new Date(displayYear, displayMonth, 1) <= startLimitDate);
        document.getElementById('nextMonthBtn').disabled = (new Date(displayYear, displayMonth, 1) >= endLimitDate);

        calendarGrid.innerHTML = '';
        let firstDayOfMonth = new Date(displayYear, displayMonth, 1).getDay();
        let offset = firstDayOfMonth === 0 ? 6 : firstDayOfMonth - 1;
        let daysInMonth = new Date(displayYear, displayMonth + 1, 0).getDate();

        for (let i = 0; i < offset; i++) {
            const emptyDiv = document.createElement('div');
            emptyDiv.classList.add('calendar-day', 'empty-cell');
            calendarGrid.appendChild(emptyDiv);
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const cellDate = new Date(displayYear, displayMonth, d);
            cellDate.setHours(0, 0, 0, 0);
            const dayDiv = document.createElement('div');
            dayDiv.textContent = d;
            dayDiv.classList.add('calendar-day');

            const isPastDisabled = !isSelectable(cellDate);
            const isTodayFlag = (cellDate.getTime() === today.getTime());

            if (isPastDisabled) {
                dayDiv.classList.add('disabled-past');
            } else {
                dayDiv.classList.add('valid-day');
                dayDiv.addEventListener('click', () => {
                    document.querySelectorAll('.calendar-day.selected-day').forEach(el => el.classList.remove('selected-day'));
                    dayDiv.classList.add('selected-day');
                    selectedDate = new Date(cellDate);

                    // CẬP NHẬT GIÁ TRỊ VÀO INPUT ẨN (Định dạng chuẩn YYYY-MM-DD để DB dễ xử lý)
                    const resYear = selectedDate.getFullYear();
                    const resMonth = String(selectedDate.getMonth() + 1).padStart(2, '0');
                    const resDay = String(selectedDate.getDate()).padStart(2, '0');
                    document.getElementById('booking_date').value = `${resYear}-${resMonth}-${resDay}`;

                    updateBookingButtonState();
                });
            }
            if (isTodayFlag && !isPastDisabled) dayDiv.classList.add('today-mark');
            if (selectedDate && selectedDate.getTime() === cellDate.getTime()) dayDiv.classList.add('selected-day');
            calendarGrid.appendChild(dayDiv);
        }
    }

    document.getElementById('prevMonthBtn').addEventListener('click', (e) => {
        e.preventDefault(); // Tránh kích hoạt nhầm submit form
        displayMonth--;
        if (displayMonth < 0) {
            displayMonth = 11;
            displayYear--;
        }
        renderCalendar();
    });

    document.getElementById('nextMonthBtn').addEventListener('click', (e) => {
        e.preventDefault(); // Tránh kích hoạt nhầm submit form
        displayMonth++;
        if (displayMonth > 11) {
            displayMonth = 0;
            displayYear++;
        }
        renderCalendar();
    });

    function updateBookingButtonState() {
        const category = document.getElementById('category_id').value;
        const context = document.getElementById('context_value').value;
        const title = document.getElementById('shootTitle')?.value.trim();
        const address = document.getElementById('shootAddress')?.value.trim();
        const dateInput = document.getElementById('booking_date').value;

        // Lấy ID nhiếp ảnh gia từ ô input ẩn vừa thêm ở trên
        const photographerId = document.getElementById('photographer_id').value;

        let priceRaw = document.getElementById('priceMin')?.value.replace(/[^0-9]/g, '') || '';

        // BẮT BUỘC phải có photographerId thì biến isValid mới bằng true
        const isValid = photographerId && category && context && dateInput && title && address && priceRaw;

        const bookingBtn = document.getElementById('bookingBtn');
        if (bookingBtn) {
            bookingBtn.disabled = !isValid;
        }

        updatePopoPriceSuggestion();
    }

    function updatePopoPriceSuggestion() {
        const catId = document.getElementById('category_id').value;
        const ctxVal = document.getElementById('context_value').value;
        const participants = parseInt(document.getElementById('participants').value) || 1;
        
        if (!catId) return;

        let basePrice = 800000;
        
        if (catId == "1") {
            // Cá nhân: 800k (mặc định 1 người)
            basePrice = 800000;
        } else if (catId == "2") {
            // Cặp đôi: 1tr2 (mặc định 2 người)
            basePrice = 1200000;
        } else if (catId == "3") {
            // Gia đình: gốc 1tr5 (cho 3 người), thêm 1 người + 200k
            basePrice = 1500000 + (Math.max(0, participants - 3) * 200000);
        } else if (catId == "4") {
            // Nhóm: gốc 1tr (cho 2 người), thêm 1 người + 150k
            basePrice = 1000000 + (Math.max(0, participants - 2) * 150000);
        } else if (catId == "5") {
            // HSSV: gốc 800k (cho 1 người), thêm 1 người + 200k
            basePrice = 800000 + (Math.max(0, participants - 1) * 200000);
        } else if (catId == "6") {
            // Sự kiện: 2tr
            basePrice = 2000000;
        }

        let addon = 0;
        if (ctxVal == "1") addon = 0; // Ngoại cảnh
        else if (ctxVal == "2") addon = 500000; // Tại nhà
        else if (ctxVal == "3") addon = 600000; // Studio
        else if (ctxVal == "4") addon = 1000000; // Phim trường

        const totalPrice = basePrice + addon;
        
        document.getElementById('popoSuggestedPrice').innerText = totalPrice.toLocaleString('vi-VN');
        document.getElementById('popoPriceSuggestBox').classList.remove('hidden');
    }

    function applyPopoPrice() {
        const priceStr = document.getElementById('popoSuggestedPrice').innerText;
        document.getElementById('priceMin').value = priceStr;
        // Kích hoạt lại update state để validate nút bấm
        updateBookingButtonState();
    }

    function formatPriceInputs() {
        const handler = (e) => {
            let val = e.target.value.replace(/\D/g, '');
            e.target.value = val ? parseInt(val).toLocaleString('vi-VN') : '';
            updateBookingButtonState();
        };

        // Chỉ bắt sự kiện cho 1 ô priceMin độc nhất
        const priceMin = document.getElementById('priceMin');
        if (priceMin) {
            priceMin.addEventListener('input', handler);
            handler({
                target: priceMin
            }); // Định dạng lại dấu phẩy ngay khi tải trang
        }
    }

    function initSelectionCards() {
        document.querySelectorAll('.category-card').forEach(card => {
            card.addEventListener('click', () => {
                const type = card.getAttribute('data-type');
                if (type === 'category') {
                    const parentGroup = document.getElementById('categoryGroup');
                    parentGroup.querySelectorAll('.category-card').forEach(c => c.classList.remove('active'));
                    card.classList.add('active');
                    // Gán ID thể loại vào input ẩn
                    document.getElementById('category_id').value = card.getAttribute('data-id');

                    // Gán số người từ thẻ hiện tại vào input ẩn
                    const partInput = card.querySelector('.card-participants');
                    if(partInput) {
                        document.getElementById('participants').value = partInput.value;
                    }
                } else if (type === 'context') {
                    const parentGroup = document.getElementById('contextGroup');
                    parentGroup.querySelectorAll('.category-card').forEach(c => c.classList.remove('active'));
                    card.classList.add('active');
                    // Gán giá trị bối cảnh vào input ẩn
                    document.getElementById('context_value').value = card.getAttribute('data-value');
                }
                updateBookingButtonState();
            });
        });

        // Cập nhật số người khi thay đổi ô select bên trong thẻ Thể loại
        document.querySelectorAll('.card-participants').forEach(input => {
            input.addEventListener('change', function(e) {
                // Chặn sự kiện click để không làm click 2 lần thẻ div
                e.stopPropagation();
                
                const card = this.closest('.category-card');

                // Cập nhật text hiển thị
                const textSpan = card.querySelector('.card-participants-text');
                if(textSpan) {
                    textSpan.innerText = '(' + this.value + ' Người) ▾';
                }

                // Nếu thẻ hiện tại chưa được chọn thì chọn nó
                if (!card.classList.contains('active')) {
                    card.click();
                } else {
                    document.getElementById('participants').value = this.value;
                    updateBookingButtonState();
                }
            });
            // Ngăn sự kiện click của select nổi bọt lên category-card
            input.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    }

    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const previewContainer = document.getElementById('imagePreviewContainer');
    let currentImages = [];

    function handleFiles(files) {
        const remaining = 5 - currentImages.length;
        const toAdd = Array.from(files).slice(0, remaining);
        toAdd.forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    currentImages.push(e.target.result);
                    updateImagePreview();
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function updateImagePreview() {
        if (!previewContainer) return;
        previewContainer.innerHTML = '';
        currentImages.forEach((src, idx) => {
            const img = document.createElement('img');
            img.src = src;
            img.classList.add('preview-img');
            img.addEventListener('click', (e) => {
                e.stopPropagation();
                currentImages.splice(idx, 1);
                updateImagePreview();
            });
            previewContainer.appendChild(img);
        });
    }

    if (uploadArea) {
        uploadArea.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', (e) => {
            handleFiles(e.target.files);
        });
    }

    // Lắng nghe sự kiện gõ tiêu đề và địa chỉ để cập nhật trạng thái nút bấm liên tục
    document.getElementById('shootTitle')?.addEventListener('input', updateBookingButtonState);
    document.getElementById('shootAddress')?.addEventListener('input', updateBookingButtonState);

    initSelectionCards();
    formatPriceInputs();
    renderCalendar();

    // Script cho Trợ lý Popo Chat
    function togglePopoChat() {
        const trigger = document.getElementById('popoTrigger');
        const chatbox = document.getElementById('popoChatbox');
        if (trigger.classList.contains('hidden')) {
            trigger.classList.remove('hidden');
            chatbox.classList.add('hidden');
            
            // Tắt phóng to nếu đang bật
            const container = document.getElementById('popoChatContainer');
            if(container.classList.contains('chat-maximized')) {
                toggleMaximizeChat();
            }
        } else {
            trigger.classList.add('hidden');
            chatbox.classList.remove('hidden');
        }
    }

    function toggleMaximizeChat() {
        const container = document.getElementById('popoChatContainer');
        const chatbox = document.getElementById('popoChatbox');
        
        container.classList.toggle('chat-maximized');
        if (container.classList.contains('chat-maximized')) {
            chatbox.classList.remove('h-[350px]');
            chatbox.classList.add('flex-1');
        } else {
            chatbox.classList.add('h-[350px]');
            chatbox.classList.remove('flex-1');
        }
    }

    function sendPopoMessage() {
        const input = document.getElementById('popoChatInput');
        const msg = input.value.trim();
        if (!msg) return;

        const history = document.getElementById('popoChatHistory');
        
        // Add user message
        const userMsgHtml = `
            <div class="flex gap-2 justify-end msg-anim">
                <div class="bg-gradient-to-r from-[#30CFD0] to-[#330867] text-white p-2 px-3 rounded-xl rounded-tr-none shadow-sm" style="max-width: 85%; word-break: break-word;">
                    ${msg}
                </div>
            </div>
        `;
        history.insertAdjacentHTML('beforeend', userMsgHtml);
        input.value = '';

        popoChatHistoryData.push({"role": "user", "content": msg});

        // Scroll to bottom
        history.scrollTop = history.scrollHeight;

        // Show typing indicator
        const typingId = 'typing-' + Date.now();
        const typingHtml = `
            <div id="${typingId}" class="flex gap-2 msg-anim">
                <span class="text-lg">🤖</span>
                <div class="typing-indicator shadow-sm">
                    <span></span><span></span><span></span>
                </div>
            </div>
        `;
        history.insertAdjacentHTML('beforeend', typingHtml);
        history.scrollTop = history.scrollHeight;

        // Gọi API AI thật
        fetch('/api/v1/match-photographers', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: msg, history: popoChatHistoryData })
        })
        .then(response => response.json())
        .then(data => {
            const typingElement = document.getElementById(typingId);
            if(typingElement) typingElement.remove();
            
            let replyHtml = '';
            
            // Lấy câu trả lời dạng text từ Python AI
            const aiText = (data.ai_analysis && data.ai_analysis.reply) ? data.ai_analysis.reply : '';

            if (data.success && data.matched_photographers && data.matched_photographers.length > 0) {
                replyHtml = `${aiText}<br><br>Dựa vào yêu cầu, Popo cũng tìm thấy <strong>${data.matched_photographers.length}</strong> nhiếp ảnh gia phù hợp: <br><ul class="list-disc pl-5 mt-2 space-y-1">`;
                data.matched_photographers.forEach(p => {
                    let photographerName = p.user && p.user.name ? p.user.name : 'Nhiếp ảnh gia vô danh';
                    replyHtml += `<li><a href="/booking/${p.id}" class="text-blue-600 font-bold hover:underline" target="_blank">${photographerName}</a></li>`;
                });
                replyHtml += `</ul><div class="mt-2 text-xs text-gray-500">Bạn có thể nhấp vào tên để xem chi tiết nhé!</div>`;
            } else if (data.success) {
                if (aiText) {
                    replyHtml = aiText;
                } else {
                    replyHtml = "Popo đã hiểu yêu cầu của bạn, nhưng hiện tại chưa tìm thấy nhiếp ảnh gia nào hoàn toàn khớp. Bạn có thể thử thay đổi yêu cầu hoặc tìm kiếm thêm nhé!";
                }
            } else {
                replyHtml = "Xin lỗi, Popo đang gặp lỗi khi xử lý dữ liệu. Bạn thử lại nha!";
            }
            
            popoChatHistoryData.push({"role": "assistant", "content": aiText || replyHtml});

            const aiMsgHtml = `
                <div class="flex gap-2 msg-anim">
                    <span class="text-lg">🤖</span>
                    <div class="bg-blue-50 border border-blue-100 text-blue-900 p-2 px-3 rounded-xl rounded-tl-none shadow-sm" style="max-width: 85%; word-break: break-word;">
                        ${replyHtml}
                    </div>
                </div>
            `;
            history.insertAdjacentHTML('beforeend', aiMsgHtml);
            setTimeout(() => {
                history.scrollTop = history.scrollHeight;
            }, 10);
        })
        .catch(error => {
            console.error(error);
            const typingElement = document.getElementById(typingId);
            if(typingElement) typingElement.remove();
            
            const errorMsgHtml = `
                <div class="flex gap-2 msg-anim">
                    <span class="text-lg">🤖</span>
                    <div class="bg-red-50 border border-red-100 text-red-600 p-2 px-3 rounded-xl rounded-tl-none shadow-sm text-xs" style="max-width: 85%; word-break: break-word;">
                        Xin lỗi, Popo đang gặp chút trục trặc mạng. Bạn thử lại sau nhé!
                    </div>
                </div>
            `;
            history.insertAdjacentHTML('beforeend', errorMsgHtml);
            history.scrollTop = history.scrollHeight;
        });
    }

    document.getElementById('popoChatInput')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendPopoMessage();
        }
    });
</script>
@endsection