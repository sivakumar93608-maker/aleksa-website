@extends('layouts.app')

@section('title', 'Team - Aleksa Software Technologies')

@section('content')
    <!-- Hero Section -->
    <section class="hero" style="padding: 3rem 1.5rem; margin-bottom: 2rem;">
        <div class="hero-content">
            <span class="hero .eyebrow">OUR TEAM</span>
            <h1>Meet Our <strong>Expert Team</strong></h1>
            <p>Dedicated professionals committed to delivering excellence in training, development, and innovation.</p>
        </div>
    </section>

    <!-- Team Grid -->
    <section class="section">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2 style="margin-bottom: 1rem; color: white;">Leadership Team</h2>
            <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">Our experienced leadership drives innovation and ensures the highest quality in everything we do.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
            <!-- Team Member 1 -->
            <div class="card" style="text-align: center; overflow: hidden;">
                <div style="width: 140px; height: 140px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, var(--cyan), #00b8d4); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--primary-dark);">👨‍💼</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Rajesh Kumar</h3>
                <p style="color: var(--cyan); font-weight: 600; margin-bottom: 1rem;">Founder & CEO</p>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1rem;">
                    Visionary leader with 15+ years of experience in software development and tech training. Passionate about empowering the next generation of developers.
                </p>
                <div style="display: flex; justify-content: center; gap: 1rem; padding-top: 1rem; border-top: 1px solid rgba(0, 217, 255, 0.1);">
                    <a href="https://linkedin.com" target="_blank" style="color: var(--cyan); text-decoration: none;">LinkedIn</a>
                    <a href="https://twitter.com" target="_blank" style="color: var(--cyan); text-decoration: none;">Twitter</a>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="card" style="text-align: center; overflow: hidden;">
                <div style="width: 140px; height: 140px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, var(--cyan), #00b8d4); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--primary-dark);">👩‍💻</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Priya Sharma</h3>
                <p style="color: var(--cyan); font-weight: 600; margin-bottom: 1rem;">CTO & Technical Director</p>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1rem;">
                    Full-stack developer and architect. Specialized in web technologies, cloud infrastructure, and leading technical teams to deliver scalable solutions.
                </p>
                <div style="display: flex; justify-content: center; gap: 1rem; padding-top: 1rem; border-top: 1px solid rgba(0, 217, 255, 0.1);">
                    <a href="https://linkedin.com" target="_blank" style="color: var(--cyan); text-decoration: none;">LinkedIn</a>
                    <a href="https://github.com" target="_blank" style="color: var(--cyan); text-decoration: none;">GitHub</a>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="card" style="text-align: center; overflow: hidden;">
                <div style="width: 140px; height: 140px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, var(--cyan), #00b8d4); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--primary-dark);">👨‍🏫</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Vijay Kumar</h3>
                <p style="color: var(--cyan); font-weight: 600; margin-bottom: 1rem;">Head of Training & Development</p>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1rem;">
                    Passionate educator with 10+ years in curriculum design and training delivery. Committed to creating impactful learning experiences for students.
                </p>
                <div style="display: flex; justify-content: center; gap: 1rem; padding-top: 1rem; border-top: 1px solid rgba(0, 217, 255, 0.1);">
                    <a href="https://linkedin.com" target="_blank" style="color: var(--cyan); text-decoration: none;">LinkedIn</a>
                    <a href="https://twitter.com" target="_blank" style="color: var(--cyan); text-decoration: none;">Twitter</a>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="card" style="text-align: center; overflow: hidden;">
                <div style="width: 140px; height: 140px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, var(--cyan), #00b8d4); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--primary-dark);">👤</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Arun Reddy</h3>
                <p style="color: var(--cyan); font-weight: 600; margin-bottom: 1rem;">HR & Operations Manager</p>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1rem;">
                    Strategic operations leader ensuring smooth business functions. Focused on company culture, recruitment, and organizational excellence.
                </p>
                <div style="display: flex; justify-content: center; gap: 1rem; padding-top: 1rem; border-top: 1px solid rgba(0, 217, 255, 0.1);">
                    <a href="https://linkedin.com" target="_blank" style="color: var(--cyan); text-decoration: none;">LinkedIn</a>
                </div>
            </div>

            <!-- Team Member 5 -->
            <div class="card" style="text-align: center; overflow: hidden;">
                <div style="width: 140px; height: 140px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, var(--cyan), #00b8d4); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--primary-dark);">👩‍🔬</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Sneha Mishra</h3>
                <p style="color: var(--cyan); font-weight: 600; margin-bottom: 1rem;">Lead Instructor</p>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1rem;">
                    Expert instructor in web development and software engineering. Known for making complex concepts accessible and engaging for learners.
                </p>
                <div style="display: flex; justify-content: center; gap: 1rem; padding-top: 1rem; border-top: 1px solid rgba(0, 217, 255, 0.1);">
                    <a href="https://linkedin.com" target="_blank" style="color: var(--cyan); text-decoration: none;">LinkedIn</a>
                    <a href="https://github.com" target="_blank" style="color: var(--cyan); text-decoration: none;">GitHub</a>
                </div>
            </div>

            <!-- Team Member 6 -->
            <div class="card" style="text-align: center; overflow: hidden;">
                <div style="width: 140px; height: 140px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, var(--cyan), #00b8d4); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--primary-dark);">👨‍💼</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Kavin Patel</h3>
                <p style="color: var(--cyan); font-weight: 600; margin-bottom: 1rem;">Business Development Manager</p>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1rem;">
                    Relationship builder and strategist with expertise in enterprise partnerships. Dedicated to expanding our reach and impact in the tech industry.
                </p>
                <div style="display: flex; justify-content: center; gap: 1rem; padding-top: 1rem; border-top: 1px solid rgba(0, 217, 255, 0.1);">
                    <a href="https://linkedin.com" target="_blank" style="color: var(--cyan); text-decoration: none;">LinkedIn</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="section" style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.1); border-radius: 12px; padding: 3rem 2rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: white;">Our Core Values</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🎯</div>
                <h3 style="color: white; margin-bottom: 0.75rem;">Excellence</h3>
                <p style="color: var(--text-muted);">We pursue excellence in every project, training program, and interaction.</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🤝</div>
                <h3 style="color: white; margin-bottom: 0.75rem;">Collaboration</h3>
                <p style="color: var(--text-muted);">Teamwork makes the dream work. We value diverse perspectives and ideas.</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">💡</div>
                <h3 style="color: white; margin-bottom: 0.75rem;">Innovation</h3>
                <p style="color: var(--text-muted);">We constantly seek new ways to solve problems and create value.</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">📚</div>
                <h3 style="color: white; margin-bottom: 0.75rem;">Learning</h3>
                <p style="color: var(--text-muted);">Continuous growth and development drive our organization forward.</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🔒</div>
                <h3 style="color: white; margin-bottom: 0.75rem;">Integrity</h3>
                <p style="color: var(--text-muted);">Honest, transparent, and ethical in all our dealings and commitments.</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🌟</div>
                <h3 style="color: white; margin-bottom: 0.75rem;">Impact</h3>
                <p style="color: var(--text-muted);">We measure success by the positive difference we make in lives.</p>
            </div>
        </div>
    </section>

    <!-- Careers CTA -->
    <section class="section" style="text-align: center; padding: 3rem 1.5rem; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px;">
        <h2 style="margin-bottom: 1rem; color: white;">Join Our Team</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
            We're always looking for talented individuals who are passionate about technology and making a difference. Explore opportunities to grow with Aleksa.
        </p>
        <a href="{{ route('contact') }}" class="btn" style="background: linear-gradient(135deg, var(--cyan), #00b8d4); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3);">
            Send us your CV
        </a>
    </section>
@endsection
