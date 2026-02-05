@php $title = 'لوحة التحكم'; @endphp
@include('layouts.app', ['title' => $title])

<div class="min-h-screen bg-gray-50 p-4 md:p-8 font-sans" dir="rtl">
    <div class="max-w-7xl mx-auto">
        <header class="flex items-center justify-between mb-8 bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-blue-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </div>
                <h2 class="text-2xl font-extrabold text-gray-800">لوحة إدارة النظام</h2>
            </div>

            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <div class="text-left">
                        <p class="text-xs text-gray-400">مرحباً بك</p>
                        <p class="text-sm font-bold text-gray-700">{{ auth()->user()?->name ?? 'المدير العام' }}</p>
                    </div>
                    <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold shadow-md">
                        {{ mb_substr(auth()->user()?->name ?? 'A', 0, 1) }}
                    </div>
                </div>
                
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all duration-300 rounded-xl font-medium text-sm border border-red-100">
                        <span>خروج</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <nav class="col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-3 sticky top-8">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4 px-4 pt-2">القائمة الرئيسية</p>
                    <ul class="space-y-1">
                        @php
                            $navItems = [
                                ['url' => '/admin/exams', 'label' => 'الاختبارات', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                                ['url' => '/admin/students', 'label' => 'الطلاب', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                                ['url' => '/admin/institutes', 'label' => 'المعاهد', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5'],
                                ['url' => '/admin/specialties', 'label' => 'التخصصات', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                                ['url' => '/admin/financials', 'label' => 'المالية', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                                ['url' => '/admin/statistics', 'label' => 'الإحصاء ونظم المعلومات', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                            ];
                        @endphp

                        @foreach($navItems as $item)
                        <li>
                            <a href="{{ url($item['url']) }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-all duration-200 group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                                </svg>
                                <span class="font-medium text-sm">{{ $item['label'] }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </nav>

            <section class="col-span-1 lg:col-span-3">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-50 flex items-center justify-between bg-gradient-to-r from-white to-gray-50">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">قائمة الاختبارات المتاحة</h3>
                            <p class="text-xs text-gray-500 mt-1">إدارة وتحديث بيانات الاختبارات المسجلة في النظام</p>
                        </div>
                        <button onclick="loadExams()" class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-100 transition-all active:scale-95 font-medium text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>تحديث البيانات</span>
                        </button>
                    </div>
                    
                    <div class="p-6">
                        <div id="exams-list" class="space-y-3 min-h-[300px]">
                            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p>اضغط على زر التحديث لعرض الاختبارات</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>