<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Staudenmeir\LaravelAdjacencyList\Eloquent\Traits\HasAdjacencyList;
use Staudenmeir\LaravelAdjacencyList\Eloquent\Relations\HasManyOfDescendants;

class Group extends Model
{
    use HasAdjacencyList;

    public $timestamps = false;

    public function getParentKeyName(): string
    {
        return 'id_parent';
    }

    protected $fillable = [
        'id_parent',
        'name'
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'id_parent');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Group::class, 'id_parent');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'id_group');
    }

    public function allProducts(): HasManyOfDescendants
    {
        return $this->hasManyOfDescendantsAndSelf(Product::class, 'id_group');
    }
}
