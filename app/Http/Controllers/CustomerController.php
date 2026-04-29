<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Card;
use App\Models\Ticket;
use App\Mail\SuccessMail;
use App\Mail\SigninMail;
use App\Mail\CreditAlertMail;
use App\Mail\DebitAlertMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;


class CustomerController extends Controller
{

    
    public function auth_user(Request $request){
        $username = $request->input('email');
        $password = $request->input('password');
        $credentials = $request->only('email','password');
        
        //add otp code login
        if (Auth::attempt($credentials)) {
            
            $user = Auth::user();
            
            if($user->status == 0){
                return response()->json([
                'message' => 'Account has not been activated. Please Confirm Your Email.',
            ]);
            }else{
                // Mail::to($user->email)->send(new SigninMail($user));
                return response()->json([
                'message' => 'success',
                'id' => $user->id,
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $user->address,
                'city' => $user->city,
                'state' => $user->state,
                'country' => $user->country,
                'ssn' => $user->ssn,
                'bitcoin_address' => $user->bitcoin_address,
                'ethereum_address' => $user->ethereum_address,
                'usdt_address' => $user->usdt_address,
                'kyc_status' => $user->kyc_status,
                 'id_number' => $user->id_number
                
                
            ]);
            }
            
        }else{
            return response()->json([
                'message' => 'failed',
            ]);

        }
    }


    public function new_user(Request $request){
        $user = new User;
        $user->firstname = $request->input('firstname');
        $user->lastname = $request->input('lastname');
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->user_type = "customer";
        $otp  = rand(1000,9999);
        $user->otp = $otp;
        $user->password = Hash::make($request->input('password'));
        $user->bitcoin_bal = 0.00;
        $user->ethereum_bal = 0.00;
        $user->usdt_bal = 0.00;
        $user->status = 1;
        
        if( User::where('email',$request->input('email'))->count() == 0  ){
            if ($user->save()) {
                // Mail::to($user->email)->send(new SuccessMail($user));
                return response()->json([
                    'message' => 'success',
                ]);
            } else {
                return response()->json([
                    'message' => 'failed',
                ]);
            }
            
        }else{
            return response()->json([
                    'message' => 'This Email has been Registered',
                ]);
        }
        
    }

    public function submit_kyc(Request $request){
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
              
        return response()->json([
                    'message' => 'success',
                ]);
        
    }


    public function send(Request $request){
        $transaction = new Transaction;
        $transaction->user_id = $request->input('user_id');
        $transaction->amount = $request->input('amount');
        $transaction->type = "Debit";
        $transaction->destination_wallet = $request->input('destination_wallet');
        $transaction->destination_address = $request->input('destination_address');
        $transaction->source_address = $request->input('source_address');
        $transaction->source_wallet = $request->input('source_wallet');
        $transaction->status = 0;
        $user = User::find($request->input('user_id'));
        
        switch($request->input('source_wallet')){
            case "Bitcoin":
                if($user->bitcoin_bal > $request->input('amount')){
                    $user->bitcoin_bal -= $request->input('amount');
                    $transaction->balance  = $user->bitcoin_bal;
                    $user->save();
                    $transaction->save();
                    Mail::to($user->email)->send(new DebitAlertMail($user,$transaction));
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
                    Mail::to($user->email)->send(new DebitAlertMail($user,$transaction));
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
                    Mail::to($user->email)->send(new DebitAlertMail($user,$transaction));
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


    public function receive(Request $request){
        $transaction = new Transaction;
        
        $transaction->user_id = $request->input('user_id');
        $transaction->amount = $request->input('amount');
        $transaction->type = "Credit Request";
        $transaction->destination_wallet = $request->input('destination_wallet');
        $transaction->destination_address = $request->input('destination_address');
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

        $user_id = $request->input('user_id');
        $user = User::find($user_id);
        $user->password = Hash::make($request->input('password'));

        if($user->save()){
            return response()->json([
                'message' => 'success',
                'user_id' => $user_id
            ]);
        }else{
            return response()->json([
                'message' => 'failed',
                'user_id' => $user_id
            ]); 
        }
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

    public function fetch_transactions($id){
        $transactions = Transaction::where('user_id',$id)
                        ->where('type','<>','Credit Request')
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
