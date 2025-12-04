
@extends('layouts.app')

@section('content')
<h4 class="mb-3">سلة المحذوفات</h4>

<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr><th>العنوان</th><th>تاريخ الحذف</th><th class="text-end">إجراءات</th></tr>
    </thead>
    <tbody>
    @forelse($tasks as $task)
      <tr>
        <td>{{ $task->title }}</td>
        <td>{{ optional($task->deleted_at)->format('Y-m-d H:i') }}</td>
        <td class="text-end">
          {{ route(id) }}">
            @csrf <button class="btn btn-sm btn-outline-success">استرجاع</button>
          </form>
          <form class="d-inline" method="POST" action="{{ route('tasks.force',؟ لا يمكن الاسترجاع بعدها.');">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">حذف نهائي</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="3" class="text-center">فارغة.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

{{ $tasks->links() }}
@endsection
