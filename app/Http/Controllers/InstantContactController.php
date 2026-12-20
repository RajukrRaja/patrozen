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
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $description = 'Website enquiry: '.$data['service']
            .(!empty($data['budget']) ? "\nBudget: ".$data['budget'] : '')
            .(!empty($data['message']) ? "\nRequirements: ".$data['message'] : '');
        $phone = preg_replace('/[^0-9+]/', '', $data['phone']);
        $email = $data['email'] ?? null;
        $lock = 'enquiry:'.hash('sha256', json_encode([$phone, $email, $data['name'], $description], JSON_THROW_ON_ERROR));

        try {
            Cache::lock($lock, 10)->block(3, function () use ($data, $description, $phone, $email) {
                $duplicate = Lead::query()
                    ->where('capture_method', 'website')
                    ->where('phone', $phone)
                    ->where('email', $email)
                    ->where('first_name', $data['name'])
                    ->where('description', $description)
                    ->where('created_at', '>=', now()->subMinutes(5))
                    ->exists();

                if (!$duplicate) {
                    Lead::create([
                        'first_name' => $data['name'],
                        'phone' => $phone,
                        'email' => $email,
                        'capture_method' => 'website',
                        'description' => $description,
                        'metadata' => ['service' => $data['service'], 'budget' => $data['budget'] ?? null, 'message' => $data['message'] ?? null],
                    ]);
                }
            });
        } catch (LockTimeoutException) {
            abort(429, 'Please retry your enquiry shortly.');
        }

        $message = 'Thank you! Your enquiry has been received.';
        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : redirect()->route('contact')->with('success', $message);
    }
}
