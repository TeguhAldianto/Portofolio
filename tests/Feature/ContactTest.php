<?php

namespace Tests\Feature;

use App\Actions\SendContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ContactTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('contact_127.0.0.1');
    }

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

    public function test_rate_limiter_blocks_repeated_submissions(): void
    {
        Mail::fake();

        $this->post('/contact', $this->payload())->assertSessionHas('success');
        $this->post('/contact', $this->payload())->assertSessionHas('error');
    }

    public function test_mail_failure_returns_error_message(): void
    {
        $this->mock(SendContactMessage::class)
            ->shouldReceive('handle')
            ->once()
            ->andThrow(new \RuntimeException('SMTP down'));

        $response = $this->post('/contact', $this->payload());

        $response->assertSessionHas('error');
    }
}
