
    <footer class="footer">
        <div class="container">
            <div class="fnews">
                <div>
                    <h3>Ideas for people building serious systems.</h3>
                    <p>Occasional notes on engineering, product and digital transformation. No spam.</p>
                </div>
                <form class="nl"><input type="email" placeholder="Your work email" aria-label="Email address"
                        required><button class="btn btn-primary sm" type="submit">Subscribe <svg class="i  fl"
                            aria-hidden="true">
                            <use href="#i-arrow-right" />
                        </svg></button></form>
            </div>
            <div class="fgrid">
                <div><a class="brand" href="{{ url('/') }}"><img src="{{ url('assets/img/logo-mark-white.png') }}"
                            alt=""><span><b>Tech<i>Sate</i></b><small>Technologies</small></span></a>
                    <p class="about">Smart Solutions. Smarter Future. We design and engineer secure, scalable digital
                        systems for institutions, enterprises and organisations that serve people at scale.</p>
                    <div class="social"><a href="https://wa.me/256702082209" target="_blank" rel="noreferrer"
                            aria-label="WhatsApp"><svg class="i" aria-hidden="true">
                                <use href="#i-whatsapp" />
                            </svg></a><a href="https://github.com/huzaifa137" target="_blank" rel="noreferrer"
                            aria-label="GitHub"><svg class="i " aria-hidden="true">
                                <use href="#i-github" />
                            </svg></a><a href="mailto:hello@techsate.com" aria-label="Email"><svg class="i "
                                aria-hidden="true">
                                <use href="#i-mail" />
                            </svg></a></div>
                </div>
                <div>
                    <h4>Services</h4><a href="{{ url('services/enterprise-systems') }}">Enterprise & Management Systems</a><a
                        href="{{ url('services/web-platforms') }}">Web Platforms & Portals</a><a
                        href="{{ url('services/mobile-apps') }}">Mobile & Progressive Apps</a><a
                        href="{{ url('services/ui-ux-design') }}">Product Design (UI/UX)</a><a
                        href="{{ url('services/integrations-api') }}">Integrations & APIs</a><a
                        href="{{ url('services/cloud-support') }}">Cloud, Hosting & Support</a>
                </div>
                <div>
                    <h4>Solutions</h4><a href="{{ url('solutions/government') }}">Government & Public Sector</a><a
                        href="{{ url('solutions/education') }}">Education & Universities</a><a
                        href="{{ url('solutions/finance') }}">Banking & Finance</a><a href="{{ url('solutions/ngo') }}">NGOs &
                        Development</a><a href="{{ url('solutions/community') }}">Faith & Community Institutions</a>
                </div>
                <div>
                    <h4>Company</h4><a href="{{ url('about') }}">About</a><a href="{{ url('work') }}">Our Work</a><a
                        href="{{ url('process') }}">How We Work</a><a href="{{ url('technology') }}">Technology</a><a
                        href="{{ url('security') }}">Security & Quality</a><a href="{{ url('demos') }}">Live Demos</a><a
                        href="{{ url('capability-statement') }}">Capability Statement</a><a href="{{ url('insights') }}">Insights</a><a
                        href="{{ url('careers') }}">Careers</a>
                </div>
                <div>
                    <h4>Contact</h4><a href="mailto:hello@techsate.com">hello@techsate.com</a><a
                        href="tel:+256702082209">+256 702 082 209</a><a href="tel:+256702859495">+256 702 859 495</a><a
                        href="tel:+256701098373">+256 701 098 373</a><a href="https://wa.me/256702082209"
                        target="_blank" rel="noreferrer">WhatsApp chat</a><span class="addr">Sky City Building, P.O Box
                        960248<br>Bwaise, Kawempe Division, Kampala</span><a href="{{ url('start-project') }}">Start a
                        project</a><a href="{{ url('faq') }}">FAQ</a>
                </div>
            </div>
            <div class="fbot"><span>© <span data-year>2026</span> TechSate Technologies. All rights
                    reserved.</span><span><a href="{{ url('privacy') }}">Privacy</a><a href="{{ url('terms') }}">Terms</a><a href="{{ url(auth()->check() ? 'admin/dashboard' : 'admin/login') }}" rel="nofollow">{{ auth()->check() ? 'Admin dashboard' : 'Staff sign in' }}</a><a
                        href="{{ url('sitemap.xml') }}">Sitemap</a></span></div>
            <button class="btt" aria-label="Back to top"><svg class="i " aria-hidden="true">
                    <use href="#i-up" />
                </svg></button>
    </footer>
    