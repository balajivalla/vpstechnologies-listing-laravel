<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
// use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

use App\Models\Appointment;

class AppointmentCreatedBroadcast implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public Appointment $appointment;


    /**
     * Create a new event instance.
     */
    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        //dd('Broadcastingon AppointmentCreatedBroadcast');
        return [
            new Channel('vendor.' . $this->appointment->invitee_id)
        ];
        /* return [
            new PrivateChannel('channel-name'),
        ]; */
    }

    public function broadcastAs()
    {
        return 'AppointmentCreatedBroadcast';
    }

    public function broadcastWith() 
    { 
        //dd('Broadcastingwith AppointmentCreatedBroadcast');
        return [
            'id'    => $this->appointment->id,
            'title' => $this->appointment->title,
            'start' => $this->appointment->start_date,
            'time'  => $this->appointment->start_time,
        ];
        //return ['appointment' => $this->appointment->toArray()]; 
    }
}
