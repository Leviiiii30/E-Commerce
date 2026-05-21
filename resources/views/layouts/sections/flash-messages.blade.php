@if(session('success') || session('error') || session('status') || session('message') || ($errors ?? null)->any())
<div class="container-xxl mt-3">
    @foreach (['success', 'error', 'status', 'message'] as $type)
        @if(session($type))
            <div class="alert alert-{{ $type === 'error' ? 'danger' : ($type === 'status' ? 'info' : ($type === 'message' ? 'info' : $type)) }} alert-dismissible fade show" role="alert">
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @endforeach

    @if(($errors ?? null)->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Mohon perbaiki kesalahan berikut:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>
@endif
