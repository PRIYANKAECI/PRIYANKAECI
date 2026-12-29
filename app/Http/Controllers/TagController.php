<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Models\Tag;
use App\Http\Service\LogService;
use App\Rules\SafeText;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Classes\xssClean;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Database\QueryException;

class TagController extends Controller
{
	protected $tagModel;
	public $xssClean = null;

	public function __construct(Tag $tagModel)
	{
		$this->tagModel =  $tagModel;
		$this->xssClean = new xssClean;
	}

	public function index(Request $request, $s = false){
        $filters = [];
        $user_data  = Auth::user();
        $reqSeg = $request->segment('2');
        if ( isset($user_data) ) {
            $tags = [];
            $totalRecords = '';
            if ($s) {
                $allFilters = base64_decode($s);
                $allFilters = json_decode($allFilters);
                $filters['search_text'] = ((isset($allFilters->search_text) && $allFilters->search_text) ? $allFilters->search_text : '');
            }
            $tags = $this->getTagsForAD($filters, $reqSeg, $user_data['id']);
            return view('backend.tags.index', ['tags'=> $tags, 'totalRecords' => $totalRecords, 'user_data' => $user_data, 'reqSeg' => $reqSeg, 'search_text' => ((isset($filters['search_text'])) ? $filters['search_text'] : '')]);
        } else {
            return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
        }
    }

