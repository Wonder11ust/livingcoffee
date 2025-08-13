<?php

namespace App\Http\Controllers;

use App\Events\KopiDikirimEvent;
use App\Events\NewCoffeeAdded;
use App\Models\Coffee;
use Illuminate\Http\Request;

class CoffeeController extends Controller
{
    public function index()
    {
        $coffees = Coffee::latest()->paginate(6);
        return view('index', [
            'coffees' => $coffees
        ]);
    }

    public function getAllCoffees()
    {
        $coffees = Coffee::latest()->paginate(10);
        return response()->json([
            'status'=>'200',
            'coffees'=>$coffees
        ]);
    }

    public function create()
    {
        return view('coffee.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'cname' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|max:255'
        ]);

        // Create new coffee
        $newCoffee = new Coffee();
        $newCoffee->cname = $validatedData['cname'];
        $newCoffee->price = $validatedData['price'];
        $newCoffee->category = $validatedData['category'];
        $newCoffee->save();

        // Broadcast notification
        broadcast(new KopiDikirimEvent("New coffee '{$validatedData['cname']}' has been added to the menu! 🎉"));
        broadcast(new NewCoffeeAdded($newCoffee));
        return response()->json(['status'=>'success','message'=>'Coffee Added']);
        // return redirect('/coffees')->with('success', 'Coffee added successfully!');
    }

    public function storeData(Request $request)
    {
        $coffee =Coffee::create($request->all());
        broadcast(new NewCoffeeAdded($coffee))->toOthers();
        return response()->json($coffee,201);
    }

    public function kasihKopi()
    {
        $messages = [
            "Ada orang baru kasih kopi! ☕",
            "Someone just shared coffee with everyone! 🎁",
            "Free coffee alert! Come and get it! 🚨",
            "Coffee lover detected! Thanks for sharing! ❤️",
            "The coffee spirit is strong today! ✨"
        ];

        $randomMessage = $messages[array_rand($messages)];
        
        broadcast(new KopiDikirimEvent($randomMessage));

        return response()->json([
            'status' => 'success',
            'message' => 'Kopi notification sent!',
            'time' => now()->format('H:i:s')
        ]);
    }

    public function testNotification()
    {
        $testMessages = [
            "🔔 Test notification at " . now()->format('H:i:s'),
            "📢 WebSocket connection is working perfectly!",
            "🚀 Real-time notifications are active!",
            "⚡ Lightning fast message delivery!",
            "🎉 Your notification system is online!"
        ];

        $randomMessage = $testMessages[array_rand($testMessages)];
        
        broadcast(new KopiDikirimEvent($randomMessage));

        return response()->json([
            'status' => 'success',
            'message' => 'Test notification sent successfully!',
            'time' => now()->format('H:i:s')
        ]);
    }

    // Optional: Method to get coffee statistics
    public function getStats()
    {
        $stats = [
            'total_coffees' => Coffee::count(),
            'categories' => Coffee::distinct('category')->count('category'),
            'average_price' => Coffee::avg('price'),
            'latest_coffee' => Coffee::latest()->first()?->cname ?? 'None'
        ];

        return response()->json($stats);
    }

    // Optional: Method to broadcast custom message
    public function broadcastCustomMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500'
        ]);

        broadcast(new KopiDikirimEvent($request->message));

        return response()->json([
            'status' => 'success',
            'message' => 'Custom message broadcasted!'
        ]);
    }
}