<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    protected $fillable = [
        'gallery_category_id',
        'title',
        'description',
        'type',
        'file_path',
        'video_url',
        'thumbnail_path',
        'metadata',
        'is_featured',
        'is_active',
        'sort_order',
        'taken_at',
        'photographer'
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'taken_at' => 'datetime'
    ];

    protected $appends = [
        'file_url',
        'thumbnail_url',
        'video_embed_url'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    public function getFileUrlAttribute()
    {
        if ($this->type === 'image' && $this->file_path) {
            return Storage::url($this->file_path);
        }
        return null;
    }

    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail_path) {
            return Storage::url($this->thumbnail_path);
        }
        
        // For images, use the original file as thumbnail
        if ($this->type === 'image' && $this->file_path) {
            return Storage::url($this->file_path);
        }
        
        return null;
    }

    public function getVideoEmbedUrlAttribute()
    {
        if ($this->type !== 'video' || !$this->video_url) {
            return null;
        }

        $url = $this->video_url;

        // YouTube - Multiple URL formats
        // https://www.youtube.com/watch?v=VIDEO_ID
        // https://youtu.be/VIDEO_ID
        // https://youtube.com/watch?v=VIDEO_ID
        // https://m.youtube.com/watch?v=VIDEO_ID
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches)) {
            $videoId = $matches[1];
            // Use YouTube's recommended embed format with si parameter for better compatibility
            return "https://www.youtube.com/embed/{$videoId}?si=" . substr(md5($videoId . time()), 0, 16);
        }

        // Vimeo
        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            return "https://player.vimeo.com/video/{$matches[1]}";
        }

        // If it's already an embed URL, return as is
        if (strpos($url, 'embed') !== false) {
            return $url;
        }

        // For other video URLs, return null to show fallback
        return null;
    }

    public function getVideoThumbnailAttribute()
    {
        if ($this->thumbnail_path) {
            return $this->thumbnail_url;
        }

        if ($this->type !== 'video' || !$this->video_url) {
            return null;
        }

        // YouTube thumbnail - Updated regex
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->video_url, $matches)) {
            return "https://img.youtube.com/vi/{$matches[1]}/maxresdefault.jpg";
        }

        // Vimeo thumbnail would require API call, so return null
        return null;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeImages($query)
    {
        return $query->where('type', 'image');
    }

    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('gallery_category_id', $categoryId);
    }
}
