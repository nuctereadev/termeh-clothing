@extends('layouts.admin')

@section('title', 'ورود')

@section('content')
  <form class="login" method="POST" action="{{ route('admin.login.attempt') }}">
    @csrf
    <h1>ورود به پنل ترمه</h1>
    <div class="field">
      <label for="email">ایمیل</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr">
    </div>
    <div class="field">
      <label for="password">رمز عبور</label>
      <input id="password" type="password" name="password" required dir="ltr">
    </div>
    <label class="check"><input type="checkbox" name="remember" value="1"> مرا به خاطر بسپار</label>
    <div class="actions">
      <button class="btn btn-primary" type="submit">ورود</button>
      <a class="btn" href="{{ route('home') }}">بازگشت به فروشگاه</a>
    </div>
  </form>
@endsection
