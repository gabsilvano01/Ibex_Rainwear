{{-- resources/views/partials/footer.blade.php --}}

@php

    $footerSetting = \App\Models\FooterSetting::current();

    $footer = $footerSetting->getFooterData();

    /*

     * Mendukung URL internal seperti /about dan URL eksternal

     * seperti https://www.instagram.com/ibexrainwear/

     */

    $footerUrl = static function ($url) {

        $url = trim((string) $url);

        if ($url === '') {

            return '#';

        }

        if (preg_match('/^(https?:\\/\\/|mailto:|tel:)/i', $url)) {

            return $url;

        }

        return url('/' . ltrim($url, '/'));

    };

    $footerIsExternal = static function ($url) {

        return (bool) preg_match(

            '/^(https?:\\/\\/|mailto:|tel:)/i',

            trim((string) $url)

        );

    };

    // Kebijakan Cookie selalu diarahkan ke halaman internal /cookie-policy,
    // meskipun URL pada pengaturan footer masih kosong atau berisi '#'.
    $footerLinkUrl = static function ($link) use ($footerUrl) {
        $label = mb_strtolower(trim((string) ($link['label'] ?? '')), 'UTF-8');

        if (in_array($label, ['cookie policy', 'kebijakan cookie'], true)) {
            return url('/cookie-policy');
        }

        return $footerUrl($link['url'] ?? '');
    };

    // Terjemahan label footer. URL dan data konfigurasi tidak diubah.
    $footerTranslate = static function ($text) {
        $label = trim((string) $text);
        $translations = [
            'support' => 'BANTUAN',
            'shop' => 'BELANJA',
            'about' => 'TENTANG KAMI',
            'about ibex' => 'Tentang Ibex',
            'follow us' => 'IKUTI KAMI',
            'my account' => 'Akun Saya',
            'contact us' => 'Hubungi Kami',
            'order tracking' => 'Lacak Pesanan',
            'size guide' => 'Panduan Ukuran',
            'shipping' => 'Pengiriman',
            'return policy' => 'Kebijakan Pengembalian',
            'poncho' => 'Ponchos',
            'rain jacket' => 'Jaket Hujan',
            'privacy policy' => 'Kebijakan Privasi',
            'terms & conditions' => 'Syarat dan Ketentuan',
            'terms and conditions' => 'Syarat dan Ketentuan',
            'cancellation / return' => 'Pembatalan / Pengembalian',
            'cancellation/return' => 'Pembatalan / Pengembalian',
            'cookie policy' => 'Kebijakan Cookie',
        ];

        return $translations[mb_strtolower($label, 'UTF-8')] ?? $label;
    };

    $socialIcons = [

        'instagram' => 'fa-brands fa-instagram',

        'facebook' => 'fa-brands fa-facebook-f',

        'facebook-f' => 'fa-brands fa-facebook-f',

        'tiktok' => 'fa-brands fa-tiktok',

        'youtube' => 'fa-brands fa-youtube',

        'x' => 'fa-brands fa-x-twitter',

        'twitter' => 'fa-brands fa-x-twitter',

        'pinterest' => 'fa-brands fa-pinterest-p',

        'linkedin' => 'fa-brands fa-linkedin-in',

        'whatsapp' => 'fa-brands fa-whatsapp',

    ];

@endphp

