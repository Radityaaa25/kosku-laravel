<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Ditolak — KosKu</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-background p-4">
    <div class="card w-full max-w-md p-8 text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-destructive/15 text-destructive">
            <i data-lucide="shield-alert" class="h-7 w-7"></i>
        </div>
        <h1 class="text-xl font-semibold">Akses Ditolak</h1>
        <p class="mt-2 text-sm text-muted-foreground">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}
        </p>
        <div class="mt-6 flex justify-center">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary">
                {{ auth()->check() ? 'Kembali ke Dashboard' : 'Ke Halaman Masuk' }}
            </a>
        </div>
    </div>
</body>
</html>