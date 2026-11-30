@extends('admin.layout')
@section('title', 'Change Password')

@section('content')
    <form method="POST" action="{{ route('admin.password.update') }}" class="max-w-lg space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        @csrf @method('PUT')
        <p class="text-sm text-slate-500">Use at least 8 characters with letters and numbers. A longer password is safer.</p>
        <x-admin.input label="Current password" name="current_password" type="password" autocomplete="current-password" required />
        <x-admin.input label="New password" name="password" type="password" autocomplete="new-password" required />
        <x-admin.input label="Confirm new password" name="password_confirmation" type="password" autocomplete="new-password" required />
        <button class="rounded-full bg-navy px-6 py-2.5 text-sm font-semibold text-white hover:bg-royal">Change password</button>
    </form>
@endsection
