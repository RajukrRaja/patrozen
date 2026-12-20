<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Admin\AiCallCOntroller;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatProxyController extends Controller
{
    public function chat(Request $request, AiCallCOntroller $chat)
    {
        return $chat->chat($request);
    }
}
