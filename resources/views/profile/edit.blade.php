<x-app-layout>
    <x-slot name="header">الملف الشخصي</x-slot>

    <div class="mx-auto max-w-3xl space-y-6">
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
            @include('profile.partials.update-password-form')
        </div>

        <div class="rounded-xl border border-rose-200 bg-white p-6 shadow-card sm:p-8 dark:border-rose-900/40 dark:bg-zinc-900">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
