<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

use App\Models\User;
use App\Models\Transaction;
class CreditAlertMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user,$transaction;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $user, Transaction $transaction)
    {
       $this->user = $user;
       $this->transaction = $transaction;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            from: new Address('admin@cryptnul.com', 'MyCrypto'),
            subject: 'Credit Alert',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'emails.credit-alert',
            with:[
                'firstname' => $this->user->firstname,
                'TransactionDate' => date('jS F Y h:i:s',strtotime($this->transaction->created_at)),
                'TransactionAmount' => $this->transaction->amount,
                'TransactionBalance' => $this->transaction->balance,
                'TransactionType' => $this->transaction->type,
                'Wallet' => $this->transaction->destination_wallet,
                'Address' => $this->transaction->destination_address,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
