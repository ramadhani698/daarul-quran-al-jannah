{{-- Sidebar --}}
<aside
    class="fixed inset-y-0 left-0 z-40 lg:static lg:z-auto flex flex-col w-80 shrink-0 h-full bg-white border-r border-gray-100 shadow-sm overflow-y-auto"
    x-show="sidebarOpen"
    x-transition:enter="transition-transform duration-200"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition-transform duration-200"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
>
    {{-- Logo --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center">
            <img src="{{ asset('images/logo-daqu.png') }}" alt="Logo Pesantren Daarul Qur'an" class="h-9 w-auto object-contain">
        </a>
        <div class="flex items-center gap-1.5">
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-primary-50 text-primary-700 tracking-wide uppercase">Admin</span>
            <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100" aria-label="Tutup navigasi">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 px-3 py-4 space-y-5">

        {{-- MAIN --}}
        <div>
            <p class="px-2 mb-1 text-[10px] font-semibold tracking-widest text-gray-500 uppercase">Main</p>
            <ul class="space-y-0.5">
                <li>
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('dashboard') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-layout-dashboard class="w-4 h-4 shrink-0" />
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ url('/') }}" target="_blank"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50">
                        <x-lucide-globe class="w-4 h-4 shrink-0" />
                        Lihat Website
                        <x-lucide-arrow-up-right class="w-3 h-3 ml-auto text-gray-400" />
                    </a>
                </li>
            </ul>
        </div>

        {{-- KONTEN HOMEPAGE --}}
        <div>
            <p class="px-2 mb-1 text-[10px] font-semibold tracking-widest text-gray-500 uppercase">Konten Homepage</p>
            <ul class="space-y-0.5">
                <li>
                    <a href="{{ route('admin.carousel.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.carousel.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-image class="w-4 h-4 shrink-0" />
                        Carousel
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.benefit.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.benefit.*') || request()->routeIs('admin.benefit-image.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-star class="w-4 h-4 shrink-0" />
                        Benefit
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.stats.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.stats.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-bar-chart-2 class="w-4 h-4 shrink-0" />
                        Statistik
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.character-section.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.character-section.*') || request()->routeIs('admin.character-carousel.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-shield class="w-4 h-4 shrink-0" />
                        Karakter Santri
                    </a>
                </li>
            </ul>
        </div>

        {{-- PROFIL PESANTREN --}}
        <div>
            <p class="px-2 mb-1 text-[10px] font-semibold tracking-widest text-gray-500 uppercase">Profil Pesantren</p>
            <ul class="space-y-0.5">
                <li>
                    <a href="{{ route('admin.sejarah.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.sejarah.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-scroll-text class="w-4 h-4 shrink-0" />
                        Sejarah
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.curiculum-section.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.curiculum-section.*') || request()->routeIs('admin.curiculum-item.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-book class="w-4 h-4 shrink-0" />
                        Kurikulum
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.extracurriculars.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.extracurriculars.*') || request()->routeIs('admin.extracurricular-categories.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-activity class="w-4 h-4 shrink-0" />
                        Ekstrakurikuler
                    </a>
                </li>
            </ul>
        </div>

        {{-- RECORDS --}}
        <div>
            <p class="px-2 mb-1 text-[10px] font-semibold tracking-widest text-gray-500 uppercase">Records</p>
            <ul class="space-y-0.5">
                <li>
                    <a href="{{ route('admin.berita.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.berita.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-newspaper class="w-4 h-4 shrink-0" />
                        Berita
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.galeri.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.galeri.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-images class="w-4 h-4 shrink-0" />
                        Galeri
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.produk.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.produk.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-shopping-bag class="w-4 h-4 shrink-0" />
                        Produk
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.info-santri.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.info-santri.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-users class="w-4 h-4 shrink-0" />
                        Info Santri
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.alumni.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.alumni.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-user-check class="w-4 h-4 shrink-0" />
                        Alumni
                    </a>
                </li>

                {{-- Info Akademik (collapsible) --}}
                @php $infoAkademikActive = request()->routeIs('admin.info-akademik.*'); @endphp
                <li x-data="{ open: {{ $infoAkademikActive ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                                   {{ $infoAkademikActive ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-graduation-cap class="w-4 h-4 shrink-0" />
                        Info Akademik
                        <span class="ml-auto transition-transform duration-200" :class="open ? 'rotate-90' : ''">
                            <x-lucide-chevron-right class="w-3 h-3" />
                        </span>
                    </button>
                    <ul x-show="open" x-collapse class="mt-0.5 ml-4 pl-3 border-l border-gray-100 space-y-0.5">
                        <li>
                            <a href="{{ route('admin.info-akademik.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.info-akademik.index') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Overview
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.info-akademik.jadwal-harian.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.info-akademik.jadwal-harian.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Jadwal Harian
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.info-akademik.kurikulum.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.info-akademik.kurikulum.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Kurikulum
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.info-akademik.evaluasi.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.info-akademik.evaluasi.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Evaluasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.info-akademik.prestasi.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.info-akademik.prestasi.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Prestasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.info-akademik.agenda.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.info-akademik.agenda.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Agenda
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Organisasi Santri (collapsible) --}}
                @php $orgActive = request()->routeIs('admin.organisasi-santri.*'); @endphp
                <li x-data="{ open: {{ $orgActive ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                                   {{ $orgActive ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-network class="w-4 h-4 shrink-0" />
                        Organisasi Santri
                        <span class="ml-auto transition-transform duration-200" :class="open ? 'rotate-90' : ''">
                            <x-lucide-chevron-right class="w-3 h-3" />
                        </span>
                    </button>
                    <ul x-show="open" x-collapse class="mt-0.5 ml-4 pl-3 border-l border-gray-100 space-y-0.5">
                        <li>
                            <a href="{{ route('admin.organisasi-santri.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.organisasi-santri.index') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Overview
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.organisasi-santri.ostdaqu.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.organisasi-santri.ostdaqu.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                OSTDAQU
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.organisasi-santri.mudabbir.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.organisasi-santri.mudabbir.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Mudabbir
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.organisasi-santri.ketua-kelas.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.organisasi-santri.ketua-kelas.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Ketua Kelas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.organisasi-santri.ketua-asrama.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.organisasi-santri.ketua-asrama.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Ketua Asrama
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Pendaftaran --}}
                <li>
                    <a href="{{ route('admin.pendaftaran.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('admin.pendaftaran.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-user-plus class="w-4 h-4 shrink-0" />
                        Pendaftaran
                    </a>
                </li>

                {{-- Donasi (collapsible) --}}
                @php
                    $donasiActive =
                        request()->routeIs('admin.carousel-donasi.*') ||
                        request()->routeIs('admin.kategori-donasi.*') ||
                        request()->routeIs('admin.program-donasi.*') ||
                        request()->routeIs('admin.donasi.*');
                @endphp
                <li x-data="{ open: {{ $donasiActive ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                            class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                                   {{ $donasiActive ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-heart-handshake class="w-4 h-4 shrink-0" />
                        Donasi
                        <span class="ml-auto transition-transform duration-200" :class="open ? 'rotate-90' : ''">
                            <x-lucide-chevron-right class="w-3 h-3" />
                        </span>
                    </button>
                    <ul x-show="open" x-collapse class="mt-0.5 ml-4 pl-3 border-l border-gray-100 space-y-0.5">
                        <li>
                            <a href="{{ route('admin.carousel-donasi.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.carousel-donasi.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Carousel Donasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.kategori-donasi.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.kategori-donasi.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Kategori Donasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.program-donasi.index') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.program-donasi.*') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Program Donasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.donasi.program') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.donasi.program') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Donasi Program
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.donasi.non-program') }}"
                               class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium
                                      {{ request()->routeIs('admin.donasi.non-program') ? 'text-primary-700' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
                                Donasi Umum
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>

        {{-- AKUN --}}
        <div>
            <p class="px-2 mb-1 text-[10px] font-semibold tracking-widest text-gray-500 uppercase">Akun</p>
            <ul class="space-y-0.5">
                <li>
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium
                              {{ request()->routeIs('profile.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <x-lucide-settings class="w-4 h-4 shrink-0" />
                        Pengaturan Profil
                    </a>
                </li>
            </ul>
        </div>

    </nav>

    {{-- Profile card --}}
    <div class="px-3 py-4 border-t border-gray-100 shrink-0">
        <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gray-50">
            <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                {{ strtoupper(substr((auth()->user() ? auth()->user()->name : 'A'), 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-800 truncate">{{ (auth()->user() ? auth()->user()->name : 'Admin') }}</p>
                <p class="text-xs text-gray-500 truncate">{{ (auth()->user() ? auth()->user()->email : '') }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Logout" class="text-gray-400 hover:text-red-500 transition-colors">
                    <x-lucide-log-out class="w-4 h-4" />
                </button>
            </form>
        </div>
    </div>

</aside>