<footer class="ibex-footer">

    <div class="ibex-footer-container">

        {{-- IDENTITAS TOKO --}}

        <div class="ibex-footer-store">

            <div class="ibex-footer-store-label">

                {{ $footer['store_label'] ?? 'OFFICIAL STORE' }}

            </div>

            <div class="ibex-footer-store-name">

                <h2>

                    {{ $footer['store_name'] ?? 'IBEX RAINWEAR INDONESIA' }}

                </h2>

            </div>

            <div class="ibex-footer-address">

                {{ $footer['store_address'] ?? '' }}

            </div>

            <div class="ibex-footer-store-button">

                @if (!empty($footer['store_button_text']))

                    <a

                        href="{{ $footerUrl($footer['store_button_url'] ?? '') }}"

                        @if ($footerIsExternal($footer['store_button_url'] ?? ''))

                            target="_blank"

                            rel="noopener noreferrer"

                        @endif

                    >

                        {{ $footer['store_button_text'] }}

                    </a>

                @endif

            </div>

        </div>

        <div class="ibex-footer-divider"></div>

        {{-- KOLOM NAVIGASI --}}

        <div class="ibex-footer-grid">

            {{-- SUPPORT --}}

            <div class="ibex-footer-column">

                <h3>{{ $footerTranslate($footer['support_title'] ?? 'BANTUAN') }}</h3>

                <ul>

                    @foreach (($footer['support_links'] ?? []) as $link)

    @if (
        !empty($link['label']) &&
        strtolower(trim($link['label'])) !== 'store address'
    )

                            <li>

                                <a

                                    href="{{ $footerLinkUrl($link) }}"

                                    @if ($footerIsExternal($link['url'] ?? ''))

                                        target="_blank"

                                        rel="noopener noreferrer"

                                    @endif

                                >

                                    {{ $footerTranslate($link['label']) }}

                                </a>

                            </li>

                        @endif

                    @endforeach

                </ul>

            </div>

            {{-- SHOP --}}

            <div class="ibex-footer-column">

                <h3>{{ $footerTranslate($footer['shop_title'] ?? 'BELANJA') }}</h3>

                <ul>

                    @foreach (($footer['shop_links'] ?? []) as $link)

                        @if (!empty($link['label']))

                            <li>

                                <a

                                    href="{{ $footerLinkUrl($link) }}"

                                    @if ($footerIsExternal($link['url'] ?? ''))

                                        target="_blank"

                                        rel="noopener noreferrer"

                                    @endif

                                >

                                    {{ $footerTranslate($link['label']) }}

                                </a>

                            </li>

                        @endif

                    @endforeach

                </ul>

            </div>

            {{-- INFORMASI PERUSAHAAN --}}

            <div class="ibex-footer-column">

                <h3>{{ $footerTranslate($footer['about_title'] ?? 'TENTANG KAMI') }}</h3>

                <ul>

                    @foreach (($footer['about_links'] ?? []) as $link)

                        @if (!empty($link['label']))

                            <li>

                                <a

                                    href="{{ $footerLinkUrl($link) }}"

                                    @if ($footerIsExternal($link['url'] ?? ''))

                                        target="_blank"

                                        rel="noopener noreferrer"

                                    @endif

                                >

                                    {{ $footerTranslate($link['label']) }}

                                </a>

                            </li>

                        @endif

                    @endforeach

                </ul>

            </div>

            {{-- MEDIA SOSIAL --}}

            <div class="ibex-footer-column ibex-footer-social-column">

                <h3>{{ $footerTranslate($footer['social_title'] ?? 'IKUTI KAMI') }}</h3>

                <div class="ibex-footer-social">

                    @foreach (($footer['social_links'] ?? []) as $social)

                        @if (!empty($social['label']) && !empty($social['url']))

                            @php

                                $iconKey = strtolower(trim($social['icon'] ?? ''));

                                $iconClass = $socialIcons[$iconKey] ?? 'fa-solid fa-link';

                            @endphp

                            <a

                                href="{{ $footerUrl($social['url']) }}"

                                target="_blank"

                                rel="noopener noreferrer"

                                aria-label="{{ $social['label'] }}"

                                title="{{ $social['label'] }}"

                            >

                                <i class="{{ $iconClass }}"></i>

                            </a>

                        @endif

                    @endforeach

                </div>

                <div class="ibex-footer-social-caption">

                    Ikuti media sosial kami untuk mendapatkan informasi

                    produk dan kabar terbaru dari IBEX Rainwear.

                </div>

            </div>

        </div>

        {{-- FORM KIRIM PESAN UNTUK ADMIN --}}

        <div class="ibex-footer-newsletter ibex-footer-contact">

            <h3>KIRIM PESAN UNTUK ADMIN</h3>

            <p>

                Ada pertanyaan atau membutuhkan bantuan?

                Kirim pesan kepada tim IBEX Rainwear.

            </p>

            @if (session('success') && session('contact_source') === 'footer')

                <div class="ibex-footer-alert success" role="status">

                    {{ session('success') }}

                </div>

            @endif

            @if ($errors->any() && old('source') === 'footer')

                <div class="ibex-footer-alert error" role="alert">

                    Mohon periksa kembali data yang Anda masukkan.

                </div>

            @endif

            <form

                action="{{ route('contact.store') }}"

                method="POST"

                class="ibex-footer-contact-form"

            >

                @csrf

                <input type="hidden" name="source" value="footer">

                <div class="ibex-footer-form-group">
                    <input
                        type="text"
                        name="name"
                        value="{{ old('source') === 'footer' ? old('name') : '' }}"
                        placeholder="Nama lengkap"
                        maxlength="255"
                        autocomplete="name"
                        aria-label="Nama lengkap"
                        required
                    >

                    @if (old('source') === 'footer')
                        @error('name')
                            <small>{{ $message }}</small>
                        @enderror
                    @endif
                </div>

                <div class="ibex-footer-form-group">

                    <input

                        type="email"

                        name="email"

                        value="{{ old('source') === 'footer' ? old('email') : '' }}"

                        placeholder="Alamat email"

                        maxlength="255"

                        autocomplete="email"

                        aria-label="Alamat email"

                        required

                    >

                    @if (old('source') === 'footer')

                        @error('email')

                            <small>{{ $message }}</small>

                        @enderror

                    @endif

                </div>

                <div class="ibex-footer-form-group">

                    <textarea

                        name="message"

                        rows="4"

                        maxlength="5000"

                        placeholder="Tuliskan pesan Anda..."

                        aria-label="Isi pesan"

                        required

                    >{{ old('source') === 'footer' ? old('message') : '' }}</textarea>

                    @if (old('source') === 'footer')

                        @error('message')

                            <small>{{ $message }}</small>

                        @enderror

                    @endif

                </div>

                <button type="submit" class="ibex-footer-contact-button">

                    <i class="fa-solid fa-paper-plane"></i>

                    Kirim Pesan

                </button>

            </form>

        </div>

        {{-- KEBIJAKAN DAN HAK CIPTA --}}

        <div class="ibex-footer-bottom">

            <div class="ibex-footer-legal">

                @php

                    $legalLinks = collect($footer['about_links'] ?? [])

                        ->filter(function ($link) {

                            $label = strtolower(trim($link['label'] ?? ''));

                            return str_contains($label, 'privasi')

                                || str_contains($label, 'privacy')

                                || str_contains($label, 'ketentuan')

                                || str_contains($label, 'conditions')

                                || str_contains($label, 'pengembalian')

                                || str_contains($label, 'return')

                                || str_contains($label, 'refund')
                                || str_contains($label, 'cookie');

                        })

                        ->values();

                @endphp

                @foreach ($legalLinks as $link)

                    @if (!empty($link['label']))

                        @if (!$loop->first)

                            <span class="ibex-footer-legal-separator">|</span>

                        @endif

                        <a

                            href="{{ $footerLinkUrl($link) }}"

                            @if ($footerIsExternal($link['url'] ?? ''))

                                target="_blank"

                                rel="noopener noreferrer"

                            @endif

                        >

                            {{ $footerTranslate($link['label']) }}

                        </a>

                    @endif

                @endforeach

            </div>

            <div class="ibex-footer-copyright">

                {{ str_replace(

                    ['{year}', ':year'],

                    date('Y'),

                    $footer['copyright'] ?? '© {year} IBEX Rainwear Indonesia. Hak Cipta Dilindungi.'

                ) }}

            </div>

        </div>

    </div>

