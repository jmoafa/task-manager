
@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header"><h5 class="mb-0">تعديل: {{ $task->title }}</h5></div>
  <div class="card-body">
    {{ route(
      @csrf @method('PUT')
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">العنوان</label>
          <input type="text" name="title" class="form-control" value="{{ old('title', $task->title) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">تاريخ الاستحقاق</label>
          <input type="date" name="due_date" class="form-control" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}">
        </div>
        <div class="col-md-12">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-control" rows="4">{{ old('description', $task->description) }}</textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">الحالة</label>
          <select name="status" class="form-select" required>
            @foreach(['Pending'=>'قيد الانتظار','InProgress'=>'قيد التنفيذ','Completed'=>'مكتملة'] as $k=>$v)
              <option value="{{ $k }}" @selected(old('status', $task->status)==$k)>{{ $v }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الأولوية</label>
          <select name="priority" class="form-select" required>
            @foreach(['Low'=>'منخفضة','Medium'=>'متوسطة','High'=>'مرتفعة'] as $k=>$v)
              <option value="{{ $k }}" @selected(old('priority', $task->priority)==$k)>{{ $v }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">وسوم</label>
          <input type="text" name="tags" class="form-control" value="{{ old('tags', $task->tags) }}">
        </div>
        <div class="col-md-12">
          <label class="form-label">المرفق الحالي:</label>
          @if($task->file_path)
            {{ asset(file_path) }}" target="_blank">عرض/تحميل</a>
          @else
            لا يوجد
          @endif
        </div>
        <div class="col-md-6">
          <label class="form-label">استبدال المرفق (اختياري)</label>
          <input type="file" name="attachment" class="form-control" accept=".png,.jpg,.jpeg,.pdf,.doc,.docx">
        </div>
      </div>
      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">تحديث</button>
        {{ route(رجوع</a>
      </div>
    </form>
  </div>
</div>
@endsection
