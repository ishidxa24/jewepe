@extends('layouts.app')
@section('content')
<div class="max-w-lg mx-auto mt-16 bg-white rounded-2xl shadow p-8">
  <h1 class="text-xl font-semibold mb-4">Admin Login</h1>

  @if ($errors->any())
    <p class="text-red-600 text-sm mb-3">{{ $errors->first() }}</p>
  @endif

  <form method="POST" action="/admin/login" class="space-y-4">
    @csrf
    <input name="email" type="email" value="{{ old('email') }}" placeholder="Email"
           class="w-full rounded-xl bg-slate-200/70 px-4 py-3" required>
    <input name="password" type="password" placeholder="Password"
           class="w-full rounded-xl bg-slate-200/70 px-4 py-3" required>
    <button class="w-full rounded-xl bg-slate-900 text-white py-3">Masuk</button>
  </form>
</div>
@endsection
