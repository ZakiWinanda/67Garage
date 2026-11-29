<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_active',
        'display_mode',
        'badge_text',
        'title',
        'highlight_title',
        'description',
        'discount_value',
        'discount_label',
        'voucher_code',
        'benefits',
        'button_text',
        'button_link',
        'banner_image',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get benefits as array from newline string
     */
    public function getBenefitsListAttribute(): array
    {
        if (empty($this->benefits)) {
            return [];
        }
        return array_filter(array_map('trim', explode("\n", str_replace("\r", "", $this->benefits))));
    }
}
