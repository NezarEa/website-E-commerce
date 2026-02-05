<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FetchProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch products from dummyjson.com API and store in database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fetching products from API...');

        $response = Http::get('https://dummyjson.com/products');

        if ($response->failed()) {
            $this->error('Failed to fetch products from API');
            return;
        }

        $data = $response->json();

        if (!isset($data['products'])) {
            $this->error('Invalid API response');
            return;
        }

        $products = $data['products'];

        $this->info('Found ' . count($products) . ' products. Importing...');

        foreach ($products as $productData) {
            Product::updateOrCreate(
                ['slug' => Str::slug($productData['title'])],
                [
                    'name' => $productData['title'],
                    'description' => $productData['description'] ?? null,
                    'price' => $productData['price'],
                    'stock' => $productData['stock'],
                    'category' => $productData['category'] ?? null,
                    'image_url' => $productData['thumbnail'] ?? null,
                    'is_active' => true,
                ]
            );
        }

        $this->info('Products imported successfully!');
    }
}
