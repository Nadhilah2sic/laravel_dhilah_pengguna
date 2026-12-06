{{--
    Partial: breadcrumb + judul halaman + tombol aksi
    Param :
      $title        (wajib)  judul halaman
      $subtitle     (opsi)   keterangan di bawah judul
      $breadcrumbs  (opsi)   array [label => url|null]; url null = halaman aktif
      $actionUrl    (opsi)   url tombol di kanan
      $actionLabel  (opsi)   teks tombol
      $actionClass  (opsi)   kelas tombol, default btn-success text-white
--}}
<div class="py-4">
    <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
        <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard.index') }}">
                    <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </a>
            </li>
            @foreach ($breadcrumbs ?? [] as $label => $url)
                @if ($url)
                    <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                @else
                    <li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>
                @endif
            @endforeach
        </ol>
    </nav>
    <div class="d-flex justify-content-between w-100 flex-wrap">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">{{ $title }}</h1>
            @isset($subtitle)
                <p class="mb-0">{{ $subtitle }}</p>
            @endisset
        </div>
        @isset($actionUrl)
            <div>
                <a href="{{ $actionUrl }}" class="btn {{ $actionClass ?? 'btn-success text-white' }}">
                    {{ $actionLabel ?? 'Kembali' }}
                </a>
            </div>
        @endisset
    </div>
</div>
