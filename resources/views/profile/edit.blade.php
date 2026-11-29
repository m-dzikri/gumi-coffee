@php
    $isAdminProfile = Auth::user()?->isAdmin() ?? false;
@endphp
@if($isAdminProfile)
    <x-admin-layout>
        <x-slot name="title">Profil Admin - Backoffice Gumi Coffee</x-slot>

        <div class="max-w-3xl space-y-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-600">
                    PENGATURAN AKUN • BACKOFFICE POS
                </p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900">
                    Profil Admin
                </h1>
                <p class="mt-1 text-sm text-zinc-600">
                    Perbarui informasi identitas dan kata sandi akun operasional Gumi Coffee Anda.
                </p>
            </div>

            <div class="p-6 bg-white border border-zinc-200 rounded-xl shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 bg-white border border-zinc-200 rounded-xl shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>
    </x-admin-layout>
@else
    <x-app-layout>
        <x-slot name="title">Profil Pelanggan - Gumi Coffee Club</x-slot>

        <section class="w-full bg-[#e9bfd2] text-[#202729] py-10 px-4 sm:px-6 lg:px-8 border-b-2 border-[#202729]/15">
            <div class="max-w-4xl mx-auto">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-[#202729]">
                    GUMI COFFEE CLUB • PENGATURAN AKUN
                </p>
                <h1 class="mt-1 text-3xl sm:text-4xl font-black uppercase tracking-tight text-[#b22e3b]">
                    Profil <span class="italic text-[#202729]">Pelanggan.</span>
                </h1>
                <p class="mt-2 text-sm sm:text-base font-medium text-[#202729]">
                    Perbarui informasi identitas dan kata sandi akun Gumi Coffee Anda.
                </p>
            </div>
        </section>

        <section class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
            <div class="space-y-8">
                <div class="p-6 sm:p-8 bg-[#fffaee] border-2 border-[#202729]">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-6 sm:p-8 bg-[#fffaee] border-2 border-[#202729]">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>
        </section>
    </x-app-layout>
@endif
