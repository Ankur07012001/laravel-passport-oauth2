<?php

namespace Tests\Unit;

use Tests\TestCase;

class RouteTest extends TestCase
{
    public function testuser()
    {
        $response = $this->get('api/user');

        $response->assertStatus(302);
    }
    public function testcreatepost()
    {
        $response = $this->call('POST', 'api/posts/new', [
            "title" => "Hello my name is  server",
            "content" => "ksajhdkaljslkalkjlksdjlkjalkjlksdjlkasjlkjalkjsdlkjalskdjlkajsdlkjalksjdlkajsdjajdlj",
        ]);
        $response->assertStatus(302);
    }
    public function testshowepost()
    {

        $this->withoutExceptionHandling();
        $response = $this->get('api/posts');
        $response->assertStatus(200);
    }
    public function testhome()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }
    public function testdashboard()
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(302);
    }
    public function testclients()
    {
        $response = $this->get('/dashboard/clients');
        $response->assertStatus(302);
    }

    public function testredirecturl()
    {
        $response = $this->get('/redirect');
        $response->assertStatus(302);
    }
}