</footer>

<style>

.ibex-footer {

    width: 100%;

    margin-top: 0;

    background: #050505;

    color: #fff;

    font-family: inherit;

    border-top: 1px solid #252525;

}

.ibex-footer *,

.ibex-footer *::before,

.ibex-footer *::after {

    box-sizing: border-box;

}

.ibex-footer-container {

    width: 100%;

    max-width: 1440px;

    margin: 0 auto;

    padding: 0 5%;

}

.ibex-footer-store {

    display: grid;

    grid-template-columns: .8fr 1fr 1.8fr auto;

    align-items: center;

    gap: 35px;

    padding: 42px 0 36px;

}

.ibex-footer-store-label {

    color: #fff;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: 3px;

}

.ibex-footer-store-name h2 {

    margin: 0;

    color: #fff;

    font-size: 20px;

    font-weight: 750;

    line-height: 1.5;

    letter-spacing: .5px;

}

.ibex-footer-address {

    color: #c4c4c4;

    font-size: 12px;

    line-height: 1.9;

    overflow-wrap: anywhere;

}

.ibex-footer-store-button a {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 145px;

    min-height: 44px;

    padding: 0 22px;

    border: 1px solid #fff;

    border-radius: 30px;

    color: #fff;

    background: transparent;

    text-decoration: none;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: .7px;

    transition: background .2s ease, color .2s ease;

}

