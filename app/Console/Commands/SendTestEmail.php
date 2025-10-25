<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTestEmail extends Command
{
    protected $signature = 'email:test {email=cywellacamson@gmail.com}';
    protected $description = 'Send a test email to verify email configuration';

    public function handle()
    {
        $email = $this->argument('email');

        try {
            Mail::raw('This is a test email from your News Aggregator!', function ($message) use ($email) {
                $message->to($email)
                        ->subject('News Aggregator - Test Email');
            });

            $this->info("Test email sent successfully to {$email}");
        } catch (\Exception $e) {
            $this->error("Failed to send email: " . $e->getMessage());
        }
    }
}
