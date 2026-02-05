{{-- @extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl mb-4">إضافة معهد</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('institutes.store') }}" method="POST" class="bg-white p-4 shadow rounded">
            @csrf
            <div>
                <label class="block">الاسم</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border px-2 py-1 rounded"
                    required>
            </div>
            <div class="mt-2">
                <label class="block">النوع</label>
                <input type="text" name="type" value="{{ old('type') }}" class="w-full border px-2 py-1 rounded">
            </div>
            <div class="mt-2">
                <label class="block">الكود</label>
                <input type="text" name="code" value="{{ old('code') }}" class="w-full border px-2 py-1 rounded">
            </div>
            <div class="mt-2">
                <label class="block">ملاحظات</label>
                <textarea name="notes" class="w-full border px-2 py-1 rounded">{{ old('notes') }}</textarea>
            </div>

            <div class="mt-6">
                <h3 class="font-semibold mb-2">التخصصات (أضف هنا التخصصات المرتبطة بالمعهد)</h3>
                <div id="specialties-list" class="space-y-2">
                    <div class="flex gap-2 items-center">
                        <input type="text" name="specialties[0][name]" placeholder="اسم التخصص"
                            class="border px-2 py-1 rounded w-1/2">
                        <input type="text" name="specialties[0][code]" placeholder="كود التخصص"
                            class="border px-2 py-1 rounded w-1/3">
                        <button type="button" onclick="removeSpec(this)" class="text-red-600">إزالة</button>
                    </div>
                </div>
                <div class="mt-2">
                    <button type="button" onclick="addSpec()" class="px-3 py-1 bg-gray-200 rounded">أضف تخصص</button>
                </div>
            </div>

            <div class="mt-4">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">حفظ</button>
                <a href="{{ route('institutes.index') }}" class="ml-2">إلغاء</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        let specIndex = 1;

        function addSpec() {
            const container = document.getElementById('specialties-list');
            const div = document.createElement('div');
            div.className = 'flex gap-2 items-center';
            div.innerHTML = `
            <input type="text" name="specialties[${specIndex}][name]" placeholder="اسم التخصص" class="border px-2 py-1 rounded w-1/2">
            <input type="text" name="specialties[${specIndex}][code]" placeholder="كود التخصص" class="border px-2 py-1 rounded w-1/3">
            <button type="button" onclick="removeSpec(this)" class="text-red-600">إزالة</button>
        `;
            container.appendChild(div);
            specIndex++;
        }

        function removeSpec(btn) {
            const row = btn.closest('div');
            if (row) row.remove();
        }
    </script>
@endsection --}}


@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8" dir="rtl">
    <div class="max-w-4xl mx-auto">
        
        <div class="flex items-center gap-4 mb-8">
            <div class="p-3 bg-emerald-600 rounded-2xl shadow-lg shadow-emerald-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800">إضافة معهد جديد</h1>
                <p class="text-sm text-gray-500 mt-1">تأسيس كيان تعليمي جديد وإضافة التخصصات الملحقة به</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-r-4 border-red-500 rounded-xl flex items-start gap-3">
                <ul class="text-sm text-red-800 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="font-medium font-bold italic">* {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('institutes.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-emerald-600 rounded-full"></span>
                            بيانات المعهد
                        </h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 mr-1">اسم المعهد</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-emerald-500 focus:bg-white p-3 rounded-xl transition-all outline-none" placeholder="مثلاً: المعهد التقني الصناعي">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 mr-1">نوع المعهد</label>
                                <input type="text" name="type" value="{{ old('type') }}"
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-emerald-500 focus:bg-white p-3 rounded-xl transition-all outline-none" placeholder="تقني، مهني...">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 mr-1">كود المعهد</label>
                                <input type="text" name="code" value="{{ old('code') }}"
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-emerald-500 focus:bg-white p-3 rounded-xl transition-all outline-none font-mono" placeholder="INST-00">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 mr-1">ملاحظات إضافية</label>
                                <textarea name="notes" rows="3"
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-emerald-500 focus:bg-white p-3 rounded-xl transition-all outline-none resize-none">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 min-h-full">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <span class="w-1.5 h-4 bg-emerald-600 rounded-full"></span>
                                التخصصات الأكاديمية
                            </h3>
                            <button type="button" onclick="addSpec()" 
                                class="text-xs font-bold bg-emerald-50 text-emerald-600 px-4 py-2 rounded-xl hover:bg-emerald-600 hover:text-white transition-all">
                                + إضافة حقل تخصص
                            </button>
                        </div>

                        <div id="specialties-list" class="space-y-3">
                            <div class="flex gap-3 items-center p-4 bg-gray-50 rounded-2xl group border border-transparent hover:border-emerald-100 hover:bg-white transition-all">
                                <div class="flex-1">
                                    <input type="text" name="specialties[0][name]" placeholder="اسم التخصص"
                                        class="w-full bg-transparent border-none focus:ring-0 p-1 font-bold text-gray-700">
                                </div>
                                <div class="w-1/3 border-r border-gray-200 pr-3">
                                    <input type="text" name="specialties[0][code]" placeholder="كود التخصص"
                                        class="w-full bg-transparent border-none focus:ring-0 p-1 font-mono text-sm text-emerald-600">
                                </div>
                                <button type="button" onclick="removeSpec(this)" class="p-2 text-gray-300 hover:text-red-500 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="mt-10 pt-6 border-t border-gray-50 flex items-center justify-end gap-4">
                            <a href="{{ route('institutes.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600">إلغاء</a>
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black px-10 py-3.5 rounded-2xl shadow-xl shadow-emerald-100 transition-all active:scale-95">
                                حفظ المعهد والبيانات
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        let specIndex = 1;

        function addSpec() {
            const container = document.getElementById('specialties-list');
            const div = document.createElement('div');
            div.className = 'flex gap-3 items-center p-4 bg-gray-50 rounded-2xl group border border-transparent hover:border-emerald-100 hover:bg-white transition-all animate-fade-in';
            div.innerHTML = `
                <div class="flex-1">
                    <input type="text" name="specialties[${specIndex}][name]" placeholder="اسم التخصص" class="w-full bg-transparent border-none focus:ring-0 p-1 font-bold text-gray-700">
                </div>
                <div class="w-1/3 border-r border-gray-200 pr-3">
                    <input type="text" name="specialties[${specIndex}][code]" placeholder="كود التخصص" class="w-full bg-transparent border-none focus:ring-0 p-1 font-mono text-sm text-emerald-600">
                </div>
                <button type="button" onclick="removeSpec(this)" class="p-2 text-gray-300 hover:text-red-500 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            `;
            container.appendChild(div);
            specIndex++;
        }

        function removeSpec(btn) {
            const row = btn.closest('div');
            if (row) {
                row.classList.add('opacity-0', 'scale-95');
                setTimeout(() => row.remove(), 200);
            }
        }
    </script>
@endsection