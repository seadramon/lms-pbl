@extends('layouts.app-admin', [
		'class' => '',
		'parentActive' => 'exams',
		'elementActive' => 'chapter'
])

@section('title', 'Data Chapter')

@section('extra-css')
<link rel="stylesheet" href="{{asset('assets/plugins/summernote/summernote-bs4.min.css')}}">
@endsection

@section('content')
<div class="card">
	<div class="card-header">
		<h3 class="card-title">
			Form Chapter
		</h3>
	</div>

	@if (isset($data))
	    {!! Form::model($data, ['route' => ['admin.exam.chapter.store'], 'class' => 'form-horizontal', 'files' => true]) !!}
	    {!! Form::hidden('id', null) !!}
	@else
	    {!! Form::open(['url' => route('admin.exam.chapter.store'), 'class' => 'form-horizontal', 'files' => true]) !!}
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
	      		<label for="title">Title <span class="redf">*</span></label>
	      		{!! Form::text('title', null, ['class'=>'form-control', 'id'=>'title', 'placeholder' => 'Masukkan Judul Chapter', 'required']) !!}
	    	</div>

	    	<div class="form-group">
	      		<label for="subtitle">Subtitle</label>
	      		{!! Form::text('subtitle', null, ['class'=>'form-control', 'id'=>'subtitle', 'placeholder' => 'Masukkan Subtitle']) !!}
	    	</div>

	    	<div class="form-group">
	      		<label for="description">Description</label>
	      		{!! Form::textarea('description', null, ['class'=>'form-control summernote', 'id'=>'description', 'placeholder' => 'Masukkan Deskripsi']) !!}
	    	</div>

	    	<div class="form-group">
	      		<label for="urutan">Urutan <span class="redf">*</span></label>
	      		{!! Form::number('urutan', null, ['class'=>'form-control', 'id'=>'urutan', 'placeholder' => 'Masukkan Urutan', 'required']) !!}
	    	</div>

	    	<div class="form-group">
	      		<label for="duration">Duration <span class="redf">*</span></label>
	      		{!! Form::number('duration', null, ['class'=>'form-control', 'id'=>'duration', 'placeholder' => 'Masukkan Durasi (menit)', 'required']) !!}
	    	</div>
	  	</div>
	  	<!-- /.card-body -->

	  	<div class="card-footer">
	    	<button type="submit" class="btn btn-primary">Submit</button>
	    	<a href="{{ route('admin.exam.chapter.index') }}" class="btn btn-secondary">Cancel</a>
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
</script>
@endsection
