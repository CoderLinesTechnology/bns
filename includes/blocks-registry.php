<?php
defined('BNS_INIT') or die('Direct access not allowed.');

/**
 * Declaration of every editable block on the public site.
 *
 * Shape:
 *   'page-slug' => [
 *       'label'  => name shown in the admin panel,
 *       'url'    => public URL, used by the "View page" preview button,
 *       'groups' => ['Group name' => ['block.key' => [...definition]]],
 *   ]
 *
 * Block definition:
 *   label    field label in the admin panel
 *   type     text | rich | image
 *   hint     optional help text under the field
 *   default  the wording/photo the site shipped with
 *
 * The default is what renders until an admin saves an override into
 * page_blocks, and what the site falls back to if that row is cleared.
 * Keep defaults in sync with nothing else — they ARE the source of truth
 * for the shipped copy; the templates only reference keys.
 */
function block_registry(): array {
    static $reg = null;
    if ($reg !== null) return $reg;

    $reg = [

    'visa' => [
        'label'  => 'Visa Application Assistance',
        'url'    => '/visa.php',
        'groups' => [
            'Hero' => [
                'hero.image' => [
                    'label' => 'Hero background image',
                    'type'  => 'image',
                    'hint'  => 'The large photo behind the page title.',
                    'default' => '/assets/images/services/visa.jpg',
                ],
                'hero.eyebrow' => [
                    'label' => 'Hero small label',
                    'type'  => 'text',
                    'hint'  => 'The little uppercase line above the title.',
                    'default' => 'Our Services',
                ],
                'hero.title' => [
                    'label' => 'Hero title',
                    'type'  => 'text',
                    'default' => 'Visa Application Assistance',
                ],
                'hero.subtitle' => [
                    'label' => 'Hero subtitle',
                    'type'  => 'text',
                    'default' => 'Applying for a visa can be complex. We make the entire process simple and stress-free.',
                ],
                'hero.breadcrumb' => [
                    'label' => 'Breadcrumb label',
                    'type'  => 'text',
                    'hint'  => 'The last item in the "Home / Services / …" trail.',
                    'default' => 'Visa Assistance',
                ],
            ],
            'Main content' => [
                'intro.eyebrow' => [
                    'label' => 'Section label',
                    'type'  => 'text',
                    'default' => 'Visa Services',
                ],
                'intro.heading' => [
                    'label' => 'Section heading',
                    'type'  => 'text',
                    'default' => 'Expert Visa Application Assistance',
                ],
                'body' => [
                    'label' => 'Main content',
                    'type'  => 'rich',
                    'hint'  => 'The full body of the page. Use the &lt;/&gt; button to edit the HTML directly.',
                    'default' => <<<'BNSBLOCK'
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Applying for a visa can be a complex and time-consuming process, filled with paperwork and ever-changing requirements. At BNS Consultancy, we take the stress out of visa applications by offering comprehensive support and expert guidance. Whether you're traveling for leisure, business, or study, our team of experienced consultants is here to help you navigate the process with ease and confidence.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How It Works</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Initial Consultation</strong> — We start with a free consultation to understand your travel plans, destination, and visa requirements.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Document Preparation</strong> — Our team assists you in gathering all the necessary documents, ensuring they meet the specific requirements of the embassy or consulate.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Application Submission</strong> — We handle the submission of your application to the relevant authorities.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Interview Preparation (if required)</strong> — We prepare you for any required visa interview.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Follow-Up and Updates</strong> — We monitor your application status and provide regular updates.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-star" style="color:var(--teal); margin-right:.5rem;"></i> Benefits of Using Our Service</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-user-shield" style="color:var(--teal);"></i> Expert Guidance</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-clock" style="color:var(--teal);"></i> Time-Saving</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-chart-line" style="color:var(--teal);"></i> High Success Rate</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-handshake" style="color:var(--teal);"></i> Personalized Support</div>
        </div>
BNSBLOCK,
                ],
                'cta.primary' => [
                    'label' => 'Primary button label',
                    'type'  => 'text',
                    'default' => 'Enquire Now',
                ],
                'cta.whatsapp' => [
                    'label' => 'WhatsApp button label',
                    'type'  => 'text',
                    'default' => 'WhatsApp Us',
                ],
            ],
            'Enquiry form' => [
                'form.heading' => [
                    'label' => 'Enquiry form heading',
                    'type'  => 'text',
                    'default' => 'Quick Enquiry',
                ],
                'form.subject' => [
                    'label' => 'Enquiry email subject',
                    'type'  => 'text',
                    'hint'  => 'Shows up as the subject of the message you receive.',
                    'default' => 'Visa Application Assistance request',
                ],
                'form.message' => [
                    'label' => 'Enquiry default message',
                    'type'  => 'text',
                    'hint'  => 'Pre-filled in the visitor\'s message box.',
                    'default' => 'I am interested in Visa Application Assistance.',
                ],
            ],
        ],
    ],

    'passport' => [
        'label'  => 'Passport Assistance',
        'url'    => '/passport.php',
        'groups' => [
            'Hero' => [
                'hero.image' => [
                    'label' => 'Hero background image',
                    'type'  => 'image',
                    'hint'  => 'The large photo behind the page title.',
                    'default' => '/assets/images/services/passport.jpg',
                ],
                'hero.eyebrow' => [
                    'label' => 'Hero small label',
                    'type'  => 'text',
                    'hint'  => 'The little uppercase line above the title.',
                    'default' => 'Our Services',
                ],
                'hero.title' => [
                    'label' => 'Hero title',
                    'type'  => 'text',
                    'default' => 'Passport Assistance',
                ],
                'hero.subtitle' => [
                    'label' => 'Hero subtitle',
                    'type'  => 'text',
                    'default' => 'Expert guidance through every step of the passport application and renewal process.',
                ],
                'hero.breadcrumb' => [
                    'label' => 'Breadcrumb label',
                    'type'  => 'text',
                    'hint'  => 'The last item in the "Home / Services / …" trail.',
                    'default' => 'Passport Assistance',
                ],
            ],
            'Main content' => [
                'intro.eyebrow' => [
                    'label' => 'Section label',
                    'type'  => 'text',
                    'default' => 'Passport Support',
                ],
                'intro.heading' => [
                    'label' => 'Section heading',
                    'type'  => 'text',
                    'default' => 'Hassle-Free Passport Services',
                ],
                'body' => [
                    'label' => 'Main content',
                    'type'  => 'rich',
                    'hint'  => 'The full body of the page. Use the &lt;/&gt; button to edit the HTML directly.',
                    'default' => <<<'BNSBLOCK'
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Applying for a passport can often be a time-consuming and complicated process. At BNS Consultancy, we provide comprehensive passport application assistance to make the process smooth and hassle-free. Whether you're applying for a new passport or renewing an existing one, our team is here to guide you through every step.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How We Help</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Document Checklist</strong> — We provide a detailed checklist of all required documents.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Form Filling Assistance</strong> — Our consultants help you accurately complete application forms.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Submission Support</strong> — We assist in submitting your application to the appropriate authorities.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Appointment Scheduling</strong> — We help schedule in-person appointments where required.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Tracking and Follow-Up</strong> — We monitor your application status and provide regular updates.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-star" style="color:var(--teal); margin-right:.5rem;"></i> Types of Passport Services</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-plus-circle" style="color:var(--teal);"></i> New Applications</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-sync" style="color:var(--teal);"></i> Renewals</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-exclamation-triangle" style="color:var(--teal);"></i> Lost / Stolen Replacement</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-child" style="color:var(--teal);"></i> Minor Applications</div>
        </div>
BNSBLOCK,
                ],
                'cta.primary' => [
                    'label' => 'Primary button label',
                    'type'  => 'text',
                    'default' => 'Get Started',
                ],
                'cta.whatsapp' => [
                    'label' => 'WhatsApp button label',
                    'type'  => 'text',
                    'default' => 'WhatsApp Us',
                ],
            ],
            'Enquiry form' => [
                'form.heading' => [
                    'label' => 'Enquiry form heading',
                    'type'  => 'text',
                    'default' => 'Passport Enquiry',
                ],
                'form.subject' => [
                    'label' => 'Enquiry email subject',
                    'type'  => 'text',
                    'hint'  => 'Shows up as the subject of the message you receive.',
                    'default' => 'Passport Assistance request',
                ],
                'form.message' => [
                    'label' => 'Enquiry default message',
                    'type'  => 'text',
                    'hint'  => 'Pre-filled in the visitor\'s message box.',
                    'default' => 'I am interested in Passport Assistance (New / Renewal / Replacement).',
                ],
            ],
        ],
    ],

    'airport-pickup' => [
        'label'  => 'Airport Pickup',
        'url'    => '/airport-pickup.php',
        'groups' => [
            'Hero' => [
                'hero.image' => [
                    'label' => 'Hero background image',
                    'type'  => 'image',
                    'hint'  => 'The large photo behind the page title.',
                    'default' => '/assets/images/services/airport-pickup.jpg',
                ],
                'hero.eyebrow' => [
                    'label' => 'Hero small label',
                    'type'  => 'text',
                    'hint'  => 'The little uppercase line above the title.',
                    'default' => 'Transport Services',
                ],
                'hero.title' => [
                    'label' => 'Hero title',
                    'type'  => 'text',
                    'default' => 'Airport Pickup & Transfer',
                ],
                'hero.subtitle' => [
                    'label' => 'Hero subtitle',
                    'type'  => 'text',
                    'default' => 'Reliable, professional airport pickup and transfer services across Ghana and beyond.',
                ],
                'hero.breadcrumb' => [
                    'label' => 'Breadcrumb label',
                    'type'  => 'text',
                    'hint'  => 'The last item in the "Home / Services / …" trail.',
                    'default' => 'Airport Pickup',
                ],
            ],
            'Main content' => [
                'intro.eyebrow' => [
                    'label' => 'Section label',
                    'type'  => 'text',
                    'default' => 'Airport Transfer',
                ],
                'intro.heading' => [
                    'label' => 'Section heading',
                    'type'  => 'text',
                    'default' => 'Safe & Reliable Airport Pickup',
                ],
                'body' => [
                    'label' => 'Main content',
                    'type'  => 'rich',
                    'hint'  => 'The full body of the page. Use the &lt;/&gt; button to edit the HTML directly.',
                    'default' => <<<'BNSBLOCK'
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Arriving at a new destination can be overwhelming, especially after a long flight. At BNS Consultancy, we offer reliable airport pickup services to ensure you have a stress-free start to your journey. Our professional drivers are ready to welcome you and take you to your destination in comfort and safety.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How It Works</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Booking</strong> — Schedule your airport pickup through our easy booking process. Provide us with your flight details, arrival time, and destination.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Confirmation</strong> — Once your booking is confirmed, you will receive a confirmation email with the driver's details and pick-up instructions.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Meet &amp; Greet</strong> — Our driver will be at the airport to meet you upon arrival.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Safe Transfer</strong> — Enjoy a comfortable and safe ride to your destination in a clean, well-maintained vehicle.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-star" style="color:var(--teal); margin-right:.5rem;"></i> Benefits</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-clock" style="color:var(--teal);"></i> Punctual &amp; Reliable</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-shield-alt" style="color:var(--teal);"></i> Comfort &amp; Safety</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-history" style="color:var(--teal);"></i> 24/7 Availability</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-hands-helping" style="color:var(--teal);"></i> Personalized Service</div>
        </div>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-map-marked-alt" style="color:var(--teal); margin-right:.5rem;"></i> Service Areas</h3>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:2rem;">Currently available in <strong>Accra (Kotoka International Airport)</strong> and <strong>Takoradi (Takoradi Airport)</strong>.</p>
BNSBLOCK,
                ],
                'cta.primary' => [
                    'label' => 'Primary button label',
                    'type'  => 'text',
                    'default' => 'Book Pickup',
                ],
                'cta.whatsapp' => [
                    'label' => 'WhatsApp button label',
                    'type'  => 'text',
                    'default' => 'WhatsApp Us',
                ],
            ],
            'Enquiry form' => [
                'form.heading' => [
                    'label' => 'Enquiry form heading',
                    'type'  => 'text',
                    'default' => 'Book Airport Pickup',
                ],
                'form.subject' => [
                    'label' => 'Enquiry email subject',
                    'type'  => 'text',
                    'hint'  => 'Shows up as the subject of the message you receive.',
                    'default' => 'Airport Pickup Booking',
                ],
                'form.message' => [
                    'label' => 'Enquiry default message',
                    'type'  => 'text',
                    'hint'  => 'Pre-filled in the visitor\'s message box.',
                    'default' => 'I would like to book an airport pickup. Flight details:',
                ],
            ],
        ],
    ],

    'hotel-reservation' => [
        'label'  => 'Hotel Reservation',
        'url'    => '/hotel-reservation.php',
        'groups' => [
            'Hero' => [
                'hero.image' => [
                    'label' => 'Hero background image',
                    'type'  => 'image',
                    'hint'  => 'The large photo behind the page title.',
                    'default' => '/assets/images/services/hotel-reservation.jpg',
                ],
                'hero.eyebrow' => [
                    'label' => 'Hero small label',
                    'type'  => 'text',
                    'hint'  => 'The little uppercase line above the title.',
                    'default' => 'Accommodation',
                ],
                'hero.title' => [
                    'label' => 'Hero title',
                    'type'  => 'text',
                    'default' => 'Hotel Reservation',
                ],
                'hero.subtitle' => [
                    'label' => 'Hero subtitle',
                    'type'  => 'text',
                    'default' => 'Comfortable and affordable hotel bookings tailored to your budget and preferences.',
                ],
                'hero.breadcrumb' => [
                    'label' => 'Breadcrumb label',
                    'type'  => 'text',
                    'hint'  => 'The last item in the "Home / Services / …" trail.',
                    'default' => 'Hotel Reservation',
                ],
            ],
            'Main content' => [
                'intro.eyebrow' => [
                    'label' => 'Section label',
                    'type'  => 'text',
                    'default' => 'Hotel Booking',
                ],
                'intro.heading' => [
                    'label' => 'Section heading',
                    'type'  => 'text',
                    'default' => 'Find Your Perfect Stay',
                ],
                'body' => [
                    'label' => 'Main content',
                    'type'  => 'rich',
                    'hint'  => 'The full body of the page. Use the &lt;/&gt; button to edit the HTML directly.',
                    'default' => <<<'BNSBLOCK'
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Booking a hotel can be challenging, especially when traveling to a new destination. At BNS Consultancy, we simplify the process by offering personalized hotel reservation services that cater to your needs and budget.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How It Works</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Consultation</strong> — Reach out with your travel dates, destination, and specific preferences.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Customized Options</strong> — We provide a curated list of hotels matching your needs, with photos, amenities, and reviews.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Booking Confirmation</strong> — We handle the booking and provide a confirmation for a seamless experience.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Pre-Arrival Support</strong> — We assist with special requests such as early check-in, transportation, or special arrangements.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-hotel" style="color:var(--teal); margin-right:.5rem;"></i> Types of Hotels We Offer</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-crown" style="color:var(--teal);"></i> Luxury Hotels</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-gem" style="color:var(--teal);"></i> Boutique Hotels</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-piggy-bank" style="color:var(--teal);"></i> Budget-Friendly Hotels</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-users" style="color:var(--teal);"></i> Family-Friendly Hotels</div>
        </div>
BNSBLOCK,
                ],
                'cta.primary' => [
                    'label' => 'Primary button label',
                    'type'  => 'text',
                    'default' => 'Book Hotel',
                ],
                'cta.whatsapp' => [
                    'label' => 'WhatsApp button label',
                    'type'  => 'text',
                    'default' => 'WhatsApp Us',
                ],
            ],
            'Enquiry form' => [
                'form.heading' => [
                    'label' => 'Enquiry form heading',
                    'type'  => 'text',
                    'default' => 'Hotel Booking Request',
                ],
                'form.subject' => [
                    'label' => 'Enquiry email subject',
                    'type'  => 'text',
                    'hint'  => 'Shows up as the subject of the message you receive.',
                    'default' => 'Hotel Booking Request',
                ],
                'form.message' => [
                    'label' => 'Enquiry default message',
                    'type'  => 'text',
                    'hint'  => 'Pre-filled in the visitor\'s message box.',
                    'default' => 'I am interested in hotel reservations. Details:',
                ],
            ],
        ],
    ],

    'job-recruitment' => [
        'label'  => 'Job Recruitment',
        'url'    => '/job-recruitment.php',
        'groups' => [
            'Hero' => [
                'hero.image' => [
                    'label' => 'Hero background image',
                    'type'  => 'image',
                    'hint'  => 'The large photo behind the page title.',
                    'default' => '/assets/images/services/job-recruitment.jpg',
                ],
                'hero.eyebrow' => [
                    'label' => 'Hero small label',
                    'type'  => 'text',
                    'hint'  => 'The little uppercase line above the title.',
                    'default' => 'Recruitment',
                ],
                'hero.title' => [
                    'label' => 'Hero title',
                    'type'  => 'text',
                    'default' => 'Job Recruitment',
                ],
                'hero.subtitle' => [
                    'label' => 'Hero subtitle',
                    'type'  => 'text',
                    'default' => 'Connecting talented professionals with outstanding employers both locally and internationally.',
                ],
                'hero.breadcrumb' => [
                    'label' => 'Breadcrumb label',
                    'type'  => 'text',
                    'hint'  => 'The last item in the "Home / Services / …" trail.',
                    'default' => 'Job Recruitment',
                ],
            ],
            'Main content' => [
                'intro.eyebrow' => [
                    'label' => 'Section label',
                    'type'  => 'text',
                    'default' => 'Career Solutions',
                ],
                'intro.heading' => [
                    'label' => 'Section heading',
                    'type'  => 'text',
                    'default' => 'Your Gateway to Global Employment',
                ],
                'body' => [
                    'label' => 'Main content',
                    'type'  => 'rich',
                    'hint'  => 'The full body of the page. Use the &lt;/&gt; button to edit the HTML directly.',
                    'default' => <<<'BNSBLOCK'
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Finding the right job can be challenging, especially when aiming for opportunities with foreign companies. At BNS Consultancy, we specialize in connecting qualified candidates with reputable recruiters and companies abroad.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How We Help</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Job Matching and Search Assistance</strong> — We assess your qualifications, skills, and career goals to match you with suitable job opportunities abroad.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>CV and Resume Optimization</strong> — Our experts help you create or enhance your CV to meet international standards.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Application and Submission Assistance</strong> — We guide you through the application process, including preparing cover letters.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Interview Preparation</strong> — We provide personalized interview coaching and tips.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Visa and Work Permit Guidance</strong> — If you secure a job offer, we assist with visa and work permit applications.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-briefcase" style="color:var(--teal); margin-right:.5rem;"></i> Types of Recruitment Services</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.6rem; margin-bottom:2rem;">
          <li><i class="fas fa-globe" style="color:var(--teal); margin-right:.5rem;"></i> <strong>1. International Job Search Assistance</strong> — IT, healthcare, engineering, and more.</li>
          <li><i class="fas fa-file-invoice" style="color:var(--teal); margin-right:.5rem;"></i> <strong>2. Resume and Cover Letter Writing</strong> — Tailored to your target global market.</li>
          <li><i class="fas fa-project-diagram" style="color:var(--teal); margin-right:.5rem;"></i> <strong>3. Application Process Management</strong> — From submission to scheduling interviews.</li>
          <li><i class="fas fa-comments" style="color:var(--teal); margin-right:.5rem;"></i> <strong>4. Interview Coaching</strong> — Mock interviews and detailed feedback.</li>
          <li><i class="fas fa-plane-departure" style="color:var(--teal); margin-right:.5rem;"></i> <strong>5. Post-Employment Support</strong> — Visa processing and settling abroad.</li>
        </ul>
BNSBLOCK,
                ],
                'cta.primary' => [
                    'label' => 'Primary button label',
                    'type'  => 'text',
                    'default' => 'Apply for Support',
                ],
                'cta.whatsapp' => [
                    'label' => 'WhatsApp button label',
                    'type'  => 'text',
                    'default' => 'WhatsApp Us',
                ],
            ],
            'Enquiry form' => [
                'form.heading' => [
                    'label' => 'Enquiry form heading',
                    'type'  => 'text',
                    'default' => 'Job Support Form',
                ],
                'form.subject' => [
                    'label' => 'Enquiry email subject',
                    'type'  => 'text',
                    'hint'  => 'Shows up as the subject of the message you receive.',
                    'default' => 'Job Recruitment Assistance request',
                ],
                'form.message' => [
                    'label' => 'Enquiry default message',
                    'type'  => 'text',
                    'hint'  => 'Pre-filled in the visitor\'s message box.',
                    'default' => 'I am interested in Job Recruitment Assistance. Target field:',
                ],
            ],
        ],
    ],

    'electrical-training' => [
        'label'  => 'Electrical Training',
        'url'    => '/electrical-training.php',
        'groups' => [
            'Hero' => [
                'hero.image' => [
                    'label' => 'Hero background image',
                    'type'  => 'image',
                    'hint'  => 'The large photo behind the page title.',
                    'default' => '/assets/images/services/electrical-training.jpg',
                ],
                'hero.eyebrow' => [
                    'label' => 'Hero small label',
                    'type'  => 'text',
                    'hint'  => 'The little uppercase line above the title.',
                    'default' => 'Training & Skills',
                ],
                'hero.title' => [
                    'label' => 'Hero title',
                    'type'  => 'text',
                    'default' => 'Electrical Training',
                ],
                'hero.subtitle' => [
                    'label' => 'Hero subtitle',
                    'type'  => 'text',
                    'default' => 'Professional electrical training programmes to empower your career in the trades.',
                ],
                'hero.breadcrumb' => [
                    'label' => 'Breadcrumb label',
                    'type'  => 'text',
                    'hint'  => 'The last item in the "Home / Services / …" trail.',
                    'default' => 'Electrical Training',
                ],
            ],
            'Main content' => [
                'intro.eyebrow' => [
                    'label' => 'Section label',
                    'type'  => 'text',
                    'default' => 'UK Compliance',
                ],
                'intro.heading' => [
                    'label' => 'Section heading',
                    'type'  => 'text',
                    'default' => 'Turyhoz Ltd & BNS Electrical Programme',
                ],
                'body' => [
                    'label' => 'Main content',
                    'type'  => 'rich',
                    'hint'  => 'The full body of the page. Use the &lt;/&gt; button to edit the HTML directly.',
                    'default' => <<<'BNSBLOCK'
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">In partnership with Turyhoz Ltd (UK), BNS Consultancy brings you a professional electrical training programme designed to equip you with the knowledge, compliance skills, and certification to work safely on domestic electrical projects in the UK.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-award" style="color:var(--teal); margin-right:.5rem;"></i> Comply, Certify, Excel</h3>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Turyhoz Ltd is renowned in the industry for delivering practical, compliance-focused electrical training. This programme equips electricians and career-changers with vital knowledge for Part P compliance, ensuring high standards and safety on domestic projects.</p>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-list-ul" style="color:var(--teal); margin-right:.5rem;"></i> Programme Highlights</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-stamp" style="color:var(--teal);"></i> Industry Certification</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-bolt" style="color:var(--teal);"></i> Part P Compliance Focus</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-tools" style="color:var(--teal);"></i> Hands-On Practical Training</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-calendar-check" style="color:var(--teal);"></i> Jan – Oct 2026 Intake</div>
        </div>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-book-open" style="color:var(--teal); margin-right:.5rem;"></i> What You Will Learn</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>1. Part P Regulation Overview</strong> — Grounding in UK Part P Building Regulations.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>2. Building Regulations Essentials</strong> — Navigating the wider UK framework.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>3. Safe Isolation Techniques</strong> — Procedures for isolating electrical circuits safely.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>4. Testing Procedures</strong> — Continuity, insulation resistance, and earth fault loop.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>5. Certification Pathways</strong> — Accessing Competent Person schemes in the UK.</li>
        </ul>
BNSBLOCK,
                ],
                'cta.primary' => [
                    'label' => 'Primary button label',
                    'type'  => 'text',
                    'default' => 'Enroll Now',
                ],
                'cta.whatsapp' => [
                    'label' => 'WhatsApp button label',
                    'type'  => 'text',
                    'default' => 'WhatsApp Us',
                ],
            ],
            'Enquiry form' => [
                'form.heading' => [
                    'label' => 'Enquiry form heading',
                    'type'  => 'text',
                    'default' => 'Course Enrollment',
                ],
                'form.subject' => [
                    'label' => 'Enquiry email subject',
                    'type'  => 'text',
                    'hint'  => 'Shows up as the subject of the message you receive.',
                    'default' => 'Electrical Training Course Enrollment',
                ],
                'form.message' => [
                    'label' => 'Enquiry default message',
                    'type'  => 'text',
                    'hint'  => 'Pre-filled in the visitor\'s message box.',
                    'default' => 'I am interested in enrolling in the UK Part P Electrical Training course.',
                ],
            ],
        ],
    ],

    'nurse-recruitment' => [
        'label'  => 'Nurse Recruitment',
        'url'    => '/nurse-recruitment.php',
        'groups' => [
            'Hero' => [
                'hero.image' => [
                    'label' => 'Hero background image',
                    'type'  => 'image',
                    'hint'  => 'The large photo behind the page title.',
                    'default' => '/assets/images/services/nurse-recruitment.jpg',
                ],
                'hero.eyebrow' => [
                    'label' => 'Hero small label',
                    'type'  => 'text',
                    'hint'  => 'The little uppercase line above the title.',
                    'default' => 'Healthcare Recruitment',
                ],
                'hero.title' => [
                    'label' => 'Hero title',
                    'type'  => 'text',
                    'default' => 'Nurse Recruitment',
                ],
                'hero.subtitle' => [
                    'label' => 'Hero subtitle',
                    'type'  => 'text',
                    'default' => 'Placing qualified nurses and healthcare professionals in leading hospitals worldwide.',
                ],
                'hero.breadcrumb' => [
                    'label' => 'Breadcrumb label',
                    'type'  => 'text',
                    'hint'  => 'The last item in the "Home / Services / …" trail.',
                    'default' => 'Nurse Recruitment',
                ],
            ],
            'Main content' => [
                'intro.eyebrow' => [
                    'label' => 'Section label',
                    'type'  => 'text',
                    'default' => 'UK Placements',
                ],
                'intro.heading' => [
                    'label' => 'Section heading',
                    'type'  => 'text',
                    'default' => 'UK NMC Registration & Employment Pathway',
                ],
                'body' => [
                    'label' => 'Main content',
                    'type'  => 'rich',
                    'hint'  => 'The full body of the page. Use the &lt;/&gt; button to edit the HTML directly.',
                    'default' => <<<'BNSBLOCK'
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Your gateway to a rewarding nursing career in the United Kingdom. BNS Consultancy guides you through every step, from UK NMC registration to job placement, so you can focus on what you do best: caring for patients.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-route" style="color:var(--teal); margin-right:.5rem;"></i> Your Path to Nursing in the UK</h3>
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Join our International Nurse Recruitment Programme to gain essential support for UK NMC registration. We assist with CBT preparation, OSCE readiness, English proficiency, document guidance, and clinical training, ensuring you're fully equipped to excel in the UK healthcare system.</p>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-briefcase-medical" style="color:var(--teal); margin-right:.5rem;"></i> What's Included</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-id-badge" style="color:var(--teal);"></i> NMC Registration Guidance</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-file-signature" style="color:var(--teal);"></i> CBT Prep &amp; Support</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-user-md" style="color:var(--teal);"></i> OSCE Prep &amp; Mock Tests</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-language" style="color:var(--teal);"></i> English Proficiency Training</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-file-alt" style="color:var(--teal);"></i> Document Verification</div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light); display:flex; align-items:center; gap:.5rem;"><i class="fas fa-hospital" style="color:var(--teal);"></i> Job Placement in UK</div>
        </div>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-info-circle" style="color:var(--teal); margin-right:.5rem;"></i> Everything You Need to Succeed</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>1. Comprehensive Support Services</strong> — End-to-end guidance from application to arrival.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>2. Structured Onboarding &amp; Learning</strong> — A personalised learning plan designed around your background.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>3. Practice Mock Assessments</strong> — Realistic CBT and OSCE mock tests that mirror actual exam conditions.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>4. Expert Coaching</strong> — One-on-one sessions with experienced UK healthcare professionals.</li>
          <li><i class="fas fa-check-circle" style="color:var(--teal); margin-right:.5rem;"></i> <strong>5. Job Placement Readiness</strong> — CV preparation, interview coaching, and direct NHS/private connections.</li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-route" style="color:var(--teal); margin-right:.5rem;"></i> Your Journey in 4 Steps</h3>
        <ol style="padding-left:1.25rem; display:flex; flex-direction:column; gap:.6rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><strong>Apply &amp; Assess</strong> — Submit your application and complete an initial skills assessment.</li>
          <li><strong>Enrol &amp; Train</strong> — Begin your training (CBT prep, OSCE practice, English modules).</li>
          <li><strong>Register with NMC</strong> — We guide you through UK NMC registration.</li>
          <li><strong>Get Placed in the UK</strong> — Connect with NHS and private healthcare employers.</li>
        </ol>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-user-check" style="color:var(--teal); margin-right:.5rem;"></i> Eligibility</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.5rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><i class="fas fa-user-nurse" style="color:var(--teal); margin-right:.5rem;"></i> Registered nurses with valid qualifications.</li>
          <li><i class="fas fa-user-nurse" style="color:var(--teal); margin-right:.5rem;"></i> Nurses targeting UK NMC registration for the first time.</li>
          <li><i class="fas fa-user-nurse" style="color:var(--teal); margin-right:.5rem;"></i> Nurses who haven't passed CBT or OSCE yet.</li>
          <li><i class="fas fa-user-nurse" style="color:var(--teal); margin-right:.5rem;"></i> Ghanaian and other West African nurses seeking UK placement.</li>
        </ul>
BNSBLOCK,
                ],
                'cta.primary' => [
                    'label' => 'Primary button label',
                    'type'  => 'text',
                    'default' => 'Apply for Placement',
                ],
                'cta.whatsapp' => [
                    'label' => 'WhatsApp button label',
                    'type'  => 'text',
                    'default' => 'WhatsApp Us',
                ],
            ],
            'Enquiry form' => [
                'form.heading' => [
                    'label' => 'Enquiry form heading',
                    'type'  => 'text',
                    'default' => 'Nurse Registration',
                ],
                'form.subject' => [
                    'label' => 'Enquiry email subject',
                    'type'  => 'text',
                    'hint'  => 'Shows up as the subject of the message you receive.',
                    'default' => 'Nurse Registration Program Enquiry',
                ],
                'form.message' => [
                    'label' => 'Enquiry default message',
                    'type'  => 'text',
                    'hint'  => 'Pre-filled in the visitor\'s message box.',
                    'default' => 'I am a registered nurse interested in the UK relocation program. Qualifications:',
                ],
            ],
        ],
    ],

    'package-collection' => [
        'label'  => 'Package Collection',
        'url'    => '/package-collection.php',
        'groups' => [
            'Hero' => [
                'hero.image' => [
                    'label' => 'Hero background image',
                    'type'  => 'image',
                    'hint'  => 'The large photo behind the page title.',
                    'default' => '/assets/images/services/package-collection.jpg',
                ],
                'hero.eyebrow' => [
                    'label' => 'Hero small label',
                    'type'  => 'text',
                    'hint'  => 'The little uppercase line above the title.',
                    'default' => 'Logistics',
                ],
                'hero.title' => [
                    'label' => 'Hero title',
                    'type'  => 'text',
                    'default' => 'Package Collection',
                ],
                'hero.subtitle' => [
                    'label' => 'Hero subtitle',
                    'type'  => 'text',
                    'default' => 'Safe, reliable package collection and delivery services within Ghana and internationally.',
                ],
                'hero.breadcrumb' => [
                    'label' => 'Breadcrumb label',
                    'type'  => 'text',
                    'hint'  => 'The last item in the "Home / Services / …" trail.',
                    'default' => 'Package Collection',
                ],
            ],
            'Main content' => [
                'intro.eyebrow' => [
                    'label' => 'Section label',
                    'type'  => 'text',
                    'default' => 'Package Storage',
                ],
                'intro.heading' => [
                    'label' => 'Section heading',
                    'type'  => 'text',
                    'default' => 'Secure Package Receipt & Safe Keeping',
                ],
                'body' => [
                    'label' => 'Main content',
                    'type'  => 'rich',
                    'hint'  => 'The full body of the page. Use the &lt;/&gt; button to edit the HTML directly.',
                    'default' => <<<'BNSBLOCK'
        <p style="color:var(--grey-text); line-height:1.8; margin-bottom:1.5rem;">Need someone to receive, store, or manage your packages while you're away? BNS Consultancy offers reliable and secure package collection and storage services. Whether you're receiving important documents, online purchases, or parcels from abroad, we make sure your items are safe and accessible when you need them.</p>
        
        <h3 style="margin-top:2rem; margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-tasks" style="color:var(--teal); margin-right:.5rem;"></i> How It Works</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.75rem; margin-bottom:2rem;">
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Assign a Delivery Address</strong> — Use our address as your shipping destination.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Package Collection</strong> — We receive packages on your behalf, sign for them if needed, and notify you instantly upon arrival.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Secure Storage</strong> — Your package is stored in a clean, safe, and monitored environment.</div></li>
          <li style="display:flex; gap:.75rem; align-items:start;"><span style="color:var(--teal);"><i class="fas fa-check-circle"></i></span> <div><strong>Pickup or Delivery Options</strong> — Collect your package in person or request local delivery.</div></li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-users" style="color:var(--teal); margin-right:.5rem;"></i> Who This Service Is For</h3>
        <ul style="list-style:none; padding-left:0; display:flex; flex-direction:column; gap:.6rem; margin-bottom:2rem; color:var(--grey-text); font-size:.9rem;">
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Travelers who can't receive packages while away</li>
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Students abroad who order items to Ghana</li>
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Online shoppers needing a secure delivery location</li>
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Businesses needing temporary storage for deliveries</li>
          <li><i class="fas fa-check" style="color:var(--teal); margin-right:.5rem;"></i> Ghanaians living abroad sending packages home</li>
        </ul>

        <h3 style="margin-bottom:1rem; font-family:var(--font-head); font-weight:700;"><i class="fas fa-question-circle" style="color:var(--teal); margin-right:.5rem;"></i> Frequently Asked Questions</h3>
        <div style="display:flex; flex-direction:column; gap:1rem; margin-bottom:2rem;">
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light);">
            <strong style="display:block; margin-bottom:.25rem; color:var(--navy);">How long can you store my package?</strong>
            <span style="font-size:.85rem; color:var(--grey-text);">We offer up to 30 days of free storage. Long-term storage options are available for a small fee.</span>
          </div>
          <div style="background:var(--white); padding:1rem; border-radius:var(--radius-md); border:1px solid var(--grey-light);">
            <strong style="display:block; margin-bottom:.25rem; color:var(--navy);">Can you forward my package to another location?</strong>
            <span style="font-size:.85rem; color:var(--grey-text);">Yes, we can deliver packages within Takoradi and Accra. Nationwide delivery can be arranged upon request.</span>
          </div>
        </div>
BNSBLOCK,
                ],
                'cta.primary' => [
                    'label' => 'Primary button label',
                    'type'  => 'text',
                    'default' => 'Book Storage',
                ],
                'cta.whatsapp' => [
                    'label' => 'WhatsApp button label',
                    'type'  => 'text',
                    'default' => 'WhatsApp Us',
                ],
            ],
            'Enquiry form' => [
                'form.heading' => [
                    'label' => 'Enquiry form heading',
                    'type'  => 'text',
                    'default' => 'Request Storage',
                ],
                'form.subject' => [
                    'label' => 'Enquiry email subject',
                    'type'  => 'text',
                    'hint'  => 'Shows up as the subject of the message you receive.',
                    'default' => 'Package Storage/Collection Request',
                ],
                'form.message' => [
                    'label' => 'Enquiry default message',
                    'type'  => 'text',
                    'hint'  => 'Pre-filled in the visitor\'s message box.',
                    'default' => 'I need help with package collection/storage. Details:',
                ],
            ],
        ],
    ],
    'about' => [
        'label'  => 'About Us',
        'url'    => '/about.php',
        'groups' => [
            'Hero' => [
                'hero.image'      => ['label' => 'Hero background image', 'type' => 'image', 'hint' => 'The large photo behind the page title.', 'default' => '/assets/images/services/about.jpg'],
                'hero.eyebrow'    => ['label' => 'Hero small label',      'type' => 'text',  'default' => 'Who We Are'],
                'hero.title'      => ['label' => 'Hero title',            'type' => 'text',  'default' => 'About BNS Consultancy'],
                'hero.subtitle'   => ['label' => 'Hero subtitle',         'type' => 'text',  'default' => 'Your trusted partner for seamless travel, visa, and business solutions.'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label',      'type' => 'text',  'default' => 'About Us'],
            ],
            'Our Story' => [
                'story.eyebrow' => ['label' => 'Section label',   'type' => 'text', 'default' => 'Our Story'],
                'story.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Building Bridges to the World'],
                'story.body'    => ['label' => 'Story text', 'type' => 'rich', 'hint' => 'The two paragraphs beside the stats.', 'default' => <<<'BNSBLOCK'
<p style="color:var(--grey-text);">BNS Consultancy is a premier travel and consultancy firm based in Takoradi, Ghana, with a presence in the United Kingdom. We were founded with a clear mission: to make international travel, visa processing, job opportunities, and business expansion accessible to every Ghanaian.</p>
<p style="color:var(--grey-text);">We offer a comprehensive suite of services — from visa applications and hotel bookings to nurse recruitment, electrical training, and business trips to Dubai and China. Our expert team brings years of experience, deep networks, and a personal touch to every client interaction.</p>
BNSBLOCK],
            ],
            'Statistics' => [
                'stats.1.value' => ['label' => 'Stat 1 — number', 'type' => 'text', 'default' => '500+'],
                'stats.1.label' => ['label' => 'Stat 1 — label',  'type' => 'text', 'default' => 'Happy Clients'],
                'stats.2.value' => ['label' => 'Stat 2 — number', 'type' => 'text', 'default' => '5+'],
                'stats.2.label' => ['label' => 'Stat 2 — label',  'type' => 'text', 'default' => 'Years Experience'],
                'stats.3.value' => ['label' => 'Stat 3 — number', 'type' => 'text', 'default' => '12+'],
                'stats.3.label' => ['label' => 'Stat 3 — label',  'type' => 'text', 'default' => 'Services Offered'],
                'stats.4.value' => ['label' => 'Stat 4 — number', 'type' => 'text', 'default' => '2'],
                'stats.4.label' => ['label' => 'Stat 4 — label',  'type' => 'text', 'default' => 'Countries (GH & UK)'],
            ],
            'Mission, Vision & Values' => [
                'mission.heading' => ['label' => 'Mission heading', 'type' => 'text', 'default' => 'Our Mission'],
                'mission.text'    => ['label' => 'Mission text',    'type' => 'text', 'default' => 'To provide transparent, reliable, and expert consultancy services that empower our clients to achieve their travel, employment, and business goals with confidence and ease.'],
                'vision.heading'  => ['label' => 'Vision heading',  'type' => 'text', 'default' => 'Our Vision'],
                'vision.text'     => ['label' => 'Vision text',     'type' => 'text', 'default' => 'To become the leading travel and consultancy firm in West Africa, recognized for excellence, integrity, and innovation in connecting people to global opportunities.'],
                'values.heading'  => ['label' => 'Values heading',  'type' => 'text', 'default' => 'Our Values'],
                'values.1'        => ['label' => 'Value 1', 'type' => 'text', 'default' => 'Integrity & Transparency'],
                'values.2'        => ['label' => 'Value 2', 'type' => 'text', 'default' => 'Client-First Approach'],
                'values.3'        => ['label' => 'Value 3', 'type' => 'text', 'default' => 'Excellence in Service Delivery'],
                'values.4'        => ['label' => 'Value 4', 'type' => 'text', 'default' => 'Innovation & Continuous Improvement'],
            ],
            'Team' => [
                'team.eyebrow'  => ['label' => 'Section label',   'type' => 'text', 'default' => 'Our People'],
                'team.heading'  => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Meet the Team'],
                'team.subtitle' => ['label' => 'Section subtitle','type' => 'text', 'default' => 'Dedicated professionals committed to making your global ambitions a reality.'],

                'team.1.photo' => ['label' => 'Member 1 — photo', 'type' => 'image', 'default' => '/assets/images/team/team_bright.jpg'],
                'team.1.name'  => ['label' => 'Member 1 — name',  'type' => 'text',  'default' => 'Rev. Bright Nana Nkrumah'],
                'team.1.role'  => ['label' => 'Member 1 — role',  'type' => 'text',  'default' => 'CEO'],
                'team.1.bio'   => ['label' => 'Member 1 — bio',   'type' => 'text',  'default' => 'Leading BNS Consultancy with a strategic vision for global opportunities.'],

                'team.2.photo' => ['label' => 'Member 2 — photo', 'type' => 'image', 'default' => '/assets/images/team/team_matthew.jpg'],
                'team.2.name'  => ['label' => 'Member 2 — name',  'type' => 'text',  'default' => 'Matthew Ananzo Quarm'],
                'team.2.role'  => ['label' => 'Member 2 — role',  'type' => 'text',  'default' => 'Travel Consultant'],
                'team.2.bio'   => ['label' => 'Member 2 — bio',   'type' => 'text',  'default' => 'Expert travel guidance, planning, and destination advisory.'],

                'team.3.photo' => ['label' => 'Member 3 — photo', 'type' => 'image', 'default' => '/assets/images/team/team_bismarck.jpg'],
                'team.3.name'  => ['label' => 'Member 3 — name',  'type' => 'text',  'default' => 'Bismarck Asare'],
                'team.3.role'  => ['label' => 'Member 3 — role',  'type' => 'text',  'default' => 'Customer Service'],
                'team.3.bio'   => ['label' => 'Member 3 — bio',   'type' => 'text',  'default' => 'Providing exceptional, warm support and client care.'],

                'team.4.photo' => ['label' => 'Member 4 — photo', 'type' => 'image', 'default' => '/assets/images/team/team_dennis_real.jpg'],
                'team.4.name'  => ['label' => 'Member 4 — name',  'type' => 'text',  'default' => 'Dennis Sarfo'],
                'team.4.role'  => ['label' => 'Member 4 — role',  'type' => 'text',  'default' => 'Customer Care Director'],
                'team.4.bio'   => ['label' => 'Member 4 — bio',   'type' => 'text',  'default' => 'Ensuring maximum client satisfaction across all travel programs.'],

                'team.5.photo' => ['label' => 'Member 5 — photo', 'type' => 'image', 'default' => '/assets/images/team/team_anita.jpg'],
                'team.5.name'  => ['label' => 'Member 5 — name',  'type' => 'text',  'default' => 'Ms. Anita Arloo'],
                'team.5.role'  => ['label' => 'Member 5 — role',  'type' => 'text',  'default' => 'Procurement Officer'],
                'team.5.bio'   => ['label' => 'Member 5 — bio',   'type' => 'text',  'default' => 'Managing procurement, partnerships, and operations.'],
            ],
        ],
    ],

    'services' => [
        'label'  => 'Services (listing)',
        'url'    => '/services.php',
        'groups' => [
            'Hero' => [
                'hero.image'      => ['label' => 'Hero background image', 'type' => 'image', 'default' => '/assets/images/services/services.jpg'],
                'hero.eyebrow'    => ['label' => 'Hero small label',      'type' => 'text',  'default' => 'What We Offer'],
                'hero.title'      => ['label' => 'Hero title',            'type' => 'text',  'default' => 'Our Services'],
                'hero.subtitle'   => ['label' => 'Hero subtitle',         'type' => 'text',  'default' => 'A full range of travel, recruitment, and training solutions for individuals and businesses.'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label',      'type' => 'text',  'default' => 'Services'],
            ],
            'Service cards' => [
                'card.1.name'  => ['label' => 'Card 1 — title', 'type' => 'text', 'default' => 'Visa Assistance'],
                'card.1.desc'  => ['label' => 'Card 1 — description', 'type' => 'text', 'default' => 'Expert support for tourist, business, student, and transit visa applications across multiple embassies.'],
                'card.2.name'  => ['label' => 'Card 2 — title', 'type' => 'text', 'default' => 'Airport Pickup'],
                'card.2.desc'  => ['label' => 'Card 2 — description', 'type' => 'text', 'default' => 'Reliable, on-time airport pickup services in Accra and Takoradi — 24 hours, 7 days.'],
                'card.3.name'  => ['label' => 'Card 3 — title', 'type' => 'text', 'default' => 'Car Rentals'],
                'card.3.desc'  => ['label' => 'Card 3 — description', 'type' => 'text', 'default' => 'A range of well-maintained vehicles for any trip — saloon cars, SUVs, minibuses, and more.'],
                'card.4.name'  => ['label' => 'Card 4 — title', 'type' => 'text', 'default' => 'Hotel Reservation'],
                'card.4.desc'  => ['label' => 'Card 4 — description', 'type' => 'text', 'default' => 'Personalized hotel booking — luxury, boutique, budget, and family-friendly options across Ghana and abroad.'],
                'card.5.name'  => ['label' => 'Card 5 — title', 'type' => 'text', 'default' => 'Tourism Packages'],
                'card.5.desc'  => ['label' => 'Card 5 — description', 'type' => 'text', 'default' => "Carefully curated packages exploring Ghana's most captivating destinations and landmarks."],
                'card.6.name'  => ['label' => 'Card 6 — title', 'type' => 'text', 'default' => 'Passport Assistance'],
                'card.6.desc'  => ['label' => 'Card 6 — description', 'type' => 'text', 'default' => 'Full support for new passport applications, renewals, and replacements — quick and stress-free.'],
                'card.7.name'  => ['label' => 'Card 7 — title', 'type' => 'text', 'default' => 'Job Recruitment'],
                'card.7.desc'  => ['label' => 'Card 7 — description', 'type' => 'text', 'default' => 'Connecting qualified Ghanaians with reputable international companies in IT, healthcare, engineering and more.'],
                'card.8.name'  => ['label' => 'Card 8 — title', 'type' => 'text', 'default' => 'Package Collection'],
                'card.8.desc'  => ['label' => 'Card 8 — description', 'type' => 'text', 'default' => 'Secure receipt and storage of packages shipped from abroad to Ghana — Accra and Takoradi.'],
                'card.9.name'  => ['label' => 'Card 9 — title', 'type' => 'text', 'default' => 'Nurse Recruitment'],
                'card.9.desc'  => ['label' => 'Card 9 — description', 'type' => 'text', 'default' => 'Your gateway to a nursing career in the UK — NMC registration, English tests, job placement and visa support.'],
                'card.10.name' => ['label' => 'Card 10 — title', 'type' => 'text', 'default' => 'Electrical Training'],
                'card.10.desc' => ['label' => 'Card 10 — description', 'type' => 'text', 'default' => 'UK Part P compliance training in partnership with Turyhoz Ltd — recognized qualifications for international careers.'],
                'card.11.name' => ['label' => 'Card 11 — title', 'type' => 'text', 'default' => 'Dubai Tour'],
                'card.11.desc' => ['label' => 'Card 11 — description', 'type' => 'text', 'default' => 'Experience the luxury, adventure, and vibrant culture of Dubai with our all-inclusive tour packages.'],
                'card.12.name' => ['label' => 'Card 12 — title', 'type' => 'text', 'default' => 'Business Trips'],
                'card.12.desc' => ['label' => 'Card 12 — description', 'type' => 'text', 'default' => 'Expand your business globally with our Dubai & China business trip packages — factory visits, trade connections.'],
            ],
        ],
    ],

    'terms' => [
        'label'  => 'Terms & Conditions',
        'url'    => '/terms.php',
        'groups' => [
            'Hero' => [
                'hero.eyebrow'    => ['label' => 'Hero small label', 'type' => 'text', 'default' => 'Legal'],
                'hero.title'      => ['label' => 'Hero title',       'type' => 'text', 'default' => 'Terms & Conditions'],
                'hero.subtitle'   => ['label' => 'Hero subtitle',    'type' => 'text', 'hint' => 'Shown after the automatic "Last updated" date.', 'default' => 'Please read these terms carefully before using our services.'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label', 'type' => 'text', 'default' => 'Terms & Conditions'],
            ],
            'Clauses' => [
                'clause.1.title' => ['label' => 'Clause 1 — heading', 'type' => 'text', 'hint' => 'Clear the heading to remove a clause from the page.', 'default' => 'Acceptance of Terms'],
                'clause.1.body'  => ['label' => 'Clause 1 — text', 'type' => 'rich', 'default' => 'By engaging any service offered by BNS Consultancy, you agree to be bound by these Terms and Conditions. If you do not agree, please do not use our services. BNS Consultancy reserves the right to update these terms at any time without prior notice.'],
                'clause.2.title' => ['label' => 'Clause 2 — heading', 'type' => 'text', 'default' => 'Services Provided'],
                'clause.2.body'  => ['label' => 'Clause 2 — text', 'type' => 'rich', 'default' => 'BNS Consultancy provides travel consultancy services including but not limited to: visa application assistance, airport pickup, car rentals, hotel reservations, tourism packages, passport assistance, job recruitment, package collection, nurse recruitment, and electrical training. All services are subject to availability and applicable fees.'],
                'clause.3.title' => ['label' => 'Clause 3 — heading', 'type' => 'text', 'default' => 'Client Responsibilities'],
                'clause.3.body'  => ['label' => 'Clause 3 — text', 'type' => 'rich', 'default' => 'Clients are responsible for providing accurate and complete information when applying for any service. BNS Consultancy shall not be liable for delays, rejections, or losses arising from incorrect or incomplete information provided by the client.'],
                'clause.4.title' => ['label' => 'Clause 4 — heading', 'type' => 'text', 'default' => 'Visa Applications'],
                'clause.4.body'  => ['label' => 'Clause 4 — text', 'type' => 'rich', 'default' => 'BNS Consultancy assists with the preparation and submission of visa applications. The final decision on any visa application rests solely with the relevant embassy or consulate. BNS Consultancy cannot guarantee visa approval and will not be held responsible for visa refusals.'],
                'clause.5.title' => ['label' => 'Clause 5 — heading', 'type' => 'text', 'default' => 'Fees & Payments'],
                'clause.5.body'  => ['label' => 'Clause 5 — text', 'type' => 'rich', 'default' => 'Service fees are communicated clearly before any commitment is made. Fees are non-refundable once processing has commenced, unless otherwise agreed in writing. All fees are subject to change without prior notice.'],
                'clause.6.title' => ['label' => 'Clause 6 — heading', 'type' => 'text', 'default' => 'Confidentiality'],
                'clause.6.body'  => ['label' => 'Clause 6 — text', 'type' => 'rich', 'default' => 'BNS Consultancy treats all client information as strictly confidential. We do not share personal data with third parties except where required for the delivery of services (e.g., embassy submissions, hotel bookings, airline ticketing).'],
                'clause.7.title' => ['label' => 'Clause 7 — heading', 'type' => 'text', 'default' => 'Limitation of Liability'],
                'clause.7.body'  => ['label' => 'Clause 7 — text', 'type' => 'rich', 'default' => 'BNS Consultancy shall not be liable for any direct, indirect, incidental, or consequential damages arising from the use of our services, including but not limited to: visa refusals, flight cancellations, hotel issues, or delays caused by third parties.'],
                'clause.8.title' => ['label' => 'Clause 8 — heading', 'type' => 'text', 'default' => 'Governing Law'],
                'clause.8.body'  => ['label' => 'Clause 8 — text', 'type' => 'rich', 'default' => 'These Terms and Conditions are governed by the laws of the Republic of Ghana. Any disputes arising from these terms shall be subject to the exclusive jurisdiction of the courts of Ghana.'],
                'clause.9.title' => ['label' => 'Clause 9 — heading', 'type' => 'text', 'default' => 'Contact Us'],
                'clause.9.body'  => ['label' => 'Clause 9 — text', 'type' => 'rich', 'default' => 'For questions regarding these Terms and Conditions, please contact us at: <strong>info@bnsconsultancy.com</strong> or call <strong>+233 244 135 696</strong>.'],
                'clause.10.title' => ['label' => 'Clause 10 — heading', 'type' => 'text', 'hint' => 'Spare slot — add a heading and text to publish another clause.', 'default' => ''],
                'clause.10.body'  => ['label' => 'Clause 10 — text', 'type' => 'rich', 'default' => ''],
                'clause.11.title' => ['label' => 'Clause 11 — heading', 'type' => 'text', 'hint' => 'Spare slot.', 'default' => ''],
                'clause.11.body'  => ['label' => 'Clause 11 — text', 'type' => 'rich', 'default' => ''],
                'clause.12.title' => ['label' => 'Clause 12 — heading', 'type' => 'text', 'hint' => 'Spare slot.', 'default' => ''],
                'clause.12.body'  => ['label' => 'Clause 12 — text', 'type' => 'rich', 'default' => ''],
            ],
        ],
    ],

    'faq' => [
        'label'  => 'FAQ',
        'url'    => '/faq.php',
        'groups' => [
            'Hero' => [
                'hero.eyebrow'    => ['label' => 'Hero small label', 'type' => 'text', 'default' => 'Help Centre'],
                'hero.title'      => ['label' => 'Hero title',       'type' => 'text', 'default' => 'Frequently Asked Questions'],
                'hero.subtitle'   => ['label' => 'Hero subtitle',    'type' => 'text', 'default' => 'Find quick answers to the most common questions about our services.'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label', 'type' => 'text', 'default' => 'FAQ'],
            ],
            'Section 1 — General Questions' => [
                'cat.1.title' => ['label' => 'Section heading', 'type' => 'text', 'hint' => 'Clear the heading to hide this whole section.', 'default' => 'General Questions'],
                'cat.1.q1.question' => [
                    'label' => 'Q1 — question',
                    'type'  => 'text',
                    'default' => 'What services does BNS Consultancy offer?',
                ],
                'cat.1.q1.answer' => [
                    'label' => 'Q1 — answer',
                    'type'  => 'rich',
                    'default' => 'We offer a range of travel-related services, including visa application assistance, car rentals, hotel reservations, airport pickups, and curated tourism packages focused on Ghana\'s top tourist sites.',
                ],
                'cat.1.q2.question' => [
                    'label' => 'Q2 — question',
                    'type'  => 'text',
                    'default' => 'How can I contact BNS Consultancy?',
                ],
                'cat.1.q2.answer' => [
                    'label' => 'Q2 — answer',
                    'type'  => 'rich',
                    'default' => 'You can reach us by phone at +233 244 135 696 (Ghana) or +44 743 522 1725 (UK), or email us at info@bnsconsultancy.com. Alternatively, fill out the contact form on our website.',
                ],
                'cat.1.q3.question' => [
                    'label' => 'Q3 — question',
                    'type'  => 'text',
                    'default' => 'What are your office hours?',
                ],
                'cat.1.q3.answer' => [
                    'label' => 'Q3 — answer',
                    'type'  => 'rich',
                    'default' => 'Monday to Friday, 8:00 AM – 6:00 PM, and Saturday from 9:00 AM – 2:00 PM. Closed on Sundays.',
                ],
                'cat.1.q4.question' => [
                    'label' => 'Q4 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.1.q4.answer' => [
                    'label' => 'Q4 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.1.q5.question' => [
                    'label' => 'Q5 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.1.q5.answer' => [
                    'label' => 'Q5 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.1.q6.question' => [
                    'label' => 'Q6 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.1.q6.answer' => [
                    'label' => 'Q6 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
            ],
            'Section 2 — Visa & Documentation' => [
                'cat.2.title' => ['label' => 'Section heading', 'type' => 'text', 'hint' => 'Clear the heading to hide this whole section.', 'default' => 'Visa & Documentation'],
                'cat.2.q1.question' => [
                    'label' => 'Q1 — question',
                    'type'  => 'text',
                    'default' => 'What types of visas can BNS Consultancy assist with?',
                ],
                'cat.2.q1.answer' => [
                    'label' => 'Q1 — answer',
                    'type'  => 'rich',
                    'default' => 'We provide assistance with various types of visas, including tourist, business, student, and transit visas for multiple countries.',
                ],
                'cat.2.q2.question' => [
                    'label' => 'Q2 — question',
                    'type'  => 'text',
                    'default' => 'How long does the visa application process take?',
                ],
                'cat.2.q2.answer' => [
                    'label' => 'Q2 — answer',
                    'type'  => 'rich',
                    'default' => 'The processing time depends on the country and visa type. We provide an estimated timeline during your consultation.',
                ],
                'cat.2.q3.question' => [
                    'label' => 'Q3 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.2.q3.answer' => [
                    'label' => 'Q3 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.2.q4.question' => [
                    'label' => 'Q4 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.2.q4.answer' => [
                    'label' => 'Q4 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.2.q5.question' => [
                    'label' => 'Q5 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.2.q5.answer' => [
                    'label' => 'Q5 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.2.q6.question' => [
                    'label' => 'Q6 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.2.q6.answer' => [
                    'label' => 'Q6 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
            ],
            'Section 3 — Car Rentals & Travel' => [
                'cat.3.title' => ['label' => 'Section heading', 'type' => 'text', 'hint' => 'Clear the heading to hide this whole section.', 'default' => 'Car Rentals & Travel'],
                'cat.3.q1.question' => [
                    'label' => 'Q1 — question',
                    'type'  => 'text',
                    'default' => 'What cars are available for rent?',
                ],
                'cat.3.q1.answer' => [
                    'label' => 'Q1 — answer',
                    'type'  => 'rich',
                    'default' => 'We currently offer Chevrolet Cruze, Honda CRV, Chevrolet Equinox, and Hyundai Accent. All vehicles are well-maintained and come with 24/7 customer support.',
                ],
                'cat.3.q2.question' => [
                    'label' => 'Q2 — question',
                    'type'  => 'text',
                    'default' => 'What is required to rent a car?',
                ],
                'cat.3.q2.answer' => [
                    'label' => 'Q2 — answer',
                    'type'  => 'rich',
                    'default' => 'You will need a valid driver\'s license, identification (passport or national ID), a guarantor, and a credit/debit card for payment.',
                ],
                'cat.3.q3.question' => [
                    'label' => 'Q3 — question',
                    'type'  => 'text',
                    'default' => 'Where is your airport pickup service available?',
                ],
                'cat.3.q3.answer' => [
                    'label' => 'Q3 — answer',
                    'type'  => 'rich',
                    'default' => 'Currently available in Accra (Kotoka International Airport) and Takoradi (Takoradi Airport).',
                ],
                'cat.3.q4.question' => [
                    'label' => 'Q4 — question',
                    'type'  => 'text',
                    'default' => 'Can I book an airport pickup in advance?',
                ],
                'cat.3.q4.answer' => [
                    'label' => 'Q4 — answer',
                    'type'  => 'rich',
                    'default' => 'Yes, we recommend booking in advance to ensure availability and a smooth experience upon arrival.',
                ],
                'cat.3.q5.question' => [
                    'label' => 'Q5 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.3.q5.answer' => [
                    'label' => 'Q5 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.3.q6.question' => [
                    'label' => 'Q6 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.3.q6.answer' => [
                    'label' => 'Q6 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
            ],
            'Section 4 — Hotel Reservations & Tourism' => [
                'cat.4.title' => ['label' => 'Section heading', 'type' => 'text', 'hint' => 'Clear the heading to hide this whole section.', 'default' => 'Hotel Reservations & Tourism'],
                'cat.4.q1.question' => [
                    'label' => 'Q1 — question',
                    'type'  => 'text',
                    'default' => 'Can I book a hotel for a group or event?',
                ],
                'cat.4.q1.answer' => [
                    'label' => 'Q1 — answer',
                    'type'  => 'rich',
                    'default' => 'Yes, we can arrange hotel bookings for groups or special events. Contact us with your requirements for a customized package.',
                ],
                'cat.4.q2.question' => [
                    'label' => 'Q2 — question',
                    'type'  => 'text',
                    'default' => 'Are there additional charges for booking a hotel through BNS Consultancy?',
                ],
                'cat.4.q2.answer' => [
                    'label' => 'Q2 — answer',
                    'type'  => 'rich',
                    'default' => 'No, there are no hidden charges. Our hotel booking service includes the best available rates and all associated fees.',
                ],
                'cat.4.q3.question' => [
                    'label' => 'Q3 — question',
                    'type'  => 'text',
                    'default' => 'What tourist sites are included in your packages?',
                ],
                'cat.4.q3.answer' => [
                    'label' => 'Q3 — answer',
                    'type'  => 'rich',
                    'default' => 'Our packages include top tourist sites in Ghana, such as Cape Coast Castle, Kakum National Park, Mole National Park, Wli Waterfalls, and more.',
                ],
                'cat.4.q4.question' => [
                    'label' => 'Q4 — question',
                    'type'  => 'text',
                    'default' => 'Can I customize a tourism package?',
                ],
                'cat.4.q4.answer' => [
                    'label' => 'Q4 — answer',
                    'type'  => 'rich',
                    'default' => 'Absolutely! Our tourism packages are flexible and can be customized to suit your interests, travel dates, and budget.',
                ],
                'cat.4.q5.question' => [
                    'label' => 'Q5 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.4.q5.answer' => [
                    'label' => 'Q5 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.4.q6.question' => [
                    'label' => 'Q6 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.4.q6.answer' => [
                    'label' => 'Q6 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
            ],
            'Section 5 (spare)' => [
                'cat.5.title' => ['label' => 'Section heading', 'type' => 'text', 'hint' => 'Spare section — add a heading and questions to publish it.', 'default' => ''],
                'cat.5.q1.question' => [
                    'label' => 'Q1 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.5.q1.answer' => [
                    'label' => 'Q1 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.5.q2.question' => [
                    'label' => 'Q2 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.5.q2.answer' => [
                    'label' => 'Q2 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.5.q3.question' => [
                    'label' => 'Q3 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.5.q3.answer' => [
                    'label' => 'Q3 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.5.q4.question' => [
                    'label' => 'Q4 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.5.q4.answer' => [
                    'label' => 'Q4 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.5.q5.question' => [
                    'label' => 'Q5 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.5.q5.answer' => [
                    'label' => 'Q5 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
                'cat.5.q6.question' => [
                    'label' => 'Q6 — question',
                    'type'  => 'text',
                    'hint'  => 'Spare slot — leave blank to skip.',
                    'default' => '',
                ],
                'cat.5.q6.answer' => [
                    'label' => 'Q6 — answer',
                    'type'  => 'rich',
                    'default' => '',
                ],
            ],
            'Closing box' => [
                'cta.heading' => ['label' => 'Heading',         'type' => 'text', 'default' => 'Still have questions?'],
                'cta.text'    => ['label' => 'Text',            'type' => 'text', 'default' => 'Our team is happy to answer any questions you have. Reach out directly.'],
                'cta.primary' => ['label' => 'Button label',    'type' => 'text', 'default' => 'Contact Us'],
                'cta.whatsapp'=> ['label' => 'WhatsApp button', 'type' => 'text', 'default' => 'WhatsApp'],
            ],
        ],
    ],

    'contact' => [
        'label'  => 'Contact Us',
        'url'    => '/contact.php',
        'groups' => [
            'Hero' => [
                'hero.image'      => ['label' => 'Hero background image', 'type' => 'image', 'default' => '/assets/images/services/contact.jpg'],
                'hero.eyebrow'    => ['label' => 'Hero small label',      'type' => 'text',  'default' => 'Get In Touch'],
                'hero.title'      => ['label' => 'Hero title',            'type' => 'text',  'default' => 'Contact Us'],
                'hero.subtitle'   => ['label' => 'Hero subtitle',         'type' => 'text',  'default' => 'Have questions? Our team is ready to help you navigate your next journey.'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label',      'type' => 'text',  'default' => 'Contact'],
            ],
            'Details column' => [
                'intro.eyebrow' => ['label' => 'Section label',   'type' => 'text', 'default' => 'Our Details'],
                'intro.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => "We'd Love to Hear From You"],
                'intro.text'    => ['label' => 'Intro paragraph', 'type' => 'text', 'default' => 'Reach out through any of the channels below or fill in the form. We respond to all enquiries within 24 hours.'],
                'info.address_label'  => ['label' => 'Label — address',   'type' => 'text', 'hint' => 'The address, phone numbers and email themselves come from Site Settings.', 'default' => 'Office Address'],
                'info.phone_gh_label' => ['label' => 'Label — Ghana phone', 'type' => 'text', 'default' => 'Ghana Phone'],
                'info.phone_uk_label' => ['label' => 'Label — UK phone',  'type' => 'text', 'default' => 'UK Phone'],
                'info.email_label'    => ['label' => 'Label — email',     'type' => 'text', 'default' => 'Email'],
                'info.hours_label'    => ['label' => 'Label — hours',     'type' => 'text', 'default' => 'Working Hours'],
                'info.hours_value'    => ['label' => 'Opening hours',     'type' => 'text', 'default' => 'Mon – Sat: 8:00 AM – 6:00 PM GMT'],
                'cta.whatsapp' => ['label' => 'WhatsApp button label', 'type' => 'text', 'default' => 'WhatsApp'],
                'cta.call'     => ['label' => 'Call button label',     'type' => 'text', 'default' => 'Call Now'],
            ],
            'Contact form' => [
                'form.heading'      => ['label' => 'Form heading',        'type' => 'text', 'default' => 'Send Us a Message'],
                'form.button'       => ['label' => 'Submit button label', 'type' => 'text', 'default' => 'Send Message'],
                'form.success_title'=> ['label' => 'Success — bold text', 'type' => 'text', 'default' => 'Message sent!'],
                'form.success_text' => ['label' => 'Success — message',   'type' => 'text', 'default' => 'We will get back to you within 24 hours.'],
            ],
        ],
    ],

    'home' => [
        'label'  => 'Home page',
        'url'    => '/',
        'groups' => [
            'Hero' => [
                'hero.badge' => ['label' => 'Badge text', 'type' => 'text', 'default' => 'Ghana\'s Premier Travel Consultancy'],
                'hero.title' => ['label' => 'Headline', 'type' => 'rich', 'hint' => 'The word inside the highlight keeps its teal colour — edit the HTML with the </> button to move it.', 'default' => 'Your Gateway to <span>Seamless</span> Global Travel & Opportunities'],
                'hero.subtitle' => ['label' => 'Sub-headline', 'type' => 'text', 'default' => 'From visa applications to luxury hotel bookings, car rentals, job recruitment, and business trips — BNS Consultancy is your all-in-one partner for international success.'],
                'hero.cta1' => ['label' => 'First button', 'type' => 'text', 'default' => 'Explore Services'],
                'hero.cta2' => ['label' => 'Second button', 'type' => 'text', 'default' => 'Free Consultation'],
                'hero.stat.1.value' => ['label' => 'Stat 1 — number', 'type' => 'text', 'default' => '5'],
                'hero.stat.1.plus' => ['label' => 'Stat 1 — suffix', 'type' => 'text', 'hint' => 'Usually "+" or blank.', 'default' => '+'],
                'hero.stat.1.label' => ['label' => 'Stat 1 — label', 'type' => 'text', 'default' => 'Years Experience'],
                'hero.stat.2.value' => ['label' => 'Stat 2 — number', 'type' => 'text', 'default' => '500'],
                'hero.stat.2.plus' => ['label' => 'Stat 2 — suffix', 'type' => 'text', 'default' => '+'],
                'hero.stat.2.label' => ['label' => 'Stat 2 — label', 'type' => 'text', 'default' => 'Happy Clients'],
                'hero.stat.3.value' => ['label' => 'Stat 3 — number', 'type' => 'text', 'default' => '12'],
                'hero.stat.3.plus' => ['label' => 'Stat 3 — suffix', 'type' => 'text', 'default' => '+'],
                'hero.stat.3.label' => ['label' => 'Stat 3 — label', 'type' => 'text', 'default' => 'Services Offered'],
                'hero.stat.4.value' => ['label' => 'Stat 4 — number', 'type' => 'text', 'default' => '2'],
                'hero.stat.4.plus' => ['label' => 'Stat 4 — suffix', 'type' => 'text', 'default' => ''],
                'hero.stat.4.label' => ['label' => 'Stat 4 — label', 'type' => 'text', 'default' => 'Countries Served'],
            ],
            'Feature strip' => [
                'feature.1.title' => ['label' => 'Feature 1 — title', 'type' => 'text', 'default' => 'Trusted & Reliable'],
                'feature.1.sub' => ['label' => 'Feature 1 — subtitle', 'type' => 'text', 'default' => 'Verified consultancy services'],
                'feature.2.title' => ['label' => 'Feature 2 — title', 'type' => 'text', 'default' => 'Fast Processing'],
                'feature.2.sub' => ['label' => 'Feature 2 — subtitle', 'type' => 'text', 'default' => 'Quick visa & travel solutions'],
                'feature.3.title' => ['label' => 'Feature 3 — title', 'type' => 'text', 'default' => 'Global Reach'],
                'feature.3.sub' => ['label' => 'Feature 3 — subtitle', 'type' => 'text', 'default' => 'Ghana, UK & beyond'],
                'feature.4.title' => ['label' => 'Feature 4 — title', 'type' => 'text', 'default' => '24/7 Support'],
                'feature.4.sub' => ['label' => 'Feature 4 — subtitle', 'type' => 'text', 'default' => 'Always here when you need us'],
            ],
            'Services section' => [
                'services.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'What We Offer'],
                'services.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Our Core Services'],
                'services.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'Comprehensive travel, recruitment, and training solutions tailored for individuals and businesses.'],
                'services.button' => ['label' => 'Button label', 'type' => 'text', 'default' => 'View All Services'],
                'service.1.name' => ['label' => 'Card 1 — title', 'type' => 'text', 'default' => 'Visa Assistance'],
                'service.1.desc' => ['label' => 'Card 1 — description', 'type' => 'text', 'default' => 'Expert support for tourist, business, and student visa applications.'],
                'service.2.name' => ['label' => 'Card 2 — title', 'type' => 'text', 'default' => 'Airport Pickup'],
                'service.2.desc' => ['label' => 'Card 2 — description', 'type' => 'text', 'default' => 'Professional and reliable airport pickup services 24/7.'],
                'service.3.name' => ['label' => 'Card 3 — title', 'type' => 'text', 'default' => 'Car Rentals'],
                'service.3.desc' => ['label' => 'Card 3 — description', 'type' => 'text', 'default' => 'Well-maintained vehicles for any occasion or duration.'],
                'service.4.name' => ['label' => 'Card 4 — title', 'type' => 'text', 'default' => 'Hotel Reservation'],
                'service.4.desc' => ['label' => 'Card 4 — description', 'type' => 'text', 'default' => 'From budget to luxury, we find your perfect accommodation.'],
                'service.5.name' => ['label' => 'Card 5 — title', 'type' => 'text', 'default' => 'Tourism Packages'],
                'service.5.desc' => ['label' => 'Card 5 — description', 'type' => 'text', 'default' => 'Curated packages exploring Ghana\'s most beautiful destinations.'],
                'service.6.name' => ['label' => 'Card 6 — title', 'type' => 'text', 'default' => 'Passport Assistance'],
                'service.6.desc' => ['label' => 'Card 6 — description', 'type' => 'text', 'default' => 'New passports, renewals and replacement support made easy.'],
                'service.7.name' => ['label' => 'Card 7 — title', 'type' => 'text', 'default' => 'Job Recruitment'],
                'service.7.desc' => ['label' => 'Card 7 — description', 'type' => 'text', 'default' => 'Connecting skilled Ghanaians with international opportunities.'],
                'service.8.name' => ['label' => 'Card 8 — title', 'type' => 'text', 'default' => 'Package Collection'],
                'service.8.desc' => ['label' => 'Card 8 — description', 'type' => 'text', 'default' => 'Safe and secure package receipt and storage in Ghana.'],
                'service.9.name' => ['label' => 'Card 9 — title', 'type' => 'text', 'default' => 'Nurse Recruitment'],
                'service.9.desc' => ['label' => 'Card 9 — description', 'type' => 'text', 'default' => 'Your gateway to a nursing career in the UK.'],
                'service.10.name' => ['label' => 'Card 10 — title', 'type' => 'text', 'default' => 'Electrical Training'],
                'service.10.desc' => ['label' => 'Card 10 — description', 'type' => 'text', 'default' => 'UK-recognized Part P electrical training with Turyhoz Ltd.'],
                'service.11.name' => ['label' => 'Card 11 — title', 'type' => 'text', 'default' => 'Dubai Tour'],
                'service.11.desc' => ['label' => 'Card 11 — description', 'type' => 'text', 'default' => 'Experience the luxury and culture of Dubai.'],
                'service.12.name' => ['label' => 'Card 12 — title', 'type' => 'text', 'default' => 'Business Trip'],
                'service.12.desc' => ['label' => 'Card 12 — description', 'type' => 'text', 'default' => 'Expand your business globally with our Dubai & China packages.'],
                'service.13.name' => ['label' => 'Card 13 — title', 'type' => 'text', 'default' => 'Buy a Car'],
                'service.13.desc' => ['label' => 'Card 13 — description', 'type' => 'text', 'default' => 'Order any car — new or used. We source, import and deliver across Ghana.'],
            ],
            'Featured packages' => [
                'packages.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'Featured Packages'],
                'packages.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Top Travel Packages'],
                'packages.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'Explore our most popular curated travel experiences.'],
                'package.1.badge' => ['label' => 'Package 1 — badge', 'type' => 'text', 'default' => 'Most Popular'],
                'package.1.image' => ['label' => 'Package 1 — image', 'type' => 'image', 'default' => '/assets/images/services/dubai-tour.jpg'],
                'package.1.title' => ['label' => 'Package 1 — title', 'type' => 'text', 'default' => 'Dubai Tour Package'],
                'package.1.text' => ['label' => 'Package 1 — text', 'type' => 'text', 'default' => 'Experience the glamour and grandeur of Dubai — luxury hotels, desert safaris, shopping, and more in a meticulously planned package.'],
                'package.1.button' => ['label' => 'Package 1 — button', 'type' => 'text', 'default' => 'Apply Now'],
                'package.2.badge' => ['label' => 'Package 2 — badge', 'type' => 'text', 'default' => 'Business'],
                'package.2.image' => ['label' => 'Package 2 — image', 'type' => 'image', 'default' => '/assets/images/services/business-trip.jpg'],
                'package.2.title' => ['label' => 'Package 2 — title', 'type' => 'text', 'default' => 'China Business Trip'],
                'package.2.text' => ['label' => 'Package 2 — text', 'type' => 'text', 'default' => 'Connect with world-class factories, discover profitable products, and learn international trade secrets in this transformative business trip to China.'],
                'package.2.button' => ['label' => 'Package 2 — button', 'type' => 'text', 'default' => 'Apply Now'],
            ],
            'Buy a car banner' => [
                'carbanner.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'New Service'],
                'carbanner.heading' => ['label' => 'Heading', 'type' => 'rich', 'hint' => 'The teal words are inside a span — use the </> button to change which words are highlighted.', 'default' => 'Want to <span style="color:var(--teal);">Buy a Car?</span><br>Order Any Car At All.'],
                'carbanner.text' => ['label' => 'Paragraph', 'type' => 'text', 'default' => 'Absolutely any make, model, or year—if the vehicle exists, we can source it locally or import it, handle all documentation, and deliver it straight to your door in Ghana.'],
                'carbanner.point.1' => ['label' => 'Bullet 1', 'type' => 'text', 'default' => 'Any car at all — brand new or pre-owned'],
                'carbanner.point.2' => ['label' => 'Bullet 2', 'type' => 'text', 'default' => 'Sourced globally (USA, Europe, UAE, Japan)'],
                'carbanner.point.3' => ['label' => 'Bullet 3', 'type' => 'text', 'default' => 'Customs clearance & paperwork fully sorted'],
                'carbanner.point.4' => ['label' => 'Bullet 4', 'type' => 'text', 'default' => 'Delivered anywhere across Ghana'],
                'carbanner.button' => ['label' => 'Button label', 'type' => 'text', 'default' => 'Order a Car Now'],
                'carbanner.car.1.image' => ['label' => 'Photo 1 — image', 'type' => 'image', 'default' => '/assets/images/cars/chevrolet-cruze.jpg'],
                'carbanner.car.1.name' => ['label' => 'Photo 1 — name', 'type' => 'text', 'default' => 'Chevrolet Cruze'],
                'carbanner.car.1.type' => ['label' => 'Photo 1 — type', 'type' => 'text', 'default' => 'Saloon'],
                'carbanner.car.2.image' => ['label' => 'Photo 2 — image', 'type' => 'image', 'default' => '/assets/images/cars/honda-crv.jpg'],
                'carbanner.car.2.name' => ['label' => 'Photo 2 — name', 'type' => 'text', 'default' => 'Honda CR-V'],
                'carbanner.car.2.type' => ['label' => 'Photo 2 — type', 'type' => 'text', 'default' => 'SUV'],
                'carbanner.car.3.image' => ['label' => 'Photo 3 — image', 'type' => 'image', 'default' => '/assets/images/cars/chevrolet-equinox.webp'],
                'carbanner.car.3.name' => ['label' => 'Photo 3 — name', 'type' => 'text', 'default' => 'Chevrolet Equinox'],
                'carbanner.car.3.type' => ['label' => 'Photo 3 — type', 'type' => 'text', 'default' => 'SUV'],
                'carbanner.car.4.image' => ['label' => 'Photo 4 — image', 'type' => 'image', 'default' => '/assets/images/cars/hyundai-accent.avif'],
                'carbanner.car.4.name' => ['label' => 'Photo 4 — name', 'type' => 'text', 'default' => 'Hyundai Accent'],
                'carbanner.car.4.type' => ['label' => 'Photo 4 — type', 'type' => 'text', 'default' => 'Economy'],
            ],
            'Why choose us' => [
                'why.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'Why BNS?'],
                'why.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Why Choose BNS Consultancy?'],
                'why.text' => ['label' => 'Paragraph', 'type' => 'text', 'default' => 'We\'re not just a travel agency — we\'re your strategic partner. With deep expertise, personal attention, and a commitment to your success, we make every journey smooth and memorable.'],
                'why.1.title' => ['label' => 'Point 1 — title', 'type' => 'text', 'default' => 'Expert Guidance'],
                'why.1.desc' => ['label' => 'Point 1 — text', 'type' => 'text', 'default' => 'Our team has deep knowledge of visa requirements, immigration laws, and travel logistics.'],
                'why.2.title' => ['label' => 'Point 2 — title', 'type' => 'text', 'default' => 'End-to-End Support'],
                'why.2.desc' => ['label' => 'Point 2 — text', 'type' => 'text', 'default' => 'From application to arrival — we handle every detail so you don\'t have to.'],
                'why.3.title' => ['label' => 'Point 3 — title', 'type' => 'text', 'default' => 'Personalized Service'],
                'why.3.desc' => ['label' => 'Point 3 — text', 'type' => 'text', 'default' => 'Each client gets dedicated attention and a customized solution.'],
                'why.4.title' => ['label' => 'Point 4 — title', 'type' => 'text', 'default' => 'Transparent Pricing'],
                'why.4.desc' => ['label' => 'Point 4 — text', 'type' => 'text', 'default' => 'No hidden fees — honest, upfront pricing on all our services.'],
                'why.button' => ['label' => 'Button label', 'type' => 'text', 'default' => 'Learn More About Us'],
                'why.fact.1' => ['label' => 'Badge 1', 'type' => 'text', 'default' => 'Ghanaian & UK Based'],
                'why.fact.2' => ['label' => 'Badge 2', 'type' => 'text', 'default' => 'All Visa Types'],
                'why.fact.3' => ['label' => 'Badge 3', 'type' => 'text', 'default' => 'Fast Processing'],
                'why.fact.4' => ['label' => 'Badge 4', 'type' => 'text', 'default' => 'WhatsApp Support'],
                'why.fact.5' => ['label' => 'Badge 5', 'type' => 'text', 'default' => 'Certified Team'],
                'why.fact.6' => ['label' => 'Badge 6', 'type' => 'text', 'default' => 'Data Privacy'],
            ],
            'Testimonials' => [
                'testimonials.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'Client Reviews'],
                'testimonials.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'What Our Clients Say'],
                'testimonial.1.name' => ['label' => 'Review 1 — name', 'type' => 'text', 'hint' => 'Clear the name to hide this review.', 'default' => 'Kwame Asante'],
                'testimonial.1.initials' => ['label' => 'Review 1 — initials', 'type' => 'text', 'default' => 'KA'],
                'testimonial.1.role' => ['label' => 'Review 1 — role', 'type' => 'text', 'default' => 'Business Traveler'],
                'testimonial.1.rating' => ['label' => 'Review 1 — stars', 'type' => 'text', 'hint' => 'A number from 1 to 5.', 'default' => '5'],
                'testimonial.1.text' => ['label' => 'Review 1 — quote', 'type' => 'text', 'default' => 'BNS Consultancy made my Dubai business trip seamless! From visa to hotel, everything was perfectly arranged. Highly recommend!'],
                'testimonial.2.name' => ['label' => 'Review 2 — name', 'type' => 'text', 'default' => 'Abena Agyemang'],
                'testimonial.2.initials' => ['label' => 'Review 2 — initials', 'type' => 'text', 'default' => 'AA'],
                'testimonial.2.role' => ['label' => 'Review 2 — role', 'type' => 'text', 'default' => 'Nurse Recruit'],
                'testimonial.2.rating' => ['label' => 'Review 2 — stars', 'type' => 'text', 'default' => '5'],
                'testimonial.2.text' => ['label' => 'Review 2 — quote', 'type' => 'text', 'default' => 'The UK nurse recruitment programme changed my life. BNS guided me through every step — from NMC registration to job offer. Forever grateful.'],
                'testimonial.3.name' => ['label' => 'Review 3 — name', 'type' => 'text', 'default' => 'Benjamin Adu'],
                'testimonial.3.initials' => ['label' => 'Review 3 — initials', 'type' => 'text', 'default' => 'BA'],
                'testimonial.3.role' => ['label' => 'Review 3 — role', 'type' => 'text', 'default' => 'Tourist'],
                'testimonial.3.rating' => ['label' => 'Review 3 — stars', 'type' => 'text', 'default' => '5'],
                'testimonial.3.text' => ['label' => 'Review 3 — quote', 'type' => 'text', 'default' => 'Rented a car and booked a hotel through BNS. The whole process was smooth, transparent, and hassle-free. Great team!'],
                'testimonial.4.name' => ['label' => 'Review 4 — name', 'type' => 'text', 'hint' => 'Spare slot — add a name to publish another review.', 'default' => ''],
                'testimonial.4.initials' => ['label' => 'Review 4 — initials', 'type' => 'text', 'default' => ''],
                'testimonial.4.role' => ['label' => 'Review 4 — role', 'type' => 'text', 'default' => ''],
                'testimonial.4.rating' => ['label' => 'Review 4 — stars', 'type' => 'text', 'default' => '5'],
                'testimonial.4.text' => ['label' => 'Review 4 — quote', 'type' => 'text', 'default' => ''],
                'testimonial.5.name' => ['label' => 'Review 5 — name', 'type' => 'text', 'hint' => 'Spare slot — add a name to publish another review.', 'default' => ''],
                'testimonial.5.initials' => ['label' => 'Review 5 — initials', 'type' => 'text', 'default' => ''],
                'testimonial.5.role' => ['label' => 'Review 5 — role', 'type' => 'text', 'default' => ''],
                'testimonial.5.rating' => ['label' => 'Review 5 — stars', 'type' => 'text', 'default' => '5'],
                'testimonial.5.text' => ['label' => 'Review 5 — quote', 'type' => 'text', 'default' => ''],
                'testimonial.6.name' => ['label' => 'Review 6 — name', 'type' => 'text', 'hint' => 'Spare slot — add a name to publish another review.', 'default' => ''],
                'testimonial.6.initials' => ['label' => 'Review 6 — initials', 'type' => 'text', 'default' => ''],
                'testimonial.6.role' => ['label' => 'Review 6 — role', 'type' => 'text', 'default' => ''],
                'testimonial.6.rating' => ['label' => 'Review 6 — stars', 'type' => 'text', 'default' => '5'],
                'testimonial.6.text' => ['label' => 'Review 6 — quote', 'type' => 'text', 'default' => ''],
            ],
            'Blog & contact strip' => [
                'blog.eyebrow' => ['label' => 'Blog section label', 'type' => 'text', 'default' => 'Our Blog'],
                'blog.heading' => ['label' => 'Blog section heading', 'type' => 'text', 'default' => 'Latest News & Updates'],
                'blog.button' => ['label' => 'Blog button label', 'type' => 'text', 'default' => 'View All'],
                'strip.phone_gh_label' => ['label' => 'Strip — Ghana phone label', 'type' => 'text', 'hint' => 'The numbers themselves come from Site Settings.', 'default' => 'Phone (Ghana)'],
                'strip.phone_uk_label' => ['label' => 'Strip — UK phone label', 'type' => 'text', 'default' => 'Phone (UK)'],
                'strip.address_label' => ['label' => 'Strip — address label', 'type' => 'text', 'default' => 'Office Location'],
            ],
        ],
    ],

    'dubai-tour' => [
        'label'  => 'Dubai Tour',
        'url'    => '/dubai-tour.php',
        'groups' => [
            'Hero' => [
                'hero.title'    => ['label' => 'Headline', 'type' => 'rich', 'hint' => 'The gradient words sit inside a span — use the &lt;/&gt; button to change which words are highlighted.', 'default' => 'Dubai Tour <span style="background:linear-gradient(to right, var(--teal-light), var(--teal));-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Package Details</span>'],
                'hero.subtitle' => ['label' => 'Sub-headline', 'type' => 'text', 'default' => 'Experience the futuristic skyline, world-class entertainment, and luxury shopping of Dubai. Review the requirements and submit your application below.'],
            ],
            'Package details' => [
                'pkg.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Package Inclusions & Requirements'],
                'pkg.text'    => ['label' => 'Intro paragraph', 'type' => 'text', 'default' => 'Our comprehensive package ensures a hassle-free journey from start to finish. We handle visa processing, flights, hotel reservations, and select tours to make your Dubai experience unforgettable.'],
                'inc.1'  => ['label' => 'Inclusion 1', 'type' => 'text', 'hint' => 'Clear an inclusion to remove it from the list.', 'default' => 'UAE Tourist Visa (30 Days)'],
                'inc.2'  => ['label' => 'Inclusion 2', 'type' => 'text', 'default' => 'Return Flight Ticket (Accra - Dubai - Accra)'],
                'inc.3'  => ['label' => 'Inclusion 3', 'type' => 'text', 'default' => '4-Star Hotel Accommodation (5 Nights)'],
                'inc.4'  => ['label' => 'Inclusion 4', 'type' => 'text', 'default' => 'Daily Buffet Breakfast'],
                'inc.5'  => ['label' => 'Inclusion 5', 'type' => 'text', 'default' => 'Desert Safari with BBQ Dinner'],
                'inc.6'  => ['label' => 'Inclusion 6', 'type' => 'text', 'default' => 'Dubai Marina Dhow Cruise with Dinner'],
                'inc.7'  => ['label' => 'Inclusion 7', 'type' => 'text', 'default' => 'Half-Day Dubai City Tour'],
                'inc.8'  => ['label' => 'Inclusion 8', 'type' => 'text', 'default' => 'Airport Transfers in Dubai'],
                'inc.9'  => ['label' => 'Inclusion 9',  'type' => 'text', 'hint' => 'Spare slot.', 'default' => ''],
                'inc.10' => ['label' => 'Inclusion 10', 'type' => 'text', 'hint' => 'Spare slot.', 'default' => ''],
            ],
            'Required documents' => [
                'docs.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Required Documents'],
                'docs.text'    => ['label' => 'Intro line',      'type' => 'text', 'default' => 'Please ensure you have scans/copies of these ready during follow-up:'],
                'doc.1' => ['label' => 'Document 1', 'type' => 'text', 'default' => 'Bio-data page of passport (valid for at least 6 months)'],
                'doc.2' => ['label' => 'Document 2', 'type' => 'text', 'default' => 'One recent passport-sized photograph (white background)'],
                'doc.3' => ['label' => 'Document 3', 'type' => 'text', 'default' => 'Proof of employment / business registration documents'],
                'doc.4' => ['label' => 'Document 4', 'type' => 'text', 'default' => 'Last 3 months personal bank statement'],
                'doc.5' => ['label' => 'Document 5', 'type' => 'text', 'hint' => 'Spare slot.', 'default' => ''],
                'doc.6' => ['label' => 'Document 6', 'type' => 'text', 'hint' => 'Spare slot.', 'default' => ''],
                'flyer.image' => ['label' => 'Flyer image', 'type' => 'image', 'default' => '/assets/images/services/dubai-tour.jpg'],
            ],
            'Application form' => [
                'form.heading'  => ['label' => 'Form heading',  'type' => 'text', 'default' => 'Apply for Dubai Tour'],
                'form.subtitle' => ['label' => 'Form subtitle', 'type' => 'text', 'default' => 'Fill in the form below — our team will follow up within 24 hours.'],
                'form.success_title' => ['label' => 'Success — bold text', 'type' => 'text', 'default' => 'Application submitted successfully!'],
                'form.success_text'  => ['label' => 'Success — message',   'type' => 'text', 'default' => 'We will contact you within 24 hours to confirm your package details. Check your email for a confirmation.'],
            ],
        ],
    ],

    'business-trip' => [
        'label'  => 'Business Trip',
        'url'    => '/business-trip.php',
        'groups' => [
            'Hero' => [
                'hero.image'      => ['label' => 'Hero background image', 'type' => 'image', 'default' => '/assets/images/services/china_hero.jpg'],
                'hero.eyebrow'    => ['label' => 'Hero small label',      'type' => 'text',  'default' => 'Business Travel'],
                'hero.title'      => ['label' => 'Hero title',            'type' => 'text',  'default' => 'Business Trip Package'],
                'hero.subtitle'   => ['label' => 'Hero subtitle',         'type' => 'text',  'default' => 'Seamless business travel arrangements designed for professionals on the move.'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label',      'type' => 'text',  'default' => 'Business Trip'],
            ],
            'Dubai card' => [
                'dubai.title' => ['label' => 'Card heading', 'type' => 'text', 'default' => 'Dubai Business Trip'],
                'dubai.text'  => ['label' => 'Card text',    'type' => 'text', 'default' => "Explore Dubai's thriving business ecosystem — meet suppliers, visit trade exhibitions, discover investment opportunities, and experience world-class networking in the UAE."],
                'dubai.point.1' => ['label' => 'Bullet 1', 'type' => 'text', 'hint' => 'Clear a bullet to remove it.', 'default' => 'Dubai Expo & Trade Shows'],
                'dubai.point.2' => ['label' => 'Bullet 2', 'type' => 'text', 'default' => 'Supplier & Factory Meetings'],
                'dubai.point.3' => ['label' => 'Bullet 3', 'type' => 'text', 'default' => 'Business Visa Included'],
                'dubai.point.4' => ['label' => 'Bullet 4', 'type' => 'text', 'default' => 'Hotel & Airport Transfers'],
                'dubai.point.5' => ['label' => 'Bullet 5', 'type' => 'text', 'default' => 'Networking Events'],
                'dubai.point.6' => ['label' => 'Bullet 6', 'type' => 'text', 'hint' => 'Spare slot.', 'default' => ''],
            ],
            'China card' => [
                'china.title' => ['label' => 'Card heading', 'type' => 'text', 'default' => 'China Business Trip'],
                'china.text'  => ['label' => 'Card text',    'type' => 'text', 'default' => 'Connect with world-class Chinese manufacturers in Guangzhou, Yiwu, and Shanghai. Discover profitable products, negotiate directly with suppliers, and learn the secrets of international trade.'],
                'china.point.1' => ['label' => 'Bullet 1', 'type' => 'text', 'hint' => 'Clear a bullet to remove it.', 'default' => 'Guangzhou & Yiwu Factory Tours'],
                'china.point.2' => ['label' => 'Bullet 2', 'type' => 'text', 'default' => 'Direct Supplier Negotiations'],
                'china.point.3' => ['label' => 'Bullet 3', 'type' => 'text', 'default' => 'China Visa Assistance'],
                'china.point.4' => ['label' => 'Bullet 4', 'type' => 'text', 'default' => 'Hotel & Local Transport'],
                'china.point.5' => ['label' => 'Bullet 5', 'type' => 'text', 'default' => 'Trade Secrets Seminar'],
                'china.point.6' => ['label' => 'Bullet 6', 'type' => 'text', 'hint' => 'Spare slot.', 'default' => ''],
            ],
            'Flyer & about' => [
                'flyer.eyebrow' => ['label' => 'Left — section label',   'type' => 'text',  'default' => 'Official Brochure'],
                'flyer.heading' => ['label' => 'Left — heading',         'type' => 'text',  'default' => 'Trip Promotional Flyer'],
                'flyer.text'    => ['label' => 'Left — paragraph',       'type' => 'text',  'default' => 'Take a look at our official China Business Trip promotional package flyer. Explore partnership opportunities, cities to explore, and market insights.'],
                'flyer.image'   => ['label' => 'Left — flyer image',     'type' => 'image', 'default' => '/assets/images/services/business-trip.jpg'],
                'about.eyebrow' => ['label' => 'Right — section label',  'type' => 'text',  'default' => 'About the Trip'],
                'about.heading' => ['label' => 'Right — heading',        'type' => 'text',  'default' => 'Expand Globally'],
                'about.text'    => ['label' => 'Right — paragraph',      'type' => 'text',  'default' => 'Our China Business Trip is designed for ambitious traders, wholesale buyers, and business owners looking to source directly from factories in China. BNS Consultancy handles the end-to-end travel logistics so you can focus on building trade relationships.'],
                'about.box_heading' => ['label' => 'Right — box heading', 'type' => 'text', 'default' => 'Complete Packages Include:'],
                'about.box_text'    => ['label' => 'Right — box text',    'type' => 'text', 'default' => 'Visa acquisition, flight booking, premium hotel reservations, local Chinese translators, guided factory visits, and import-export licensing seminars.'],
            ],
            'Application form' => [
                'form.heading'  => ['label' => 'Form heading',  'type' => 'text', 'default' => 'Business Trip Application'],
                'form.subtitle' => ['label' => 'Form subtitle', 'type' => 'text', 'default' => 'Select your destination and complete the form. Our team will follow up within 24 hours.'],
                'form.success_title' => ['label' => 'Success — bold text', 'type' => 'text', 'default' => 'Application submitted successfully!'],
                'form.success_text'  => ['label' => 'Success — message',   'type' => 'text', 'default' => 'We will contact you within 24 hours to confirm your package details. Check your email for a confirmation.'],
            ],
        ],
    ],

    'events' => [
        'label'  => 'Events (listing)',
        'url'    => '/events.php',
        'groups' => [
            'Hero' => [
                'hero.image'      => ['label' => 'Hero background image', 'type' => 'image', 'default' => '/assets/images/services/events.jpg'],
                'hero.eyebrow'    => ['label' => 'Hero small label',      'type' => 'text',  'default' => "What's On"],
                'hero.title'      => ['label' => 'Hero title',            'type' => 'text',  'default' => 'Upcoming Events'],
                'hero.subtitle'   => ['label' => 'Hero subtitle',         'type' => 'text',  'default' => 'Stay informed about our seminars, trips, recruitment drives, and training sessions.'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label',      'type' => 'text',  'default' => 'Events'],
            ],
            'When there are no events' => [
                'empty.heading' => ['label' => 'Heading', 'type' => 'text', 'hint' => 'Shown only when nothing is scheduled. Events themselves are managed under Content → Events.', 'default' => 'No upcoming events at this time.'],
                'empty.text'    => ['label' => 'Text',    'type' => 'text', 'default' => 'Follow us on social media or check back soon.'],
            ],
        ],
    ],

    'blog' => [
        'label'  => 'Blog (listing)',
        'url'    => '/blog.php',
        'groups' => [
            'Hero' => [
                'hero.image'      => ['label' => 'Hero background image', 'type' => 'image', 'default' => '/assets/images/services/blog.jpg'],
                'hero.eyebrow'    => ['label' => 'Hero small label',      'type' => 'text',  'default' => 'Our Blog'],
                'hero.title'      => ['label' => 'Hero title',            'type' => 'text',  'default' => 'Latest News & Updates'],
                'hero.subtitle'   => ['label' => 'Hero subtitle',         'type' => 'text',  'default' => 'Travel tips, visa guides, recruitment insights, and BNS announcements.'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label',      'type' => 'text',  'default' => 'Blog'],
            ],
            'When there are no posts' => [
                'empty.heading' => ['label' => 'Heading', 'type' => 'text', 'hint' => 'Shown only when nothing is published. Posts themselves are managed under Content → Blog Posts.', 'default' => 'No posts published yet.'],
                'empty.text'    => ['label' => 'Text',    'type' => 'text', 'default' => 'Check back soon for updates from BNS Consultancy.'],
            ],
        ],
    ],

    'tourism-packages' => [
        'label'  => 'Tourism Packages',
        'url'    => '/tourism-packages.php',
        'groups' => [
            'Hero' => [
                'hero.eyebrow'    => ['label' => 'Hero small label', 'type' => 'text', 'default' => 'Travel & Tours'],
                'hero.title'      => ['label' => 'Hero title',       'type' => 'text', 'default' => 'Tourism Packages'],
                'hero.subtitle'   => ['label' => 'Hero subtitle',    'type' => 'text', 'default' => 'Explore Ghana\'s rich history, vibrant culture, and stunning landscapes with our expertly curated tours.'],
                'hero.cta1'       => ['label' => 'First button',     'type' => 'text', 'default' => 'Explore Packages'],
                'hero.cta2'       => ['label' => 'Second button',    'type' => 'text', 'default' => 'Book a Tour'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label', 'type' => 'text', 'default' => 'Tourism Packages'],
            ],
            'Intro' => [
                'intro.eyebrow' => ['label' => 'Section label',   'type' => 'text', 'default' => 'Why Travel With Us'],
                'intro.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Discover the Best of Ghana'],
                'intro.text'    => ['label' => 'Paragraph',       'type' => 'text', 'default' => 'Ghana is a land of vibrant culture, stunning landscapes, and rich history. At BNS Consultancy, we offer carefully curated tourism packages that allow you to explore Ghana\'s most captivating destinations — from historic slave castles along the coast to lush rainforests and wildlife reserves in the north.'],
                'stat.1.value' => ['label' => 'Stat 1 — number', 'type' => 'text', 'default' => '15+'],
                'stat.1.label' => ['label' => 'Stat 1 — label',  'type' => 'text', 'default' => 'Destinations'],
                'stat.2.value' => ['label' => 'Stat 2 — number', 'type' => 'text', 'default' => '4'],
                'stat.2.label' => ['label' => 'Stat 2 — label',  'type' => 'text', 'default' => 'Package Types'],
                'stat.3.value' => ['label' => 'Stat 3 — number', 'type' => 'text', 'default' => '100%'],
                'stat.3.label' => ['label' => 'Stat 3 — label',  'type' => 'text', 'default' => 'Guided Tours'],
                'stat.4.value' => ['label' => 'Stat 4 — number', 'type' => 'text', 'default' => '5★'],
                'stat.4.label' => ['label' => 'Stat 4 — label',  'type' => 'text', 'default' => 'Rated Service'],
            ],
            'Featured packages' => [
                'packages.eyebrow' => ['label' => 'Section label',   'type' => 'text', 'default' => 'Our Offerings'],
                'packages.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Featured Tourism Packages'],
                'pkg.1.image' => ['label' => 'Package 1 — image', 'type' => 'image', 'default' => '/assets/images/tourism/cape-coast-castle.jpg'],
                'pkg.1.badge' => ['label' => 'Package 1 — badge', 'type' => 'text', 'default' => 'Historic'],
                'pkg.1.title' => ['label' => 'Package 1 — title', 'type' => 'text', 'hint' => 'Clear the title to remove this package card.', 'default' => 'Historic Ghana Tour'],
                'pkg.1.text'  => ['label' => 'Package 1 — text',  'type' => 'text', 'default' => 'Discover Ghana\'s rich history with guided tours of Cape Coast Castle, Elmina Castle, and other significant heritage sites along the coast.'],
                'pkg.1.item.1' => ['label' => 'Package 1 — bullet 1', 'type' => 'text', 'default' => 'Cape Coast Castle'],
                'pkg.1.item.2' => ['label' => 'Package 1 — bullet 2', 'type' => 'text', 'default' => 'Elmina Castle'],
                'pkg.1.item.3' => ['label' => 'Package 1 — bullet 3', 'type' => 'text', 'default' => 'Assin Manso Slave River'],
                'pkg.1.item.4' => ['label' => 'Package 1 — bullet 4', 'type' => 'text', 'default' => 'Guided tours + Accommodation'],
                'pkg.1.item.5' => ['label' => 'Package 1 — bullet 5', 'type' => 'text', 'default' => ''],
                'pkg.1.button' => ['label' => 'Package 1 — button', 'type' => 'text', 'default' => 'Book This Package'],
                'pkg.2.image' => ['label' => 'Package 2 — image', 'type' => 'image', 'default' => '/assets/images/tourism/wli-falls.jpg'],
                'pkg.2.badge' => ['label' => 'Package 2 — badge', 'type' => 'text', 'default' => 'Adventure'],
                'pkg.2.title' => ['label' => 'Package 2 — title', 'type' => 'text', 'default' => 'Nature & Adventure Package'],
                'pkg.2.text'  => ['label' => 'Package 2 — text',  'type' => 'text', 'default' => 'Experience Ghana\'s wildlife, breathtaking landscapes, and natural beauty through Kakum National Park, Wli Waterfalls, and Mole National Park.'],
                'pkg.2.item.1' => ['label' => 'Package 2 — bullet 1', 'type' => 'text', 'default' => 'Kakum National Park'],
                'pkg.2.item.2' => ['label' => 'Package 2 — bullet 2', 'type' => 'text', 'default' => 'Wli Waterfalls'],
                'pkg.2.item.3' => ['label' => 'Package 2 — bullet 3', 'type' => 'text', 'default' => 'Mole National Park'],
                'pkg.2.item.4' => ['label' => 'Package 2 — bullet 4', 'type' => 'text', 'default' => 'Transportation included'],
                'pkg.2.item.5' => ['label' => 'Package 2 — bullet 5', 'type' => 'text', 'default' => ''],
                'pkg.2.button' => ['label' => 'Package 2 — button', 'type' => 'text', 'default' => 'Book This Package'],
                'pkg.3.image' => ['label' => 'Package 3 — image', 'type' => 'image', 'default' => '/assets/images/tourism/monkey-sanctuary.jpg'],
                'pkg.3.badge' => ['label' => 'Package 3 — badge', 'type' => 'text', 'default' => 'Cultural'],
                'pkg.3.title' => ['label' => 'Package 3 — title', 'type' => 'text', 'default' => 'Cultural Experience Tour'],
                'pkg.3.text'  => ['label' => 'Package 3 — text',  'type' => 'text', 'default' => 'Immerse yourself in Ghanaian culture with visits to traditional villages, craft markets, and festivals featuring local dance and traditional cuisine.'],
                'pkg.3.item.1' => ['label' => 'Package 3 — bullet 1', 'type' => 'text', 'default' => 'Traditional village visits'],
                'pkg.3.item.2' => ['label' => 'Package 3 — bullet 2', 'type' => 'text', 'default' => 'Craft markets & festivals'],
                'pkg.3.item.3' => ['label' => 'Package 3 — bullet 3', 'type' => 'text', 'default' => 'Cultural dance performances'],
                'pkg.3.item.4' => ['label' => 'Package 3 — bullet 4', 'type' => 'text', 'default' => 'Traditional cuisine experiences'],
                'pkg.3.item.5' => ['label' => 'Package 3 — bullet 5', 'type' => 'text', 'default' => ''],
                'pkg.3.button' => ['label' => 'Package 3 — button', 'type' => 'text', 'default' => 'Book This Package'],
                'pkg.4.image' => ['label' => 'Package 4 — image', 'type' => 'image', 'default' => '/assets/images/tourism/kokrobite-beach.webp'],
                'pkg.4.badge' => ['label' => 'Package 4 — badge', 'type' => 'text', 'default' => 'Beach'],
                'pkg.4.title' => ['label' => 'Package 4 — title', 'type' => 'text', 'default' => 'Beach Getaway Package'],
                'pkg.4.text'  => ['label' => 'Package 4 — text',  'type' => 'text', 'default' => 'Relax on the beautiful beaches of Ghana with our beach getaway package, featuring stays at resorts in Ada Foah, Busua Beach, and Cape Coast.'],
                'pkg.4.item.1' => ['label' => 'Package 4 — bullet 1', 'type' => 'text', 'default' => 'Ada Foah Resort Stay'],
                'pkg.4.item.2' => ['label' => 'Package 4 — bullet 2', 'type' => 'text', 'default' => 'Busua Beach'],
                'pkg.4.item.3' => ['label' => 'Package 4 — bullet 3', 'type' => 'text', 'default' => 'Cape Coast Beach'],
                'pkg.4.item.4' => ['label' => 'Package 4 — bullet 4', 'type' => 'text', 'default' => 'Kokrobite Beach visit'],
                'pkg.4.item.5' => ['label' => 'Package 4 — bullet 5', 'type' => 'text', 'default' => ''],
                'pkg.4.button' => ['label' => 'Package 4 — button', 'type' => 'text', 'default' => 'Book This Package'],
            ],
            'Destinations' => [
                'dest.eyebrow'  => ['label' => 'Section label',   'type' => 'text', 'default' => 'Popular Destinations'],
                'dest.heading'  => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Tourist Sites by Region'],
                'dest.subtitle' => ['label' => 'Section subtitle','type' => 'text', 'default' => 'Explore Ghana\'s top attractions spread across its diverse regions — each with unique history, nature, and culture.'],
                'dest.gallery'  => [
                    'label' => 'Regions and sites',
                    'type'  => 'rich',
                    'hint'  => 'The whole regions grid. Editing site names and captions works directly; to add or remove a card, use the &lt;/&gt; button and copy an existing block.',
                    'default' => <<<'BNSBLOCK'
    <!-- Greater Accra -->
    <div class="tp-region animate-on-scroll">
      <div class="tp-region-header">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Greater Accra Region</h3>
      </div>
      <div class="tp-destination-grid">
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/museum.jpg" alt="Kwame Nkrumah Museum">
          </div>
          <div class="tp-dest-info">
            <h4>Kwame Nkrumah Museum &amp; Mausoleum</h4>
            <p>Ghana's founding father's final resting place and a monument to the country's independence journey.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/ada-foah.jpg" alt="Ada Foah">
          </div>
          <div class="tp-dest-info">
            <h4>Ada Foah Beach Resort</h4>
            <p>A scenic estuary where the Volta River meets the sea — popular for water sports and relaxation.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/legon-gardens.jpg" alt="Legon Botanical Gardens">
          </div>
          <div class="tp-dest-info">
            <h4>Legon Botanical Gardens</h4>
            <p>A serene green oasis on the University of Ghana campus with rich tropical flora and peaceful walking trails.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/kokrobite-beach.webp" alt="Kokrobite Beach">
          </div>
          <div class="tp-dest-info">
            <h4>Kokrobite Beach</h4>
            <p>A lively beach community known for its Afrobeat music, drumming circles, and relaxed beach vibes.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Central Region -->
    <div class="tp-region animate-on-scroll">
      <div class="tp-region-header">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Central Region</h3>
      </div>
      <div class="tp-destination-grid">
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/cape-coast-castle.jpg" alt="Cape Coast Castle">
          </div>
          <div class="tp-dest-info">
            <h4>Cape Coast Castle</h4>
            <p>A UNESCO World Heritage Site — a deeply moving monument to the transatlantic slave trade history.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/elmina-castle.jpg" alt="Elmina Castle">
          </div>
          <div class="tp-dest-info">
            <h4>Elmina Castle</h4>
            <p>Built by the Portuguese in 1482, the oldest European building in sub-Saharan Africa, rich with colonial history.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/hans-cottage.jpg" alt="Hans Cottage Botel">
          </div>
          <div class="tp-dest-info">
            <h4>Hans Cottage Botel</h4>
            <p>A unique eco-resort built over a crocodile lagoon, offering an unforgettable lakeside dining experience.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/posuban-shrines.webp" alt="Posuban Shrines">
          </div>
          <div class="tp-dest-info">
            <h4>Posuban Shrines (Asafo)</h4>
            <p>Brightly coloured military shrines of the Fante people, each one unique and architecturally striking.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/assin-manso.jpg" alt="Assin Manso Slave River">
          </div>
          <div class="tp-dest-info">
            <h4>Assin Manso Slave River</h4>
            <p>The last bathing place of enslaved Africans before embarkation — a poignant and historical site.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/bee-centre.jpg" alt="Stingless Bee Centre">
          </div>
          <div class="tp-dest-info">
            <h4>Stingless Bee Centre</h4>
            <p>A unique ecotourism experience showcasing Ghana's stingless bees and their medicinal honey production.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Volta Region -->
    <div class="tp-region animate-on-scroll">
      <div class="tp-region-header">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Volta Region</h3>
      </div>
      <div class="tp-destination-grid">
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/afadjato.jpg" alt="Mount Afadjato">
          </div>
          <div class="tp-dest-info">
            <h4>Mount Afadjato</h4>
            <p>Ghana's highest mountain at 885m — a challenging and rewarding trek with panoramic views of the landscape.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/amedzofe.jpg" alt="Amedzofe">
          </div>
          <div class="tp-dest-info">
            <h4>Amedzofe Village</h4>
            <p>A misty mountaintop village with spectacular views, known for its waterfall and serene highland environment.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/wli-falls.jpg" onerror="this.src='/assets/images/tourism/afadjato.jpg'" alt="Wli Waterfalls">
          </div>
          <div class="tp-dest-info">
            <h4>Wli Waterfalls</h4>
            <p>West Africa's highest waterfall, a stunning natural wonder hidden in a lush forest accessible by a scenic hike.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/monkey-sanctuary.jpg" onerror="this.src='/assets/images/tourism/museum.jpg'" alt="Tafi Atome Monkey Sanctuary">
          </div>
          <div class="tp-dest-info">
            <h4>Tafi Atome Monkey Sanctuary</h4>
            <p>A community-managed wildlife sanctuary where sacred Mona monkeys roam freely among villagers.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/crocodile-pond.jpg" onerror="this.src='/assets/images/tourism/hans-cottage.jpg'" alt="Akatekyi Crocodile Pond">
          </div>
          <div class="tp-dest-info">
            <h4>Akatekyi Crocodile Pond</h4>
            <p>A sacred crocodile pond where these revered creatures live in harmony with the local community.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/umbrella-rock.webp" alt="Umbrella Rock">
          </div>
          <div class="tp-dest-info">
            <h4>Umbrella Rock</h4>
            <p>A striking rock formation in the Volta Region offering panoramic views of the surrounding highlands.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/stilt-village.jpg" onerror="this.src='/assets/images/tourism/ada-foah.jpg'" alt="Stilt Village">
          </div>
          <div class="tp-dest-info">
            <h4>Nzulezu Stilt Village</h4>
            <p>A traditional village built entirely on Lake Tadane, accessible only by canoe — a truly unique experience.</p>
          </div>
        </div>
      </div>
    </div>
BNSBLOCK,
                ],
            ],
            'Booking form' => [
                'form.eyebrow'  => ['label' => 'Section label',    'type' => 'text', 'default' => 'Plan Your Trip'],
                'form.heading'  => ['label' => 'Section heading',  'type' => 'text', 'default' => 'Book a Tour'],
                'form.text'     => ['label' => 'Paragraph',        'type' => 'text', 'default' => 'Tell us which package or destinations interest you and our team will get in touch to arrange your perfect Ghana experience.'],
                'form.subject'  => ['label' => 'Enquiry subject',  'type' => 'text', 'hint' => 'Shows up as the subject of the message you receive.', 'default' => 'Tourism Package Booking'],
            ],
        ],
    ],

    'car-rentals' => [
        'label'  => 'Car Rentals',
        'url'    => '/car-rentals.php',
        'groups' => [
            'Hero' => [
                'hero.badge' => ['label' => 'Badge text', 'type' => 'text', 'default' => 'Transport Services'],
                'hero.title' => ['label' => 'Headline', 'type' => 'rich', 'hint' => 'The teal words sit inside a span — use the &lt;/&gt; button to change which words are highlighted.', 'default' => 'Premium <span>Car Rentals</span><br>in Ghana'],
                'hero.subtitle' => ['label' => 'Sub-headline', 'type' => 'text', 'default' => 'Explore every destination with confidence. From executive saloon cars to spacious SUVs and minibuses — well-maintained, affordable, and available 24/7.'],
                'hero.cta1' => ['label' => 'First button', 'type' => 'text', 'default' => 'Reserve a Vehicle'],
                'hero.cta2' => ['label' => 'WhatsApp button', 'type' => 'text', 'default' => 'WhatsApp Us'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label', 'type' => 'text', 'default' => 'Car Rentals'],
                'hero.stat.1.value' => ['label' => 'Stat 1 — number', 'type' => 'text', 'default' => '4+'],
                'hero.stat.1.label' => ['label' => 'Stat 1 — label',  'type' => 'text', 'default' => 'Vehicle Models'],
                'hero.stat.2.value' => ['label' => 'Stat 2 — number', 'type' => 'text', 'default' => '24/7'],
                'hero.stat.2.label' => ['label' => 'Stat 2 — label',  'type' => 'text', 'default' => 'Availability'],
                'hero.stat.3.value' => ['label' => 'Stat 3 — number', 'type' => 'text', 'default' => '100%'],
                'hero.stat.3.label' => ['label' => 'Stat 3 — label',  'type' => 'text', 'default' => 'Well-Maintained'],
            ],
            'Fleet' => [
                'fleet.eyebrow'  => ['label' => 'Section label',    'type' => 'text', 'default' => 'Our Fleet'],
                'fleet.heading'  => ['label' => 'Section heading',  'type' => 'text', 'default' => 'Choose Your Ride'],
                'fleet.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'Every vehicle in our fleet is regularly inspected, cleaned, and ready for the road — whether it\'s a city run or a cross-country trip.'],
                'car.1.image' => ['label' => 'Vehicle 1 — photo', 'type' => 'image', 'hint' => 'Seat/AC/fuel chips below each car stay fixed — they are part of the card design.', 'default' => '/assets/images/cars/chevrolet-cruze.jpg'],
                'car.1.badge' => ['label' => 'Vehicle 1 — badge', 'type' => 'text',  'default' => 'Saloon'],
                'car.1.name'  => ['label' => 'Vehicle 1 — name',  'type' => 'text',  'default' => 'Chevrolet Cruze'],
                'car.1.type'  => ['label' => 'Vehicle 1 — type',  'type' => 'text',  'default' => 'Executive Saloon'],
                'car.1.price' => ['label' => 'Vehicle 1 — price', 'type' => 'text',  'default' => 'Contact Us'],
                'car.2.image' => ['label' => 'Vehicle 2 — photo', 'type' => 'image', 'default' => '/assets/images/cars/honda-crv.jpg'],
                'car.2.badge' => ['label' => 'Vehicle 2 — badge', 'type' => 'text',  'default' => 'SUV'],
                'car.2.name'  => ['label' => 'Vehicle 2 — name',  'type' => 'text',  'default' => 'Honda CR-V'],
                'car.2.type'  => ['label' => 'Vehicle 2 — type',  'type' => 'text',  'default' => 'Compact SUV'],
                'car.2.price' => ['label' => 'Vehicle 2 — price', 'type' => 'text',  'default' => 'Contact Us'],
                'car.3.image' => ['label' => 'Vehicle 3 — photo', 'type' => 'image', 'default' => '/assets/images/cars/chevrolet-equinox.webp'],
                'car.3.badge' => ['label' => 'Vehicle 3 — badge', 'type' => 'text',  'default' => 'SUV'],
                'car.3.name'  => ['label' => 'Vehicle 3 — name',  'type' => 'text',  'default' => 'Chevrolet Equinox'],
                'car.3.type'  => ['label' => 'Vehicle 3 — type',  'type' => 'text',  'default' => 'Mid-Size SUV'],
                'car.3.price' => ['label' => 'Vehicle 3 — price', 'type' => 'text',  'default' => 'Contact Us'],
                'car.4.image' => ['label' => 'Vehicle 4 — photo', 'type' => 'image', 'default' => '/assets/images/cars/hyundai-accent.avif'],
                'car.4.badge' => ['label' => 'Vehicle 4 — badge', 'type' => 'text',  'default' => 'Economy'],
                'car.4.name'  => ['label' => 'Vehicle 4 — name',  'type' => 'text',  'default' => 'Hyundai Accent'],
                'car.4.type'  => ['label' => 'Vehicle 4 — type',  'type' => 'text',  'default' => 'Economy Sedan'],
                'car.4.price' => ['label' => 'Vehicle 4 — price', 'type' => 'text',  'default' => 'Contact Us'],
            ],
            'Benefits strip' => [
                'benefit.1.title' => ['label' => 'Benefit 1 — title', 'type' => 'text', 'default' => 'Well-Maintained'],
                'benefit.1.text'  => ['label' => 'Benefit 1 — text',  'type' => 'text', 'default' => 'Every vehicle undergoes routine checks before each rental.'],
                'benefit.2.title' => ['label' => 'Benefit 2 — title', 'type' => 'text', 'default' => 'Flexible Packages'],
                'benefit.2.text'  => ['label' => 'Benefit 2 — text',  'type' => 'text', 'default' => 'Daily, weekly, and monthly rental options to fit any schedule.'],
                'benefit.3.title' => ['label' => 'Benefit 3 — title', 'type' => 'text', 'default' => 'Pickup or Delivery'],
                'benefit.3.text'  => ['label' => 'Benefit 3 — text',  'type' => 'text', 'default' => 'Collect from our office or we deliver directly to you.'],
                'benefit.4.title' => ['label' => 'Benefit 4 — title', 'type' => 'text', 'default' => '24/7 Support'],
                'benefit.4.text'  => ['label' => 'Benefit 4 — text',  'type' => 'text', 'default' => 'Round-the-clock assistance and roadside support on every trip.'],
            ],
            'How it works' => [
                'how.eyebrow' => ['label' => 'Section label',   'type' => 'text', 'default' => 'How It Works'],
                'how.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Easy Booking, Smooth Ride'],
                'how.text'    => ['label' => 'Paragraph',       'type' => 'text', 'default' => 'Whether you\'re a business traveler, tourist, or a local needing a reliable car, our process is simple and stress-free. No hidden fees, no surprises.'],
                'step.1.title' => ['label' => 'Step 1 — title', 'type' => 'text', 'default' => 'Select Your Vehicle'],
                'step.1.text'  => ['label' => 'Step 1 — text',  'type' => 'text', 'default' => 'Browse our fleet above and pick the car that suits your trip — size, style, or budget.'],
                'step.2.title' => ['label' => 'Step 2 — title', 'type' => 'text', 'default' => 'Send a Booking Request'],
                'step.2.text'  => ['label' => 'Step 2 — text',  'type' => 'text', 'default' => 'Fill out the form with your preferred vehicle, travel dates, and pickup location.'],
                'step.3.title' => ['label' => 'Step 3 — title', 'type' => 'text', 'default' => 'Receive Confirmation'],
                'step.3.text'  => ['label' => 'Step 3 — text',  'type' => 'text', 'default' => 'Our team will confirm availability and pricing within a few hours.'],
                'step.4.title' => ['label' => 'Step 4 — title', 'type' => 'text', 'default' => 'Drive with Confidence'],
                'step.4.text'  => ['label' => 'Step 4 — text',  'type' => 'text', 'default' => 'Enjoy your journey backed by 24/7 roadside assistance and full customer support.'],
                'note.title' => ['label' => 'Note box — title', 'type' => 'text', 'default' => 'Driver Included'],
                'note.text'  => ['label' => 'Note box — text',  'type' => 'text', 'default' => 'All our rentals come with an experienced, professional driver familiar with routes across Accra, Takoradi, and beyond.'],
            ],
            'Booking form' => [
                'form.heading'  => ['label' => 'Form heading',  'type' => 'text', 'default' => 'Book a Vehicle'],
                'form.subtitle' => ['label' => 'Form subtitle', 'type' => 'text', 'default' => 'We\'ll confirm your booking within a few hours'],
            ],
        ],
    ],

    'buy-car' => [
        'label'  => 'Buy a Car',
        'url'    => '/buy-car.php',
        'groups' => [
            'Hero' => [
                'hero.image'    => ['label' => 'Background car image', 'type' => 'image', 'hint' => 'The faint silhouette behind the headline.', 'default' => '/assets/images/cars/chevrolet-equinox.webp'],
                'hero.badge'    => ['label' => 'Badge text',   'type' => 'text', 'default' => 'Car Sourcing Service'],
                'hero.title'    => ['label' => 'Headline',     'type' => 'rich', 'hint' => 'The teal words sit inside a span — use the &lt;/&gt; button to change which words are highlighted.', 'default' => 'Order <span>Any Car</span><br>At All'],
                'hero.subtitle' => ['label' => 'Sub-headline', 'type' => 'text', 'default' => 'No matter the make, model, year, or specification—if the vehicle exists, we can source, import, clear, and deliver it directly to you in Ghana. Brand new, foreign-used, or local.'],
                'hero.cta1'     => ['label' => 'First button',    'type' => 'text', 'default' => 'Place Your Order'],
                'hero.cta2'     => ['label' => 'WhatsApp button', 'type' => 'text', 'default' => 'Chat on WhatsApp'],
                'hero.breadcrumb' => ['label' => 'Breadcrumb label', 'type' => 'text', 'default' => 'Buy a Car'],
                'hero.stat.1.value' => ['label' => 'Stat 1 — number', 'type' => 'text', 'default' => 'Any'],
                'hero.stat.1.label' => ['label' => 'Stat 1 — label',  'type' => 'text', 'default' => 'Make & Model'],
                'hero.stat.2.value' => ['label' => 'Stat 2 — number', 'type' => 'text', 'default' => 'New'],
                'hero.stat.2.label' => ['label' => 'Stat 2 — label',  'type' => 'text', 'default' => 'or Used Cars'],
                'hero.stat.3.value' => ['label' => 'Stat 3 — number', 'type' => 'text', 'default' => 'GH'],
                'hero.stat.3.label' => ['label' => 'Stat 3 — label',  'type' => 'text', 'default' => 'Delivered in Ghana'],
            ],
            'How it works' => [
                'hiw.eyebrow'  => ['label' => 'Section label',    'type' => 'text', 'default' => 'Simple Process'],
                'hiw.heading'  => ['label' => 'Section heading',  'type' => 'text', 'default' => 'How It Works'],
                'hiw.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'From your order to your driveway — we handle everything in between.'],
                'hiw.1.title' => ['label' => 'Step 1 — title', 'type' => 'text', 'default' => 'Submit Your Order'],
                'hiw.1.text'  => ['label' => 'Step 1 — text',  'type' => 'text', 'default' => 'Fill in the order form with the car make, model, year, colour, and any special requirements.'],
                'hiw.2.title' => ['label' => 'Step 2 — title', 'type' => 'text', 'default' => 'We Source the Car'],
                'hiw.2.text'  => ['label' => 'Step 2 — text',  'type' => 'text', 'default' => 'Our team searches local and international markets to find the best match for your specifications and budget.'],
                'hiw.3.title' => ['label' => 'Step 3 — title', 'type' => 'text', 'default' => 'Get a Quote'],
                'hiw.3.text'  => ['label' => 'Step 3 — text',  'type' => 'text', 'default' => 'We send you a transparent, all-inclusive quote covering the vehicle price, shipping, and duties — no surprises.'],
                'hiw.4.title' => ['label' => 'Step 4 — title', 'type' => 'text', 'default' => 'Delivery to You'],
                'hiw.4.text'  => ['label' => 'Step 4 — text',  'type' => 'text', 'default' => 'Once you confirm and pay, we handle import clearance and deliver the car directly to your location in Ghana.'],
            ],
            'Brands' => [
                'brands.eyebrow'  => ['label' => 'Section label',    'type' => 'text', 'default' => 'Brands'],
                'brands.heading'  => ['label' => 'Section heading',  'type' => 'text', 'default' => 'Any Type of Vehicle, Any Brand'],
                'brands.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'From luxury saloons and family SUVs to heavy-duty pickups, commercial vans, hatchbacks, and electric vehicles—we can source absolutely any type of vehicle from any manufacturer globally.'],
                'brand.1' => ['label' => 'Brand 1', 'type' => 'text', 'hint' => 'Clear a name to remove that pill.', 'default' => 'Toyota'],
                'brand.2' => ['label' => 'Brand 2', 'type' => 'text', 'default' => 'Honda'],
                'brand.3' => ['label' => 'Brand 3', 'type' => 'text', 'default' => 'Hyundai'],
                'brand.4' => ['label' => 'Brand 4', 'type' => 'text', 'default' => 'Mercedes'],
                'brand.5' => ['label' => 'Brand 5', 'type' => 'text', 'default' => 'BMW'],
                'brand.6' => ['label' => 'Brand 6', 'type' => 'text', 'default' => 'Ford'],
                'brand.7' => ['label' => 'Brand 7', 'type' => 'text', 'default' => 'Chevrolet'],
                'brand.8' => ['label' => 'Brand 8', 'type' => 'text', 'default' => 'Nissan'],
                'brand.9' => ['label' => 'Brand 9', 'type' => 'text', 'default' => 'Lexus'],
                'brand.10' => ['label' => 'Brand 10', 'type' => 'text', 'default' => 'Kia'],
                'brand.11' => ['label' => 'Brand 11', 'type' => 'text', 'default' => 'Volkswagen'],
                'brand.12' => ['label' => 'Brand 12', 'type' => 'text', 'default' => 'Other…'],
            ],
            'Vehicle showcase' => [
                'showcase.eyebrow'  => ['label' => 'Section label',    'type' => 'text', 'default' => 'Available Types'],
                'showcase.heading'  => ['label' => 'Section heading',  'type' => 'text', 'default' => 'Any Type of Car Sourced'],
                'showcase.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'Saloons, hatchbacks, compact crossovers, full-size SUVs, pickups, electric cars, or commercial vans—we cover every category.'],
                'show.1.image' => ['label' => 'Vehicle 1 — photo', 'type' => 'image', 'default' => '/assets/images/cars/bmw-5-series.jpg'],
                'show.1.name'  => ['label' => 'Vehicle 1 — name',  'type' => 'text', 'hint' => 'Clear the name to remove this card.', 'default' => 'BMW 5 Series'],
                'show.1.type'  => ['label' => 'Vehicle 1 — badge', 'type' => 'text', 'default' => 'Executive Saloon'],
                'show.1.desc'  => ['label' => 'Vehicle 1 — text',  'type' => 'text', 'default' => 'Comfort, performance and prestige in one elegant package.'],
                'show.2.image' => ['label' => 'Vehicle 2 — photo', 'type' => 'image', 'default' => '/assets/images/cars/toyota-land-cruiser.jpg'],
                'show.2.name'  => ['label' => 'Vehicle 2 — name',  'type' => 'text', 'default' => 'Toyota Land Cruiser'],
                'show.2.type'  => ['label' => 'Vehicle 2 — badge', 'type' => 'text', 'default' => 'Full-Size SUV'],
                'show.2.desc'  => ['label' => 'Vehicle 2 — text',  'type' => 'text', 'default' => 'The ultimate off-road SUV with legendary reliability.'],
                'show.3.image' => ['label' => 'Vehicle 3 — photo', 'type' => 'image', 'default' => '/assets/images/cars/mercedes-gle.jpg'],
                'show.3.name'  => ['label' => 'Vehicle 3 — name',  'type' => 'text', 'default' => 'Mercedes GLE'],
                'show.3.type'  => ['label' => 'Vehicle 3 — badge', 'type' => 'text', 'default' => 'Luxury SUV'],
                'show.3.desc'  => ['label' => 'Vehicle 3 — text',  'type' => 'text', 'default' => 'Unmatched refinement and cutting-edge tech for every journey.'],
                'show.4.image' => ['label' => 'Vehicle 4 — photo', 'type' => 'image', 'default' => '/assets/images/cars/lexus-lx.jpg'],
                'show.4.name'  => ['label' => 'Vehicle 4 — name',  'type' => 'text', 'default' => 'Lexus LX'],
                'show.4.type'  => ['label' => 'Vehicle 4 — badge', 'type' => 'text', 'default' => 'Premium SUV'],
                'show.4.desc'  => ['label' => 'Vehicle 4 — text',  'type' => 'text', 'default' => 'Top-tier luxury with exceptional off-road capability.'],
                'show.5.image' => ['label' => 'Vehicle 5 — photo', 'type' => 'image', 'default' => '/assets/images/cars/hyundai-tucson.jpg'],
                'show.5.name'  => ['label' => 'Vehicle 5 — name',  'type' => 'text', 'default' => 'Hyundai Tucson'],
                'show.5.type'  => ['label' => 'Vehicle 5 — badge', 'type' => 'text', 'default' => 'Compact SUV'],
                'show.5.desc'  => ['label' => 'Vehicle 5 — text',  'type' => 'text', 'default' => 'Stylish, fuel-efficient and perfect for city and highway.'],
                'show.6.image' => ['label' => 'Vehicle 6 — photo', 'type' => 'image', 'default' => '/assets/images/cars/nissan-pathfinder.jpg'],
                'show.6.name'  => ['label' => 'Vehicle 6 — name',  'type' => 'text', 'default' => 'Nissan Pathfinder'],
                'show.6.type'  => ['label' => 'Vehicle 6 — badge', 'type' => 'text', 'default' => 'Family SUV'],
                'show.6.desc'  => ['label' => 'Vehicle 6 — text',  'type' => 'text', 'default' => 'Spacious 7-seater built for family adventures.'],
                'show.7.image' => ['label' => 'Vehicle 7 — photo', 'type' => 'image', 'default' => '/assets/images/cars/chevrolet-cruze.jpg'],
                'show.7.name'  => ['label' => 'Vehicle 7 — name',  'type' => 'text', 'default' => 'Chevrolet Cruze'],
                'show.7.type'  => ['label' => 'Vehicle 7 — badge', 'type' => 'text', 'default' => 'Compact Saloon'],
                'show.7.desc'  => ['label' => 'Vehicle 7 — text',  'type' => 'text', 'default' => 'Sleek styling with a smooth, economical drive.'],
                'show.8.image' => ['label' => 'Vehicle 8 — photo', 'type' => 'image', 'default' => '/assets/images/cars/honda-crv.jpg'],
                'show.8.name'  => ['label' => 'Vehicle 8 — name',  'type' => 'text', 'default' => 'Honda CR-V'],
                'show.8.type'  => ['label' => 'Vehicle 8 — badge', 'type' => 'text', 'default' => 'Crossover SUV'],
                'show.8.desc'  => ['label' => 'Vehicle 8 — text',  'type' => 'text', 'default' => 'Dependable, roomy and backed by Honda reliability.'],
                'show.9.image' => ['label' => 'Vehicle 9 — photo', 'type' => 'image', 'default' => '/assets/images/cars/chevrolet-equinox.webp'],
                'show.9.name'  => ['label' => 'Vehicle 9 — name',  'type' => 'text', 'default' => 'Chevrolet Equinox'],
                'show.9.type'  => ['label' => 'Vehicle 9 — badge', 'type' => 'text', 'default' => 'Mid-Size SUV'],
                'show.9.desc'  => ['label' => 'Vehicle 9 — text',  'type' => 'text', 'default' => 'Versatile everyday SUV with modern comfort features.'],
                'show.10.image' => ['label' => 'Vehicle 10 — photo', 'type' => 'image', 'default' => '/assets/images/cars/hyundai-accent.avif'],
                'show.10.name'  => ['label' => 'Vehicle 10 — name',  'type' => 'text', 'default' => 'Hyundai Accent'],
                'show.10.type'  => ['label' => 'Vehicle 10 — badge', 'type' => 'text', 'default' => 'Economy Saloon'],
                'show.10.desc'  => ['label' => 'Vehicle 10 — text',  'type' => 'text', 'default' => 'Budget-friendly, fuel-efficient and easy to maintain.'],
                'showcase.button' => ['label' => 'Card button label', 'type' => 'text', 'default' => 'Order This Type'],
                'showcase.note'   => ['label' => 'Closing note', 'type' => 'rich', 'default' => 'Don\'t see what you need? <a href="#order-form">Submit a custom order</a> and we\'ll source it for you.'],
            ],
            'Order form' => [
                'order.eyebrow' => ['label' => 'Section label',   'type' => 'text', 'default' => 'Place Your Order'],
                'order.heading' => ['label' => 'Section heading', 'type' => 'rich', 'default' => 'Tell Us Exactly<br>What You Want'],
                'order.text'    => ['label' => 'Paragraph',       'type' => 'text', 'default' => 'Whether it\'s a brand-new saloon, a rugged 4×4, a commercial minibus, or a luxury executive car — we\'ll find it for you. Fill in as much detail as possible so we can give you the most accurate quote.'],
            ],
        ],
    ],

    ];
    return $reg;
}