.ibex-footer-store-button a:hover {

    color: #000;

    background: #fff;

}

.ibex-footer-divider {

    width: 100%;

    height: 1px;

    background: #383838;

}

.ibex-footer-grid {

    display: grid;

    grid-template-columns: 1fr 1fr 1.35fr .8fr;

    gap: 45px;

    padding: 38px 0 35px;

}

.ibex-footer-column {

    min-width: 0;

}

.ibex-footer-column h3,

.ibex-footer-newsletter h3 {

    margin: 0 0 23px;

    color: #fff;

    font-size: 13px;

    line-height: 1.6;

    font-weight: 750;

    letter-spacing: .25px;

    text-transform: uppercase;

}

.ibex-footer-column ul {

    list-style: none;

    margin: 0;

    padding: 0;

}

.ibex-footer-column li {

    margin: 0 0 15px;

    padding: 0;

}

.ibex-footer-column li:last-child {

    margin-bottom: 0;

}

.ibex-footer-column li a {

    display: inline-block;

    color: #d0d0d0;

    font-size: 12px;

    line-height: 1.7;

    text-decoration: none;

    overflow-wrap: anywhere;

    transition: color .2s ease;

}

.ibex-footer-column li a:hover,

.ibex-footer-legal a:hover {

    color: #fff;

    text-decoration: underline;

    text-underline-offset: 4px;

}

.ibex-footer-social {

    display: flex;

    align-items: center;

    flex-wrap: wrap;

    gap: 15px;

}

.ibex-footer-social a {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 39px;

    height: 39px;

    border: 1px solid #666;

    border-radius: 50%;

    color: #fff;

    background: transparent;

    font-size: 17px;

    text-decoration: none;

    transition: color .2s ease, background .2s ease, border-color .2s ease;

}

.ibex-footer-social a:hover {

    color: #000;

    background: #fff;

    border-color: #fff;

}

.ibex-footer-social-caption {

    margin-top: 19px;

    max-width: 230px;

    color: #aaa;

    font-size: 11px;

    line-height: 1.9;

}

/* FORM KIRIM PESAN */

.ibex-footer-newsletter {

    max-width: 450px;

    width: 100%;

    padding: 0 0 30px;

}

.ibex-footer-newsletter h3 {

    margin-bottom: 8px;

}

.ibex-footer-newsletter > p {

    margin: 0 0 15px;

    color: #bbb;

    font-size: 11px;

    line-height: 1.7;

}

.ibex-footer-contact-form {

    display: flex;

    flex-direction: column;

    gap: 11px;

    width: 100%;

}

.ibex-footer-form-group {

    width: 100%;

}

.ibex-footer-form-group input,

