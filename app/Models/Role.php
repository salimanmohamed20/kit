<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Ability;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Role extends Model
{

protected $guarded=[];

    public function casts(): array
    {
        return [
'abilities' => AsEnumCollection::of(Ability::class),        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
    //
}
