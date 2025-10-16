<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['menu_id', 'title', 'description', 'image'];


    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
