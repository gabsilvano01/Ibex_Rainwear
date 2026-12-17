@extends('layouts.app')
@section('content')
@php
    $user = $user ?? auth()->user();
    $isPremium = $user->isPremium();
    $isAgen = $user->isAgen();
    $activeMembership = $isPremium ? $user->activeMembership : null;
    $expiredAt = $activeMembership?->expired_at;
    $remainingDays = $expiredAt ? max(0, now()->diffInDays($expiredAt, false)) : 0;



    $displayName = $user->full_name ?: $user->name;



    $photoUrl = $user->photo



        ? (str_starts_with($user->photo, 'http') ? $user->photo : asset('storage/' . $user->photo))



        : null;



    $orderCount = $user->orders()->count();

    // Akumulasi hanya transaksi yang pembayarannya sudah berhasil.
    // Gunakan grand_total agar biaya pengiriman ikut dihitung.
    $totalSpent = isset($totalSpent)
        ? (float) $totalSpent
        : (float) $user->orders()
            ->where('payment_status', 'paid')
            ->sum('grand_total');



    $statusLabel = $isPremium ? 'Premium Member' : ($isAgen ? 'Mitra' : 'Member');



@endphp







<div class="ibex-account-page">



    <div class="ibex-account-hero">



        <div class="ibex-hero-copy">



            <div class="ibex-breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Dashboard &amp; Profil</span></div>



            <span class="ibex-eyebrow">IBEX RAINWEAR ACCOUNT</span>



            <h1>Dashboard &amp; Profil</h1>



            <p>Selamat datang kembali, {{ $displayName }}. Kelola akun dan aktivitas belanja Anda di sini.</p>



        </div>



        <div class="ibex-hero-art" aria-hidden="true">



            <span class="ibex-art-ring ring-one"></span><span class="ibex-art-ring ring-two"></span>



            <div class="ibex-brand-mark">IBEX<small>RAINWEAR</small></div>



            <div class="ibex-jacket jacket-red"></div><div class="ibex-jacket jacket-dark"></div>



        </div>



    </div>







    @if (session('success'))



        <div class="ibex-alert success">{{ session('success') }}</div>



    @endif



    @if ($errors->any())



        <div class="ibex-alert error"><strong>Ada data yang perlu diperiksa:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>



    @endif







    <div class="ibex-account-layout">



        <aside class="ibex-sidebar">



            <div class="ibex-user-summary">



                @if ($photoUrl)



                    <img src="{{ $photoUrl }}" alt="Foto profil" class="ibex-avatar">



                @else



                    <div class="ibex-avatar avatar-fallback">{{ strtoupper(substr($displayName ?: 'I', 0, 1)) }}</div>



                @endif



                <strong>{{ $displayName }}</strong>



                <span>{{ $user->email }}</span>



                <small class="ibex-role-pill {{ $isPremium ? 'premium' : '' }}">{{ $statusLabel }}</small>



            </div>



            <nav class="ibex-side-nav">



                <a class="active" href="#overview"><i class="fa-solid fa-house"></i> Dashboard &amp; Profil</a>



                <a href="#personal"><i class="fa-regular fa-user"></i> Informasi Pribadi</a>



                <a href="#address"><i class="fa-solid fa-location-dot"></i> Alamat Pengiriman</a>



                <a href="#security"><i class="fa-solid fa-shield-halved"></i> Keamanan Akun</a>



                <a href="{{ route('orders.index') }}"><i class="fa-solid fa-receipt"></i> Pesanan Saya</a>



                <a href="{{ route('wishlist.index') }}"><i class="fa-regular fa-heart"></i> Wishlist</a>



                <a href="{{ route('cart.index') }}"><i class="fa-solid fa-bag-shopping"></i> Keranjang</a>



                <a href="{{ route('home') }}"><i class="fa-solid fa-arrow-left"></i> Kembali Belanja</a>



            </nav>



        </aside>







        <main class="ibex-account-main">



            <section class="ibex-overview" id="overview">



                <div class="ibex-section-heading"><div><span class="ibex-eyebrow">ACCOUNT OVERVIEW</span><h2>Ringkasan Akun</h2><p>Pantau status akun dan aktivitas belanja Anda.</p></div><span class="ibex-status {{ $isPremium ? 'premium' : '' }}">{{ $statusLabel }}</span></div>



                <div class="ibex-stat-grid">



                    <article class="ibex-stat-card"><span class="stat-icon"><i class="fa-solid fa-receipt"></i></span><small>Total Pesanan</small><strong>{{ number_format($orderCount, 0, ',', '.') }}</strong><span>Pesanan tercatat</span></article>



                    <article class="ibex-stat-card">

    <span class="stat-icon">

        <i class="fa-solid fa-wallet"></i>

    </span>

    <small>Total Belanja</small>

    <strong>Rp{{ number_format($totalSpent, 0, ',', '.') }}</strong>

    <span>Akumulasi transaksi berhasil dibayar</span>

