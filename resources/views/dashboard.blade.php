@extends('admin_layout.master', ['pageSlug' => 'dashboard'])
@section('content')
    <div class="row mt-3">
        <div class="col-lg-4">
            <div class="card card-chart">
                <div class="card-header pb-3">
                    <h5 class="card-category pull-right">Resources</h5>
                    <h3 class="card-title">
                        <i class="tim-icons icon-components text-primary pt-1" style="font-size:51px !important;"></i>
                        <span class="pull-right" style="margin-top: 35px !important;margin-right: -60px !important;">{{ ( ( $resources ) ? $resources : '' ) }}</span>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-chart">
                <div class="card-header pb-3">
                    <h5 class="card-category pull-right">Events</h5>
                    <h3 class="card-title">
                        <i class="tim-icons icon-calendar-60 text-primary pt-1" style="font-size:51px !important;"></i>
                        <span class="pull-right" style="margin-top: 35px !important;margin-right: -35px !important;">{{ ( ( $events ) ? $events : '' ) }}</span>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-chart">
                <div class="card-header pb-3">
                    <h5 class="card-category pull-right">Galleries</h5>
                    <h3 class="card-title">
                        <i class="tim-icons icon-camera-18 text-primary pt-1" style="font-size:51px !important;"></i>
                        <span class="pull-right" style="margin-top: 35px !important;margin-right: -50px !important;">{{ ( ( $galleries ) ? $galleries : '' ) }}</span>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-chart">
                <div class="card-header pb-3">
                    <h5 class="card-category pull-right">News</h5>
                    <h3 class="card-title">
                        <i class="tim-icons icon-paper text-primary pt-1" style="font-size:51px !important;"></i>
                        <span class="pull-right" style="margin-top: 35px !important;margin-right: -28px !important;">{{ ( ( $news ) ? $news : '' ) }}</span>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-chart">
                <div class="card-header pb-3">
                    <h5 class="card-category pull-right">Tags</h5>
                    <h3 class="card-title">
                        <i class="tim-icons icon-tag text-primary pt-1" style="font-size:51px !important;"></i>
                        <span class="pull-right" style="margin-top: 35px !important;margin-right: -28px !important;">{{ ( ( $tags ) ? $tags : '' ) }}</span>
                    </h3>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ URL::asset('assets/js/backend/plugins/chartjs.min.js') }}"></script>
    <script>
        //$(document).ready(function() { demo.initDashboardPageCharts(); });
    </script>
@endpush
