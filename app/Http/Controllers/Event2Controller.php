<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function show(Event $event)
    {
        $event->loadMin('tikets', 'harga');
        return view('events.show', compact('event'));
    }
}
