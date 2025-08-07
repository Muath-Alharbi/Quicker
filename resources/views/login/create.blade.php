<x-layouts.auth>
    <form method="post" class="space-y-3">
        @csrf
        <div class="block w-full">
            <x-input id="email" maxLength="255" label="البريد الإلكتروني" icon="icon-[tabler--mail]" type="email" />
        </div>

        <div class="block w-full">
            <x-input id="password" minLength="8" label="كلمة المرور" icon="icon-[tabler--lock]" type="password" />
        </div>

        <button type="submit" class="btn btn-primary w-full mt-8">
            تسجيل دخول
        </button>
        <span>
            ما عندك حساب؟
            <a href="/register" class="link link-hover">تسجيل حساب جديد</a>
        </span>
    </form>
</x-layouts.auth>