<?php
namespace App\Mail;
use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
class NewEnquiryMail extends Mailable {
    use Queueable, SerializesModels;
    public function __construct(public Lead $lead, public string $kind = 'new') {}
    public function envelope(): Envelope {
        $subject = $this->kind === 'status'
            ? 'Lead status updated: '.($this->lead->first_name ?? 'Lead').' #'.$this->lead->id
            : 'New website enquiry: '.($this->lead->metadata['service'] ?? 'Patrozen').' — '.($this->lead->first_name ?? '');
        return new Envelope(subject: $subject);
    }
    public function content(): Content { return new Content(view: 'emails.new-enquiry'); }
}
