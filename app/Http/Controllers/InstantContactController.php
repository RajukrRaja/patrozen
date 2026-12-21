<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Cache\LockTimeoutException;

class InstantContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[+0-9().\s-]{7,20}$/', 'regex:/^(?:\D*\d){7,15}\D*$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'service' => ['required', 'string', 'max:180'],
            'budget' => ['nullable', 'string', 'max:80'],
            'utm_source' => ['nullable','string','max:100','regex:/^[a-z0-9 _.-]+$/i'],
            'utm_medium' => ['nullable','string','max:100','regex:/^[a-z0-9 _.-]+$/i'],
            'utm_campaign' => ['nullable','string','max:100','regex:/^[a-z0-9 _.-]+$/i'],
            'landing_path' => ['nullable','string','max:240','regex:~^/[a-z0-9/_-]*$~i'],
            'enquiry_path' => ['nullable','string','max:240','regex:~^/[a-z0-9/_-]*$~i'],
            'referrer_host' => ['nullable','string','max:253','regex:/^[a-z0-9.-]+$/i'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $description = 'Website enquiry: '.$data['service']
            .(!empty($data['budget']) ? "\nBudget: ".$data['budget'] : '')
            .(!empty($data['message']) ? "\nRequirements: ".$data['message'] : '');
        $phone = preg_replace('/[^0-9+]/', '', $data['phone']);
        $email = $data['email'] ?? null;
        $lock = 'enquiry:'.hash('sha256', json_encode([$phone, $email, $data['name'], $description], JSON_THROW_ON_ERROR));

        try {
            $created = Cache::lock($lock, 10)->block(3, function () use ($data, $description, $phone, $email) {
                $duplicate = Lead::query()
                    ->where('capture_method', 'website')
                    ->where('phone', $phone)
                    ->where('email', $email)
                    ->where('first_name', $data['name'])
                    ->where('description', $description)
                    ->where('created_at', '>=', now()->subMinutes(5))
                    ->exists();

                if (!$duplicate) {
                    $lead = Lead::create([
                        'first_name' => $data['name'],
                        'phone' => $phone,
                        'email' => $email,
                        'capture_method' => 'website',
                        'description' => $description,
                        'metadata' => [
                            'attribution' => array_intersect_key($data, array_flip([
                                'utm_source', 'utm_medium', 'utm_campaign', 'landing_path', 'enquiry_path', 'referrer_host',
                            ])),
                            'service' => $data['service'], 'budget' => $data['budget'] ?? null, 'message' => $data['message'] ?? null],
                    ]);
                }
                return $duplicate ? false : $lead;
            });
        } catch (LockTimeoutException) {
            abort(429, 'Please retry your enquiry shortly.');
        }

        if ($created) {
            try { \App\Services\LeadNotifier::newLead($created); } catch (\Throwable $e) { report($e); }
            try {
                app(\App\Services\Analytics\VisitorTracker::class)->lead($request);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        $message = 'Thank you! Your enquiry has been received.';
        return $request->expectsJson()
            ? response()->json(['message' => $message, 'created' => (bool) $created])
            : redirect()->route('contact')->with('success', $message);
    }
}
