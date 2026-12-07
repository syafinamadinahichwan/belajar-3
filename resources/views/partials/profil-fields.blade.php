@foreach ([
    'name' => 'Nama lengkap',
    'username' => 'Username',
    'email' => 'Email',
    'phone' => 'Nomor telepon'
] as $field => $label)

    <div class="form-group">
        <label for="{{ $field }}">{{ $label }}</label>

        <input id="{{ $field }}"
               name="{{ $field }}"
               type="{{ $field === 'email' ? 'email' : ($field === 'phone' ? 'tel' : 'text') }}"
               class="form-control"
               value="{{ old($field, isset($profil) ? $profil->{$field} : '') }}"
               maxlength="{{ $field === 'phone' ? 30 : 255 }}"
               required>

        @if ($field === 'username')
            <small class="text-muted">
                Minimal 3 karakter, tanpa spasi.
            </small>
        @endif
    </div>
@endforeach

<div class="form-group">
    <label for="address">Alamat</label>

    <textarea class="form-control"
              id="address"
              name="address"
              rows="3"
              maxlength="1000"
              required>{{ old('address', isset($profil) ? $profil->address : '') }}</textarea>
</div>