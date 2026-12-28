@extends('layouts.admin')

@section('title', 'تنظیمات سایت')

@section('content')
  <div class="head">
    <h2 class="page">تنظیمات فروشگاه ترمه</h2>
    <span class="muted">تغییرها بعد از ذخیره فوراً در فروشگاه دیده می‌شوند.</span>
  </div>

  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @foreach ($groups as $groupKey => $group)
      <div class="card" style="margin-bottom:16px">
        <h2>{{ $group['label'] }}</h2>
        <div class="form-grid">
          @foreach ($group['fields'] as $key => $field)
            <div class="field {{ $field['type'] === 'textarea' ? 'full' : '' }}">
              <label for="s-{{ $key }}">{{ $field['label'] }}</label>
              @if ($field['type'] === 'textarea')
                <textarea id="s-{{ $key }}" name="{{ $key }}" rows="3">{{ old($key, $values[$key] ?? '') }}</textarea>
              @else
                <input id="s-{{ $key }}" type="text" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}">
              @endif
            </div>
          @endforeach
        </div>
      </div>
    @endforeach
    <div class="actions">
      <button class="btn btn-primary" type="submit">ذخیره‌ی همه‌ی تنظیمات</button>
    </div>
  </form>
@endsection
