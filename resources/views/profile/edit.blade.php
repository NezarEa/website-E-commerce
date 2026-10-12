<x-app-layout>
    <x-slot name="header">
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <a href="{{ route('home') }}" class="transition hover:text-slate-600">Home</a>
            <span>/</span>
            <span class="text-slate-600">Profile</span>
        </nav>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Profile settings</h1>
        <p class="mt-1.5 text-sm text-slate-500">Manage your personal information and security settings.</p>
    </x-slot>

    <div class="container-page py-8 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-6">
            <div class="card card-pad" data-reveal>
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="card card-pad" data-reveal>
                @include('profile.partials.update-password-form')
            </div>

            <div class="card card-pad" data-reveal>
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
