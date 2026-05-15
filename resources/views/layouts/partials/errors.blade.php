@if ($errors->any())
    <div class="d-flex flex-column gap-2">
        @foreach ($errors->all() as $index => $error)
            <p class="m-0 bg-ff9ca5 text-260404 py-1 px-2 w-100 rounded-3 border-260404">{{$index + 1 . ". " . $error }}
            </p>
        @endforeach
    </div>
@endif