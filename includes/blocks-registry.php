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
                'values.list' => ['label' => 'Values list', 'type' => 'lines', 'hint' => 'One value per line.', 'default' => 'Integrity & Transparency
Client-First Approach
Excellence in Service Delivery
Innovation & Continuous Improvement'],
            ],
            'Team' => [
                'team.eyebrow'  => ['label' => 'Section label',   'type' => 'text', 'default' => 'Our People'],
                'team.heading'  => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Meet the Team'],
                'team.subtitle' => ['label' => 'Section subtitle','type' => 'text', 'default' => 'Dedicated professionals committed to making your global ambitions a reality.'],

                // Team members are a repeater — see 'repeaters' below, so members can
                // be added and removed instead of filling fixed slots.
            ],
        ],
        'repeaters' => [
            'team' => [
                'label'      => 'Team members',
                'group'      => 'Team',
                'item_label' => 'Member',
                'key_field'  => 'name',
                'max'        => 30,
                'fields'     => [
                    'photo' => ['label' => 'Photo', 'type' => 'image', 'hint' => 'Square portraits look best — the card crops to a circle.'],
                    'name'  => ['label' => 'Name',  'type' => 'text'],
                    'role'  => ['label' => 'Job title', 'type' => 'text', 'hint' => 'Shown in uppercase under the name.'],
                    'bio'   => ['label' => 'Short bio', 'type' => 'text'],
                    'icon'  => ['label' => 'Icon', 'type' => 'text', 'hint' => 'Font Awesome class shown beside the job title, e.g. <code>fas fa-user-tie</code>, <code>fas fa-compass</code>, <code>fas fa-headset</code>, <code>fas fa-users</code>, <code>fas fa-briefcase</code>.'],
                ],
                'defaults' => [
                    ['photo' => '/assets/images/team/team_bright.jpg',      'name' => 'Rev. Bright Nana Nkrumah', 'role' => 'CEO',                     'bio' => 'Leading BNS Consultancy with a strategic vision for global opportunities.', 'icon' => 'fas fa-user-tie'],
                    ['photo' => '/assets/images/team/team_matthew.jpg',     'name' => 'Matthew Ananzo Quarm',     'role' => 'Travel Consultant',       'bio' => 'Expert travel guidance, planning, and destination advisory.',              'icon' => 'fas fa-compass'],
                    ['photo' => '/assets/images/team/team_bismarck.jpg',    'name' => 'Bismarck Asare',           'role' => 'Customer Service',        'bio' => 'Providing exceptional, warm support and client care.',                     'icon' => 'fas fa-headset'],
                    ['photo' => '/assets/images/team/team_dennis_real.jpg', 'name' => 'Dennis Sarfo',             'role' => 'Customer Care Director',  'bio' => 'Ensuring maximum client satisfaction across all travel programs.',         'icon' => 'fas fa-users'],
                    ['photo' => '/assets/images/team/team_anita.jpg',       'name' => 'Ms. Anita Arloo',          'role' => 'Procurement Officer',     'bio' => 'Managing procurement, partnerships, and operations.',                      'icon' => 'fas fa-briefcase'],
                    // Photo filename is role-based, not name-based: the name below is a
                    // placeholder, so naming the file after it would go stale immediately.
                    ['photo' => '/assets/images/team/team_tourism_director.jpg', 'name' => 'Jane Doe', 'role' => 'Travel Consultant and Tourism Director', 'bio' => 'Curating tourism experiences and guiding clients through every stage of their travel plans.', 'icon' => 'fas fa-compass'],
                ],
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
                // Service cards are a repeater — see 'repeaters' below.
            ],
        ],
        'repeaters' => [
            'card' => [
                'label'      => 'Service cards',
                'group'      => 'Service cards',
                'item_label' => 'Card',
                'key_field'  => 'name',
                'max'        => 30,
                'fields'     => [
                    'icon' => ['label' => 'Icon', 'type' => 'text', 'hint' => 'Font Awesome class.'],
                    'name' => ['label' => 'Title', 'type' => 'text'],
                    'desc' => ['label' => 'Description', 'type' => 'text'],
                    'link' => ['label' => 'Links to', 'type' => 'text'],
                ],
                'defaults' => [
                    ['icon' => 'fas fa-passport', 'name' => 'Visa Assistance', 'desc' => 'Expert support for tourist, business, student, and transit visa applications across multiple embassies.', 'link' => '/visa.php'],
                    ['icon' => 'fas fa-car', 'name' => 'Airport Pickup', 'desc' => 'Reliable, on-time airport pickup services in Accra and Takoradi — 24 hours, 7 days.', 'link' => '/airport-pickup.php'],
                    ['icon' => 'fas fa-car-side', 'name' => 'Car Rentals', 'desc' => 'A range of well-maintained vehicles for any trip — saloon cars, SUVs, minibuses, and more.', 'link' => '/car-rentals.php'],
                    ['icon' => 'fas fa-hotel', 'name' => 'Hotel Reservation', 'desc' => 'Personalized hotel booking — luxury, boutique, budget, and family-friendly options across Ghana and abroad.', 'link' => '/hotel-reservation.php'],
                    ['icon' => 'fas fa-umbrella-beach', 'name' => 'Tourism Packages', 'desc' => 'Carefully curated packages exploring Ghana\'s most captivating destinations and landmarks.', 'link' => '/tourism-packages.php'],
                    ['icon' => 'fas fa-id-card', 'name' => 'Passport Assistance', 'desc' => 'Full support for new passport applications, renewals, and replacements — quick and stress-free.', 'link' => '/passport.php'],
                    ['icon' => 'fas fa-briefcase', 'name' => 'Job Recruitment', 'desc' => 'Connecting qualified Ghanaians with reputable international companies in IT, healthcare, engineering and more.', 'link' => '/job-recruitment.php'],
                    ['icon' => 'fas fa-box', 'name' => 'Package Collection', 'desc' => 'Secure receipt and storage of packages shipped from abroad to Ghana — Accra and Takoradi.', 'link' => '/package-collection.php'],
                    ['icon' => 'fas fa-user-nurse', 'name' => 'Nurse Recruitment', 'desc' => 'Your gateway to a nursing career in the UK — NMC registration, English tests, job placement and visa support.', 'link' => '/nurse-recruitment.php'],
                    ['icon' => 'fas fa-bolt', 'name' => 'Electrical Training', 'desc' => 'UK Part P compliance training in partnership with Turyhoz Ltd — recognized qualifications for international careers.', 'link' => '/electrical-training.php'],
                    ['icon' => 'fas fa-city', 'name' => 'Dubai Tour', 'desc' => 'Experience the luxury, adventure, and vibrant culture of Dubai with our all-inclusive tour packages.', 'link' => '/dubai-tour.php'],
                    ['icon' => 'fas fa-globe-asia', 'name' => 'Business Trips', 'desc' => 'Expand your business globally with our Dubai & China business trip packages — factory visits, trade connections.', 'link' => '/business-trip.php'],
                ],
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
                // Clauses are a repeater — see 'repeaters' below.
            ],
        ],
        'repeaters' => [
            'clause' => [
                'label'      => 'Clauses',
                'group'      => 'Clauses',
                'item_label' => 'Clause',
                'key_field'  => 'title',
                'max'        => 40,
                'fields'     => [
                    'title' => ['label' => 'Heading', 'type' => 'text'],
                    'body' => ['label' => 'Text', 'type' => 'rich'],
                ],
                'defaults' => [
                    ['title' => 'Acceptance of Terms', 'body' => 'By engaging any service offered by BNS Consultancy, you agree to be bound by these Terms and Conditions. If you do not agree, please do not use our services. BNS Consultancy reserves the right to update these terms at any time without prior notice.'],
                    ['title' => 'Services Provided', 'body' => 'BNS Consultancy provides travel consultancy services including but not limited to: visa application assistance, airport pickup, car rentals, hotel reservations, tourism packages, passport assistance, job recruitment, package collection, nurse recruitment, and electrical training. All services are subject to availability and applicable fees.'],
                    ['title' => 'Client Responsibilities', 'body' => 'Clients are responsible for providing accurate and complete information when applying for any service. BNS Consultancy shall not be liable for delays, rejections, or losses arising from incorrect or incomplete information provided by the client.'],
                    ['title' => 'Visa Applications', 'body' => 'BNS Consultancy assists with the preparation and submission of visa applications. The final decision on any visa application rests solely with the relevant embassy or consulate. BNS Consultancy cannot guarantee visa approval and will not be held responsible for visa refusals.'],
                    ['title' => 'Fees & Payments', 'body' => 'Service fees are communicated clearly before any commitment is made. Fees are non-refundable once processing has commenced, unless otherwise agreed in writing. All fees are subject to change without prior notice.'],
                    ['title' => 'Confidentiality', 'body' => 'BNS Consultancy treats all client information as strictly confidential. We do not share personal data with third parties except where required for the delivery of services (e.g., embassy submissions, hotel bookings, airline ticketing).'],
                    ['title' => 'Limitation of Liability', 'body' => 'BNS Consultancy shall not be liable for any direct, indirect, incidental, or consequential damages arising from the use of our services, including but not limited to: visa refusals, flight cancellations, hotel issues, or delays caused by third parties.'],
                    ['title' => 'Governing Law', 'body' => 'These Terms and Conditions are governed by the laws of the Republic of Ghana. Any disputes arising from these terms shall be subject to the exclusive jurisdiction of the courts of Ghana.'],
                    ['title' => 'Contact Us', 'body' => 'For questions regarding these Terms and Conditions, please contact us at: <strong>info@bnsconsultancy.com</strong> or call <strong>+233 244 135 696</strong>.'],
                ],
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
            'Questions' => [
                // Questions are a repeater — see 'repeaters' below.
            ],
            'Closing box' => [
                'cta.heading' => ['label' => 'Heading',         'type' => 'text', 'default' => 'Still have questions?'],
                'cta.text'    => ['label' => 'Text',            'type' => 'text', 'default' => 'Our team is happy to answer any questions you have. Reach out directly.'],
                'cta.primary' => ['label' => 'Button label',    'type' => 'text', 'default' => 'Contact Us'],
                'cta.whatsapp'=> ['label' => 'WhatsApp button', 'type' => 'text', 'default' => 'WhatsApp'],
            ],
        ],
        'repeaters' => [
            'qa' => [
                'label'      => 'Questions',
                'group'      => 'Questions',
                'item_label' => 'Question',
                'key_field'  => 'question',
                'max'        => 80,
                'fields'     => [
                    'section'  => ['label' => 'Section', 'type' => 'text', 'hint' => 'Questions are grouped under this heading. Reuse the exact same wording to put several questions in one section.'],
                    'question' => ['label' => 'Question', 'type' => 'text'],
                    'answer'   => ['label' => 'Answer', 'type' => 'rich'],
                ],
                'defaults' => [
                    ['section' => 'General Questions', 'question' => 'What services does BNS Consultancy offer?', 'answer' => 'We offer a range of travel-related services, including visa application assistance, car rentals, hotel reservations, airport pickups, and curated tourism packages focused on Ghana\'s top tourist sites.'],
                    ['section' => 'General Questions', 'question' => 'How can I contact BNS Consultancy?', 'answer' => 'You can reach us by phone at +233 244 135 696 (Ghana) or +44 743 522 1725 (UK), or email us at info@bnsconsultancy.com. Alternatively, fill out the contact form on our website.'],
                    ['section' => 'General Questions', 'question' => 'What are your office hours?', 'answer' => 'Monday to Friday, 8:00 AM – 6:00 PM, and Saturday from 9:00 AM – 2:00 PM. Closed on Sundays.'],
                    ['section' => 'Visa & Documentation', 'question' => 'What types of visas can BNS Consultancy assist with?', 'answer' => 'We provide assistance with various types of visas, including tourist, business, student, and transit visas for multiple countries.'],
                    ['section' => 'Visa & Documentation', 'question' => 'How long does the visa application process take?', 'answer' => 'The processing time depends on the country and visa type. We provide an estimated timeline during your consultation.'],
                    ['section' => 'Car Rentals & Travel', 'question' => 'What cars are available for rent?', 'answer' => 'We currently offer Chevrolet Cruze, Honda CRV, Chevrolet Equinox, and Hyundai Accent. All vehicles are well-maintained and come with 24/7 customer support.'],
                    ['section' => 'Car Rentals & Travel', 'question' => 'What is required to rent a car?', 'answer' => 'You will need a valid driver\'s license, identification (passport or national ID), a guarantor, and a credit/debit card for payment.'],
                    ['section' => 'Car Rentals & Travel', 'question' => 'Where is your airport pickup service available?', 'answer' => 'Currently available in Accra (Kotoka International Airport) and Takoradi (Takoradi Airport).'],
                    ['section' => 'Car Rentals & Travel', 'question' => 'Can I book an airport pickup in advance?', 'answer' => 'Yes, we recommend booking in advance to ensure availability and a smooth experience upon arrival.'],
                    ['section' => 'Hotel Reservations & Tourism', 'question' => 'Can I book a hotel for a group or event?', 'answer' => 'Yes, we can arrange hotel bookings for groups or special events. Contact us with your requirements for a customized package.'],
                    ['section' => 'Hotel Reservations & Tourism', 'question' => 'Are there additional charges for booking a hotel through BNS Consultancy?', 'answer' => 'No, there are no hidden charges. Our hotel booking service includes the best available rates and all associated fees.'],
                    ['section' => 'Hotel Reservations & Tourism', 'question' => 'What tourist sites are included in your packages?', 'answer' => 'Our packages include top tourist sites in Ghana, such as Cape Coast Castle, Kakum National Park, Mole National Park, Wli Waterfalls, and more.'],
                    ['section' => 'Hotel Reservations & Tourism', 'question' => 'Can I customize a tourism package?', 'answer' => 'Absolutely! Our tourism packages are flexible and can be customized to suit your interests, travel dates, and budget.'],
                ],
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
                // Feature items are a repeater — see 'repeaters' below.
            ],
            'Services section' => [
                'services.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'What We Offer'],
                'services.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Our Core Services'],
                'services.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'Comprehensive travel, recruitment, and training solutions tailored for individuals and businesses.'],
                'services.button' => ['label' => 'Button label', 'type' => 'text', 'default' => 'View All Services'],
                // Service cards are a repeater — see 'repeaters' below.
            ],
            'Featured packages' => [
                'packages.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'Featured Packages'],
                'packages.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Top Travel Packages'],
                'packages.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'Explore our most popular curated travel experiences.'],
                // Package cards are a repeater — see 'repeaters' below.
            ],
            'Buy a car banner' => [
                'carbanner.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'New Service'],
                'carbanner.heading' => ['label' => 'Heading', 'type' => 'rich', 'hint' => 'The teal words are inside a span — use the </> button to change which words are highlighted.', 'default' => 'Want to <span style="color:var(--teal);">Buy a Car?</span><br>Order Any Car At All.'],
                'carbanner.text' => ['label' => 'Paragraph', 'type' => 'text', 'default' => 'Absolutely any make, model, or year—if the vehicle exists, we can source it locally or import it, handle all documentation, and deliver it straight to your door in Ghana.'],
                'carbanner.points' => ['label' => 'Bullet list', 'type' => 'lines', 'hint' => 'One per line.', 'default' => 'Any car at all — brand new or pre-owned
Sourced globally (USA, Europe, UAE, Japan)
Customs clearance & paperwork fully sorted
Delivered anywhere across Ghana'],
                'carbanner.button' => ['label' => 'Button label', 'type' => 'text', 'default' => 'Order a Car Now'],
                // Banner photos are a repeater — see 'repeaters' below.
            ],
            'Why choose us' => [
                'why.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'Why BNS?'],
                'why.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Why Choose BNS Consultancy?'],
                'why.text' => ['label' => 'Paragraph', 'type' => 'text', 'default' => 'We\'re not just a travel agency — we\'re your strategic partner. With deep expertise, personal attention, and a commitment to your success, we make every journey smooth and memorable.'],
                // Reasons are a repeater — see 'repeaters' below.
                'why.button' => ['label' => 'Button label', 'type' => 'text', 'default' => 'Learn More About Us'],
                'why.facts' => ['label' => 'Badge grid', 'type' => 'lines', 'hint' => 'One badge per line.', 'default' => 'Ghanaian & UK Based
All Visa Types
Fast Processing
WhatsApp Support
Certified Team
Data Privacy'],
            ],
            'Testimonials' => [
                'testimonials.eyebrow' => ['label' => 'Section label', 'type' => 'text', 'default' => 'Client Reviews'],
                'testimonials.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'What Our Clients Say'],
                // Reviews are a repeater — see 'repeaters' below.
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
        'repeaters' => [
            'feature' => [
                'label'      => 'Feature strip items',
                'group'      => 'Feature strip',
                'item_label' => 'Feature',
                'key_field'  => 'title',
                'max'        => 12,
                'fields'     => [
                    'icon' => ['label' => 'Icon', 'type' => 'text', 'hint' => 'Font Awesome class.'],
                    'title' => ['label' => 'Title', 'type' => 'text'],
                    'sub' => ['label' => 'Subtitle', 'type' => 'text'],
                ],
                'defaults' => [
                    ['icon' => 'fas fa-shield-alt', 'title' => 'Trusted & Reliable', 'sub' => 'Verified consultancy services'],
                    ['icon' => 'fas fa-bolt', 'title' => 'Fast Processing', 'sub' => 'Quick visa & travel solutions'],
                    ['icon' => 'fas fa-globe', 'title' => 'Global Reach', 'sub' => 'Ghana, UK & beyond'],
                    ['icon' => 'fas fa-headset', 'title' => '24/7 Support', 'sub' => 'Always here when you need us'],
                ],
            ],
            'service' => [
                'label'      => 'Service cards',
                'group'      => 'Services section',
                'item_label' => 'Card',
                'key_field'  => 'name',
                'max'        => 30,
                'fields'     => [
                    'icon' => ['label' => 'Icon', 'type' => 'text', 'hint' => 'Font Awesome class.'],
                    'name' => ['label' => 'Title', 'type' => 'text'],
                    'desc' => ['label' => 'Description', 'type' => 'text'],
                    'link' => ['label' => 'Links to', 'type' => 'text', 'hint' => 'Page the card opens, e.g. <code>/visa.php</code>.'],
                ],
                'defaults' => [
                    ['icon' => 'fas fa-passport', 'name' => 'Visa Assistance', 'desc' => 'Expert support for tourist, business, and student visa applications.', 'link' => '/visa.php'],
                    ['icon' => 'fas fa-car', 'name' => 'Airport Pickup', 'desc' => 'Professional and reliable airport pickup services 24/7.', 'link' => '/airport-pickup.php'],
                    ['icon' => 'fas fa-car-side', 'name' => 'Car Rentals', 'desc' => 'Well-maintained vehicles for any occasion or duration.', 'link' => '/car-rentals.php'],
                    ['icon' => 'fas fa-hotel', 'name' => 'Hotel Reservation', 'desc' => 'From budget to luxury, we find your perfect accommodation.', 'link' => '/hotel-reservation.php'],
                    ['icon' => 'fas fa-umbrella-beach', 'name' => 'Tourism Packages', 'desc' => 'Curated packages exploring Ghana\'s most beautiful destinations.', 'link' => '/tourism-packages.php'],
                    ['icon' => 'fas fa-id-card', 'name' => 'Passport Assistance', 'desc' => 'New passports, renewals and replacement support made easy.', 'link' => '/passport.php'],
                    ['icon' => 'fas fa-briefcase', 'name' => 'Job Recruitment', 'desc' => 'Connecting skilled Ghanaians with international opportunities.', 'link' => '/job-recruitment.php'],
                    ['icon' => 'fas fa-box', 'name' => 'Package Collection', 'desc' => 'Safe and secure package receipt and storage in Ghana.', 'link' => '/package-collection.php'],
                    ['icon' => 'fas fa-user-nurse', 'name' => 'Nurse Recruitment', 'desc' => 'Your gateway to a nursing career in the UK.', 'link' => '/nurse-recruitment.php'],
                    ['icon' => 'fas fa-bolt', 'name' => 'Electrical Training', 'desc' => 'UK-recognized Part P electrical training with Turyhoz Ltd.', 'link' => '/electrical-training.php'],
                    ['icon' => 'fas fa-city', 'name' => 'Dubai Tour', 'desc' => 'Experience the luxury and culture of Dubai.', 'link' => '/dubai-tour.php'],
                    ['icon' => 'fas fa-globe-asia', 'name' => 'Business Trip', 'desc' => 'Expand your business globally with our Dubai & China packages.', 'link' => '/business-trip.php'],
                    ['icon' => 'fas fa-car-alt', 'name' => 'Buy a Car', 'desc' => 'Order any car — new or used. We source, import and deliver across Ghana.', 'link' => '/buy-car.php'],
                ],
            ],
            'package' => [
                'label'      => 'Featured package cards',
                'group'      => 'Featured packages',
                'item_label' => 'Package',
                'key_field'  => 'title',
                'max'        => 12,
                'fields'     => [
                    'image' => ['label' => 'Photo', 'type' => 'image'],
                    'title' => ['label' => 'Title', 'type' => 'text'],
                    'text' => ['label' => 'Description', 'type' => 'text'],
                    'badge' => ['label' => 'Badge', 'type' => 'text'],
                    'icon' => ['label' => 'Badge icon', 'type' => 'text', 'hint' => 'Font Awesome class.'],
                    'colour' => ['label' => 'Badge colour', 'type' => 'text', 'hint' => 'Optional CSS colour.'],
                    'button' => ['label' => 'Button label', 'type' => 'text'],
                    'link' => ['label' => 'Links to', 'type' => 'text'],
                ],
                'defaults' => [
                    ['image' => '/assets/images/services/dubai-tour.jpg', 'title' => 'Dubai Tour Package', 'text' => 'Experience the glamour and grandeur of Dubai — luxury hotels, desert safaris, shopping, and more in a meticulously planned package.', 'badge' => 'Most Popular', 'icon' => 'fas fa-trophy', 'colour' => '', 'button' => 'Apply Now', 'link' => '/dubai-tour.php'],
                    ['image' => '/assets/images/services/business-trip.jpg', 'title' => 'China Business Trip', 'text' => 'Connect with world-class factories, discover profitable products, and learn international trade secrets in this transformative business trip to China.', 'badge' => 'Business', 'icon' => 'fas fa-globe-asia', 'colour' => 'var(--navy)', 'button' => 'Apply Now', 'link' => '/business-trip.php'],
                ],
            ],
            'why' => [
                'label'      => 'Reasons',
                'group'      => 'Why choose us',
                'item_label' => 'Point',
                'key_field'  => 'title',
                'max'        => 12,
                'fields'     => [
                    'title' => ['label' => 'Title', 'type' => 'text'],
                    'desc' => ['label' => 'Text', 'type' => 'text'],
                ],
                'defaults' => [
                    ['title' => 'Expert Guidance', 'desc' => 'Our team has deep knowledge of visa requirements, immigration laws, and travel logistics.'],
                    ['title' => 'End-to-End Support', 'desc' => 'From application to arrival — we handle every detail so you don\'t have to.'],
                    ['title' => 'Personalized Service', 'desc' => 'Each client gets dedicated attention and a customized solution.'],
                    ['title' => 'Transparent Pricing', 'desc' => 'No hidden fees — honest, upfront pricing on all our services.'],
                ],
            ],
            'testimonial' => [
                'label'      => 'Client reviews',
                'group'      => 'Testimonials',
                'item_label' => 'Review',
                'key_field'  => 'name',
                'max'        => 30,
                'fields'     => [
                    'name' => ['label' => 'Client name', 'type' => 'text'],
                    'initials' => ['label' => 'Initials', 'type' => 'text', 'hint' => 'Shown in the round avatar.'],
                    'role' => ['label' => 'Client role', 'type' => 'text'],
                    'rating' => ['label' => 'Stars', 'type' => 'text', 'hint' => 'A number from 1 to 5.'],
                    'text' => ['label' => 'Quote', 'type' => 'text'],
                ],
                'defaults' => [
                    ['name' => 'Kwame Asante', 'initials' => 'KA', 'role' => 'Business Traveler', 'rating' => '5', 'text' => 'BNS Consultancy made my Dubai business trip seamless! From visa to hotel, everything was perfectly arranged. Highly recommend!'],
                    ['name' => 'Abena Agyemang', 'initials' => 'AA', 'role' => 'Nurse Recruit', 'rating' => '5', 'text' => 'The UK nurse recruitment programme changed my life. BNS guided me through every step — from NMC registration to job offer. Forever grateful.'],
                    ['name' => 'Benjamin Adu', 'initials' => 'BA', 'role' => 'Tourist', 'rating' => '5', 'text' => 'Rented a car and booked a hotel through BNS. The whole process was smooth, transparent, and hassle-free. Great team!'],
                ],
            ],
            'bannercar' => [
                'label'      => 'Banner photos',
                'group'      => 'Buy a car banner',
                'item_label' => 'Photo',
                'key_field'  => 'name',
                'max'        => 12,
                'fields'     => [
                    'image' => ['label' => 'Photo', 'type' => 'image'],
                    'name' => ['label' => 'Name', 'type' => 'text'],
                    'type' => ['label' => 'Category', 'type' => 'text'],
                ],
                'defaults' => [
                    ['image' => '/assets/images/cars/chevrolet-cruze.jpg', 'name' => 'Chevrolet Cruze', 'type' => 'Saloon'],
                    ['image' => '/assets/images/cars/honda-crv.jpg', 'name' => 'Honda CR-V', 'type' => 'SUV'],
                    ['image' => '/assets/images/cars/chevrolet-equinox.webp', 'name' => 'Chevrolet Equinox', 'type' => 'SUV'],
                    ['image' => '/assets/images/cars/hyundai-accent.avif', 'name' => 'Hyundai Accent', 'type' => 'Economy'],
                ],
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
                'inclusions' => ['label' => 'Package inclusions', 'type' => 'lines', 'hint' => 'One per line.', 'default' => 'UAE Tourist Visa (30 Days)
Return Flight Ticket (Accra - Dubai - Accra)
4-Star Hotel Accommodation (5 Nights)
Daily Buffet Breakfast
Desert Safari with BBQ Dinner
Dubai Marina Dhow Cruise with Dinner
Half-Day Dubai City Tour
Airport Transfers in Dubai'],
            ],
            'Required documents' => [
                'docs.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Required Documents'],
                'docs.text'    => ['label' => 'Intro line',      'type' => 'text', 'default' => 'Please ensure you have scans/copies of these ready during follow-up:'],
                'documents' => ['label' => 'Required documents', 'type' => 'lines', 'hint' => 'One per line.', 'default' => 'Bio-data page of passport (valid for at least 6 months)
One recent passport-sized photograph (white background)
Proof of employment / business registration documents
Last 3 months personal bank statement'],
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
                'dubai.points' => ['label' => 'Dubai bullet list', 'type' => 'lines', 'hint' => 'One per line.', 'default' => 'Dubai Expo & Trade Shows
Supplier & Factory Meetings
Business Visa Included
Hotel & Airport Transfers
Networking Events'],
            ],
            'China card' => [
                'china.title' => ['label' => 'Card heading', 'type' => 'text', 'default' => 'China Business Trip'],
                'china.text'  => ['label' => 'Card text',    'type' => 'text', 'default' => 'Connect with world-class Chinese manufacturers in Guangzhou, Yiwu, and Shanghai. Discover profitable products, negotiate directly with suppliers, and learn the secrets of international trade.'],
                'china.points' => ['label' => 'China bullet list', 'type' => 'lines', 'hint' => 'One per line.', 'default' => 'Guangzhou & Yiwu Factory Tours
Direct Supplier Negotiations
China Visa Assistance
Hotel & Local Transport
Trade Secrets Seminar'],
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
                // Package cards are a repeater — see 'repeaters' below.
            ],
            'Destinations' => [
                'dest.eyebrow'  => ['label' => 'Section label',   'type' => 'text', 'default' => 'Popular Destinations'],
                'dest.heading'  => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Tourist Sites by Region'],
                'dest.subtitle' => ['label' => 'Section subtitle','type' => 'text', 'default' => 'Explore Ghana\'s top attractions spread across its diverse regions — each with unique history, nature, and culture.'],
                // Destinations are a repeater — see 'repeaters' below.
            ],
            'Booking form' => [
                'form.eyebrow'  => ['label' => 'Section label',    'type' => 'text', 'default' => 'Plan Your Trip'],
                'form.heading'  => ['label' => 'Section heading',  'type' => 'text', 'default' => 'Book a Tour'],
                'form.text'     => ['label' => 'Paragraph',        'type' => 'text', 'default' => 'Tell us which package or destinations interest you and our team will get in touch to arrange your perfect Ghana experience.'],
                'form.subject'  => ['label' => 'Enquiry subject',  'type' => 'text', 'hint' => 'Shows up as the subject of the message you receive.', 'default' => 'Tourism Package Booking'],
            ],
        ],
        'repeaters' => [
            'pkg' => [
                'label'      => 'Package cards',
                'group'      => 'Featured packages',
                'item_label' => 'Package',
                'key_field'  => 'title',
                'max'        => 24,
                'fields'     => [
                    'image'    => ['label' => 'Photo', 'type' => 'image'],
                    'title'    => ['label' => 'Title', 'type' => 'text'],
                    'text'     => ['label' => 'Description', 'type' => 'text'],
                    'items'    => ['label' => 'What is included', 'type' => 'lines', 'hint' => 'One item per line.'],
                    'badge'    => ['label' => 'Corner badge', 'type' => 'text'],
                    'icon'     => ['label' => 'Badge icon', 'type' => 'text', 'hint' => 'Font Awesome class, e.g. <code>fas fa-landmark</code>.'],
                    'colour'   => ['label' => 'Badge colour', 'type' => 'text', 'hint' => 'Optional CSS colour. Blank uses the default.'],
                    'fallback' => ['label' => 'Fallback photo', 'type' => 'image', 'hint' => 'Used only if the main photo fails to load.'],
                    'button'   => ['label' => 'Button label', 'type' => 'text'],
                ],
                'defaults' => [
                    ['image' => '/assets/images/tourism/cape-coast-castle.jpg', 'title' => 'Historic Ghana Tour', 'text' => 'Discover Ghana\'s rich history with guided tours of Cape Coast Castle, Elmina Castle, and other significant heritage sites along the coast.', 'items' => 'Cape Coast Castle
Elmina Castle
Assin Manso Slave River
Guided tours + Accommodation', 'badge' => 'Historic', 'icon' => 'fas fa-landmark', 'colour' => '', 'fallback' => '', 'button' => 'Book This Package'],
                    ['image' => '/assets/images/tourism/wli-falls.jpg', 'title' => 'Nature & Adventure Package', 'text' => 'Experience Ghana\'s wildlife, breathtaking landscapes, and natural beauty through Kakum National Park, Wli Waterfalls, and Mole National Park.', 'items' => 'Kakum National Park
Wli Waterfalls
Mole National Park
Transportation included', 'badge' => 'Adventure', 'icon' => 'fas fa-hiking', 'colour' => 'var(--teal)', 'fallback' => '/assets/images/tourism/afadjato.jpg', 'button' => 'Book This Package'],
                    ['image' => '/assets/images/tourism/monkey-sanctuary.jpg', 'title' => 'Cultural Experience Tour', 'text' => 'Immerse yourself in Ghanaian culture with visits to traditional villages, craft markets, and festivals featuring local dance and traditional cuisine.', 'items' => 'Traditional village visits
Craft markets & festivals
Cultural dance performances
Traditional cuisine experiences', 'badge' => 'Cultural', 'icon' => 'fas fa-masks-theater', 'colour' => '#8B4513', 'fallback' => '/assets/images/tourism/museum.jpg', 'button' => 'Book This Package'],
                    ['image' => '/assets/images/tourism/kokrobite-beach.webp', 'title' => 'Beach Getaway Package', 'text' => 'Relax on the beautiful beaches of Ghana with our beach getaway package, featuring stays at resorts in Ada Foah, Busua Beach, and Cape Coast.', 'items' => 'Ada Foah Resort Stay
Busua Beach
Cape Coast Beach
Kokrobite Beach visit', 'badge' => 'Beach', 'icon' => 'fas fa-umbrella-beach', 'colour' => '#1a7fc1', 'fallback' => '', 'button' => 'Book This Package'],
                ],
            ],
            'dest' => [
                'label'      => 'Destinations',
                'group'      => 'Destinations',
                'item_label' => 'Destination',
                'key_field'  => 'title',
                'max'        => 80,
                'fields'     => [
                    'region'   => ['label' => 'Region', 'type' => 'text', 'hint' => 'Destinations are grouped under this heading. Reuse the exact same wording to put several sites in one region.'],
                    'image'    => ['label' => 'Photo', 'type' => 'image'],
                    'title'    => ['label' => 'Site name', 'type' => 'text'],
                    'desc'     => ['label' => 'Description', 'type' => 'text'],
                    'fallback' => ['label' => 'Fallback photo', 'type' => 'image', 'hint' => 'Used only if the main photo fails to load.'],
                ],
                'defaults' => [
                    ['region' => 'Greater Accra Region', 'image' => '/assets/images/tourism/museum.jpg', 'title' => 'Kwame Nkrumah Museum & Mausoleum', 'desc' => 'Ghana\'s founding father\'s final resting place and a monument to the country\'s independence journey.', 'fallback' => ''],
                    ['region' => 'Greater Accra Region', 'image' => '/assets/images/tourism/ada-foah.jpg', 'title' => 'Ada Foah Beach Resort', 'desc' => 'A scenic estuary where the Volta River meets the sea — popular for water sports and relaxation.', 'fallback' => ''],
                    ['region' => 'Greater Accra Region', 'image' => '/assets/images/tourism/legon-gardens.jpg', 'title' => 'Legon Botanical Gardens', 'desc' => 'A serene green oasis on the University of Ghana campus with rich tropical flora and peaceful walking trails.', 'fallback' => ''],
                    ['region' => 'Greater Accra Region', 'image' => '/assets/images/tourism/kokrobite-beach.webp', 'title' => 'Kokrobite Beach', 'desc' => 'A lively beach community known for its Afrobeat music, drumming circles, and relaxed beach vibes.', 'fallback' => ''],
                    ['region' => 'Central Region', 'image' => '/assets/images/tourism/cape-coast-castle.jpg', 'title' => 'Cape Coast Castle', 'desc' => 'A UNESCO World Heritage Site — a deeply moving monument to the transatlantic slave trade history.', 'fallback' => ''],
                    ['region' => 'Central Region', 'image' => '/assets/images/tourism/elmina-castle.jpg', 'title' => 'Elmina Castle', 'desc' => 'Built by the Portuguese in 1482, the oldest European building in sub-Saharan Africa, rich with colonial history.', 'fallback' => ''],
                    ['region' => 'Central Region', 'image' => '/assets/images/tourism/hans-cottage.jpg', 'title' => 'Hans Cottage Botel', 'desc' => 'A unique eco-resort built over a crocodile lagoon, offering an unforgettable lakeside dining experience.', 'fallback' => ''],
                    ['region' => 'Central Region', 'image' => '/assets/images/tourism/posuban-shrines.webp', 'title' => 'Posuban Shrines (Asafo)', 'desc' => 'Brightly coloured military shrines of the Fante people, each one unique and architecturally striking.', 'fallback' => ''],
                    ['region' => 'Central Region', 'image' => '/assets/images/tourism/assin-manso.jpg', 'title' => 'Assin Manso Slave River', 'desc' => 'The last bathing place of enslaved Africans before embarkation — a poignant and historical site.', 'fallback' => ''],
                    ['region' => 'Central Region', 'image' => '/assets/images/tourism/bee-centre.jpg', 'title' => 'Stingless Bee Centre', 'desc' => 'A unique ecotourism experience showcasing Ghana\'s stingless bees and their medicinal honey production.', 'fallback' => ''],
                    ['region' => 'Volta Region', 'image' => '/assets/images/tourism/afadjato.jpg', 'title' => 'Mount Afadjato', 'desc' => 'Ghana\'s highest mountain at 885m — a challenging and rewarding trek with panoramic views of the landscape.', 'fallback' => ''],
                    ['region' => 'Volta Region', 'image' => '/assets/images/tourism/amedzofe.jpg', 'title' => 'Amedzofe Village', 'desc' => 'A misty mountaintop village with spectacular views, known for its waterfall and serene highland environment.', 'fallback' => ''],
                    ['region' => 'Volta Region', 'image' => '/assets/images/tourism/wli-falls.jpg', 'title' => 'Wli Waterfalls', 'desc' => 'West Africa\'s highest waterfall, a stunning natural wonder hidden in a lush forest accessible by a scenic hike.', 'fallback' => '/assets/images/tourism/afadjato.jpg'],
                    ['region' => 'Volta Region', 'image' => '/assets/images/tourism/monkey-sanctuary.jpg', 'title' => 'Tafi Atome Monkey Sanctuary', 'desc' => 'A community-managed wildlife sanctuary where sacred Mona monkeys roam freely among villagers.', 'fallback' => '/assets/images/tourism/museum.jpg'],
                    ['region' => 'Volta Region', 'image' => '/assets/images/tourism/crocodile-pond.jpg', 'title' => 'Akatekyi Crocodile Pond', 'desc' => 'A sacred crocodile pond where these revered creatures live in harmony with the local community.', 'fallback' => '/assets/images/tourism/hans-cottage.jpg'],
                    ['region' => 'Volta Region', 'image' => '/assets/images/tourism/umbrella-rock.webp', 'title' => 'Umbrella Rock', 'desc' => 'A striking rock formation in the Volta Region offering panoramic views of the surrounding highlands.', 'fallback' => ''],
                    ['region' => 'Volta Region', 'image' => '/assets/images/tourism/stilt-village.jpg', 'title' => 'Nzulezu Stilt Village', 'desc' => 'A traditional village built entirely on Lake Tadane, accessible only by canoe — a truly unique experience.', 'fallback' => '/assets/images/tourism/ada-foah.jpg'],
                ],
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
                // Vehicles are a repeater — see 'repeaters' below.
                'fleet.price_suffix' => ['label' => 'Price suffix', 'type' => 'text', 'default' => '/ for rate'],
                'fleet.button'       => ['label' => 'Card button label', 'type' => 'text', 'default' => 'Book Now'],
            ],
            'Benefits strip' => [
                // Benefits are a repeater — see 'repeaters' below.
            ],
            'How it works' => [
                'how.eyebrow' => ['label' => 'Section label',   'type' => 'text', 'default' => 'How It Works'],
                'how.heading' => ['label' => 'Section heading', 'type' => 'text', 'default' => 'Easy Booking, Smooth Ride'],
                'how.text'    => ['label' => 'Paragraph',       'type' => 'text', 'default' => 'Whether you\'re a business traveler, tourist, or a local needing a reliable car, our process is simple and stress-free. No hidden fees, no surprises.'],
                // Steps are a repeater — see 'repeaters' below.
                'note.title' => ['label' => 'Note box — title', 'type' => 'text', 'default' => 'Driver Included'],
                'note.text'  => ['label' => 'Note box — text',  'type' => 'text', 'default' => 'All our rentals come with an experienced, professional driver familiar with routes across Accra, Takoradi, and beyond.'],
            ],
            'Booking form' => [
                'form.heading'  => ['label' => 'Form heading',  'type' => 'text', 'default' => 'Book a Vehicle'],
                'form.subtitle' => ['label' => 'Form subtitle', 'type' => 'text', 'default' => 'We\'ll confirm your booking within a few hours'],
            ],
        ],
        'repeaters' => [
            'fleet' => [
                'label'      => 'Vehicles in the fleet',
                'group'      => 'Fleet',
                'item_label' => 'Vehicle',
                'key_field'  => 'name',
                'max'        => 40,
                'fields'     => [
                    'image'        => ['label' => 'Photo', 'type' => 'image'],
                    'name'         => ['label' => 'Name',  'type' => 'text'],
                    'type'         => ['label' => 'Category', 'type' => 'text', 'hint' => 'Small line under the name, e.g. "Executive Saloon".'],
                    'badge'        => ['label' => 'Corner badge', 'type' => 'text'],
                    'badge_colour' => ['label' => 'Badge colour', 'type' => 'text', 'hint' => 'Optional CSS colour, e.g. <code>#0a5c36</code>. Leave blank for the default teal.'],
                    'price'        => ['label' => 'Price', 'type' => 'text'],
                    'specs'        => ['label' => 'Spec chips', 'type' => 'lines', 'hint' => 'One per line. Write <code>icon | label</code> to choose the icon, e.g. <code>fas fa-snowflake | AC</code>.'],
                ],
                'defaults' => [
                    ['image' => '/assets/images/cars/chevrolet-cruze.jpg',    'name' => 'Chevrolet Cruze',   'type' => 'Executive Saloon', 'badge' => 'Saloon',  'badge_colour' => '', 'price' => 'Contact Us', 'specs' => "fas fa-user-friends | 5 Seats\nfas fa-snowflake | AC\nfas fa-gas-pump | Petrol"],
                    ['image' => '/assets/images/cars/honda-crv.jpg',          'name' => 'Honda CR-V',        'type' => 'Compact SUV',      'badge' => 'SUV',     'badge_colour' => '', 'price' => 'Contact Us', 'specs' => "fas fa-user-friends | 5 Seats\nfas fa-snowflake | AC\nfas fa-road | AWD"],
                    ['image' => '/assets/images/cars/chevrolet-equinox.webp', 'name' => 'Chevrolet Equinox', 'type' => 'Mid-Size SUV',     'badge' => 'SUV',     'badge_colour' => '', 'price' => 'Contact Us', 'specs' => "fas fa-user-friends | 5 Seats\nfas fa-snowflake | AC\nfas fa-suitcase | Spacious"],
                    ['image' => '/assets/images/cars/hyundai-accent.avif',    'name' => 'Hyundai Accent',    'type' => 'Economy Sedan',    'badge' => 'Economy', 'badge_colour' => '#0a5c36', 'price' => 'Contact Us', 'specs' => "fas fa-user-friends | 5 Seats\nfas fa-snowflake | AC\nfas fa-leaf | Fuel Efficient"],
                ],
            ],
            'benefit' => [
                'label'      => 'Benefits',
                'group'      => 'Benefits strip',
                'item_label' => 'Benefit',
                'key_field'  => 'title',
                'max'        => 12,
                'fields'     => [
                    'icon'  => ['label' => 'Icon', 'type' => 'text', 'hint' => 'Font Awesome class, e.g. <code>fas fa-tools</code>.'],
                    'title' => ['label' => 'Title', 'type' => 'text'],
                    'text'  => ['label' => 'Text',  'type' => 'text'],
                ],
                'defaults' => [
                    ['icon' => 'fas fa-tools',           'title' => 'Well-Maintained',    'text' => 'Every vehicle undergoes routine checks before each rental.'],
                    ['icon' => 'fas fa-calendar-alt',    'title' => 'Flexible Packages',  'text' => 'Daily, weekly, and monthly rental options to fit any schedule.'],
                    ['icon' => 'fas fa-map-marker-alt',  'title' => 'Pickup or Delivery', 'text' => 'Collect from our office or we deliver directly to you.'],
                    ['icon' => 'fas fa-headset',         'title' => '24/7 Support',       'text' => 'Round-the-clock assistance and roadside support on every trip.'],
                ],
            ],
            'step' => [
                'label'      => 'Booking steps',
                'group'      => 'How it works',
                'item_label' => 'Step',
                'key_field'  => 'title',
                'max'        => 12,
                'fields'     => [
                    'title' => ['label' => 'Title', 'type' => 'text'],
                    'text'  => ['label' => 'Text',  'type' => 'text'],
                ],
                'defaults' => [
                    ['title' => 'Select Your Vehicle',    'text' => 'Browse our fleet above and pick the car that suits your trip — size, style, or budget.'],
                    ['title' => 'Send a Booking Request', 'text' => 'Fill out the form with your preferred vehicle, travel dates, and pickup location.'],
                    ['title' => 'Receive Confirmation',   'text' => 'Our team will confirm availability and pricing within a few hours.'],
                    ['title' => 'Drive with Confidence',  'text' => 'Enjoy your journey backed by 24/7 roadside assistance and full customer support.'],
                ],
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
                // Process steps are a repeater — see 'repeaters' below.
            ],
            'Brands' => [
                'brands.eyebrow'  => ['label' => 'Section label',    'type' => 'text', 'default' => 'Brands'],
                'brands.heading'  => ['label' => 'Section heading',  'type' => 'text', 'default' => 'Any Type of Vehicle, Any Brand'],
                'brands.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'From luxury saloons and family SUVs to heavy-duty pickups, commercial vans, hatchbacks, and electric vehicles—we can source absolutely any type of vehicle from any manufacturer globally.'],
                'brands' => ['label' => 'Brand pills', 'type' => 'lines', 'hint' => 'One brand per line.', 'default' => 'Toyota
Honda
Hyundai
Mercedes
BMW
Ford
Chevrolet
Nissan
Lexus
Kia
Volkswagen
Other…'],
            ],
            'Vehicle showcase' => [
                'showcase.eyebrow'  => ['label' => 'Section label',    'type' => 'text', 'default' => 'Available Types'],
                'showcase.heading'  => ['label' => 'Section heading',  'type' => 'text', 'default' => 'Any Type of Car Sourced'],
                'showcase.subtitle' => ['label' => 'Section subtitle', 'type' => 'text', 'default' => 'Saloons, hatchbacks, compact crossovers, full-size SUVs, pickups, electric cars, or commercial vans—we cover every category.'],
                // The vehicle cards are a repeater — see the 'repeaters' key below,
                // which lets an admin add and remove cards rather than filling fixed slots.
                'showcase.button' => ['label' => 'Card button label', 'type' => 'text', 'default' => 'Order This Type'],
                'showcase.note'   => ['label' => 'Closing note', 'type' => 'rich', 'default' => 'Don\'t see what you need? <a href="#order-form">Submit a custom order</a> and we\'ll source it for you.'],
            ],
            'Order form' => [
                'order.eyebrow' => ['label' => 'Section label',   'type' => 'text', 'default' => 'Place Your Order'],
                'order.heading' => ['label' => 'Section heading', 'type' => 'rich', 'default' => 'Tell Us Exactly<br>What You Want'],
                'order.text'    => ['label' => 'Paragraph',       'type' => 'text', 'default' => 'Whether it\'s a brand-new saloon, a rugged 4×4, a commercial minibus, or a luxury executive car — we\'ll find it for you. Fill in as much detail as possible so we can give you the most accurate quote.'],
            ],
        ],
        'repeaters' => [
            'show' => [
                'label'      => 'Vehicle cards',
                'group'      => 'Vehicle showcase',
                'item_label' => 'Vehicle',
                'key_field'  => 'name',
                'max'        => 40,
                'fields'     => [
                    'image' => ['label' => 'Photo', 'type' => 'image'],
                    'name'  => ['label' => 'Name',  'type' => 'text'],
                    'type'  => ['label' => 'Badge', 'type' => 'text', 'hint' => 'The small label over the photo, e.g. "Luxury SUV".'],
                    'desc'  => ['label' => 'Description', 'type' => 'text'],
                ],
                'defaults' => [
                    ['image' => '/assets/images/cars/bmw-5-series.jpg',        'name' => 'BMW 5 Series',        'type' => 'Executive Saloon', 'desc' => 'Comfort, performance and prestige in one elegant package.'],
                    ['image' => '/assets/images/cars/toyota-land-cruiser.jpg', 'name' => 'Toyota Land Cruiser', 'type' => 'Full-Size SUV',    'desc' => 'The ultimate off-road SUV with legendary reliability.'],
                    ['image' => '/assets/images/cars/mercedes-gle.jpg',        'name' => 'Mercedes GLE',        'type' => 'Luxury SUV',       'desc' => 'Unmatched refinement and cutting-edge tech for every journey.'],
                    ['image' => '/assets/images/cars/lexus-lx.jpg',            'name' => 'Lexus LX',            'type' => 'Premium SUV',      'desc' => 'Top-tier luxury with exceptional off-road capability.'],
                    ['image' => '/assets/images/cars/hyundai-tucson.jpg',      'name' => 'Hyundai Tucson',      'type' => 'Compact SUV',      'desc' => 'Stylish, fuel-efficient and perfect for city and highway.'],
                    ['image' => '/assets/images/cars/nissan-pathfinder.jpg',   'name' => 'Nissan Pathfinder',   'type' => 'Family SUV',       'desc' => 'Spacious 7-seater built for family adventures.'],
                    ['image' => '/assets/images/cars/chevrolet-cruze.jpg',     'name' => 'Chevrolet Cruze',     'type' => 'Compact Saloon',   'desc' => 'Sleek styling with a smooth, economical drive.'],
                    ['image' => '/assets/images/cars/honda-crv.jpg',           'name' => 'Honda CR-V',          'type' => 'Crossover SUV',    'desc' => 'Dependable, roomy and backed by Honda reliability.'],
                    ['image' => '/assets/images/cars/chevrolet-equinox.webp',  'name' => 'Chevrolet Equinox',   'type' => 'Mid-Size SUV',     'desc' => 'Versatile everyday SUV with modern comfort features.'],
                    ['image' => '/assets/images/cars/hyundai-accent.avif',     'name' => 'Hyundai Accent',      'type' => 'Economy Saloon',   'desc' => 'Budget-friendly, fuel-efficient and easy to maintain.'],
                ],
            ],
            'hiw' => [
                'label'      => 'Process steps',
                'group'      => 'How it works',
                'item_label' => 'Step',
                'key_field'  => 'title',
                'max'        => 12,
                'fields'     => [
                    'title' => ['label' => 'Title', 'type' => 'text'],
                    'text' => ['label' => 'Text', 'type' => 'text'],
                    'icon' => ['label' => 'Icon', 'type' => 'text', 'hint' => 'Font Awesome class.'],
                ],
                'defaults' => [
                    ['title' => 'Submit Your Order', 'text' => 'Fill in the order form with the car make, model, year, colour, and any special requirements.', 'icon' => 'fas fa-clipboard-list'],
                    ['title' => 'We Source the Car', 'text' => 'Our team searches local and international markets to find the best match for your specifications and budget.', 'icon' => 'fas fa-search'],
                    ['title' => 'Get a Quote', 'text' => 'We send you a transparent, all-inclusive quote covering the vehicle price, shipping, and duties — no surprises.', 'icon' => 'fas fa-file-invoice-dollar'],
                    ['title' => 'Delivery to You', 'text' => 'Once you confirm and pay, we handle import clearance and deliver the car directly to your location in Ghana.', 'icon' => 'fas fa-truck'],
                ],
            ],
        ],
    ],

    ];
    return $reg;
}
