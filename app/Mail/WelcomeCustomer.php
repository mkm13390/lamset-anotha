<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class WelcomeCustomer extends Mailable
{
    use Queueable;

    public function __construct(public User $user)
    {
    }

    public function build()
    {
        $brand = config('storefront.brand.name_ar') ?: 'لمسة أنوثة';

        return $this->subject('أهلًا بك في ' . $brand)
            ->view('emails.welcome-customer', ['brand' => $brand]);
    }
}
