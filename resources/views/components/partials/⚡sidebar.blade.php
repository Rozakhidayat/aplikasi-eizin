<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public function logout()
    {
        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }
};
?>

<div>
    <aside id="sidebar" class="sidebar">

        <ul class="sidebar-nav" id="sidebar-nav">

            <!-- Admin Menu -->
            @if(auth()->user()->role->name === 'Admin')
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/dashboard*') ? '' : 'collapsed' }}"
                    href="{{ route('admin/dashboard') }}" wire:navigate>
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-heading">Menu</li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('users*') ? '' : 'collapsed' }}" href="{{ route('users') }}"
                    wire:navigate>
                    <i class="bi bi-people"></i>
                    <span>Data Users</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/rekap/izin*') ? '' : 'collapsed' }}"
                    href="{{ route('admin/rekap/izin') }}" wire:navigate>
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Rekap Izin</span>
                </a>
            </li>
            @endif

            <!-- Siswa Menu -->
            @if(auth()->user()->role->name === 'Siswa')
            <li class="nav-item">
                <a class="nav-link {{ request()->is('siswa/dashboard*') ? '' : 'collapsed' }}"
                    href="{{ route('siswa/dashboard') }}" wire:navigate>
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-heading">Menu</li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('siswa/izin-masuk*') ? '' : 'collapsed' }}"
                    href="{{ route('siswa/izin-masuk') }}" wire:navigate>
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Izin Masuk</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('siswa/izin-keluar*') ? '' : 'collapsed' }}"
                    href="{{ route('siswa/izin-keluar') }}" wire:navigate>
                    <i class="bi bi-door-open"></i>
                    <span>Izin Keluar</span>
                </a>
            </li>

            <li class="nav-heading">History</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('siswa/history-masuk*') ? '' : 'collapsed' }}"
                    href="{{ route('siswa/history-masuk') }}" wire:navigate>
                    <i class="bi bi-journal-check"></i>
                    <span>Riwayat Izin Masuk</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('siswa/history-keluar*') ? '' : 'collapsed' }}"
                    href="{{ route('siswa/history-keluar') }}" wire:navigate>
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Izin Keluar</span>
                </a>
            </li>
            @endif

            <!-- Wokrstation Menu-->
            @if(auth()->user()->role->name === 'Workstation')
            <li class="nav-item">
                <a class="nav-link {{ request()->is('dashboard/workstation*') ? '' : 'collapsed' }}"
                    href="{{ route('dashboard/workstation') }}" wire:navigate>
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-heading">Menu</li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('workstation/izin-masuk/scan*') ? '' : 'collapsed' }}"
                    href="{{ route('workstation/izin-masuk/scan') }}" wire:navigate>
                    <i class="bi bi-qr-code-scan"></i>
                    <span>Scan Masuk</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('workstation/izin-keluar/scan*') ? '' : 'collapsed' }}"
                    href="{{ route('workstation/izin-keluar/scan') }}" wire:navigate>
                    <i class="bi bi-qr-code-scan"></i>
                    <span>Scan Keluar</span>
                </a>
            </li>
            @endif

            <!-- Wokrstation Guru-->
            @if(auth()->user()->role->name === 'Guru')
            <li class="nav-item">
                <a class="nav-link {{ request()->is('guru/dashboard*') ? '' : 'collapsed' }}"
                    href="{{ route('guru/dashboard') }}" wire:navigate>
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-heading">Menu</li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('approvalIzinKeluar*') ? '' : 'collapsed' }}"
                    href="{{ route('approvalIzinKeluar') }}" wire:navigate>
                    <i class="ri-contract-line"></i>
                    <span>Persetujuan Izin Keluar</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('guru/scan-kembali*') ? '' : 'collapsed' }}"
                    href="{{ route('guru/scan-kembali') }}" wire:navigate>
                    <i class="bi bi-qr-code-scan"></i>
                    <span>Scan Kembali</span>
                </a>
            </li>
            @endif
            <li class="nav-heading">Pages</li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('profile*') ? '' : 'collapsed' }}"
                    href="{{ route('/profile') }}" wire:navigate>
                    <i class="bi bi-person"></i>
                    <span>Profile</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" wire:click.prevent="logout">
                    <i class="ri-logout-circle-r-line"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside><!-- End Sidebar-->

</div>