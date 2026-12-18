<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    // 1. Testing pengiriman pesan yang valid
    public function test_valid_contact_is_saved_and_job_is_dispatched(): void
    {
        // Simulasi queue
        Queue::fake();

        // Mengirim data kontak
        $response = $this->post('/contact', [
            'name' => 'Pengunjung Uji',
            'email' => 'uji@example.com',
            'subject' => 'Testing Contact',
            'message' => 'Halo, ini pesan uji dari Feature Test.',
        ]);

        // Memastikan redirect berhasil
        $response->assertRedirect(route('contact'));

        // Memastikan tidak ada error validasi
        $response->assertSessionHasNoErrors();

        // Memastikan pesan sukses muncul
        $response->assertSessionHas(
            'success',
            'Pesan berhasil dikirim!'
        );

        // Memastikan data tersimpan di database
        $this->assertDatabaseHas('contacts', [
            'name' => 'Pengunjung Uji',
            'email' => 'uji@example.com',
            'subject' => 'Testing Contact',
            'message' => 'Halo, ini pesan uji dari Feature Test.',
        ]);

        // Memastikan job dikirim tepat satu kali
        Queue::assertPushed(SendContactNotification::class, 1);
    }


    // 2. Testing data kontak yang tidak valid
    public function test_invalid_contact_is_rejected(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
            'message' => '',
        ]);

        // Memastikan validasi berjalan
        $response->assertSessionHasErrors([
            'name',
            'email',
            'message',
        ]);

        // Memastikan data tidak tersimpan
        $this->assertDatabaseCount('contacts', 0);

        // Memastikan tidak ada job yang dikirim
        Queue::assertNothingPushed();
    }


    // 3. Testing pesan kurang dari 10 karakter
    public function test_short_message_is_rejected(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => 'Klarissa',
            'email' => 'klarissa@example.com',
            'subject' => 'Testing',
            'message' => 'Halo',
        ]);

        $response->assertSessionHasErrors('message');

        $this->assertDatabaseCount('contacts', 0);

        Queue::assertNothingPushed();
    }


    // 4. Testing format email yang salah
    public function test_invalid_email_is_rejected(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => 'Klarissa',
            'email' => 'email-tidak-valid',
            'subject' => 'Testing Email',
            'message' => 'Ini merupakan pesan pengujian email.',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertDatabaseCount('contacts', 0);

        Queue::assertNothingPushed();
    }


    // 5. Testing pengiriman kontak tanpa subject
    public function test_contact_can_be_submitted_without_subject(): void
    {
        Queue::fake();

        $response = $this->post('/contact', [
            'name' => 'Pengunjung',
            'email' => 'pengunjung@example.com',
            'message' => 'Pesan ini dikirim tanpa menggunakan subject.',
        ]);

        $response->assertRedirect(route('contact'));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('contacts', [
            'email' => 'pengunjung@example.com',
        ]);

        Queue::assertPushed(SendContactNotification::class, 1);
    }
}