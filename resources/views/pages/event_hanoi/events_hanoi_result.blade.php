   @extends('page')
   @push('styles')
   <link rel="stylesheet" href="{{ asset('css/events_hanoi/events_hanoi.css') }}">
   @endpush
   @section('content')
   <section class="container">
       <div class="hanoi-campaign-banner"></div>
   </section>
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
               <a href="{{ route('events.hanoi.vote') }}" class="menu-btn" data-tab="vote">
                   <i class="fas fa-heart"></i> Bình chọn
               </a>
               <a href="{{ route('events.hanoi.result') }}" class="menu-btn active" data-tab="results">
                   <i class="fas fa-trophy"></i> Kết quả
               </a>
           </div>

           <!-- Right Content Panel -->
           <div class="content-panel">

               <!-- TAB 4: KẾT QUẢ -->
               <div class="tab-content active" id="results">
                   <h2 class="result-section-title">Giải <span>"Hanoi In Focus"</span></h2>

                   <div class="polaroid-gallery">

                       <!-- GIẢI CHÍNH: HANOI IN FOCUS -->
                       <div class="award-block">
                           <div class="polaroid-card">
                               <img src="https://i.pinimg.com/1200x/51/36/b7/5136b7f53ee7bf82717f916031b531e6.jpg" alt="Hồ Gươm Mờ Sương" class="polaroid-photo">
                               <div class="polaroid-brand">
                                   <span style="color:var(--hanoi-ochre); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                   <div class="instax-logo">instax<span>FUJIFILM</span></div>
                               </div>
                           </div>
                           <div class="polaroid-desc">
                               <h3>Hồ Gươm Mờ Sương</h3>
                               <p>Tháp Rùa linh thiêng trầm mặc hiện lên kỳ ảo giữa làn sương lạnh Hồ Gươm sớm đầu đông, khơi gợi xúc cảm thâm nghiêm và cổ kính của nghìn năm lịch sử...</p>
                               <div class="polaroid-author">Nguyễn Việt Hùng</div>
                           </div>
                       </div>

                       <!-- PHÂN MỤC: GIẢI HÌNH ẢNH ĐƯỢC YÊU THÍCH -->
                       <div class="award-block" style="border-top: 1px solid #f0f0f0; padding-top: 50px; margin-top: 20px;">
                           <h2 class="result-section-title">Giải <span>Hình Ảnh Được Yêu Thích</span></h2>

                           <!-- Giải Nhất -->
                           <div style="margin-bottom: 60px;">
                               <div class="award-badge-title">
                                   <i class="fas fa-crown"></i> Giải nhất
                               </div>
                               <div class="polaroid-card">
                                   <img src="https://i.pinimg.com/1200x/fd/bf/2f/fdbf2ff1450b1b7a7c367c44a2669772.jpg" alt="Gánh Hoa Rong Ruổi" class="polaroid-photo">
                                   <div class="polaroid-brand">
                                       <span style="color:var(--hanoi-ochre); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                       <div class="instax-logo">instax<span>FUJIFILM</span></div>
                                   </div>
                               </div>
                               <div class="polaroid-desc">
                                   <h3>GÁNH HOA RONG RUỔI TRÊN PHỐ CŨ (512♥)</h3>
                                   <p>Tác phẩm đầy chất thơ tái hiện những chiếc xe đạp thô sơ mang cả trời hoa cúc họa mi dịu ngọt, lan tỏa hơi thở lãng mạn len lỏi vào từng ngõ nhỏ thủ đô...</p>
                                   <div class="polaroid-author">Lê Đình Nam</div>
                               </div>
                           </div>

                           <!-- Giải Nhì -->
                           <div style="margin-bottom: 60px;">
                               <div class="award-badge-title">
                                   <i class="fas fa-medal" style="color: #bdc3c7;"></i> Giải nhì
                               </div>
                               <div class="polaroid-card">
                                   <img src="https://i.pinimg.com/736x/21/29/35/21293566f433acbf3055a0523b8cf3be.jpg" alt="Ký Ức Cầu Long Biên" class="polaroid-photo">
                                   <div class="polaroid-brand">
                                       <span style="color:var(--hanoi-ochre); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                       <div class="instax-logo">instax<span>FUJIFILM</span></div>
                                   </div>
                               </div>
                               <div class="polaroid-desc">
                                   <h3>Ký Ức Cầu Long Biên (421♥)</h3>
                                   <p>Đường sắt rỉ sét bóng loáng thời gian của cầu Long Biên oai hùng tắm trong dải nắng chiều tàn, gợi nhớ bóng dáng thủ đô xưa cũ đầy kiên cường...</p>
                                   <div class="polaroid-author">Trần Minh Đức</div>
                               </div>
                           </div>

                           <!-- Giải Ba -->
                           <div style="margin-bottom: 40px;">
                               <div class="award-badge-title">
                                   <i class="fas fa-medal" style="color: #e67e22;"></i> Giải ba
                               </div>
                               <div class="polaroid-card">
                                   <img src="https://i.pinimg.com/736x/71/ed/29/71ed29301ef94bcbb2cb23eabe21fdc2.jpg" alt="Góc Ban Công Cổ" class="polaroid-photo">
                                   <div class="polaroid-brand">
                                       <span style="color:var(--hanoi-ochre); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                       <div class="instax-logo">instax<span>FUJIFILM</span></div>
                                   </div>
                               </div>
                               <div class="polaroid-desc">
                                   <h3>GÓC BAN CÔNG CỔ(311♥)</h3>
                                   <p>Những nét chạm khắc mái ngói rêu phong thời Đông Dương xưa cùng giàn hoa giấy hồng rực tạo nên sự giao thoa kiến trúc tuyệt mỹ đầy thơ mộng...</p>
                                   <div class="polaroid-author">Bùi Linh Chi</div>
                               </div>
                           </div>
                       </div>

                       <!-- PHÂN MỤC: GIẢI CHUYÊN ĐỀ HƯƠNG VỊ HÀ NỘI -->
                       <div class="award-block" style="border-top: 1px solid #f0f0f0; padding-top: 50px; margin-top: 20px;">
                           <h2 class="result-section-title">Giải Chuyên Đề <span>"Hương Vị Hà Nội"</span></h2>

                           <div>
                               <div class="polaroid-card">
                                   <img src="https://i.pinimg.com/736x/3e/ac/09/3eac096d071f69b543f0ee411a64c3cc.jpg" alt="Hương Vị Sớm Hà Nội" class="polaroid-photo">
                                   <div class="polaroid-brand">
                                       <span style="color:var(--hanoi-ochre); font-weight:700;"><i class="fas fa-camera"></i> photonow</span>
                                       <div class="instax-logo">instax<span>FUJIFILM</span></div>
                                   </div>
                               </div>
                               <div class="polaroid-desc">
                                   <h3>Hương Vị Sớm Hà Nội</h3>
                                   <p>Một góc cà phê trứng nóng hổi nghi ngút khói giữa làn sương lạnh đầu thu, nơi lòng người dịu lại, chầm chậm cảm nhận nhịp sống thong dong tinh tế của Hà Thành...</p>
                                   <div class="polaroid-author">Đỗ Thanh Nhã</div>
                               </div>
                           </div>
                       </div>

                   </div>
               </div>

           </div>
       </div>
   </section>
   @endsection
   @push('scripts')
   <script src="{{ asset('js/events_hanoi.js') }}"></script>
   @endpush