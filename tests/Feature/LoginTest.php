<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    /**
     * DUPL-01-05: Pengujian Login dengan mengosongkan kolom Email.
     */
    public function test_login_gagal_karena_email_kosong()
    {
        // 1. Simulasikan pengiriman data POST langsung ke controller
        $response = $this->post('/login', [
            'email' => '', // kosong
            'password' => 'password123',
        ]);

        // sistem menolak
        $response->assertStatus(302);

        // sistem mendeeksi error variabel email
        $response->assertSessionHasErrors('email');
    }

    /**
     * DUPL-01-06: Pengujian Login dengan mengosongkan kolom Password.
     */
    public function test_login_gagal_karena_password_kosong()
    {
        // 1. Simulasikan pengiriman data POST
        $response = $this->post('/login', [
            'email' => 'test@email.com',
            'password' => '', // kosong
        ]);

        // sistem menolak
        $response->assertStatus(302);
        
        // sistem mendeeksi error variabel password
        $response->assertSessionHasErrors('password');
    }
}