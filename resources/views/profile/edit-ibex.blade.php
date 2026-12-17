@extends('layouts.app')

@section('content')
@php
    $profilePhoto = $user->photo
        ? (str_starts_with($user->photo, 'http') ? $user->photo : asset('storage/' . $user->photo))
        : null;
@endphp

<div class="ibex-profile-page">
    <div class="ibex-profile-hero">
        <div class="ibex-profile-hero-content">
            <div class="ibex-profile-breadcrumb"><i class="fa-solid fa-house"></i><span>Home</span><i class="fa-solid fa-chevron-right"></i><span>My Profile</span></div>
            <span class="ibex-profile-eyebrow">IBEX RAINWEAR ACCOUNT</span>
            <h1>My Profile</h1>
            <p>Kelola informasi pribadi, alamat pengiriman, dan keamanan akun Anda.</p>
        </div>
        <div class="ibex-profile-hero-art" aria-hidden="true">
            <span class="ibex-hero-orbit orbit-one"></span><span class="ibex-hero-orbit orbit-two"></span>
            <div class="ibex-hero-mark"><span>IBEX</span><small>RAINWEAR</small></div>
            <div class="ibex-hero-jacket jacket-red"></div><div class="ibex-hero-jacket jacket-black"></div>
        </div>
    </div>

    @if (session('success'))
        <div class="ibex-profile-alert success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="ibex-profile-alert error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ibex-profile-layout">
        <aside class="ibex-profile-sidebar">
            <div class="ibex-profile-user">
                @if ($profilePhoto)
                    <img src="{{ $profilePhoto }}" alt="Foto profil" class="ibex-profile-avatar">
                @else
                    <div class="ibex-profile-avatar ibex-profile-avatar-fallback">
                        {{ strtoupper(substr($user->name ?: 'I', 0, 1)) }}
                    </div>
                @endif
                <strong>{{ $user->name }}</strong>
                <span>{{ $user->email }}</span>
                <small>{{ ucwords(str_replace('_', ' ', $user->getCustomerCategory())) }}</small>
            </div>

            <nav class="ibex-profile-nav">
                <a href="#personal" class="active"><i class="fa-regular fa-user"></i> Informasi Pribadi</a>
                <a href="#address"><i class="fa-solid fa-location-dot"></i> Alamat Pengiriman</a>
                <a href="#security"><i class="fa-solid fa-shield-halved"></i> Keamanan Akun</a>
                <a href="{{ route('wishlist.index') }}"><i class="fa-regular fa-heart"></i> Wishlist</a>
                <a href="{{ route('cart.index') }}"><i class="fa-solid fa-bag-shopping"></i> Keranjang</a>
            </nav>
        </aside>

        <main class="ibex-profile-main">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <section class="ibex-profile-card" id="personal">
                    <div class="ibex-profile-card-heading">
                        <div>
                            <h2>Informasi Pribadi</h2>
                            <p>Pastikan informasi kontak Anda selalu terbaru.</p>
                        </div>
                    </div>

                    <div class="ibex-profile-photo-row">
                        @if ($profilePhoto)
                            <img src="{{ $profilePhoto }}" alt="Foto profil" class="ibex-profile-avatar">
                        @else
                            <div class="ibex-profile-avatar ibex-profile-avatar-fallback">
                                {{ strtoupper(substr($user->name ?: 'I', 0, 1)) }}
                            </div>
                        @endif
                        <div class="ibex-profile-photo-input">
                            <label for="photo">Foto profil</label>
                            <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png,.webp">
                            <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        </div>
                    </div>

                    <div class="ibex-profile-fields">
                        <div class="ibex-profile-field">
                            <label for="first_name">Nama depan</label>
                            <input id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" maxlength="100">
                        </div>
                        <div class="ibex-profile-field">
                            <label for="last_name">Nama belakang</label>
                            <input id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" maxlength="100">
                        </div>
                        <div class="ibex-profile-field full">
                            <label for="name">Nama lengkap <span>*</span></label>
                            <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255">
                            <small>Nama lengkap dipakai sebagai nama tampilan akun.</small>
                        </div>
                        <div class="ibex-profile-field">
                            <label for="email">Email <span>*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255">
                        </div>
                        <div class="ibex-profile-field">
                            <label for="cell_phone">Nomor telepon</label>
                            <input type="tel" id="cell_phone" name="cell_phone" value="{{ old('cell_phone', $user->cell_phone) }}" maxlength="30" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="ibex-profile-field">
                            <label for="date_of_birth">Tanggal lahir</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <label class="ibex-profile-checkbox">
                        <input type="checkbox" name="advertisement_agreement" value="1" @checked(old('advertisement_agreement', $user->advertisement_agreement))>
                        Saya bersedia menerima informasi promosi dan penawaran IBEX Rainwear.
                    </label>

                    <div class="ibex-profile-actions">
                        <button type="submit" class="ibex-profile-button">Simpan Informasi</button>
                    </div>
                </section>

                <section class="ibex-profile-card" id="address">
                    <div class="ibex-profile-card-heading">
                        <div>
                            <h2>Alamat Pengiriman</h2>
                            <p>Alamat ini dapat digunakan sebagai referensi pengiriman pesanan.</p>
                        </div>
                    </div>

                    <div class="ibex-profile-fields">
                        <div class="ibex-profile-field">
                            <label for="shipping_recipient_name">Nama penerima</label>
                            <input id="shipping_recipient_name" name="shipping_recipient_name" value="{{ old('shipping_recipient_name', $user->shipping_recipient_name) }}" maxlength="255">
                        </div>
                        <div class="ibex-profile-field">
                            <label for="shipping_phone">Nomor telepon penerima</label>
                            <input type="tel" id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone', $user->shipping_phone) }}" maxlength="30">
                        </div>
                        <div class="ibex-profile-field full">
                            <label for="shipping_address">Alamat lengkap</label>
                            <textarea id="shipping_address" name="shipping_address" rows="3" maxlength="2000" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan/desa">{{ old('shipping_address', $user->shipping_address) }}</textarea>
                        </div>
                        <div class="ibex-profile-field">
                            <label for="shipping_province">Provinsi</label>
                            <input id="shipping_province" name="shipping_province" value="{{ old('shipping_province', $user->shipping_province) }}" maxlength="120">
                        </div>
                        <div class="ibex-profile-field">
                            <label for="shipping_city">Kota/Kabupaten</label>
                            <input id="shipping_city" name="shipping_city" value="{{ old('shipping_city', $user->shipping_city) }}" maxlength="120">
                        </div>
                        <div class="ibex-profile-field">
                            <label for="shipping_postal_code">Kode pos</label>
                            <input id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->shipping_postal_code) }}" maxlength="20">
                        </div>
                    </div>

                    <div class="ibex-profile-actions">
                        <button type="submit" class="ibex-profile-button">Simpan Alamat</button>
                    </div>
                </section>
            </form>

            <section class="ibex-profile-card" id="security">
                <div class="ibex-profile-card-heading">
                    <div>
                        <h2>Keamanan Akun</h2>
                        <p>Gunakan password yang kuat dan jangan membagikannya kepada siapa pun.</p>
                    </div>
                </div>

                <form action="{{ route('profile.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="ibex-profile-fields">
                        <div class="ibex-profile-field full">
                            <label for="current_password">Password saat ini</label>
                            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                        </div>
                        <div class="ibex-profile-field">
                            <label for="password">Password baru</label>
                            <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required>
                        </div>
                        <div class="ibex-profile-field">
                            <label for="password_confirmation">Konfirmasi password baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                        </div>
                    </div>

                    <div class="ibex-profile-actions">
                        <button type="submit" class="ibex-profile-button">Ubah Password</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</div>

