<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use App\Models\ResourceType;
use App\Models\Tag;
use App\Models\User;
use App\Models\Resource;
use App\Models\ResourceAttachment;
use App\Models\ResourceTypeSubCategory;
use App\Models\CommonSliderImage;
use App\Rules\SafeText;
use App\Http\Service\LogService;
use App\Services\EditorImageUploadService;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Input;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Classes\xssClean;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Classes\xssScanner;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Database\QueryException;

class BannerImageController extends Controller {
	protected $ResourceTypeModel;
	protected $ResourceTypeSubCategoryModel;
	protected $ResourceModel;
	protected $ResourceAttachmentModel;
	protected $tagModel;
	protected $userModel;
    protected $CommonSliderImageModel;
	public $xssClean = null;
	public $xssScanner = null;

	public function __construct(ResourceType $ResourceTypeModel, Resource $ResourceModel, ResourceAttachment $ResourceAttachmentModel, Tag $tagModel, User $userModel, ResourceTypeSubCategory $ResourceTypeSubCategoryModel, CommonSliderImage $CommonSliderImageModel)
	{
		$this->ResourceTypeModel =  $ResourceTypeModel;
		$this->ResourceModel =  $ResourceModel;
		$this->ResourceAttachmentModel =  $ResourceAttachmentModel;
		$this->ResourceTypeSubCategoryModel =  $ResourceTypeSubCategoryModel;
		$this->tagModel =  $tagModel;
		$this->userModel =  $userModel;
		$this->xssClean = new xssClean;
		$this->xssScanner = new xssScanner;
        $this->CommonSliderImageModel =  $CommonSliderImageModel;
	}

	public function index(Request $request, $s = false){
		try {
			$filters = [];
			$user_data  = Auth::user();
			$reqSeg = $request->segment('2');
			if (isset($user_data)) {
				$banners = [];
				$totalRecords = '';
				if ($s) {
					$allFilters = base64_decode($s);
					$allFilters = json_decode($allFilters);
					$filters['search_text'] = ((isset($allFilters->search_text) && $allFilters->search_text) ? $allFilters->search_text : '');
				}
				$banners = $this->getBannersForAD($filters, $reqSeg, $user_data['id']);
				return view('backend.banners.index', ['banners'=> $banners, 'totalRecords' => $totalRecords, 'user_data' => $user_data, 'reqSeg' => $reqSeg, 'search_text' => ((isset($filters['search_text'])) ? $filters['search_text'] : '')]);
			} else {
				return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
			}
		} catch (\Throwable $th) {
			Log::error($th);
			return redirect('server-error');
		}
    }

