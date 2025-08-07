<x-layouts.auth>
    <form method="post" enctype="multipart/form-data" action="{{ route('register') }}" class="space-y-3">
        @csrf

        <div class="max-w-sm input-floating">
            <input type="file" required accept="image/*" class="input" id="avatar" name="avatar"/>
            <label class="input-floating-label" for="avatar">صورة الحساب</label>
        </div>
        @error('avatar')
            <div class="text-error helper text ps-3 mb-2">
                
            </div>
        @enderror

        <div class="block w-full">
            <x-input id="name" name="name" minLength="3" label="اسم المستخدم" icon="icon-[tabler--user]" />
        </div>

        <div class="block w-full">
            <x-input id="email" name="email" label="البريد الإلكتروني" icon="icon-[tabler--mail]" type="email" />
        </div>

        <div class="block w-full">
            <x-input id="password" name="password" minLength="8" label="كلمة المرور" icon="icon-[tabler--lock]"
                type="password" />
        </div>

        <div class="block w-full">
            <x-input id="password_confirmation" name="password_confirmation" minLength="8" label="تأكيد كلمة المرور"
                icon="icon-[tabler--lock-check]" type="password" />
        </div>

        <button type="submit" class="btn btn-primary w-full mt-8">
            تسجيل حساب
        </button>

        <span>
            عندك حساب؟
            <a href="{{ route('login') }}" class="link link-hover">سجل الدخول</a>
        </span>
    </form>
</x-layouts.auth>