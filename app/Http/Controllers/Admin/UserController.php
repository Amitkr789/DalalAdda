<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AdsPost;
use App\Models\UserWallet;
use App\Models\WalletTransaction;
class UserController extends Controller
{
    public function index()
        {
             $users = User::latest()->get();
            return view('admin.pages.users', compact('users'));
        }

        
         public function delete($id)
    {
        User::findOrFail($id)->delete();

        return response()->json([

            'status' => true

        ]);
    }
    public function block($id)
    {
        $user = User::findOrFail($id);

        $user->is_blocked =
            !$user->is_blocked;

        $user->save();

        return response()->json([

            'status' => true,

            'blocked' => $user->is_blocked

        ]);
    }
    public function view($id)
{
    $user = User::with([
        'wallet',
        'transactions'
    ])->findOrFail($id);

    return response()->json([

        'status' => true,

        'data' => $user

    ]);
}

public function walletUpdate(Request $request,$id)
{
    $request->validate([

        'amount' => 'required|numeric|min:1',

        'type' => 'required'

    ]);

    $wallet = UserWallet::firstOrCreate(

        ['user_id' => $id],

        ['credits' => 0]

    );

    if($request->type == 'Credit'){

        $wallet->credits += $request->amount;

    }else{

        $wallet->credits -= $request->amount;

    }

    $wallet->save();

    WalletTransaction::create([

        'user_id' => $id,

        'amount' => $request->amount,

        'type' => $request->type,

        'remark' => $request->remark

    ]);

    return response()->json([

        'status' => true

    ]);
}

public function updateUser(Request $request, $id)
{
    $user = User::findOrFail($id);

    $user->update([

        'name' => $request->name,

        'email' => $request->email,

        'phone' => $request->phone,

        'whatsapp_number' => $request->whatsapp_number,

        'address' => $request->address,

        'bio' => $request->bio,

    ]);

    return response()->json([
        'status' => true
    ]);
}

public function bulkDelete(Request $request)
{
    User::whereIn(
        'id',
        $request->ids
    )->delete();

    return response()->json([
        'status' => true
    ]);
}


public function bulkBlock(Request $request)
{
    $users = User::whereIn(
        'id',
        $request->ids
    )->get();

    foreach($users as $user){

        $user->is_blocked =
            !$user->is_blocked;

        $user->save();
    }

    return response()->json([
        'status' => true
    ]);
}
}
