{{-- @php
    $title = 'تسجيل الدخول';
@endphp
@include('layouts.app', ['title' => $title])

<div class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-6">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold">نظام مكتب التعليم الفني</h1>
            <p class="text-sm text-gray-500">لوحة إدارة الاختبارات والدراسات الفنية</p>
        </div>

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">البريد الإلكتروني</label>
                <input name="email" id="login-email" type="email" required class="w-full border rounded p-2"
                    value="{{ old('email', 'admin@example.com') }}">
                @error('email')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">كلمة المرور</label>
                <input name="password" id="login-password" type="password" required class="w-full border rounded p-2"
                    value="password">
                @error('password')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-600">نسيت كلمة المرور؟</div>
            </div>
            <div>
                <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded">دخول</button>
            </div>
        </form>
    </div>
</div> --}}


@php
    $title = 'تسجيل الدخول';
@endphp
@include('layouts.app', ['title' => $title])

<div class="min-h-screen flex items-center justify-center p-6 bg-gradient-to-br from-blue-50 to-gray-100" dir="rtl">
    <div class="max-w-md w-full">
        
        <div class="text-center mb-10">
            <div class="inline-flex p-4 bg-white rounded-3xl shadow-xl shadow-blue-100/50 mb-4 border border-blue-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">نظام التعليم الفني</h1>
            <p class="text-gray-500 mt-2 font-medium text-sm px-6 leading-relaxed">بوابة الإدارة المركزية للاختبارات والدراسات الفنية</p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-2xl shadow-blue-200/20 p-8 md:p-10 border border-white relative overflow-hidden">
            
            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-6 relative">
                @csrf
                
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 mr-1">البريد الإلكتروني</label>
                    <div class="relative">
                        <input name="email" id="login-email" type="email" required 
                            class="w-full bg-gray-50 border-transparent border-2 p-4 pr-12 rounded-2xl focus:bg-white focus:border-blue-500 transition-all outline-none text-gray-700 font-medium placeholder:text-gray-400"
                            placeholder="admin@example.com"
                            value="{{ old('email', 'admin@example.com') }}">
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                            </svg>
                        </div>
                    </div>
                    @error('email')
                        <div class="text-red-500 text-xs mt-1 mr-1 flex items-center gap-1 font-bold italic italic">
                            <span>* {{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between px-1">
                        <label class="block text-sm font-bold text-gray-700">كلمة المرور</label>
                        <a href="#" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors">نسيت كلمة المرور؟</a>
                    </div>
                    <div class="relative">
                        <input name="password" id="login-password" type="password" required 
                            class="w-full bg-gray-50 border-transparent border-2 p-4 pr-12 pl-12 rounded-2xl focus:bg-white focus:border-blue-500 transition-all outline-none text-gray-700 font-medium"
                            placeholder="••••••••"
                            value="password">
                        
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>

                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 left-4 flex items-center text-gray-400 hover:text-blue-600 transition-colors focus:outline-none">
                            <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-red-500 text-xs mt-1 mr-1 flex items-center gap-1 font-bold italic italic">
                            <span>* {{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-black text-lg rounded-2xl shadow-xl shadow-blue-200 transition-all active:scale-95 flex items-center justify-center gap-3 group">
                        <span>دخول للنظام</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-[-4px] transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center mt-8 text-sm text-gray-400 font-medium">
            جميع الحقوق محفوظة &copy; {{ date('Y') }} مكتب التعليم الفني
        </p>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('login-password');
        const eyeIcon = document.getElementById('eye-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            // أيقونة العين المشطوبة عند الإظهار
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.888 9.888L3 3m18 18l-6.888-6.888" />
            `;
        } else {
            passwordInput.type = 'password';
            // أيقونة العين العادية عند الإخفاء
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            `;
        }
    }
</script>