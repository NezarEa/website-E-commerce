<x-admin-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Settings</h2>
            <p class="mt-1 text-sm text-slate-500">Manage site, email and system configuration</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- General settings --}}
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('admin.settings.update') }}" class="card card-pad space-y-8">
                @csrf
                @method('PATCH')

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Site information</h3>
                    <div class="mt-4 grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label for="site_name" class="label">Site name</label>
                            <input type="text" id="site_name" name="site_name" value="{{ config('app.name') }}" class="input">
                        </div>
                        <div>
                            <label for="site_email" class="label">Site email</label>
                            <input type="email" id="site_email" name="site_email" value="{{ config('mail.from.address') }}" class="input">
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-8">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email settings</h3>
                    <div class="mt-4 grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label for="mail_driver" class="label">Mail driver</label>
                            <select id="mail_driver" name="mail_driver" class="select">
                                <option value="smtp" {{ config('mail.default') === 'smtp' ? 'selected' : '' }}>SMTP</option>
                                <option value="mail" {{ config('mail.default') === 'mail' ? 'selected' : '' }}>Mail</option>
                                <option value="sendmail" {{ config('mail.default') === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                            </select>
                        </div>
                        <div>
                            <label for="mail_host" class="label">Mail host</label>
                            <input type="text" id="mail_host" name="mail_host" value="{{ config('mail.mailers.smtp.host') }}" class="input">
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-8">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">System</h3>
                    <div class="mt-4 space-y-4">
                        <label for="user_registration" class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-slate-200 p-4 transition hover:border-brand-300">
                            <span>
                                <span class="block text-sm font-semibold text-slate-800">User registration</span>
                                <span class="block text-xs text-slate-500">Allow new users to register</span>
                            </span>
                            <span class="relative inline-flex shrink-0 items-center">
                                <input type="checkbox" id="user_registration" name="user_registration" value="1" {{ config('app.user_registration', true) ? 'checked' : '' }} class="peer sr-only">
                                <span class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-600"></span>
                                <span class="absolute left-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                            </span>
                        </label>
                        <label for="email_verification" class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-slate-200 p-4 transition hover:border-brand-300">
                            <span>
                                <span class="block text-sm font-semibold text-slate-800">Email verification</span>
                                <span class="block text-xs text-slate-500">Require email verification for new users</span>
                            </span>
                            <span class="relative inline-flex shrink-0 items-center">
                                <input type="checkbox" id="email_verification" name="email_verification" value="1" {{ config('auth.email_verification', false) ? 'checked' : '' }} class="peer sr-only">
                                <span class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-600"></span>
                                <span class="absolute left-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-6">
                    <button type="submit" class="btn btn-primary">Save settings</button>
                </div>
            </form>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">System information</h3>
                <dl class="mt-4 divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Laravel</dt>
                        <dd class="font-semibold text-slate-800">{{ app()->version() }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">PHP</dt>
                        <dd class="font-semibold text-slate-800">{{ PHP_VERSION }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Environment</dt>
                        <dd>
                            <span class="{{ config('app.env') === 'production' ? 'badge badge-danger' : 'badge badge-success' }}">{{ config('app.env') }}</span>
                        </dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Database</dt>
                        <dd class="font-semibold text-slate-800">{{ config('database.default') }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Cache</dt>
                        <dd class="font-semibold text-slate-800">{{ config('cache.default') }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Server time</dt>
                        <dd class="font-semibold text-slate-800">{{ now()->format('Y-m-d H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="card card-pad">
                <h3 class="font-bold text-slate-900">Quick actions</h3>
                <div class="mt-4 space-y-3">
                    <button onclick="clearCache()" class="btn btn-secondary w-full justify-start">
                        <x-icon name="arrow-path" class="h-4 w-4 text-amber-500" />
                        Clear cache
                    </button>
                    <button onclick="optimizeDatabase()" class="btn btn-secondary w-full justify-start">
                        <x-icon name="bolt" class="h-4 w-4 text-brand-500" />
                        Optimize database
                    </button>
                    <button onclick="backupDatabase()" class="btn btn-secondary w-full justify-start">
                        <x-icon name="archive-box" class="h-4 w-4 text-emerald-500" />
                        Backup database
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="confirmModal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
            <h3 id="modalTitle" class="text-lg font-bold text-slate-900"></h3>
            <p id="modalMessage" class="mt-2 text-sm text-slate-500"></p>
            <div class="mt-6 flex justify-end gap-3">
                <button onclick="closeModal()" class="btn btn-secondary">Cancel</button>
                <button data-action="confirm" class="btn btn-primary">Confirm</button>
            </div>
        </div>
    </div>

    <script>
    function clearCache() {
        showConfirmModal(
            'Clear application cache',
            'Are you sure you want to clear the application cache? This will remove all cached data and may temporarily slow down the application.',
            () => performClearCache()
        );
    }

    function performClearCache() {
        const confirmBtn = document.querySelector('[data-action="confirm"]');
        const originalText = confirmBtn.textContent;
        confirmBtn.textContent = 'Clearing…';
        confirmBtn.disabled = true;

        fetch('/admin/settings/clear-cache', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            closeModal();
            if (data.success) showSuccessNotification('Cache cleared successfully!');
            else showErrorNotification('Error clearing cache');
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        })
        .catch(error => {
            console.error('Error:', error);
            closeModal();
            showErrorNotification('Error clearing cache');
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        });
    }

    function optimizeDatabase() {
        showConfirmModal(
            'Optimize database',
            'Are you sure you want to optimize the database? This may take a few moments and will temporarily lock some tables.',
            () => performDatabaseOptimization()
        );
    }

    function performDatabaseOptimization() {
        const confirmBtn = document.querySelector('[data-action="confirm"]');
        const originalText = confirmBtn.textContent;
        confirmBtn.textContent = 'Optimizing…';
        confirmBtn.disabled = true;

        fetch('/admin/settings/optimize-database', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            closeModal();
            if (data.success) showSuccessNotification('Database optimized successfully!');
            else showErrorNotification('Error optimizing database');
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        })
        .catch(error => {
            console.error('Error:', error);
            closeModal();
            showErrorNotification('Error optimizing database');
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        });
    }

    function backupDatabase() {
        showConfirmModal(
            'Backup database',
            'Are you sure you want to backup the database? The backup file will be downloaded to your computer.',
            () => performBackupDatabase()
        );
    }

    function performBackupDatabase() {
        const confirmBtn = document.querySelector('[data-action="confirm"]');
        const originalText = confirmBtn.textContent;
        confirmBtn.textContent = 'Backing up…';
        confirmBtn.disabled = true;

        fetch('/admin/settings/backup-database', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            closeModal();
            if (data.success) showSuccessNotification(data.message || 'Database backup created successfully!');
            else showErrorNotification('Error backing up database');
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        })
        .catch(error => {
            console.error('Error:', error);
            closeModal();
            showErrorNotification('Error backing up database');
            confirmBtn.textContent = originalText;
            confirmBtn.disabled = false;
        });
    }

    function showConfirmModal(title, message, onConfirm) {
        const modal = document.getElementById('confirmModal');
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalMessage').textContent = message;
        document.querySelector('[data-action="confirm"]').onclick = onConfirm;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('confirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function showSuccessNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed bottom-4 right-4 z-50 flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-medium text-white shadow-lg';
        notification.innerHTML = '<x-icon name="check" class="h-5 w-5" />' + message;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }

    function showErrorNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed bottom-4 right-4 z-50 flex items-center gap-2 rounded-xl bg-rose-600 px-5 py-3 text-sm font-medium text-white shadow-lg';
        notification.innerHTML = '<x-icon name="x-mark" class="h-5 w-5" />' + message;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    }
    </script>
</x-admin-layout>
