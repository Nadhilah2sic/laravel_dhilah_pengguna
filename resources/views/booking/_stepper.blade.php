@php
    $steps = [1 => 'Data hewan', 2 => 'Dokter & jadwal', 3 => 'Konfirmasi'];
@endphp
<ol class="mb-6 flex items-center gap-2 text-xs sm:gap-4">
    @foreach ($steps as $n => $label)
        <li class="flex items-center gap-2">
            <span @class([
                'flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-bold',
                'bg-teal-500 text-white' => $n < $step,
                'bg-blue-500 text-white' => $n === $step,
                'bg-slate-200 text-slate-500' => $n > $step,
            ])>{{ $n < $step ? '✓' : $n }}</span>
            <span @class(['font-medium', 'text-slate-800' => $n <= $step, 'text-slate-400' => $n > $step])>{{ $label }}</span>
        </li>
        @unless ($loop->last)
            <li class="hidden h-px w-8 bg-slate-300 sm:block" aria-hidden="true"></li>
        @endunless
    @endforeach
</ol>
