<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoCanonicalTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_has_canonical_tag(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical" href="'.route('home').'">', false);
        $response->assertSee('<meta name="robots" content="index, follow">', false);
    }

    public function test_tienda_page_has_clean_canonical_tag(): void
    {
        $response = $this->get('/tienda');
        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical" href="'.route('tienda').'">', false);
        $response->assertSee('<meta name="robots" content="index, follow">', false);
    }

    public function test_tienda_with_category_has_clean_canonical_tag(): void
    {
        $response = $this->get('/tienda?category=sillas-oficina');
        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical" href="'.route('tienda', ['category' => 'sillas-oficina']).'">', false);
        $response->assertSee('<meta name="robots" content="index, follow">', false);
    }

    public function test_tienda_search_is_marked_as_noindex_and_points_to_main_canonical(): void
    {
        $response = $this->get('/tienda?search=escritorio');
        $response->assertStatus(200);
        $response->assertSee('<meta name="robots" content="noindex, follow">', false);
        $response->assertSee('<link rel="canonical" href="'.route('tienda').'">', false);
    }

    public function test_tienda_pagination_page_2_is_marked_as_noindex(): void
    {
        $response = $this->get('/tienda?page=2');
        $response->assertStatus(200);
        $response->assertSee('<meta name="robots" content="noindex, follow">', false);
        $response->assertSee('<link rel="canonical" href="'.route('tienda').'">', false);
    }

    public function test_sitemap_xml_returns_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $response->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false);
        $response->assertSee('<loc>'.route('home').'</loc>', false);
        $response->assertSee('<loc>'.route('tienda').'</loc>', false);
    }

    public function test_cart_and_checkout_are_marked_as_noindex(): void
    {
        $cartResponse = $this->get('/carrito');
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $checkoutResponse = $this->get('/checkout');
        $checkoutResponse->assertStatus(200);
        $checkoutResponse->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }
}
