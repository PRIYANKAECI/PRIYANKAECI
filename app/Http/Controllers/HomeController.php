<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;
use App\Models\Event;
use App\Models\Meeting;
use App\Models\News;
use App\Models\Resource;
use App\Models\ResourceType;
use App\Models\ResourceAttachment;
use App\Models\ResourcePreviewThumb;
use App\Models\ResourceTypeSubCategory;
use App\Models\CommonSliderImage;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;
use App\Models\GalleryAttachment;
use App\Http\Service\LogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected $CommonSliderImageModel;
    protected $tagModel;
	protected $ResourceTypeModel;
	protected $ResourceTypeSubCategoryModel;
	protected $resourceModel;
	protected $ResourceAttachmentModel;
	protected $ResourcePreviewThumbModel;
    protected $eventModel;
	protected $newsModel;
	protected $meetingModel;
	protected $galleryModel;
	protected $galleryAttachmentModel;

    public function __construct(CommonSliderImage $CommonSliderImageModel, Tag $tagModel, Meeting $meetingModel, ResourceType $ResourceTypeModel, Resource $resourceModel, ResourceAttachment $ResourceAttachmentModel, ResourcePreviewThumb $ResourcePreviewThumbModel, Event $eventModel, Gallery $galleryModel, GalleryAttachment $galleryAttachmentModel, News $newsModel, ResourceTypeSubCategory $ResourceTypeSubCategoryModel)
    {
        //$this->middleware('auth');
        $this->CommonSliderImageModel =  $CommonSliderImageModel;
        $this->tagModel =  $tagModel;
        $this->eventModel =  $eventModel;
		$this->meetingModel = $meetingModel;
		$this->galleryModel =  $galleryModel;
		$this->ResourceTypeModel =  $ResourceTypeModel;
		$this->resourceModel =  $resourceModel;
		$this->ResourceAttachmentModel =  $ResourceAttachmentModel;
		$this->ResourcePreviewThumbModel =  $ResourcePreviewThumbModel;
		$this->ResourceTypeSubCategoryModel =  $ResourceTypeSubCategoryModel;
		$this->newsModel =  $newsModel;
		$this->galleryAttachmentModel =  $galleryAttachmentModel;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index(Request $request){
        $sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$galleryImages = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('updated_at', 'DESC')->first();
		$featuredPublications = $this->resourceModel->with('resource_attachment')->where('resource_type_id', 2)->where('is_featured', 1)->limit(6)->get();
		$featuredArticles = $this->resourceModel->with('resource_attachment')->where('resource_type_id', 1)->where('is_featured', 1)->limit(6)->get();
		$lattestimg = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('id', 'DESC')->limit(3)->get();
		return view('frontend.home')->with(array('lattestimg' =>$lattestimg,'sliderImages' => $sliderImages, 'galleryImages' => $galleryImages, 'publications' => $featuredPublications, 'articles' => $featuredArticles));
	}

	public function about(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$lattestimg = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('id', 'DESC')->limit(3)->get();
		return view('frontend.about.about')->with(array('sliderImages' => $sliderImages,'lattestimg' =>$lattestimg));
	}

	public function areaOfResearch(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$lattestimg = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('id', 'DESC')->limit(3)->get();
		return view('frontend.areas-of-research')->with(array('sliderImages' => $sliderImages,'lattestimg' =>$lattestimg));
	}

	public function teamAWeb(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$lattestimg = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('id', 'DESC')->limit(3)->get();
		return view('frontend.about.team-a-web')->with(array('sliderImages' => $sliderImages,'lattestimg' =>$lattestimg));
	}

	public function indiaAWeb(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$galleryImages = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('updated_at', 'DESC')->first();
		$lattestimg = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('id', 'DESC')->limit(3)->get();
		return view('frontend.about.india-a-web')->with(array('sliderImages' => $sliderImages, 'galleryImages' => $galleryImages,'lattestimg' =>$lattestimg));
	}

	public function aWebOrganisation(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$galleryImages = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('updated_at', 'DESC')->first();
		$lattestimg = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('id', 'DESC')->limit(3)->get();
		return view('frontend.about.a-web-organisation')->with(array('sliderImages' => $sliderImages, 'galleryImages' => $galleryImages,'lattestimg' =>$lattestimg));
	}

	public function history(){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$galleryImages = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('updated_at', 'DESC')->first();
		$lattestimg = $this->galleryModel->with('gallery_attachment')->where('status', 1)->orderBy('id', 'DESC')->limit(3)->get();
		return view('frontend.about.history')->with(array('sliderImages' => $sliderImages, 'galleryImages' => $galleryImages,'lattestimg' =>$lattestimg));
	}

	public function getDashboard(Request $request){
		$resources = $this->resourceModel->query()->where('is_published', 1)->count();
		$events = $this->eventModel->query()->where('is_published', 1)->count();
		$galleries = $this->galleryModel->query()->where('status', 1)->count();
		$news = $this->newsModel->query()->where('status', 1)->count();
		$tags = $this->tagModel->query()->where('is_published', 1)->count();
        return view('dashboard')->with(array('resources' => $resources, 'events' => $events, 'galleries' => $galleries, 'news' => $news, 'tags' => $tags));
    }

    public function contact(){
        $sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		return view('frontend.contact')->with(array('sliderImages' => $sliderImages));
	}

	public function getDownloadsPage(Request $request){
		$sliderImages = $this->CommonSliderImageModel->where('is_published', '=', 1)->orderBy('date', 'DESC')->get();
		$featuredResources = $this->resourceModel->with('resource_attachment')->where('is_featured', 1)->get();
		$newResources = $this->resourceModel->with('resource_attachment')->whereIn('resource_type_id', ['2','3','4','5','6','7'])->orderBy('updated_at', 'DESC')->limit(15)->get();
		$mostDownloadedResources = $this->resourceModel->with('resource_attachment')->orderBy('no_of_downloads', 'DESC')->limit(15)->get();
		foreach( $featuredResources as $k => $v ){
			$tag_names = [];
			if ( $v['tag_id'] ){
				$tags = explode(',', $v['tag_id']);
				foreach( $tags as $i => $j ){
					array_push($tag_names, getTagNameByID($j));
				}
			}
			$v['tag_names'] = ( ( $tag_names && count($tag_names) > 0 ) ? implode(', ', $tag_names) : [] );
		}
		$resource_types = $this->ResourceTypeModel->with('resource_type_sub_categories')->whereNotIn('id', ['4','9'])->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
		$resource_types = $this->moveValueToLast($resource_types, 'Miscellaneous');
		foreach( $resource_types as $i => $j ){
			$getCount = $this->resourceModel->where('resource_type_id', $j['id'])->count();
			$resource_types[$i]['resources_count'] = $getCount;
			if ( isset($j['resource_type_sub_categories']) && !empty($j['resource_type_sub_categories']) ){
				foreach( $j['resource_type_sub_categories'] as $m => $n ){
					$getSubCount = $this->resourceModel->where('resource_type_id', $n['resource_type_id'])->where('resource_type_sub_cat_id', $n['id'])->count();
					$resource_types[$i]['resource_type_sub_categories'][$m]['resources_sub_count'] = $getSubCount;
				}
			}
		}
		return view('frontend.files')->with(array('sliderImages' => $sliderImages, 'featured_resources' => $featuredResources, 'new_resources' => $newResources, 'resource_types' => $resource_types, 'most_downloaded' => $mostDownloadedResources));
	}

	public function moveValueToLast($resource_types, $var){
		$resources = $resource_types->toArray();
		foreach ( $resources as $k => $v ) { if ( $v["title"] == $var) { $item = $resources[$k]; unset($resources[$k]); array_push($resources, $item); break; } }
		return $resources;
	}

	public function increaseDownloadsCount(Request $request){
		try {
            $reqSeg = $request->segment('1');
			$rs_id = encrypt_decrypt('decrypt', $request->input('rs_id'));
			$rt_id = encrypt_decrypt('decrypt', $request->input('rt_id'));
			$ra_id = ( ( $request->input('ra_id') && $request->input('ra_id')!='' ) ? encrypt_decrypt('decrypt', $request->input('ra_id')) : '' );
			if ( isset( $resourceDetail['resource_attachment'] ) && count($resourceDetail['resource_attachment']) == 1 ){
				$resourceDetail =
					$this->resourceModel
						 ->select('id', 'no_of_downloads', 'no_of_views')
						 ->with('resource_attachment')
						 ->where('id', '=', $rs_id)
						 ->where('resource_type_id', '=', $rt_id)
						 ->first();
				$no_of_download = ( ( $resourceDetail && isset($resourceDetail['no_of_downloads']) ) ? $resourceDetail['no_of_downloads'] : 0 );
				$no_of_view = ( ( $resourceDetail && isset($resourceDetail['no_of_views']) ) ? $resourceDetail['no_of_views'] : 0 );
				$update_downloads_count =
					$this->resourceModel
					 	 ->where('id', '=', $rs_id)
						 ->where('resource_type_id', '=', $rt_id)
						 ->update(['no_of_downloads' => ( $no_of_download + 1 ), 'no_of_views' => ( $no_of_view + 1 ) ]);
				//
				$file_path = url('/').$resourceDetail['resource_attachment'][0]['attachment'];
				$is_single_file = 1;
			} else {
				$resourceDetail =
					$this->resourceModel
						 ->select('id', 'no_of_downloads', 'no_of_views')
						 ->with('resource_attachment')
						 ->where('id', '=', $rs_id)
						 ->where('resource_type_id', '=', $rt_id)
						 ->first();
				$no_of_download = ( ( $resourceDetail && isset($resourceDetail['no_of_downloads']) ) ? $resourceDetail['no_of_downloads'] : 0 );
				$no_of_view = ( ( $resourceDetail && isset($resourceDetail['no_of_views']) ) ? $resourceDetail['no_of_views'] : 0 );
				$update_downloads_count =
					$this->resourceModel
						 ->where('id', '=', $rs_id)
						 ->where('resource_type_id', '=', $rt_id)
						 ->update(['no_of_downloads' => ( $no_of_download + 1 ), 'no_of_views' => ( $no_of_view + 1 ) ]);
				$r_path = $this->ResourceAttachmentModel->where('id', '=', $ra_id)->first();
				//
				$file_path = url('/').$r_path['attachment'];
				$is_single_file = 0;
			}
            return response()->json([ 'status' => 200, 'message' => 'Success', 'file_path' => $file_path, 'is_single_file' => $is_single_file]);
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function getDetailPageFiles(Request $request){
		try {
            $reqSeg = $request->segment('1');
			$r_id = encrypt_decrypt('decrypt', $request->input('r_id'));
            $resource_attachments = $this->ResourceAttachmentModel->where('resource_id', '=', $r_id)->get();
			foreach( $resource_attachments as $k => $v ){
				$rt_id = $this->getResourceTypeByResourceId($v['resource_id']);
				$v['en_rs_id'] = encrypt_decrypt('encrypt', $v['resource_id']);
				$v['en_rt_id'] = encrypt_decrypt('encrypt', $rt_id);
				$v['en_ra_id'] = encrypt_decrypt('encrypt', $v['id']);
			}
            return response()->json([ 'status' => 200, 'message' => 'Success', 'resource_attachments' => $resource_attachments]);
        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
	}

	public function resources(Request $request, $r_t_id=false, $s_t_id=false, $e_t_id=false){
		$filters = [];
		if ( $request->s ){
			$allFilters = base64_decode($request->s);
			$allFilters = json_decode($allFilters);
			$filters['s_t'] = ( ( $allFilters && isset($allFilters->s_t) ) ? $allFilters->s_t : '' );
			$filters['t_d'] = ( ( $allFilters && isset($allFilters->t_d) ) ? $allFilters->t_d : '' );
		}
		if ( $r_t_id ){ $resource_type_id = encrypt_decrypt('decrypt', $r_t_id); } else { $resource_type_id = ''; }
		if ( $s_t_id ){ $resource_type_sub_id = encrypt_decrypt('decrypt', $s_t_id); } else { $resource_type_sub_id = ''; }
		if ( $e_t_id ){ $election_calendar_id = encrypt_decrypt('decrypt', $e_t_id); } else { $election_calendar_id = ''; }
		$resources = $this->getResourcesPage($filters, $resource_type_id, $resource_type_sub_id, $election_calendar_id, '');
		foreach( $resources as $k => $v ){
			$tag_names = [];
			if ( $v['tag_id'] ){
				$tags = explode(',', $v['tag_id']);
				foreach( $tags as $i => $j ){
					array_push($tag_names, getTagNameByID($j));
				}
			}
			$v['tag_names'] = ( ( $tag_names && count($tag_names) > 0 ) ? implode(', ', $tag_names) : [] );
		}
		$getResourceTypes = $this->ResourceTypeModel->where('is_published', '=', 1)->orderBy('title', 'ASC')->get();
		return view('frontend.resources')->with(array('resources' => $resources, 'resource_types' => $getResourceTypes, 'filters' => $filters, 'resource_type_id' => $resource_type_id, 'resource_type_sub_id' => $resource_type_sub_id, 'election_calendar_id' => $election_calendar_id));
	}

	public function loadMoreResources(Request $request){
		$reqSeg = $request->segment('2');
        $lastId = $request->input('lst_ids');
		$rti = ( ($request->input('rti')!='') ? encrypt_decrypt('decrypt', $request->input('rti')) : '' );
		$sci = ( ($request->input('sci')!='') ? encrypt_decrypt('decrypt', $request->input('sci')) : '' );
		$ecl = ( ($request->input('ecl')!='') ? encrypt_decrypt('decrypt', $request->input('ecl')) : '' );
        $items = $this->getResourcesPage([], $rti, $sci, $ecl, $lastId);
        $htm = '';
        $n = ( ( count($lastId) ) + 1 );
		foreach ( $items as $i => $j ){
			$ur = url('/')."/detail/".encrypt_decrypt('encrypt', $j['id']);
			$htm.= '<div class="row bottom_line"><div class="col-12 col-sm-12 col-md-2 text-left article_image"><input class="ccodef_val" value="'.$j['id'].'" style="display:none !important;" />';
			if ( isset($j) && $j['display_image'] ){
				$htm.= '<img class="img1" src="'.url('/').'/uploads/resource_attachments/display_images/'.$j['display_image'].'" alt="Thumbnail" />';
			} else {
				$htm.= '<img class="img-responsive img2" src="'.URL::asset('assets/images/about/history-logo.jpg').'" alt="prewiew">';
			}
			$htm.=' <span class="article type badge badge-info">'.getCategoryNameByID($j['resource_type_id']).'</span></div><div class="col-12 col-sm-12 text-md-left col-md-10 left-border"><h5 class="product-name mt-1"><a href="'.$ur.'" title="'.$j['title'].'" class="headng">'.$j['title'].'</a></h5><span class="event-icon"><p class="txt mt-1 mb-0">';
			if ( $j['no_of_downloads'] ){
                $htm.= '<span class="resource-meta-item"><i class="fa fa-arrow-circle-down" aria-hidden="true"></i> <span class="txt">'.$j['no_of_downloads'].' downloads</span></span>';
			}
			if ( $j['publication_date'] ){
                $htm.= '<span class="resource-meta-item"><i class="fa fa-calendar" aria-hidden="true"></i> <span class="txt">'.date('M j, Y', strtotime($j['publication_date'])).'</span></span>';
			}
			if ( $j['author'] ){
				$htm.= '<span class="resource-meta-item"><i class="fa fa-user-o" aria-hidden="true"></i><span class="txt">'.$j['author'].'</span></span>';
			}
			if ( $j['tag_names'] ){
				$htm.= '<span class="resource-meta-item"><i class="fa fa-tags" aria-hidden="true"></i><span class="txt">'.$j['tag_names'].'</span>';
			}
			$htm.= '</p></span>';
			$htm.= '<div class="des" style="font-size:13px;">'.limit_string(strip_tags($j['description']), '500').'</div><a href="'.$ur.'" title="Read More" class="btn-cus">Read More  <i class="fa fa-angle-right" aria-hidden="true"></i></a></div></div>';
			$n++;
		}
		//return $htm;
        return response($htm, 200)->header('Content-Type', 'text/html; charset=UTF-8');
	}

	public function getResourcesPage($filters, $resource_type_id, $resource_type_sub_id, $election_calendar_id, $lst_ids){
		$getResources =
			$this->resourceModel::query()
				 ->where('is_published', '=', 1)
				 ->when($lst_ids, function ($query) use ($lst_ids) { $query->whereNotIn('id', ( ( $lst_ids ) ? $lst_ids : [] )); })
				 ->when(isset($filters['s_t']) && $filters['s_t'], function ($query) use ($filters) {
						$query->where(function($query) use ($filters){
							$query->where(DB::raw("LOWER(`name`)"), 'LIKE', '%'.strtolower($filters['s_t']).'%');
							$query->orWhere(DB::raw("LOWER(`description`)"), 'LIKE', '%'.strtolower($filters['s_t']).'%');
						});
				 })
				 ->when($resource_type_id && $resource_type_id=='7' && $resource_type_sub_id=='', function ($query) use ($resource_type_id) {
					$query->where('resource_type_id', '=', $resource_type_id);
					$query->whereNull('resource_type_sub_cat_id');
				 })
				 ->when($resource_type_id && $resource_type_id!='', function ($query) use ($resource_type_id) {
					$query->where('resource_type_id', '=', $resource_type_id);
				 })
				 ->when($resource_type_sub_id && $resource_type_sub_id!='', function ($query) use ($resource_type_sub_id) {
					$query->where('resource_type_sub_cat_id', '=', $resource_type_sub_id);
				 })
				 ->when($election_calendar_id && $election_calendar_id!='', function ($query) use ($election_calendar_id) {
					$query->where('election_calendar', '=', $election_calendar_id);
				 })
				 ->orderBy('title', 'ASC')
				 ->limit(10)
				 ->get();
			$errorLog['eventTime'] = date('Y-m-d H:i:s');
            $errorLog['serverAdd'] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
            $errorLog['user'] = "END_USER";
            $errorLog['userRole'] = "END_USER";
            $errorLog['TransectionType'] = 'Resources';
            $errorLog['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
            $errorLog['TransectionAction'] = 'Resources_page';
            $errorLog['TransectionStatus'] = 'SUCCESS';
            $errorLog['LogDescription'] = 'Visit Resources page';
            LogService::LogInfo($errorLog);
		return $getResources;
	}

	function convertToBytes(string $from): ?int {
		$units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
		$number = substr($from, 0, -2);
		$suffix = strtoupper(substr($from,-2));
		if(is_numeric(substr($suffix, 0, 1))) { return preg_replace('/[^\d]/', '', $from); }
		$exponent = array_flip($units)[$suffix] ?? null;
		if($exponent === null) { return null; }
		return $number * (1024 ** $exponent);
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

	public function getResourceDetailPage(Request $request, $id){
		try {
			$reqSeg = $request->segment('1');
			if ( $id ){
				$url = $request->fullUrl();
				if ( pathinfo($url, PATHINFO_EXTENSION) ){ return redirect('server-error'); }
				$res_id = encrypt_decrypt('decrypt', $id);
				$getResourceDetail = $this->resourceModel->with('resource_attachment', 'resource_preview_thumb')->where('id', $res_id)->first();
				if ( $getResourceDetail ){
					if ( isset( $getResourceDetail['resource_attachment'] ) && count( $getResourceDetail['resource_attachment'] ) > 0 ){
						$size = 0; $sum_size = [];
						foreach( $getResourceDetail['resource_attachment'] as $i => $j ){
							$sizes = $this->convertToBytes($j['file_size']);
							$size = ( $size ) + ( $sizes );
						}
						$getResourceDetail['file_sizes'] = $this->convertBytes($size);
					}
					if ( $getResourceDetail['tag_id'] ){
						$tag_names = [];
						$tags = explode(',', $getResourceDetail['tag_id']);
						foreach( $tags as $i => $j ){
							array_push($tag_names, getTagNameByID($j));
						}
					}
					$getResourceDetail['tag_names'] = ( ( $tag_names && count($tag_names) > 0 ) ? implode(', ', $tag_names) : [] );
				}
			}
			return view('frontend._detail')->with(array('resourceDetail' => $getResourceDetail));
		} catch (\Throwable $th) {
            Log::error($th);
            return redirect('server-error');
        }
	}

	function create_preview ( $file ) {
		$imagick = new \Imagick();
		$file = new File;
		$imgPath = Storage::path($file->file_path);
		$imgSavePath = Storage::path('uploads/previews/'.Str::beforeLast($file->name, '.').'.png');
		$imagick->readImage($imgPath.'[0-4]'); // read only the first 5 pages
		$imagick->resetIterator();
		$imagick = $imagick->appendImages(true);
		$imagick->writeImages($imgSavePath, true);

		////////////////////////////////////////////////////////////////////////////////
		// $output_format = "jpeg";
		// $preview_page = "1";
		// $resolution = "300";
		// $output_file = "/uploads/resource_attachments/imagick_preview.jpg";

		// echo "Fetching preview...\n";
		// $img_data = new \Imagick();
		// $img_data->setResolution( $resolution, $resolution );
		// $img_data->readImage( $file . "[" . ($preview_page - 1) . "]" );
		// $img_data->setImageFormat( $output_format );

		// file_put_contents( $output_file, $img_data, FILE_USE_INCLUDE_PATH );
	}

	public function paginate($items,$perPage){
		$pageStart = Request::get('page', 1);
		// Start displaying items from this number;
		$offSet = ($pageStart * $perPage) - $perPage;
		// Get only the items you need using array_slice
		$itemsForCurrentPage = array_slice($items, $offSet, $perPage, true);
		return new LengthAwarePaginator($itemsForCurrentPage, count($items), $perPage,Paginator::resolveCurrentPage(), array('path' => Paginator::resolveCurrentPath()));
	}

	public function getResourceTypeByResourceId($resource_id){
		$r_t = $this->resourceModel->query()->select('resource_type_id')->where('id', $resource_id)->first();
		$rt_id = ( ( $r_t && isset($r_t['resource_type_id']) ) ? $r_t['resource_type_id'] : '');
		return $rt_id;
	}


}
