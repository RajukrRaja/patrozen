<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
class BlogPost extends Model
{
    protected $fillable = ['slug','title','excerpt','content','category','category_slug','tags','featured_image','image_alt','meta_title','meta_description','focus_keyword','status','published_at','noindex','author_id'];
    protected function casts(): array { return ['tags'=>'array','published_at'=>'datetime','noindex'=>'boolean']; }
    /**
     * Production releases can contain the blog code before the separately
     * approved additive migration has been applied. Never query partial storage.
     */
    public static function storageReady(): bool
    {
        return Schema::hasTable('blog_posts') && Schema::hasColumns('blog_posts', [
            'id', 'slug', 'title', 'excerpt', 'content', 'category', 'category_slug',
            'tags', 'featured_image', 'image_alt', 'meta_title', 'meta_description',
            'focus_keyword', 'status', 'published_at', 'noindex', 'author_id',
            'created_at', 'updated_at',
        ]);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if (!static::storageReady()) {
            return null;
        }

        return parent::resolveRouteBinding($value, $field);
    }

    public function scopePublished($query)
    {
        return $query->where('status','published')->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function getDisplayStatusAttribute(): string
    {
        return $this->status === 'published' && $this->published_at?->isFuture() ? 'scheduled' : $this->status;
    }
    public function renderedContent(): string
    {
        return Str::markdown($this->content, ['html_input'=>'strip','allow_unsafe_links'=>false,'max_nesting_level'=>20]);
    }
}
