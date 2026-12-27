@extends('layouts.site', ['nav' => 'solutions'])

@section('meta')
<title>Government &amp; Public Sector Solutions | TechSate Technologies</title>
    <meta name="description"
        content="Digital platforms that help public institutions serve citizens faster, with transparency, accountability and security built in.">
    <meta name="theme-color" content="#071836">
    <meta property="og:title" content="Government &amp; Public Sector Solutions | TechSate Technologies">
    <meta property="og:description"
        content="Digital platforms that help public institutions serve citizens faster, with transparency, accountability and security built in.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="TechSate Technologies">
    <meta name="twitter:card" content="summary_large_image">
    
    
    
    
    
    <link rel="canonical" href="https://www.techsate.com/solutions/government"><meta property="og:image" content="https://www.techsate.com/assets/img/og-image.png"><meta property="og:url" content="https://www.techsate.com/solutions/government">
<script type="application/ld+json">{"@@context": "https://schema.org", "@@type": "BreadcrumbList", "itemListElement": [{"@@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.techsate.com/"}, {"@@type": "ListItem", "position": 2, "name": "Solutions", "item": "https://www.techsate.com/solutions"}, {"@@type": "ListItem", "position": 3, "name": "Government & Public Sector Solutions", "item": "https://www.techsate.com/solutions/government"}]}</script>
@endsection

@section('content')
<main id="main"><section class="ph-hero">
            <div class="container">
                <div>
                    <div class="crumbs"><a href="{{ url('/') }}">Home</a> / <a href="{{ url('solutions') }}">Solutions</a> /
                        <span>Government & Public Sector</span></div><span class="eyebrow">Solution</span>
                    <h1>Government & Public Sector</h1>
                    <p class="lead">Digital platforms that help public institutions serve citizens faster, with
                        transparency, accountability and security built in.</p>
                    <div class="hero-cta" style="margin:28px 0 0"><a class="btn btn-primary"
                            href="{{ url('start-project') }}">Start a project <svg class="i  fl" aria-hidden="true"><use href="#i-arrow-up-right" />
                            </svg></a><a class="btn btn-ghost" href="{{ url('work') }}">See related work</a></div>
                </div>
                <div class="ph-art">
                    <div class="browser"><div class="bar"><i></i><i></i><i></i><span class="url"><svg class="i " aria-hidden="true">
                                    <use href="#i-lock" />
                                </svg> sharia.umsc.portal/records</span></div>
                        <div class="shot"><img src="{{ url('assets/img/projects/umsc-sharia-directorate-desktop.png') }}" alt="UMSC Sharia Directorate platform interface" loading="lazy"></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section svc">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">The challenge</span>
                        <h2>What organisations in this sector tell us.</h2>
                    </div>
                </div>
                <div class="grid g4">
                    <div class="card rv d1 tint1">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-clock" />
                            </svg></div>
                        <h3>Paper-heavy processes</h3>
                        <p>Manual forms and files slow service delivery and make tracking difficult.</p>
                    </div>
                    <div class="card rv d2 tint2">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-layers" />
                            </svg></div>
                        <h3>Fragmented data</h3>
                        <p>Departments hold separate records that are hard to combine or report on.</p>
                    </div>
                    <div class="card rv d3 tint3">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-eye" />
                            </svg></div>
                        <h3>Accountability pressure</h3>
                        <p>Audit trails and transparent decisions are essential for public trust.</p>
                    </div>
                    <div class="card rv d1 tint4">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-users" />
                            </svg></div>
                        <h3>Citizen expectations</h3>
                        <p>People expect simple, mobile-friendly services like they get elsewhere.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section bg-lav">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">What we build</span>
                        <h2>Typical modules and capabilities.</h2>
                    </div>
                    <p>Every project is custom. These are the building blocks we most often combine.</p>
                </div>
                <div class="grid g3">
                    <div class="card rv d1 tint1">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-file" />
                            </svg></div>
                        <h3>Registries & case management</h3>
                        <p>Digital records and case workflows with clear status tracking.</p>
                    </div>
                    <div class="card rv d2 tint2">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-globe" />
                            </svg></div>
                        <h3>Citizen service portals</h3>
                        <p>Online applications, status checks and notifications.</p>
                    </div>
                    <div class="card rv d3 tint3">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-lock" />
                            </svg></div>
                        <h3>Approvals & permissions</h3>
                        <p>Multi-level approvals with role-based access.</p>
                    </div>
                    <div class="card rv d1 tint4">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-chart" />
                            </svg></div>
                        <h3>Reporting & oversight</h3>
                        <p>Dashboards for leadership, auditors and oversight bodies.</p>
                    </div>
                    <div class="card rv d2 tint1">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-database" />
                            </svg></div>
                        <h3>Document management</h3>
                        <p>Secure storage and retrieval of official documents.</p>
                    </div>
                    <div class="card rv d3 tint2">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-plug" />
                            </svg></div>
                        <h3>Integration layer</h3>
                        <p>Connect existing systems through documented APIs.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container splitimg">
                <div class="vis rv" style="position:relative">
                    <div class="ph " style="height:540px"><img loading="lazy" 
                            src="{{ url('assets/img/sectors/government-and-public-sector.png') }}" 
                            alt="Government &amp; Public Sector">
                        <div class="cap"><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Delivered with care and accountability</div>
                    </div>
                    <div class="floatbadge" style="right:-20px;bottom:40px"><span class="ico"><svg class="i "
                                aria-hidden="true">
                                <use href="#i-shield" />
                            </svg></span>
                        <div><b>Built for your sector</b><span>Secure · Scalable · Supported</span></div>
                    </div>
                </div>
                <div class="rv d2"><span class="eyebrow">Our approach</span>
                    <h2 style="margin-top:16px">Designed for the way you work.</h2>
                    <p class="lead2">We learn your regulations, workflows and users first, so the system fits like it
                        was always part of your organisation.</p>
                    <ul class="ul">
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Role-based access and audit trails</li>
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Designed for accountability and transparency</li>
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Hosting options to suit data-residency needs</li>
                        <li><svg class="i " aria-hidden="true">
                                <use href="#i-check-circle" />
                            </svg>Documentation and training for staff</li>
                    </ul><a class="btn btn-primary" href="{{ url('contact') }}">Talk to us <svg class="i  fl" aria-hidden="true"><use href="#i-arrow-right" />
                        </svg></a>
                </div>
            </div>
        </section>
        <section class="section bg-lav">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">Related work</span>
                        <h2>Platforms we have delivered.</h2>
                    </div>
                </div>
                <div class="pgrid"><a class="pc rv" data-cat="institutional"
                        href="{{ url('work/umsc-sharia-directorate') }}">
                        <div class="pv real-project-preview"><img src="{{ url('assets/img/projects/umsc-sharia-directorate-desktop.png') }}" alt="UMSC Sharia Directorate platform screenshot" loading="lazy"></div>
                        <div class="pb">
                            <div class="meta"><span>Institutional platform</span><span></span></div>
                            <h3>UMSC Sharia Directorate</h3>
                            <p>A secure records and workflow platform for the Sharia Directorate of the Uganda Muslim
                                Supreme Council.</p><span class="tlink">View case study <svg class="i  fl" aria-hidden="true"><use href="#i-arrow-right" />
                                </svg></span>
                        </div>
                    </a><a class="pc rv" data-cat="education institutional" href="{{ url('work/smasa') }}">
                        <div class="pv real-project-preview"><img src="{{ url('assets/img/projects/smasa-desktop.png') }}" alt="SMASA platform screenshot" loading="lazy"></div>
                        <div class="pb">
                            <div class="meta"><span>School management system</span><span></span></div>
                            <h3>SMASA</h3>
                            <p>A modular school management system connecting administrators, teachers, parents and
                                students.</p><span class="tlink">View case study <svg class="i  fl" aria-hidden="true"><use href="#i-arrow-right" />
                                </svg></span>
                        </div>
                    </a></div>
            </div>
        </section>
        <section class="section svc">
            <div class="container">
                <div class="sh rv">
                    <div><span class="eyebrow">Other sectors</span>
                        <h2>Also explore.</h2>
                    </div>
                </div>
                <div class="grid g3"><a class="card rv tint1" href="{{ url('solutions/education') }}"
                        style="text-decoration:none">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-grad" />
                            </svg></div>
                        <h3>Education & Universities</h3><span class="tlink">Explore <svg class="i  fl" aria-hidden="true"><use href="#i-arrow-right" />
                            </svg></span>
                    </a><a class="card rv tint2" href="{{ url('solutions/finance') }}" style="text-decoration:none">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-wallet" />
                            </svg></div>
                        <h3>Banking & Finance</h3><span class="tlink">Explore <svg class="i  fl" aria-hidden="true"><use href="#i-arrow-right" />
                            </svg></span>
                    </a><a class="card rv tint3" href="{{ url('solutions/ngo') }}" style="text-decoration:none">
                        <div class="ico"><svg class="i " aria-hidden="true">
                                <use href="#i-heart" />
                            </svg></div>
                        <h3>NGOs & Development</h3><span class="tlink">Explore <svg class="i  fl" aria-hidden="true"><use href="#i-arrow-right" />
                            </svg></span>
                    </a></div>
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
                    <div class="acts"><a class="btn btn-light" href="{{ url('start-project') }}">Start a project <svg class="i  fl" aria-hidden="true"><use href="#i-arrow-up-right" />
                            </svg></a><a class="btn btn-outline-l" href="{{ url('contact') }}">Talk to our team</a></div>
                </div>
            </div>
        </section>
    </main>
@endsection
