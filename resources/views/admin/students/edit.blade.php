@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8" dir="rtl">
    <div class="max-w-4xl mx-auto">
        
        <div class="flex items-center gap-4 mb-8">
            <div class="p-3 bg-amber-500 rounded-2xl shadow-lg shadow-amber-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800">تعديل بيانات الطالب</h1>
                <p class="text-sm text-gray-500 mt-1">أنت تقوم الآن بتحديث بيانات الطالب: <span class="font-bold text-amber-600">{{ $student->first_name }} {{ $student->last_name }}</span></p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-r-4 border-red-500 rounded-xl flex items-start gap-3 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <ul class="text-sm text-red-800 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="font-medium">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.update', $student) }}" method="POST" class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden transition-all">
            @csrf
            @method('PUT')
            
            <div class="p-8">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-50 pb-4">
                    <span class="w-2 h-6 bg-amber-500 rounded-full"></span>
                    <h2 class="font-bold text-gray-700">تحديث المعلومات الأساسية</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">الاسم الأول <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}"
                               class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all outline-none bg-gray-50 focus:bg-white" required>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">اسم العائلة <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}"
                               class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all outline-none bg-gray-50 focus:bg-white" required>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">الرقم الوطني</label>
                        <input type="text" name="national_id" value="{{ old('national_id', $student->national_id) }}"
                               class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all outline-none bg-gray-50 focus:bg-white">
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">البريد الإلكتروني</label>
                        <input type="email" name="email" value="{{ old('email', $student->email) }}"
                               class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all outline-none bg-gray-50 focus:bg-white text-left" dir="ltr">
                    </div>

                    <div class="space-y-1 md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">رقم الجوال</label>
                        <div class="relative">
                            <input type="text" name="phone" value="{{ old('phone', $student->phone) }}"
                                   class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all outline-none bg-gray-50 focus:bg-white">
                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 p-6 flex items-center justify-end gap-3 border-t border-gray-100">
                <a href="{{ route('students.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-500 hover:bg-gray-200 rounded-xl transition-all">
                    إلغاء وتراجع
                </a>
                <button type="submit" class="px-10 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl shadow-lg shadow-amber-100 transition-all active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>تحديث البيانات</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection