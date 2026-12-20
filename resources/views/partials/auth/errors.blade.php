@if($errors->any())
    <div class="crm-auth-error" role="alert">
        <ul>@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
    </div>
@endif
@if(session('status'))
    <div class="crm-auth-notice" role="status">{{ session('status') }}</div>
@endif
