@extends('admin.layouts.app')

@section('content')
<div class="ibex-footer-admin">
    <div class="page-heading">
        <div>
            <h1>Pengaturan Footer</h1>
            <p>Kelola isi footer website. Perubahan akan tampil di frontend setelah disimpan.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="notice error">
            <strong>Periksa kembali input berikut:</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.footer-settings.update') }}">
        @csrf
        @method('PUT')

        <section class="panel">
            <h2>Informasi Toko</h2>
            <div class="field"><label>Label toko</label><input name="store_label" value="{{ old('store_label', $footer['store_label']) }}"></div>
            <div class="field"><label>Nama toko</label><input name="store_name" required value="{{ old('store_name', $footer['store_name']) }}"></div>
            <div class="field"><label>Alamat toko</label><textarea name="store_address" rows="3">{{ old('store_address', $footer['store_address']) }}</textarea></div>
            <div class="two">
                <div class="field"><label>Teks tombol toko</label><input name="store_button_text" value="{{ old('store_button_text', $footer['store_button_text']) }}"></div>
                <div class="field"><label>URL tombol toko</label><input name="store_button_url" value="{{ old('store_button_url', $footer['store_button_url']) }}" placeholder="https://... atau /alamat"></div>
            </div>
        </section>

        @foreach([
            'support' => 'Kolom Support',
            'shop' => 'Kolom Shop',
            'about' => 'Kolom About',
        ] as $key => $heading)
            <section class="panel">
                <h2>{{ $heading }}</h2>
                <div class="field"><label>Judul kolom</label><input name="{{ $key }}_title" required value="{{ old($key.'_title', $footer[$key.'_title']) }}"></div>
                <div class="links-heading"><span>Nama tautan</span><span>URL / route path</span></div>
                @foreach(old($key.'_links', $footer[$key.'_links']) as $i => $link)
                    <div class="link-row">
                        <input aria-label="Nama tautan" name="{{ $key }}_links[{{ $i }}][label]" value="{{ $link['label'] ?? '' }}" placeholder="Nama tautan">
                        <input aria-label="URL tautan" name="{{ $key }}_links[{{ $i }}][url]" value="{{ $link['url'] ?? '' }}" placeholder="/contact atau https://...">
                    </div>
                @endforeach
                <p class="hint">Untuk menambah/mengurangi tautan, ubah jumlah baris di form ini atau minta penyesuaian. URL internal dapat berupa path seperti /about.</p>
            </section>
        @endforeach

        <section class="panel">
            <h2>Media Sosial</h2>
            <div class="field"><label>Judul kolom</label><input name="social_title" required value="{{ old('social_title', $footer['social_title']) }}"></div>
            <div class="links-heading social"><span>Nama platform</span><span>URL profil</span><span>Ikon Font Awesome</span></div>
            @foreach(old('social_links', $footer['social_links']) as $i => $link)
                <div class="link-row social">
                    <input name="social_links[{{ $i }}][label]" value="{{ $link['label'] ?? '' }}" placeholder="Instagram">
                    <input name="social_links[{{ $i }}][url]" value="{{ $link['url'] ?? '' }}" placeholder="https://...">
                    <input name="social_links[{{ $i }}][icon]" value="{{ $link['icon'] ?? '' }}" placeholder="instagram">
                </div>
            @endforeach
            <p class="hint">Contoh ikon: instagram, facebook-f, tiktok.</p>
        </section>

        <section class="panel">
            <h2>Newsletter dan Copyright</h2>
            <div class="two">
                <div class="field"><label>Judul newsletter</label><input name="newsletter_title" value="{{ old('newsletter_title', $footer['newsletter_title']) }}"></div>
                <div class="field"><label>Placeholder email</label><input name="newsletter_placeholder" value="{{ old('newsletter_placeholder', $footer['newsletter_placeholder']) }}"></div>
            </div>
            <div class="field"><label>Teks tombol newsletter</label><input name="newsletter_button" value="{{ old('newsletter_button', $footer['newsletter_button']) }}"></div>
            <div class="field"><label>Copyright</label><input name="copyright" value="{{ old('copyright', $footer['copyright']) }}"></div>
        </section>

        <div class="actions">
            <button type="submit">Simpan Perubahan</button>
            <a href="{{ url('/') }}" target="_blank" rel="noopener">Lihat Website</a>
        </div>
    </form>
</div>

<style>
.ibex-footer-admin{max-width:1120px;margin:24px auto;padding:0 22px 45px;color:#20242a}.ibex-footer-admin .page-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}.ibex-footer-admin h1{font-size:30px;margin:0 0 6px;font-weight:800}.ibex-footer-admin p{color:#78808c;margin:0}.ibex-footer-admin .panel{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:24px;margin-bottom:18px;box-shadow:0 3px 12px #1111}.ibex-footer-admin .panel h2{font-size:18px;margin:0 0 20px}.ibex-footer-admin .field{margin-bottom:16px}.ibex-footer-admin label{display:block;font-size:13px;font-weight:700;margin-bottom:7px}.ibex-footer-admin input,.ibex-footer-admin textarea{width:100%;box-sizing:border-box;border:1px solid #d8dce2;border-radius:8px;padding:11px 12px;font:inherit;background:#fff;color:#222}.ibex-footer-admin input:focus,.ibex-footer-admin textarea:focus{outline:2px solid #ef233c33;border-color:#ef233c}.ibex-footer-admin .two{display:grid;grid-template-columns:1fr 1fr;gap:16px}.ibex-footer-admin .links-heading,.ibex-footer-admin .link-row{display:grid;grid-template-columns:1fr 1.5fr;gap:12px;margin-bottom:10px}.ibex-footer-admin .links-heading{font-size:12px;color:#687080;font-weight:700;margin-bottom:8px}.ibex-footer-admin .links-heading.social,.ibex-footer-admin .link-row.social{grid-template-columns:1fr 1.5fr 1fr}.ibex-footer-admin .hint{font-size:12px;margin-top:8px}.ibex-footer-admin .actions{display:flex;gap:12px;align-items:center}.ibex-footer-admin .actions button{border:0;border-radius:8px;background:#ef233c;color:#fff;padding:13px 20px;font-weight:800;cursor:pointer}.ibex-footer-admin .actions a{padding:12px 18px;border:1px solid #ddd;border-radius:8px;color:#222;text-decoration:none}.ibex-footer-admin .notice{padding:14px 18px;border-radius:9px;margin-bottom:18px}.ibex-footer-admin .notice.success{background:#eaf8ef;color:#176b37}.ibex-footer-admin .notice.error{background:#fff0f0;color:#9b1c1c}.ibex-footer-admin .notice ul{margin:8px 0 0 18px}@media(max-width:700px){.ibex-footer-admin .two{grid-template-columns:1fr}.ibex-footer-admin .link-row,.ibex-footer-admin .links-heading{grid-template-columns:1fr 1fr}.ibex-footer-admin .link-row.social,.ibex-footer-admin .links-heading.social{grid-template-columns:1fr}.ibex-footer-admin .panel{padding:17px}.ibex-footer-admin h1{font-size:25px}}
</style>
@endsection
