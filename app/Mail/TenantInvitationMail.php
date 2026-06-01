<?php

namespace App\Mail;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TenantInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $tenant,
        public User $landlord,
        public Unit $unit,
        public string $invitationUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'You have been invited to TenPay');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.tenant-invitation');
    }
}
