
@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header"><h5 class="mb-0">إضافة مهمة جديدة</h5></div>
  <div class="card-body">
    {{ route(
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">العنوان</label>
          <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">تاريخ الاستحقاق</label>
          <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
        </div>
        <div class="col-md-12">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">الحالة</label>
          <select name="status" class="form-select" required>
            <option value="Pending"   @selected(old('status')=='Pending')>قيد الانتظار</option>
            <option value="InProgress"@selected(old('status')=='InProgress')>قيد التنفيذ</option>
            <option value="Completed" @selected(old('status')=='Completed')>مكتملة</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">الأولوية</label>
          <select name="priority" class="form-select" required>
            <option value="Low"    @selected(old('priority')=='Low')>منخفضة</option>
            <option value="Medium" @selected(old('priority')=='Medium')>متوسطة</option>
            <option value="High"   @selected(old('priority')=='High')>مرتفعة</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">وسوم (افصلي بفاصلة)</label>
          <input type="text" name="tags" class="form-control" value="{{ old('tags') }}" placeholder="جامعة,مشروع,عاجل">
        </div>
        <div class="col-md-6">
          <label class="form-label">مرفق (اختياري)</label>
          <input type="file" name="attachment" class="form-control" accept=".png,.jpg,.jpeg,.pdf,.doc,.docx">
          <div class="form-text">الحد الأقصى 2MB.</div>
        </div>
      </div>
      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">حفظ</button>
        {{ route(رجوع</a>
      </div>
    </form>
  </div>
</div>
@endsection
