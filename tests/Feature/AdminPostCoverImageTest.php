<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPostCoverImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_cover_is_stored_on_the_public_disk(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Post con portada',
            'category' => 'Blog',
            'excerpt' => 'Resumen',
            'content' => '<p>Contenido</p>',
            'cover_image' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::where('slug', 'post-con-portada')->firstOrFail();

        // The DB keeps the public URL path ("storage/posts/..."), and the file
        // must live on the "public" disk so the public/storage symlink can serve it.
        $this->assertStringStartsWith('storage/posts/', $post->cover_image);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $post->cover_image));
    }
}
