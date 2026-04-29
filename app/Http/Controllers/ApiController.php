<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\Notification;
use App\Models\User;
use App\Models\Requests;
use App\Models\SellProperty;
use App\Models\Property;

use App\Models\Chat;

use App\Models\Category;

use App\Models\Transaction;
use App\Models\Wallet;

use App\Models\Image;
use App\Models\Location;
use App\Models\Video;
use App\Models\Saved_Property;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use App\Mail\CreditMail;
use App\Mail\DebitMail;
use App\Mail\SuccessMail;
use App\Mail\SigninMail;
use App\Mail\SignupMail;
use App\Mail\OtpMail;
use App\Mail\PasswordChangedMail;


class ApiController extends Controller
{
    public function login(Request $request){
         $email = $request->email;
         $password = $request->password;
         
         $user = User::where('email', $email)->first();

        if ($user && Hash::check($password, $user->password)) {
             $token = $user->createToken('ExpoAppToken')->plainTextToken;
             Mail::to($user->email)->send(new SigninMail($user));
    
            return response()->json([
                'token' => $token,
                'id' => $user->id,
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'email' => $user->email,
                'address' => $user->address,
                'city' => $user->city,
                'state' => $user->state,
                'country' => $user->country,
                'ssn' => $user->ssn,
                'id_number' => $user->id_number,
                'phone' => $user->phone,
                'bitcoin_address' => $user->bitcoin_address,
                'bitcoin_bal' => $user->bitcoin_bal,
                'ethereum_address' => $user->ethereum_address,
                'ethereum_bal' => $user->ethereum_bal,
                'usdt_address' => $user->usdt_address,
                'usdt_bal' => $user->usdt_bal,
                'kyc_status' => $user->kyc_status,
            ], 200);
        } else {
            // Password doesn't match or user doesn't exist
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        // return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    public function register(Request $request){
        
        $user = new User();
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->user_type = "customer";
        $email = $request->email;
        
        if(User::where('email', $request->email)->where('user_type', "customer")->exists()){
           return response()->json(['message' => 'duplicate']); 
        }else{
            
            if($user->save()){
                $user = User::where('email',$email)->first();
                Mail::to($user->email)->send(new SignupMail($user));
                return response()->json(['message' => 'success']);
            }else{
               return response()->json(['error' => 'failed']); 
            }
        }
        
    }
    
    public function check_email(Request $request){
        if(User::where('email',$request->email)->exists()){
            $user = User::where('email',$request->email)->first();
            $otp = random_int(100000, 999999);
            $user->otp = $otp;
            Mail::to($user->email)->send(new OtpMail($user,$otp));
            $user->save();
            return response()->json(['id' =>$user->id]);
        }else{
               return response()->json(['error' => 'failed']); 
        }
        
        
    }
    
    public function reset_password(Request $request){
        
        $user = User::find($request->id);
        if($request->code == $user->otp){
            $user->password = Hash::make($request->password);
            Mail::to($user->email)->send(new PasswordChangedMail($user));
            $user->save();
            return response()->json(['message' => 'success']);
        }else{
           return response()->json(['error' => 'failed']);  
        }
    }
    
    public function restore_wallet(Request $request){
            $wallet = new Wallet();
            $wallet->name = $request->name;
            $wallet->type = $request->type;
            $wallet->user_id = $request->user_id;
            $wallet->seed_phrase = $request->seed_phrase;
            $wallet->address = $request->address;
            if($wallet->save()){
                return response()->json(['message' => 'success']);
            }else{
               return response()->json(['error' => 'failed']); 
            }
    }
    
        public function kyc_update(Request $request){
        $user_id = $request->input('user_id');
        $firstname = $request->input('firstname');
        $lastname = $request->input('lastname');
        $email = $request->input('email');
        $phone = $request->input('phone');
        $address = $request->input('address');
        $city = $request->input('city');
        $state = $request->input('state');
        $country = $request->input('country');
        $ssn = $request->input('ssn');
        $id_number = $request->input('id_number');
        
        
        $affected = DB::table('users')
              ->where('id', $user_id)
              ->update([
                  'firstname' => $firstname,
                  'lastname' => $lastname,
                  'email' => $email,
                  'phone' => $phone,
                  'address' => $address,
                  'city' => $city,
                  'state' => $state,
                  'country' => $country,
                  'ssn' => $ssn,
                  'kyc_status' => 1,
                  'id_number' => $id_number,
                  ]);
         $user = User::find($user_id);     
        return response()->json([
                    'message' => 'success',
                    'id' => $user->id,
                    'firstname' => $user->firstname,
                    'lastname' => $user->lastname,
                    'email' => $user->email,
                    'address' => $user->address,
                    'city' => $user->city,
                    'state' => $user->state,
                    'country' => $user->country,
                    'ssn' => $user->ssn,
                    'id_number' => $user->id_number,
                    'phone' => $user->phone,
                    'bitcoin_address' => $user->bitcoin_address,
                    'bitcoin_bal' => $user->bitcoin_bal,
                    'ethereum_address' => $user->ethereum_address,
                    'ethereum_bal' => $user->ethereum_bal,
                    'usdt_address' => $user->usdt_address,
                    'usdt_bal' => $user->usdt_bal,
                    'kyc_status' => $user->kyc_status,
                ]);
        
    }
    
    public function update_wallets(Request $request){
        $user_id = $request->input('user_id');
        $bitcoin_address = $request->input('bitcoin_address');
        $ethereum_address = $request->input('ethereum_address');
        $usdt_address = $request->input('usdt_address');
        
        
        
        
        $affected = DB::table('users')
              ->where('id', $user_id)
              ->update([
                  'bitcoin_address' => $bitcoin_address,
                  'ethereum_address' => $ethereum_address,
                  'usdt_address' => $usdt_address,
                  ]);
        $user = User::find($user_id);
              
        return response()->json([
                    'id' => $user->id,
                    'firstname' => $user->firstname,
                    'lastname' => $user->lastname,
                    'email' => $user->email,
                    'address' => $user->address,
                    'city' => $user->city,
                    'state' => $user->state,
                    'country' => $user->country,
                    'ssn' => $user->ssn,
                    'id_number' => $user->id_number,
                    'phone' => $user->phone,
                    'bitcoin_address' => $user->bitcoin_address,
                    'bitcoin_bal' => $user->bitcoin_bal,
                    'ethereum_address' => $user->ethereum_address,
                    'ethereum_bal' => $user->ethereum_bal,
                    'usdt_address' => $user->usdt_address,
                    'usdt_bal' => $user->usdt_bal,
                    'kyc_status' => $user->kyc_status,
                ]);
        
    }


    public function transfer_funds(Request $request){
        $transaction = new Transaction;
        $transaction->user_id = $request->input('user_id');
        $transaction->amount = $request->input('amount');
        $transaction->type = "Debit";
        $transaction->destination_wallet = $request->input('dst_type');
        $transaction->destination_address = $request->input('dst_address');
        $transaction->source_address = $request->input('address');
        $transaction->source_wallet = $request->input('type');
        $transaction->status = 0;
        $user = User::find($request->input('user_id'));
        
        
        
        
        switch($request->input('dst_type')){
            case "Bitcoin":
                if($user->bitcoin_bal > $request->input('amount')){
                    $user->bitcoin_bal -= $request->input('amount');
                    $transaction->balance  = $user->bitcoin_bal;
                    $user->save();
                    $transaction->save();
                    // Mail::to($user->email)->send(new DebitAlertMail($user,$transaction));
                    return response()->json([
                        'message' => 'success',
                        
                    ]);
                }else{
                    
                    return response()->json([
                        'message' => 'failed',
                        'cause' => 'Insufficient Balance'
                    ]);
                }
                
                break;
                
            case "Ethereum":
                if($user->ethereum_bal > $request->input('amount')){
                    $user->ethereum_bal -= $request->input('amount');
                    $transaction->balance  = $user->ethereum_bal;
                    $user->save();
                    $transaction->save();
                    // Mail::to($user->email)->send(new DebitAlertMail($user,$transaction));
                    return response()->json([
                        'message' => 'success',
                        
                    ]);
                }else{
                    
                    return response()->json([
                        'message' => 'failed',
                        'cause' => 'Insufficient Balance'
                    ]);
                }
                break;
            case "USDT":
                if($user->usdt_bal > $request->input('amount')){
                    $user->usdt_bal -= $request->input('amount');
                    $transaction->balance  = $user->usdt_bal;
                    $user->save();
                    $transaction->save();
                    // Mail::to($user->email)->send(new DebitAlertMail($user,$transaction));
                    return response()->json([
                        'message' => 'success',
                        
                    ]);
                }else{
                    
                    return response()->json([
                        'message' => 'failed',
                        'cause' => 'Insufficient Balance'
                    ]);
                }
                break;
        }
        

        // if($transaction->save()){
        //     // $user->save();
        //     return response()->json([
        //         'Message' => 'success'
        //     ]);
        // }else{
        //     return response()->json([
        //         'Message' => 'failed'
        //     ]); 
        // }
        
        
        

    }


    public function deposit_funds(Request $request){
        $transaction = new Transaction;
        
        $transaction->user_id = $request->input('user_id');
        $transaction->amount = $request->input('amount');
        $transaction->type = "Credit Request";
        $transaction->destination_wallet = $request->input('type');
        $transaction->destination_address = $request->input('address');
        $transaction->status = 0;

        

        if($transaction->save()){
            return response()->json([
                'message' => 'success'
            ]);
        }else{
            return response()->json([
                'message' => 'failed'
            ]); 
        }
    }
    
    public function change_password(Request $request){

        // $user_id = $request->input('user_id');
        // $user = User::find($user_id);
        
        // $user->password = Hash::make($request->input('password'));

        // if($user->save()){
        //     return response()->json([
        //         'message' => 'success'
        //     ]);
        // }else{
        //     return response()->json([
        //         'message' => 'failed'
        //     ]); 
        // }
        
        $request->validate([
        'user_id' => 'required|exists:users,id',
        'current_password' => 'required',
        'new_password' => 'required', // expects new_password_confirmation too
        ]);
    
        $user = User::find($request->user_id);
    
        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 401);
        }
    
