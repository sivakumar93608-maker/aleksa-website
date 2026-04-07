@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <section class="hero" style="grid-template-columns: 1fr; text-align: center; margin-bottom: 2rem;">
        <div style="text-align: center;">
            <h1 style="color: white; margin-bottom: 1rem;">About Aleksa Software Technologies</h1>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Delivering Excellence in Software Solutions</p>
        </div>
    </section>

    <section class="section section-light">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center;">
            <div>
                <h2 style="margin-bottom: 1rem; color: white;">Our Story</h2>
                <p style="margin-bottom: 1rem; line-height: 1.8; color: var(--text-muted);">
                    Aleksa Software Technologies was founded with a vision to provide high-quality, innovative software solutions to businesses of all sizes. Our team of experienced developers and consultants has worked with hundreds of clients across various industries.
                </p>
                <p style="margin-bottom: 1rem; line-height: 1.8; color: var(--text-muted);">
                    We are committed to understanding our clients' unique needs and delivering tailored solutions that drive business growth and success.
                </p>
                <p style="line-height: 1.8; color: var(--text-muted);">
                    Our dedication to excellence, innovation, and customer satisfaction sets us apart in the competitive software development landscape.
                </p>
            </div>
            <div style="background: linear-gradient(135deg, rgba(0, 217, 255, 0.15) 0%, rgba(0, 184, 212, 0.08) 100%); height: auto; border-radius: 20px; border: 2px solid rgba(0, 217, 255, 0.3); display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; overflow: hidden; box-shadow: 0 0 50px rgba(0, 217, 255, 0.2), inset 0 0 50px rgba(0, 217, 255, 0.05); padding: 2rem;">
                <!-- Animated background -->
                <div style="position: absolute; inset: 0; background: radial-gradient(circle at 50% 50%, rgba(0, 217, 255, 0.1) 0%, transparent 70%); pointer-events: none;"></div>
                
                <!-- Aleksa System Display -->
                <div style="position: relative; z-index: 2; text-align: center;">
                    <!-- Screen -->
                    <div style="width: 320px; height: 220px; background: linear-gradient(135deg, #0a1520 0%, #0f1b2e 100%); border: 3px solid rgba(0, 217, 255, 0.5); border-radius: 12px 12px 0 0; margin-bottom: 0; box-shadow: 0 20px 60px rgba(0, 217, 255, 0.25), inset 0 0 30px rgba(0, 217, 255, 0.1); display: flex; align-items: center; justify-content: center; position: relative;">
                        <!-- Screen content -->
                        <div style="flex: 1; padding: 1.5rem; text-align: center;">
                            <div style="font-size: 2.5rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.5rem;">ALEKSA</div>
                            <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Premium Software Solutions</div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                                <div style="padding: 0.5rem; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 6px; font-size: 0.7rem; color: var(--cyan);">▁▂▃▄▅</div>
                                <div style="padding: 0.5rem; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 6px; font-size: 0.7rem; color: var(--cyan);">●●●●●</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Laptop base/stand -->
                    <div style="width: 340px; height: 30px; background: linear-gradient(to bottom, rgba(0, 217, 255, 0.4), rgba(0, 217, 255, 0.2)); border: 2px solid rgba(0, 217, 255, 0.5); border-top: none; border-radius: 0 0 16px 16px; box-shadow: 0 10px 30px rgba(0, 217, 255, 0.2);"></div>
                    
                    <!-- Center stand/leg -->
                    <div style="width: 60px; height: 35px; background: linear-gradient(135deg, rgba(0, 217, 255, 0.3), rgba(0, 217, 255, 0.15)); border-radius: 8px; margin-top: -5px; margin-bottom: 0; box-shadow: 0 8px 20px rgba(0, 217, 255, 0.15);">
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--cyan); font-size: 0.9rem;">A</div>
                    </div>
                </div>
                
                <!-- Decorative elements -->
                <div style="position: absolute; bottom: 30px; left: 20px; width: 60px; height: 60px; background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 12px;"></div>
                <div style="position: absolute; top: 30px; right: 20px; width: 80px; height: 80px; background: rgba(0, 217, 255, 0.03); border: 1px solid rgba(0, 217, 255, 0.15); border-radius: 16px;"></div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <span class="section-label">Values & Vision</span>
            <h2>Our Mission & Vision</h2>
        </div>
        <div class="section-grid">
            <div class="card">
                <h3>🎯 Our Mission</h3>
                <p>To deliver innovative, scalable, and reliable software solutions that help businesses achieve their goals and drive digital transformation.</p>
            </div>
            <div class="card">
                <h3>🚀 Our Vision</h3>
                <p>To be the leading software development company, recognized for our expertise, innovation, and commitment to customer success.</p>
            </div>
        </div>
    </section>

    <section class="section section-light">
        <div class="section-head">
            <span class="section-label">What We Stand For</span>
            <h2>Our Core Values</h2>
        </div>
        <div class="section-grid">
            <div class="card">
                <h3>💡 Innovation</h3>
                <p>We continuously explore new technologies and methodologies to provide cutting-edge solutions.</p>
            </div>
            <div class="card">
                <h3>🤝 Collaboration</h3>
                <p>We work closely with our clients to understand their needs and deliver solutions that exceed expectations.</p>
            </div>
            <div class="card">
                <h3>⭐ Quality</h3>
                <p>We are committed to delivering high-quality, well-tested, and maintainable code.</p>
            </div>
            <div class="card">
                <h3>🔒 Integrity</h3>
                <p>We maintain the highest standards of professionalism, honesty, and transparency in all our dealings.</p>
            </div>
        </div>
    </section>

    <section style="background: linear-gradient(135deg, rgba(0, 217, 255, 0.1) 0%, rgba(0, 184, 212, 0.05) 100%); border: 1px solid rgba(0, 217, 255, 0.2); color: white; padding: 3rem 2rem; margin: 3rem 0; border-radius: 16px; text-align: center;">
        <h2 style="margin-bottom: 1rem; color: white;">Our Achievements</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-top: 2rem;">
            <div>
                <p style="font-size: 2.5rem; font-weight: bold; color: var(--cyan);">500+</p>
                <p style="color: var(--text-muted);">Projects Completed</p>
            </div>
            <div>
                <p style="font-size: 2.5rem; font-weight: bold; color: var(--cyan);">100+</p>
                <p style="color: var(--text-muted);">Satisfied Clients</p>
            </div>
            <div>
                <p style="font-size: 2.5rem; font-weight: bold; color: var(--cyan);">50+</p>
                <p style="color: var(--text-muted);">Team Members</p>
            </div>
            <div>
                <p style="font-size: 2.5rem; font-weight: bold; color: var(--cyan);">10+</p>
                <p style="color: var(--text-muted);">Years Experience</p>
            </div>
        </div>
    </section>
@endsection
