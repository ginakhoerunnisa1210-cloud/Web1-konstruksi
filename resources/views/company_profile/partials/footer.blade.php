<footer class="bg-inverse-surface py-12 text-inverse-on-surface">
    <div class="mx-auto grid max-w-7xl gap-10 px-6 md:grid-cols-3 md:px-10">
        <div>
            <a class="text-xl font-bold text-surface" href="{{ route('home') }}">{{ $companyProfile?->company_name ?: 'RAKIT RUANG' }}</a>
            <p class="mt-4 max-w-sm leading-relaxed text-surface-variant">{{ $companyProfile?->description ?: 'Deskripsi perusahaan belum diisi Admin.' }}</p>
        </div>
        <div>
            <h2 class="font-bold text-surface">Navigasi</h2>
            <ul class="mt-4 grid gap-2 text-surface-variant">
                <li><a class="hover:text-surface" href="{{ route('home') }}">Beranda</a></li>
                <li><a class="hover:text-surface" href="{{ route('company-profile.tentang-kami') }}">Tentang Kami</a></li>
                <li><a class="hover:text-surface" href="{{ route('company-profile.layanan') }}">Layanan</a></li>
                <li><a class="hover:text-surface" href="{{ route('company-profile.portofolio') }}">Portofolio</a></li>
                <li><a class="hover:text-surface" href="{{ route('company-profile.kontak') }}">Kontak</a></li>
            </ul>
        </div>
        <div>
            <h2 class="font-bold text-surface">Kontak</h2>
            <div class="mt-4 grid gap-3 text-surface-variant">
                <p>{{ $companyProfile?->address ?: 'Alamat belum diisi Admin' }}</p>
                <p>{{ $companyProfile?->phone ?: 'Telepon belum diisi Admin' }}</p>
                <p>{{ $companyProfile?->email ?: 'Email belum diisi Admin' }}</p>
                @if ($companyProfile?->whatsapp)
                    <a class="hover:text-surface" href="https://wa.me/{{ preg_replace('/\D+/', '', $companyProfile->whatsapp) }}" target="_blank" rel="noopener noreferrer">WhatsApp: {{ $companyProfile->whatsapp }}</a>
                @else
                    <p>WhatsApp belum diisi Admin</p>
                @endif
            </div>
        </div>
    </div>
    <div class="mx-auto mt-10 flex max-w-7xl flex-col items-center justify-between gap-3 border-t border-surface/20 px-6 pt-6 sm:flex-row md:px-10">
        <p class="text-sm text-surface-variant">© {{ now()->year }} {{ $companyProfile?->company_name ?: 'RAKIT RUANG' }}</p>
        <a class="text-xs text-surface-variant transition-colors hover:text-surface hover:underline" href="{{ route('admin.login') }}">Admin Login</a>
    </div>
</footer>