.ibex-footer-form-group textarea {

    display: block;

    width: 100%;

    padding: 12px 14px;

    border: 1px solid #454545;

    border-radius: 5px;

    background: #111;

    color: #fff;

    font-family: inherit;

    font-size: 12px;

    outline: none;

    transition: border-color .2s ease, background .2s ease;

}

.ibex-footer-form-group input {

    min-height: 42px;

}

.ibex-footer-form-group textarea {

    min-height: 95px;

    resize: vertical;

}

.ibex-footer-form-group input::placeholder,

.ibex-footer-form-group textarea::placeholder {

    color: #999;

    opacity: 1;

}

.ibex-footer-form-group input:focus,

.ibex-footer-form-group textarea:focus {

    border-color: #d71920;

    background: #151515;

}

.ibex-footer-form-group small {

    display: block;

    margin-top: 5px;

    color: #ff7777;

    font-size: 11px;

    line-height: 1.5;

}

.ibex-footer-contact-button {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 9px;

    width: fit-content;

    min-height: 40px;

    padding: 10px 20px;

    border: 1px solid #d71920;

    border-radius: 5px;

    background: #d71920;

    color: #fff;

    font-size: 12px;

    font-weight: 700;

    cursor: pointer;

    transition: background .2s ease, border-color .2s ease;

}

.ibex-footer-contact-button:hover {

    background: #a90000;

    border-color: #a90000;

}

.ibex-footer-alert {

    padding: 11px 13px;

    border-radius: 5px;

    margin-bottom: 13px;

    font-size: 12px;

    line-height: 1.5;

}

.ibex-footer-alert.success {

    background: #123d29;

    border: 1px solid #23784b;

    color: #b8f5d0;

}

.ibex-footer-alert.error {

    background: #451b1b;

    border: 1px solid #922d2d;

    color: #ffcaca;

}

/* FOOTER BOTTOM */

.ibex-footer-bottom {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    padding: 22px 0;

    border-top: 1px solid #383838;

}

.ibex-footer-legal {

    display: flex;

    align-items: center;

    justify-content: center;

    flex-wrap: wrap;

    gap: 11px;

}

.ibex-footer-legal a {

    color: #d0d0d0;

    font-size: 11px;

    line-height: 1.8;

    text-decoration: none;

    transition: color .2s ease;

}

.ibex-footer-legal-separator {

    color: #666;

    font-size: 11px;

}

.ibex-footer-copyright {

    color: #929292;

    font-size: 10px;

    line-height: 1.8;

    text-align: right;

}

/* TABLET */

@media (max-width: 1000px) {

    .ibex-footer-container {

        padding-right: 4%;

        padding-left: 4%;

    }

    .ibex-footer-store {

        grid-template-columns: 1fr 1.5fr;

        gap: 20px 30px;

    }

    .ibex-footer-grid {

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 38px 35px;

    }

    .ibex-footer-bottom {

        align-items: flex-start;

        flex-direction: column;

    }

    .ibex-footer-copyright {

        text-align: left;

    }

}

/* MOBILE */

@media (max-width: 600px) {

    .ibex-footer-container {

        padding-right: 22px;

        padding-left: 22px;

    }

    .ibex-footer-store {

        grid-template-columns: 1fr;

        gap: 17px;

        padding: 30px 0;

    }

    .ibex-footer-store-name h2 {

        font-size: 19px;

    }

    .ibex-footer-address {

        font-size: 12px;

    }

    .ibex-footer-grid {

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 32px 20px;

        padding: 30px 0;

    }

    .ibex-footer-column h3 {

        margin-bottom: 17px;

        font-size: 11px;

    }

    .ibex-footer-column li {

        margin-bottom: 12px;

    }

    .ibex-footer-column li a {

        font-size: 11px;

    }

    .ibex-footer-social {

        gap: 9px;

    }

    .ibex-footer-social a {

        width: 35px;

        height: 35px;

        font-size: 15px;

    }

    .ibex-footer-social-caption {

        font-size: 10px;

    }

    .ibex-footer-newsletter {

        max-width: 100%;

    }

    .ibex-footer-contact-button {

        width: 100%;

    }

    .ibex-footer-bottom {

        gap: 13px;

        padding: 20px 0;

    }

    .ibex-footer-legal {

        justify-content: flex-start;

        gap: 7px;

    }

    .ibex-footer-legal a {

        font-size: 10px;

    }

    .ibex-footer-copyright {

        font-size: 10px;

        text-align: left;

    }

}

