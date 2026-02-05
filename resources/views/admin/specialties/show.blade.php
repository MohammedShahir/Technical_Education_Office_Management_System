{{-- @extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl mb-4">عرض التخصص</h1>

        <div class="bg-white p-4 shadow rounded">
            <p><strong>الاسم:</strong> {{ $specialty->name }}</p>
            <p><strong>المعهد:</strong> {{ optional($specialty->institute)->name }}</p>
            <p><strong>الكود:</strong> {{ $specialty->code }}</p>
        </div>

        <div class="mt-4">
            <a href="{{ route('specialties.index') }}" class="text-blue-600">العودة</a>
        </div>
    </div>
@endsection --}}


@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8" dir="rtl">
    <div class="max-w-3xl mx-auto">
        
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-800">تفاصيل التخصص</h1>
                    <p class="text-sm text-gray-500 mt-1">عرض البيانات المسجلة في قاعدة البيانات</p>
                </div>
            </div>
            
            <a href="{{ route('specialties.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-gray-500 hover:text-indigo-600 bg-white border border-gray-100 rounded-xl shadow-sm transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span>العودة للقائمة</span>
            </a>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden relative">
            
            <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-l from-indigo-600 to-indigo-400"></div>

            <div class="p-8 md:p-12">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    
                    <div class="space-y-8">
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-2">مسمى التخصص</label>
                            <p class="text-2xl font-black text-gray-800 leading-tight">
                                {{ $specialty->name }}
                            </p>
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-indigo-50 rounded-2xl border border-indigo-100">
                            <div class="p-2 bg-white rounded-lg shadow-sm text-indigo-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-indigo-400 uppercase">المعهد التابع له</label>
                                <p class="text-indigo-900 font-bold text-lg leading-none">
                                    {{ optional($specialty->institute)->name ?: 'غير محدد' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col justify-center items-center md:items-end border-r md:border-r-0 md:border-right border-gray-50 pt-8 md:pt-0">
                        <div class="text-center md:text-right">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-1">كود التخصص (Code)</label>
                            <span class="inline-block px-6 py-2 bg-gray-900 text-white font-mono text-xl rounded-xl shadow-lg">
                                {{ $specialty->code ?: 'N/A' }}
                            </span>
                        </div>
                        
                        <div class="mt-8 flex gap-2">
                             <span class="flex items-center gap-1 text-[11px] font-medium text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                تاريخ الإضافة: {{ $specialty->created_at ? $specialty->created_at->format('Y/m/d') : '---' }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="bg-gray-50/80 backdrop-blur p-6 flex items-center justify-between border-t border-gray-100 px-8">
                <span class="text-sm text-gray-400">تعديل البيانات متاح للمسؤولين فقط</span>
                <div class="flex gap-3">
                    <a href="{{ route('specialties.edit', $specialty) }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition-all shadow-md shadow-indigo-100 active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>تعديل التخصص</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection