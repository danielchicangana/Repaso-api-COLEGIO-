<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        
       // $roles=Role::included()->filter()->sort()->getOrPaginate();
        $messages = Message::included()->filter()->sort()->getOrPaginate();
        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $request->validate([
            'sender_id'   => 'required|exists:students,id',
            'receiver_id' => 'required|exists:students,id',
            'content'     => 'required',
        ]);

        $message = Message::create($request->all());
        return response()->json($message);
    }

    public function show($id)
    {
        $message = Message::findOrFail($id);
        return response()->json($message);
    }

    public function update(Request $request, Message $message)
    {
        $request->validate([
            'sender_id'   => 'required|exists:students,id',
            'receiver_id' => 'required|exists:students,id',
            'content'     => 'required',
        ]);

        $message->update($request->all());
        return $message;
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return $message;
    }
}
