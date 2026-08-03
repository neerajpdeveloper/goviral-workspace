@extends('layouts.app')

@section('title', 'Employee Directory - Goviral Workspace')

@section('content')
<div class="space-y-6" x-data="{ 
    openAddModal: false, 
    openEditModal: false, 
    openViewModal: false,
    openDeleteModal: false,
    searchQuery: '',
    addTab: 'basic',
    editTab: 'basic',
    successMessage: '',
    errorMessage: '',
    errors: {},
    viewEmployee: {
        name: '', email: '', employee_code: '', designation: '', department: '', role: '', status: '', phone: '', joining_date: '', salary: '',
        perks: '', bank_name: '', account_number: '', ifsc_code: '', branch_name: '', pan_number: '', aadhaar_number: '[Aadhaar Redacted]', pf_number: '', uan_number: '', esi_number: '',
        hra_allowance: '', mobile_allowance: '', travel_allowance: '', medical_allowance: '', special_allowance: '',
        current_address: '', permanent_address: ''
    },
    editEmployee: {
        id: '', first_name: '', last_name: '', email: '', password: '', status: 'active', designation_id: '', role_id: '', joining_date: '', salary: '',
        perks: '', bank_name: '', account_number: '', ifsc_code: '', branch_name: '', pan_number: '', aadhaar_number: '', pf_number: '', uan_number: '', esi_number: '',
        hra_allowance: '', mobile_allowance: '', travel_allowance: '', medical_allowance: '', special_allowance: '',
        current_address: '', permanent_address: ''
    }, 
    editCountryCode: '+91', 
    editPhoneNo: '',
    deleteEmployeeId: '',
    deleteEmployeeName: '',

    // AJAX Fetch View Employee Details
    async fetchEmployeeViewDetails(employeeId) {
        try {
            const response = await fetch(`/employees/${employeeId}/view-data`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });
            
            if (!response.ok) throw new Error('Failed to fetch employee view details');
            
            const data = await response.json();
            
            this.viewEmployee = {
                name: data.userName ?? 'N/A',
                email: data.userEmail ?? 'N/A',
                employee_code: data.empCode ?? 'N/A',
                designation: data.designationTitle ?? 'N/A',
                department: data.departmentName ?? 'N/A',
                role: data.roleName ? data.roleName.charAt(0).toUpperCase() + data.roleName.slice(1) : 'N/A',
                status: data.statusVal ? data.statusVal.charAt(0).toUpperCase() + data.statusVal.slice(1) : 'N/A',
                phone: data.phoneVal ?? 'N/A',
                joining_date: data.joiningDateVal ?? 'N/A',
                salary: data.salaryVal ?? 'N/A',
                perks: data.emp.perks ?? 'N/A',
                bank_name: data.emp.bank_name ?? 'N/A',
                account_number: data.emp.account_number ?? 'N/A',
                ifsc_code: data.emp.ifsc_code ?? 'N/A',
                branch_name: data.emp.branch_name ?? 'N/A',
                pan_number: data.emp.pan_number ?? 'N/A',
                aadhaar_number: '[Aadhaar Redacted]',
                pf_number: data.emp.pf_number ?? 'N/A',
                uan_number: data.emp.uan_number ?? 'N/A',
                esi_number: data.emp.esi_number ?? 'N/A',
                hra_allowance: data.emp.hra_allowance ?? '0.00',
                mobile_allowance: data.emp.mobile_allowance ?? '0.00',
                travel_allowance: data.emp.travel_allowance ?? '0.00',
                medical_allowance: data.emp.medical_allowance ?? '0.00',
                special_allowance: data.emp.special_allowance ?? '0.00',
                current_address: data.emp.current_address ?? 'N/A',
                permanent_address: data.emp.permanent_address ?? 'N/A'
            };
            
            this.openViewModal = true;
        } catch (error) {
            console.error('Error loading employee view data:', error);
        }
    },

    // AJAX Fetch Edit Employee Details
    async fetchEmployeeDetails(employeeId) {
        this.errors = {};
        this.editTab = 'basic';
        
        try {
            const response = await fetch(`/employees/${employeeId}/edit-data`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });
            
            if (!response.ok) throw new Error('Failed to fetch employee details');
            
            const data = await response.json();
            
            this.editEmployee = {
                id: data.emp.id,
                user_id: data.emp.user_id,
                first_name: data.emp.user?.name ?? '',
                last_name: data.emp.last_name ?? '',
                email: data.emp.user?.email ?? '',
                password: '',
                status: data.emp.user?.status ?? 'active',
                designation_id: data.emp.designation_id ?? '',
                role_id: data.firstRoleId ?? '',
                joining_date: data.emp.joining_date ? data.emp.joining_date.split('T')[0] : '',
                salary: data.emp.salary ?? '',
                perks: data.emp.perks ?? '',
                bank_name: data.emp.bank_name ?? '',
                account_number: data.emp.account_number ?? '',
                ifsc_code: data.emp.ifsc_code ?? '',
                branch_name: data.emp.branch_name ?? '',
                pan_number: data.emp.pan_number ?? '',
                aadhaar_number: '',
                pf_number: data.emp.pf_number ?? '',
                uan_number: data.emp.uan_number ?? '',
                esi_number: data.emp.esi_number ?? '',
                hra_allowance: data.emp.hra_allowance ?? '',
                mobile_allowance: data.emp.mobile_allowance ?? '',
                travel_allowance: data.emp.travel_allowance ?? '',
                medical_allowance: data.emp.medical_allowance ?? '',
                special_allowance: data.emp.special_allowance ?? '',
                current_address: data.emp.current_address ?? '',
                permanent_address: data.emp.permanent_address ?? ''
            };
            
            const phoneParts = (data.emp.phone ?? '').split(' ');
            this.editCountryCode = phoneParts.length > 1 ? phoneParts[0] : '+91';
            this.editPhoneNo = phoneParts.length > 1 ? phoneParts.slice(1).join(' ') : (data.emp.phone ?? '');
            
            this.openEditModal = true;
        } catch (error) {
            console.error('Error loading employee data:', error);
        }
    },

    // AJAX Add Employee
    submitAddEmployee(event) {
        let form = event.target;
        let formData = new FormData(form);
        this.errors = {};
        this.errorMessage = '';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(data => {
            this.successMessage = data.message || 'Employee added successfully!';
            this.openAddModal = false;
            form.reset();
            setTimeout(() => { location.reload(); }, 1500);
        })
        .catch(error => {
            if (error.errors) {
                this.errors = error.errors;
            } else {
                this.errorMessage = 'Something went wrong. Please check inputs.';
            }
        });
    },

    // AJAX Update Employee
    submitEditEmployee(event) {
        let form = event.target;
        let formData = new FormData(form);
        this.errors = {};
        this.errorMessage = '';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(data => {
            this.successMessage = data.message || 'Employee updated successfully!';
            this.openEditModal = false;
            setTimeout(() => { location.reload(); }, 1500);
        })
        .catch(error => {
            if (error.errors) {
                this.errors = error.errors;
            } else {
                this.errorMessage = 'Something went wrong during update.';
            }
        });
    }
}">
    <!-- Header & Action Button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-wide">Employee & Staff Directory</h1>
            <p class="text-slate-400 text-xs mt-1">Manage all organizational staff members, roles, salaries, and statutory details.</p>
        </div>
        
        <button @click="openAddModal = true; addTab = 'basic'; errors = {}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs px-4 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/25 flex items-center justify-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Add New Employee</span>
        </button>
    </div>

    <!-- Global Success / Error Banners -->
    <template x-if="successMessage">
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-2xl text-xs" x-text="successMessage"></div>
    </template>

    <template x-if="errorMessage">
        <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 p-4 rounded-2xl text-xs" x-text="errorMessage"></div>
    </template>

    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-4 rounded-2xl text-xs">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search / Filter Bar -->
    <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl flex items-center gap-3">
        <svg class="w-4 h-4 text-slate-400 shrink-0 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" x-model="searchQuery" placeholder="Search employees by name, email, or code..." class="w-full bg-transparent text-xs text-white focus:outline-none placeholder:text-slate-500">
    </div>

    <!-- Employee Table Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-950/80 text-slate-400 border-b border-slate-800 uppercase tracking-wider text-[10px]">
                        <th class="py-3.5 px-6 font-semibold">Staff Member</th>
                        <th class="py-3.5 px-4 font-semibold">Emp Code</th>
                        <th class="py-3.5 px-4 font-semibold">Department & Designation</th>
                        <th class="py-3.5 px-4 font-semibold">Assigned Role</th>
                        <th class="py-3.5 px-4 font-semibold">Status</th>
                        <th class="py-3.5 px-6 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-slate-300">
                    @forelse($employees as $emp)
                        @php
                            $userName = $emp->user->name ?? 'N/A';
                            $userEmail = $emp->user->email ?? 'N/A';
                            $empCode = $emp->employee_code ?? 'EMP-0000';
                            $designationTitle = $emp->designation->title ?? 'Unassigned';
                            $departmentName = $emp->designation->department->name ?? 'General Department';
                            $statusVal = $emp->user->status ?? 'active';
                        @endphp
                        <tr class="hover:bg-slate-800/30 transition group" 
                            x-show="searchQuery === '' || '{{ strtolower($userName . ' ' . $userEmail . ' ' . $empCode) }}'.includes(searchQuery.toLowerCase())">
                            <td class="py-4 px-6 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-indigo-500/10 text-indigo-400 font-bold flex items-center justify-center shrink-0 border border-indigo-500/20">
                                    {{ strtoupper(substr($userName, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-white">{{ $userName }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $userEmail }}</p>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-mono text-indigo-400 font-semibold">
                                {{ $empCode }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-semibold text-white">{{ $designationTitle }}</p>
                                <p class="text-[11px] text-slate-400">{{ $departmentName }}</p>
                            </td>
                            <td class="py-4 px-4">
                                @foreach($emp->user->roles ?? [] as $r)
                                    <span class="bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 px-2.5 py-1 rounded-lg text-[10px] font-semibold uppercase tracking-wider">
                                        {{ $r->name }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-4 px-4">
                                @if(strtolower($statusVal) === 'active')
                                    <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2.5 py-1 rounded-full text-[10px] font-bold">Active</span>
                                @else
                                    <span class="bg-rose-500/10 text-rose-400 border border-rose-500/20 px-2.5 py-1 rounded-full text-[10px] font-bold">Inactive</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- View Details Button -->
                                    <button @click="fetchEmployeeViewDetails('{{ $emp->id }}')" 
                                            title="View Details" 
                                            class="p-2 rounded-xl bg-slate-800/60 hover:bg-sky-600 text-slate-300 hover:text-white transition shadow-sm flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    <!-- Edit Button -->
                                    <button @click="fetchEmployeeDetails('{{ $emp->id }}')" 
                                            title="Edit Employee" 
                                            class="p-2 rounded-xl bg-slate-800/60 hover:bg-indigo-600 text-slate-300 hover:text-white transition shadow-sm flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <!-- Delete Button -->
                                    <button @click="
                                        openDeleteModal = true;
                                        deleteEmployeeId = '{{ $emp->id }}';
                                        deleteEmployeeName = '{{ addslashes($userName) }}';
                                    " title="Delete Employee" class="p-2 rounded-xl bg-slate-800/60 hover:bg-rose-600 text-slate-300 hover:text-white transition shadow-sm flex items-center justify-center">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                    <a href="{{ route('employees.documents.index', $emp->id) }}" 
           title="Manage Documents" 
           class="p-2 rounded-xl bg-slate-800/60 hover:bg-amber-600 text-slate-300 hover:text-white transition shadow-sm flex items-center justify-center">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-500 text-xs">
                                No employees found in the directory. Click "Add New Employee" above.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- View Employee Modal -->
<div x-cloak x-show="openViewModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 backdrop-blur-md p-4 overflow-y-auto">
    <div class="bg-slate-900 border border-slate-700/80 rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl space-y-6 my-8 text-xs relative overflow-y-auto max-h-[90vh]">
        
        <!-- Background Glow Effect -->
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header -->
        <div class="flex items-center justify-between border-b border-slate-700 pb-4">
            <h3 class="text-sm sm:text-base font-bold text-white tracking-wide flex items-center gap-2.5">
                <div class="p-2 rounded-xl bg-sky-500/15 border border-sky-500/30 text-sky-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span>Complete Employee Dossier</span>
            </h3>
            <button @click="openViewModal = false" class="text-slate-300 hover:text-white p-2 rounded-xl bg-slate-800 hover:bg-slate-700 transition border border-slate-700">✕</button>
        </div>

        <!-- Profile Card -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 bg-slate-950 p-5 rounded-2xl border border-slate-700 shadow-inner">
            <div class="w-16 h-16 rounded-2xl bg-indigo-500/20 text-indigo-300 font-bold text-2xl flex items-center justify-center shrink-0 border border-indigo-500/30 shadow-md" x-text="viewEmployee.name ? viewEmployee.name.charAt(0) : 'E'"></div>
            <div class="space-y-1.5 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h4 class="text-base font-bold text-white tracking-tight" x-text="viewEmployee.name"></h4>
                    <span class="inline-block font-mono text-indigo-300 font-semibold bg-indigo-500/20 px-2.5 py-0.5 rounded-md text-[10px] border border-indigo-500/30" x-text="viewEmployee.employee_code"></span>
                </div>
                <p class="text-slate-300 text-xs flex items-center gap-1.5 font-medium">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span x-text="viewEmployee.email"></span>
                </p>
            </div>
        </div>

        <!-- General Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-slate-950 p-3.5 rounded-2xl border border-slate-700/80">
                <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Department</span>
                <p class="font-bold text-white mt-1 text-xs sm:text-sm truncate" x-text="viewEmployee.department"></p>
            </div>
            <div class="bg-slate-950 p-3.5 rounded-2xl border border-slate-700/80">
                <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Designation</span>
                <p class="font-bold text-white mt-1 text-xs sm:text-sm truncate" x-text="viewEmployee.designation"></p>
            </div>
            <div class="bg-slate-950 p-3.5 rounded-2xl border border-slate-700/80">
                <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Assigned Role</span>
                <p class="font-bold text-white mt-1 text-xs sm:text-sm truncate" x-text="viewEmployee.role"></p>
            </div>
            <div class="bg-slate-950 p-3.5 rounded-2xl border border-slate-700/80">
                <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Account Status</span>
                <div class="mt-1 flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full" :class="viewEmployee.status === 'Active' ? 'bg-emerald-400 shadow-md shadow-emerald-500/50' : 'bg-rose-400 shadow-md shadow-rose-500/50'"></span>
                    <p class="font-bold text-xs sm:text-sm" :class="viewEmployee.status === 'Active' ? 'text-emerald-400' : 'text-rose-400'" x-text="viewEmployee.status"></p>
                </div>
            </div>
        </div>

        <!-- Address Section -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="bg-slate-950 p-4 rounded-2xl border border-slate-700/80 space-y-1">
                <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Current Address</span>
                <p class="text-slate-200 mt-1 leading-relaxed font-medium" x-text="viewEmployee.current_address || 'Not Provided'"></p>
            </div>
            <div class="bg-slate-950 p-4 rounded-2xl border border-slate-700/80 space-y-1">
                <span class="text-slate-400 text-[10px] uppercase font-bold tracking-wider block">Permanent Address</span>
                <p class="text-slate-200 mt-1 leading-relaxed font-medium" x-text="viewEmployee.permanent_address || 'Not Provided'"></p>
            </div>
        </div>

        <!-- Allowances & Salary Section -->
        <div class="space-y-2.5 bg-slate-950/80 p-4 rounded-2xl border border-slate-700/80">
            <h4 class="font-bold text-slate-200 text-xs uppercase tracking-wider flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                Salary & Allowances Breakdown
            </h4>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
                <div class="bg-slate-900 p-3 rounded-xl border border-slate-700">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">Base Salary</span>
                    <p class="font-bold text-emerald-400 mt-1 text-xs" x-text="viewEmployee.salary"></p>
                </div>
                <div class="bg-slate-900 p-3 rounded-xl border border-slate-700">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">HRA</span>
                    <p class="font-bold text-white mt-1 text-xs" x-text="viewEmployee.hra_allowance"></p>
                </div>
                <div class="bg-slate-900 p-3 rounded-xl border border-slate-700">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">Mobile</span>
                    <p class="font-bold text-white mt-1 text-xs" x-text="viewEmployee.mobile_allowance"></p>
                </div>
                <div class="bg-slate-900 p-3 rounded-xl border border-slate-700">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">Travel</span>
                    <p class="font-bold text-white mt-1 text-xs" x-text="viewEmployee.travel_allowance"></p>
                </div>
                <div class="bg-slate-900 p-3 rounded-xl border border-slate-700">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">Medical</span>
                    <p class="font-bold text-white mt-1 text-xs" x-text="viewEmployee.medical_allowance"></p>
                </div>
                <div class="bg-slate-900 p-3 rounded-xl border border-slate-700">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">Special</span>
                    <p class="font-bold text-white mt-1 text-xs" x-text="viewEmployee.special_allowance"></p>
                </div>
            </div>
            <div class="bg-slate-900 p-3.5 rounded-xl border border-slate-700 mt-2">
                <span class="text-slate-400 text-[10px] uppercase font-bold block">Perks & Benefits Summary</span>
                <p class="text-slate-200 mt-1 font-medium" x-text="viewEmployee.perks || 'No additional perks listed.'"></p>
            </div>
        </div>

        <!-- Bank & Statutory IDs -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-slate-950 p-4 rounded-2xl border border-slate-700/80 space-y-3">
                <h5 class="font-bold text-indigo-300 text-[11px] uppercase tracking-wider flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                    Bank Account Information
                </h5>
                <div class="grid grid-cols-2 gap-2.5 text-[11px]">
                    <div class="bg-slate-900 p-2.5 rounded-xl border border-slate-700"><span class="text-slate-400 block text-[9px] uppercase font-bold">Bank Name</span> <span class="text-white font-semibold truncate block mt-0.5" x-text="viewEmployee.bank_name"></span></div>
                    <div class="bg-slate-900 p-2.5 rounded-xl border border-slate-700"><span class="text-slate-400 block text-[9px] uppercase font-bold">Branch</span> <span class="text-white font-semibold truncate block mt-0.5" x-text="viewEmployee.branch_name"></span></div>
                    <div class="bg-slate-900 p-2.5 rounded-xl border border-slate-700"><span class="text-slate-400 block text-[9px] uppercase font-bold">Account No</span> <span class="text-slate-200 font-mono font-semibold truncate block mt-0.5" x-text="viewEmployee.account_number"></span></div>
                    <div class="bg-slate-900 p-2.5 rounded-xl border border-slate-700"><span class="text-slate-400 block text-[9px] uppercase font-bold">IFSC Code</span> <span class="text-slate-200 font-mono font-semibold truncate block mt-0.5" x-text="viewEmployee.ifsc_code"></span></div>
                </div>
            </div>

            <div class="bg-slate-950 p-4 rounded-2xl border border-slate-700/80 space-y-3">
                <h5 class="font-bold text-indigo-300 text-[11px] uppercase tracking-wider flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Statutory Identifiers
                </h5>
                <div class="grid grid-cols-2 gap-2.5 text-[11px]">
                    <div class="bg-slate-900 p-2.5 rounded-xl border border-slate-700"><span class="text-slate-400 block text-[9px] uppercase font-bold">PAN Number</span> <span class="text-slate-200 font-mono font-semibold truncate block mt-0.5" x-text="viewEmployee.pan_number"></span></div>
                    <div class="bg-slate-900 p-2.5 rounded-xl border border-slate-700"><span class="text-slate-400 block text-[9px] uppercase font-bold">Aadhaar No</span> <span class="text-slate-200 font-mono font-semibold truncate block mt-0.5" x-text="viewEmployee.aadhaar_number"></span></div>
                    <div class="bg-slate-900 p-2.5 rounded-xl border border-slate-700"><span class="text-slate-400 block text-[9px] uppercase font-bold">PF Number</span> <span class="text-slate-200 font-mono font-semibold truncate block mt-0.5" x-text="viewEmployee.pf_number"></span></div>
                    <div class="bg-slate-900 p-2.5 rounded-xl border border-slate-700"><span class="text-slate-400 block text-[9px] uppercase font-bold">UAN Number</span> <span class="text-slate-200 font-mono font-semibold truncate block mt-0.5" x-text="viewEmployee.uan_number"></span></div>
                    <div class="col-span-2 bg-slate-900 p-2.5 rounded-xl border border-slate-700"><span class="text-slate-400 block text-[9px] uppercase font-bold">ESI Number</span> <span class="text-slate-200 font-mono font-semibold truncate block mt-0.5" x-text="viewEmployee.esi_number"></span></div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex justify-end pt-4 border-t border-slate-700 sticky bottom-0 bg-slate-900/95 backdrop-blur py-2">
            <button type="button" @click="openViewModal = false" class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white hover:bg-indigo-500 font-semibold transition shadow-md border border-indigo-500">Close Dossier</button>
        </div>
    </div>
</div>

    <!-- Add Employee Modal -->
    <div x-cloak x-show="openAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl max-w-3xl w-full p-6 shadow-2xl space-y-4 my-8">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-base font-bold text-white tracking-wide">Register New Employee & Complete Setup</h3>
                <button @click="openAddModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <!-- Tabs Navigation -->
            <div class="flex flex-wrap gap-2 border-b border-slate-800 pb-3 text-xs">
                <button type="button" @click="addTab = 'basic'" :class="addTab === 'basic' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-800/60 text-slate-300 hover:bg-slate-800'" class="px-3.5 py-2 rounded-xl transition">1. Basic & Address</button>
                <button type="button" @click="addTab = 'role'" :class="addTab === 'role' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-800/60 text-slate-300 hover:bg-slate-800'" class="px-3.5 py-2 rounded-xl transition">2. Role & Salary</button>
                <button type="button" @click="addTab = 'allowances'" :class="addTab === 'allowances' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-800/60 text-slate-300 hover:bg-slate-800'" class="px-3.5 py-2 rounded-xl transition">3. Allowances & Perks</button>
                <button type="button" @click="addTab = 'banking'" :class="addTab === 'banking' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-800/60 text-slate-300 hover:bg-slate-800'" class="px-3.5 py-2 rounded-xl transition">4. Bank & Statutory IDs</button>
            </div>

            <form @submit.prevent="submitAddEmployee($event)" action="{{ route('employees.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                
                <!-- Tab 1: Basic Info & Addresses -->
                <div x-show="addTab === 'basic'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">First Name *</label>
                            <input type="text" name="name" required placeholder="e.g. Rahul"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Last Name</label>
                            <input type="text" name="last_name" placeholder="e.g. Sharma"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Work Email (Login ID) *</label>
                            <input type="email" name="email" required placeholder="rahul@office.com"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Phone Number</label>
                            <div class="flex gap-2">
                                <select name="country_code" class="w-28 bg-slate-950 border border-slate-800 text-white rounded-xl px-2 py-2.5 focus:outline-none focus:border-indigo-500">
                                    <option value="+91">+91 (IN)</option>
                                    <option value="+1">+1 (US)</option>
                                    <option value="+44">+44 (UK)</option>
                                    <option value="+971">+971 (UAE)</option>
                                    <option value="+61">+61 (AU)</option>
                                    <option value="+65">+65 (SG)</option>
                                    <option value="+966">+966 (SA)</option>
                                </select>
                                <input type="tel" name="phone" placeholder="9876543210"
                                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Password *</label>
                            <input type="password" name="password" required placeholder="******"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Account Status *</label>
                            <select name="status" class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                                <option value="active">Active (Can Login)</option>
                                <option value="inactive">Inactive (Blocked)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Current Address</label>
                            <textarea name="current_address" rows="2" placeholder="Enter current address..."
                                      class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500"></textarea>
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Permanent Address</label>
                            <textarea name="permanent_address" rows="2" placeholder="Enter permanent address..."
                                      class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="button" @click="addTab = 'role'" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold transition">Next: Role & Salary →</button>
                    </div>
                </div>

                <!-- Tab 2: Role & Salary -->
                <div x-show="addTab === 'role'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Assign System Role *</label>
                            <select name="role_id" required class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Designation & Dept *</label>
                            <select name="designation_id" required class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                                <option value="">Select Designation</option>
                                @foreach($departments as $dept)
                                    <optgroup label="{{ $dept->name }}">
                                        @foreach($dept->designations as $desig)
                                            <option value="{{ $desig->id }}">{{ $desig->title }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Joining Date</label>
                            <input type="date" name="joining_date"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Base Salary *</label>
                            <input type="number" step="0.01" name="salary" required placeholder="e.g. 45000"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t border-slate-800">
                        <button type="button" @click="addTab = 'basic'" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 font-semibold">← Back</button>
                        <button type="button" @click="addTab = 'allowances'" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold transition">Next: Allowances →</button>
                    </div>
                </div>

                <!-- Tab 3: Allowances & Perks -->
                <div x-show="addTab === 'allowances'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">HRA Allowance</label>
                            <input type="number" step="0.01" name="hra_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Mobile Allowance</label>
                            <input type="number" step="0.01" name="mobile_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Travel Allowance</label>
                            <input type="number" step="0.01" name="travel_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Medical Allowance</label>
                            <input type="number" step="0.01" name="medical_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Special Allowance</label>
                            <input type="number" step="0.01" name="special_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-300 mb-1">Perks & Benefits</label>
                        <textarea name="perks" rows="2" placeholder="e.g. Health insurance, gym membership, remote work stipend..."
                                  class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500"></textarea>
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t border-slate-800">
                        <button type="button" @click="addTab = 'role'" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 font-semibold">← Back</button>
                        <button type="button" @click="addTab = 'banking'" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold transition">Next: Banking & IDs →</button>
                    </div>
                </div>

                <!-- Tab 4: Bank & Statutory IDs -->
                <div x-show="addTab === 'banking'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Bank Name</label>
                            <input type="text" name="bank_name" placeholder="e.g. HDFC Bank"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Branch Name</label>
                            <input type="text" name="branch_name" placeholder="e.g. Connaught Place"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Account Number</label>
                            <input type="text" name="account_number" placeholder="e.g. 501000293848"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">IFSC Code</label>
                            <input type="text" name="ifsc_code" placeholder="e.g. HDFC0001234"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">PAN Number</label>
                            <input type="text" name="pan_number" placeholder="ABCDE1234F"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500 uppercase">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Aadhaar Number</label>
                            <input type="text" name="aadhaar_number" placeholder="[Aadhaar Redacted]"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">PF Number</label>
                            <input type="text" name="pf_number" placeholder="AB/ABC/12345"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">UAN Number</label>
                            <input type="text" name="uan_number" placeholder="10092837465"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">ESI Number</label>
                            <input type="text" name="esi_number" placeholder="1122334455"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t border-slate-800">
                        <button type="button" @click="addTab = 'allowances'" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 font-semibold">← Back</button>
                        <div class="flex gap-3">
                            <button type="button" @click="openAddModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 font-semibold">Cancel</button>
                            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold shadow-lg shadow-indigo-600/20">Save Employee Record</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Employee Modal -->
    <div x-cloak x-show="openEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl max-w-3xl w-full p-6 shadow-2xl space-y-4 my-8">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-base font-bold text-white tracking-wide">Edit Employee & Financial Record</h3>
                <button @click="openEditModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <!-- Tabs Navigation -->
            <div class="flex flex-wrap gap-2 border-b border-slate-800 pb-3 text-xs">
                <button type="button" @click="editTab = 'basic'" :class="editTab === 'basic' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-800/60 text-slate-300 hover:bg-slate-800'" class="px-3.5 py-2 rounded-xl transition">1. Basic & Address</button>
                <button type="button" @click="editTab = 'role'" :class="editTab === 'role' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-800/60 text-slate-300 hover:bg-slate-800'" class="px-3.5 py-2 rounded-xl transition">2. Role & Salary</button>
                <button type="button" @click="editTab = 'allowances'" :class="editTab === 'allowances' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-800/60 text-slate-300 hover:bg-slate-800'" class="px-3.5 py-2 rounded-xl transition">3. Allowances & Perks</button>
                <button type="button" @click="editTab = 'banking'" :class="editTab === 'banking' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-800/60 text-slate-300 hover:bg-slate-800'" class="px-3.5 py-2 rounded-xl transition">4. Bank & Statutory IDs</button>
            </div>

            <form @submit.prevent="submitEditEmployee($event)" :action="'{{ route('employees.update', ':id') }}'.replace(':id', editEmployee.id)" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                 <input type="hidden" name="user_id" x-model="editEmployee.user_id">
                <!-- Tab 1: Basic Info & Addresses -->
                <div x-show="editTab === 'basic'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">First Name *</label>
                            <input type="text" name="name" x-model="editEmployee.first_name" required
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Last Name</label>
                            <input type="text" name="last_name" x-model="editEmployee.last_name"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Work Email (Login ID) *</label>
                            <input type="email" name="email" x-model="editEmployee.email" required
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Phone Number</label>
                            <div class="flex gap-2">
                                <select name="country_code" x-model="editCountryCode" class="w-28 bg-slate-950 border border-slate-800 text-white rounded-xl px-2 py-2.5 focus:outline-none focus:border-indigo-500">
                                    <option value="+91">+91 (IN)</option>
                                    <option value="+1">+1 (US)</option>
                                    <option value="+44">+44 (UK)</option>
                                    <option value="+971">+971 (UAE)</option>
                                    <option value="+61">+61 (AU)</option>
                                    <option value="+65">+65 (SG)</option>
                                    <option value="+966">+966 (SA)</option>
                                </select>
                                <input type="tel" name="phone" x-model="editPhoneNo" placeholder="9876543210"
                                       class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">New Password <span class="text-slate-500">(Leave blank to keep old)</span></label>
                            <input type="password" name="password" placeholder="******"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Account Status *</label>
                            <select name="status" x-model="editEmployee.status" class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                                <option value="active">Active (Can Login)</option>
                                <option value="inactive">Inactive (Blocked)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Current Address</label>
                            <textarea name="current_address" rows="2" x-model="editEmployee.current_address" placeholder="Enter current address..."
                                      class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500"></textarea>
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Permanent Address</label>
                            <textarea name="permanent_address" rows="2" x-model="editEmployee.permanent_address" placeholder="Enter permanent address..."
                                      class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="button" @click="editTab = 'role'" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold transition">Next: Role & Salary →</button>
                    </div>
                </div>

                <!-- Tab 2: Role & Salary -->
                <div x-show="editTab === 'role'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Assign System Role *</label>
                            <select name="role_id" x-model="editEmployee.role_id" required class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Designation & Dept *</label>
                            <select name="designation_id" x-model="editEmployee.designation_id" required class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                                <option value="">Select Designation</option>
                                @foreach($departments as $dept)
                                    <optgroup label="{{ $dept->name }}">
                                        @foreach($dept->designations as $desig)
                                            <option value="{{ $desig->id }}">{{ $desig->title }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Joining Date</label>
                            <input type="date" name="joining_date" x-model="editEmployee.joining_date"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Base Salary *</label>
                            <input type="number" step="0.01" name="salary" x-model="editEmployee.salary" required
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t border-slate-800">
                        <button type="button" @click="editTab = 'basic'" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 font-semibold">← Back</button>
                        <button type="button" @click="editTab = 'allowances'" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold transition">Next: Allowances →</button>
                    </div>
                </div>

                <!-- Tab 3: Allowances & Perks -->
                <div x-show="editTab === 'allowances'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">HRA Allowance</label>
                            <input type="number" step="0.01" name="hra_allowance" x-model="editEmployee.hra_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Mobile Allowance</label>
                            <input type="number" step="0.01" name="mobile_allowance" x-model="editEmployee.mobile_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Travel Allowance</label>
                            <input type="number" step="0.01" name="travel_allowance" x-model="editEmployee.travel_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Medical Allowance</label>
                            <input type="number" step="0.01" name="medical_allowance" x-model="editEmployee.medical_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Special Allowance</label>
                            <input type="number" step="0.01" name="special_allowance" x-model="editEmployee.special_allowance" placeholder="0.00"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-slate-300 mb-1">Perks & Benefits</label>
                        <textarea name="perks" rows="2" x-model="editEmployee.perks" placeholder="e.g. Health insurance, gym membership..."
                                  class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500"></textarea>
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t border-slate-800">
                        <button type="button" @click="editTab = 'role'" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 font-semibold">← Back</button>
                        <button type="button" @click="editTab = 'banking'" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold transition">Next: Banking & IDs →</button>
                    </div>
                </div>

                <!-- Tab 4: Bank & Statutory IDs -->
                <div x-show="editTab === 'banking'" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Bank Name</label>
                            <input type="text" name="bank_name" x-model="editEmployee.bank_name" placeholder="e.g. HDFC Bank"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Branch Name</label>
                            <input type="text" name="branch_name" x-model="editEmployee.branch_name" placeholder="e.g. Connaught Place"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Account Number</label>
                            <input type="text" name="account_number" x-model="editEmployee.account_number" placeholder="Account No"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">IFSC Code</label>
                            <input type="text" name="ifsc_code" x-model="editEmployee.ifsc_code" placeholder="IFSC Code"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">PAN Number</label>
                            <input type="text" name="pan_number" x-model="editEmployee.pan_number" placeholder="ABCDE1234F"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500 uppercase">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">Aadhaar Number</label>
                            <input type="text" name="aadhaar_number" x-model="editEmployee.aadhaar_number" placeholder="[Aadhaar Redacted]"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">PF Number</label>
                            <input type="text" name="pf_number" x-model="editEmployee.pf_number" placeholder="PF No"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">UAN Number</label>
                            <input type="text" name="uan_number" x-model="editEmployee.uan_number" placeholder="UAN No"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-300 mb-1">ESI Number</label>
                            <input type="text" name="esi_number" x-model="editEmployee.esi_number" placeholder="ESI No"
                                   class="w-full bg-slate-950 border border-slate-800 text-white rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t border-slate-800">
                        <button type="button" @click="editTab = 'allowances'" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 font-semibold">← Back</button>
                        <div class="flex gap-3">
                            <button type="button" @click="openEditModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 font-semibold">Cancel</button>
                            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold shadow-lg shadow-indigo-600/20">Update Changes</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-cloak x-show="openDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4 text-xs">
            <div class="flex items-center gap-3 text-rose-400">
                <div class="w-10 h-10 rounded-xl bg-rose-500/10 flex items-center justify-center border border-rose-500/20 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white">Delete Employee Record</h3>
            </div>
            <p class="text-slate-400">Are you sure you want to delete <span class="text-white font-bold" x-text="deleteEmployeeName"></span>? This action will remove their staff record and login access permanently.</p>
            
            <form :action="'{{ route('employees.destroy', ':id') }}'.replace(':id', deleteEmployeeId)" method="POST" class="flex justify-end gap-3 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" @click="openDeleteModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:bg-slate-700 font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold transition shadow-lg shadow-rose-600/20">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection