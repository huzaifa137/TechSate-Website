@extends('layouts.site', ['nav' => '/'])

@section('meta')
<title>TechSate Technologies | Software for institutions that matter</title>
    <meta name="description"
        content="TechSate Technologies designs and engineers secure, scalable software for government, education, NGOs, finance and enterprise from Kampala, Uganda.">
    <meta name="theme-color" content="#071836">
    <meta property="og:title" content="TechSate Technologies | Software for institutions that matter">
    <meta property="og:description"
        content="TechSate Technologies designs and engineers secure, scalable software for government, education, NGOs, finance and enterprise from Kampala, Uganda.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="TechSate Technologies">
    <meta name="twitter:card" content="summary_large_image">
    
    
    
    
    
    <link rel="canonical" href="https://www.techsate.com/">
    <meta property="og:image" content="https://www.techsate.com/assets/img/og-image.png">
    <meta property="og:url" content="https://www.techsate.com/">
    
    
    
    
    
    <script
        type="application/ld+json">{"@@context": "https://schema.org", "@@type": "Organization", "name": "TechSate Technologies", "url": "https://www.techsate.com", "slogan": "Smart Solutions. Smarter Future.", "address": {"@@type": "PostalAddress", "streetAddress": "Sky City Building, Bwaise, Kawempe Division", "postOfficeBoxNumber": "960248", "addressLocality": "Kampala", "addressCountry": "UG"}, "email": "hello@techsate.com", "telephone": ["+256702082209", "+256702859495", "+256701098373"]}</script>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ url('assets/css/showcase.css') }}">
<link rel="stylesheet" href="{{ url('assets/css/work-showcase.css') }}">
<link rel="stylesheet" href="{{ url('assets/css/sectors-carousel.css') }}">
@endsection

