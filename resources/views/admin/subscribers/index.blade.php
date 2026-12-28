@extends('layouts.admin')

@section('title', 'خبرنامه')

@section('content')
  <div class="head">
    <h2 class="page">اعضای خبرنامه <span class="muted" style="font-weight:500">({{ fa_num($total) }} نفر)</span></h2>
    <a class="btn" href="{{ route('admin.subscribers.export') }}">⤓ دریافت فایل CSV</a>
  </div>

  <div class="tbl-wrap">
    <table>
      <thead><tr><th>#</th><th>ایمیل</th><th>تاریخ عضویت</th><th></th></tr></thead>
      <tbody>
        @forelse ($subscribers as $subscriber)
          <tr>
            <td class="muted">{{ fa_num($subscribers->firstItem() + $loop->index) }}</td>
            <td dir="ltr" style="text-align:right">{{ $subscriber->email }}</td>
            <td class="muted">{{ fa_num($subscriber->created_at->format('Y/m/d H:i')) }}</td>
            <td>
              <form method="POST" action="{{ route('admin.subscribers.destroy', $subscriber) }}" onsubmit="return confirm('این ایمیل حذف شود؟')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" type="submit">حذف</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="muted">هنوز کسی عضو خبرنامه نشده است.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="pager">{{ $subscribers->links() }}</div>
@endsection
