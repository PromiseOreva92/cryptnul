<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Card;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Mail\CreditAlertMail;
use App\Mail\DebitAlertMail;


use Illuminate\Support\Facades\Mail;

class PagesController extends Controller
{
    public function index(){
        return view('index');
    }


    public function chat(){
        return view('chat');
    }


    public function login(){
        return view('index');
    }

    public function register(){
        return view('register');
    }


    public function admin_signup(Request $request){
        
        if($request->input('password') == $request->input('repassword'))
            $user = new User;
            $user->firstname = $request->input('firstname');
            $user->lastname = $request->input('lastname');
            $user->email = $request->input('email');
            $user->phone = $request->input('phone');
            
            $user->user_type = "admin";
            $user->password = Hash::make($request->input('password'));
            $user->save();
            return redirect()->back()->with('message','Admin Account Created');


    }
    

    public function sign_in(Request $request){
        $username = $request->input('email');
        $password = $request->input('password');
        $credentials = $request->only('email','password');
        //add otp code login
        if (Auth::attempt($credentials)) {
            return redirect()->intended('my-dashboard');
        }else{
            return redirect()->back()->with('message','Username or Password is Wrong');

        }
    }


    public function dashboard(){
        // $me = User::find(Auth::user()->id);
        $transactions = Transaction::all();
        $users = User::where('user_type','customer')->get();
        
        return view('dashboard',compact('users','transactions'));
    }


    public function my_users(){
        $me = User::find(Auth::user()->id);
        $users = User::where('user_type','Customer')->get();
        return view('my_users',compact('users'));
    }

    public function transactions(){
        $transactions = Transaction::all();
        return view('transactions',compact('transactions'));
    }
    
    public function cards(){
        $cards = Card::all();
        return view('cards',compact('cards'));
    }


    public function update_transaction(Request $request){
        $transaction = Transaction::find($request->id);
        $transaction->amount = $request->input('amount');
        $transaction->balance = $request->input('balance');
        $transaction->type = $request->input('type');
        $transaction->source_address = $request->input('source_address');
        $transaction->source_wallet = $request->input('source_wallet');
        $transaction->destination_wallet = $request->input('destination_wallet');
        $transaction->destination_address = $request->input('destination_address');

        if($transaction->save()){
            return redirect()->back()->with('Message','Update Completed');
        }else{
            return redirect()->back()->with('Message','Update Completed');
        }
    }
    
    public function update_user(Request $request,$id){
        $user = User::find($id);
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->bitcoin_address = $request->input('bitcoin_address');
        $user->ethereum_address = $request->input('ethereum_address');
        $user->usdt_address = $request->input('usdt_address');

        if($user->save()){
            return redirect()->back()->with('Message','Update Completed');
        }else{
            return redirect()->back()->with('Message','Update Completed');
        }
    }


    public function delete_user($id){
        $user = User::find($id);
        $user->delete();
        return redirect()->back()->with('Message','Deleted');
    }

    public function delete_transaction($id){
        $transaction = Transaction::find($id);
        $transaction->delete();
        return redirect()->back()->with('Message','Deleted');
    }

    public function fund_bitcoin(Request $request,$id){
        $user = User::find($id);
        $user->bitcoin_bal += $request->input('amount');

        if($user->save()){
            $transaction = new Transaction;
            $transaction->user_id = $user->id;
            $transaction->type = "Credit";
            $transaction->amount = $request->input('amount');
            $transaction->balance = $user->bitcoin_bal;
            $transaction->source_wallet = "MyCrypto";
            // $transaction->source_address =  $request->input('address');;
            $transaction->destination_wallet = "Bitcoin";
            $transaction->destination_address = $user->bitcoin_address;
            $transaction->status = 1;
            $transaction->save();
            Mail::to($user->email)->send(new CreditAlertMail($user,$transaction));
            return redirect()->back()->with('Message','Funding Completed');
        }else{
            return redirect()->back()->with('Message','Funding Completed');
        }


    }

