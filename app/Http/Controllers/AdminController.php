<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private const PRODUCT_SORT_FIELDS = [
        'created_at',
        'name',
        'price',
        'stock',
        'category',
        'is_active',
    ];

    private const ORDER_SORT_FIELDS = [
        'id',
        'created_at',
        'total',
        'status',
    ];

    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalProducts', 'totalUsers', 'totalOrders', 'recentOrders'));
    }

    public function products(Request $request)
    {
        $query = Product::query();
        
        // Search functionality
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }
        
        // Filter by status
        if ($request->status) {
            $query->where('is_active', $request->status === 'active');
        }
        
        // Filter by category (if exists)
        if ($request->category) {
            $query->where('category', $request->category);
        }
        
        // Filter by price range
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Sort functionality
        $sortField = in_array($request->sort, self::PRODUCT_SORT_FIELDS, true) ? $request->sort : 'created_at';
        $sortDirection = in_array($request->direction, ['asc', 'desc'], true) ? $request->direction : 'desc';
        $query->orderBy($sortField, $sortDirection);
        
        $products = $query->paginate(20)->withQueryString();
        
        // Get categories for filter dropdown
        $categories = Product::query()
            ->select('category')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        
        return view('admin.products', compact('products', 'categories'));
    }

    public function users()
    {
        $users = User::paginate(20);

        return view('admin.users', compact('users'));
    }

    public function orders(Request $request)
    {
        $query = Order::with(['user', 'items.product']);
        
        // Search functionality
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($sub) use ($search) {
                    $sub->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                })
                ->orWhere('id', $search)
                ->orWhereHas('items.product', function ($sub) use ($search) {
                    $sub->where('name', 'like', '%' . $search . '%')
                        ->orWhere('slug', 'like', '%' . $search . '%');
                });
            });
        }
        
        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Filter by amount range
        if ($request->min_amount) {
            $query->where('total', '>=', $request->min_amount);
        }
        if ($request->max_amount) {
            $query->where('total', '<=', $request->max_amount);
        }
        
        // Sort functionality
        $sortField = in_array($request->sort, self::ORDER_SORT_FIELDS, true) ? $request->sort : 'created_at';
        $sortDirection = in_array($request->direction, ['asc', 'desc'], true) ? $request->direction : 'desc';
        $query->orderBy($sortField, $sortDirection);
        
        $orders = $query->paginate(20)->withQueryString();
        
        // Get statistics for filters
        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total')
        ];
        
        return view('admin.orders', compact('orders', 'stats'));
    }

    public function fetchProducts(Request $request)
    {
        Artisan::call('products:fetch');

        return redirect()->route('admin.products')->with('success', 'Products fetched successfully!');
    }

    public function makeAdmin(User $user)
    {
        $user->update(['role' => 'admin']);

        return redirect()->route('admin.users')->with('success', 'User has been made admin.');
    }

    public function removeAdmin(User $user)
    {
        $user->update(['role' => 'user']);

        return redirect()->route('admin.users')->with('success', 'Admin privileges have been removed.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User has been deleted successfully.');
    }

    public function toggleProductStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        ActivityLog::log('product_status_updated', $product, "Product '{$product->name}' status changed to " . ($product->is_active ? 'active' : 'inactive'));

        return redirect()->route('admin.products')->with('success', 'Product status updated successfully.');
    }

    public function createProduct()
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:100',
            'image_url' => 'nullable|url',
            'active' => 'boolean'
        ]);

        $slugBase = Str::slug($request->name);
        $slug = $slugBase;
        $suffix = 2;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $suffix;
            $suffix++;
        }

        $product = Product::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category,
            'image_url' => $request->image_url,
            'is_active' => $request->boolean('active')
        ]);

        ActivityLog::log('product_created', $product, "Product '{$product->name}' created");

        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    public function editProduct(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:100',
            'image_url' => 'nullable|url',
            'active' => 'boolean'
        ]);

        if ($product->name !== $request->name) {
            $slugBase = Str::slug($request->name);
            $slug = $slugBase;
            $suffix = 2;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $slugBase . '-' . $suffix;
                $suffix++;
            }
            $product->slug = $slug;
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category,
            'image_url' => $request->image_url,
            'is_active' => $request->boolean('active')
        ]);

        ActivityLog::log('product_updated', $product, "Product '{$product->name}' updated");

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function deleteProduct(Product $product)
    {
        $productName = $product->name;
        $product->delete();

        ActivityLog::log('product_deleted', null, "Product '{$productName}' deleted");

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }

    public function updateOrderStatus(Order $order, Request $request)
    {
        try {
            $request->validate([
                'status' => 'required|in:pending,processing,completed,cancelled'
            ]);

            $oldStatus = $order->status;
            $order->update(['status' => $request->status]);

            ActivityLog::log('order_status_updated', $order, "Order #{$order->id} status changed from {$oldStatus} to {$request->status}");

            return response()->json(['success' => true, 'message' => 'Order status updated successfully.']);
        } catch (\Exception $e) {
            \Log::error('Error updating order status: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error updating order status: ' . $e->getMessage()], 500);
        }
    }

    public function showOrder(Order $order)
    {
        $order->load(['user', 'items.product']);
        
        return view('admin.orders.show', compact('order'));
    }

    public function bulkActionUsers(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'action' => 'required|in:make_admin,remove_admin,delete'
        ]);

        $userIds = $request->user_ids;
        $action = $request->action;

        switch ($action) {
            case 'make_admin':
                User::whereIn('id', $userIds)->update(['role' => 'admin']);
                $message = 'Selected users have been made admin.';
                break;
            case 'remove_admin':
                User::whereIn('id', $userIds)->update(['role' => 'user']);
                $message = 'Admin privileges have been removed from selected users.';
                break;
            case 'delete':
                User::whereIn('id', $userIds)->delete();
                $message = 'Selected users have been deleted.';
                break;
        }

        return redirect()->route('admin.users')->with('success', $message);
    }

    public function exportUsers()
    {
        $users = User::with('orders')->get();
        
        $csv = "ID,Name,Email,Role,Orders Count,Created At\n";
        
        foreach ($users as $user) {
            $csv .= "{$user->id},\"{$user->name}\",\"{$user->email}\",{$user->role},{$user->orders->count()},{$user->created_at->format('Y-m-d H:i:s')}\n";
        }

        $filename = "users_export_" . date('Y-m-d_H-i-s') . ".csv";
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function exportOrders(Request $request)
    {
        $query = Order::with('user');
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $orders = $query->get();
        
        $csv = "ID,Customer,Email,Total,Status,Created At\n";
        
        foreach ($orders as $order) {
            $csv .= "{$order->id},\"{$order->user->name}\",\"{$order->user->email}\",{$order->total},{$order->status},{$order->created_at->format('Y-m-d H:i:s')}\n";
        }

        $filename = "orders_export_" . date('Y-m-d_H-i-s') . ".csv";
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function activityLogs(Request $request)
    {
        $query = ActivityLog::with('user')->latest();
        
        if ($request->action) {
            $query->where('action', $request->action);
        }
        
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $activities = $query->paginate(50);
        
        return view('admin.activity-logs', compact('activities'));
    }

    public function exportActivityLogs(Request $request)
    {
        $query = ActivityLog::with('user');
        
        if ($request->action) {
            $query->where('action', $request->action);
        }
        
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $activities = $query->get();
        
        $csv = "ID,User,Action,Subject,Description,IP Address,Created At\n";
        
        foreach ($activities as $activity) {
            $userName = $activity->user ? $activity->user->name : 'System';
            $subjectType = $activity->subject_type ?? '';
            $description = $activity->description ?? '';
            $ipAddress = $activity->ip_address ?? '';

            $csv .= "{$activity->id},\"{$userName}\",{$activity->action},\"{$subjectType}\",\"{$description}\",\"{$ipAddress}\",{$activity->created_at->format('Y-m-d H:i:s')}\n";
        }

        $filename = "activity_logs_export_" . date('Y-m-d_H-i-s') . ".csv";
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'required|email|max:255',
            'mail_driver' => 'required|string|in:smtp,mail,sendmail',
            'mail_host' => 'required|string|max:255',
            'user_registration' => 'boolean',
            'email_verification' => 'boolean',
        ]);

        // Update environment file (simplified for demo)
        $this->updateEnvFile([
            'APP_NAME' => $request->site_name,
            'MAIL_FROM_ADDRESS' => $request->site_email,
            'MAIL_MAILER' => $request->mail_driver,
            'MAIL_HOST' => $request->mail_host,
            'USER_REGISTRATION' => $request->user_registration ? 'true' : 'false',
            'EMAIL_VERIFICATION' => $request->email_verification ? 'true' : 'false',
        ]);

        ActivityLog::log('updated', null, 'Updated admin settings');

        return redirect()->route('admin.settings')->with('success', 'Settings updated successfully!');
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
        
        ActivityLog::log('cache_cleared', null, 'Application cache cleared');

        return response()->json(['success' => true, 'message' => 'Cache cleared successfully!']);
    }

    public function optimizeDatabase()
    {
        Artisan::call('optimize');
        
        ActivityLog::log('database_optimized', null, 'Database optimized');

        return response()->json(['success' => true, 'message' => 'Database optimized successfully!']);
    }

    public function backupDatabase()
    {
        // Simplified backup - in production, you'd use a proper backup solution
        $filename = "backup_" . date('Y-m-d_H-i-s') . ".sql";
        
        ActivityLog::log('database_backup', null, 'Database backup created');

        // For demo purposes, just return a success message
        return response()->json(['success' => true, 'message' => 'Database backup created successfully!', 'filename' => $filename]);
    }

    private function updateEnvFile($data)
    {
        $envFile = base_path('.env');
        if (!file_exists($envFile)) {
            return;
        }

        $envContent = file_get_contents($envFile);
        if ($envContent === false) {
            return;
        }

        $lines = preg_split("/\r\n|\n|\r/", $envContent);
        if ($lines === false) {
            return;
        }

        $keysUpdated = [];

        foreach ($lines as $i => $line) {
            foreach ($data as $key => $value) {
                if (preg_match('/^\s*' . preg_quote($key, '/') . '\s*=/u', $line) === 1) {
                    $lines[$i] = $key . '=' . $this->formatEnvValue($value);
                    $keysUpdated[$key] = true;
                }
            }
        }

        foreach ($data as $key => $value) {
            if (!isset($keysUpdated[$key])) {
                $lines[] = $key . '=' . $this->formatEnvValue($value);
            }
        }

        $newContent = implode(PHP_EOL, $lines);
        if ($newContent !== '' && !str_ends_with($newContent, PHP_EOL)) {
            $newContent .= PHP_EOL;
        }

        file_put_contents($envFile, $newContent);
    }

    private function formatEnvValue($value)
    {
        $value = (string) $value;

        if ($value === '') {
            return '""';
        }

        if (preg_match('/[\s#=\"]/', $value) === 1) {
            return '"' . addcslashes($value, "\\\"") . '"';
        }

        return $value;
    }

    public function updateTheme(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:light,dark'
        ]);

        // Save theme preference to user or session
        session(['admin_theme' => $request->theme]);

        return response()->json(['success' => true]);
    }

    public function getNotifications()
    {
        // Notifications are not persisted in this demo; return an empty list.
        return response()->json(['notifications' => []]);
    }

    public function sendNotification(Request $request)
    {
        $request->validate([
            'type' => 'required|in:success,error,warning,info',
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:1000'
        ]);

        // Broadcast notification (in production, you'd use WebSocket or Pusher)
        $notification = [
            'type' => $request->type,
            'title' => $request->title,
            'message' => $request->message,
            'created_at' => now()
        ];

        ActivityLog::log('notification_sent', null, "Sent notification: {$request->title}");

        return response()->json(['success' => true, 'notification' => $notification]);
    }
}