<style>
    .ibex-profile-page{max-width:1240px;margin:0 auto;padding:48px 24px 80px;color:#202020}
    .ibex-profile-heading{margin-bottom:28px}
    .ibex-profile-eyebrow{color:#d71920;font-size:11px;font-weight:800;letter-spacing:2px}
    .ibex-profile-heading h1{margin:8px 0;font-size:clamp(30px,4vw,40px);font-weight:800}
    .ibex-profile-heading p,.ibex-profile-card-heading p{margin:0;color:#777;line-height:1.7}
    .ibex-profile-layout{display:grid;grid-template-columns:270px minmax(0,1fr);gap:24px;align-items:start}
    .ibex-profile-sidebar,.ibex-profile-card{background:#fff;border:1px solid #e9e9e9;border-radius:14px;box-shadow:0 5px 20px rgba(0,0,0,.035)}
    .ibex-profile-sidebar{overflow:hidden;position:sticky;top:100px}
    .ibex-profile-user{display:flex;flex-direction:column;align-items:center;text-align:center;padding:28px 18px;border-bottom:1px solid #eee}
    .ibex-profile-user strong{margin-top:12px;font-size:16px}
    .ibex-profile-user span{margin-top:4px;color:#777;font-size:12px;overflow-wrap:anywhere}
    .ibex-profile-user small{margin-top:10px;padding:5px 10px;background:#fff0f0;color:#d71920;border-radius:30px;font-weight:700}
    .ibex-profile-avatar{width:76px;height:76px;object-fit:cover;border-radius:50%;border:2px solid #f1f1f1}
    .ibex-profile-avatar-fallback{display:flex;align-items:center;justify-content:center;background:#d71920;color:#fff;font-size:30px;font-weight:800}
    .ibex-profile-nav{padding:10px}
    .ibex-profile-nav a{display:flex;align-items:center;gap:12px;padding:12px;border-radius:8px;color:#555;text-decoration:none;font-size:13px;margin:2px 0}
    .ibex-profile-nav a:hover,.ibex-profile-nav a.active{background:#fff0f0;color:#d71920}
    .ibex-profile-main{display:grid;gap:22px;min-width:0}
    .ibex-profile-card{padding:28px;scroll-margin-top:100px}
    .ibex-profile-card-heading{margin-bottom:24px}
    .ibex-profile-card-heading h2{font-size:21px;margin:0 0 7px;font-weight:800}
    .ibex-profile-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
    .ibex-profile-field{display:flex;flex-direction:column;gap:8px;min-width:0}
    .ibex-profile-field.full{grid-column:1/-1}
    .ibex-profile-field label,.ibex-profile-photo-input label{font-size:13px;font-weight:700;color:#333}
    .ibex-profile-field label span{color:#d71920}
    .ibex-profile-field input,.ibex-profile-field textarea{width:100%;box-sizing:border-box;padding:12px 13px;border:1px solid #d9dce2;border-radius:7px;background:#fff;color:#222;font:inherit;font-size:14px;outline:none}
    .ibex-profile-field input:focus,.ibex-profile-field textarea:focus{border-color:#d71920;box-shadow:0 0 0 3px rgba(215,25,32,.08)}
    .ibex-profile-field small,.ibex-profile-photo-input small{color:#888;font-size:11px}
    .ibex-profile-photo-row{display:flex;align-items:center;gap:18px;margin-bottom:24px;padding-bottom:24px;border-bottom:1px solid #eee}
    .ibex-profile-photo-input{display:flex;flex-direction:column;gap:8px;min-width:0}
    .ibex-profile-checkbox{display:flex;align-items:flex-start;gap:10px;margin-top:20px;color:#666;font-size:12px;line-height:1.6}
    .ibex-profile-checkbox input{margin-top:3px;accent-color:#d71920}
    .ibex-profile-actions{display:flex;justify-content:flex-end;margin-top:24px}
    .ibex-profile-button{border:0;border-radius:7px;padding:12px 22px;background:#d71920;color:#fff;font-weight:700;font-size:13px;cursor:pointer}
    .ibex-profile-button:hover{background:#b8141b}
    .ibex-profile-alert{padding:14px 18px;margin-bottom:20px;border-radius:8px;font-size:14px}
    .ibex-profile-alert.success{background:#eaf8ef;color:#176b36}
    .ibex-profile-alert.error{background:#fff0f0;color:#a2161c}
    .ibex-profile-alert ul{margin:8px 0 0;padding-left:20px}
    @media(max-width:800px){.ibex-profile-layout{grid-template-columns:1fr}.ibex-profile-sidebar{position:static}.ibex-profile-nav{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.ibex-profile-card{padding:22px}}
    @media(max-width:520px){.ibex-profile-page{padding:28px 14px 50px}.ibex-profile-fields{grid-template-columns:1fr}.ibex-profile-field.full{grid-column:auto}.ibex-profile-nav{grid-template-columns:1fr 1fr}.ibex-profile-card{padding:18px}.ibex-profile-button{width:100%}.ibex-profile-actions{display:block}}

    /* IBEX PROFILE REDESIGN */
    .ibex-profile-page{max-width:1320px;padding-top:30px}
    .ibex-profile-hero{position:relative;isolation:isolate;display:flex;align-items:center;min-height:154px;overflow:hidden;margin:0 0 26px;padding:24px 32px;border-radius:16px;background:linear-gradient(110deg,#f7f8fa 0%,#e8edf1 52%,#cbd2d9 100%);border:1px solid #e4e7eb}
    .ibex-profile-hero:before{content:"";position:absolute;z-index:-1;inset:0;background:linear-gradient(90deg,rgba(255,255,255,.98) 0%,rgba(255,255,255,.86) 48%,rgba(255,255,255,.05) 100%)}
    .ibex-profile-hero-content{position:relative;z-index:3}
    .ibex-profile-breadcrumb{display:flex;align-items:center;gap:9px;margin-bottom:14px;color:#555;font-size:12px}
    .ibex-profile-breadcrumb i:first-child{color:#d71920}
    .ibex-profile-breadcrumb i{font-size:10px;color:#8a8a8a}
    .ibex-profile-hero .ibex-profile-eyebrow{display:block;font-size:10px;letter-spacing:2.5px}
    .ibex-profile-hero h1{font-size:38px;line-height:1.1;margin:5px 0 7px;color:#151515}
    .ibex-profile-hero p{margin:0;color:#535963;font-size:14px}
    .ibex-profile-hero-art{position:absolute;right:0;top:0;bottom:0;width:44%;overflow:hidden;background:linear-gradient(120deg,transparent,#aeb8c2 75%);z-index:1}
    .ibex-hero-orbit{position:absolute;border:1px solid rgba(255,255,255,.55);border-radius:50%;transform:rotate(-24deg)}
    .orbit-one{width:390px;height:230px;right:-45px;top:-35px}.orbit-two{width:310px;height:190px;right:12px;top:6px}
    .ibex-hero-mark{position:absolute;right:45%;top:27px;color:#d71920;font-size:27px;font-weight:950;font-style:italic;letter-spacing:-1.5px;transform:rotate(-8deg);text-shadow:0 2px 0 rgba(255,255,255,.6)}
    .ibex-hero-mark small{display:block;font-size:8px;letter-spacing:3px;text-align:center}
    .ibex-hero-jacket{position:absolute;bottom:-28px;width:116px;height:142px;border-radius:42px 42px 10px 10px;clip-path:polygon(25% 0,40% 0,50% 9%,60% 0,75% 0,100% 25%,83% 43%,76% 34%,80% 100%,20% 100%,24% 34%,17% 43%,0 25%);filter:drop-shadow(0 8px 8px rgba(0,0,0,.18))}
    .jacket-red{right:27%;background:linear-gradient(90deg,#8f1019,#ed1c2a 48%,#a10f19);transform:rotate(-5deg)}
    .jacket-black{right:4%;background:linear-gradient(90deg,#15191d,#3b4148 48%,#0b0d0f);transform:rotate(5deg)}
    .ibex-profile-layout{grid-template-columns:282px minmax(0,1fr);gap:20px}
    .ibex-profile-sidebar,.ibex-profile-card{border-color:#e7e9ed;border-radius:14px;box-shadow:0 8px 26px rgba(20,25,35,.045)}
    .ibex-profile-user{padding:27px 18px 24px}
    .ibex-profile-user .ibex-profile-avatar{width:88px;height:88px}
    .ibex-profile-nav{padding:12px}
    .ibex-profile-nav a{padding:13px 14px;font-size:13px;transition:background .18s ease,color .18s ease,transform .18s ease}
    .ibex-profile-nav a:hover{transform:translateX(2px)}
    .ibex-profile-nav a.active{position:relative;background:#fff0f0;color:#d71920;font-weight:700}
    .ibex-profile-nav a.active:before{content:"";position:absolute;left:0;top:8px;bottom:8px;width:3px;border-radius:4px;background:#d71920}
    .ibex-profile-main{gap:18px}
    .ibex-profile-card{padding:26px}
    .ibex-profile-card-heading{display:flex;align-items:center;gap:14px;margin-bottom:22px;padding-bottom:17px;border-bottom:1px solid #eceef1}
    .ibex-profile-card-heading h2{font-size:20px;letter-spacing:-.3px}
    .ibex-profile-card-heading p{font-size:12px}
    .ibex-profile-field{gap:7px}
    .ibex-profile-field input,.ibex-profile-field textarea{min-height:42px;border-color:#d9dde4;border-radius:7px;transition:border-color .15s,box-shadow .15s}
    .ibex-profile-field input:focus,.ibex-profile-field textarea:focus{border-color:#e21d2b;box-shadow:0 0 0 3px rgba(226,29,43,.09)}
    .ibex-profile-checkbox{padding:12px 14px;background:#fff4f4;border-radius:8px;color:#3f4145}
    .ibex-profile-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:12px 20px;box-shadow:0 4px 10px rgba(215,25,32,.13);transition:transform .15s,background .15s}
    .ibex-profile-button:hover{transform:translateY(-1px)}
    .ibex-profile-photo-row{gap:18px}
    .ibex-profile-photo-row .ibex-profile-avatar{width:82px;height:82px}
    @media(max-width:800px){.ibex-profile-page{padding-top:22px}.ibex-profile-hero{min-height:140px;padding:20px}.ibex-profile-hero-art{width:38%;opacity:.7}.ibex-profile-layout{grid-template-columns:1fr}.ibex-profile-sidebar{position:static}}
    @media(max-width:520px){.ibex-profile-hero{padding:18px;min-height:130px}.ibex-profile-hero h1{font-size:30px}.ibex-profile-hero-art{width:34%;opacity:.35}.ibex-profile-card{padding:18px}.ibex-profile-card-heading h2{font-size:18px}}
</style>
@endsection
