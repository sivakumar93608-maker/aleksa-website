@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <section class="hero">
        <h1>Contact Us</h1>
        <p>Get In Touch With Our Team</p>
    </section>

    <section style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin: 3rem 0; align-items: start;">
        <div>
            <h2 style="margin-bottom: 2rem; color: white;">Send us a Message</h2>
            <form method="POST" action="#" style="background: rgba(26, 35, 50, 0.6); border: 1px solid rgba(0, 217, 255, 0.1); padding: 2rem; border-radius: 12px;">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label for="name" style="display: block; margin-bottom: 0.5rem; color: white; font-weight: 500;">Name</label>
                    <input type="text" id="name" name="name" required style="width: 100%; padding: 0.75rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 6px; font-size: 1rem; color: white;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label for="email" style="display: block; margin-bottom: 0.5rem; color: white; font-weight: 500;">Email</label>
                    <input type="email" id="email" name="email" required style="width: 100%; padding: 0.75rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 6px; font-size: 1rem; color: white;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label for="phone" style="display: block; margin-bottom: 0.5rem; color: white; font-weight: 500;">Phone</label>
                    <input type="tel" id="phone" name="phone" style="width: 100%; padding: 0.75rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 6px; font-size: 1rem; color: white;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label for="subject" style="display: block; margin-bottom: 0.5rem; color: white; font-weight: 500;">Subject</label>
                    <input type="text" id="subject" name="subject" required style="width: 100%; padding: 0.75rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 6px; font-size: 1rem; color: white;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label for="message" style="display: block; margin-bottom: 0.5rem; color: white; font-weight: 500;">Message</label>
                    <textarea id="message" name="message" rows="5" required style="width: 100%; padding: 0.75rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 6px; font-size: 1rem; color: white;"></textarea>
                </div>
                <button type="submit" class="btn" style="width: 100%; padding: 0.75rem;">Send Message</button>
            </form>
        </div>

        <div>
            <h2 style="margin-bottom: 2rem; color: white;">Contact Information</h2>
            
            <div class="card">
                <h3>📍 Address</h3>
                <p>35-E2 Somasundrapuram<br>Bhavani, India<br>Tamil Nadu</p>
            </div>

            <div class="card">
                <h3>📞 Phone</h3>
                <p><a href="tel:+919626177111">096261 77111</a></p>
            </div>

            <div class="card">
                <h3>📧 Email</h3>
                <p><a href="mailto:aleksast2523@gmail.com">aleksast2523@gmail.com</a></p>
            </div>

            <div class="card">
                <h3>🕐 Business Hours</h3>
                <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
            </div>

            <div class="card">
                <h3>🌍 Follow Us</h3>
                <p>
                    <a href="#" style="margin-right: 1rem;">Facebook</a>
                    <a href="#" style="margin-right: 1rem;">Twitter</a>
                    <a href="#" style="margin-right: 1rem;">LinkedIn</a>
                    <a href="#">Instagram</a>
                </p>
            </div>
        </div>
    </section>

    <!-- Google Reviews Section -->
    <section class="section">
        <div class="section-head">
            <span class="section-label">Testimonials</span>
            <h2>What Our Clients Say</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <!-- Review 1 -->
            <div class="card" style="border-left: 4px solid var(--cyan);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--cyan), #00b8d4); display: flex; align-items: center; justify-content: center; color: var(--primary-dark); font-weight: 700; font-size: 1.2rem;">
                        SV
                    </div>
                    <div>
                        <h4 style="color: white; margin: 0; margin-bottom: 0.25rem;">Siva</h4>
                        <div style="color: var(--cyan); font-size: 0.9rem;">★★★★★</div>
                    </div>
                </div>
                <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 0.75rem;">
                    "Aleksa's training program was absolutely exceptional! The instructors were highly knowledgeable and the internship opportunity gave me real-world experience. Highly recommended!"
                </p>
                <p style="color: var(--text-muted); font-size: 0.85rem;">2 weeks ago</p>
            </div>

            <!-- Review 2 -->
            <div class="card" style="border-left: 4px solid var(--cyan);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--cyan), #00b8d4); display: flex; align-items: center; justify-content: center; color: var(--primary-dark); font-weight: 700; font-size: 1.2rem;">
                        VJ
                    </div>
                    <div>
                        <h4 style="color: white; margin: 0; margin-bottom: 0.25rem;">Vijay</h4>
                        <div style="color: var(--cyan); font-size: 0.9rem;">★★★★★</div>
                    </div>
                </div>
                <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 0.75rem;">
                    "Professional team with great support. I learned new technologies and made valuable connections. The practical workshop helped me land my dream job!"
                </p>
                <p style="color: var(--text-muted); font-size: 0.85rem;">1 month ago</p>
            </div>

            <!-- Review 3 -->
            <div class="card" style="border-left: 4px solid var(--cyan);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--cyan), #00b8d4); display: flex; align-items: center; justify-content: center; color: var(--primary-dark); font-weight: 700; font-size: 1.2rem;">
                        MN
                    </div>
                    <div>
                        <h4 style="color: white; margin: 0; margin-bottom: 0.25rem;">Mani</h4>
                        <div style="color: var(--cyan); font-size: 0.9rem;">★★★★★</div>
                    </div>
                </div>
                <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 0.75rem;">
                    "Aleksa Software Technologies is the best place to learn cutting-edge technologies. The mentorship and career guidance are outstanding!"
                </p>
                <p style="color: var(--text-muted); font-size: 0.85rem;">3 weeks ago</p>
            </div>

            <!-- Review 4 -->
            <div class="card" style="border-left: 4px solid var(--cyan);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--cyan), #00b8d4); display: flex; align-items: center; justify-content: center; color: var(--primary-dark); font-weight: 700; font-size: 1.2rem;">
                        KV
                    </div>
                    <div>
                        <h4 style="color: white; margin: 0; margin-bottom: 0.25rem;">Kavin</h4>
                        <div style="color: var(--cyan); font-size: 0.9rem;">★★★★★</div>
                    </div>
                </div>
                <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 0.75rem;">
                    "Excellent workshop on modern web development. The instructors break down complex concepts beautifully. Worth every penny!"
                </p>
                <p style="color: var(--text-muted); font-size: 0.85rem;">1 month ago</p>
            </div>

            <!-- Review 5 -->
            <div class="card" style="border-left: 4px solid var(--cyan);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--cyan), #00b8d4); display: flex; align-items: center; justify-content: center; color: var(--primary-dark); font-weight: 700; font-size: 1.2rem;">
                        AB
                    </div>
                    <div>
                        <h4 style="color: white; margin: 0; margin-bottom: 0.25rem;">Abi</h4>
                        <div style="color: var(--cyan); font-size: 0.9rem;">★★★★★</div>
                    </div>
                </div>
                <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 0.75rem;">
                    "Great experience with Aleksa! They provide hands-on training and real project exposure. The team is always ready to help and guide."
                </p>
                <p style="color: var(--text-muted); font-size: 0.85rem;">2 weeks ago</p>
            </div>

            <!-- Review 6 -->
            <div class="card" style="border-left: 4px solid var(--cyan);">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--cyan), #00b8d4); display: flex; align-items: center; justify-content: center; color: var(--primary-dark); font-weight: 700; font-size: 1.2rem;">
                        AR
                    </div>
                    <div>
                        <h4 style="color: white; margin: 0; margin-bottom: 0.25rem;">Arjun</h4>
                        <div style="color: var(--cyan); font-size: 0.9rem;">★★★★★</div>
                    </div>
                </div>
                <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 0.75rem;">
                    "Outstanding training and internship program! Aleksa helped me transition from a different field into tech. Very supportive environment!"
                </p>
                <p style="color: var(--text-muted); font-size: 0.85rem;">3 weeks ago</p>
            </div>
        </div>

        <!-- Google Review Badge -->
        <div style="text-align: center; margin-top: 3rem; padding: 2rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.2rem;">⭐</span>
                    <div style="text-align: left;">
                        <div style="color: white; font-weight: 700; font-size: 1.1rem;">4.9 out of 5</div>
                        <div style="color: var(--text-muted); font-size: 0.9rem;">Based on 150+ reviews</div>
                    </div>
                </div>
                <div style="width: 1px; height: 40px; background: rgba(0, 217, 255, 0.2);"></div>
                <a href="https://www.google.com/search?q=aleksa+software+technologies+bhavani" target="_blank" style="display: inline-flex; align-items: center; gap: 0.5rem; background: linear-gradient(135deg, var(--cyan), #00b8d4); color: var(--primary-dark); padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s;" 
                    onmouseover="this.style.boxShadow='0 10px 30px rgba(0, 217, 255, 0.4)'; this.style.transform='translateY(-2px)'" 
                    onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)'">
                    <span>🔗</span> View on Google
                </a>
            </div>
        </div>
    </section>

    <section class="section section-light">
        <h2 style="text-align: center; margin-bottom: 2rem; color: white;">📍 Our Location</h2>
        <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 40px rgba(0, 217, 255, 0.15); border: 1px solid rgba(0, 217, 255, 0.2);">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3913.847!2d78.7529!3d11.4403!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3babef1234567890%3A0x1234567890abcdef!2s35-E2%20Somasundrapuram%2C%20Bhavani%2C%20Tamil%20Nadu%20638401!5e0!3m2!1sen!2sin!4v1680000000000!5m2!1sen!2sin" width="100%" height="500" style="border:0; border-radius: 12px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div style="margin-top: 1.5rem; padding: 1.5rem; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <div>
                    <h4 style="color: var(--cyan); margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>📍</span> Address
                    </h4>
                    <p style="color: var(--text-muted); line-height: 1.6;">
                        35-E2 Somasundrapuram<br>
                        Bhavani 638401<br>
                        Tamil Nadu, India
                    </p>
                </div>
                <div>
                    <h4 style="color: var(--cyan); margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>📞</span> Contact
                    </h4>
                    <p style="color: var(--text-muted); line-height: 1.6;">
                        <a href="tel:+919626177111" style="color: var(--text-muted); text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text-muted)'">
                            096261 77111
                        </a><br>
                        <a href="mailto:aleksast2523@gmail.com" style="color: var(--text-muted); text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text-muted)'">
                            aleksast2523@gmail.com
                        </a>
                    </p>
                </div>
                <div>
                    <h4 style="color: var(--cyan); margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>🗺️</span> Coordinates
                    </h4>
                    <p style="color: var(--text-muted); line-height: 1.6; font-family: monospace; font-size: 0.9rem;">
                        Lat: 11.4403°<br>
                        Lon: 78.7529°
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
