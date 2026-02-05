{{-- @extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">المعاهد</h1>
            <a href="{{ route('institutes.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">إضافة معهد</a>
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
                        <th class="px-4 py-2">كود</th>
                        <th class="px-4 py-2">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($institutes as $institute)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $institute->id }}</td>
                            <td class="px-4 py-2">{{ $institute->name }}</td>
                            <td class="px-4 py-2">{{ $institute->code }}</td>
                            <td class="px-4 py-2">
                                <a href="{{ route('institutes.show', $institute) }}" class="text-blue-600">عرض</a>
                                <a href="{{ route('institutes.edit', $institute) }}" class="text-yellow-600 ml-2">تعديل</a>
                                <form action="{{ route('institutes.destroy', $institute) }}" method="POST"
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
            {{ $institutes->links() }}
        </div>
    </div>
@endsection --}}


@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-emerald-600 rounded-2xl shadow-lg shadow-emerald-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-black text-gray-800 tracking-tight">قائمة المعاهد</h1>
                    <p class="text-sm text-gray-500 mt-1 font-medium">إدارة الكيانات التعليمية والتحكم في بياناتها الأساسية</p>
                </div>
            </div>
            
            <a href="{{ route('institutes.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl shadow-xl shadow-emerald-100 transition-all hover:-translate-y-0.5 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                <span>إضافة معهد جديد</span>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-8 p-4 bg-emerald-50 border-r-4 border-emerald-500 rounded-2xl flex items-center gap-3 animate-fade-in-down">
                <div class="flex-shrink-0 w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <p class="text-emerald-800 font-bold text-sm">{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase text-center w-20">ID</th>
                            <th class="px-6 py-5 text-xs font-bold text-gray-500 uppercase">المعهد التعليمي</th>
                            <th class="px-6 py-5 text-xs font-bold text-gray-500 uppercase text-center">كود المعهد</th>
                            <th class="px-6 py-5 text-xs font-bold text-gray-500 uppercase text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($institutes as $institute)
                            <tr class="group hover:bg-emerald-50/30 transition-all duration-300">
                                <td class="px-6 py-5 text-center">
                                    <span class="text-xs font-mono font-bold text-gray-300 group-hover:text-emerald-300 transition-colors">#{{ $institute->id }}</span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-black text-lg shadow-sm">
                                            {{ mb_substr($institute->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-800 group-hover:text-emerald-700 transition-colors">{{ $institute->name }}</div>
                                            <div class="text-[10px] text-gray-400 font-medium uppercase mt-0.5">{{ $institute->type ?: 'عام' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg font-mono text-sm border border-gray-200">
                                        {{ $institute->code ?: '---' }}
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('institutes.show', $institute) }}" class="p-2.5 text-blue-500 hover:bg-blue-50 rounded-xl transition-all" title="تفاصيل">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('institutes.edit', $institute) }}" class="p-2.5 text-amber-500 hover:bg-amber-50 rounded-xl transition-all" title="تعديل">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('institutes.destroy', $institute) }}" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد من حذف المعهد؟ سيؤدي ذلك لحذف التخصصات المرتبطة به أيضاً.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="p-2.5 text-red-500 hover:bg-red-50 rounded-xl transition-all" title="حذف">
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

            <div class="p-6 bg-gray-50/50 border-t border-gray-100">
                {{ $institutes->links() }}
            </div>
        </div>
    </div>
</div>
@endsection