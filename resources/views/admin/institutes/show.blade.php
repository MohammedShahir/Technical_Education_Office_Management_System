{{-- @extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl mb-4">عرض المعهد</h1>

        <div class="bg-white p-4 shadow rounded">
            <p><strong>الاسم:</strong> {{ $institute->name }}</p>
            <p><strong>الكود:</strong> {{ $institute->code }}</p>
            <p><strong>ملاحظات:</strong> {{ $institute->notes }}</p>
        </div>

        <div class="mt-4">
            <a href="{{ route('institutes.index') }}" class="text-blue-600">العودة</a>
        </div>
    </div>
@endsection --}}


@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8" dir="rtl">
        <div class="max-w-5xl mx-auto">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-emerald-600 rounded-2xl shadow-lg shadow-emerald-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-gray-800">{{ $institute->name }}</h1>
                        <p class="text-sm text-gray-500 font-medium">عرض البيانات الكاملة والتخصصات التابعة</p>
                    </div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('institutes.edit', $institute) }}"
                        class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl shadow-md transition-all active:scale-95 text-sm flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        تعديل البيانات
                    </a>
                    <a href="{{ route('institutes.index') }}"
                        class="px-5 py-2.5 bg-white border border-gray-200 text-gray-500 hover:text-emerald-600 font-bold rounded-xl transition-all text-sm flex items-center gap-2">
                        <span>العودة للقائمة</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                        <div class="h-2 bg-emerald-600"></div>
                        <div class="p-8">
                            <div class="text-center mb-6">
                                <div
                                    class="inline-flex items-center justify-center w-20 h-20 bg-emerald-50 text-emerald-600 rounded-3xl text-3xl font-black mb-4">
                                    {{ mb_substr($institute->name, 0, 1) }}
                                </div>
                                <h2 class="text-xl font-bold text-gray-800">بيانات المعهد</h2>
                            </div>

                            <div class="space-y-6">
                                <div class="p-4 bg-gray-50 rounded-2xl">
                                    <label
                                        class="block text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-widest">الكود
                                        التعريفي</label>
                                    <p class="text-lg font-mono font-bold text-emerald-700 leading-none">
                                        {{ $institute->code ?: 'لا يوجد كود' }}
                                    </p>
                                </div>

                                <div class="p-4 bg-gray-50 rounded-2xl">
                                    <label
                                        class="block text-[10px] font-bold text-gray-400 uppercase mb-1 tracking-widest">نوع
                                        المعهد</label>
                                    <p class="text-lg font-bold text-gray-700 leading-none">
                                        {{ $institute->type ?: 'غير محدد' }}
                                    </p>
                                </div>

                                <div class="px-4">
                                    <label
                                        class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">ملاحظات</label>
                                    <p class="text-sm text-gray-600 leading-relaxed italic">
                                        {{ $institute->notes ?: 'لا توجد ملاحظات مسجلة لهذا المعهد.' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-8">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-xl font-black text-gray-800 flex items-center gap-3">
                                <span class="w-2 h-6 bg-emerald-600 rounded-full"></span>
                                التخصصات الأكاديمية التابعة
                            </h3>
                            <span class="px-4 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">
                                {{ count($institute->specialties ?? []) }} تخصص
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @forelse($institute->specialties ?? [] as $specialty)
                                <div
                                    class="p-5 border border-gray-100 bg-gray-50/50 rounded-2xl hover:border-emerald-200 hover:bg-white transition-all group shadow-sm">
                                    <div class="flex items-start justify-between mb-3">
                                        <div
                                            class="p-2 bg-white rounded-lg text-emerald-600 shadow-sm group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-[10px] font-mono font-bold text-gray-400 group-hover:text-emerald-500">{{ $specialty->code }}</span>
                                    </div>
                                    <h4 class="font-bold text-gray-700 group-hover:text-emerald-900 transition-colors">
                                        {{ $specialty->name }}</h4>
                                </div>
                            @empty
                                <div class="col-span-full py-12 text-center">
                                    <p class="text-gray-400 font-medium">لم يتم ربط أي تخصصات بهذا المعهد حتى الآن.</p>
                                    <a href="{{ route('institutes.edit', $institute) }}"
                                        class="text-emerald-600 text-sm font-bold hover:underline mt-2 inline-block">أضف
                                        تخصصات الآن</a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-white p-6 rounded-3xl border border-gray-100 flex items-center gap-4 shadow-sm">
                            <div class="p-3 bg-blue-50 text-blue-600 rounded-2xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase">تاريخ التأسيس</p>
                                <p class="text-sm font-bold text-gray-700">
                                    {{ $institute->created_at ? $institute->created_at->format('Y/m/d') : '---' }}</p>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-3xl border border-gray-100 flex items-center gap-4 shadow-sm">
                            <div class="p-3 bg-purple-50 text-purple-600 rounded-2xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04kM12 21.48c-.752 0-1.474-.118-2.148-.342a12.042 12.042 0 01-6.131-4.603" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase">الحالة التشغيلية</p>
                                <p class="text-sm font-bold text-gray-700">نشط في النظام</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
