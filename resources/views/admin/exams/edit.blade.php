@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8" dir="rtl">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center gap-3 mb-8">
                <div class="p-3 bg-green-600 rounded-xl shadow-lg shadow-green-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">تعديل الاختبار</h1>
                    <p class="text-sm text-gray-500">قم بتحديث بيانات الاختبار ثم احفظ التعديلات</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-r-4 border-red-500 rounded-lg flex items-start gap-3 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600 mt-0.5" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd" />
                    </svg>
                    <ul class="text-sm text-red-800 space-y-1">
                        @foreach ($errors->all() as $err)
                            <li class="font-medium">{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('exams.update', $exam) }}" method="POST"
                class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @csrf
                @method('PUT')

                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-gray-700">العنوان</label>
                            <input name="title" type="text" placeholder="مثلاً: اختبار نهاية الفصل"
                                class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none bg-gray-50 focus:bg-white"
                                value="{{ old('title', $exam->title) }}">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-gray-700">التاريخ</label>
                            <input name="date" type="date"
                                class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none bg-gray-50 focus:bg-white text-right"
                                value="{{ old('date', $exam->date?->format('Y-m-d')) }}">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-gray-700">السنة الأكاديمية</label>
                            <input name="academic_year" placeholder="2023 - 2024"
                                class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none bg-gray-50 focus:bg-white"
                                value="{{ old('academic_year', $exam->academic_year) }}">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-gray-700">نوع الشهادة</label>
                            <input name="certificate_type" placeholder="مثلاً: دبلوم تقني"
                                class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none bg-gray-50 focus:bg-white"
                                value="{{ old('certificate_type', $exam->certificate_type) }}">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-gray-700">المعهد</label>
                            <select name="institute_id"
                                class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none bg-gray-50 focus:bg-white appearance-none">
                                <option value="">-- اختَر المعهد --</option>
                                @foreach ($institutes as $ins)
                                    <option value="{{ $ins->id }}"
                                        {{ old('institute_id', $exam->institute_id) == $ins->id ? 'selected' : '' }}>
                                        {{ $ins->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-gray-700">التخصص</label>
                            <select name="specialty_id"
                                class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none bg-gray-50 focus:bg-white appearance-none">
                                <option value="">-- اختَر التخصص --</option>
                                @foreach ($specialties as $s)
                                    <option value="{{ $s->id }}"
                                        {{ old('specialty_id', $exam->specialty_id) == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1 md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700">المستوى</label>
                            <select name="level_id"
                                class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none bg-gray-50 focus:bg-white appearance-none">
                                <option value="">-- اختَر المستوى التعليمي --</option>
                                @foreach ($levels as $l)
                                    <option value="{{ $l->id }}"
                                        {{ old('level_id', $exam->level_id) == $l->id ? 'selected' : '' }}>
                                        {{ $l->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-1 md:col-span-2 space-y-1">
                            <label class="block text-sm font-semibold text-gray-700">ملاحظات إضافية</label>
                            <textarea name="notes" rows="3" placeholder="اكتب أي ملاحظات هنا..."
                                class="w-full border-gray-200 border p-3 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none bg-gray-50 focus:bg-white">{{ old('notes', $exam->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 flex items-center justify-end gap-3 border-t border-gray-100">
                    <a href="{{ route('exams.index') }}"
                        class="px-6 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-200 rounded-xl transition-all duration-200">
                        إلغاء
                    </a>
                    <button type="submit"
                        class="px-8 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl shadow-lg shadow-green-100 transition-all active:scale-95">
                        حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
