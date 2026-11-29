<?php

namespace App\Http\Middleware;

use App\Support\RichText;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeRichTextInput
{
    private const FIELDS = ['description', 'summary', 'event_info', 'invitation_message', 'supporting_data', 'verification_notes', 'body', 'note', 'reason'];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH')) {
            $request->merge($this->sanitizeFields($request->all()));
        }

        return $next($request);
    }

    private function sanitizeFields(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->sanitizeFields($value);
            } elseif (in_array($key, self::FIELDS, true) && is_string($value)) {
                $data[$key] = RichText::sanitize($value);
            }
        }

        return $data;
    }
}
