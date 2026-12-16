<form
    id="gallery-form"
    action="{{ isset($gallery) ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @if (isset($gallery))
        @method('PUT')
    @endif

    @include('admin.galleries._form')
</form>
