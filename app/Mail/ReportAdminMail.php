<?php

namespace App\Mail;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReportAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Report $report
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '【ゲームサポート】新しいバグ報告が届きました'
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.report',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
