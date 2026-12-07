<?php
declare(strict_types=1);

/**
 * Dr. Shweta Gupta | Akropolis Super Speciality Hospital
 * URL: /doctors/dr-shweta-gupta
 *
 * Implementation notes:
 * - Uses the shared Akropolis includes and the same page structure/design language
 *   as the Dr. Prateek Girotra profile.
 * - Doctor-specific facts below are taken from Dr. Shweta Gupta's supplied CV.
 * - Hospital affiliation and OPD timing reflect the hospital details confirmed
 *   separately by the site owner.
 */

$doctorId = 'dr-shweta-gupta';

require_once __DIR__ . '/../includes/data.php';
require_once __DIR__ . '/../includes/schema.php';

/* --------------------------------------------------------------------------
   Doctor data
   -------------------------------------------------------------------------- */

$doctor = null;

foreach (($doctors ?? []) as $item) {
    if (($item['id'] ?? '') === $doctorId) {
        $doctor = $item;
        break;
    }
}

/*
 * Keep page-specific verified facts here. The fallback values ensure this page
 * remains complete even if the central doctor array has not yet been updated.
 */
$doctor_name = 'Dr. Shweta Gupta';
$doctor_role = 'ENT Surgeon & Otorhinolaryngologist';
$doctor_qualification = 'MBBS, MS (ENT), Fellowship in Otology (Italy)';
$doctor_experience = '10+ years';
$doctor_image = '/assets/images/homepage/dr-shweta-gupta.webp';
$doctor_department = 'ENT';
$doctor_description = 'Dr. Shweta Gupta is an ENT surgeon and Otorhinolaryngologist with professional experience dating from 2016. Her clinical training includes MS in ENT from Vardhman Mahavir Medical College and Safdarjung Hospital, New Delhi, and a clinical fellowship in Otology, Neuro-Otology, Lateral Skull Base Surgery and Auditory Implants at Gruppo Otologico, Italy.';
$opd_timing = 'Monday to Saturday, 8:00 AM to 8:00 PM';
$hospital_name = 'Akropolis Super Speciality Hospital';
$hospital_address = 'Near Vatika Chowk, Opposite Chinar Garden, Sector 69, Gurugram, Haryana 122101';

