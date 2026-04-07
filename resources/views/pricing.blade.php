@extends('layouts.app')

@section('title', 'Pricing & Plans - Aleksa Software Technologies')

@section('content')
    <!-- Hero Section -->
    <section class="hero" style="padding: 3rem 1.5rem; margin-bottom: 3rem;">
        <div class="hero-content" style="grid-column: 1 / -1; text-align: center;">
            <span class="hero .eyebrow">TRANSPARENT PRICING</span>
            <h1>Simple, Transparent <strong>Pricing</strong></h1>
            <p>Choose the plan that fits your learning goals. All plans include lifetime access to learning materials.</p>
        </div>
    </section>

    <!-- Billing Toggle -->
    <section style="display: flex; justify-content: center; align-items: center; gap: 1.5rem; margin-bottom: 3rem;">
        <span style="color: var(--text-light);">Monthly</span>
        <div style="width: 60px; height: 30px; background: linear-gradient(135deg, var(--cyan), #00b8d4); border-radius: 15px; position: relative; cursor: pointer;" onclick="toggleBilling(this)">
            <div style="width: 26px; height: 26px; background: white; border-radius: 50%; position: absolute; top: 2px; left: 2px; transition: all 0.3s;"></div>
        </div>
        <span style="color: var(--text-light);">Annual <span style="color: var(--cyan); font-weight: 700;">Save 20%</span></span>
    </section>

    <!-- Pricing Cards -->
    <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
        <!-- Starter Plan -->
        <div class="card" style="border: 2px solid rgba(0, 217, 255, 0.2); position: relative;">
            <div style="position: absolute; top: -15px; left: 20px; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); color: var(--cyan); padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700;">POPULAR FOR BEGINNERS</div>
            
            <h3 style="color: white; margin-top: 0.5rem; margin-bottom: 0.5rem;">Starter</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.95rem;">Perfect for getting started with tech fundamentals</p>
            
            <div style="margin-bottom: 1.5rem;">
                <div style="font-size: 2.5rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.25rem;">
                    ₹<span class="price-amount" data-monthly="4999" data-annual="47990">4999</span>
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;"><span class="billing-period">per month</span></p>
            </div>
            
            <a href="{{ route('contact') }}" class="btn" style="width: 100%; background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); text-align: center; margin-bottom: 1.5rem; box-shadow: 0 8px 20px rgba(0, 217, 255, 0.2);">
                Get Started
            </a>

            <h4 style="color: white; margin-bottom: 1rem; font-size: 0.95rem;">What's Included:</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    4-week foundation course
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Online/Offline training
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    2 capstone projects
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Course certificate
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Email support
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: rgba(0, 217, 255, 0.3);">✗</span>
                    <span style="color: var(--text-muted); opacity: 0.6;">Placement assistance</span>
                </li>
            </ul>
        </div>

        <!-- Professional Plan (Featured) -->
        <div class="card" style="border: 2px solid var(--cyan); position: relative; transform: scale(1.05);">
            <div style="position: absolute; top: -15px; right: 20px; background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">⭐ RECOMMENDED</div>
            
            <h3 style="color: white; margin-top: 0.5rem; margin-bottom: 0.5rem;">Professional</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.95rem;">Best for serious learners ready to advance</p>
            
            <div style="margin-bottom: 1.5rem;">
                <div style="font-size: 2.5rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.25rem;">
                    ₹<span class="price-amount" data-monthly="9999" data-annual="95990">9999</span>
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;"><span class="billing-period">per month</span></p>
            </div>
            
            <a href="{{ route('contact') }}" class="btn" style="width: 100%; background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); text-align: center; margin-bottom: 1.5rem; box-shadow: 0 12px 30px rgba(0, 217, 255, 0.3); font-weight: 700;">
                Start Learning
            </a>

            <h4 style="color: white; margin-bottom: 1rem; font-size: 0.95rem;">What's Included:</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    12-week comprehensive program
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Online/Offline training
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    8+ real-world projects
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Industry-recognized certificate
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Priority 1-on-1 mentoring
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Placement assistance (1x)
                </li>
            </ul>
        </div>

        <!-- Premium Plan -->
        <div class="card" style="border: 2px solid rgba(0, 217, 255, 0.2); position: relative;">
            <div style="position: absolute; top: -15px; left: 20px; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); color: var(--cyan); padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700;">PREMIUM</div>
            
            <h3 style="color: white; margin-top: 0.5rem; margin-bottom: 0.5rem;">Elite</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.95rem;">Complete professional transformation package</p>
            
            <div style="margin-bottom: 1.5rem;">
                <div style="font-size: 2.5rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.25rem;">
                    ₹<span class="price-amount" data-monthly="19999" data-annual="191990">19999</span>
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;"><span class="billing-period">per month</span></p>
            </div>
            
            <a href="{{ route('contact') }}" class="btn" style="width: 100%; background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); text-align: center; margin-bottom: 1.5rem; box-shadow: 0 8px 20px rgba(0, 217, 255, 0.2);">
                Unlock Premium
            </a>

            <h4 style="color: white; margin-bottom: 1rem; font-size: 0.95rem;">What's Included:</h4>
            <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    6-month intensive internship
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Full-time on-site training
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    15+ production projects
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Certified completion + portfolio
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Daily 1-on-1 mentoring
                </li>
                <li style="color: var(--text-muted); margin-bottom: 0; padding-left: 1.5rem; position: relative;">
                    <span style="position: absolute; left: 0; color: var(--cyan);">✓</span>
                    Guaranteed placement assistance
                </li>
            </ul>
        </div>
    </section>

    <!-- Feature Comparison -->
    <section class="section" style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.1); border-radius: 12px; padding: 3rem 2rem; margin-bottom: 3rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: white;">Detailed Feature Comparison</h2>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid rgba(0, 217, 255, 0.2);">
                        <th style="text-align: left; padding: 1rem; color: var(--cyan); font-weight: 700;">Feature</th>
                        <th style="text-align: center; padding: 1rem; color: var(--text-muted);">Starter</th>
                        <th style="text-align: center; padding: 1rem; color: var(--cyan); font-weight: 700;">Professional</th>
                        <th style="text-align: center; padding: 1rem; color: var(--text-muted);">Elite</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <td style="padding: 1rem; color: var(--text-light);">Course Duration</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-muted);">4 weeks</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-light);">12 weeks</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-light);">6 months</td>
                    </tr>
                    <tr style="border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <td style="padding: 1rem; color: var(--text-light);">Online/Offline</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓ Full-time</td>
                    </tr>
                    <tr style="border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <td style="padding: 1rem; color: var(--text-light);">Project Work</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-muted);">2 projects</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-light);">8+ projects</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-light);">15+ projects</td>
                    </tr>
                    <tr style="border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <td style="padding: 1rem; color: var(--text-light);">Mentoring</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-muted);">Group</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-light);">1-on-1 Priority</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-light);">Daily 1-on-1</td>
                    </tr>
                    <tr style="border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <td style="padding: 1rem; color: var(--text-light);">Support</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-light);">Email</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-light);">Email + Chat</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-light);">24/7 Priority</td>
                    </tr>
                    <tr style="border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <td style="padding: 1rem; color: var(--text-light);">Certificate</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓ Industry</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓ + Portfolio</td>
                    </tr>
                    <tr style="border-bottom: 1px solid rgba(0, 217, 255, 0.1);">
                        <td style="padding: 1rem; color: var(--text-light);">Placement Support</td>
                        <td style="text-align: center; padding: 1rem; color: var(--text-muted);">✗</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓ 1x</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓ Guaranteed</td>
                    </tr>
                    <tr>
                        <td style="padding: 1rem; color: var(--text-light);">Lifetime Access</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓</td>
                        <td style="text-align: center; padding: 1rem; color: var(--cyan);">✓</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section" style="margin-bottom: 3rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: white;">Pricing FAQ</h2>
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;" onclick="toggleFAQ(this)">
                <h4 style="color: white; margin: 0;">Do you offer payment plans?</h4>
                <span style="color: var(--cyan); font-weight: 700;">+</span>
            </div>
            <div style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-bottom: 1.5rem;">
                <p style="color: var(--text-muted); margin: 0;">Yes! We offer flexible EMI options with zero interest for 3-6 months. Contact us for details.</p>
            </div>

            <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;" onclick="toggleFAQ(this)">
                <h4 style="color: white; margin: 0;">What if I'm not satisfied?</h4>
                <span style="color: var(--cyan); font-weight: 700;">+</span>
            </div>
            <div style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-bottom: 1.5rem;">
                <p style="color: var(--text-muted); margin: 0;">We offer a 7-day money-back guarantee. No questions asked. After 7 days, pro-rata refunds available based on completion.</p>
            </div>

            <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;" onclick="toggleFAQ(this)">
                <h4 style="color: white; margin: 0;">Are there discounts for groups?</h4>
                <span style="color: var(--cyan); font-weight: 700;">+</span>
            </div>
            <div style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-bottom: 1.5rem;">
                <p style="color: var(--text-muted); margin: 0;">Absolutely! Groups of 5+ get 15% discount. Contact our sales team for bulk pricing and custom packages.</p>
            </div>

            <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;" onclick="toggleFAQ(this)">
                <h4 style="color: white; margin: 0;">Can I upgrade mid-course?</h4>
                <span style="color: var(--cyan); font-weight: 700;">+</span>
            </div>
            <div style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan); margin-bottom: 1.5rem;">
                <p style="color: var(--text-muted); margin: 0;">Yes! You can upgrade anytime. We'll credit your current payment towards the new plan.</p>
            </div>

            <div style="cursor: pointer; padding: 1rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;" onclick="toggleFAQ(this)">
                <h4 style="color: white; margin: 0;">Do prices include materials?</h4>
                <span style="color: var(--cyan); font-weight: 700;">+</span>
            </div>
            <div style="display: none; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-left: 2px solid var(--cyan);">
                <p style="color: var(--text-muted); margin: 0;">Yes! All course materials, resources, software licenses, and tools are included in the price. No hidden fees.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section" style="text-align: center; padding: 3rem 1.5rem; background: linear-gradient(135deg, rgba(0, 217, 255, 0.15), rgba(0, 217, 255, 0.05)); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px;">
        <h2 style="margin-bottom: 1rem; color: white;">Ready to Transform Your Career?</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
            Start your learning journey today. Choose the plan that matches your goals and let's build your future together.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('contact') }}" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); padding: 0.85rem 2rem; font-weight: 700; box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3);">
                Enroll Now
            </a>
            <a href="{{ route('faq') }}" class="btn" style="background: rgba(0, 217, 255, 0.1); color: var(--cyan); border: 1px solid rgba(0, 217, 255, 0.3); padding: 0.85rem 2rem; font-weight: 600;">
                Learn More
            </a>
        </div>
    </section>

    <script>
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const toggle = element.querySelector('span');
            
            // Close all other FAQs
            document.querySelectorAll('div[style*="display: none"]').forEach(item => {
                if (item !== answer && item.previousElementSibling === element.parentElement.querySelector('div')) {
                    item.style.display = 'none';
                }
            });
            
            // Toggle current FAQ
            if (answer && answer.style.display === 'none' || answer.style.display === '') {
                answer.style.display = 'block';
                toggle.textContent = '−';
            } else if (answer) {
                answer.style.display = 'none';
                toggle.textContent = '+';
            }
        }

        function toggleBilling(element) {
            const slider = element.querySelector('div');
            const isMonthly = slider.style.left === '2px' || !slider.style.left;
            
            // Update prices
            document.querySelectorAll('.price-amount').forEach(price => {
                if (isMonthly) {
                    // Switch to annual
                    price.textContent = price.dataset.annual;
                    slider.style.left = '32px';
                } else {
                    // Switch to monthly
                    price.textContent = price.dataset.monthly;
                    slider.style.left = '2px';
                }
            });

            // Update billing period text
            document.querySelectorAll('.billing-period').forEach(period => {
                if (isMonthly) {
                    period.textContent = 'per year';
                } else {
                    period.textContent = 'per month';
                }
            });
        }
    </script>
@endsection