@section('content')
<main id="main">
        <section class="hero">
            <div class="container hero-grid">
                <div class="rv"><span class="eyebrow">Software engineering Firm · Kampala, Uganda</span>
                    <h1>Digital systems built for <span class="grad">institutions that matter.</span></h1>
                    <p class="lead">TechSate Technologies designs and engineers secure, scalable software for government
                        bodies, universities, NGOs, banks and growing enterprises across Africa and beyond.</p>
                    <div class="hero-cta"><a class="btn btn-primary" href="{{ url('start-project') }}">Start a project <svg
                                class="i  fl" aria-hidden="true">
                                <use href="#i-arrow-up-right" />
                            </svg></a><a class="btn btn-ghost" href="{{ url('work') }}"><svg class="i " aria-hidden="true">
                                <use href="#i-play" />
                            </svg> View our work</a></div>
                    <div class="proof">
                        <div class="chips"><i style="background:#2458d6">UM</i><i style="background:#0a7db0">SM</i><i
                                style="background:#5b5ff0">UG</i><i style="background:#0a8460">AH</i></div>
                        <p><b>Four production platforms</b> across education,<br>institutional and media sectors.</p>
                    </div>
                </div>
                <div class="showcase rv d2" id="showcase" tabindex="0" role="region" aria-roledescription="carousel"
                    aria-label="Featured TechSate projects">
                    <div class="sc-glow g1"></div>
                    <div class="sc-glow g2"></div>
                    <div class="sc-orb a"></div>
                    <div class="sc-orb b"></div>
                    <div class="sc-cube"></div>
                    <div class="sc-chip a"><span class="live"></span> Live in production</div>
                    <div class="sc-chip b"><svg class="i" aria-hidden="true">
                            <use href="#i-monitor" />
                        </svg><svg class="i" aria-hidden="true">
                            <use href="#i-smartphone" />
                        </svg> Desktop + mobile</div>
                    <div class="sc-stage">
                        <article class="sc-slide" data-pos="0" data-name="UMSC Sharia Directorate"
                            data-tag="Faith &amp; Community"
                            data-desc="A secure records and workflow platform for the Sharia Directorate of the Uganda Muslim Supreme Council."
                            data-href="{{ url('work/umsc-sharia-directorate') }}" aria-roledescription="slide"
                            aria-label="1 of 10" aria-hidden="false">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> UMSC Sharia Directorate</span></div>
                                    <div class="sc-shot"><img
                                            src="{{ url('assets/img/showcase/umsc-sharia-directorate-desktop.webp') }}"
                                            alt="UMSC Sharia Directorate on desktop" width="1400" height="875"
                                            draggable="false" decoding="async" fetchpriority="high"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/showcase/umsc-sharia-directorate-mobile.webp') }}"
                                            alt="UMSC Sharia Directorate on mobile" width="420" height="860"
                                            draggable="false" decoding="async" loading="eager"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/umsc-sharia-directorate') }}" draggable="false"
                                    aria-label="UMSC Sharia Directorate case study" tabindex="0"></a>
                            </div>
                        </article>
                        <article class="sc-slide" data-pos="1" data-name="SMASA" data-tag="Education"
                            data-desc="A modular school management system connecting administrators, teachers, parents and students."
                            data-href="{{ url('work/smasa') }}" aria-roledescription="slide" aria-label="2 of 10"
                            aria-hidden="true">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> SMASA</span></div>
                                    <div class="sc-shot"><img src="{{ url('assets/img/showcase/smasa-desktop.webp') }}"
                                            alt="SMASA on desktop" width="1400" height="875" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/showcase/smasa-mobile.webp') }}"
                                            alt="SMASA on mobile" width="420" height="860" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/smasa') }}" draggable="false" aria-label="SMASA case study"
                                    tabindex="-1"></a>
                            </div>
                        </article>
                        <article class="sc-slide" data-pos="2" data-name="Al-Hilal Online Academy" data-tag="Education"
                            data-desc="An online academy delivering structured courses, lessons and progress tracking to students anywhere."
                            data-href="{{ url('work/alhilal-online-academy') }}" aria-roledescription="slide"
                            aria-label="3 of 10" aria-hidden="true">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> Al-Hilal Online Academy</span></div>
                                    <div class="sc-shot"><img
                                            src="{{ url('assets/img/showcase/alhilal-online-academy-desktop.webp') }}"
                                            alt="Al-Hilal Online Academy on desktop" width="1400" height="875"
                                            draggable="false" decoding="async" loading="lazy"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/showcase/alhilal-online-academy-mobile.webp') }}"
                                            alt="Al-Hilal Online Academy on mobile" width="420" height="860"
                                            draggable="false" decoding="async" loading="lazy"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/alhilal-online-academy') }}" draggable="false"
                                    aria-label="Al-Hilal Online Academy case study" tabindex="-1"></a>
                            </div>
                        </article>
                        <article class="sc-slide" data-pos="3" data-name="Ugandan Sheikhs"
                            data-tag="Media &amp; Community"
                            data-desc="A lecture and book streaming platform that brings Ugandan scholars’ teaching to listeners everywhere."
                            data-href="{{ url('work/ugandan-sheikhs') }}" aria-roledescription="slide" aria-label="4 of 10"
                            aria-hidden="true">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> Ugandan Sheikhs</span></div>
                                    <div class="sc-shot"><img src="{{ url('assets/img/showcase/ugandan-sheikhs-desktop.webp') }}"
                                            alt="Ugandan Sheikhs on desktop" width="1400" height="875" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/showcase/ugandan-sheikhs-mobile.webp') }}"
                                            alt="Ugandan Sheikhs on mobile" width="420" height="860" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/ugandan-sheikhs') }}" draggable="false"
                                    aria-label="Ugandan Sheikhs case study" tabindex="-1"></a>
                            </div>
                        </article>
                        <article class="sc-slide" data-pos="hide" data-name="ITEB" data-tag="Examinations"
                            data-desc="Registration, approval and certification for the Idaad and Thanawi Examinations Board (U) and its schools."
                            data-href="{{ url('work/iteb') }}" aria-roledescription="slide" aria-label="5 of 10"
                            aria-hidden="true">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> ITEB</span></div>
                                    <div class="sc-shot"><img src="{{ url('assets/img/projects/iteb-desktop.webp') }}"
                                            alt="ITEB on desktop" width="1400" height="875" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/projects/iteb-mobile.webp') }}"
                                            alt="ITEB on mobile" width="420" height="860" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/iteb') }}" draggable="false" aria-label="ITEB case study"
                                    tabindex="-1"></a>
                            </div>
                        </article>
                        <article class="sc-slide" data-pos="hide" data-name="KAMSSA" data-tag="Examinations"
                            data-desc="Subject registration, marks entry, grading and reporting across the bureau’s member schools."
                            data-href="{{ url('work/kamssa') }}" aria-roledescription="slide" aria-label="6 of 10"
                            aria-hidden="true">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> KAMSSA</span></div>
                                    <div class="sc-shot"><img src="{{ url('assets/img/projects/kamssa-desktop.webp') }}"
                                            alt="KAMSSA on desktop" width="1400" height="875" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/projects/kamssa-mobile.webp') }}"
                                            alt="KAMSSA on mobile" width="420" height="860" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/kamssa') }}" draggable="false"
                                    aria-label="KAMSSA case study" tabindex="-1"></a>
                            </div>
                        </article>
                        <article class="sc-slide" data-pos="hide" data-name="WAKATA" data-tag="Commerce"
                            data-desc="An online bookshop and exam-prep store with a full back office for orders, payments and deliveries."
                            data-href="{{ url('work/wakata') }}" aria-roledescription="slide" aria-label="7 of 10"
                            aria-hidden="true">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> WAKATA</span></div>
                                    <div class="sc-shot"><img src="{{ url('assets/img/projects/wakata-desktop.webp') }}"
                                            alt="WAKATA on desktop" width="1400" height="875" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/projects/wakata-mobile.webp') }}"
                                            alt="WAKATA on mobile" width="420" height="860" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/wakata') }}" draggable="false"
                                    aria-label="WAKATA case study" tabindex="-1"></a>
                            </div>
                        </article>
                        <article class="sc-slide" data-pos="-3" data-name="SOZO Property Consultants"
                            data-tag="Real Estate"
                            data-desc="Land and property sales: plots, houses, instalment payments, receipts and client follow-up in one system."
                            data-href="{{ url('work/sozo') }}" aria-roledescription="slide" aria-label="8 of 10"
                            aria-hidden="true">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> SOZO Property Consultants</span></div>
                                    <div class="sc-shot"><img src="{{ url('assets/img/projects/sozo-desktop.webp') }}"
                                            alt="SOZO Property Consultants on desktop" width="1400" height="875"
                                            draggable="false" decoding="async" loading="lazy"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/projects/sozo-mobile.webp') }}"
                                            alt="SOZO Property Consultants on mobile" width="420" height="860"
                                            draggable="false" decoding="async" loading="lazy"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/sozo') }}" draggable="false"
                                    aria-label="SOZO Property Consultants case study" tabindex="-1"></a>
                            </div>
                        </article>
                        <article class="sc-slide" data-pos="-2" data-name="SafeMom Uganda" data-tag="NGO &amp; Health"
                            data-desc="A public website presenting programmes, expansion plans and impact, with clear routes to get support or give."
                            data-href="{{ url('work/safemom') }}" aria-roledescription="slide" aria-label="9 of 10"
                            aria-hidden="true">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> SafeMom Uganda</span></div>
                                    <div class="sc-shot"><img src="{{ url('assets/img/projects/safemom-desktop.webp') }}"
                                            alt="SafeMom Uganda on desktop" width="1400" height="875" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/projects/safemom-mobile.webp') }}"
                                            alt="SafeMom Uganda on mobile" width="420" height="860" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/safemom') }}" draggable="false"
                                    aria-label="SafeMom Uganda case study" tabindex="-1"></a>
                            </div>
                        </article>
                        <article class="sc-slide" data-pos="-1" data-name="Lease Ventures" data-tag="Business"
                            data-desc="A vehicle leasing showcase with a browsable fleet, quote requests and instant WhatsApp enquiries."
                            data-href="{{ url('work/lease-ventures') }}" aria-roledescription="slide" aria-label="10 of 10"
                            aria-hidden="true">
                            <div class="sc-in">
                                <div class="sc-device browser">
                                    <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i"
                                                aria-hidden="true">
                                                <use href="#i-lock" />
                                            </svg> Lease Ventures</span></div>
                                    <div class="sc-shot"><img src="{{ url('assets/img/projects/lease-ventures-desktop.webp') }}"
                                            alt="Lease Ventures on desktop" width="1400" height="875" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <div class="sc-phone">
                                    <div class="scr"><img src="{{ url('assets/img/projects/lease-ventures-mobile.webp') }}"
                                            alt="Lease Ventures on mobile" width="420" height="860" draggable="false"
                                            decoding="async" loading="lazy"></div>
                                </div>
                                <a class="sc-hit" href="{{ url('work/lease-ventures') }}" draggable="false"
                                    aria-label="Lease Ventures case study" tabindex="-1"></a>
                            </div>
                        </article>
                        <div class="sc-hint" aria-hidden="true"><span class="hw"><svg class="i">
                                    <use href="#i-arrow-right" />
                                </svg></span> Swipe or drag to explore</div>
                    </div>
                    <div class="sc-panel" aria-live="polite">
                        <div class="sc-meta">
                            <span class="sc-tag">Faith &amp; Community</span>
                            <h3 class="sc-title">UMSC Sharia Directorate</h3>
                            <p class="sc-desc">A secure records and workflow platform for the Sharia Directorate of the
                                Uganda Muslim Supreme Council.</p>
                        </div>
                        <a class="sc-go" href="{{ url('work/umsc-sharia-directorate') }}"
                            aria-label="View the UMSC Sharia Directorate case study"><svg class="i" aria-hidden="true">
                                <use href="#i-arrow-up-right" />
                            </svg></a>
                    </div>
                    <div class="sc-ctl">
                        <button class="sc-arrow prev" type="button" aria-label="Previous project"><svg class="i"
                                aria-hidden="true">
                                <use href="#i-arrow-right" />
                            </svg></button>
                        <div class="sc-dots">
                            <button class="sc-dot on" type="button"
                                aria-label="Show UMSC Sharia Directorate"><b><i></i></b></button>
                            <button class="sc-dot" type="button" aria-label="Show SMASA"><b><i></i></b></button>
                            <button class="sc-dot" type="button"
                                aria-label="Show Al-Hilal Online Academy"><b><i></i></b></button>
                            <button class="sc-dot" type="button"
                                aria-label="Show Ugandan Sheikhs"><b><i></i></b></button>
                            <button class="sc-dot" type="button" aria-label="Show ITEB"><b><i></i></b></button>
                            <button class="sc-dot" type="button" aria-label="Show KAMSSA"><b><i></i></b></button>
                            <button class="sc-dot" type="button" aria-label="Show WAKATA"><b><i></i></b></button>
                            <button class="sc-dot" type="button"
                                aria-label="Show SOZO Property Consultants"><b><i></i></b></button>
                            <button class="sc-dot" type="button"
                                aria-label="Show SafeMom Uganda"><b><i></i></b></button>
                            <button class="sc-dot" type="button"
                                aria-label="Show Lease Ventures"><b><i></i></b></button>
                        </div>
                        <button class="sc-arrow next" type="button" aria-label="Next project"><svg class="i"
                                aria-hidden="true">
                                <use href="#i-arrow-right" />
                            </svg></button>
                        <span class="sc-count"><b>01</b> / 10</span>
                    </div>
                </div>
            </div>
            <div class="wave"><svg viewBox="0 0 1440 70" preserveAspectRatio="none">
                    <path fill="#ffffff" d="M0 40C240 80 480 0 720 30s480 50 720 0V70H0z" />
                </svg></div>
        </section>
        <div class="container">
            <div class="stats rv">
                <div class="stat"><span class="ico"><svg class="i " aria-hidden="true">
                            <use href="#i-rocket" />
                        </svg></span>
                    <div><b data-count="80" data-suf="+">80+</b><span>Production platforms delivered</span></div>
                </div>
                <div class="stat"><span class="ico"><svg class="i " aria-hidden="true">
                            <use href="#i-layers" />
                        </svg></span>
                    <div><b data-count="10" data-suf="">10</b><span>Core service disciplines</span></div>
                </div>
                <div class="stat"><span class="ico"><svg class="i " aria-hidden="true">
                            <use href="#i-users" />
                        </svg></span>
                    <div><b data-count="10" data-suf="">10</b><span>Sectors we build for</span></div>
                </div>
                <div class="stat"><span class="ico"><svg class="i " aria-hidden="true">
                            <use href="#i-shield" />
                        </svg></span>
                    <div><b data-count="100" data-suf="%">100%</b><span>Custom-built, never templated</span></div>
                </div>
            </div>
        </div>
        <section class="strip">
            <div class="container">
                <div class="lbl">Trusted by institutions across</div>
                <div class="marq">
                    <div class="track"><span><svg class="i " aria-hidden="true">
                                <use href="#i-landmark" />
                            </svg>Government & public sector</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-grad" />
                            </svg>Universities & schools</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-wallet" />
                            </svg>Banks & SACCOs</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-heart" />
                            </svg>NGOs & development</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-moon" />
                            </svg>Faith & community bodies</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-activity" />
                            </svg>Healthcare</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-headphones" />
                            </svg>Media & publishing</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-briefcase" />
                            </svg>Enterprise & retail</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-landmark" />
                            </svg>Government & public sector</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-grad" />
                            </svg>Universities & schools</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-wallet" />
                            </svg>Banks & SACCOs</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-heart" />
                            </svg>NGOs & development</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-moon" />
                            </svg>Faith & community bodies</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-activity" />
                            </svg>Healthcare</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-headphones" />
                            </svg>Media & publishing</span><span><svg class="i " aria-hidden="true">
                                <use href="#i-briefcase" />
                            </svg>Enterprise & retail</span></div>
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
        <section class="section svc">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">What we build</span>
                        <h2>Everything a serious digital programme needs, under one roof.</h2>
                    </div>
                    <p>From first workshop to long-term support, one accountable team handles strategy, design,
                        engineering and operations.</p>
                </div>
                <div class="grid g3"><a class="card rv d1 tint1" href="{{ url('services/enterprise-systems') }}"
                        style="text-decoration:none"><span class="num">01</span>
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-layers" />
                            </svg></div>
                        <h3>Enterprise & Management Systems</h3>
                        <p>Workflow, records and reporting platforms built around how your organisation actually works.
                        </p><span class="tlink">Learn more <svg class="i  fl" aria-hidden="true">
                                <use href="#i-arrow-right" />
                            </svg></span>
                    </a><a class="card rv d2 tint2" href="{{ url('services/web-platforms') }}"
                        style="text-decoration:none"><span class="num">02</span>
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-globe" />
                            </svg></div>
                        <h3>Web Platforms & Portals</h3>
                        <p>Secure portals, e-learning platforms and public-facing websites that scale.</p><span
                            class="tlink">Learn more <svg class="i  fl" aria-hidden="true">
                                <use href="#i-arrow-right" />
                            </svg></span>
                    </a><a class="card rv d3 tint3" href="{{ url('services/mobile-apps') }}" style="text-decoration:none"><span
                            class="num">03</span>
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-smartphone" />
                            </svg></div>
                        <h3>Mobile & Progressive Apps</h3>
                        <p>Installable mobile experiences with push notifications and offline-friendly design.</p><span
                            class="tlink">Learn more <svg class="i  fl" aria-hidden="true">
                                <use href="#i-arrow-right" />
                            </svg></span>
                    </a><a class="card rv d1 tint4" href="{{ url('services/ui-ux-design') }}" style="text-decoration:none"><span
                            class="num">04</span>
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-pen" />
                            </svg></div>
                        <h3>Product Design (UI/UX)</h3>
                        <p>Research-led interfaces and design systems that make complex tasks feel simple.</p><span
                            class="tlink">Learn more <svg class="i  fl" aria-hidden="true">
                                <use href="#i-arrow-right" />
                            </svg></span>
                    </a><a class="card rv d2 tint5" href="{{ url('services/integrations-api') }}"
                        style="text-decoration:none"><span class="num">05</span>
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-plug" />
                            </svg></div>
                        <h3>Integrations & APIs</h3>
                        <p>Connect payments, messaging, identity and legacy systems through clean APIs.</p><span
                            class="tlink">Learn more <svg class="i  fl" aria-hidden="true">
                                <use href="#i-arrow-right" />
                            </svg></span>
                    </a><a class="card rv d3 tint6" href="{{ url('services/cloud-support') }}"
                        style="text-decoration:none"><span class="num">06</span>
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-cloud" />
                            </svg></div>
                        <h3>Cloud, Hosting & Support</h3>
                        <p>Deployment, monitoring, backups and long-term maintenance you can rely on.</p><span
                            class="tlink">Learn more <svg class="i  fl" aria-hidden="true">
                                <use href="#i-arrow-right" />
                            </svg></span>
                    </a></div>
            </div>
        </section>
        <section class="section bg-lav">
            <div class="container show">
                <div class="rv"><span class="eyebrow">Product experience</span>
                    <h2 style="margin-top:16px">Platforms your teams will actually enjoy using.</h2>
                    <p class="lead2">Government-grade structure with consumer-grade design. We obsess over the
                        interfaces that staff, citizens, students and customers touch every day.</p>
                    <div class="sw">
                        <div class="it"><span class="ico"><svg class="i " aria-hidden="true">
                                    <use href="#i-lock" />
                                </svg></span>
                            <div><b>Role-based by design</b><span>Every user sees exactly what their role requires,
                                    nothing more.</span></div>
                        </div>
                        <div class="it"><span class="ico"><svg class="i " aria-hidden="true">
                                    <use href="#i-chart" />
                                </svg></span>
                            <div><b>Dashboards that tell the story</b><span>Live reporting replaces manual spreadsheets
                                    and monthly compilation.</span></div>
                        </div>
                        <div class="it"><span class="ico"><svg class="i " aria-hidden="true">
                                    <use href="#i-bell" />
                                </svg></span>
                            <div><b>Mobile and notification ready</b><span>Responsive layouts and push notifications
                                    keep everyone in the loop.</span></div>
                        </div>
                    </div><a class="btn btn-primary" href="{{ url('services/enterprise-systems') }}">Explore enterprise systems
                        <svg class="i  fl" aria-hidden="true">
                            <use href="#i-arrow-right" />
                        </svg></a>
                </div>
                <div class="vis rv d2">
                    <div class="blob"></div>
                    <div class="browser">
                        <div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i " aria-hidden="true">
                                    <use href="#i-lock" />
                                </svg> smasa.school/overview</span></div>
                        <div class="shot"><img src="{{ url('assets/img/projects/smasa-desktop.png') }}"
                                alt="SMASA school management platform interface" loading="lazy"></div>
                    </div>
                    <div class="phone ov">
                        <div class="scr real"><img src="{{ url('assets/img/projects/smasa-mobile.jpg') }}"
                                alt="SMASA mobile app screenshot" loading="lazy"></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section work-sec" id="work">
            <div class="work-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i><i class="b3"></i></div>
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">Selected work</span>
                        <h2>Real systems, in daily use.</h2>
                    </div>
                    <p>A selection of platforms designed and built by TechSate. Each one started as a brief and became
                        software people rely on.</p>
                </div>
                <div class="wk-bar rv">
                    <div class="wk-filters" data-wk-filters role="group" aria-label="Filter projects by sector"></div>
                    <span class="wk-count" data-wk-count aria-live="polite"></span>
                </div>
                <div class="wk-grid" data-wk-grid>
                    <a class="wk-card rv d1" data-cat="institutional" href="{{ url('work/umsc-sharia-directorate') }}"
                        style="--rgb:18,170,130">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/showcase/umsc-sharia-directorate-desktop.webp') }}"
                                alt="UMSC Sharia Directorate platform on desktop" width="1400" height="626"
                                decoding="async">
                            <span class="wk-chip">Institutional platform</span>
                            <span class="wk-idx" aria-hidden="true">01</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/showcase/umsc-sharia-directorate-mobile.webp') }}"
                                    alt="UMSC Sharia Directorate on mobile" width="420" height="841" loading="lazy"
                                    decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>UMSC Sharia Directorate</h3>
                            <p>A secure records and workflow platform for the Sharia Directorate of the Uganda Muslim
                                Supreme Council.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                    <a class="wk-card rv d2" data-cat="media knowledge" href="{{ url('work/ugandan-sheikhs') }}"
                        style="--rgb:25,150,220">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/showcase/ugandan-sheikhs-desktop.webp') }}"
                                alt="Ugandan Sheikhs platform on desktop" width="1400" height="817" decoding="async">
                            <span class="wk-chip">Knowledge & media platform</span>
                            <span class="wk-idx" aria-hidden="true">02</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/showcase/ugandan-sheikhs-mobile.webp') }}"
                                    alt="Ugandan Sheikhs on mobile" width="420" height="952" loading="lazy"
                                    decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>Ugandan Sheikhs</h3>
                            <p>A lecture and book streaming platform that brings Ugandan scholars’ teaching to listeners
                                everywhere.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                    <a class="wk-card rv d3" data-cat="education institutional" href="{{ url('work/smasa') }}"
                        style="--rgb:123,92,240">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/showcase/smasa-desktop.webp') }}"
                                alt="SMASA platform on desktop" width="1400" height="641" loading="lazy"
                                decoding="async">
                            <span class="wk-chip">School management system</span>
                            <span class="wk-idx" aria-hidden="true">03</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/showcase/smasa-mobile.webp') }}"
                                    alt="SMASA on mobile" width="420" height="787" loading="lazy"
                                    decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>SMASA</h3>
                            <p>A modular school management system connecting administrators, teachers, parents and
                                students.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                    <a class="wk-card rv d1" data-cat="education" href="{{ url('work/alhilal-online-academy') }}"
                        style="--rgb:240,88,122">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/showcase/alhilal-online-academy-desktop.webp') }}"
                                alt="Al-Hilal Online Academy platform on desktop" width="1400" height="635"
                                loading="lazy" decoding="async">
                            <span class="wk-chip">Online learning platform</span>
                            <span class="wk-idx" aria-hidden="true">04</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/showcase/alhilal-online-academy-mobile.webp') }}"
                                    alt="Al-Hilal Online Academy on mobile" width="420" height="924" loading="lazy"
                                    decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>Al-Hilal Online Academy</h3>
                            <p>An online academy platform delivering structured courses, lessons and progress tracking
                                to students anywhere.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                    <a class="wk-card rv d2" data-cat="education institutional" href="{{ url('work/iteb') }}"
                        style="--rgb:36,88,214">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/projects/iteb-desktop.webp') }}"
                                alt="ITEB platform on desktop" width="1800" height="807" loading="lazy"
                                decoding="async">
                            <span class="wk-chip">Examination board system</span>
                            <span class="wk-idx" aria-hidden="true">05</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/projects/iteb-mobile.webp') }}" alt="ITEB on mobile"
                                    width="360" height="796" loading="lazy" decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>ITEB</h3>
                            <p>A registration, approval and certification platform for the Idaad and Thanawi
                                Examinations Board (U), serving well over a hundred schools.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                    <a class="wk-card rv d3" data-cat="education institutional" href="{{ url('work/kamssa') }}"
                        style="--rgb:18,170,130">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/projects/kamssa-desktop.webp') }}"
                                alt="KAMSSA platform on desktop" width="1800" height="814" loading="lazy"
                                decoding="async">
                            <span class="wk-chip">Examinations management system</span>
                            <span class="wk-idx" aria-hidden="true">06</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/projects/kamssa-mobile.webp') }}"
                                    alt="KAMSSA on mobile" width="424" height="904" loading="lazy"
                                    decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>KAMSSA</h3>
                            <p>An examinations platform for the Kampala Integrated Secondary Schools Examinations
                                Bureau: subject registration, marks entry, grading and reports.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                    <a class="wk-card rv d1" data-cat="commerce education" href="{{ url('work/wakata') }}"
                        style="--rgb:240,130,60">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/projects/wakata-desktop.webp') }}"
                                alt="WAKATA platform on desktop" width="1800" height="819" loading="lazy"
                                decoding="async">
                            <span class="wk-chip">Educational e-commerce platform</span>
                            <span class="wk-idx" aria-hidden="true">07</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/projects/wakata-mobile.webp') }}"
                                    alt="WAKATA on mobile" width="365" height="788" loading="lazy"
                                    decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>WAKATA</h3>
                            <p>An online bookshop and exam-prep store with a full back office for books, past papers,
                                exam sets, orders, payments and deliveries.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                    <a class="wk-card rv d2" data-cat="automotive commerce" href="{{ url('work/lease-ventures') }}"
                        style="--rgb:240,70,80">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/projects/lease-ventures-desktop.webp') }}"
                                alt="Lease Ventures platform on desktop" width="1800" height="968" loading="lazy"
                                decoding="async">
                            <span class="wk-chip">Vehicle leasing website</span>
                            <span class="wk-idx" aria-hidden="true">08</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/projects/lease-ventures-mobile.webp') }}"
                                    alt="Lease Ventures on mobile" width="378" height="805" loading="lazy"
                                    decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>Lease Ventures</h3>
                            <p>A showcase website for a vehicle leasing business, with a browsable fleet, quote requests
                                and instant WhatsApp enquiries.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                    <a class="wk-card rv d3" data-cat="realestate" href="{{ url('work/sozo') }}" style="--rgb:245,165,36">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/projects/sozo-desktop.webp') }}"
                                alt="SOZO Property Consultants platform on desktop" width="1800" height="817"
                                loading="lazy" decoding="async">
                            <span class="wk-chip">Real estate management system</span>
                            <span class="wk-idx" aria-hidden="true">09</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/projects/sozo-mobile.webp') }}"
                                    alt="SOZO Property Consultants on mobile" width="348" height="797" loading="lazy"
                                    decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>SOZO Property Consultants</h3>
                            <p>A land and property sales platform: plots, houses, instalment payments, receipts and
                                client follow-up in one system.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                    <a class="wk-card rv d1" data-cat="ngo" href="{{ url('work/safemom') }}" style="--rgb:230,70,120">
                        <div class="wk-media">
                            <img class="wk-shot" src="{{ url('assets/img/projects/safemom-desktop.webp') }}"
                                alt="SafeMom Uganda platform on desktop" width="1800" height="848" loading="lazy"
                                decoding="async">
                            <span class="wk-chip">NGO website</span>
                            <span class="wk-idx" aria-hidden="true">10</span>
                            <span class="wk-phone"><img src="{{ url('assets/img/projects/safemom-mobile.webp') }}"
                                    alt="SafeMom Uganda on mobile" width="407" height="880" loading="lazy"
                                    decoding="async"></span>
                        </div>
                        <div class="wk-body">
                            <h3>SafeMom Uganda</h3>
                            <p>A public website for SafeMom Uganda presenting its programmes, expansion plan and impact,
                                with clear routes to get support or donate.</p>
                            <span class="wk-go">View case study <span class="wk-arr"><svg class="i" aria-hidden="true">
                                        <use href="#i-arrow-right" />
                                    </svg></span></span>
                        </div>
                    </a>
                </div>
                <div style="text-align:center;margin-top:50px"><a class="btn btn-light" href="{{ url('work') }}">See all
                        projects <svg class="i" aria-hidden="true">
                            <use href="#i-arrow-right" />
                        </svg></a></div>
            </div>
        </section>
        <section class="section bg-lav">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">Why TechSate</span>
                        <h2>Built to the standard serious clients expect.</h2>
                    </div>
                    <p>Government bodies, universities and banks have a high bar. Here is how we meet it.</p>
                </div>
                <div class="bento">
                    <div class="b s4 dark rv">
                        <div class="eyebrow on-dark">Engineering</div>
                        <h2 style="margin-top:16px;font-size:2.2rem">Engineered like infrastructure, not like a website.
                        </h2>
                        <p style="max-width:560px">Clean architecture, versioned code, automated deployments and
                            documented decisions, so your system stays maintainable long after launch.</p>
                        <div class="code"><span class="c">// Role-based access, enforced server-side</span>
                            <span class="k">Route</span>::<span class="f">middleware</span>([<span
                                class="s">'auth'</span>, <span class="s">'role:registrar'</span>])
                            -&gt;<span class="f">group</span>(<span class="k">function</span> () {
                            <span class="k">Route</span>::<span class="f">resource</span>(<span
                                class="s">'records'</span>, RecordController::<span class="k">class</span>);
                            });
                        </div>
                        <div class="mini"><span><svg class="i " aria-hidden="true">
                                    <use href="#i-code" />
                                </svg> Laravel</span><span><svg class="i " aria-hidden="true">
                                    <use href="#i-database" />
                                </svg> MySQL</span><span><svg class="i " aria-hidden="true">
                                    <use href="#i-plug" />
                                </svg> REST APIs</span><span><svg class="i " aria-hidden="true">
                                    <use href="#i-branch" />
                                </svg> Git workflow</span></div>
                    </div>
                    <div class="b s2 rv d1">
                        <div class="ico"
                            style="width:56px;height:56px;border-radius:17px;background:var(--lav2);color:var(--blue);display:grid;place-items:center;margin-bottom:22px;font-size:1.4rem">
                            <svg class="i " aria-hidden="true">
                                <use href="#i-shield" />
                            </svg>
                        </div>
                        <h3>Security by default</h3>
                        <p>Authentication, permissions, validation and audit trails are part of the foundation, never an
                            afterthought.</p>
                        <ul class="ul">
                            <li><svg class="i " aria-hidden="true">
                                    <use href="#i-check-circle" />
                                </svg>Role-based access control</li>
                            <li><svg class="i " aria-hidden="true">
                                    <use href="#i-check-circle" />
                                </svg>Input validation & secure sessions</li>
                            <li><svg class="i " aria-hidden="true">
                                    <use href="#i-check-circle" />
                                </svg>Backups & recovery planning</li>
                        </ul>
                    </div>
                    <div class="b s2 blue rv">
                        <div class="big">1 team</div>
                        <h3 style="margin-top:12px">One accountable team</h3>
                        <p>Strategy, design, engineering and support from the same people who understand your system.
                        </p>
                        <div class="bar-lines"><i style="--w:92%"></i><i style="--w:74%"></i><i style="--w:58%"></i>
                        </div>
                    </div>
                    <div class="b s2 rv d1">
                        <div class="ico"
                            style="width:56px;height:56px;border-radius:17px;background:var(--lav2);color:var(--blue);display:grid;place-items:center;margin-bottom:22px;font-size:1.4rem">
                            <svg class="i " aria-hidden="true">
                                <use href="#i-globe" />
                            </svg>
                        </div>
                        <h3>Built in Africa, for Africa</h3>
                        <p>Designed for real connectivity, mobile-first audiences and the way institutions here actually
                            operate.</p>
                    </div>
                    <div class="b s2 rv d2">
                        <div class="ico"
                            style="width:56px;height:56px;border-radius:17px;background:var(--lav2);color:var(--blue);display:grid;place-items:center;margin-bottom:22px;font-size:1.4rem">
                            <svg class="i " aria-hidden="true">
                                <use href="#i-life" />
                            </svg>
                        </div>
                        <h3>Support after launch</h3>
                        <p>Maintenance, monitoring, backups and new features so your platform keeps improving.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">Solutions by sector</span>
                        <h2>We understand the sector you work in.</h2>
                    </div>
                    <p>Each sector has its own regulations, rhythms and users. Our solutions reflect that.</p>
                </div>
                <div class="sx rv" data-sx>
                    <div class="sx-track" data-sx-track tabindex="0" role="region" aria-roledescription="carousel" aria-label="Sectors we serve">
                        <a class="sx-card" href="{{ url('solutions/government') }}" draggable="false" style="--rgb:36,88,214" aria-label="Government & Public Sector: explore solutions">
                            <span class="sx-media"><img src="{{ url('assets/img/sectors/government-card.webp') }}" alt="Government & Public Sector" width="1100" height="619" decoding="async" draggable="false"></span>
                            <span class="sx-body">
                                <span class="sx-ic"><svg class="i" aria-hidden="true"><use href="#i-landmark" /></svg></span>
                                <span class="sx-n" aria-hidden="true">01</span>
                                <h3>Government & Public Sector</h3>
                                <p>Registries, service portals and case management for public institutions.</p>
                                <span class="sx-go">Explore <span class="sx-arr"><svg class="i fl" aria-hidden="true"><use href="#i-arrow-right" /></svg></span></span>
                            </span>
                        </a>
                        <a class="sx-card" href="{{ url('solutions/education') }}" draggable="false" style="--rgb:25,150,220" aria-label="Education & Universities: explore solutions">
                            <span class="sx-media"><img src="{{ url('assets/img/sectors/education-card.webp') }}" alt="Education & Universities" width="1100" height="619" decoding="async" draggable="false"></span>
                            <span class="sx-body">
                                <span class="sx-ic"><svg class="i" aria-hidden="true"><use href="#i-grad" /></svg></span>
                                <span class="sx-n" aria-hidden="true">02</span>
                                <h3>Education & Universities</h3>
                                <p>School, college and e-learning platforms that connect every learner.</p>
                                <span class="sx-go">Explore <span class="sx-arr"><svg class="i fl" aria-hidden="true"><use href="#i-arrow-right" /></svg></span></span>
                            </span>
                        </a>
                        <a class="sx-card" href="{{ url('solutions/finance') }}" draggable="false" style="--rgb:18,170,130" aria-label="Banking & Finance: explore solutions">
                            <span class="sx-media"><img src="{{ url('assets/img/sectors/finance-card.webp') }}" alt="Banking & Finance" width="1100" height="619" decoding="async" draggable="false"></span>
                            <span class="sx-body">
                                <span class="sx-ic"><svg class="i" aria-hidden="true"><use href="#i-wallet" /></svg></span>
                                <span class="sx-n" aria-hidden="true">03</span>
                                <h3>Banking & Finance</h3>
                                <p>Secure, auditable systems for banks, SACCOs and fintech teams.</p>
                                <span class="sx-go">Explore <span class="sx-arr"><svg class="i fl" aria-hidden="true"><use href="#i-arrow-right" /></svg></span></span>
                            </span>
                        </a>
                        <a class="sx-card" href="{{ url('solutions/ngo') }}" draggable="false" style="--rgb:240,130,60" aria-label="NGOs & Development: explore solutions">
                            <span class="sx-media"><img src="{{ url('assets/img/sectors/ngo-card.webp') }}" alt="NGOs & Development" width="1100" height="614" loading="lazy" decoding="async" draggable="false"></span>
                            <span class="sx-body">
                                <span class="sx-ic"><svg class="i" aria-hidden="true"><use href="#i-heart" /></svg></span>
                                <span class="sx-n" aria-hidden="true">04</span>
                                <h3>NGOs & Development</h3>
                                <p>Programme, beneficiary and reporting tools donors can trust.</p>
                                <span class="sx-go">Explore <span class="sx-arr"><svg class="i fl" aria-hidden="true"><use href="#i-arrow-right" /></svg></span></span>
                            </span>
                        </a>
                        <a class="sx-card" href="{{ url('solutions/community') }}" draggable="false" style="--rgb:123,92,240" aria-label="Faith & Community Institutions: explore solutions">
                            <span class="sx-media"><img src="{{ url('assets/img/sectors/community-card.webp') }}" alt="Faith & Community Institutions" width="1100" height="614" loading="lazy" decoding="async" draggable="false"></span>
                            <span class="sx-body">
                                <span class="sx-ic"><svg class="i" aria-hidden="true"><use href="#i-moon" /></svg></span>
                                <span class="sx-n" aria-hidden="true">05</span>
                                <h3>Faith & Community Institutions</h3>
                                <p>Digital platforms for faith and community organisations.</p>
                                <span class="sx-go">Explore <span class="sx-arr"><svg class="i fl" aria-hidden="true"><use href="#i-arrow-right" /></svg></span></span>
                            </span>
                        </a>
                    </div>
                    <div class="sx-ctl">
                        <div class="sx-prog" aria-hidden="true"><i></i></div>
                        <span class="sx-count" aria-live="polite" data-sx-count></span>
                        <button class="sx-btn prev" type="button" aria-label="Previous sectors"><svg class="i" aria-hidden="true"><use href="#i-arrow-right" /></svg></button>
                        <button class="sx-btn next" type="button" aria-label="Next sectors"><svg class="i" aria-hidden="true"><use href="#i-arrow-right" /></svg></button>
                    </div>
                </div>
            </div>
        </section>
        <section class="section bg-white">
            <div class="container show rev">
                <div class="vis rv">
                    <div class="blob"></div>
                    <div class="phones">
                        <div>
                            <div class="phone">
                                <div class="scr real"><img src="{{ url('assets/img/projects/ugandan-sheikhs-mobile.png') }}"
                                        alt="Ugandan Sheikhs mobile app screenshot" loading="lazy"></div>
                            </div>
                        </div>
                        <div>
                            <div class="phone">
                                <div class="scr real"><img src="{{ url('assets/img/projects/alhilal-online-academy-mobile.png') }}"
                                        alt="Al-Hilal Online Academy mobile app screenshot" loading="lazy"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rv d2"><span class="eyebrow">Mobile first</span>
                    <h2 style="margin-top:16px">Mobile experiences people open every day.</h2>
                    <p class="lead2">From streaming lectures to parent notifications, we design for the phone first,
                        because that is where most of your users already are.</p>
                    <ul class="ul">
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Installable progressive web apps</li>
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Push notifications and instant updates</li>
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Fast on everyday mobile connections</li>
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Android release planning when you need the store</li>
                    </ul><a class="btn btn-primary" href="{{ url('services/mobile-apps') }}">Explore mobile <svg class="i  fl"
                            aria-hidden="true">
                            <use href="#i-arrow-right" />
                        </svg></a>
                </div>
            </div>
        </section>
        <section class="section bg-lav">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">How we work</span>
                        <h2>A focused, collaborative path from idea to impact.</h2>
                    </div>
                    <p>Predictable, transparent delivery that keeps you informed and in control.</p>
                </div>
                <div class="steps">
                    <div class="step rv d1">
                        <div class="ph"><span class="n">1</span><img loading="lazy" src="{{ url('assets/img/flow/define.png') }}"
                                alt="Define"></div>
                        <h3>Define</h3>
                        <p>We align on goals, users and outcomes before a line of code is written.</p>
                    </div>
                    <div class="step rv d2">
                        <div class="ph"><span class="n">2</span><img loading="lazy" src="{{ url('assets/img/flow/build.png') }}"
                                alt="Build"></div>
                        <h3>Build</h3>
                        <p>We design, develop and iterate together with frequent demos.</p>
                    </div>
                    <div class="step rv d3">
                        <div class="ph"><span class="n">3</span><img loading="lazy" src="{{ url('assets/img/flow/launch.png') }}"
                                alt="Launch"></div>
                        <h3>Launch</h3>
                        <p>We ship with confidence, then keep improving and supporting.</p>
                    </div>
                </div>
                <div style="text-align:center;margin-top:46px"><a class="btn btn-ghost" href="{{ url('process') }}">See the full
                        process <svg class="i  fl" aria-hidden="true">
                            <use href="#i-arrow-right" />
                        </svg></a></div>
            </div>
        </section>
        <section class="section techband">
            <div class="container">
                <div class="sh rv center">
                    <div><span class="eyebrow">Technology</span>
                        <h2>A proven stack for systems that last.</h2>
                    </div>
                    <p>We choose mature, well-supported technology so your platform is secure, maintainable and easy to
                        hand over.</p>
                </div>
                <div class="tech">
                    <div class="tc rv">
                        <div class="ico logo"><img src="{{ url('assets/img/tech/laravel.svg') }}" alt="" width="30" height="30"
                                loading="lazy"></div><b>Laravel</b><span>Framework</span>
                    </div>
                    <div class="tc rv">
                        <div class="ico logo"><img src="{{ url('assets/img/tech/php.svg') }}" alt="" width="30" height="30"
                                loading="lazy"></div><b>PHP</b><span>Language</span>
                    </div>
                    <div class="tc rv">
                        <div class="ico logo"><img src="{{ url('assets/img/tech/mysql.svg') }}" alt="" width="30" height="30"
                                loading="lazy"></div><b>MySQL</b><span>Database</span>
                    </div>
                    <div class="tc rv">
                        <div class="ico logo"><img src="{{ url('assets/img/tech/javascript.svg') }}" alt="" width="30" height="30"
                                loading="lazy"></div><b>JavaScript</b><span>Frontend</span>
                    </div>
                    <div class="tc rv">
                        <div class="ico logo"><img src="{{ url('assets/img/tech/rest-api.svg') }}" alt="" width="30" height="30"
                                loading="lazy"></div><b>REST APIs</b><span>Integration</span>
                    </div>
                    <div class="tc rv">
                        <div class="ico logo"><img src="{{ url('assets/img/tech/linux.svg') }}" alt="" width="30" height="30"
                                loading="lazy"></div><b>Linux</b><span>Servers</span>
                    </div>
                </div>
                <div style="text-align:center;margin-top:36px"><a class="tlink" href="{{ url('technology') }}">Explore our
                        technology approach <svg class="i  fl" aria-hidden="true">
                            <use href="#i-arrow-right" />
                        </svg></a></div>
            </div>
        </section>
        <section class="section tight">
            <div class="container">
                <div class="quote rv"><span class="eyebrow on-dark">Our mission</span>
                    <blockquote>We exist to make capable technology accessible to institutions doing meaningful work,
                        and to build it well enough to matter for years.</blockquote>
                    <p>TechSate mission</p>
                </div>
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
        <section class="section bg-lav">
            <div class="container">
                <div class="sh rv center">
                    <div><span class="eyebrow">FAQ</span>
                        <h2>Questions decision-makers ask us.</h2>
                    </div>
                </div>
                <div class="faq">
                    <div class="fi rv"><button class="fq" aria-expanded="false">Can you build a system for a large
                            national institution?<span class="pl"><svg class="i " aria-hidden="true">
                                    <use href="#i-plus" />
                                </svg></span></button>
                        <div class="fa">
                            <p>Yes. We welcome conversations about complex institutional requirements. We start by
                                understanding scope, stakeholders, integrations, security expectations and delivery
                                constraints before proposing an approach.</p>
                        </div>
                    </div>
                    <div class="fi rv"><button class="fq" aria-expanded="false">What if our requirements are not fully
                            defined?<span class="pl"><svg class="i " aria-hidden="true">
                                    <use href="#i-plus" />
                                </svg></span></button>
                        <div class="fa">
                            <p>That is a normal place to begin. A short discovery phase clarifies the problem,
                                identifies users and establishes what to build first.</p>
                        </div>
                    </div>
                    <div class="fi rv"><button class="fq" aria-expanded="false">Will we own the source code?<span
                                class="pl"><svg class="i " aria-hidden="true">
                                    <use href="#i-plus" />
                                </svg></span></button>
                        <div class="fa">
                            <p>Ownership and licensing are agreed in the project contract. Many clients take full
                                ownership of their custom-built systems and documentation.</p>
                        </div>
                    </div>
                    <div class="fi rv"><button class="fq" aria-expanded="false">Do you provide support after
                            launch?<span class="pl"><svg class="i " aria-hidden="true">
                                    <use href="#i-plus" />
                                </svg></span></button>
                        <div class="fa">
                            <p>Yes. We offer maintenance, monitoring, backups, security updates and feature development
                                under clear support agreements.</p>
                        </div>
                    </div>
                </div>
                <div style="text-align:center;margin-top:34px"><a class="tlink" href="{{ url('faq') }}">View all questions <svg
                            class="i  fl" aria-hidden="true">
                            <use href="#i-arrow-right" />
                        </svg></a></div>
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

@section('scripts')
<script src="{{ url('assets/js/showcase.js') }}" defer></script>
    <script src="{{ url('assets/js/work-showcase.js') }}" defer></script>
    <script src="{{ url('assets/js/sectors-carousel.js') }}" defer></script>
@endsection
