<x-admin-layout>
    <div class="p-6 sm:ml-64 bg-gray-50 mt-16 min-h-screen">

        {{-- header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">Akun Admin</h1>
                <p class="text-sm text-gray-500">Superadmin mengatur siapa yang boleh masuk dan sejauh mana aksesnya.</p>
            </div>

            <button data-modal-target="create-account-modal" data-modal-toggle="create-account-modal" type="button"
                class="text-white bg-blue-600 box-border border border-transparent hover:bg-blue-700 shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none focus:ring-4 focus:ring-blue-200 flex items-center justify-center gap-1 cursor-pointer self-start sm:self-auto">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M19 12.998h-6v6h-2v-6H5v-2h6v-6h2v6h6z" />
                </svg>
                <span>Tambah Admin</span>
            </button>
        </div>

        {{-- role reference --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700">
                        Superadmin
                    </span>
                </div>
                <p class="text-sm text-gray-600">
                    Akses penuh: kelola departemen, peserta, absensi, izin, laporan, dan akun admin.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-sky-100 text-sky-700">
                        Admin
                    </span>
                </div>
                <p class="text-sm text-gray-600">
                    Fokus operasional harian: mencatat dan memvalidasi absensi, memutuskan izin, dan melihat laporan.
                    Data peserta dapat diedit dan dihapus, departemen hanya dapat dilihat.
                </p>
            </div>
        </div>

        {{-- filter --}}
        <div class="bg-white rounded-xl w-full shadow-sm p-4 mb-6 border border-gray-100">
            <form action="{{ route('admin.account') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative w-full">
                    <label for="account-search" class="sr-only">Cari nama atau username admin</label>
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="account-search" name="search" value="{{ request('search') }}"
                        class="block w-full pl-10 pr-3 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                        placeholder="Cari nama atau username admin...">
                </div>

                @if (request('search'))
                    <a href="{{ route('admin.account') }}"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                        Reset
                    </a>
                @endif

                <button type="submit"
                    class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-900 transition-colors cursor-pointer">
                    Cari
                </button>
            </form>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-lg mb-4 text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">Dibuat</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700 divide-y divide-gray-100">
                    @forelse ($accounts as $account)
                        @php
                            $isSelf = $account->id === auth('admins')->id();
                            $roleClass = $account->isSuperadmin()
                                ? 'bg-indigo-100 text-indigo-700'
                                : 'bg-sky-100 text-sky-700';
                        @endphp

                        <tr>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $account->name }}
                                @if ($isSelf)
                                    <span class="ms-2 text-xs font-normal text-gray-500">(Anda)</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $account->username }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $roleClass }}">
                                    {{ $account->roleLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ $account->created_at?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-1">
                                    <button type="button"
                                        data-modal-target="edit-account-modal-{{ $account->id }}"
                                        data-modal-toggle="edit-account-modal-{{ $account->id }}"
                                        aria-label="Edit akun {{ $account->name }}"
                                        class="w-9 h-9 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path fill="none" stroke="#145EFC" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2"
                                                d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497zM15 5l4 4" />
                                        </svg>
                                    </button>

                                    @unless ($isSelf)
                                        <button type="button"
                                            data-modal-target="delete-account-modal-{{ $account->id }}"
                                            data-modal-toggle="delete-account-modal-{{ $account->id }}"
                                            aria-label="Hapus akun {{ $account->name }}"
                                            class="w-9 h-9 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <g fill="#DC2626">
                                                    <path fill-rule="evenodd"
                                                        d="M17 5V4a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v1H4a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V7h1a1 1 0 1 0 0-2zm-2-1H9v1h6zm2 3H7v11a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1z"
                                                        clip-rule="evenodd" />
                                                    <path d="M9 9h2v8H9zm4 0h2v8h-2z" />
                                                </g>
                                            </svg>
                                        </button>
                                    @endunless
                                </div>
                            </td>
                        </tr>

                        {{-- edit modal --}}
                        <x-edit-modal id="edit-account-modal-{{ $account->id }}" title="Edit Akun Admin" method="PUT"
                            :action="route('admin.account.update', $account->id)">
                            <x-slot:body>
                                <div>
                                    <label for="name-{{ $account->id }}"
                                        class="block mb-1 text-xs font-semibold text-heading">Nama Lengkap</label>
                                    <input type="text" id="name-{{ $account->id }}" name="name"
                                        value="{{ $account->name }}"
                                        class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2"
                                        required>
                                </div>

                                <div>
                                    <label for="username-{{ $account->id }}"
                                        class="block mb-1 text-xs font-semibold text-heading">Username</label>
                                    <input type="text" id="username-{{ $account->id }}" name="username"
                                        value="{{ $account->username }}"
                                        class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2"
                                        required>
                                </div>

                                <div>
                                    <label for="role-{{ $account->id }}"
                                        class="block mb-1 text-xs font-semibold text-heading">Role</label>
                                    <select id="role-{{ $account->id }}" name="role"
                                        class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2 cursor-pointer">
                                        <option value="admin" @selected($account->role === 'admin')>Admin</option>
                                        <option value="superadmin" @selected($account->role === 'superadmin')>Superadmin</option>
                                    </select>
                                </div>

                                <div class="border-t border-dashed border-default mt-2 pt-3">
                                    <p class="text-xs uppercase tracking-wider font-bold text-gray-500 mb-2">
                                        Ganti Password
                                    </p>
                                </div>

                                <div>
                                    <label for="password-{{ $account->id }}"
                                        class="block mb-1 text-xs font-semibold text-heading">Password Baru</label>
                                    <input type="password" id="password-{{ $account->id }}" name="password"
                                        autocomplete="new-password"
                                        class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2"
                                        placeholder="Kosongkan jika tidak diubah">
                                </div>

                                <div>
                                    <label for="password_confirmation-{{ $account->id }}"
                                        class="block mb-1 text-xs font-semibold text-heading">Ulangi Password</label>
                                    <input type="password" id="password_confirmation-{{ $account->id }}"
                                        name="password_confirmation" autocomplete="new-password"
                                        class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2"
                                        placeholder="Ulangi password baru">
                                </div>
                            </x-slot:body>
                        </x-edit-modal>

                        @unless ($isSelf)
                            <x-delete-modal id="delete-account-modal-{{ $account->id }}"
                                title="Hapus akun {{ $account->name }}?"
                                :action="route('admin.account.destroy', $account->id)">
                                <x-slot:body>
                                    <p>Apakah Anda yakin ingin menghapus akun
                                        <strong>{{ $account->name }}</strong>? Akun ini tidak akan bisa masuk lagi.
                                    </p>
                                </x-slot:body>
                            </x-delete-modal>
                        @endunless
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <p class="text-sm font-medium">Belum ada akun yang cocok</p>
                                <p class="text-xs text-gray-400 mt-1">Ubah kata kunci pencarian atau tambahkan akun baru.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($accounts->hasPages())
                <div class="flex items-center justify-between px-6 py-3 text-sm text-gray-500 border-t border-gray-100">
                    <span>Menampilkan {{ $accounts->firstItem() ?? 0 }}-{{ $accounts->lastItem() ?? 0 }} dari
                        {{ $accounts->total() }} akun</span>

                    <div class="flex gap-1">
                        @if ($accounts->onFirstPage())
                            <span class="px-3 py-1 rounded-md border bg-gray-50 text-gray-300">&lt;</span>
                        @else
                            <a href="{{ $accounts->previousPageUrl() }}"
                                class="px-3 py-1 rounded-md border bg-white hover:bg-gray-50">&lt;</a>
                        @endif

                        @foreach ($accounts->getUrlRange(max(1, $accounts->currentPage() - 1), min($accounts->lastPage(), $accounts->currentPage() + 1)) as $page => $url)
                            @if ($page == $accounts->currentPage())
                                <span class="px-3 py-1 rounded-md bg-blue-600 text-white font-medium">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-3 py-1 rounded-md border bg-white hover:bg-gray-50">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($accounts->hasMorePages())
                            <a href="{{ $accounts->nextPageUrl() }}"
                                class="px-3 py-1 rounded-md border bg-white hover:bg-gray-50">&gt;</a>
                        @else
                            <span class="px-3 py-1 rounded-md border bg-gray-50 text-gray-300">&gt;</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- create modal --}}
    <x-create-modal id="create-account-modal" title="Tambah Akun Admin" method="POST" :action="route('admin.account.store')">
        <x-slot:body>
            <div>
                <label for="new-name" class="block mb-1 text-xs font-semibold text-heading">Nama Lengkap</label>
                <input type="text" id="new-name" name="name"
                    class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2"
                    required>
            </div>

            <div>
                <label for="new-username" class="block mb-1 text-xs font-semibold text-heading">Username</label>
                <input type="text" id="new-username" name="username" autocomplete="off"
                    class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2"
                    required>
            </div>

            <div>
                <label for="new-role" class="block mb-1 text-xs font-semibold text-heading">Role</label>
                <select id="new-role" name="role"
                    class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2 cursor-pointer"
                    required>
                    <option value="admin" selected>Admin</option>
                    <option value="superadmin">Superadmin</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Admin hanya mengelola absensi dan izin, data peserta bersifat lihat.</p>
            </div>

            <div class="border-t border-dashed border-default mt-2 pt-3">
                <p class="text-xs uppercase tracking-wider font-bold text-gray-500">Informasi Login</p>
            </div>

            <div>
                <label for="new-password" class="block mb-1 text-xs font-semibold text-heading">Password</label>
                <input type="password" id="new-password" name="password" autocomplete="new-password"
                    class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2"
                    placeholder="Minimal 8 karakter" required>
            </div>

            <div>
                <label for="new-password-confirmation" class="block mb-1 text-xs font-semibold text-heading">Ulangi
                    Password</label>
                <input type="password" id="new-password-confirmation" name="password_confirmation"
                    autocomplete="new-password"
                    class="w-full bg-neutral-secondary-medium border border-default-medium rounded-md text-sm px-3 py-2"
                    placeholder="Ulangi password" required>
            </div>
        </x-slot:body>
    </x-create-modal>
</x-admin-layout>
