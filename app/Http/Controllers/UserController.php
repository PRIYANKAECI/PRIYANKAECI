<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Http\Service\LogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Classes\customEncryptValidate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Classes\xssClean;
use App\Classes\xssScanner;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Database\QueryException;

class UserController extends Controller
{
	protected $userModel;
	public $xssClean = null;
    public $customEncryptValidate = null;
    public $xssScanner = null;

	public function __construct(User $userModel)
	{
		$this->userModel =  $userModel;
		$this->xssClean = new xssClean;
        $this->xssScanner = new xssScanner;
        $this->customEncryptValidate = new customEncryptValidate;
	}

	public function index(Request $request, $s = false){
        $filters = [];
        $user_data  = Auth::user();
        $reqSeg = $request->segment('2');
        if ( isset($user_data) ) {
			if ( $user_data['role'] && $user_data['role'] != 'sub_admin' ) {
				$users = [];
				$totalRecords = '';
				if ($s) {
					$allFilters = base64_decode($s);
					$allFilters = json_decode($allFilters);
					$filters['search_text'] = ((isset($allFilters->search_text) && $allFilters->search_text) ? $allFilters->search_text : '');
				}
				$users = $this->getUsersForAD($filters, $reqSeg, $user_data['id']);
				return view('backend.users.index', ['users'=> $users, 'totalRecords' => $totalRecords, 'user_data' => $user_data, 'reqSeg' => $reqSeg, 'search_text' => ((isset($filters['search_text'])) ? $filters['search_text'] : '')]);
			} else {
				return Redirect::to('admin/dashboard')->with('loggedInError', 'You are already Logged in');
			}
        } else {
            return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
        }
    }

