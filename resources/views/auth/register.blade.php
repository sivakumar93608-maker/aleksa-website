@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <section style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 2rem 0;">
        <div style="width: 100%; max-width: 450px;">
            <!-- Logo/Branding -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="font-size: 2rem; color: var(--cyan); font-weight: 700; margin-bottom: 0.5rem;">ALEKSA</div>
                <p style="color: var(--text-muted);">Create your account</p>
            </div>

            <!-- Register Card -->
            <div style="background: linear-gradient(135deg, rgba(26, 35, 50, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%); border: 1px solid rgba(0, 217, 255, 0.2); padding: 2.5rem; border-radius: 16px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
                
                <h1 style="text-align: center; margin-bottom: 0.5rem; color: white; font-size: 2rem;">Get Started</h1>
                <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;">Join Aleksa and advance your career</p>

                @if($errors->any())
                    <div style="background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.5); color: #fca5a5; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <div style="font-weight: 600; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>⚠️</span> Registration Error
                        </div>
                        @foreach($errors->all() as $error)
                            <p style="font-size: 0.9rem; margin-bottom: 0.25rem;">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name Input -->
                    <div style="margin-bottom: 1.5rem;">
                        <label for="name" style="display: block; margin-bottom: 0.75rem; color: white; font-weight: 600; font-size: 0.95rem;">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus 
                            style="width: 100%; padding: 0.85rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; font-size: 1rem; color: white; transition: all 0.3s;" 
                            onfocus="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 15px rgba(0, 217, 255, 0.2)'" 
                            onblur="this.style.borderColor='rgba(0, 217, 255, 0.2)'; this.style.boxShadow='none'">
                        @error('name')
                            <p style="color: #fca5a5; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Input -->
                    <div style="margin-bottom: 1.5rem;">
                        <label for="email" style="display: block; margin-bottom: 0.75rem; color: white; font-weight: 600; font-size: 0.95rem;">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required 
                            style="width: 100%; padding: 0.85rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; font-size: 1rem; color: white; transition: all 0.3s;" 
                            onfocus="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 15px rgba(0, 217, 255, 0.2)'" 
                            onblur="this.style.borderColor='rgba(0, 217, 255, 0.2)'; this.style.boxShadow='none'">
                        @error('email')
                            <p style="color: #fca5a5; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div style="margin-bottom: 1.5rem;">
                        <label for="password" style="display: block; margin-bottom: 0.75rem; color: white; font-weight: 600; font-size: 0.95rem;">Password</label>
                        <input type="password" id="password" name="password" required 
                            style="width: 100%; padding: 0.85rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; font-size: 1rem; color: white; transition: all 0.3s;" 
                            onfocus="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 15px rgba(0, 217, 255, 0.2)'" 
                            onblur="this.style.borderColor='rgba(0, 217, 255, 0.2)'; this.style.boxShadow='none'">
                        @error('password')
                            <p style="color: #fca5a5; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password Input -->
                    <div style="margin-bottom: 2rem;">
                        <label for="password_confirmation" style="display: block; margin-bottom: 0.75rem; color: white; font-weight: 600; font-size: 0.95rem;">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required 
                            style="width: 100%; padding: 0.85rem 1rem; background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 217, 255, 0.2); border-radius: 8px; font-size: 1rem; color: white; transition: all 0.3s;" 
                            onfocus="this.style.borderColor='var(--cyan)'; this.style.boxShadow='0 0 15px rgba(0, 217, 255, 0.2)'" 
                            onblur="this.style.borderColor='rgba(0, 217, 255, 0.2)'; this.style.boxShadow='none'">
                        @error('password_confirmation')
                            <p style="color: #fca5a5; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Register Button -->
                    <button type="submit" class="btn" style="width: 100%; padding: 0.9rem; font-size: 1rem; font-weight: 600; margin-bottom: 1.5rem; background: linear-gradient(135deg, var(--cyan) 0%, #00b8d4 100%); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3); transition: all 0.3s;" 
                        onmouseover="this.style.boxShadow='0 15px 40px rgba(0, 217, 255, 0.5)'; this.style.transform='translateY(-2px)'" 
                        onmouseout="this.style.boxShadow='0 10px 30px rgba(0, 217, 255, 0.3)'; this.style.transform='translateY(0)'">
                        Create Account
                    </button>
                </form>

                <!-- Divider -->
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="flex: 1; height: 1px; background: rgba(0, 217, 255, 0.1);"></div>
                    <span style="color: var(--text-muted); font-size: 0.85rem;">Already registered?</span>
                    <div style="flex: 1; height: 1px; background: rgba(0, 217, 255, 0.1);"></div>
                </div>

                <!-- Login Link -->
                <a href="{{ route('login') }}" class="btn" style="width: 100%; padding: 0.9rem; text-align: center; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); color: var(--cyan); font-weight: 600; transition: all 0.3s;" 
                    onmouseover="this.style.background='rgba(0, 217, 255, 0.2)'; this.style.borderColor='var(--cyan)'" 
                    onmouseout="this.style.background='rgba(0, 217, 255, 0.1)'; this.style.borderColor='rgba(0, 217, 255, 0.3)'">
                    Sign In
                </a>
            </div>

            <!-- Footer Info -->
            <div style="text-align: center; margin-top: 2rem; color: var(--text-muted); font-size: 0.85rem;">
                <p>By registering, you agree to our <a href="#" style="color: var(--cyan); text-decoration: none;">Terms of Service</a> and <a href="#" style="color: var(--cyan); text-decoration: none;">Privacy Policy</a></p>
            </div>
        </div>
    </section>
@endsection
