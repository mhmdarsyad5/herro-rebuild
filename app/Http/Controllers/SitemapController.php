<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    /**
     * Generate a dynamic XML sitemap for all public pages, products, and blog posts.
     */
    public function index(): Response
    {
        $baseUrl = 'https://herro.co.id';

        $staticPaths = [
            ['path' => '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['path' => '/product', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => '/product/e_truck_lion', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/e-trucks', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/diesel', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/pallet_trucks', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/pallet_stacker', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/reach_trucks', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/order_pickers', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/tow_tractors', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/vna_trucks', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/rough_terraintrucks', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/aerial_platform', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/product/explosion-prooftrucks', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => '/solusi/industri', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/solusi/retail', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/solusi/makanan', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/solusi/logistiks', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/solusi/pabrik', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/solusi/automotive', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/solusi/pelabuhan', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/solusi/chemical', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/solusi/tambang', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/solusi/lainnya', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/whyhangcha', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/spareparts', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/kontak', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => '/blog', 'priority' => '0.8', 'changefreq' => 'daily'],
        ];

        $products = Schema::hasTable('products')
            ? Product::whereNotNull('slug')->select(['slug', 'updated_at', 'created_at'])->get()
            : collect();

        $posts = Schema::hasTable('posts')
            ? Post::whereNotNull('slug')->select(['slug', 'updated_at', 'created_at'])->orderByDesc('created_at')->get()
            : collect();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . view('sitemap', compact('baseUrl', 'staticPaths', 'products', 'posts'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }
}
