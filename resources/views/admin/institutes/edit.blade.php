{{-- @extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl mb-4">تعديل المعهد</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('institutes.update', $institute) }}" method="POST" class="bg-white p-4 shadow rounded">
            @csrf
            @method('PUT')
            <div>
                <label class="block">الاسم</label>
                <input type="text" name="name" value="{{ old('name', $institute->name) }}"
                    class="w-full border px-2 py-1 rounded" required>
            </div>
            <div class="mt-2">
                <label class="block">النوع</label>
                <input type="text" name="type" value="{{ old('type', $institute->type) }}"
                    class="w-full border px-2 py-1 rounded">
            </div>
            <div class="mt-2">
                <label class="block">الكود</label>
                <input type="text" name="code" value="{{ old('code', $institute->code) }}"
                    class="w-full border px-2 py-1 rounded">
            </div>
            <div class="mt-2">
                <label class="block">ملاحظات</label>
                <textarea name="notes" class="w-full border px-2 py-1 rounded">{{ old('notes', $institute->notes) }}</textarea>
            </div>

            <div class="mt-6">
                <h3 class="font-semibold mb-2">التخصصات (التخصصات الحالية والمضافة)</h3>
                <div id="specialties-list" class="space-y-2">
                    @php $i = 0; @endphp
                    @foreach ($institute->specialties ?? [] as $spec)
                        <div class="flex gap-2 items-center">
                            <input type="text" name="specialties[{{ $i }}][name]"
                                value="{{ old('specialties.' . $i . '.name', $spec->name) }}" placeholder="اسم التخصص"
                                class="border px-2 py-1 rounded w-1/2">
                            <input type="text" name="specialties[{{ $i }}][code]"
                                value="{{ old('specialties.' . $i . '.code', $spec->code) }}" placeholder="كود التخصص"
                                class="border px-2 py-1 rounded w-1/3">
                            <button type="button" onclick="removeSpec(this)" class="text-red-600">إزالة</button>
                        </div>
                        @php $i++; @endphp
                    @endforeach
                    @if ($i == 0)
                        <div class="flex gap-2 items-center">
                            <input type="text" name="specialties[0][name]" placeholder="اسم التخصص"
                                class="border px-2 py-1 rounded w-1/2">
                            <input type="text" name="specialties[0][code]" placeholder="كود التخصص"
                                class="border px-2 py-1 rounded w-1/3">
                            <button type="button" onclick="removeSpec(this)" class="text-red-600">إزالة</button>
                        </div>
                        @php $i = 1; @endphp
                    @endif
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
        let specIndex = {{ isset($i) ? $i : 1 }};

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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800">تعديل بيانات المعهد</h1>
                <p class="text-sm text-gray-500 mt-1">أنت تقوم بتعديل: <span class="font-bold text-emerald-600">{{ $institute->name }}</span></p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-r-4 border-red-500 rounded-xl">
                <ul class="text-sm text-red-800 space-y-1 font-bold">
                    @foreach ($errors->all() as $error)
                        <li>* {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('institutes.update', $institute) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-emerald-600 rounded-full"></span>
                            المعلومات العامة
                        </h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 mr-1">اسم المعهد</label>
                                <input type="text" name="name" value="{{ old('name', $institute->name) }}" required
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-emerald-500 focus:bg-white p-3 rounded-xl transition-all outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 mr-1">النوع</label>
                                <input type="text" name="type" value="{{ old('type', $institute->type) }}"
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-emerald-500 focus:bg-white p-3 rounded-xl transition-all outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 mr-1">الكود الرقمي</label>
                                <input type="text" name="code" value="{{ old('code', $institute->code) }}"
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-emerald-500 focus:bg-white p-3 rounded-xl transition-all outline-none font-mono">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 mr-1">ملاحظات</label>
                                <textarea name="notes" rows="3"
                                    class="w-full bg-gray-50 border-2 border-transparent focus:border-emerald-500 focus:bg-white p-3 rounded-xl transition-all outline-none resize-none">{{ old('notes', $institute->notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 min-h-full flex flex-col">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <span class="w-1.5 h-4 bg-emerald-600 rounded-full"></span>
                                إدارة التخصصات
                            </h3>
                            <button type="button" onclick="addSpec()" 
                                class="text-xs font-bold bg-emerald-50 text-emerald-600 px-4 py-2 rounded-xl hover:bg-emerald-600 hover:text-white transition-all shadow-sm">
                                + إضافة تخصص جديد
                            </button>
                        </div>

                        <div id="specialties-list" class="space-y-3 flex-grow">
                            @php $i = 0; @endphp
                            @forelse ($institute->specialties ?? [] as $spec)
                                <div class="flex gap-3 items-center p-4 bg-gray-50 rounded-2xl group border border-transparent hover:border-emerald-100 hover:bg-white transition-all animate-fade-in">
                                    <div class="flex-1">
                                        <input type="text" name="specialties[{{ $i }}][name]" 
                                            value="{{ old('specialties.' . $i . '.name', $spec->name) }}" placeholder="اسم التخصص"
                                            class="w-full bg-transparent border-none focus:ring-0 p-1 font-bold text-gray-700">
                                    </div>
                                    <div class="w-1/3 border-r border-gray-200 pr-3">
                                        <input type="text" name="specialties[{{ $i }}][code]" 
                                            value="{{ old('specialties.' . $i . '.code', $spec->code) }}" placeholder="كود التخصص"
                                            class="w-full bg-transparent border-none focus:ring-0 p-1 font-mono text-sm text-emerald-600">
                                    </div>
                                    <button type="button" onclick="removeSpec(this)" class="p-2 text-gray-300 hover:text-red-500 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                                @php $i++; @endphp
                            @empty
                                <div class="flex gap-3 items-center p-4 bg-gray-50 rounded-2xl">
                                    <div class="flex-1 text-gray-400 text-sm font-medium">لا توجد تخصصات حالية، اضغط لإضافة أول تخصص.</div>
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-10 pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
                            <a href="{{ route('institutes.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600">إلغاء التعديلات</a>
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black px-12 py-4 rounded-2xl shadow-xl shadow-emerald-100 transition-all active:scale-95 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>تحديث بيانات المعهد</span>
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
    // تمرير الفهرس الحالي من PHP إلى JS لضمان عدم تكرار المفاتيح
    let specIndex = {{ $i ?: 0 }};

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