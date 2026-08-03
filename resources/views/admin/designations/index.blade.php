@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6 space-y-8">
    
    <!-- Top Header & Actions -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <h2 class="text-xl font-bold text-white">Designations & Departments Management</h2>

        <div class="flex items-center gap-3 w-full md:w-auto">
            <!-- Live Search Bar -->
            <div class="w-full md:w-72">
                <input type="text" id="searchInput" placeholder="Search designations or departments..." onkeyup="searchTable()" class="w-full bg-slate-950 border border-slate-800 text-white px-4 py-2 rounded-lg text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <!-- Add Department Modal Trigger Button -->
            <button type="button" onclick="openDepartmentModal()" class="bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-4 py-2 rounded-lg text-sm font-semibold transition whitespace-nowrap">
                + Add Dept
            </button>
        </div>
    </div>

    {{-- Success Message Alert --}}
    @if(session('success'))
        <div class="bg-emerald-900/50 border border-emerald-800 text-emerald-200 px-4 py-3 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Add Designation Form -->
    <form action="{{ route('designations.store') }}" method="POST" class="bg-slate-900 p-4 rounded-xl border border-slate-800">
        @csrf
        <div class="flex flex-col md:flex-row gap-4">
            <input type="text" name="title" placeholder="Enter Designation Title" class="bg-slate-950 border border-slate-800 text-white px-4 py-2 rounded-lg flex-1 focus:outline-none focus:border-indigo-500" required>
            
            <select name="department_id" class="bg-slate-950 border border-slate-800 text-white px-4 py-2 rounded-lg flex-1 focus:outline-none focus:border-indigo-500" required>
                <option value="">Select Department</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}">{{ $department->name ?? $department->title }}</option>
                @endforeach
            </select>
            
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition">Add Designation</button>
        </div>
        @error('title')
            <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span>
        @enderror
        @error('department_id')
            <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span>
        @enderror
    </form>

    <!-- Designations Table -->
    <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-hidden">
        <div class="p-4 border-b border-slate-800 bg-slate-950/50">
            <h3 class="font-semibold text-white text-sm uppercase tracking-wider">Designations List</h3>
        </div>
        <table id="designationTable" class="w-full text-left border-collapse text-sm text-slate-300">
            <thead class="bg-slate-950 text-slate-400 uppercase text-xs border-b border-slate-800">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Department Name</th>
                    <th class="p-4">Designation Title</th>
                    <th class="p-4">Team Strength (Employees)</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($designations as $designation)
                    <tr class="border-b border-slate-800/60 hover:bg-slate-800/40 transition">
                        <td class="p-4">{{ $designation->id }}</td>
                        <td class="p-4 text-slate-400">
                            {{ $designation->department->name ?? $designation->department->title ?? 'N/A' }}
                        </td>
                        <td class="p-4 font-semibold text-white">{{ $designation->title }}</td>
                        <td class="p-4">
                            <span class="bg-indigo-950 text-indigo-300 px-3 py-1 rounded-full text-xs font-medium border border-indigo-800/50">
                                {{ $designation->employees_count ?? 0 }} Employees
                            </span>
                        </td>
                        <td class="p-4 text-right flex items-center justify-end gap-3">
                            <button type="button" onclick="openEditModal({{ $designation->id }}, '{{ addslashes($designation->title) }}', {{ $designation->department_id }})" class="text-amber-400 hover:text-amber-300 text-xs font-bold transition">Edit</button>

                            <form action="{{ route('designations.destroy', $designation->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this designation?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-slate-500">No designations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Departments Table (Manage Departments with Update/Delete) -->
    <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-hidden">
        <div class="p-4 border-b border-slate-800 bg-slate-950/50 flex justify-between items-center">
            <h3 class="font-semibold text-white text-sm uppercase tracking-wider">Departments List</h3>
            <button type="button" onclick="openDepartmentModal()" class="text-xs bg-indigo-600/20 text-indigo-300 border border-indigo-800 px-3 py-1 rounded-lg hover:bg-indigo-600/30 transition">+ Add New Department</button>
        </div>
        <table class="w-full text-left border-collapse text-sm text-slate-300">
            <thead class="bg-slate-950 text-slate-400 uppercase text-xs border-b border-slate-800">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Department Name</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                    <tr class="border-b border-slate-800/60 hover:bg-slate-800/40 transition">
                        <td class="p-4">{{ $dept->id }}</td>
                        <td class="p-4 font-semibold text-white">{{ $dept->name ?? $dept->title }}</td>
                        <td class="p-4 text-right flex items-center justify-end gap-3">
                            <button type="button" onclick="openEditDepartmentModal({{ $dept->id }}, '{{ addslashes($dept->name ?? $dept->title) }}')" class="text-amber-400 hover:text-amber-300 text-xs font-bold transition">Edit</button>

                            <form action="{{ route('departments.destroy', $dept->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this department?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-4 text-center text-slate-500">No departments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- Edit Designation Modal -->
<div id="editModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-lg p-6 relative">
        <h3 class="text-lg font-bold text-white mb-4">Edit Designation</h3>
        
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="block text-xs text-slate-400 uppercase mb-1">Designation Title</label>
                    <input type="text" id="edit_title" name="title" class="w-full bg-slate-950 border border-slate-800 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 uppercase mb-1">Department</label>
                    <select id="edit_department_id" name="department_id" class="w-full bg-slate-950 border border-slate-800 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <option value="">Select Department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name ?? $department->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeEditModal()" class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-4 py-2 rounded-lg text-sm font-semibold transition">Cancel</button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition">Update Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Add Department Modal -->
<div id="departmentModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 relative">
        <h3 class="text-lg font-bold text-white mb-4">Add New Department</h3>
        
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-xs text-slate-400 uppercase mb-1">Department Name / Title</label>
                    <input type="text" name="name" placeholder="Enter Department Name" class="w-full bg-slate-950 border border-slate-800 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeDepartmentModal()" class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-4 py-2 rounded-lg text-sm font-semibold transition">Cancel</button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition">Save Department</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Department Modal -->
<div id="editDepartmentModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 relative">
        <h3 class="text-lg font-bold text-white mb-4">Edit Department</h3>
        
        <form id="editDepartmentForm" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="block text-xs text-slate-400 uppercase mb-1">Department Name</label>
                    <input type="text" id="edit_department_name" name="name" class="w-full bg-slate-950 border border-slate-800 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-indigo-500" required>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeEditDepartmentModal()" class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-4 py-2 rounded-lg text-sm font-semibold transition">Cancel</button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition">Update Department</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
<script>
    // Live Search Function
    function searchTable() {
        let input = document.getElementById('searchInput');
        let filter = input.value.toLowerCase();
        let table = document.getElementById('designationTable');
        let tr = table.getElementsByTagName('tr');

        for (let i = 1; i < tr.length; i++) {
            let tdDept = tr[i].getElementsByTagName('td')[1];
            let tdTitle = tr[i].getElementsByTagName('td')[2];
            
            if (tdDept || tdTitle) {
                let textDept = tdDept ? tdDept.textContent || tdDept.innerText : '';
                let textTitle = tdTitle ? tdTitle.textContent || tdTitle.innerText : '';
                
                if (textDept.toLowerCase().indexOf(filter) > -1 || textTitle.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }

    // Designation Edit Modal
    function openEditModal(id, title, departmentId) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        const titleInput = document.getElementById('edit_title');
        const deptSelect = document.getElementById('edit_department_id');

        form.action = `/designations/${id}`;
        titleInput.value = title;
        deptSelect.value = departmentId;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    // Department Add Modal
    function openDepartmentModal() {
        const modal = document.getElementById('departmentModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDepartmentModal() {
        const modal = document.getElementById('departmentModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    // Department Edit Modal
    function openEditDepartmentModal(id, name) {
        const modal = document.getElementById('editDepartmentModal');
        const form = document.getElementById('editDepartmentForm');
        const nameInput = document.getElementById('edit_department_name');

        form.action = `/departments/${id}`;
        nameInput.value = name;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditDepartmentModal() {
        const modal = document.getElementById('editDepartmentModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }
</script>
@endsection