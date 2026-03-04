<div class="setting-item">
    <div class="setting-info">
        <div class="setting-label">{{ $s->label }}</div>
        <div class="setting-desc">{{ $s->description }}</div>
    </div>
    <div class="setting-field">
        @if($s->type === 'boolean')
            <label class="switch">
                <input type="checkbox" name="{{ $s->key }}" {{ $s->value === 'true' ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        @elseif($s->type === 'integer')
            <input type="number" name="{{ $s->key }}" class="form-control" value="{{ $s->value }}">
        @elseif($s->type === 'select')
            <select name="{{ $s->key }}" class="form-control">
                @if($s->key === 'auth_mfa_enforcement')
                    <option value="disabled" {{ $s->value === 'disabled' ? 'selected' : '' }}>Disabled</option>
                    <option value="optional" {{ $s->value === 'optional' ? 'selected' : '' }}>Optional</option>
                    <option value="mandatory" {{ $s->value === 'mandatory' ? 'selected' : '' }}>Mandatory</option>
                @elseif($s->key === 'zero_encryption_rotation')
                    <option value="monthly" {{ $s->value === 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="quarterly" {{ $s->value === 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                    <option value="yearly" {{ $s->value === 'yearly' ? 'selected' : '' }}>Yearly</option>
                @elseif($s->key === 'gen_currency')
                    <option value="INR" {{ $s->value === 'INR' ? 'selected' : '' }}>Indian Rupee (₹)</option>
                    <option value="USD" {{ $s->value === 'USD' ? 'selected' : '' }}>US Dollar ($)</option>
                    <option value="EUR" {{ $s->value === 'EUR' ? 'selected' : '' }}>Euro (€)</option>
                @elseif($s->key === 'gen_login_theme')
                    <option value="blue_neumorphic" {{ $s->value === 'blue_neumorphic' ? 'selected' : '' }}>Blue 3D Neumorphic</option>
                    <option value="white_frosted" {{ $s->value === 'white_frosted' ? 'selected' : '' }}>White Frosted 3D</option>
                    <option value="squircle_glass" {{ $s->value === 'squircle_glass' ? 'selected' : '' }}>Squircle Glass 3D</option>
                @endif
            </select>
        @else
            <input type="text" name="{{ $s->key }}" class="form-control" value="{{ $s->value }}">
        @endif
    </div>
</div>
