<?php

namespace App\Mail\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function build()
    {
        return $this
            ->subject('Ben Kim Miyim Hesabınızı Doğrulayınız')
            ->to($this->user->email)
            ->view('email.verifyEmail')
            ->with(['user' => $this->user]);
    }
}

