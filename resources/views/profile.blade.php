<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-3xl text-gray-900 leading-tight">Profile Settings ⚙️</h2>
            <p class="mt-2 text-gray-600">Manage your account information and preferences</p>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-white to-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-6">
                <!-- Profile Information -->
                <div class="card">
                    <div class="mb-6 pb-6 border-b border-gray-200">
                        <h3 class="text-2xl font-bold text-gray-900">Personal Information</h3>
                        <p class="text-sm text-gray-600 mt-2">Update your profile details</p>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Name Field -->
                        <div>
                            <label class="label">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="input" placeholder="Enter your full name" required />
                            @error('name')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label class="label">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="input" placeholder="Enter your email" required />
                            @error('email')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end gap-4 pt-4">
                            <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 font-medium">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Security Section -->
                <div class="card border-orange-200 bg-gradient-to-br from-orange-50 to-yellow-50">
                    <div class="mb-6 pb-6 border-b border-orange-200">
                        <h3 class="text-2xl font-bold text-gray-900">Account Security 🔐</h3>
                        <p class="text-sm text-gray-600 mt-2">Keep your account safe and secure</p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-orange-200 text-orange-600 flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">Change Password</h4>
                                <p class="text-sm text-gray-600 mt-1">Update your password regularly to keep your account secure</p>
                                <a href="#" class="inline-flex items-center gap-2 mt-3 text-orange-600 hover:text-orange-700 font-medium text-sm">
                                    Change Password
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="border-t border-orange-200 pt-4">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-lg bg-orange-200 text-orange-600 flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 1C5.9 1 1 5.9 1 12s4.9 11 11 11 11-4.9 11-11S18.1 1 12 1zm0 20c-4.97 0-9-4.03-9-9s4.03-9 9-9 9 4.03 9 9-4.03 9-9 9z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">Two-Factor Authentication</h4>
                                    <p class="text-sm text-gray-600 mt-1">Add an extra layer of security to your account</p>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800 mt-3">
                                        Not enabled
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Danger Zone -->
                <div class="card border-red-200 bg-gradient-to-br from-red-50 to-pink-50">
                    <div class="mb-6 pb-6 border-b border-red-200">
                        <h3 class="text-2xl font-bold text-gray-900">Danger Zone ⚠️</h3>
                        <p class="text-sm text-gray-600 mt-2">Irreversible actions</p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 border-2 border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                            <div>
                                <h4 class="font-semibold text-gray-900">Delete Account</h4>
                                <p class="text-sm text-gray-600 mt-1">Permanently delete your account and all associated data</p>
                            </div>
                            <button type="button" class="btn btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