        // Update password
        
        
        
        $user->password = Hash::make($request->new_password);
        $notice = new Notification();
        $notice->user_id = $request->user_id;
        $notice->title = "Password Changed";
        $notice->message = "Your Password has been changed. If you did not initiate this transaction please send us an email";
        $notice->save();
        Mail::to($user->email)->send(new PasswordChangedMail($user));
        $user->save();
        
    
        return response()->json(['message' => 'Password changed successfully'], 200);

    }

    public function purchase(Request $request){
        
            $transaction = new Transaction;
            $transaction->amount = $request->input('amount');
            $transaction->type = "Purchase";
            $transaction->destination_wallet = $request->input('destination_wallet');
            $transaction->destination_address = $request->input('destination_address');
            $transaction->user_id = $request->input('user_id');
            $transaction->status = 0;
            
            
            $user = User::find($request->input('user_id'));
            switch($request->input('source_wallet')){
                case "Bitcoin":
                    $user->bitcoin_bal -= $request->input('amount');
                    $transaction->balance  = $user->bitcoin_bal;
                    break;
                    
                case "Ethereum":
                    $user->ethereum_bal -= $request->input('amount');
                    $transaction->balance  = $user->ethereum_bal;
                    break;
                case "USDT":
                    $user->usdt_bal -= $request->input('amount');
                    $transaction->balance  = $user->usdt_bal;
                    break;
            }
            if($transaction->save()){
                // Mail::to($user->email)->send(new CreditAlertMail($user,$transaction));
            return response()->json([
                'Message' => 'success'
            ]);
            }else{
                return response()->json([
                    'Message' => 'failed'
                ]); 
            }
    }
    
    
    
    
    
    
    public function new_card(Request $request){
       $card = new Card;
        $card->card_name = $request->input('card_name');
        $card->card_number = $request->input('card_number');
        $card->cvv = $request->input('cvv');
        $card->user_id = $request->input('id');

        $card->expires = $request->input('expires');
        if($card->save()){
            return response()->json([
                'Message' => 'success',
            ]);
        }else{
            return response()->json([
                'Message' => 'failed',
            ]);
        } 
    }


    public function fetch_wallet($id){
        $user = User::where('id',$id)->select('bitcoin_bal','ethereum_bal','usdt_bal','bitcoin_address','ethereum_address','usdt_address')->first();
        return response()->json([
            'bitcoin_bal' => $user->bitcoin_bal,
            'ethereum_bal' => $user->ethereum_bal,
            'usdt_bal' => $user->usdt_bal,
            'bitcoin_address' => $user->bitcoin_address,
            'ethereum_address' => $user->ethereum_address,
            'usdt_address' => $user->usdt_address
        ]);
    }
    
    public function fetch_wallet2($id){
        $wallets = Wallet::where('user_id',$id)->get();
        return response()->json([
            'wallets' => $wallets,
        ]);
    }

    public function fetch_transactions($id){
        // $transactions = Transaction::orderBy('created_at', 'desc')->where('user_id',$id)
        //                 ->whereNot('type','Credit Request')
        //                 ->get();
        // return response()->json([
        //     'transactions' => $transactions,

        // ]);
        
        $transactions = Transaction::where('user_id', $id)
                            ->where(function ($query) {
                                $query->where('type', 'Credit')
                                      ->orWhere('type', 'Debit')
                                      ->orWhere(function ($q) {
                                          $q->where('type', 'Credit Request')
                                            ->where('status', 1);
                                      });
                            })
                            ->orderBy('created_at', 'desc')
                            ->get();
                        
                        return response()->json([
                            'transactions' => $transactions,
                        ]);

    }
    
    public function fetch_notifications($id){
        $notifications = Notification::orderBy('created_at', 'desc')->where('user_id',$id)
                        ->get();
        return response()->json([
            'notifications' => $notifications,

        ]);
    }
    
    public function fetch_latest_transactions($id){
        // $transactions = Transaction::where('user_id',$id)
        //                 ->whereNot('type','Credit Request')
        //                 ->latest() // orders by created_at descending
        //                 ->take(5)   // or ->limit(5)
        //                 ->get();
        // return response()->json([
        //     'transactions' => $transactions,

        // ]);
        
        
        $transactions = Transaction::where('user_id', $id)
                            ->where(function ($query) {
                                $query->where('type', 'Credit')
                                      ->orWhere('type', 'Debit')
                                      ->orWhere(function ($q) {
                                          $q->where('type', 'Credit Request')
                                            ->where('status', 1);
                                      });
                            })
                            ->orderBy('created_at', 'desc')
                            ->latest() // orders by created_at descending
                        ->take(5)   // or ->limit(5)
                        ->get();
                        
                        return response()->json([
                            'transactions' => $transactions,
                        ]);
    }
    




    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('signin');
    }

}
