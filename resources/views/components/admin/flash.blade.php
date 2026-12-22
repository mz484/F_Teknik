@if (session('status'))
    <div class="mb-gutter-md flex items-start gap-2 rounded-base border border-success/30 bg-success-soft px-gutter-md py-2.5 font-body text-body-sm text-on-success-soft">
        <span class="material-symbols-outlined text-[18px]">check_circle</span>
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-gutter-md rounded-base border border-light-error/30 bg-light-error-container px-gutter-md py-2.5 font-body text-body-sm text-light-on-error-container">
        <p class="font-label">Periksa kembali isian berikut:</p>
        <ul class="mt-1 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
