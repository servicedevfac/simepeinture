<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Produit;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashadmin()
    {
        $totalmessage = Message::count();
        // $totaluser = User::count();
        $derniersmessage = Message::orderBy('created_at', 'desc')->take(10)->get(); 
        // return view('administration.dashboard', compact('totalproduits', 'totaldevis', 'totalmessage', 'totaluser', 'derniersdevis'));
        return view('administration.dashboard', compact('totalmessage', 'derniersmessage'));
    } 

    public function listemessage()
    {
        $messages = Message::all();
        return view('administration.message.liste', compact('messages'));
    }

    public function showmessage(Message $message)
    {
        return view('administration.message.show', compact('message'));
    }

}
