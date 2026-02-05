{{-- @extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl mb-4">تعديل التخصص</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('specialties.update', $specialty) }}" method="POST" class="bg-white p-4 shadow rounded">
            @csrf
            @method('PUT')
            <div>
                <label class="block">الاسم</label>
                <input type="text" name="name" value="{{ old('name', $specialty->name) }}"
                    class="w-full border px-2 py-1 rounded" required>
            </div>
            <div class="mt-2">
                <label class="block">المعهد</label>
                <select name="institute_id" class="w-full border px-2 py-1 rounded">
                    <option value="">-- اختر --</option>
                    @foreach ($institutes as $ins)
                        <option value="{{ $ins->id }}" @if (old('institute_id', $specialty->institute_id) == $ins->id) selected @endif>
                            {{ $ins->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">حفظ</button>
                <a href="{{ route('specialties.index') }}" class="ml-2">إلغاء</a>
            </div>
        </form>
    </div>
@endsection --}}


@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8" dir="rtl">
    <div class="max-w-3xl mx-auto">
        
        <div class="flex items-center gap-4 mb-8">
            <div class="p-3 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800">تعديل بيانات التخصص</h1>
                <p class="text-sm text-gray-500 mt-1">تحديث معلومات التخصص: <span class="font-bold text-indigo-600">{{ $specialty->name }}</span></p>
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

        <form action="{{ route('specialties.update', $specialty) }}" method="POST" class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            @csrf
            @method('PUT')
            
            <div class="p-8 md:p-10 space-y-8">
                
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 mr-1 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full"></span>
                        اسم التخصص <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $specialty->name) }}" 
                        class="w-full bg-gray-50 border-gray-200 border-2 p-4 rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all outline-none text-gray-700 font-medium" 
                        required>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 mr-1 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full"></span>
                        المعهد التابع له <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select name="institute_id" 
                            class="w-full bg-gray-50 border-gray-200 border-2 p-4 pr-4 rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition-all outline-none text-gray-700 font-medium appearance-none cursor-pointer"
                            required>
                            <option value="">-- اختر المعهد --</option>
                            @foreach ($institutes as $ins)
                                <option value="{{ $ins->id }}" @if (old('institute_id', $specialty->institute_id) == $ins->id) selected @endif>
                                    {{ $ins->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 p-8 flex flex-col sm:flex-row items-center justify-end gap-4 border-t border-gray-100">
                <a href="{{ route('specialties.index') }}" 
                   class="w-full sm:w-auto text-center px-8 py-3.5 text-sm font-bold text-gray-500 hover:bg-gray-200 rounded-2xl transition-all">
                    إلغاء التعديل
                </a>
                <button type="submit" 
                    class="w-full sm:w-auto px-12 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-xl shadow-indigo-100 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>تحديث التخصص</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection