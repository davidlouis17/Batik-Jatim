<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Batik extends Model
{
    protected $fillable = [
        'name','slug','origin','philosophy','image',
        'link_ecommerce','instagram','facebook','tiktok','website',
        'category_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
