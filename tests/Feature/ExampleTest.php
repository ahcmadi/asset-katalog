<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_equipments_and_login_renders(): void
    {
        $this->get('/')->assertRedirect('/equipments');
        $this->get('/login')->assertOk();
    }
}
