@extends('layouts.admin')

@section('title', 'تنظیمات')

@section('content')
  <h1>تنظیمات فروشگاه</h1>

  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @foreach ($groups as $groupKey => $group)
      <div class="card" style="margin-bottom:16px">
        <h2>{{ $group['label'] }}</h2>
        <div class="grid cols-2">
          @foreach ($group['fields'] as $key => $field)
            <div class="field" style="{{ $field['type'] === 'textarea' ? 'grid-column:1/-1' : '' }}">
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
