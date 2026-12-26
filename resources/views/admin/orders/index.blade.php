@extends('layouts.admin')

@section('title', 'سفارش‌ها')

@section('content')
  <div class="actions" style="justify-content:space-between">
    <h1 style="margin:0">سفارش‌ها</h1>
    <div class="actions" style="margin:0">
      <a class="btn btn-sm {{ request('status') ? '' : 'btn-primary' }}" href="{{ route('admin.orders.index') }}">همه</a>
      @foreach (\App\Models\Order::STATUSES as $key => $label)
        <a class="btn btn-sm {{ request('status') === $key ? 'btn-primary' : '' }}" href="{{ route('admin.orders.index', ['status' => $key]) }}">{{ $label }}</a>
      @endforeach
    </div>
  </div>

  <table style="margin-top:16px">
    <thead><tr><th>شماره</th><th>مشتری</th><th>شماره تماس</th><th>اقلام</th><th>مبلغ</th><th>وضعیت</th><th>تاریخ</th><th></th></tr></thead>
    <tbody>
      @forelse ($orders as $order)
        <tr>
          <td dir="ltr">{{ $order->number }}</td>
          <td>{{ $order->customer_name }}</td>
          <td dir="ltr">{{ $order->phone }}</td>
          <td class="muted">{{ fa_num($order->items()->count()) }} قلم</td>
          <td>{{ toman($order->total) }}</td>
          <td><span class="pill {{ $order->status }}">{{ $order->status_label }}</span></td>
          <td class="muted">{{ $order->created_at->format('Y-m-d H:i') }}</td>
          <td><a class="btn btn-sm" href="{{ route('admin.orders.show', $order) }}">دیدن</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="muted">سفارشی ثبت نشده است.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="pager">{{ $orders->links() }}</div>
@endsection
