@if ($errors->any())
    <div class="mb-4 p-4 rounded-xl bg-rose-50 text-rose-700 text-sm">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
