<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\InquiryConfirmation;
use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        // Save the enquiry before attempting email delivery.
        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        $reference = 'AGNI-' . $inquiry->id;

        try {
            Mail::to($inquiry->email)->send(
                new InquiryConfirmation(
                    customerName: $inquiry->name,
                    reference: $reference,
                )
            );
        } catch (Throwable $exception) {
            Log::error('Inquiry confirmation email failed.', [
                'inquiry_id' => $inquiry->id,
                'exception_type' => get_class($exception),
                'error' => $exception->getMessage(),
            ]);
        }

        return response()->json([
            'message' => 'Your message has been received. Our team will contact you.',
            'reference' => $reference,
        ], 201);
    }
}