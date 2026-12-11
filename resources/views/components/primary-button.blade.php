<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn_primary ms-1']) }}>
    {{ $slot }}
</button>
