<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::latest()->get();

        return view(
            'admin.pages.subscriptions',
            compact('subscriptions')
        );
    }

    public function store(Request $request)
    {
        Subscription::create([

            'title' => $request->title,
            'credits' => $request->credits,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => $request->status

        ]);

        return back()->with(
            'success',
            'Subscription Created Successfully'
        );
    }

    public function update(Request $request, $id)
    {
        $subscription = Subscription::findOrFail($id);

        $subscription->update([

            'title' => $request->title,
            'credits' => $request->credits,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => $request->status

        ]);

        return back()->with(
            'success',
            'Subscription Updated Successfully'
        );
    }

    public function destroy($id)
    {
        $subscription = Subscription::findOrFail($id);

        $subscription->delete();

        return response()->json([
            'success' => true
        ]);
    }
}