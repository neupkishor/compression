<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Mail\Message;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data = [];

    /**
     * Create a new job instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::send([], [], function (Message $message) {
            $message->from($this->data['from'], $this->data['fromName'])
                ->to($this->data['to'])
                ->subject($this->data['subject'])
                ->html($this->data['message']);
            $signature = view('filament.pages.email-signature')->render();
            $message->html($this->data['message'].$signature);
            $index = 0;
            $paths = $this->data['attachments']['path'];
            foreach ($paths as $path) {
                $message->attach($path, [
                    'as' => $this->data['attachments']['name'][$index],
                    'mime' => $this->data['attachments']['mime'][$index],
                ]);
                $index++;
            }
        });

    }
}
