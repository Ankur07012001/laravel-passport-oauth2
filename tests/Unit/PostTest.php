<?php

namespace Tests\Unit;

use Tests\TestCase;
use League\FactoryMuffin\FactoryMuff;
use App\Models\User;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Schema;

class PostTest extends TestCase
{
  use  RefreshDatabase, WithFaker;

  public function test_user_database_has_expected_columns()
  {
    $this->assertTrue(
      Schema::hasColumns('users', [
        'id', 'name', 'email', 'password'
      ]),
      1
    );
  }

  /** @test */
  public function test_a_user_has_many_posts()
  {
    $user    = User::factory()->create();
    $post    = Post::factory()->create(['user_id' => $user->id]);

    // Method 1:
    $this->assertTrue($user->posts->contains($post));

    // Method 2: Count that a post  collection exists.
    $this->assertEquals(1, $user->posts->count());

    // Method 3:
    $this->assertInstanceOf('Illuminate\Database\Eloquent\Collection', $user->posts);
  }
}
