<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{

    protected $guarded = ["id"];
    
    public function activities() {
        return $this-> HasMany(Activity::class);
    }
    public function meals() {
        return $this-> HasMany(Meal::class);
    }
}
