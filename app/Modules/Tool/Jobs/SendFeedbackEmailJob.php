<?php

namespace App\Modules\Tool\Jobs;

use App\Modules\Tool\Dto\FeedBack\SendFeedBackDto;
use App\Modules\Tool\Mail\FeedbackMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class SendFeedbackEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public SendFeedBackDto $feedbackDto;

    /**
     * The queue that should be used for the job.
     *
     * @var string
     */
    public string $queue = 'send_email_job';

    /**
     * Create a new job instance.
     *
     * @param SendFeedBackDto $feedbackDto
     * @return void
     */
    public function __construct(SendFeedBackDto $feedbackDto)
    {
        $this->feedbackDto = $feedbackDto;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        $recipientEmail = Config::get('mail.feedback_recipient', 'feedback@example.com');
        Mail::to($recipientEmail)->send(new FeedbackMail($this->feedbackDto));
    }
}