</article>



                    <article class="ibex-stat-card">
    <span class="stat-icon">
        <i class="fa-solid fa-percent"></i>
    </span>

    <small>Diskon Akun</small>

    <strong>
        {{ rtrim(
            rtrim(
                number_format(
                    (float) ($user->agent?->discount_percentage ?? 0),
                    2,
                    ',',
                    '.'
                ),
                '0'
            ),
            ','
        ) }}%
    </strong>

    <span>Keuntungan akun</span>
</article>



                    <article class="ibex-stat-card"><span class="stat-icon"><i class="fa-solid fa-medal"></i></span><small>Status Member</small><strong class="stat-status">{{ $isPremium ? 'PREMIUM' : ($isAgen ? 'MITRA' : 'REGULER') }}</strong><span>Status keanggotaan</span></article>



                </div>



            </section>







            @if ($isPremium && $activeMembership)



                <section class="ibex-premium-card">



                    <div class="premium-top"><div><span class="premium-kicker">IBEX EXCLUSIVE</span><h2><i class="fa-solid fa-crown"></i> IBEX PREMIUM</h2><p>Membership Premium Anda sedang aktif. Nikmati keuntungan eksklusif IBEX.</p></div><div class="premium-emblem"><i class="fa-solid fa-crown"></i></div></div>



                    <div class="premium-details">



                        <div><small>Paket Membership</small><strong>{{ $activeMembership->plan }}</strong></div>



                        <div><small>Berlaku Sampai</small><strong>{{ $expiredAt?->format('d M Y') ?? 'Tidak ditentukan' }}</strong></div>



                        <div><small>Sisa Masa Aktif</small><strong>{{ $expiredAt ? $remainingDays . ' Hari' : 'Aktif' }}</strong></div>



                    </div>



                    <div class="premium-benefits"><span><i class="fa-solid fa-check"></i> Harga khusus Premium</span><span><i class="fa-solid fa-check"></i> Akses Cuci Gudang</span><span><i class="fa-solid fa-check"></i> Promo eksklusif</span></div>



                </section>



            @elseif (!$isAgen)



                <section class="ibex-upgrade-card"><div><span class="ibex-eyebrow">LEVEL UP YOUR BENEFITS</span><h2>Jadikan pengalaman belanja lebih hemat.</h2><p>Upgrade ke IBEX Premium untuk menikmati harga khusus dan akses promo eksklusif.</p></div><a href="{{ route('premium.upgrade') }}">Upgrade Premium <i class="fa-solid fa-arrow-right"></i></a></section>



            @endif















            <section class="ibex-panel" id="personal">



                <div class="ibex-panel-heading"><div><h2>Informasi Pribadi</h2><p>Perbarui identitas dan informasi kontak akun Anda.</p></div><span class="panel-number">01</span></div>



                <form id="personal-autosave-form" data-autosave-url="{{ route('profile.autosave') }}" method="POST" enctype="multipart/form-data">



                    @csrf



                    <div class="ibex-photo-row">



                        @if ($photoUrl)<img src="{{ $photoUrl }}" alt="Foto profil" class="ibex-avatar">@else<div class="ibex-avatar avatar-fallback">{{ strtoupper(substr($displayName ?: 'I', 0, 1)) }}</div>@endif



                        <div class="ibex-photo-control"><label for="photo">Foto Profil</label><input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png,.webp"><small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small></div>



                    </div>



                    <div class="ibex-form-grid">



                        <div class="ibex-field"><label for="first_name">Nama Depan</label><input id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" maxlength="100"></div>



                        <div class="ibex-field"><label for="last_name">Nama Belakang</label><input id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" maxlength="100"></div>



                        <div class="ibex-field full"><label for="name">Nama Lengkap <b>*</b></label><input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255"></div>



                        <div class="ibex-field"><label for="email">Email <b>*</b></label><input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255"></div>



                        <div class="ibex-field"><label for="cell_phone">Nomor Telepon</label><input type="tel" id="cell_phone" name="cell_phone" value="{{ old('cell_phone', $user->cell_phone) }}" maxlength="30" placeholder="08xxxxxxxxxx"></div>



                        <div class="ibex-field"><label for="date_of_birth">Tanggal Lahir</label><input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}"></div>



                    </div>



                    <label class="ibex-check"><input type="checkbox" name="advertisement_agreement" value="1" @checked(old('advertisement_agreement', $user->advertisement_agreement))> Saya bersedia menerima informasi promosi dan penawaran IBEX Rainwear.</label>



                    <div class="ibex-autosave-status" role="status" aria-live="polite">Perubahan akan tersimpan otomatis.</div>



                    <div class="ibex-form-actions">



                        <button type="button" class="ibex-primary-button" id="upload-photo-button">Simpan Foto Profil</button>



                    </div>



                </form>



                <form id="photo-upload-form" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" hidden>



                    @csrf



                    @method('PUT')



                    <input type="hidden" name="name" value="{{ $user->name }}">



                    <input type="hidden" name="email" value="{{ $user->email }}">



                    <input type="hidden" name="first_name" value="{{ $user->first_name }}">



                    <input type="hidden" name="last_name" value="{{ $user->last_name }}">



                    <input type="hidden" name="cell_phone" value="{{ $user->cell_phone }}">



                    <input type="hidden" name="advertisement_agreement" value="{{ $user->advertisement_agreement ? 1 : 0 }}">



                    @if($user->date_of_birth)<input type="hidden" name="date_of_birth" value="{{ $user->date_of_birth->format('Y-m-d') }}">@endif



                    <input type="file" name="photo" id="photo-upload-input">



                </form>



            </section>







            <section class="ibex-panel" id="address">



                <div class="ibex-panel-heading"><div><h2>Alamat Pengiriman</h2><p>Pastikan alamat penerima sudah benar untuk kelancaran pengiriman.</p></div><span class="panel-number">02</span></div>



                <form id="address-autosave-form" data-autosave-url="{{ route('profile.autosave') }}" method="POST">



                    @csrf



                    <div class="ibex-form-grid">



                        <div class="ibex-field"><label for="shipping_recipient_name">Nama Penerima</label><input id="shipping_recipient_name" name="shipping_recipient_name" value="{{ old('shipping_recipient_name', $user->shipping_recipient_name) }}" maxlength="255"></div>



                        <div class="ibex-field"><label for="shipping_phone">Nomor Telepon Penerima</label><input type="tel" id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone', $user->shipping_phone) }}" maxlength="30"></div>



                        <div class="ibex-field full"><label for="shipping_address">Alamat Lengkap</label><textarea id="shipping_address" name="shipping_address" rows="3" maxlength="2000" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan/desa">{{ old('shipping_address', $user->shipping_address) }}</textarea></div>



                        <div class="ibex-field">
                            <label for="shipping_province">Provinsi</label>
                            <select id="shipping_province" name="shipping_province">
                                <option value="">Memuat daftar provinsi...</option>
                            </select>
                        </div>

                        <div class="ibex-field">
                            <label for="shipping_city">Kota/Kabupaten</label>
                            <select id="shipping_city" name="shipping_city" disabled>
                                <option value="">Pilih provinsi terlebih dahulu</option>
                            </select>
                        </div>

                        <div class="ibex-field full">
                            <small id="profile-region-status" class="ibex-region-status" role="status" aria-live="polite">
                                Daftar kota/kabupaten akan menyesuaikan provinsi yang dipilih.
                            </small>
                        </div>



                        <div class="ibex-field"><label for="shipping_postal_code">Kode Pos</label><input id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->shipping_postal_code) }}" maxlength="20"></div>



                    </div>



                    <div class="ibex-autosave-status" role="status" aria-live="polite">Perubahan akan tersimpan otomatis.</div>



                </form>



            </section>







            <section class="ibex-panel" id="security">



                <div class="ibex-panel-heading"><div><h2>Keamanan Akun</h2><p>Gunakan password yang kuat dan jangan membagikannya kepada siapa pun.</p></div><span class="panel-number">03</span></div>



                <form action="{{ route('profile.password.update') }}" method="POST">



                    @csrf



                    @method('PUT')



                    <div class="ibex-form-grid">



                        <div class="ibex-field full">
                            <label for="current_password">Password Saat Ini</label>
                            <div class="ibex-password-wrap">
                                <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                                <button type="button" class="ibex-password-toggle" data-toggle-password="current_password" aria-label="Tampilkan password" aria-pressed="false">
                                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="ibex-field">
                            <label for="password">Password Baru</label>
                            <div class="ibex-password-wrap">
                                <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required>
                                <button type="button" class="ibex-password-toggle" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false">
                                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="ibex-field">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <div class="ibex-password-wrap">
                                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                                <button type="button" class="ibex-password-toggle" data-toggle-password="password_confirmation" aria-label="Tampilkan password" aria-pressed="false">
                                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>



                    </div>



                    <div class="ibex-form-actions"><button type="submit" class="ibex-primary-button">Ubah Password</button></div>



                </form>



            </section>



        </main>



    </div>



