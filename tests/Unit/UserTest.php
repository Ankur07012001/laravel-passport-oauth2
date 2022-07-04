<?php

namespace Tests\Unit;

use Tests\TestCase;
use League\FactoryMuffin\FactoryMuff;
use App\Models\User;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Schema;


class UserTest extends TestCase
{
  use  RefreshDatabase, WithFaker;

  public function test_user_duplicate()
  {
    $user1 = User::make([
      'name' => 'ankur',
      'email' => 'ankur@gmail.com'
    ]);

    $user2 = User::make([
      'name' => 'ved',
      'email' => 'ved@gmail.com'
    ]);

    $this->assertTrue($user1->email != $user2->email);
  }

  public function test_post_database_has_expected_columns()
  {
    $this->assertTrue(
      Schema::hasColumns('posts', [
        'id', 'user_id', 'title', 'content'
      ]),
      1
    );
  }

  public function test_a_post_belongs_to_a_user()
  {
    $user = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $user->id]);

    $this->assertInstanceOf(User::class, $post->user);
  }
}
