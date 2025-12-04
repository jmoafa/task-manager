
@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header"><h5 class="mb-0">{{ $task->title }}</h5></div>
  <div class="card-body">
    <p class="mb-2"><strong>الوصف:</strong> {{ $task->description ?? '-' }}</p>
    <p class="mb-2"><strong>الحالة:</strong> {{ ['Pending'=>'قيد الانتظار','InProgress'=>'قيد التنفيذ','Completed'=>'مكتملة'][$task->status] }}</p>
    <p class="mb-2"><strong>الأولوية:</strong> {{ ['Low'=>'منخفضة','Medium'=>'متوسطة','High'=>'مرتفعة'][$task->priority] }}</p>
    <p class="mb-2"><strong>الاستحقاق:</strong> {{ $task->due_date ? $task->due_date->format('Y-m-d') : '-' }}</p>
    <p class="mb-2"><strong>وسوم:</strong> {{ $task->tags ?? '-' }}</p>
    <p class="mb-2"><strong>مرفق:</strong>
      @if($task->file_path)
        {{ asset(file_path) }}" target="_blank">فتح</a>
      @else - @endif
    </p>
    <{ route(تعديل</a>
    {{ route(رجوع</a>
  </div>
</div>
@endsection
