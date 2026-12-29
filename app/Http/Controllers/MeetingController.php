<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Models\CommonSliderImage;
use App\Http\Service\LogService;
use App\Models\Meeting;
use App\Models\MeetingLink;
use Illuminate\Http\Request;
use App\Models\Tag;
class MeetingController extends Controller
{
    //
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected $MeetingModel;
    protected $MeetingLinkModel;
    protected $CommonSliderImageModel;
    protected $tagModel;
    public function __construct(Meeting $MeetingModel, CommonSliderImage $CommonSliderImageModel,MeetingLink $MeetingLinkModel,Tag $tagModel)
    {
        //$this->middleware('auth');
        $this->MeetingModel =  $MeetingModel;
        $this->MeetingLinkModel =  $MeetingLinkModel;
        $this->CommonSliderImageModel =  $CommonSliderImageModel;
        $this->tagModel =  $tagModel;
    }
    public function index(Request $request){
        //		return view('frontend.meeting')->with(array('meetinglist' => $meetinglist));
	}


    /* Start Below two Function use in Meeting front end*/
    public function list(Request $request){
        // dd("test");
         $meetinglist = $this->MeetingModel->where('status', '=', 1)->paginate(4);
         foreach( $meetinglist as $k => $v ){
             $v['encrypted_id'] = $this->encrypt_decrypt('encrypt', $v['id']);
             //dd($v['encrypted_id']);
             }
            // $meetinglist = $meetinglist->values()->all();
         //dd($meetinglist);
         $sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
         return view('frontend.meeting')->with(array('meetinglist' => $meetinglist, 'sliderImages' => $sliderImages));
     }
     public function getfrontendsinglepage(Request $request, $id){

       $reqSeg = $request->segment('1');
         $mid = $this->encrypt_decrypt('decrypt', $id);

             $mDetails = $this->MeetingModel->where('id', '=', $mid)->first();
             $mDetails['encrypted_id'] = $this->encrypt_decrypt('encrypt', $mDetails['id']);
            $link= $this->MeetingLinkModel->where('meeting_id',$mDetails['id'])->get();
           // dd($link);
             return view('frontend.single-meeting', ['reqSeg' => $reqSeg,'mDetails' => $mDetails, 'encrypted_id' => $id,'link'=>$link]);

     }

/* END Function use in Meeting front end after that start backend funtions*/

