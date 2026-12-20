<div class="crm-auth-field">
    <label for="{{ $id }}">{{ $label }}</label>
    <div class="crm-auth-password">
        <input id="{{ $id }}" name="{{ $name }}" type="password" autocomplete="{{ $autocomplete }}" required maxlength="{{ $maximum ?? 72 }}" @if(isset($minimum)) minlength="{{ $minimum }}" @endif @if(!empty($strength)) data-password-strength aria-describedby="password-hint" @endif>
        <button type="button" data-password-toggle="{{ $id }}" aria-controls="{{ $id }}" aria-pressed="false">Show</button>
    </div>
    @if(!empty($strength))
        <small data-strength-output id="password-hint">Use at least 12 characters.</small>
    @endif
</div>
