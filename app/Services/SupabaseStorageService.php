<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SupabaseStorageService
{
    /**
     * Store an uploaded file in Supabase Storage if configured, otherwise fall back
     * to the local public disk and return a web-accessible URL or relative path.
     */
    public function upload(UploadedFile $file, string $folder = 'uploads', bool $returnPublicUrl = true): string
    {
        $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_role_key');
        $bucket = (string) config('services.supabase.bucket', 'quickstay-media');

        $extension = $file->getClientOriginalExtension() ?: 'bin';
        $filename = Str::uuid()->toString() . '.' . $extension;
        $objectPath = trim($folder, '/') . '/' . $filename;

        if ($supabaseUrl !== '' && $serviceKey !== '') {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $serviceKey,
                    'apikey' => $serviceKey,
                    'x-upsert' => 'true',
                    'Content-Type' => $file->getMimeType() ?: 'application/octet-stream',
                ])->withBody(
                    file_get_contents($file->getRealPath()),
                    $file->getMimeType() ?: 'application/octet-stream'
                )->post("{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}");

                if ($response->successful()) {
                    return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
                }

                Log::warning('Supabase Storage upload returned non-2xx, falling back to local disk', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            } catch (\Throwable $e) {
                Log::warning('Supabase Storage upload error, falling back to local disk: ' . $e->getMessage());
            }
        }

        // Local public disk fallback (or Vercel /tmp fallback when read-only)
        try {
            $storedPath = $file->storeAs(trim($folder, '/'), $filename, 'public');
            return $returnPublicUrl ? "/storage/{$storedPath}" : $storedPath;
        } catch (\Throwable $e) {
            // If filesystem is read-only (e.g. serverless without Supabase Storage), return data URI for images/PDFs
            $mime = (string) $file->getMimeType();
            if (str_starts_with($mime, 'image/') || $mime === 'application/pdf') {
                $encoded = base64_encode(file_get_contents($file->getRealPath()));
                return "data:{$mime};base64,{$encoded}";
            }
            throw $e;
        }
    }
}
