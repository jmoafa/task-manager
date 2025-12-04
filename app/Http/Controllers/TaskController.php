<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    // قائمة المهام مع (فلتر/بحث/فرز/صفحات)
    public function index(Request $request)
    {
        $query = Task::where('user_id', auth()->id());

        // فلتر الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        // فلتر الأولوية
        if ($request->filled('priority')) {
            $query->where('priority', $request->string('priority'));
        }

        // بحث بالعنوان/الوصف/الوسوم
        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(function($sub) use ($q) {
                $sub->where('title', 'like', $q)
                    ->orWhere('description', 'like', $q)
                    ->orWhere('tags', 'like', $q);
            });
        }

        // فرز (حسب تاريخ الاستحقاق أو الأولوية أو الإنشاء)
        $sort = $request->string('sort', 'created_at');
        $dir  = $request->string('dir', 'desc');
        $allowedSorts = ['created_at','due_date','priority','status','title'];
        if (!in_array($sort, $allowedSorts)) $sort = 'created_at';
        $dir = in_array($dir, ['asc','desc']) ? $dir : 'desc';
        $query->orderBy($sort, $dir);

        $tasks = $query->paginate(10);

        // سلة المحذوفات (SoftDeleted)
        $trashCount = Task::onlyTrashed()->where('user_id', auth()->id())->count();

        return view('tasks.index', compact('tasks', 'trashCount'));
    }

    public function create() { return view('tasks.create'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'status'      => ['required','in:Pending,InProgress,Completed'],
            'priority'    => ['required','in:Low,Medium,High'],
            'due_date'    => ['nullable','date'],
            'tags'        => ['nullable','string','max:255'],
            'attachment'  => ['nullable','file','mimes:png,jpg,jpeg,pdf,doc,docx','max:2048'],
        ]);

        $filePath = null;
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('attachments', 'public');
        }

        Task::create([
            'user_id'     => auth()->id(),
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'],
            'priority'    => $validated['priority'],
            'due_date'    => $validated['due_date'] ?? null,
            'tags'        => $validated['tags'] ?? null,
            'file_path'   => $filePath,
        ]);

        return redirect()->route('tasks.index')->with('success', 'تم إنشاء المهمة بنجاح.');
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'status'      => ['required','in:Pending,InProgress,Completed'],
            'priority'    => ['required','in:Low,Medium,High'],
            'due_date'    => ['nullable','date'],
            'tags'        => ['nullable','string','max:255'],
            'attachment'  => ['nullable','file','mimes:png,jpg,jpeg,pdf,doc,docx','max:2048'],
        ]);

        if ($request->hasFile('attachment')) {
            $task->file_path = $request->file('attachment')->store('attachments', 'public');
        }

        $task->fill([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'],
            'priority'    => $validated['priority'],
            'due_date'    => $validated['due_date'] ?? null,
            'tags'        => $validated['tags'] ?? null,
        ])->save();

        return redirect()->route('tasks.index')->with('success', 'تم تحديث المهمة بنجاح.');
    }

    // حذف جزئي (إرسال لسلة المحذوفات)
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'تم نقل المهمة إلى السلة.');
    }

    // عرض السلة
    public function trash()
    {
        $tasks = Task::onlyTrashed()->where('user_id', auth()->id())->paginate(10);
        return view('tasks.trash', compact('tasks'));
    }

    // استرجاع مهمة من السلة
    public function restore($id)
    {
        $task = Task::onlyTrashed()->where('user_id', auth()->id())->where('id', $id)->firstOrFail();
        $task->restore();
        return redirect()->route('tasks.trash')->with('success', 'تم استرجاع المهمة.');
    }

    // حذف نهائي من السلة
    public function forceDelete($id)
    {
        $task = Task::onlyTrashed()->where('user_id', auth()->id())->where('id', $id)->firstOrFail();
        $task->forceDelete();
        return redirect()->route('tasks.trash')->with('success', 'تم الحذف النهائي.');
    }
}
