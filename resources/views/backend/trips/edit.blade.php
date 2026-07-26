@extends('layouts.backend.app')
@section('title')
    {{ $trip->trip_name }}
@endsection
@section('css')
        {{-- <link rel="stylesheet" href="{{ asset('backend') }}/assets/libs/quill/quill.snow.css"> --}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
                    <h4 class="page-title">Edit Trip</h4>
                    <div class="">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">Trips</li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.alert')
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.trip.update', ['id' => $trip->id]) }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Edit Trip</h4>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>
                        <nav>
                            <div class="nav nav-tabs mb-3" id="nav-tab">
                                <a class="nav-link py-2 active" id="step1-tab" data-bs-toggle="tab" href="#step1">Make Trip</a>
                                <a class="nav-link py-2" id="experience-tab" data-bs-toggle="tab" href="#experience">Experience</a>
                                <a class="nav-link py-2" id="facilities-tab" data-bs-toggle="tab" href="#facilities">Facilities</a>
                                <a class="nav-link py-2" id="tour-plan-tab" data-bs-toggle="tab" href="#tour-plan">Tour Plan</a>
                                <a class="nav-link py-2" id="include-tab" data-bs-toggle="tab" href="#include">Include</a>
                                <a class="nav-link py-2" id="exclude-tab" data-bs-toggle="tab" href="#exclude">Exclude</a>
                                <a class="nav-link py-2" id="step2-tab" data-bs-toggle="tab" href="#step2">Extra</a>
                                <a class="nav-link py-2" id="language-tab" data-bs-toggle="tab" href="#language">Language</a>
                                <a class="nav-link py-2" id="upload-gallery-tab" data-bs-toggle="tab" href="#upload-gallery">Upload Gallery</a>
                                <a class="nav-link py-2" id="step3-tab" data-bs-toggle="tab" href="#step3">Faq</a>
                                <a class="nav-link py-2" id="schedule-tab" data-bs-toggle="tab" href="#schedule">Schedules</a>
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane active" id="step1">
                                @include('backend.trips.stepsEdit.step1')
                            </div>
                            <div class="tab-pane" id="experience">
                                @include('backend.trips.stepsEdit.experience')
                            </div>
                            <div class="tab-pane" id="facilities">
                                @include('backend.trips.stepsEdit.facilities')
                            </div>
                            <div class="tab-pane" id="tour-plan">
                                @include('backend.trips.stepsEdit.tourplan')
                            </div>
                            <div class="tab-pane" id="include">
                                @include('backend.trips.stepsEdit.include')
                            </div>
                            <div class="tab-pane" id="exclude">
                                @include('backend.trips.stepsEdit.exclude')
                            </div>
                            <div class="tab-pane" id="language">
                                @include('backend.trips.stepsEdit.language')
                            </div>
                            <div class="tab-pane" id="upload-gallery">
                                @include('backend.trips.stepsEdit.uploadGallery')
                            </div>
                            <div class="tab-pane" id="step2">
                                @include('backend.trips.stepsEdit.step2')
                            </div>
                            <div class="tab-pane" id="step3">
                                @include('backend.trips.stepsEdit.step3')
                            </div>
                            <div class="tab-pane" id="schedule">
                                @include('backend.trips.stepsEdit.schedule')
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js" integrity="sha512-+k1pnlgt4F1H8L7t3z95o3/KO+o78INEcXTbnoJQ/F2VqDVhWoaiVml/OEHv9HsVgxUaVW+IbiZPUJQfF/YxZw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.repeater/1.2.1/jquery.repeater.js" integrity="sha512-bZAXvpVfp1+9AUHQzekEZaXclsgSlAeEnMJ6LfFAvjqYUVZfcuVXeQoN5LhD7Uw0Jy4NCY9q3kbdEXbwhZUmUQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('backend') }}/assets/js/pages/form-wizard.js"></script>
    <script src="{{ asset('backend/assets/js/ckeditor.js') }}"></script>
    <script>
        // CKEDITOR.replace('editor');
        ClassicEditor
        .create( document.querySelector( '#editor' ), {
            removePlugins: [ 'Link', 'CKFinder' ],
            toolbar: [ 'bold', 'italic', 'bulletedList', 'numberedList', 'blockQuote' , 'link' ]
        } )
        .catch( error => {
            console.log( error );
        } );

        $('#repeater_experience').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });

        $('#repeater_facilities').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });

        $('#repeater_tour_plan').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });

        $('#repeater_trip_gallery').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });

        $('#repeater_trip_extra').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });

        $('#repeater_trip_faq').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });

        $('#repeater_include').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });

        $('#repeater_exclude').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });

        $('#repeater_language').repeater({
            initEmpty: false,

            defaultValues: {
                'text-input': 'foo'
            },

            show: function () {
                $(this).slideDown();
            },

            hide: function (deleteElement) {
                $(this).slideUp(deleteElement);
            }
        });

        // const selectGallery = document.getElementById('select_upload_file')
    </script>
@endsection
