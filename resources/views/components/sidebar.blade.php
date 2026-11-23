<nav class="fixed top-0 z-50 w-full bg-neutral-primary-soft border-b border-default">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
                <button data-drawer-target="top-bar-sidebar" data-drawer-toggle="top-bar-sidebar"
                    aria-controls="top-bar-sidebar" type="button"
                    class="sm:hidden text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base text-sm p-2 focus:outline-none cursor-pointer">
                    <span class="sr-only">Buka menu navigasi</span>
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="M5 7h14M5 12h14M5 17h10" />
                    </svg>
                </button>

                <div class="flex items-center justify-center gap-3">
                    <div class="w-9 h-10 rounded-xl flex items-center justify-center bg-[#145EFC]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#fff"
                                d="M8 3.5A1.5 1.5 0 0 1 9.5 2h5A1.5 1.5 0 0 1 16 3.5v1A1.5 1.5 0 0 1 14.5 6h-5A1.5 1.5 0 0 1 8 4.5z" />
                            <path fill="#fff" fill-rule="evenodd"
                                d="M6.5 4.037c-1.258.07-2.052.27-2.621.84C3 5.756 3 7.17 3 9.998v6c0 2.829 0 4.243.879 5.122c.878.878 2.293.878 5.121.878h6c2.828 0 4.243 0 5.121-.878c.879-.88.879-2.293.879-5.122v-6c0-2.828 0-4.242-.879-5.121c-.569-.57-1.363-.77-2.621-.84V4.5a3 3 0 0 1-3 3h-5a3 3 0 0 1-3-3zM6.25 10.5A.75.75 0 0 1 7 9.75h10a.75.75 0 0 1 0 1.5H7a.75.75 0 0 1-.75-.75m1 3.5a.75.75 0 0 1 .75-.75h8a.75.75 0 0 1 0 1.5H8a.75.75 0 0 1-.75-.75m1 3.5a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75"
                                clip-rule="evenodd" />
                        </svg>
                    </div>

                    <span class="self-center text-lg text-heading font-semibold whitespace-nowrap">Internlog</span>

                </div>
            </div>

            @php
                $user = Auth::guard('admins')->user();
                $name = $user ? $user->name : 'Guest';
                $initials = $user
                    ? collect(explode(' ', $name))->map(fn($word) => strtoupper(substr($word, 0, 1)))->implode('')
                    : 'G';
            @endphp
            <div class="flex items-center justify-between text-end font-medium gap-5">
                @if ($user)
                    <div>
                        <p>{{ $user->name }}</p>
                        <p class="text-gray-400 font-light">{{ $user->roleLabel() }}</p>
                    </div>

                    <div
                        class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
                        {{ $initials }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</nav>

<aside id="top-bar-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0"
    aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto bg-neutral-primary-soft border-e border-default">
        <a href="/admin/dashboard" class="flex items-center ps-2.5 mb-5 gap-2">
            <div class="w-9 h-10 rounded-xl flex items-center justify-center bg-[#145EFC]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#fff"
                        d="M8 3.5A1.5 1.5 0 0 1 9.5 2h5A1.5 1.5 0 0 1 16 3.5v1A1.5 1.5 0 0 1 14.5 6h-5A1.5 1.5 0 0 1 8 4.5z" />
                    <path fill="#fff" fill-rule="evenodd"
                        d="M6.5 4.037c-1.258.07-2.052.27-2.621.84C3 5.756 3 7.17 3 9.998v6c0 2.829 0 4.243.879 5.122c.878.878 2.293.878 5.121.878h6c2.828 0 4.243 0 5.121-.878c.879-.88.879-2.293.879-5.122v-6c0-2.828 0-4.242-.879-5.121c-.569-.57-1.363-.77-2.621-.84V4.5a3 3 0 0 1-3 3h-5a3 3 0 0 1-3-3zM6.25 10.5A.75.75 0 0 1 7 9.75h10a.75.75 0 0 1 0 1.5H7a.75.75 0 0 1-.75-.75m1 3.5a.75.75 0 0 1 .75-.75h8a.75.75 0 0 1 0 1.5H8a.75.75 0 0 1-.75-.75m1 3.5a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75"
                        clip-rule="evenodd" />
                </svg>
            </div>
            <span class="self-center text-lg text-heading font-semibold whitespace-nowrap">Internlog</span>
        </a>

        @php
            $isDashboard = request()->routeIs('admin.dashboard');
            $navLink = 'flex items-center px-2 py-1.5 rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group';
            $navActive = 'bg-neutral-tertiary text-fg-brand';
            $icon = 'shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand';
        @endphp

        <ul class="space-y-2 font-medium">
            <li class="px-2 pt-2 pb-1">
                <span class="text-[11px] font-semibold tracking-wider text-gray-400 uppercase">
                    Dashboard
                </span>
            </li>

            <li>
                <a href="/admin/dashboard" @if ($isDashboard) aria-current="page" @endif
                    class="{{ $navLink }} {{ $isDashboard ? $navActive : '' }}">
                    <svg class="{{ $icon }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z" />
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z" />
                    </svg>
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>

        </ul>


        {{-- management --}}
        <ul class="space-y-2 font-medium border-t border-default pt-4 mt-4">
            <li class="px-2 pt-2 pb-1">
                <span class="text-[11px] font-semibold tracking-wider text-gray-400 uppercase">
                    manajemen
                </span>
            </li>

            @can_do(\App\Support\Capabilities::DEPARTMENT_VIEW)
                @php $isDepartment = request()->routeIs('admin.department'); @endphp
                <li>
                    <a href="/admin/department" @if ($isDepartment) aria-current="page" @endif
                        class="{{ $navLink }} {{ $isDepartment ? $navActive : '' }}">
                        <svg class="{{ $icon }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 21h18M4 21V7a1 1 0 0 1 1-1h3v15M10 21V3h4v18M14 6h3a1 1 0 0 1 1 1v14" />
                        </svg>

                        <span class="flex-1 ms-3 whitespace-nowrap">Departemen</span>
                    </a>
                </li>
            @end_can_do

            @can_do(\App\Support\Capabilities::INTERN_VIEW)
                @php $isIntern = request()->routeIs('admin.intern'); @endphp
                <li>
                    <a href="/admin/intern" @if ($isIntern) aria-current="page" @endif
                        class="{{ $navLink }} {{ $isIntern ? $navActive : '' }}">
                        <svg class="{{ $icon }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="M16 19h4a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-2m-2.236-4a3 3 0 1 0 0-4M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Data Peserta</span>
                    </a>
                </li>
            @end_can_do

            @can_do(\App\Support\Capabilities::ABSENCE_VIEW)
                @php $isAbsence = request()->routeIs('admin.absence'); @endphp
                <li>
                    <a href="/admin/absence" @if ($isAbsence) aria-current="page" @endif
                        class="{{ $navLink }} {{ $isAbsence ? $navActive : '' }}">
                        <svg class="{{ $icon }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5h6M9 3h6a2 2 0 0 1 2 2v16l-5-3-5 3V5a2 2 0 0 1 2-2Zm3 6v4l2 2" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Absen</span>
                    </a>
                </li>
            @end_can_do

            @can_do(\App\Support\Capabilities::PERMISSION_VIEW)
                @php $isPermission = request()->routeIs('admin.permission*'); @endphp
                <li>
                    <a href="/admin/permission" @if ($isPermission) aria-current="page" @endif
                        class="{{ $navLink }} {{ $isPermission ? $navActive : '' }}">
                        <svg class="{{ $icon }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 13h3.439a.991.991 0 0 1 .908.6 3.978 3.978 0 0 0 7.306 0 .99.99 0 0 1 .908-.6H20M4 13v6a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-6M4 13l2-9h12l2 9M9 7h6m-7 3h8" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Izin</span>
                        @if ($permissionPendingCount > 0)
                            <span
                                class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 ms-2 text-2xs font-bold text-red-600 bg-red-100 border border-red-200 rounded-full animate-pulse">
                                {{ $permissionPendingCount }}
                            </span>
                        @endif
                    </a>
                </li>
            @end_can_do

            @can_do(\App\Support\Capabilities::REPORT_VIEW)
                @php $isReport = request()->routeIs('admin.report'); @endphp
                <li>
                    <a href="/admin/report" @if ($isReport) aria-current="page" @endif
                        class="{{ $navLink }} {{ $isReport ? $navActive : '' }}">
                        <svg class="{{ $icon }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 17v-4m4 4V7m4 10v-6M5 21h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Laporan</span>
                    </a>
                </li>
            @end_can_do

        </ul>

        {{-- settings --}}
        <ul class="space-y-2 font-medium border-t border-default pt-4 mt-4">

            <li class="px-2 pt-2 pb-1">
                <span class="text-[11px] font-semibold tracking-wider text-gray-400 uppercase">
                    pengaturan
                </span>
            </li>

            @can_do(\App\Support\Capabilities::ADMIN_MANAGE)
                @php $isAccount = request()->routeIs('admin.account*'); @endphp
                <li>
                    <a href="/admin/account" @if ($isAccount) aria-current="page" @endif
                        class="{{ $navLink }} {{ $isAccount ? $navActive : '' }}">
                        <svg class="{{ $icon }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 19a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1Zm4-2a2 2 0 0 0-2-2m2 2v1a1 1 0 0 1-1 1h-1M13 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm4 3a2 2 0 1 0 0-4" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Akun Admin</span>
                    </a>
                </li>
            @end_can_do

            <li>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="group flex w-full items-center px-3 py-2 text-sm font-medium text-red-600 rounded-lg hover:bg-red-500 hover:text-white transition-all duration-200 cursor-pointer">
                        <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-1"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                        </svg>
                        <span class="ms-3">Keluar Aplikasi</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>

