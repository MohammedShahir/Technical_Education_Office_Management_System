@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8" dir="rtl">
    <div class="max-w-4xl mx-auto">
        
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-600 rounded-2xl shadow-lg shadow-blue-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-800">ملف الطالب</h1>
                    <p class="text-sm text-gray-500 mt-1">عرض كافة المعلومات الشخصية والأكاديمية المسجلة</p>
                </div>
            </div>
            <a href="{{ route('students.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-gray-500 hover:text-blue-600 bg-white border border-gray-100 rounded-xl shadow-sm transition-all">
                <span>العودة للقائمة</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            
            <div class="h-32 bg-gradient-to-r from-blue-600 to-blue-400 relative">
                <div class="absolute -bottom-12 right-10">
                    <div class="h-24 w-24 rounded-3xl bg-white p-1 shadow-xl">
                        <div class="h-full w-full rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 text-3xl font-black">
                            {{ mb_substr($student->first_name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-16 pb-8 px-10">
                <h2 class="text-2xl font-bold text-gray-800">{{ $student->first_name }} {{ $student->last_name }}</h2>
                <span class="inline-block mt-1 px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-full uppercase tracking-wider">طالب مسجل</span>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mt-10">
                    
                    <div class="space-y-6">
                        <div class="flex items-center gap-2 pb-2 border-b border-gray-50">
                            <span class="w-1.5 h-4 bg-blue-600 rounded-full"></span>
                            <h3 class="font-bold text-gray-700">المعلومات الشخصية</h3>
                        </div>

                        <div class="flex items-center gap-4 group">
                            <div class="p-2.5 bg-gray-50 text-gray-400 rounded-xl group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 014 0" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">الرقم الوطني</p>
                                <p class="text-sm font-bold text-gray-700">{{ $student->national_id ?: '---' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 group">
                            <div class="p-2.5 bg-gray-50 text-gray-400 rounded-xl group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">البريد الإلكتروني</p>
                                <p class="text-sm font-bold text-gray-700 font-mono">{{ $student->email ?: '---' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 group">
                            <div class="p-2.5 bg-gray-50 text-gray-400 rounded-xl group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">رقم الجوال</p>
                                <p class="text-sm font-bold text-gray-700 font-mono">{{ $student->phone ?: '---' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-center gap-2 pb-2 border-b border-gray-50">
                            <span class="w-1.5 h-4 bg-blue-600 rounded-full"></span>
                            <h3 class="font-bold text-gray-700">المعلومات الأكاديمية</h3>
                        </div>

                        <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col gap-1">
                            <p class="text-xs text-gray-400 uppercase font-bold tracking-tighter">المعهد الملحق به</p>
                            <p class="text-base font-bold text-blue-700">{{ optional($student->institute)->name ?: 'غير محدد' }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col gap-1">
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-tighter">المستوى</p>
                                <p class="text-base font-bold text-gray-700">{{ optional($student->level)->name ?: '---' }}</p>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col gap-1">
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-tighter">التخصص</p>
                                <p class="text-base font-bold text-gray-700">{{ optional($student->specialty)->name ?: '---' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50/50 p-6 flex items-center justify-end gap-3 border-t border-gray-50">
                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center gap-2 px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-100 transition-all active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>تعديل الملف</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection