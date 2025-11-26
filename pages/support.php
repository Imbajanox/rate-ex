<?php
require_once __DIR__ . '/../includes/header.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $company = $_POST['company'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    $priority = $_POST['priority'] ?? 'medium';

    // Validate and sanitize inputs
    $name = htmlspecialchars(trim($name));
    $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    $company = htmlspecialchars(trim($company));
    $subject = htmlspecialchars(trim($subject));
    $message = htmlspecialchars(trim($message));

    $form_error = '';
    $form_success = '';

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $form_error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'Please enter a valid email address.';
    } else {
        // Here you would typically send an email or save to database
        // For demo purposes, we'll just show a success message
        $form_success = 'Thank you for your message. Our support team will respond within 24 hours.';

        // Clear form fields
        $name = $email = $company = $subject = $message = '';
    }
}
?>

<!-- Main Content -->
<main class="enterprise-main">
    <!-- Support Hero Section -->
    <section class="hero-section support-hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Customer Support
                    <span class="highlight">24/7 Enterprise Assistance</span>
                </h1>
                <p class="hero-description">
                    Dedicated support team ready to assist with your enterprise currency exchange needs. Get expert help anytime, anywhere.
                </p>
            </div>

            <div class="support-features">
                <div class="feature">
                    <i class="fas fa-clock"></i>
                    <span>24/7 Support</span>
                </div>
                <div class="feature">
                    <i class="fas fa-headset"></i>
                    <span>Dedicated Team</span>
                </div>
                <div class="feature">
                    <i class="fas fa-globe"></i>
                    <span>Global Coverage</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Section -->
    <section class="support-section">
        <div class="converter-container">
            <div class="support-grid">
                <!-- Contact Form -->
                <div class="contact-form-section">
                    <div class="form-card">
                        <h2>Contact Support</h2>
                        <p>Fill out the form below and our enterprise support team will get back to you within 24 hours.</p>

                        <?php if (!empty($form_error)): ?>
                            <div class="form-error">
                                <i class="fas fa-exclamation-triangle"></i>
                                <?php echo $form_error; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($form_success)): ?>
                            <div class="form-success">
                                <i class="fas fa-check-circle"></i>
                                <?php echo $form_success; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="contact-form">
                            <input type="hidden" name="contact_form" value="1">

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name">Full Name *</label>
                                    <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($name ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email Address *</label>
                                    <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="company">Company Name</label>
                                    <input type="text" id="company" name="company" value="<?php echo htmlspecialchars($company ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="priority">Priority Level</label>
                                    <select id="priority" name="priority">
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                        <option value="critical">Critical</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <input type="text" id="subject" name="subject" required value="<?php echo htmlspecialchars($subject ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                            </div>

                            <button type="submit" class="submit-btn">
                                <i class="fas fa-paper-plane"></i>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Support Options -->
                <div class="support-options-section">
                    <div class="support-card">
                        <h3>Quick Support Options</h3>
                        <div class="support-options">
                            <div class="support-option">
                                <div class="option-icon phone">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="option-content">
                                    <h4>Phone Support</h4>
                                    <p>+1 (888) 123-4567</p>
                                    <span class="availability">Available 24/7</span>
                                </div>
                            </div>

                            <div class="support-option">
                                <div class="option-icon email">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="option-content">
                                    <h4>Email Support</h4>
                                    <p>enterprise@financehub.com</p>
                                    <span class="availability">Response within 2 hours</span>
                                </div>
                            </div>

                            <div class="support-option">
                                <div class="option-icon chat">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div class="option-content">
                                    <h4>Live Chat</h4>
                                    <p>Chat with our team</p>
                                    <span class="availability available">Available now</span>
                                </div>
                            </div>

                            <div class="support-option">
                                <div class="option-icon video">
                                    <i class="fas fa-video"></i>
                                </div>
                                <div class="option-content">
                                    <h4>Video Call</h4>
                                    <p>Schedule a consultation</p>
                                    <span class="availability">By appointment</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Enterprise Benefits -->
                    <div class="support-card">
                        <h3>Enterprise Benefits</h3>
                        <div class="benefits-list">
                            <div class="benefit-item">
                                <i class="fas fa-users"></i>
                                <div>
                                    <h4>Dedicated Account Manager</h4>
                                    <p>Personal support from your dedicated account manager</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-graduation-cap"></i>
                                <div>
                                    <h4>Priority Training</h4>
                                    <p>Comprehensive training for your team members</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-cogs"></i>
                                <div>
                                    <h4>Custom Integration</h4>
                                    <p>Tailored solutions for your specific needs</p>
                                </div>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-chart-line"></i>
                                <div>
                                    <h4>Advanced Analytics</h4>
                                    <p>Detailed reporting and insights for your business</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="faq-section">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <div class="faq-categories">
                    <div class="faq-category">
                        <h3>Getting Started</h3>
                        <div class="faq-list">
                            <div class="faq-item">
                                <button class="faq-question">
                                    How do I open an enterprise account?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>To open an enterprise account, contact our sales team through the form above or call us directly. We'll guide you through the onboarding process, which typically takes 1-2 business days. You'll need to provide company information, compliance documentation, and complete our risk assessment questionnaire.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question">
                                    What are the pricing plans for enterprise clients?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>We offer custom pricing based on your transaction volume and specific needs. Our enterprise plans include volume discounts, dedicated support, custom integrations, and advanced analytics features. Contact our sales team for a personalized quote based on your requirements.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question">
                                    How quickly can I start using the platform?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Once your account is approved and set up, you can start using the platform immediately. The initial setup typically takes 1-2 business days, including account verification, API setup (if needed), and team training. Most clients are fully operational within 48 hours of approval.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="faq-category">
                        <h3>Technical Support</h3>
                        <div class="faq-list">
                            <div class="faq-item">
                                <button class="faq-question">
                                    What API support is available?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>We provide comprehensive API support including REST and WebSocket APIs, detailed documentation, SDKs in multiple programming languages, sandbox environments for testing, and dedicated technical support. Our API supports real-time rates, automated conversions, bulk transactions, and advanced analytics.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question">
                                    Is there a sandbox environment for testing?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Yes, we provide a full-featured sandbox environment that mirrors the production platform. You can test all features including API integrations, real-time rates, transactions, and reporting without using real money. The sandbox is automatically provisioned when you open an enterprise account.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question">
                                    What are the system requirements?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Our platform is web-based and requires only a modern web browser (Chrome, Firefox, Safari, Edge). For API integrations, any language that can make HTTP requests will work. We recommend a stable internet connection and HTTPS for all API communications.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="faq-category">
                        <h3>Security & Compliance</h3>
                        <div class="faq-list">
                            <div class="faq-item">
                                <button class="faq-question">
                                    How secure is the platform?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>We use bank-level security including 256-bit SSL encryption, two-factor authentication, regular security audits, and compliance with international security standards. All data is encrypted at rest and in transit, and we maintain SOC 2 Type II and ISO 27001 certifications.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question">
                                    Are you compliant with regulations?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Yes, we comply with all relevant financial regulations including KYC, AML, GDPR, and local requirements. We maintain partnerships with regulated financial institutions and undergo regular compliance audits. Our compliance team stays updated on all regulatory changes.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question">
                                    What happens during a service outage?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>We maintain 99.9% uptime with redundant systems across multiple regions. In case of scheduled maintenance or unexpected outages, we provide advance notification via email and status page updates. Critical features have fallback mechanisms and we have a comprehensive disaster recovery plan.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="faq-category">
                        <h3>Billing & Payments</h3>
                        <div class="faq-list">
                            <div class="faq-item">
                                <button class="faq-question">
                                    How are fees calculated?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Fees are typically calculated as a small percentage of transaction volume, with volume discounts available for enterprise clients. We offer transparent pricing with no hidden fees. Some clients prefer flat-rate pricing for predictable costs, which we can arrange based on your usage patterns.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question">
                                    What payment methods are accepted?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>We accept various payment methods including bank transfers (ACH, SWIFT), credit/debit cards, and digital payment platforms. Enterprise clients can also set up credit terms and automated billing. All payments are processed through secure, PCI-compliant payment processors.</p>
                                </div>
                            </div>

                            <div class="faq-item">
                                <button class="faq-question">
                                    Can I get detailed invoices and reports?
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="faq-answer">
                                    <p>Yes, you'll receive detailed monthly invoices with breakdown of all transactions, fees, and taxes. Our platform also provides real-time reporting, customizable exports, and API access to transaction data. We can provide custom reporting formats to integrate with your accounting systems.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resources Section -->
            <div class="resources-section">
                <h2 class="section-title">Additional Resources</h2>
                <div class="resources-grid">
                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4>Documentation</h4>
                        <p>Comprehensive guides, API documentation, and technical resources</p>
                        <a href="#" class="resource-link">Browse Documentation →</a>
                    </div>

                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-video"></i>
                        </div>
                        <h4>Video Tutorials</h4>
                        <p>Step-by-step video guides for platform features and best practices</p>
                        <a href="#" class="resource-link">Watch Tutorials →</a>
                    </div>

                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Training Programs</h4>
                        <p>Structured training for your team on platform usage and best practices</p>
                        <a href="#" class="resource-link">Learn More →</a>
                    </div>

                    <div class="resource-card">
                        <div class="resource-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h4>Blog & Insights</h4>
                        <p>Industry insights, market analysis, and platform updates</p>
                        <a href="#" class="resource-link">Read Blog →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>

<!-- Support Page Specific CSS and JavaScript -->
<style>
.support-hero {
    background: linear-gradient(135deg, #0f766e 0%, #134e4a 100%);
    min-height: 300px;
}

.support-features {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.support-features .feature {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 0.75rem 1.5rem;
    border-radius: 2rem;
    color: white;
    font-weight: 500;
}

.support-section {
    padding: 4rem 0;
    background: var(--bg-secondary);
}

.support-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 3rem;
    margin-bottom: 4rem;
}

.form-card,
.support-card {
    background: var(--bg-primary);
    border: 1px solid var(--gray-200);
    border-radius: 1rem;
    padding: 2rem;
}

.form-card h2,
.support-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.form-card p {
    color: var(--gray-600);
    margin-bottom: 2rem;
}

.form-error {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: rgba(220, 38, 38, 0.1);
    border: 1px solid rgba(220, 38, 38, 0.3);
    color: var(--accent-color);
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 1.5rem;
}

.form-success {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: rgba(22, 163, 74, 0.1);
    border: 1px solid rgba(22, 163, 74, 0.3);
    color: var(--success-color);
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 1.5rem;
}

.contact-form .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.contact-form .form-group {
    margin-bottom: 1.5rem;
}

.contact-form label {
    display: block;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 0.5rem;
}

.contact-form input,
.contact-form select,
.contact-form textarea {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid var(--gray-300);
    border-radius: 0.5rem;
    font-size: 1rem;
    transition: all var(--transition-base);
}

.contact-form input:focus,
.contact-form select:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.contact-form textarea {
    resize: vertical;
}

.submit-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 2rem;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 0.5rem;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all var(--transition-base);
    width: 100%;
    justify-content: center;
}

.submit-btn:hover {
    background: var(--primary-light);
    transform: translateY(-1px);
    box-shadow: var(--shadow-lg);
}

.support-options {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.support-option {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--bg-secondary);
    border-radius: 0.75rem;
    transition: all var(--transition-base);
}

.support-option:hover {
    background: var(--bg-tertiary);
    transform: translateX(5px);
}

.option-icon {
    width: 48px;
    height: 48px;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

.option-icon.phone {
    background: linear-gradient(135deg, #10b981, #059669);
}

.option-icon.email {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.option-icon.chat {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
}

.option-icon.video {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.option-content h4 {
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 0.25rem;
}

.option-content p {
    color: var(--gray-700);
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.availability {
    font-size: 0.875rem;
    color: var(--gray-500);
}

.availability.available {
    color: var(--success-color);
    font-weight: 600;
}

.benefits-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.benefit-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}

.benefit-item i {
    width: 40px;
    height: 40px;
    background: var(--primary-color);
    color: white;
    border-radius: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.benefit-item h4 {
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 0.25rem;
}

.benefit-item p {
    color: var(--gray-600);
    font-size: 0.875rem;
}

.faq-section {
    margin-bottom: 4rem;
}

.faq-categories {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.faq-category h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.faq-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.faq-item {
    border: 1px solid var(--gray-200);
    border-radius: 0.75rem;
    overflow: hidden;
}

.faq-question {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    background: var(--bg-primary);
    border: none;
    text-align: left;
    font-weight: 600;
    color: var(--gray-900);
    cursor: pointer;
    transition: all var(--transition-base);
}

.faq-question:hover {
    background: var(--bg-secondary);
}

.faq-question i {
    transition: transform var(--transition-base);
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height var(--transition-base);
}

.faq-item.active .faq-answer {
    max-height: 500px;
}

.faq-answer p {
    padding: 0 1.5rem 1rem;
    color: var(--gray-600);
    line-height: 1.6;
}

.resources-section {
    margin-bottom: 2rem;
}

.resources-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.resource-card {
    background: var(--bg-primary);
    border: 1px solid var(--gray-200);
    border-radius: 1rem;
    padding: 1.5rem;
    text-align: center;
    transition: all var(--transition-base);
}

.resource-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.resource-icon {
    width: 64px;
    height: 64px;
    background: var(--primary-color);
    color: white;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin: 0 auto 1rem;
}

.resource-card h4 {
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 0.75rem;
}

.resource-card p {
    color: var(--gray-600);
    margin-bottom: 1rem;
    font-size: 0.875rem;
}

.resource-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.875rem;
    transition: color var(--transition-base);
}

.resource-link:hover {
    color: var(--primary-light);
}

@media (max-width: 1024px) {
    .support-grid {
        grid-template-columns: 1fr;
    }

    .contact-form .form-row {
        grid-template-columns: 1fr;
    }

    .faq-categories {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .support-features {
        flex-direction: column;
    }

    .resources-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // FAQ Accordion functionality
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach(question => {
        question.addEventListener('click', () => {
            const faqItem = question.parentElement;
            const wasActive = faqItem.classList.contains('active');

            // Close all FAQ items
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });

            // Toggle current item
            if (!wasActive) {
                faqItem.classList.add('active');
            }
        });
    });

    // Form validation
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            const requiredFields = contactForm.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = 'var(--accent-color)';
                    isValid = false;
                } else {
                    field.style.borderColor = '';
                }
            });

            if (!isValid) {
                e.preventDefault();
            }
        });
    }

    // Add smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>