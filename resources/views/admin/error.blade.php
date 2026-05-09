<div class="my-2">
    @if(session()->has('error'))
        <p class="text-center alert alert-danger">{{ session()->get('error') }}</p>
    @endif
</div>
