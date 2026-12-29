<div class="sidebar">
    <div class="sidebar-wrapper">
        <div class="logo">
            <!--a href="#" class="simple-text logo-mini">{{ _('WD') }}</a-->
            <a href="#" class="simple-text logo-normal text-center"><img src="{{ URL::asset('assets/images/about/history-logo.jpg') }}" style="max-width: 100%;height: 50px;margin-left: -10px;" class="img-fluid mob"></a>
        </div>
        <ul class="nav">
            <li @if ($pageSlug == 'dashboard') class="active " @endif>
                <a href="{{ url('admin/dashboard') }}">
                    <i class="tim-icons icon-chart-pie-36"></i>
                    <p>{{ _('Dashboard') }}</p>
                </a>
            </li>
            <li>
                <a data-toggle="collapse" href="#bannerImages" aria-expanded="{{ ( ( Request::segment(2) == 'banner_images' && ( $pageSlug == 'add-banner' || $pageSlug == 'list' ) ) ? 'true' : 'false' ) }}">
                    <i class="tim-icons icon-image-02" ></i>
                    <span class="nav-link-text" >{{ __('Banner Images') }}</span>
                    <b class="caret mt-1"></b>
                </a>
                <div class="collapse {{ ( ( Request::segment(2) == 'banner_images' && ( $pageSlug == 'add-banner' || $pageSlug == 'list' ) ) ? 'show' : '' ) }}" id="bannerImages">
                    <ul class="nav pl-4">
                        <li @if ( Request::segment(2) == 'banner_images' && $pageSlug == 'add-banner' ) class="active " @endif>
                            <a href="{{ url('admin/banner_images/add-banner')  }}">
                                <i class="tim-icons icon-simple-add"></i>
                                <p>{{ _('Add/Edit Banner Image') }}</p>
                            </a>
                        </li>
                        <li @if ( Request::segment(2) == 'banner_images' && $pageSlug == 'list' ) class="active " @endif>
                            <a href="{{ url('admin/banner_images/list')  }}">
                                <i class="tim-icons icon-bullet-list-67"></i>
                                <p>{{ _('All Banner Images') }}</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a data-toggle="collapse" href="#Resources" aria-expanded="{{ ( ( Request::segment(2) == 'resources' && ( $pageSlug == 'add-resource' || $pageSlug == 'list' ) ) ? 'true' : 'false' ) }}">
                    <i class="tim-icons icon-components" ></i>
                    <span class="nav-link-text" >{{ __('Resources') }}</span>
                    <b class="caret mt-1"></b>
                </a>
                <div class="collapse {{ ( ( Request::segment(2) == 'resources' && ( $pageSlug == 'add-resource' || $pageSlug == 'list' ) ) ? 'show' : '' ) }}" id="Resources">
                    <ul class="nav pl-4">
                        <li @if ( Request::segment(2) == 'resources' && $pageSlug == 'add-resource' ) class="active " @endif>
                            <a href="{{ url('admin/resources/add-resource')  }}">
                                <i class="tim-icons icon-simple-add"></i>
                                <p>{{ _('Add/Edit Resource') }}</p>
                            </a>
                        </li>
                        <li @if ( Request::segment(2) == 'resources' && $pageSlug == 'list' ) class="active " @endif>
                            <a href="{{ url('admin/resources/list')  }}">
                                <i class="tim-icons icon-bullet-list-67"></i>
                                <p>{{ _('All Resources') }}</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a data-toggle="collapse" href="#Events" aria-expanded="{{ ( ( Request::segment(2) == 'events' && ( $pageSlug == 'add-event' || $pageSlug == 'list' ) ) ? 'true' : 'false' ) }}">
                    <i class="tim-icons icon-calendar-60" ></i>
                    <span class="nav-link-text" >{{ __('Events') }}</span>
                    <b class="caret mt-1"></b>
                </a>
                <div class="collapse {{ ( ( Request::segment(2) == 'events' && ( $pageSlug == 'add-event' || $pageSlug == 'list' ) ) ? 'show' : '' ) }}" id="Events">
                    <ul class="nav pl-4">
                        <li @if ( Request::segment(2) == 'events' && $pageSlug == 'add-event' ) class="active " @endif>
                            <a href="{{ url('admin/events/add-event')  }}">
                                <i class="tim-icons icon-simple-add"></i>
                                <p>{{ _('Add/Edit Event') }}</p>
                            </a>
                        </li>
                        <li @if ( Request::segment(2) == 'events' && $pageSlug == 'list' ) class="active " @endif>
                            <a href="{{ url('admin/events/list')  }}">
                                <i class="tim-icons icon-bullet-list-67"></i>
                                <p>{{ _('All Events') }}</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a data-toggle="collapse" href="#Galleries" aria-expanded="{{ ( ( Request::segment(2) == 'galleries' && ( $pageSlug == 'add-gallery' || $pageSlug == 'list' ) ) ? 'true' : 'false' ) }}">
                    <i class="tim-icons icon-camera-18" ></i>
                    <span class="nav-link-text" >{{ __('Galleries') }}</span>
                    <b class="caret mt-1"></b>
                </a>
                <div class="collapse {{ ( ( Request::segment(2) == 'galleries' && ( $pageSlug == 'add-gallery' || $pageSlug == 'list' ) ) ? 'show' : '' ) }}" id="Galleries">
                    <ul class="nav pl-4">
                        <li @if ( Request::segment(2) == 'galleries' && $pageSlug == 'add-gallery' ) class="active " @endif>
                            <a href="{{ url('admin/galleries/add-gallery')  }}">
                                <i class="tim-icons icon-simple-add"></i>
                                <p>{{ _('Add/Edit Gallery') }}</p>
                            </a>
                        </li>
                        <li @if ( Request::segment(2) == 'galleries' && $pageSlug == 'list' ) class="active " @endif>
                            <a href="{{ url('admin/galleries/list')  }}">
                                <i class="tim-icons icon-bullet-list-67"></i>
                                <p>{{ _('All Galleries') }}</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a data-toggle="collapse" href="#News" aria-expanded="{{ ( ( Request::segment(2) == 'news' && ( $pageSlug == 'add-news' || $pageSlug == 'newslist' ) ) ? 'true' : 'false' ) }}">
                    <i class="tim-icons icon-paper" ></i>
                    <span class="nav-link-text" >{{ __('News') }}</span>
                    <b class="caret mt-1"></b>
                </a>
                <div class="collapse {{ ( ( Request::segment(2) == 'news' && ( $pageSlug == 'add-news' || $pageSlug == 'newslist' ) ) ? 'show' : '' ) }}" id="News">
                    <ul class="nav pl-4">
                        <li @if ( Request::segment(2) == 'news' && $pageSlug == 'add-news' ) class="active " @endif>
                            <a href="{{ url('admin/news/add-news')  }}">
                                <i class="tim-icons icon-simple-add"></i>
                                <p>{{ _('Add/Edit News') }}</p>
                            </a>
                        </li>
                        <li @if ( Request::segment(2) == 'news' && $pageSlug == 'newslist' ) class="active " @endif>
                            <a href="{{ url('admin/news/newslist')  }}">
                                <i class="tim-icons icon-bullet-list-67"></i>
                                <p>{{ _('All News') }}</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a data-toggle="collapse" href="#Tags" aria-expanded="{{ ( ( Request::segment(2) == 'tags' && ( $pageSlug == 'add-tag' || $pageSlug == 'list' ) ) ? 'true' : 'false' ) }}">
                    <i class="tim-icons icon-tag" ></i>
                    <span class="nav-link-text" >{{ __('Tags') }}</span>
                    <b class="caret mt-1"></b>
                </a>
                <div class="collapse {{ ( ( Request::segment(2) == 'tags' && ( $pageSlug == 'add-tag' || $pageSlug == 'list' ) ) ? 'show' : '' ) }}" id="Tags">
                    <ul class="nav pl-4">
                        <li @if ( Request::segment(2) == 'tags' && $pageSlug == 'add-tag' ) class="active " @endif>
                            <a href="{{ url('admin/tags/add-tag')  }}">
                                <i class="tim-icons icon-simple-add"></i>
                                <p>{{ _('Add/Edit Tags') }}</p>
                            </a>
                        </li>
                        <li @if ( Request::segment(2) == 'tags' && $pageSlug == 'list' ) class="active " @endif>
                            <a href="{{ url('admin/tags/list')  }}">
                                <i class="tim-icons icon-bullet-list-67"></i>
                                <p>{{ _('All Tags') }}</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @if ( Auth::user() && Auth::user()->role != 'sub_admin' )
			<li>
                <a data-toggle="collapse" href="#Users" aria-expanded="{{ ( ( Request::segment(2) == 'users' && ( $pageSlug == 'add-user' || $pageSlug == 'list' ) ) ? 'true' : 'false' ) }}">
                    <i class="tim-icons icon-single-02" ></i>
                    <span class="nav-link-text" >{{ __('Users') }}</span>
                    <b class="caret mt-1"></b>
                </a>
                <div class="collapse {{ ( ( Request::segment(2) == 'users' && ( $pageSlug == 'add-user' || $pageSlug == 'list' ) ) ? 'show' : '' ) }}" id="Users">
                    <ul class="nav pl-4">
                        <li @if ( Request::segment(2) == 'users' && $pageSlug == 'add-user' ) class="active " @endif>
                            <a href="{{ url('admin/users/add-user')  }}">
                                <i class="tim-icons icon-simple-add"></i>
                                <p>{{ _('Add/Edit Users') }}</p>
                            </a>
                        </li>
                        <li @if ( Request::segment(2) == 'users' && $pageSlug == 'list' ) class="active " @endif>
                            <a href="{{ url('admin/users/list')  }}">
                                <i class="tim-icons icon-bullet-list-67"></i>
                                <p>{{ _('All Users') }}</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
			@endif
        </ul>
    </div>
</div>