	public function getTagsForAD($filters, $reqSeg, $user_id){
        $getData =
            $this->tagModel
				 ->query()
            	 ->when(isset($filters['search_text']) && $filters['search_text'], function ($query) use ($filters) {
					$query->where(function ($query) use ($filters) {
						$query->where(DB::raw("LOWER(`title`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
						$query->orWhere(DB::raw("LOWER(`description`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
					});
				 })
            	 ->orderBy('id', 'DESC')
            	 ->paginate(20);
        return $getData;
    }

	public function getAddTag(){
		$user_data  = Auth::user();
		if (isset($user_data)) {
			return view('backend.tags.add-tag');
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function postTag(Request $request){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$rules = array( 'title' => 'Required|max:200|regex:/^[a-z\d\-_:.\’,\#"\‘@&\s]+$/i', 'description'=> ['max:5000', new SafeText()], );
				$messages = [ 'title.required' => "Please enter Title", 'title.max' => "Please Enter less than 200 character", 'description.max' => "Please Enter less than 5000 character", ];
				$validator = Validator::make($request->all(),$rules,$messages);
				if ($validator->fails()){
					return Redirect::back()->withErrors($validator->errors())->withInput();
				} else {
					$title = $this->xssClean->clean_input(Check_Input($request->input('title')));
					$description = $this->xssClean->clean_input(Check_Input($request->input('description')));

                    if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}

                    $form_token = $request->input('form_token');
                    $description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);

					$create_tag = $this->tagModel->create([ 'title' => $title, 'description' => $description, 'form_token' => $form_token, ]);
					//error log code
				    $errorLog['eventTime'] = date('Y-m-d H:i:s');
                    $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                    $errorLog['user'] = $user_data->id;
                    $errorLog['userRole'] = mask_email($user_data->email);
                    $errorLog['TransectionType'] = 'TAG';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'ADD_TAG';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Tag Added successfully';
                    LogService::LogInfo($errorLog);
					return Redirect::to('admin/tags/list')->with('success', 'Tag added successfully');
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
            $errorLog['TransectionType'] = 'TAG';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Add_TAG';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Added Tag';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function getEditTag(Request $request, $id){
		$user_data  = Auth::user();
        $reqSeg = $request->segment('2');
		if ( isset( $user_data ) ) {
			$tag_id = encrypt_decrypt('decrypt', $id);
			$tagDetails = $this->tagModel->where('id', '=', $tag_id)->first();
			return view('backend.tags.add-tag')->with(array('tagDetails' => $tagDetails));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function updateTag(Request $request, $id){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if ( isset( $user_data ) ) {
				$tag_id = encrypt_decrypt('decrypt', $id);
                $getPrevDet = $this->tagModel->where('id', '=', $tag_id)->first();
				$rules = array( 'title' => 'Required|max:200|regex:/^[a-z\d\-_:.\’,\#"\‘@&\s]+$/i', 'description'=> ['max:5000', new SafeText()], );
				$messages = [ 'title.required' => "Please enter Title", 'title.max' => "Please Enter less than 200 character",                        'description.max' => "Please Enter less than 5000 character", ];
				$validator = Validator::make($request->all(), $rules, $messages);
				if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {
                    $description = $request->input('description');
					if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}
                    $description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);
					//

					$update_tag = $this->tagModel->where('id', '=', $tag_id)->update([ 'title' => $this->xssClean->clean_input(Check_Input($request->input('title'))), 'description' => $description ]);

					$errorLog['eventTime'] = date('Y-m-d H:i:s');
                    $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                    $errorLog['user'] = $user_data->id;
                    $errorLog['userRole'] = mask_email($user_data->email);
                    $errorLog['TransectionType'] = 'TAG';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'UPDATE_TAG';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Tag Updated successfully';
                    LogService::LogInfo($errorLog);
					return Redirect::to('admin/tags/list')->with('success', 'Success! Tag updated successfully.');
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
            $errorLog['TransectionType'] = 'TAG';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Update_TAG';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Update Tag';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function softDeleteTag(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if ( isset( $user_data ) ) {
				$tag_id = encrypt_decrypt('decrypt', $request->input('id'));
                $soft_delete_tag = $this->tagModel::where('id', '=', $tag_id)->update([ 'is_deleted' => 1, 'is_published' => 0 ]);
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'TAG';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'DELETE_TAG';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Tag Deleted successfully';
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
            $errorLog['TransectionType'] = 'TAG';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_DELETE_TAG';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Delete Tag';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

	public function approveTag(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if ( isset( $user_data ) ) {
				$tag_id = encrypt_decrypt('decrypt', $request->input('id'));
                $approveTag = $this->tagModel->where('id', '=', $tag_id)->update(['is_published' => 1, 'is_deleted' => 0]);
				$errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'TAG';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'PUBLISH_TAG';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Tag Published successfully';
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
            $errorLog['TransectionType'] = 'TAG';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_PUBLISH_TAG';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Publish Tag';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

    public function backToUnpublishTag(Request $request) {
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$tag_id = encrypt_decrypt('decrypt', $request->input('id'));
                $unPublishTag = $this->tagModel->where('id', '=', $tag_id)->update(['is_published' => 0]);
				$errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'TAG';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'Unpublish_TAG';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Tag Unpublished successfully';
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
            $errorLog['TransectionType'] = 'TAG';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Unpublish_TAG';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Unpublish Tag';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

	public function exportTagsList(Request $request){
		$s_u = Session::get('user_id');
		if( $s_u && $s_u!='' ){
			if( currentUser() && currentUser()['role'][0] && ( currentUser()['role'][0]->slug=='admin' || currentUser()['role'][0]->slug=='editor' || currentUser()['role'][0]->slug=='reviewer' ) ){
				$file = 'dlgm_tags';
				$filename = $file."_".date("Y-m-d_H-i",time());
				$csv_output = "sep= |";
				$csv_output .= "\n";
				$csv_output .= 'Tag Name | Subtheme Name | Tag Status';
				$csv_output .= "\n";
				$tags =
					$this->tagModel
						 ->orderBy('id', 'DESC')
						 ->get();
				foreach ( $tags as $k => $v ){
					if ( $v['title'] ){
						$title = $v['title'];
						$subtheme = getSubThemeNameByID($v['sub_theme_id']);
						$status = ( ( $v['is_published'] == 1 ) ? 'Published' : 'Un-Published' );

						$csv_output .= $title.'| '.$subtheme.'| '.$status;
						$csv_output .= "\n";
					}
				}
				header("Pragma: public");
				header("Expires: 0");
				header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
				header("Cache-Control: private", false);
				header("Content-type: application/octet-stream");
				header("Content-Disposition: attachment; filename=".$filename.".csv");
				header("Content-Transfer-Encoding: binary");
				$data = stripcslashes($csv_output);
				echo $data;
				die;
				//echo '<pre>'; print_r($csv_output); echo '</pre>'; die;
			} else {
				return Redirect::to('dashboard')->with('notAuthenticated', 'Error: You are not authenticated to view this page.');
			}
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

}
