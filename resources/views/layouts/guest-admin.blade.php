<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'ورود' }} — دست یاری</title>
    <style>
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Regular.woff2') format('woff2'); font-weight: 400; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Bold.woff2') format('woff2'); font-weight: 700; font-display: swap; }
        body { margin: 0; font-family: Vazirmatn, sans-serif; background: linear-gradient(135deg, #ecfdf5, #f8fafc 45%, #eff6ff); min-height: 100vh; }
    </style>
    @livewireStyles
</head>
<body>
{{ $slot }}
@livewireScripts
</body>
</html>
