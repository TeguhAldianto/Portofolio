<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Hello',
            'message' => 'This is a test message.',
        ], $override);
    }

    public function test_contact_form_submits_successfully(): void
    {
        Mail::fake();

        $response = $this->post('/contact', $this->payload());

        $response->assertSessionHas('success');
    }

    public function test_honeypot_blocks_bot_without_sending_mail(): void
    {
        Mail::fake();

        $response = $this->post('/contact', $this->payload(['website' => 'http://spam.test']));

        $response->assertSessionHas('success');
        Mail::assertNothingSent();
    }

    public function test_invalid_input_is_rejected(): void
    {
        Mail::fake();

        $response = $this->post('/contact', $this->payload(['email' => 'bukan-email']));

        $response->assertSessionHasErrors('email');
        Mail::assertNothingSent();
    }
}