if (!$doctor) {
    http_response_code(404);
    $page_title = 'Doctor Not Found | Akropolis Super Speciality Hospital';
    $page_description = 'The requested doctor profile could not be found.';
    $canonical_url = '/doctors/' . $doctorId;

    include __DIR__ . '/../includes/head.php';
    include __DIR__ . '/../includes/header-v2.php';
    ?>
    <main class="min-h-screen bg-white flex items-center justify-center px-4">
        <div class="text-center max-w-xl">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-[#328CCB] mb-6">
                <?php echo getIcon('UserX', 'w-8 h-8'); ?>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Doctor Not Found</h1>
            <p class="text-gray-600 mb-8">The requested doctor profile could not be found.</p>
            <a href="/doctors" class="inline-flex items-center gap-2 bg-[#328CCB] hover:bg-[#287caf] text-white px-6 py-3 rounded-lg font-semibold transition">
                <?php echo getIcon('ArrowLeft', 'w-5 h-5'); ?>
                <span>Back to Doctors</span>
            </a>
        </div>
    </main>
    <?php
    include __DIR__ . '/../includes/footer.php';
    include __DIR__ . '/../includes/scripts.php';
    exit;
}

/* --------------------------------------------------------------------------
   SEO metadata
   -------------------------------------------------------------------------- */

$page_title = 'Dr. Shweta Gupta, ENT Specialist in Gurugram | Akropolis Hospital';
$page_description = 'Meet Dr. Shweta Gupta, ENT Specialist and Otorhinolaryngologist at Akropolis Super Speciality Hospital, Gurugram. Explore her MBBS, MS ENT, Otology fellowship in Italy, clinical experience, surgical expertise, research and consultation details.';
$canonical_url = '/doctors/dr-shweta-gupta';

/* --------------------------------------------------------------------------
   CV-derived content
   -------------------------------------------------------------------------- */

$clinical_expertise = [
    [
        'icon' => 'Ear',
        'title' => 'Otology & Middle Ear Surgery',
        'description' => 'Clinical experience in otology procedures, including tympanoplasty, mastoidectomy and stapedotomy. Her stated field of interest includes otology and endoscopic otological surgery.'
    ],
    [
        'icon' => 'Activity',
        'title' => 'Neuro-Otology & Auditory Implants',
        'description' => 'Completed a clinical fellowship covering Otology, Neuro-Otology, Lateral Skull Base Surgery and Auditory Implants at Gruppo Otologico, Italy, in 2019.'
    ],
    [
        'icon' => 'Wind',
        'title' => 'Endoscopic Sinus & Nasal Surgery',
        'description' => 'Documented operative experience includes Functional Endoscopic Sinus Surgery (FESS) and septoplasty, alongside training in endoscopic sinus surgery.'
    ],
    [
        'icon' => 'Microscope',
        'title' => 'Head & Neck Surgery',
        'description' => 'Her documented surgical experience includes thyroidectomy and parotidectomy. She has also assisted in head and neck procedures such as laryngectomy, maxillectomy and neck dissection.'
    ],
    [
        'icon' => 'Stethoscope',
        'title' => 'Laryngeal & Airway Procedures',
        'description' => 'Experience includes microlaryngeal surgery and emergency procedures such as tracheostomy, bronchoscopy, esophagoscopy, neck exploration and repair.'
    ],
    [
        'icon' => 'Users',
        'title' => 'Paediatric ENT Procedures',
        'description' => 'Her documented operative experience includes adenoidectomy and adenotonsillectomy.'
    ],
];

$education = [
    [
        'period' => '2019',
        'label' => 'Clinical Fellowship in Otology',
        'institution' => 'Gruppo Otologico, Piacenza-Rome, Italy',
        'detail' => 'Completed a clinical fellowship in Otology, Neuro-Otology, Lateral Skull Base Surgery and Auditory Implants under Dr. Prof. Mario Sanna from 25 September to 25 October 2019.'
    ],
    [
        'period' => '2013–2016',
        'label' => 'MS in ENT',
        'institution' => 'Vardhman Mahavir Medical College & Safdarjung Hospital, GGSIPU, New Delhi',
        'detail' => 'Postgraduate training in Otorhinolaryngology.'
    ],
    [
        'period' => 'MBBS',
        'label' => 'MBBS & Internship',
        'institution' => 'Vardhman Mahavir Medical College & Safdarjung Hospital, New Delhi',
        'detail' => 'Medical education and internship at VMMC & Safdarjung Hospital.'
    ],
];

$career = [
    [
        'period' => 'March 2023 onward (CV record)',
        'role' => 'Senior Consultant',
        'institution' => 'Aarvy Healthcare Superspeciality Hospital, Sector 90, Gurugram',
        'detail' => 'The supplied CV records this role beginning in March 2023. Her current hospital affiliation for this profile is Akropolis Super Speciality Hospital, as confirmed by the hospital.'
    ],
    [
        'period' => 'June 2021 – February 2023',
        'role' => 'Associate Consultant',
        'institution' => 'PARAS Hospital, Gurugram',
        'detail' => ''
    ],
    [
        'period' => 'October 2020 – May 2021',
        'role' => 'Attending Consultant',
        'institution' => 'Max Super Speciality Hospital, Saket, New Delhi',
        'detail' => ''
    ],
    [
        'period' => '2020 (six months)',
        'role' => 'Visiting Consultant',
        'institution' => 'Vimhans Nayati Super Speciality Hospital, Lajpat Nagar, New Delhi, and Nulife Multispeciality Hospital, GTB Nagar, New Delhi',
        'detail' => ''
    ],
    [
        'period' => '1 January – 30 April 2020',
        'role' => 'Attending Consultant',
        'institution' => 'Fortis Memorial Research Institute, Sector 44, Gurugram',
        'detail' => ''
    ],
    [
        'period' => '16 December 2016 – 20 October 2019',
        'role' => 'Senior Resident',
        'institution' => 'Maulana Azad Medical College & Lok Nayak Hospital, New Delhi',
        'detail' => ''
    ],
    [
        'period' => '5 October – 7 December 2016',
        'role' => 'Senior Resident',
        'institution' => 'Dr. Baba Saheb Ambedkar Medical College & Hospital, New Delhi',
        'detail' => ''
    ],
];

$research = [
    [
        'title' => 'Cartilage Palisade Type I Tympanoplasty: Anatomical and Audiological Outcomes',
        'journal' => 'Otorhinolaryngology Clinics: An International Journal',
        'detail' => 'The CV records this research article as published. The work also formed the subject of presentations at the 68th Annual Conference of the Association of Otolaryngologists of India (Gurgaon AOICON, January 2016) and for the Mukut Saharia Award at Maulana Azad Medical College, Delhi (February 2015).'
    ],
    [
        'title' => 'Facial Nerve Branching Pattern as Seen in Parotidectomy in Indian Population – A Single Centre Experience',
        'journal' => 'European Journal of Pharmaceutical and Medical Research',
        'detail' => 'Research article listed in the supplied CV.'
    ],
];

$conferences = [
    ['date' => 'August 2022', 'title' => 'Anterior Skull Base Cadaver Dissection Course', 'venue' => 'Tarabichi Stammberger Ear & Sinus Institute, Dubai', 'role' => 'Attendee'],
    ['date' => '21–25 October 2019', 'title' => 'Skull Surgery Course', 'venue' => 'Gruppo Otologico, Piacenza, Italy', 'role' => 'Observer'],
    ['date' => '11 October 2019', 'title' => 'Microsurgical Management of Middle Ear and Petrous Bone Cholesteatoma', 'venue' => 'Gruppo Otologico, Piacenza, Italy', 'role' => 'Participant'],
    ['date' => '10 August 2019', 'title' => 'CME on Imaging in ENT', 'venue' => 'Maulana Azad Medical College & Lok Nayak Hospital, New Delhi', 'role' => 'Faculty'],
    ['date' => '24 April 2019', 'title' => 'Symposium: Adverse Effect of Noise on Health', 'venue' => 'Centre for Occupational and Environmental Health, Maulana Azad Medical College, Delhi', 'role' => 'Participant'],
    ['date' => '5 March 2019', 'title' => 'World Hearing Day Ear Screening Camp', 'venue' => 'National Programme for Prevention and Control of Deafness, Ministry of Health and Family Welfare, Government of India', 'role' => 'Resource Person'],
    ['date' => '20 December 2018', 'title' => 'International Conference on Cancer of Larynx and Hypopharynx; Hands-on Laryngeal Laser and TEP Workshop', 'venue' => 'Departments of ENT and Head & Neck Surgery, AIIMS, UCMS & GTB Hospital, and Maulana Azad Medical College, New Delhi', 'role' => 'Participant'],
    ['date' => '8–9 December 2018', 'title' => 'ENT Update', 'venue' => 'Department of ENT & Head and Neck Surgery, Maulana Azad Medical College & Lok Nayak Hospital, New Delhi', 'role' => 'Faculty'],
    ['date' => '18–19 May 2018', 'title' => 'Hands-on Course on Functional Endoscopic Sinus Surgery', 'venue' => 'Centre of Excellence for Minimal Access Surgery Training, Mumbai', 'role' => 'Participant'],
    ['date' => '7–9 February 2018', 'title' => 'Mini Workshop in Medical Education Technologies', 'venue' => 'Maulana Azad Medical College, New Delhi', 'role' => 'Participant'],
    ['date' => '2–3 December 2017', 'title' => 'ENT Update', 'venue' => 'Department of ENT & Head and Neck Surgery, Maulana Azad Medical College, New Delhi', 'role' => 'Participant'],
    ['date' => '28–31 January 2016', 'title' => '68th Annual Conference of the Association of Otolaryngologists of India (Gurgaon AOICON)', 'venue' => 'Gurugram, Haryana', 'role' => 'Participant and paper presenter'],
    ['date' => '20 November – 9 December 2015', 'title' => 'The Lifeline Express', 'venue' => 'Ghazipur, Uttar Pradesh', 'role' => 'Performed surgeries as part of the medical initiative'],
    ['date' => 'February 2015', 'title' => '38th Annual Conference of the Association of Otolaryngologists of India, Delhi Branch', 'venue' => 'Maulana Azad Medical College, New Delhi', 'role' => 'Participant'],
    ['date' => 'December 2014', 'title' => 'ENT Masterclass, UK', 'venue' => 'All India Institute of Medical Sciences, New Delhi', 'role' => 'Participant'],
    ['date' => '5–8 November 2014', 'title' => '13th Basic Course in Endoscopic Sinus Surgery', 'venue' => 'Lokmanya Tilak Municipal Medical College & General Hospital, Mumbai', 'role' => 'Participant'],
    ['date' => 'October 2013', 'title' => '5th ENT Confluence', 'venue' => 'New Delhi', 'role' => 'Participant'],
];

$academic_highlights = [
    'Six years of teaching experience, with active involvement in teaching undergraduate and postgraduate students, as recorded in the CV.',
    'Participated as faculty at CME on Imaging in ENT at Maulana Azad Medical College & Lok Nayak Hospital, New Delhi, in August 2019.',
    'Participated as faculty at ENT Update at Maulana Azad Medical College & Lok Nayak Hospital, New Delhi, in December 2018.',
    'Contributed as a resource person at a World Hearing Day ear screening camp organised under the National Programme for Prevention and Control of Deafness in March 2019.',
    'Presented research on Palisade Cartilage Tympanoplasty at Gurgaon AOICON in January 2016 and for the Mukut Saharia Award in February 2015.',
];

$additional_training = [
    'Junior Resident, Casualty Department, VMMC & Safdarjung Hospital, New Delhi: 1 January – 30 June 2013.',
    'Junior Resident, Sports Injury Centre Rehabilitation, VMMC & Safdarjung Hospital, New Delhi: 1 July – 10 August 2013.',
];

$doctor_faqs = [
    [
        'question' => 'Who is Dr. Shweta Gupta?',
        'answer' => 'Dr. Shweta Gupta is an ENT surgeon and Otorhinolaryngologist at Akropolis Super Speciality Hospital in Gurugram. Her qualifications include MBBS, MS in ENT and a clinical fellowship in Otology from Italy.'
    ],
    [
        'question' => 'What are Dr. Shweta Gupta’s qualifications?',
        'answer' => 'Dr. Shweta Gupta has an MBBS and MS in ENT from Vardhman Mahavir Medical College and Safdarjung Hospital, New Delhi. She also completed a clinical fellowship in Otology, Neuro-Otology, Lateral Skull Base Surgery and Auditory Implants at Gruppo Otologico, Italy, in 2019.'
    ],
    [
        'question' => 'What are Dr. Shweta Gupta’s areas of clinical expertise?',
        'answer' => 'Her documented clinical experience includes otology procedures, tympanoplasty, mastoidectomy, stapedotomy, Functional Endoscopic Sinus Surgery, septoplasty, thyroidectomy, parotidectomy, adenoidectomy, adenotonsillectomy and microlaryngeal surgery. Her CV also records experience assisting with major head and neck procedures and managing emergency airway procedures.'
    ],
    [
        'question' => 'Does Dr. Shweta Gupta have specialised training in Otology?',
        'answer' => 'Yes. She completed a clinical fellowship in Otology, Neuro-Otology, Lateral Skull Base Surgery and Auditory Implants at Gruppo Otologico in Piacenza-Rome, Italy, from 25 September to 25 October 2019, under Dr. Prof. Mario Sanna.'
    ],
    [
        'question' => 'Where does Dr. Shweta Gupta consult?',
        'answer' => 'Dr. Shweta Gupta is available at Akropolis Super Speciality Hospital, near Vatika Chowk, opposite Chinar Garden, Sector 69, Gurugram, Haryana 122101.'
    ],
    [
        'question' => 'What are Dr. Shweta Gupta’s OPD timings?',
        'answer' => 'Her OPD timing at Akropolis Super Speciality Hospital is Monday to Saturday, from 8:00 AM to 8:00 PM.'
    ],
    [
        'question' => 'Does Dr. Shweta Gupta have research publications?',
        'answer' => 'Her CV lists research articles on anatomical and audiological outcomes of cartilage palisade Type I tympanoplasty and facial nerve branching patterns in parotidectomy in the Indian population.'
    ],
    [
        'question' => 'Is Dr. Shweta Gupta registered with a medical council?',
        'answer' => 'Her CV lists Delhi Medical Council registration number 08006.'
    ],
];

/* --------------------------------------------------------------------------
   Structured data
   -------------------------------------------------------------------------- */

$faq_entities = [];
foreach ($doctor_faqs as $faq) {
    $faq_entities[] = [
        '@type' => 'Question',
        'name' => $faq['question'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $faq['answer'],
        ],
    ];
}

$faq_schema = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faq_entities,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$doctor_image_url = 'https://akropolishospital.com' . $doctor_image;

$schema_blocks = [
    schemaPhysician([
        'name' => $doctor_name,
        'id' => $doctorId,
        'specialty' => 'Otolaryngologic',
        'image' => $doctor_image_url,
        'bio' => $doctor_description,
        'qualifications' => [
            'MBBS',
            'MS in ENT',
            'Clinical Fellowship in Otology, Neuro-Otology, Lateral Skull Base Surgery and Auditory Implants, Gruppo Otologico, Italy (2019)',
        ],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Near Vatika Chowk, Opposite Chinar Garden, Sector 69',
            'addressLocality' => 'Gurugram',
            'addressRegion' => 'Haryana',
            'postalCode' => '122101',
            'addressCountry' => 'IN',
        ],
    ]),
    schemaBreadcrumb([
        ['name' => 'Home', 'url' => '/'],
        ['name' => 'Doctors', 'url' => '/doctors'],
        ['name' => $doctor_name, 'url' => '/doctors/' . $doctorId],
    ]),
    $faq_schema,
];

