@if(session('success'))
    <div class="card" style="border-left:4px solid #7aa487">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="card validation-error">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="card validation-error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif