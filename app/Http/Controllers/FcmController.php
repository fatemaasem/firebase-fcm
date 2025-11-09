<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FcmController extends Controller
{
    // ✅ إرسال إشعار FCM
    public function sendNotification(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'title' => 'required|string',
            'body'  => 'required|string',
        ]);

        $factory = (new Factory)->withServiceAccount(config('firebase.credentials.file'));
        $messaging = $factory->createMessaging();

        $message = CloudMessage::withTarget('token', $request->token)
            ->withNotification(Notification::create($request->title, $request->body));

        $messaging->send($message);

        return response()->json(['message' => 'Notification sent successfully']);
    }
}
