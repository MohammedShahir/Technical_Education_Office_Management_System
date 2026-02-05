{{-- @extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">التخصصات</h1>
            <a href="{{ route('specialties.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">إضافة تخصص</a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow rounded">
            <table class="min-w-full table-auto">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="px-4 py-2">#</th>
                        <th class="px-4 py-2">الاسم</th>
                        <th class="px-4 py-2">المعهد</th>
                        <th class="px-4 py-2">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($specialties as $specialty)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $specialty->id }}</td>
                            <td class="px-4 py-2">{{ $specialty->name }}</td>
                            <td class="px-4 py-2">{{ optional($specialty->institute)->name }}</td>
                            <td class="px-4 py-2">
                                <a href="{{ route('specialties.show', $specialty) }}" class="text-blue-600">عرض</a>
                                <a href="{{ route('specialties.edit', $specialty) }}" class="text-yellow-600 ml-2">تعديل</a>
                                <form action="{{ route('specialties.destroy', $specialty) }}" method="POST"
                                    class="inline-block ml-2" onsubmit="return confirm('تأكيد الحذف؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $specialties->links() }}
        </div>
    </div>
@endsection --}}


@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.628.285a2 2 0 01-1.506 0l-.628-.285a6 6 0 00-3.86-.517l-2.387.477a2 2 0 00-1.022.547l-.338.338a2 2 0 00-.586 1.414V19a2 2 0 002 2h14a2 2 0 002-2v-1.243a2 2 0 00-.586-1.414l-.338-.338z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">إدارة التخصصات</h1>
                    <p class="text-sm text-gray-500 mt-1">عرض وتصنيف التخصصات الأكاديمية حسب المعاهد</p>
                </div>
            </div>
            <div>
                <a href="{{ route('specialties.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg shadow-indigo-100 transition-all active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>إضافة تخصص جديد</span>
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border-r-4 border-green-500 rounded-xl flex items-center gap-3 shadow-sm animate-fade-in-down">
                <div class="p-1 bg-green-500 rounded-full text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <span class="text-green-800 font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="p-4 text-xs font-bold text-gray-400 uppercase tracking-wider w-20 text-center">ID</th>
                            <th class="p-4 text-xs font-bold text-gray-500 uppercase tracking-wider">مسمى التخصص</th>
                            <th class="p-4 text-xs font-bold text-gray-500 uppercase tracking-wider">المعهد التابع له</th>
                            <th class="p-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($specialties as $specialty)
                            <tr class="hover:bg-indigo-50/30 transition-colors group">
                                <td class="p-4 text-center">
                                    <span class="text-xs font-mono text-gray-400">#{{ $specialty->id }}</span>
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-2 h-2 rounded-full bg-indigo-400 group-hover:scale-125 transition-transform"></div>
                                        <span class="font-bold text-gray-700 group-hover:text-indigo-600 transition-colors">
                                            {{ $specialty->name }}
                                        </span>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-gray-100 text-gray-600 text-sm font-medium rounded-lg border border-gray-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        {{ optional($specialty->institute)->name ?: 'غير مرتبط بمعهد' }}
                                    </div>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('specialties.show', $specialty) }}" class="p-2 text-indigo-600 hover:bg-indigo-100 rounded-xl transition-all" title="عرض التفاصيل">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('specialties.edit', $specialty) }}" class="p-2 text-amber-600 hover:bg-amber-100 rounded-xl transition-all" title="تعديل">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('specialties.destroy', $specialty) }}" method="POST" class="inline" onsubmit="return confirm('تنبيه: سيؤدي حذف التخصص إلى تأثر السجلات المرتبطة به. هل أنت متأكد؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="p-2 text-red-600 hover:bg-red-100 rounded-xl transition-all" title="حذف">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($specialties->isEmpty())
                <div class="p-16 text-center">
                    <div class="inline-flex p-5 bg-indigo-50 rounded-full mb-4 text-indigo-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-gray-800 font-bold text-lg">قائمة التخصصات فارغة</h3>
                    <p class="text-gray-500 mt-1">ابدأ بإضافة أول تخصص أكاديمي للنظام الآن.</p>
                </div>
            @endif

            @if($specialties->hasPages())
                <div class="p-6 bg-gray-50/50 border-t border-gray-100">
                    {{ $specialties->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection