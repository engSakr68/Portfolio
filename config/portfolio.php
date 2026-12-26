<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    |
    | The content the site starts with. The first admin login copies the apps,
    | experience and photo into the database; edit those in the admin from then
    | on. The static export reads them from this file unless it is run with
    | --from-admin. The content comes from the public LinkedIn profile and
    | the store listings linked below. Only add facts that can be checked.
    |
    */

    'profile' => [
        'name' => 'Mohamed Saber',
        'first_name' => 'Mohamed',
        'title' => 'Senior Full-Stack Developer / AI-Powered',
        'description' => 'Senior Full-Stack Developer / AI-Powered. 8 years of Flutter and 40+ published apps across fintech, real estate and enterprise, now with Laravel, React and AI.',
        'summary' => 'I’ve spent 8 years building Flutter apps for fintech, real estate, e-commerce and enterprise teams, and shipped more than 40 of them to Google Play and the App Store. Now I’m extending that work to the backend and the web with Laravel, React and AI-assisted development.',
        'availability' => 'Open to senior Flutter, mobile architecture and full-stack roles',
        'location' => 'Cairo, Egypt',
        'timezone' => 'Africa/Cairo',
        'photo' => 'images/mohamed-saber.webp',
        'avatar' => 'images/mohamed-saber-avatar.webp',
        'email' => 'mohamedsabersakr@gmail.com',
        'phone' => '+20 101 157 0518',
        'linkedin' => 'https://www.linkedin.com/in/mohamed-saber-10b646252/',
        'github' => [
            'username' => 'engSakr68',
            'url' => 'https://github.com/engSakr68',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Mobile app
    |--------------------------------------------------------------------------
    |
    | The Flutter version of this site. It reads its content from
    | /portfolio.json, so publishing the site updates the app too.
    |
    */

    'mobile_app' => [
        'android_url' => 'https://github.com/engSakr68/portfolio-app/releases/latest/download/mohamed-saber-portfolio.apk',
        'source_url' => 'https://github.com/engSakr68/portfolio-app',
    ],

    'stats' => [
        ['value' => '8', 'unit' => 'yrs', 'label' => 'building mobile apps with Flutter'],
        ['value' => '40', 'unit' => '+', 'label' => 'apps published to Google Play and the App Store'],
        ['value' => '4', 'unit' => '', 'label' => 'industries: fintech, real estate, e-commerce and enterprise'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Apps
    |--------------------------------------------------------------------------
    |
    | Every app appears on the phone. Apps with store links also get a card
    | with their icon and screenshots, taken from their official listings.
    | Apps without a verified listing keep a lettered icon and no link.
    |
    */

    'apps' => [
        [
            'slug' => 'member360',
            'name' => 'Member360',
            'label' => 'Member360',
            'native_name' => null,
            'glyph' => 'M',
            'color' => '#c0267d',
            'icon' => 'images/apps/member360.webp',
            'screenshots' => [
                'images/apps/member360-1.webp',
                'images/apps/member360-2.webp',
                'images/apps/member360-3.webp',
            ],
            'company' => 'PayChoice',
            'role' => 'Main mobile engineer',
            'category' => 'Health & Fitness',
            'platforms' => ['Android', 'iOS'],
            'summary' => 'Gym members book classes and personal training, check the schedule and manage their profile.',
            'links' => [
                'Google Play' => 'https://play.google.com/store/apps/details?id=com.PayChoice.Member360',
                'App Store' => 'https://apps.apple.com/us/app/member360/id6471948304',
            ],
        ],
        [
            'slug' => 'm360-scanner',
            'name' => 'M360 Scanner',
            'label' => 'Scanner',
            'native_name' => null,
            'glyph' => 'S',
            'color' => '#e0703f',
            'icon' => 'images/apps/m360-scanner.webp',
            'screenshots' => [
                'images/apps/m360-scanner-1.webp',
                'images/apps/m360-scanner-2.webp',
                'images/apps/m360-scanner-3.webp',
            ],
            'company' => 'PayChoice',
            'role' => 'Main mobile engineer',
            'category' => 'Health & Fitness',
            'platforms' => ['Android', 'iOS'],
            'summary' => 'Gym staff scan members’ QR codes to manage entry at Member360 gyms.',
            'links' => [
                'Google Play' => 'https://play.google.com/store/apps/details?id=au.m360.scanner',
                'App Store' => 'https://apps.apple.com/us/app/m360-scanner/id6745912245',
            ],
        ],
        [
            'slug' => 'gymleads',
            'name' => 'GymLeads Companion',
            'label' => 'GymLeads',
            'native_name' => null,
            'glyph' => 'G',
            'color' => '#3565ad',
            'icon' => 'images/apps/gymleads.webp',
            'screenshots' => [
                'images/apps/gymleads-1.webp',
                'images/apps/gymleads-2.webp',
                'images/apps/gymleads-3.webp',
            ],
            'company' => 'PayChoice',
            'role' => 'Main mobile engineer',
            'category' => 'Health & Fitness',
            'platforms' => ['Android', 'iOS'],
            'summary' => 'Gym staff check daily stats, assign new leads and get notified when a lead moves.',
            'links' => [
                'Google Play' => 'https://play.google.com/store/apps/details?id=com.GymLeads.PayChoice',
                'App Store' => 'https://apps.apple.com/us/app/gymleads-companion-app/id6502033166',
            ],
        ],
        [
            'slug' => 'frontdesk',
            'name' => 'GymLeads FrontDesk',
            'label' => 'FrontDesk',
            'native_name' => null,
            'glyph' => 'F',
            'color' => '#344950',
            'icon' => 'images/apps/frontdesk.webp',
            'screenshots' => [
                'images/apps/frontdesk-1.webp',
                'images/apps/frontdesk-2.webp',
                'images/apps/frontdesk-3.webp',
            ],
            'screenshot_shape' => 'tablet',
            'company' => 'PayChoice',
            'role' => 'Main mobile engineer',
            'category' => 'Productivity',
            'platforms' => ['Android', 'iPad'],
            'summary' => 'GymLeads FrontDesk helps you run a smooth sign-in at your gym or fitness studio.',
            'links' => [
                'Google Play' => 'https://play.google.com/store/apps/details?id=com.frontDesk.gymLeads',
                'App Store' => 'https://apps.apple.com/us/app/gymleads-frontdesk/id6504162475',
            ],
        ],
        [
            'slug' => 'o2-performance',
            'name' => 'O2 Performance',
            'label' => 'O2',
            'native_name' => null,
            'glyph' => 'O',
            'color' => '#0d141a',
            'icon' => 'images/apps/o2-performance.webp',
            'screenshots' => [
                'images/apps/o2-performance-1.webp',
                'images/apps/o2-performance-2.webp',
                'images/apps/o2-performance-3.webp',
            ],
            'company' => null,
            'role' => null,
            'category' => 'Health & Fitness',
            'platforms' => ['Android', 'iOS'],
            'summary' => 'Managing your gym membership is a breeze with this app. Members can modify their member details and sign up for fitness classes.',
            'links' => [
                'Google Play' => 'https://play.google.com/store/apps/details?id=com.GymVue.O2Performance',
                'App Store' => 'https://apps.apple.com/us/app/o2-performance/id6737245216',
            ],
        ],
        [
            'slug' => 'sakan',
            'name' => 'Sakan',
            'label' => 'Sakan',
            'native_name' => 'سكن',
            'glyph' => 'س',
            'color' => '#d93a3a',
            'icon' => 'images/apps/sakan.webp',
            'screenshots' => [
                'images/apps/sakan-1.webp',
                'images/apps/sakan-2.webp',
                'images/apps/sakan-3.webp',
            ],
            'company' => null,
            'role' => null,
            'category' => 'Real estate',
            'platforms' => ['Android', 'iOS'],
            'summary' => 'Property marketplace for buying, selling and renting across the Gulf. Over 100,000 downloads on Google Play.',
            'links' => [
                'Google Play' => 'https://play.google.com/store/apps/details?id=co.sakan.android',
                'App Store' => 'https://apps.apple.com/eg/app/sakan-%D8%B3%D9%83%D9%86/id1169622789',
            ],
        ],
        [
            'slug' => 'mal3bko',
            'name' => 'Mal3bko',
            'label' => 'Mal3bko',
            'native_name' => null,
            'glyph' => 'M',
            'color' => '#3f7a35',
            'icon' => null,
            'screenshots' => [],
            'company' => 'MolTaqa',
            'role' => null,
            'category' => 'Sports',
            'platforms' => [],
            'summary' => 'Sports-field booking.',
            'links' => [],
        ],
        [
            'slug' => 'hmf',
            'name' => 'HMF',
            'label' => 'HMF',
            'native_name' => null,
            'glyph' => 'H',
            'color' => '#41597a',
            'icon' => null,
            'screenshots' => [],
            'company' => 'MolTaqa',
            'role' => null,
            'category' => 'Enterprise',
            'platforms' => [],
            'summary' => 'Enterprise payments.',
            'links' => [],
        ],
        [
            'slug' => 'gasc',
            'name' => 'GASC',
            'label' => 'GASC',
            'native_name' => null,
            'glyph' => 'G',
            'color' => '#a8510b',
            'icon' => null,
            'screenshots' => [],
            'company' => 'MolTaqa',
            'role' => null,
            'category' => null,
            'platforms' => [],
            'summary' => 'One of about 40 apps published at MolTaqa.',
            'links' => [],
        ],
        [
            'slug' => 'kawid',
            'name' => 'Kawid',
            'label' => 'Kawid',
            'native_name' => 'كاود',
            'glyph' => 'ك',
            'color' => '#9b3835',
            'icon' => null,
            'screenshots' => [],
            'company' => 'Safwa Tech',
            'role' => null,
            'category' => null,
            'platforms' => [],
            'summary' => 'Flutter app, built and published as a freelance project.',
            'links' => [],
        ],
        [
            'slug' => 'shaheen',
            'name' => 'Shaheen Real Estate',
            'label' => 'Shaheen',
            'native_name' => 'عقارات شاهين',
            'glyph' => 'ش',
            'color' => '#7a5a22',
            'icon' => null,
            'screenshots' => [],
            'company' => 'Safwa Tech',
            'role' => null,
            'category' => 'Real estate',
            'platforms' => [],
            'summary' => 'Real-estate app in Flutter, built and published as a freelance project.',
            'links' => [],
        ],
        [
            'slug' => 'avacation',
            'name' => 'Avacation',
            'label' => 'Avacation',
            'native_name' => null,
            'glyph' => 'A',
            'color' => '#0e7490',
            'icon' => null,
            'screenshots' => [],
            'company' => 'Safwa Tech',
            'role' => null,
            'category' => null,
            'platforms' => [],
            'summary' => 'Flutter app, built and published as a freelance project.',
            'links' => [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Expertise
    |--------------------------------------------------------------------------
    */

    'industries' => ['Fintech & payments', 'E-commerce', 'Real estate', 'Enterprise'],

    'expertise' => [
        [
            'icon' => 'layers',
            'title' => 'Clean Architecture & SOLID',
            'summary' => 'Layered Flutter codebases with Bloc, Cubit or Provider for state, and reusable base components that every new screen builds on.',
        ],
        [
            'icon' => 'card',
            'title' => 'Fintech & payments',
            'summary' => 'Payment features and gateway integrations for an Australian payments company, built on REST APIs and Firebase.',
        ],
        [
            'icon' => 'device',
            'title' => 'Native Android & iOS',
            'summary' => 'Platform channels in Kotlin and Swift, third-party native SDKs such as OpenPath access control, and React Native apps moved to Flutter.',
        ],
        [
            'icon' => 'plug',
            'title' => 'APIs & real-time features',
            'summary' => 'REST APIs, WebSockets, Firebase messaging and analytics, offline caching and multipart media upload.',
        ],
        [
            'icon' => 'rocket',
            'title' => 'Release management',
            'summary' => 'Signing, provisioning, store compliance and rollouts on Google Play and the App Store, then monitoring production with Crashlytics.',
        ],
        [
            'icon' => 'grid',
            'title' => 'White-label app variants',
            'summary' => 'A shared component and networking layer that let new app variants be configured and released quickly, the setup behind about 40 apps.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Full-stack work
    |--------------------------------------------------------------------------
    |
    | "Core" is what the work history proves. "Expanding" is newer work.
    |
    */

    'stack' => [
        ['name' => 'Flutter & Dart', 'area' => 'Mobile', 'level' => 'Core', 'detail' => '8 years and 40+ published apps'],
        ['name' => 'REST APIs', 'area' => 'Integration', 'level' => 'Core', 'detail' => 'Integrated in every app I’ve shipped'],
        ['name' => 'AI-assisted development', 'area' => 'Workflow', 'level' => 'Core', 'detail' => 'AI coding tools to plan, build and review faster'],
        ['name' => 'Laravel & PHP', 'area' => 'Backend', 'level' => 'Expanding', 'detail' => 'APIs, services and admin tools'],
        ['name' => 'React', 'area' => 'Web', 'level' => 'Expanding', 'detail' => 'Dashboards and web front ends'],
        ['name' => 'Databases', 'area' => 'Data', 'level' => 'Expanding', 'detail' => 'Schema design and backend integration'],
        ['name' => 'AI APIs', 'area' => 'Product', 'level' => 'Expanding', 'detail' => 'Intelligent features inside apps'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Experience
    |--------------------------------------------------------------------------
    |
    | A company gets a logo only when it comes from the company's own site.
    | The others show their initials.
    |
    */

    'experience' => [
        [
            'period' => 'Mar 2023 – Nov 2026',
            'started_on' => '2023-03-01',
            'ended_on' => '2026-11-01',
            'role' => 'Senior Flutter Developer',
            'company' => 'PayChoice',
            'logo' => 'images/companies/paychoice.webp',
            'initials' => 'PC',
            'context' => 'Australian fintech',
            'highlights' => [
                'Main mobile engineer on Member360, M360 Scanner, GymLeads Companion and GymLeads FrontDesk.',
                'Built payment features with Clean Architecture and Bloc/Cubit, on top of REST APIs, Firebase and SDKs such as OpenPath.',
                'Owned store releases end to end: signing, provisioning, compliance and rollout.',
            ],
            'tags' => ['Flutter', 'Clean Architecture', 'Bloc/Cubit', 'REST', 'Firebase'],
        ],
        [
            'period' => 'Mar 2023 – Mar 2024',
            'started_on' => '2023-03-01',
            'ended_on' => '2024-03-01',
            'role' => 'Flutter Engineer (part-time)',
            'company' => 'Simaat',
            'logo' => null,
            'initials' => 'SM',
            'employment_type' => 'Freelance',
            'location' => 'Remote',
            'highlights' => [
                'Worked on real-estate products in Flutter, including mapping features, alongside the PayChoice role.',
            ],
            'tags' => ['Flutter', 'Maps'],
        ],
        [
            'period' => 'Oct 2019 – Feb 2023',
            'started_on' => '2019-10-01',
            'ended_on' => '2023-02-01',
            'role' => 'Flutter Developer / Mobile Software Engineer',
            'company' => 'MolTaqa',
            'logo' => null,
            'initials' => 'MQ',
            'location' => 'Hybrid',
            'highlights' => [
                'Published about 40 apps, including GASC, Mal3bko and HMF.',
                'Designed the shared component and networking layer that let new app variants be configured and released quickly.',
                'Ran store operations across dozens of deployments.',
            ],
            'tags' => ['Flutter', 'White-label', 'Store releases'],
        ],
        [
            'period' => 'Jan 2021 – Mar 2021',
            'started_on' => '2021-01-01',
            'ended_on' => '2021-03-01',
            'role' => 'Mobile Application Developer',
            'company' => 'Safwa Tech',
            'logo' => null,
            'initials' => 'ST',
            'employment_type' => 'Freelance',
            'highlights' => [
                'Built and published three Flutter apps: Kawid, Shaheen Real Estate and Avacation.',
            ],
            'tags' => ['Flutter'],
        ],
        [
            'period' => 'Mar 2019 – Sep 2019',
            'started_on' => '2019-03-01',
            'ended_on' => '2019-09-01',
            'role' => 'Flutter Developer',
            'company' => 'MeTask',
            'logo' => null,
            'initials' => 'MT',
            'location' => 'Remote',
            'highlights' => [
                'Upgraded state management and fixed legacy navigation issues in the core products.',
                'Added multipart media upload, plus local storage and caching so the app tolerates being offline.',
            ],
            'tags' => ['Flutter', 'Offline caching'],
        ],
        [
            'period' => '2018',
            'role' => 'Mobile Development Intern',
            'company' => 'Al Riyadh (Elryad)',
            'logo' => null,
            'initials' => 'AR',
            'employment_type' => 'Internship',
            'location' => 'Egypt',
            'highlights' => [
                'Trained for three months in the mobile development lifecycle and object-oriented programming.',
                'Built early e-commerce apps in Flutter.',
            ],
            'tags' => ['Flutter'],
        ],
    ],

    'education' => [
        'period' => '2006 – 2013',
        'degree' => 'Bachelor of Engineering, Mechanical Power Engineering',
        'school' => 'Mansoura University',
    ],

];
