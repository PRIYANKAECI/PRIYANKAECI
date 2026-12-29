<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;
use App\Models\Gallery;
use App\Models\GalleryAttachment;
use App\Models\Tag;
use App\Rules\SafeText;
use App\Http\Service\LogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Services\EditorImageUploadService;
use App\Classes\xssClean;
use App\Classes\xssScanner;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Database\QueryException;
class GalleryController extends Controller
{
	protected $userModel;
	protected $galleryModel;
	protected $galleryAttachmentModel;
	protected $tagModel;
	public $xssClean = null;
    public $xssScanner = null;

	public function __construct(User $userModel, Gallery $galleryModel, GalleryAttachment $galleryAttachmentModel,Tag $tagModel)
	{
		$this->userModel =  $userModel;
		$this->galleryModel =  $galleryModel;
		$this->galleryAttachmentModel =  $galleryAttachmentModel;
		$this->tagModel =  $tagModel;
		$this->xssClean = new xssClean;
        $this->xssScanner = new xssScanner;
	}

	public function index(Request $request, $s = false){
		$filters = [];
        $user_data  = Auth::user();
        $reqSeg = $request->segment('2');
        if (isset($user_data)) {
            $galleries = [];
            $totalRecords = '';
            if ($s) {
                $allFilters = base64_decode($s);
                $allFilters = json_decode($allFilters);
                $filters['search_text'] = ((isset($allFilters->search_text) && $allFilters->search_text) ? $allFilters->search_text : '');
            }
            $galleries = $this->getData($filters, $reqSeg, $user_data['id']);
            return view('backend.galleries.index', ['galleries'=> $galleries, 'totalRecords' => $totalRecords, 'user_data' => $user_data, 'reqSeg' => $reqSeg, 'search_text' => ((isset($filters['search_text'])) ? $filters['search_text'] : '')]);
        } else {
            return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
        }
    }
	public function getData($filters, $reqSeg, $user_id){
        $getData =
            $this->galleryModel
				 ->query()
             	 ->with('gallery_attachment')
            	 ->when(isset($filters['search_text']) && $filters['search_text'], function ($query) use ($filters) {
					$query->where(function ($query) use ($filters) {
						$query->where(DB::raw("LOWER(`title`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
						$query->orWhere(DB::raw("LOWER(`description`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
					});
				 })
            	 ->orderBy('id', 'DESC')
            	 ->paginate(10);
        return $getData;
    }
	public function getGalleryPageFrontend(Request $request, $id){
				//dd($id);
				try {
				$reqSeg1 = $request->segment('2');
		 $reqSeg = encrypt_decrypt('decrypt', $id);
		if($reqSeg){
		 $allimages = $this->galleryModel->with('gallery_attachment')->where('status', '=', '1')->where('category',$reqSeg)->orderBy('id','DESC')->get();
		}
		 foreach( $allimages as $k => $v ){
				$v['encrypted_id'] = encrypt_decrypt('encrypt', $v['id']);
				}

		return view('frontend.gallery')->with(array('allimages' => $allimages,));
			}catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
		//return view('frontend.gallery',compact('allimages'));
    }
	public function getGalleryPageFrontendcategory(Request $request){
		try {
		$filters = [];
		// $user_data  = Auth::user();
		 $reqSeg = $request->segment('2');

			 $allimages = $this->galleryModel->with('gallery_attachment')->where('status', '=', 1)->get()->groupBy('category');
			 //dd($allimages);


		return view('frontend.categorygallery',compact('allimages'));
	} catch (\Throwable $th) {
		Log::error($th);
		return redirect('server-error');
	}
    }


	public function getsinglepagegallery(Request $request, $id){
		try {
		$reqSeg = $request->segment('1');
		$sgval = $request->segment('3');
		$segval = encrypt_decrypt('decrypt', $sgval);
		if (is_numeric($segval)) {
		  $mid = encrypt_decrypt('decrypt', $id);

			  $imgDetails = $this->galleryAttachmentModel->where('gallery_id', '=', $mid)->paginate(20);
			  $galname = $this->galleryModel->where('id', '=', $mid)->first();
			  foreach( $imgDetails as $k => $v ){
				$v['encrypted_id'] = encrypt_decrypt('encrypt', $v['id']);
				//dd($v['encrypted_id']);
				}
			  //$mDetails['encrypted_id'] = encrypt_decrypt('encrypt', $mDetails['id']);

			  return view('frontend.single-gallery', ['reqSeg' => $reqSeg,'imgDetails' => $imgDetails,'galname'=>$galname]);
			}else{ return redirect('/404');}
		} catch (\Throwable $th) {
				Log::error($th);
				return redirect('server-error');
			}
	  }
	public function getAddGallery(){
		$user_data  = Auth::user();
		if (isset($user_data)) {
			$tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
			return view('backend.galleries.add-gallery')->with(array('tags' => $tags));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function postGallery(Request $request){
		//echo '<pre>'; print_r($request->all()); echo '</pre>';  die;

		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$rules =
					array(
						'title' => 'Required|max:200|regex:/^[a-z\d\-_:.\’,\#"\‘@&\s()]+$/i',
                        'galdescription'=> ['required', 'max:5000', new SafeText()],
						'tag_id' => 'Required',
						'event_date' => 'Required',
						'category' => 'Required',
						'gallery_photos.*' => 'max:5000|mimes:jpeg,png,jpg'

					);
				$messages =
					[
						'title.required' => "Please enter Title",
                        'title.max' => "Please Enter less than 200 character",
						'galdescription.required' => "Please enter Description",
                        'galdescription.max' => "Please Enter less than 5000 character",
						'category.required' => "Please enter Category",
						'tag_id.required' => "Please select Tags",
						'event_date.required' => "Please select Date of Event",
						'gallery_photos.mimes' => "Please upload valid files. Only .jpeg / .png / .jpg format is allowed",
						'gallery_photos.max' => "Please upload valid files. Size upto 5 MB is allowed"
					];
				$validator = Validator::make($request->all(),$rules,$messages);
				//echo '<pre>'; print_r($validator->errors()); echo '</pre>';  die;
				if ($validator->fails()){
					return Redirect::back()->withErrors($validator->errors())->withInput();
				} else {
					$title = $this->xssClean->clean_input(Check_Input($request->input('title')));
					$description = $request->input('galdescription');
					if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}
                    $form_token = $request->input('form_token');
					$tag_id = implode(',',$request->input('tag_id'));
					$start_date_val = $request->input('event_date');
                    $start_date_value = date_create($start_date_val);
                    $event_date =  date_format($start_date_value, "Y-m-d");
					$category = $this->xssClean->clean_input(Check_Input($request->input('category')));
					$venue = $this->xssClean->clean_input(Check_Input($request->input('event_place')));

					$user_id = $user_data['id'];
                    $description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);

					//dd($user_id );
					$create_gallery = $this->galleryModel->create([
						'title' => $title,
						'description' => $description,
						'category' => $category,
						'tags' => $tag_id,
						'event_date' => $event_date,
						'event_place' => $venue,
						'user_id' => $user_id,
						'resource_type' => 'gallery',
                        'form_token' => $form_token,
					]);
					//dd($create_gallery);
					if ( $create_gallery ) {
						$image_arr = array();
						$i = 0;
						$gallery_id = $create_gallery['id'];
						if ( $request->file('gallery_photos') && count($request->file('gallery_photos')) > 0 ){
							foreach ($request->file('gallery_photos') as $file) {
								$image_file = $this->uploadAttachment($_FILES['gallery_photos'], 'gallery_photos', $i);
								$photonameoriginal = $file->getClientOriginalName($i);
								$nameonly = explode('.', $photonameoriginal);
								$originalname = str_replace('-', ' ', $nameonly[0]);
								//dd($originalname);
                                $image_result = (array) json_decode($image_file);
								if ( $image_result['status'] == 500 && $image_result['image'] == '' ){
									return Redirect::back()->with('file_malicious_error', $image_result['message'])->withInput();
								}
								if ($image_file) {
									$insert_attachment = $this->galleryAttachmentModel->create([
										'gallery_id' => $gallery_id,
										'attachment' => '/uploads/gallery_attachments/'.$image_result['image'],
										'original_name' => $originalname
									]);
								}
								$i++;
							}
						}
					}
					$errorLog['eventTime'] = date('Y-m-d H:i:s');
                    $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                    $errorLog['user'] = $user_data->id;
                    $errorLog['userRole'] = mask_email($user_data->email);
                    $errorLog['TransectionType'] = 'Gallery';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'ADD_GALLERY';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Gallery Added successfully';
                    LogService::LogInfo($errorLog);
					return Redirect::to('admin/galleries/list')->with('success', 'Gallery added successfully');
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
            $errorLog['TransectionType'] = 'GALLERY';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Added_Gallery';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Added Gallery';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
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
	public function updateGallery(Request $request, $id){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $id);
                $getPrevDet = $this->galleryModel->where('id', '=', $ev_id)->first();
				$rules =
					array(
						'title' => 'Required|max:200|regex:/^[a-z\d\-_:.\’,\#"\‘@&\s()]+$/i',
                        'galdescription'=> ['required', 'max:5000', new SafeText()],
						'tag_id' => 'Required',
						'event_date' => 'Required',
						'category' => 'Required',
						'gallery_photos.*' => 'max:5000|mimes:jpeg,png,jpg'
					);
				$messages =
					[
						'title.required' => "Please enter Title",
                        'title.max' => "Please Enter less than 200 character",
						'galdescription.required' => "Please enter Description",
                        'description.max' => "Please Enter less than 5000 character",
						'category.required' => "Please enter Category",
						'tag_id.required' => "Please select Tags",
						'event_date.required' => "Please select Date of Event",
						'gallery_photos.mimes' => "Please upload valid files. Only .jpeg / .png / .jpg format is allowed",
						'gallery_photos.max' => "Please upload valid files. Size upto 5 MB is allowed"
					];
				$validator = Validator::make($request->all(), $rules, $messages);
				if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {

					$st_dt = $request->input('event_date');
                    $st_dt_val = date_create($st_dt);
                    $event_date =  date_format($st_dt_val, "Y-m-d");
					//
					$description = $request->input('galdescription');
					if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}
                    $description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);
					$update_gallery =
						$this->galleryModel->where('id', '=', $ev_id)->update([
							'title' => $this->xssClean->clean_input(Check_Input($request->input('title'))),
							'description' => $description,
							'tags' => implode(',',$request->input('tag_id')),
							'event_date' => $event_date,
							'event_place' => $this->xssClean->clean_input(Check_Input($request->input('event_place'))),
							'category' => $this->xssClean->clean_input(Check_Input($request->input('category'))),
							'resource_type' => 'gallery'

						]);
					if ( $update_gallery ){
						$file = $request->file('gallery_photos');
						if ( $request->file('gallery_photos') && count($request->file('gallery_photos')) > 0 ){
							$image_arr = array();
							$i = 0;
							foreach ($request->file('gallery_photos') as $file) {
								$image_file = $this->uploadAttachment($_FILES['gallery_photos'], 'gallery_photos', $i);
								$photonameoriginal = $file->getClientOriginalName($i);
								$nameonly = explode('.', $photonameoriginal);
								$originalname = str_replace('-', ' ', $nameonly[0]);
								$data = json_decode($image_file, true);
								if ( $data['message'] == 'Success' && $data['status'] == '200' ){
									$insertPhoto = $this->galleryAttachmentModel->create([
										'gallery_id' => $ev_id,
										'attachment' => '/uploads/gallery_attachments/'.$data['image'],
										'original_name' => $originalname
									]);
								}
								$i++;
							}
						}
					}
					$errorLog['eventTime'] = date('Y-m-d H:i:s');
                    $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                    $errorLog['user'] = $user_data->id;
                    $errorLog['userRole'] = mask_email($user_data->email);
                    $errorLog['TransectionType'] = 'Gallery';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'UPDATE_GALLERY';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Gallery Updated successfully';
                    LogService::LogInfo($errorLog);
				    return Redirect::to('admin/galleries/list')->with('success', 'Success! Gallery updated successfully.');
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
            $errorLog['TransectionType'] = 'GALLERY';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_update_Gallery';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Update Gallery';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
	}
	public function deleteGalleryAttachment(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $request->input('id'));
                $delete_attachment = $this->galleryAttachmentModel::where('id', '=', $ev_id)->delete();
				$errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'Gallery';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'DELETE_GALLERY_Attechment';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Gallery Attechment Delete successfully';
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
            $errorLog['TransectionType'] = 'GALLERY';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_delete_Gallery_Attechment';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Delete Gallery Attechment';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }
	public function softDeleteGallery(Request $request){
		//echo '<pre>'; print_r($request->all()); echo '</pre>';  die;
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');

            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $request->input('id'));
                $soft_delete_gallery = $this->galleryModel::where('id', '=', $ev_id)->update([ 'status' => $request->status]);
				$errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'Gallery';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = ( ( $request->status==1 ) ? 'Publish' : 'UnPublish').'_GALLERY';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Gallery '. ( ( $request->status==1 ) ? 'Published' : 'Un-Published') .' successfully';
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
            $errorLog['TransectionType'] = 'GALLERY';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_'.( ( $request->status==1 ) ? 'Publish' : 'UnPublish').'_Gallery';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to '.( ( $request->status==1 ) ? 'Publish' : 'UnPublish').' Gallery';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }
	public function uploadAttachment($image, $name, $i){
        if ( $_FILES[$name]['size'] > 0 ) {
            $errors = array();
            $file_name = $_FILES[$name]['name'][$i];
            $file_size = $_FILES[$name]['size'][$i];
            $file_tmp = $_FILES[$name]['tmp_name'][$i];
            $file_type = $_FILES[$name]['type'][$i];
            @$file_ext = strtolower(end(explode('.', $_FILES[$name]['name'][$i])));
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
						move_uploaded_file($file_tmp, "uploads/gallery_attachments/". $image_file);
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
        }
    }

	public function getEditGallery(Request $request, $id){
		$user_data  = Auth::user();
        $reqSeg = $request->segment('2');
		if (isset($user_data)) {
			$ev_id = encrypt_decrypt('decrypt', $id);
			$galleryDetails = $this->galleryModel->with('gallery_attachment')->where('id', '=', $ev_id)->first();
			$tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
			return view('backend.galleries.add-gallery')->with(array('galleryDetails' => $galleryDetails, 'tags' => $tags));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}










}
