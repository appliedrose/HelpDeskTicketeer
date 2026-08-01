<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    //
    protected $fillable = ['title', 'content', 'misc',
                            'category_id', 'status_id',
                            'handled_by','created_by'];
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
    public function replies()
    {
        return $this->hasMany(TicketReply::class)->orderBy('created_at');
    }
    // default value(s) on creation
    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            if (empty($ticket->status_id)) {
                $ticket->status_id = status_id('active');
            }
        });
    }
}
