<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\SmsgatewayHelper;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use App\Models\User;
use App\Http\Service\LogService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Classes\customEncryptValidate;
use Illuminate\Support\Facades\DB;
use App\Http\Service\SendNotificationService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;

class LoginController extends Controller
{
    protected $userModel;
	public $customEncryptValidate = null;

    use ThrottlesLogins;
    protected  $maxAttempts  = 5;
    protected  $warning      = 5;
    protected  $decayMinutes = 15;

    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/admin/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(User $userModel)
    {
        $this->userModel =  $userModel;
		$this->customEncryptValidate = new customEncryptValidate;
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function login(){
        return view('auth.login');
    }

    public function enP(Request $request){
        $_p = base64_decode($request->e);
        $nonceValue = 'higstscure^&';
        $d_p = $this->customEncryptValidate->cryptoJsAesDecrypt($nonceValue, $_p);
        return response()->json([ 'status' => 200, 'message' => 'Success', 'e' => encrypt_decrypt('encrypt', $d_p)]);
    }

    public function postLogin(Request $request){
		if ($this->hasTooManyLoginAttempts($request)) {
            $prepared_message = $this->prepareLockMessage($request);
            Session::flash('error_mes', $prepared_message);
            return Redirect::back();
            // to customize the  message, you can use the below-commented default method
            //return $this->sendLockoutResponse($request); // laravel own response
        }
		try {
			$rules  = [ 'email' => 'required', 'password' => 'required', 'captcha' => 'required|captcha' ];
			$messages =
                [
                    'email.required' => 'Please enter a valid username.',
                    'password.required' => 'Please enter a valid password.',
                    'captcha.required' => 'Please enter a valid Captcha.',
                    'captcha.captcha' => 'Please enter a valid captcha.',
                ];
			$validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                if ( !$request->input('email') || !$request->input('password') ){
                    Session::flash('error_mes', 'Please enter a valid Username & Password to login.');
                }
                if ( $request->input('email') && $request->input('password') && !$request->input('captcha') ){
                    Session::flash('error_mes', 'Please enter a valid Captcha.');
                }
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = ( ( $request->email ) ? mask_email($request->email) : '' );
                $errorLog['userRole'] =mask_email($request->email);
                $errorLog['TransectionType'] = 'Login';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'USER_LOGIN';
                $errorLog['TransectionStatus'] = 'FAILED';
                $errorLog['LogDescription'] = 'Invalid Credentials/Captcha!!';
                LogService::LogInfo($errorLog);
                return redirect('admin/log_on')->withInput($request->all())->withErrors($validator);
            }
            //Cache::flush();
			$username = $request->email;
            $password = $request->password;
			$user = $this->userModel::where('email', '=', $request->email)->first();
            if ( !$user ){
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = ( ( $request->email ) ? mask_email($request->email) : '' );
                $errorLog['userRole'] =mask_email($request->email);
                $errorLog['TransectionType'] = 'Login';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'USER_LOGIN';
                $errorLog['TransectionStatus'] = 'FAILED';
                $errorLog['LogDescription'] = 'Incorrect credentials/Captcha!!';
                LogService::LogInfo($errorLog);
                Session::flash('error_mes', 'Incorrect credentials!!');
                return Redirect::back();
            }
			$pp = encrypt_decrypt('decrypt', $password);
            $hash = $user->password;
            $shaPassword = hash('sha256', $pp);
            if (!Hash::check($shaPassword, $hash)) {
            //if (!password_verify($pp, $hash)) {
                $this->incrementLoginAttempts($request);
                if ($this->hasTooManyLoginAttempts($request)) {
                    $prepared_message = $this->prepareLockMessage($request);
                    Session::flash('error_mes', $prepared_message);
                    return Redirect::back();
                } else {
                    $attempts_count = $this->limiter()->attempts($this->throttleKey($request));
                    $message = "the email or password you have entered is incorrect.";
                    if($attempts_count >= $this->warning) {
                        $remaining = $this->maxAttempts-$attempts_count;
                        $message .="your account will be locked after ".($remaining)." failed login attempts.";
                    }
                }
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = ( ( $request->email ) ? mask_email($request->email) : '' );
                $errorLog['userRole'] =mask_email($request->email);
                $errorLog['TransectionType'] = 'Login';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'USER_LOGIN';
                $errorLog['TransectionStatus'] = 'FAILED';
                $errorLog['LogDescription'] = 'Incorrect credentials/Captcha!!';
                LogService::LogInfo($errorLog);
                Session::flash('error_mes', 'Incorrect credentials!!<br/> Please note that '.( ( $message ) ? $message : '' ));
                return Redirect::back();
            }
			if (!isset($user) && empty($user)) {
                Session::flash('error_mes', 'Your account has not been activated, Please contact Administrator for further details.');
                return Redirect::back();
            }

            if ( $user && $user->status != 1 ) {
                Session::flash('error_mes', 'Your account has not been activated, Please contact Administrator for further details.');
                return Redirect::back();
            }
            if ( auth()->guard('web')->attempt(['email' => $request->email, 'password' => $pp]) ) {
                Session::regenerate();
                $new_session_id = Session::getId();
                if ( $user->session_id != '' ) {
                    $last_session = Session::getHandler()->read($user->session_id);
                    if ( $last_session ) { if ( Session::getHandler()->destroy($user->session_id) ) {  } }
                }
                User::where('id', $user->id)->update(['session_id' => $new_session_id]);
                $user = auth()->guard('web')->user();
                $this->bindSessionToBrowser($request, $user, $new_session_id);
                return redirect('/admin/dashboard');
            }
            DB::table('sessions')->where('user_id', $user->id)->delete();

            // OTP Implementation
            $user->otp = $this->generate_otp();
            $usermobile  =  $user->mobile;
            $previous_session = $user->session_id;
            if ($this->sendOtp($user->mobile, $user->otp)) {

                Session::put('us_mb', encrypt_decrypt('encrypt', $usermobile));
                Session::put('us_email', encrypt_decrypt('encrypt', $request->email));
                Session::put('us_password', encrypt_decrypt('encrypt', $pp));
                Session::put('us_previous_session', encrypt_decrypt('encrypt', $previous_session));
                // $user_up = $this->userModel->where('mobile', $user->mobile)->update(['otp' => $user->otp]);
                return Redirect::to('admin/otp');
            } else {
                Session::flash('error_mes', 'Unable to send OTP please contact IT team.');
                return Redirect::back();
            }
            Auth::login($user);
            $this->clearLoginAttempts($request);
            $auth_user = Auth::user();
            //
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user->id;
            $errorLog['userRole'] =mask_email($user->email);
            $errorLog['TransectionType'] = 'Login';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'USER_LOGIN';
            $errorLog['TransectionStatus'] = 'SUCCESS';
            $errorLog['LogDescription'] = 'User Login successfully';
            LogService::LogInfo($errorLog);
            return redirect('admin/dashboard');
		} catch (\Exception $ex) {
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = ( ( $request->email ) ? mask_email($request->email) : '' );
            $errorLog['userRole'] =mask_email($request->email);
            $errorLog['TransectionType'] = 'Login';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'USER_LOGIN';
            $errorLog['TransectionStatus'] = 'FAILED';
            $errorLog['LogDescription'] = 'User Login Failed';
            LogService::LogInfo($errorLog);
            Log::error($ex);
            return redirect('server-error');
        }
    }

