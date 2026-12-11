<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResourceCategory extends Model
{
    protected $fillable = ['organization_id', 'name', 'unit'];

    public function stocks(): HasMany
    {
        return $this->hasMany(ResourceStock::class);
    }
}
