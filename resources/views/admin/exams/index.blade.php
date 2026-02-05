@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">قائمة الاختبارات</h1>
                <p class="text-sm text-gray-500 mt-1">إدارة ومتابعة كافة الاختبارات الخاصة بالمعاهد المسجلة</p>
            </div>
            <div>
                <a href="{{ route('exams.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-2xl shadow-lg shadow-green-100 transition-all active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>إنشاء اختبار جديد</span>
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border-r-4 border-green-500 rounded-xl flex items-center gap-3 shadow-sm animate-fade-in-down">
                <div class="p-1 bg-green-500 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <span class="text-green-800 font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase tracking-wider">العنوان</th>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase tracking-wider">المعهد</th>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase tracking-wider">التخصص</th>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">المستوى</th>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">السنة</th>
                            <th class="p-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($exams as $exam)
                            <tr class="hover:bg-blue-50/50 transition-colors group">
                                <td class="p-4">
                                    <span class="font-bold text-gray-700 group-hover:text-blue-600 transition-colors">{{ $exam->title }}</span>
                                </td>
                                <td class="p-4 text-gray-600 text-sm">
                                    <div class="flex items-center gap-2">
                                        <div class="h-2 w-2 rounded-full bg-blue-400"></div>
                                        {{ $exam->institute?->name }}
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-medium">
                                        {{ $exam->specialty?->name }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="text-sm text-gray-600">{{ $exam->level?->name }}</span>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="text-sm font-mono bg-blue-50 text-blue-700 px-2 py-1 rounded">
                                        {{ $exam->academic_year }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('exams.show', $exam) }}" class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-all" title="عرض">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('exams.edit', $exam) }}" class="p-2 text-amber-600 hover:bg-amber-100 rounded-lg transition-all" title="تعديل">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('exams.destroy', $exam) }}" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا الاختبار؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-all" title="حذف">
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

            @if($exams->hasPages())
                <div class="p-6 border-t border-gray-50 bg-gray-50/50">
                    {{ $exams->links() }}
                </div>
            @endif
        </div>
    </div>
</div>