<footer class="footer no-print" id="footer-main-section">
    <div class="footer_top">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-md-6 col-lg-3">
                    <div class="footer_widget">
                        <h3 class="footer_title">Quick Links</h3>
                        <ul>
                            <li><a href="{{ url('about/team-a-web') }}">Team A-Web</a></li>
                            <li><a href="{{ url('about') }}">About Us</a></li>
                            <li><a href="{{ url('contact') }}">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-3">
                    <div class="footer_widget">
                        <h3 class="footer_title">Quick Links</h3>
                        <ul>
							<li><a href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', '5') }}">Voice International</a></li>
                            <li><a href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', '2') }}">Publications</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-3">
                    <div class="footer_widget">
                        <h3 class="footer_title">Members Area</h3>
                        <ul>
                            <li><a href="javascript://">Forum</a></li>
                            <li><a href="{{ url('resources') }}/{{ encrypt_decrypt('encrypt', '8') }}">Blog</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-lg-3">
                    <div class="footer_widget">
                        <h3 class="footer_title">Explore More</h3>
                        <ul>
                            <li><a href="https://eci.gov.in/">ECI Website</a></li>
                            <li><a href="http://www.aweb.org/">A-Web</a></li>
                            <li><a href="http://ecisveep.nic.in/">SVEEP</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="af_colSeparator">							
        <svg style="fill: #053752;" xmlns="http://www.w3.org/2000/svg" version="1.0" viewBox="0 0 1200 30" preserveAspectRatio="none"><path d="M0,0S1.209,1.508,200.671,7.031C375.088,15.751,454.658,30,600,30V0H0ZM1200,0s-90.21,1.511-200.671,7.034C824.911,15.751,745.342,30,600,30V0h600Z"></path></svg>
    </div>
    <p class="text-center mb-0 p-made-in">Made in ECI</p>    
    <p class="text-center pb-2 mb-0 p-copyright">Copyright © {{ date('Y') }} Election Commission of India</p>
</footer>