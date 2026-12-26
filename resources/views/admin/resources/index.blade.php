@extends('layouts.admin')

@section('title', $config['label'])

@section('content')
  <div class="actions" style="justify-content:space-between">
    <h1 style="margin:0">{{ $config['label'] }}</h1>
    <a class="btn btn-primary" href="{{ route('admin.resources.create', $resource) }}">افزودن {{ $config['singular'] }}</a>
  </div>

  <table style="margin-top:16px">
    <thead>
      <tr>
        <th>#</th>
        @if (isset($config['fields']['image']))
          <th>عکس</th>
        @endif
        <th>{{ $config['title_field'] === 'name' ? 'نام' : 'عنوان' }}</th>
        <th>وضعیت</th>
        <th>ترتیب</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse ($items as $item)
        <tr>
          <td class="muted">{{ fa_num($item->id) }}</td>
          @if (isset($config['fields']['image']))
            <td>@if ($item->image)<img class="thumb" src="{{ asset('images/'.$item->image) }}" alt="">@endif</td>
          @endif
          <td>{{ $item->{$config['title_field']} }}</td>
          <td>
            @if ($item->is_active)
              <span class="pill done">نمایش</span>
            @else
              <span class="pill canceled">پنهان</span>
            @endif
          </td>
          <td class="muted">{{ fa_num($item->sort_order) }}</td>
          <td>
            <div class="actions" style="margin:0">
              <a class="btn btn-sm" href="{{ route('admin.resources.edit', [$resource, $item->id]) }}">ویرایش</a>
              <form method="POST" action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('حذف شود؟')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" type="submit">حذف</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="muted">موردی ثبت نشده است.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="pager">{{ $items->links() }}</div>
@endsection