    public function username(){
        return 'email';
    }

    protected function throttleKey(Request $request){
        return Str::transliterate(Str::lower($request->input($this->username())).'|'.$request->ip());
    }

    public function ToMinutes($seconds=0) {
        $minutes = 0;
        if($seconds > 0) {
            //return gmdate("i:s", $seconds);
            $minutes = intval($seconds/60);
        }
        return $minutes;
    }

    public function prepareLockMessage(Request $request){
        try {
            $this->fireLockoutEvent($request);                                                              // checking the locking event
            $seconds = $this->limiter()->availableIn( $this->throttleKey($request) );                       // reading how much seconds user should wait
            if($seconds < 60) {                                                                             // processing the remaining seconds - start
                $minutes = $seconds; $timer = "seconds";                                                    // a few seconds are remaining
            } else {
                $minutes = $this->ToMinutes($seconds);                                                      // converting the seconds into minutes
                $timer = "minute(s)";
            }
            return "Your account has been locked due to maximum no. of incorrect login attempts.<br/>Please try again after ".$minutes." ".$timer.".";
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function myCaptcha(){
        return view('myCaptcha');
    }

    public function myCaptchaPost(Request $request){
        request()->validate([
            'email' => 'required',
            //'otp' => 'required',
            'captcha' => 'required|captcha'
        ],
        ['captcha.captcha'=>'Invalid captcha code.']);
        dd("You are here :) .");
    }

    public function refreshCaptcha(){
        return response()->json(['captcha'=> captcha_img()]);
    }

    protected function authenticated(Request $request, $user){
        $this->bindSessionToBrowser($request, $user, Session::getId());
    }

    protected function bindSessionToBrowser(Request $request, User $user, string $sessionId): void
    {
        $deviceToken = bin2hex(random_bytes(32));

        $request->session()->put('session_device_token', $deviceToken);
        $request->session()->put('session_user_agent_hash', hash('sha256', (string) $request->userAgent()));

        Cookie::queue(cookie(
            'iawc_device',
            $deviceToken,
            config('session.lifetime'),
            config('session.path'),
            config('session.domain'),
            config('session.secure'),
            true,
            false,
            config('session.same_site')
        ));

        User::where('id', $user->id)->update(['session_id' => $sessionId]);
    }

    public function generate_otp() {
        $string = '0123456789';
        $string_shuffled = str_shuffle($string);
        $password = substr($string_shuffled, 1, 6);
        return $password;
    }

    public function sendOtp($mobile_number, $otp) {
        $user1  = User::where('mobile','=',$mobile_number)->first();
        $otpToken = Str::random(60);
        $user = User::where('mobile','=',$mobile_number)->update(['otp' => $otp, 'otp_token' => $otpToken, 'otp_expires_at' => now()->addMinutes(2)]);
        if($user1){
            $mobile = $mobile_number ?? "";
            $appl = 'India A Web Centre Portal';
            $msg = 'Sir/Madam, Your OTP to log in the '.$appl.' is '.$otp.'. Don\'t share this with anyone, ECI.' ?? "";
            $data['mobile']=$mobile;
            $data['msg']=$msg;
            SendNotificationService::dispatchSms($data);
        }
        $errorLog['eventTime'] = date('Y-m-d H:i:s');
        $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
        $errorLog['user'] = $user1->id;
        $errorLog['userRole'] = mask_email($user1->email);
        $errorLog['TransectionType'] = 'OTP';
        $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
        $errorLog['TransectionAction'] = 'SEND_OTP';
        $errorLog['TransectionStatus'] = 'SUCCESS';
        $errorLog['LogDescription'] = 'OTP Send successfully';
        LogService::LogInfo($errorLog);
        return $user;
    }

    public function refreshOtp(Request $request) {
        $mob = encrypt_decrypt('decrypt', Session::get('us_mb'));

        if (!$mob) {
            return response()->json([
                'status' => 401,
                'message' => 'Failed',
                'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '401&failed'),
            ]);
        }

        $otpCooldownSeconds = 60;
        $otpThrottleKey = 'login-otp-resend:' . sha1($mob);
        $otpLock = Cache::lock($otpThrottleKey . ':lock', 10);

        if (!$otpLock->get()) {
            return response()->json([
                'status' => 429,
                'message' => 'OTP resend is already in progress. Please wait.',
                'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '429&TooManyAttempts'),
            ]);
        }

        try {
            if (Cache::has($otpThrottleKey)) {
                return response()->json([
                    'status' => 429,
                    'message' => 'Can send only 1 OTP per minute.',
                    'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '429&TooManyAttempts'),
                ]);
            }

            $otp = $this->generate_otp();

            // fetch the user by the trusted session mobile
            $user = User::where('mobile', $mob)->first();
            if (! $user) {
                Cache::forget($otpThrottleKey);
                return response()->json([
                    'status' => 404,
                    'message' => 'User not found',
                    'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '404&User_Not_Found'),
                ]);
            }

            // update using the user's primary key and check rows affected
            $rowsUpdated = User::where('id', $user->id)
                ->update(['otp' => $otp, 'otp_expires_at' => now()->addMinutes(2)]);

            if ($rowsUpdated < 1) {
                Cache::forget($otpThrottleKey);
                return response()->json([
                    'status' => 500,
                    'message' => 'Unable to set OTP',
                    'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '500&Unable_To_Set_OTP'),
                ]);
            }

            // store throttle AFTER successful update
            Cache::put($otpThrottleKey, true, now()->addSeconds($otpCooldownSeconds));

            // send SMS to the trusted user mobile only
            $data = [
                'mobile' => $user->mobile,
                'msg' => 'Sir/Madam, Your OTP to log in the India A Web Centre Portal is '.$otp.'. Don\'t share this with anyone, ECI.'
            ];
            SendNotificationService::dispatchSms($data);

            LogService::LogInfo([
                'eventTime' => date('Y-m-d H:i:s'),
                'serverAdd' => $_SERVER['SERVER_ADDR'] ?? '127.0.0.1',
                'user' => $user->id,
                'userRole' => mask_email($user->email),
                'TransectionType' => 'OTP',
                'srcIp' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                'TransectionAction' => 'RESEND_OTP',
                'TransectionStatus' => 'SUCCESS',
                'LogDescription' => 'OTP Resend successfully',
            ]);
            return response()->json([
                'status' => 200,
                'message' => 'success',
                'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '200&Success'),
            ]);
        } finally {
            try { $otpLock->release(); } catch (\Throwable $e) { Log::warning('OTP lock release failed: '.$e->getMessage()); }
        }
    }

    public function otpValidate(Request $request) {
        try {
            //$rules = array( 'otp' => 'Required', 'captcha' => 'required|captcha' );
            //$messages = [ 'otp.required' => 'Invalid OTP', 'captcha.required' => 'Please enter a valid Captcha', ];
            $rules = array( 'd_t' => 'Required' );
            $messages = [ 'd_t.required' => 'Please enter OTP' ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                if ($validator->errors()->has('captcha')) {
                    return response()->json([
                        'status' => 500,
                        'message' => 'Failed',
                        'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '500&Invalid_Captcha'),
                    ]);
                } else {
                    return response()->json([
                        'status' => 500,
                        'message' => 'Failed',
                        'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '500&Failed'),
                    ]);
                }
                Session::flash('invalid_input','Invalid Input. Please try again.');
                return Redirect::to('admin/otp')->withErrors($validator->errors())->withInput();
            } else {
                $mob = encrypt_decrypt('decrypt', Session::get('us_mb'));
                $email = encrypt_decrypt('decrypt', Session::get('us_email'));
                $pp = encrypt_decrypt('decrypt', Session::get('us_password'));
                $p_session = encrypt_decrypt('decrypt', Session::get('us_previous_session'));
                $d_t = $request->input('d_t');
                $nonceValue = 'higstscure^&';

                $dt = $this->customEncryptValidate->cryptoJsAesDecrypt($nonceValue, $d_t);
                $aj_data = json_decode($this->encrypt_decrypt('decrypt', $dt['d_t']));
                $mob = $this->encrypt_decrypt('decrypt', $aj_data->mobile);
                $otp = $this->encrypt_decrypt('decrypt', $dt['otp']);

                $captcha = $dt['captcha'];
                $hash = session('captcha.key');
                if ( !Hash::check($captcha, $hash) ) {
                    return response()->json([
                        'status' => 500,
                        'message' => 'Failed',
                        'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '500&Invalid_Captcha'),
                    ]);
                }
                $otp_token = $aj_data->otp_token;
                if ( $mob && $otp && $otp_token ){
                    $time = date("Y-m-d H:i:s");
                    $getExpiresAt = $this->userModel->select('otp_expires_at')->where('mobile', $mob)->where('otp', $otp)->where('otp_token', $otp_token)->first();
                    $expiresAt = ( ( $getExpiresAt && $getExpiresAt['otp_expires_at'] ) ? $getExpiresAt['otp_expires_at'] : '' );
                    if ( $expiresAt && now()->gt($expiresAt) ) {
                        $data = [];
                        return response()->json(['status' => 404, 'message' => 'OTP_Expired', 'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '404&OTP_Expired') ]);
                    }
                    $if_exists = $this->userModel->where('mobile', $mob)->where('otp', $otp)->where('otp_token', $otp_token)->exists();
                    if ( $if_exists ){
                        $user = User::where('mobile', '=', $mob)->where('otp', '=', $otp)->first();
                        $shaPassword = hash('sha256', $pp);
                        if ( auth()->guard('web')->attempt(['email' => $email, 'password' => $shaPassword]) ) {
                            Session::regenerate();
                            $previous_session = $p_session;
                            if ($previous_session) { Session::getHandler()->destroy($previous_session); }

                            $user = auth()->guard('web')->user();
                            $this->bindSessionToBrowser($request, $user, Session::getId());
                            //
                            $errorLog['eventTime'] = date('Y-m-d H:i:s');
                            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                            $errorLog['user'] = $user->id;
                            $errorLog['userRole'] = ( ( $mob ) ? "XXX-XXX-" . substr($mob, -4) : '' );
                            $errorLog['TransectionType'] = 'Login';
                            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                            $errorLog['TransectionAction'] = 'USER_LOGIN';
                            $errorLog['TransectionStatus'] = 'SUCCESS';
                            $errorLog['LogDescription'] = 'OTP validated successfully';
                            LogService::LogInfo($errorLog);
                            //
                            $errorLog['eventTime'] = date('Y-m-d H:i:s');
                            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                            $errorLog['user'] = $user->id;
                            $errorLog['userRole'] = mask_email($user->email);
                            $errorLog['TransectionType'] = 'Login';
                            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                            $errorLog['TransectionAction'] = 'USER_LOGIN';
                            $errorLog['TransectionStatus'] = 'SUCCESS';
                            $errorLog['LogDescription'] = 'User Login successfully';
                            LogService::LogInfo($errorLog);
                            return response()->json([
                                'status' => 200,
                                'message' => 'Success',
                                'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '200&Success'),
                            ]);
                        }
                    } else {
                        $data = [];
                        $mob = encrypt_decrypt('decrypt', Session::get('us_mb'));
                        //
                        $errorLog['eventTime'] = date('Y-m-d H:i:s');
                        $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                        $errorLog['user'] = ( ( $mob ) ? ( ( $mob ) ? "XXX-XXX-" . substr($mob, -4) : '' ) : '' );
                        $errorLog['userRole'] =( ( $mob ) ? "XXX-XXX-" . substr($mob, -4) : '' );
                        $errorLog['TransectionType'] = 'Login';
                        $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                        $errorLog['TransectionAction'] = 'USER_LOGIN';
                        $errorLog['TransectionStatus'] = 'FAILED';
                        $errorLog['LogDescription'] = 'Invalid OTP Attempt!!';
                        LogService::LogInfo($errorLog);
                        Session::flash('invalid_input1','Please enter the correct otp.');
                        return response()->json([
                            'status' => 500,
                            'message' => 'Failed',
                            'data' => $this->customEncryptValidate->cryptoJsAesEncrypt('higstscure^&', '500&Failed'),
                        ]);
                    }
                }
            }
        } catch (\Exception $ex) {
            $mob = encrypt_decrypt('decrypt', Session::get('us_mb'));
            //
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = ( ( $mob ) ? ( ( $mob ) ? "XXX-XXX-" . substr($mob, -4) : '' ) : '' );
            $errorLog['userRole'] =( ( $mob ) ? "XXX-XXX-" . substr($mob, -4) : '' );
            $errorLog['TransectionType'] = 'Login';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'USER_LOGIN';
            $errorLog['TransectionStatus'] = 'FAILED';
            $errorLog['LogDescription'] = 'Invalid Attempt!!';
            LogService::LogInfo($errorLog);
            Log::info($ex);
            return redirect('server-error');
        }
    }

    public function otp() {
        $data = [];
        if ( Session::has('us_mb') && Session::get('us_mb')!='' ){ $showResend = true;  } else { $showResend = false; }
        $mob = encrypt_decrypt('decrypt', Session::get('us_mb'));
        $user  = User::where('mobile','=', $mob)->first();
        $data['mobile'] = $this->encrypt_decrypt('encrypt', $user['mobile']);
        $data['otp'] = $this->encrypt_decrypt('encrypt', $user['otp']);
        $data['otp_token'] = $user['otp_token'];
        return view('auth.otp')->with(array('showResendBtn' => $showResend, 'd_t' => $this->encrypt_decrypt('encrypt', json_encode($data))));
    }

    public function encrypt_decrypt($action, $string){
		$output = false;

		$encrypt_method = "AES-256-CBC";
		$secret_key = 'higstscure^&$##$%HNKk!K!k';
		$secret_iv = 'higstscure^&$##$%HNKk!K!v';

		// hash
		$key = hash('sha256', $secret_key);

		// iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
		$iv = substr(hash('sha256', $secret_iv), 0, 16);

		if ($action == 'encrypt') {
			$output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
			$output = base64_encode($output);
		} else if ($action == 'decrypt') {
			$output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
		}

		return $output;
	}

    public function logout(){
        try {
            $user_data = Auth::user();
            //
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'LOGOUT';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'USER_LOGOUT';
            $errorLog['TransectionStatus'] = 'SUCCESS';
            $errorLog['LogDescription'] = 'LOGOUT successfully';
            LogService::LogInfo($errorLog);
            //
            Auth::logout();
            //Session::flush();
            Cookie::queue(Cookie::forget('iawc_device'));
            Session::invalidate();
            Session::regenerateToken();
            return Redirect::to('admin/log_on');
        } catch (\Throwable $th) {
            //
            $user_data  = Auth::user();
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'Logout';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed_User_Logout';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to User Logout';
            LogService::LogInfo($errorLog);
            //
            Log::error($th);
            return Redirect::to('/server-error');
        }
    }

}
