<?php

namespace App\Http\Controllers\Photographer;

use App\Http\Controllers\Controller;
use App\Models\Photographer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rating;
use App\Models\Portfolio;
use App\Models\Location;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class PhotographerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $photographer = Photographer::with([
            'user',
            'location',
            'portfolios' => function($query) {
                $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
            },
            'categories'
        ])
            ->where('user_id', Auth::id())
            ->first();

        if (!$photographer) {
            return redirect('/register-photographer');
        }

        $ratings = Rating::where('photographer_id', $photographer->id)
            ->with('user')
            ->latest()
            ->paginate(10);
        $locations = Location::all();
        $categories = Category::all();

        return view('photographer.profile.show', [
            'photographer' => $photographer,
            'ratings' => $ratings,
            'portfolios'   => $photographer->portfolios,
            'locations'    => $locations,
            'categories'   => $categories
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $photographer = Photographer::where('user_id', Auth::id())->first();
        $locations = Location::all();
        $categories = Category::all();

        return view('photographer.profile.edit', [
            'photographer' => $photographer,
            'locations' => $locations,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'bio' => 'nullable|string',
            'exp_years' => 'required|integer',
            'location_id' => 'required|exists:locations,id',
            'devices' => 'required|string',
            'address' => 'nullable|string',
        ]);

        $photographer = Photographer::where('user_id', Auth::id())->first();
        $photographer->update($request->only([
            'bio',
            'exp_years',
            'location_id',
            'devices',
            'address'
        ]));

        // Update categories
        if ($request->has('categories')) {
            $photographer->categories()->sync($request->categories);
        }

        return redirect()->route('photographer.profile.index')
            ->with('success', 'Cập nhật thành công');
    }

    // Upload portfolio image
    public function uploadPortfolio(Request $request)
{
    $request->validate([
        'portfolio_images' => 'required|array|max:10',
        'portfolio_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
    ], [
        'portfolio_images.required' => 'Bạn chưa chọn ảnh nào.',
        'portfolio_images.max' => 'Bạn chỉ được tải lên tối đa 10 ảnh mỗi lần.',
        'portfolio_images.*.image' => 'File tải lên phải là hình ảnh.',
        'portfolio_images.*.mimes' => 'Một số ảnh sai định dạng (chỉ hỗ trợ JPG, PNG, GIF, WEBP). Hãy kiểm tra lại file của bạn có bị đổi đuôi hoặc là định dạng RAW (.arw, .cr3) hay không.',
        'portfolio_images.*.max' => 'Có ảnh vượt quá dung lượng cho phép (tối đa 10MB/ảnh).',
    ]);

    // 2. Lấy hồ sơ thợ ảnh
    /** @var \App\Models\User $user */
    $user = Auth::user();
    // Đảm bảo hồ sơ tồn tại
    $photographer = $user->photographer()->firstOrCreate(['user_id' => $user->id]);

    // 3. Vòng lặp lưu từng ảnh
    if ($request->hasFile('portfolio_images')) {
        $count = 0;
        $maxSortOrder = $photographer->portfolios()->max('sort_order') ?? 0;

        foreach ($request->file('portfolio_images') as $file) {
            // Lưu ảnh vào public/portfolios
            $path = $file->store('portfolios', 'public');
            
            $maxSortOrder++;

            $photographer->portfolios()->create([
                'image' => $path,
                'sort_order' => $maxSortOrder
            ]);
            $count++;
        }

        return redirect()->back()->with('success', 'Đã tải lên thành công ' . $count . ' ảnh!');
    }

    return redirect()->back()->with('error', 'Không có ảnh nào được tải lên.');
}

    // Xóa portfolio image (lẻ - cũ)
    public function deletePortfolio($imageId)
    {
        $image = Portfolio::findOrFail($imageId);
        $photographer = Photographer::where('user_id', Auth::id())->first();

        if ($image->photographer_id != $photographer->id) {
            abort(403);
        }

        $image->delete();
        return redirect()->route('photographer.profile.index')
            ->with('success', 'Xóa ảnh thành công');
    }

    // Xóa hàng loạt portfolio images
    public function deleteMultiplePortfolio(Request $request)
    {
        $request->validate([
            'image_ids' => 'required|array',
            'image_ids.*' => 'exists:portfolios,id'
        ]);

        $photographer = Photographer::where('user_id', Auth::id())->first();

        // Chỉ xóa những ảnh thuộc về nhiếp ảnh gia này
        $deletedCount = Portfolio::whereIn('id', $request->image_ids)
            ->where('photographer_id', $photographer->id)
            ->delete();

        return redirect()->route('photographer.profile.index')
            ->with('success', 'Đã xóa ' . $deletedCount . ' ảnh thành công');
    }

    // Cập nhật thứ tự hiển thị portfolio
    public function updateOrder(Request $request)
    {
        $request->validate([
            'ordered_ids' => 'required|array',
            'ordered_ids.*' => 'exists:portfolios,id'
        ]);

        $photographer = Photographer::where('user_id', Auth::id())->first();

        if (!$photographer) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy thông tin nhiếp ảnh gia.'], 404);
        }

        $orderedIds = $request->ordered_ids;
        $order = 1;

        // Vòng lặp cập nhật từng portfolio
        foreach ($orderedIds as $id) {
            Portfolio::where('id', $id)
                ->where('photographer_id', $photographer->id)
                ->update(['sort_order' => $order]);
            $order++;
        }

        return response()->json(['success' => true, 'message' => 'Cập nhật thứ tự thành công.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function uploadAvatar(Request $request)
    {
        // 1. Kiểm tra tính hợp lệ của file (Kiểm tra đuôi ảnh và dung lượng max 2MB)
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user(); // Lấy thông tin user hiện tại đang đăng nhập

        // 2. Kiểm tra xem người dùng đã chọn file chưa
        if ($request->hasFile('avatar')) {

            // Xóa ảnh đại diện cũ trên ổ cứng (nếu có) để tránh làm rác server
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Lưu file ảnh mới vào thư mục: storage/app/public/avatars
            // Hàm store() sẽ tự động tạo tên file ngẫu nhiên băm mã hóa để không bao giờ bị trùng lặp
            $path = $request->file('avatar')->store('avatars', 'public');

            // 3. Cập nhật lại đường dẫn file mới vào cột 'avatar' trong bảng users
            $user->avatar = $path;
            User::where('id', Auth::id())->update(['avatar' => $path]);

            return redirect()->back()->with('success', 'Cập nhật ảnh đại diện thành công!');
        }

        return redirect()->back()->with('error', 'Không thể tải ảnh lên.');
    }
    public function uploadCover(Request $request)
    {
        // 1. Validate
        $request->validate([
            'cover_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // XỬ LÝ LỖI NULL: Lấy hồ sơ photographer, nếu chưa có thì tự động tạo mới
        // Lệnh firstOrCreate sẽ tìm xem user_id này đã có trong bảng photographers chưa, 
        // nếu chưa nó sẽ tự INSERT một dòng mới cứng vào DB.
        $photographer = $user->photographer()->firstOrCreate([
            'user_id' => $user->id
        ]);

        // 2. Kiểm tra file và lưu ảnh
        if ($request->hasFile('cover_photo')) {

            // Xóa ảnh bìa cũ trên ổ cứng (nếu có)
            if ($photographer->cover_photo && Storage::disk('public')->exists($photographer->cover_photo)) {
                Storage::disk('public')->delete($photographer->cover_photo);
            }

            // Lưu file ảnh bìa mới vào thư mục: storage/app/public/covers
            $path = $request->file('cover_photo')->store('covers', 'public');

            // 3. Cập nhật đường dẫn ảnh vào Model
            $photographer->cover_photo = $path;
            $photographer->save();

            return redirect()->back()->with('success', 'Cập nhật ảnh bìa thành công!');
        }

        return redirect()->back()->with('error', 'Không thể tải ảnh bìa lên.');
    }

    public function updateProfileInfo(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:1,2,3',
            'address' => 'required|string|max:255',
            'link_profile' => 'required|url|max:255',
            'bio' => 'nullable|string|max:1000',
            'exp_years' => 'required|in:1,2,3,4',
            'location_id' => 'required|exists:locations,id',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'woking_model' => 'required|in:1,2',
            'devices' => 'required|string|max:500',
            'new_field' => 'nullable|string|max:1000',
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:100',
            'cccd_front' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'cccd_back' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->name = $request->input('name');
        $user->date = $request->input('date');
        $user->phone = $request->input('phone');
        $user->save();

        $photographer = $user->photographer()->firstOrCreate(['user_id' => $user->id]);
        $photographer->gender = $request->input('gender');
        $photographer->address = $request->input('address');
        $photographer->link_profile = $request->input('link_profile');
        $photographer->bio = $request->input('bio');
        $photographer->exp_years = $request->input('exp_years');
        $photographer->location_id = $request->input('location_id');
        $photographer->woking_model = $request->input('woking_model');
        $photographer->devices = $request->input('devices');
        $photographer->new_field = $request->input('new_field');
        $photographer->bank_name = $request->input('bank_name');
        $photographer->account_number = $request->input('account_number');
        $photographer->account_name = strtoupper($request->input('account_name'));

        if ($request->hasFile('cccd_front')) {
            if ($photographer->cccd_front && Storage::disk('public')->exists($photographer->cccd_front)) {
                Storage::disk('public')->delete($photographer->cccd_front);
            }
            $photographer->cccd_front = $request->file('cccd_front')->store('cccd', 'public');
        }

        if ($request->hasFile('cccd_back')) {
            if ($photographer->cccd_back && Storage::disk('public')->exists($photographer->cccd_back)) {
                Storage::disk('public')->delete($photographer->cccd_back);
            }
            $photographer->cccd_back = $request->file('cccd_back')->store('cccd', 'public');
        }

        $photographer->save();

        if ($request->has('categories')) {
            $photographer->categories()->sync($request->input('categories'));
        }

        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.'
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Mật khẩu hiện tại không chính xác.');
        }

        $user->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Đổi mật khẩu thành công!');
    }
}
