<?php
// TechSate contact endpoint configuration. Edit before going live.
return [
    'to'              => 'hello@techsate.com',            // where enquiries are delivered
    'from'            => 'noreply@techsate.com',          // must be an address on your own domain (avoids spam filters)
    'subject_prefix'  => '[TechSate website]',
    'allowed_origins' => ['https://www.techsate.com', 'https://techsate.com'], // add http://localhost:8000 while testing
    'rate_limit'      => 5,       // max submissions per IP per window
    'rate_window'     => 3600,    // seconds
    'min_fill_seconds'=> 3,       // bots that submit instantly are rejected
    'log_enquiries'   => true,    // append each enquiry to api/storage/enquiries.jsonl
];
