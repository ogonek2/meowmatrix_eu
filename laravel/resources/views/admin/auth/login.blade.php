<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Admin login · MEOWMATRIX EU</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 p-4">
<form method="post" action="{{ route('admin.login') }}" class="w-full max-w-md rounded-xl bg-white p-8 shadow">
    @csrf
    <p class="font-mono text-xs tracking-widest text-sky-600">MEOWMATRIX EU CMS</p>
    <h1 class="mt-2 text-2xl font-semibold">Sign in</h1>
    <div class="mt-6 space-y-4">
        <div>
            <label class="admin-label" for="cms_locale">Content language</label>
            <select id="cms_locale" name="cms_locale" required class="admin-input">
                @foreach($locales as $code => $label)
                    <option value="{{ $code }}" @selected(old('cms_locale', 'en') === $code)>{{ $label }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">Same login for all languages — choose which translation you will edit.</p>
            @error('cms_locale')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="admin-label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="admin-input">
            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="admin-label" for="password">Password</label>
            <input id="password" type="password" name="password" required class="admin-input">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button class="admin-btn w-full" type="submit">Log in</button>
    </div>
</form>
</body>
</html>