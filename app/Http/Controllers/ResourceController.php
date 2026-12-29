<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use App\Models\ResourceType;
use App\Models\Tag;
use App\Models\User;
use App\Models\Resource;
use App\Models\ResourceAttachment;
use App\Rules\SafeText;
use App\Models\ResourceTypeSubCategory;
use App\Http\Service\LogService;
use App\Services\EditorImageUploadService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Classes\xssClean;
use App\Classes\xssScanner;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Database\QueryException;

class ResourceController extends Controller {
	protected $ResourceTypeModel;
	protected $ResourceTypeSubCategoryModel;
	protected $ResourceModel;
	protected $ResourceAttachmentModel;
	protected $tagModel;
	protected $userModel;
	public $xssClean = null;
	public $xssScanner = null;

	public function __construct(ResourceType $ResourceTypeModel, Resource $ResourceModel, ResourceAttachment $ResourceAttachmentModel, Tag $tagModel, User $userModel, ResourceTypeSubCategory $ResourceTypeSubCategoryModel)
	{
		$this->ResourceTypeModel =  $ResourceTypeModel;
		$this->ResourceModel =  $ResourceModel;
		$this->ResourceAttachmentModel =  $ResourceAttachmentModel;
		$this->ResourceTypeSubCategoryModel =  $ResourceTypeSubCategoryModel;
		$this->tagModel =  $tagModel;
		$this->userModel =  $userModel;
		$this->xssClean = new xssClean;
		$this->xssScanner = new xssScanner;
	}

	public function index(Request $request, $s = false){
		try {
			$filters = [];
			$user_data  = Auth::user();
			$reqSeg = $request->segment('2');
			if (isset($user_data)) {
				$resources = [];
				$totalRecords = '';
				if ($s) {
					$allFilters = base64_decode($s);
					$allFilters = json_decode($allFilters);
					$filters['search_text'] = ((isset($allFilters->search_text) && $allFilters->search_text) ? $allFilters->search_text : '');
				}
				$resources = $this->getResourcesForAD($filters, $reqSeg, $user_data['id'], '');
				return view('backend.resources.index', ['resources'=> $resources, 'totalRecords' => $totalRecords, 'user_data' => $user_data, 'reqSeg' => $reqSeg, 'search_text' => ((isset($filters['search_text'])) ? $filters['search_text'] : '')]);
			} else {
				return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
			}
		} catch (\Throwable $th) {
			Log::error($th);
			return redirect('server-error');
		}
    }

