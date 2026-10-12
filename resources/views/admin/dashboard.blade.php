<x-admin-layout>
    @php
        $stats = [
            ['Products', number_format($totalProducts), 'bg-brand-50 text-brand-600', 'cube'],
            ['Users', number_format($totalUsers), 'bg-emerald-50 text-emerald-600', 'users'],
            ['Orders', number_format($totalOrders), 'bg-amber-50 text-amber-600', 'clipboard'],
            ['Revenue', '$' . number_format($totalRevenue ?? 0, 2), 'bg-violet-50 text-violet-600', 'currency-dollar'],
        ];
    @endphp

    <div class="space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($stats as [$label, $value, $color, $icon])
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                            <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">{{ $value }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $color }}">
                            <x-icon name="{{ $icon }}" class="h-5 w-5" />
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Charts row --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Sales overview --}}
            <div class="card card-pad">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-slate-900">Sales overview</h2>
                    <select class="select w-auto py-1.5 text-sm">
                        <option>Last 7 days</option>
                        <option>Last 30 days</option>
                        <option>Last 3 months</option>
                    </select>
                </div>

                @php
                    $bars = [40, 65, 45, 80, 55, 90, 70];
                @endphp
                <div class="mt-6 flex h-52 items-end gap-3">
                    @foreach($bars as $i => $height)
                        <div class="group flex flex-1 flex-col items-center gap-2">
                            <div class="flex w-full flex-1 items-end">
                                <div class="w-full rounded-t-lg bg-brand-100 transition-all duration-500 group-hover:bg-brand-500" style="height: {{ $height }}%"></div>
                            </div>
                            <span class="text-[10px] font-medium text-slate-400">{{ ['M','T','W','T','F','S','S'][$i] }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="mt-4 text-center text-xs text-slate-400">Illustrative preview — connect your analytics for live data.</p>
            </div>

            {{-- Top products --}}
            <div class="card card-pad">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-slate-900">Top products</h2>
                    <a href="{{ route('admin.products') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">View all</a>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse($topProducts ?? [] as $index => $product)
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-600">{{ $index + 1 }}</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $product->sales ?? 0 }} sold</p>
                                </div>
                            </div>
                            <p class="shrink-0 text-sm font-bold text-slate-900">${{ number_format($product->revenue ?? 0, 2) }}</p>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-200 py-12 text-center">
                            <p class="text-sm text-slate-500">No product data available yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Recent orders --}}
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="font-bold text-slate-900">Recent orders</h2>
                <a href="{{ route('admin.orders') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="font-semibold text-slate-900">#{{ $order->id }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-bold text-brand-700">{{ strtoupper(substr($order->user->name ?? 'G', 0, 1)) }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-900">{{ $order->user->name ?? 'Guest' }}</p>
                                            <p class="truncate text-xs text-slate-500">{{ $order->user->email ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="font-bold text-slate-900">${{ number_format((float) $order->total, 2) }}</td>
                                <td><x-status-badge :status="$order->status" /></td>
                                <td class="text-slate-500">{{ $order->created_at->format('M j, Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-sm text-slate-500">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Quick actions --}}
        <div class="card card-pad">
            <h2 class="font-bold text-slate-900">Quick actions</h2>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $quick = [
                        ['Add product', 'Create new product', route('admin.products.create'), 'plus', 'bg-brand-50 text-brand-600'],
                        ['Manage users', 'View all users', route('admin.users'), 'user-plus', 'bg-emerald-50 text-emerald-600'],
                        ['View orders', 'Track sales', route('admin.orders'), 'clipboard-document-list', 'bg-violet-50 text-violet-600'],
                        ['Settings', 'Configure system', route('admin.settings'), 'cog-6-tooth', 'bg-amber-50 text-amber-600'],
                    ];
                @endphp
                @foreach($quick as [$title, $desc, $href, $icon, $color])
                    <a href="{{ $href }}" class="flex items-center gap-3 rounded-2xl border border-slate-200 p-4 transition hover:border-brand-200 hover:bg-slate-50">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $color }}">
                            <x-icon name="{{ $icon }}" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900">{{ $title }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $desc }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-admin-layout>
