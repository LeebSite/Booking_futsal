@extends(auth()->user()->role === 'admin' ? 'admin.admin_layout' : (auth()->user()->role === 'superadmin' ? 'Superadmin.superadmin_layout' : 'customer.customer_layout'))

@section('title', 'Profil Saya')
@section('header', 'Profil Saya')

@section('content')
<div class="container mx-auto p-5">
    <h1 class="text-2xl font-bold mb-6">Profil Saya</h1>

    <div class="bg-vault-surface border border-vault-border shadow-lg rounded-lg p-8 max-w-xl">
        <p class="text-vault-text mb-2"><strong>Nama:</strong> {{ $user->nama }}</p>
        <p class="text-vault-text mb-2"><strong>Username:</strong> {{ $user->username }}</p>
        <p class="text-vault-text mb-2"><strong>Email:</strong> {{ $user->email }}</p>
        <p class="text-vault-text mb-2"><strong>Role:</strong> {{ $user->role }}</p>
        <p class="text-vault-text mb-2"><strong>No. HP:</strong> {{ $user->no_hp ?? '-' }}</p>
        <p class="text-vault-text mb-2"><strong>Tanggal Lahir:</strong> {{ $user->tanggal_lahir ? $user->tanggal_lahir->format('d M Y') : '-' }}</p>
        <p class="text-vault-text mb-2"><strong>Terdaftar:</strong> {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</p>
    </div>
</div>
@endsection
