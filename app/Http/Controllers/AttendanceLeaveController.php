<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class AttendanceLeaveController extends Controller
{
    // Index Page for Attendance & Leaves
    public function index()
{
    $user = Auth::user();
    $today = Carbon::today()->toDateString();

    // Check today's attendance for logged in user
    $todayAttendance = Attendance::where('user_id', $user->id)
        ->where('date', $today)
        ->first();

    // Attendance & Leave Records
    $isAdminOrHr = method_exists($user, 'hasRole') 
        ? ($user->hasRole('admin') || $user->hasRole('hr')) 
        : (in_array(strtolower($user->role ?? ''), ['admin', 'hr']));

    if ($isAdminOrHr) {
        $attendances = Attendance::with('user')->latest()->take(20)->get();
        $leaves = Leave::with('user')->latest()->get();
    } else {
        $attendances = Attendance::where('user_id', $user->id)->latest()->get();
        $leaves = Leave::where('user_id', $user->id)->latest()->get();
    }

    return view('attendance.index', compact('todayAttendance', 'attendances', 'leaves'));
}

    // Toggle Action (For Header Quick Widget)
    public function toggle()
    {
        $userId = Auth::id();
        $today = Carbon::today()->toDateString();
        $currentTime = Carbon::now()->toTimeString();

        $attendance = Attendance::where('user_id', $userId)->where('date', $today)->first();

        if (!$attendance) {
            Attendance::create([
                'user_id'  => $userId,
                'date'     => $today,
                'clock_in' => $currentTime,
                'status'   => 'present',
            ]);
            return back()->with('success', 'Clocked in successfully at ' . $currentTime);
        } elseif (!$attendance->clock_out) {
            $attendance->update([
                'clock_out' => $currentTime,
            ]);
            return back()->with('success', 'Clocked out successfully at ' . $currentTime);
        }

        return back()->with('success', 'Already completed check-in & check-out today.');
    }

public function clockIn(Request $request)
{
    // Agar admin manual override hai aur user_id pass hua hai, toh wo use karo, warna logged-in user
    $userId = ($request->has('user_id') && auth()->user()->hasRole('admin')) 
        ? $request->input('user_id') 
        : Auth::id();

    // Agar manual date di gayi hai (admin override se), toh wo lo, warna aaj ki date
    $today = $request->input('date', Carbon::today()->toDateString());
    
    // Agar manual clock_in time diya gaya hai, toh wo use karo, warna current time
    $clockInTime = $request->input('clock_in') 
        ? Carbon::createFromTimeString($request->input('clock_in'))->toTimeString() 
        : Carbon::now()->toTimeString();

    $nowForLateCheck = Carbon::createFromTimeString($clockInTime);
    $existing = Attendance::where('user_id', $userId)->where('date', $today)->first();

    if (!$existing) {
        // Late Entry Logic (Default Office Time: 09:30 AM)
        $officeStartTime = Carbon::createFromTimeString('09:30:00');
        $isLate = $nowForLateCheck->greaterThan($officeStartTime);

        // Status override check (agar admin ne select kiya ho, warna default 'present')
        $status = $request->input('status', 'present');
        $isManual = $request->has('is_manual') ? (bool)$request->input('is_manual') : false;

        Attendance::create([
            'user_id'    => $userId,
            'date'       => $today,
            'clock_in'   => $clockInTime,
            'clock_out'  => $request->input('clock_out') ? Carbon::createFromTimeString($request->input('clock_out'))->toTimeString() : null,
            'status'     => $status,
            'ip_address' => $request->ip(),
            'latitude'   => $request->input('latitude'),
            'longitude'  => $request->input('longitude'),
            'is_late'    => $isLate,
            'is_manual'  => $isManual,
        ]);

        return back()->with('success', 'Attendance recorded successfully.');
    }

    return back()->with('error', 'Attendance record already exists for this date!');
}

// Explicit Clock Out Action
public function clockOut(Request $request)
{
    $userId = Auth::id();
    $today = Carbon::today()->toDateString();
    $now = Carbon::now();
    $currentTime = $now->toTimeString();

    $attendance = Attendance::where('user_id', $userId)->where('date', $today)->first();

    if ($attendance && !$attendance->clock_out) {
        // 1. Working Hours Calculation
        $clockInTime = Carbon::parse($attendance->date . ' ' . $attendance->clock_in);
        $diffInMinutes = $clockInTime->diffInMinutes($now);
        $hours = floor($diffInMinutes / 60);
        $minutes = $diffInMinutes % 60;
        $totalWorkingHours = "{$hours}h {$minutes}m";

        // 2. Early Exit Logic (Default Office End Time: 06:30 PM / 18:30)
        $officeEndTime = Carbon::createFromTimeString('18:30:00');
        $isEarlyExit = $now->lessThan($officeEndTime);

        $attendance->update([
            'clock_out'           => $currentTime,
            'total_working_hours' => $totalWorkingHours,
            'is_early_exit'       => $isEarlyExit,
        ]);

        return back()->with('success', 'Clocked out successfully at ' . $currentTime);
    }

    return back()->with('error', 'Unable to clock out or already clocked out.');
}

    // Submit Leave Request
    public function storeLeave(Request $request)
    {
        $request->validate([
            'leave_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'required|string|max:500',
        ]);

        Leave::create([
            'user_id'    => Auth::id(),
            'leave_type' => $request->leave_type,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'reason'     => $request->reason,
            'status'     => 'pending',
        ]);

        return back()->with('success', 'Leave application submitted successfully!');
    }

    // Admin/HR Approval Action
    public function updateLeaveStatus(Request $request, Leave $leave)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $leave->update([
            'status'      => $request->status,
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Leave request updated to ' . ucfirst($request->status));
    }

    public function getEmployeeRecord($id): JsonResponse
{
    $user = User::with(['attendances' => function($query) {
        $query->latest();
    }, 'leaves' => function($query) {
        $query->latest();
    }])->findOrFail($id);

    return response()->json([
        'name' => $user->name,
        'email' => $user->email,
        'attendances' => $user->attendances,
        'leaves' => $user->leaves,
    ]);
}
}