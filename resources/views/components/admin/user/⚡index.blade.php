<?php

use App\Models\Role;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Illuminate\Foundation\Testing\WithCachedConfig;

new class extends Component
{
    use WithPagination;
    public $search = '';
    public bool $showModal = false;

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }
    
    #[On('createdUser')]
    #[On('updatedUser')]
    public function refreshUsers()
    {
        // Memicu render ulang setelah data berubah
    }

    #[Computed()]
    public function users()
    {
        return User::query()
        ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
        ->latest()
        ->paginate(6);
    }

};
?>

<div>
    <div class="pagetitle">
        <h1>Data User</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item">Tables</li>
                <li class="breadcrumb-item active">Data</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <div
                            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3">
                            <h5 class="card-title mb-0">User Management</h5>

                            <div class="user-toolbar d-flex align-items-center justify-content-end gap-2 flex-wrap">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    class="user-search form-control form-control-sm" placeholder="Search users..."
                                    style="min-width: 0;">
                                <button wire:click="$dispatch('openModalCreate')"
                                    class="btn btn-primary btn-sm d-flex align-items-center justify-content-center flex-shrink-0"
                                    type="button">
                                    <i class="bi bi-plus-circle me-1"></i> tambah
                                </button>
                            </div>
                        </div>

                        <style>
                            .user-toolbar {
                                width: 100%;
                                max-width: 100%;
                            }

                            .user-search {
                                flex: 1 1 100%;
                                width: 100%;
                            }

                            @media (min-width: 768px) {
                                .user-toolbar {
                                    width: 50%;
                                    max-width: 50%;
                                }

                                .user-search {
                                    flex: 1 1 0;
                                    width: 50%;
                                }
                            }
                        </style>

                        <!-- Table with stripped rows -->
                        <div class="table-responsive">
                            <table class="table datatable mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($this->users as $user)
                                    <tr>
                                        {{-- <td>
                                            <img src="https://ui-avatars.com/api/?name=Budi+User&background=0D8ABC&color=fff&size=64"
                                                alt="Avatar Budi" class="rounded-circle border"
                                                style="width: 42px; height: 42px; object-fit: cover;">
                                        </td> --}}
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->role->name }}</td>
                                        <td>
                                            <div class="d-flex gap-2 align-items-center flex-nowrap">
                                                {{-- Tombol Edit --}}
                                                <button wire:click="$dispatch('openModalEdit', { id: {{ $user->id }}})"
                                                    class="btn btn-sm btn-primary d-inline-flex align-items-center justify-content-center"
                                                    type="button" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                    <span class="d-none d-md-inline ms-1">Edit</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No users found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="mt-3">
                                {{ $this->users->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                        <!-- End Table with stripped rows -->
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Modal Tambah User --}}
    <livewire:admin.user.create />
    <livewire:admin.user.edit />

</div>