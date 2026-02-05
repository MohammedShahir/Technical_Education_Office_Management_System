<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة تحكم</title>
    @vite(['resources/css/app.css', 'resources/js/dashboard.js'])
</head>

<body class="bg-gray-100 text-gray-900">
    <div class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">لوحة إدارة الاختبارات</h1>

        <div id="login-box" class="max-w-sm bg-white p-4 rounded shadow">
            <h2 class="font-semibold mb-2">تسجيل الدخول</h2>
            <div class="mb-2">
                <label class="block text-sm">البريد الإلكتروني</label>
                <input id="login-email" type="email" class="w-full border p-2 rounded" value="admin@example.com">
            </div>
            <div class="mb-2">
                <label class="block text-sm">كلمة المرور</label>
                <input id="login-password" type="password" class="w-full border p-2 rounded" value="password">
            </div>
            <div>
                <button onclick="login()" class="px-4 py-2 bg-green-600 text-white rounded">دخول</button>
            </div>
        </div>

        <div id="dashboard-box" class="hidden">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-sm text-gray-600">مسجل باسم:</span>
                    <span id="login-status" class="font-medium">-</span>
                </div>
                <div>
                    <button onclick="logout()" class="px-3 py-1 bg-red-500 text-white rounded">خروج</button>
                </div>
            </div>

            <button onclick="loadExams()" class="px-4 py-2 bg-blue-600 text-white rounded">تحميل الاختبارات</button>
            <ul id="exams-list" class="mt-4 space-y-2"></ul>
        </div>
    </div>
</body>

</html>