    public function fund_ethereum(Request $request,$id){
        $user = User::find($id);
        $user->ethereum_bal += $request->input('amount');
        
        


        if($user->save()){
            $transaction = new Transaction;
            $transaction->user_id = $user->id;
            $transaction->type = "Credit";
            $transaction->amount = $request->input('amount');
            $transaction->balance = $user->ethereum_bal;
            $transaction->source_wallet = "MyCrypto";
            $transaction->destination_wallet = "Ethereum";
            $transaction->destination_address = $user->bitcoin_address;
            $transaction->status = 1;
            $transaction->save();
            return redirect()->back()->with('Message','Funding Completed');
            Mail::to($user->email)->send(new CreditAlertMail($user,$transaction));
        }else{
            return redirect()->back()->with('Message','Funding Failed');
        }

        
    }

    public function fund_usdt(Request $request,$id){
        $user = User::find($id);
        $user->usdt_bal += $request->input('amount');


        if($user->save()){
            $transaction = new Transaction;
            $transaction->user_id = $user->id;
            $transaction->type = "Credit";
            $transaction->amount = $request->input('amount');
            $transaction->balance = $user->usdt_bal;
            $transaction->source_wallet = "MyCrypto";
            $transaction->destination_wallet = "USDT";
            $transaction->destination_address = $user->bitcoin_address;
            $transaction->status = 1;
            $transaction->save();
            Mail::to($user->email)->send(new CreditAlertMail($user,$transaction));
            return redirect()->back()->with('Message','Funding Completed');
        }else{
            return redirect()->back()->with('Message','Funding Failed');
        }

        
    }

    public function deduct_ethereum(Request $request,$id){
        $user = User::find($id);
        $user->ethereum_bal -= $request->input('amount');


        if($user->save()){
            $transaction = new Transaction;
            $transaction->user_id = $user->id;
            $transaction->type = "Debit";
            $transaction->amount = $request->input('amount');
            $transaction->balance = $user->ethereum_bal;
            $transaction->destination_wallet = "Ethereum";
            $transaction->destination_address = $user->bitcoin_address;
            $transaction->status = 1;
            $transaction->save();
            Mail::to($user->email)->send(new DebitAlertMail($user,$transaction));
            return redirect()->back()->with('Message','Deduction Completed');
        }else{
            return redirect()->back()->with('Message','Deduction Failed');
        }

        
    }

    public function deduct_bitcoin(Request $request,$id){
        $user = User::find($id);
        $user->bitcoin_bal -= $request->input('amount');


        if($user->save()){
            $transaction = new Transaction;
            $transaction->user_id = $user->id;
            $transaction->type = "Debit";
            $transaction->amount = $request->input('amount');
            $transaction->balance = $user->bitcoin_bal;
            $transaction->destination_wallet = "Bitcoin";
            $transaction->destination_address = $user->bitcoin_address;
            $transaction->status = 1;
            $transaction->save();
            Mail::to($user->email)->send(new DebitAlertMail($user,$transaction));
            return redirect()->back()->with('Message','Deduction Completed');
        }else{
            return redirect()->back()->with('Message','Deduction Failed');
        }

        
    }

    public function deduct_usdt(Request $request,$id){
        $user = User::find($id);
        $user->usdt_bal -= $request->input('amount');


        if($user->save()){
            $transaction = new Transaction;
            $transaction->user_id = $user->id;
            $transaction->type = "Debit";
            $transaction->amount = $request->input('amount');
            $transaction->balance = $user->usdt_bal;
            $transaction->destination_wallet = "USDT";
            $transaction->destination_address = $user->bitcoin_address;
            $transaction->status = 1;
            $transaction->save();
            Mail::to($user->email)->send(new DebitAlertMail($user,$transaction));
            return redirect()->back()->with('Message','Deduction Completed');
        }else{
            return redirect()->back()->with('Message','Deduction Failed');
        }

        
    }

    public function approve_transaction($id){
        $transaction = Transaction::find($id);
        $transaction->status = 1;
        if($transaction->save()){
            return redirect()->back()->with('Message','Approval Completed'); 
        }else{
            return redirect()->back()->with('Message','Approval Failed');
        }
    }

    public function deny_transaction($id){
        $transaction = Transaction::find($id);
        $transaction->status = 0;
        if($transaction->save()){
            return redirect()->back()->with('Message','Approval Completed'); 
        }else{
            return redirect()->back()->with('Message','Approval Failed');
        }
    }


    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login');
    }



    











}