</div>







<style>



.ibex-account-page{max-width:1380px;margin:auto;padding:30px 24px 76px;color:#202124}.ibex-account-hero{position:relative;isolation:isolate;min-height:190px;display:flex;align-items:center;overflow:hidden;padding:30px 38px;margin-bottom:24px;border:1px solid #e4e7eb;border-radius:16px;background:linear-gradient(110deg,#f7f8fa 0%,#e8edf1 55%,#cbd2d9 100%)}.ibex-hero-copy{position:relative;z-index:2;max-width:650px}.ibex-breadcrumb{display:flex;gap:10px;margin-bottom:15px;font-size:12px;color:#666}.ibex-breadcrumb a{color:#d71920;text-decoration:none}.ibex-eyebrow{font-size:10px;font-weight:800;letter-spacing:2px;color:#d71920}.ibex-account-hero h1{font-size:36px;line-height:1.15;margin:7px 0;color:#151515;font-weight:850}.ibex-account-hero p{margin:0;color:#555;font-size:14px}.ibex-hero-art{position:absolute;right:0;top:0;bottom:0;width:43%;overflow:hidden;background:linear-gradient(120deg,transparent,#aeb8c2)}.ibex-art-ring{position:absolute;border:1px solid #ffffff80;border-radius:50%;transform:rotate(-25deg)}.ring-one{width:390px;height:230px;right:-40px;top:-30px}.ring-two{width:310px;height:190px;right:10px;top:8px}.ibex-brand-mark{position:absolute;right:43%;top:35px;color:#d71920;font-size:27px;font-weight:950;font-style:italic;transform:rotate(-8deg)}.ibex-brand-mark small{display:block;text-align:center;font-size:8px;letter-spacing:3px}.ibex-jacket{position:absolute;bottom:-25px;width:115px;height:145px;border-radius:40px 40px 8px 8px;clip-path:polygon(25% 0,40% 0,50% 9%,60% 0,75% 0,100% 25%,83% 43%,76% 34%,80% 100%,20% 100%,24% 34%,17% 43%,0 25%);filter:drop-shadow(0 8px 8px #0003)}.jacket-red{right:26%;background:linear-gradient(90deg,#8f1019,#ed1c2a 48%,#a10f19);transform:rotate(-5deg)}.jacket-dark{right:4%;background:linear-gradient(90deg,#15191d,#3b4148 48%,#0b0d0f);transform:rotate(5deg)}.ibex-alert{padding:13px 17px;margin:0 0 18px;border-radius:8px;font-size:13px}.ibex-alert.success{background:#eaf8ef;color:#176b36}.ibex-alert.error{background:#fff0f0;color:#a2161c}.ibex-alert ul{margin:7px 0 0;padding-left:20px}.ibex-account-layout{display:grid;grid-template-columns:270px minmax(0,1fr);gap:22px;align-items:start}.ibex-sidebar,.ibex-panel,.ibex-stat-card{background:#fff;border:1px solid #e8eaee;border-radius:13px;box-shadow:0 7px 24px #1419230a}.ibex-sidebar{position:sticky;top:100px;overflow:hidden}.ibex-user-summary{display:flex;flex-direction:column;align-items:center;text-align:center;padding:26px 17px 22px;border-bottom:1px solid #eee}.ibex-avatar{width:76px;height:76px;object-fit:cover;border-radius:50%;border:2px solid #eee}.avatar-fallback{display:flex;align-items:center;justify-content:center;background:#d71920;color:white;font-size:29px;font-weight:800}.ibex-user-summary strong{margin-top:11px;font-size:15px}.ibex-user-summary>span{margin-top:4px;color:#777;font-size:11px;overflow-wrap:anywhere}.ibex-role-pill{margin-top:10px;padding:5px 11px;border-radius:30px;background:#f0f1f3;color:#333;font-size:10px;font-weight:800}.ibex-role-pill.premium{background:#fff0f0;color:#d71920}.ibex-side-nav{padding:11px}.ibex-side-nav a{display:flex;align-items:center;gap:11px;padding:12px 13px;margin:2px 0;border-radius:8px;color:#555;text-decoration:none;font-size:12px;transition:.18s}.ibex-side-nav a i{width:17px;text-align:center}.ibex-side-nav a:hover,.ibex-side-nav a.active{background:#fff0f0;color:#d71920}.ibex-side-nav a.active{font-weight:800}.ibex-account-main{display:grid;gap:18px;min-width:0}.ibex-overview{padding:4px 0 2px}.ibex-section-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:15px}.ibex-section-heading h2{margin:5px 0;font-size:23px;font-weight:850;color:#171717}.ibex-section-heading p{margin:0;color:#777;font-size:12px}.ibex-status{padding:8px 13px;border-radius:30px;background:#f0f1f3;color:#333;font-size:10px;font-weight:800;white-space:nowrap}.ibex-status.premium{background:#d71920;color:#fff}.ibex-stat-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}.ibex-stat-card{padding:17px;min-width:0}.stat-icon{display:flex;align-items:center;justify-content:center;width:34px;height:34px;margin-bottom:13px;border-radius:9px;background:#fff0f0;color:#d71920}.ibex-stat-card small{display:block;color:#777;font-size:11px}.ibex-stat-card strong{display:block;margin:5px 0;font-size:20px;line-height:1.3;color:#181818;overflow-wrap:anywhere}.ibex-stat-card strong.stat-status{font-size:15px}.ibex-stat-card>span:last-child{font-size:10px;color:#999}.ibex-premium-card{padding:23px 25px;border-radius:13px;background:linear-gradient(120deg,#101010,#292929);color:#fff}.premium-top{display:flex;justify-content:space-between;gap:20px}.premium-kicker{font-size:9px;letter-spacing:2px;color:#ff777c;font-weight:800}.premium-top h2{margin:6px 0;font-size:23px;font-weight:850}.premium-top p{margin:0;color:#c9c9c9;font-size:12px}.premium-emblem{display:flex;align-items:center;justify-content:center;flex:0 0 55px;height:55px;border:1px solid #ffffff35;border-radius:50%;color:#f3c86a;font-size:23px}.premium-details{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:20px}.premium-details>div{padding:13px;background:#ffffff0d;border:1px solid #ffffff20;border-radius:8px}.premium-details small{display:block;color:#aaa;font-size:10px;margin-bottom:5px}.premium-details strong{font-size:13px}.premium-benefits{display:flex;flex-wrap:wrap;gap:9px;margin-top:15px}.premium-benefits span{padding:7px 10px;border-radius:6px;background:#fff;color:#222;font-size:10px;font-weight:800}.premium-benefits i{color:#d71920;margin-right:4px}.ibex-upgrade-card{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:20px 23px;border:1px solid #f0c6c8;border-radius:12px;background:#fff6f6}.ibex-upgrade-card h2{margin:5px 0;font-size:18px;font-weight:850}.ibex-upgrade-card p{margin:0;color:#666;font-size:12px}.ibex-upgrade-card>a{flex-shrink:0;padding:11px 15px;border-radius:7px;background:#d71920;color:#fff;text-decoration:none;font-size:11px;font-weight:800}.ibex-clearance-link{display:flex;align-items:center;gap:13px;padding:14px 17px;border:1px solid #eee;border-radius:10px;color:#222;text-decoration:none;background:#fff}.ibex-clearance-link>span{display:flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:9px;background:#fff0f0;color:#d71920}.ibex-clearance-link div{flex:1}.ibex-clearance-link strong,.ibex-clearance-link small{display:block}.ibex-clearance-link strong{font-size:12px}.ibex-clearance-link small{margin-top:3px;color:#888;font-size:10px}.ibex-clearance-link>i{color:#aaa;font-size:12px}.ibex-panel{padding:25px;scroll-margin-top:105px}.ibex-panel-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:21px;padding-bottom:15px;border-bottom:1px solid #eceef1}.ibex-panel-heading h2{margin:0 0 5px;font-size:20px;font-weight:850}.ibex-panel-heading p{margin:0;color:#777;font-size:11px}.panel-number{font-size:25px;font-weight:900;color:#eee}.ibex-photo-row{display:flex;align-items:center;gap:17px;margin-bottom:22px;padding-bottom:20px;border-bottom:1px solid #eee}.ibex-photo-control{display:flex;flex-direction:column;gap:7px}.ibex-photo-control label,.ibex-field label{font-size:12px;font-weight:800;color:#333}.ibex-photo-control input{font-size:12px;max-width:100%}.ibex-photo-control small{font-size:10px;color:#999}.ibex-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.ibex-field{display:flex;flex-direction:column;gap:7px;min-width:0}.ibex-field.full{grid-column:1/-1}.ibex-field label b{color:#d71920}
.ibex-field select{width:100%;box-sizing:border-box;min-height:42px;padding:10px 12px;border:1px solid #d9dde4;border-radius:7px;background:#fff;color:#222;font:inherit;font-size:13px;outline:none}
.ibex-field select:focus{border-color:#d71920;box-shadow:0 0 0 3px #d7192017}
.ibex-field select:disabled{background:#f5f6f7;color:#999;cursor:not-allowed}
.ibex-region-status{display:block;color:#888;font-size:10px;margin-top:-7px}
.ibex-password-wrap{position:relative;display:flex;align-items:center;width:100%}
.ibex-password-wrap input{padding-right:48px}
.ibex-password-toggle{position:absolute;right:7px;top:50%;transform:translateY(-50%);display:flex;align-items:center;justify-content:center;width:34px;height:34px;border:0;border-radius:6px;background:transparent;color:#777;cursor:pointer}
.ibex-password-toggle:hover{background:#f3f3f3;color:#d71920}
.ibex-password-toggle:focus-visible{outline:2px solid #d71920;outline-offset:1px}
.ibex-field input,.ibex-field textarea{width:100%;box-sizing:border-box;min-height:42px;padding:10px 12px;border:1px solid #d9dde4;border-radius:7px;background:#fff;color:#222;font:inherit;font-size:13px;outline:none}.ibex-field textarea{resize:vertical}.ibex-field input:focus,.ibex-field textarea:focus{border-color:#d71920;box-shadow:0 0 0 3px #d7192017}.ibex-check{display:flex;align-items:flex-start;gap:9px;margin-top:17px;padding:11px 13px;border-radius:7px;background:#fff5f5;color:#555;font-size:11px;line-height:1.5}.ibex-check input{margin-top:2px;accent-color:#d71920}.ibex-form-actions{display:flex;justify-content:flex-end;margin-top:20px}.ibex-primary-button{min-height:41px;padding:10px 19px;border:0;border-radius:7px;background:#d71920;color:#fff;font-size:12px;font-weight:800;cursor:pointer;transition:.18s}.ibex-primary-button:hover{background:#b8141b;transform:translateY(-1px)}



@media(max-width:1050px){.ibex-stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.ibex-account-layout{grid-template-columns:235px minmax(0,1fr)}}



@media(max-width:800px){.ibex-account-layout{grid-template-columns:1fr}.ibex-sidebar{position:static}.ibex-side-nav{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.ibex-hero-art{width:38%;opacity:.7}}



@media(max-width:560px){.ibex-account-page{padding:20px 12px 45px}.ibex-account-hero{min-height:150px;padding:20px}.ibex-account-hero h1{font-size:27px}.ibex-account-hero p{max-width:75%;font-size:11px}.ibex-hero-art{width:35%;opacity:.35}.ibex-brand-mark{right:20%;font-size:20px}.ibex-jacket{width:80px;height:110px}.ibex-stat-grid{gap:8px}.ibex-stat-card{padding:12px}.ibex-stat-card strong{font-size:16px}.ibex-stat-card strong.stat-status{font-size:12px}.ibex-section-heading h2{font-size:19px}.ibex-panel{padding:17px}.ibex-form-grid{grid-template-columns:1fr}.ibex-field.full{grid-column:auto}.premium-details{grid-template-columns:1fr}.premium-top{align-items:flex-start}.premium-emblem{flex-basis:42px;height:42px}.ibex-upgrade-card{align-items:flex-start;flex-direction:column}.ibex-upgrade-card>a{width:100%;text-align:center;box-sizing:border-box}.ibex-side-nav{grid-template-columns:1fr 1fr}.ibex-form-actions{display:block}.ibex-primary-button{width:100%}}







.ibex-autosave-status{margin-top:15px;min-height:18px;font-size:11px;color:#777}



.ibex-autosave-status.saving{color:#a66b00}.ibex-autosave-status.saved{color:#168044}.ibex-autosave-status.failed{color:#c41620}



</style>



<script>

document.addEventListener('DOMContentLoaded', () => {

    // Dropdown provinsi dan kota/kabupaten, mengikuti pola wilayah di checkout.
    const provinceSelect = document.getElementById('shipping_province');
    const citySelect = document.getElementById('shipping_city');
    const regionStatus = document.getElementById('profile-region-status');
    const savedProvince = @json(old('shipping_province', $user->shipping_province ?? ''));
    const savedCity = @json(old('shipping_city', $user->shipping_city ?? ''));

    if (provinceSelect && citySelect) {
        let provinceList = [];
        let cityRequestNumber = 0;

        const normalizeRegionName = value => String(value || '')
            .toLocaleLowerCase('id-ID')
            .replace(/^(kabupaten|kota)\s+/i, '')
            .trim();

        const setRegionStatus = message => {
            if (regionStatus) regionStatus.textContent = message;
        };

        const setSelectPlaceholder = (select, label) => {
            select.innerHTML = '';
            const option = document.createElement('option');
            option.value = '';
            option.textContent = label;
            select.appendChild(option);
        };

        const loadCities = async (selectedCity = '') => {
            const provinceName = provinceSelect.value;
            const requestNumber = ++cityRequestNumber;

            citySelect.disabled = true;
            setSelectPlaceholder(
                citySelect,
                provinceName ? 'Memuat kota/kabupaten...' : 'Pilih provinsi terlebih dahulu'
            );

            if (!provinceName) {
                setRegionStatus('Daftar kota/kabupaten akan menyesuaikan provinsi yang dipilih.');
                return;
            }

            const province = provinceList.find(item =>
                normalizeRegionName(item.name) === normalizeRegionName(provinceName)
            );

            if (!province) {
                setSelectPlaceholder(citySelect, 'Provinsi tidak ditemukan');
                setRegionStatus('Provinsi tidak cocok dengan data wilayah. Silakan pilih ulang.');
                return;
            }

            setRegionStatus('Sedang memuat kota/kabupaten di ' + provinceName + '...');

            try {
                const response = await fetch(
                    'https://www.emsifa.com/api-wilayah-indonesia/api/regencies/' +
                    encodeURIComponent(province.id) + '.json'
                );

                if (!response.ok) throw new Error('Gagal mengambil daftar kota/kabupaten.');

                const cities = await response.json();
                if (requestNumber !== cityRequestNumber) return;

                setSelectPlaceholder(citySelect, 'Pilih kota/kabupaten');

                cities.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city.name;
                    option.textContent = city.name;
                    citySelect.appendChild(option);
                });

                const matchedCity = cities.find(city =>
                    normalizeRegionName(city.name) === normalizeRegionName(selectedCity)
                );

                if (matchedCity) citySelect.value = matchedCity.name;

                citySelect.disabled = false;
                setRegionStatus(cities.length + ' pilihan kota/kabupaten tersedia di ' + provinceName + '.');
            } catch (error) {
                if (requestNumber !== cityRequestNumber) return;

                setSelectPlaceholder(citySelect, 'Gagal memuat kota/kabupaten');
                citySelect.disabled = true;
                setRegionStatus('Gagal memuat kota/kabupaten. Periksa koneksi internet lalu pilih ulang provinsi.');
                console.error('Gagal memuat kota/kabupaten:', error);
            }
        };

        const loadProvinces = async () => {
            provinceSelect.disabled = true;
            setSelectPlaceholder(provinceSelect, 'Memuat daftar provinsi...');

            try {
                const response = await fetch(
                    'https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json'
                );

                if (!response.ok) throw new Error('Gagal mengambil daftar provinsi.');

                provinceList = await response.json();
                setSelectPlaceholder(provinceSelect, 'Pilih provinsi');

                provinceList.forEach(province => {
                    const option = document.createElement('option');
                    option.value = province.name;
                    option.textContent = province.name;
                    provinceSelect.appendChild(option);
                });

                provinceSelect.disabled = false;

                const matchedProvince = provinceList.find(item =>
                    normalizeRegionName(item.name) === normalizeRegionName(savedProvince)
                );

                if (matchedProvince) {
                    provinceSelect.value = matchedProvince.name;
                    await loadCities(savedCity);
                } else {
                    await loadCities('');
                    if (savedProvince) {
                        setRegionStatus('Provinsi tersimpan belum cocok dengan daftar wilayah. Silakan pilih ulang.');
                    }
                }
            } catch (error) {
                setSelectPlaceholder(provinceSelect, 'Gagal memuat daftar provinsi');
                provinceSelect.disabled = true;
                setSelectPlaceholder(citySelect, 'Daftar wilayah tidak tersedia');
                citySelect.disabled = true;
                setRegionStatus('Daftar wilayah gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.');
                console.error('Gagal memuat provinsi:', error);
            }
        };

        provinceSelect.addEventListener('change', () => loadCities(''));
        loadProvinces();
    }

    // Tombol mata untuk menampilkan/menyembunyikan setiap field password.
    document.querySelectorAll('[data-toggle-password]').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.togglePassword);
            const icon = button.querySelector('i');

            if (!input) return;

            const shouldShow = input.type === 'password';
            input.type = shouldShow ? 'text' : 'password';
            button.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');
            button.setAttribute('aria-label', shouldShow ? 'Sembunyikan password' : 'Tampilkan password');

            if (icon) {
                icon.classList.toggle('fa-eye', !shouldShow);
                icon.classList.toggle('fa-eye-slash', shouldShow);
            }
        });
    });

    const csrfToken =

        document.querySelector('meta[name="csrf-token"]')?.content ||

        document.querySelector('input[name="\_token"]')?.value;



    document.querySelectorAll('form[data-autosave-url]').forEach((form) => {

        const status = form.querySelector('.ibex-autosave-status');

        const timers = new Map();

        const controllers = new Map();



        if (!status || !csrfToken) {

            if (status) {

                status.textContent = 'Auto-Save belum aktif. Token keamanan tidak ditemukan.';

                status.className = 'ibex-autosave-status failed';

            }

            return;

        }



        const saveField = async (field) => {

            const value = field.type === 'checkbox'

                ? (field.checked ? '1' : '0')

                : field.value;



            const previousController = controllers.get(field.name);

            if (previousController) previousController.abort();



            const controller = new AbortController();

            controllers.set(field.name, controller);



            status.textContent = 'Menyimpan...';

            status.className = 'ibex-autosave-status saving';



            try {

                const response = await fetch(form.dataset.autosaveUrl, {

                    method: 'PATCH',

                    credentials: 'same-origin',

                    headers: {

                        'Content-Type': 'application/json',

                        'Accept': 'application/json',

                        'X-CSRF-TOKEN': csrfToken,

                        'X-Requested-With': 'XMLHttpRequest'

                    },

                    body: JSON.stringify({

                        field: field.name,

                        value: value

                    }),

                    signal: controller.signal

                });



                const data = await response.json().catch(() => ({}));



                if (!response.ok) {

                    const validationMessage = data.errors

                        ? Object.values(data.errors).flat().join(' ')

                        : null;



                    throw new Error(

                        validationMessage || data.message || 'Data gagal disimpan.'

                    );

                }



                status.textContent = '✓ Tersimpan otomatis';

                status.className = 'ibex-autosave-status saved';

            } catch (error) {

                if (error.name === 'AbortError') return;



                status.textContent = 'Gagal menyimpan: ' + error.message;

                status.className = 'ibex-autosave-status failed';

            } finally {

                if (controllers.get(field.name) === controller) {

                    controllers.delete(field.name);

                }

            }

        };



        const scheduleSave = (field, delay = 700) => {

            clearTimeout(timers.get(field.name));

            timers.set(field.name, setTimeout(() => saveField(field), delay));

        };



        form.querySelectorAll(

            'input:not([type="hidden"]):not([type="file"]), textarea, select'

        ).forEach((field) => {

            if (!field.name) return;



            if (field.type === 'checkbox' || field.type === 'radio') {

                field.addEventListener('change', () => scheduleSave(field, 0));

                return;

            }



            field.addEventListener('input', () => scheduleSave(field));

            field.addEventListener('change', () => scheduleSave(field, 0));

            field.addEventListener('blur', () => {

                clearTimeout(timers.get(field.name));

                saveField(field);

            });

        });

    });



    const photoButton = document.getElementById('upload-photo-button');

    const photoSource = document.getElementById('photo');

    const photoTarget = document.getElementById('photo-upload-input');

    const photoForm = document.getElementById('photo-upload-form');



    if (photoButton && photoSource && photoTarget && photoForm) {

        photoButton.addEventListener('click', () => {

            if (!photoSource.files || !photoSource.files.length) {

                alert('Pilih foto profil terlebih dahulu.');

                return;

            }



            const selectedPhoto = photoSource.files[0];

            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];



            if (!allowedTypes.includes(selectedPhoto.type)) {

                alert('Format foto harus JPG, PNG, atau WEBP.');

                return;

            }



            if (selectedPhoto.size > 2 * 1024 * 1024) {

                alert('Ukuran foto maksimal 2 MB.');

                return;

            }



            const personalForm = document.getElementById('personal-autosave-form');



            [

                'name',

                'email',

                'first_name',

                'last_name',

                'cell_phone',

                'advertisement_agreement',

                'date_of_birth'

            ].forEach((key) => {

                const source = personalForm?.elements.namedItem(key);

                const target = photoForm.elements.namedItem(key);



                if (source && target) {

                    target.value = source.type === 'checkbox'

                        ? (source.checked ? '1' : '0')

                        : source.value;

                }

            });



            const transfer = new DataTransfer();

            transfer.items.add(selectedPhoto);

            photoTarget.files = transfer.files;



            photoButton.disabled = true;

            photoButton.textContent = 'Mengunggah...';

            photoForm.submit();

        });

    }

});

</script>



@endsection
