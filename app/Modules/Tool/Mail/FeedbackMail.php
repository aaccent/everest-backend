<?php

namespace App\Modules\Tool\Mail;

use App\Modules\Tool\Dto\FeedBack\SendFeedBackDto;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FeedbackMail extends Mailable
{
    use Queueable, SerializesModels;

    public SendFeedBackDto $feedbackDto;

    /**
     * Create a new message instance.
     */
    public function __construct(SendFeedBackDto $feedbackDto)
    {
        $this->feedbackDto = $feedbackDto;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новая заявка на обратную связь',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.feedback',
            with: [
                'name' => $this->feedbackDto->name,
                'phone' => $this->feedbackDto->phone,
                'time' => $this->feedbackDto->time,
                'url' => $this->feedbackDto->url,
            ]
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