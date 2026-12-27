/* TechSate Admin — data layer
 * Every page reads/writes through TS.db.col('<name>'). Today this is localStorage seeded with sample data.
 * To go live: replace the body of Col (all/get/add/update/remove) with fetch() calls to your Laravel API.
 * Seed data is SAMPLE content (client names mirror your portfolio; leads, invoices, tickets are fictional). */
(function(){
'use strict';
var TS=window.TS=window.TS||{};
var DAY=864e5,NOW=Date.now();
function d(n){return new Date(NOW+n*DAY).toISOString().slice(0,10)}           /* date n days from today */
function t(n,h){return new Date(NOW+n*DAY-(h||0)*36e5).toISOString()}            /* timestamp */
var VERSION='2';

var seed={
users:[
 {id:'u1',name:'Huzaifa Ssemakula',email:'huzaifa@techsate.com',role:'Super Admin',title:'Founder & Lead Engineer',status:'Active',phone:'+256 700 000 101',last:t(0,1),twofa:true,skills:['Laravel','Architecture','DevOps']},
 {id:'u2',name:'Aisha Nakato',email:'aisha@techsate.com',role:'Admin',title:'Operations Manager',status:'Active',phone:'+256 700 000 102',last:t(0,3),twofa:true,skills:['Operations','Client success']},
 {id:'u3',name:'Brian Okello',email:'brian@techsate.com',role:'Project Manager',title:'Delivery Lead',status:'Active',phone:'+256 700 000 103',last:t(0,5),twofa:false,skills:['Delivery','Scrum','Risk']},
 {id:'u4',name:'Mariam Namugga',email:'mariam@techsate.com',role:'Developer',title:'Senior Laravel Engineer',status:'Active',phone:'+256 700 000 104',last:t(0,2),twofa:true,skills:['Laravel','MySQL','REST APIs']},
 {id:'u5',name:'Daniel Kato',email:'daniel@techsate.com',role:'Developer',title:'Frontend Developer',status:'Active',phone:'+256 700 000 105',last:t(1,4),twofa:false,skills:['JavaScript','CSS','Accessibility']},
 {id:'u6',name:'Sarah Achieng',email:'sarah@techsate.com',role:'Designer',title:'UI/UX Designer',status:'Active',phone:'+256 700 000 106',last:t(0,6),twofa:true,skills:['Figma','Design systems','Research']},
 {id:'u7',name:'Ibrahim Lutaaya',email:'ibrahim@techsate.com',role:'Support',title:'QA & Support Engineer',status:'Active',phone:'+256 700 000 107',last:t(0,4),twofa:false,skills:['QA','Support','Testing']},
 {id:'u8',name:'Grace Nalubega',email:'grace@techsate.com',role:'Finance',title:'Accounts & Billing',status:'Invited',phone:'+256 700 000 108',last:null,twofa:false,skills:['Billing','Reporting']},
 {id:'u9',name:'Joseph Mugisha',email:'joseph@techsate.com',role:'Content Editor',title:'Content & Communications',status:'Suspended',phone:'+256 700 000 109',last:t(34),twofa:false,skills:['Writing','SEO']}
],
clients:[
 {id:'c1',name:'UMSC Sharia Directorate',sector:'Faith & community',contact:'Directorate Secretariat',email:'sharia@umsc.example',phone:'+256 414 000 201',city:'Kampala',since:'2023-02-14',status:'Active',health:92,projects:['p1'],revenue:96000000,slug:'umsc-sharia-directorate'},
 {id:'c2',name:'Ugandan Sheikhs',sector:'Faith & community',contact:'Media Committee',email:'info@ugandansheikhs.example',phone:'+256 414 000 202',city:'Kampala',since:'2023-06-02',status:'Active',health:88,projects:['p2'],revenue:54000000,slug:'ugandan-sheikhs'},
 {id:'c3',name:'SMASA',sector:'Education',contact:'Head Teacher’s Office',email:'office@smasa.example',phone:'+256 414 000 203',city:'Kampala',since:'2023-09-18',status:'Active',health:95,projects:['p3'],revenue:128000000,slug:'smasa'},
 {id:'c4',name:'Al-Hilal Online Academy',sector:'Education',contact:'Academic Director',email:'hello@alhilal.example',phone:'+256 414 000 204',city:'Kampala',since:'2024-01-10',status:'Active',health:81,projects:['p4'],revenue:74000000,slug:'alhilal-online-academy'},
 {id:'c5',name:'ITEB',sector:'Education',contact:'Registrar',email:'registrar@iteb.example',phone:'+256 414 000 205',city:'Kampala',since:'2024-03-25',status:'Active',health:90,projects:['p5'],revenue:112000000,slug:'iteb'},
 {id:'c6',name:'KAMSSA',sector:'Education',contact:'Examinations Bureau',email:'bureau@kamssa.example',phone:'+256 414 000 206',city:'Kampala',since:'2024-05-06',status:'Active',health:76,projects:['p6'],revenue:88000000,slug:'kamssa'},
 {id:'c7',name:'WAKATA',sector:'Retail & e-commerce',contact:'Operations',email:'orders@wakata.example',phone:'+256 414 000 207',city:'Kampala',since:'2024-08-19',status:'Active',health:84,projects:['p7'],revenue:61000000,slug:'wakata'},
 {id:'c8',name:'Lease Ventures',sector:'Finance & leasing',contact:'Managing Director',email:'md@leaseventures.example',phone:'+256 414 000 208',city:'Kampala',since:'2025-01-13',status:'Active',health:93,projects:['p8'],revenue:32000000,slug:'lease-ventures'},
 {id:'c9',name:'SOZO Property Consultants',sector:'Real estate',contact:'Sales Director',email:'sales@sozo.example',phone:'+256 414 000 209',city:'Wakiso',since:'2025-06-30',status:'Active',health:79,projects:['p9'],revenue:69000000,slug:'sozo'},
 {id:'c10',name:'SafeMom Uganda',sector:'NGO & development',contact:'Programmes Lead',email:'info@safemom.example',phone:'+256 414 000 210',city:'Kampala',since:'2025-10-08',status:'Onboarding',health:70,projects:['p10'],revenue:24000000,slug:'safemom'},
 {id:'c11',name:'Nile Basin Savings Group',sector:'Finance & leasing',contact:'Finance Manager',email:'fin@nilebasin.example',phone:'+256 414 000 211',city:'Jinja',since:'2026-02-03',status:'Prospect',health:60,projects:[],revenue:0,slug:''}
],
projects:[
 {id:'p1',name:'Sharia Directorate Records Platform',client:'c1',type:'Enterprise system',status:'Live',phase:'Support',progress:100,health:'Good',start:'2023-02-20',due:'2023-11-30',budget:96000000,spent:88400000,lead:'u3',team:['u4','u5','u7'],stack:['Laravel','MySQL','RBAC'],priority:'Medium'},
 {id:'p2',name:'Lecture & Book Streaming Platform',client:'c2',type:'Web platform',status:'Live',phase:'Support',progress:100,health:'Good',start:'2023-06-10',due:'2024-01-20',budget:54000000,spent:51200000,lead:'u3',team:['u4','u5'],stack:['Laravel','Audio streaming','Vue'],priority:'Low'},
 {id:'p3',name:'SMASA School Management System',client:'c3',type:'Enterprise system',status:'In progress',phase:'Build',progress:78,health:'Good',start:'2025-09-01',due:d(48),budget:128000000,spent:94000000,lead:'u3',team:['u4','u5','u6','u7'],stack:['Laravel','MySQL','Parents portal'],priority:'High'},
 {id:'p4',name:'Online Academy Platform',client:'c4',type:'Web platform',status:'In progress',phase:'Testing',progress:88,health:'At risk',start:'2025-07-14',due:d(16),budget:74000000,spent:70500000,lead:'u3',team:['u4','u6','u7'],stack:['Laravel','Course engine'],priority:'High'},
 {id:'p5',name:'ITEB Registration & Certification',client:'c5',type:'Enterprise system',status:'In progress',phase:'Build',progress:64,health:'Good',start:'2026-01-12',due:d(75),budget:112000000,spent:61000000,lead:'u1',team:['u4','u5','u7'],stack:['Laravel','PDF certificates','Workflows'],priority:'High'},
 {id:'p6',name:'KAMSSA Examinations Platform',client:'c6',type:'Enterprise system',status:'In progress',phase:'Design',progress:32,health:'Delayed',start:'2026-03-02',due:d(110),budget:88000000,spent:36500000,lead:'u3',team:['u4','u6'],stack:['Laravel','Marks entry','Reports'],priority:'Medium'},
 {id:'p7',name:'WAKATA Bookshop & Back Office',client:'c7',type:'Web platform',status:'Live',phase:'Support',progress:100,health:'Good',start:'2024-08-25',due:'2025-03-14',budget:61000000,spent:58800000,lead:'u3',team:['u4','u5'],stack:['Laravel','Payments','Orders'],priority:'Low'},
 {id:'p8',name:'Lease Ventures Fleet Website',client:'c8',type:'Website',status:'Live',phase:'Support',progress:100,health:'Good',start:'2025-01-20',due:'2025-04-02',budget:32000000,spent:29900000,lead:'u3',team:['u5','u6'],stack:['HTML/CSS','WhatsApp quotes'],priority:'Low'},
 {id:'p9',name:'SOZO Property Sales Platform',client:'c9',type:'Web platform',status:'In progress',phase:'Launch',progress:94,health:'Good',start:'2025-12-01',due:d(9),budget:69000000,spent:64200000,lead:'u1',team:['u4','u5','u7'],stack:['Laravel','Instalments','Receipts'],priority:'High'},
 {id:'p10',name:'SafeMom Public Website',client:'c10',type:'Website',status:'In progress',phase:'Content',progress:55,health:'Good',start:'2026-10-15',due:d(30),budget:24000000,spent:11800000,lead:'u3',team:['u5','u6'],stack:['HTML/CSS','Donations'],priority:'Medium'},
 {id:'p11',name:'Nile Basin Mobile Banking Prototype',client:'c11',type:'Mobile app',status:'Planning',phase:'Discovery',progress:8,health:'Good',start:d(10),due:d(150),budget:140000000,spent:0,lead:'u1',team:['u6'],stack:['Flutter','REST API'],priority:'Medium'}
],
leads:[
 {id:'l1',name:'Ruth Namatovu',org:'Kampala Capital Parish Council',email:'ruth@kcpc.example',phone:'+256 772 100 001',source:'Start-a-project wizard',service:'Enterprise system',budget:'UGX 80M – 150M',timeline:'6–9 months',stage:'new',owner:'u2',value:120000000,created:t(0,2),notes:'Needs a records and permits workflow for 14 parishes. Wants a demo before the council meeting.'},
 {id:'l2',name:'Dr. Patrick Wanyama',org:'Eastern Region Teaching College',email:'pwanyama@ertc.example',phone:'+256 772 100 002',source:'Contact form',service:'Web platform',budget:'UGX 40M – 80M',timeline:'3–6 months',stage:'new',owner:'u2',value:65000000,created:t(0,7),notes:'E-learning plus exam registration. Currently using spreadsheets.'},
 {id:'l3',name:'Susan Birungi',org:'Hope Mothers Network',email:'susan@hopemothers.example',phone:'+256 772 100 003',source:'Referral (SafeMom Uganda)',service:'Website',budget:'UGX 15M – 30M',timeline:'1–3 months',stage:'contacted',owner:'u2',value:22000000,created:t(-2),notes:'Wants donations and programme pages. Referred by SafeMom.'},
 {id:'l4',name:'Moses Kiiza',org:'Pearl Microfinance Ltd',email:'moses@pearlmf.example',phone:'+256 772 100 004',source:'LinkedIn',service:'Enterprise system',budget:'UGX 150M+',timeline:'9–12 months',stage:'qualified',owner:'u1',value:210000000,created:t(-5),notes:'Loan origination and repayment tracking. Security review is a hard requirement.'},
 {id:'l5',name:'Hajjat Zainab Nabirye',org:'Busoga Women’s Savings Forum',email:'zainab@bwsf.example',phone:'+256 772 100 005',source:'Start-a-project wizard',service:'Mobile app',budget:'UGX 40M – 80M',timeline:'3–6 months',stage:'qualified',owner:'u2',value:58000000,created:t(-6),notes:'Member savings app with USSD fallback.'},
 {id:'l6',name:'Eng. Tonny Opio',org:'Gulu Municipal Council',email:'topio@gulumc.example',phone:'+256 772 100 006',source:'Tender notice',service:'Enterprise system',budget:'UGX 150M+',timeline:'9–12 months',stage:'proposal',owner:'u1',value:260000000,created:t(-12),notes:'Property rates and revenue collection. Proposal sent; awaiting procurement committee.'},
 {id:'l7',name:'Fatuma Nansamba',org:'Crescent Primary Schools',email:'fatuma@crescent.example',phone:'+256 772 100 007',source:'Referral (SMASA)',service:'Enterprise system',budget:'UGX 80M – 150M',timeline:'6–9 months',stage:'proposal',owner:'u2',value:95000000,created:t(-14),notes:'Wants the same SMASA modules across 4 campuses.'},
 {id:'l8',name:'Peter Ocen',org:'Lango Cooperative Union',email:'pocen@lcu.example',phone:'+256 772 100 008',source:'Contact form',service:'Web platform',budget:'UGX 40M – 80M',timeline:'3–6 months',stage:'won',owner:'u1',value:72000000,created:t(-26),notes:'Signed. Kick-off scheduled.'},
 {id:'l9',name:'Joyce Atim',org:'Northern Youth Fund',email:'jatim@nyf.example',phone:'+256 772 100 009',source:'Start-a-project wizard',service:'Website',budget:'UGX 15M – 30M',timeline:'1–3 months',stage:'won',owner:'u2',value:26000000,created:t(-31),notes:'Grant portal and public site.'},
 {id:'l10',name:'Kevin Sebuliba',org:'QuickBoda Logistics',email:'kevin@quickboda.example',phone:'+256 772 100 010',source:'Google search',service:'Mobile app',budget:'UGX 15M – 30M',timeline:'1–3 months',stage:'lost',owner:'u2',value:28000000,created:t(-40),notes:'Went with a cheaper freelancer. Revisit in Q2.'},
 {id:'l11',name:'Mary Akello',org:'Teso Health Network',email:'makello@teso.example',phone:'+256 772 100 011',source:'Event: Kampala Tech Week',service:'Enterprise system',budget:'UGX 80M – 150M',timeline:'6–9 months',stage:'contacted',owner:'u1',value:110000000,created:t(-3),notes:'Patient referral tracking across 9 clinics.'},
 {id:'l12',name:'Samuel Byamukama',org:'Western Uganda Teachers SACCO',email:'sam@wutsacco.example',phone:'+256 772 100 012',source:'Referral (ITEB)',service:'Enterprise system',budget:'UGX 80M – 150M',timeline:'6–9 months',stage:'new',owner:'u2',value:98000000,created:t(0,1),notes:'Member ledger, loans and dividend processing.'}
],
invoices:[
 {id:'INV-2026-031',client:'c9',project:'p9',issued:d(-8),due:d(6),amount:21500000,paid:0,status:'Sent',items:[{d:'Milestone 4: instalment engine & receipts',q:1,p:16500000},{d:'Client training (2 days)',q:2,p:2500000}]},
 {id:'INV-2026-030',client:'c4',project:'p4',issued:d(-20),due:d(-5),amount:18500000,paid:0,status:'Overdue',items:[{d:'Milestone 3: course engine & progress tracking',q:1,p:18500000}]},
 {id:'INV-2026-029',client:'c3',project:'p3',issued:d(-24),due:d(-10),amount:32000000,paid:32000000,status:'Paid',items:[{d:'Milestone 5: parents portal',q:1,p:32000000}]},
 {id:'INV-2026-028',client:'c5',project:'p5',issued:d(-35),due:d(-20),amount:28000000,paid:28000000,status:'Paid',items:[{d:'Milestone 2: registration & approvals',q:1,p:28000000}]},
 {id:'INV-2026-027',client:'c6',project:'p6',issued:d(-38),due:d(-23),amount:17600000,paid:9000000,status:'Partial',items:[{d:'Milestone 1: discovery & design',q:1,p:17600000}]},
 {id:'INV-2026-026',client:'c10',project:'p10',issued:d(-12),due:d(3),amount:9600000,paid:0,status:'Sent',items:[{d:'Deposit 40%',q:1,p:9600000}]},
 {id:'INV-2026-025',client:'c8',project:'p8',issued:d(-60),due:d(-45),amount:4200000,paid:4200000,status:'Paid',items:[{d:'Annual hosting & support',q:1,p:4200000}]},
 {id:'INV-2026-024',client:'c7',project:'p7',issued:d(-70),due:d(-55),amount:6800000,paid:6800000,status:'Paid',items:[{d:'Annual hosting & support',q:1,p:6800000}]},
 {id:'INV-2026-023',client:'c2',project:'p2',issued:d(-1),due:d(14),amount:3600000,paid:0,status:'Draft',items:[{d:'Streaming bandwidth & support (Q4)',q:1,p:3600000}]}
],
tickets:[
 {id:'T-1042',subject:'Marks upload fails for S.4 Mathematics',client:'c6',project:'p6',priority:'High',status:'Open',assignee:'u7',channel:'Email',created:t(0,3),updated:t(0,1),thread:[{from:'client',text:'Hello team, when we upload the S.4 Mathematics marks CSV the page shows an error after 20 seconds.',at:t(0,3)},{from:'staff',text:'Thanks. Could you send the file so we can reproduce it? We suspect a row with an empty candidate number.',at:t(0,2)}]},
 {id:'T-1041',subject:'Parents cannot see term 3 report cards',client:'c3',project:'p3',priority:'Urgent',status:'In progress',assignee:'u4',channel:'WhatsApp',created:t(-1,2),updated:t(0,2),thread:[{from:'client',text:'Report cards for P.6 show as “not published” for parents although teachers published them.',at:t(-1,2)},{from:'staff',text:'Found a visibility flag on the term record. Patch is in testing.',at:t(0,2)}]},
 {id:'T-1040',subject:'Request: add MTN MoMo payment option',client:'c7',project:'p7',priority:'Medium',status:'Open',assignee:'u1',channel:'Portal',created:t(-2),updated:t(-1),thread:[{from:'client',text:'Can customers pay with MTN MoMo directly at checkout?',at:t(-2)}]},
 {id:'T-1039',subject:'Reset password for registrar account',client:'c5',project:'p5',priority:'Low',status:'Resolved',assignee:'u7',channel:'Email',created:t(-3),updated:t(-3),thread:[{from:'client',text:'Registrar cannot log in.',at:t(-3)},{from:'staff',text:'Password reset link sent and confirmed working.',at:t(-3)}]},
 {id:'T-1038',subject:'Certificates show wrong issue date',client:'c5',project:'p5',priority:'High',status:'Waiting on client',assignee:'u4',channel:'Email',created:t(-4),updated:t(-2),thread:[{from:'client',text:'Certificates generated this week carry last month’s date.',at:t(-4)},{from:'staff',text:'Which batch were they generated from? We need the batch reference.',at:t(-2)}]},
 {id:'T-1037',subject:'SSL certificate renewal reminder',client:'c8',project:'p8',priority:'Medium',status:'Resolved',assignee:'u1',channel:'System',created:t(-9),updated:t(-8),thread:[{from:'staff',text:'Certificate renewed and verified.',at:t(-8)}]},
 {id:'T-1036',subject:'Lecture audio buffering on mobile data',client:'c2',project:'p2',priority:'Medium',status:'Open',assignee:'u5',channel:'Email',created:t(-5),updated:t(-4),thread:[{from:'client',text:'Listeners on 3G report long buffering.',at:t(-5)}]}
],
messages:[
 {id:'m1',from:'Ruth Namatovu',email:'ruth@kcpc.example',org:'Kampala Capital Parish Council',subject:'Project brief: parish records and permits',body:'Good morning TechSate team,\n\nWe submitted a brief through your website this morning. We would like to arrange a demo of a comparable system before our council meeting on the 18th.\n\nPlease let us know what times work this week.\n\nKind regards,\nRuth',at:t(0,2),read:false,starred:true,folder:'inbox'},
 {id:'m2',from:'Dr. Patrick Wanyama',email:'pwanyama@ertc.example',org:'Eastern Region Teaching College',subject:'Question about hosting and data residency',body:'Hello,\n\nWhere will our data be hosted and can it stay in Uganda? Our governing council will ask.\n\nThank you,\nPatrick',at:t(0,7),read:false,starred:false,folder:'inbox'},
 {id:'m3',from:'Fatuma Nansamba',email:'fatuma@crescent.example',org:'Crescent Primary Schools',subject:'Re: Proposal for four-campus rollout',body:'Dear team,\n\nThe board has reviewed the proposal. We have a few questions on phasing and training. Can we meet on Thursday?\n\nFatuma',at:t(-1),read:true,starred:true,folder:'inbox'},
 {id:'m4',from:'Mary Akello',email:'makello@teso.example',org:'Teso Health Network',subject:'Intro call follow-up',body:'Thank you for the call yesterday. As discussed, attached are the clinic locations and the referral form we use today.',at:t(-2),read:true,starred:false,folder:'inbox'},
 {id:'m5',from:'Careers form',email:'noreply@techsate.com',org:'Website',subject:'New application: Laravel / PHP Engineer',body:'A new application was received from Andrew Mutebi. View it under Careers › Applicants.',at:t(-2),read:true,starred:false,folder:'inbox'},
 {id:'m6',from:'Susan Birungi',email:'susan@hopemothers.example',org:'Hope Mothers Network',subject:'Thanks for the website examples',body:'The SafeMom website is close to what we want. Could you share a rough timeline and cost range?',at:t(-3),read:true,starred:false,folder:'inbox'}
],
portfolio:[
 {id:'w1',title:'UMSC Sharia Directorate',slug:'umsc-sharia-directorate',sector:'Faith & community',type:'Enterprise system',summary:'A secure records and workflow platform for the Sharia Directorate of the Uganda Muslim Supreme Council.',stack:['Laravel','MySQL','RBAC'],img:'projects/umsc-sharia-directorate-desktop.png',published:true,featured:true,year:2023,views:2140},
 {id:'w2',title:'Ugandan Sheikhs',slug:'ugandan-sheikhs',sector:'Faith & community',type:'Web platform',summary:'A lecture and book streaming platform that brings Ugandan scholars’ teaching to listeners everywhere.',stack:['Laravel','Streaming','Vue'],img:'projects/ugandan-sheikhs-desktop.png',published:true,featured:true,year:2023,views:3310},
 {id:'w3',title:'SMASA',slug:'smasa',sector:'Education',type:'Enterprise system',summary:'A modular school management system connecting administrators, teachers, parents and students.',stack:['Laravel','MySQL','Parents portal'],img:'projects/smasa-desktop.png',published:true,featured:true,year:2025,views:2870},
 {id:'w4',title:'Al-Hilal Online Academy',slug:'alhilal-online-academy',sector:'Education',type:'Web platform',summary:'An online academy platform delivering structured courses, lessons and progress tracking to students anywhere.',stack:['Laravel','Course engine'],img:'projects/alhilal-online-academy-desktop.png',published:true,featured:false,year:2024,views:1760},
 {id:'w5',title:'ITEB',slug:'iteb',sector:'Education',type:'Enterprise system',summary:'A registration, approval and certification platform for the Idaad and Thanawi Examinations Board (U).',stack:['Laravel','PDF certificates','Workflows'],img:'projects/iteb-desktop.webp',published:true,featured:true,year:2024,views:1980},
 {id:'w6',title:'KAMSSA',slug:'kamssa',sector:'Education',type:'Enterprise system',summary:'An examinations platform: subject registration, marks entry, grading and reporting across member schools.',stack:['Laravel','Marks entry','Reports'],img:'projects/kamssa-desktop.webp',published:true,featured:false,year:2024,views:1420},
 {id:'w7',title:'WAKATA',slug:'wakata',sector:'Retail & e-commerce',type:'Web platform',summary:'An online bookshop and exam-prep store with a complete back office for books, past papers, orders and deliveries.',stack:['Laravel','Payments'],img:'projects/wakata-desktop.webp',published:true,featured:false,year:2024,views:1210},
 {id:'w8',title:'Lease Ventures',slug:'lease-ventures',sector:'Finance & leasing',type:'Website',summary:'A showcase website for a vehicle leasing business, with a browsable fleet, quote requests and WhatsApp enquiries.',stack:['HTML/CSS','WhatsApp'],img:'projects/lease-ventures-desktop.webp',published:true,featured:false,year:2025,views:980},
 {id:'w9',title:'SOZO Property Consultants',slug:'sozo',sector:'Real estate',type:'Web platform',summary:'A land and property sales platform tracking plots, houses, instalment payments, receipts and client follow-up.',stack:['Laravel','Instalments'],img:'projects/sozo-desktop.webp',published:true,featured:false,year:2025,views:1105},
 {id:'w10',title:'SafeMom Uganda',slug:'safemom',sector:'NGO & development',type:'Website',summary:'A public website presenting programmes, expansion plan and impact, with clear routes for families and donors.',stack:['HTML/CSS','Donations'],img:'projects/safemom-desktop.webp',published:true,featured:false,year:2026,views:640}
],
articles:[
 {id:'a1',title:'Role-based access control: designing permissions that scale',slug:'designing-permissions-that-scale',category:'Engineering',author:'u1',status:'Published',date:d(-34),read:7,views:1840,excerpt:'Permissions are the backbone of institutional software. Here is how to design them well.',tags:['RBAC','Security','Laravel']},
 {id:'a2',title:'Five questions to answer before commissioning a large-scale system',slug:'questions-before-commissioning-a-national-system',category:'Strategy',author:'u3',status:'Published',date:d(-58),read:6,views:2290,excerpt:'A sharper brief creates a stronger foundation. Start with these five questions.',tags:['Procurement','Planning']},
 {id:'a3',title:'Why Laravel remains a strong choice for institutional platforms',slug:'why-laravel-for-institutional-platforms',category:'Engineering',author:'u4',status:'Published',date:d(-81),read:8,views:2760,excerpt:'Mature, productive and well-supported: the case for Laravel in long-lived systems.',tags:['Laravel','Architecture']},
 {id:'a4',title:'Designing offline-tolerant systems for patchy connectivity',slug:'offline-tolerant-systems',category:'Engineering',author:'u5',status:'Draft',date:d(2),read:9,views:0,excerpt:'What changes in your architecture when connections drop mid-form.',tags:['Offline','UX']},
 {id:'a5',title:'Migrating a school from spreadsheets to a management system',slug:'migrating-schools-from-spreadsheets',category:'Case notes',author:'u3',status:'Scheduled',date:d(6),read:6,views:0,excerpt:'A practical playbook drawn from the SMASA rollout.',tags:['Education','Migration']}
],
services:[
 {id:'s1',kind:'Service',name:'Enterprise Systems',icon:'layers',slug:'enterprise-systems',summary:'Secure, role-aware systems for complex institutions.',status:'Live',enquiries:41,featured:true},
 {id:'s2',kind:'Service',name:'Web Platforms',icon:'globe',slug:'web-platforms',summary:'Scalable portals, marketplaces and content platforms.',status:'Live',enquiries:37,featured:true},
 {id:'s3',kind:'Service',name:'Mobile Apps',icon:'smartphone',slug:'mobile-apps',summary:'Native-feeling apps for field teams and citizens.',status:'Live',enquiries:22,featured:false},
 {id:'s4',kind:'Service',name:'UI/UX Design',icon:'pen',slug:'ui-ux-design',summary:'Research-led interfaces and design systems.',status:'Live',enquiries:18,featured:false},
 {id:'s5',kind:'Service',name:'Integrations & APIs',icon:'plug',slug:'integrations-api',summary:'Payments, SMS, identity and legacy-system bridges.',status:'Live',enquiries:15,featured:false},
 {id:'s6',kind:'Service',name:'Cloud & Support',icon:'cloud',slug:'cloud-support',summary:'Hosting, monitoring, backups and ongoing care.',status:'Live',enquiries:29,featured:false},
 {id:'s7',kind:'Solution',name:'Government & Public Sector',icon:'landmark',slug:'government',summary:'Records, permits and revenue systems.',status:'Live',enquiries:19,featured:false},
 {id:'s8',kind:'Solution',name:'Education & Universities',icon:'grad',slug:'education',summary:'Management, exams and e-learning.',status:'Live',enquiries:46,featured:true},
 {id:'s9',kind:'Solution',name:'NGO & Development',icon:'heart',slug:'ngo',summary:'Programme tracking, donors and reporting.',status:'Live',enquiries:17,featured:false},
 {id:'s10',kind:'Solution',name:'Banking & Finance',icon:'wallet',slug:'finance',summary:'Loans, savings and compliance workflows.',status:'Live',enquiries:24,featured:false},
 {id:'s11',kind:'Solution',name:'Faith & Community',icon:'users',slug:'community',summary:'Records, media and member services.',status:'Live',enquiries:12,featured:false}
],
jobs:[
 {id:'j1',title:'Laravel / PHP Engineer',dept:'Engineering',type:'Full-time',location:'Kampala (hybrid)',status:'Open',posted:d(-18),closes:d(20),applicants:14},
 {id:'j2',title:'Frontend Developer',dept:'Engineering',type:'Full-time',location:'Kampala (hybrid)',status:'Open',posted:d(-18),closes:d(20),applicants:21},
 {id:'j3',title:'UI/UX Designer',dept:'Design',type:'Full-time',location:'Kampala (hybrid)',status:'Open',posted:d(-9),closes:d(28),applicants:9},
 {id:'j4',title:'QA & Support Engineer',dept:'Delivery',type:'Full-time',location:'Kampala',status:'Paused',posted:d(-45),closes:d(-5),applicants:17}
],
applicants:[
 {id:'ap1',job:'j1',name:'Andrew Mutebi',email:'andrew.m@example.com',exp:'5 yrs',stage:'Screening',rating:4,applied:t(-2),source:'Careers page'},
 {id:'ap2',job:'j1',name:'Esther Nabukenya',email:'esther.n@example.com',exp:'7 yrs',stage:'Interview',rating:5,applied:t(-6),source:'Referral'},
 {id:'ap3',job:'j1',name:'Collins Odongo',email:'collins.o@example.com',exp:'3 yrs',stage:'Applied',rating:3,applied:t(-1),source:'LinkedIn'},
 {id:'ap4',job:'j2',name:'Winnie Atuhaire',email:'winnie.a@example.com',exp:'4 yrs',stage:'Interview',rating:4,applied:t(-8),source:'Careers page'},
 {id:'ap5',job:'j2',name:'Isaac Wasswa',email:'isaac.w@example.com',exp:'2 yrs',stage:'Applied',rating:3,applied:t(0,6),source:'Careers page'},
 {id:'ap6',job:'j3',name:'Naomi Kiconco',email:'naomi.k@example.com',exp:'6 yrs',stage:'Offer',rating:5,applied:t(-9),source:'Referral'},
 {id:'ap7',job:'j3',name:'Brenda Auma',email:'brenda.a@example.com',exp:'3 yrs',stage:'Screening',rating:3,applied:t(-3),source:'Careers page'},
 {id:'ap8',job:'j4',name:'Ronald Ssebugwawo',email:'ronald.s@example.com',exp:'4 yrs',stage:'Rejected',rating:2,applied:t(-30),source:'LinkedIn'}
],
media:[
 {id:'f1',name:'logo-full.webp',path:'logo-full.webp',kind:'image',size:'18 KB',folder:'Brand'},
 {id:'f2',name:'logo-mark.png',path:'logo-mark.png',kind:'image',size:'12 KB',folder:'Brand'},
 {id:'f3',name:'logo-mark-white.png',path:'logo-mark-white.png',kind:'image',size:'11 KB',folder:'Brand'},
 {id:'f4',name:'smasa-desktop.png',path:'projects/smasa-desktop.png',kind:'image',size:'186 KB',folder:'Projects'},
 {id:'f5',name:'smasa-mobile.jpg',path:'projects/smasa-mobile.jpg',kind:'image',size:'74 KB',folder:'Projects'},
 {id:'f6',name:'iteb-desktop.webp',path:'projects/iteb-desktop.webp',kind:'image',size:'61 KB',folder:'Projects'},
 {id:'f7',name:'kamssa-desktop.webp',path:'projects/kamssa-desktop.webp',kind:'image',size:'58 KB',folder:'Projects'},
 {id:'f8',name:'wakata-desktop.webp',path:'projects/wakata-desktop.webp',kind:'image',size:'64 KB',folder:'Projects'},
 {id:'f9',name:'sozo-desktop.webp',path:'projects/sozo-desktop.webp',kind:'image',size:'52 KB',folder:'Projects'},
 {id:'f10',name:'safemom-desktop.webp',path:'projects/safemom-desktop.webp',kind:'image',size:'49 KB',folder:'Projects'},
 {id:'f11',name:'lease-ventures-desktop.webp',path:'projects/lease-ventures-desktop.webp',kind:'image',size:'47 KB',folder:'Projects'},
 {id:'f12',name:'banking-and-finance.png',path:'sectors/banking-and-finance.png',kind:'image',size:'142 KB',folder:'Sectors'},
 {id:'f13',name:'education-and-Universities.png',path:'sectors/education-and-Universities.png',kind:'image',size:'151 KB',folder:'Sectors'},
 {id:'f14',name:'government-and-public-sector.png',path:'sectors/government-and-public-sector.png',kind:'image',size:'139 KB',folder:'Sectors'},
 {id:'f15',name:'define.png',path:'flow/define.png',kind:'image',size:'88 KB',folder:'Process'},
 {id:'f16',name:'build.png',path:'flow/build.png',kind:'image',size:'91 KB',folder:'Process'}
],
activity:[
 {id:'g1',user:'u2',action:'created lead',target:'Samuel Byamukama · Western Uganda Teachers SACCO',icon:'inbox',at:t(0,1)},
 {id:'g2',user:'u1',action:'sent invoice',target:'INV-2026-031 to SOZO Property Consultants',icon:'receipt',at:t(0,3)},
 {id:'g3',user:'u4',action:'moved project phase',target:'Online Academy Platform → Testing',icon:'branch',at:t(0,5)},
 {id:'g4',user:'u7',action:'resolved ticket',target:'T-1039 Reset password for registrar account',icon:'check-circle',at:t(-1,1)},
 {id:'g5',user:'u3',action:'published article',target:'Why Laravel remains a strong choice…',icon:'file',at:t(-2)},
 {id:'g6',user:'u1',action:'changed role',target:'Joseph Mugisha: Content Editor (suspended)',icon:'key',at:t(-3)},
 {id:'g7',user:'u2',action:'moved lead to Proposal',target:'Crescent Primary Schools',icon:'target',at:t(-4)},
 {id:'g8',user:'u5',action:'uploaded media',target:'safemom-desktop.webp',icon:'image',at:t(-5)},
 {id:'g9',user:'u1',action:'signed in',target:'from Kampala, UG · Chrome on Windows',icon:'lock',at:t(-5,3)},
 {id:'g10',user:'u3',action:'created project',target:'Nile Basin Mobile Banking Prototype',icon:'rocket',at:t(-7)},
 {id:'g11',user:'u8',action:'was invited',target:'grace@techsate.com as Finance',icon:'mail',at:t(-9)},
 {id:'g12',user:'u1',action:'updated setting',target:'Security › Require 2FA for admins',icon:'settings',at:t(-11)}
],
notifications:[
 {id:'n1',icon:'inbox',title:'New lead from the project wizard',text:'Samuel Byamukama · Western Uganda Teachers SACCO',at:t(0,1),read:false,href:'leads'},
 {id:'n2',icon:'alert',title:'Invoice overdue',text:'INV-2026-030 · Al-Hilal Online Academy · UGX 18.5M',at:t(0,4),read:false,href:'invoices'},
 {id:'n3',icon:'life',title:'Urgent ticket assigned',text:'T-1041 Parents cannot see term 3 report cards',at:t(0,6),read:false,href:'tickets'},
 {id:'n4',icon:'briefcase',title:'New application',text:'Andrew Mutebi applied for Laravel / PHP Engineer',at:t(-2),read:true,href:'careers'},
 {id:'n5',icon:'rocket',title:'Launch in 9 days',text:'SOZO Property Sales Platform is due ' + d(9),at:t(-2),read:true,href:'projects'}
],
pages:[]
};
/* public site pages (for the SEO manager) — derived from the live sitemap structure */
var P=[['index','Home','/'],['about','About','/about'],['services','Services','/services'],['solutions','Solutions','/solutions'],['work','Work','/work'],['process','Process','/process'],['technology','Technology','/technology'],['security','Security','/security'],['insights','Insights','/insights'],['careers','Careers','/careers'],['contact','Contact','/contact'],['start-project','Start a project','/start-project'],['faq','FAQ','/faq'],['privacy','Privacy','/privacy'],['terms','Terms','/terms']];
seed.pages=P.map(function(p,i){return{id:'pg'+i,file:p[0],title:p[1]+' | TechSate Technologies',name:p[1],url:p[2],desc:p[1]==='Home'?'TechSate Technologies designs and engineers secure, scalable software for government, education, NGOs, finance and enterprise from Kampala, Uganda.':'',indexed:true,updated:d(-(i*3+2))}});

/* analytics series (last 12 months) */
TS.series={
 months:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
 revenue:[38,52,47,61,58,72,66,81,77,92,88,104],               /* UGX millions invoiced */
 visitors:[1820,2110,2480,2390,2860,3120,3340,3690,3510,4120,4380,4710],
 enquiries:[9,12,11,15,14,19,18,23,21,27,26,31],
 traffic:[['Organic search',46],['Direct',24],['Referral',16],['LinkedIn',9],['Other',5]],
 topPages:[['/index',9820,'2:14'],['/work',4310,'3:05'],['/services/enterprise-systems',2870,'1:58'],['/start-project',2410,'4:22'],['/insights/why-laravel-for-institutional-platforms',1980,'3:41'],['/solutions/education',1760,'2:07'],['/contact',1520,'1:12']],
 devices:[['Mobile',58],['Desktop',37],['Tablet',5]],
 countries:[['Uganda',71],['Kenya',9],['United Kingdom',6],['United States',5],['Tanzania',4],['Other',5]]
};

/* ---------- store ---------- */
function Col(name){this.name=name;this.key='tsa:'+name}
Col.prototype={
 all:function(){try{var r=localStorage.getItem(this.key);if(r)return JSON.parse(r)}catch(e){}var s=JSON.parse(JSON.stringify(seed[this.name]||[]));this._w(s);return s},
 _w:function(a){try{localStorage.setItem(this.key,JSON.stringify(a))}catch(e){}},
 get:function(id){return this.all().filter(function(x){return x.id===id})[0]},
 add:function(o){var a=this.all();o.id=o.id||(this.name[0]+Date.now().toString(36)+Math.random().toString(36).slice(2,5));a.unshift(o);this._w(a);return o},
 update:function(id,patch){var a=this.all(),r;a.forEach(function(x){if(x.id===id){Object.assign(x,patch);r=x}});this._w(a);return r},
 remove:function(id){this._w(this.all().filter(function(x){return x.id!==id}))}
};
/* Collections held in the database (window.TS_DATA): read from memory, write through to the server. */
function send(method,path,body){
  fetch(window.TS_URL+'/'+path,{method:method,keepalive:true,headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':window.TS_CSRF},body:body?JSON.stringify(body):undefined})
    .then(function(r){if(!r.ok)throw r}).catch(function(){TS.toast('That change was not saved.',true);setTimeout(function(){location.reload()},1800)});
}
function Remote(name){this.name=name}
Remote.prototype={
 all:function(){return JSON.parse(JSON.stringify(window.TS_DATA[this.name]))},
 get:Col.prototype.get,
 add:function(o,done){var self=this,row=Object.assign({},o),temp='tmp'+Date.now();row.id=temp;window.TS_DATA[this.name].unshift(row);
  row.saved=fetch(window.TS_URL+'/'+this.name,{method:'POST',keepalive:true,headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':window.TS_CSRF},body:JSON.stringify(o)})
   .then(function(r){if(!r.ok)throw r;return r.json()}).then(function(j){row.id=j.id;return Promise.resolve(done&&done(j.id)).then(function(){location.reload()})}).catch(function(){window.TS_DATA[self.name]=window.TS_DATA[self.name].filter(function(x){return x!==row});TS.toast('That was not saved.',true)});
  return row},
 update:function(id,patch){var r=window.TS_DATA[this.name].filter(function(x){return x.id===id})[0];if(r){Object.assign(r,patch);send('PATCH',this.name+'/'+id,patch)}return r},
 remove:function(id){window.TS_DATA[this.name]=window.TS_DATA[this.name].filter(function(x){return x.id!==id});send('DELETE',this.name+'/'+id)}
};
TS.db={
 col:function(n){return window.TS_DATA&&window.TS_DATA[n]?new Remote(n):new Col(n)},
 reset:function(){Object.keys(localStorage).filter(function(k){return k.indexOf('tsa:')===0}).forEach(function(k){localStorage.removeItem(k)})},
 init:function(){try{if(localStorage.getItem('tsa:__v')!==VERSION){TS.db.reset();localStorage.setItem('tsa:__v',VERSION)}}catch(e){}}
};
TS.db.init();
TS.lookup={
 user:function(id){return TS.db.col('users').get(id)||{name:'Unassigned',id:id}},
 client:function(id){return TS.db.col('clients').get(id)||{name:'—',id:id}},
 project:function(id){return TS.db.col('projects').get(id)||{name:'—',id:id}}
};
})();
