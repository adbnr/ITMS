<x-app-layout>
    <div class="max-w-3xl space-y-4">
        <div class="mb-2">
            <h1 class="text-lg font-semibold tracking-tight text-slate-900">Pengaturan Profil</h1>
            <p class="text-xs text-slate-500">Kelola informasi akun, pembaruan kata sandi, dan keamanan akses Anda.</p>
        </div>

        <div class="panel p-5">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="panel p-5">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="panel p-5">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
