{{-- resources/views/partials/footer.blade.php --}}

<footer class="footer">

    <div class="container">

        {{-- =====================================================
             TOP FOOTER
        ====================================================== --}}

        <div class="footer-top">

            <div class="store-title">
                <p>OFFICIAL STORE</p>
            </div>


            <div class="store-name">
                <h4>IBEX RAINWEAR INDONESIA</h4>
            </div>


            <div class="store-address">
                <p>
                    Jl. Solo - Purwodadi No.KM. 4, RW.5, Jetak,
                    Wonorejo, Kec. Gondangrejo, Kabupaten Karanganyar,
                    Jawa Tengah 57188
                </p>
            </div>


            <div class="store-btn">
                <a href="#">
                    FIND A STORE
                </a>
            </div>

        </div>


        <hr>


        {{-- =====================================================
             BOTTOM FOOTER
        ====================================================== --}}

        <div class="footer-grid">


            {{-- =================================================
                 SUPPORT
            ================================================== --}}

            <div class="footer-column">

                <h5>SUPPORT</h5>

                <ul>

                    <li>
                        <a href="#">
                            My Account
                        </a>
                    </li>


                    <li>
                        <a href="#">
                            Contact Us
                        </a>
                    </li>


                    <li>
                        <a href="#">
                            Store Address
                        </a>
                    </li>


                    <li>
                        <a href="#">
                            Order Tracking
                        </a>
                    </li>
                
                    <li>
    <a href="{{ route('size-guide') }}">
        Size Guide
    </a>
</li>

                    <li>
                        <a href="{{ route('shipping') }}">
                            Shipping
                        </a>
                    </li>


                    <li>
                        <a href="{{ route('refund-policy') }}">
                            Return Policy
                        </a>
                    </li>


                    <li>
                        <a href="{{ route('faq') }}">
                            FAQ
                        </a>
                    </li>

                </ul>

            </div>



            {{-- =================================================
                 SHOP
            ================================================== --}}

            <div class="footer-column">

                <h5>SHOP</h5>

                <ul>

                    <li>
                        <a href="#">
                            Poncho
                        </a>
                    </li>


                    <li>
                        <a href="#">
                            Rain Jacket
                        </a>
                    </li>

                </ul>

            </div>



            {{-- =================================================
                 ABOUT
            ================================================== --}}

            <div class="footer-column">

                <h5>ABOUT</h5>

                <ul>

                    <li>
                        <a href="#">
                            About IBEX
                        </a>
                    </li>


                    <li>
                        <a href="{{ route('privacy') }}">
                            Privacy Policy
                        </a>
                    </li>


                    <li>
                        <a href="{{ route('terms') }}">
                            Terms &amp; Conditions
                        </a>
                    </li>


                    <li>
                        <a href="{{ route('refund-policy') }}">
                            Cancellation / Return
                        </a>
                    </li>


                    <li>
                        <a href="#">
                            Cookie Policy
                        </a>
                    </li>

                </ul>

            </div>



            {{-- =================================================
                 FOLLOW US + NEWSLETTER
            ================================================== --}}

            <div class="footer-column">

                <h5>FOLLOW US</h5>


                <div class="footer-social">

                    <a
                        href="#"
                        aria-label="Facebook"
                    >
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>


                    <a
                        href="#"
                        aria-label="Instagram"
                    >
                        <i class="fa-brands fa-instagram"></i>
                    </a>


                    <a
                        href="#"
                        aria-label="TikTok"
                    >
                        <i class="fa-brands fa-tiktok"></i>
                    </a>

                </div>


                <h5 class="footer-newsletter-title">
                    NEWSLETTER
                </h5>


                <form
                    class="newsletter-form"
                    action="#"
                    method="POST"
                >

                    @csrf

                    <input
                        type="email"
                        name="email"
                        placeholder="E-mail Address"
                        autocomplete="email"
                        required
                    >


                    <button type="submit">
                        SUBSCRIBE
                    </button>

                </form>

            </div>


        </div>

    </div>

</footer>