<?php

namespace App\Filament\Pages;

use App\Jobs\SendEmailJob;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Queue;

class SendEmailPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-at-symbol';

    protected static ?string $navigationLabel = 'Send Email';

    protected string $view = 'filament.pages.send-email-page';

    public $from;

    public $fromName;

    public $to = '';

    public $subject = '';

    public $message = '';

    public $attachments = [];

    public function __construct()
    {
        $this->from = config('mail.from.address');
        $this->fromName = config('mail.from.name');

    }

    protected function getFormSchema(): array
    {
        return [
            TextInput::make('from')
                ->email()
                ->required()
                ->disabled(),

            TagsInput::make('to')
                ->placeholder('test@test.com')
                ->nestedRecursiveRules(['email'])
                ->required(),

            TextInput::make('subject')
                ->required(),

            RichEditor::make('message')
                ->required(),

            FileUpload::make('attachments')
                ->multiple(),
        ];
    }

    public function sendEmail()
    {
        $attachments = [
            'path' => [],
            'name' => [],
            'mime' => [],
        ];
        foreach ($this->attachments as $attachment) {
            $attachments['path'][] = $attachment->getRealPath();
            $attachments['name'][] = $attachment->getClientOriginalName();
            $attachments['mime'][] = $attachment->getClientMimeType();
        }
        $data = [
            'subject' => $this->subject,
            'message' => $this->message,
            'from' => config('mail.from.address'),
            'fromName' => config('mail.from.name'),
            'to' => $this->to,
            'attachments' => $attachments,
        ];
        Queue::push(new SendEmailJob($data));

        Notification::make()
            ->title('Email sent successfully!')
            ->success()
            ->send();

        $this->form->fill([
            'subject' => '',
            'message' => '',
            'to' => '',
            'attachments' => [],
        ]);
    }

    public function mount(): void
    {
        $this->form->fill([
            'subject' => $this->subject,
            'message' => $this->message,
            'from' => $this->from,
            'fromName' => $this->fromName,
            'to' => $this->to,
            'attachments' => $this->attachments,
        ]);
    }
}
