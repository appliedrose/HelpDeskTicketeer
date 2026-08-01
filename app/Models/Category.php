<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function ticket(){
        return $this->hasMany(Ticket::class);
    }

    protected static function booted(){
        static::creating(function (Category $category) {
            if (empty($category->color)) {
                $category->color = 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300';
            }
        });
        }
}
