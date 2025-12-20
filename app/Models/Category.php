<?php

namespace App\Models;

use App\Models\MasterItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    
    public function items()
    {
        return $this->belongsToMany(MasterItem::class, 'category_master_item');
    }

}
