@if (session('status') || session('error') || $errors->any())
    <div class="flash-stack">
        @if (session('status'))
            <div class="alert flash-card flash-card--success">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="alert flash-card flash-card--danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert flash-card flash-card--danger">
                {{ $errors->first() }}
            </div>
        @endif
    </div>
@endif
