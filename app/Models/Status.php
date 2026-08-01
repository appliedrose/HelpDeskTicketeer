<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    public function ticket(){
        return $this->hasMany(Ticket::class);
    }
    
    protected static function booted(): void
    {
        static::creating(function (Status $status) {
            if (empty($status->color)) {
                $status->color = 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300';
            }
        });

    }
}