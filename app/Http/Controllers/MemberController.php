<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Activation;
use Redirect;
use App\Models\User;
use App\Models\Member;
use App\Models\Tag;
use App\Models\MemberAttachment;
use App\Models\CommonSliderImage;
use Session;
use DB;
use Validator;
use Input;
use Auth;
use Log;
use Mail;
use Illuminate\Http\Request;
use DateTime;
use App\Classes\xssClean;

class MemberController extends Controller
{
	public $xssClean = null;
	protected $userModel;
	protected $memberModel;
	protected $memberAttachmentModel;
	protected $tagModel;
	protected $CommonSliderImageModel;
	
	public function __construct(User $userModel, Member $memberModel, MemberAttachment $memberAttachmentModel, Tag $tagModel, CommonSliderImage $CommonSliderImageModel)
	{
		$this->userModel =  $userModel;
		$this->memberModel =  $memberModel;
		$this->memberAttachmentModel =  $memberAttachmentModel;
		$this->tagModel =  $tagModel;
		$this->CommonSliderImageModel =  $CommonSliderImageModel;
		$this->xssClean = new xssClean;
	}

	public function index(Request $request, $s = false){
        $filters = [];
        $user_data  = Auth::user();
        $reqSeg = $request->segment('2');
        if (isset($user_data)) {
            $members = [];
            $totalRecords = '';
            if ($s) {
                $allFilters = base64_decode($s);
                $allFilters = json_decode($allFilters);
                $filters['search_text'] = ((isset($allFilters->search_text) && $allFilters->search_text) ? $allFilters->search_text : '');
            }
            $members = $this->getData($filters, $reqSeg, $user_data['id']);
            return view('backend.members.index', ['members'=> $members, 'totalRecords' => $totalRecords, 'user_data' => $user_data, 'reqSeg' => $reqSeg, 'search_text' => ((isset($filters['search_text'])) ? $filters['search_text'] : '')]);
        } else {
            return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
        }
    }

