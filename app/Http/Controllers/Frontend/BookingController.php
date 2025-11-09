<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\BookingRequest;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\BookingActivity;
use App\Models\Food;
use App\Models\Province;
use App\Models\District;
use App\Models\SubDistrict;
use App\Services\LineMessagingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('activities')
            ->latest()
            ->paginate(10);
            
        return view('frontend.bookings.index', compact('bookings'));
    }

    // Method removed as it's no longer used - functionality moved to create.blade.php
    

    public function create()
    {
        $activities = Activity::where('is_active', true)->get();
        $provinces = Province::orderBy('name_th')->get();
        $foods = Food::where('is_active', true)->get();
        
        // ดึงข้อมูลอำเภอและตำบลทั้งหมด
        $districts = District::orderBy('name_th')->get();
        $subDistricts = SubDistrict::orderBy('name_th')->get();
        
        return view('frontend.bookings.create', compact('activities', 'provinces', 'foods', 'districts', 'subDistricts'));
    }

    public function store(BookingRequest $request)
    {
        // ตรวจสอบว่าผู้ใช้ login หรือยัง
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'กรุณาเข้าสู่ระบบก่อนทำการจอง');
        }

        // Start transaction
        \DB::beginTransaction();

        try {
            // Debug: Log request data
            \Log::info('Booking request data:', $request->all());
            
            // เนื่องจากใช้ BookingRequest แล้ว ไม่ต้อง validate ซ้ำ
            // Get location names
            $province = Province::findOrFail($request->province_id);
            $district = District::findOrFail($request->district_id);
            $subDistrict = SubDistrict::findOrFail($request->sub_district_id);

            // สร้างการจอง
            $booking = new Booking([
                'user_id' => auth()->id(),
                'school_name' => $request->school_name,
                'province' => $province->name_th,
                'district' => $district->name_th,
                'sub_district' => $subDistrict->name_th,
                'coordinator_name' => $request->coordinator_name,
                'phone' => $request->phone,
                'line_id' => $request->line_id,
                'booking_date' => $request->booking_date,
                'arrival_time' => $request->arrival_time,
                'student_count' => $request->student_count ?? 0,
                'grade_level' => $request->grade_level,
                'teacher_count' => $request->teacher_count ?? 0,
                'parent_count' => $request->parent_count ?? 0,
                'notes' => $request->notes,
                'status' => 'pending',
                'total_price' => 0
            ]);

            $booking->save();

            // เพิ่มกิจกรรมและคำนวณราคา
            $totalPrice = 0;
            
            // บันทึกกิจกรรม (ถ้ามี)
            if ($request->has('activities') && is_array($request->activities)) {
                foreach ($request->activities as $key => $activityId) {
                    $activity = Activity::findOrFail($activityId);
                    $participants = $request->activity_participants[$key] ?? 1;
                    
                    // ใช้จำนวนที่ระบุมา หรือ 1 เป็นค่า default
                    $participants = max(1, (int)$participants);
                    
                    $bookingActivity = new BookingActivity([
                        'booking_id' => $booking->id,
                        'activity_id' => $activityId,
                        'participant_count' => $participants,
                        'price' => $activity->price
                    ]);
                    $bookingActivity->save();
                    
                    $totalPrice += $activity->price * $participants;
                }
            }

            // บันทึกข้อมูลอาหาร (ถ้ามี)
            if ($request->has('foods') && is_array($request->foods)) {
                foreach ($request->foods as $index => $foodId) {
                    $food = Food::findOrFail($foodId);
                    $quantity = $request->food_quantities[$index] ?? 1;
                    
                    if ($quantity > 0) {
                        $booking->foods()->attach($foodId, [
                            'quantity' => $quantity,
                            'price' => $food->price
                        ]);
                        
                        // เพิ่มราคาอาหารเข้าไปในราคารวม
                        $totalPrice += ($food->price * $quantity);
                    }
                }
            }

            // อัพเดทราคารวม
            $booking->update(['total_price' => $totalPrice]);

            \DB::commit();

            // ส่งการแจ้งเตือน LINE เมื่อจองสำเร็จ
            try {
                $lineService = new LineMessagingService();
                $user = auth()->user();
                
                // โหลดความสัมพันธ์ที่จำเป็น
                $booking->load(['activities', 'foods', 'user']);
                
                $lineService->sendBookingNotification($user, $booking);
                
                Log::info('LINE notification attempt', [
                    'user_id' => $user->id,
                    'booking_id' => $booking->id,
                    'has_line_id' => !empty($user->line_user_id)
                ]);
            } catch (\Exception $e) {
                // ไม่ให้ error ของ LINE ส่งผลต่อการจองหลัก
                Log::error('Failed to send LINE notification: ' . $e->getMessage(), [
                    'booking_id' => $booking->id,
                    'user_id' => auth()->id()
                ]);
            }

        return redirect()->route('profile.booking-history')
            ->with('success', 'จองกิจกรรมสำเร็จ กรุณารอการยืนยันจากเจ้าหน้าที่');

    } catch (\Exception $e) {
        \DB::rollback();
        
        // Log detailed error for debugging
        \Log::error('Booking creation failed', [
            'user_id' => auth()->id(),
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request_data' => $request->all()
        ]);
        
        return back()
            ->withInput()
            ->with('error', 'เกิดข้อผิดพลาดในการบันทึกการจอง: ' . $e->getMessage());
    }
}

    public function show(Booking $booking)
    {
        // ตรวจสอบว่าเป็นการจองของผู้ใช้นี้จริงๆ
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->load(['activities', 'foods']);
        $activities = Activity::where('is_active', true)->get();
        $foods = Food::where('is_active', true)->get();
        $provinces = Province::orderBy('name_th')->get();
        $districts = District::orderBy('name_th')->get();
        $subDistricts = SubDistrict::orderBy('name_th')->get();

        // Add grade levels directly in controller
        $gradeLevels = [
            'อนุบาล 1' => 'อนุบาล 1',
            'อนุบาล 2' => 'อนุบาล 2',
            'อนุบาล 3' => 'อนุบาล 3',
            'ประถมศึกษาปีที่ 1' => 'ป.1',
            'ประถมศึกษาปีที่ 2' => 'ป.2',
            'ประถมศึกษาปีที่ 3' => 'ป.3',
            'ประถมศึกษาปีที่ 4' => 'ป.4',
            'ประถมศึกษาปีที่ 5' => 'ป.5',
            'ประถมศึกษาปีที่ 6' => 'ป.6',
            'มัธยมศึกษาปีที่ 1' => 'ม.1',
            'มัธยมศึกษาปีที่ 2' => 'ม.2',
            'มัธยมศึกษาปีที่ 3' => 'ม.3',
            'มัธยมศึกษาปีที่ 4' => 'ม.4',
            'มัธยมศึกษาปีที่ 5' => 'ม.5',
            'มัธยมศึกษาปีที่ 6' => 'ม.6',
        ];

        return view('frontend.bookings.show', compact('booking', 'activities', 'foods', 'provinces', 'districts', 'subDistricts', 'gradeLevels'));
    }

    public function destroy(Booking $booking)
    {
        // ตรวจสอบว่าเป็นการจองของผู้ใช้นี้จริงๆ
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // ตรวจสอบว่าสามารถยกเลิกได้หรือไม่
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'ไม่สามารถยกเลิกการจองนี้ได้');
        }

        $booking->update([
            'status' => 'cancelled'
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'ยกเลิกการจองเรียบร้อยแล้ว');
    }

    public function addActivity(Request $request)
{
    $booking = Booking::findOrFail($request->booking_id);
    $activity = Activity::findOrFail($request->activity_id);

    // ตรวจสอบว่าเป็นเจ้าของการจอง
    if ($booking->user_id !== Auth::id()) {
        abort(403);
    }

    // ตรวจสอบว่ามีกิจกรรมนี้แล้วหรือไม่
    if ($booking->activities->contains($activity->id)) {
        return back()->with('error', 'กิจกรรมนี้ถูกเพิ่มในการจองแล้ว');
    }

    // ตรวจสอบว่ากิจกรรมพร้อมใช้งาน
    if (!$activity->is_active) {
        return back()->with('error', 'กิจกรรมนี้ไม่สามารถจองได้ในขณะนี้');
    }

    // เพิ่มกิจกรรมพร้อมจำนวนผู้เข้าร่วมและราคา
    $booking->activities()->attach($activity->id, [
        'participant_count' => $request->participant_count,
        'price' => $activity->price
    ]);

    // คำนวณราคารวมใหม่
    $newTotalPrice = $booking->total_price + ($activity->price * $request->participant_count);
    
    // อัพเดทราคารวม
    $booking->update([
        'total_price' => $newTotalPrice
    ]);

    return back()->with('success', 'เพิ่มกิจกรรมในการจองเรียบร้อยแล้ว');
}

    public function update(Request $request, Booking $booking)
{
    if ($booking->user_id !== Auth::id()) {
        abort(403);
    }

    if (!in_array($booking->status, ['pending', 'confirmed'])) {
        return back()->with('error', 'ไม่สามารถแก้ไขการจองที่ยกเลิกแล้ว');
    }

    $request->validate([
        'school_name' => 'required|string|max:255',
        'province_id' => 'required|exists:provinces,id',
        'district_id' => 'required|exists:districts,id',
        'sub_district_id' => 'required|exists:sub_districts,id',
        'coordinator_name' => 'required|string|max:255',
        'phone' => 'required|string|regex:/^[0-9]{10}$/',
        'line_id' => 'nullable|string|max:100',
        'booking_date' => 'required|date',
        'arrival_time' => 'nullable|string|max:20',
        'student_count' => 'nullable|integer|min:0',
        'grade_level' => 'nullable|string|max:50',
        'teacher_count' => 'nullable|integer|min:0',
        'parent_count' => 'nullable|integer|min:0',
        'notes' => 'nullable|string',
        'activities' => 'nullable|array',
        'activities.*' => 'exists:activities,id',
        'activity_participants' => 'nullable|array',
        'activity_participants.*' => 'integer|min:1',
        'foods' => 'nullable|array',
        'foods.*' => 'exists:foods,id',
        'food_quantities' => 'nullable|array',
        'food_quantities.*' => 'integer|min:1'
    ]);

    \DB::beginTransaction();

    try {
        // Get location names
        $province = Province::findOrFail($request->province_id);
        $district = District::findOrFail($request->district_id);
        $subDistrict = SubDistrict::findOrFail($request->sub_district_id);

        // อัพเดทข้อมูลการจอง
        $booking->update([
            'school_name' => $request->school_name,
            'province' => $province->name_th,
            'district' => $district->name_th,
            'sub_district' => $subDistrict->name_th,
            'coordinator_name' => $request->coordinator_name,
            'phone' => $request->phone,
            'line_id' => $request->line_id,
            'booking_date' => $request->booking_date,
            'arrival_time' => $request->arrival_time,
            'student_count' => $request->student_count,
            'grade_level' => $request->grade_level,
            'teacher_count' => $request->teacher_count,
            'parent_count' => $request->parent_count,
            'notes' => $request->notes
        ]);

        // อัพเดทกิจกรรม
if ($request->has('activities')) {
    // ลบกิจกรรมเดิมทั้งหมด
    $booking->activities()->detach();
    
    // เพิ่มกิจกรรมใหม่
    foreach ($request->activities as $index => $activityId) {
        $activity = Activity::findOrFail($activityId);
        $participantCount = $request->activity_participants[$index] ?? 0;
        
        $booking->activities()->attach($activityId, [
            'participant_count' => $participantCount,
            'price' => $activity->price
        ]);
    }
}

// อัพเดทอาหาร
if ($request->has('foods')) {
    // ลบอาหารเดิมทั้งหมด
    $booking->foods()->detach();
    
    // เพิ่มอาหารใหม่
    foreach ($request->foods as $index => $foodId) {
        $food = Food::findOrFail($foodId);
        $quantity = $request->food_quantities[$index] ?? 0;
        
        $booking->foods()->attach($foodId, [
            'quantity' => $quantity,
            'price' => $food->price
        ]);
    }
}

// คำนวณราคารวม
$totalPrice = 0;

// คำนวณราคากิจกรรม
foreach ($booking->fresh()->activities as $activity) {
    $totalPrice += $activity->pivot->price * $activity->pivot->participant_count;
}

// คำนวณราคาอาหาร
foreach ($booking->fresh()->foods as $food) {
    $totalPrice += $food->pivot->price * $food->pivot->quantity;
}

$booking->update(['total_price' => $totalPrice]);

        // ส่งการแจ้งเตือน LINE เมื่อมีการแก้ไขการจอง
        try {
            $user = Auth::user();
            if ($user && $user->line_user_id) {
                $lineService = new \App\Services\LineMessagingService();
                $success = $lineService->sendBookingUpdateNotification($user, $booking);
                
                \Log::info('LINE update notification attempt', [
                    'user_id' => $user->id,
                    'booking_id' => $booking->id,
                    'has_line_id' => !empty($user->line_user_id),
                    'success' => $success
                ]);
            }
        } catch (\Exception $e) {
            // ไม่ให้ error ในการส่ง LINE message กระทบกับการบันทึกข้อมูล
            \Log::error('Failed to send LINE update notification', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);
        }

        \DB::commit();
        return redirect()->route('bookings.show', $booking)
            ->with('success', 'บันทึกการเปลี่ยนแปลงเรียบร้อยแล้ว');

    } catch (\Exception $e) {
        \DB::rollback();
        \Log::error('Error updating booking', [
            'booking_id' => $booking->id,
            'error' => $e->getMessage()
        ]);

        return back()
            ->withInput()
            ->with('error', 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $e->getMessage());
    }
}

    public function removeActivity(Request $request, $activityId)
    {
        return response()->json(['success' => true]);
    }

    // API endpoints for dropdowns
    public function getDistricts(Request $request)
    {
        try {
            $provinceId = $request->get('province_id');
            if (!$provinceId) {
                return response()->json(['error' => 'Province ID is required'], 400);
            }
            
            $districts = District::where('province_id', $provinceId)
                ->orderBy('name_th')
                ->get(['id', 'name_th', 'name_en']);
            
            return response()->json($districts);
        } catch (\Exception $e) {
            return response()->json(['error' => 'ไม่สามารถดึงข้อมูลอำเภอได้'], 500);
        }
    }

    public function getSubDistricts(Request $request)
    {
        try {
            $districtId = $request->get('district_id');
            if (!$districtId) {
                return response()->json(['error' => 'District ID is required'], 400);
            }
            
            $subDistricts = SubDistrict::where('district_id', $districtId)
                ->orderBy('name_th')
                ->get(['id', 'name_th', 'name_en', 'zip_code']);
            
            return response()->json($subDistricts);
        } catch (\Exception $e) {
            return response()->json(['error' => 'ไม่สามารถดึงข้อมูลตำบลได้'], 500);
        }
    }

    public function getGradeLevels()
    {
        $gradeLevels = [
            'อนุบาล 1' => 'อนุบาล 1',
            'อนุบาล 2' => 'อนุบาล 2',
            'อนุบาล 3' => 'อนุบาล 3',
            'ประถมศึกษาปีที่ 1' => 'ป.1',
            'ประถมศึกษาปีที่ 2' => 'ป.2',
            'ประถมศึกษาปีที่ 3' => 'ป.3',
            'ประถมศึกษาปีที่ 4' => 'ป.4',
            'ประถมศึกษาปีที่ 5' => 'ป.5',
            'ประถมศึกษาปีที่ 6' => 'ป.6',
            'มัธยมศึกษาปีที่ 1' => 'ม.1',
            'มัธยมศึกษาปีที่ 2' => 'ม.2',
            'มัธยมศึกษาปีที่ 3' => 'ม.3',
            'มัธยมศึกษาปีที่ 4' => 'ม.4',
            'มัธยมศึกษาปีที่ 5' => 'ม.5',
            'มัธยมศึกษาปีที่ 6' => 'ม.6',
        ];
        
        return response()->json($gradeLevels);
    }

    public function getFoods()
    {
        $foods = Food::where('is_active', true)
            ->orderBy('name')
            ->get();
        
        return response()->json($foods);
    }

    public function cancel(Booking $booking)
    {
        // ตรวจสอบว่าเป็นการจองของผู้ใช้นี้จริงๆ
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // ตรวจสอบว่าสถานะการจองสามารถยกเลิกได้
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'ไม่สามารถยกเลิกการจองนี้ได้');
        }

        try {
            \DB::beginTransaction();

            // อัปเดตสถานะการจอง
            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by' => Auth::id()
            ]);

            \DB::commit();

            return redirect()->route('bookings.show', $booking)
                ->with('success', 'ยกเลิกการจองเรียบร้อยแล้ว');
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Error cancelling booking', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'เกิดข้อผิดพลาดในการยกเลิกการจอง กรุณาลองใหม่อีกครั้ง');
        }
    }

    public function addFood(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'food_id' => 'required|exists:foods,id',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            \DB::beginTransaction();

            $booking = Booking::findOrFail($request->booking_id);
            
            if ($booking->user_id !== Auth::id()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $food = Food::findOrFail($request->food_id);

            if (!$food->is_active) {
                return response()->json(['success' => false, 'message' => 'อาหารนี้ไม่พร้อมให้บริการ']);
            }

            if ($booking->foods->contains($food->id)) {
                return response()->json(['success' => false, 'message' => 'อาหารนี้ถูกเพิ่มในรายการแล้ว']);
            }

            $booking->foods()->attach($food->id, [
                'quantity' => $request->quantity,
                'price' => $food->price
            ]);

            $booking->update([
                'total_price' => $booking->total_price + ($food->price * $request->quantity)
            ]);

            \DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
        }
    }

    public function removeFood(Request $request, $foodId)
    {
        try {
            \DB::beginTransaction();

            $booking = Booking::findOrFail($request->booking_id);
            
            if ($booking->user_id !== Auth::id()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $bookingFood = $booking->foods()->where('food_id', $foodId)->first();
            if (!$bookingFood) {
                return response()->json(['success' => false, 'message' => 'ไม่พบรายการอาหารนี้ในการจอง']);
            }

            $priceToDeduct = $bookingFood->pivot->price * $bookingFood->pivot->quantity;

            $booking->foods()->detach($foodId);
            $booking->update([
                'total_price' => $booking->total_price - $priceToDeduct
            ]);

            \DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
        }
    }

    public function updateFoodQuantity(Request $request)
{
    $booking = Booking::findOrFail($request->booking_id);
    
    if ($booking->user_id !== Auth::id()) {
        abort(403);
    }

    $request->validate([
        'food_id' => 'required|exists:foods,id',
        'quantity' => 'required|integer|min:1'
    ]);

    // ดึงข้อมูลอาหาร
    $food = Food::findOrFail($request->food_id);

    // อัพเดทจำนวนในตาราง pivot
    $booking->foods()->updateExistingPivot($request->food_id, [
        'quantity' => $request->quantity
    ]);

    // คำนวณราคารวมใหม่
    $totalPrice = 0;
    foreach ($booking->fresh()->activities as $activity) {
        $totalPrice += $activity->pivot->price * $activity->pivot->participant_count;
    }
    foreach ($booking->fresh()->foods as $foodItem) {
        $totalPrice += $foodItem->pivot->price * $foodItem->pivot->quantity;
    }
    
    $booking->update(['total_price' => $totalPrice]);

    return response()->json([
        'success' => true,
        'message' => 'อัพเดทจำนวนอาหารเรียบร้อยแล้ว',
        'total_price' => $totalPrice
    ]);
}

    public function updateActivityParticipants(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'activity_id' => 'required|exists:activities,id',
            'participant_count' => 'required|integer|min:1'
        ]);

        try {
            \DB::beginTransaction();

            $booking = Booking::findOrFail($request->booking_id);
            
            if ($booking->user_id !== Auth::id()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $bookingActivity = $booking->activities()->where('activity_id', $request->activity_id)->first();
            if (!$bookingActivity) {
                return response()->json(['success' => false, 'message' => 'ไม่พบกิจกรรมนี้ในการจอง']);
            }

            $oldTotal = $bookingActivity->pivot->price * $bookingActivity->pivot->participant_count;
            $newTotal = $bookingActivity->price * $request->participant_count;
            $priceDifference = $newTotal - $oldTotal;

            $booking->activities()->updateExistingPivot($request->activity_id, [
                'participant_count' => $request->participant_count
            ]);

            $booking->update([
                'total_price' => $booking->total_price + $priceDifference
            ]);

            \DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
        }
    }
}
