@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'p-3 bg-[#e9bfd2] border-2 border-[#202729] font-black text-xs uppercase tracking-wider text-[#202729]']) }}>
        {{ $status }}
    </div>
@endif
