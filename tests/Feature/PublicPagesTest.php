<?php

namespace Tests\Feature;

use App\Models\Comic;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // `protected $seed = true` only seeds when RefreshDatabase migrates, which happens
        // once per run; seeding here keeps the test independent of execution order.
        $this->seed();
    }

    public function test_public_pages_render_with_seeded_content(): void
    {
        $comic = Comic::orderByDesc('release_date')->firstOrFail();
        $post = Post::firstOrFail();

        $this->get('/')->assertOk()->assertSee('Recién llegados')->assertSee($comic->formatted_price);
        $this->get('/comics')->assertOk()->assertSee($comic->title);
        $this->get('/comics?universe=dc&sort=price_low')->assertOk();
        $this->get('/comics?search=no-existe-nada')->assertOk()->assertSee('No hay cómics que coincidan');
        $this->get(route('comics.show', $comic))->assertOk()->assertSee('Agregar al carrito');
        $this->get('/blog')->assertOk()->assertSee($post->title);
        $this->get(route('posts.show', $post))->assertOk();
        $this->get('/cart')->assertOk()->assertSee('Tu carrito está vacío');
        $this->get('/login')->assertOk();
        $this->get('/registrar')->assertOk();
    }

    public function test_cart_shows_added_comic_with_argentine_price_format(): void
    {
        $comic = Comic::where('price', 15000)->firstOrFail();

        $this->post('/cart', ['comic_id' => $comic->id, 'quantity' => 2])->assertRedirect('/cart');

        $this->get('/cart')->assertOk()->assertSee($comic->title)->assertSee('$30.000');
    }
}
