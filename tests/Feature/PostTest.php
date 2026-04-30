<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_post()
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('back.posts.store'), [
            'title'       => 'Mon article de test',
            'author'      => 'Auteur Test',
            'description' => 'Ceci est une description qui fait plus de vingt caractères.',
            'image'       => UploadedFile::fake()->image('post.jpg'),
        ]);

        $response->assertRedirect(route('back.posts.index'));
        $this->assertDatabaseHas('posts', ['title' => 'Mon article de test']);
    }
}