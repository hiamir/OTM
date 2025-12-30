<?php

namespace App\Mail;

use App\Models\Admin;
use App\Models\User;
use App\Traits\Eloquent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $password,$user,$id;
    /**
     * Create a new message instance.
     */
    public function __construct($user, $password)
    {
$this->id=$user->id;
    	if(($user) instanceof Admin){
            $this->user=Admin::find($this->id);
	    }
	    elseif(($user) instanceof User){

            $this->user=User::find($this->id);
	    }

    	$this->password=$password;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'OTM - Password Mail for '.$this->user->full_name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.password',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
