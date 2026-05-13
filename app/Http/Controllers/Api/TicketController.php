<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketServices;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    private readonly TicketServices $ticket;
    public function __construct(TicketServices $ticket){
        $this->ticket = $ticket;
    }

    public function index(){
        return response()->json($this->ticket->GetAllTickets());
    }

    public function store(Request $request)
    {

        return response()->json($this->ticket->CreateTicket($request->validate(['title', 'description',])));
    }

    public function show(string $id)
    {
        $result = $this->ticket->GetTicketById($id);
        if($result === null){
            return response()->json(["message" => "Ticket not found"], 404);
        }
        else{
            return response()->json($result);
        }

    }

    public function update(Request $request, string $id){
        $result = $this->ticket->UpdateTicket($request , $id);
        $data = $request->validate(['title', 'description',]);

        if ($result === null){

            return response()->json('el ticket no pudo ser actualizado', 404);
        }else{
            return response()->json($result, 201);
        }


    }

    public function destroy(string $id){
        $result = $this->ticket->DeleteTicket($id);

        if ($result === null){

            return response()->json('el ticket no pudo ser eliminado', 404);
        }
        return response()->json($result, 200);
    }
}
