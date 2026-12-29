<?php
	use Carbon\Carbon;
	use Illuminate\Support\Facades\Auth;
	use Illuminate\Support\Facades\Crypt;
	use Illuminate\Support\Facades\DB;
	use Illuminate\Support\Facades\Session;
	use Illuminate\Support\Facades\Config;

	function filename_sanitizer($unsafeFilename){
		$arr = ['?','[',']','/','\\','=','<','>',':',';',',', "'",'"','&','$','#','*','(',')','|','~','`','!','{','}','%','+','’','«','»','”','“','xss', 'inject', 'script', 'select', 'alert', 'js'];
		$safe_filename = str_replace($arr, '_', $unsafeFilename);
		return $safe_filename;
	}

	function encrypt_decrypt($action, $string)
	{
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

	if (!function_exists('newsticker')) {
        function newsticker()
        {
			$nticker = DB::table('news')->select('id','content')->where('status', '=', 1)->latest('id')->first();
           // echo "<pre>"; print_r($nticker); die;
            return $nticker;
        }
    }
	function getGallerylattestimage(){


			 $l_id = DB::table('galleries')->latest('id')->where('status','1')->first();
			 //$lattestimages = DB::table('gallery_attachments')->where('gallery_id',$l_id->id)->get();
			 $lattestimages =DB::table('galleries')
                ->join('gallery_attachments', 'galleries.id', '=', 'gallery_attachments.gallery_id')
                ->select('galleries.id','galleries.title','galleries.description','galleries.category','gallery_attachments.gallery_id','gallery_attachments.attachment')
                ->where('gallery_id',$l_id->id)->get();
			 //dd($allimages);

		return $lattestimages;
    }
	function getTagNameByID($id){
		$getTagName =  App::make('App\Models\Tag');
        $tagDetail = $getTagName->where('id', '=', $id)->first();
		if ( isset($tagDetail) ){
			return $tagDetail['title'];
		} else {
			return '';
		}
	}

	function getCategoryNameByID($id){
		$getResourceTyp =  App::make('App\Models\ResourceType');
        $singleDetail = $getResourceTyp->where('id', '=', $id)->first();
		if ( isset($singleDetail) ){
			return $singleDetail['title'];
		} else {
			return '';
		}
	}

	function getSubCategoryNameByID($res_id, $id){
		$getResourceTypSub =  App::make('App\Models\ResourceTypeSubCategory');
		$singleDetail = $getResourceTypSub->where('resource_type_id', '=', $res_id)->where('id', '=', $id)->first();
		if ( isset($singleDetail) ){
			return $singleDetail['title'];
		} else {
			return '';
		}
	}

	function limit_string($str, $limit){
		return strlen($str)>$limit ?  substr($str,0,$limit)."..." : $str;
	}

	function Check_Input($input){
		return  $datainput = strip_tags(trim($input));
	}

    function mask_email($email) {
		if ( strpos($email, '@') !== false ) {
			$mail_parts = explode("@", $email);
			$domain_parts = explode('.', $mail_parts[1]);
			$mail_parts[0] = mask($mail_parts[0], 3, 1); // show first 2 letters and last 1 letter
			$domain_parts[0] = mask($domain_parts[0], 2, 1); // same here
			$mail_parts[1] = implode('.', $domain_parts);
			return implode("@", $mail_parts);
		} else {
			return $email;
		}
    }

    function mask($str, $first, $last) {
        $len = strlen($str);
        $toShow = $first + $last;
        return substr($str, 0, $len <= $toShow ? 0 : $first).str_repeat("*", $len - ($len <= $toShow ? 0 : $toShow)).substr($str, $len - $last, $len <= $toShow ? 0 : $last);
    }
