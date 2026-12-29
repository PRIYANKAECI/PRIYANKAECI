<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;
use App\Models\Event;
use App\Models\Tag;
use App\Rules\SafeText;
use App\Models\EventAttachment;
use App\Http\Service\LogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Services\EditorImageUploadService;
use App\Models\Gallery;
use App\Models\GalleryAttachment;
use App\Models\Resource;
use App\Models\ResourceAttachment;
use App\Models\CommonSliderImage;
use App\Classes\xssClean;
use App\Classes\xssScanner;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Database\QueryException;

class EventController extends Controller
{
	protected $userModel;
	protected $eventModel;
	protected $eventAttachmentModel;
	protected $tagModel;
	protected $galleryModel;
	protected $galleryAttachmentModel;
	protected $ResourceModel;
	protected $ResourceAttachmentModel;
	protected $CommonSliderImageModel;
	public $xssClean = null;
    public $xssScanner = null;

	public function __construct(CommonSliderImage $CommonSliderImageModel,User $userModel, Event $eventModel, EventAttachment $eventAttachmentModel,Gallery $galleryModel, GalleryAttachment $galleryAttachmentModel,Resource $ResourceModel, ResourceAttachment $ResourceAttachmentModel, Tag $tagModel)
	{
		$this->CommonSliderImageModel =  $CommonSliderImageModel;
		$this->userModel =  $userModel;
		$this->eventModel =  $eventModel;
		$this->eventAttachmentModel =  $eventAttachmentModel;
		$this->tagModel =  $tagModel;
		$this->galleryModel =  $galleryModel;
		$this->galleryAttachmentModel =  $galleryAttachmentModel;
		$this->ResourceModel =  $ResourceModel;
		$this->ResourceAttachmentModel =  $ResourceAttachmentModel;
        $this->xssScanner = new xssScanner;

		$this->xssClean = new xssClean;
	}

	public function index(Request $request, $s = false){
        $filters = [];
        $user_data  = Auth::user();
        $reqSeg = $request->segment('2');
        if (isset($user_data)) {
            $events = [];
            $totalRecords = '';
            if ($s) {
                $allFilters = base64_decode($s);
                $allFilters = json_decode($allFilters);
                $filters['search_text'] = ((isset($allFilters->search_text) && $allFilters->search_text) ? $allFilters->search_text : '');
            }
            $events = $this->getData($filters, $reqSeg, $user_data['id']);
            return view('backend.events.index', ['events'=> $events, 'totalRecords' => $totalRecords, 'user_data' => $user_data, 'reqSeg' => $reqSeg, 'search_text' => ((isset($filters['search_text'])) ? $filters['search_text'] : '')]);
        } else {
            return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
        }
    }

