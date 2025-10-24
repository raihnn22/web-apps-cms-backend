<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use App\Mail\OTPMail;

use App\Models\User;
use Auth;

class LoginController extends Controller {

    /**
     * Handle an login authentication request.
     */
    public function login_old(Request $request) {

        if (Auth::attempt(['username' => request('username'), 'password' => request('password')])) {

            $user = User::find(Auth::user()->id);

            $otp         = generateRandomNumber(6);
            $now         = date('Y-m-d H:i:s');
            $otp_expired = date('Y-m-d H:i:s', strtotime($now . ' + 1 hour'));

            $user->otp         = enc($otp);
            $user->otp_expired = $otp_expired;
            $user->save();

            $user_data = [
                'username'       => $user->username,
                'login_password' => request('password'),
                'email'          => $user->email,
            ];

            $data = [
                'user' => $user_data,
            ];

            $mailData = [
                'subject' => 'Kode OTP Login CMS',
                'otp'     => $otp,
            ];

            $send_email = Mail::to($user->email)->send(new OTPMail($mailData));

            return responseSuccess($data, 'Harap Input OTP');

        } else {

            return responseFailed('Login gagal', 401);
        }
    }

    /**
     * Logout an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */

    public function logout(Request $request) {

        if (Auth::user()) {

            $request->user()->token()->revoke();

            return responseSuccessMessage('Logout berhasil');
        }
    }

    public function login() {

        if (Auth::attempt(['username' => request('username'), 'password' => request('password')])) {

            $user = User::find(Auth::user()->id);
            // $otp  = request('otp');

            // if (dec($user->otp) == $otp) {

            $access_token = $user->createToken('appToken')->accessToken;

            $data = [
                'access_token' => $access_token,
                'user'         => $user,
            ];

            setLog('LOGIN', 'LOGIN', $user->name, $user);

            return responseSuccess($data, 'Login berhasil');
            // } else {
            //     return responseFailed('Kode OTP tidak valid', 401);
            // }

        } else {

            return responseFailed('Login gagal', 401);
        }
    }
}
