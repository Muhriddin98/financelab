<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'locale', 'type', 'name', 'role', 'description',
        'photo', 'sort_order', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    /** Bosh / bilan normalangan rasm URL. */
    protected function photoUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->photo) {
                return null;
            }

            return str_starts_with($this->photo, '/') ? $this->photo : '/'.$this->photo;
        });
    }
}
