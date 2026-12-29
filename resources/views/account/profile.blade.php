@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isSeller() ? 'layouts.seller' : 'layouts.app'))

@section('title', 'Account Settings - ' . config('app.name'))
@section('header', 'Account Settings')

@section('content')
@if(auth()->user()->isCustomer())
<div class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">Account Settings</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Update your personal information and keep your password secure.</p>
    </div>
</div>
@endif

<div class="{{ auth()->user()->isCustomer() ? 'max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8' : 'max-w-5xl' }}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        <!-- Profile Details Form -->
        <section class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm">
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h2 id="profile-details-heading" class="text-lg font-bold text-gray-900 dark:text-white">Profile Information</h2>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Manage how your name and contact details appear across the platform.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300 shrink-0">
                    {{ $user->role }}
                </span>
            </div>

            <form method="POST" action="{{ route('account.profile.update') }}" aria-labelledby="profile-details-heading" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="profile-email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email address</label>
                    <input id="profile-email" type="email" value="{{ $user->email }}" disabled readonly
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-100 dark:bg-gray-800/60 text-gray-500 dark:text-gray-400 cursor-not-allowed">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Email is tied to your sign-in credentials.</p>
                </div>

                <div>
                    <label for="profile-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Full name <span aria-hidden="true">*</span>
                    </label>
                    <input id="profile-name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="255"
                           autocomplete="name" enterkeyhint="next"
                           @error('name') aria-invalid="true" aria-describedby="profile-name-error" @enderror
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    @error('name')
                        <p id="profile-name-error" class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="profile-phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone number</label>
                    <input id="profile-phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20"
                           autocomplete="tel" enterkeyhint="done" placeholder="+1-555-0199"
                           @error('phone') aria-invalid="true" aria-describedby="profile-phone-error" @enderror
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    @error('phone')
                        <p id="profile-phone-error" class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <x-ui.button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl">
                        Save Profile
                    </x-ui.button>
                </div>
            </form>
        </section>

        <!-- Update Password Form -->
        <section class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6 sm:p-8 shadow-sm">
            <div class="mb-6">
                <h2 id="update-password-heading" class="text-lg font-bold text-gray-900 dark:text-white">Change Password</h2>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Use a strong, unique password with at least 8 characters.</p>
            </div>

            <form method="POST" action="{{ route('account.password.update') }}" aria-labelledby="update-password-heading" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Current password <span aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <input id="current_password" type="password" name="current_password" required
                               autocomplete="current-password" enterkeyhint="next"
                               @error('current_password') aria-invalid="true" aria-describedby="current-password-error" @enderror
                               class="w-full pr-20 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <button type="button" data-password-toggle aria-controls="current_password" aria-pressed="false"
                                class="absolute inset-y-1 right-1.5 px-3 rounded-lg text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-gray-700 transition-colors">
                            Show
                        </button>
                    </div>
                    @error('current_password')
                        <p id="current-password-error" class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        New password <span aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <input id="new_password" type="password" name="password" required minlength="8"
                               autocomplete="new-password" enterkeyhint="next"
                               aria-describedby="new-password-help @error('password') new-password-error @enderror"
                               @error('password') aria-invalid="true" @enderror
                               class="w-full pr-20 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <button type="button" data-password-toggle aria-controls="new_password" aria-pressed="false"
                                class="absolute inset-y-1 right-1.5 px-3 rounded-lg text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-gray-700 transition-colors">
                            Show
                        </button>
                    </div>
                    <p id="new-password-help" class="mt-1 text-xs text-gray-500 dark:text-gray-400">Must be at least 8 characters.</p>
                    @error('password')
                        <p id="new-password-error" class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Confirm new password <span aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <input id="new_password_confirmation" type="password" name="password_confirmation" required minlength="8"
                               autocomplete="new-password" enterkeyhint="done"
                               class="w-full pr-20 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        <button type="button" data-password-toggle aria-controls="new_password_confirmation" aria-pressed="false"
                                class="absolute inset-y-1 right-1.5 px-3 rounded-lg text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-gray-700 transition-colors">
                            Show
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <x-ui.button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl">
                        Update Password
                    </x-ui.button>
                </div>
            </form>
        </section>
    </div>
</div>
@endsection
