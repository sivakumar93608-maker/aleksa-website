@extends('layouts.app')

@section('title', 'Services')

@section('content')
    <section class="hero">
        <h1>Our Services</h1>
        <p>Comprehensive Software Solutions for Every Business Need</p>
    </section>

    <section class="section">
        <div class="section-head">
            <h2>What We Offer</h2>
        </div>
        <div class="section-grid" style="gap: 2rem;">
            @foreach($services as $service)
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">{{ $service['icon'] }}</div>
                    <h3 style="margin-bottom: 1rem;">{{ $service['title'] }}</h3>
                    <p style="color: var(--text-muted); line-height: 1.8;">{{ $service['description'] }}</p>
                    <a href="{{ route('contact') }}" class="btn" style="margin-top: 1.5rem; display: inline-block;">Learn More</a>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section section-light">
        <div class="section-head">
            <span class="section-label">Benefits</span>
            <h2>Why Choose Our Services?</h2>
        </div>
        <div class="section-grid">
            <div class="card">
                <h3>✅ Expert Professionals</h3>
                <p>Our team consists of highly skilled and experienced professionals who are passionate about delivering excellence.</p>
            </div>
            <div class="card">
                <h3>⏰ On-Time Delivery</h3>
                <p>We understand the importance of timely delivery and work efficiently to meet all project deadlines.</p>
            </div>
            <div class="card">
                <h3>💰 Competitive Pricing</h3>
                <p>We offer flexible pricing models to suit your budget while maintaining the highest quality standards.</p>
            </div>
            <div class="card">
                <h3>🛡️ Full Support</h3>
                <p>We provide continuous support and maintenance to ensure your systems run smoothly after deployment.</p>
            </div>
        </div>
    </section>

    <section style="background: linear-gradient(135deg, rgba(0, 217, 255, 0.1) 0%, rgba(0, 184, 212, 0.05) 100%); border: 1px solid rgba(0, 217, 255, 0.2); color: white; padding: 3rem 2rem; margin: 3rem 0; border-radius: 16px;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: white;">Our Process</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
            <div style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); padding: 2rem; border-radius: 12px; text-align: center;">
                <p style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; color: var(--cyan);">1</p>
                <h3 style="color: white;">Discovery</h3>
                <p style="color: var(--text-muted);">We understand your business needs and goals.</p>
            </div>
            <div style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); padding: 2rem; border-radius: 12px; text-align: center;">
                <p style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; color: var(--cyan);">2</p>
                <h3 style="color: white;">Planning</h3>
                <p style="color: var(--text-muted);">We create a comprehensive project plan and timeline.</p>
            </div>
            <div style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); padding: 2rem; border-radius: 12px; text-align: center;">
                <p style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; color: var(--cyan);">3</p>
                <h3 style="color: white;">Development</h3>
                <p style="color: var(--text-muted);">Our team develops your solution with attention to detail.</p>
            </div>
            <div style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); padding: 2rem; border-radius: 12px; text-align: center;">
                <p style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; color: var(--cyan);">4</p>
                <h3 style="color: white;">Testing</h3>
                <p style="color: var(--text-muted);">We conduct thorough quality assurance testing.</p>
            </div>
            <div style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); padding: 2rem; border-radius: 12px; text-align: center;">
                <p style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; color: var(--cyan);">5</p>
                <h3 style="color: white;">Deployment</h3>
                <p style="color: var(--text-muted);">We deploy your solution to production.</p>
            </div>
            <div style="background: rgba(0, 217, 255, 0.05); border: 1px solid rgba(0, 217, 255, 0.2); padding: 2rem; border-radius: 12px; text-align: center;">
                <p style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; color: var(--cyan);">6</p>
                <h3 style="color: white;">Support</h3>
                <p style="color: var(--text-muted);">We provide ongoing support and maintenance.</p>
            </div>
        </div>
    </section>

    <section class="section section-cta">
        <h2>Ready to Transform Your Business?</h2>
        <p style="color: var(--text-muted); font-size: 1.1rem;">Contact us today to discuss your project requirements.</p>
        <a href="{{ route('contact') }}" class="btn">Get In Touch</a>
    </section>
@endsection
