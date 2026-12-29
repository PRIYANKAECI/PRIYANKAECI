<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Models\Tag;
use App\Rules\SafeText;
use App\Http\Service\LogService;
use App\Services\EditorImageUploadService;
use App\Models\News;
use Illuminate\Http\Request;
use App\Classes\xssClean;
use App\Classes\xssScanner;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Database\QueryException;
class NewsController extends Controller
{
    //
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected $NewsModel;
    protected $tagModel;
    public $xssClean = null;
	public $xssScanner = null;

    public function __construct(News $NewsModel, Tag $tagModel)
    {
        //$this->middleware('auth');
        $this->NewsModel =  $NewsModel;
        $this->tagModel =  $tagModel;
        $this->xssClean = new xssClean;
		$this->xssScanner = new xssScanner;

    }
    public function index(Request $request){
        //		return view('frontend.meeting')->with(array('meetinglist' => $meetinglist));
	}


    /* Start Below two Function use in Meeting front end*/


     public function list(Request $request){
        // dd("test");
         $newslist = $this->NewsModel->where('status', '=', 1)->paginate(5);
         foreach( $newslist as $k => $v ){
             $v['encrypted_id'] = $this->encrypt_decrypt('encrypt', $v['id']);
             //dd($v['encrypted_id']);
             }
            // $meetinglist = $meetinglist->values()->all();
         //dd($meetinglist);
         return view('frontend.news')->with(array('newslist' => $newslist));
     }

/* END Function use in Meeting front end after that start backend funtions*/

