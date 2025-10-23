<div class="card shadow-lg border-0">
    
    @if (isset($header))
        <div class="card-header bg-white py-3">
            <h3 class="heading-font m-0">{{ $header }}</h3>
        </div>
    @endif
    
    <div class="card-body p-4 p-md-5">
        {{ $slot }}
    </div>
</div>
