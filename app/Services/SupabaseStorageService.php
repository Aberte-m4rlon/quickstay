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
     * safely without broken /storage links on ephemeral serverless runtimes.
     */
    public function upload(UploadedFile $file, string $folder = 'uploads', bool $returnPublicUrl = true): string
    {
        $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_role_key');
        $bucket = (string) config('services.supabase.bucket', 'quickstay-media');

        $extension = $file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'bin');
        $filename = Str::uuid()->toString() . '.' . $extension;
        $objectPath = trim($folder, '/') . '/' . $filename;
        $mime = (string) ($file->getMimeType() ?: 'application/octet-stream');

        if ($supabaseUrl !== '' && $serviceKey !== '') {
            try {
                $response = $this->putObject($supabaseUrl, $serviceKey, $bucket, $objectPath, $file, $mime);

                // If bucket hasn't been created yet in Supabase Storage, create public bucket and retry once
                if (!$response->successful() && ($response->status() === 404 || str_contains(strtolower($response->body()), 'bucket'))) {
                    $this->ensureBucketExists($supabaseUrl, $serviceKey, $bucket);
                    $response = $this->putObject($supabaseUrl, $serviceKey, $bucket, $objectPath, $file, $mime);
                }

                if ($response->successful()) {
                    return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
                }

                Log::warning('Supabase Storage upload returned non-2xx, falling back', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            } catch (\Throwable $e) {
                Log::warning('Supabase Storage upload error, falling back: ' . $e->getMessage());
            }
        }

        // On Vercel serverless without Supabase Service Role Key, /tmp files are ephemeral and not publicly routed via /storage.
        // Encode small images/PDFs as persistent data URIs in the database so uploads always render cleanly.
        if (getenv('VERCEL')) {
            if ((str_starts_with($mime, 'image/') || $mime === 'application/pdf') && ($file->getSize() ?: 0) <= 2_097_152) {
                $encoded = base64_encode((string) file_get_contents($file->getRealPath()));
                return "data:{$mime};base64,{$encoded}";
            }
            throw new \RuntimeException('File exceeds serverless inline limit (2 MB) and Supabase Storage key is not configured.');
        }

        try {
            $storedPath = $file->storeAs(trim($folder, '/'), $filename, 'public');
            return $returnPublicUrl ? "/storage/{$storedPath}" : $storedPath;
        } catch (\Throwable $e) {
            if (str_starts_with($mime, 'image/') || $mime === 'application/pdf') {
                $encoded = base64_encode((string) file_get_contents($file->getRealPath()));
                return "data:{$mime};base64,{$encoded}";
            }
            throw $e;
        }
    }

    /**
     * Best-effort cleanup of uploaded files when gallery photos or listings are deleted.
     */
    public function deleteByUrl(?string $url): void
    {
        if (!$url || str_starts_with($url, 'data:') || str_starts_with($url, '/images/')) {
            return;
        }

        $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_role_key');
        $bucket = (string) config('services.supabase.bucket', 'quickstay-media');
        $publicPrefix = $supabaseUrl !== '' ? "{$supabaseUrl}/storage/v1/object/public/{$bucket}/" : '';

        if ($publicPrefix !== '' && $serviceKey !== '' && str_starts_with($url, $publicPrefix)) {
            $objectPath = substr($url, strlen($publicPrefix));
            try {
                Http::timeout(4)->withHeaders([
                    'Authorization' => 'Bearer ' . $serviceKey,
                    'apikey' => $serviceKey,
                ])->delete("{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
            } catch (\Throwable $e) {
                Log::warning('Supabase Storage delete skipped: ' . $e->getMessage());
            }
            return;
        }

        if (str_starts_with($url, '/storage/')) {
            $rel = ltrim(substr($url, strlen('/storage/')), '/');
            \Illuminate\Support\Facades\Storage::disk('public')->delete($rel);
        }
    }

    private function putObject(string $supabaseUrl, string $serviceKey, string $bucket, string $objectPath, UploadedFile $file, string $mime)
    {
        return Http::timeout(8)->withHeaders([
            'Authorization' => 'Bearer ' . $serviceKey,
            'apikey' => $serviceKey,
            'x-upsert' => 'true',
            'Content-Type' => $mime,
        ])->withBody(
            (string) file_get_contents($file->getRealPath()),
            $mime
        )->post("{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
    }

    private function ensureBucketExists(string $supabaseUrl, string $serviceKey, string $bucket): void
    {
        try {
            Http::timeout(4)->withHeaders([
                'Authorization' => 'Bearer ' . $serviceKey,
                'apikey' => $serviceKey,
                'Content-Type' => 'application/json',
            ])->post("{$supabaseUrl}/storage/v1/bucket", [
                'id' => $bucket,
                'name' => $bucket,
                'public' => true,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Supabase bucket auto-create skipped: ' . $e->getMessage());
        }
    }
}
