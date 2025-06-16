<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MailNotify extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    private $data =[];
    public function __construct($data)
    {   
        $this->data = $data;
       
    }

    
    /**
     * Get the message envelope.
     * 
     */
    public function build(){
        return $this->from('phoongnguyenhoang@gmail.com',"test")
        ->subject($this->data['subject'])
        ->view('/Frontend/mail/emails')->with("data",$this->data);
    }
   

    /**
     * Get the message content definition.
     */
  

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
   
}