	public function getData($filters, $reqSeg, $user_id){
        $getData =
            $this->eventModel
				 ->query()
             	 ->with('event_attachment')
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

	public function getAddEvent(){
		$user_data  = Auth::user();
		if (isset($user_data)) {
			$tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
			return view('backend.events.add-event')->with(array('tags' => $tags));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function postEvent(Request $request){
		//echo '<pre>'; print_r($request->all()); echo '</pre>';  die;
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$rules =
					array(
						'title' => 'Required|max:200|regex:/^[a-z\d\-_:.@&\s]+$/i',
                        'description'=> ['required', 'max:5000', new SafeText()],
						'tag_id' => 'Required',
						'start_date' => 'Required',
						'end_date' => 'Required',
						'event_photos.*' => 'max:5000|mimes:jpeg,png,jpg',
						'url' => ['nullable','regex:/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i']
					);
				$messages =
					[
						'title.required' => "Please enter Title",
                        'title.max' => "Please Enter less than 200 character",
						'description.required' => "Please enter Description",
						'description.max' => "Please Enter less than 5000 character",
						'tag_id.required' => "Please select Tags",
						'start_date.required' => "Please select Start Date",
						'end_date.required' => "Please select End Date",
						'event_photos.mimes' => "Please upload valid files. Only .jpeg / .png / .jpg format is allowed",
						'event_photos.max' => "Please upload valid files. Size upto 5 MB is allowed"
					];
				$validator = Validator::make($request->all(),$rules,$messages);
				//echo '<pre>'; print_r($validator->errors()); echo '</pre>';  die;
				if ($validator->fails()){
					return Redirect::back()->withErrors($validator->errors())->withInput();
				} else {
					$title = $this->xssClean->clean_input(Check_Input($request->input('title')));
					$description = $request->input('description');
					if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}
					$tag_id = implode(',',$request->input('tag_id'));
					$event_coordinator = $this->xssClean->clean_input(Check_Input($request->input('event_coordinator')));

                    $form_token = $request->input('form_token');
                    $description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);
					//
					$start_date_val = $request->input('start_date');
                    $start_date_value = date_create($start_date_val);
                    $start_date =  date_format($start_date_value, "Y-m-d");
					//
					$end_date_val = $request->input('end_date');
                    $end_date_value = date_create($end_date_val);
                    $end_date =  date_format($end_date_value, "Y-m-d");
					//
					$venue = $this->xssClean->clean_input(Check_Input($request->input('venue')));
					$video_link = $this->xssClean->clean_input(Check_Input($request->input('video_link')));
					$url = $this->xssClean->clean_input(Check_Input($request->input('url')));
					$remarks = $this->xssClean->clean_input(Check_Input($request->input('remarks')));
					$user_id = $user_data['id'];
					$create_event = $this->eventModel->create([
						'title' => $title,
						'description' => $description,
						'tags' => $tag_id,
						'event_coordinator' => $event_coordinator,
						'start_date' => $start_date,
						'end_date' => $end_date,
						'venue' => $venue,
						'video_link' => $video_link,
						'url' => $url,
						'remarks' => $remarks,
						'user_id' => $user_id,
						'resource_type' => 'event',
                        'form_token' => $form_token,
					]);
					if ( $create_event ) {
						$image_arr = array();
						$i = 0;
						$event_id = $create_event['id'];
						if ( $request->file('event_photos') && count($request->file('event_photos')) > 0 ){
							foreach ($request->file('event_photos') as $file) {
								$image_file = $this->uploadAttachment($_FILES['event_photos'], 'event_photos', $i);
                                $image_result = (array) json_decode($image_file);
								if ( $image_result['status'] == 500 && $image_result['image'] == '' ){
									return Redirect::back()->with('file_malicious_error', $image_result['message'])->withInput();
								}
								if ($image_file) {
									$insert_attachment = $this->eventAttachmentModel->create([
										'event_id' => $event_id,
										'attachment' => '/uploads/event_attachments/'.$image_result['image']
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
                    $errorLog['TransectionType'] = 'EVENTS';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'ADD_EVENT';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Event Added successfully';
                    LogService::LogInfo($errorLog);
					return Redirect::to('admin/events/list')->with('success', 'Event added successfully');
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
            $errorLog['TransectionType'] = 'EVENT';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed_Add_event';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Event Added';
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

	public function getEditEvent(Request $request, $id){
		$user_data  = Auth::user();
        $reqSeg = $request->segment('2');
		if (isset($user_data)) {
			$ev_id = encrypt_decrypt('decrypt', $id);
			$eventDetails = $this->eventModel->with('event_attachment')->where('id', '=', $ev_id)->first();
			$tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
			return view('backend.events.add-event')->with(array('eventDetails' => $eventDetails, 'tags' => $tags));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function updateEvent(Request $request, $id){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $id);
                $getPrevDet = $this->eventModel->where('id', '=', $ev_id)->first();
				$rules =
					array(
						'title' => 'Required|max:200|regex:/^[a-z\d\-_:.@&\s]+$/i',
                        'description'=> ['required', 'max:5000', new SafeText()],
						'tag_id' => 'Required',
						'start_date' => 'Required',
						'end_date' => 'Required',
						'event_photos.*' => 'max:5000|mimes:jpeg,png,jpg',
					);
				$messages =
					[
						'title.required' => "Please enter Title",
                        'title.max' => "Please Enter less than 200 character",
						'description.required' => "Please enter Description",
                        'description.max' => "Please Enter less than 5000 character",
						'tag_id.required' => "Please select Tags",
						'start_date.required' => "Please select Start Date",
						'end_date.required' => "Please select End Date",
						'event_photos.mimes' => "Please upload valid files. Only .jpeg / .png / .jpg format is allowed",
						'event_photos.max' => "Please upload valid files. Size upto 5 MB is allowed"
					];
				$validator = Validator::make($request->all(), $rules, $messages);
				if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {
					$st_dt = $request->input('start_date');
                    $st_dt_val = date_create($st_dt);
                    $start_date =  date_format($st_dt_val, "Y-m-d");
					//
					$en_dt = $request->input('end_date');
                    $en_dt_val = date_create($en_dt);
                    $end_date =  date_format($en_dt_val, "Y-m-d");
					$description = $request->input('description');
					if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}
                    $description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);
					$update_event =
						$this->eventModel->where('id', '=', $ev_id)->update([
							'title' => $request->input('title'),
							'description' => $request->input('description'),
							'tags' => implode(',',$request->input('tag_id')),
							'event_coordinator' => $request->input('event_coordinator'),
							'start_date' => $start_date,
							'end_date' => $end_date,
							'venue' => $request->input('venue'),
							'video_link' => $request->input('video_link'),
							'url' => $request->input('url'),
							'remarks' => $request->input('remarks'),
							'resource_type' => 'event'
						]);
					if ( $update_event ){
						$file = $request->file('event_photos');
						if ( $request->file('event_photos') && count($request->file('event_photos')) > 0 ){
							$image_arr = array();
							$i = 0;
							foreach ($request->file('event_photos') as $file) {
								$image_file = $this->uploadAttachment($_FILES['event_photos'], 'event_photos', $i);
								$data = json_decode($image_file, true);
								if ( $data['message'] == 'Success' && $data['status'] == '200' ){
									$insertPhoto = $this->eventAttachmentModel->create([
										'event_id' => $ev_id,
										'attachment' => '/uploads/event_attachments/'.$data['image']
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
                    $errorLog['TransectionType'] = 'EVENTS';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'UPDATE_EVENT';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Event Updated successfully';
                    LogService::LogInfo($errorLog);
				return Redirect::to('admin/events/list')->with('success', 'Success! Event updated successfully.');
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
            $errorLog['TransectionType'] = 'EVENT';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed_update_event';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Event update';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function deleteEventAttachment(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $request->input('id'));
                $delete_attachment = $this->eventAttachmentModel::where('id', '=', $ev_id)->delete();
				$errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'EVENTS';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'DELETE_EVENT_ATTECHMENT';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Delete Attechment successfully';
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
            $errorLog['TransectionType'] = 'EVENT';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed_delete_eventattechment';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to delete Event Attechment';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

	public function softDeleteEvent(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $request->input('id'));
                $soft_delete_event = $this->eventModel::where('id', '=', $ev_id)->update([ 'is_deleted' => 1, 'is_published' => 0 ]);
				$errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'EVENTS';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'DELETE_EVENT';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Event Deleted successfully';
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
            $errorLog['TransectionType'] = 'EVENT';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed_delete_event';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Event Delete';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

	public function approveEvent(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $request->input('id'));
                $approveEvent = $this->eventModel->where('id', '=', $ev_id)->update(['is_published' => 1, 'is_deleted' => 0]);
				$errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'EVENTS';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'PUBLISH_EVENT';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Event Publish successfully';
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
            $errorLog['TransectionType'] = 'EVENT';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed_publish_event';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Event publish';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

    public function backToUnpublishEvent(Request $request) {
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $request->input('id'));
                $unPublishEvent = $this->eventModel->where('id', '=', $ev_id)->update(['is_published' => 0]);
				$errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'EVENTS';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'UNPUBLISH_EVENT';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Event unpublished successfully';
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
            $errorLog['TransectionType'] = 'EVENT';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed_unpublish_event';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Event unpublish';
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
						move_uploaded_file($file_tmp, "uploads/event_attachments/". $image_file);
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

	public function getEventsPageFrontend(Request $request){

        $reqSeg = $request->segment('1');
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$events = $this->eventModel->query()->with('event_attachment')->where('is_published','1')->orderBy('id', 'DESC')->get();
		foreach( $events as $k => $v ){
			$v['encrypted_id'] = encrypt_decrypt('encrypt', $v['id']);
			//dd($v['encrypted_id']);
			}
		return view('frontend.events')->with(array('sliderImages' => $sliderImages, 'events' => $events));
    }
	public function getsinglepageevent(Request $request, $id){
         //dd($request);
		$reqSeg = $request->segment('1');
		$mid = encrypt_decrypt('decrypt', $id);
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$imgDetails = $this->eventAttachmentModel->where('event_id', '=', $mid)->get();
		$eventname = $this->eventModel->where('id', '=', $mid)->first();
		foreach( $imgDetails as $k => $v ){
			$v['encrypted_id'] = encrypt_decrypt('encrypt', $v['id']);
			//dd($v['encrypted_id']);
		}
		//$mDetails['encrypted_id'] = encrypt_decrypt('encrypt', $mDetails['id']);

		return view('frontend.single-event', ['sliderImages' => $sliderImages,'reqSeg' => $reqSeg,'imgDetails' => $imgDetails,'eventname'=>$eventname]);

	  }
	  public function ievp2022(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$imgDetails = $this->eventAttachmentModel->where('event_id', '=', '9')->get();
		$eventname = $this->eventModel->where('id', '=', '9')->first();
		return view('frontend.events.ievp2022')->with(array('sliderImages' => $sliderImages,'eventname' => $eventname,'imgDetails' => $imgDetails,));
	}
	public function ievp2021(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$imgDetails =$this->eventModel->with('event_attachment')->where('id', '7')->first();
		$galleryImages = $this->galleryModel->with('gallery_attachment')->where('status', 1)->where('id', '5')->first();
		$recimages1 =  $this->ResourceModel->with('resource_attachment')->where('resource_type_id', '7')->whereNull('resource_type_sub_cat_id')->get();
		$recimages =  $this->ResourceModel->with('resource_attachment')->where('resource_type_id','7')->where('resource_type_sub_cat_id','2')->get();
		return view('frontend.events.ievp2021')->with(array('sliderImages' => $sliderImages,'imgDetails' => $imgDetails,'recimages'=>$recimages,'recimages1'=>$recimages1,'galleryImages' => $galleryImages));

	}
	public function ievp2020(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$imgDetails =$this->eventModel->with('event_attachment')->where('id', '6')->first();
		return view('frontend.events.ievp2020')->with(array('sliderImages' => $sliderImages,'imgDetails' => $imgDetails));
	}
	public function eep2021(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$galleryImages = $this->galleryModel->with('gallery_attachment')->where('status', 1)->where('id', '7')->first();
        $recimages =  $this->ResourceModel->with('resource_attachment')->where('resource_type_id', '7')->where('resource_type_sub_cat_id','1')->get();
	    $imgDetails =$this->eventModel->with('event_attachment')->where('id', '8')->first();

		return view('frontend.events.eep2021')->with(array('sliderImages' => $sliderImages,'imgDetails' => $imgDetails,'recimages'=>$recimages,'galleryImages' => $galleryImages));
	}
	public function eep2020(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$galleryImages = $this->galleryModel->with('gallery_attachment')->where('status', 1)->where('id', '4')->first();
        $recimages =  $this->ResourceModel->with('resource_attachment')->where('resource_type_id', '7')->whereNull('resource_type_sub_cat_id')->get();
		$webnarpresentation = $this->ResourceModel->with('resource_attachment')->where('resource_type_id','7')->where('resource_type_sub_cat_id','3')->get();
    	$imgDetails =$this->eventModel->with('event_attachment')->where('id', '5')->first();
		return view('frontend.events.eep2020')->with(array('sliderImages' => $sliderImages,'imgDetails' => $imgDetails,'recimages'=>$recimages,'galleryImages' => $galleryImages,'webnarpresentation'=>$webnarpresentation));
	}

	public function getEventsData($filters, $reqSeg){
		$s_t = ( ( $filters && (isset($filters['s_t']) ) ) ? $filters['s_t'] : '' );
		$s_y = ( ( $filters && (isset($filters['s_y']) ) ) ? $filters['s_y'] : '' );
		$s_m = ( ( $filters && (isset($filters['s_m']) ) ) ? $filters['s_m'] : '' );
		//DB::enableQueryLog();
        $getData =
            $this->eventModel
				 ->query()
             	 ->with('event_attachment')
				 ->when($s_t, function ($query) use ($s_t) {
					$query->where(function($query) use ($s_t){
						$query->where(DB::raw("LOWER(`title`)"), 'LIKE', '%'.strtolower($s_t).'%');
						$query->orWhere(DB::raw("LOWER(`description`)"), 'LIKE', '%'.strtolower($s_t).'%');
					});
				 })
				 ->when($s_y && $s_m, function ($query) use ($s_m, $s_y) {
					$query->where(function($query) use ($s_y, $s_m){
						$query->whereYear('start_date', $s_y);
						$query->orWhereYear('end_date', $s_y);
						$query->orWhereMonth('start_date', $s_m);
						$query->orWhereMonth('end_date', $s_m);
					});
				 })
				 ->when($s_y && $s_m=='', function ($query) use ($s_y) {
					$query->whereYear('start_date', $s_y);
					$query->orWhereYear('end_date', $s_y);
				 })
				 ->when($s_m && $s_y=='', function ($query) use ($s_m) {
					$query->whereMonth('start_date', $s_m);
					$query->orWhereMonth('end_date', $s_m);
				 })
            	 ->orderBy('id', 'DESC')
            	 ->paginate(10);
		//dd(DB::getQueryLog());
        return $getData;
    }

	public function getEventsYearDropdown(){
		$years = [];
		$start_year = ( date('Y') - 10 ); //1970;
		$end_year = ( date('Y') + 11 );
		for($start_year; $start_year < $end_year; $start_year++){
			array_push($years, $start_year);
		}
		return $years;
	}

	public function getEventsMonthDropdown() {
		$months =
			array("01" => "January", "02" => "February", "03" => "March", "04" => "April", "05" => "May", "06" => "June", "07" => "July", "08" => "August", "09" => "September", "10" => "October", "11" => "November", "12" => "December");
		return $months;
	}

}
