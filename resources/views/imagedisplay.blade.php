<div> 
<!-- The best way to take care of the future is to take care of the present moment. - Thich Nhat Hanh -->
{{-- imagedisplay.blade.php --}}
    <h1>:: Image List ::</h1>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div>
        @foreach($imagData as $img)
            <div style="margin-bottom:20px;">
                <img src="{{url('storage')}}/images/{{ $img->path }}" alt="Image" style="max-width:300px; max-height:300px;"/> - 
                <span>{{url('storage')}}/images/{{ $img->path }}</span>
            </div>
        @endforeach
    </div>
</div>
