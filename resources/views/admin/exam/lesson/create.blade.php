@extends('layouts.app-admin', [
		'class' => '',
		'parentActive' => 'exams',
		'elementActive' => 'lesson'
])

@section('title', 'Data Lesson')

@section('extra-css')
<link rel="stylesheet" href="{{asset('assets/plugins/summernote/summernote-bs4.min.css')}}">
@endsection

@section('content')
<div class="card">
	<div class="card-header">
		<h3 class="card-title">
			Form Lesson
		</h3>
	</div>

	@if (isset($data))
	    {!! Form::model($data, ['route' => ['admin.exam.lesson.store'], 'class' => 'form-horizontal', 'files' => true]) !!}
	    {!! Form::hidden('id', null) !!}
	@else
	    {!! Form::open(['url' => route('admin.exam.lesson.store'), 'class' => 'form-horizontal', 'files' => true]) !!}
	@endif
	  	<div class="card-body">
	  		@if (count($errors) > 0)
				@foreach($errors->all() as $error)
					<div class="alert alert-danger alert-styled-right alert-dismissible">
			            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
			            {{ $error }}
			        </div>
				@endforeach
			@endif

	  		<div class="form-group">
	      		<label for="chapter_id">Chapter <span class="redf">*</span></label>
	      		{!! Form::select('chapter_id', $chapter, null, ['class'=>'form-control select2bs4', 'id'=>'chapter_id', 'required']) !!}
	    	</div>

	    	<div class="form-group">
	      		<label for="title">Title <span class="redf">*</span></label>
	      		{!! Form::text('title', null, ['class'=>'form-control', 'id'=>'title', 'placeholder' => 'Masukkan Judul Lesson', 'required']) !!}
	    	</div>

	    	<div class="form-group">
	      		<label for="type">Type <span class="redf">*</span></label>
	      		{!! Form::select('type', $types, null, ['class'=>'form-control select2bs4', 'id'=>'type', 'required']) !!}
	    	</div>

	    	<div class="form-group">
	      		<label for="direction">Direction <span class="redf">*</span></label>
	      		{!! Form::textarea('direction', null, ['class'=>'form-control summernote', 'id'=>'direction', 'placeholder' => 'Masukkan Instruksi', 'required']) !!}
	    	</div>

	    	<!-- Content for Text Type -->
	    	<div class="form-group" id="content-text" style="display: none;">
	      		<label for="content_text">Content (Text) <span class="redf">*</span></label>
	      		{!! Form::textarea('content_text', isset($data) && $data->type == 'text' ? $data->content : null, ['class'=>'form-control summernote', 'id'=>'content_text', 'placeholder' => 'Masukkan Konten Text']) !!}
	    	</div>

	    	<!-- Content for Video Type -->
	    	<div class="form-group" id="content-video" style="display: none;">
	      		<label for="content_video">YouTube URL <span class="redf">*</span></label>
	      		{!! Form::text('content_video', isset($data) && $data->type == 'video' ? $data->content : null, ['class'=>'form-control', 'id'=>'content_video', 'placeholder' => 'Masukkan URL YouTube']) !!}
	    	</div>

	    	<!-- Content for Audio Type -->
	    	<div class="form-group" id="content-audio" style="display: none;">
	    		@if (isset($data) && $data->type == 'audio' && $data->content)
		    		<label>Audio File (Current):</label>
		    		<audio id="audio-preview" controls style="width: 100%; margin-bottom: 10px;">
						<source src="{{ url('storage/' . $data->content) }}" />
					</audio><br>
				@endif
	      		<label for="content_audio">Upload Audio File <span class="redf">*</span></label>
	      		<input type="file" name="content_audio" id="content_audio" class="form-control" accept="audio/*">
	      		<small class="form-text text-muted">Format: MP3, WAV, OGG, dll. Maksimal ukuran file: 50MB</small>
	    	</div>

	    	<!-- Content for PDF Type -->
	    	<div class="form-group" id="content-pdf" style="display: none;">
	    		@if (isset($data) && $data->type == 'pdf' && $data->content)
		    		<label>PDF File (Current):</label>
		    		<a href="{{ url('storage/' . $data->content) }}" target="_blank" class="btn btn-sm btn-info mb-2">
		    			<i class="fas fa-file-pdf"></i> View Current PDF
		    		</a><br>
				@endif
	      		<label for="content_pdf">Upload PDF File <span class="redf">*</span></label>
	      		<input type="file" name="content_pdf" id="content_pdf" class="form-control" accept=".pdf">
	      		<small class="form-text text-muted">Format: PDF only</small>
	    	</div>
	  	</div>
	  	<!-- /.card-body -->

	  	<div class="card-footer">
	    	<button type="submit" class="btn btn-primary">Submit</button>
	    	<a href="{{ route('admin.exam.lesson.index') }}" class="btn btn-secondary">Cancel</a>
	  	</div>
	</form>
</div>
<!-- /.card -->
@endsection

@section('extra-js')
<script src="{{asset('assets/plugins/summernote/summernote-bs4.min.js')}}"></script>
<script src="{{asset('assets/js/summernote-cleaner.js')}}"></script>
<script type="text/javascript">
	$('.summernote').summernote({
		toolbar: [
		    // [groupName, [list of button]]
		    ['cleaner',['cleaner']], // The Button
		    ['style', ['bold', 'italic', 'underline', 'clear']],
		    ['font', ['strikethrough', 'superscript', 'subscript']],
		    ['fontsize', ['fontsize']],
		    ['color', ['color']],
		    ['para', ['ul', 'ol', 'paragraph']],
		    ['height', ['height']]
	  	],
	  	styleTags: [
		    { title: 'P Indent', tag: 'p', className: 'indent', value: 'p' },
		    { title: 'P Blue', tag: 'p', className: 'blue', value: 'p' },
		    { title: 'Blockquote', tag: 'blockquote', className: 'blockquote', value: 'blockquote' },
		    'pre', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
		],
	})

	// Show/Hide content fields based on selected type
	function toggleContentFields() {
		const type = $('#type').val();
		
		// Hide all content fields first
		$('#content-text').hide();
		$('#content-video').hide();
		$('#content-audio').hide();
		$('#content-pdf').hide();

		// Remove required attribute from all content fields
		$('#content_text, #content_video, #content_audio, #content_pdf').prop('required', false);

		// Show and mark required the appropriate field
		switch(type) {
			case 'text':
				$('#content-text').show();
				$('#content_text').prop('required', true);
				break;
			case 'video':
				$('#content-video').show();
				$('#content_video').prop('required', true);
				break;
			case 'audio':
				$('#content-audio').show();
				$('#content_audio').prop('required', true);
				break;
			case 'pdf':
				$('#content-pdf').show();
				$('#content_pdf').prop('required', true);
				break;
		}
	}

	// Initialize on page load
	$(document).ready(function() {
		toggleContentFields();
	});

	// Listen to type change
	$('#type').on('change', function() {
		toggleContentFields();
	});
</script>
@endsection
