<?php

// English. Same keys as uk.php; missing ones fall back to Ukrainian.

return [
    'meta' => [
        'site_title' => 'Garage24 — taxi fleet management software',
        'site_description' => 'Taxi fleet management software: driver schedules, payouts from Uklon trips, vehicle, maintenance and fuel tracking. Free start, pay as you go: a monthly fee and only active cars.',
    ],

    'nav' => [
        'features' => 'Features',
        'target' => 'Who it is for',
        'pricing' => 'Pricing',
        'blog' => 'Blog',
        'docs' => 'Documentation',
        'docs_staff' => 'Staff guide',
        'docs_driver' => 'Driver guide',
        'driver' => 'For drivers',
        'contacts' => 'Contacts',
        'login' => 'Log in',
        'login_mobile' => 'Log in to the cabinet',
        'menu' => 'Menu',
    ],

    'footer' => [
        'tagline' => 'Modern tools for running a vehicle fleet. Automate the routine and grow your profit.',
        'product' => 'Product',
        'info' => 'Information',
        'contact' => 'Contact us',
        'privacy' => 'Privacy policy',
        'terms' => 'Terms of use',
        'offer' => 'Public offer',
        'rights' => 'All rights reserved.',
        'target' => 'Who it is for',
    ],

    'cookies' => [
        'text' => 'We use Google Analytics cookies to see which pages are useful and to improve the site. There are no ads on the site. Details are in our',
        'privacy_link' => 'privacy policy',
        'accept' => 'Got it',
        'title' => 'About cookies',
    ],

    'contacts' => [
        'meta' => ['title' => 'Contacts', 'description' => 'Contact us for a consultation or technical support. We are always in touch.'],
        'hero' => ['title' => 'Contact us', 'subtitle' => 'Write to us using the form below — we will get back to you shortly.', 'telegram' => 'Message us on Telegram'],
        'clients' => [
            'title' => 'Already a Garage24 client?',
            'text' => 'This form is for general questions. If you already use Garage24, include the name of your fleet in the message.',
            'text_2' => 'That way we see your fleet right away and can help faster.',
        ],
        'form' => [
            'title' => 'Not with us yet?',
            'text' => 'Fill in the form if you have questions about getting started, pricing or what the system can do.',
            'success' => ['title' => 'Message sent!', 'text' => 'We will get back to you shortly.'],
            'recaptcha' => ['text' => 'This site is protected by reCAPTCHA and the Google', 'privacy' => 'Privacy Policy', 'and' => 'and', 'terms' => 'Terms of Service'],
            'errors' => ['required' => 'This field is required', 'general' => 'Something went wrong. Please try again later.', 'network' => 'Network error. Please try again later.'],
            'fallback' => [
                'name' => ['label' => 'Your name', 'placeholder' => 'John Smith'],
                'email' => ['label' => 'Email'],
                'phone' => ['label' => 'Phone'],
                'message' => ['label' => 'Your question', 'placeholder' => 'For example: do you integrate with Bolt?'],
            ],
            'submit' => 'Send request',
            'sending' => 'Sending...',
        ],
    ],

    'order_form' => [
        'success' => ['check_email' => 'Check your inbox (including Spam) to activate your account.', 'login' => 'Log in to the cabinet', 'forgot' => 'Forgot your password?', 'restore' => 'Restore access'],
        'resend' => ['button' => 'Send the email again', 'sending' => 'Sending...', 'wait_prefix' => 'Wait ', 'wait_suffix' => 's'],
        'help' => ['text' => 'Trouble signing in or registering?', 'link' => 'write to us'],
        'consent' => 'I agree to the :privacy and the :offer',
        'consent_privacy' => 'Privacy policy',
        'consent_offer' => 'Public offer',
        'js' => [
            'fields' => ['name' => 'Your name', 'name_placeholder' => 'John Smith', 'email_login' => 'Email (login)', 'park_name' => 'Fleet / company name', 'park_name_placeholder' => 'Fleet LLC', 'phone' => 'Phone', 'message' => 'Your message', 'message_placeholder' => 'Number of vehicles, special requests...'],
            'status' => ['already_active' => 'Your account is already activated.', 'not_activated' => 'You are already registered but not activated yet.', 'registered' => 'Your fleet has been registered.', 'lead_accepted' => 'Thank you! We have received your request.', 'account_active' => 'The account is already activated.', 'resent' => 'The email has been sent again!'],
            'title' => ['enterprise' => 'Custom terms', 'register' => 'Fleet registration'],
            'button' => ['processing' => 'Processing...', 'consultation' => 'Request a consultation', 'create' => 'Create account'],
            'errors' => ['consent' => 'Please confirm that you agree to the terms.', 'required' => 'This field is required', 'server' => 'Server error.', 'network' => 'Network error. Please try again later.', 'send' => 'Sending failed.', 'network_short' => 'Network error.'],
        ],
        'plans' => [
            'monthly' => ['title' => 'Monthly payment', 'text' => 'Pay as you go at the end of the month'],
            'yearly' => ['title' => 'Annual subscription', 'text' => '100 UAH per car discount'],
            'note' => 'You can change your plan at any time in your account.',
        ],
    ],

    // Перемикач теми в шапці (partials/theme-toggle), поки лише на сторінках блогу
    'theme' => [
        'toggle' => 'Light / dark theme',
    ],

    'blog' => [
        'index' => [
            'title' => 'Taxi fleet management blog',
            'meta_title' => 'Taxi fleet management blog: drivers, cars, Uklon',
            'meta_description' => 'How to run a taxi fleet: driver payouts, shift schedules, maintenance, mileage and Uklon integration. Garage24 news and tips.',
            'subtitle' => 'Articles for taxi fleet owners, market news and Garage24 updates.',
            'read_more' => 'Read more',
            'pagination' => 'Blog pages',
            'newer' => 'Newer',
            'older' => 'Older',
            'page_of' => 'Page :page of :total',
            'empty' => 'No articles yet.',
            'all' => 'All',
            'categories' => 'Blog sections',
            'view' => 'List view',
            'view_grid' => 'Grid',
            'view_list' => 'List',
        ],
        // Sections (App\Blog\BlogCategory): switcher label, page /blog/<section>
        'categories' => [
            'guides' => [
                'name' => 'Fleet owner guides',
                'title' => 'Guides for taxi fleet owners',
                'subtitle' => 'Uklon, drivers, cars and fleet money: how a taxi fleet works and what to do about it.',
                'meta_title' => 'Guides for taxi fleet owners: Uklon, drivers, cars',
                'meta_description' => 'Articles for taxi fleet owners: Uklon conditions, branding, car classes, fleet economics and working with drivers.',
            ],
            'news' => [
                'name' => 'Market news',
                'title' => 'Taxi market news',
                'subtitle' => 'What changed in taxi this week: Uklon, Bolt, Uber, laws, taxes and the car market.',
                'meta_title' => 'Taxi market news: Uklon, Bolt, taxes',
                'meta_description' => 'A weekly taxi news roundup for fleet owners: changes at Uklon, Bolt and Uber, laws, taxes and the car market.',
            ],
            'updates' => [
                'name' => 'Garage24 updates',
                'title' => 'Garage24 updates',
                'subtitle' => "What's new in the taxi fleet software: features, reports, the driver app.",
                'meta_title' => 'Garage24 updates: new in the taxi fleet software',
                'meta_description' => 'New Garage24 features: driver and car records, payouts, schedule, reports, Uklon integration and the driver app.',
            ],
        ],
        'post' => [
            'reading_time' => ':min min read',
            'contents' => 'Contents',
            'all' => 'All articles',
            'published' => 'Published:',
            // Перелінковка під статтею (App\Seo\RelatedLinks)
            'related' => 'Read also',
            'docs' => 'How it works in the dashboard',
            'features' => 'Garage24 fleet management system: all features',
        ],
        'search' => [
            'hint' => 'Start typing — at least 2 letters',
            'close' => 'Close',
            'placeholder' => 'Search articles...',
        ],
    ],

    'docs' => [
        // Статті блогу на тему сторінки документації (App\Seo\RelatedLinks)
        'related_blog' => 'More in the blog',
        'meta' => [
            'title' => 'Documentation',
            'description' => 'Guides, tips and answers to common questions about Garage24, the CRM for running a vehicle fleet.',
        ],
        'index' => [
            'title' => 'Garage24 knowledge base',
            'subtitle' => 'Guides, tips and answers to common questions.',
            'go_to_section' => 'Go to the ":title" section.',
            'read' => 'Read',
            // Посилання на посібник водія (/driver) над списком розділів
            'driver_banner' => [
                'question' => 'Are you a driver?',
                'link' => 'Driver guide',
            ],
            'help' => [
                'title' => 'Did not find an answer?',
                'text' => 'Our support team is ready to help.',
                'cta' => 'Contact support',
            ],
        ],
        'badge' => [
            'new' => 'New',
        ],
        'page' => [
            'contents' => 'Section contents',
            'nav' => 'Documentation',
            'sections' => 'Sections: :title',
            'breadcrumb' => 'Documentation',
        ],
        'placeholder' => [
            'alt' => 'Screenshot',
            'title' => 'An image is coming soon',
            'text' => 'We are working on the documentation',
        ],
        'search' => [
            'placeholder' => 'Search...',
        ],
    ],

    // Посібник водія — окремий розділ (/driver, content/driver; DriverGuideController, шаблони документації)
    'driver' => [
        'meta' => [
            'title' => 'Driver guide',
            'description' => 'How drivers use the Garage24 app: signing in with a phone number, taking and returning a vehicle, shift records.',
        ],
        'index' => [
            'title' => 'Driver guide',
            'subtitle' => 'How to work in the Garage24 app: sign-in, shift, records.',
        ],
        'page' => [
            'nav' => 'Driver guide',
            'breadcrumb' => 'Driver guide',
        ],
    ],

    // Посібник персоналу — окремий розділ (/help, content/help; HelpGuideController, шаблони документації)
    'help' => [
        'meta' => [
            'title' => 'Staff guide',
            'description' => 'How taxi fleet staff work in the Garage24 dashboard: sign-in, work schedule, vehicle maintenance, earnings reports.',
        ],
        'index' => [
            'title' => 'Staff guide',
            'subtitle' => 'How to work in the Garage24 dashboard: schedule, vehicle maintenance, earnings.',
        ],
        'page' => [
            'nav' => 'Staff guide',
            'breadcrumb' => 'Staff guide',
        ],
        // Шапка й підвал домену help.g24.com.ua (views/help-site): ведуть на основний сайт — ліди
        'site' => [
            'try' => 'Try for free',
            'about' => 'What is Garage24',
            'footer_pitch' => 'Not using Garage24 in your fleet yet? The start is free.',
        ],
    ],

    'search' => [
        'nothing_found' => 'Nothing found',
    ],

    'language' => [
        'label' => 'Language',
    ],

    'errors' => [
        '404' => [
            'title' => '404 - Page not found',
            'description' => 'The page you are looking for does not exist.',
            'heading' => 'Page not found',
            'text' => 'Looks like you got lost. The page you are looking for has been moved or deleted.',
            'home' => 'Back to home',
            'contact' => 'Contact us',
        ],
    ],

    // Home page (views/landing.blade.php)
    'landing' => [
        'meta' => [
            'title' => 'Taxi fleet management software: drivers, cars, payouts',
            'description' => 'Taxi fleet management software: driver schedules, payouts from Uklon trips, vehicle, maintenance and fuel tracking. Free start, pay as you go: a monthly fee and only active cars.',
        ],
        'hero' => [
            'title_1' => 'Taxi fleet management software',
            'title_2' => 'without Excel and chaos',
            'subtitle' => 'Replace Excel, notebooks and chaotic chats with one system. Fleet records, driver schedules, payouts and repairs in one window.',
        ],
        'benefits' => [
            'pay_as_you_go' => [
                'title' => 'Pay as you go',
                'text' => 'Use it first, pay later. No prepayments',
            ],
            'all_included' => [
                'title' => 'All included',
                'text' => 'One plan. Every feature available from day one. No "Pro" editions',
            ],
            'active_only' => [
                'title' => 'Pay for active cars only',
                'text' => 'Car in for repairs? You don\'t pay for it. We only count cars that are working',
            ],
        ],
        'cta' => [
            'start' => 'Get started',
            'target' => 'Who it\'s for',
            'setup_note' => 'Setup takes less than 15 minutes. Free start.',
            'title' => 'Order costs less than chaos',
            'text' => 'Start today. Your first invoice arrives only a month later, and only if the system has been useful to you.',
            'note' => 'No card required. Pay as you go.',
        ],
        'pains' => [
            'title' => 'Sound familiar?',
            'subtitle' => 'A typical story when scaling up: the business grows, and control slips away.',
            'finance' => [
                'title' => 'Finances in a "black box"',
                'text' => 'You see money moving, but you don\'t know the real profit of each car. Money gets lost between spreadsheets and cards.',
            ],
            'schedule' => [
                'title' => 'Chaotic schedules',
                'text' => 'The dispatcher keeps shifts in their head. Cars sit idle because someone "forgot" to find a driver. Fines go to the wrong people.',
            ],
            'repairs' => [
                'title' => 'Repairs as "firefighting"',
                'text' => 'Oil changes come up only when the engine starts knocking. Repair history lives in Viber chats that nobody can check.',
            ],
        ],
        'app' => [
            'badge' => 'Android and iOS',
            'title' => 'An app for drivers and staff',
            'subtitle' => 'Drivers log everything from their phone the moment it happens. Staff see it right away and work with drivers from their phone too, with no calls and no paperwork.',
            'items' => [
                'Car pick-up and return with the odometer reading',
                'Cash handovers, refuelling and expenses in two taps',
                'Fault reports with a status and the fleet\'s reply',
                'Two-week schedule, fleet contacts and instructions, SOS',
                'Works offline: entries are sent automatically later',
            ],
            'staff' => 'Staff get their own mode: drivers, payouts, deposits, expenses, maintenance and documents. Ukrainian, English and Russian, dark theme.',
        ],
        'modules' => [
            'title' => 'Order instead of chaos',
            'subtitle' => 'Taxi fleet management in one system: everything for the fleet\'s daily work.',
            'items' => [
                'schedule' => [
                    'title' => 'Schedule and assignments',
                    'text' => 'Shifts planned ahead without overlaps: the system won\'t let you put one driver on two cars.',
                    'items' => [
                        'Drag and drop in the calendar',
                        'Pick-up and return with mileage',
                        'Who drove the car and when',
                    ],
                ],
                'payouts' => [
                    'title' => 'Earnings and payouts',
                    'text' => 'Driver settlements based on Uklon trips and cash, with bonuses, fines and expenses.',
                    'items' => [
                        'Revenue split schemes',
                        'Payouts and deposits',
                        'Driver expenses with approval',
                    ],
                ],
                'economics' => [
                    'title' => 'Fleet economics',
                    'text' => 'Income, expenses and profit by month and for every car.',
                    'items' => [
                        'Profit of each car',
                        'Expense categories',
                        'Uklon branding bonuses',
                    ],
                ],
                'fleet' => [
                    'title' => 'Fleet and documents',
                    'text' => 'A card for every car with photos, documents and history.',
                    'items' => [
                        'Insurance reminders',
                        'Car condition inspections',
                        'Retiring a car without losing its history',
                    ],
                ],
                'drivers' => [
                    'title' => 'Drivers and hiring',
                    'text' => 'Driver documents with expiry dates, self-registration, invitations from Uklon.',
                    'items' => [
                        'Driver sign-up from a phone',
                        'Documents with reminders',
                        'Inviting a driver from Uklon',
                    ],
                ],
                'service' => [
                    'title' => 'Maintenance and repairs',
                    'text' => 'Service schedule, repair shop costs, driver fault reports.',
                    'items' => [
                        'Fault reports with a status',
                        'Scheduled maintenance',
                        'Repair shop cost control',
                    ],
                ],
                'mileage' => [
                    'title' => 'Mileage and fuel',
                    'text' => 'Mileage and refuelling from the driver\'s phone, every day.',
                    'items' => [
                        'Daily mileage',
                        'Refuelling with litres and amount',
                        'Who hasn\'t reported mileage today',
                    ],
                ],
                'security' => [
                    'title' => 'Roles and activity log',
                    'text' => 'Managers, mechanics and accountants each see their own part. A full history of actions.',
                    'items' => [
                        'Access roles',
                        'Activity log',
                        'Daily backups',
                    ],
                ],
            ],
        ],
        'uklon' => [
            'badge' => 'Uklon integration',
            'title' => 'Uklon integration for your fleet',
            'text' => 'Garage24 connects to your Uklon partner account via the Uklon Fleet API and pulls in the data automatically. No copying by hand.',
            'trips' => [
                'title' => 'Trips and cash import',
                'text' => 'All orders, bonuses and tips go straight into the financial report.',
            ],
            'sync' => [
                'title' => 'Database sync',
                'text' => 'Load your drivers and cars from Uklon in one click (Link Fleet).',
            ],
            'statuses' => [
                'title' => 'Status control',
                'text' => 'See in real time who is online and who is resting.',
            ],
        ],
        'gps' => [
            'badge' => 'GPS trackers · Traccar',
            'title' => 'Every fleet vehicle on the map',
            'text' => 'Garage24 works with Traccar, an open GPS tracking server that supports hundreds of tracker models. Your vehicles with their plates are on the map right in the dashboard, next to drivers and shifts.',
            'own' => [
                'title' => 'Your own Traccar server',
                'text' => 'Already have Traccar? Enter the server address and token in the dashboard, and in a few minutes the trackers are linked to the vehicles.',
            ],
            'ours' => [
                'title' => 'Our server, turnkey',
                'text' => 'No server of your own? We connect your trackers to our Traccar server: set them up, check the installation, and the fleet sees everything in the dashboard.',
            ],
            'points' => [
                'Map: who is online, speed, ignition, last position',
                'Tracker, IMEI and SIM number linked to the vehicle',
                'A car in an underground car park without GPS stays on the map',
            ],
            'image_alt' => 'Fleet GPS tracker map in the Garage24 dashboard',
        ],
        'ecosystem' => [
            'title' => 'The Garage24 ecosystem',
            'subtitle' => 'Everyone works where it suits them.',
            'cabinet' => [
                'title' => 'Fleet dashboard',
                'text' => 'For the owner and managers: full fleet management. Works in the browser on a computer and a phone.',
                'items' => [
                    'Accounting and reports',
                    'Mobile version',
                    'Roles for every employee',
                ],
            ],
            'app' => [
                'title' => 'App',
                'text' => 'For drivers and staff. Drivers run their shift; staff handle drivers, payouts and maintenance from a phone.',
                'items' => [
                    'Android and iOS',
                    'Works offline',
                    'Dark theme',
                ],
            ],
            'bot' => [
                'title' => 'Telegram bot',
                'text' => 'For fleet groups: a driver sends a short message, the bot records it and replies with 👌.',
                'items' => [
                    'Pick-up and return, mileage',
                    'Cash and refuelling',
                    'Fault reports',
                ],
                'chat' => [
                    [
                        'author' => 'Alex',
                        'text' => '5683 returned 76081',
                        'reply' => '',
                    ],
                    [
                        'author' => 'Oleksii',
                        'text' => '5683 revs are unstable, needs the LPG mechanic',
                        'reply' => '',
                    ],
                    [
                        'author' => 'Ihor',
                        'text' => 'Took.8392.191569',
                        'reply' => 'Thank you! I understood it as: car 8392 picked up, mileage 191,569 km. Next time, please write it like this: 8392 picked up 191569',
                    ],
                ],
            ],
        ],
        'faq' => [
            'title' => 'Frequently asked questions',
            'items' => [
                [
                    'q' => 'What does Garage24 taxi fleet software do?',
                    'a' => 'It keeps records of cars and drivers, shift schedules, driver payouts from Uklon trips and cash, deposits, expenses, maintenance and mileage. Drivers work from the app or a Telegram bot, and the owner sees the profit of every car.',
                ],
                [
                    'q' => 'Can I move my data over from my old Excel spreadsheet?',
                    'a' => 'Yes! Our import module lets you load drivers and cars in a few minutes. The system will suggest how to match the columns. You can also sync drivers and cars with the Uklon database.',
                ],
                [
                    'q' => 'Is there a mobile app?',
                    'a' => 'Yes, for Android and iOS, for drivers and staff. Drivers pick up and return cars, log cash, mileage, refuelling, expenses and fault reports, and see their schedule; it works offline too. Staff, in their own mode, manage drivers, payouts, deposits, expenses and maintenance from a phone.',
                ],
                [
                    'q' => 'Is it safe to keep data in the cloud?',
                    'a' => 'We use reliable data isolation and encrypt sensitive information. Daily backups make sure you never lose your database. On request, we can consider connecting our system to your own database. However, for a small fleet our storage is the better choice.',
                ],
                [
                    'q' => 'Do I need a programmer to set it up?',
                    'a' => 'No. The system is built for ordinary users. Everything is configured through a clear interface.',
                ],
            ],
        ],
        'schema' => [
            'offer' => 'Free start, pay as you go',
        ],
    ],

    // Features (views/features.blade.php)
    'features' => [
        'meta' => [
            'title' => 'Fleet management system for taxi fleets',
            'description' => 'Garage24 fleet management features for taxi fleets: vehicle and driver records, shift schedules, payouts, maintenance, mileage, reports and Uklon integration.',
        ],
        'hero' => [
            'title' => 'Fleet management system',
            'subtitle' => 'Fleet and taxi fleet records in one program: cars, drivers, schedules, finances, maintenance and Uklon integration.',
        ],
        // Вступ під першим екраном: пошук «fleet management system / software»
        'intro' => [
            'title' => 'What is a fleet management system',
            'paragraphs' => [
                'Garage24 is fleet management software for taxi fleets and rental cars. It brings together cars, drivers, shifts, money and maintenance, so a manager sees the whole fleet on one screen and doesn\'t have to merge spreadsheets by hand.',
                'Fleet digitalization usually starts with Excel, notes on a phone and Telegram chats. Garage24 moves all of that into one system: you can upload your car list from a file in a few minutes, trips and cash come in from Uklon, and drivers log mileage, refueling and breakdowns through the bot or the app.',
                'The system suits both a small fleet of a few cars and a large taxi fleet. You pay only for active cars at the end of the month, so you can start with just a couple of vehicles.',
            ],
        ],
        // Questions below the feature list: the same texts go into FAQPage (features.blade.php)
        'faq' => [
            'title' => 'Questions about fleet management software',
            'items' => [
                ['q' => 'Why is fleet management software better than Excel?', 'a' => 'In a spreadsheet someone enters every shift, payout and repair by hand, and the data quickly drifts apart. In Garage24 trips and cash come in from Uklon automatically, drivers log mileage and refueling from their phones, and the system calculates payouts, debts and the profit of each car by itself. You can stop keeping spreadsheets altogether.'],
                ['q' => 'What should fleet management software be able to do?', 'a' => 'At the very least, keep track of cars and drivers, the shift schedule, mileage and maintenance, and calculate payouts, debts and the profit of each car. For taxis you also need a connection to Uklon: without it, trips and cash have to be copied by hand. Garage24 has all of this in one program, and drivers work through the app or the Telegram bot.'],
                ['q' => 'How do I keep fleet records in the software?', 'a' => 'Upload your car list from Excel, add drivers and connect Uklon. From then on records build up as you work: a shift, mileage, refueling or a repair goes straight into the car\'s card, and expenses and income add up to its profit. At the end of the week there are no spreadsheets to put together, the report is already there.'],
                ['q' => 'Is the software suitable for a small fleet?', 'a' => 'Yes. You can start with a few cars: the start is free and no card is required, and after that you pay a subscription fee and only for cars that actually worked during the billing month. A car under repair or without a driver is not charged.'],
                ['q' => 'How does the system work with Uklon?', 'a' => 'Garage24 connects to your fleet account in Uklon. Drivers and cars are synced, trips, earnings and branding bonuses are pulled in automatically, and driver payouts are calculated from this data with no manual copying.'],
                ['q' => 'Can I track maintenance, repairs and fuel?', 'a' => 'Yes. Each car has mileage, a maintenance schedule, repairs, spare parts, refueling and expenses. The system reminds you about servicing, and expenses go into the car\'s profit and the fleet reports.'],
                ['q' => 'Does the system work for renting cars to drivers?', 'a' => 'Yes. You can track rentals and deposits, driver debts, deductions from payouts and the shift schedule. Drivers see their schedule and earnings in the app or the Telegram bot.'],
            ],
        ],
        'sections' => [
            'dashboard' => [
                'title' => 'Dashboard',
                'slogan' => 'The pulse of your business on one screen.',
                'items' => [
                    ['title' => 'Status monitoring', 'desc' => 'How many cars are working, available or in repair. Fleet utilisation rate.'],
                    ['title' => 'Notification centre', 'desc' => 'Automatic reminders about maintenance and expiring insurance.'],
                    ['title' => 'Live incidents', 'desc' => 'Open problem reports from drivers that need an immediate response.'],
                ],
            ],
            'fleet' => [
                'title' => 'Fleet management',
                'slogan' => 'Full control over every car.',
                'items' => [
                    ['title' => 'Digital file', 'desc' => 'Make, model, VIN, plate number. History of driver assignments.'],
                    ['title' => 'Bulk import', 'desc' => 'Load your vehicle database from Excel/CSV files in 2 minutes.'],
                    ['title' => 'Plans and performance', 'desc' => 'Set financial targets for each vehicle class.'],
                    ['title' => 'QR technology', 'desc' => 'Quick access to vehicle information by scanning a code.'],
                ],
            ],
            'drivers' => [
                'title' => 'Drivers and HR',
                'slogan' => 'From hiring to the first shift in minutes.',
                'items' => [
                    ['title' => 'Digital profile', 'desc' => 'Contacts, documents, photos, work history.'],
                    ['title' => 'Quick sign-up', 'desc' => 'A public link where candidates register themselves.'],
                    ['title' => 'Documents with reminders', 'desc' => 'Driver documents with expiry dates; the system reminds you when something runs out.'],
                ],
            ],
            'schedule' => [
                'title' => 'Smart schedule',
                'slogan' => 'Shift planning without conflicts or overlaps.',
                'items' => [
                    ['title' => 'Visual matrix', 'desc' => 'A "Vehicle — Day — Shift" grid. Easy drag-and-drop management.'],
                    ['title' => 'Conflict control', 'desc' => 'The system won’t let you assign one driver to two cars at the same time.'],
                    ['title' => 'Slot types', 'desc' => 'Work shift, repair, maintenance (automatically blocks the car).'],
                ],
            ],
            'finance' => [
                'title' => 'Finance and transactions',
                'slogan' => 'Every hryvnia under control.',
                'items' => [
                    ['title' => 'Driver settlements', 'desc' => 'Based on Uklon trips and cash, with bonuses, fines and expenses; revenue split schemes.'],
                    ['title' => 'Vehicle profitability', 'desc' => 'Net profit of each car (income minus expenses).'],
                    ['title' => 'Bonuses and fines', 'desc' => 'A flexible staff motivation system.'],
                    ['title' => 'Driver balances', 'desc' => 'Track what each driver owes the fleet.'],
                ],
            ],
            'reports' => [
                'title' => 'Reports and analytics',
                'slogan' => 'Data for making the right decisions.',
                'items' => [
                    ['title' => 'Live statistics', 'desc' => 'Real-time tracking of plan progress with forecasts.'],
                    ['title' => 'Targets vs actuals', 'desc' => 'Historical analysis of fleet performance (actual vs plan).'],
                    ['title' => 'Uklon reports', 'desc' => 'Revenue, trips, average fare and mileage by driver and vehicle for any period.'],
                ],
            ],
            'integrations' => [
                'title' => 'Integrations',
                'slogan' => 'One ecosystem for your business.',
                'items' => [
                    ['title' => 'Uklon Fleet API', 'desc' => 'Full sync of orders, cash and the driver database.'],
                    ['title' => 'Telegram bot', 'desc' => 'For fleet groups: mileage, car pick-up and return, cash, refuelling and issues in a short message.'],
                ],
            ],
            'maintenance' => [
                'title' => 'Maintenance',
                'slogan' => 'Transparent repair costs and service history.',
                'items' => [
                    ['title' => 'Work log', 'desc' => 'Every visit to the repair shop is recorded, split into scheduled maintenance and repairs.'],
                    ['title' => 'Cost tracking', 'desc' => 'Cost of parts and labour. Photos of receipts and work orders.'],
                    ['title' => 'Repair requests', 'desc' => 'Drivers report faults from their smartphone.'],
                ],
            ],
            'settings' => [
                'title' => 'Settings and administration',
                'slogan' => 'Flexibility for your business processes.',
                'items' => [
                    ['title' => 'Roles and access', 'desc' => 'Permissions for managers, mechanics and accountants.'],
                    ['title' => 'Activity log', 'desc' => 'A full history of user actions for security.'],
                ],
            ],
            'mobility' => [
                'title' => 'Mobility',
                'slogan' => 'Run your business from anywhere.',
                'items' => [
                    ['title' => 'Responsive interface', 'desc' => 'Managers can run the fleet from a smartphone.'],
                    ['title' => 'App for drivers and staff', 'desc' => 'Android and iOS: drivers run their shift; staff handle drivers, payouts and maintenance from a phone.'],
                ],
            ],
        ],
        'cta' => [
            'title' => 'Ready to streamline your business?',
            'text' => 'Get full access to every feature. Pay only for active cars at the end of the month.',
            'start' => 'Get started',
            'docs' => 'Documentation →',
        ],
    ],

    // Who it's for (views/target.blade.php)
    'target' => [
        'meta' => [
            'title' => 'Software for small taxi fleets and fleet owners',
            'description' => 'Who Garage24 is for: small taxi fleets, co-owners and investors. Taxi fleet records, drivers and money in one program, without Excel or phone calls.',
        ],
        'hero' => [
            'title' => 'Software for small taxi fleets: who Garage24 is for',
            'subtitle' => 'Taxi fleet records for different ways of running a fleet: an owner who does everything, co-owners, an investor with a manager, a growing fleet.',
        ],
        'segments' => [
            'partners' => [
                'title' => 'Co-owners',
                'text' => 'You run the business with one or two partners. One handles finances, the other the technical side.',
                'pain' => 'Constant arguments about "where’s the money?". One sees profit on the card, the other sees repair bills. There is no single picture.',
                'solution' => 'One database. Both partners see every transaction, every repair and the real balance. Full transparency.',
            ],
            'operator' => [
                'title' => 'The owner who does everything',
                'text' => 'You find drivers, oversee repairs and pay salaries yourself. Your phone rings every 5 minutes.',
                'pain' => 'You are the bottleneck of the business. If you get sick or go on holiday, everything stops.',
                'solution' => 'A mobile office. Drivers log everything in the app instead of calling you; staff work from their phones. You manage processes instead of putting out fires.',
            ],
            'investor' => [
                'title' => 'Owner-investor',
                'text' => 'You bought the cars and hired a manager (dispatcher). You want passive income.',
                'pain' => 'Lack of trust. Are all trips accounted for? Are parts overpriced? Are the cars used "on the side"?',
                'solution' => 'Total control. The Uklon integration shows real trips. The activity log shows who changed what in the system.',
            ],
            'growing' => [
                'title' => 'A growing fleet (10+ cars)',
                'text' => 'You used to manage with Excel and a notebook. But the fleet grew, and the system broke.',
                'pain' => 'Chaos. Lost documents, overdue maintenance, mixed-up schedules. Excel no longer works.',
                'solution' => 'Structure. Garage24 automates routine work (reminders, schedules, reports), so you can keep growing without hiring more managers.',
            ],
        ],
        'label_pain' => 'Pain:',
        'label_solution' => 'Solution:',
        'reviews' => [
            'title' => 'What our clients say',
            'subtitle' => 'Real stories from people who have already brought order.',
            'items' => [
                [
                    'text' => '"My partner and I kept arguing about money. He said we were in the black, and all I saw was repair bills. Garage24 showed the real picture. Now we see the profitability of every car down to the last kopiyka."',
                    'name' => 'Dmytro',
                    'role' => 'Co-owner (18 cars)',
                ],
                [
                    'text' => '"My phone used to ring every 5 minutes: \'Where’s the car?\', \'Who’s on shift?\'. Now I just open the site on my phone and see everything myself. The calls stopped, and I can finally focus on growth."',
                    'name' => 'Oleksandr',
                    'role' => 'Fleet owner (25 cars)',
                ],
                [
                    'text' => '"Copying trips from the Uklon account into our spreadsheet took the most time — hours of manual work. Now everything comes in automatically. I don’t even open the partner account anymore."',
                    'name' => 'Andrii',
                    'role' => 'Owner (12 cars)',
                ],
            ],
        ],
        'cta' => [
            'start' => 'Get started',
        ],
    ],

    // Pricing (views/pricing.blade.php)
    'pricing' => [
        'meta' => [
            'title' => 'Taxi fleet software pricing',
            'description' => 'How much Garage24 taxi fleet software costs: a monthly fee plus payment only for active cars, invoiced at the end of the month, free start.',
        ],
        'hero' => [
            'title_1' => 'Use it first —',
            'badge' => 'Taxi fleet software pricing',
            'title_2' => 'pay later',
            'subtitle' => 'We’ve dropped prepayments and complicated plans. Sign up, bring order to your fleet, and we’ll invoice you only at the end of the month.',
        ],
        'formula' => [
            'badge_yearly' => 'Best price',
            'badge_monthly' => 'Pay as you go',
            'title' => 'The simple maths of your success',
            'subtitle' => 'You pay only for what actually makes money.',
            'monthly' => 'Monthly payment',
            'yearly' => 'Annual subscription',
            'yearly_discount' => '-50% per car',
            'base' => 'Base',
            'base_text' => 'Monthly subscription fee',
            'base_note_monthly' => 'for system access and hosting',
            'base_note_yearly' => 'paid for 12 months',
            'scale' => 'Scale',
            'per_car' => 'Per active car',
            'per_month' => 'per month',
        ],
        'cta' => [
            'monthly' => 'Get started now',
            'no_card' => 'No card required',
            'invoice_note' => 'Your invoice arrives in 30 days',
            'billing_link' => 'More on how we calculate payment →',
            'yearly' => 'Get the annual subscription',
        ],
        'active_car' => [
            'condition' => '5 shifts',
            'text' => 'We count a car as active only if it worked <strong>at least :condition</strong> during the billing month. If the car was in repair, waiting for a driver or sold — <strong>you don’t pay for it.</strong>',
            'title' => 'What is an "active car"?',
        ],
        'faq' => [
            'items' => [
                [
                    'q' => 'How is the invoice issued?',
                    'a' => 'The invoice is generated automatically the day after your billing period ends (a month from your sign-up date). You receive it by email and in your account. You have 5 days to pay.',
                ],
                [
                    'a' => 'We don’t use the "end of the calendar month". We count car activity during <strong>your personal billing period</strong> (a month from your sign-up date). If a car worked fewer than 5 shifts in that time, you are not charged for it.',
                    'q' => 'What if I added a car at the end of the month?',
                ],
                [
                    'q' => 'Can I pay as a sole proprietor or a company?',
                    'a' => 'Yes, we work officially and provide all the documents your accounting needs.',
                ],
                [
                    'q' => 'Can I set up automatic payments?',
                    'a' => 'Yes. You can link a card for automatic payment. We will notify you of the amount 24 hours before the charge and send a receipt after payment.',
                ],
                [
                    'q' => 'What is not included in the plan?',
                    'a' => 'Integrations that not every fleet needs: your own fleet website on your domain, GPS tracking on our server and the Taxi Garage taxi platform. They are connected separately on request, and your fleet plan does not change. Integration with your own tracking server is included in the plan.',
                ],
                [
                    'q' => 'Who is Garage24 NOT for?',
                    'a' => 'Garage24 won’t suit you if you have no cars of your own (you work only as a dispatch service) or if you need a complex ERP system for a large logistics company. We focus on taxi fleets.',
                ],
            ],
            'title' => 'Payment questions',
        ],
        'features' => [
            'Full integration with the Uklon Fleet API',
            'Telegram bot for drivers and managers',
            'Smart shift schedule (drag & drop)',
            'Driver payout calculation (salary)',
            'Repair records and spare parts stock',
            'Mobile app (PWA) for the owner',
            'Fleet page for driver recruitment with an application form',
            'Integration with your own GPS tracking server (Traccar)',
            '24/7 technical support',
            'Daily database backups',
        ],
        'currency' => 'UAH',
        'trust' => '"We run a fleet ourselves. Garage24 didn’t start as a startup — it was our answer to the real chaos we faced every day."',
        'why' => [
            'title' => 'Why is this better than regular plans?',
            'items' => [
                [
                    'title' => 'Save on downtime',
                    'text' => 'You have 20 cars, but 5 are in repair? Other systems charge you for an "up to 20" package. We charge only for the 15 that work.',
                ],
                [
                    'title' => 'Easy start',
                    'text' => 'No need to pay 5,000 UAH upfront just to try it. Start small and pay from your profit.',
                ],
                [
                    'title' => 'No feature limits',
                    'text' => 'Every fleet management module is available right away, even with just 3 cars.',
                ],
            ],
        ],
        'included' => [
            'title' => 'Everything to run the fleet',
            'text' => 'We don’t split clients into tiers: every fleet management module is available right away, with future updates. Only integrations that not every fleet needs are connected separately.',
            'bonus' => [
                'title' => 'Loyalty bonus',
                'text' => 'Pay the subscription fee (base) a year in advance and get a discount.',
                'per_car_month' => '/ car per month',
            ],
            'extra' => [
                'Free system updates',
                'Personal onboarding',
            ],
        ],
        'addons' => [
            'badge' => 'Separate from the plan',
            'title' => 'Additional integrations',
            'subtitle' => 'Not every fleet needs them, so they are not part of the plan. Just like with cars, you pay only for what works: an active tracker, a completed order.',
            'cta' => 'Discuss',
            'ai' => 'We also have an AI module for fleets. We will tell you what it can do in person.',
            'yearly_bonus' => 'Annual plan: website launch at half price and the first month of tracking free.',
            'yearly_cta' => 'Get the annual plan',
            'items' => [
                [
                    'icon' => 'globe',
                    'title' => 'Your own fleet website',
                    'text' => 'A separate site on your domain with your design. News, vacancies, contacts and driver applications are managed in the Garage24 dashboard, and the site updates itself within seconds.',
                    'tag' => 'Launch and monthly support',
                    'price' => '6,000 UAH + 300 UAH/mo',
                ],
                [
                    'icon' => 'gps',
                    'title' => 'GPS tracking on our server',
                    'text' => 'We host your trackers on our tracking server: fleet map, GPS mileage, panic button in the car. If you already have your own server (Traccar), integration with it is included in the plan.',
                    'tag' => 'Per active tracker',
                    'price' => '80 UAH/mo',
                ],
                [
                    'icon' => 'taxi',
                    'title' => 'Taxi Garage taxi platform',
                    'text' => 'Your fleet’s own taxi: passenger orders come into the Garage24 driver app. A separate project for your city and your terms.',
                    'tag' => 'Paid by the fleet per completed order, no fees for passengers',
                    'price' => '3%, minimum 10 UAH',
                ],
            ],
        ],
        'partnership' => [
            'title' => 'We are open to partnership',
            'text' => 'We don’t just sell software — we build a community. If you need a specific feature, integration or special terms, we are ready to discuss it.',
            'tags' => [
                'Custom development',
                'Dedicated server',
                'White label',
            ],
            'cta' => 'Discuss ideas',
        ],
    ],

    'screens' => [
        'cabinet-dashboard' => 'Garage24 web dashboard: fleet overview',
        'help-login' => 'Signing in to the Garage24 dashboard: email and password',
        'help-schedule' => 'Work schedule in the Garage24 dashboard: vehicles, days, planned and actual shifts',
        'help-schedule-add' => 'A new shift in the schedule: vehicle, driver, date and shift number',
        'help-schedule-copy' => 'Copying a shift in the schedule several days ahead',
        'help-maintenance-list' => 'Maintenance log in the Garage24 dashboard',
        'help-maintenance-add' => 'Recording a service visit: vehicle, mileage, service station and work done',
        'help-maintenance-rules' => 'Maintenance rules: jobs and intervals in kilometres and years',
        'help-maintenance-report' => 'Scheduled maintenance report: status, remaining and next service for each job',
        'help-earnings' => 'Weekly driver earnings: to pay, Uklon and manual trips, percentage',
        'help-earnings-details' => "A driver's detailed calculation: earnings from trips, salary, to pay",
        'help-drivers' => 'Driver list in the Garage24 dashboard: status, Telegram, app, vehicle, deposits',
        'help-drivers-invite' => 'Invite a driver: the fleet code for the app or a sign-up link',
        'help-vehicles' => 'Vehicle list in the Garage24 dashboard: status, driver, mileage, vehicles at the service station',
        'help-vehicles-menu' => 'Vehicle actions: mileage, maintenance, downtime, QR code, assign a driver',
        'help-records-expenses' => 'Driver expenses: approved and waiting for approval',
        'help-records-issues' => 'Driver reports about vehicle faults',
        'help-records-issue' => 'Deciding on an issue: create a task, reject, request info, resolve',
        'help-uklon-settings' => 'Connecting Uklon in the Garage24 dashboard: Fleet ID and Client ID',
        'uklon-reports' => 'Uklon reports in Garage24: revenue and driver ranking',
        'app-home' => 'Garage24 app: driver home screen',
        'app-driver-trio' => 'The app: driver schedule, the “+” button and issue reports',
        'cabinet-vehicles' => 'Web dashboard: fleet vehicle list',
        'cabinet-drivers' => 'Web dashboard: driver list',
        'cabinet-schedule' => 'Web dashboard: driver schedule',
        'cabinet-payouts' => 'Web dashboard: driver payouts',
        'cabinet-uklon-orders' => 'Web dashboard: Uklon orders',
        'cabinet-maintenance' => 'Web dashboard: vehicle maintenance',
        'cabinet-activity-logs' => 'Web dashboard: system activity log',
        'app-signin' => 'Garage24 app: sign-in screen with your phone number',
        'app-signin-code' => 'Signing in: the code field',
        'app-signin-code-telegram' => 'Signing in: the code was sent to the fleet\'s Telegram bot',
        'app-register-new-driver' => 'New driver sign-up: the app says the number isn\'t registered yet',
        'app-register-profile-filled' => 'Driver sign-up: personal details filled in',
        'app-register-password' => 'Driver sign-up: password for signing in',
        'app-first-permissions' => 'The app after sign-up: permissions',
        'app-new-driver-home' => 'New driver home screen: no vehicle yet',
        'app-telegram-code' => 'Sign-in code message from the fleet\'s Telegram bot',
        'app-vehicle-choose' => 'Driver app: available fleet vehicles',
        'app-vehicle-accept' => 'Accepting a vehicle: odometer reading',
        'app-vehicle-mine' => 'Driver app: my vehicle after accepting it',
        'app-home-with-car' => 'Driver home screen with a vehicle',
        'app-vehicle-handover' => 'Returning a vehicle: odometer reading',
        'app-vehicle-handover-done' => 'Vehicle returned: can be undone',
        'app-quickadd-menu' => 'The app: the «+» menu with shift records',
        'app-add-manual-trip' => 'The app: recording a cash trip',
        'app-add-mileage' => 'The app: updating mileage',
        'app-add-fuel' => 'The app: new refueling',
        'app-add-expense' => 'The app: new expense',
        'app-add-issue' => 'The app: new issue',
        'app-record-undo' => 'Record saved: can be undone',
        'app-records-menu' => 'App menu: my records',
        'app-record-actions' => 'A record: edit or delete',
        'app-condition-report-empty' => 'App: vehicle condition report form',
        'app-condition-report-filled' => 'Condition report: photos and video of the vehicle',
        'app-condition-report-video-actions' => 'Condition report: watch, re-record or delete the video',
        'app-condition-reports' => 'My condition reports: what has reached the fleet',
        'app-condition-report-actions' => 'Condition report: edit the comment or delete',
        'app-schedule' => "The app: the driver's shift schedule",
        'app-vehicle-general' => "The app: your vehicle",
        'app-vehicle-documents' => "The app: the vehicle's documents",
        'app-info' => "The app: the fleet's info and contacts",
        'app-info-accident' => "Info: what to do after an accident",
        'tg-group' => 'Fleet Telegram group: driver messages, the bot replied with 👌',
        'tg-hints' => 'The bot suggests the right format when a message does not follow it',
        'app-profile' => "App: driver profile",
        'app-settings' => "App: settings",
        'app-sos-panel' => "App: SOS panel",
        'app-offline' => "App with no connection to the server",
        'app-permissions' => "App: permissions",
    ],

    'screen_captions' => [
        'app-permissions' => "Permissions",
        'app-profile' => "Profile",
        'app-settings' => "Settings",
        'app-sos-panel' => "SOS panel",
        'app-offline' => "No connection",
        'tg-group' => 'Recorded: 👌',
        'tg-hints' => 'Bot hint',
        'app-signin' => 'Phone number',
        'app-signin-code' => 'SMS code',
        'app-signin-code-telegram' => 'Code in Telegram',
        'app-home' => 'Home screen',
        'app-register-new-driver' => 'Fleet code',
        'app-register-profile-filled' => 'Your details',
        'app-register-password' => 'Password',
        'app-first-permissions' => 'Permissions',
        'app-new-driver-home' => 'Home screen',
        'app-telegram-code' => 'Telegram',
        'app-vehicle-choose' => 'Available',
        'app-vehicle-accept' => 'Mileage',
        'app-vehicle-mine' => 'My Vehicle',
        'app-home-with-car' => 'Return Vehicle',
        'app-vehicle-handover' => 'Mileage',
        'app-vehicle-handover-done' => 'Returned',
        'app-quickadd-menu' => '«+» menu',
        'app-add-manual-trip' => 'Trip',
        'app-add-mileage' => 'Mileage',
        'app-add-fuel' => 'Fuel',
        'app-add-expense' => 'Expense',
        'app-add-issue' => 'Issue',
        'app-record-undo' => 'Undo',
        'app-records-menu' => 'My records',
        'app-record-actions' => 'Edit or delete',
        'app-condition-report-empty' => 'Photo report',
        'app-condition-report-filled' => 'Photos and video',
        'app-condition-report-video-actions' => 'Video',
        'app-condition-reports' => 'My reports',
        'app-condition-report-actions' => 'Edit or delete',
        'app-schedule' => 'Schedule',
        'app-vehicle-general' => 'General',
        'app-vehicle-documents' => 'Documents',
        'app-info' => 'Info',
        'app-info-accident' => 'Accident',
    ],
];
