<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        // 1. Páginas Institucionales y Principales
        $urls[] = [
            'loc' => route('home'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0',
        ];

        $urls[] = [
            'loc' => route('tienda'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '0.9',
        ];

        // 2. Líneas de Negocio (Hogar / Oficina / Negocio)
        foreach (['hogar', 'oficina', 'negocio'] as $type) {
            $urls[] = [
                'loc' => route('tienda', ['type' => $type]),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ];
        }

        // 3. Categorías Activas
        try {
            $categories = Category::all();
            foreach ($categories as $category) {
                $urls[] = [
                    'loc' => route('tienda', ['category' => $category->slug]),
                    'lastmod' => $category->updated_at ? $category->updated_at->toAtomString() : now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        } catch (\Throwable $e) {
            // Manejo silencioso si la BD está temporalmente inaccesible
        }

        // 4. Productos Activos
        try {
            $products = Product::where('is_active', true)->get();
            foreach ($products as $product) {
                $urls[] = [
                    'loc' => route('product.detail', $product->slug),
                    'lastmod' => $product->updated_at ? $product->updated_at->toAtomString() : now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        } catch (\Throwable $e) {
            // Manejo silencioso
        }

        // 5. Blog y Artículos Publicados
        $urls[] = [
            'loc' => route('blog'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.7',
        ];

        try {
            $posts = Post::where('is_published', true)
                ->where(function ($q) {
                    $q->whereNull('published_at')
                        ->orWhere('published_at', '<=', now());
                })
                ->get();

            foreach ($posts as $post) {
                $urls[] = [
                    'loc' => route('blog.detail', $post->slug),
                    'lastmod' => $post->updated_at ? $post->updated_at->toAtomString() : now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            }
        } catch (\Throwable $e) {
            // Manejo silencioso
        }

        // 6. Páginas Informativas
        $urls[] = [
            'loc' => route('nosotros'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ];

        $urls[] = [
            'loc' => route('contact'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ];

        $urls[] = [
            'loc' => route('policies'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.5',
        ];

        // Construir XML del sitemap
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.htmlspecialchars($url['loc'])."</loc>\n";
            $xml .= '    <lastmod>'.$url['lastmod']."</lastmod>\n";
            $xml .= '    <changefreq>'.$url['changefreq']."</changefreq>\n";
            $xml .= '    <priority>'.$url['priority']."</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'text/xml');
    }
}
