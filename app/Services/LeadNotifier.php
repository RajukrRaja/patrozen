<?php
namespace App\Services;
use App\Mail\EnquiryAutoReplyMail;
use App\Mail\NewEnquiryMail;
use App\Models\Lead;
use App\Models\User;
use App\Notifications\NewLeadNotification;
use Illuminate\Support\Facades\Mail;
class LeadNotifier {
    public static function newLead(Lead $lead): void {
        try {
            $recipients = array_filter(array_map('trim', explode(',', env('LEAD_NOTIFY_EMAILS', 'sales@patrozen.com,admin@patrozen.com'))));
            foreach ($recipients as $to) { Mail::to($to)->send(new NewEnquiryMail($lead, 'new')); }
            if (!empty($lead->email)) { Mail::to($lead->email)->send(new EnquiryAutoReplyMail($lead)); }
        } catch (\Throwable $e) { report($e); }
        try {
            $admins = User::query()->where('role', 'admin')->get();
            if ($admins->isEmpty()) { $admins = User::query()->limit(5)->get(); }
            foreach ($admins as $admin) { $admin->notify(new NewLeadNotification($lead, 'new')); }
        } catch (\Throwable $e) { report($e); }
    }
    public static function statusChanged(Lead $lead): void {
        try {
            $recipients = array_filter(array_map('trim', explode(',', env('LEAD_NOTIFY_EMAILS', 'sales@patrozen.com,admin@patrozen.com'))));
            foreach ($recipients as $to) { Mail::to($to)->send(new NewEnquiryMail($lead, 'status')); }
            $admins = User::query()->where('role', 'admin')->get();
            foreach ($admins as $admin) { $admin->notify(new NewLeadNotification($lead, 'status')); }
        } catch (\Throwable $e) { report($e); }
    }
}
