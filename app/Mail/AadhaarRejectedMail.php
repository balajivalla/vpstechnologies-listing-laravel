<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AadhaarRejectedMail extends Mailable
{
    use Queueable, SerializesModels;
    public $vendor;
    public $reason;

    /**
     * Create a new message instance.
     */
    public function __construct($vendor, string $reason)
    {
        $this->vendor = $vendor;
        $this->reason = $reason;
    }

    public function build()
    {
        return $this->subject('Your Aadhaar upload has been rejected')
                    ->markdown('emails.aadhaar.rejected')
                    ->with([
                       'vendor' => $this->vendor,
                       'reason' => $this->reason,
                    ]);
    }

    /**
     * Get the message envelope.
     */
    /* public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Aadhaar Rejected Mail',
        );
    } */

    /**
     * Get the message content definition.
     */
    /* public function content(): Content
    {
        return new Content(
            markdown: 'emails.aadhaar.rejected',
        );
    } */

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    /* public function attachments(): array
    {
        return [];
    } */
}
