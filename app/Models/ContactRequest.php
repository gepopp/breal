<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ContactRequest extends Model implements HasMedia
{
    use InteractsWithMedia, SoftDeletes;

    protected $casts = [
        'verified_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    /**
     * Disk for new uploads of the contact form. Uploads sent before 2026-11-15 still live on the `s3_private` disk,
     * every media record keeps the disk it was stored on.
     */
    public const UPLOAD_DISK = 'private_uploads';

    /**
     * When the download links of the uploads in the mails stop working. S3 presigned URLs (signature version 4)
     * must expire in less than one week; exactly seven days is refused now and then, which made the mail fail.
     */
    public static function uploadLinkExpiresAt(): Carbon
    {
        return now()->addDays(6);
    }

    /**
     * The name an upload had on the visitor's computer; on the disk it has a random one. The visitor chose the name,
     * so characters that do not belong in a file name are removed and the extension is that of the stored file.
     */
    public static function uploadName(Media $upload): string
    {
        $name = trim((string) preg_replace('#[\p{C}/\\\\:*?"<>|]+#u', ' ', (string) $upload->name));
        $extension = pathinfo($upload->file_name, PATHINFO_EXTENSION);

        if ($name === '') {
            return $upload->file_name;
        }

        return $extension === '' || strcasecmp(pathinfo($name, PATHINFO_EXTENSION), $extension) === 0 ? $name : $name.'.'.$extension;
    }

    //    public function registerMediaCollections(): void
    //    {
    //        $this->addMediaCollection('uploads')->use;
    //
    //    }

    protected static function booted(): void
    {
        static::addGlobalScope('latest', function (Builder $builder) {
            $builder->orderBy('verified_at', 'DESC');
        });

        static::addGlobalScope('verified', function (Builder $builder) {
            $builder->whereNotNull('verified_at');
        });

        static::addGlobalScope('solved', function (Builder $builder) {
            $builder->whereNull('solved_at');
        });
    }
}
