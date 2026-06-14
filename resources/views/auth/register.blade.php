@extends('layouts.guest')

@section('content')
    <div class="space-y-8">
        <div>
            <h1 class="text-3xl font-semibold text-white">Create your account</h1>
            <p class="mt-3 text-sm text-slate-400">Register with your name, email, and a strong password.</p>
        </div>

        @if($errors->any())
            <div class="rounded-3xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                <p class="font-semibold text-rose-100">Please fix the following errors:</p>
                <ul class="mt-3 list-disc space-y-1 pl-5 text-rose-100">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.attempt') }}" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <label for="name" class="block text-sm font-medium text-slate-200">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                    class="w-full rounded-3xl border border-slate-700 bg-slate-950/90 px-4 py-3 text-sm text-slate-100 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/20" />
            </div>

            <div class="space-y-2">
                <label for="email" class="block text-sm font-medium text-slate-200">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                    class="w-full rounded-3xl border border-slate-700 bg-slate-950/90 px-4 py-3 text-sm text-slate-100 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/20" />
            </div>

            <div class="space-y-2">
                <label for="password" class="block text-sm font-medium text-slate-200">Password</label>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-3xl border border-slate-700 bg-slate-950/90 px-4 py-3 text-sm text-slate-100 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/20" />
            </div>

            <div class="space-y-2">
                <label for="password_confirmation" class="block text-sm font-medium text-slate-200">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                    class="w-full rounded-3xl border border-slate-700 bg-slate-950/90 px-4 py-3 text-sm text-slate-100 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/20" />
            </div>

            <button type="submit"
                class="w-full rounded-3xl bg-sky-500 px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-400 focus:outline-none focus:ring-4 focus:ring-sky-500/30">
                Register
            </button>
        </form>

        <p class="text-center text-sm text-slate-400">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-sky-300 transition hover:text-sky-200">Sign in</a>
        </p>
    </div>
@endsection
