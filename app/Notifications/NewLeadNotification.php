<?php
namespace App\Notifications;
use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
class NewLeadNotification extends Notification {
    use Queueable;
    public function __construct(public Lead $lead, public string $kind = 'new') {}
    public function via(object $notifiable): array { return ['database']; }
    public function toArray(object $notifiable): array {
        return [
            'kind' => $this->kind,
            'lead_id' => $this->lead->id,
            'name' => trim(($this->lead->first_name ?? '').' '.($this->lead->last_name ?? '')),
            'phone' => $this->lead->phone,
            'email' => $this->lead->email,
            'service' => $this->lead->metadata['service'] ?? null,
            'budget' => $this->lead->metadata['budget'] ?? null,
            'message' => $this->kind === 'status' ? 'Lead status updated' : 'New website enquiry received',
            'url' => url('/admin/leads/'.$this->lead->id),
        ];
    }
}
