<?php
include '../admin/includes/auth_session.php';
require '../admin/db.php';
include 'includes/header.php';

// Fetch Content
$contact_cards = $conn->query("SELECT * FROM section_items WHERE page='contact' AND section_key='contact_info'");
$ccards = [];
while ($row = $contact_cards->fetch_assoc())
    $ccards[] = $row;
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="page-title">
                    <i class="fas fa-envelope me-3"></i>
                    Contact Us
                </h1>
                <p class="page-subtitle">Get in touch and start your gaming journey</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="contact-info py-5">
    <div class="container">
        <?php $contact_section = $conn->query("SELECT * FROM page_sections WHERE page='contact' AND section_key='contact_info'")->fetch_assoc(); ?>
        <?php if ($contact_section && ($contact_section['title'] || $contact_section['subtitle'] || $contact_section['content'])): ?>
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <?php if ($contact_section['title']): ?>
                        <h2 class="section-title"><?php echo $contact_section['title']; ?></h2><?php endif; ?>
                    <?php if ($contact_section['subtitle']): ?>
                        <p class="section-subtitle"><?php echo $contact_section['subtitle']; ?></p><?php endif; ?>
                    <?php if ($contact_section['content']): ?>
                        <p class="mt-3"><?php echo nl2br($contact_section['content']); ?></p><?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if (!empty($ccards)): ?>
                <?php foreach ($ccards as $card): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="contact-card text-center h-100">
                            <div class="contact-icon">
                                <i class="<?php echo $card['icon_class']; ?>"></i>
                            </div>
                            <h5><?php echo $card['title']; ?></h5>
                            <p><?php echo nl2br($card['description']); ?></p>
                            <?php if ($card['link_url']): ?>
                                <a href="<?php echo $card['link_url']; ?>" class="btn btn-outline-primary btn-sm mt-3">View
                                    Details</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">No contact info available.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Contact Form & Hours -->
<section id="contact" class="contact-form-section py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="contact-form-wrapper">
                    <h2 class="section-title">Send Us a Message</h2>
                    <p class="section-subtitle">We'd love to hear from you. Send us a message and we'll respond as
                        soon as possible.</p>

                    <form class="contact-form" id="contactForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="firstName" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="lastName" required>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <select class="form-select" id="subject" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="booking">Booking/Reservation</option>
                                <option value="event">Private Event</option>
                                <option value="tournament">Tournament Information</option>
                                <option value="membership">Membership</option>
                                <option value="support">Technical Support</option>
                                <option value="feedback">Feedback</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5"
                                placeholder="Tell us how we can help you..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="newsletter">
                                <label class="form-check-label" for="newsletter">
                                    Subscribe to our newsletter for updates on events and special offers
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div id="hours-detail" class="hours-info">
                    <h3 class="text-center">Operating Hours</h3>
                    <div class="hours-card">
                        <div class="hours-header">
                            <h5><i class="fas fa-clock text-accent me-2"></i>We're Always Open!</h5>
                            <p>24 hours a day, 7 days a week</p>
                        </div>

                        <div class="hours-details">
                            <div class="hours-section">
                                <h6 class="text-center">Peak Hours</h6>
                                <div class="hours-list">
                                    <div class="hours-item">
                                        <span>Friday - Saturday</span>
                                        <span>6:00 PM - 2:00 AM</span>
                                    </div>
                                    <div class="hours-item">
                                        <span>Weekend Afternoons</span>
                                        <span>12:00 PM - 6:00 PM</span>
                                    </div>
                                </div>
                            </div>

                            <div class="hours-section">
                                <h6 class="text-center">Special Services</h6>
                                <div class="hours-list">
                                    <div class="hours-item">
                                        <span>Tournament Desk</span>
                                        <span>Daily 4:00 PM - 12:00 AM</span>
                                    </div>
                                    <div class="hours-item">
                                        <span>Game Library</span>
                                        <span>24/7 Self-Service</span>
                                    </div>
                                    <div class="hours-item">
                                        <span>Food & Beverages</span>
                                        <span>24/7 Vending & Delivery</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="quick-contact">
                        <h5 class="text-center">Quick Contact</h5>
                        <div class="quick-contact-buttons">
                            <a href="#" class="btn btn-outline-primary mb-2 w-100">
                                <i class="fas fa-phone me-2"></i>Call Now
                            </a>
                            <a href="#" class="btn btn-outline-primary mb-2 w-100">
                                <i class="fas fa-envelope me-2"></i>Email Us
                            </a>
                            <a href="#" class="btn btn-primary w-100">
                                <i class="fab fa-discord me-2"></i>Join Discord
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section id="map" class="map-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-4">
                <h2 class="section-title">Find Us</h2>
                <p class="section-subtitle">Located in the heart of the gaming district</p>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="location-features">
                    <div class="row g-4 text-center">
                        <div class="col-md-3">
                            <div class="location-feature">
                                <i class="fas fa-parking text-accent"></i>
                                <h6>Free Parking</h6>
                                <p>Ample parking available</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="location-feature">
                                <i class="fas fa-bus text-accent"></i>
                                <h6>Public Transport</h6>
                                <p>Bus stop 2 minutes away</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="location-feature">
                                <i class="fas fa-wheelchair text-accent"></i>
                                <h6>Accessible</h6>
                                <p>Wheelchair accessible</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="location-feature">
                                <i class="fas fa-utensils text-accent"></i>
                                <h6>Food Nearby</h6>
                                <p>Restaurants within walking distance</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Quick answers to common questions</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq1">
                                Do I need to make a reservation?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                While walk-ins are welcome, we recommend making a reservation especially during peak
                                hours (Friday-Saturday evenings) to guarantee your preferred gaming setup. You can
                                book online, call us, or use our mobile app.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq2">
                                What are your rates?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                PC Gaming: ₱50/hour, Console Gaming: ₱60/hour, Board Games: ₱40/hour. We also offer
                                day passes (₱1000 for 12 hours) and monthly memberships (₱25,000 unlimited). Group
                                discounts and student rates available.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq3">
                                Can I bring my own food and drinks?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Outside food and drinks are not permitted, but we have a full selection of snacks,
                                meals, and beverages available for purchase. We also offer food delivery
                                partnerships with local restaurants.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq4">
                                Do you host private events?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We host birthday parties, corporate events, team building activities, and
                                private tournaments. Contact our events team to discuss your needs and get a custom
                                quote.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq5">
                                What safety measures do you have?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We maintain a clean environment with regular sanitization, have security cameras
                                throughout the facility, and trained staff on-site 24/7. All equipment is regularly
                                cleaned and maintained.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>