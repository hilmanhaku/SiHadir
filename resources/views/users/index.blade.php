@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
<section class="grid gap-5 lg:grid-cols-3">
    <div class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="mb-4 text-lg font-extrabold">Tambah akun</h2>
        <form method="post" action="{{ route('users.store') }}" class="space-y-3">@csrf
            <label class="block text-sm font-medium">Nama<input name="name" required class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <label class="block text-sm font-medium">Email<input type="email" name="email" required class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <label class="block text-sm font-medium">Role<select name="role" class="mt-1 w-full rounded-xl border px-3 py-2"><option value="guru">Guru</option><option value="admin">Admin</option><option value="siswa">Siswa</option></select></label>
            <label class="block text-sm font-medium">Siswa terkait<select name="student_id" class="mt-1 w-full rounded-xl border px-3 py-2"><option value="">Pilih siswa (wajib untuk role siswa)</option>@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->nis }} · {{ $student->name }}</option>@endforeach</select></label>
            <label class="block text-sm font-medium">Kata sandi sementara<input type="password" name="password" minlength="8" required class="mt-1 w-full rounded-xl border px-3 py-2"></label>
            <button class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-bold text-white">Buat akun</button>
        </form>
    </div>
    <div class="space-y-3 lg:col-span-2">
        @foreach($users as $user)
        <details class="rounded-2xl border border-slate-200 bg-white p-4">
            <summary class="flex cursor-pointer list-none items-center justify-between"><div class="font-bold">{{ $user->name }} <span class="ml-2 rounded-full bg-slate-100 px-2 py-1 text-[10px] uppercase">{{ $user->role }}</span><div class="mt-1 text-xs font-normal text-slate-500">{{ $user->email }}</div></div><i class="fa-solid fa-pen text-sm text-slate-400"></i></summary>
            <form method="post" action="{{ route('users.update', $user) }}" class="mt-4 grid gap-3 border-t pt-4 sm:grid-cols-2">@csrf @method('put')
                <input name="name" value="{{ $user->name }}" required class="rounded-xl border px-3 py-2 text-sm"><input name="email" type="email" value="{{ $user->email }}" required class="rounded-xl border px-3 py-2 text-sm">
                <select name="role" class="rounded-xl border px-3 py-2 text-sm"><option value="guru" @selected($user->role === 'guru')>Guru</option><option value="admin" @selected($user->role === 'admin')>Admin</option><option value="siswa" @selected($user->role === 'siswa')>Siswa</option></select>
                <select name="student_id" class="rounded-xl border px-3 py-2 text-sm"><option value="">Tidak terhubung siswa</option>@foreach($students as $student)<option value="{{ $student->id }}" @selected($user->student_id == $student->id)>{{ $student->nis }} · {{ $student->name }}</option>@endforeach</select>
                <input type="password" name="password" minlength="8" placeholder="Kata sandi baru (opsional)" class="rounded-xl border px-3 py-2 text-sm">
                <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white">Simpan perubahan</button>
                @if(!$user->is(auth()->user()))<button form="delete-user-{{ $user->id }}" class="rounded-xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-600">Hapus akun</button>@endif
            </form>
            @if(!$user->is(auth()->user()))<form id="delete-user-{{ $user->id }}" method="post" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('delete')</form>@endif
        </details>
        @endforeach
    </div>
</section>
<section class="rounded-2xl border border-slate-200 bg-white p-5">
    <div class="flex items-center justify-between">
        <div><h2 class="text-lg font-extrabold">Registrasi &amp; Reset Password</h2><p class="mt-1 text-xs text-slate-500">Validasi registrasi siswa atau proses permintaan reset password.</p></div>
        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">{{ $accountRequests->where('status', 'pending')->count() }} menunggu</span>
    </div>
    <div class="mt-4 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-3 py-3">Jenis</th><th class="px-3 py-3">Pemohon</th><th class="px-3 py-3">NIS / Catatan</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Aksi</th></tr></thead>
            <tbody class="divide-y">
            @forelse($accountRequests as $request)
                <tr>
                    <td class="px-3 py-3">{{ $request->type === 'account' ? 'Registrasi siswa' : 'Reset password' }}</td>
                    <td class="px-3 py-3 font-semibold">{{ $request->name ?: '-' }}<div class="text-xs font-normal text-slate-500">{{ $request->email }}</div></td>
                    <td class="px-3 py-3">{{ $request->nis ?: '-' }}<div class="max-w-xs text-xs text-slate-500">{{ $request->note ?: '-' }}</div></td>
                    <td class="px-3 py-3">
                        @php($statusLabels = ['pending' => ['Menunggu', 'bg-amber-100 text-amber-700'], 'approved' => ['Disetujui', 'bg-emerald-100 text-emerald-700'], 'rejected' => ['Ditolak', 'bg-rose-100 text-rose-700'], 'processed' => ['Diproses', 'bg-blue-100 text-blue-700']])
                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $statusLabels[$request->status][1] }}">{{ $statusLabels[$request->status][0] }}</span>
                    </td>
                    <td class="px-3 py-3">
                        @if($request->type === 'account' && $request->status === 'pending')
                            <div class="flex gap-2">
                                <form method="post" action="{{ route('account-requests.update', $request) }}">@csrf @method('patch')<input type="hidden" name="action" value="approve"><button class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white">Setujui</button></form>
                                <form method="post" action="{{ route('account-requests.update', $request) }}">@csrf @method('patch')<input type="hidden" name="action" value="reject"><button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700">Tolak</button></form>
                            </div>
                        @elseif($request->type === 'password_reset' && $request->status === 'pending')
                            <form method="post" action="{{ route('account-requests.update', $request) }}">@csrf @method('patch')<input type="hidden" name="action" value="process"><button class="rounded-lg border px-3 py-2 text-xs font-bold">Tandai diproses</button></form>
                        @else
                            <form method="post" action="{{ route('account-requests.update', $request) }}">@csrf @method('patch')<input type="hidden" name="action" value="restore"><button class="rounded-lg border px-3 py-2 text-xs font-bold">Kembalikan</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-3 py-8 text-center text-slate-500">Belum ada permintaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
