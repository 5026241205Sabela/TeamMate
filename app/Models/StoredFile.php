<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

// shortcut: stores <=5MB uploads as base64 in Postgres so all teammates share files via Aiven; move to S3/R2 when scaling past campus use.
class StoredFile extends Model
{
    protected $table = 'stored_files';

    protected $primaryKey = 'path';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'path',
        'mime_type',
        'size',
        'contents',
        'created_at',
    ];

    /**
     * Per-request cache of path existence in stored_files to avoid repeated queries.
     *
     * @var array<string, bool>
     */
    private static array $existsCache = [];

    /**
     * Clear the in-memory existence cache (used between tests).
     */
    public static function flushCache(): void
    {
        self::$existsCache = [];
    }

    /**
     * Store an uploaded file on the target disk and persist a shared copy in stored_files.
     */
    public static function storeUploaded(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $path = $file->store($directory, $disk);

        if (! $path) {
            return '';
        }

        $rawBytes = $file->get();
        if (! is_string($rawBytes) || $rawBytes === '') {
            $rawBytes = (string) Storage::disk($disk)->get($path);
        }

        $mimeType = $file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream';

        try {
            static::query()->updateOrCreate(
                ['path' => $path],
                [
                    'mime_type' => mb_substr($mimeType, 0, 100),
                    'size' => strlen($rawBytes),
                    'contents' => base64_encode($rawBytes),
                    'created_at' => now(),
                ]
            );
            self::$existsCache[$path] = true;
        } catch (Throwable $exception) {
            Storage::disk($disk)->delete($path);

            throw $exception;
        }

        return $path;
    }

    /**
     * Sync an already-stored local file into the shared stored_files table.
     */
    public static function syncFromLocal(string $path, string $disk): bool
    {
        if (! filled($path) || ! Storage::disk($disk)->exists($path)) {
            return false;
        }

        $fullPath = Storage::disk($disk)->path($path);
        $rawBytes = @file_get_contents($fullPath);

        if ($rawBytes === false) {
            return false;
        }

        $mimeType = mime_content_type($fullPath) ?: 'application/octet-stream';

        static::query()->updateOrCreate(
            ['path' => $path],
            [
                'mime_type' => mb_substr((string) $mimeType, 0, 100),
                'size' => strlen($rawBytes),
                'contents' => base64_encode($rawBytes),
                'created_at' => now(),
            ]
        );

        self::$existsCache[$path] = true;

        return true;
    }

    /**
     * Batch-check database existence for many file paths in a single query (prevents N+1 round-trips).
     *
     * @param  iterable<int|string, string|null>  $paths
     */
    public static function preloadPaths(iterable $paths): void
    {
        $pending = [];

        foreach ($paths as $path) {
            if (! is_string($path) || $path === '' || array_key_exists($path, self::$existsCache)) {
                continue;
            }

            if (Storage::disk('public')->exists($path) || Storage::disk('local')->exists($path)) {
                self::$existsCache[$path] = true;

                continue;
            }

            $pending[$path] = true;
        }

        if ($pending === []) {
            return;
        }

        $lookup = array_keys($pending);
        $found = static::query()
            ->whereIn('path', $lookup)
            ->pluck('path')
            ->all();

        $foundMap = array_fill_keys($found, true);

        foreach ($lookup as $path) {
            self::$existsCache[$path] = isset($foundMap[$path]);
        }
    }

    /**
     * Determine whether a stored file is available either on local disks or in the shared database table.
     *
     * @param  list<string>  $disks
     */
    public static function exists(?string $path, array $disks = ['public', 'local']): bool
    {
        if (! filled($path)) {
            return false;
        }

        foreach ($disks as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return true;
            }
        }

        if (array_key_exists($path, self::$existsCache)) {
            return self::$existsCache[$path];
        }

        return self::$existsCache[$path] = static::query()->where('path', $path)->exists();
    }

    /**
     * Build an HTTP file response from local storage or fall back to the shared database copy.
     *
     * @param  list<string>  $disks
     * @param  array<string, string>  $headers
     */
    public static function toResponse(?string $path, array $disks = ['public', 'local'], array $headers = []): BinaryFileResponse|Response|null
    {
        if (! filled($path)) {
            return null;
        }

        $safeHeaders = array_merge(['X-Content-Type-Options' => 'nosniff'], $headers);

        foreach ($disks as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return response()->file(Storage::disk($disk)->path($path), $safeHeaders);
            }
        }

        $record = static::query()->find($path);

        if (! $record) {
            return null;
        }

        $bytes = base64_decode((string) $record->contents, true);

        if ($bytes === false) {
            return null;
        }

        return response($bytes, 200, array_merge([
            'Content-Type' => $record->mime_type ?: 'application/octet-stream',
            'Content-Length' => (string) strlen($bytes),
        ], $safeHeaders));
    }

    /**
     * Delete a file from local disks and the shared stored_files table.
     *
     * @param  list<string>  $disks
     */
    public static function deletePath(?string $path, array $disks = ['public', 'local']): void
    {
        if (! filled($path)) {
            return;
        }

        foreach ($disks as $disk) {
            Storage::disk($disk)->delete($path);
        }

        static::query()->where('path', $path)->delete();
        self::$existsCache[$path] = false;
    }
}
