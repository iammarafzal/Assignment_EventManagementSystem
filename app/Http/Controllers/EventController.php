<?php
namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    private function checkAccess($request){
        $secretToken = 'EVENT-API-2025';
        $userToken = $request->header('X-Access-Key');
        return $userToken === $secretToken;
    }

    public function getEvents(Request $request)
    {
        if (!$this->checkAccess($request)) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Unauthorized access'
            ], 401);
        }

        $events = Event::all(['id', 'title', 'date', 'location']);
        return response()->json([
            'status' => 'success', 
            'data' => $events
        ], 200);
    }

    public function store(Request $request){
        if (!$this->checkAccess($request)) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Unauthorized access'
            ], 401);
        }

        $request->validate([
            'title' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string',
        ]);

        $event = new Event();
        $event->title = $request->title;
        $event->date = $request->date;
        $event->location = $request->location;
        $event->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Event created successfully',
            'data' => $event
        ], 201);
    }

    // 3. GET A SINGLE EVENT BT ID (GET)
    public function show(Request $request, $id){
        if (!$this->checkAccess($request)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access'
            ], 401);
        }

        $event = Event::find($id);

        if (!$event){
            return response()->json([
                'status' => 'error',
                'message' => 'Event not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $event
        ], 200);
    }

    // DELETE AN EVENT (DELETE)
    public function destroy(Request $request, $id){
        if (!$this->checkAccess($request)){
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access'
            ], 401);
        }

        $event = Event::find($id);
        if (!$event){
            return response()->json([
                'status' => 'error',
                'message' => 'Event not found'
            ], 404);
        }
        $event->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Event deleted successfully'
        ], 200);
    }
}