include __DIR__ . '/../includes/head.php';
?>

<!-- SITEWIDE EMERGENCY BAR -->
<div class="bg-[#D66C43] text-white py-2 px-4 text-center">
    <div class="container mx-auto flex items-center justify-center gap-2">
        <?php echo getIcon('Phone', 'w-4 h-4'); ?>
        <span class="font-semibold text-sm md:text-base">
            Emergency 24×7:
            <?php echo htmlspecialchars(CONTACT_INFO['emergency'] ?? '9100009744', ENT_QUOTES, 'UTF-8'); ?>
        </span>
    </div>
</div>

<?php include __DIR__ . '/../includes/header-v2.php'; ?>

<main id="main-content">

    <!-- BREADCRUMB -->
    <section class="bg-white border-b border-gray-100">
        <div class="container mx-auto px-4 py-4">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-gray-500">
                <a href="/" class="hover:text-[#328CCB] transition">Home</a>
                <span aria-hidden="true">/</span>
                <a href="/doctors" class="hover:text-[#328CCB] transition">Doctors</a>
                <span aria-hidden="true">/</span>
                <span class="text-gray-800 font-medium" aria-current="page">Dr. Shweta Gupta</span>
            </nav>
        </div>
    </section>

    <!-- HERO -->
    <section class="relative overflow-hidden bg-[#0F1A33] text-white">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0F1A33] via-[#173B5B] to-[#328CCB]"></div>
        <div class="absolute -right-32 -top-32 w-96 h-96 rounded-full bg-[#328CCB]/20 blur-3xl"></div>
        <div class="absolute -left-32 -bottom-32 w-96 h-96 rounded-full bg-[#D66C43]/10 blur-3xl"></div>

        <div class="container mx-auto px-4 py-12 lg:py-20 relative z-10">
            <div class="grid lg:grid-cols-[360px_1fr] gap-10 lg:gap-14 items-center max-w-6xl mx-auto">
                <div class="flex justify-center lg:justify-start">
                    <div class="relative w-full max-w-[330px]">
                        <div class="absolute inset-0 rounded-3xl bg-white/10 rotate-3"></div>
                        <div class="relative bg-white rounded-3xl p-3 shadow-2xl">
                            <img
                                src="<?php echo htmlspecialchars($doctor_image, ENT_QUOTES, 'UTF-8'); ?>"
                                alt="Dr. Shweta Gupta, ENT Specialist and Otorhinolaryngologist at Akropolis Super Speciality Hospital, Gurugram"
                                width="800"
                                height="800"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async"
                                class="w-full aspect-square object-cover object-top rounded-2xl"
                            >
                        </div>
                    </div>
                </div>

                <div>
                    <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 rounded-full px-4 py-2 mb-5">
                        <?php echo getIcon('MapPin', 'w-4 h-4 text-blue-200'); ?>
                        <span class="text-sm font-medium">Gurugram, Haryana</span>
                    </div>

                    <p class="text-[#A9D9F5] font-semibold text-sm uppercase tracking-wider mb-3">
                        ENT Surgeon &amp; Otorhinolaryngologist
                    </p>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-5">
                        Dr. Shweta Gupta
                    </h1>

                    <p class="text-xl md:text-2xl text-white/90 font-medium mb-5">
                        ENT Specialist at Akropolis Super Speciality Hospital
                    </p>

                    <p class="text-white/80 text-lg leading-relaxed max-w-3xl mb-7">
                        Dr. Shweta Gupta is an ENT surgeon with experience dating from 2016.
                        Her qualifications include <strong class="text-white">MBBS, MS in ENT and a clinical fellowship in Otology from Italy</strong>.
                        Her documented clinical work spans otology, endoscopic sinus surgery, head and neck procedures and emergency ENT care.
                    </p>

                    <div class="flex flex-wrap gap-3 mb-8">
                        <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 rounded-full px-4 py-2 text-sm">
                            <?php echo getIcon('BookOpen', 'w-4 h-4 text-blue-200'); ?>
                            MBBS, MS (ENT)
                        </span>
                        <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 rounded-full px-4 py-2 text-sm">
                            <?php echo getIcon('Award', 'w-4 h-4 text-blue-200'); ?>
                            Otology Fellowship, Italy
                        </span>
                        <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 rounded-full px-4 py-2 text-sm">
                            <?php echo getIcon('Clock', 'w-4 h-4 text-blue-200'); ?>
                            10+ years of professional experience
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="/contact" class="inline-flex items-center justify-center gap-2 bg-[#D66C43] hover:bg-[#c55d37] text-white px-7 py-3.5 rounded-xl font-semibold shadow-lg transition">
                            <?php echo getIcon('CalendarCheck', 'w-5 h-5'); ?>
                            Book Appointment
                        </a>
                        <a href="#consultation" class="inline-flex items-center justify-center gap-2 bg-white text-[#0F1A33] hover:bg-gray-100 px-7 py-3.5 rounded-xl font-semibold transition">
                            <?php echo getIcon('MapPin', 'w-5 h-5'); ?>
                            OPD &amp; Location
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- QUICK FACTS -->
    <section class="relative -mt-8 z-20">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-5">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#328CCB] flex items-center justify-center mb-3">
                        <?php echo getIcon('Award', 'w-5 h-5'); ?>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">10+</p>
                    <p class="text-sm text-gray-600">Years of professional experience</p>
                </div>
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#D66C43] flex items-center justify-center mb-3">
                        <?php echo getIcon('GraduationCap', 'w-5 h-5'); ?>
                    </div>
                    <p class="text-2xl font-bold text-gray-900">6 years</p>
                    <p class="text-sm text-gray-600">Teaching experience, as recorded in CV</p>
                </div>
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#328CCB] flex items-center justify-center mb-3">
                        <?php echo getIcon('Clock', 'w-5 h-5'); ?>
                    </div>
                    <p class="text-lg font-bold text-gray-900">Monday–Saturday</p>
                    <p class="text-sm text-gray-600">8:00 AM – 8:00 PM</p>
                </div>
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-3">
                        <?php echo getIcon('Building2', 'w-5 h-5'); ?>
                    </div>
                    <p class="text-sm font-bold text-gray-900 leading-snug">Akropolis Super Speciality Hospital</p>
                    <p class="text-sm text-gray-600 mt-1">Sector 69, Gurugram</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid lg:grid-cols-[1fr_300px] gap-12 items-start">
                <div>
                    <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                        <?php echo getIcon('User', 'w-4 h-4'); ?>
                        About the Specialist
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">About Dr. Shweta Gupta</h2>
                    <div class="space-y-5 text-gray-700 leading-8 text-lg">
                        <p>
                            Dr. Shweta Gupta is an ENT surgeon and Otorhinolaryngologist whose professional experience includes
                            senior residency and consultant roles across hospitals in Delhi NCR. Her career timeline in the
                            supplied CV begins in October 2016, followed by consultant appointments from 2020.
                        </p>
                        <p>
                            She completed her <strong>MS in ENT at Vardhman Mahavir Medical College and Safdarjung Hospital,
                            Guru Gobind Singh Indraprastha University, New Delhi</strong>. In 2019, she undertook a clinical
                            fellowship at <strong>Gruppo Otologico, Italy</strong>, covering Otology, Neuro-Otology,
                            Lateral Skull Base Surgery and Auditory Implants under Dr. Prof. Mario Sanna.
                        </p>
                        <p>
                            Her documented operative experience includes endoscopic surgeries, tympanoplasty, mastoidectomy,
                            stapedotomy, Functional Endoscopic Sinus Surgery, septoplasty, thyroidectomy, parotidectomy,
                            adenoidectomy, adenotonsillectomy and microlaryngeal surgeries. She has also assisted with
                            head and neck procedures and managed emergency procedures including tracheostomy,
                            esophagoscopy, bronchoscopy, neck exploration and repair.
                        </p>
                        <p>
                            Alongside clinical work, her CV records six years of teaching experience involving undergraduate
                            and postgraduate students, research publications, conference presentations and faculty
                            participation in academic programmes.
                        </p>
                    </div>
                </div>

                <aside class="bg-[#F7FAFC] rounded-2xl border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-5">Professional Highlights</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <span class="w-8 h-8 shrink-0 rounded-lg bg-blue-50 text-[#328CCB] flex items-center justify-center">
                                <?php echo getIcon('GraduationCap', 'w-4 h-4'); ?>
                            </span>
                            <span class="text-gray-700">MBBS and MS in ENT from VMMC &amp; Safdarjung Hospital</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-8 h-8 shrink-0 rounded-lg bg-blue-50 text-[#328CCB] flex items-center justify-center">
                                <?php echo getIcon('Globe', 'w-4 h-4'); ?>
                            </span>
                            <span class="text-gray-700">Clinical Otology fellowship at Gruppo Otologico, Italy</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-8 h-8 shrink-0 rounded-lg bg-blue-50 text-[#328CCB] flex items-center justify-center">
                                <?php echo getIcon('BookOpen', 'w-4 h-4'); ?>
                            </span>
                            <span class="text-gray-700">Research publications in ENT and related surgical fields</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-8 h-8 shrink-0 rounded-lg bg-blue-50 text-[#328CCB] flex items-center justify-center">
                                <?php echo getIcon('Users', 'w-4 h-4'); ?>
                            </span>
                            <span class="text-gray-700">Six years of undergraduate and postgraduate teaching experience</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-8 h-8 shrink-0 rounded-lg bg-blue-50 text-[#328CCB] flex items-center justify-center">
                                <?php echo getIcon('ShieldCheck', 'w-4 h-4'); ?>
                            </span>
                            <span class="text-gray-700">Delhi Medical Council registration listed in her CV</span>
                        </li>
                    </ul>
                </aside>
            </div>
        </div>
    </section>

    <!-- AREAS OF EXPERTISE -->
    <section class="py-16 lg:py-20 bg-[#F7FAFC]">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                    <?php echo getIcon('Stethoscope', 'w-4 h-4'); ?>
                    Clinical Focus
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Areas of ENT Expertise</h2>
                <p class="text-gray-600 text-lg">
                    Her CV documents operative and clinical experience across otology, rhinology,
                    head and neck surgery, laryngeal procedures and emergency ENT care.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($clinical_expertise as $index => $area): ?>
                    <article class="bg-white rounded-2xl border border-gray-100 p-7 shadow-sm hover:shadow-md transition">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#328CCB] flex items-center justify-center mb-5">
                            <?php echo getIcon($area['icon'], 'w-6 h-6'); ?>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3"><?php echo htmlspecialchars($area['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="text-gray-600 leading-7"><?php echo htmlspecialchars($area['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SURGICAL EXPERIENCE -->
    <section class="py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="max-w-3xl mb-10">
                <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                    <?php echo getIcon('Activity', 'w-4 h-4'); ?>
                    Documented Clinical Work
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Clinical &amp; Surgical Experience</h2>
                <p class="text-gray-600 text-lg leading-8">
                    The following procedures and clinical responsibilities are listed in Dr. Shweta Gupta’s supplied CV.
                    This section describes documented professional experience and is not a guarantee that every procedure
                    is offered in every clinical situation.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <article class="rounded-2xl border border-gray-100 bg-[#F7FAFC] p-7">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Procedures performed or supervised</h3>
                    <ul class="space-y-3 text-gray-700 leading-7 list-disc pl-5">
                        <li>Endoscopic surgeries</li>
                        <li>Tympanoplasty</li>
                        <li>Mastoidectomy</li>
                        <li>Stapedotomy</li>
                        <li>Functional Endoscopic Sinus Surgery (FESS)</li>
                        <li>Septoplasty</li>
                        <li>Thyroidectomy and parotidectomy</li>
                        <li>Adenoidectomy and adenotonsillectomy</li>
                        <li>Microlaryngeal surgeries</li>
                    </ul>
                </article>

                <article class="rounded-2xl border border-gray-100 bg-[#F7FAFC] p-7">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Additional documented experience</h3>
                    <ul class="space-y-3 text-gray-700 leading-7 list-disc pl-5">
                        <li>Assisted and performed head and neck surgeries including laryngectomy, maxillectomy and neck dissection.</li>
                        <li>Emergency tracheostomies.</li>
                        <li>Esophagoscopy and bronchoscopy.</li>
                        <li>Neck exploration and repair.</li>
                        <li>Inpatient ward and outpatient department patient management.</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <!-- EDUCATION & SPECIALIST TRAINING -->
    <section class="py-16 lg:py-20 bg-[#F7FAFC]">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid lg:grid-cols-[0.85fr_1.15fr] gap-12 items-start">
                <div>
                    <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                        <?php echo getIcon('GraduationCap', 'w-4 h-4'); ?>
                        Education &amp; Training
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-5">Education &amp; Specialist Training</h2>
                    <p class="text-gray-600 text-lg leading-8">
                        Dr. Shweta Gupta’s formal medical education and specialist training include postgraduate
                        ENT education in New Delhi and a focused clinical fellowship in Otology in Italy.
                    </p>
                </div>

                <div class="space-y-6">
                    <?php foreach ($education as $item): ?>
                        <article class="relative pl-8 border-l-2 border-blue-100 last:border-l-0">
                            <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-[#328CCB] border-4 border-white shadow-sm"></span>
                            <p class="text-sm font-semibold text-[#328CCB] uppercase tracking-wide mb-1"><?php echo htmlspecialchars($item['period'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <h3 class="text-xl font-bold text-gray-900 mb-1"><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p class="font-semibold text-gray-700 mb-2"><?php echo htmlspecialchars($item['institution'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <p class="text-gray-600 leading-7"><?php echo htmlspecialchars($item['detail'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- PROFESSIONAL EXPERIENCE -->
    <section class="py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="max-w-3xl mb-12">
                <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                    <?php echo getIcon('BriefcaseMedical', 'w-4 h-4'); ?>
                    Career Timeline
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Professional Experience</h2>
                <p class="text-gray-600 text-lg">
                    The timeline below reproduces the roles and institutions recorded in the supplied CV.
                    Her current affiliation for this profile is Akropolis Super Speciality Hospital.
                </p>
            </div>

            <div class="max-w-4xl">
                <?php foreach ($career as $index => $job): ?>
                    <article class="relative pl-10 <?php echo $index === array_key_last($career) ? '' : 'pb-9 border-l-2 border-blue-100'; ?>">
                        <span class="absolute -left-[10px] top-0 w-5 h-5 rounded-full bg-[#328CCB] border-4 border-white shadow"></span>
                        <p class="text-sm font-semibold text-[#328CCB] mb-2"><?php echo htmlspecialchars($job['period'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <h3 class="text-xl font-bold text-gray-900"><?php echo htmlspecialchars($job['role'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="text-gray-700 font-medium mt-1"><?php echo htmlspecialchars($job['institution'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php if ($job['detail'] !== ''): ?>
                            <p class="text-gray-600 leading-7 mt-2"><?php echo htmlspecialchars($job['detail'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- RESEARCH & PUBLICATIONS -->
    <section class="py-16 lg:py-20 bg-[#F7FAFC]">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="max-w-3xl mb-10">
                <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                    <?php echo getIcon('BookOpen', 'w-4 h-4'); ?>
                    Academic Contributions
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Research &amp; Publications</h2>
                <p class="text-gray-600 text-lg leading-8">
                    Dr. Shweta Gupta’s CV lists research in tympanoplasty outcomes and facial nerve anatomy
                    in parotidectomy, along with conference presentations based on her postgraduate research.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($research as $index => $paper): ?>
                    <article class="bg-white rounded-2xl border border-gray-100 p-7 shadow-sm">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#328CCB] flex items-center justify-center mb-5">
                            <?php echo getIcon('FileText', 'w-5 h-5'); ?>
                        </div>
                        <p class="text-sm font-semibold text-[#328CCB] mb-2">Research Article <?php echo $index + 1; ?></p>
                        <h3 class="text-xl font-bold text-gray-900 leading-snug mb-3"><?php echo htmlspecialchars($paper['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="text-gray-700 font-medium mb-3"><?php echo htmlspecialchars($paper['journal'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p class="text-gray-600 leading-7"><?php echo htmlspecialchars($paper['detail'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="text-sm text-gray-500 mt-5">Publication details are reproduced from the doctor’s supplied CV. External article links were not included because verified publication URLs or identifiers were not supplied.</p>
        </div>
    </section>

    <!-- PROFESSIONAL MEMBERSHIP & REGISTRATION -->
    <section class="py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid lg:grid-cols-2 gap-8">
                <article class="bg-[#F7FAFC] rounded-2xl border border-gray-100 p-8">
                    <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                        <?php echo getIcon('ShieldCheck', 'w-4 h-4'); ?>
                        Medical Registration
                    </span>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Professional Registration</h2>
                    <p class="text-gray-700 leading-7 mb-3"><strong>Delhi Medical Council</strong></p>
                    <p class="text-gray-600 leading-7">Registration number: <strong>DMC 08006</strong>, as listed in the supplied CV.</p>
                    <p class="text-sm text-gray-500 mt-4">The registration detail is transcribed from the CV and has not been independently checked against the council register on this page.</p>
                </article>

                <article class="bg-[#F7FAFC] rounded-2xl border border-gray-100 p-8">
                    <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                        <?php echo getIcon('Users', 'w-4 h-4'); ?>
                        Professional Membership
                    </span>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Professional Membership</h2>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Association of Otolaryngologists of India (AOI)</h3>
                    <p class="text-gray-600 leading-7">
                        The CV records membership of the Delhi Branch and Haryana Branch of the Association
                        of Otolaryngologists of India.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- CONFERENCES & WORKSHOPS -->
    <section class="py-16 lg:py-20 bg-[#F7FAFC]">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="max-w-3xl mb-10">
                <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                    <?php echo getIcon('Presentation', 'w-4 h-4'); ?>
                    Continuing Medical Education
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Conferences, Courses &amp; Workshops</h2>
                <p class="text-gray-600 text-lg leading-8">
                    Her CV records participation in ENT conferences, surgical workshops, cadaver dissection
                    courses, academic updates and hearing-health initiatives between 2013 and 2022.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <?php foreach ($conferences as $event): ?>
                    <article class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <p class="text-sm font-semibold text-[#328CCB] mb-2"><?php echo htmlspecialchars($event['date'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2"><?php echo htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p class="text-gray-600 leading-6"><?php echo htmlspecialchars($event['venue'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <p class="text-sm text-gray-500 mt-3"><strong>Participation:</strong> <?php echo htmlspecialchars($event['role'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- TEACHING & ACADEMIC CONTRIBUTIONS -->
    <section class="py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid lg:grid-cols-[0.8fr_1.2fr] gap-12 items-start">
                <div>
                    <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                        <?php echo getIcon('GraduationCap', 'w-4 h-4'); ?>
                        Teaching &amp; Academics
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Teaching &amp; Academic Contributions</h2>
                    <p class="text-gray-600 text-lg leading-8">
                        The CV records six years of teaching experience and academic participation,
                        including faculty roles, research presentations and community hearing-health work.
                    </p>
                </div>
                <div class="bg-[#F7FAFC] rounded-2xl border border-gray-100 p-7">
                    <ul class="space-y-4">
                        <?php foreach ($academic_highlights as $highlight): ?>
                            <li class="flex items-start gap-3 text-gray-700 leading-7">
                                <span class="mt-1 text-[#328CCB]"><?php echo getIcon('CheckCircle2', 'w-5 h-5'); ?></span>
                                <span><?php echo htmlspecialchars($highlight, ENT_QUOTES, 'UTF-8'); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ADDITIONAL CLINICAL EXPERIENCE -->
    <section class="py-16 lg:py-20 bg-[#F7FAFC]">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="max-w-3xl mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Additional Clinical Training</h2>
                <p class="text-gray-600 leading-7">
                    The CV also records early clinical roles undertaken during 2013 at VMMC &amp; Safdarjung Hospital.
                </p>
            </div>
            <div class="grid md:grid-cols-2 gap-5">
                <?php foreach ($additional_training as $item): ?>
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 text-gray-700 leading-7">
                        <?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FIELD OF INTEREST -->
    <section class="py-16 lg:py-20 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="max-w-4xl mx-auto text-center">
                <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                    <?php echo getIcon('Target', 'w-4 h-4'); ?>
                    Professional Interests
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-5">Fields of Interest</h2>
                <p class="text-gray-600 text-lg leading-8">
                    Dr. Shweta Gupta’s CV identifies <strong>Otology, endoscopic surgeries in Otology and Rhinology,
                    and Head &amp; Neck Surgery</strong> as her fields of interest.
                </p>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-16 lg:py-20 bg-[#F7FAFC]">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="text-center mb-10">
                <span class="inline-flex items-center gap-2 text-[#328CCB] bg-blue-50 rounded-full px-4 py-2 text-sm font-semibold mb-4">
                    <?php echo getIcon('HelpCircle', 'w-4 h-4'); ?>
                    Patient Information
                </span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions About Dr. Shweta Gupta</h2>
                <p class="text-gray-600">Learn about her qualifications, clinical experience, specialist training and consultation details.</p>
            </div>

            <div class="space-y-3">
                <?php foreach ($doctor_faqs as $index => $faq): ?>
                    <details class="group bg-white rounded-xl border border-gray-200 p-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-gray-900">
                            <span><?php echo htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="text-[#328CCB] transition group-open:rotate-45" aria-hidden="true">
                                <?php echo getIcon('Plus', 'w-5 h-5'); ?>
                            </span>
                        </summary>
                        <p class="text-gray-600 leading-7 mt-4 pr-8">
                            <?php echo htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CONSULTATION CTA -->
    <section id="consultation" class="py-16 lg:py-20 bg-[#0F1A33]">
        <div class="container mx-auto px-4 max-w-5xl">
            <div class="rounded-3xl bg-gradient-to-br from-[#173B5B] to-[#328CCB] p-8 md:p-12 text-center text-white shadow-xl">
                <p class="text-[#B9E2F8] font-semibold uppercase tracking-wider text-sm mb-3">Consultation at Akropolis</p>
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Book an ENT Consultation with Dr. Shweta Gupta</h2>
                <p class="text-white/85 text-lg leading-8 max-w-3xl mx-auto mb-7">
                    To enquire about an appointment with Dr. Shweta Gupta at Akropolis Super Speciality Hospital,
                    contact the hospital or use the appointment enquiry page.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-3">
                    <a href="/contact" class="inline-flex items-center justify-center gap-2 bg-[#D66C43] hover:bg-[#c55d37] text-white px-7 py-3.5 rounded-xl font-semibold transition">
                        <?php echo getIcon('CalendarCheck', 'w-5 h-5'); ?>
                        Book Appointment
                    </a>
                    <a href="/contact" class="inline-flex items-center justify-center gap-2 bg-white text-[#0F1A33] hover:bg-gray-100 px-7 py-3.5 rounded-xl font-semibold transition">
                        <?php echo getIcon('MapPin', 'w-5 h-5'); ?>
                        Contact Hospital
                    </a>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mt-8 text-white">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                    <h3 class="font-bold text-lg mb-2">OPD Timings</h3>
                    <p class="text-white/80">Monday to Saturday</p>
                    <p class="text-white font-semibold">8:00 AM to 8:00 PM</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                    <h3 class="font-bold text-lg mb-2">Hospital Address</h3>
                    <p class="text-white/80">Akropolis Super Speciality Hospital</p>
                    <p class="text-white/80">Near Vatika Chowk, Opposite Chinar Garden, Sector 69, Gurugram, Haryana 122101</p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
include __DIR__ . '/../includes/footer.php';
include __DIR__ . '/../includes/scripts.php';
?>
