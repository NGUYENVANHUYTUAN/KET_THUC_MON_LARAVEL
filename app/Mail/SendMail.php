<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;
    public $sentData;  //tạo 1 biến lưu dl được gửi đi

    /**
     * Create a new message instance.
     */
    public function __construct($thamso)
    {
        $this->sentData = $thamso;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('danglinhelearning@gmail.com', 'Shop của Tuân'),
            replyTo: [
                new Address('danglinhelearning@gmail.com', 'Shop của Tuân'),
            ],
            subject: $this->sentData['subject'] ?? 'Thông báo từ hệ thống',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.interfaceEmail',
            with: ['sentData' => $this->sentData]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
