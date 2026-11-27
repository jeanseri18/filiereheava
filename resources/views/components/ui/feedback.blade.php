@if (session('success'))
    <div role="status" class="ui-alert ui-alert-success">
        <x-ui.icon name="check" class="size-4" /> {{ session('success') }}
    </div>
@endif
@if (session('error') || $errors->any())
    <div role="alert" class="ui-alert ui-alert-danger">
        <x-ui.icon name="info" class="size-4" />
        <div>
            @if (session('error'))
                <p>{{ session('error') }}</p>
            @endif
            @if ($errors->any())
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endif
