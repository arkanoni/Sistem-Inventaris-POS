@if (session('success'))
    <div class="alert-ok">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert-err">
        <ul class="m-0 list-disc pl-[18px]">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
