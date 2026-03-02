<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'id_group',
        'name'
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'id_group');
    }

    public function price(): HasOne
    {
        return $this->hasOne(Price::class, 'id_product');
    }
}
