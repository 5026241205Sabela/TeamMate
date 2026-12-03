<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Post extends Model
{
    protected $table = 'posts';

    protected $primaryKey = 'post_id';

    public $timestamps = false;

    protected $fillable = [
        'account_id',
        'category_id',
        'title',
        'description',
        'poster',
        'member_criteria',
        'needed_members',
        'post_status',
        'date_created',
        'status_change_time',
        'deletion_schedule',
    ];

    protected function casts(): array
    {
        return [
            'needed_members' => 'integer',
            'date_created' => 'datetime',
            'status_change_time' => 'datetime',
            'deletion_schedule' => 'datetime',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id', 'account_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function joinRequests(): HasMany
    {
        return $this->hasMany(JoinRequest::class, 'post_id', 'post_id');
    }

    public function acceptedJoinRequests(): HasMany
    {
        return $this->hasMany(JoinRequest::class, 'post_id', 'post_id')
            ->where('request_status', 'accepted')
            ->orderBy('request_date')
            ->orderBy('request_id');
    }

    /**
     * Total number of teammates needed for this recruitment post.
     */
    public function neededMembers(): int
    {
        return max(1, (int) ($this->needed_members ?? 1));
    }

    /**
     * Number of applicants already accepted for this post.
     */
    public function acceptedMembersCount(): int
    {
        if (isset($this->accepted_join_requests_count)) {
            return (int) $this->accepted_join_requests_count;
        }

        if ($this->relationLoaded('acceptedJoinRequests')) {
            return $this->acceptedJoinRequests->count();
        }

        return $this->acceptedJoinRequests()->count();
    }

    /**
     * Remaining open slots before recruitment quota is full.
     */
    public function remainingSlots(): int
    {
        return max(0, $this->neededMembers() - $this->acceptedMembersCount());
    }

    /**
     * Percentage (0-100) of needed teammate slots currently filled.
     */
    public function fillPercentage(): int
    {
        return (int) min(100, round(($this->acceptedMembersCount() / $this->neededMembers()) * 100));
    }

    /**
     * Extract up to 4 short skill/role tags when criteria is written as comma or line-separated keywords.
     *
     * @return list<string>
     */
    public function criteriaTags(): array
    {
        $raw = trim((string) $this->member_criteria);

        if ($raw === '' || (! str_contains($raw, ',') && ! str_contains($raw, "\n") && ! str_contains($raw, ';'))) {
            return [];
        }

        $parts = collect(preg_split('/[,;\r\n]+/', $raw) ?: [])
            ->map(fn (string $part): string => trim(ltrim($part, "-•* \t")))
            ->filter(fn (string $part): bool => $part !== '')
            ->values();

        if ($parts->count() < 2) {
            return [];
        }

        // Only render as skill chips when every segment looks like a concise keyword/role, not a prose sentence.
        $isKeywordList = $parts->every(function (string $part): bool {
            if (mb_strlen($part) > 22) {
                return false;
            }

            if (preg_match('/^(or|and|atau|dan)\s+/i', $part) === 1) {
                return false;
            }

            return count(preg_split('/\s+/', $part) ?: []) <= 3;
        });

        if (! $isKeywordList) {
            return [];
        }

        return $parts->unique()->take(4)->values()->all();
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'post_id', 'post_id');
    }

    /**
     * Determine whether the competition poster file exists on local or shared database storage.
     */
    public function hasPosterFile(): bool
    {
        return StoredFile::exists($this->poster, ['public', 'local']);
    }

    /**
     * Return the application route URL for serving the competition poster, or null when unavailable.
     */
    public function posterUrl(): ?string
    {
        return $this->hasPosterFile()
            ? route('posts.poster', $this->post_id)
            : null;
    }

    /**
     * Delete the post along with all related join requests, requirement files, reports, and stored files.
     */
    public function deleteWithRelations(): void
    {
        $filePaths = [];
        $posterPath = $this->poster;

        DB::transaction(function () use (&$filePaths, $posterPath): void {
            $joinRequests = $this->joinRequests()->with('requirementFile')->get();

            $filePaths = $joinRequests
                ->pluck('requirementFile.file_location')
                ->filter()
                ->values()
                ->all();

            if ($joinRequests->isNotEmpty()) {
                RequirementFile::query()
                    ->whereIn('request_id', $joinRequests->pluck('request_id'))
                    ->delete();
            }

            $this->joinRequests()->delete();
            $this->reports()->delete();
            $this->delete();

            DB::afterCommit(function () use ($filePaths, $posterPath): void {
                foreach ($filePaths as $path) {
                    StoredFile::deletePath($path, ['local']);
                }

                if (filled($posterPath)) {
                    StoredFile::deletePath($posterPath, ['public', 'local']);
                }
            });
        });
    }
}
