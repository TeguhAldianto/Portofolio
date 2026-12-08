<?php

namespace App\Actions;

use Illuminate\Support\Facades\Mail;

class SendContactMessage
{
    /**
     * @param  array{name: string, email: string, subject: string, message: string}  $data
     */
    public function handle(array $data): void
    {
        Mail::send('emails.contact', $data, function ($m) use ($data) {
            // ponytail: replyTo avoids DMARC/SPF spoofing rejection
            $m->to('aldinamanya08@gmail.com', 'Teguh Aldianto')
                ->replyTo($data['email'], $data['name'])
                ->subject('[Portfolio] '.$data['subject']);
        });
    }
}
