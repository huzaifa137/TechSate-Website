<?php

return [
    'enquiry_email' => env('ENQUIRY_EMAIL', 'hello@techsate.com'),

    'roles' => ['Super Admin', 'Admin', 'Project Manager', 'Developer', 'Designer', 'Support', 'Finance', 'Content Editor'],

    // Module => admin pages it opens. The dashboard is open to every signed-in user.
    'modules' => [
        'Leads' => ['leads'],
        'Clients' => ['clients'],
        'Invoices' => ['invoices'],
        'Projects' => ['projects'],
        'Tickets' => ['tickets'],
        'Inbox' => ['messages'],
        'Portfolio & Insights' => ['portfolio', 'insights', 'testimonials'],
        'Services & Careers' => ['services', 'careers'],
        'Pages & SEO' => ['seo', 'faqs'],
        'Media' => ['media'],
        'Team & roles' => ['team', 'roles', 'activity'],
        'Settings' => ['settings'],
        'Analytics' => ['analytics'],
    ],

    // Starting permissions. Super Admin always has everything.
    'defaults' => [
        'Admin' => ['Leads', 'Clients', 'Invoices', 'Projects', 'Tickets', 'Inbox', 'Portfolio & Insights', 'Services & Careers', 'Pages & SEO', 'Media', 'Team & roles', 'Analytics'],
        'Project Manager' => ['Leads', 'Clients', 'Projects', 'Tickets', 'Inbox', 'Media', 'Analytics'],
        'Developer' => ['Projects', 'Tickets', 'Media'],
        'Designer' => ['Projects', 'Portfolio & Insights', 'Pages & SEO', 'Media'],
        'Support' => ['Clients', 'Tickets', 'Inbox'],
        'Finance' => ['Clients', 'Invoices', 'Analytics'],
        'Content Editor' => ['Portfolio & Insights', 'Services & Careers', 'Pages & SEO', 'Media'],
    ],
];
