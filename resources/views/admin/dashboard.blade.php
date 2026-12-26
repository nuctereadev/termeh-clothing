@extends('layouts.admin')

@section('title', 'داشبورد')

@section('content')
  <h1>داشبورد ترمه</h1>

  <div class="grid cols-4">
    <div class="card stat"><span class="muted">سفارش‌ها</span><b>{{ fa_num($ordersCount) }}</b></div>
    <div class="card stat"><span class="muted">در انتظار بررسی</span><b>{{ fa_num($pendingCount) }}</b></div>
    <div class="card stat"><span class="muted">محصولات</span><b>{{ fa_num($productsCount) }}</b></div>
    <div class="card stat"><span class="muted">مبلغ فروش (تومان)</span><b>{{ toman($sales) }}</b></div>
  </div>

  <div class="grid cols-2" style="margin-top:16px">
    <div class="card">
      <h2>آخرین سفارش‌ها</h2>
      <table>
        <thead><tr><th>شماره</th><th>مشتری</th><th>مبلغ</th><th>وضعیت</th></tr></thead>
        <tbody>
          @forelse ($orders as $order)
            <tr>
              <td dir="ltr"><a href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a></td>
              <td>{{ $order->customer_name }}</td>
              <td>{{ toman($order->total) }}</td>
              <td><span class="pill {{ $order->status }}">{{ $order->status_label }}</span></td>
            </tr>
          @empty
            <tr><td colspan="4" class="muted">سفارشی ثبت نشده است.</td></tr>
          @endforelse
        </tbody>
      </table>
      <div class="actions">
        <a class="btn btn-primary" href="{{ route('admin.orders.index') }}">همه سفارش‌ها</a>
      </div>
    </div>

    <div class="card">
      <h2>محتوای فروشگاه</h2>
      <p class="muted">محصول، دسته‌بندی، استوری و بنرها را از این‌جا مدیریت کن؛ تغییرها فوراً در سایت دیده می‌شوند.</p>
      <div class="actions">
        @foreach (config('admin.resources') as $key => $res)
          <a class="btn btn-sm" href="{{ route('admin.resources.index', $key) }}">{{ $res['label'] }}</a>
        @endforeach
      </div>
      <hr style="border:0;border-top:1px solid var(--line);margin:16px 0">
      <div class="muted">اعضای خبرنامه: <b>{{ fa_num($newsletterCount) }}</b></div>
      <div class="actions">
        <a class="btn btn-sm" href="{{ route('admin.settings.edit') }}">تنظیمات سایت</a>
        <a class="btn btn-sm" href="{{ route('home') }}" target="_blank">دیدن فروشگاه</a>
      </div>
    </div>
  </div>
@endsection
