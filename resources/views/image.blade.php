@extends('layouts.app')
 
@section('style')
    <link rel="stylesheet" href="{{ asset('css/imgareaselect.css') }}">
@endsection
 
@section('content')
 
@if(session('success'))
    <div class="alert alert-success">{{session('success')}}</div>
@endif
 
<div class="container mt-5" id="app">
    <form action="{{ url('image') }}" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="exampleInputImage">Image:</label>
            <input type="file" name="profile_image" id="exampleInputImage" class="image" required>
            <input type="hidden" name="x1" value="" />
            <input type="hidden" name="y1" value="" />
            <input type="hidden" name="w" value="" />
            <input type="hidden" name="h" value="" />
        </div>
        {{ csrf_field() }}
       
        <button type="submit" class="btn btn-primary">Crap</button>
        <p>@{{message}}</p>
        @if(session('path'))
            <a  href="{{ session('path') }}" download class="btn btn-success"  v-on:click="dothis">Save</a>
        @endif
    </form>
    <div class="row mt-5">
        <p><img id="previewimage" style="display:none;"/></p>
        @if(session('path'))
            <img src="{{ session('path') }}" />
        @endif
    </div>
</div>
@endsection
  
@section('footer')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="{{ asset('js/jquery.imgareaselect.min.js') }}"></script>
    <script src="https://unpkg.com/vue"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script>
    var app = new Vue({
  el: '#app',
  data: {
    message: 'Hello Vue!'
  },
  methods: {
    dothis: function () {
      
    }
  }
})

    </script>
    <script>
        jQuery(function($) {
  
            var p = $("#previewimage");
            $("body").on("change", ".image", function(){
 
                var imageReader = new FileReader();
                imageReader.readAsDataURL(document.querySelector(".image").files[0]);
 
                imageReader.onload = function (oFREvent) {
                    p.attr('src', oFREvent.target.result).fadeIn();
                };
            });
 
            $('#previewimage').imgAreaSelect({
                
                onSelectEnd: function (img, selection) {
                 
                    $('input[name="x1"]').val(selection.x1);
                    $('input[name="y1"]').val(selection.y1);
                    $('input[name="w"]').val(selection.width);
                    $('input[name="h"]').val(selection.height);      
                    
                }
            });
        });
    </script>
@endsection