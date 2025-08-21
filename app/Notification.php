<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['notification_id', 'message','subject', 'sender_id', 'reciever_id' , 'delete_status', 'notification_time'];
}