	public function getData($filters, $reqSeg, $user_id){
        $getData =
            $this->memberModel
				 ->query()
             	 ->with('member_attachment')
            	 ->when(isset($filters['search_text']) && $filters['search_text'], function ($query) use ($filters) {
					$query->where(function ($query) use ($filters) {
						$query->where(DB::raw("LOWER(`title`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
						$query->orWhere(DB::raw("LOWER(`description`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
					});
				 })
            	 ->orderBy('title', 'ASC')
            	 ->paginate(10);
        return $getData;
    }

	public function getAddMember(){
		$user_data  = Auth::user();
		if (isset($user_data)) {
			$tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
			return view('backend.members.add-member')->with(array('tags' => $tags));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}
	
	public function postMember(Request $request){
		//echo '<pre>'; print_r($request->all()); echo '</pre>';  die;
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$rules = 
					array(
						'title' => 'Required',
						'description' => 'Required',
						'tags' => 'Required',
						'thumbnail' => 'max:5000|mimes:jpeg,png,jpg'
					);
				$messages = 
					[
						'title.required' => "Please enter Title",
						'description.required' => "Please enter Description",
						'tags.required' => "Please select Tags",
						'thumbnail.mimes' => "Please upload valid file. Only .jpeg / .png / .jpg format is allowed",
						'thumbnail.max' => "Please upload valid files. Size upto 5 MB is allowed"
					];
				$validator = Validator::make($request->all(),$rules,$messages);
				//echo '<pre>'; print_r($validator->errors()); echo '</pre>';  die;
				if ($validator->fails()){
					return Redirect::back()->withErrors($validator->errors())->withInput();
				} else {
					$title = $this->xssClean->clean_input(Check_Input($request->input('title')));
					$description = $request->input('description');
					$tags = implode(',',$request->input('tags'));
					$user_id = $user_data['id'];
					$create_member = $this->memberModel->create([
						'title' => $title,
						'description' => $description,
						'tags' => $tags,
						'user_id' => $user_id,
						'resource_type' => 'member'
					]);
					if ( $create_member ) {
						$member_id = $create_member['id'];
						if ( $request->file('thumbnail') ){
							$image_file = $this->uploadAttachment($_FILES['thumbnail'], 'thumbnail');
							if ($image_file) {
								$insert_attachment = $this->memberAttachmentModel->create([
									'member_id' => $member_id,
									'attachment' => '/uploads/member_attachments/'.$image_file
								]);
							}
						}
					}
					return Redirect::to('admin/members/list')->with('success', 'Member added successfully');
				}
			} else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function getEditMember(Request $request, $id){
		$user_data  = Auth::user();
        $reqSeg = $request->segment('2');
		if (isset($user_data)) {	
			$mb_id = encrypt_decrypt('decrypt', $id);
			$memberDetails = $this->memberModel->with('member_attachment')->where('id', '=', $mb_id)->first();
			$tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
			return view('backend.members.add-member')->with(array('memberDetails' => $memberDetails, 'tags' => $tags));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function updateMember(Request $request, $id){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$mb_id = encrypt_decrypt('decrypt', $id);
                $getPrevDet = $this->memberModel->where('id', '=', $mb_id)->first();
				$rules = 
					array(
						'title' => 'Required',
						'description' => 'Required',
						'tags' => 'Required',
						'thumbnail' => 'max:5000|mimes:jpeg,png,jpg',
					);
				$messages = 
					[
						'title.required' => "Please enter Title",
						'description.required' => "Please enter Description",
						'tags.required' => "Please select Tags",
						'thumbnail.mimes' => "Please upload valid files. Only .jpeg / .png / .jpg format is allowed",
						'thumbnail.max' => "Please upload valid files. Size upto 5 MB is allowed"
					];
				$validator = Validator::make($request->all(), $rules, $messages);
				if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {
					$update_member = 
						$this->memberModel->where('id', '=', $mb_id)->update([
							'title' => $this->xssClean->clean_input(Check_Input($request->input('title'))),
							'description' => $this->xssClean->clean_input(Check_Input($request->input('description'))),
							'tags' => implode(',',$request->input('tags')),
							'resource_type' => 'member'
						]);
					if ( $update_member ){
						$file = $request->file('thumbnail');
						if ( $request->file('thumbnail') ){
								$image_file = $this->uploadAttachment($_FILES['thumbnail'], 'thumbnail');
								if ($image_file) {
									$insertPhoto = $this->memberAttachmentModel->updateOrCreate(
										['member_id' => $mb_id],
										['attachment' => '/uploads/member_attachments/'.$image_file, 'member_id' => $mb_id]
									);
								}
							
						}
					}
				return Redirect::to('admin/members/list')->with('success', 'Success! Member updated successfully.');
				}
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function softDeleteMember(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$member_id = encrypt_decrypt('decrypt', $request->input('id'));
                $soft_delete_member = $this->memberModel::where('id', '=', $member_id)->update([ 'is_deleted' => 1, 'is_published' => 0 ]);
                return response()->json([ 'status' => 200, 'message' => 'Success', ]);
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
    }

	public function approveMember(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$member_id = encrypt_decrypt('decrypt', $request->input('id'));
                $approveMember = $this->memberModel->where('id', '=', $member_id)->update(['is_published' => 1, 'is_deleted' => 0]);
                return response()->json([ 'status' => 200, 'message' => 'Success', ]);
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
    }

    public function backToUnpublishMember(Request $request) {
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$member_id = encrypt_decrypt('decrypt', $request->input('id'));
                $unPublishMember = $this->memberModel->where('id', '=', $member_id)->update(['is_published' => 0]);
                return response()->json([ 'status' => 200, 'message' => 'Success', ]);
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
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
            $image_file = time().$file_name;

            if (empty($errors) == true) {
                move_uploaded_file($file_tmp, "uploads/member_attachments/". $image_file);
                return $image_file;
            } else {
                return $image_flage = 0;
            }
        } else {
            return 'size issue';
        }
    }

	public function getMembersPageFrontend(Request $request, $s=false){
        $filters = [];
        $reqSeg = $request->segment('1');
		if ($s) {
			$allFilters = base64_decode($s);
			$allFilters = json_decode($allFilters);
			$filters['s_t'] = ((isset($allFilters->s_t) && $allFilters->s_t) ? $allFilters->s_t : '');
		}
		$members = $this->getMembersData($filters, $reqSeg);
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		return view('frontend.members')->with(array('members' => $members, 'sliderImages' => $sliderImages, 's_t' => ($filters && (isset($filters['s_t'])) ? $filters['s_t'] : '')));
    }

	public function getMembersData($filters, $reqSeg){
		$s_t = ( ( $filters && (isset($filters['s_t']) ) ) ? $filters['s_t'] : '' );
		//DB::enableQueryLog();
        $getData =
            $this->memberModel
				 ->query()
             	 ->with('member_attachment')
				 ->where('is_published', 1)
				 ->when($s_t, function ($query) use ($s_t) {
					$query->where(function($query) use ($s_t){
						$query->where(DB::raw("LOWER(`title`)"), 'LIKE', '%'.strtolower($s_t).'%');
						$query->orWhere(DB::raw("LOWER(`description`)"), 'LIKE', '%'.strtolower($s_t).'%');
					});
				 })
            	 ->orderBy('title', 'ASC')
            	 ->paginate(10);
		//dd(DB::getQueryLog());
        return $getData;
    }

	public function getDetailPage(Request $request, $id){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
			if ( $id ){
				$mb_id = encrypt_decrypt('decrypt', $id);
				$getMemberDetail = $this->memberModel->with('member_attachment')->where('id', $mb_id)->first();
			}
			$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
			return view('frontend._detail')->with(array('memberDetail' => $getMemberDetail, 'sliderImages' => $sliderImages));
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
	}
	
}