	public function getUsersForAD($filters, $reqSeg, $user_id){
        $getData =
            $this->userModel
				 ->query()
            	 ->when(isset($filters['search_text']) && $filters['search_text'], function ($query) use ($filters) {
					$query->where(function ($query) use ($filters) {
						$query->where(DB::raw("LOWER(`name`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
						$query->orWhere(DB::raw("LOWER(`email`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
					});
				 })
            	 ->orderBy('id', 'DESC')
            	 ->paginate(20);
        return $getData;
    }

	public function getAddUser(){
		$user_data  = Auth::user();
		if (isset($user_data)) {
			if ( $user_data['role'] && $user_data['role'] != 'sub_admin' ) {
				return view('backend.users.add-user');
			} else {
				return Redirect::to('admin/dashboard')->with('loggedInError', 'You are already Logged in');
			}
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function postUser(Request $request){
		// echo '<pre>'; print_r($request->all()); echo '</pre>';
        // echo bcrypt($request->input('password'));
        // die;
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if ( isset($user_data) ){
				if ( $user_data['role'] && $user_data['role'] != 'sub_admin' ) {
					$rules =
						array(
							'name' => 'Required|max:100',
							'email' => 'Required|unique:users',
							'mobile' => 'required|unique:users|regex:/^\S*$/u|numeric|digits:10',
							'role' => 'required',
							'password' => 'Required|min:8',
						);
					$messages =
						[
							'name.required' => "Please enter Name",
							'email.required' => "Please enter Email",
							'mobile.required' => "Please enter Mobile",
							'email.unique' => "The Email ID you have entered is already registered. Please enter a different one",
							'mobile.unique' => "The Mobile Number you have entered is already registered. Please enter a different one",
							'role.required' => "Please select Role",
							'password.required' => "Please enter Password",
							'password.min' => "Password must be at least 8 characters long",
						];
						$validator = Validator::make($request->all(),$rules,$messages);
					if ($validator->fails()){
						return Redirect::back()->withErrors($validator->errors())->withInput();
					} else {
						$name = $request->input('name');
						$email = $request->input('email');
						$mobile = $request->input('mobile');
						$role = $request->input('role');
                        $form_token = $request->input('form_token');
						$check_mobile = $this->userModel->where('mobile', '=', $mobile)->first();
						$createData = $this->userModel->create([
							'name' => $name,
							'email' => $email,
							'mobile' => $mobile,
							'password' => Hash::make($request->input('password')),
							'role' => $role,
							'session_id' => Session::getId(),
                            'form_token' => $form_token,
						]);
						if ( $createData ){
							$errorLog['eventTime'] = date('Y-m-d H:i:s');
							$errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
							$errorLog['user'] = $user_data->id;
							$errorLog['userRole'] = mask_email($user_data->email);
							$errorLog['TransectionType'] = 'USER_MANAGEMENT';
							$errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
							$errorLog['TransectionAction'] = 'ADD_USER';
							$errorLog['TransectionStatus'] = 'SUCCESS';
							$errorLog['LogDescription'] = 'User added successfully';
							LogService::LogInfo($errorLog);
						}
						$uri = $reqSeg.'/users/list';
						return Redirect::to($uri)->with('success', 'User added successfully');
					}
				} else {
					return Redirect::to('admin/dashboard')->with('loggedInError', 'You are already Logged in');
				}
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (UniqueConstraintViolationException $e) {
            return back()->with('duplicate_requests', 'Multiple duplicate request. Wait until the previous request is completed.');
        } catch (QueryException $e) {
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                return back()->with('duplicate_requests', 'Multiple duplicate request. Wait until the previous request is completed.');
            }
            Log::error($e);
            return back()->with('error', 'Database error occurred.');
        } catch (\Throwable $th) {
            $user_data = Auth::user();
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'USER_MANAGEMENT';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'ADD_USER';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to add the user';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function getEditUser(Request $request, $id){
		$user_data  = Auth::user();
        $reqSeg = $request->segment('2');
		if ( isset( $user_data ) ) {
			if ( $user_data['role'] && $user_data['role'] != 'sub_admin' ) {
				$user_id = encrypt_decrypt('decrypt', $id);
				$userDetails = $this->userModel->where('id', '=', $user_id)->first();
				return view('backend.users.add-user')->with(array('userDetails' => $userDetails));
			} else {
				return Redirect::to('admin/dashboard')->with('loggedInError', 'You are already Logged in');
			}
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function updateUser(Request $request, $id){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if ( isset($user_data) ){
				if ( $user_data['role'] && $user_data['role'] != 'sub_admin' ) {
					$user_id = encrypt_decrypt('decrypt', $id);
					$getPrevDet = $this->userModel->where('id', '=', $user_id)->first();
					$rules =
						array(
							'name' => 'Required|max:100',
							'email' => 'Required',
							'mobile' => 'required|regex:/^\S*$/u|numeric|digits:10',
							'role' => 'Required',
						);
					$messages =
						[
							'name.required' => "Please enter Name",
							'email.required' => "Please enter Email",
							'mobile.required' => "Please enter Mobile",
							'role.required' => "Please select Role"
						];
						$validator = Validator::make($request->all(),$rules,$messages);
					if ($validator->fails()){
						return Redirect::back()->withErrors($validator->errors())->withInput();
					} else {
						//echo '<pre>'; print_r($request->all()); echo '</pre>'; die;
						$name = $request->input('name');
						$email = $request->input('email');
						$mobile = $request->input('mobile');
						$role = $request->input('role');

						if ( $request->input('password') == $getPrevDet['password'] ){
							$password = $getPrevDet['password'];
						} else {
							$password = Hash::make($request->input('password')); //hash('sha256',$request->input('password'));
						}
						$updateRec = $this->userModel->where('id', '=', $user_id)->update([ 'name' => $name, 'email' => $email, 'mobile' => $mobile, 'password' => $password, 'role' => $role ]);
						if ( $updateRec ){
							$errorLog['eventTime'] = date('Y-m-d H:i:s');
							$errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
							$errorLog['user'] = $user_data->id;
							$errorLog['userRole'] = mask_email($user_data->email);
							$errorLog['TransectionType'] = 'USER_MANAGEMENT';
							$errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
							$errorLog['TransectionAction'] = 'UPDATE_USER';
							$errorLog['TransectionStatus'] = 'SUCCESS';
							$errorLog['LogDescription'] = 'User updated successfully';
							LogService::LogInfo($errorLog);
						}
						$uri = $reqSeg.'/users/list';
						return Redirect::to($uri)->with('success', 'Success! User updated successfully.');
					}
				} else {
					return Redirect::to('admin/dashboard')->with('loggedInError', 'You are already Logged in');
				}
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            $user_data = Auth::user();
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'USER_MANAGEMENT';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'UPDATE_USER';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to update the user';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function approveUser(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if ( isset( $user_data ) ) {
				if ( $user_data['role'] && $user_data['role'] != 'sub_admin' ) {
					$user_id = encrypt_decrypt('decrypt', $request->input('id'));
					$approveUser = $this->userModel->where('id', '=', $user_id)->update(['status' => 1]);
					$errorLog['eventTime'] = date('Y-m-d H:i:s');
					$errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
					$errorLog['user'] = $user_data->id;
					$errorLog['userRole'] = mask_email($user_data->email);
					$errorLog['TransectionType'] = 'USER';
					$errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
					$errorLog['TransectionAction'] = 'ACTIVATE_USER';
					$errorLog['TransectionStatus'] = 'SUCCESS';
					$errorLog['LogDescription'] = 'User Activated successfully';
					LogService::LogInfo($errorLog);
					return response()->json([ 'status' => 200, 'message' => 'Success', ]);
				} else {
					return Redirect::to('admin/dashboard')->with('loggedInError', 'You are already Logged in');
				}
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
			$user_data  = Auth::user();
			$errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'USER';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'ACTIVATE_USER';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to activate user';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

    public function backToUnpublishUser(Request $request) {
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				if ( $user_data['role'] && $user_data['role'] != 'sub_admin' ) {
					$user_id = encrypt_decrypt('decrypt', $request->input('id'));
					$unPublishUser = $this->userModel->where('id', '=', $user_id)->update(['status' => 0]);

					$errorLog['eventTime'] = date('Y-m-d H:i:s');
					$errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
					$errorLog['user'] = $user_data->id;
					$errorLog['userRole'] = mask_email($user_data->email);
					$errorLog['TransectionType'] = 'USER';
					$errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
					$errorLog['TransectionAction'] = 'DEACTIVATE_USER';
					$errorLog['TransectionStatus'] = 'SUCCESS';
					$errorLog['LogDescription'] = 'User Deactivated successfully';
					LogService::LogInfo($errorLog);
					return response()->json([ 'status' => 200, 'message' => 'Success', ]);
				} else {
					return Redirect::to('admin/dashboard')->with('loggedInError', 'You are already Logged in');
				}
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
			$user_data  = Auth::user();
			$errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'USER';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'DEACTIVATE_USER';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to deactivate user';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

    public function getProfile(Request $request) {
        $user_data  = Auth::user();
		if ( isset( $user_data ) ) {
			return view('backend.users.profile')->with(array('userDetails' => $user_data));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
    }

    public function profileUpdate(Request $request, $id) {
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if ( isset($user_data) ){
				$user_id = encrypt_decrypt('decrypt', $id);
                $password = $request->input('password');
                $password_confirmation = $request->input('password_confirmation');
				$getPrevDet = $this->userModel->where('id', '=', $user_id)->first();
				$rules =
					array(
						'name' => 'Required|max:100',
						'mobile' => 'Required|regex:/^\S*$/u|numeric|digits:10',
						'password' => 'Required|min:8|confirmed',
                        'password_confirmation' => 'Required'
					);
				$messages =
					[
						'name.required' => "Please enter Name",
						'mobile.required' => "Please enter Mobile",
						'password.required' => "Please enter Password",
						'password.min' => "Password must be at least 8 characters long",
                        'password_confirmation.required' => "Please Confirm New Password"
					];
					$validator = Validator::make($request->all(),$rules,$messages);
					$passwordForValidation = $this->getPlainPasswordForValidation($password);
					$validator->after(function ($validator) use ($passwordForValidation) {
						if ( $passwordForValidation !== '' && !$this->hasAllowedPasswordCharacters($passwordForValidation) ) {
							$validator->errors()->add('password', $this->passwordMetacharacterMessage());
							return;
						}

						if ( $passwordForValidation !== '' && !$this->isStrongPassword($passwordForValidation) ) {
							$validator->errors()->add('password', $this->strongPasswordMessage());
						}
					});
				if ($validator->fails()){
					return Redirect::back()->withErrors($validator->errors())->withInput();
				} else {
					//echo '<pre>'; print_r($request->all()); echo '</pre>'; die;
                    if ( $password == $password_confirmation ){
                        $name = $request->input('name');
                        $mobile = $request->input('mobile');
                        //
                        $pp = encrypt_decrypt('decrypt', $password);
                        $hash = $getPrevDet['password'];
                        //
                        $shaPassword = hash('sha256', $pp);
                        if ( Hash::check( $shaPassword, $hash ) ) {
                            $password = $getPrevDet['password'];
                        } else {
                            $password = Hash::make(hash('sha256',$pp)); //Hash::make($request->input('password')); //hash('sha256',$request->input('password'));
                        }
                        //echo ' ---- ' . Hash::make($password); die;
                        $updateProfile = $this->userModel->where('id', '=', $user_id)->update([ 'name' => $name, 'mobile' => $mobile, 'password' => $password ]);
                        if ( $updateProfile ){
                            $errorLog['eventTime'] = date('Y-m-d H:i:s');
                            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                            $errorLog['user'] = $user_data->id;
                            $errorLog['userRole'] = mask_email($user_data->email);
                            $errorLog['TransectionType'] = 'USER_PROFILE';
                            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                            $errorLog['TransectionAction'] = 'UPDATE_PROFILE';
                            $errorLog['TransectionStatus'] = 'SUCCESS';
                            $errorLog['LogDescription'] = 'Profile updated successfully';
                            LogService::LogInfo($errorLog);
                        }
                        $uri = $reqSeg.'/users/profile';
                        return Redirect::to($uri)->with('success', 'Success! Profile updated successfully.');
                    } else {
                        return Redirect::back()->withErrors($validator->errors())->withInput();
                    }
				}
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            $user_data = Auth::user();
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'USER_PROFILE';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'UPDATE_PROFILE';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to update the profile';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

	private function getPlainPasswordForValidation($password){
		try {
			return (string) encrypt_decrypt('decrypt', $password);
		} catch (\Throwable $th) {
			return (string) $password;
		}
	}

	private function hasAllowedPasswordCharacters($password){
		return preg_match('/\A[A-Za-z0-9@._-]+\z/', $password) === 1;
	}

	private function isStrongPassword($password){
		return strlen($password) >= 8
			&& preg_match('/[A-Z]/', $password)
			&& preg_match('/[0-9]/', $password)
			&& preg_match('/[@._-]/', $password);
	}

	private function passwordMetacharacterMessage(){
		return 'Password can contain only letters, numbers, and these special characters: @ . _ -';
	}

	private function strongPasswordMessage(){
		return 'Please enter a strong password. Use at least 1 uppercase letter, 1 number, 1 allowed special character (@ . _ -) and keep it minimum 8 characters long.';
	}

    public function enP(Request $request){
        $_p = base64_decode($request->e);
        $nonceValue = 'higstscure^&';
        $d_p = $this->customEncryptValidate->cryptoJsAesDecrypt($nonceValue, $_p);
        return response()->json([ 'status' => 200, 'message' => 'Success', 'e' => encrypt_decrypt('encrypt', $d_p)]);
    }

}
