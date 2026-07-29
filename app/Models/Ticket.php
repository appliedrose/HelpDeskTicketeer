<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    //
    protected $fillable = ['title', 'content', 'category'];
    protected $attributes = [
        'status' => "active"
    ];

    // relationship with status/category
    public function status()
    {
        return $this->belongsTo(Status::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    //user relationsip
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
    //ticktreply
    public function repliees()
    {
        return $this->hasMany(TicketReply::class);
    }
}
