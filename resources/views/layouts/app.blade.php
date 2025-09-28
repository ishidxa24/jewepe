<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? ($setting->org_name ?? 'JeWePe') }}</title>
  @vite(['resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <div class="max-w-6xl mx-auto p-4">
        @includeWhen(isset($setting), 'partials.navbar', ['setting'=>$setting])
        @yield('content')
        @includeWhen(isset($setting), 'partials.footer', ['setting'=>$setting])
    </div>
</body>
</html>
