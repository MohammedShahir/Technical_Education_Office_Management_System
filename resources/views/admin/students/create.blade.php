@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8" dir="rtl">
    <div class="max-w-4xl mx-auto">
        
        <div class="flex items-center gap-4 mb-8">
            <div class="p-3 bg-blue-600 rounded-2xl shadow-lg shadow-blue-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800">إضافة طالب جديد</h1>
                <p class="text-sm text-gray-500 mt-1">يرجى إدخال البيانات الشخصية للطالب بدقة للتسجيل في قاعدة البيانات</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-r-4 border-red-500 rounded-xl flex items-start gap-3 shadow-sm animate-pulse">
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

        <form action="{{ route('students.store') }}" method="POST" class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden transition-all">
            @csrf
            
            <div class="p-8">
                <div class="flex items-center gap-2 mb-6 border-b border-gray-50 pb-4">
                    <span class="w-2 h-6 bg-blue-600 rounded-full"></span>
                    <h2 class="font-bold text-gray-700">المعلومات الشخصية والاتصال</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">الاسم الأول <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="أدخل الاسم الأول"
                               class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white" required>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">اسم العائلة <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="أدخل لقب العائلة"
                               class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white" required>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">الرقم الوطني</label>
                        <input type="text" name="national_id" value="{{ old('national_id') }}" placeholder="رقم الهوية أو جواز السفر"
                               class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white">
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">البريد الإلكتروني</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="example@domain.com"
                               class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white text-left" dir="ltr">
                    </div>

                    <div class="space-y-1 md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-600 mr-1">رقم الجوال</label>
                        <div class="relative">
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="05xxxxxxxx"
                                   class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none bg-gray-50 focus:bg-white">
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
                    إلغاء العملية
                </a>
                <button type="submit" class="px-10 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-100 transition-all active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    <span>حفظ بيانات الطالب</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection