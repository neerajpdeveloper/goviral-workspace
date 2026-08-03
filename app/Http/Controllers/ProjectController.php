<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectComment;
use App\Models\User;
use App\Models\Milestone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
public function index(Request $request)
{
    $user = auth()->user();
    
    // Check Admin / HR role
    $isAdmin = method_exists($user, 'hasRole') 
        ? ($user->hasRole('admin') || $user->hasRole('hr')) 
        : (in_array(strtolower($user->role ?? ''), ['admin', 'hr', 'administrator']) || ($user->is_admin ?? 0) == 1);

    $query = Project::with(['assignedUser', 'comments.user']);

    // If not admin, restrict tasks to logged-in user
    if (!$isAdmin) {
        $query->where('assigned_to', $user->id);
    }

    // 1. Handle Admin User Filter
    if ($request->filled('filter_user')) {
        $query->where('assigned_to', $request->filter_user);
    }

    // 2. Handle Search Query (Title, Client Name, Description)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('client_name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    $projects = $query->latest()->get();
    $users = User::all();
    $milestones = Milestone::latest()->get();

    return view('projects.index', compact('projects', 'users', 'isAdmin','milestones'));
}

public function updateStatus(Request $request, $id)
{
    $project = Project::findOrFail($id);
    $user = auth()->user();

    $isAdmin = method_exists($user, 'hasRole') 
        ? ($user->hasRole('admin') || $user->hasRole('hr')) 
        : (in_array(strtolower($user->role ?? ''), ['admin', 'hr', 'administrator']) || ($user->is_admin ?? 0) == 1);

    // Admin/HR ya fir wahi employee jise task assign hai, status change kar sakta hai
    if ($isAdmin || $project->assigned_to == $user->id) {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);
        
        $project->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Task status updated successfully!');
    }

    abort(403, 'Unauthorized action.');
}

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'client_name' => 'nullable|string|max:255',
            'assigned_to' => 'required|exists:users,id',
            'priority' => 'required|string',
            'deadline' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'client_name' => $request->client_name,
            'assigned_to' => $request->assigned_to,
            'assigned_by' => Auth::id(),
            'priority' => $request->priority,
            'status' => 'pending',
            'deadline' => $request->deadline,
        ]);

        return redirect()->back()->with('success', 'Project created and assigned successfully.');
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|string',
            'priority' => 'required|string',
            'deadline' => 'required|date',
            'assigned_to' => 'required|exists:users,id',
        ]);

        $project->update([
            'title' => $request->title,
            'client_name' => $request->client_name,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'priority' => $request->priority,
            'status' => $request->status,
            'deadline' => $request->deadline,
        ]);

        return redirect()->back()->with('success', 'Project updated successfully.');
    }

public function addComment(Request $request, Project $project)
{
    $request->validate([
        'comment' => 'nullable|string|max:1000',
        'document' => 'nullable|file|max:10240', // Max 10MB (adjust as needed)
    ]);

    $documentPath = null;

    if ($request->hasFile('document')) {
        // Store per project on S3 disk
        $documentPath = $request->file('document')->store("projects/{$project->id}/documents", 's3');
    }

    $project->comments()->create([
        'user_id' => auth()->id(),
        'comment' => $request->comment,
        'document_path' => $documentPath,
    ]);

    return back()->with('success', 'Update and document posted successfully.');
}

public function storeMilestone(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'end_date' => 'required|date',
        'assigned_to' => 'nullable|exists:users,id',
        'project_id' => 'nullable|exists:projects,id', // Agar project table hai toh
    ]);

    Milestone::create([
        'title' => $request->title,
        'description' => $request->description,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'assigned_to' => $request->assigned_to,
        'status' => 'In Progress',
        'progress_percentage' => 0,
    ]);

    return redirect()->back()->with('success', 'Milestone created successfully!');
}

public function updateMilestone(Request $request, Milestone $milestone)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'status' => 'required|in:In Progress,Completed,Delayed,Upcoming',
        'progress_percentage' => 'required|integer|min:0|max:100',
        'end_date' => 'required|date',
        'assigned_to' => 'nullable|exists:users,id',
    ]);

    $milestone->update([
        'title' => $request->title,
        'description' => $request->description,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'assigned_to' => $request->assigned_to,
        'status' => $request->status,
        'progress_percentage' => $request->progress_percentage,
    ]);

    return redirect()->back()->with('success', 'Milestone updated successfully!');
}

public function deleteMilestone(Milestone $milestone)
{
    $milestone->delete();
    return redirect()->back()->with('success', 'Milestone deleted successfully!');
}

public function updateStatusMilestone(Request $request, $id)
{
    // Database ke enum values ke mutabiq validation
    $request->validate([
        'status' => 'required|in:In Progress,Completed,Delayed,Upcoming',
    ]);

    $milestone = Milestone::findOrFail($id);
    $user = auth()->user();
    
    $isAdmin = method_exists($user, 'hasRole') 
        ? ($user->hasRole('admin') || $user->hasRole('hr')) 
        : (in_array(strtolower($user->role ?? ''), ['admin', 'hr', 'administrator']) || ($user->is_admin ?? 0) == 1);

    // Sirf Admin ya assigned employee hi status change kar sakta hai
    if (!$isAdmin && $milestone->assigned_to !== $user->id) {
        abort(403, 'Unauthorized action.');
    }

    $milestone->update([
        'status' => $request->status,
    ]);

    return redirect()->back()->with('success', 'Milestone status updated successfully!');
}

    /**
     * Add a comment/update and optional document to the milestone.
     */
    public function addCommentMilestone(Request $request, $id)
    {
        $request->validate([
            'comment' => 'nullable|string|max:1000',
            'document' => 'nullable|file|max:10240', // Max 10MB file
        ]);

        $milestone = Milestone::findOrFail($id);
        $user = auth()->user();

        $documentPath = null;
        if ($request->hasFile('document')) {
            // S3 disk par file store karega jaisa blade mein use kiya hai
            $documentPath = $request->file('document')->store('milestone-documents', 's3');
        }

        // Database mein comment/update save karein
        MilestoneComment::create([
            'milestone_id' => $milestone->id,
            'user_id' => $user->id,
            'comment' => $request->comment,
            'document_path' => $documentPath,
        ]);

        return redirect()->back()->with('success', 'Update posted successfully!');
    }

}