<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
// use Illuminate\Mail\Mailables\Content;
// use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

use App\Models\Appointment;

class AppointmentStatusChangedMail extends Mailable // implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Appointment $appointment;
    public string $newStatus;
    public string $recipientName;

    /**
     * Create a new message instance.
     */
    public function __construct(Appointment $appointment, string $newStatus, string $recipientName)
    {
        $this->appointment = $appointment;
        $this->newStatus = $newStatus;
        $this->recipientName = $recipientName;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Appointment ' . ucfirst($this->newStatus))
            ->view('emails.appointments.status_changed')
            ->with([
                'appointment'    => $this->appointment,
                'newStatus'      => $this->newStatus,
                'recipientName'  => $this->recipientName,
            ]);
    }

    /**
     * Get the message envelope.
     */
    /* public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Appointment Status Changed Mail',
        );
    } */

    /**
     * Get the message content definition.
     */
    /* public function content(): Content
    {
        return new Content(
            view: 'view.name',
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
