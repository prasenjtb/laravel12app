<div>
    <!-- He who is contented is rich. - Laozi -->
     <h1>:: Image Upload ::</h1>
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif
    <form method="POST" action="/uploadimage" enctype="multipart/form-data">
        @csrf
        <input type="file" name="imagefile" />
        <button type="submit">Upload Image</button>
    </form>
</div>
