<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'دست یاری' }}</title>
    <style>
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Regular.woff2') format('woff2'); font-weight: 400; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Medium.woff2') format('woff2'); font-weight: 500; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Bold.woff2') format('woff2'); font-weight: 700; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-ExtraBold.woff2') format('woff2'); font-weight: 800; font-display: swap; }
        body { margin: 0; font-family: Vazirmatn, sans-serif; }
    </style>
    <link rel="stylesheet" href="/css/admin-design.css">
    <link rel="stylesheet" href="/css/responsive.css">
    @livewireStyles
</head>
<body>
{{ $slot }}
@livewireScripts
</body>
</html>
