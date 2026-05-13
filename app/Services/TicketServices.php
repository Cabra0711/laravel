<?php

namespace App\Services;

use App\Models\Ticket;

class TicketServices
{
    public function GetAllTickets()
    {
        $tickets = Ticket::with('user', 'device')->get();
        return $tickets;


    }

    public function GetTicketById(string $id){
        $ticket = Ticket::with('user', 'device')->find($id);
        if ($ticket == null) {
           return null;
        }
        return $ticket;
    }

    public function CreateTicket($request){
        $ticket = Ticket::create($request)->load('user', 'device');
        return $ticket;
    }
    public function UpdateTicket($request, $id)
    {
        $ticket = Ticket::with('user', 'device')->find($id);
        if ($ticket == null) {
            return null;
        }else{

            $ticket->update($request);
            return $ticket;
        }
    }
    public function DeleteTicket($id){
        $ticket = Ticket::with('user', 'device')->find($id);
        if ($ticket == null) {
            return null;
        }
        else{
            $ticket->delete();
            return 'Ticket borrado con exito';
        }


    }
}
