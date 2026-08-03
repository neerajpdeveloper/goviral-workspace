<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\Leave;

use App\Models\Designation;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class EmployeeController extends Controller
{
    
    /**
     * Display Employee Directory
     */
    public function index(Request $request)
{
    $search = $request->input('search');
    $departmentId = $request->input('department_id');
    $roleId = $request->input('role_id');

    $employees = Employee::with(['user.roles', 'designation.department'])
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('employee_code', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        })
        ->when($departmentId, function ($query, $departmentId) {
            $query->whereHas('designation', function ($d) use ($departmentId) {
                $d->where('department_id', $departmentId);
            });
        })
        ->when($roleId, function ($query, $roleId) {
            $query->whereHas('user.roles', function ($r) use ($roleId) {
                $r->where('roles.id', $roleId);
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $departments = \App\Models\Department::with('designations')->get();
    $roles = \App\Models\Role::all(); // Ya Spatie ke liye Role::all()

    return view('employees.index', compact('employees', 'departments', 'roles'));
}

public function store(Request $request)
{
    // 1. Validation with Bank, Statutory, Allowances & Address
    $request->validate([
        'name'             => 'required|string|max:255',
        'last_name'        => 'nullable|string|max:255',
        'email'            => 'required|email|unique:users,email',
        'phone'            => 'nullable|string|max:20',
        'country_code'     => 'nullable|string|max:10',
        'password'         => 'required|string|min:6',
        'role_id'          => 'required|exists:roles,id',
        'designation_id'   => 'required|exists:designations,id',
        'joining_date'     => 'nullable|date',
        'status'           => 'required|in:active,inactive',
        
        // Financial & Statutory
        'salary'           => 'nullable|numeric',
        'bank_name'        => 'nullable|string|max:255',
        'account_number'   => 'nullable|string|max:50',
        'ifsc_code'        => 'nullable|string|max:20',
        'branch_name'      => 'nullable|string|max:255',
        'pan_number'       => 'nullable|string|max:20',
        'aadhaar_number'   => 'nullable|string|max:25',
        'pf_number'        => 'nullable|string|max:50',
        'uan_number'       => 'nullable|string|max:50',
        'esi_number'       => 'nullable|string|max:50',

        // Allowances
        'hra_allowance'     => 'nullable|numeric',
        'mobile_allowance'  => 'nullable|numeric',
        'travel_allowance'  => 'nullable|numeric',
        'medical_allowance' => 'nullable|numeric',
        'special_allowance' => 'nullable|numeric',

        // Address Fields
        'current_address'   => 'nullable|string',
        'permanent_address' => 'nullable|string',
    ]);

    $fullPhone = $request->filled('phone') ? $request->country_code . ' ' . $request->phone : null;
    $designationid = $request->designation_id;

    DB::transaction(function () use ($request, $designationid, $fullPhone) {
        $user = User::create([
            'name'     => $request->name . ($request->last_name ? ' ' . $request->last_name : ''),
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'status'   => $request->status,
        ]);

        $user->roles()->attach($request->role_id);

        Employee::create([
            'user_id'           => $user->id,
            'employee_code'     => 'EMP-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
            'first_name'        => $request->name,
            'last_name'         => $request->last_name,
            'email'             => $request->email,
            'phone'             => $fullPhone,
            'designation_id'    => $designationid,
            'joining_date'      => $request->joining_date,
            'status'            => $request->status,
            
            // Financial & Statutory
            'perks'             => $request->perks,
            'salary'            => $request->salary ?? 0,
            'bank_name'         => $request->bank_name,
            'account_number'    => $request->account_number,
            'ifsc_code'         => $request->ifsc_code,
            'branch_name'       => $request->branch_name,
            'pan_number'        => $request->pan_number,
            'aadhaar_number'    => $request->aadhaar_number,
            'pf_number'         => $request->pf_number,
            'uan_number'        => $request->uan_number,
            'esi_number'        => $request->esi_number,

            // Allowances
            'hra_allowance'     => $request->hra_allowance ?? 0,
            'mobile_allowance'  => $request->mobile_allowance ?? 0,
            'travel_allowance'  => $request->travel_allowance ?? 0,
            'medical_allowance' => $request->medical_allowance ?? 0,
            'special_allowance' => $request->special_allowance ?? 0,

            // Address Fields
            'current_address'   => $request->current_address,
            'permanent_address' => $request->permanent_address,
        ]);
    });
    return response()->json([
        'success' => true,
        'message' => 'New Employee and User Account created successfully!'
    ]);
}

public function update(Request $request, Employee $employee)
{
    $validated = $request->validate([
        'user_id'           => 'required|exists:users,id',
        'name'              => 'required|string|max:255',
        'last_name'         => 'nullable|string|max:255',
        'email'             => 'required|email|max:255|unique:users,email,' . $request->user_id,
        'password'          => 'nullable|string|min:6',
        'country_code'      => 'required|string|max:10',
        'phone'             => 'nullable|string|max:20',
        'designation_id'    => 'required|exists:designations,id',
        'role_id'           => 'required|exists:roles,id',
        'joining_date'      => 'nullable|date',
        'salary'            => 'nullable|numeric',
        'bank_name'         => 'nullable|string|max:255',
        'account_number'    => 'nullable|string|max:50',
        'ifsc_code'         => 'nullable|string|max:20',
        'branch_name'       => 'nullable|string|max:255',
        'pan_number'        => 'nullable|string|max:20',
        'aadhaar_number'    => 'nullable|string|max:25',
        'pf_number'         => 'nullable|string|max:50',
        'uan_number'        => 'nullable|string|max:50',
        'esi_number'        => 'nullable|string|max:50',
        'hra_allowance'     => 'nullable|numeric',
        'perks'     => 'nullable|string',
        'mobile_allowance'  => 'nullable|numeric',
        'travel_allowance'  => 'nullable|numeric',
        'medical_allowance' => 'nullable|numeric',
        'special_allowance' => 'nullable|numeric',
        'current_address'   => 'nullable|string',
        'permanent_address' => 'nullable|string',
    ]);

    $fullPhone = !empty($validated['phone']) ? $validated['country_code'] . ' ' . $validated['phone'] : null;

    $userData = [
        'name'  => $validated['name'],
        'email' => $validated['email'],
    ];

    if (!empty($validated['password'])) {
        $userData['password'] = Hash::make($validated['password']);
    }

    $user = User::findOrFail($validated['user_id']);
    $user->update($userData);

    $user->roles()->sync([$validated['role_id']]);

    $employee->update([
        'user_id'           => $validated['user_id'], // Update relation if needed
        'last_name'         => $validated['last_name'],
        'phone'             => $fullPhone,
        'designation_id'    => $validated['designation_id'],
        'joining_date'      => $validated['joining_date'],
        'salary'            => $validated['salary'] ?? 0,
        'bank_name'         => $validated['bank_name'],
        'account_number'    => $validated['account_number'],
        'ifsc_code'         => $validated['ifsc_code'],
        'branch_name'       => $validated['branch_name'],
        'pan_number'        => $validated['pan_number'],
        'aadhaar_number'    => $validated['aadhaar_number'],
        'pf_number'         => $validated['pf_number'],
        'perks'             => $validated['perks'],
        'uan_number'        => $validated['uan_number'],
        'esi_number'        => $validated['esi_number'],
        'hra_allowance'     => $validated['hra_allowance'] ?? 0,
        'mobile_allowance'  => $validated['mobile_allowance'] ?? 0,
        'travel_allowance'  => $validated['travel_allowance'] ?? 0,
        'medical_allowance' => $validated['medical_allowance'] ?? 0,
        'special_allowance' => $validated['special_allowance'] ?? 0,
        'current_address'   => $validated['current_address'],
        'permanent_address' => $validated['permanent_address'],
    ]);

   return response()->json([
        'success' => true,
        'message' => 'Employee updated successfully.'
    ]);
}

public function getViewData($id)
{
    $emp = Employee::with(['user', 'designation.department'])->findOrFail($id);
    
    return response()->json([
        'emp' => $emp,
        'userName' => $emp->user->name ?? '',
        'userEmail' => $emp->user->email ?? '',
        'empCode' => $emp->employee_code ?? '',
        'designationTitle' => $emp->designation->title ?? '',
        'departmentName' => $emp->designation->department->name ?? '',
        'roleName' => $emp->user->roles()->first()->name ?? '',
        'statusVal' => $emp->user->status ?? 'active',
        'phoneVal' => $emp->phone ?? '',
        'joiningDateVal' => $emp->joining_date ?? '',
        'salaryVal' => $emp->salary ?? '',
    ]);
}

public function getEditData($id)
{
    $emp = Employee::with(['user', 'designation'])->findOrFail($id);
    
    // Custom Role model ka use karke roles fetch karein (Aapke project ke model ke anusaar)
    $roles = Role::all(); 
    $departments = Department::with('designations')->get();
    
    // Agar user ke relations ya roles ka structure alag hai toh uske anusaar adjust karein
    $firstRoleId = $emp->user->roles()->first()->id ?? '';

    return response()->json([
        'emp' => $emp,
        'roles' => $roles,
        'departments' => $departments,
        'firstRoleId' => $firstRoleId,
    ]);
}

public function documentIndex(Employee $employee)
{
    $documents = $employee->documents()->latest()->get();
    return view('employees.documents', compact('employee', 'documents'));
}

public function documentStore(Request $request, Employee $employee)
{
    $validated = $request->validate([
        'document_type'      => 'required|string|max:255',
        'document_number'    => 'nullable|string|max:255',
        'document_file_path' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120', // max 5MB
        'remarks'            => 'nullable|string',
    ]);

    $filePath = null;
    if ($request->hasFile('document_file_path')) {
        $file = $request->file('document_file_path');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        
        // 'public' ki jagah 's3' disk pass karein
        $filePath = $file->storeAs('employee_documents/' . $employee->id, $filename, 's3');
    }

    EmployeeDocument::create([
        'employee_id'        => $employee->id,
        'document_type'      => $validated['document_type'],
        'document_number'    => $validated['document_number'],
        'document_file_path' => $filePath,
        'remarks'            => $validated['remarks'],
    ]);

    return redirect()->back()->with('success', 'Document uploaded successfully to AWS S3.');
}

public function documentDestroy(EmployeeDocument $document)
{
    if ($document->document_file_path && Storage::disk('public')->exists($document->document_file_path)) {
        Storage::disk('public')->delete($document->document_file_path);
    }

    $document->delete();

    return redirect()->back()->with('success', 'Document deleted successfully.');
}

    public function profile()
    {
        $user = Auth::user();
        
        // Fetch employee details associated with the logged-in user
        $employee = Employee::with(['designation.department', 'documents', 'user.roles'])
                            ->where('user_id', $user->id)
                            ->first();

        // Agar user ka employee record nahi mila toh handle karein
        if (!$employee) {
            abort(404, 'Employee record not found for this account.');
        }

        // Attendance Calculations
        $attendances = Attendance::where('user_id', $user->id)->orderBy('date', 'desc')->get();
        $totalPresent = $attendances->where('status', 'present')->count();
        $totalLate = $attendances->where('is_late', true)->count();
        $totalAbsent = $attendances->where('status', 'absent')->count();

        // Leaves Record
        $leaves = Leave::where('user_id', $user->id)->orderBy('start_date', 'desc')->get();

        // Allowed/Uploaded Documents
        $documents = $employee->documents;

        return view('employees.my-profile', compact(
            'user', 
            'employee', 
            'attendances', 
            'totalPresent', 
            'totalLate', 
            'totalAbsent', 
            'leaves', 
            'documents'
        ));
    }

public function getAttendanceEvents(Request $request)
{
    $start = $request->input('start');
    $end = $request->input('end');

    $query = Attendance::query();

    // Date range filter apply karein jo FullCalendar bhejta hai
    if ($start && $end) {
        $query->whereBetween('date', [$start, $end]);
    }

    // Agar employee hai toh sirf uska data, admin hai toh sabka
    $isAdmin = auth()->user()->hasRole('admin');
    if (!$isAdmin) {
        $query->where('user_id', auth()->id());
    }

    $attendances = $query->with('user')->get();
    
    // Dates ko key-value pair mein map kar lete hain
    $attendanceMap = [];
    foreach ($attendances as $att) {
        $key = $isAdmin ? $att->user_id . '_' . $att->date : $att->date;
        $attendanceMap[$key] = $att;
    }

    // Yahan aapke diye gaye holidays ki list ko define kar diya hai
    $holidayList = [
        ['title' => '🎉 Republic Day', 'start' => "2026-01-26"],
        ['title' => '🪔 Maha Shivaratri', 'start' => "2026-02-15"],
        ['title' => '🎨 Holi', 'start' => "2026-03-03"],
        ['title' => '🌙 Eid-ul-Fitr', 'start' => "2026-03-21"],
        ['title' => '🌾 Ram Navami', 'start' => "2026-03-27"],
        ['title' => '✝️ Good Friday', 'start' => "2026-04-03"],
        ['title' => '🌙 Eid al-Adha (Bakrid)', 'start' => "2026-05-28"],
        ['title' => '🇮🇳 Independence Day', 'start' => "2026-08-15"],
        ['title' => '🪔 Raksha Bandhan', 'start' => "2026-08-28"],
        ['title' => '🎉 Janmashtami', 'start' => "2026-09-04"],
        ['title' => '🪔 Mahatma Gandhi Jayanti', 'start' => "2026-10-02"],
        ['title' => '🪔 Diwali', 'start' => "2026-11-08"],
        ['title' => '🎄 Christmas', 'start' => "2026-12-25"],
    ];

    // Sirf dates ko ek array mein nikal lete hain taaki in_array se asani se check ho sake
    $holidayDates = array_column($holidayList, 'start');

    $events = [];

    // 1. Existing database records ko map karein
    foreach ($attendances as $att) {
        $statusLower = strtolower($att->status);
        
        $color = '#10b981'; // Default Green (Present)
        if ($statusLower === 'absent') {
            $color = '#f43f5e'; // Red
        } elseif ($statusLower === 'holiday') {
            $color = '#3b82f6'; // Blue
        }
        
        $events[] = [
            'title' => ucfirst($att->status),
            'start' => $att->date . ($att->clock_in ? 'T' . $att->clock_in : ''),
            'backgroundColor' => $color,
            'borderColor' => $color,
            'extendedProps' => [
                'status' => ucfirst($att->status)
            ]
        ];
    }

    // 2. Missing days ko check karein aur Absent / Holiday lagayein
    if ($start && $end) {
        $targetUsers = $isAdmin ? \App\Models\User::all() : [auth()->user()];
        $today = date('Y-m-d');
        
        $period = new \DatePeriod(
            new \DateTime($start),
            new \DateInterval('P1D'),
            (new \DateTime($end))->modify('+1 day')
        );

        foreach ($targetUsers as $user) {
            if ($isAdmin && $user->hasRole('admin')) continue;

            foreach ($period as $date) {
                $currentDate = $date->format('Y-m-d');
                
                if ($currentDate > $today) {
                    continue;
                }

                $mapkey = $isAdmin ? $user->id . '_' . $currentDate : $currentDate;

                if (!isset($attendanceMap[$mapkey])) {
                    $dayOfWeek = $date->format('w'); // 0 = Sunday, 6 = Saturday

                    // Weekend skip karein
                    if ($dayOfWeek == 0 || $dayOfWeek == 6) {
                        continue; 
                    }

                    // **Holiday Check**
                    if (in_array($currentDate, $holidayDates)) {
                        $events[] = [
                            'title' => 'Holiday',
                            'start' => $currentDate,
                            'backgroundColor' => '#3b82f6', // Blue color
                            'borderColor' => '#3b82f6',
                            'extendedProps' => [
                                'status' => 'Holiday'
                            ]
                        ];
                        continue;
                    }

                    // Absent add karein
                    $events[] = [
                        'title' => 'Absent',
                        'start' => $currentDate,
                        'backgroundColor' => '#f43f5e',
                        'borderColor' => '#f43f5e',
                        'extendedProps' => [
                            'status' => 'Absent'
                        ]
                    ];
                }
            }
        }
    }

    return response()->json($events);
}
}