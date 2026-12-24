<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Admin STIKES Bina Meratus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface px-4 py-10 font-sans text-ink">
    <div class="w-full max-w-md rounded-lg border border-brand/20 bg-white p-6 sm:p-8">
        <p class="font-serif text-lg font-semibold text-brand">STIKES Bina Meratus</p>
        <h1 class="mt-4 font-serif text-2xl font-semibold text-ink">Masuk ke panel admin</h1>
        <p class="mt-1 text-sm text-muted">Gunakan akun staf kampus untuk mengelola portal.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <x-form.input name="email" label="Email" type="email" :value="old('email')" required autocomplete="email" />
            <x-form.input name="password" label="Kata sandi" type="password" value="" required autocomplete="current-password" />
            <label class="flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" name="remember" class="rounded border-brand/30 text-brand focus:ring-brand" @checked(old('remember'))>
                Ingat saya
            </label>
            <x-form.button type="submit" class="w-full">Masuk</x-form.button>
        </form>

        <p class="mt-6 text-center text-sm text-muted">
            <a href="{{ url('/') }}" class="font-semibold text-brand underline underline-offset-4">Kembali ke beranda</a>
        </p>
    </div>
</body>
</html>
