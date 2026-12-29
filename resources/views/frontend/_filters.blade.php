	@if ( $filters && ( ( isset($filters['s_b']) && $filters['s_b'] ) || ( isset($filters['sy_b']) && $filters['sy_b'] ) || ( isset($filters['ey_b']) && $filters['ey_b'] ) || ( isset($filters['s_t']) && $filters['s_t'] ) || ( isset($filters['s_k']) && $filters['s_k'] ) || ( isset($filters['tg_d']) && $filters['tg_d'] ) ) )
		<p style="margin-bottom:10px;font-size:12px;font-weight:500;" class="text-right pull-right"><a href="javascript://" onClick="clearGlobalFilters()" class="" style="text-decoration:underline;font-size: 13px;"><i class="fa fa-times-circle" aria-hidden="true"></i> Clear Filters</a></p>
	@endif
	<div class="panel-group mt-4 mb-5" id="accordion">
      <div class="panel panel-default">
         <div class="panel-heading">
            <h4 class="panel-title title">
               <a class=" collapsed heading_back" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false">Sort Results</a>
            </h4>
         </div>
         <div id="collapseTwo" class="panel-collapse collapse show" aria-expanded="true" style="">
            <div class="panel-body">
               <div class="panel-group" id="nested">
                  <div class="panel panel-default">
                     <div class="panel-heading">
                        <h4 class="panel-title title">
                           <a class="collapsed body_back" data-toggle="collapse" data-parent="#nested" href="#nested-collapseOne">Sort By</a>
                        </h4>
                     </div>
                     <div id="nested-collapseOne" class="panel-collapse collapse {{ ( ( $filters && isset($filters['s_b']) && $filters['s_b'] ) ? 'show' : '' ) }}">
                        <div class="panel-body nested-menu" style="padding: 0 12px;">
								   <select name="s_b" class="form-control" id="s_b" onChange="filterRecords()" style="margin-bottom:15px;height: 50px !important;border-radius: 0px !important;border: 1px solid #ddd;">
                              <option value="">Select</option>
                              <option value="asc" {{ ( ( $filters && isset($filters['s_b']) && $filters['s_b']=='asc' ) ? 'selected=selected' : '' ) }}>Ascending</option>
                              <option value="desc" {{ ( ( $filters && isset($filters['s_b']) && $filters['s_b']=='desc' ) ? 'selected=selected' : '' ) }}>Descending</option>
                           </select>
                        </div>
                     </div>
                  </div>
                  <div class="panel panel-default">
                     <div class="panel-heading">
                        <h4 class="panel-title title">
                           <a class="collapsed body_back" data-toggle="collapse" data-parent="#nested" href="#nested-collapseTwo">Date</a>
                        </h4>
                     </div>
                     <div id="nested-collapseTwo" class="panel-collapse collapse {{ ( ( $filters && ( isset($filters['sy_b']) || isset($filters['ey_b']) ) && ( $filters['sy_b'] || $filters['ey_b'] ) ) ? 'show' : '' ) }}">
							   <div class="panel-body nested-menu" style="padding: 0 12px;">
								   <div class="row">
									   <div class="col-md-12">
                              <input type="text" class="form-control" id="sy_b" value="{{ ( (isset($filters) && isset($filters['sy_b']) && $filters['sy_b']!='') ? $filters['sy_b'] : '' ) }}" name="sy_b" placeholder="Start Date" />
									   </div>
									   <div class="col-md-12">
                                 <input type="text" class="form-control" id="ey_b" value="{{ ( (isset($filters) && isset($filters['ey_b']) && $filters['ey_b']!='') ? $filters['ey_b'] : '' ) }}" name="ey_b" placeholder="End Date" />
									   </div>
								   </div>
							   </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
			<div class="panel panel-default">
            <div class="panel-heading">
               <h4 class="panel-title title">
                  <a class="collapsed heading_back" data-toggle="collapse" data-parent="#accordion" href="#collapse2" aria-expanded="false">Narrow Your Search</a>
               </h4>
            </div>
            <div id="collapse2" class="panel-collapse collapse show" aria-expanded="true" style="">
               <div class="panel-body">
                  <div class="panel-group" id="nested">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <h4 class="panel-title title">
                              <a class="collapsed body_back" data-toggle="collapse" data-parent="#nested" href="#nested-collapseOne" aria-expanded="false">Keyword</a>
                           </h4>
                        </div>
                        <div id="nested-collapseOne" class="panel-collapse collapse {{ ( ( ( $filters && isset($filters['s_t']) && $filters['s_t'] ) || ( isset($filters['s_k']) && $filters['s_k'] ) ) ? 'show' : '' ) }}">
							      <div class="panel-body nested-menu" style="padding: 0 12px;">
								      <input type="text" name="s_t" class="form-control" id="s_t" value="{{ ( ( $filters && isset($filters['s_t']) && $filters['s_t'] ) ? $filters['s_t'] : $filters['s_k'] ) }}" onChange="filterRecords()" style="margin-bottom:15px;height: 50px !important;border-radius: 0px !important;border: 1px solid #ddd;" />
							      </div>
                        </div>
                     </div>
                     <div class="panel panel-default" id="global-tag">
                        <div class="panel-heading">
                           <h4 class="panel-title title">
                              <a class="collapsed body_back" data-toggle="collapse" data-parent="#nested" href="#nested-collapseFourTags" aria-expanded="false">Tags</a>
                           </h4>
                        </div>
                        <div id="nested-collapseFourTags" class="panel-collapse collapse {{ ( ( $filters && isset($filters['tg_d']) && $filters['tg_d'] ) ? 'show' : '' ) }}">
                           <div class="panel-body nested-menu" style="padding: 0 12px;">
                              <select class="form-control multiple_tags" name="tg_d[]" id="tg_d" multiple onChange="filterRecords();">
                                 @foreach( $tags as $k => $v )
                                    <option value="{{ $v['id'] }}" {{ ( ( isset($filters['tg_d']) && in_array($v['id'], $filters['tg_d']) ) ? 'selected=selected' : '' ) }}>{{ $v['title'] }}</option>
                                 @endforeach
								      </select>
                           </div>
                        </div>
                     </div>
                     <div class="panel panel-default" id="">
                        <div class="panel-heading">
                           <h4 class="panel-title title">
                              <a class="collapsed body_back" data-toggle="collapse" data-parent="#nested" href="#nested-collapseFiveResourceType" aria-expanded="false">Resource Type</a>
                           </h4>
                        </div>
                        <div id="nested-collapseFiveResourceType" class="panel-collapse collapse {{ ( ( $filters && isset($filters['r_t']) && $filters['r_t'] ) ? 'show' : '' ) }}">
                           <div class="panel-body nested-menu" style="padding: 0 12px;">
                              <select class="form-control" name="r_t[]" id="r_t" multiple onChange="filterRecords();">
                                 <option value="event" {{ ( ( isset($filters['r_t']) && in_array("event", $filters['r_t']) ) ? 'selected=selected' : '' ) }}>Events</option>
                                 <option value="gallery" {{ ( ( isset($filters['r_t']) && in_array("gallery", $filters['r_t']) ) ? 'selected=selected' : '' ) }}>Gallery</option>
                                 <option value="meeting" {{ ( ( isset($filters['r_t']) && in_array("meeting", $filters['r_t']) ) ? 'selected=selected' : '' ) }}>Previous Meetings</option>
                                 <option value="member" {{ ( ( isset($filters['r_t']) && in_array("member", $filters['r_t']) ) ? 'selected=selected' : '' ) }}>Member Countries</option>
                                 <option value="news" {{ ( ( isset($filters['r_t']) && in_array("news", $filters['r_t']) ) ? 'selected=selected' : '' ) }}>News</option>
								      </select>
                           </div>
                        </div>
                     </div>
	               </div>
			      </div>
				</div>
         </div>
      </div>
   </div>