    public function add(Request $request){
         $user_data  = Auth::user();
		if (isset($user_data)) {
         $tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
         // dd("test");
         return view('backend.news.add')->with(array('tags' => $tags));
        } else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}

     }
     public function postnewsdata(Request $request){
        try {
            $user_data  = Auth::user();
           // dd($user_data);
            //$reqSeg = $request->segment('1');
          //dd($request);
            if (isset($user_data)) {

                $rules =
                    array(
                        'name' => 'Required|max:200|regex:/^[a-z\d\-_:.\’,\#"\‘@&\s()]+$/i',
                        'content'=> ['required', 'max:5000', 'regex:/^[a-z\d\-_:.\’,\#"\‘@&\s()]+$/i', new SafeText()],
                        'm_published_date' => 'Required',
                        'tag_id' => 'Required',

                    );
                $messages =
                    [
                        'name.required' => 'Enter News Title',
                        'name.max' => "Please Enter less than 200 character",
                        'content.max' => "Please Enter less than 5000 character",
                        'm_published_date.required' => 'Select Publised Date of meeting',
                        'tag_id.required' => "Please select Tags",

                    ];
                $validator = Validator::make($request->all(), $rules, $messages);
                if ($validator->fails()) {
                    //dd("test");
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {
                    //dd("test1");
                    $name = trim($this->checkInput($request->input('name')));
                    $news_content = trim($this->checkInput($request->input('content')));
                    $tag_id = implode(',',$request->input('tag_id'));
                    $news_published_val = $request->input('m_published_date');
                    $news_published_value = date_create($news_published_val);
                    $news_published_date =  date_format($news_published_value, "Y-m-d");

                    if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $news_content) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}

                    $form_token = $request->input('form_token');
					$news_content = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $news_content);

                    $mdata = new News();
                    $mdata->title = $name;
                    $mdata->tags = $tag_id;
                    $mdata->content = $news_content;
                    $mdata->news_published_date= $news_published_date;
                    $mdata->resource_type= 'news';
                    $mdata->form_token= $form_token;

                    //dd($mdata);
                    $mdata->save();
                    $errorLog['eventTime'] = date('Y-m-d H:i:s');
                    $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                    $errorLog['user'] = $user_data->id;
                    $errorLog['userRole'] = mask_email($user_data->email);
                    $errorLog['TransectionType'] = 'News';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'ADD_NEWS';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'News added successfully';
                    LogService::LogInfo($errorLog);
                    return Redirect::to('admin/news/newslist')->with('success', 'Lattest News Added Successfully');
                }
            } else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to Add Meeting.');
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
            $errorLog['TransectionType'] = 'News';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed to news added!';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to add news';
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

    public function adminnewslist(Request $request){
        // dd("test");
         $adminnewslist = $this->NewsModel->orderBy('id', 'DESC')->get();
         foreach( $adminnewslist as $k => $v ){
            $v['encrypted_id'] = $this->encrypt_decrypt('encrypt', $v['id']);
            //dd($v['encrypted_id']);
            }
            $adminnewslist = $adminnewslist->values()->all();
         //dd($meetinglist);
         return view('backend.news.list')->with(array('adminnewslist' => $adminnewslist));
     }
     public function getadminnewslistedit(Request $request, $id){

        $user_data  = Auth::user();
        $reqSeg = $request->segment('1');
        if (isset($user_data)) {
            $mid = $this->encrypt_decrypt('decrypt', $id);

            $nDetails = $this->NewsModel->where('id', '=', $mid)->first();
            $nDetails['encrypted_id'] = $this->encrypt_decrypt('encrypt', $nDetails['id']);
            $tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
            return view('backend.news.add', ['user_data' => $user_data, 'reqSeg' => $reqSeg,'nDetails' => $nDetails, 'encrypted_id' => $id, 'tags' => $tags]);
        } else {
            return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
        }
    }
    public function postadminnewslistedit(Request $request, $id){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            //dd($request);
            if (isset($user_data)) {
                $mid = $this->encrypt_decrypt('decrypt', $id);
                $getPrevDet = $this->NewsModel->where('id', '=', $mid )->first();
               $rules =
                    array(
                        'name' => 'Required|max:200|regex:/^[a-z\d\-_:.\’,\#"\‘@&\s()]+$/i',
                        'content'=> ['required', 'max:5000', 'regex:/^[a-z\d\-_:.\’,\#"\‘@&\s()]+$/i', new SafeText()],
                        'm_published_date' => 'Required',
                        'tag_id' => 'Required',


                    );
                $messages =
                    [
                        'name.required' => 'Please Enter Name',
                        'name.max' => "Please Enter less than 200 character",
                        'content.required' => 'Please select Date Of Meeting',
                        'content.max' => "Please Enter less than 5000 character",
                        'm_published_date.required' => 'Select Publised Date of meeting',
                        'tag_id.required' => "Please select Tags",
                    ];
                $validator = Validator::make($request->all(), $rules, $messages);
                if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {
                    $name = trim($this->checkInput($request->input('name')));
                    $page_content = trim($this->checkInput($request->input('content')));

                    if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $page_content) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}
                    $page_content = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $page_content);

                    //$n_published_date= $request->input('m_published_date');
                    $news_published_val = $request->input('m_published_date');
                    $news_published_value = date_create($news_published_val);
                    $news_published_date =  date_format($news_published_value, "Y-m-d");
                    $tags = implode(',', $request->input('tag_id'));
                    $updateRec =
                        $this->NewsModel->where('id', '=', $mid)->update([
                            'title'=>$name,
                            'tags' => implode(',',$request->input('tag_id')),
                            'content' => $page_content,
                            'news_published_date'=>$news_published_val,
                            'resource_type' => 'news',
                            'tags' => $tags,
                        ]);
                   // dd($updateRec);
                    $errorLog['eventTime'] = date('Y-m-d H:i:s');
                    $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                    $errorLog['user'] = $user_data->id;
                    $errorLog['userRole'] = mask_email($user_data->email);
                    $errorLog['TransectionType'] = 'News';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'UPDATE_NEWS';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'News Updated successfully';
                    LogService::LogInfo($errorLog);
                    return Redirect::to('admin/news/newslist')->with('success', 'Meeting  has been updated successfully');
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
            $errorLog['TransectionType'] = 'NEWS';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed_Update_News';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Update News';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }
    public function softDeleteNews(Request $request){
		//echo '<pre>'; print_r($request->all()); echo '</pre>';  die;
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');

            if (isset($user_data)) {
				$ev_id = encrypt_decrypt('decrypt', $request->input('id'));
                $soft_delete_meeting = $this->NewsModel::where('id', '=', $ev_id)->update([ 'status' => $request->status]);
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'News';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = ( ( $request->status==1 ) ? 'Publish' : 'UnPublish').'_NEWS';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'News '.( ( $request->status==1 ) ? 'Published' : 'UnPublished').' successfully';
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
            $errorLog['TransectionType'] = 'NEWS';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'failed_'.( ( $request->status==1 ) ? 'Publish' : 'UnPublish').'_News';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to '. ( ( $request->status==1 ) ? 'Publish' : 'UnPublish') .' News';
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
}
