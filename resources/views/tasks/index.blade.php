
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">مهامي</h4>
  <div>
    {{ route(+ إضافة مهمة</a>
    {{ route(السلة ({{ $trashCount }})</a>
  </div>
</div>

{{ route(
  <div class="col-md-3">
    <input type="text" name="q" class="form-control" placeholder="بحث..." value="{{ request('q') }}">
  </div>
  <div class="col-md-3">
    <select name="status" class="form-select">
      <option value="">كل الحالات</option>
      @foreach(['Pending'=>'قيد الانتظار','InProgress'=>'قيد التنفيذ','Completed'=>'مكتملة'] as $k=>$v)
        <option value="{{ $k }}" @selected(request('status')==$k)>{{ $v }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <select name="priority" class="form-select">
      <option value="">كل الأولويات</option>
      @foreach(['Low'=>'منخفضة','Medium'=>'متوسطة','High'=>'مرتفعة'] as $k=>$v)
        <option value="{{ $k }}" @selected(request('priority')==$k)>{{ $v }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2">
    <select name="sort" class="form-select">
      @foreach(['created_at'=>'تاريخ الإنشاء','due_date'=>'تاريخ الاستحقاق','priority'=>'الأولوية','status'=>'الحالة','title'=>'العنوان'] as $k=>$v)
        <option value="{{ $k }}" @selected(request('sort')==$k)>{{ $v }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-1">
    <select name="dir" class="form-select">
      <option value="asc" @selected(request('dir')=='asc')>تصاعدي</option>
      <option value="desc" @selected(request('dir')=='desc')>تنازلي</option>
    </select>
  </div>
  <div class="col-md-12 d-flex gap-2">
    <button class="btn btn-secondary">تصفية</button>
    {{ route(إعادة ضبط</a>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead>
      <tr>
        <th>العنوان</th>
        <th>الوصف</th>
        <th>الحالة</th>
        <th>الأولوية</th>
        <th>الاستحقاق</th>
        <th>وسوم</th>
        <th>مرفق</th>
        <th class="text-end">إجراءات</th>
      </tr>
    </thead>
    <tbody>
    @forelse($tasks as $task)
      @php
        $rowClass = '';
        if ($task->due_date) {
          if ($task->due_date->isPast() && $task->status!='Completed') $rowClass='due-over';
          elseif ($task->due_date->diffInDays(now()) <= 2 && $task->status!='Completed') $rowClass='due-soon';
        }
      @endphp
      <tr class="{{ $rowClass }}">
        <td>{{ route({{ $task->title }}</a></td>
        <td class="small text-muted">{{ Str::limit($task->description, 60) }}</td>
        <td>
          <span class="badge
            {{ $task->status=='Completed' ? 'bg-success' :
               ($task->status=='InProgress' ? 'bg-info text-dark' : 'bg-warning text-dark') }}">
            {{ $task->status=='Completed' ? 'مكتملة' : ($task->status=='InProgress'?'قيد التنفيذ':'قيد الانتظار') }}
          </span>
        </td>
        <td>
          <span class="badge
            {{ $task->priority=='High' ? 'bg-danger' : ($task->priority=='Medium' ? 'bg-primary' : 'bg-secondary') }}">
            {{ ['Low'=>'منخفضة','Medium'=>'متوسطة','High'=>'مرتفعة'][$task->priority] }}
          </span>
        </td>
        <td>{{ $task->due_date ? $task->due_date->format('Y-m-d') : '-' }}</td>
        <td>{{ $task->tags ?? '-' }}</td>
        <td>
          @if($task->file_path)
            {{ asset(file_path) }}" target="_blank">فتح</a>
          @else - @endif
        </td>
        <td class="text-end">
          {{ route(تعديل</a>
          {{ route(
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">حذف</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="8" class="text-center">لا توجد مهام بعد.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

{{ $tasks->withQueryString()->links() }}
@endsection
