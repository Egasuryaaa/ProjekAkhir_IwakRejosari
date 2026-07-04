<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\SerializesModels;

class ResetPasswordOtpMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $otp;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Kode OTP Reset Password IwakMart')
                    ->html("
                        <div style='font-family: Arial, sans-serif; padding: 20px; color: #333;'>
                            <h2 style='color: #007bff;'>Reset Password IwakMart</h2>
                            <p>Halo,</p>
                            <p>Kami menerima permintaan untuk mereset password akun IwakMart Anda. Silakan gunakan kode rahasia (OTP) berikut ini untuk membuat password baru:</p>
                            <div style='text-align: center; margin: 30px 0;'>
                                <span style='font-size: 32px; font-weight: bold; background-color: #f4f4f4; padding: 15px 30px; border-radius: 8px; letter-spacing: 5px; color: #333;'>{$this->otp}</span>
                            </div>
                            <p style='color: #d9534f; font-size: 14px;'><strong>PENTING:</strong> Kode ini hanya berlaku selama 15 menit. Jangan berikan kode ini kepada siapa pun termasuk pihak IwakMart.</p>
                            <p>Jika Anda tidak pernah merasa meminta reset password, Anda dapat mengabaikan email ini.</p>
                            <br>
                            <p>Terima kasih,<br><strong>Tim IwakMart</strong></p>
                        </div>
                    ");
    }
}

