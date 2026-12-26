@extends('layouts.admin')

@section('title', ($item ? 'ویرایش' : 'افزودن').' '.$config['singular'])

@section('content')
  <div class="actions" style="justify-content:space-between">
    <h1 style="margin:0">{{ $item ? 'ویرایش' : 'افزودن' }} {{ $config['singular'] }}</h1>
    <a class="btn btn-sm" href="{{ route('admin.resources.index', $resource) }}">بازگشت</a>
  </div>

  <form class="card" method="POST" enctype="multipart/form-data" style="margin-top:16px;max-width:860px"
        action="{{ $item ? route('admin.resources.update', [$resource, $item->id]) : route('admin.resources.store', $resource) }}">
    @csrf
    @if ($item)
      @method('PUT')
    @endif

    @foreach ($config['fields'] as $key => $field)
      @php($value = old($key, $item?->{$key}))
      <div class="field">
        @if ($field['type'] === 'bool')
          <label class="check">
            <input type="hidden" name="{{ $key }}" value="0">
            <input type="checkbox" name="{{ $key }}" value="1" @checked($value)>
            {{ $field['label'] }}
          </label>
        @elseif ($field['type'] === 'image')
          <label for="f-{{ $key }}">{{ $field['label'] }}</label>
          @if ($value)
            <div style="margin-bottom:8px"><img class="thumb" src="{{ asset('images/'.$value) }}" alt=""></div>
          @endif
          <input id="f-{{ $key }}" type="file" name="{{ $key }}" accept="image/*">
        @elseif ($field['type'] === 'relation')
          <label for="f-{{ $key }}">{{ $field['label'] }}</label>
          <select id="f-{{ $key }}" name="{{ $key }}">
            <option value="">—</option>
            @foreach (($field['model'])::orderBy('name')->get() as $option)
              <option value="{{ $option->id }}" @selected((int) $value === $option->id)>{{ $option->name }}</option>
            @endforeach
          </select>
        @else
          <label for="f-{{ $key }}">{{ $field['label'] }}</label>
          @if ($field['type'] === 'textarea')
            <textarea id="f-{{ $key }}" name="{{ $key }}" rows="4">{{ $value }}</textarea>
          @elseif ($field['type'] === 'select')
            <select id="f-{{ $key }}" name="{{ $key }}">
              @foreach ($field['options'] as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected($value === $optionValue)>{{ $optionLabel }}</option>
              @endforeach
            </select>
          @else
            <input id="f-{{ $key }}" type="{{ $field['type'] === 'number' ? 'number' : 'text' }}" name="{{ $key }}" value="{{ $value }}">
          @endif
        @endif
      </div>
    @endforeach

    <div class="actions">
      <button class="btn btn-primary" type="submit">ذخیره</button>
      <a class="btn" href="{{ route('admin.resources.index', $resource) }}">انصراف</a>
    </div>
  </form>
@endsection
