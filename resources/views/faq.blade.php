@extends('layouts.app')

@section('title', 'FAQ - Aleksa Software Technologies')

@section('content')
    <!-- Hero Section -->
    <section class="hero" style="padding: 3rem 1.5rem; margin-bottom: 2rem;">
        <div class="hero-content" style="grid-column: 1 / -1;">
            <span class="hero .eyebrow">HELP & SUPPORT</span>
            <h1>Frequently Asked <strong>Questions</strong></h1>
            <p>Find answers to common questions about our training programs, services, and company.</p>
        </div>
    </section>

    <!-- FAQ Sections -->
    <section class="section">
        <div style="max-width: 800px; margin: 0 auto;">
            <!-- General Questions -->
            <div style="margin-bottom: 2rem;">
                <h2 style="color: var(--cyan); margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 2px solid rgba(0, 217, 255, 0.2);">General Questions</h2>
                
                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">What does Aleksa Software Technologies do?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">We are a leading training and software development company offering professional development programs, workshops, internships, and custom software solutions for businesses and individuals seeking to advance their tech careers.</p>
                    </div>
                </div>

                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">Where are you located?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">We are based in Bhavani, Tamil Nadu, India. Our office is located at 35-E2 Somasundrapuram, Bhavani, Tamil Nadu 638401. We also serve clients globally through online training and consultation.</p>
                    </div>
                </div>

                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">How long has Aleksa been in business?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">Aleksa Software Technologies has been delivering quality training and software solutions for over 8 years. We've successfully trained 1000+ professionals and completed 500+ projects across various industries.</p>
                    </div>
                </div>
            </div>

            <!-- Training & Internship Questions -->
            <div style="margin-bottom: 2rem;">
                <h2 style="color: var(--cyan); margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 2px solid rgba(0, 217, 255, 0.2);">Training & Internship Programs</h2>
                
                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">What training programs do you offer?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">We offer comprehensive training in web development, mobile app development, cloud computing, data science, UI/UX design, machine learning, and more. Each program includes hands-on projects and industry-relevant curriculum.</p>
                    </div>
                </div>

                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">What are the eligibility requirements for internship?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">We welcome students from all academic backgrounds. Ideally, candidates should have basic knowledge of programming or willingness to learn. No specific degree is mandatory—we focus on your passion and commitment to learning.</p>
                    </div>
                </div>

                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">What is the duration of training programs?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">Program durations vary from short 2-week workshops to comprehensive 3-6 month training programs. Internships typically last 2-4 months. We offer both full-time and part-time options to fit your schedule.</p>
                    </div>
                </div>

                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">Will I get a certificate after completing the program?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">Yes! Upon successful completion of any training program or internship, you'll receive a recognized certificate from Aleksa. Our certificates are valued by employers and can significantly boost your career prospects.</p>
                    </div>
                </div>

                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">What is job placement support like?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">We provide dedicated placement assistance including resume building, interview preparation, and networking opportunities. Our 95% success rate reflects our commitment to helping graduates launch their careers.</p>
                    </div>
                </div>
            </div>

            <!-- Pricing & Payment -->
            <div style="margin-bottom: 2rem;">
                <h2 style="color: var(--cyan); margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 2px solid rgba(0, 217, 255, 0.2);">Pricing & Payment</h2>
                
                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">What are your pricing options?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">Pricing varies based on program type and duration. We offer flexible payment plans to make training accessible. Contact us for detailed pricing and available discounts for bulk registrations or early enrollments.</p>
                    </div>
                </div>

                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">Do you offer refunds?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">Yes, we offer a 7-day money-back guarantee if you're not satisfied with the program. After 7 days, refunds are available on a pro-rata basis depending on course completion and circumstances.</p>
                    </div>
                </div>

                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">Do you offer payment plans?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">Absolutely! We offer flexible payment options including EMI (Equated Monthly Installments) for programs. You can spread your payments over 3-6 months with zero interest. Contact our team for details.</p>
                    </div>
                </div>
            </div>

            <!-- Technical Questions -->
            <div>
                <h2 style="color: var(--cyan); margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 2px solid rgba(0, 217, 255, 0.2);">Technical & Support</h2>
                
                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">Do you provide online training?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">Yes! We offer both in-person training at our Bhavani office and live online training sessions. Online programs include real-time mentoring, project collaboration, and full access to learning resources.</p>
                    </div>
                </div>

                <div class="faq-item" style="margin-bottom: 1.5rem;">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">What support is available after course completion?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">Alumni receive lifetime access to course materials, priority support for technical questions, and invitations to advanced workshops. We also maintain an active alumni network for networking and career growth.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                        <h4 style="color: white; margin: 0;">How can I contact support?</h4>
                        <span style="color: var(--cyan); font-weight: 700;">+</span>
                    </div>
                    <div class="faq-answer" style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-top: 0.5rem;">
                        <p style="color: var(--text-muted); margin: 0;">You can reach our support team via:<br>📧 Email: aleksast2523@gmail.com<br>📱 Phone: +91 96261 77111<br>💬 Contact form on our website<br>We typically respond within 24 hours.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Still Have Questions -->
    <section class="section" style="text-align: center; padding: 3rem 1.5rem; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px; margin-top: 3rem;">
        <h2 style="margin-bottom: 1rem; color: white;">Still have questions?</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Can't find your answer here? Our friendly team is ready to help!</p>
        <a href="{{ route('contact') }}" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3);">
            Get in Touch
        </a>
    </section>

    <script>
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const toggle = element.querySelector('span');
            
            // Close all other FAQs
            document.querySelectorAll('.faq-answer').forEach(item => {
                if (item !== answer) {
                    item.style.display = 'none';
                    item.previousElementSibling.querySelector('span').textContent = '+';
                }
            });
            
            // Toggle current FAQ
            if (answer.style.display === 'none' || answer.style.display === '') {
                answer.style.display = 'block';
                toggle.textContent = '−';
            } else {
                answer.style.display = 'none';
                toggle.textContent = '+';
            }
        }
    </script>
@endsection
