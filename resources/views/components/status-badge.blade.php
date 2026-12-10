@php($colors = ['hadir'=>'bg-emerald-100 text-emerald-700','terlambat'=>'bg-amber-100 text-amber-700','izin'=>'bg-amber-100 text-amber-700','sakit'=>'bg-sky-100 text-sky-700','alpa'=>'bg-rose-100 text-rose-700'])
<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold capitalize {{ $colors[$status] ?? 'bg-slate-100 text-slate-600' }}">{{ $status }}</span>