	public function getResourcesForAD($filters=false, $reqSeg, $user_id, $lst_ids){
        $resources =
            $this->ResourceModel
				 ->query()
            	 ->when(isset($filters['search_text']) && $filters['search_text'], function ($query) use ($filters) {
					$query->where(function ($query) use ($filters) {
						$query->where(DB::raw("LOWER(`title`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
						$query->orWhere(DB::raw("LOWER(`description`)"), 'LIKE', '%' . strtolower($filters['search_text']) . '%');
					});
				 })
				 ->when($lst_ids, function ($query) use ($lst_ids) { $query->whereNotIn('id', ( ( $lst_ids ) ? $lst_ids : [] )); })
            	 ->orderBy('id', 'DESC')
            	 ->limit(20)
				 ->get();
        return $resources;
    }

	public function loadMoreData(Request $request){
		$reqSeg = $request->segment('2');
        $lastId = $request->input('lst_ids');
		$user_data  = Auth::user();
        $items = $this->getResourcesForAD([], $reqSeg, $user_data['id'], $lastId);
        $htm = '';
        $n = ( ( count($lastId) ) + 1 );
        foreach ( $items as $i => $j ){
			$resource_id = encrypt_decrypt('encrypt', $j['id']);
			$htm.= '<tr class="dynamically_generated"><td class="py-1">'.$n.'<input type="text" class="ccode_val" value="'.$j['id'].'" />
			</td><td><span class="badge badge-danger tab-badge">'.getCategoryNameByID($j['resource_type_id']).'</span></td>
			<td>'.limit_string($j['title'], '40').'</td><td>'.date('M d, Y', strtotime($j['publication_date'])).'</td><td>';
			if( $j['is_published'] == 1 ){
				$htm.= '<span class="badge badge-success tab-badge">Published</span>';
			} else {
				if ( $j['is_deleted'] == 1 ){
					$htm.= '<span class="badge badge-danger tab-badge">Deleted</span>';
				} else {
					$htm.= '<span class="badge badge-warning tab-badge">Un-Published</span>';
				}
			}
			$htm.= '</td>';
			$htm.= '<td id="actions-div" class="action-btns" id="resource-actions-'.$resource_id.'"><a href="'.url('admin/resources/edit').'/'.$resource_id.'" title="Edit Resource" class="actions list-actions"><i class="fas fa-pencil-alt"></i></a>';
			if ( $j['is_deleted'] == 0 ){
                $htm .= '&nbsp;|&nbsp; <a href="#" data-action="soft-delete" data-id="'.e($resource_id).'" title="Delete Event" class="js-resource-action actions list-actions"><i class="fas fa-trash-alt"></i></a>';
			}
			if( $j['is_published']==0 ){
				$htm .= '&nbsp;|&nbsp; <a href="#" data-action="approve" data-id="'.e($resource_id).'" title="Publish this Event" class="js-resource-action approveEvent"><i class="fas fa-check"></i></a>';
			} else {
				$htm .= '&nbsp;|&nbsp; <a href="#" data-action="unpublish" data-id="'.e($resource_id).'" title="Un-Publish this Event" class="js-resource-action unPublishEvent"><i class="fas fa-times"></i></a>';
			}
			if( $j['is_featured']==0 ){
				$htm .= '&nbsp;|&nbsp; <a href="#" data-action="feature" data-id="'.e($resource_id).'" title="Feature this Resource" class="js-resource-action actions list-actions"><i class="far fa-star"></i></a>';
			} else {
				$htm .= '&nbsp;|&nbsp; <a href="#" data-action="unfeature" data-id="'.e($resource_id).'" title="Un-feature this Resource" class="js-resource-action actions list-actions"><i class="fas fa-star"></i></a>';
			}
			$htm.= '</td></tr>';
            $n++;
        }
        echo $htm; die;
        return $htm;
    }

	public function getTags(Request $request){
		$tags =
			$this->tagModel
				 ->where('is_published', '=', 1)
				 ->orderBy('title', 'ASC')
				 ->get();
		if ( $tags ){
			return response()->json([ 'status' => 200, 'message' => 'Success', 'tags' => $tags ]);
		} else {
			return response()->json([ 'status' => 500, 'message' => 'Failed', 'tags' => '' ]);
		}
	}

	public function getAddResource(){
		$user_data  = Auth::user();
		if (isset($user_data)) {
			$tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
			$resources =
				$this->ResourceTypeModel
					 ->where('is_published', '=', 1)
					 ->orderBy('title', 'ASC')
					 ->get();
			$years = $this->getYearDropdown();
			return view('backend.resources.add-resource')->with(array('tags' => $tags, 'years' => $years, 'resources' => $resources));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function postResource(Request $request){
		//echo '<pre>'; print_r($request->all()); echo '</pre>'; die;
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$rules =
					array(
						'resource_type_id' => 'Required',
						'election_calendar'  => 'required_if:resource_type_id,9',
						'title' => 'Required|max:200|regex:/^[a-z\d\-_:.\’,\#"\‘@&\s()]+$/i',
						'short_description' => 'nullable|regex:/^[a-z\d\-_:.\,\#"\@&\s()]+$/i',

                        'description'=> ['required', 'max:5000', new SafeText()],
						'publication_date' => 'Required',
						'tag_id' => 'Required',
						'url' => ['nullable','regex:/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i'],
						'attachments' => 'max:5',
						'attachments.*' => 'max:200000|mimes:doc,docx,pdf,ppt,pptx',
						'display_image' => 'mimes:jpg,jpeg,png'
					);
				$messages =
					[
						'resource_type_id.required' => "Please select Resource Type",
						'election_calendar.required_if' => "Please select Election calendar Type",
						'title.required' => "Please enter Title",
                        'title.max' => "Please Enter less than 200 character",
						'description.required' => "Please enter Description",
                        'description.max' => "Please Enter less than 5000 character",
						'short_description' => "Invalid format of Short Description",
						'publication_date.required' => "Please select Publication Date",
						'tag_id.required' => "Please select Tags",
						'attachments.mimes' => "Please upload a valid file. Only .doc / .docx / .pdf / .ppt / .pptx format is allowed",
						'attachments.max' => "Please upload a valid file. Max. upto 5 files of upto 20 mb each format: .doc / .docx / .pdf / .ppt / .pptx",
						'display_image.mimes' => "Please upload a valid file. Only .jpg / .jpeg / .png format is allowed"
					];
				$validator = Validator::make($request->all(),$rules,$messages);
				if ($validator->fails()){
					//echo '<pre>'; print_r($validator->errors()); echo '</pre>'; die;
					return Redirect::back()->withErrors($validator->errors())->withInput();
				} else {
					//echo '<pre>'; print_r($request->all()); die;
					$resource_type_id = $request->input('resource_type_id');
					$election_calendar = $request->input('election_calendar');
					$resource_type_sub_cat_id = $request->input('resource_type_sub_cat_id');
					$title = $this->xssClean->clean_input(Check_Input($request->input('title')));
					$description = $request->input('description');
					if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}
					$short_description = $request->input('short_description');
					$author = $this->xssClean->clean_input(Check_Input($request->input('author')));
					$publication_date = $request->input('publication_date');
					$tag_id = implode(',',$request->input('tag_id'));
					$url = $request->input('url');
					$user_id = $user_data['id'];
                    $form_token = $request->input('form_token');
                    $description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);
					$file = $request->file('display_image');
					if($file !=''){
						$file_clnt_nm = time().'_'.$file->getClientOriginalName();
						$destinationPath = 'uploads/resource_attachments/display_images';
						$file->move($destinationPath,$file_clnt_nm);
						$display_image = $file_clnt_nm;
					} else { $display_image = ''; }

					$attachment = $request->file('attachment');
					if( $attachment != '' ){
						$file_clnt_nm = time().'_'.$attachment->getClientOriginalName();
						$destinationPath = 'uploads/resource_attachments';
						$attachment->move($destinationPath,$file_clnt_nm);
						$attachment_upload = $file_clnt_nm;
					} else { $attachment_upload = ''; }

					$publication_date_val = $request->input('publication_date');
					$publication_date_value = date_create($publication_date_val);
					$publication_date =  date_format($publication_date_value, "Y-m-d");
					//
					$createResource = $this->ResourceModel->create([
						'resource_type_id' => $resource_type_id,
						'resource_type_sub_cat_id' => $resource_type_sub_cat_id,
						'election_calendar' => $election_calendar,
						'title' => $title,
						'description' => $description,
						'short_description' => $short_description,
						'author' => $author,
						'publication_date' => $publication_date,
						'tag_id' => $tag_id,
						'display_image' => $display_image,
						'url' => $url,
						'user_id' => $user_id,
                        'form_token' => $form_token,
					]);
					if ( $createResource ){
						$image_arr = array();
						$i = 0;
						$resource_id = $createResource['id'];
						if ( $request->file('attachments') && count($request->file('attachments')) > 0 ){
							foreach ($request->file('attachments') as $file) {
								$image_file = $this->uploadAttachment($_FILES['attachments'], 'attachments', $i);
								$image_result = (array) json_decode($image_file);
								if ( $image_result['status'] == 500 && $image_result['image'] == '' ){
									return Redirect::back()->with('file_malicious_error', $image_result['message'])->withInput();
								}
								$file_size = $this->convertBytes($_FILES['attachments']['size'][$i]);
								if ($image_file) {
									$insert_attachment = $this->ResourceAttachmentModel->create([
										'resource_id' => $resource_id,
										'attachment' => '/uploads/resource_attachments/'.$image_result['image'],
										'file_name' => ( ( $_FILES['attachments']['name'][$i] ) ? $_FILES['attachments']['name'][$i] : '' ),
										'file_size' => ( ( $file_size ) ? $file_size : '' ),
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
                    $errorLog['TransectionType'] = 'RESOURCE';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'ADD_RESOURCE';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Resource Added successfully';
                    LogService::LogInfo($errorLog);
					return Redirect::to('admin/resources/list')->with('success', 'Success! Resource added successfully.');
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
            $errorLog['TransectionType'] = 'RESOURCE';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Added_Resource';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Added Resource';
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

	public function getYearDropdown(){
		$years = [];
		$start_year = ( date('Y') - 60 ); //1970;
		$end_year = ( date('Y') + 2 );
		for($start_year; $start_year < $end_year; $start_year++){
			array_push($years, $start_year);
		}
		return $years;
	}

	public function deleteResourceAttachment(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$res_id = $request->input('id');
                $delete_attachment = $this->ResourceAttachmentModel::where('id', '=', $res_id)->delete();
				$errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'RESOURCE';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'DELETE_RESOURCE';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Resource Deleted successfully';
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
            $errorLog['TransectionType'] = 'RESOURCE';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_delete_Resource';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Deleted Resource';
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
				in_array($file_type, ['application/pdf', 'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.slideshow', 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
			) {
				$sanitize_file_name = filename_sanitizer($file_name);
				$image_file = time().'_'.$sanitize_file_name;
				if (empty($errors) == true) {
					$file_content = file_get_contents($file_tmp);
					$if_valid = $this->xssScanner->ifXssCorrupted($file_content);
					if ( $if_valid == false ){
						move_uploaded_file($file_tmp, "uploads/resource_attachments/". $image_file);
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

	public function getEditResource(Request $request, $id){
		$user_data  = Auth::user();
        $reqSeg = $request->segment('2');
		if (isset($user_data)) {
			$res_id = encrypt_decrypt('decrypt', $id);
			$resourceDetails = $this->ResourceModel->with('resource_attachment')->where('id', '=', $res_id)->first();
			$resources = $this->ResourceTypeModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
			$years = $this->getYearDropdown();
			$tags = $this->tagModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
			return view('backend.resources.add-resource')->with(array('resourceDetails' => $resourceDetails, 'resources' => $resources, 'tags' => $tags, 'years' => $years));
		} else {
			return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
		}
	}

	public function getResourceTypeSubCategories(Request $request){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$r_id = $request->input('r_id');
				$resource_sub_categories = $this->ResourceTypeSubCategoryModel->where('resource_type_id', $r_id)->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
				return response()->json([ 'status' => 200, 'message' => 'Success', 'resource_sub_categories' => $resource_sub_categories]);
			} else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function updateResource(Request $request, $id){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$res_id = encrypt_decrypt('decrypt', $id);
                $getPrevDet = $this->ResourceModel->where('id', '=', $res_id)->first();
				$rules =
					array(
						'resource_type_id' => 'Required',
						'election_calendar'  => 'required_if:resource_type_id,9',

						'title' => 'Required|max:200|regex:/^[a-z\d\-_:.\’,\#"\‘@&\s()]+$/i',
                        'description'=> ['required', 'max:5000', new SafeText()],
						'short_description' => 'nullable|regex:/^[a-z\d\-_:.\’,\#"\‘@&\s()]+$/i',
						'publication_date' => 'Required',
						'tag_id' => 'Required',
						'url' => ['nullable','regex:/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i'],
						'attachments' => 'max:5',
						'attachments.*' => 'max:200000|mimes:doc,docx,pdf,ppt,pptx',
						'display_image' => 'mimes:jpg,jpeg,png'
					);
				$messages =
					[
						'resource_type_id.required' => "Please select Resource Type",
						'election_calendar.required_if' => "Please select Election calendar Type",
						'title.required' => "Please enter Title",
                        'title.max' => "Please Enter less than 200 character",
						'description.required' => "Please enter Description",
                        'description.max' => "Please Enter less than 5000 character",
						'short_description' => "Invalid format of Short Description",
						'publication_date.required' => "Please select Publication Date",
						'tag_id.required' => "Please select Tags",
						'attachments.mimes' => "Please upload a valid file. Only .doc / .docx / .pdf / .ppt / .pptx format is allowed",
						'attachments.max' => "Please upload a valid file. Max. upto 5 files of upto 20 mb each format: .doc / .docx / .pdf / .ppt / .pptx",
						'display_image.mimes' => "Please upload a valid file. Only .jpg / .jpeg / .png format is allowed"
					];
				$validator = Validator::make($request->all(), $rules, $messages);

				if ($validator->fails()) {
                    return Redirect::back()->withErrors($validator->errors())->withInput();
                } else {
					$resource_type_id = $request->input('resource_type_id');
					$election_calendar = $request->input('election_calendar');
					$resource_type_sub_cat_id = $request->input('resource_type_sub_cat_id');
					$title = $this->xssClean->clean_input(Check_Input($request->input('title')));
					$description = $request->input('description');
					if (preg_match_all('#&lt;script[\s\S]*?&gt;[\s\S]*?&lt;\/script&gt;#i', $description) ){
						return Redirect::back()->with('malicious_error', 'Invalid Content in description.')->withInput();
					}

                    $description = str_replace(
                        array('<script>','<scr(script)ipt>','<scr(script)ipt>','<xss>','(alert)','onreadystatechange','iframe'
                        ,'<svg>','embed','meta','string','onload','form','href','onmouseover','onmousemove','marquee onstart','<plaintext\>','</plaintext\>','<svg contentScriptType=text/vbs>','<h1>','</h1>','echo','<FRAMESET>','</FRAMESET>','XSS','xss','xmlns','alert','&', 'select * from', '</script>', 'sleep(', 'delete', 'insert into', ';', '#', '%', '{', '}', '|', '^', '~', '[', ']', '`', '@', '&amp;', '\' OR \'1\'=\'1'), '', $description);

					$short_description = $request->input('short_description');
					$author = $this->xssClean->clean_input(Check_Input($request->input('author')));
					//
					$publication_date_val = $request->input('publication_date');
					$publication_date_value = date_create($publication_date_val);
					$publication_date =  date_format($publication_date_value, "Y-m-d");
					//
					$tag_id = implode(',',$request->input('tag_id'));
					$url = $request->input('url');
					$display_image = $request->file('display_image');
					if ( $request->file('display_image') == '' ){
						$getExistingFile = $this->ResourceModel->where('id', '=', $res_id)->first();
						$display_image = $getExistingFile['display_image'];
					} else {
						$file = $request->file('display_image');
						if($file !=''){
							$file_clnt_nm = time().'_'.$file->getClientOriginalName();
							//Move Uploaded File
							$destinationPath = 'uploads/resource_attachments/display_images';
							$file->move($destinationPath,$file_clnt_nm);
							$display_image = $file_clnt_nm;
						}
					}
					$update_resource =
						$this->ResourceModel->where('id', '=', $res_id)->update([
							'resource_type_id' => $resource_type_id,
							'election_calendar' => $election_calendar,
							'resource_type_sub_cat_id' => $resource_type_sub_cat_id,
							'title' => $title,
							'description' => $description,
							'short_description' => $short_description,
							'author' => $author,
							'publication_date' => $publication_date,
							'tag_id' => $tag_id,
							'display_image' => $display_image,
							'url' => $url
						]);
					if ( $update_resource ){
						$file = $request->file('attachments');
						if ( $request->file('attachments') && count($request->file('attachments')) > 0 ){
							$image_arr = array();
							$i = 0;
							foreach ($request->file('attachments') as $file) {
								$image_file = $this->uploadAttachment($_FILES['attachments'], 'attachments', $i);
                                $data = json_decode($image_file, true);
								$file_size = $this->convertBytes($_FILES['attachments']['size'][$i]);
								if ( $data['message'] == 'Success' && $data['status'] == '200' ){
									$insertPhoto = $this->ResourceAttachmentModel->create([
										'resource_id' => $res_id,
										'attachment' => '/uploads/resource_attachments/'.$data['image'],
										'file_name' => ( ( $_FILES['attachments']['name'][$i] ) ? $_FILES['attachments']['name'][$i] : '' ),
										'file_size' => ( ( $file_size ) ? $file_size : '' ),
									]);
								} else {
                                    $file_path = '';
                                    return Redirect::back()->with('file_malicious_error', $data['message'])->withInput();
                                }
								$i++;
							}
						}
					}
					$errorLog['eventTime'] = date('Y-m-d H:i:s');
                    $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                    $errorLog['user'] = $user_data->id;
                    $errorLog['userRole'] = mask_email($user_data->email);
                    $errorLog['TransectionType'] = 'RESOURCE';
                    $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                    $errorLog['TransectionAction'] = 'UPDATE_RESOURCE';
                    $errorLog['TransectionStatus'] = 'SUCCESS';
                    $errorLog['LogDescription'] = 'Resource Update successfully';
                    LogService::LogInfo($errorLog);
					return Redirect::to('admin/resources/list')->with('success', 'Success! Resource updated successfully.');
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
            $errorLog['TransectionType'] = 'RESOURCE';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_update_Resource';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to update Resource';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function backToUnpublishResource(Request $request) {
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$res_id = encrypt_decrypt('decrypt', $request->input('id'));
                $unPublishEvent = $this->ResourceModel->where('id', '=', $res_id)->update(['is_published' => 0]);
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'RESOURCE';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'Unpublish_RESOURCE';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Resource Unpublish successfully';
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
            $errorLog['TransectionType'] = 'RESOURCE';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Unpublish_Resource';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Unpublish Resource';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

	public function approveResource(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$res_id = encrypt_decrypt('decrypt', $request->input('id'));
                $approveEvent = $this->ResourceModel->where('id', '=', $res_id)->update(['is_published' => 1, 'is_deleted' => 0]);
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'RESOURCE';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'Approve_RESOURCE';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Resource Approved successfully';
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
            $errorLog['TransectionType'] = 'RESOURCE';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Approved_Resource';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Approved Resource';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

	public function featureResource(Request $request){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$res_id = encrypt_decrypt('decrypt', $request->input('id'));
				$this->ResourceModel->where('id', '=', $res_id)->update(['is_featured' => 1]);
                //
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'RESOURCE';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'FEATURED_RESOURCE';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Resource marked as featured successfully';
                LogService::LogInfo($errorLog);
                //
				return response()->json([ 'status' => 200, 'message' => 'Success', ]);
			} else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'RESOURCE';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'FEATURED_RESOURCE';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to mark Resource as Featured';
            LogService::LogInfo($errorLog);
            //
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function unFeatureResource(Request $request){
		try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$res_id = encrypt_decrypt('decrypt', $request->input('id'));
				$this->ResourceModel->where('id', '=', $res_id)->update(['is_featured' => 0]);
                //
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'RESOURCE';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'UNFEATURED_RESOURCE';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Resource marked as un-featured successfully';
                LogService::LogInfo($errorLog);
                //
				return response()->json([ 'status' => 200, 'message' => 'Success', ]);
			} else {
                return Redirect::to('login')->with('notLoggedInError', 'Error: Please login to access the dashboard.');
            }
        } catch (\Throwable $th) {
            $errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = $user_data->id;
            $errorLog['userRole'] = mask_email($user_data->email);
            $errorLog['TransectionType'] = 'RESOURCE';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'UNFEATURED_RESOURCE';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to mark Resource as Un-Featured';
            LogService::LogInfo($errorLog);
            //
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function softDeleteResource(Request $request){
        try {
            $user_data  = Auth::user();
            $reqSeg = $request->segment('1');
            if (isset($user_data)) {
				$res_id = encrypt_decrypt('decrypt', $request->input('id'));
                $soft_delete_event = $this->ResourceModel::where('id', '=', $res_id)->update([ 'is_deleted' => 1, 'is_published' => 0 ]);
                $errorLog['eventTime'] = date('Y-m-d H:i:s');
                $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $errorLog['user'] = $user_data->id;
                $errorLog['userRole'] = mask_email($user_data->email);
                $errorLog['TransectionType'] = 'RESOURCE';
                $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $errorLog['TransectionAction'] = 'DELETE_RESOURCE';
                $errorLog['TransectionStatus'] = 'SUCCESS';
                $errorLog['LogDescription'] = 'Resource Deleted successfully';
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
            $errorLog['TransectionType'] = 'RESOURCE';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Failed_Delete_Resource';
            $errorLog['TransectionStatus'] = 'FAILURE';
            $errorLog['LogDescription'] = 'Failed to Delete Resource';
            LogService::LogInfo($errorLog);
            Log::error($th);
            return redirect('server-error');
        }
    }

}