    public function add(){
        $user_data  = Auth::user();
        if (isset($user_data)) {
        $tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
               // dd("test");
               return view('backend.meetings.add')->with(array('tags' => $tags));
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }

     }
     public function postmeetingdata(Request $request){
        try {
            $user_data  = Auth::user();
           // dd($user_data);
            //$reqSeg = $request->segment('1');
          //  echo"<pre>";
         // print_r($request->all());
       // print_r($request->file('lfile'));
        //  die();

            if (isset($user_data)) {

                $rules =
                    array(
                        'name' => 'Required',
                        'dom' => 'Required',
                        'place' => 'Required',
                        'excerpt' => 'Required',
                        'page_content' => 'Required',
                        'type' => 'Required',
                        'image' => 'Required',
                        'published_date' => 'Required',
                        'image' => 'mimes:jpg,jpeg,png',

                    );
                $messages =
                    [
                        'name.required' => 'Please Enter Name',
                        'dom.required' => 'Please select Date Of Meeting',
                        'place.required' => 'Please enter Place name of Meeting',
                        'excerpt.required' => 'Please enter Short detail of Meeting',
                        'page_content.required' => 'Please enter Page Content ',
                        'type.required' => 'Please enter Type of Meeting',
                        'image.mimes' => "Please upload valid files. Only .jpg / .jpeg / .png format is allowed",
                       //'image.required' => 'Please enter Thumbnail Image of meeting',
                        'published_date.required' => 'Select Publised Date of meeting',

                    ];
                $validator = Validator::make($request->all(), $rules, $messages);
                if ($validator->fails()) {
                    //dd("test");
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {
                    //dd("test1");
                    $name = trim($this->checkInput($request->input('name')));
                    $excerpt = trim($request->input('excerpt'));
                    $place = trim($request->input('place'));
                    $type = trim($this->checkInput($request->input('type')));
                    $page_content = $request->input('page_content');
                    $tag_id = implode(',',$request->input('tag_id'));
                    $file = $request->file('image');

                    if( $file != '' ){
                        $file_clnt_nm = time().'_'.$file->getClientOriginalName();
                        $destinationPath = 'uploads/meeting-images';
                        $file->move($destinationPath,$file_clnt_nm);
                        $meeting_img = $file_clnt_nm;
                    } else {
                        $meeting_img = '';
                    }


                    //
                    $dom_val = $request->input('dom');
                    $dom_value = date_create($dom_val);
                    $dom_date =  date_format($dom_value, "Y-m-d");

                    $m_published_val = $request->input('published_date');
                    $m_published_value = date_create($m_published_val);
                    $m_published_date =  date_format($m_published_value, "Y-m-d");


                    $mdata = new Meeting();
                    $mdata->title = $name;
                    $mdata->excerpt = $excerpt;
                    $mdata->place = $place;
                    $mdata->type = $type;
                    $mdata->content = $page_content;
                    $mdata->tags = $tag_id;
                    $mdata->m_published_by = $user_data['id'];
                    $mdata->date = $dom_date;
                    $mdata->m_published_date= $m_published_date;
                    $mdata->front_image_url= $meeting_img;
                    $mdata->resource_type= 'meeting';

                    //dd($mdata);
                    $mdata->save();
                    //dd($mdata)['id'];
                        $errorLog['eventTime'] = date('Y-m-d H:i:s');
                        $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                        $errorLog['user'] = $user_data->id;
                        $errorLog['userRole'] = $user_data->name;
                        $errorLog['TransectionType'] = 'MEETING';
                        $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                        $errorLog['TransectionAction'] = 'ADD_MEETING';
                        $errorLog['TransectionStatus'] = 'SUCCESS';
                        $errorLog['LogDescription'] = 'Meeting Added successfully';
                        LogService::LogInfo($errorLog);
                    return Redirect::to('admin/meetings/list')->with('success', 'Meeting Added Successfully');
                }
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to Add Meeting.');
            }
        } catch (\Throwable $th) {
            $user_data  = Auth::user();
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = $user_data->name;
            $errorLog['TransectionType'] = 'MEETING';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Added_Meeting';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Added Meeting';
            LogService::LogInfo($errorLog);
           Log::error($th);
            return redirect('server-error');
        }
    }


    public function adminmeetinglist(Request $request){
        $user_data  = Auth::user();
        // dd("test");
        if (isset($user_data)) {
         $adminmeetinglist = $this->MeetingModel->orderBy('id', 'DESC')->get();
         foreach( $adminmeetinglist as $k => $v ){
            $v['encrypted_id'] = $this->encrypt_decrypt('encrypt', $v['id']);
            //dd($v['encrypted_id']);
            }
            $adminmeetinglist = $adminmeetinglist->values()->all();
         //dd($meetinglist);
         return view('backend.meetings.list')->with(array('adminmeetinglist' => $adminmeetinglist));
        } else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
     }
     public function getadminmeetinglistedit(Request $request, $id){

        $user_data  = Auth::user();
        $reqSeg = $request->segment('1');
        if (isset($user_data)) {
            $mid = $this->encrypt_decrypt('decrypt', $id);

            $mDetails = $this->MeetingModel->where('id', '=', $mid)->first();
            $mDetails['encrypted_id'] = $this->encrypt_decrypt('encrypt', $mDetails['id']);
            $tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();

            return view('backend.meetings.add', ['user_data' => $user_data, 'reqSeg' => $reqSeg,'mDetails' => $mDetails, 'encrypted_id' => $id,'tags' => $tags]);
        } else {
            return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
        }
    }
    public function postadminmeetinglistedit(Request $request, $id){
        try {
            //echo '<pre>'; print_r($request->all()); echo '</pre>';  die;
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
                $mid = $this->encrypt_decrypt('decrypt', $id);
                $getPrevDet = $this->MeetingModel->where('id', '=', $mid )->first();
                $rules =
                    array(
                        'name' => 'Required',
                        'dom' => 'Required',
                        'place' => 'Required',
                        'excerpt' => 'Required',
                        'page_content' => 'Required',
                        'type' => 'Required',
                        //'image' => 'Required',
                        'published_date' => 'Required',
                    );
                $messages =
                    [
                       'name.required' => 'Please Enter Name',
                        'dom.required' => 'Please select Date Of Meeting',
                        'place.required' => 'Please enter Place name of Meeting',
                        'excerpt.required' => 'Please enter Short detail of Meeting',
                        'page_content.required' => 'Please enter Page Content ',
                        'type.required' => 'Please enter Type of Meeting',
                       'image.mimes' => "Please upload valid files. Only .jpg / .jpeg / .png format is allowed",
                        'published_date.required' => 'Select Publised Date of meeting',
                    ];
                $validator = Validator::make($request->all(), $rules, $messages);
                if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {
                    $name = trim($this->checkInput($request->input('name')));
                    $excerpt = trim($request->input('excerpt'));
                    $place = trim($request->input('place'));
                    $type = trim($this->checkInput($request->input('type')));
                    $page_content = $request->input('page_content');

                    $m_published_by = $user_data['id'];
                    $date = $request->input('dom');
                   // $front_image_url= $request->input('image');
                    $m_published_date= $request->input('published_date');
                    $file = $request->file('image');
                    if( $file != '' ){
                        $file_clnt_nm = time().'_'.$file->getClientOriginalName();
                        $destinationPath = 'uploads/meeting-images';
                        $file->move($destinationPath,$file_clnt_nm);
                        $meeting_img = $file_clnt_nm;
                    } else {
                        $meeting_img = '';
                    }

                    $updateRec =
                        $this->MeetingModel->where('id', '=', $mid)->update([
                            'title'=>$name,
                            'excerpt'=>$excerpt,
                            'place'=>$place,
                            'type'=>$type,
                            'content' => $page_content,
                            'tags' => implode(',',$request->input('tag_id')),
                            'm_published_by'=>$m_published_by,
                            'date'=>$date,
                            'm_published_date'=>$m_published_date,
                            'front_image_url'=>$meeting_img,
                            'resource_type' => 'meeting'
                        ]);
                   // dd($updateRec);
                        $errorLog['eventTime'] = date('Y-m-d H:i:s');
                        $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                        $errorLog['user'] = $user_data->id;
                        $errorLog['userRole'] = $user_data->name;
                        $errorLog['TransectionType'] = 'MEETING';
                        $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                        $errorLog['TransectionAction'] = 'UPDATE_MEETING';
                        $errorLog['TransectionStatus'] = 'SUCCESS';
                        $errorLog['LogDescription'] = 'Meeting Update successfully';
                        LogService::LogInfo($errorLog);
                    return Redirect::to('admin/meetings/list')->with('success', 'Meeting  has been updated successfully');
                }
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            $user_data  = Auth::user();
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = $user_data->name;
            $errorLog['TransectionType'] = 'MEETING';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_update_Meeting';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Update Meeting';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }
    public function softDeleteMeeting(Request $request){
		//echo '<pre>'; print_r($request->all()); echo '</pre>';  die;
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');

            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $request->input('id'));
                $soft_delete_meeting = $this->MeetingModel::where('id', '=', $ev_id)->update([ 'status' => $request->status]);
                        $errorLog['eventTime'] = date('Y-m-d H:i:s');
                        $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                        $errorLog['user'] = $user_data->id;
                        $errorLog['userRole'] = $user_data->name;
                        $errorLog['TransectionType'] = 'MEETING';
                        $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                        $errorLog['TransectionAction'] = 'DELETE_MEETING';
                        $errorLog['TransectionStatus'] = 'SUCCESS';
                        $errorLog['LogDescription'] = 'Meeting Deleted successfully';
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
            $errorLog['userRole'] = $user_data->name;
            $errorLog['TransectionType'] = 'MEETING';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_delete_Meeting';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Delete Meeting';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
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
    public function checkInput($input){
        return $datainput = strip_tags(trim($input));
    }

    //meeting link function below
/*
    public function addlink(Request $request){
        $user_data  = Auth::user();
		if (isset($user_data)) {
			$meetingdetail = $this->MeetingModel->where('status', '=', 1)->get();
			return view('backend.meetings.addlink')->with(array('meetingdetail' => $meetingdetail));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}

  //dd($meetinglist);

}
public function postmeetinglinkdata(Request $request){
 try {
     $user_data  = Auth::user();
    // dd($user_data);
     //$reqSeg = $request->segment('1');
   //  echo"<pre>";
   //print_r($request->all());
// print_r($request->file('lfile'));
  //die();

     if (isset($user_data)) {

         $rules =
             array(

                 'name' => 'Required',
                 'link_desc' => 'Required',

             );
         $messages =
             [

                 'name.required' => 'Please Enter Name of Meeting Link',
                 'link_desc.required' => 'Please Enter Meeting link',


             ];
         $validator = Validator::make($request->all(), $rules, $messages);
         if ($validator->fails()) {
             //dd("test");
             return Redirect::back()->withErrors($validator->errors())->withInput();
         } else {
             //dd("test1");
             $name = trim($this->checkInput($request->input('name')));
             $m_id = $request->input('meeting_id');
            // dd($m_id);
            $link_desc = $request->input('link_desc');
            $mldata = new MeetingLink();
             $mldata->name = $name;
             $mldata->meeting_id = $m_id;
             $mldata->link_desc = $link_desc;
            // dd($mldata);
             $mldata->save();


             return Redirect::to('admin/meetings/linklist')->with('success', 'Meeting Link Added Successfully');
         }
     } else {
         return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to Add Meeting.');
     }
 } catch (\Throwable $th) {
    Log::error($th);
     return redirect('server-error');
 }
}
public function adminmeetinglinklist(Request $request){
    // dd("test");
     $adminmeetinglinklist = $this->MeetingLinkModel->orderBy('id', 'DESC')->get();
     foreach( $adminmeetinglinklist as $k => $v ){
        $v['encrypted_id'] = $this->encrypt_decrypt('encrypt', $v['id']);
        //dd($v['encrypted_id']);
        }
        $adminmeetinglinklist = $adminmeetinglinklist->values()->all();
     //dd($meetinglist);
     return view('backend.meetings.linklist')->with(array('adminmeetinglinklist' => $adminmeetinglinklist));
 }
 public function getadminmeetinglinklistedit(Request $request, $id){

    $user_data  = Auth::user();
    $reqSeg = $request->segment('1');
    if (isset($user_data)) {
        $mid = $this->encrypt_decrypt('decrypt', $id);
        $meetingdetail = $this->MeetingModel->where('status', '=', 1)->get();

        $LinkDetails = $this->MeetingLinkModel->where('id', '=', $mid)->first();
        $LinkDetails['encrypted_id'] = $this->encrypt_decrypt('encrypt', $LinkDetails['id']);

        return view('backend.meetings.addlink', ['user_data' => $user_data, 'reqSeg' => $reqSeg,'LinkDetails' => $LinkDetails,'meetingdetail'=>$meetingdetail, 'encrypted_id' => $id]);
    } else {
        return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
    }
}
public function postadminmeetinglinklistedit(Request $request, $id){
    try {
        $user_data  = Auth::user();
        $reqSeg = $request->segment('1');
        if (isset($user_data)) {
            $mid = $this->encrypt_decrypt('decrypt', $id);
            $getPrevDet = $this->MeetingLinkModel->where('id', '=', $mid )->first();
            $rules =
                array(
                    'name' => 'Required',
                    'meeting_id' => 'Required',
                    'link_desc' => 'Required',

                );
            $messages =
                [
                   'name.required' => 'Please Enter Name',
                    'meeting_id.required' => 'Please select Meeting id',
                    'link_desc.required' => 'Please enter Meeting Link desc',

                ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return Redirect::back()->withErrors($validator->errors())->withInput();
            } else {
                $name = trim($this->checkInput($request->input('name')));
                $meeting_id = trim($request->input('meeting_id'));
                $link_desc = $request->input('link_desc');


                $updatelink =
                    $this->MeetingLinkModel->where('id', '=', $mid)->update([
                        'name'=>$name,
                        'meeting_id'=>$meeting_id,
                        'link_desc' => $link_desc,

                    ]);
               // dd($updateRec);
                return Redirect::to('admin/meetings/linklist')->with('success', 'Meeting Link has been updated successfully');
            }
        } else {
            return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
        }
    } catch (\Throwable $th) {
        Log::error($th);
        return redirect('server-error');
    }
}

*/
}
