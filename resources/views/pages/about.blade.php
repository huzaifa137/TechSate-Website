@extends('layouts.site', ['nav' => 'about'])

@section('meta')
<title>About | TechSate Technologies</title>
    <meta name="description"
        content="TechSate Technologies is a Kampala-based software engineering company building secure, scalable systems for institutions.">
    <meta name="theme-color" content="#071836">
    <meta property="og:title" content="About | TechSate Technologies">
    <meta property="og:description"
        content="TechSate Technologies is a Kampala-based software engineering company building secure, scalable systems for institutions.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="TechSate Technologies">
    <meta name="twitter:card" content="summary_large_image">
    
    
    
    
    
    <link rel="canonical" href="https://www.techsate.com/about">
    <meta property="og:image" content="https://www.techsate.com/assets/img/og-image.png">
    <meta property="og:url" content="https://www.techsate.com/about">
    
    
    <script
        type="application/ld+json">{"@@context": "https://schema.org", "@@type": "BreadcrumbList", "itemListElement": [{"@@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.techsate.com/"}, {"@@type": "ListItem", "position": 2, "name": "About", "item": "https://www.techsate.com/about"}]}</script>
@endsection

@section('content')
<main id="main">
        <section class="ph-hero">
            <div class="container">
                <div>
                    <div class="crumbs"><a href="{{ url('/') }}">Home</a> / <span>About</span></div><span
                        class="eyebrow">About TechSate</span>
                    <h1>We build technology that keeps up with ambitious institutions.</h1>
                    <p class="lead">TechSate Technologies is a Kampala-based software engineering company. We design and
                        build secure, scalable systems for organisations that serve people at scale.</p>
                </div>
                <div class="ph-art">
                    <div class="phone-wrap" style="position:relative">
                        <div class="ph " style="height:360px"><img loading="lazy"
                                src="{{ url('assets/img/editorial/about-team.webp') }}" width="1200" height="900"
                                alt="Illustration of designers and engineers working from one shared delivery board">
                            <div class="cap"><svg class="i " aria-hidden="true">
                                    <use href="#i-check-circle" />
                                </svg>Engineers and designers, one team</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container splitimg">
                <div class="vis rv" style="position:relative">
                    <div class="ph " style="height:560px"><img loading="lazy"
                            src="{{ url('assets/img/editorial/about-story.webp') }}" width="1200" height="1200"
                            alt="Illustration of people, processes and outcomes shown as three connected steps"></div>
                    <div class="floatbadge" style="left:-24px;top:40px"><span class="ico"><svg class="i "
                                aria-hidden="true">
                                <use href="#i-star" />
                            </svg></span>
                        <div><b>Smart Solutions</b><span>Smarter Future</span></div>
                    </div>
                </div>
                <div class="rv d2"><span class="eyebrow">Our story</span>
                    <h2 style="margin-top:16px">Good technology starts with understanding.</h2>
                    <p class="lead2">Every organisation has its own people, constraints and ambitions. We take time to
                        understand the work before recommending the build.</p>
                    <p>TechSate was founded on a simple belief: institutions across Africa deserve software with the
                        same polish, reliability and security as the best in the world, built by people who understand
                        local realities.</p>
                    <ul class="ul">
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Clarity before complexity</li>
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Useful experiences over unnecessary features</li>
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Strong engineering and responsible delivery</li>
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Partnership that continues beyond launch</li>
                    </ul>
                </div>
            </div>
        </section>
        <section class="section tight">
            <div class="container">
                <div class="stats rv" style="margin-top:0;box-shadow:var(--sh1)">
                    <div class="stat"><span class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-rocket" />
                            </svg></span>
                        <div><b>80+</b><span>Production platforms</span></div>
                    </div>
                    <div class="stat"><span class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-layers" />
                            </svg></span>
                        <div><b>10</b><span>Service disciplines</span></div>
                    </div>
                    <div class="stat"><span class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-pin" />
                            </svg></span>
                        <div><b>UG</b><span>Based in Kampala</span></div>
                    </div>
                    <div class="stat"><span class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-globe" />
                            </svg></span>
                        <div><b>∞</b><span>Ambition to build for Africa</span></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section bg-lav">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">Our values</span>
                        <h2>The standards we bring to every build.</h2>
                    </div>
                    <p>These principles shape how we plan, design, communicate and deliver.</p>
                </div>
                <div class="grid g3">
                    <div class="card rv d1 tint1">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-target" />
                            </svg></div>
                        <h3>Purposeful</h3>
                        <p>Every feature must serve a real user need or organisational outcome.</p>
                    </div>
                    <div class="card rv d2 tint2">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-award" />
                            </svg></div>
                        <h3>Accountable</h3>
                        <p>Clear expectations, honest communication and work we stand behind.</p>
                    </div>
                    <div class="card rv d3 tint3">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-pen" />
                            </svg></div>
                        <h3>Craft-driven</h3>
                        <p>We sweat the details in code and in interface, because users feel both.</p>
                    </div>
                    <div class="card rv d1 tint4">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-shield" />
                            </svg></div>
                        <h3>Secure by default</h3>
                        <p>Protecting data and users is a design principle, not a checkbox.</p>
                    </div>
                    <div class="card rv d2 tint1">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-users" />
                            </svg></div>
                        <h3>Collaborative</h3>
                        <p>We work alongside your team, share progress and welcome challenge.</p>
                    </div>
                    <div class="card rv d3 tint2">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-clock" />
                            </svg></div>
                        <h3>Long-term minded</h3>
                        <p>We build for maintainability and stay for the next release.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section svc">
            <div class="container">
                <div class="sh rv center">
                    <div><span class="eyebrow">Our team</span>
                        <h2>Four disciplines. One accountable team.</h2>
                    </div>
                </div>
                <div class="grid g4">
                    <div class="card rv d1 tint1">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-code" />
                            </svg></div>
                        <h3>Engineering</h3>
                        <p>Backend, frontend and database specialists building clean, tested systems.</p>
                    </div>
                    <div class="card rv d2 tint2">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-pen" />
                            </svg></div>
                        <h3>Product design</h3>
                        <p>Research-led UI/UX that makes complexity feel simple.</p>
                    </div>
                    <div class="card rv d3 tint3">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-shield" />
                            </svg></div>
                        <h3>Quality & security</h3>
                        <p>Testing, review and hardening before anything goes live.</p>
                    </div>
                    <div class="card rv d4 tint4">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-life" />
                            </svg></div>
                        <h3>Delivery & support</h3>
                        <p>Project leadership, deployment and long-term maintenance.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section" id="team">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">Leadership</span>
                        <h2>The people accountable for your project.</h2>
                    </div>
                    <p>Every engagement has a named lead you can call.</p>
                </div>
                <div class="grid g4">
                    <div class="tcard rv d1">
                        <div class="av"><svg class="i" aria-hidden="true">
                                <use href="#i-user" />
                            </svg></div>
                        <h3>BUKENYA HUZAIFA</h3><span class="role">Founder & Managing Director</span>
                        <p>Sets technical direction and owns every client relationship.</p>
                    </div>
                    <div class="tcard rv d2">
                        <div class="av"><svg class="i" aria-hidden="true">
                                <use href="#i-code" />
                            </svg></div>
                        <h3>BUKENYA HUZAIFA</h3><span class="role">Head of Engineering</span>
                        <p>Leads backend, frontend and database delivery.</p>
                    </div>
                    <div class="tcard rv d3">
                        <div class="av"><svg class="i" aria-hidden="true">
                                <use href="#i-pen" />
                            </svg></div>
                        <h3>MUSASIZI HALID</h3><span class="role">Head of Product Design</span>
                        <p>Leads UI/UX research and design systems.</p>
                    </div>
                    <div class="tcard rv d4">
                        <div class="av"><svg class="i" aria-hidden="true">
                                <use href="#i-life" />
                            </svg></div>
                        <h3>MWEBAAZA SHAKIR</h3><span class="role">Head of Delivery & Support</span>
                        <p>Leads project delivery, deployment and ongoing support.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section tight clients">
            <div class="container">
                <div class="sh rv center">
                    <div><span class="eyebrow">Our clients</span>
                        <h2>Organisations that run on TechSate systems.</h2>
                    </div>
                    <p>Schools, examination bodies, institutions and businesses across Uganda.</p>
                </div>
                <div class="cl-grid rv"><a class="cl" style="--i:0" href="{{ url('work/umsc-sharia-directorate') }}"
                        aria-label="UMSC Sharia Directorate case study" title="UMSC Sharia Directorate"><img
                            src="{{ url('assets/img/clients/umsc-sharia-directorate.webp') }}" alt="UMSC Sharia Directorate logo"
                            width="317" height="400" loading="lazy" decoding="async"></a><a class="cl" style="--i:1"
                        href="{{ url('work/ugandan-sheikhs') }}" aria-label="Ugandan Sheikhs case study"
                        title="Ugandan Sheikhs"><img src="{{ url('assets/img/clients/ugandan-sheikhs.webp') }}"
                            alt="Ugandan Sheikhs logo" width="400" height="400" loading="lazy" decoding="async"></a><a
                        class="cl" style="--i:2" href="{{ url('work/smasa') }}" aria-label="SMASA case study" title="SMASA"><img
                            src="{{ url('assets/img/clients/smasa.webp') }}" alt="SMASA logo" width="392" height="400" loading="lazy"
                            decoding="async"></a><a class="cl" style="--i:3" href="{{ url('work/alhilal-online-academy') }}"
                        aria-label="Al-Hilal Online Academy case study" title="Al-Hilal Online Academy"><img
                            src="{{ url('assets/img/clients/alhilal-online-academy.webp') }}" alt="Al-Hilal Online Academy logo"
                            width="400" height="400" loading="lazy" decoding="async"></a><a class="cl" style="--i:4"
                        href="{{ url('work/iteb') }}" aria-label="ITEB case study" title="ITEB"><img
                            src="{{ url('assets/img/clients/iteb.webp') }}" alt="ITEB logo" width="381" height="387" loading="lazy"
                            decoding="async"></a><a class="cl" style="--i:5" href="{{ url('work/kamssa') }}"
                        aria-label="KAMSSA case study" title="KAMSSA"><img src="{{ url('assets/img/clients/kamssa.webp') }}"
                            alt="KAMSSA logo" width="400" height="400" loading="lazy" decoding="async"></a><a class="cl"
                        style="--i:6" href="{{ url('work/wakata') }}" aria-label="WAKATA case study" title="WAKATA"><img
                            src="{{ url('assets/img/clients/wakata.webp') }}" alt="WAKATA logo" width="400" height="384"
                            loading="lazy" decoding="async"></a><a class="cl" style="--i:7"
                        href="{{ url('work/lease-ventures') }}" aria-label="Lease Ventures case study"
                        title="Lease Ventures"><img src="{{ url('assets/img/clients/lease-ventures.webp') }}"
                            alt="Lease Ventures logo" width="400" height="307" loading="lazy" decoding="async"></a><a
                        class="cl" style="--i:8" href="{{ url('work/sozo') }}" aria-label="SOZO Property Consultants case study"
                        title="SOZO Property Consultants"><img src="{{ url('assets/img/clients/sozo.webp') }}"
                            alt="SOZO Property Consultants logo" width="240" height="240" loading="lazy"
                            decoding="async"></a><a class="cl" style="--i:9" href="{{ url('work/safemom') }}"
                        aria-label="SafeMom Uganda case study" title="SafeMom Uganda"><img
                            src="{{ url('assets/img/clients/safemom.webp') }}" alt="SafeMom Uganda logo" width="400" height="383"
                            loading="lazy" decoding="async"></a></div>
            </div>
        </section>
        <section class="section bg-lav testimonials">
            <div class="container">
                <div class="sh rv center">
                    <div><span class="eyebrow">Testimonials</span>
                        <h2>What clients say about working with us.</h2>
                    </div>
                </div>
                <div class="grid g3 tm-grid">
                    <figure class="tm rv d1">
                        <blockquote>“We no longer chase balances through notebooks. Every sale, payment and receipt is
                            in one place, and the team knows who is due each day.”</blockquote>
                        <figcaption><span class="cl-mark"><img src="{{ url('assets/img/clients/sozo.webp') }}" alt="" width="240"
                                    height="240" loading="lazy" decoding="async"></span>
                            <div><b>Director, Sozo Properties</b><span>SOZO Property Consultants</span></div>
                        </figcaption>
                    </figure>
                    <figure class="tm rv d2">
                        <blockquote>“Registration, approval and certificates now run through one system, and we can see
                            at a glance which schools are ready.”</blockquote>
                        <figcaption><span class="cl-mark"><img src="{{ url('assets/img/clients/iteb.webp') }}" alt="" width="381"
                                    height="387" loading="lazy" decoding="async"></span>
                            <div><b>Director, Prof.Dr.Ziyad Swaleh Lubanga</b><span>ITEB</span></div>
                        </figcaption>
                    </figure>
                    <figure class="tm rv d3">
                        <blockquote>“Customers browse the fleet, then message us on WhatsApp straight from the site.
                            Enquiries arrive ready to act on.”</blockquote>
                        <figcaption><span class="cl-mark"><img src="{{ url('assets/img/clients/lease-ventures.webp') }}" alt=""
                                    width="400" height="307" loading="lazy" decoding="async"></span>
                            <div><b>Director, Mr.Andrew</b><span>Lease Ventures</span></div>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>
        <section class="section tight" id="company">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">Company details</span>
                        <h2>Find us, call us, or message us.</h2>
                    </div>
                    <p>We are based in Kampala and work with clients across Uganda.</p>
                </div>
                <div class="cdet rv">
                    <div class="cd"><span class="ico"><svg class="i" aria-hidden="true">
                                <use href="#i-pin" />
                            </svg></span>
                        <h3>Office</h3>
                        <p>TechSate Technologies<br>Sky City Building, P.O Box 960248<br>Bwaise, Kawempe Division,
                            Kampala<br>Uganda</p><a class="tlink"
                            href="https://www.google.com/maps/search/?api=1&query=Sky+City+Building+Bwaise+Kawempe+Kampala+Uganda"
                            target="_blank" rel="noreferrer">Get directions <svg class="i" aria-hidden="true">
                                <use href="#i-arrow-up-right" />
                            </svg></a>
                    </div>
                    <div class="cd"><span class="ico"><svg class="i" aria-hidden="true">
                                <use href="#i-phone" />
                            </svg></span>
                        <h3>Phone</h3>
                        <div class="plist"><a href="tel:+256702082209"><b>+256 702 082 209</b><small>Primary
                                    line</small></a><a href="tel:+256702859495"><b>+256 702 859 495</b><small>Secondary
                                    line</small></a><a href="tel:+256701098373"><b>+256 701 098 373</b><small>Alternate
                                    line</small></a></div>
                    </div>
                    <div class="cd"><span class="ico"><svg class="i" aria-hidden="true">
                                <use href="#i-mail" />
                            </svg></span>
                        <h3>Email &amp; chat</h3>
                        <div class="plist"><a href="mailto:hello@techsate.com"><b>hello@techsate.com</b><small>General
                                    enquiries</small></a><a href="https://wa.me/256702082209" target="_blank"
                                rel="noreferrer"><b>WhatsApp</b><small>+256 702 082 209</small></a></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section tight">
            <div class="container">
                <div class="quote rv"><span class="eyebrow on-dark">Our vision</span>
                    <blockquote>Our vision is a continent where every institution, large or small, runs on software that
                        is secure, beautiful and built to last.</blockquote>
                    <p>TechSate vision</p>
                </div>
            </div>
        </section>
        <section class="section tight">
            <div class="container">
                <div class="cta rv">
                    <div>
                        <h2>Have a system to build? Let's give it the right foundation.</h2>
                        <p>Tell us about your organisation, your users and the outcome you need. We'll respond within
                            one business day with a clear next step.</p>
                    </div>
                    <div class="acts"><a class="btn btn-light" href="{{ url('start-project') }}">Start a project <svg
                                class="i  fl" aria-hidden="true">
                                <use href="#i-arrow-up-right" />
                            </svg></a><a class="btn btn-outline-l" href="{{ url('contact') }}">Talk to our team</a></div>
                </div>
            </div>
        </section>
    </main>
@endsection
