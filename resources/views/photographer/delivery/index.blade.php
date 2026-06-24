@extends('photographer')

@section('content')
<div class="container my-5" style="min-height: 60vh;">
    <h2>Giao Ảnh Cho Khách Hàng (Booking #{{ $booking->id }})</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row mt-4">
        <!-- 1. Upload ảnh xem trước (Dropzone) -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">1. Tải Lên Ảnh Xem Trước (Preview)</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Kéo thả các ảnh để khách xem trước trên web. Các ảnh này sẽ được hệ thống nén nhẹ tự động.</p>
                    
                    <form action="{{ route('photographer.booking.delivery.preview', $booking->id) }}" class="dropzone" id="previewDropzone">
                        @csrf
                        <div class="dz-message" data-dz-message>
                            <span>Kéo thả ảnh hoặc click vào đây để chọn ảnh (Hỗ trợ tải nhiều ảnh)</span>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Nơi hiển thị các ảnh đã upload trước đó -->
            @if($booking->galleries->count() > 0)
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h6 class="mb-0">Ảnh đã tải lên ({{ $booking->galleries->count() }})</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($booking->galleries as $gallery)
                                <div class="col-4 mb-2">
                                    <img src="{{ asset($gallery->image_path) }}" class="img-fluid rounded" alt="Preview">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- 2. Upload file ZIP ảnh gốc -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">2. Tải Lên File .ZIP (Ảnh Gốc)</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Tải lên 1 file .ZIP chứa toàn bộ ảnh chất lượng cao. Hệ thống sẽ tự động chuyển file này lên Google Drive.</p>
                    
                    @if($booking->deliverable_zip_link)
                        <div class="alert alert-info">
                            <strong>Đã có file gốc!</strong> Khách hàng hiện đã có thể tải về. 
                            <br><a href="{{ $booking->deliverable_zip_link }}" target="_blank">Xem trên Google Drive</a>
                        </div>
                    @endif

                    <form action="{{ route('photographer.booking.delivery.zip', $booking->id) }}" method="POST" enctype="multipart/form-data" id="zipForm">
                        @csrf
                        <div class="mb-3">
                            <label for="zip_file" class="form-label">Chọn file .ZIP hoặc .RAR</label>
                            <input class="form-control" type="file" id="zip_file" name="zip_file" accept=".zip,.rar,.7z" required>
                        </div>
                        <button type="submit" class="btn btn-success" id="btnUploadZip">Bắt Đầu Tải File Gốc</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Nhúng thư viện Dropzone JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

<script>
    Dropzone.autoDiscover = false;

    $(document).ready(function() {
        // Cấu hình Dropzone
        var previewDropzone = new Dropzone("#previewDropzone", {
            paramName: "file",
            maxFilesize: 10, // Tối đa 10MB mỗi ảnh
            acceptedFiles: "image/*",
            dictDefaultMessage: "Kéo thả ảnh hoặc click để tải lên",
            success: function(file, response) {
                // Tùy chọn: Thêm ảnh vào lưới hiển thị bên dưới ngay khi upload thành công
                console.log("Upload thành công: ", response.path);
            },
            error: function(file, response) {
                console.error("Lỗi: ", response);
            }
        });

        // Xử lý khi nhấn nút upload file Zip để tránh click nhiều lần
        $('#zipForm').on('submit', function() {
            var btn = $('#btnUploadZip');
            btn.prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Đang tải lên...');
        });
    });
</script>
@endpush
