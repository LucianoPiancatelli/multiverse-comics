<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostVisibilityAndAdminRulesTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(array $attributes = []): Post
    {
        return Post::create(array_merge([
            'user_id' => User::factory()->create()->id,
            'title' => 'Entrada',
            'slug' => 'entrada',
            'category' => 'Blog',
            'excerpt' => 'Resumen',
            'content' => '<p>Contenido</p>',
            'published_at' => now()->subDay(),
        ], $attributes));
    }

    public function test_drafts_and_scheduled_posts_are_hidden_from_the_public(): void
    {
        $this->makePost(['title' => 'Publicada', 'slug' => 'publicada']);
        $draft = $this->makePost(['title' => 'Borrador secreto', 'slug' => 'borrador-secreto', 'published_at' => null]);
        $scheduled = $this->makePost(['title' => 'Programada', 'slug' => 'programada', 'published_at' => now()->addWeek()]);

        $this->get('/blog')->assertOk()->assertSee('Publicada')->assertDontSee('Borrador secreto')->assertDontSee('Programada');
        $this->get('/')->assertOk()->assertDontSee('Borrador secreto');
        $this->get(route('posts.show', $draft))->assertNotFound();
        $this->get(route('posts.show', $scheduled))->assertNotFound();
    }

    public function test_admins_can_preview_drafts(): void
    {
        $draft = $this->makePost(['published_at' => null]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('posts.show', $draft))->assertOk();
    }

    public function test_unchecking_featured_removes_the_flag(): void
    {
        $post = $this->makePost(['is_featured' => true]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->put(route('admin.posts.update', $post), [
            'title' => $post->title,
            'category' => $post->category,
            'excerpt' => $post->excerpt,
            'content' => $post->content,
            // is_featured omitted: that is what the browser sends for an unchecked box
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertFalse($post->fresh()->is_featured);
    }

    public function test_duplicate_title_is_a_validation_error_not_a_server_error(): void
    {
        $this->makePost(['title' => 'Mismo título', 'slug' => 'mismo-titulo']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->from(route('admin.posts.create'))->post(route('admin.posts.store'), [
            'title' => 'Mismo título',
            'category' => 'Blog',
            'excerpt' => 'x',
            'content' => 'x',
        ])->assertRedirect(route('admin.posts.create'))->assertSessionHasErrors('slug');
    }
}