	public function getBannersForAD($filters=false, $reqSeg, $user_id){
        $banners =
            $this->CommonSliderImageModel
				 ->query()
            	 ->when(isset($filters['search_text']) && $filters['search_text'], function ($query) use ($filters) {
					$query->where(function ($query) use ($filters) {
						$query->where(DB::raw("LOWER(`title`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
						$query->orWhere(DB::raw("LOWER(`description`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
					});
				 })
            	 ->orderBy('id', 'DESC')
				 ->paginate(10);
        return $banners;
    }

	public function getAddBannerImage(){
		$user_data  = Auth::user();
		if (isset($user_data)) {
			$banners =
				$this->CommonSliderImageModel
					 ->where('is_published', '=', 1)
					 ->orderBy('title', 'ASC')
					 ->get();
			return view('backend.banners.add-banner')->with(array('banners' => $banners));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function postBannerImage(Request $request){
		//echo '<pre>'; print_r($request->all()); echo '</pre>'; die;
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$rules =
					array(
						'title' => ['required', 'max:200', 'regex:/^[a-z\d\-_:\.\’,\#"\‘@&\s()]+$/i', new SafeText()],
                        'description'=> ['required', 'max:5000', new SafeText()],
						'date' => 'Required',
						'path' => 'max:5000|Required|mimes:jpg,jpeg,png'
					);
				$messages =
					[
						'title.required' => "Please enter Title",
                        'title.max' => "Please Enter less than 200 character",
						'description.required' => "Please enter Description",
                        'description.max' => "Please Enter less than 5000 character",
						'date.required' => "Please select Date",
						'path.mimes' => "Please upload a valid file. Only .jpg / .jpeg / .png format is allowed",
                        'path.max' => "Please upload valid files. Size upto 5 MB is allowed"
					];
				$validator = Validator::make($request->all(),$rules,$messages);
				if ($validator->fails()){
					//echo '<pre>'; print_r($validator->errors()); echo '</pre>'; die;
					return Redirect::back()->withErrors($validator->errors())->withInput();
				} else {
					//echo '<pre>'; print_r($request->all()); die;
					$title = $this->xssClean->clean_input(Check_Input($request->input('title')));
					$description = $request->input('description');
					if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}
					$date = $request->input('date');
					$user_id = $user_data['id'];
                    $form_token = $request->input('form_token');
					$description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);
					
                   $desc_plain = trim(str_replace(['<', '>'], '', strip_tags(html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
                   $file = $request->file('path');
					if($file !=''){
                        $image_file = $this->uploadAttachment($_FILES['path'], 'path');
                        $data = json_decode($image_file, true);
                        if ( $data['message'] == 'Success' && $data['status'] == '200' ){
                            $file_clnt_nm = time().'_'.$file->getClientOriginalName();
                            $destinationPath = 'uploads/common-slider';
                            //$file->move($destinationPath,$file_clnt_nm);
                            $file_path = $destinationPath.'/'.$file_clnt_nm;
                        } else {
                            $file_path = '';
                            return Redirect::back()->with('file_malicious_error', $data['message'])->withInput();
                        }
					} else { $file_path = ''; }

					$date_val = $request->input('date');
					$date_value = date_create($date_val);
					$date_str =  date_format($date_value, "Y-m-d");
					//
					$createBanner = $this->CommonSliderImageModel->create([
						'title' => $title,
						'description' => $desc_plain,
						'date' => $date_str,
						'path' => $file_path,
						'user_id' => $user_id,
                        'form_token' => $form_token,
					]);
					$errorLog['eventTime'] = date('Y-m-d H:i:s');
                    $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                    $errorLog['user'] = $user_data->id;
                    $errorLog['userRole'] = mask_email($user_data->email);
                    $errorLog['TransectionType'] = 'BANNER';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'ADD_BANNER';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Banner Added successfully';
                    LogService::LogInfo($errorLog);
					return Redirect::to('admin/banner_images/list')->with('success', 'Success! Banner added successfully.');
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
			$user_data  = Auth::user();
			$errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'BANNER';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Added_Banner';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to add Banner';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function convertBytes($bytes) {
        if ($bytes >= 1073741824) { $bytes = number_format($bytes / 1073741824, 2) . ' GB'; }
        elseif ($bytes >= 1048576) { $bytes = number_format($bytes / 1048576, 2) . ' MB'; }
        elseif ($bytes >= 1024) { $bytes = number_format($bytes / 1024, 2) . ' KB'; }
        elseif ($bytes > 1) { $bytes = $bytes . ' bytes'; }
        elseif ($bytes == 1) { $bytes = $bytes . ' byte'; }
        else { $bytes = '0 bytes'; }
        return $bytes;
	}

    public function tinyMceUploadImage(Request $request, EditorImageUploadService $service) {
        try {
            $url = $service->upload($request->file('file'));

            return response()->json([
                'location' => $url
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function uploadAttachment($image, $name){
        if ($_FILES[$name]['size'] > 0) {
            $errors = array();
            $file_name = $_FILES[$name]['name'];
            $file_size = $_FILES[$name]['size'];
            $file_tmp = $_FILES[$name]['tmp_name'];
            $file_type = $_FILES[$name]['type'];
            @$file_ext = strtolower(end(explode('.', $_FILES[$name]['name'])));
			$if_double_extension = substr_count($file_name, '.') > 1;
			if ( $if_double_extension ) {
				$response = array( 'status' => 500, 'message' => 'Invalid File!! Filename with two extensions is not supported due to security restrictions.', 'image' => '' );
				header('Content-Type: application/json');
				return json_encode($response);
			}
			if(
				$file_size > 0
					&&
				in_array($file_type, ['application/pdf', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.slideshow', 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png', 'image/jpg'])
			) {
				$sanitize_file_name = filename_sanitizer($file_name);
				$image_file = time().'_'.$sanitize_file_name;
				if (empty($errors) == true) {
					$file_content = file_get_contents($file_tmp);
					$if_valid = $this->xssScanner->ifXssCorrupted($file_content);
					if ( $if_valid == false ){
						move_uploaded_file($file_tmp, "uploads/common-slider/". $image_file);
						//
						$response = array( 'status' => 200, 'message' => 'Success', 'image' => $image_file );
						header('Content-Type: application/json');
						return json_encode($response);
					} else {
						$response = array( 'status' => 500, 'message' => 'Invalid File!! The uploaded file contains malicious content.', 'image' => '' );
						header('Content-Type: application/json');
						return json_encode($response);
					}
				} else {
					$response = array( 'status' => 500, 'message' => 'Invalid File!!', 'image' => '' );
					header('Content-Type: application/json');
					return json_encode($response);
				}
			} else {
				$response = array( 'status' => 500, 'message' => 'Invalid File!!', 'image' => '' );
				header('Content-Type: application/json');
				return json_encode($response);
			}
        } else {
			$response = array( 'status' => 500, 'message' => 'Invalid File!!', 'image' => '' );
			header('Content-Type: application/json');
			return json_encode($response);
            return 'size issue';
        }
    }

	public function getEditBannerImage(Request $request, $id){
		$user_data  = Auth::user();
        $reqSeg = $request->segment('2');
		if (isset($user_data)) {
			$banner_id = encrypt_decrypt('decrypt', $id);
			$bannerDetails = $this->CommonSliderImageModel->where('id', '=', $banner_id)->first();
			return view('backend.banners.add-banner')->with(array('bannerDetails' => $bannerDetails));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function updateBannerImage(Request $request, $id){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$banner_id = encrypt_decrypt('decrypt', $id);
                $getPrevDet = $this->CommonSliderImageModel->where('id', '=', $banner_id)->first();
				$rules =
					array(
						'title' => ['required', 'max:200', 'regex:/^[a-z\d\-_:\.\’,\#"\‘@&\s()]+$/i', new SafeText()],
						'description'=> ['required', 'max:5000', new SafeText()],
						'date' => 'Required',
						'path' => 'max:5000|mimes:jpg,jpeg,png'
					);
				$messages =
					[
						'title.required' => "Please enter Title",
                        'title.max' => "Please Enter less than 200 character",
						'description.required' => "Please enter Description",
                        'description.max' => "Please Enter less than 5000 character",
						'date.required' => "Please select Date",
						'path.mimes' => "Please upload a valid file. Only .jpg / .jpeg / .png format is allowed",
                        'path.max' => "Please upload valid files. Size upto 5 MB is allowed"
					];
				$validator = Validator::make($request->all(), $rules, $messages);

				if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {
					$title = $this->xssClean->clean_input(Check_Input($request->input('title')));
					$description = $request->input('description');
					if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}
                    $description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);
					//
					$date_val = $request->input('date');
					$date_value = date_create($date_val);
					$date =  date_format($date_value, "Y-m-d");
					//
					$path = $request->file('path');
					if ( $request->file('path') == '' ){
						$getExistingFile = $this->CommonSliderImageModel->where('id', '=', $banner_id)->first();
						$file_path = $getExistingFile['path'];
					} else {
						$file = $request->file('path');
						$image_file = $this->uploadAttachment($_FILES['path'], 'path');
                        $data = json_decode($image_file, true);
                        if ( $data['message'] == 'Success' && $data['status'] == '200' ){
                            $file_clnt_nm = time().'_'.$file->getClientOriginalName();
                            $destinationPath = 'uploads/common-slider';
                            //$file->move($destinationPath,$file_clnt_nm);
                            $file_path = $destinationPath.'/'.$file_clnt_nm;
                        } else {
                            $file_path = '';
                            return Redirect::back()->with('file_malicious_error', $data['message'])->withInput();
                        }
					}

					$desc_plain = trim(str_replace(['<', '>'], '', strip_tags(html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
					
					$update_banner =
						$this->CommonSliderImageModel->where('id', '=', $banner_id)->update([
							'title' => $title,
							'description' => $desc_plain,
							'date' => $date,
							'path' => $file_path
						]);
					$errorLog['eventTime'] = date('Y-m-d H:i:s');
                    $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                    $errorLog['user'] = $user_data->id;
                    $errorLog['userRole'] = mask_email($user_data->email);
                    $errorLog['TransectionType'] = 'BANNER';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'UPDATE_BANNER';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Banner Updated successfully';
                    LogService::LogInfo($errorLog);
					return Redirect::to('admin/banner_images/list')->with('success', 'Success! Banner updated successfully.');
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
            $errorLog['TransectionType'] = 'BANNER';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_update_Banner';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to update Banner';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function backToUnpublishBanner(Request $request) {
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$banner_id = encrypt_decrypt('decrypt', $request->input('id'));
                $unPublishBanner = $this->CommonSliderImageModel->where('id', '=', $banner_id)->update(['is_published' => 0]);
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'BANNER';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'Unpublish_BANNER';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Banner Unpublish successfully';
                LogService::LogInfo($errorLog);
				return response()->json([ 'status' => 200, 'message' => 'Success', ]);
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
			$user_data  = Auth::user();
			$errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'BANNER';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Unpublish_Banner';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Unpublish Banner';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

	public function approveBanner(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$banner_id = encrypt_decrypt('decrypt', $request->input('id'));
                $approveBanner = $this->CommonSliderImageModel->where('id', '=', $banner_id)->update(['is_published' => 1]);
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'BANNER';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'Approve_BANNER';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Banner Approved successfully';
                LogService::LogInfo($errorLog);
				return response()->json([ 'status' => 200, 'message' => 'Success', ]);
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
			$user_data  = Auth::user();
			$errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'BANNER';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Approved_BANNER';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Approved Banner';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

}