/* PENATAAN FORM KONTAK: DESKTOP DAN RESPONSIVE */

.ibex-footer-contact {

    display: grid;

    grid-template-columns: minmax(220px, .75fr) minmax(0, 1.4fr);

    align-items: start;

    column-gap: clamp(28px, 5vw, 72px);

    row-gap: 10px;

    width: 100%;

    max-width: none;

    margin: 0 0 34px;

    padding: 30px 32px;

    background: #0d0d0d;

    border: 1px solid #292929;

    border-radius: 12px;

}

.ibex-footer-contact > h3,

.ibex-footer-contact > p {

    grid-column: 1;

}

.ibex-footer-contact > h3 {

    align-self: end;

    margin: 4px 0 0;

    font-size: 15px;

    letter-spacing: .5px;

}

.ibex-footer-contact > p {

    margin: 0;

    max-width: 300px;

    color: #aaa;

    font-size: 12px;

    line-height: 1.9;

}

.ibex-footer-contact > .ibex-footer-alert,

.ibex-footer-contact > .ibex-footer-contact-form {

    grid-column: 2;

}

.ibex-footer-contact-form {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 13px;

}

.ibex-footer-contact-form .ibex-footer-form-group:nth-of-type(3) {

    grid-column: 1 / -1;

}

.ibex-footer-contact-form .ibex-footer-form-group input,

.ibex-footer-contact-form .ibex-footer-form-group textarea {

    min-height: 46px;

    padding: 13px 15px;

    border-color: #3b3b3b;

    border-radius: 6px;

    background: #151515;

    font-size: 12px;

}

.ibex-footer-contact-form .ibex-footer-form-group textarea {

    min-height: 120px;

    resize: vertical;

}

.ibex-footer-contact-form .ibex-footer-form-group input:focus,

.ibex-footer-contact-form .ibex-footer-form-group textarea:focus {

    border-color: #d71920;

    box-shadow: 0 0 0 2px rgb(215 25 32 / 12%);

}

.ibex-footer-contact-button {

    grid-column: 1 / -1;

    justify-self: end;

    min-width: 145px;

    min-height: 44px;

    border-radius: 6px;

}

.ibex-footer-contact > .ibex-footer-alert {

    margin: 0;

}

@media (max-width: 900px) {

    .ibex-footer-contact {

        grid-template-columns: minmax(180px, .65fr) minmax(0, 1.35fr);

        column-gap: 28px;

        padding: 25px;

    }

}

@media (max-width: 600px) {

    .ibex-footer-contact {

        grid-template-columns: minmax(0, 1fr);

        gap: 12px;

        margin-bottom: 25px;

        padding: 21px 17px;

    }

    .ibex-footer-contact > h3,

    .ibex-footer-contact > p,

    .ibex-footer-contact > .ibex-footer-alert,

    .ibex-footer-contact > .ibex-footer-contact-form {

        grid-column: 1;

    }

    .ibex-footer-contact > h3 {

        margin-top: 0;

        font-size: 13px;

    }

    .ibex-footer-contact-form {

        grid-template-columns: minmax(0, 1fr);

        gap: 10px;

        margin-top: 5px;

    }

    .ibex-footer-contact-form .ibex-footer-form-group:nth-of-type(3),

    .ibex-footer-contact-button {

        grid-column: 1;

    }

    .ibex-footer-contact-form .ibex-footer-form-group textarea {

        min-height: 110px;

    }

    .ibex-footer-contact-button {

        justify-self: stretch;

        width: 100%;

    }

}

</style>
